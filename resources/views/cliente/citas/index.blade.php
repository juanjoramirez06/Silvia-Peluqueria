@extends('layouts.app')

@section('content')
<style>
    :root {
        --color-bg-dark: #0e0e0e;
        --color-bg-card: #1b1b1b;
        --color-text-light: #f2f2f2;
        --color-accent-gold: #dd881a;
        --color-secondary-brown: #7e4f3d;
        --color-danger-red: #a52424;
        --color-muted-text: #a5a5a5;
        --color-border-dark: #2a2a2a;
    }

    body {
        background-color: var(--color-bg-dark) !important;
        color: var(--color-text-light) !important;
        font-family: 'Poppins', sans-serif;
    }

    .container.py-4 {
        background: transparent;
    }

    h1.display-5 {
        color: var(--color-accent-gold);
        letter-spacing: 1px;
        font-weight: 700;
    }

    .btn-edit-cita {
        background: linear-gradient(135deg, #dd881a, #c46f10);
        border: none;
        color: #000 !important;
        font-weight: 600;
        padding: 0.8rem 1.5rem;
        border-radius: 0.6rem;
        box-shadow: 0 8px 15px rgba(221, 136, 26, 0.3);
        transition: all 0.25s ease-in-out;
    }
    .btn-edit-cita:hover {
        background: linear-gradient(135deg, #e39d38, #e0a64c);
        color: var(--color-bg-dark) !important;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(221, 136, 26, 0.5);
    }

    .cita-card {
        background: var(--color-bg-card);
        border: 1px solid var(--color-border-dark);
        border-left: 6px solid var(--color-accent-gold);
        border-radius: 1rem;
        transition: all 0.35s ease;
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.35);
    }

    .cita-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.45);
    }

    .cita-pendiente { border-left-color: var(--color-accent-gold); }
    .cita-confirmada { border-left-color: var(--color-secondary-brown); }
    .cita-cancelada { 
        border-left-color: var(--color-danger-red);
        opacity: 0.85;
        filter: grayscale(20%);
    }

    .card-title {
        color: var(--color-accent-gold);
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .info-label {
        color: var(--color-muted-text);
        font-weight: 500;
        margin-right: 6px;
    }

    .fw-semibold {
        color: var(--color-text-light);
    }

    .badge {
        border-radius: 30px;
        font-weight: 600;
        padding: 0.4em 0.9em;
    }
    .badge.bg-warning { background-color: var(--color-accent-gold) !important; color: #000 !important; }
    .badge.bg-success { background-color: var(--color-secondary-brown) !important; }
    .badge.bg-danger { background-color: var(--color-danger-red) !important; }

    .btn-danger {
        background: var(--color-danger-red) !important;
        border: none;
        font-weight: 600;
        border-radius: 0.5rem;
        padding: 0.6rem 1.3rem;
        transition: all 0.2s ease;
    }
    .btn-danger:hover {
        background-color: #c93030 !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 15px rgba(132, 24, 24, 0.4);
    }

    .alert-info.text-center {
        background: #1c1c1c;
        border: 1px solid var(--color-border-dark);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.35);
        color: var(--color-muted-text);
        border-radius: 1rem;
    }
    .alert-info h4 {
        color: var(--color-accent-gold);
        font-weight: 700;
    }

    .volver-inicio {
        border-top: 1px solid var(--color-border-dark);
        margin-top: 4rem;
        padding-top: 2rem;
        text-align: center;
    }

    .btn-outline-secondary {
        color: var(--color-muted-text);
        border-color: var(--color-border-dark);
        background: transparent;
        font-weight: 600;
        border-radius: 0.6rem;
        transition: all 0.25s ease;
    }
    .btn-outline-secondary:hover {
        background: var(--color-accent-gold);
        color: #000 !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(221, 136, 26, 0.3);
    }

    @media (max-width: 768px) {
        .card-title {
            font-size: 1.4rem;
        }
        .btn-edit-cita {
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
        }
        .info-label i {
            display: none;
        }
    }
</style>

<div class="container py-4">
    <div class="row mb-5">
        <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <h1 class="display-5 fw-bolder">📅 Tus Citas</h1>
            <a href="{{ route('agendar.create') }}" class="btn btn-lg btn-edit-cita">
                <i class="bi bi-plus-circle me-2"></i> Agendar Nueva Cita
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @forelse($citas as $cita)
        @php
            $estado_class = strtolower($cita->estado);
            $status_color_class = str_contains($estado_class, 'pendiente') ? 'cita-pendiente'
                                : (str_contains($estado_class, 'confirmada') ? 'cita-confirmada'
                                : (str_contains($estado_class, 'cancelada') ? 'cita-cancelada' : 'cita-pendiente'));
        @endphp

        <div class="card cita-card shadow mb-4 {{ $status_color_class }}">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="card-title">{{ $cita->servicio }}</h4>
                        <div class="d-flex flex-wrap gap-4">
                            <div>
                                <span class="info-label"><i class="bi bi-calendar-day"></i> Fecha:</span>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($cita->fecha)->translatedFormat('l, d F Y') }}</span>
                            </div>
                            <div>
                                <span class="info-label"><i class="bi bi-clock"></i> Hora:</span>
                                <span class="fw-semibold">{{ $cita->hora_inicio }}</span>
                            </div>
                            <div>
                                <span class="info-label"><i class="bi bi-tag"></i> Estado:</span>
                                <span class="badge text-uppercase 
                                    @if(str_contains($estado_class, 'pendiente')) bg-warning
                                    @elseif(str_contains($estado_class, 'confirmada')) bg-success
                                    @elseif(str_contains($estado_class, 'cancelada')) bg-danger
                                    @else bg-secondary @endif">
                                    {{ $cita->estado }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-md-end mt-4 mt-md-0">
                        @if(!str_contains($estado_class, 'cancelada'))
                            <a href="{{ route('cliente.citas.edit', $cita->id) }}" class="btn btn-edit-cita me-3 mb-2">
                                <i class="bi bi-pencil-square me-1"></i> Modificar
                            </a>
                            <form action="{{ route('cliente.citas.destroy', $cita->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger"
                                    onclick="return confirm('¿Seguro que deseas cancelar esta cita?')">
                                    <i class="bi bi-x-circle me-1"></i> Cancelar
                                </button>
                            </form>
                        @else
                            <span class="text-muted fst-italic">
                                <i class="bi bi-info-circle me-1"></i> Cita cancelada
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center py-5 shadow-lg">
            <h4 class="alert-heading display-6 fw-bold">¡Sin Citas Pendientes!</h4>
            <p class="lead">Parece que no tienes citas agendadas por ahora. ¡Agenda la tuya en segundos!</p>
            <hr>
            <a href="{{ url('cliente/citas/create') }}" class="btn btn-lg btn-edit-cita mt-3">
                <i class="bi bi-calendar-plus me-2"></i> Agendar Mi Primera Cita
            </a>
        </div>
    @endforelse

    <!-- 🔙 Botón volver al inicio -->
    <div class="volver-inicio">
        <a href="{{ route('agendar.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-house-door me-1"></i> Volver al inicio
        </a>
    </div>
</div>
@endsection
