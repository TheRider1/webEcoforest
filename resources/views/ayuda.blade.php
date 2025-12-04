@extends('layout')

@section('content')

<h1 class="mb-4">Ayuda de Ecoforest </h1>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h4>¿Cómo usar la página web?</h4>
                <ol class="mt-3">
                    <li><strong>Inicio:</strong> En la portada ves el carrusel y accesos a las secciones principales.</li>
                    <li><strong>Dashboard:</strong> Muestra a todos los usuarios y sus plantas registradas desde la app. 
                        Puedes:
                        <ul>
                            <li>Buscar por nombre, correo o zona.</li>
                            <li>Filtrar por zona o rol.</li>
                            <li>Entrar al perfil de cada usuario.</li>
                            <li>Exportar los datos a CSV (Excel).</li>
                        </ul>
                    </li>
                    <li><strong>Perfiles:</strong> Ves solo las plantas de un usuario y puedes descargar su 
                        <strong>reporte en PDF</strong>.</li>
                    <li><strong>Reportes:</strong> Página con estadísticas, tablas y gráficas de usuarios, zonas y cantidad de plantas.</li>
                    <li><strong>Chat:</strong> Permite dejar mensajes sencillos entre usuarios/profesores (modo demostración).</li>
                    <li><strong>Modo oscuro:</strong> El botón del menú cambia entre modo claro y oscuro, y la página recuerda tu elección.</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card shadow-sm mb-3">
            <div class="card-body">
                <h4>¿Cómo se conecta con la app?</h4>
                <p class="mt-3">
                    La app móvil guarda los usuarios y sus plantas en <strong>Firebase (Realtime Database + Authentication)</strong>.
                    La página web se conecta a esa misma base para:
                </p>
                <ul>
                    <li>Leer los usuarios registrados desde el teléfono.</li>
                    <li>Mostrar las plantas (altura, hojas, grosor, total e imagen).</li>
                    <li>Generar reportes y gráficas sin capturar datos otra vez.</li>
                </ul>
                <p class="mb-0">
                    Ecoforest funciona como un <strong>panel web</strong> para visualizar y analizar la información
                    que se genera en el invernadero real.
                </p>
            </div>
        </div>
    </div>
</div>

<p class="text-muted">
    Para practicar el cuidado de un invernadero de forma divertida, puedes probar el 
    <strong>minijuego</strong> en la sección <a href="/juego">Juego</a>.
</p>

@endsection
