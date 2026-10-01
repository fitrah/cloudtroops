<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AuthCompletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_sends_verification_and_dashboard_requires_verified_email(): void
    {
        Notification::fake();

        $this->post(route('register.store'), [
            'name' => 'Founder Baru',
            'email' => 'founder@example.com',
            'password' => 'password-baru',
            'password_confirmation' => 'password-baru',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'founder@example.com')->firstOrFail();
        Notification::assertSentTo($user, VerifyEmail::class);

        $this->actingAs($user)->get(route('dashboard'))->assertRedirect(route('verification.notice'));

        $user->forceFill(['email_verified_at' => now()])->save();
        $this->actingAs($user->fresh())->get(route('dashboard'))->assertOk();
    }

    public function test_user_can_request_and_use_password_reset_link(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'founder@example.com', 'password' => Hash::make('old-password')]);

        $this->post(route('password.email'), ['email' => 'founder@example.com'])->assertSessionHasNoErrors();
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $notification) use ($user) {
            $this->post(route('password.update'), [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'new-password',
                'password_confirmation' => 'new-password',
            ])->assertRedirect(route('login'));

            return Hash::check('new-password', $user->fresh()->password);
        });
    }
}
