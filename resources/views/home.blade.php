@extends('layout')

@section('content')

<div class="d-flex justify-content-center mb-5">
    <div id="carouselEco" class="carousel slide shadow-sm rounded" 
         style="max-width: 1100px; width:100%;" 
         data-bs-ride="carousel" data-bs-interval="4000">
        
        <div class="carousel-inner">

            <div class="carousel-item active">
                <img src="/images/carrucel/img1.jpeg" 
                     class="d-block w-100" 
                     style="height:420px; object-fit:cover; border-radius:12px;">
                <div class="carousel-caption bg-dark bg-opacity-50 p-2 rounded">
                    Monitorea tus cultivos en tiempo real
                </div>
            </div>

            <div class="carousel-item">
                <img src="/images/carrucel/img2.jpeg" 
                     class="d-block w-100" 
                     style="height:420px; object-fit:cover; border-radius:12px;">
                <div class="carousel-caption bg-dark bg-opacity-50 p-2 rounded">
                    Datos precisos desde cualquier dispositivo
                </div>
            </div>

            <div class="carousel-item">
                <img src="/images/carrucel/img3.jpeg" 
                     class="d-block w-100" 
                     style="height:420px; object-fit:cover; border-radius:12px;">
                <div class="carousel-caption bg-dark bg-opacity-50 p-2 rounded">
                    Control inteligente para tus plantas
                </div>
            </div>

        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselEco" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>

        <button class="carousel-control-next" type="button" data-bs-target="#carouselEco" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>

    </div>
</div>


{{-- ============================== --}}
{{--        TEXTO DE BIENVENIDA     --}}
{{-- ============================== --}}
<div class="text-center mb-5" style="max-width: 900px; margin: auto;">
    <h1 class="mb-3">Bienvenido a Ecoforest</h1>
    <p class="lead">
        La plataforma inteligente para monitorear el crecimiento de tus plantas 
        de manera sencilla, precisa y en tiempo real.
    </p>
</div>

@endsection
