<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function create(): View
    {
        return view('contact.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:10', 'max:5000'],
        ]);

        $request->user()->contactMessages()->create($validated);

        return redirect()->route('account.messages')->with('success', 'Mesajın alındı. En kısa sürede dönüş yapacağız.');
    }

    public function messages(Request $request): View
    {
        return view('account.messages', [
            'messages' => $request->user()->contactMessages()->latest()->paginate(10),
        ]);
    }
}
