<?php

namespace App\Http\Controllers;

use App\Http\Requests\DataDeletionRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\Mail;

class DataDeletionRequestController extends Controller
{
    public function store(DataDeletionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        Mail::raw(
            "A new data deletion request was submitted through the Clicks Technology Limited website.\n\n"
            .'Full name: '.$validated['full_name']."\n"
            .'Email: '.$validated['email']."\n"
            .'Phone: '.($validated['phone'] ?? 'Not provided')."\n"
            .'Product or platform: '.($validated['platform'] ?? 'Not provided')."\n"
            .'Data requested for deletion: '.$validated['data_requested']."\n\n"
            .'Request details:\n'.$validated['details'],
            function (Message $message) use ($validated): void {
                $message
                    ->to('hello@clickstechnology.com')
                    ->subject('Personal Data Deletion Request')
                    ->replyTo($validated['email'], $validated['full_name']);
            },
        );

        return to_route('data-deletion', ['submitted' => '1']);
    }
}
