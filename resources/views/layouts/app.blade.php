<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistema Académico')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Asegurar que el navbar tenga el z-index correcto */
        .navbar {
            z-index: 1050;
        }

        /* Mejorar la visibilidad del dropdown */
        .dropdown-menu {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }

        /* Mostrar dropdown al hacer hover */
        .nav-item.dropdown:hover .dropdown-menu {
            display: block;
        }

        /* Efecto hover en items del dropdown */
        .dropdown-item:hover {
            background-color: #0d6efd;
            color: white;
        }

        /* Espaciado del contenido principal */
        main {
            min-height: calc(100vh - 200px);
        }

        /* Estilo para el mensaje de éxito */
        .alert {
            border-radius: 0.5rem;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">Sistema Académico</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <!-- Selección Materias Bajas -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navSeleccion" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            Selección Materias Bajas
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navSeleccion">
                            <li>
                                <a class="dropdown-item" href="{{ route('Seleccion.index') }}">
                                    <i class="bi bi-list-ul"></i> Mostrar
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item" href="{{ route('Seleccion.create') }}">
                                    <i class="bi bi-plus-circle"></i> Agregar
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main class="container py-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-3 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; 2025 Sistema Académico. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle (incluye Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
</html>