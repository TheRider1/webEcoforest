<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = app('firebase.database');
    }

    public function index()
    {
        $users = $this->db->getReference('Usuarios_ChildCare')->getValue() ?? [];

        // Obtener zonas y roles únicos para los filtros
        $zones = [];
        $roles = [];

        foreach ($users as $user) {
            $zona = $user['zona'] ?? null;
            $rol  = isset($user['rol']) ? (string) $user['rol'] : null;

            if ($zona && !in_array($zona, $zones)) {
                $zones[] = $zona;
            }
            if ($rol !== null && $rol !== '' && !in_array($rol, $roles)) {
                $roles[] = $rol;
            }
        }

        sort($zones);
        sort($roles);

        return view('dashboard', compact('users', 'zones', 'roles'));
    }

    public function reportes()
    {
        $users = $this->db->getReference('Usuarios_ChildCare')->getValue() ?? [];

        $totalUsers   = count($users);
        $totalPlants  = 0;
        $plantsByZone = [];
        $usersByZone  = [];
        $topUsers     = [];

        foreach ($users as $uid => $user) {
            $plantCount = !empty($user['plantas']) ? count($user['plantas']) : 0;
            $totalPlants += $plantCount;

            $zona = $user['zona'] ?? 'Sin zona';

            $usersByZone[$zona]  = ($usersByZone[$zona]  ?? 0) + 1;
            $plantsByZone[$zona] = ($plantsByZone[$zona] ?? 0) + $plantCount;

            $topUsers[] = [
                'uid'     => $uid,
                'nombre'  => $user['nombre'] ?? 'Sin nombre',
                'plantas' => $plantCount,
            ];
        }

        usort($topUsers, fn($a, $b) => $b['plantas'] <=> $a['plantas']);
        $topUsers = array_slice($topUsers, 0, 5);

        return view('reportes', compact(
            'totalUsers',
            'totalPlants',
            'plantsByZone',
            'usersByZone',
            'topUsers'
        ));
    }

    public function exportCsv()
    {
        $users = $this->db->getReference('Usuarios_ChildCare')->getValue() ?? [];

        $response = new StreamedResponse(function () use ($users) {
            $handle = fopen('php://output', 'w');

            // Encabezados
            fputcsv($handle, [
                'uid',
                'nombre',
                'correo',
                'zona',
                'rol',
                'planta_id',
                'planta_nombre',
                'altura_cm',
                'hojas',
                'grosor_cm',
                'total'
            ]);

            foreach ($users as $uid => $user) {
                $nombre = $user['nombre'] ?? '';
                $correo = $user['correo_Electronico'] ?? '';
                $zona   = $user['zona'] ?? '';
                $rol    = $user['rol'] ?? '';

                if (!empty($user['plantas'])) {
                    foreach ($user['plantas'] as $plantId => $plant) {
                        fputcsv($handle, [
                            $uid,
                            $nombre,
                            $correo,
                            $zona,
                            $rol,
                            $plantId,
                            $plant['nombre']      ?? '',
                            $plant['altura_cm']   ?? '',
                            $plant['hojas']       ?? '',
                            $plant['grosor_cm']   ?? '',
                            $plant['total']       ?? '',
                        ]);
                    }
                } else {
                    // Usuario sin plantas
                    fputcsv($handle, [
                        $uid,
                        $nombre,
                        $correo,
                        $zona,
                        $rol,
                        '',
                        '',
                        '',
                        '',
                        '',
                        '',
                    ]);
                }
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="ecoforest_usuarios_plantas.csv"');

        return $response;
    }
}
