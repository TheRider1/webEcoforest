<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ChatController extends Controller
{
    protected $db;

    public function __construct()
    {
        // Usamos el mismo Firebase Realtime Database que en los otros controladores
        $this->db = app('firebase.database');
    }

    /**
     * Página principal del chat grupal.
     */
    public function index(Request $request)
    {
        $uid = $request->session()->get('firebase_uid');

        // Si no hay sesión, no puede usar el chat
        if (!$uid) {
            return redirect()->route('login')->withErrors([
                'email' => 'Primero debes iniciar sesión para usar el chat grupal.',
            ]);
        }

        // 👉 Leemos TODO Chat_Global SIN orderByChild para evitar el error de índice
        $messages = $this->db
            ->getReference('Chat_Global')
            ->getValue();

        // Aseguramos que sea array
        if (!is_array($messages)) {
            $messages = [];
        }

        // Ordenar por fecha (created_at) en PHP
        uasort($messages, function ($a, $b) {
            return ($a['created_at'] ?? 0) <=> ($b['created_at'] ?? 0);
        });

        // Opcional: quedarnos solo con los últimos 50 mensajes
        if (count($messages) > 50) {
            $messages = array_slice($messages, -50, 50, true);
        }

        return view('chat', [
            'messages' => $messages,
        ]);
    }

    /**
     * Enviar mensaje al chat.
     */
    public function send(Request $request)
    {
        $uid = $request->session()->get('firebase_uid');

        if (!$uid) {
            return redirect()->route('login')->withErrors([
                'email' => 'Primero debes iniciar sesión para usar el chat grupal.',
            ]);
        }

        $request->validate([
            'mensaje' => ['required', 'string', 'max:500'],
        ]);

        $nombre = $request->session()->get('firebase_name') ?? 'Usuario';
        $email  = $request->session()->get('firebase_email') ?? null;

        // Intentamos leer la zona del usuario (si existe en la BD)
        $zona = $this->db
            ->getReference('Usuarios_ChildCare/' . $uid . '/zona')
            ->getValue();

        $data = [
            'uid'        => $uid,
            'nombre'     => $nombre,
            'email'      => $email,
            'zona'       => $zona ?? null,
            'mensaje'    => $request->input('mensaje'),
            'created_at' => now()->timestamp, // segundos
        ];

        // Guardamos en Chat_Global
        $this->db
            ->getReference('Chat_Global')
            ->push($data);

        return redirect()->route('chat');
    }
}
