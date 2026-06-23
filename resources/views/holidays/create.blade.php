@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Ajouter un jour férié</h1>
    <form action="{{ route('holidays.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <button class="btn btn-primary">Ajouter</button>
    </form>
</div>
@endsection
