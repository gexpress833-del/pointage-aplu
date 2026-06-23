@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Gestion des congés</h1>
    @if(auth()->user()->isAdmin() || auth()->user()->isRh() || auth()->user()->isCabinetAdmin())
        <a href="{{ route('leaves.create') }}" class="btn btn-primary">Nouveau congé</a>
    @endif

    <table class="table mt-3">
        <thead>
            <tr>
                <th>Agent</th>
                <th>Début</th>
                <th>Fin</th>
                <th>Type</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($leaves as $leave)
            <tr>
                <td>{{ $leave->agent->nom ?? '—' }}</td>
                <td>{{ $leave->start_date }}</td>
                <td>{{ $leave->end_date }}</td>
                <td>{{ $leave->type }}</td>
                <td>{{ $leave->status }}</td>
                <td>
                    <a href="{{ route('leaves.show', $leave) }}" class="btn btn-sm btn-secondary">Voir</a>
                    <form action="{{ route('leaves.approve', $leave) }}" method="POST" style="display:inline">
                        @csrf
                        <button class="btn btn-sm btn-success">Approuver</button>
                    </form>
                    <form action="{{ route('leaves.reject', $leave) }}" method="POST" style="display:inline">
                        @csrf
                        <button class="btn btn-sm btn-danger">Rejeter</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $leaves->links() }}
</div>
@endsection
