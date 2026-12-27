<?php

namespace App\Http\Controllers\Admin;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserController extends Controller
{
    use PasswordValidationRules, ProfileValidationRules;

    public const ROLES = ['user' => 'Kullanıcı', 'content_manager' => 'İçerik yöneticisi', 'admin' => 'Yönetici'];

    public function index(Request $request): View
    {
        return view('admin.users.index', [
            'users' => $this->filteredUsers($request)->withCount(['posts', 'comments'])->latest('id')->paginate(15)->withQueryString(),
            'roles' => self::ROLES,
        ]);
    }

    /**
     * Listedeki filtrelerle kullanıcıları Excel'de açılabilen CSV olarak indirir.
     */
    public function export(Request $request): StreamedResponse
    {
        $users = $this->filteredUsers($request)->withCount(['posts', 'comments']);
        ActivityLog::record($request->user(), 'user.exported', 'Kullanıcı listesi CSV olarak indirildi.', null, [], $request->ip());

        return response()->streamDownload(function () use ($users): void {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, ['ID', 'Ad', 'E-posta', 'Rol', 'Durum', 'Yazı', 'Yorum', 'Kayıt tarihi'], ';', escape: '');

            foreach ($users->lazyById(500) as $user) {
                fputcsv($file, array_map($this->safeCsvValue(...), [
                    $user->id,
                    $user->name,
                    $user->email,
                    self::ROLES[$user->role] ?? $user->role,
                    $user->isSuspended() ? 'Askıda' : 'Aktif',
                    $user->posts_count,
                    $user->comments_count,
                    $user->created_at?->format('d.m.Y H:i'),
                ]), ';', escape: '');
            }

            fclose($file);
        }, 'kullanicilar-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user->loadCount(['posts', 'comments', 'pageVisits', 'readingHistory']),
            'roles' => self::ROLES,
            'visits' => $user->pageVisits()->with('post')->latest('id')->limit(8)->get(),
            'readPosts' => $user->readingHistory()->with('post')->latest('last_read_at')->limit(10)->get(),
            'activities' => $user->activityLogs()->latest('id')->limit(10)->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->profileRules($user->id),
            'role' => ['required', 'in:'.implode(',', array_keys(self::ROLES))],
        ], attributes: ['name' => 'ad', 'email' => 'e-posta', 'role' => 'rol']);

        if ($validated['role'] !== $user->role && $blockedReason = $this->blockedReason($request, $user)) {
            return back()->with('error', $blockedReason);
        }

        $user->update($validated);
        ActivityLog::record($request->user(), 'user.updated', "Kullanıcı güncellendi: {$user->email}", $user, ['role' => $user->role], $request->ip());

        return back()->with('success', 'Kullanıcı bilgileri güncellendi.');
    }

    public function updatePassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate(['password' => $this->passwordRules()], attributes: ['password' => 'parola']);
        $user->update(['password' => $validated['password']]);
        $this->closeSessions($user, exceptSessionId: $request->session()->getId());
        ActivityLog::record($request->user(), 'user.password_changed', "Kullanıcı parolası değiştirildi: {$user->email}", $user, [], $request->ip());

        return back()->with('success', 'Parola değiştirildi ve kullanıcının açık oturumları kapatıldı.');
    }

    public function suspend(Request $request, User $user): RedirectResponse
    {
        if ($blockedReason = $this->blockedReason($request, $user)) {
            return back()->with('error', $blockedReason);
        }

        $validated = $request->validate(['suspension_reason' => ['required', 'string', 'max:500']], attributes: ['suspension_reason' => 'askıya alma nedeni']);
        $user->update([...$validated, 'suspended_at' => now()]);
        $this->closeSessions($user);
        ActivityLog::record($request->user(), 'user.suspended', "Kullanıcı askıya alındı: {$user->email}", $user, ['reason' => $user->suspension_reason], $request->ip());

        return back()->with('success', 'Kullanıcı askıya alındı.');
    }

    public function unsuspend(Request $request, User $user): RedirectResponse
    {
        $user->update(['suspended_at' => null, 'suspension_reason' => null]);
        ActivityLog::record($request->user(), 'user.unsuspended', "Kullanıcının askısı kaldırıldı: {$user->email}", $user, [], $request->ip());

        return back()->with('success', 'Kullanıcının askısı kaldırıldı.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($blockedReason = $this->blockedReason($request, $user)) {
            return back()->with('error', $blockedReason);
        }

        // Duyurular, onları yazan hesapla birlikte silinmesin.
        Announcement::query()->where('creator_id', $user->id)->update(['creator_id' => $request->user()->id]);
        $this->closeSessions($user);
        $user->delete();
        ActivityLog::record($request->user(), 'user.deleted', "Kullanıcı silindi: {$user->email}", null, [], $request->ip());

        return redirect()->route('admin.users.index')->with('success', 'Kullanıcı silindi.');
    }

    /**
     * @return Builder<User>
     */
    private function filteredUsers(Request $request): Builder
    {
        $search = $request->string('q')->trim()->toString();
        $role = $request->string('role')->toString();
        $status = $request->string('status')->toString();

        return User::query()
            ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                ->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%")))
            ->when(array_key_exists($role, self::ROLES), fn (Builder $query) => $query->where('role', $role))
            ->when($status === 'active', fn (Builder $query) => $query->whereNull('suspended_at'))
            ->when($status === 'suspended', fn (Builder $query) => $query->whereNotNull('suspended_at'));
    }

    /**
     * Rol değiştirme, askıya alma ve silme kendine ya da son yöneticiye uygulanamaz.
     */
    private function blockedReason(Request $request, User $user): ?string
    {
        if ($user->is($request->user())) {
            return 'Bu işlemi kendi hesabına uygulayamazsın.';
        }

        $hasAnotherAdmin = User::query()->where('role', 'admin')->whereNull('suspended_at')->whereKeyNot($user->id)->exists();

        return $user->hasRole('admin') && ! $hasAnotherAdmin ? 'Sistemde en az bir aktif yönetici kalmalı.' : null;
    }

    private function closeSessions(User $user, ?string $exceptSessionId = null): void
    {
        DB::table('sessions')->where('user_id', $user->id)->where('id', '!=', $exceptSessionId ?? '')->delete();
        $user->forceFill(['remember_token' => Str::random(60)])->save();
    }

    /**
     * =, +, -, @ ile başlayan değerleri Excel formül olarak çalıştırmasın diye başına tırnak koyar.
     */
    private function safeCsvValue(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'{$value}" : $value;
    }
}
