<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessageMail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class ContactController extends Controller
{
    public function send(ContactRequest $request): RedirectResponse
    {
        $receiver = trim((string) config('portfolio.contact_receiver'));
        if ($receiver === '') {
            $receiver = trim((string) config('mail.from.address'));
        }

        if ($receiver === '') {
            return back()->with('status', 'Contact email is not configured yet.');
        }

        try {
            Mail::to($receiver)->send(new ContactMessageMail(
                name: $request->validated('name'),
                email: $request->validated('email'),
                topic: $request->validated('subject'),
                body: $request->validated('message'),
            ));
        } catch (TransportExceptionInterface) {
            return back()->with('status', 'Unable to send email. Please check your MAIL_* SMTP settings.');
        }

        return back()->with('status', 'Message sent. I will get back to you soon.');
    }
}
