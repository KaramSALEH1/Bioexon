<?php

namespace App\Http\Controllers;

use App\Mail\ContactMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'subject.required' => 'الموضوع مطلوب.',
            'message.required' => 'نص الرسالة مطلوب.',
        ]);

        $user = $request->user();

        Mail::to('contact@bioexon.org')->send(new ContactMail(
            senderName: $user->name,
            senderEmail: $user->email,
            senderPhone: $user->phone,
            senderCompany: $user->company_name,
            subjectLine: $validated['subject'],
            messageBody: $validated['message'],
        ));

        return back()->with('status', 'تم إرسال رسالتك بنجاح.');
    }
}
