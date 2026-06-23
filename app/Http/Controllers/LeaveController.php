<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Agent;
use App\Models\Setting;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index()
    {
        $leaves = Leave::with('agent')->orderBy('start_date', 'desc')->paginate(25);
        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $user = auth()->user();
        if (! ($user->isAdmin() || $user->isRh() || $user->isCabinetAdmin())) {
            abort(403);
        }

        $agents = Agent::orderBy('nom')->get();
        $selectedAgent = null;
        if (request()->has('agent_id')) {
            $selectedAgent = Agent::find(request()->get('agent_id'));
        }
        return view('leaves.create', compact('agents', 'selectedAgent'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        if (! ($user->isAdmin() || $user->isRh() || $user->isCabinetAdmin())) {
            abort(403);
        }

        $data = $request->validate([
            'agent_id' => 'required|exists:agents,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'nullable|string',
            'reason' => 'nullable|string',
        ]);

        $leave = Leave::create($data);

        // Auto-approval si configuré
        if (Setting::get('auto_approve_leaves', '0') === '1') {
            $agent = $leave->agent;
            $start = \Carbon\Carbon::parse($leave->start_date);
            $end = \Carbon\Carbon::parse($leave->end_date);
            $days = $start->diffInDays($end) + 1;
            if ($agent->annual_leave_balance >= $days) {
                $leave->update(['status' => 'approved']);
                $agent->annual_leave_balance = max(0, $agent->annual_leave_balance - $days);
                $agent->save();
            }
        }

        return redirect()->route('leaves.index')->with('success', 'Congé créé.');
    }

    public function show(Leave $leave)
    {
        $leave->load('agent');
        return view('leaves.show', compact('leave'));
    }

    public function update(Request $request, Leave $leave)
    {
        $data = $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'type' => 'nullable|string',
            'reason' => 'nullable|string',
            'status' => 'nullable|in:pending,approved,rejected',
        ]);

        $leave->update($data);
        return redirect()->route('leaves.index')->with('success', 'Congé mis à jour.');
    }

    public function destroy(Leave $leave)
    {
        $agent = $leave->agent;
        if ($leave->status === 'approved') {
            $start = \Carbon\Carbon::parse($leave->start_date);
            $end = \Carbon\Carbon::parse($leave->end_date);
            $days = $start->diffInDays($end) + 1;
            $agent->annual_leave_balance += $days;
            $agent->save();
            \App\Models\LeaveTransaction::create([
                'agent_id' => $agent->id,
                'leave_id' => $leave->id,
                'change' => $days,
                'balance_after' => $agent->annual_leave_balance,
                'reason' => 'Remboursement suite suppression congé approuvé',
                'performed_by' => auth()->id(),
            ]);
        }

        $leave->delete();
        return redirect()->route('leaves.index')->with('success', 'Congé supprimé.');
    }

    public function approve(Leave $leave)
    {
        $agent = $leave->agent;
        $start = \Carbon\Carbon::parse($leave->start_date);
        $end = \Carbon\Carbon::parse($leave->end_date);
        $days = $start->diffInDays($end) + 1;

        if ($agent->annual_leave_balance < $days) {
            return redirect()->back()->with('error', "Solde insuffisant (solde: {$agent->annual_leave_balance}, requis: {$days}).");
        }

        $leave->update(['status' => 'approved']);
        $agent->annual_leave_balance = max(0, $agent->annual_leave_balance - $days);
        $agent->save();

        // Enregistrer transaction d'audit
        \App\Models\LeaveTransaction::create([
            'agent_id' => $agent->id,
            'leave_id' => $leave->id,
            'change' => -$days,
            'balance_after' => $agent->annual_leave_balance,
            'reason' => 'Approvisionnement congé approuvé',
            'performed_by' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Congé approuvé et solde mis à jour.');
    }

    public function reject(Leave $leave)
    {
        $leave->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Congé rejeté.');
    }
}
