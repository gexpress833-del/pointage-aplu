<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_agents_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Agent::factory()->count(3)->create();

        $response = $this->actingAs($admin)
            ->get('/agents');

        $response->assertStatus(200);
        $response->assertViewHas('agents');
    }

    public function test_rh_can_view_administrative_agents_only(): void
    {
        $rh = User::factory()->create(['role' => 'rh']);
        Agent::factory()->create(['cabinet' => 'president']);
        Agent::factory()->create(['cabinet' => null]);

        $response = $this->actingAs($rh)
            ->get('/agents');

        $response->assertStatus(200);
        $agents = $response->viewData('agents');
        $this->assertCount(1, $agents);
        $this->assertNull($agents->first()->cabinet);
    }

    public function test_cabinet_admin_can_view_their_cabinet_agents_only(): void
    {
        $cabinetAdmin = User::factory()->create([
            'role' => 'cabinet_admin',
            'cabinet' => 'president'
        ]);
        Agent::factory()->create(['cabinet' => 'president']);
        Agent::factory()->create(['cabinet' => 'rapporteur']);
        Agent::factory()->create(['cabinet' => null]);

        $response = $this->actingAs($cabinetAdmin)
            ->get('/agents');

        $response->assertStatus(200);
        $agents = $response->viewData('agents');
        $this->assertCount(1, $agents);
        $this->assertEquals('president', $agents->first()->cabinet);
    }

    public function test_admin_can_create_agent(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->post('/agents', [
                'nom' => 'Test',
                'postnom' => 'Postnom',
                'prenom' => 'Prenom',
                'sexe' => 'M',
                'matricule' => 'MAT001',
                'fonction' => 'Test Function',
                'descriptor' => json_encode(array_fill(0, 128, 0.5)),
                'photo' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            ]);

        $response->assertRedirect('/agents');
        $this->assertDatabaseHas('agents', ['matricule' => 'MAT001']);
    }

    public function test_rh_cannot_create_cabinet_agent(): void
    {
        $rh = User::factory()->create(['role' => 'rh']);

        $response = $this->actingAs($rh)
            ->post('/agents', [
                'nom' => 'Test',
                'postnom' => 'Postnom',
                'prenom' => 'Prenom',
                'sexe' => 'M',
                'matricule' => 'MAT001',
                'fonction' => 'Test Function',
                'cabinet' => 'president',
                'descriptor' => json_encode(array_fill(0, 128, 0.5)),
                'photo' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            ]);

        $response->assertSessionHasErrors('cabinet');
    }

    public function test_cabinet_admin_can_only_create_their_cabinet_agents(): void
    {
        $cabinetAdmin = User::factory()->create([
            'role' => 'cabinet_admin',
            'cabinet' => 'president'
        ]);

        $response = $this->actingAs($cabinetAdmin)
            ->post('/agents', [
                'nom' => 'Test',
                'postnom' => 'Postnom',
                'prenom' => 'Prenom',
                'sexe' => 'M',
                'matricule' => 'MAT001',
                'fonction' => 'Test Function',
                'cabinet' => 'rapporteur',
                'descriptor' => json_encode(array_fill(0, 128, 0.5)),
                'photo' => 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==',
            ]);

        $response->assertSessionHasErrors('cabinet');
    }
}
