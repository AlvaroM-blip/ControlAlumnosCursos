@extends('admin.layout')

@section('title', 'Regional {{ $regional }} - Admin Café')

@section('content')
<div class="container py-4">
    <h2><i class="fas fa-map-marker-alt"></i> Regional {{ $regional }}</h2>
    
    <!-- Navegación por pestañas -->
    <ul class="nav nav-tabs mt-4" id="areasTabs" role="tablist">
        @foreach($areas as $index => $areaName)
        <li class="nav-item" role="presentation">
            <button class="nav-link {{ $index == 0 ? 'active' : '' }}" 
                    id="tab-{{ strtolower($areaName) }}" 
                    data-bs-toggle="tab" 
                    data-bs-target="#content-{{ strtolower($areaName) }}" 
                    type="button" 
                    role="tab">
                {{ $areaName }}
            </button>
        </li>
        @endforeach
    </ul>

    <!-- Contenido de las pestañas -->
    <div class="tab-content mt-3" id="areasTabContent">
        @foreach($areas as $index => $areaName)
        <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" 
             id="content-{{ strtolower($areaName) }}" 
             role="tabpanel">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Área {{ $areaName }}</h5>
                    <p class="card-text">Contenido del área {{ $areaName }} para la regional {{ $regional }}.</p>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> 
                        Esta sección estará disponible próximamente.
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection