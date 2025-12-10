<!doctype html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GameVault - Mi Colección</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f172a; /* Azul muy oscuro */
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            min-height: 100vh;
            color: #e2e8f0;
        }

        /* Efecto Cristal (Glassmorphism) */
        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .game-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255,255,255,0.05);
            background: #1e293b;
            overflow: hidden;
            border-radius: 16px;
        }
        
        .game-card:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.5), 0 10px 10px -5px rgba(0, 0, 0, 0.4);
            border-color: #6366f1; /* Borde lila al pasar el ratón */
        }

        /* Imagen Placeholder con Gradiente */
        .card-img-top-placeholder {
            height: 160px;
            background: linear-gradient(135deg, #4f46e5 0%, #ec4899 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: rgba(255,255,255,0.3);
            position: relative;
        }

        .score-badge {
            position: absolute;
            bottom: -15px;
            right: 15px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.2rem;
            border: 4px solid #1e293b;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.5);
        }

        .stat-card {
            border-left: 4px solid;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent py-3">
        <div class="container">
            <a class="navbar-brand fw-bold fs-3" href="#">
                <i class="bi bi-controller text-primary me-2"></i>Game<span class="text-primary">Vault</span>
            </a>
            
            <div class="d-flex gap-3">
                <div class="input-group">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                    <input type="text" id="searchInput" class="form-control bg-dark border-secondary text-light" placeholder="Buscar título...">
                </div>
                <a href="{{ route('videojuegos.create') }}" class="btn btn-primary fw-bold px-4 d-flex align-items-center shadow-lg">
                    <i class="bi bi-plus-circle-fill me-2"></i> Nuevo
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="glass-panel p-4 rounded-4 stat-card" style="border-left-color: #3b82f6;">
                    <h6 class="text-secondary text-uppercase mb-1">Total Juegos</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ $videojuegos->count() }}</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-panel p-4 rounded-4 stat-card" style="border-left-color: #10b981;">
                    <h6 class="text-secondary text-uppercase mb-1">Valor Colección</h6>
                    <h2 class="fw-bold mb-0 display-6">{{ number_format($videojuegos->sum('precio'), 2) }} €</h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="glass-panel p-4 rounded-4 stat-card" style="border-left-color: #f59e0b;">
                    <h6 class="text-secondary text-uppercase mb-1">Mejor Juego</h6>
                    <h2 class="fw-bold mb-0 fs-3 text-truncate">
                        {{ $videojuegos->sortByDesc('puntuacion')->first()->titulo ?? 'N/A' }}
                    </h2>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success border-0 bg-success bg-opacity-25 text-white mb-4 rounded-3 d-flex align-items-center">
                <i class="bi bi-check-circle-fill me-3 fs-4"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4" id="gamesContainer">
            
            @forelse($videojuegos as $juego)
                <div class="col game-item">
                    <div class="card h-100 game-card text-light">
                        
                        <!-- Iconos de bootstrap para diferentes plataformas -->
                        <div class="card-img-top-placeholder">
                            @if(str_contains(strtolower($juego->plataforma), 'play') || str_contains(strtolower($juego->plataforma), 'ps')) 
                                <i class="bi bi-playstation"></i>
                            @elseif(str_contains(strtolower($juego->plataforma), 'xbox'))
                                <i class="bi bi-xbox"></i>
                            @elseif(str_contains(strtolower($juego->plataforma), 'switch') || str_contains(strtolower($juego->plataforma), 'nintendo'))
                                <i class="bi bi-nintendo-switch"></i>
                            @elseif(str_contains(strtolower($juego->plataforma), 'pc'))
                                <i class="bi bi-pc-display"></i>
                            @elseif(str_contains(strtolower($juego->plataforma), 'móvil') || str_contains(strtolower($juego->plataforma), 'movil'))
                                <i class="bi bi-phone"></i> @elseif(str_contains(strtolower($juego->plataforma), 'arcade'))
                                <i class="bi bi-joystick"></i> @else
                                <i class="bi bi-controller"></i> @endif

                            @php
                                $notaColor = 'bg-danger';
                                if($juego->puntuacion >= 8) $notaColor = 'bg-success';
                                elseif($juego->puntuacion >= 5) $notaColor = 'bg-warning text-dark';
                            @endphp
                            <div class="score-badge {{ $notaColor }}">
                                {{ $juego->puntuacion ?? '-' }}
                            </div>
                        </div>

                        <div class="card-body pt-4">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold text-truncate title-search" title="{{ $juego->titulo }}">
                                    {{ $juego->titulo }}
                                </h5>
                            </div>
                            
                            <div class="mb-3">
                                <span class="badge bg-secondary bg-opacity-25 text-light border border-secondary border-opacity-25 rounded-pill">
                                    {{ $juego->plataforma }}
                                </span>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill ms-1">
                                    {{ number_format($juego->precio, 2) }} €
                                </span>
                            </div>

                            <div class="d-flex align-items-center text-secondary small mb-2">
                                <i class="bi bi-building me-2"></i> {{ $juego->desarrollador }}
                            </div>
                            <div class="d-flex align-items-center text-secondary small">
                                <i class="bi bi-calendar-event me-2"></i> {{ \Carbon\Carbon::parse($juego->fecha_lanzamiento)->format('d M, Y') }}
                            </div>
                            
                            <div class="mt-3 text-warning">
                                @for($i = 1; $i <= 10; $i+=2)
                                    @if($juego->puntuacion >= $i) <i class="bi bi-star-fill"></i>
                                    @else <i class="bi bi-star"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>

                        <div class="card-footer bg-transparent border-top border-secondary border-opacity-25 p-3">
                            <div class="row g-2">
                                <div class="col-6">
                                    <a href="{{ route('videojuegos.edit', $juego->id) }}" class="btn btn-outline-light w-100 btn-sm rounded-pill opacity-75 hover-opacity-100">
                                        Editar
                                    </a>
                                </div>
                                <div class="col-6">
                                    <form action="{{ route('videojuegos.destroy', $juego->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100 btn-sm rounded-pill opacity-75 hover-opacity-100" onclick="return confirm('¿Eliminar definitivamente?')">
                                            Borrar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="glass-panel p-5 rounded-4 mx-auto" style="max-width: 500px;">
                        <i class="bi bi-disc text-secondary display-1 mb-3"></i>
                        <h3>Sin datos todavía</h3>
                        <p class="text-muted">Parece que tu biblioteca está vacía.</p>
                        <a href="{{ route('videojuegos.create') }}" class="btn btn-primary">Añadir primer juego</a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <script>
        document.getElementById('searchInput').addEventListener('keyup', function() {
            let filter = this.value.toLowerCase();
            let games = document.querySelectorAll('.game-item');

            games.forEach(function(game) {
                let title = game.querySelector('.title-search').textContent.toLowerCase();
                if (title.includes(filter)) {
                    game.style.display = ''; // Mostrar
                } else {
                    game.style.display = 'none'; // Ocultar
                }
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>