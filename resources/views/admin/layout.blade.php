<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Panel de Administración')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            overflow-x: hidden;
        }
        #sidebar {
            height: 100vh;
            position: fixed;
            width: 220px;
            background-color: #343a40;
            padding-top: 20px;
        }
        #sidebar a {
            color: #fff;
            display: block;
            padding: 10px;
            text-decoration: none;
        }
        #sidebar a:hover {
            background-color: #495057;
        }
        #sidebar .collapse.show {
            background-color: #495057;
        }
        #content {
            margin-left: 220px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div id="sidebar">
        <h4 class="text-center text-white mb-4">
            <a href="{{ route('admin.dashboard') }}" class="text-white text-decoration-none">
                <i class="fas fa-coffee"></i> Admin Café
            </a>
        </h4>

        <a href="{{ route('admin.cursos') }}" class="nav-link">
            <i class="fas fa-book"></i> Gestionar Cursos
        </a>

        <div class="accordion accordion-flush" id="accordionSidebar">
            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegional" aria-expanded="false">
                        Regionales
                    </button>
                </h2>
                <div id="collapseRegional" class="accordion-collapse collapse {{ request()->is('admin/regional/*') ? 'show' : '' }}">
                    <div class="accordion-body p-0">
                        <a href="{{ route('admin.regional.lapaz') }}" class="nav-link">La Paz</a>
                        <a href="{{ route('admin.regional.santacruz') }}" class="nav-link">Santa Cruz</a>
                        <a href="{{ route('admin.regional.cochabamba') }}" class="nav-link">Cochabamba</a>
                        <a href="{{ route('admin.regional.beni') }}" class="nav-link">Beni</a>
                    </div>
                </div>
            </div>

            <div class="accordion-item bg-transparent border-0">
                <h2 class="accordion-header">
                    <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNotificaciones" aria-expanded="false">
                        Notificaciones
                    </button>
                </h2>
                <div id="collapseNotificaciones" class="accordion-collapse collapse {{ request()->is('admin/notificaciones/*') ? 'show' : '' }}">
                    <div class="accordion-body p-0">
                        <a href="{{ route('admin.notificaciones.3meses') }}" class="nav-link">Cursos por vencer en 3 meses</a>
                        <a href="{{ route('admin.notificaciones.6meses') }}" class="nav-link">Cursos por vencer en 6 meses</a>
                        <a href="{{ route('admin.notificaciones.vencidos') }}" class="nav-link">Cursos vencidos</a>
                    </div>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.logout') }}" class="nav-link text-danger mt-4">
            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
        </a>
    </div>

    <div id="content">
        @yield('content')
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

    @stack('scripts')
</body>
</html>


