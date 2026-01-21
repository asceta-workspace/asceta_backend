<?php

use App\Mail\NewsletterSubscriptionThankYou;
use App\Models\Newsletter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;

uses(RefreshDatabase::class);

it('can subscribe to newsletter', function () {
    Mail::fake();

    $response = $this->postJson('/api/newsletter/subscribe', [
        'email' => 'test@example.com',
    ]);

    $response->assertCreated();
    $this->assertDatabaseHas('newsletters', ['email' => 'test@example.com']);

    Mail::assertSent(NewsletterSubscriptionThankYou::class, function ($mail) {
        return $mail->hasTo('test@example.com');
    });
});

it('cannot subscribe with invalid email', function () {
    $response = $this->postJson('/api/newsletter/subscribe', [
        'email' => 'not-an-email',
    ]);

    $response->assertUnprocessable();
});

it('cannot subscribe twice', function () {
    Newsletter::create(['email' => 'test@example.com']);

    $response = $this->postJson('/api/newsletter/subscribe', [
        'email' => 'test@example.com',
    ]);

    $response->assertUnprocessable();
});