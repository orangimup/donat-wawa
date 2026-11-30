<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
        ], [
            'name.required' => __('Full name is required.'),
            'email.required' => __('Email is required.'),
            'email.email' => __('The email format is invalid.'),
            'email.unique' => __('This email is already registered. Please sign in.'),
            'phone.required' => __('Phone number is required.'),
            'password.required' => __('Password is required.'),
            'password.min' => __('Password must be at least 8 characters.'),
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'language' => in_array(session('language'), ['en', 'id'], true) ? session('language') : config('app.locale'),
        ]);

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->back()->with('status', __('Registration successful! Welcome, :name.', ['name' => $user->name]));
    }
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => __('Email is required.'),
            'email.email' => __('The email format is invalid.'),
            'password.required' => __('Password is required.'),
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('The email or password you entered is incorrect.'),
            ]);
        }

        if (Auth::user()->status === 'inactive') {
            $reason = Auth::user()->deactivation_reason;

            Auth::logout();

            throw ValidationException::withMessages([
                'email' => $reason
                    ? __('Your account has been deactivated. Reason: :reason', ['reason' => $reason])
                    : __('Your account has been deactivated.'),
            ]);
        }

        $request->session()->regenerate();

        if (in_array(session('language'), ['en', 'id'], true)) {
            Auth::user()->update(['language' => session('language')]);
            app()->setLocale(session('language'));
        }

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('status', __('Signed in successfully. Welcome back!'));
        }

        return redirect()->back()->with('status', __('Signed in successfully. Welcome back!'));
    }
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $google = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            report($e);

            return $this->googleFailed(__('Google sign-in failed. Please try again.'));
        }

        $email = $google->getEmail();

        if (! $email) {
            return $this->googleFailed(__('Google sign-in failed. Please try again.'));
        }

        $user = User::where('google_id', $google->getId())->orWhere('email', $email)->first();

        if ($user === null) {
            $user = User::create([
                'name' => $google->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'google_id' => $google->getId(),
                'password' => Hash::make(Str::random(40)),
                'language' => in_array(session('language'), ['en', 'id'], true) ? session('language') : config('app.locale'),
            ]);
        } elseif ($user->google_id === null) {
            $user->update(['google_id' => $google->getId()]);
        }

        if ($user->status === 'inactive') {
            $reason = $user->deactivation_reason;

            return $this->googleFailed($reason
                ? __('Your account has been deactivated. Reason: :reason', ['reason' => $reason])
                : __('Your account has been deactivated.'));
        }

        Auth::login($user, true);

        $request->session()->regenerate();

        if (in_array(session('language'), ['en', 'id'], true)) {
            $user->update(['language' => session('language')]);
            app()->setLocale(session('language'));
        }

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard')->with('status', __('Signed in successfully. Welcome back!'));
        }

        return redirect()->intended(route('home'))->with('status', __('Signed in successfully. Welcome back!'));
    }

    private function googleFailed(string $message): RedirectResponse
    {
        return redirect()->route('home')
            ->withInput(['intent' => 'login'])
            ->withErrors(['email' => $message]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $wasAdmin = Auth::user()?->role === 'admin';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($wasAdmin) {
            return redirect()->route('home')->with('status', __('You have been signed out.'));
        }

        return redirect()->back()->with('status', __('You have been signed out.'));
    }
}