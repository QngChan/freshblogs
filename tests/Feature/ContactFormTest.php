<?php

use App\Models\ContactMessage;
use App\Models\User;

it('lets a guest send a message with name and email', function () {
    $this->post(route('contact.store'), [
        'name' => 'Misafir Okur', 'email' => 'misafir@example.com', 'subject' => 'Soru', 'body' => 'Merhaba, bir sorum var.',
    ])->assertRedirect(route('contact.create'));

    $message = ContactMessage::query()->firstOrFail();
    expect($message->user_id)->toBeNull()
        ->and($message->senderName())->toBe('Misafir Okur')
        ->and($message->senderEmail())->toBe('misafir@example.com');
});

it('requires name and email only from guests', function () {
    $message = ['subject' => 'Soru', 'body' => 'Merhaba, bir sorum var.'];

    $this->post(route('contact.store'), $message)->assertSessionHasErrors(['name', 'email']);

    $user = User::factory()->create();
    $this->actingAs($user)->post(route('contact.store'), $message)->assertRedirect(route('account.messages'));
    expect(ContactMessage::query()->firstOrFail()->user_id)->toBe($user->id);
});

it('limits repeated contact messages', function () {
    foreach (range(1, 5) as $attempt) {
        $this->post(route('contact.store'));
    }

    $this->post(route('contact.store'))->assertTooManyRequests();
});
