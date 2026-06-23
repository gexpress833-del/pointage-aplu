<?php

namespace Tests\Feature;

use App\Models\Agent;
use App\Models\Leave;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_all_leaves(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = Agent::factory()->create();
        Leave::factory()->create(['agent_id' => $agent->id]);

        $response = $this->actingAs($admin)
            ->get('/conges');

        $response->assertStatus(200);
    }

    public function test_admin_can_create_leave(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = Agent::factory()->create();

        $response = $this->actingAs($admin)
            ->post('/conges', [
                'agent_id' => $agent->id,
                'start_date' => Carbon::tomorrow()->toDateString(),
                'end_date' => Carbon::tomorrow()->addDays(2)->toDateString(),
                'type' => 'Annuel',
                'reason' => 'Vacances',
            ]);

        $response->assertRedirect('/conges');
        $this->assertDatabaseHas('leaves', [
            'agent_id' => $agent->id,
            'status' => 'pending',
        ]);
    }

    public function test_leave_can_be_approved(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = Agent::factory()->create(['annual_leave_balance' => 10]);
        $leave = Leave::factory()->create([
            'agent_id' => $agent->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->toDateString(),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->post("/conges/{$leave->id}/approve");

        $response->assertRedirect();
        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'approved',
        ]);
        
        $agent->refresh();
        $this->assertEquals(9, $agent->annual_leave_balance);
    }

    public function test_leave_can_be_rejected(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = Agent::factory()->create(['annual_leave_balance' => 10]);
        $leave = Leave::factory()->create([
            'agent_id' => $agent->id,
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->post("/conges/{$leave->id}/reject");

        $response->assertRedirect();
        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'rejected',
        ]);
        
        $agent->refresh();
        $this->assertEquals(10, $agent->annual_leave_balance);
    }

    public function test_cannot_approve_leave_with_insufficient_balance(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $agent = Agent::factory()->create(['annual_leave_balance' => 1]);
        $leave = Leave::factory()->create([
            'agent_id' => $agent->id,
            'start_date' => Carbon::tomorrow()->toDateString(),
            'end_date' => Carbon::tomorrow()->addDays(5)->toDateString(),
            'status' => 'pending',
        ]);

        $response = $this->actingAs($admin)
            ->post("/conges/{$leave->id}/approve");

        $response->assertSessionHasErrors();
        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'pending',
        ]);
    }
}
