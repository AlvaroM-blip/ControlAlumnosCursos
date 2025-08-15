<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .alert-custom {
            border-left: 4px solid;
            border-radius: 8px;
        }
        .badge-vencido {
            background-color: #dc3545;
            animation: parpadeo 1s infinite;
        }
        .badge-urgente {
            background-color: #dc3545;
            animation: parpadeo 1.5s infinite;
        }
        .badge-advertencia {
            background-color: #ffc107;
            animation: parpadeo 2s infinite;
        }
        @keyframes parpadeo {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.3; }
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">📚 Cursos de CI: {{ $ci }}</h2>
    <!-- Alertas de cursos VENCIDOS -->
    @if(count($cursosVencidos) > 0)
        <div class="alert alert-danger alert-custom mb-4">
            <h5 class="alert-heading">🚨 CURSOS VENCIDOS</h5>
            <p class="mb-2"><strong>¡ATENCIÓN!</strong> Los siguientes cursos ya han vencido:</p>
            <ul class="mb-0">
                @foreach($cursosVencidos as $curso)
                    <?php
                        $fechaRenovacion = \Carbon\Carbon::parse($curso->FECHA)->addYears(2);
                        $diasVencidos = abs(\Carbon\Carbon::now()->diffInDays($fechaRenovacion, false));
                    ?>
                    <li>
                        <strong>{{ $curso->NOMBRE_CURSO }}</strong> - 
                        Venció el {{ $fechaRenovacion->format('d/m/Y') }}
                        <span class="badge badge-vencido text-white ms-2">{{ $diasVencidos }} días vencido</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <!-- Alertas de cursos URGENTES (3 meses) -->
    @if(count($cursosAlerta3Meses) > 0)
        <div class="alert alert-danger alert-custom mb-4">
            <h5 class="alert-heading">⚠️ RENOVACIÓN URGENTE</h5>
            <p class="mb-2"><strong>¡URGENTE!</strong> Los siguientes cursos vencerán en menos de 3 meses:</p>
            <ul class="mb-0">
                @foreach($cursosAlerta3Meses as $curso)
                    <?php
                        $fechaRenovacion = \Carbon\Carbon::parse($curso->FECHA)->addYears(2);
                        $diasRestantes = \Carbon\Carbon::now()->diffInDays($fechaRenovacion, false);
                    ?>
                    <li>
                        <strong>{{ $curso->NOMBRE_CURSO }}</strong> - 
                        Vence el {{ $fechaRenovacion->format('d/m/Y') }}
                        <?php
    $semanas = floor($diasRestantes / 7);
    $diasSobrantes = $diasRestantes % 7;
?>
@if($diasRestantes < 7)
    <span class="badge badge-urgente text-white ms-2">Menos de una semana</span>
@else
    <span class="badge badge-urgente text-white ms-2">{{ $semanas }} semanas {{ $diasSobrantes > 0 ? 'y ' . $diasSobrantes . ' días' : '' }}</span>
@endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <!-- Alertas de cursos ADVERTENCIA (6 meses) -->
    @if(count($cursosAlerta6Meses) > 0)
        <div class="alert alert-warning alert-custom mb-4">
            <h5 class="alert-heading">🔔 ADVERTENCIA - RENOVACIÓN PRÓXIMA</h5>
            <p class="mb-2">Los siguientes cursos vencerán en menos de 6 meses:</p>
            <ul class="mb-0">
                @foreach($cursosAlerta6Meses as $curso)
                    <?php
                        $fechaRenovacion = \Carbon\Carbon::parse($curso->FECHA)->addYears(2);
                        $diasRestantes = \Carbon\Carbon::now()->diffInDays($fechaRenovacion, false);
                        $mesesRestantes = round($diasRestantes / 30, 1);
                    ?>
                    <li>
                        <strong>{{ $curso->NOMBRE_CURSO }}</strong> - 
                        Vence el {{ $fechaRenovacion->format('d/m/Y') }}
                        <?php
    $mesesCompletos = floor($diasRestantes / 30);
    $diasParaSemanas = $diasRestantes % 30;
    $semanasRestantes = floor($diasParaSemanas / 7);
?>
<span class="badge badge-advertencia text-dark ms-2">
    {{ $mesesCompletos }} meses{{ $semanasRestantes > 0 ? ' y ' . $semanasRestantes . ' semanas' : '' }}
</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(count($cursos) > 0)
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nombre del Alumno</th>
                    <th>Curso</th>
                    <th>Código</th>
                    <th>Sigla</th>
                    <th>Fecha</th>
                    <th>Renovación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cursos as $curso)
                    <tr>
                        <td>{{ $curso->NOMBRE_ALUMNO }}</td>
                        <td>{{ $curso->NOMBRE_CURSO }}</td>
                        <td>{{ $curso->CODIGO_CURSO }}</td>
                        <td>{{ $curso->SIGLA }}</td>
                        <td>{{ \Carbon\Carbon::parse($curso->FECHA)->format('d/m/Y') }}</td>
                        <td>{{ \Carbon\Carbon::parse($curso->FECHA)->addYears(2)->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">No tienes cursos registrados.</div>
    @endif

    <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Volver al Login</a>
</div>
</body>
</html>
