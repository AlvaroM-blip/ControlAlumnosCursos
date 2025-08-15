?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Curso</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-coffee"></i> Admin Café
            </a>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-book-open"></i> Editar Curso</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.cursos.update', $curso->CI) }}">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">CI Alumno</label>
                                        <input type="text" value="{{ $curso->CI }}" class="form-control" disabled>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre Alumno</label>
                                        <input type="text" name="NOMBRE_ALUMNO" value="{{ $curso->NOMBRE_ALUMNO }}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Nombre Curso</label>
                                        <input type="text" name="NOMBRE_CURSO" value="{{ $curso->NOMBRE_CURSO }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Código Curso</label>
                                        <input type="text" name="CODIGO_CURSO" value="{{ $curso->CODIGO_CURSO }}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Sigla</label>
                                        <input type="text" name="SIGLA" value="{{ $curso->SIGLA }}" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
    <div class="mb-3">
        <label class="form-label">Regional</label>
        <select name="REGIONAL" class="form-select" required>
            <option value="">Seleccione una opción</option>
            <option value="REGIONAL LA PAZ" {{ $curso->REGIONAL == 'REGIONAL LA PAZ' ? 'selected' : '' }}>REGIONAL LA PAZ</option>
            <option value="REGIONAL SANTA CRUZ" {{ $curso->REGIONAL == 'REGIONAL SANTA CRUZ' ? 'selected' : '' }}>REGIONAL SANTA CRUZ</option>
            <option value="REGIONAL COCHABAMBA" {{ $curso->REGIONAL == 'REGIONAL COCHABAMBA' ? 'selected' : '' }}>REGIONAL COCHABAMBA</option>
            <option value="REGIONAL BENI" {{ $curso->REGIONAL == 'REGIONAL BENI' ? 'selected' : '' }}>REGIONAL BENI</option>
        </select>
    </div>
</div>


                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Fecha</label>
                                        <input type="date" name="FECHA" value="{{ $curso->FECHA }}" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.cursos') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Actualizar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>