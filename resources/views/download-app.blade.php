@extends('layout')

@section('content')
<div class="container d-flex justify-content-center">
    <div class="col-md-8">

        <div class="card shadow-lg mt-5 border-0">

            <div class="card-header bg-success text-white text-center py-3">
                <h3 class="mb-0">Descargar Aplicación EcoForest </h3>
            </div>

            <div class="card-body text-center">

                <p class="lead mt-3 mb-4">
                    Instala la aplicación oficial de <strong>EcoForest</strong> y gestiona tus plantas, sensores y mediciones desde tu celular.
                </p>

                <!-- Imagen previa de la app (opcional) -->
                <img src="/images/app-preview.png" class="img-fluid rounded shadow-sm mb-4"
                     style="max-height: 260px; object-fit: cover;" alt="Vista previa App">

                <!-- Botón de descarga -->
                <a href="{{ asset('storage/app-release.apk') }}" 
                   class="btn btn-success btn-lg px-4 py-2 shadow-sm mb-4">
                    Descargar APK
                </a>

                <hr class="my-4">

                <!-- QR para descargar la app -->
                <h5 class="text-success mb-3">Escanea el código QR para descargar</h5>

                <div class="d-flex justify-content-center mb-4">
                    <img src="/images/qr-app.png" 
                         class="rounded shadow" 
                         style="width: 220px; height: 220px; object-fit: contain;"
                         alt="QR de descarga">
                </div>

                <p class="text-muted">
                    Si tienes problemas para instalar la aplicación, por favor contáctanos:
                    <br>
                    <a href="mailto:soporte@ecoforest.com">soporte@ecoforest.com</a>
                </p>
            </div>
        </div>

    </div>
</div>
@endsection
