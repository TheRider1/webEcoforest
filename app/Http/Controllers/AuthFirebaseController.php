<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthFirebaseController extends Controller
{
    protected $db;
    protected $apiKey;

    public function __construct()
    {
        // Realtime Database desde Kreait (ya lo usas en DashboardController)
        $this->db = app('firebase.database');

        // API KEY definida en config/services.php → .env
        // 'firebase' => ['web_api_key' => env('FIREBASE_WEB_API_KEY')]
        $this->apiKey = config('services.firebase.web_api_key');
    }

    /**
     * Mostrar formulario de login.
     * Si ya está logueado, lo mandamos directo a su perfil.
     */
    public function showLoginForm(Request $request)
    {
        if ($request->session()->has('firebase_uid')) {
            return redirect()->route('mi.perfil');
        }

        return view('login');
    }

    /**
     * Procesar login contra Firebase Auth (correo + contraseña).
     */
    public function login(Request $request)
    {
        // Validar datos del formulario
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (empty($this->apiKey)) {
            return back()
                ->withErrors(['email' => 'Falta configurar FIREBASE_WEB_API_KEY en el archivo .env'])
                ->withInput();
        }

        // Endpoint de Firebase Auth REST API
        $url = "https://identitytoolkit.googleapis.com/v1/accounts:signInWithPassword?key={$this->apiKey}";

        try {
            $response = Http::post($url, [
                'email'             => $request->input('email'),
                'password'          => $request->input('password'),
                'returnSecureToken' => true,
            ]);
        } catch (\Throwable $e) {
            return back()
                ->withErrors(['email' => 'Error al conectar con Firebase Auth.'])
                ->withInput();
        }

        if (!$response->successful()) {
            $message = 'Correo o contraseña incorrectos.';

            $data = $response->json();
            if (!empty($data['error']['message'])) {
                switch ($data['error']['message']) {
                    case 'EMAIL_NOT_FOUND':
                    case 'INVALID_PASSWORD':
                        $message = 'Correo o contraseña incorrectos.';
                        break;
                    case 'USER_DISABLED':
                        $message = 'Esta cuenta ha sido deshabilitada.';
                        break;
                }
            }

            return back()
                ->withErrors(['email' => $message])
                ->withInput();
        }

        $data = $response->json();

        $uid     = $data['localId'] ?? null;   // UID de Firebase
        $idToken = $data['idToken'] ?? null;   // Token de sesión (opcional aquí)

        if (!$uid) {
            return back()
                ->withErrors(['email' => 'No se pudo obtener el usuario desde Firebase.'])
                ->withInput();
        }

        // Leer datos extra del usuario en Realtime Database
        $user = $this->db
            ->getReference('Usuarios_ChildCare/' . $uid)
            ->getValue();

        // Limpiar y regenerar la sesión para más seguridad
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Guardar datos mínimos en sesión
        $request->session()->put('firebase_uid', $uid);
        if ($idToken) {
            $request->session()->put('firebase_id_token', $idToken);
        }

        $request->session()->put('firebase_email', $user['correo_Electronico'] ?? $request->input('email'));
        $request->session()->put('firebase_name', $user['nombre'] ?? null);
        $request->session()->put('firebase_role', $user['rol'] ?? null);

        // Redirigir al perfil personal
        return redirect()->route('mi.perfil');
    }

    /**
     * Cerrar sesión.
     */
    public function logout(Request $request)
    {
        // Borrar todo lo relacionado al usuario
        $request->session()->forget([
            'firebase_uid',
            'firebase_id_token',
            'firebase_email',
            'firebase_name',
            'firebase_role',
        ]);

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Volver al login con mensaje
        return redirect()->route('login')->with('status', 'Sesión cerrada correctamente.');
    }

    /**
     * Ver el perfil del usuario logueado (usando el UID guardado en la sesión).
     */
    public function miPerfil(Request $request)
    {
        $uid = $request->session()->get('firebase_uid');

        if (!$uid) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Primero debes iniciar sesión.']);
        }

        // Leer datos desde Realtime Database
        $user = $this->db
            ->getReference('Usuarios_ChildCare/' . $uid)
            ->getValue();

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'No se encontró información de este usuario en la base de datos.']);
        }

        // Reusar la misma vista de perfil que ya tienes
        return view('perfil', [
            'uid'    => $uid,
            'user'   => $user,
            'plants' => $user['plantas'] ?? [],
        ]);
    }
}
