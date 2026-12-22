<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FormsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_health_is_public(): void
    {
        config(['ihomis.db_mode' => 'demo']);

        $this->get('/')->assertRedirect('/login');
        $this->getJson('/api/patients/131506')->assertStatus(401);

        $health = $this->getJson('/api/health');
        $health->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('db_mode', 'demo');
    }

    public function test_authenticated_index_lookup_and_export_endpoints(): void
    {
        config(['ihomis.db_mode' => 'demo']);
        $user = User::factory()->create([
            'username' => 'malejaga',
            'name' => 'MARY ROSE A. ALEJAGA',
        ]);

        $res = $this->actingAs($user)->get('/');
        $res->assertStatus(200);
        $res->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('demoPatients', 3)
            ->where('initialHealth.status', 'ok')
            ->where('auth.user.username', 'malejaga')
            ->where('auth.user.name', 'MARY ROSE A. ALEJAGA')
        );

        $lookup = $this->actingAs($user)->getJson('/api/patients/131506');
        $lookup->assertStatus(200)
            ->assertJsonPath('last_name', 'JOSEPH');

        $notFound = $this->actingAs($user)->getJson('/api/patients/000000000000000');
        $notFound->assertStatus(404);

        $export = $this->actingAs($user)->postJson('/api/export/xlsx', [
            'hospital_number' => '000000000131506',
            'last_name' => 'JOSEPH',
            'first_name' => 'JEE ANTONETTE',
            'middle_name' => 'BURGOS',
            'age' => '11 Y/O',
            'sex' => 'FEMALE',
            'civil_status' => 'CHILD',
            'ward_room' => 'PW',
            'birth_date' => '2015-05-10',
            'admitting_staff' => 'SPOOFED NAME',
            'admission_date' => '2026-12-02',
        ]);

        $export->assertStatus(200);
        $this->assertSame(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            $export->headers->get('content-type'),
        );
        $this->assertGreaterThan(5000, strlen($export->getContent()));
    }
}
