<!doctype html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Añadir Juego - GameVault</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #0f172a;
            background-image: 
                radial-gradient(at 0% 0%, hsla(253,16%,7%,1) 0, transparent 50%), 
                radial-gradient(at 50% 0%, hsla(225,39%,30%,1) 0, transparent 50%), 
                radial-gradient(at 100% 0%, hsla(339,49%,30%,1) 0, transparent 50%);
            min-height: 100vh;
            color: #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass-panel {
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            border-radius: 24px;
        }

        .form-control, .form-select {
            background-color: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            padding: 12px 15px;
            border-radius: 12px;
        }

        /* Color de las opciones al desplegar */
        option {
            background-color: #1e293b;
            color: white;
        }

        .form-control:focus, .form-select:focus {
            background-color: rgba(15, 23, 42, 0.8);
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.2);
            color: white;
        }

        .form-label {
            font-size: 0.9rem;
            color: #94a3b8;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-range::-webkit-slider-thumb {
            background: #6366f1;
        }

        .btn-gradient {
            background: linear-gradient(135deg, #4f46e5 0%, #ec4899 100%);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -10px rgba(79, 70, 229, 0.5);
            color: white;
        }
    </style>
</head>
<body class="py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                
                <div class="mb-4">
                    <a href="{{ route('videojuegos.index') }}" class="text-decoration-none text-secondary d-inline-flex align-items-center hover-white transition">
                        <i class="bi bi-arrow-left me-2"></i> Volver a la colección
                    </a>
                </div>

                <div class="glass-panel p-5">
                    
                    <div class="text-center mb-5">
                        <h2 class="fw-bold display-6 mb-2">Nuevo Juego</h2>
                        <p class="text-secondary">Añade un nuevo título a tu biblioteca digital</p>
                    </div>

                    <form action="{{ route('videojuegos.store') }}" method="POST">
                        @csrf

                        <div class="row g-4">
                            
                            <div class="col-12">
                                <label class="form-label"><i class="bi bi-controller me-2"></i>Título del Juego</label>
                                <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo') }}" placeholder="Ej: Minecraft Java Edition" autofocus>
                                @error('titulo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-hdd-rack me-2"></i>Plataforma</label>
                                <select class="form-select @error('plataforma') is-invalid @enderror" name="plataforma">
                                    <option value="" selected disabled>Selecciona una opción...</option>
                                    
                                    @foreach(['PlayStation', 'Xbox', 'PC', 'Nintendo', 'Móvil', 'Arcade'] as $opcion)
                                        <option value="{{ $opcion }}" {{ old('plataforma') == $opcion ? 'selected' : '' }}>
                                            {{ $opcion }}
                                        </option>
                                    @endforeach

                                </select>
                                @error('plataforma')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-building me-2"></i>Estudio / Desarrollador</label>
                                <input type="text" name="desarrollador" class="form-control @error('desarrollador') is-invalid @enderror" value="{{ old('desarrollador') }}" placeholder="Ej: Steam, Ubisoft...">
                                @error('desarrollador')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-calendar-event me-2"></i>Fecha de Lanzamiento</label>
                                <input type="date" name="fecha_lanzamiento" class="form-control @error('fecha_lanzamiento') is-invalid @enderror" value="{{ old('fecha_lanzamiento') }}">
                                @error('fecha_lanzamiento')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label"><i class="bi bi-tag me-2"></i>Precio (€)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary">€</span>
                                    <input type="number" step="0.01" name="precio" class="form-control @error('precio') is-invalid @enderror" value="{{ old('precio') }}" placeholder="0.00">
                                </div>
                                @error('precio')
                                    <div class="d-block invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <div class="d-flex justify-content-between align-items-end mb-2">
                                    <label class="form-label mb-0"><i class="bi bi-star me-2"></i>Tu Puntuación</label>
                                    <span class="h4 fw-bold text-primary mb-0" id="scoreValue">5</span>
                                </div>
                                <input type="range" class="form-range" min="0" max="10" step="1" name="puntuacion" id="scoreRange" value="{{ old('puntuacion', 5) }}">
                                <div class="d-flex justify-content-between text-muted small px-1">
                                    <span>0</span>
                                    <span>5</span>
                                    <span>10</span>
                                </div>
                            </div>

                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-gradient btn-lg">
                                Guardar en la Biblioteca
                            </button>
                            <a href="{{ route('videojuegos.index') }}" class="btn btn-link text-secondary text-decoration-none">
                                Cancelar operación
                            </a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const range = document.getElementById('scoreRange');
        const valueDisplay = document.getElementById('scoreValue');
        
        // Función para cambiar color y número
        function updateSlider(val) {
            valueDisplay.textContent = val;
            if(val >= 8) valueDisplay.className = 'h4 fw-bold text-success mb-0';
            else if(val >= 5) valueDisplay.className = 'h4 fw-bold text-warning mb-0';
            else valueDisplay.className = 'h4 fw-bold text-danger mb-0';
        }

        range.addEventListener('input', function() {
            updateSlider(this.value);
        });

        // Inicializar
        updateSlider(range.value);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>