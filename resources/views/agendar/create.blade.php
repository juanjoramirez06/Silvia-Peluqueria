<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agendar tu cita | Silvia Peluquería</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="//code.jquery.com/ui/1.13.2/jquery-ui.js"></script>
    
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght=400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* Variables y Paleta de Lujo */
        :root {
            --color-bg-deep: #0f0f0f;
            --color-bg-card: #1c1c1c;
            --color-gold: #D4AF37;
            --color-brown-lux: #7d4833;
            --color-text-light: #E0E0E0;
            --color-text-dark: #333; /* Para el texto dentro del calendario */
        }

        .text-gold { color: var(--color-gold) !important; }
        .text-brown-lux { color: var(--color-brown-lux) !important; }

        body {
            background-color: var(--color-bg-deep);
            color: var(--color-text-light);
            font-family: 'Montserrat', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        /* ... (resto de tus estilos, sin cambios) ... */
        .header-title {
            font-family: 'Playfair Display', serif;
            color: var(--color-gold);
            font-weight: 700;
            text-shadow: 0 0 8px rgba(212, 175, 55, 0.5);
            letter-spacing: 1px;
        }
        .text-muted { color: #AAAAAA !important; }

        /* Estilo de la Tarjeta (Card) */
        .card-elegant {
            background: var(--color-bg-card);
            border: 2px solid var(--color-gold); /* Borde de acento */
            border-radius: 15px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.7);
        }

        /* Estilo de Inputs/Selects */
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 18px;
            background-color: #282828;
            border: 1px solid #4a4a4a;
            color: var(--color-text-light);
            transition: all 0.3s;
        }
        .form-control:focus, .form-select:focus {
            background-color: #333;
            border-color: var(--color-gold);
            box-shadow: 0 0 0 0.25rem rgba(212, 175, 55, 0.35);
        }
        label {
            font-weight: 600;
            color: var(--color-gold); /* Label dorado */
            margin-bottom: .4rem;
        }
        
        /* Botón Principal (Confirmar) */
        .btn-primary-custom {
            background-color: var(--color-brown-lux);
            border-color: #5a3324;
            font-weight: 600;
            transition: all 0.3s ease;
            border-radius: 10px;
            color: white;
            padding: 14px 30px;
            text-transform: uppercase;
        }
        .btn-primary-custom:hover {
            background-color: #92543e; /* Tono más claro en hover */
            border-color: var(--color-gold);
            transform: scale(1.03);
        }

        /* Indicador de Pasos (Wizard) */
        .step-indicator {
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
            position: relative;
        }
        .step-indicator::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 10%;
            right: 10%;
            height: 3px;
            background-color: #333;
            transform: translateY(-50%);
            z-index: 0;
        }
        .step-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            z-index: 1;
        }
        .step-circle {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background-color: #333;
            color: #ccc;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            border: 2px solid #333;
            transition: all 0.3s;
            margin-bottom: 5px;
        }
        .step-item.active .step-circle {
            background-color: var(--color-gold);
            color: var(--color-bg-deep);
            border-color: var(--color-gold);
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
        }
        .step-item.done .step-circle {
            background-color: var(--color-brown-lux);
            color: white;
            border-color: var(--color-brown-lux);
        }
        .step-label {
            font-size: 0.85rem;
            color: #aaa;
            text-align: center;
        }
        .step-item.active .step-label {
            color: var(--color-gold);
            font-weight: 600;
        }

        /* Estilos para los pasos */
        .step-content { display: none; }
        .step-content.active { display: block; }
        .step-navigation { margin-top: 30px; display: flex; justify-content: space-between; }


        /* 🌟 ESTILOS PERSONALIZADOS PARA EL JQUERY UI DATEPICKER 🌟 */
        #datepicker-container {
            padding: 10px;
            display: flex;
            justify-content: center; /* Centrar el calendario */
        }

        /* Contenedor principal del calendario */
        .ui-datepicker {
            width: 100%; /* Ocupa el ancho completo del contenedor (máx. 700px) */
            max-width: 350px; /* Tamaño más manejable en móvil */
            padding: 15px;
            background-color: var(--color-bg-card) !important;
            border: 1px solid var(--color-gold) !important;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.5);
        }

        /* Título del mes y año */
        .ui-datepicker-header {
            background: var(--color-brown-lux) !important;
            color: white !important;
            border: none !important;
            border-radius: 5px 5px 0 0;
            padding: 10px 0;
            margin-bottom: 10px;
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* Botones de navegación (mes anterior/siguiente) */
        .ui-datepicker .ui-datepicker-prev, 
        .ui-datepicker .ui-datepicker-next {
            top: 5px !important;
            color: white !important;
            cursor: pointer;
            border: 1px solid white;
            border-radius: 50%;
            padding: 3px 6px;
        }

        /* Días de la semana */
        .ui-datepicker th {
            color: var(--color-gold) !important;
            font-weight: 600;
            padding: 8px 5px !important;
        }

        /* Contenedor de días (tabla) */
        .ui-datepicker td {
            padding: 5px !important;
        }

        /* Días individuales */
        .ui-datepicker td span, .ui-datepicker td a {
            display: block;
            padding: 8px;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.2s, color 0.2s, box-shadow 0.2s;
            color: var(--color-text-light) !important; /* Días no seleccionables (por defecto) */
            background-color: transparent;
        }

        /* Días deshabilitados (no disponibles) */
        .ui-state-disabled span, .ui-state-disabled a {
            color: #666 !important;
            opacity: 0.5;
            cursor: default !important;
        }
        
        /* Días seleccionables (los que devuelve la API) - Estilo Activo/Disponible */
        .available-day a {
            color: white !important;
            background-color: #333 !important;
            border: 1px solid #444;
            cursor: pointer;
        }
        
        /* Días seleccionables: Hover */
        .available-day a:hover {
            background-color: #4a4a4a !important;
            box-shadow: 0 0 5px rgba(212, 175, 55, 0.4);
        }
        
        /* Día actualmente seleccionado */
        .ui-datepicker .ui-state-active {
            background-color: var(--color-gold) !important;
            color: var(--color-bg-deep) !important; 
            font-weight: 700 !important;
            border-color: var(--color-gold) !important;
        }
        .ui-datepicker .ui-state-active.available-day a,
        .ui-datepicker .ui-state-active.available-day a:hover {
            background-color: var(--color-gold) !important;
            color: var(--color-bg-deep) !important; 
        }

    </style>

    {{-- Script para cargar disponibilidad dinámicamente --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const servicio = document.getElementById('servicio');
    // Ya no necesitamos el SELECT 'dia', usamos un campo oculto para enviar el valor
    const diaInput = document.getElementById('fecha_seleccionada'); 
    const estilista = document.getElementById('estilista');
    const hora = document.getElementById('hora');
    const datepickerContainer = $('#datepicker-container');
    
    // Botones de navegación
    const next1 = document.getElementById('next-step-1');
    const next2 = document.getElementById('next-step-2');
    const next3 = document.getElementById('next-step-3');
    const next4 = document.getElementById('next-step-4');

    // Inicialización del estado
    estilista.innerHTML = '<option value="">Seleccione un día primero</option>';
    hora.innerHTML = '<option value="">Seleccione un estilista primero</option>';

    // Deshabilitar botones al inicio
    if (next1) next1.disabled = true;
    if (next2) next2.disabled = true;
    if (next3) next3.disabled = true;
    if (next4) next4.disabled = true;

    // Almacenamos los días disponibles globalmente para el Datepicker
    let availableDates = [];

    // Función para restablecer pasos posteriores
    function resetSteps(startStep) {
        if (startStep <= 2) {
            // Eliminar el Datepicker y el valor del input
            datepickerContainer.empty().text('Seleccione un servicio primero');
            diaInput.value = '';
            availableDates = [];
            if (next1) next1.disabled = true;
        }
        if (startStep <= 3) {
            estilista.innerHTML = '<option value="">Seleccione un día primero</option>';
            if (next2) next2.disabled = true;
        }
        if (startStep <= 4) {
            hora.innerHTML = '<option value="">Seleccione un estilista primero</option>';
            if (next3) next3.disabled = true;
        }
        if (next4) next4.disabled = true;
    }

    // Función para cargar estilistas (ahora llamada desde onSelect del Datepicker)
    function loadEstilistas(servicioId, fecha) {
        // Limpiar y deshabilitar pasos siguientes
        estilista.innerHTML = '<option value="">Cargando estilistas...</option>';
        hora.innerHTML = '<option value="">Seleccione un estilista primero</option>';
        if (next2) next2.disabled = true;
        if (next3) next3.disabled = true;
        if (next4) next4.disabled = true;

        if (!servicioId || !fecha) {
            estilista.innerHTML = '<option value="">Seleccione un día primero</option>';
            return;
        }
        
        // Llama a la API para cargar estilistas
        fetch(`/servicios/${servicioId}/dias/${fecha}/estilistas`)
            .then(r => {
                if (!r.ok) throw new Error('Network response was not ok');
                return r.json();
            })
            .then(lista => {
                estilista.innerHTML = '<option value="">Seleccione un estilista</option>';
                if (Array.isArray(lista) && lista.length) {
                    lista.forEach(e => {
                        estilista.innerHTML += `<option value="${e.id}">${e.name}</option>`;
                    });
                    if (next2) next2.disabled = false; 
                } else {
                    estilista.innerHTML = '<option value="">No hay estilistas disponibles para este día</option>';
                    if (next2) next2.disabled = true;
                }
            })
            .catch(error => {
                console.error("Error al cargar estilistas:", error);
                estilista.innerHTML = '<option value="">Error al cargar estilistas</option>';
                if (next2) next2.disabled = true;
            });
    }


    // Paso 1 (Servicio) → Carga Días Disponibles y Calendario
    servicio.addEventListener('change', function() {
        const servicioId = this.value;

        resetSteps(3); // Restablece Estilista y Hora

        if (!servicioId) {
            resetSteps(2); // Restablece también el día
            return;
        }

        datepickerContainer.empty().text('Cargando días disponibles...');
        if (next1) next1.disabled = false; 

        // 🚨 CORRECCIÓN CLAVE AQUÍ: Usamos la ruta /servicios/{servicioId}/dias 
        fetch(`/servicios/${servicioId}/dias`)
            .then(r => {
                if (!r.ok) {
                    return r.text().then(text => { throw new Error(text) });
                } 
                return r.json();
            })
            .then(diasLista => {
                availableDates = Array.isArray(diasLista) ? diasLista : [];

                datepickerContainer.empty(); // Limpiar el mensaje de carga

                if (availableDates.length) {
                    // Inicializar el Datepicker
                    datepickerContainer.datepicker({
                        // Opciones de localización
                        dateFormat: 'yy-mm-dd', // Formato para el valor del input oculto
                        minDate: 0, // No permitir fechas pasadas
                        firstDay: 1, // Lunes como primer día (opcional)
                        monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
                        monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                        dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],
                        dayNamesShort: ['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'],
                        dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sá'],
                        
                        // Función para deshabilitar/habilitar días y aplicar el estilo
                        beforeShowDay: function(date) {
                            const dateString = $.datepicker.formatDate('yy-mm-dd', date);
                            const isAvailable = availableDates.includes(dateString);
                            // Retorna [disponible, clase CSS, tooltip]
                            return [isAvailable, isAvailable ? 'available-day' : '', isAvailable ? 'Día disponible' : 'Día no disponible'];
                        },

                        // Evento al seleccionar un día
                        onSelect: function(dateText, inst) {
                            // 1. Guardar el valor en el input oculto
                            diaInput.value = dateText; 
                            
                            // 2. Cargar estilistas para esa fecha
                            loadEstilistas(servicioId, dateText);
                        }
                    });
                } else {
                    datepickerContainer.text('No hay días disponibles para este servicio.');
                }
            })
            .catch(error => {
                console.error("Error al cargar días disponibles:", error);
                datepickerContainer.empty().text('Error al cargar días disponibles.');
            });
    });

    // Estilista → Horas
    estilista.addEventListener('change', function() {
        const servicioId = servicio.value;
        // Obtener la fecha del input oculto
        const fecha = diaInput.value; 
        const estilistaId = this.value;

        hora.innerHTML = '<option value="">Cargando horas...</option>';
        if (next3) next3.disabled = true;
        if (next4) next4.disabled = true;

        if (!servicioId || !fecha || !estilistaId) {
            hora.innerHTML = '<option value="">Seleccione un estilista primero</option>';
            return;
        }

        fetch(`/servicios/${servicioId}/dias/${fecha}/estilistas/${estilistaId}/horas`)
            .then(r => r.json())
            .then(horas => {
                hora.innerHTML = '<option value="">Seleccione una hora</option>';
                if (Array.isArray(horas) && horas.length) {
                    horas.forEach(h => {
                        hora.innerHTML += `<option value="${h}">${h}</option>`;
                    });
                    if (next3) next3.disabled = false;
                } else {
                    hora.innerHTML = '<option value="">No hay horas disponibles</option>';
                    if (next3) next3.disabled = true;
                }
            })
            .catch(() => {
                hora.innerHTML = '<option value="">Error al cargar horas</option>';
                if (next3) next3.disabled = true;
            });
    });

    // Hora → habilitar siguiente
    hora.addEventListener('change', function() {
        if (next4) next4.disabled = !this.value;
    });
});
</script>
    
    <script>
        // Lógica de navegación de pasos (Modificada la validación del paso 2)
        document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    const totalSteps = 5; 

    function showStep(step) {
        document.querySelectorAll('.step-content').forEach(content => {
            content.classList.remove('active');
        });
        document.getElementById(`step-${step}`).classList.add('active');

        document.querySelectorAll('.step-item').forEach((item, index) => {
            item.classList.remove('active', 'done');
            if (index + 1 < step) {
                item.classList.add('done');
            } else if (index + 1 === step) {
                item.classList.add('active');
            }
        });
        currentStep = step;
    }

    window.nextStep = function(current, next) {
        if (current === 1) {
            const servicio = document.getElementById('servicio').value;
            if (!servicio) {
                alert('Por favor, selecciona el servicio antes de continuar.');
                return;
            }
        }
        if (current === 2) {
            // Utilizamos el INPUT OCULTO para la validación del día
            const dia = document.getElementById('fecha_seleccionada').value; 
            if (!dia) {
                alert('Por favor, selecciona un día disponible en el calendario antes de continuar.');
                return;
            }
            // Validar que se hayan cargado estilistas 
            const estilistaSelect = document.getElementById('estilista');
            if (estilistaSelect.value === "" && estilistaSelect.options.length <= 1) { 
                alert('No hay estilistas disponibles para el día seleccionado. Por favor, selecciona otro día.');
                return;
            }
        }
        if (current === 3) {
            const estilista = document.getElementById('estilista').value;
            if (!estilista) {
                alert('Por favor, selecciona el estilista antes de continuar.');
                return;
            }
        }
        if (current === 4) {
            const hora = document.getElementById('hora').value;
            if (!hora) {
                alert('Por favor, selecciona la hora antes de continuar.');
                return;
            }
        }
        if (next <= totalSteps) {
            showStep(next);
        }
    }

    window.prevStep = function(prev) {
        if (prev >= 1) {
            showStep(prev);
        }
    }

    showStep(1);
});
    </script>
