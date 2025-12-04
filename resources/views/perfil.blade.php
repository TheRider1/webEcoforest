@extends('layout')

@section('content')


    
    <h1 class="mb-0">{{ $user['nombre'] ?? 'Usuario' }}</h1>
    <p class="text-muted mb-1">
        {{ $user['correo_Electronico'] ?? 'Sin correo' }}
    </p>
    <p class="text-muted">
        Zona: {{ $user['zona'] ?? 'N/A' }} · Rol: {{ $user['rol'] ?? 'N/A' }} · UID: {{ $uid }}
    </p>

    {{--  Botón para descargar el perfil en PDF --}}
    <a href="{{ route('perfil.pdf', $uid) }}" class="btn btn-outline-secondary btn-sm mt-2">
        Descargar reporte PDF
    </a>
</div>

<hr>

<h3 class="mb-3">Plantas registradas </h3>

@if(empty($plants))
    <p class="text-muted">Este usuario aún no tiene plantas registradas.</p>
@else
    <div class="row g-3">
        @foreach($plants as $plantId => $plant)
        <div class="col-md-4 col-12">
            <div class="card h-100 border border-success">

                @if(!empty($plant['imagenUrl']))
                    <img src="{{ $plant['imagenUrl'] }}" 
                         class="card-img-top" 
                         style="height:220px; object-fit:cover;">
                @else
                    <img src="https://via.placeholder.com/400x220?text=Sin+imagen" 
                         class="card-img-top">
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
@endif

@endsection
