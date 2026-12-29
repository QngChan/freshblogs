<?php

use App\Jobs\SendAnnouncementPush;
use App\Models\ActivityLog;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\ExceptionLog;
use App\Models\SiteSetting;
use App\Models\User;
use App\Models\WebPushSubscription;
use App\Services\WebPushService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => 'admin']);
    $this->actingAs($this->admin);
    config([
        'services.webpush.subject' => 'mailto:test@example.com',
        'services.webpush.public_key' => 'public-vapid-key',
        'services.webpush.private_key' => 'private-vapid-key',
    ]);
});

it('accepts site paths and web addresses but rejects script links in announcements', function (string $url, bool $isValid) {
    $response = $this->post(route('admin.announcements.store'), ['title' => 'T', 'body' => 'B', 'type' => 'info', 'action_url' => $url]);

    $isValid ? $response->assertSessionHasNoErrors() : $response->assertSessionHasErrors('action_url');
})->with([
    ['/feed', true],
    ['https://example.com/a', true],
    ['javascript:alert(1)', false],
    ['//evil.example', false],
    ['/\\evil.example', false],
    ['data:text/html,x', false],
]);

it('does not send scheduled or expired push notifications early', function () {
    Queue::fake();
    $form = ['title' => 'T', 'body' => 'B', 'type' => 'info', 'push_enabled' => '1'];

    $this->post(route('admin.announcements.store'), [...$form, 'starts_at' => now()->addHour()->format('Y-m-d\TH:i')])->assertSessionHasNoErrors();
    Queue::assertNotPushed(SendAnnouncementPush::class);

    $scheduled = Announcement::query()->sole();
    $expired = Announcement::factory()->create(['push_enabled' => true, 'starts_at' => now()->subHours(2), 'ends_at' => now()->subHour()]);
    $this->artisan('notifications:send-push')->assertSuccessful();
    expect($scheduled->refresh()->push_sent_at)->toBeNull()->and($expired->refresh()->push_sent_at)->toBeNull();

    $this->travel(2)->hours();
    $this->artisan('notifications:send-push')->assertSuccessful();
    expect($scheduled->refresh()->push_sent_at)->not->toBeNull()->and($expired->refresh()->push_sent_at)->toBeNull();
});

it('shows the administrator why a push delivery failed', function () {
    $announcement = Announcement::factory()->create(['push_enabled' => true]);
    $announcement->recipients()->attach($this->admin);
    WebPushSubscription::factory()->for($this->admin)->create(['public_key' => 'gecersiz', 'auth_token' => 'gecersiz']);

    (new SendAnnouncementPush($announcement))->handle(app(WebPushService::class));

    expect($announcement->refresh()->push_failure_count)->toBe(1)->and($announcement->push_error)->not->toBeEmpty();
    $this->get(route('admin.announcements.show', $announcement))->assertSee('Son push hatası');
});

it('warns when the push keys are missing', function () {
    config(['services.webpush.public_key' => null]);

    $this->get(route('admin.announcements.index'))->assertOk()->assertSee('Push bildirimleri kapalı');
});

it('edits, reports and deletes announcements', function () {
    $reader = User::factory()->create(['name' => 'Okuyan Kişi']);
    [$first, $second, $third] = Announcement::factory()->count(3)->create();
    $first->recipients()->attach($reader, ['read_at' => now()]);

    $this->get(route('admin.announcements.show', $first))->assertSee('Okuyan Kişi')->assertSee('1/1 okudu');
    $this->put(route('admin.announcements.update', $first), ['title' => 'Düzenlendi', 'body' => 'B', 'type' => 'warning'])->assertSessionHasNoErrors();
    expect($first->refresh()->title)->toBe('Düzenlendi');

    $this->delete(route('admin.announcements.destroy', $first));
    $this->delete(route('admin.announcements.bulk-destroy'), ['ids' => [$second->id]]);
    expect(Announcement::query()->pluck('id')->all())->toBe([$third->id]);
});