</head>
<body>

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="header-title display-5"> Reserva tu Cita</h2>
        <p class="text-muted">Proceso sencillo de 5 pasos para asegurar tu espacio en <strong>Silvia Peluquería</strong>.</p>
    </div>

    {{-- 🔔 Mensajes de éxito o error --}}
    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger text-center">{{ session('error') }}</div>
    @endif

    <div class="card card-elegant mx-auto" style="max-width: 700px;">
        <div class="card-body p-4 p-md-5">
            {{-- Asegúrate de que $servicios esté disponible en tu vista de Laravel --}}
            <form method="POST" action="{{ route('cita.confirmar') }}" id="reservation-form">
                @csrf

<div class="step-indicator">
    <div class="step-item active">
        <div class="step-circle">1</div>
        <span class="step-label">Servicio</span>
    </div>
    <div class="step-item">
        <div class="step-circle">2</div>
        <span class="step-label">Día</span>
    </div>
    <div class="step-item">
        <div class="step-circle">3</div>
        <span class="step-label">Estilista</span>
    </div>
    <div class="step-item">
        <div class="step-circle">4</div>
        <span class="step-label">Hora</span>
    </div>
    <div class="step-item">
        <div class="step-circle">5</div>
        <span class="step-label">Confirmación</span>
    </div>
