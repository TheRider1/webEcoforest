@extends('layout')

@section('content')

<h1 class="mb-4">Reportes generales 📊</h1>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h5>Total de usuarios</h5>
                <h2>{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm text-center">
            <div class="card-body">
                <h5>Total de plantas registradas</h5>
                <h2>{{ $totalPlants }}</h2>
            </div>
        </div>
    </div>
</div>

<h3 class="mt-4 mb-3">Plantas por zona</h3>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Zona</th>
            <th>Usuarios</th>
            <th>Plantas</th>
        </tr>
    </thead>
    <tbody>
        @foreach($plantsByZone as $zona => $plantCount)
            <tr>
                <td>{{ $zona }}</td>
                <td>{{ $usersByZone[$zona] ?? 0 }}</td>
                <td>{{ $plantCount }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h3 class="mt-4 mb-3">Top 5 usuarios con más plantas</h3>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>UID</th>
            <th>Cantidad de plantas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($topUsers as $user)
            <tr>
                <td>{{ $user['nombre'] }}</td>
                <td>{{ $user['uid'] }}</td>
                <td>{{ $user['plantas'] }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="3" class="text-muted">No hay datos suficientes.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<a href="/dashboard" class="btn btn-success mt-3">Volver al dashboard</a>

@endsection
