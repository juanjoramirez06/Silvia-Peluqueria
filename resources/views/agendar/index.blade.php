<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservas | Silvia Peluquería</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        /* Paleta de colores: Fondo Negro Profundo (#0c0c0c), Acero Oscuro (#1e1e1e), Dorado de Lujo (#D4AF37) */
        :root {
            --color-bg-deep: #0c0c0c;
            --color-bg-card: #1e1e1e;
            --color-gold: #D4AF37;
            --color-text-light: #F0F0F0;
            --color-button: #5d4037; /* Marrón oscuro para contraste */
            --color-button-hover: #D4AF37; /* Dorado en hover para un toque de lujo */
        }
        
        body {
            background-color: var(--color-bg-deep); /* Fondo oscuro más profundo */
            color: var(--color-text-light); /* Texto blanco grisáceo suave */
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden; /* Previene scroll horizontal accidental */
        }
        
        /* GENERAL: Mejoramos la tipografía para el lujo */
        h1, h2, h3, .main-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        /* HEADER - Estilo elegante y discreto */
        .header-bg {
            background-color: #000000; /* Negro absoluto para un acabado más lujoso */
            border-bottom: 2px solid var(--color-gold); /* Acento dorado fuerte */
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.5);
        }
        .header-logo {
            width: 70px; /* Tamaño de logo refinado */
            height: 70px;
            border-radius: 50%; 
            object-fit: cover;
            border: 3px solid var(--color-gold); /* Borde dorado más prominente */
            box-shadow: 0 0 10px rgba(212, 175, 55, 0.7); /* Brillo sutil */
        }
        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            max-width: 1200px;
            margin: 0 auto;
            padding: 10px 20px;
        }
        .header-schedule {
            color: #AAAAAA; 
            font-size: 0.9rem;
            text-align: right;
            line-height: 1.4;
        }
        
        /* --- CORRECCIÓN CLAVE: AJUSTE DE FLEXBOX PARA EVITAR EL DESBORDAMIENTO --- */
        .container-main {
            display: flex;
            justify-content: center;
            align-items: flex-start;
            padding: 80px 20px;
            gap: 60px;
            flex-wrap: wrap;
            max-width: 1200px; /* Limita el ancho del contenedor principal */
            margin: 0 auto; /* Lo centra */
        }
        
        .left-section {
            /* Usamos un ancho máximo flexible en lugar de un flex-basis fijo para mayor adaptabilidad */
            max-width: 380px; 
            flex-grow: 1; /* Le permite crecer si hay espacio */
            flex-shrink: 0;
            text-align: center;
            padding: 20px;
            background-color: var(--color-bg-card);
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(0, 0, 0, 0.7);
        }
        
        .right-section {
            /* Usamos un ancho máximo flexible para que ocupe el resto del espacio */
            max-width: 600px;
            flex-grow: 1; 
            flex-shrink: 1; 
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        /* TÍTULO PRINCIPAL */
        .main-title {
            color: var(--color-gold); 
            font-size: 2.8rem;
            margin-bottom: 30px;
            text-shadow: 0 0 10px rgba(212, 175, 55, 0.6); 
            letter-spacing: 1.5px;
        }
        
        /* BOTONES DE ACCIÓN - Diseño de lujo más limpio */
        .btn-luxury {
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            margin: 20px auto;
            background-color: var(--color-button); 
            color: var(--color-text-light);
            font-weight: 600;
            border: 2px solid var(--color-gold);
            padding: 18px 25px;
            border-radius: 8px;
            font-size: 1.2rem;
            letter-spacing: 2px;
            transition: all 0.3s ease;
            text-transform: uppercase;
            text-decoration: none; /* Asegura no subrayado */
        }
        .btn-luxury:hover {
            background-color: var(--color-gold); 
            color: var(--color-bg-deep);
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.6);
            border-color: var(--color-button);
        }
        .btn-ver-citas {
             background-color: #2a2a2a;
             border: 1px solid #444;
             color: #aaa;
             margin-top: 10px;
        }
        .btn-ver-citas:hover {
             background-color: #444;
             color: #fff;
             transform: translateY(-1px);
             box-shadow: none;
        }

        /* Bloque de Información Importante */
        .info-block {
            padding: 20px;
            border: 1px solid var(--color-gold);
            border-radius: 8px; 
            background-color: rgba(212, 175, 55, 0.05);
            margin-top: 30px;
        }
        .info-block .warning-title {
            color: var(--color-gold);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-size: 1rem;
        }
        .info-block p {
            color: #C0C0C0;
        }
        
        /* --- ESTILOS DEL CARRUSEL CORREGIDOS --- */
        .carousel-container {
            position: relative;
            overflow: hidden; /* Esto es esencial para que solo se vea un slide a la vez */
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.8);
            border: 3px solid #333;
            width: 100%; /* Asegura que ocupe todo el ancho de right-section */
        }
        .carousel-track {
            display: flex;
            transition: transform 0.5s ease-in-out;
            width: 100%; /* El track ocupa el 100% de la right-section */
        }
        .carousel-slide {
            min-width: 100%; /* Cada slide debe ser el 100% del contenedor visible */
            height: 500px; 
            position: relative;
        }
        .carousel-slide img {
            width: 100%; /* La imagen debe ocupar el 100% del slide */
            height: 100%; 
            /* Se mantiene object-fit: cover; para que la imagen se recorte y cubra el área */
            object-fit: cover; 
            display: block;
        }
        /* El resto de los estilos del carrusel (caption, buttons) se mantienen */
        .carousel-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.85) 0%, rgba(0, 0, 0, 0) 100%);
            padding: 2.5rem 1.5rem 1.5rem;
            text-align: left;
        }
        .carousel-caption h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--color-gold); 
        }
        .carousel-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.6);
            color: var(--color-gold);
            border: none;
            padding: 15px 18px;
            cursor: pointer;
            z-index: 10;
            transition: background 0.3s, color 0.3s;
            border-radius: 50%;
            opacity: 1;
        }
        .carousel-button.left { left: 15px; }
        .carousel-button.right { right: 15px; }
        .carousel-button:hover {
            background: rgba(0, 0, 0, 0.8);
            color: var(--color-text-light);
        }


        /* FOOTER */
        footer {
            background-color: #000000;
            color: #666;
            padding: 30px 0;
            font-size: 0.9rem;
            border-top: 1px solid #222;
            text-align: center;
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .container-main {
                flex-direction: column;
                align-items: center;
                padding: 40px 15px;
            }
            .left-section, .right-section {
                flex-basis: 100%;
                margin-bottom: 20px;
                width: 100%; 
                max-width: 100%; /* Asegura que el carrusel se adapte al ancho del móvil */
            }
            .left-section {
                padding: 30px 20px;
                order: 2;
            }
            .right-section {
                order: 1;
            }
            .main-title {
                font-size: 2.2rem;
            }
            .carousel-slide {
                height: 350px;
            }
        }
        
    </style>
