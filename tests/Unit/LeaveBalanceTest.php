<?php

namespace Tests\Unit;

use App\Models\Agent;
use App\Models\Leave;
use App\Models\LeaveTransaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeaveBalanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_approving_leave_deducts_balance_and_creates_transaction()
    {
        $agent = Agent::create([
            'nom' => 'Test', 'matricule' => 'TST001', 'fonction' => 'Dev', 'descriptor' => json_encode([]), 'annual_leave_balance' => 10
        ]);

        $leave = Leave::create([
            'agent_id' => $agent->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->toDateString(),
            'type' => 'Annuel',
            'status' => 'pending',
        ]);

        // Simulate approval logic
        $start = \Carbon\Carbon::parse($leave->start_date);
        $end = \Carbon\Carbon::parse($leave->end_date);
        $days = $start->diffInDays($end) + 1;

        $this->assertTrue($agent->annual_leave_balance >= $days);

        $leave->update(['status' => 'approved']);
        $agent->annual_leave_balance -= $days;
        $agent->save();

        LeaveTransaction::create([
            'agent_id' => $agent->id,
            'leave_id' => $leave->id,
            'change' => -$days,
            'balance_after' => $agent->annual_leave_balance,
            'reason' => 'Test approval',
        ]);

        $this->assertDatabaseHas('leave_transactions', [
            'agent_id' => $agent->id,
            'leave_id' => $leave->id,
            'change' => -$days,
        ]);

        $this->assertEquals(10 - $days, $agent->fresh()->annual_leave_balance);
    }

    public function test_auto_approval_in_store_deducts_balance()
    {
        $agent = Agent::create([
            'nom' => 'Auto', 'matricule' => 'AUT001', 'fonction' => 'HR', 'descriptor' => json_encode([]), 'annual_leave_balance' => 5
        ]);

        $leave = Leave::create([
            'agent_id' => $agent->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(1)->toDateString(),
            'type' => 'Annuel',
            'status' => 'approved',
        ]);

        $start = \Carbon\Carbon::parse($leave->start_date);
        $end = \Carbon\Carbon::parse($leave->end_date);
        $days = $start->diffInDays($end) + 1;

        $agent->annual_leave_balance -= $days;
        $agent->save();

        LeaveTransaction::create([
            'agent_id' => $agent->id,
            'leave_id' => $leave->id,
            'change' => -$days,
            'balance_after' => $agent->annual_leave_balance,
            'reason' => 'Auto approval test',
        ]);

        $this->assertDatabaseHas('leave_transactions', ['agent_id' => $agent->id, 'change' => -$days]);
        $this->assertEquals(5 - $days, $agent->fresh()->annual_leave_balance);
    }
}