</div>

  <div class="step-content active" id="step-1">
    <h4 class="text-gold mb-4"><i class="bi bi-scissors me-2"></i>Paso 1: Elige tu Servicio</h4>
    <div class="mb-3">
        <label for="servicio">Servicio</label>
        <select name="servicio_id" id="servicio" class="form-select" required>
            <option value="">Seleccione un servicio</option>
            {{-- Asume que $servicios está disponible y es un array de objetos con id y nombre --}}
            @if(isset($servicios)) 
                @foreach($servicios as $servicio)
                    <option value="{{ $servicio->id }}">{{ $servicio->nombre }}</option>
                @endforeach
            @endif
        </select>
    </div>
    <div class="step-navigation">
        <button type="button" class="btn btn-primary-custom" onclick="nextStep(1, 2)" id="next-step-1" disabled>
    Siguiente <i class="bi bi-arrow-right-short"></i>
</button>
    </div>
</div>

        <div class="step-content" id="step-2">
    <h4 class="text-gold mb-4"><i class="bi bi-calendar me-2"></i>Paso 2: Elige un Día</h4>
    <div class="mb-3">
        <input type="hidden" name="fecha" id="fecha_seleccionada" value="" required>

        <label>Días disponibles:</label>
        <div id="datepicker-container" class="mt-2 text-center text-muted">
            Seleccione un servicio primero
        </div>
    </div>
    <div class="step-navigation">
        <button type="button" class="btn btn-outline-secondary" onclick="prevStep(1)">Atrás</button>
        {{-- El botón next-step-2 se habilita cuando se selecciona un día Y se cargan estilistas --}}
        <button type="button" class="btn btn-primary-custom" onclick="nextStep(2, 3)" id="next-step-2" disabled>
            Siguiente <i class="bi bi-arrow-right-short"></i>
        </button>
    </div>
