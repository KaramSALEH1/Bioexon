<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact');
    }

    public function send(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'subject.required' => 'الموضوع مطلوب.',
            'message.required' => 'نص الرسالة مطلوب.',
        ]);

        return redirect()->away($this->whatsAppUrl($request->user(), $validated['subject'], $validated['message']));
    }

    /**
     * Build a WhatsApp link that opens a chat with the contact number and the message already filled in.
     */
    private function whatsAppUrl(User $user, string $subject, string $message): string
    {
        $text = implode("\n", [
            __('messages.subject').': '.$subject,
            __('messages.name').': '.$user->name,
            __('messages.company_name').': '.($user->company_name ?: '—'),
            __('messages.message').': '.$message,
            '',
            __('messages.phone').': '.($user->phone ?: '—'),
            __('messages.email').': '.$user->email,
        ]);

        return 'https://wa.me/'.config('services.whatsapp.contact_number').'?text='.rawurlencode($text);
    }
}
