@extends('layouts.app')

@section('content')
<style>
    /* 🎨 Estilos para un formulario Dark Mode Lujoso */
    :root {
        --color-bg-dark: #0e0e0e; /* Fondo */
        --color-bg-card: #1c1c1c; /* Fondo del Card/Formulario */
        --color-text-light: #f2f2f2; /* Texto principal */
        --color-accent-gold: #e2a03f; /* Dorado principal */
        --color-danger-red: #c93030; /* Rojo para acentos */
        --color-border-dark: #333333; /* Borde de tarjeta */
    }

    body {
        background-color: var(--color-bg-dark) !important;
        color: var(--color-text-light) !important;
        font-family: sans-serif;
    }

    /* === CONTENEDOR DEL FORMULARIO === */
    .form-container-card {
        background-color: var(--color-bg-card);
        padding: 2.5rem;
        border-radius: 1.5rem;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5); /* Sombra intensa */
        border: 1px solid var(--color-border-dark);
        max-width: 600px; /* Ancho máximo para centrar y enfocar */
        margin: 4rem auto;
    }

    /* === TÍTULO === */
    .page-title {
        color: var(--color-accent-gold);
        font-weight: 800;
        font-size: 2.5rem;
        margin-bottom: 2rem;
        border-bottom: 2px solid var(--color-border-dark);
        padding-bottom: 0.75rem;
        text-align: center;
    }

    /* === ELEMENTOS DEL FORMULARIO === */
    .form-label {
        color: var(--color-accent-gold);
        font-weight: 600;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        font-size: 0.9rem;
    }

    .form-control {
        background-color: #2a2a2a !important; /* Fondo del input más oscuro */
        border: 1px solid #444444 !important;
        color: var(--color-text-light) !important;
        border-radius: 0.5rem;
        padding: 0.75rem 1rem;
        transition: border-color 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control:focus {
        border-color: var(--color-accent-gold) !important;
        box-shadow: 0 0 0 0.25rem rgba(226, 160, 63, 0.25) !important; /* Sombra dorada al enfocar */
        background-color: #222222 !important;
    }
    
    /* Adaptar el estilo para el select, date y time */
    select.form-control,
    input[type="date"].form-control,
    input[type="time"].form-control {
        appearance: none; /* Eliminar estilo nativo en navegadores */
    }


    /* === BOTONES DE ACCIÓN === */
    .btn-save {
        /* Degradado Dorado (Success) */
        background: linear-gradient(135deg, var(--color-accent-gold), #b3732c) !important;
        border: none;
        color: #000 !important;
        font-weight: 700;
        padding: 0.8rem 1.6rem;
        border-radius: 0.6rem;
        box-shadow: 0 4px 10px rgba(226, 160, 63, 0.4);
        transition: all 0.3s ease-in-out;
    }
    .btn-save:hover {
        background: linear-gradient(135deg, #f0c37f, var(--color-accent-gold)) !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(226, 160, 63, 0.6);
    }

    .btn-back {
        /* Botón Secundario (Volver) */
        background-color: #444444 !important;
        border-color: #444444 !important;
        color: var(--color-text-light) !important;
        font-weight: 600;
        padding: 0.8rem 1.6rem;
        border-radius: 0.6rem;
        transition: background-color 0.2s ease;
    }
    .btn-back:hover {
        background-color: #555555 !important;
        border-color: #555555 !important;
    }

    /* === RESPONSIVE === */
    @media (max-width: 768px) {
        .form-container-card {
            margin: 2rem 1rem;
            padding: 1.5rem;
        }
        .page-title {
            font-size: 2rem;
        }
        .btn-save, .btn-back {
            width: 100%;
            margin-top: 0.5rem;
        }
    }
</style>

<div class="container">
    <div class="form-container-card">
        
        <h1 class="page-title">✏️ Modificar Cita</h1>

        <form action="{{ route('cliente.citas.update', $cita->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Bloque de Servicio --}}
            <div class="mb-4">
                <label for="servicio_id" class="form-label">Servicio Seleccionado</label>
                <select name="servicio_id" id="servicio_id" class="form-control form-control-lg" required>
                    @foreach($servicios as $servicio)
                        <option value="{{ $servicio->id }}" {{ $cita->servicio_id == $servicio->id ? 'selected' : '' }}>
                            {{ $servicio->nombre }}
                        </option>
                    @endforeach
                </select>
                {{-- Opcional: Mostrar error de validación para servicio --}}
                {{-- @error('servicio_id')<div class="text-danger mt-1">{{ $message }}</div>@enderror --}}
            </div>

            {{-- Bloque de Fecha --}}
            <div class="mb-4">
                <label for="fecha" class="form-label">Fecha de la Cita</label>
                <input type="date" name="fecha" id="fecha" class="form-control form-control-lg" 
                       value="{{ old('fecha', $cita->fecha) }}" required>
                {{-- Opcional: Mostrar error de validación para fecha --}}
                {{-- @error('fecha')<div class="text-danger mt-1">{{ $message }}</div>@enderror --}}
            </div>

{{-- Bloque de Hora --}}
<div class="mb-5">
    <label for="hora" class="form-label">Hora Disponible</label>
    <select name="hora" id="hora" class="form-control form-control-lg" required>
        <option value="">Selecciona una hora</option>
    </select>
</div>

            {{-- Bloque de Botones --}}
            <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                <a href="{{ route('cliente.citas.index') }}" class="btn btn-back">
                    ↩️ Volver a Mis Citas
                </a>
                <button type="submit" class="btn btn-save">
                    <i class="bi bi-save me-2"></i> Guardar Cambios
                </button>
            </div>
                        <div class="text-center mt-5 pt-3 border-top border-secondary-subtle">
                <a href="{{ route('agendar.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-house-door me-1"></i> Volver al inicio
                </a>
            </div>
            <script>
document.addEventListener('DOMContentLoaded', function () {
    const servicioSelect = document.getElementById('servicio_id');
    const fechaInput = document.getElementById('fecha');
    const horaSelect = document.getElementById('hora');
    const citaId = {{ $cita->id }};
    const empleadoId = {{ $cita->empleado_id }}; // ya viene con la cita

    function cargarHoras() {
        const fecha = fechaInput.value;
        const servicioId = servicioSelect.value;

        if (empleadoId && fecha && servicioId) {
            fetch(`/horas-disponibles-editar/${empleadoId}/${fecha}/${citaId}`)
                .then(res => res.json())
                .then(data => {
                    horaSelect.innerHTML = '<option value="">Selecciona una hora</option>';
                    data.forEach(hora => {
                        const selected = hora === "{{ $cita->hora_inicio }}" ? 'selected' : '';
                        horaSelect.innerHTML += `<option value="${hora}" ${selected}>${hora}</option>`;
                    });
                });
        }
    }

    servicioSelect.addEventListener('change', cargarHoras);
    fechaInput.addEventListener('change', cargarHoras);

    // Cargar al inicio
    cargarHoras();
});
</script>
            
        </form>
    </div>
</div>
@endsection