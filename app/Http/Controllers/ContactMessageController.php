<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function create(): View
    {
        return view('contact.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => [Rule::requiredIf($user === null), 'nullable', 'string', 'max:120'],
            'email' => [Rule::requiredIf($user === null), 'nullable', 'string', 'email', 'max:191'],
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ], attributes: ['body' => 'Mesaj']);

        ContactMessage::query()->create([
            'user_id' => $user?->id,
            'guest_name' => $user === null ? $validated['name'] : null,
            'guest_email' => $user === null ? $validated['email'] : null,
            'subject' => $validated['subject'],
            'body' => $validated['body'],
        ]);

        if ($user === null) {
            return redirect()->route('contact.create')->with('success', 'Mesajın alındı. Yanıtımızı e-posta adresine göndereceğiz.');
        }

        return redirect()->route('account.messages')->with('success', 'Mesajın alındı. En kısa sürede dönüş yapacağız.');
    }

    public function messages(Request $request): View
    {
        return view('account.messages', [
            'messages' => $request->user()->contactMessages()->latest()->paginate(10),
        ]);
    }
}
