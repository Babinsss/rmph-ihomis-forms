<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class AuthAndAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_admin_and_six_staff_with_default_password(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 7);
        $admin = User::query()->where('username', 'admin')->first();
        $this->assertNotNull($admin);
        $this->assertTrue($admin->isAdmin());
        $this->assertTrue(Hash::check('rmph2026', $admin->password));

        $clerk = User::query()->where('username', 'malejaga')->first();
        $this->assertNotNull($clerk);
        $this->assertSame('MARY ROSE A. ALEJAGA', $clerk->name);
        $this->assertFalse($clerk->isAdmin());
        $this->assertTrue(Hash::check('rmph2026', $clerk->password));
    }

    public function test_login_logout_and_deactivated_account_handling(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Wrong password logs login_failed
        $this->post('/login', [
            'username' => 'malejaga',
            'password' => 'wrongpw',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['action' => 'login_failed', 'username' => 'malejaga']);

        // Valid login
        $this->post('/login', [
            'username' => 'MALEJAGA',
            'password' => 'rmph2026',
        ])->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('audit_logs', ['action' => 'login', 'username' => 'malejaga']);

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseHas('audit_logs', ['action' => 'logout', 'username' => 'malejaga']);

        // Deactivated account cannot login
        User::query()->where('username', 'malejaga')->update(['is_active' => false]);
        $this->post('/login', [
            'username' => 'malejaga',
            'password' => 'rmph2026',
        ])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_clerk_can_edit_credentials_but_name_is_locked(): void
    {
        $clerk = User::factory()->create([
            'username' => 'rbabela',
            'name' => 'ROGIE R. BABELA',
            'password' => 'rmph2026',
        ]);

        // Attempt to change name via account update — name must remain unchanged
        $this->actingAs($clerk)->put('/account', [
            'name' => 'SOMEONE ELSE',
            'username' => 'rogie_b',
            'email' => 'rogie@rmph.gov.ph',
        ])->assertRedirect();

        $clerk->refresh();
        $this->assertSame('rogie_b', $clerk->username);
        $this->assertSame('rogie@rmph.gov.ph', $clerk->email);
        $this->assertSame('ROGIE R. BABELA', $clerk->name);

        // Change password
        $this->actingAs($clerk)->put('/account/password', [
            'current_password' => 'rmph2026',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertRedirect();

        $clerk->refresh();
        $this->assertTrue(Hash::check('newsecret123', $clerk->password));
        $this->assertDatabaseHas('audit_logs', ['action' => 'password_changed', 'user_id' => $clerk->id]);
    }

    public function test_export_xlsx_forces_authenticated_staff_name_and_logs_audit(): void
    {
        config(['ihomis.db_mode' => 'demo']);
        $clerk = User::factory()->create([
            'username' => 'pdaliva',
            'name' => 'PRENCEES L. DALIVA',
        ]);

        $res = $this->actingAs($clerk)->postJson('/api/export/xlsx', [
            'hospital_number' => '000000000131506',
            'last_name' => 'JOSEPH',
            'first_name' => 'JEE ANTONETTE',
            'admitting_staff' => 'SPOOFED CLERK',
        ]);
        $res->assertStatus(200);

        $tmp = tempnam(sys_get_temp_dir(), 'rmph_auth_').'.xlsx';
        file_put_contents($tmp, $res->getContent());
        try {
            $spreadsheet = IOFactory::load($tmp);
            $this->assertSame('PRENCEES L. DALIVA', $spreadsheet->getSheetByName('INPUT')->getCell('B11')->getValue());
        } finally {
            @unlink($tmp);
        }

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'export_xlsx',
            'user_id' => $clerk->id,
            'staff_name' => 'PRENCEES L. DALIVA',
            'hospital_number' => '000000000131506',
        ]);

        // Print audit endpoint
        $this->actingAs($clerk)->postJson('/api/audit/print', [
            'mode' => 'packet',
            'form_tab' => 'ALL',
            'hospital_number' => '000000000131506',
            'patient_name' => 'JEE ANTONETTE B. JOSEPH',
        ])->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'print_packet',
            'user_id' => $clerk->id,
            'hospital_number' => '000000000131506',
        ]);
    }

    public function test_admin_permissions_staff_management_and_audit_logs(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::query()->where('username', 'admin')->firstOrFail();
        $clerk = User::query()->where('username', 'jmedina')->firstOrFail();

        // Clerk is blocked from admin pages
        $this->actingAs($clerk)->get('/admin/staff')->assertStatus(403);
        $this->actingAs($clerk)->get('/admin/audit-logs')->assertStatus(403);

        // Admin creates a new staff member with default password
        $this->actingAs($admin)->post('/admin/staff', [
            'name' => 'juan s. dela cruz',
            'username' => 'JDelaCruz',
            'role' => 'clerk',
        ])->assertRedirect();

        $created = User::query()->where('username', 'jdelacruz')->first();
        $this->assertNotNull($created);
        $this->assertSame('JUAN S. DELA CRUZ', $created->name);
        $this->assertTrue(Hash::check('rmph2026', $created->password));

        // Admin cannot deactivate self
        $this->actingAs($admin)->patch("/admin/staff/{$admin->id}/toggle-active")
            ->assertSessionHas('error');
        $this->assertTrue($admin->fresh()->is_active);

        // Admin can deactivate and reset password for clerk
        $this->actingAs($admin)->patch("/admin/staff/{$created->id}/toggle-active")->assertRedirect();
        $this->assertFalse($created->fresh()->is_active);

        $created->update(['password' => 'changed123']);
        $this->actingAs($admin)->post("/admin/staff/{$created->id}/reset-password")->assertRedirect();
        $this->assertTrue(Hash::check('rmph2026', $created->fresh()->password));

        // Admin can view audit logs
        $this->assertGreaterThan(0, AuditLog::query()->count());
        $this->actingAs($admin)->get('/admin/audit-logs?action=staff_created')
            ->assertOk();
    }
}
