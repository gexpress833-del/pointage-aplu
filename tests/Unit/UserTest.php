<?php

namespace Tests\Unit;

use App\Models\User;
use Tests\TestCase;

class UserTest extends TestCase
{
    public function test_user_has_correct_role_methods(): void
    {
        $admin = User::factory()->make(['role' => 'admin']);
        $rh = User::factory()->make(['role' => 'rh']);
        $cabinetAdmin = User::factory()->make(['role' => 'cabinet_admin']);

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($admin->isRh());
        $this->assertFalse($admin->isCabinetAdmin());

        $this->assertFalse($rh->isAdmin());
        $this->assertTrue($rh->isRh());
        $this->assertFalse($rh->isCabinetAdmin());

        $this->assertFalse($cabinetAdmin->isAdmin());
        $this->assertFalse($cabinetAdmin->isRh());
        $this->assertTrue($cabinetAdmin->isCabinetAdmin());
    }

    public function test_scope_agents_returns_all_for_admin(): void
    {
        $admin = User::factory()->make(['role' => 'admin']);
        $query = $admin->query();
        
        $scopedQuery = $admin->scopeAgents($query);
        
        $this->assertEquals($query, $scopedQuery);
    }

    public function test_scope_agents_filters_null_cabinet_for_rh(): void
    {
        $rh = User::factory()->make(['role' => 'rh']);
        $query = \App\Models\Agent::query();
        
        $scopedQuery = $rh->scopeAgents($query);
        
        $this->assertStringContainsString('whereNull', $scopedQuery->toSql());
    }

    public function test_scope_agents_filters_by_cabinet_for_cabinet_admin(): void
    {
        $cabinetAdmin = User::factory()->make([
            'role' => 'cabinet_admin',
            'cabinet' => 'president'
        ]);
        $query = \App\Models\Agent::query();
        
        $scopedQuery = $cabinetAdmin->scopeAgents($query);
        
        $this->assertStringContainsString('where', $scopedQuery->toSql());
    }
}