it('lists automatic notifications separately and keeps them read only', function () {
    $automatic = Announcement::factory()->create(['title' => 'Otomatik kayıt', 'category' => 'post']);

    $this->get(route('admin.announcements.index'))->assertDontSee('Otomatik kayıt');
    $this->get(route('admin.announcements.index', ['category' => 'post']))->assertSee('Otomatik kayıt');
    $this->put(route('admin.announcements.update', $automatic), ['title' => 'x', 'body' => 'x', 'type' => 'info'])->assertForbidden();
});

it('notifies the member once when a contact message is answered', function () {
    $member = User::factory()->create();
    $message = ContactMessage::factory()->for($member)->create();
    $url = route('admin.contact-messages.update', $message);

    $this->get(route('admin.contact-messages.show', $message))->assertOk();
    $this->put($url, ['reply' => 'Yanıt', 'status' => 'in_progress']);
    $this->put($url, ['reply' => 'Yanıt', 'status' => 'closed']);

    expect($member->announcements()->where('category', 'message')->count())->toBe(1)
        ->and($message->refresh()->status)->toBe('closed')
        ->and($message->replied_by)->toBe($this->admin->id);
});

it('answers and deletes visitor messages without an account', function () {
    $message = ContactMessage::factory()->create(['user_id' => null, 'guest_name' => 'Misafir Ayşe', 'guest_email' => 'ayse@example.com']);

    $this->get(route('admin.contact-messages.index'))->assertSee('Misafir Ayşe');
    $this->put(route('admin.contact-messages.update', $message), ['reply' => 'Yanıt', 'status' => 'closed'])->assertSessionHas('success');
    $this->get(route('admin.contact-messages.show', $message))->assertSee('mailto:ayse@example.com', false);
    expect(Announcement::query()->count())->toBe(0);

    $this->delete(route('admin.contact-messages.destroy', $message));
    $this->assertModelMissing($message);
});

it('stores text and image settings and removes replaced images', function () {
    Storage::fake('public');
    $form = ['site_name' => 'Yeni Ad', 'site_tagline' => 'Slogan', 'about_title' => 'Biz'];

    $this->put(route('admin.settings.update'), [...$form, 'logo' => UploadedFile::fake()->create('logo.svg', 1, 'image/svg+xml')])->assertSessionHasErrors('logo');
    $this->put(route('admin.settings.update'), [...$form, 'logo' => UploadedFile::fake()->createWithContent('logo.png', file_get_contents(public_path('images/icons/icon-192.png')))])->assertSessionHasNoErrors();

    $path = SiteSetting::value('logo_path');
    Storage::disk('public')->assertExists($path);
    expect(SiteSetting::value('site_name'))->toBe('Yeni Ad')->and(SiteSetting::value('about_title'))->toBe('Biz');

    $this->put(route('admin.settings.update'), [...$form, 'remove_logo' => '1']);
    Storage::disk('public')->assertMissing($path);
    expect(SiteSetting::value('logo_path'))->toBeEmpty();
});

it('filters activity logs', function () {
    ActivityLog::factory()->create(['action' => 'a.first', 'description' => 'Birinci işlem']);
    ActivityLog::factory()->create(['action' => 'b.second', 'description' => 'İkinci işlem']);

    $this->get(route('admin.activity-logs.index', ['action' => 'a.first']))->assertSee('Birinci işlem')->assertDontSee('İkinci işlem');
    $this->get(route('admin.activity-logs.index', ['from' => now()->addDay()->toDateString()]))->assertSee('Kayıt bulunamadı');
});

it('manages exception logs without recording missing pages', function () {
    $this->get('/olmayan-sayfa')->assertNotFound();
    expect(ExceptionLog::query()->count())->toBe(0);

    $log = ExceptionLog::factory()->create(['message' => 'Bağlantı koptu']);
    $this->get(route('admin.logs.index', ['q' => 'koptu', 'status' => 'open']))->assertSee('Bağlantı koptu');
    $this->post(route('admin.logs.resolve', $log));
    expect($log->refresh()->status)->toBe('resolved');
    $this->post(route('admin.logs.reopen', $log));
    $this->delete(route('admin.logs.destroy-resolved'));
    $this->assertModelExists($log);
    $this->post(route('admin.logs.resolve', $log));
    $this->delete(route('admin.logs.destroy-resolved'));
    $this->assertModelMissing($log);
});
