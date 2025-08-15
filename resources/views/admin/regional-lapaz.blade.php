@extends('admin.layout')

@section('title', 'Regional La Paz - Admin Café')

@section('content')
{{-- ======================= MÓDULO: Cabecera General ======================= --}}
<div class="container-fluid py-4">
    <!-- Header con gradiente -->
    <div class="header-section mb-4">
        <div class="d-flex align-items-center">
            <div class="icon-wrapper me-3">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
                <h2 class="page-title mb-1">Regional {{ $regional }}</h2>
                <p class="page-subtitle mb-0">Gestión de áreas y certificaciones</p>
            </div>
        </div>
    </div>
    
    {{-- Mensajes de estado mejorados --}}
    @foreach(['success' => 'alert-success', 'error' => 'alert-danger'] as $type => $class)
        @if(session($type))
            <div class="alert {{ $class }} alert-dismissible fade show modern-alert" role="alert">
                <i class="fas fa-{{ $type === 'success' ? 'check-circle' : 'exclamation-triangle' }} me-2"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- ======================= MÓDULO: Tabs de Áreas Mejoradas ======================= --}}
    <div class="tabs-container">
        <ul class="nav nav-tabs modern-tabs" id="areaTabs" role="tablist">
            @foreach($areas as $index => $area)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $index === 0 ? 'active' : '' }}" 
                            id="tab-{{ $area }}" 
                            data-bs-toggle="tab" 
                            data-bs-target="#area-{{ $area }}" 
                            type="button" 
                            role="tab">
                        <span class="tab-icon">📋</span>
                        {{ $area }}
                    </button>
                </li>
            @endforeach
        </ul>
    </div>

    {{-- ======================= MÓDULO: Contenido de cada Área ======================= --}}
    <div class="tab-content mt-0" id="tabContent">
        @foreach($areas as $index => $area)
            <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                 id="area-{{ $area }}" 
                 role="tabpanel">
                <div class="card modern-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="area-badge">{{ $area }}</span>
                            </div>
                            <button type="button" class="btn btn-import" data-bs-toggle="modal" data-bs-target="#importModal" data-area="{{ $area }}">
                                <i class="fas fa-file-excel me-2"></i>
                                Importar Excel
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-modern tabla-area" 
                                   id="tabla-{{ $area }}" 
                                   style="width: 100%;">
                                <thead id="thead-{{ $area }}">
                                    <!-- Las columnas se generarán dinámicamente -->
                                </thead>
                                <tbody>
                                    <!-- DataTable llenará esto -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

{{-- ======================= MÓDULO: Estilos Profesionales ======================= --}}
<style>
/* Header moderno */
.header-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 2rem;
    color: white;
    position: relative;
    overflow: hidden;
}

.header-section::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
}

.icon-wrapper {
    background: rgba(255,255,255,0.2);
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    position: relative;
    z-index: 1;
}

.page-title {
    font-weight: 600;
    margin: 0;
    position: relative;
    z-index: 1;
}

.page-subtitle {
    opacity: 0.9;
    font-size: 0.95rem;
    position: relative;
    z-index: 1;
}

/* Alertas modernas */
.modern-alert {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
}

/* Tabs mejoradas */
.tabs-container {
    background: white;
    border-radius: 12px;
    padding: 0.5rem;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    margin-bottom: 1.5rem;
}

.modern-tabs {
    border-bottom: none;
}

.modern-tabs .nav-link {
    border: none;
    border-radius: 8px;
    margin: 0 0.25rem;
    padding: 0.75rem 1.25rem;
    color: #6c757d;
    font-weight: 500;
    transition: all 0.3s ease;
    position: relative;
}

.modern-tabs .nav-link:hover {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
}

