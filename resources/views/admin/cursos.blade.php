@extends('admin.layout')

@section('title', 'Gestionar Cursos - Admin Café')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="fas fa-book"></i> Gestionar Cursos</h2>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fas fa-file-excel"></i> Importar Excel
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="tabla-cursos" style="width:100%">
                    <thead>
                        <tr>
                            <th>CI</th>
                            <th>NOMBRE ALUMNO</th>
                            <th>NOMBRE CURSO</th>
                            <th>CODIGO CURSO</th>
                            <th>SIGLA</th>
                            <th>FECHA</th>
                            <th>REGIONAL</th>
                            <th>Acciones</th>
                        </tr>
                        <tr>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" /></th>
                            <th></th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Importar -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('admin.cursos.import') }}" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Importar Excel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <input type="file" name="archivo_excel" class="form-control" required>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success">Importar</button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    var table = $('#tabla-cursos').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('admin.cursos.data') }}",
        pageLength: 25,
        order: [[5, 'desc']],
        dom: 'lrtip',
        columns: [
            { data: 'CI' },
            { data: 'NOMBRE_ALUMNO' },
            { data: 'NOMBRE_CURSO' },
            { data: 'CODIGO_CURSO' },
            { data: 'SIGLA' },
            { data: 'FECHA' },
            { data: 'REGIONAL' },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <a href="/admin/cursos/${row.CI}/edit" class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="/admin/cursos/${row.CI}" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar este curso?');">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    `;
                }
            }
        ],
        initComplete: function () {
            this.api().columns([0,1,2,3,4,5]).every(function () {
                var column = this;
                $('input', column.header()).on('keyup change clear', function () {
                    if (column.search() !== this.value) {
                        column.search(this.value).draw();
                    }
                });
            });
        }
    });
});
</script>
@endpush

@endsection
