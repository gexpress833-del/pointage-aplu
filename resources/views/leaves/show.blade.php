@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détails du congé</h1>
    <p><strong>Agent:</strong> {{ $leave->agent->nom ?? '—' }}</p>
    <p><strong>Début:</strong> {{ $leave->start_date }}</p>
    <p><strong>Fin:</strong> {{ $leave->end_date }}</p>
    <p><strong>Type:</strong> {{ $leave->type }}</p>
    <p><strong>Statut:</strong> {{ $leave->status }}</p>
    <p><strong>Motif:</strong> {{ $leave->reason }}</p>
</div>
@endsection
