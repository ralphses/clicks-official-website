<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class ContactRequestController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Mail::raw(
            "A new contact enquiry was submitted through the Clicks Technology Limited website.\n\n"
            .'Full name: '.$validated['full_name']."\n"
            .'Organization: '.($validated['organization'] ?? 'Not provided')."\n"
            .'Email: '.$validated['email']."\n"
            .'Phone: '.($validated['phone'] ?? 'Not provided')."\n"
            .'Service: '.$validated['service']."\n\n"
            .'Project details:\n'.$validated['message'],
            function (Message $message) use ($validated): void {
                $message
                    ->to('hello@clickstechnology.com')
                    ->subject('New Website Enquiry: '.$validated['service'])
                    ->replyTo($validated['email'], $validated['full_name']);
            },
        );

        return redirect()
            ->route('contact', ['submitted' => '1'])
            ->withFragment('contact-form');
    }
}
