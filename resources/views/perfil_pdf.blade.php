<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Perfil {{ $user['nombre'] ?? '' }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h1, h2, h3 { margin: 0 0 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #444; padding: 5px; font-size: 11px; }
        th { background: #e0e0e0; }
    </style>
</head>
<body>
    <h1>Ecoforest - Perfil de usuario</h1>
    <h2>{{ $user['nombre'] ?? 'Usuario' }}</h2>

    <p><strong>UID:</strong> {{ $uid }}</p>
    <p><strong>Correo:</strong> {{ $user['correo_Electronico'] ?? 'Sin correo' }}</p>
    <p><strong>Zona:</strong> {{ $user['zona'] ?? 'N/A' }}</p>
    <p><strong>Rol:</strong> {{ $user['rol'] ?? 'N/A' }}</p>

    <h3>Plantas registradas</h3>

    @if(empty($plants))
        <p>Este usuario no tiene plantas registradas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Altura (cm)</th>
                    <th>Hojas</th>
                    <th>Grosor (cm)</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($plants as $plant)
                    <tr>
                        <td>{{ $plant['nombre'] ?? '' }}</td>
                        <td>{{ $plant['altura_cm'] ?? '' }}</td>
                        <td>{{ $plant['hojas'] ?? '' }}</td>
                        <td>{{ $plant['grosor_cm'] ?? '' }}</td>
                        <td>{{ $plant['total'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <p style="margin-top: 20px;">Generado el {{ now()->format('d/m/Y H:i') }}</p>
</body>
</html>
