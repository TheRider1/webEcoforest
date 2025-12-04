@extends('layout')

@section('content')

<style>
    /* Contenedor del chat */
    #chat-box {
        background: #0b0f0b;
        border: 1px solid #145a32;
        border-radius: .75rem;
    }

    /* Burbujas de mensaje */
    .msg-bubble {
        max-width: 75%;
        padding: .55rem .8rem;
        border-radius: .9rem;
        font-size: 0.95rem;
        line-height: 1.4;
        box-shadow: 0 1px 5px rgba(0,0,0,0.25);
    }

    .msg-bubble.me {
        background:#145a32;
        color:#ffffff;
    }

    .msg-bubble.other {
        background:#f8fff9;
        color:#163020;
        border:1px solid #cde9d6;
    }

    .msg-meta {
        font-size: 0.78rem;
        opacity: .9;
    }

    /* Ajustes para modo oscuro */
    body.dark-mode #chat-box{
        background:#050705;
        border-color:#2e7d32;
    }

    body.dark-mode .msg-bubble.other{
        background:#1e2721;
        color:#e8f5e9;
        border-color:#335c3b;
    }
</style>

<div class="row">
    <div class="col-lg-8 mx-auto">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0">Chat grupal </h2>
            <small class="text-muted">
                Conectado como <strong>{{ session('firebase_name') ?? 'Usuario' }}</strong>
            </small>
        </div>

        @if(session('status'))
            <div class="alert alert-success py-2">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger py-2">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Caja de mensajes --}}
        <div class="card mb-3 shadow-sm" style="height: 420px;">
            <div class="card-body p-3" id="chat-box" style="overflow-y:auto;">
                @if(empty($messages))
                    <p class="text-muted text-center mt-4">
                        Aún no hay mensajes, sé el primero en saludar 👋
                    </p>
                @else
                    @foreach($messages as $msg)
                        @php
                            $isMine = (session('firebase_uid') === ($msg['uid'] ?? null));
                            $fecha  = !empty($msg['created_at'])
                                ? \Carbon\Carbon::createFromTimestamp($msg['created_at'])->format('d/m H:i')
                                : '';
                        @endphp

                        <div class="d-flex mb-2 {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="msg-bubble {{ $isMine ? 'me' : 'other' }}">
                                <div class="msg-meta fw-bold mb-1">
                                    {{ $msg['nombre'] ?? 'Usuario' }}
                                    @if(!empty($msg['zona']))
                                        <span class="text-muted">
                                            · {{ $msg['zona'] }}
                                        </span>
                                    @endif
                                </div>
                                <div class="mb-1">
                                    {{ $msg['mensaje'] ?? '' }}
                                </div>
                                <div class="text-end text-muted msg-meta">
                                    {{ $fecha }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Formulario para enviar mensaje --}}
        <form method="POST" action="{{ route('chat.send') }}">
            @csrf
            <div class="input-group">
                <textarea
                    name="mensaje"
                    class="form-control"
                    rows="1"
                    placeholder="Escribe tu mensaje aquí..."
                    required
                ></textarea>
                <button class="btn btn-success" type="submit">
                    Enviar
                </button>
            </div>
            <div class="text-end mt-1">
                <small class="text-muted">
                    Máx. 500 caracteres · Chat compartido entre todos los usuarios.
                </small>
            </div>
        </form>

    </div>
</div>

{{-- Auto scroll al final --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const box = document.getElementById('chat-box');
        if (box) {
            box.scrollTop = box.scrollHeight;
        }
    });
</script>

@endsection
