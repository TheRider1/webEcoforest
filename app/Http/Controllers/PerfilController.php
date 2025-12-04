<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class PerfilController extends Controller
{
    protected $db;

    public function __construct()
    {
        // Conexión a Firebase (ya configurada con kreait)
        $this->db = app('firebase.database');
    }

    // 👇 Ver perfil en pantalla
    public function show($uid)
    {
        // Leer un solo usuario por su UID
        $user = $this->db
            ->getReference('Usuarios_ChildCare/'.$uid)
            ->getValue();

        if (!$user) {
            abort(404, 'Usuario no encontrado');
        }

        return view('perfil', [
            'uid'    => $uid,
            'user'   => $user,
            'plants' => $user['plantas'] ?? [],
        ]);
    }

    // 👇 Descargar perfil en PDF
    public function pdf($uid)
    {
        $user = $this->db
            ->getReference('Usuarios_ChildCare/'.$uid)
            ->getValue();

        if (!$user) {
            abort(404, 'Usuario no encontrado');
        }

        $plants = $user['plantas'] ?? [];

        $pdf = Pdf::loadView('perfil_pdf', [
            'uid'    => $uid,
            'user'   => $user,
            'plants' => $plants,
        ]);

        return $pdf->download("perfil_{$uid}.pdf");
    }
}