</head>
<body>

    <header class="header-bg">
        <div class="header-content">
            
            <img src="{{ asset('images/logo.jpg') }}" 
                alt="Logo Silvia Peluquería" 
                class="header-logo">
            
            <p class="header-schedule">
                <i class="far fa-clock text-warning me-1"></i>
                Horario de Atención:
                <br>
                Domingo a Domingo: 8:00 AM - 9:00 PM
            </p>

        </div>
    </header>

    <div class="container-main">
        
        <div class="right-section">
            
            <div class="carousel-container" id="barber-carousel">
                <div class="carousel-track">
                    
                    <div class="carousel-slide">
                        <img src="{{asset('images/motilar.jpg')}}" alt="Corte de cabello profesional"> 
                        <div class="carousel-caption">
                            <h4>Cortes de Cabello</h4>
                            <p>Dominamos todos los estilos, desde clásicos hasta modernos, con la máxima precisión y técnica.</p>
                        </div>
                    </div>

                    <div class="carousel-slide">
                        <img src="{{asset('images/uñas.jpg')}}" alt="Servicio de cuidado de uñas"> 
                        <div class="carousel-caption">
                            <h4>Manicure y Pedicure</h4>
                            <p>Tratamientos de lujo para el cuidado y embellecimiento de manos y pies con esmaltes de alta gama.</p>
                        </div>
                    </div>
                    
                    <div class="carousel-slide">
                        <img src="{{asset('images/capilar.jpg')}}" alt="Tratamientos capilares y spa"> 
                        <div class="carousel-caption">
                            <h4>Tratamientos Capilares</h4>
                            <p>Revitaliza tu cabello con productos de alta gama y técnicas especializadas de nutrición profunda.</p>
                        </div>
                    </div>

                </div>

                <button class="carousel-button left" onclick="moveCarousel(-1)">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="carousel-button right" onclick="moveCarousel(1)">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>

        </div>
        
        <div class="left-section">
            <h2 class="main-title">Agendamiento de citas en linea</h2>
            
            <a href="{{ route('agendar.create') }}" class="btn-luxury">
                <i class="fas fa-calendar-check me-2"></i>
                RESERVAR CITA AHORA
            </a>
            
            @auth('cliente')
                <a href="{{ route('cliente.citas.index') }}" class="btn-luxury btn-ver-citas">
                    <i class="fas fa-list-alt me-2"></i> Ver y Administrar Mis Citas
                </a>
            @endauth
            
            <div class="info-block">
                <p class="warning-title m-0">
                    <i class="fas fa-exclamation-triangle me-1"></i>
                    Políticas de Reserva
                </p>
                <p class="text-white-50 mt-2 mb-0" style="font-size: 0.95rem;">
                    Te solicitamos llegar 5 minutos antes de tu hora reservada. Las cancelaciones o modificaciones deben hacerse con al menos 1 dia de anticipacion.
                </p>
            </div>
        </div>
        
    </div>

    <footer>
        <div class="container">
            © 2025 **Silvia Peluquería** — Diseño Exclusivo. Todos los derechos reservados.
        </div>
    </footer>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const carousel = document.getElementById('barber-carousel');
            if (!carousel) return; 
            
            const track = carousel.querySelector('.carousel-track');
            const slides = Array.from(carousel.querySelectorAll('.carousel-slide')); 
            const slideCount = slides.length;
            let currentIndex = 0;

            window.moveCarousel = function(direction) {
                currentIndex = (currentIndex + direction + slideCount) % slideCount;
                const offset = -currentIndex * 100;
                track.style.transform = `translateX(${offset}%)`;
            }

            // Movimiento automático
            setInterval(() => {
                window.moveCarousel(1);
            }, 5000); 
        });

    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @if (session('success'))
        <div class="toast align-items-center text-bg-success border-0 position-fixed bottom-0 end-0 p-3 m-3" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="5000">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                var toastEl = document.querySelector('.toast');
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            });
        </script>
    @endif
    <form id="logout-form" action="{{ route('cliente.logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-custom-gold fw-bold">
    Cerrar sesión
</a>

</body>
</html>