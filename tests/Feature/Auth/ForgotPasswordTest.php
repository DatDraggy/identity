<?php

use App\Models\User;
use App\Notifications\PasswordResetQueuedNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\post;

uses(RefreshDatabase::class);

test('forgot password answers the same for known and unknown addresses', function () {
    Notification::fake();
    $user = User::factory()->create();

    $known = post(route('auth.forgot-password.store'), ['email' => $user->email]);
    $unknown = post(route('auth.forgot-password.store'), ['email' => 'nobody@example.org']);

    $known->assertOk()->assertSessionHasNoErrors();
    $unknown->assertOk()->assertSessionHasNoErrors();
    $known->assertInertia(fn ($page) => $page->component('Auth/ForgotPassword')->has('status'));
    $unknown->assertInertia(fn ($page) => $page->component('Auth/ForgotPassword')->has('status'));

    Notification::assertSentToTimes($user, PasswordResetQueuedNotification::class, 1);
    Notification::assertCount(1);
});
