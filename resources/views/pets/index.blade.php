@extends('layouts.app')

@section('title', 'Listado de Mascotas')

@section('content')
<div class="card">
    <h2>🐶 Directorio de Mascotas</h2>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

   <div class="actions">
    <a href="{{ route('pets.create') }}" class="btn">➕ Registrar Nueva Mascota</a>
</div>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="{{ route('pets.index') }}">
        <div class="form-group">
            <label>Filtrar por especie:</label>
            <input
                type="text"
                name="buscar"
                placeholder="Ej. Gato, Perro, Loro"
                value="{{ request('buscar') }}"
            >
        </div>

        <button type="submit" class="btn">Buscar</button>
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">Limpiar</a>
    </form>
</div>

<table class="table">

    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Edad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pets as $pet)
                <tr>
                    <td>{{ $pet->id }}</td>
                    <td>{{ $pet->name }}</td>
                    <td>{{ $pet->species }}</td>
                    <td>{{ $pet->age }} años</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px;">
        {{ $pets->appends(request()->query())->links() }}
    </div>
</div>
@endsection