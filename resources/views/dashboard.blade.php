@extends('layout')

@section('content')
<h1 class="mb-4">Usuarios y Plantas </h1>

{{-- Filtros y buscador --}}
<div class="card mb-4">
    <div class="card-body">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Buscar (nombre, correo, zona)</label>
                <input type="text" id="searchInput" class="form-control" placeholder="Escribe para filtrar...">
            </div>
            <div class="col-md-3">
                <label class="form-label">Filtrar por zona</label>
                <select id="zoneFilter" class="form-select">
                    <option value="">Todas</option>
                    @foreach($zones as $zone)
                        <option value="{{ strtolower($zone) }}">{{ $zone }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Filtrar por rol</label>
                <select id="roleFilter" class="form-select">
                    <option value="">Todos</option>
                    @foreach($roles as $role)
                        <option value="{{ $role }}">{{ $role }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 text-md-end">
                <a href="{{ route('reportes') }}" class="btn btn-outline-success w-100 mb-2">
                    Reportes
                </a>
                <a href="{{ route('export.csv') }}" class="btn btn-outline-secondary w-100">
                    Exportar CSV
                </a>
            </div>
        </div>
    </div>
</div>

@if(empty($users))
    <div class="alert alert-info">No hay usuarios registrados.</div>
@endif

@foreach($users as $uid => $user)
<div class="card mb-4 shadow-sm user-card"
     data-nombre="{{ strtolower($user['nombre'] ?? '') }}"
     data-correo="{{ strtolower($user['correo_Electronico'] ?? '') }}"
     data-zona="{{ strtolower($user['zona'] ?? '') }}"
     data-rol="{{ $user['rol'] ?? '' }}">
    <div class="card-body">

        <!-- Info del usuario -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h4 class="mb-0">{{ $user['nombre'] ?? 'Sin nombre' }}</h4>
                <small class="text-muted">
                    {{ $user['correo_Electronico'] ?? 'Sin correo' }} · 
                    Zona: {{ $user['zona'] ?? 'N/A' }} · 
                    Rol: {{ $user['rol'] ?? 'N/A' }}
                </small>
            </div>
        </div>

        <!-- Botón para ver el perfil del usuario -->
        <a href="{{ route('perfil.show', $uid) }}" class="btn btn-success btn-sm mb-3">
            Ver perfil
        </a>

        <!-- Plantas -->
        @if(!empty($user['plantas']))
        <div class="row g-3">
            @foreach($user['plantas'] as $plant)
            <div class="col-md-3">
                <div class="card h-100 border border-success">

                    <!-- Imagen -->
                    @if(!empty($plant['imagenUrl']))
                        <img src="{{ $plant['imagenUrl'] }}" class="card-img-top" style="height:200px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Sin+Imagen" class="card-img-top">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $plant['nombre'] ?? 'Planta' }}</h5>
                        <p class="card-text mb-1"> Altura: {{ $plant['altura_cm'] ?? '-' }} cm</p>
                        <p class="card-text mb-1"> Hojas: {{ $plant['hojas'] ?? '-' }}</p>
                        <p class="card-text mb-1"> Grosor: {{ $plant['grosor_cm'] ?? '-' }} cm</p>
                        <p class="card-text"> Total: <strong>{{ $plant['total'] ?? '-' }}</strong></p>
                    </div>

                </div>
            </div>
            @endforeach
        </div>
        @else
            <p class="text-muted">Este usuario no tiene plantas registradas.</p>
        @endif

    </div>
</div>
@endforeach

{{-- JS para filtros --}}
<script>
document.addEventListener('DOMContentLoaded', function(){
    const searchInput = document.getElementById('searchInput');
    const zoneFilter  = document.getElementById('zoneFilter');
    const roleFilter  = document.getElementById('roleFilter');
    const cards       = document.querySelectorAll('.user-card');

    function applyFilters() {
        const text = (searchInput.value || '').toLowerCase();
        const zone = (zoneFilter.value || '').toLowerCase();
        const role = roleFilter.value || '';

        cards.forEach(card => {
            const nombre = card.dataset.nombre || '';
            const correo = card.dataset.correo || '';
            const zona   = card.dataset.zona   || '';
            const rol    = card.dataset.rol    || '';

            const matchText = !text || nombre.includes(text) || correo.includes(text) || zona.includes(text);
            const matchZone = !zone || zona === zone;
            const matchRole = !role || rol === role;

            card.style.display = (matchText && matchZone && matchRole) ? '' : 'none';
        });
    }

    searchInput.addEventListener('input', applyFilters);
    zoneFilter.addEventListener('change', applyFilters);
    roleFilter.addEventListener('change', applyFilters);
});
</script>

@endsection
