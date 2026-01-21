<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\NewsletterSubscriptionThankYou;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ],
        [
            'email.unique' => 'you are already subscribed',
        ]);

        $newsletter = Newsletter::create($validated);

        defer(function() use($newsletter){
            Mail::to($newsletter->email)->send(new NewsletterSubscriptionThankYou());
        });

        return response()->json([
            'message' => 'Successfully subscribed to the newsletter.',
            'data' => $newsletter,
        ], 201);
    }
}
