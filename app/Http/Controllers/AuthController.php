<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AuthController extends Controller
{
    public function showLogin(): InertiaResponse|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return Inertia::render('Auth/Login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:64'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $username = mb_strtolower(trim($validated['username']));
        $remember = (bool) ($validated['remember'] ?? false);

        /** @var User|null $user */
        $user = User::query()->where('username', $username)->first();

        if ($user !== null && ! $user->is_active) {
            AuditLog::record('login_failed', $user, $request, [
                'details' => 'Attempted login to deactivated account.',
            ]);

            throw ValidationException::withMessages([
                'username' => 'This account has been deactivated. Contact an administrator.',
            ]);
        }

        if (! Auth::attempt(['username' => $username, 'password' => $validated['password'], 'is_active' => true], $remember)) {
            AuditLog::record('login_failed', $user, $request, [
                'username' => $username,
                'staff_name' => $user?->name ?? $username,
                'details' => 'Invalid username or password.',
            ]);

            throw ValidationException::withMessages([
                'username' => 'Invalid username or password.',
            ]);
        }

        $request->session()->regenerate();

        /** @var User $loggedIn */
        $loggedIn = $request->user();
        AuditLog::record('login', $loggedIn, $request, [
            'details' => 'Signed in to admitting forms console.',
        ]);

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        /** @var User|null $user */
        $user = $request->user();
        if ($user !== null) {
            AuditLog::record('logout', $user, $request, [
                'details' => 'Signed out.',
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
