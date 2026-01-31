@extends('layouts.app')

@section('content')
<style>
    :root {
      --primary: #0A3A66;
      --accent: #1fb37a;
      --primary-dark: #0A5C42;
      --primary-light: #0aa770;
      --bg: #f4f7fa;
      --bg-light: #e9f5f8;
      --card: #ffffff;
      --radius: 12px;
      --text-dark: #1f2937;
      --text-muted: #6b7280;
    }

    .stat-card { 
        background: white; 
        border: none; 
        border-radius: 12px; 
        padding: 25px; 
        margin-bottom: 20px; 
        transition: all 0.3s ease; 
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08); 
        position: relative; 
        overflow: hidden; 
        border-left: 4px solid var(--accent);
    }
    
    .stat-card:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 8px 20px rgba(31, 179, 122, 0.15); 
    }
    
    .stat-number { 
        font-size: 2.5rem; 
        font-weight: 800; 
        margin: 15px 0; 
        line-height: 1; 
        color: var(--primary);
    }
    
    .stat-label { 
        font-size: 0.85rem; 
        text-transform: uppercase; 
        letter-spacing: 1px; 
        font-weight: 600; 
        margin-bottom: 10px; 
        color: var(--accent);
    }
    
    .stat-icon { 
        font-size: 2.2rem; 
        opacity: 0.7;
        color: var(--accent);
    }

    .card-modern { 
        border: none; 
        border-radius: 12px; 
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08); 
        transition: all 0.3s ease; 
        margin-bottom: 25px; 
        background: white;
    }
    
    .card-modern:hover { 
        box-shadow: 0 6px 16px rgba(31, 179, 122, 0.12); 
    }
    
    .card-header-modern { 
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.05) 0%, rgba(10, 58, 102, 0.05) 100%); 
        border: none; 
        border-bottom: 2px solid var(--accent); 
        padding: 20px; 
    }
    
    .card-header-modern h5 { 
        margin: 0; 
        font-weight: 700; 
        color: var(--primary); 
    }
    
    .card-header-modern i {
        color: var(--accent);
    }

    .table-modern { 
        margin-bottom: 0; 
    }
    
    .table-modern thead { 
        background-color: rgba(31, 179, 122, 0.08); 
    }
    
    .table-modern thead th {
        color: var(--primary);
        font-weight: 600;
        border-color: #e0e0e0;
    }
    
    .table-modern tbody tr { 
        transition: background-color 0.2s; 
        border-color: #f0f0f0;
    }
    
    .table-modern tbody tr:hover { 
        background-color: rgba(31, 179, 122, 0.05); 
    }
    
    .badge-custom { 
        padding: 6px 12px; 
        border-radius: 20px; 
        font-weight: 600; 
        font-size: 0.8rem;
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
    }

    .quick-card-modern {
        background: white;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        text-decoration: none;
        color: inherit;
        border: none;
        display: block;
    }

    .quick-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 16px rgba(31, 179, 122, 0.12);
    }

    .quick-icon-modern {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
        margin: 0 auto 15px;
    }

    .quick-card-modern h5 {
        color: var(--primary);
        font-weight: 700;
        margin: 0 0 8px 0;
    }

    .quick-card-modern p {
        color: var(--text-muted);
        font-size: 0.9rem;
        margin: 0;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.8rem;
    }

    .status-badge.badge-review {
        background-color: rgba(59, 130, 246, 0.1);
        color: #2563eb;
    }

    .status-badge.badge-pending {
        background-color: rgba(251, 146, 60, 0.1);
        color: #ea580c;
    }

    .status-badge.badge-completed {
        background-color: rgba(34, 197, 94, 0.1);
        color: #16a34a;
    }

    .tramite-id {
        font-weight: 600;
        color: var(--primary);
    }

    /* Table container con scroll */
    .table-container-home {
        max-height: 600px;
        overflow-y: auto;
        border-radius: 8px;
    }

    .table-container-home::-webkit-scrollbar {
        width: 8px;
    }

    .table-container-home::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .table-container-home::-webkit-scrollbar-thumb {
        background: var(--accent);
        border-radius: 10px;
        cursor: pointer;
    }

    .table-container-home::-webkit-scrollbar-thumb:hover {
        background: var(--primary-dark);
    }

    /* Vista toggle */
    .view-toggle-home {
        display: flex;
        gap: 8px;
        margin-bottom: 15px;
    }

    .view-toggle-home button {
        padding: 8px 16px;
        border: 1px solid #e5e7eb;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-muted);
        transition: all 0.3s ease;
        min-width: 40px;
        min-height: 36px;
    }

    .view-toggle-home button.active {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(31, 179, 122, 0.1);
    }

    .view-toggle-home button:hover:not(.active) {
        background: #f8fafb;
        color: var(--text-dark);
    }

    /* Tabla mejorada */
    .table-modern {
        margin-bottom: 0;
    }

    .table-modern thead th {
        padding: 12px 14px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary);
        border-color: #e5e7eb;
    }

    .table-modern tbody tr {
        transition: background-color 0.2s ease, box-shadow 0.2s ease;
        border-color: #f0f0f0;
    }

    .table-modern tbody tr:hover {
        background-color: rgba(31, 179, 122, 0.03);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.1);
    }

    .table-modern tbody td {
        padding: 14px 12px;
        font-size: 0.9rem;
        color: var(--text-dark);
        border-color: #f0f0f0;
    }

    /* Card view styling */
    .card-view-home {
        display: none;
    }

    .tramites-card-home {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }

    .tramite-item-home {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .tramite-item-home:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .tramite-item-home .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .tramite-item-home .id {
        font-weight: 700;
        color: var(--primary);
        font-size: 0.9rem;
    }

    .tramite-item-home .type {
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .tramite-item-home .info-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 0.9rem;
        color: var(--text-dark);
    }

    .tramite-item-home .info-label {
        font-weight: 600;
        color: var(--text-muted);
        min-width: 70px;
    }

    .tramite-item-home .info-value {
        color: var(--text-dark);
    }

    .badge-custom {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
        font-weight: 600;
        font-size: 0.75rem;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .status-badge.badge-review {
        background-color: rgba(59, 130, 246, 0.08);
        color: #2563eb;
    }

    .status-badge.badge-pending {
        background-color: rgba(251, 146, 60, 0.08);
        color: #ea580c;
    }

    .status-badge.badge-completed {
        background-color: rgba(34, 197, 94, 0.08);
        color: #16a34a;
    }

    .table-view-home {
        display: block;
    }

    .table-view-home.hidden {
        display: none;
    }

    .card-view-home.active {
        display: block;
    }
</style>

<div class="container-fluid py-4">
    <!-- HEADER PRINCIPAL -->
    <div class="mb-5 p-4" style="background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.08) 100%); border-radius: 1px; border-left: 5px solid var(--accent);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 style="color: var(--primary); font-weight: 700; margin: 0;"><i class="ri-home-smile-fill me-2" style="color: var(--accent);"></i>Bienvenido al Sistema MAATE</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin: 8px 0 0 0;">Gestión de autorizaciones y usos de agua</p>
            </div>
            
        </div>
    </div>
    

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 12px; border: none; box-shadow: 0 2px 8px rgba(34, 197, 94, 0.1); background-color: rgba(34, 197, 94, 0.1); color: #16a34a; margin-bottom: 20px;">
            <i class="ri-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @unless(Auth::user() && Auth::user()->id_rol == 3)
    <!-- ACCIONES RÁPIDAS -->
    <div class="mb-4">
        <h4 style="color: var(--primary); font-weight: 700; margin-bottom: 20px;">
            <i class="ri-flashlight-line me-2" style="color: var(--accent);"></i>Acciones rápidas
        </h4>
        <div class="row g-3">
            <div class="col-md-4 col-lg-2-5">
                <a href="{{ route('procesos.nueva') }}" class="quick-card-modern">
                    <div class="quick-icon-modern" style="background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%);">
                        <i class="ri-file-add-line"></i>
                    </div>
                    <h5>Nueva Autorización</h5>
                    <p>Crear nueva solicitud</p>
                </a>
            </div>

            <div class="col-md-4 col-lg-2-5">
                <a href="{{ route('procesos.renovacion') }}" class="quick-card-modern">
                    <div class="quick-icon-modern" style="background: linear-gradient(135deg, #0A5C42 0%, #1fb37a 100%);">
                        <i class="ri-refresh-line"></i>
                    </div>
                    <h5>Solicitar Renovación</h5>
                    <p>Renovar autorización</p>
                </a>
            </div>

            <div class="col-md-4 col-lg-2-5">
                <a href="{{ route('procesos.transferencia') }}" class="quick-card-modern">
                    <div class="quick-icon-modern" style="background: linear-gradient(135deg, #3B82F6 0%, #2563EB 100%);">
                        <i class="ri-shuffle-line"></i>
                    </div>
                    <h5>Transferencia</h5>
                    <p>Transferir autorización</p>
                </a>
            </div>

            <div class="col-md-4 col-lg-2-5">
                <a href="{{ route('procesos.carga') }}" class="quick-card-modern">
                    <div class="quick-icon-modern" style="background: linear-gradient(135deg, #edc731 0%, #d19111 100%);">
                        <i class="ri-upload-cloud-2-line"></i>
                    </div>
                    <h5>Carga</h5>
                    <p>Carga de procesos</p>
                </a>
            </div>

            <div class="col-md-4 col-lg-2-5">
                <a href="{{ route('procesos.busqueda') }}" class="quick-card-modern">
                    <div class="quick-icon-modern" style="background: linear-gradient(135deg, #cf9a27 0%, #cc731b 100%);">
                        <i class="ri-search-line"></i>
                    </div>
                    <h5>Búsqueda</h5>
                    <p>Búsqueda de Procesos</p>
                </a>
            </div>
        </div>
    </div>
    @endunless

    @if(Auth::user() && Auth::user()->id_rol == 1)
    <!-- ADMIN TOOLS -->
    <div class="row g-3 mb-4">
        <div class="col-md-4 col-lg-2-5">
            <a href="{{ route('admin.usuarios') }}" class="quick-card-modern">
                <div class="quick-icon-modern" style="background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);">
                    <i class="ri-team-line"></i>
                </div>
                <h5>Gestión de Usuarios</h5>
                <p>Crear y administrar usuarios</p>
            </a>
        </div>
        <div class="col-md-4 col-lg-2-5">
            <a href="{{ route('procesos.reporte') }}" class="quick-card-modern">
                <div class="quick-icon-modern" style="background: linear-gradient(135deg, #6f42c1 0%, #8b5cf6 100%);">
                    <i class="ri-file-chart-line"></i>
                </div>
                <h5>Reporte</h5>
                <p>Reporte de Procesos</p>
            </a>
        </div>
    </div>
    @endif

    <!-- REPORTES RECIENTES -->
    <div class="card-modern">
        <div class="card-header-modern">
            <h5><i class="ri-file-list-line me-2"></i>Reportes Recientes</h5>
        </div>

        <!-- Vista Toggle -->
        <div style="padding: 15px 20px; border-bottom: 1px solid #e5e7eb;">
            <div class="view-toggle-home">
                <button class="active" onclick="switchViewHome('table')" title="Vista Tabla">
                    <i class="ri-table-line"></i> Vista Tabla
                </button>
                <button onclick="switchViewHome('card')" title="Vista Tarjetas">
                    <i class="ri-layout-grid-line"></i> Vista Tarjetas
                </button>
            </div>
        </div>

        <!-- TABLA VIEW -->
        <div class="table-view-home" id="tableViewHome">
            <div class="table-responsive">
                <div class="table-container-home">
                    <table class="table table-modern">
                        <thead>
                            <tr>
                                <th>ID TRÁMITE</th>
                                <th>TIPO</th>
                                <th>CATEGORÍA</th>
                                <th>SOLICITANTE</th>
                                <th>FECHA</th>
                                <th>ESTADO</th>
                                <th style="text-align: center; width: 50px;">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($tramites as $tramite)
                                @php
                                    $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
                                    $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
                                    $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
                                    $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
                                    $estado_class = 'badge-review';
                                    $estado_text = $tramite->estado_nombre ?? 'En proceso';
                                    
                                    // Determinar categoría según tipo de trámite
                                    if (strtolower($tipo_display) === 'nueva autorización' || strtolower($tipo_display) === 'nueva') {
                                        $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : 'No especificada';
                                    } else {
                                        $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
                                    }
                                    
                                    switch(strtolower($estado_text)) {
                                        case 'en proceso':
                                        case 'en revisión':
                                            $estado_class = 'badge-review';
                                            break;
                                        case 'pendiente':
                                            $estado_class = 'badge-pending';
                                            break;
                                        case 'finalizado':
                                            $estado_class = 'badge-completed';
                                            break;
                                        default:
                                            $estado_class = 'badge-review';
                                    }
                                @endphp
                                <tr>
                                    <td class="tramite-id">{{ $tramite_id }}</td>
                                    <td>{{ $tipo_display }}</td>
                                    <td><span class="badge-custom">{{ $categoria }}</span></td>
                                    <td>{{ $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-' }}</td>
                                    <td><small style="color: var(--text-muted);">{{ $fecha_formateada }}</small></td>
                                    <td><span class="status-badge {{ $estado_class }}">{{ $estado_text }}</span></td>
                                    <td style="text-align: center;">
                                        <button onclick="abrirRequisitos({{ $tramite->id_tramite }})" class="btn btn-sm" title="Ver requisitos" style="border-radius: 6px; padding: 6px 10px; border: none; background: var(--accent); color: white; font-weight: 600; cursor: pointer;">
                                            <i class="ri-file-list-line"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-3">No hay trámites recientes</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- CARD VIEW -->
        <div class="card-view-home" id="cardViewHome">
            @if(count($tramites) > 0)
            <div class="tramites-card-home" style="padding: 20px;">
                @forelse($tramites as $tramite)
                    @php
                        $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
                        $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
                        $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
                        $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
                        $estado_class = 'badge-review';
                        $estado_text = $tramite->estado_nombre ?? 'En proceso';
                        
                        // Determinar categoría según tipo de trámite
                        if (strtolower($tipo_display) === 'nueva autorización' || strtolower($tipo_display) === 'nueva') {
                            $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : 'No especificada';
                        } else {
                            $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
                        }
                        
                        switch(strtolower($estado_text)) {
                            case 'en proceso':
                            case 'en revisión':
                                $estado_class = 'badge-review';
                                break;
                            case 'pendiente':
                                $estado_class = 'badge-pending';
                                break;
                            case 'finalizado':
                                $estado_class = 'badge-completed';
                                break;
                            default:
                                $estado_class = 'badge-review';
                        }
                    @endphp
                    <div class="tramite-item-home">
                        <div class="header">
                            <div class="id">{{ $tramite_id }}</div>
                            <div class="type">{{ $tipo_display }}</div>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Categoría:</span>
                            <span class="badge-custom">{{ $categoria }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Solicitante:</span>
                            <span class="info-value">{{ $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-' }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Fecha:</span>
                            <span class="info-value" style="color: var(--text-muted);">{{ $fecha_formateada }}</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Estado:</span>
                            <span class="status-badge {{ $estado_class }}">{{ $estado_text }}</span>
                        </div>
                        <div class="footer">
                            <button onclick="abrirRequisitos({{ $tramite->id_tramite }})" class="btn btn-sm" title="Ver requisitos" style="width: 100%; border-radius: 6px; padding: 8px 12px; border: none; background: var(--accent); color: white; font-weight: 600; display: flex; align-items: center; justify-content: center; gap: 6px; cursor: pointer;">
                                <i class="ri-file-list-line"></i> Requisitos
                            </button>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--text-muted);">
                        No hay trámites recientes
                    </div>
                @endforelse
            </div>
            @else
            <div style="text-align: center; padding: 40px; color: var(--text-muted);">
                No hay trámites recientes
            </div>
            @endif
        </div>
    </div>
</div>

<script>
function switchViewHome(view) {
    const tableView = document.getElementById('tableViewHome');
    const cardView = document.getElementById('cardViewHome');
    const buttons = document.querySelectorAll('.view-toggle-home button');
    
    buttons.forEach(btn => btn.classList.remove('active'));
    
    if (view === 'table') {
        tableView.style.display = 'block';
        cardView.classList.remove('active');
        buttons[0].classList.add('active');
        localStorage.setItem('homeView', 'table');
    } else {
        tableView.style.display = 'none';
        cardView.classList.add('active');
        buttons[1].classList.add('active');
        localStorage.setItem('homeView', 'card');
    }
}

// Restaurar vista guardada
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('homeView') || 'table';
    switchViewHome(savedView);
});

// Función para abrir modal de requisitos
function abrirRequisitos(tramiteId) {
    fetch(`{{ route('tramites.requisitos', ':id') }}`.replace(':id', tramiteId))
        .then(response => response.json())
        .then(data => {
            // Crear modal
            const modal = document.createElement('div');
            modal.className = 'modal-requisitos';
            modal.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 1000;
            `;
            
            const esCumplido = req => req.cumplido === 1;
            const contenido = data.requisitos.map(req => `
                <div style="margin: 15px 0; padding: 12px; border-left: 3px solid ${esCumplido(req) ? '#4caf50' : '#ff9800'}; background: ${esCumplido(req) ? '#f1f8f4' : '#fff3e0'};">
                    <div style="display: flex; align-items: start; gap: 10px;">
                        <i class="ri-${esCumplido(req) ? 'check-circle' : 'alert-circle'}-line" style="color: ${esCumplido(req) ? '#4caf50' : '#ff9800'}; font-size: 18px; margin-top: 2px;"></i>
                        <div>
                            <strong>${req.nombre}</strong>
                            <div style="font-size: 0.9rem; color: ${esCumplido(req) ? '#4caf50' : '#ff9800'};\">${esCumplido(req) ? 'Completado' : 'Pendiente'}</div>
                        </div>
                    </div>
                </div>
            `).join('');

            const faltantes = data.requisitos.filter(r => r.cumplido !== 1).length;

            modal.innerHTML = `
                <div style="background: white; border-radius: 8px; padding: 30px; max-width: 500px; max-height: 80vh; overflow-y: auto; box-shadow: 0 10px 40px rgba(0,0,0,0.2);">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                        <h2 style="margin: 0; color: var(--primary); font-size: 1.5rem;">Requisitos del Trámite</h2>
                        <button onclick="this.closest('.modal-requisitos').remove()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #999;">×</button>
                    </div>
                    <div>${contenido}</div>
                    <div style="margin-top: 20px; padding-top: 20px; border-top: 1px solid #eee;">
                        <strong>Resumen</strong>
                        <div style="margin-top: 10px;">
                            Requisitos Faltantes: <strong>${faltantes}</strong>
                        </div>
                    </div>
                    <button onclick="this.closest('.modal-requisitos').remove()" style="width: 100%; margin-top: 20px; padding: 10px; background: var(--accent); color: white; border: none; border-radius: 6px; cursor: pointer; font-weight: 600;">Cerrar</button>
                </div>
            `;

            document.body.appendChild(modal);
        }).catch(e => {
            console.error('Error al cargar requisitos:', e);
            alert('Error al cargar los requisitos');
        });
}
</script>
@endsection