</div>

        <div class="step-content" id="step-3">
    <h4 class="text-gold mb-4"><i class="bi bi-person me-2"></i>Paso 3: Elige tu Estilista</h4>
    <div class="mb-3">
        <label for="estilista">Estilista</label>
        <select name="empleado_id" id="estilista" class="form-select" required>
            <option value="">Seleccione un día primero</option>
        </select>
    </div>
    <div class="step-navigation">
        <button type="button" class="btn btn-outline-secondary" onclick="prevStep(2)">Atrás</button>
        <button type="button" class="btn btn-primary-custom" onclick="nextStep(3, 4)" id="next-step-3" disabled>
            Siguiente <i class="bi bi-arrow-right-short"></i>
        </button>
    </div>
</div>
<div class="step-content" id="step-4">
    <h4 class="text-gold mb-4"><i class="bi bi-clock me-2"></i>Paso 4: Elige la Hora</h4>
    <div class="mb-3">
        <label for="hora">Hora disponible</label>
        <select name="hora" id="hora" class="form-select" required>
            <option value="">Seleccione un estilista primero</option>
        </select>
    </div>
    <div class="step-navigation">
        <button type="button" class="btn btn-outline-secondary" onclick="prevStep(3)">Atrás</button>
        <button type="button" class="btn btn-primary-custom" onclick="nextStep(4, 5)" id="next-step-4" disabled>
            Siguiente <i class="bi bi-arrow-right-short"></i>
        </button>
    </div>
</div>
<div class="step-content" id="step-5">
    <h4 class="text-gold mb-4"><i class="bi bi-check-circle me-2"></i>Paso 5: Confirmación Final</h4>
    <div class="mb-4">
        <label for="celular">Celular</label>
        <div class="input-group">
            <span class="input-group-text bg-dark border-secondary text-gold"><i class="bi bi-phone"></i></span>
            <input type="text" id="celular" name="celular" class="form-control" placeholder="Ej: 3201234567" required>
        </div>
    </div>
    <p class="text-muted small text-center">
        Al hacer clic en "Confirmar reserva", recibirás una notificación de confirmación.
    </p>
    <div class="step-navigation">
        <button type="button" class="btn btn-outline-secondary" onclick="prevStep(4)">Atrás</button>
        <button type="submit" class="btn btn-primary-custom">
            <i class="bi bi-calendar-check me-2"></i> CONFIRMAR RESERVA
        </button>
    </div>
</div>
            </form>

            <div class="text-center mt-5 pt-3 border-top border-secondary-subtle">
                {{-- Asegúrate de que route('agendar.index') esté definido --}}
                <a href="{{ route('agendar.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-house-door me-1"></i> Volver al inicio
                </a>
                
            </div>
        </div>
    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>