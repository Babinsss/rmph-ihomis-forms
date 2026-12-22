<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AccountController extends Controller
{
    public function edit(): InertiaResponse
    {
        return Inertia::render('Account');
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $normalized = [
            'username' => mb_strtolower(trim((string) $request->input('username', ''))),
            'email' => trim((string) $request->input('email', '')) ?: null,
        ];
        $request->merge($normalized);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'min:3',
                'max:64',
                'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($user->id),
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ]);

        $oldUsername = $user->username;
        $user->update([
            'username' => $validated['username'],
            'email' => $validated['email'],
        ]);

        AuditLog::record('account_updated', $user, $request, [
            'details' => $oldUsername !== $user->username
                ? "Updated account username from '{$oldUsername}' to '{$user->username}'."
                : 'Updated account email.',
        ]);

        return back()->with('success', 'Account details updated.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user->update([
            'password' => $validated['password'],
        ]);

        AuditLog::record('password_changed', $user, $request, [
            'details' => 'User changed their own password.',
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
