<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(): View
    {
        return view('admin.contact-messages.index', [
            'messages' => ContactMessage::query()->with('user')->latest()->paginate(12),
        ]);
    }

    public function update(Request $request, ContactMessage $contactMessage): RedirectResponse
    {
        $validated = $request->validate([
            'reply' => ['required', 'string', 'max:5000'],
            'status' => ['required', 'in:open,in_progress,closed'],
        ]);

        $contactMessage->update([
            ...$validated,
            'replied_by' => $request->user()->id,
            'replied_at' => now(),
        ]);
        ActivityLog::record($request->user(), 'contact.replied', 'İletişim mesajı yanıtlandı.', $contactMessage, [], $request->ip());

        return back()->with('success', 'Mesaj yanıtlandı.');
    }
}
