<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class FormsApiTest extends TestCase
{
    public function test_index_and_health(): void
    {
        config(['ihomis.db_mode' => 'demo']);

        $res = $this->get('/');
        $res->assertStatus(200);
        $res->assertInertia(fn (Assert $page) => $page
            ->component('Home')
            ->has('demoPatients', 3)
            ->where('initialHealth.status', 'ok')
        );

        $health = $this->getJson('/api/health');
        $health->assertStatus(200)
            ->assertJsonPath('status', 'ok')
            ->assertJsonPath('db_mode', 'demo');
    }

    public function test_lookup_and_export_endpoints(): void
    {
        config(['ihomis.db_mode' => 'demo']);

        $res = $this->getJson('/api/patients/131506');
        $res->assertStatus(200)
            ->assertJsonPath('last_name', 'JOSEPH');

        $notFound = $this->getJson('/api/patients/000000000000000');
        $notFound->assertStatus(404);

        $export = $this->postJson('/api/export/xlsx', [
            'hospital_number' => '000000000131506',
            'last_name' => 'JOSEPH',
            'first_name' => 'JEE ANTONETTE',
            'middle_name' => 'BURGOS',
            'age' => '11 Y/O',
            'sex' => 'FEMALE',
            'civil_status' => 'CHILD',
            'ward_room' => 'PW',
            'birth_date' => '2015-05-10',
            'admitting_staff' => 'MARY ROSE A. ALEJAGA',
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
