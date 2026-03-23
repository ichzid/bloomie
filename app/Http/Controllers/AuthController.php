<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showLogin(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function showRegister(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->safe()->only(['email', 'password']);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password tidak sesuai.',
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang kembali di Bloomé.');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name' => $request->string('name')->trim()->value(),
            'email' => $request->string('email')->lower()->trim()->value(),
            'password' => $request->string('password')->value(),
            'role' => UserRole::Customer,
        ]);

        $user->syncRoles([UserRole::Customer->value]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Akun Bloomé kamu berhasil dibuat.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Kamu sudah logout dari Bloomé.');
    }

    public function redirectToProvider(string $provider): RedirectResponse
    {
        $provider = $this->supportedProvider($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function handleProviderCallback(string $provider): RedirectResponse
    {
        $provider = $this->supportedProvider($provider);
        $socialUser = Socialite::driver($provider)->user();

        $email = $socialUser->getEmail();

        if (! $email) {
            throw ValidationException::withMessages([
                'socialite' => 'Akun social login tidak mengembalikan email yang valid.',
            ]);
        }

        $user = User::firstOrNew(['email' => $email]);
        $isNewUser = ! $user->exists;

        $user->fill([
            'name' => $socialUser->getName() ?: ($socialUser->getNickname() ?: $email),
            'avatar' => $socialUser->getAvatar(),
            'provider' => $provider,
            'provider_id' => $socialUser->getId(),
        ]);

        if ($isNewUser || ! $user->role) {
            $user->role = UserRole::Customer;
        }

        if (! $user->email_verified_at) {
            $user->email_verified_at = now();
        }

        $user->save();

        if ($user->roles()->doesntExist()) {
            $user->syncRoles([$user->role->value]);
        }

        Auth::login($user, true);

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Login social berhasil. Selamat datang di Bloomé.');
    }

    private function supportedProvider(string $provider): string
    {
        abort_unless(in_array($provider, ['google', 'facebook'], true), 404);

        return $provider;
    }
}