.modern-tabs .nav-link.active {
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.tab-icon {
    margin-right: 0.5rem;
    font-size: 0.9rem;
}

/* Card moderna */
.modern-card {
    border: none;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    overflow: hidden;
}

.modern-card .card-header {
    background: linear-gradient(135deg, #f8f9ff 0%, #f1f3ff 100%);
    border-bottom: 1px solid #e9ecef;
    padding: 1.25rem;
}

.area-badge {
    background: linear-gradient(135deg, #46afe0ff, #5955d9ff);
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9rem;
}

/* Botón importar mejorado */
.btn-import {
    background: linear-gradient(135deg, #28a745, #20c997);
    border: none;
    color: white;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.btn-import:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(40, 167, 69, 0.3);
    color: white;
}

/* Tabla moderna */
.table-modern {
    border-collapse: separate;
    border-spacing: 0;
}

.table-modern th {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    border: none;
    color: #495057;
    font-weight: 600;
    font-size: 0.85rem;
    padding: 1rem 0.75rem;
    position: sticky;
    top: 0;
    z-index: 10;
    text-align: center;
}

.table-modern td {
    border: none;
    border-bottom: 1px solid #f1f3f4;
    vertical-align: middle;
    padding: 0.5rem;
}

.table-modern tbody tr:hover {
    background-color: rgba(102, 126, 234, 0.05);
}

/* Curso info mejorado */
.curso-prioritario { 
    background: linear-gradient(135deg, #e8f8e8, #f0fdf0) !important; 
    border-left: 4px solid #22c55e !important; 
    border-radius: 8px !important;
}

.curso-sms { 
    background: linear-gradient(135deg, #fff3cd, #fefce8) !important; 
    border-left: 4px solid #f59e0b !important; 
    border-radius: 8px !important;
}

.curso-adicional { 
    background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important; 
    border-left: 4px solid #64748b !important; 
    border-radius: 8px !important;
}

.curso-info { 
    border-radius: 8px !important; 
    min-height: 80px; 
    display: flex; 
    flex-direction: column; 
    justify-content: space-between;
    transition: all 0.2s ease;
}

.curso-info:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

/* Badges mejorados */
.badge {
    font-size: 0.65rem;
    padding: 0.4rem 0.7rem;
    border-radius: 6px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.badge.bg-danger {
    background: linear-gradient(135deg, #dc3545, #c82333) !important;
    box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
}

.badge.bg-danger-light {
    background: linear-gradient(135deg, #f8d7da, #f5c6cb) !important;
    color: #721c24 !important;
    animation: pulse 2s infinite;
    box-shadow: 0 2px 8px rgba(248, 215, 218, 0.4);
}

.badge.bg-warning {
    background: linear-gradient(135deg, #ffc107, #e0a800) !important;
    color: #212529 !important;
    box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
}

.badge.bg-success {
    background: linear-gradient(135deg, #28a745, #20c997) !important;
    box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
}

/* DataTables mejorado */
.dataTables_wrapper {
    font-size: 0.9rem;
}

.dataTables_filter {
    display: none !important;
}

.DTFC_LeftBodyLiner {
    background: white;
    box-shadow: 4px 0 15px rgba(0,0,0,0.1);
}

/* Animaciones */
@keyframes pulse {
    0% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.8; transform: scale(1.05); }
    100% { opacity: 1; transform: scale(1); }
}

/* Responsive */
@media (max-width: 768px) {
    .header-section {
        padding: 1.5rem;
    }
    
    .modern-tabs .nav-link {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }
}
</style>

<!-- Modal Importar Mejorado -->
<div class="modal fade" id="importModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" action="{{ route('admin.regional.import') }}" enctype="multipart/form-data" class="modal-content modern-card">
            @csrf
            <input type="hidden" name="area" id="modalArea">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-file-excel me-2 text-success"></i>
                    Importar Excel - <span id="areaTitle" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-bold">Seleccionar archivo Excel:</label>
                    <input type="file" name="archivo_excel" class="form-control" accept=".xlsx,.xls" required>
                    <div class="form-text">Formatos soportados: .xlsx, .xls</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-import">
                    <i class="fas fa-upload me-2"></i>Importar
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
console.log('Script cargado para Regional La Paz');

$(document).ready(function() {
    console.log('Document ready ejecutado');
    
    window.areas = @json($areas);
    window.codigosPrioridad = @json($codigosPrioridad);
    console.log('Áreas encontradas:', window.areas);
    
    setupEventHandlers();
    
    // Inicializar solo la primera área (SSEI)
    initializeAreaTable('SSEI');
    
    // Cargar otras áreas cuando se haga clic en su tab
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        const area = $(e.target).text().trim().replace('📋', '').trim();
        const tableId = `#tabla-${area}`;
        
        if (!$.fn.DataTable.isDataTable(tableId)) {
            console.log('Cargando área:', area);
            initializeAreaTable(area);
        }
    });
});

// ======================= CONFIGURACIÓN DE EVENTOS ======================= 
function setupEventHandlers() {
    // Modal para importar
    $('#importModal').on('show.bs.modal', function (event) {
        const button = $(event.relatedTarget);
        const area = button.data('area');
        $('#modalArea').val(area);
        $('#areaTitle').text(area);
    });

    // Recargar después de importar
    @if(session('success'))
        setTimeout(() => location.reload(), 2000);
    @endif
}

// ======================= CONFIGURACIÓN DE CURSOS ======================= 
const courseConfig = {
    prioritario: {
        prefix: 'curso_prioritario_',
        title: (area, index) => window.codigosPrioridad?.[area]?.[index - 1] || `Curso ${area} ${index}`,
        className: 'curso-prioritario'
    },
    sms: {
        prefix: 'curso_sms_',
        title: (area, index) => `SMS ${index}`,
        className: 'curso-sms'
    },
    adicional: {
        prefix: 'curso_adicional_',
        title: (area, index) => `Adicional ${index}`,
        className: 'curso-adicional'
    }
};

// ======================= RENDERIZADOR DE CELDA DE CURSO ======================= 
function renderCourseCell(courseData) {
    const { curso, fecha, renovacion, estado, estado_class } = courseData;
    
    if (!curso || curso === 'No tiene') {
        return '<div class="text-muted text-center p-2">No tiene</div>';
    }

    let estadoBadge = '';
    const estadoClass = estado_class || '';
    
    switch(estado) {
        case 'Vencido':
            estadoBadge = '<span class="badge bg-danger">Vencido</span>';
            break;
        case '¡RENOVAR URGENTE!':
            estadoBadge = '<span class="badge bg-danger-light">¡RENOVAR URGENTE!</span>';
            break;
        case 'Por Vencer':
            estadoBadge = '<span class="badge bg-warning text-dark">Por Vencer</span>';
            break;
        case 'Vigente':
            estadoBadge = '<span class="badge bg-success">Vigente</span>';
            break;
        default:
            estadoBadge = '<span class="badge bg-secondary">-</span>';
    }

    return `
        <div class="curso-info p-2">
            <div class="fw-bold text-dark mb-1">${curso}</div>
            <div class="text-muted small mb-1">📅 ${fecha}</div>
            <div class="text-muted small mb-1">🔄 ${renovacion}</div>
            <div class="text-center">${estadoBadge}</div>
        </div>
    `;
}

// ======================= CONFIGURACIÓN DE DATATABLE ======================= 
const dataTableConfig = {
    pageLength: 25,
    order: [[0, 'asc']],
    deferRender: true,
    stateSave: true,
    language: {
        processing: "Procesando...",
        loadingRecords: "Cargando...",
        emptyTable: "No hay datos disponibles",
        info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
        infoEmpty: "Mostrando 0 a 0 de 0 registros",
        infoFiltered: "(filtrado de _MAX_ registros totales)",
        lengthMenu: "Mostrar _MENU_ registros",
        search: "Buscar:",
        zeroRecords: "No se encontraron registros coincidentes",
        paginate: {
            first: "Primero",
            last: "Último",
            next: "Siguiente",
            previous: "Anterior"
        }
    }
};

// ======================= INICIALIZADOR DE TABLA POR ÁREA ======================= 
function initializeAreaTable(area) {
    const tableId = `#tabla-${area}`;
    const ajaxUrl = `/admin/regional/lapaz/${area}/data`;

    console.log('🔄 Inicializando tabla para:', area);
    console.log('📡 URL Ajax:', ajaxUrl);

    $(tableId).DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        stateSave: true,
        ajax: {
            url: ajaxUrl,
            type: 'GET',
            error: function(xhr, error, thrown) {
                console.error('❌ Error AJAX para', area, ':', {
                    error,
                    status: xhr.status,
                    responseText: xhr.responseText
                });
            }
        },
        columns: generateStaticColumns(area),
        pageLength: 25,
        order: [[0, 'asc']],
        scrollX: true,
        scrollY: '485px',
        fixedColumns: {
            leftColumns: 2
        },
        searching: true,
        language: dataTableConfig.language,
        drawCallback: function() {
            console.log('✅ Tabla cargada para:', area);
        },
        initComplete: function() {
            this.api().columns([0, 1]).every(function() {
                var column = this;
                var input = $('<input type="text" placeholder="Buscar..." class="form-control form-control-sm" />')
                    .appendTo($(column.header()))
                    .on('keyup change clear', function() {
                        if (column.search() !== this.value) {
                            column.search(this.value).draw();
                        }
                    });
            });
        }
    });
}

function generateStaticColumns(area) {
    const columns = [
        { data: 'CI', title: 'CI', width: '80px' },
        { data: 'NOMBRE', title: 'Nombre', width: '180px' }
    ];
    
    // Cursos prioritarios
    const prioCount = window.codigosPrioridad[area]?.length || 0;
    for(let i = 1; i <= prioCount; i++) {
        columns.push({
            data: null,
            title: `${window.codigosPrioridad[area][i-1] || `P${i}`}`,
            width: '200px',
            className: 'curso-prioritario',
            render: (data, type, row) => renderCourseCell({
                curso: row[`curso_prioritario_${i}`],
                fecha: row[`fecha_prioritario_${i}`],
                renovacion: row[`renovacion_prioritario_${i}`],
                estado: row[`estado_prioritario_${i}`],
                estado_class: row[`estado_class_prioritario_${i}`]
            })
        });
    }
    
    // SMS si no es área SMS
    if(area !== 'SMS') {
        for(let i = 1; i <= 6; i++) {
            columns.push({
                data: null,
                title: `${['NAABOL.SMS.A3.ISM', 'NAABOL.SMS.A3.CRM', 'NAABOL.SMS.A2.FFHH', 'NAABOL.SMS.A2.L SMS', 'NAABOL.SMS.B1.L SMS', 'NAABOL.SMS.C.ESMS'][i-1] || `SMS${i}`}`,
                width: '200px',
                className: 'curso-sms',
                render: (data, type, row) => renderCourseCell({
                    curso: row[`curso_sms_${i}`],
                    fecha: row[`fecha_sms_${i}`],
                    renovacion: row[`renovacion_sms_${i}`],
                    estado: row[`estado_sms_${i}`],
                    estado_class: row[`estado_class_sms_${i}`]
                })
            });
        }
    }
    
    for(let i = 1; i <= 10; i++) {
        columns.push({
            data: null,
            title: `A${i}`,
            width: '200px',
            className: 'curso-adicional',
            render: (data, type, row) => renderCourseCell({
                curso: row[`curso_adicional_${i}`],
                fecha: row[`fecha_adicional_${i}`],
                renovacion: row[`renovacion_adicional_${i}`],
                estado: row[`estado_adicional_${i}`],
                estado_class: row[`estado_class_adicional_${i}`]
            })
        });
    }
    
    return columns;
}
</script>
@endpush