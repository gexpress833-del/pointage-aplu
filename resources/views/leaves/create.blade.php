@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Demande de congé</h1>
    <form action="{{ route('leaves.store') }}" method="POST">
        @csrf
        @if(isset($selectedAgent) && $selectedAgent)
            <div class="form-group">
                <label>Agent</label>
                <div class="p-2 border rounded">{{ $selectedAgent->nom_complet ?? $selectedAgent->nom }} — solde: <strong>{{ $selectedAgent->annual_leave_balance ?? 'N/A' }} jours</strong></div>
                <input type="hidden" name="agent_id" value="{{ $selectedAgent->id }}">
            </div>
        @else
            <div class="form-group">
                <label>Agent</label>
                <select name="agent_id" class="form-control">
                    @foreach($agents as $agent)
                        <option value="{{ $agent->id }}">{{ $agent->nom ?? $agent->id }} — solde: {{ $agent->annual_leave_balance ?? 'N/A' }} jours</option>
                    @endforeach
                </select>
            </div>
        @endif
        <div class="form-group">
            <label>Début</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Fin</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Type</label>
            <input type="text" name="type" class="form-control">
        </div>
        <div class="form-group">
            <label>Motif</label>
            <textarea name="reason" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary">Envoyer</button>
    </form>
</div>
@endsection
