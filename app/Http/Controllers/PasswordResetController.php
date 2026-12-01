<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function sendLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => __('Email is required.'),
            'email.email' => __('The email format is invalid.'),
        ]);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);

            return back()
                ->withInput(['intent' => 'forgot', 'email' => $request->input('email')])
                ->withErrors(['email' => __('We could not send the email right now. Please try again later.')]);
        }

        return back()->with('status', __('If that email is registered, we have sent a password reset link. Please check your inbox.'));
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('popups.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function reset(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => __('Email is required.'),
            'email.email' => __('The email format is invalid.'),
            'password.required' => __('Password is required.'),
            'password.min' => __('Password must be at least 8 characters.'),
            'password.confirmed' => __('Password confirmation does not match.'),
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, string $password) {
                // the "hashed" cast on User hashes it
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => __('This password reset link is invalid or has expired. Please request a new one.')]);
        }

        return redirect()->route('home')
            ->withInput(['intent' => 'login', 'email' => $request->input('email')])
            ->with('status', __('Your password has been reset. Please sign in with your new password.'));
    }
}