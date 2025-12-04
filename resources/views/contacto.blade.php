@extends('layout')

@section('content')

<h1 class="mb-4">Contáctanos</h1>

<div class="row mb-5">

    <div class="col-md-6">
        <h4>Información general</h4>
        <p><strong>Correo:</strong> ecoforestpanel@gmail.com</p>
        <p><strong>Teléfono:</strong> +52 961 000 0000</p>
        <p><strong>Dirección:</strong> Chiapas, México</p>
        <p><strong>WhatsApp:</strong>
            <a href="https://wa.me/529610000000" class="btn btn-success btn-sm" target="_blank">Enviar mensaje</a>
        </p>
    </div>

    <div class="col-md-6">
        <h4>Ubicación</h4>
        <iframe src="https://maps.google.com/maps?q=Chiapas&t=&z=13&ie=UTF8&iwloc=&output=embed"
                class="rounded border" width="100%" height="260"></iframe>
    </div>

</div>

<h3 class="mb-4">Nuestro equipo</h3>

<div class="row g-4">
    @include('partials.team')
</div>

<a href="/" class="btn btn-success mt-4">Volver</a>

@endsection
