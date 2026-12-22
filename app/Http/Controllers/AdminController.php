<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response as InertiaResponse;

class AdminController extends Controller
{
    public function staffIndex(): InertiaResponse
    {
        $staff = User::query()
            ->orderByDesc('role')
            ->orderBy('name')
            ->get(['id', 'username', 'name', 'email', 'role', 'is_active', 'created_at', 'updated_at']);

        return Inertia::render('Admin/Staff', [
            'staff' => $staff,
            'defaultPassword' => DatabaseSeeder::DEFAULT_PASSWORD,
        ]);
    }

    public function storeStaff(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username', ''))),
            'name' => mb_strtoupper(trim((string) $request->input('name', ''))),
            'email' => trim((string) $request->input('email', '')) ?: null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:64', 'alpha_dash:ascii', Rule::unique('users', 'username')],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_CLERK])],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $password = ($validated['password'] ?? '') !== '' ? $validated['password'] : DatabaseSeeder::DEFAULT_PASSWORD;

        $created = User::query()->create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $password,
            'is_active' => true,
        ]);

        AuditLog::record('staff_created', $request->user(), $request, [
            'details' => "Created {$created->role} account '{$created->username}' ({$created->name}).",
        ]);

        return back()->with('success', "Added {$created->name} (@{$created->username}).");
    }

    public function updateStaff(Request $request, User $user): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        $request->merge([
            'username' => mb_strtolower(trim((string) $request->input('username', ''))),
            'name' => mb_strtoupper(trim((string) $request->input('name', ''))),
            'email' => trim((string) $request->input('email', '')) ?: null,
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:255'],
            'username' => ['required', 'string', 'min:3', 'max:64', 'alpha_dash:ascii', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_CLERK])],
        ]);

        if ($user->id === $actor->id && $validated['role'] !== User::ROLE_ADMIN) {
            return back()->with('error', 'You cannot remove your own administrator role.');
        }

        if ($user->isAdmin() && $validated['role'] !== User::ROLE_ADMIN && $this->activeAdminCount() <= 1) {
            return back()->with('error', 'At least one active administrator account is required.');
        }

        $user->update($validated);

        AuditLog::record('staff_updated', $actor, $request, [
            'details' => "Updated account '{$user->username}' ({$user->name}, role: {$user->role}).",
        ]);

        return back()->with('success', "Updated {$user->name}.");
    }

    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $newPassword = ($validated['password'] ?? '') !== '' ? $validated['password'] : DatabaseSeeder::DEFAULT_PASSWORD;
        $user->update(['password' => $newPassword]);

        AuditLog::record('staff_password_reset', $request->user(), $request, [
            'details' => "Reset password for '{$user->username}' ({$user->name}).",
        ]);

        $hint = ($validated['password'] ?? '') === '' ? " to default (".DatabaseSeeder::DEFAULT_PASSWORD.')' : '';

        return back()->with('success', "Password reset for {$user->name}{$hint}.");
    }

    public function toggleActive(Request $request, User $user): RedirectResponse
    {
        /** @var User $actor */
        $actor = $request->user();

        if ($user->id === $actor->id && $user->is_active) {
            return back()->with('error', 'You cannot deactivate your own account.');
        }

        if ($user->is_active && $user->isAdmin() && $this->activeAdminCount() <= 1) {
            return back()->with('error', 'At least one active administrator account is required.');
        }

        $user->update(['is_active' => ! $user->is_active]);
        $state = $user->is_active ? 'activated' : 'deactivated';

        AuditLog::record('staff_status_changed', $actor, $request, [
            'details' => "Account '{$user->username}' ({$user->name}) {$state}.",
        ]);

        return back()->with('success', "{$user->name} {$state}.");
    }

    public function auditLogs(Request $request): InertiaResponse
    {
        $filters = [
            'action' => trim((string) $request->query('action', '')),
            'user_id' => trim((string) $request->query('user_id', '')),
            'hospital_number' => trim((string) $request->query('hospital_number', '')),
            'date_from' => trim((string) $request->query('date_from', '')),
            'date_to' => trim((string) $request->query('date_to', '')),
        ];

        $query = AuditLog::query()->orderByDesc('created_at')->orderByDesc('id');

        if ($filters['action'] !== '') {
            $query->where('action', $filters['action']);
        }
        if ($filters['user_id'] !== '' && ctype_digit($filters['user_id'])) {
            $query->where('user_id', (int) $filters['user_id']);
        }
        if ($filters['hospital_number'] !== '') {
            $term = '%'.$filters['hospital_number'].'%';
            $query->where('hospital_number', 'like', $term);
        }
        if ($filters['date_from'] !== '') {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if ($filters['date_to'] !== '') {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $logs = $query->paginate(25)->withQueryString();

        $staffList = User::query()
            ->orderBy('name')
            ->get(['id', 'name', 'username']);

        $actions = [
            'login' => 'Login',
            'login_failed' => 'Login Failed',
            'logout' => 'Logout',
            'patient_lookup' => 'Patient Lookup',
            'export_xlsx' => 'Excel Export',
            'print_packet' => 'Print Packet',
            'print_single' => 'Print Single Form',
            'account_updated' => 'Account Updated',
            'password_changed' => 'Password Changed',
            'staff_created' => 'Staff Created',
            'staff_updated' => 'Staff Updated',
            'staff_password_reset' => 'Password Reset',
            'staff_status_changed' => 'Status Changed',
        ];

        return Inertia::render('Admin/AuditLogs', [
            'logs' => $logs,
            'filters' => $filters,
            'staffList' => $staffList,
            'actions' => $actions,
        ]);
    }

    private function activeAdminCount(): int
    {
        return User::query()
            ->where('role', User::ROLE_ADMIN)
            ->where('is_active', true)
            ->count();
    }
}
