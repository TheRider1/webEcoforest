@extends('layout')

@section('content')

<h1 class="mb-4">¿Qué es Ecoforest?</h1>

<p class="lead">
  Ecoforest es un sistema inteligente para monitorear cultivos y plantas en tiempo real
  desde cualquier dispositivo. Permite llevar un control digital, preciso y automatizado.
</p>

<hr>
{{-- ========================= --}}
{{--     TARJETA: MISIÓN      --}}
{{-- ========================= --}}
<div class="d-flex justify-content-center">
    <div class="card mb-4 shadow-sm" style="border-left: 6px solid #28a745; border-radius:12px; max-width: 900px; width:100%;">
        <div class="card-body">
            <h3 class="text-success d-flex align-items-center mb-3" style="font-weight:700;">
                <span style="font-size: 28px; margin-right: 10px;"></span> 
                Misión
            </h3>
            <p style="font-size: 17px; line-height:1.6;">
                Brindar una plataforma tecnológica accesible que permita a productores, estudiantes y comunidades 
                monitorear el crecimiento de sus plantas de manera precisa, eficiente y sustentable.
            </p>
        </div>
    </div>
</div>

{{-- ========================= --}}
{{--     TARJETA: VISIÓN       --}}
{{-- ========================= --}}
<div class="d-flex justify-content-center">
    <div class="card mb-4 shadow-sm" style="border-left: 6px solid #1d7c3f; border-radius:12px; max-width: 900px; width:100%;">
        <div class="card-body">
            <h3 class="text-success d-flex align-items-center mb-3" style="font-weight:700;">
                <span style="font-size: 28px; margin-right: 10px;"></span> 
                Visión
            </h3>
            <p style="font-size: 17px; line-height:1.6;">
                Convertirnos en la herramienta líder en monitoreo digital de cultivos, impulsando la innovación, 
                la educación ambiental y la transformación tecnológica en el campo mexicano.
            </p>
        </div>
    </div>
</div>


<hr>

<h3 class="mb-4"> Características principales</h3>
<ul>
  <li>Registro de plantas con fotografía</li>
  <li>Altura, hojas, grosor y total en tiempo real</li>
  <li>Panel web para administradores</li>
  <li>Historial de mediciones completo</li>
  <li>Exportación a PDF</li>
  <li>Chat en tiempo real entre usuarios</li>
</ul>

<hr>

<h3 class="mb-4"> Nuestro equipo</h3>

<div class="row g-4">
    @include('partials.team')
</div>

<a href="/" class="btn btn-success mt-4">Volver</a>

@endsection
