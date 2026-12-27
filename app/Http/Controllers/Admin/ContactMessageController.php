<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Services\InboxNotifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public const STATUSES = ['open' => 'Açık', 'in_progress' => 'İşlemde', 'closed' => 'Kapatıldı'];

    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('q')->trim()->toString();

        return view('admin.contact-messages.index', [
            'messages' => ContactMessage::query()
                ->with('user')
                ->when(array_key_exists($status, self::STATUSES), fn (Builder $query) => $query->where('status', $status))
                ->when($search !== '', fn (Builder $query) => $query->where(fn (Builder $query) => $query
                    ->whereLike('subject', "%{$search}%")
                    ->orWhereLike('body', "%{$search}%")
                    ->orWhereLike('guest_name', "%{$search}%")
                    ->orWhereLike('guest_email', "%{$search}%")
                    ->orWhereHas('user', fn (Builder $query) => $query->whereLike('name', "%{$search}%")->orWhereLike('email', "%{$search}%"))))
                ->latest('id')
                ->paginate(12)
                ->withQueryString(),
            'statuses' => self::STATUSES,
            'statusCounts' => ContactMessage::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(ContactMessage $contactMessage): View
    {
        return view('admin.contact-messages.show', [
            'message' => $contactMessage->load(['user', 'repliedBy']),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, ContactMessage $contactMessage, InboxNotifier $notifier): RedirectResponse
    {
        $validated = $request->validate([
            'reply' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:'.implode(',', array_keys(self::STATUSES))],
        ], attributes: ['reply' => 'yanıt', 'status' => 'durum']);

        $contactMessage->fill($validated);
        $isNewReply = $contactMessage->isDirty('reply');

        if ($isNewReply) {
            $contactMessage->fill(['replied_by' => $request->user()->id, 'replied_at' => now()]);
        }

        $contactMessage->save();

        if ($isNewReply && $contactMessage->user_id !== null) {
            $notifier->send(
                $request->user(),
                [$contactMessage->user_id],
                'message',
                "Mesajın yanıtlandı: {$contactMessage->subject}",
                $validated['reply'],
                route('account.messages', absolute: false),
                'Mesajı görüntüle',
            );
        }

        ActivityLog::record($request->user(), 'contact.replied', 'İletişim mesajı yanıtlandı.', $contactMessage, [], $request->ip());

        return back()->with('success', match (true) {
            ! $isNewReply => 'Mesaj durumu güncellendi.',
            $contactMessage->user_id !== null => 'Yanıt kaydedildi ve kullanıcıya bildirim gönderildi.',
            default => 'Yanıt kaydedildi. Ziyaretçinin hesabı olmadığı için yanıtı e-postayla da ilet.',
        });
    }

    public function destroy(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();
        ActivityLog::record($request->user(), 'contact.deleted', 'İletişim mesajı silindi.', null, ['subject' => $contactMessage->subject], $request->ip());

        return redirect()->route('admin.contact-messages.index')->with('success', 'Mesaj silindi.');
    }
}
