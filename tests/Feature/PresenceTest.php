<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\Presence;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PresenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_presences(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = Agent::factory()->create();
        Presence::factory()->create(['agent_id' => $agent->id]);

        $response = $this->actingAs($admin)
            ->get('/presences');

        $response->assertStatus(200);
    }

    public function test_rh_can_only_view_administrative_presences(): void
    {
        $rh = User::factory()->create(['role' => 'rh']);
        $cabinetAgent = Agent::factory()->create(['cabinet' => 'president']);
        $adminAgent = Agent::factory()->create(['cabinet' => null]);
        
        Presence::factory()->create(['agent_id' => $cabinetAgent->id]);
        Presence::factory()->create(['agent_id' => $adminAgent->id]);

        $response = $this->actingAs($rh)
            ->get('/presences');

        $response->assertStatus(200);
        $presences = $response->viewData('presences');
        $this->assertCount(1, $presences);
        $this->assertEquals($adminAgent->id, $presences->first()->agent_id);
    }

    public function test_pointage_requires_kiosk_session(): void
    {
        $agent = Agent::factory()->create();

        $response = $this->post('/api/pointage', [
            'agent_id' => $agent->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_pointage_creates_arrival_record(): void
    {
        $agent = Agent::factory()->create();
        
        $this->withSession(['pointage_kiosk_active' => true])
            ->post('/api/pointage', [
                'agent_id' => $agent->id,
            ])
            ->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'type' => 'arrivee',
            ]);

        $this->assertDatabaseHas('presences', [
            'agent_id' => $agent->id,
            'date' => Carbon::today()->toDateString(),
        ]);
    }

    public function test_pointage_creates_departure_record(): void
    {
        $agent = Agent::factory()->create();
        Presence::factory()->create([
            'agent_id' => $agent->id,
            'date' => Carbon::today()->toDateString(),
            'heure_arrivee' => '08:00:00',
        ]);

        $this->withSession(['pointage_kiosk_active' => true])
            ->post('/api/pointage', [
                'agent_id' => $agent->id,
            ])
            ->assertStatus(200)
            ->assertJson([
                'ok' => true,
                'type' => 'depart',
            ]);

        $presence = Presence::where('agent_id', $agent->id)
            ->where('date', Carbon::today()->toDateString())
            ->first();
        
        $this->assertNotNull($presence->heure_depart);
    }
}
