<?php

namespace App\Http\Controllers;

use App\Http\Requests\SendPasswordResetLinkRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Auth\Events\PasswordReset;
use App\Models\User;

class PasswordResetController extends Controller
{
    /**
     * Show password reset request form.
     */
    public function showRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send password reset link.
     */
    public function sendResetLink(SendPasswordResetLinkRequest $request): RedirectResponse
    {
        $email = $request->email;
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'We can\'t find a user with that email address.']);
        }

        try {
            // Generate a token
            $token = Password::createToken($user);
            $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

            \Illuminate\Support\Facades\Log::info('Direct password reset email attempt from controller', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            \Illuminate\Support\Facades\Mail::send('emails.password-reset', [
                'user' => $user,
                'resetUrl' => $resetUrl,
            ], function ($message) use ($user) {
                $message->to($user->email)
                        ->subject('Password Reset Request - ' . config('app.name'));
            });

            \Illuminate\Support\Facades\Log::info('Direct password reset email sent successfully from controller', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);

            return back()->with('status', 'We have emailed your password reset link!');

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Direct password reset email failed', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
            return back()->withErrors(['email' => 'Failed to send reset email. Please try again later.']);
        }
    }

    /**
     * Show password reset form.
     */
    public function showResetForm(\Illuminate\Http\Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email
        ]);
    }

    /**
     * Reset password.
     */
    public function resetPassword(ResetPasswordRequest $request): RedirectResponse
    {
        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }
}
