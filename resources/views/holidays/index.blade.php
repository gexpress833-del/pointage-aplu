@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Jours fériés</h1>
    <a href="{{ route('holidays.create') }}" class="btn btn-primary">Ajouter</a>
    <table class="table mt-3">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Date</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @foreach($holidays as $h)
            <tr>
                <td>{{ $h->name }}</td>
                <td>{{ $h->date }}</td>
                <td>{{ $h->description }}</td>
                <td>
                    <form action="{{ route('holidays.destroy', $h) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $holidays->links() }}
</div>
@endsection
