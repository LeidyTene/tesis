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

    body {
        background-color: #f8fafb;
    }

    .page-header {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.05) 100%);
        border-left: 5px solid var(--accent);
        padding: 30px;
        margin-bottom: 30px;
        border-radius: 0;
    }

    .page-header-title {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 10px;
    }

    .page-header-title i {
        font-size: 2.5rem;
        color: var(--accent);
    }

    .page-header-title h1 {
        margin: 0;
        color: var(--primary);
        font-weight: 700;
        font-size: 2rem;
    }

    .page-header-subtitle {
        color: var(--text-muted);
        font-size: 1rem;
        margin: 0;
        padding-left: 65px;
    }

    .search-card {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        padding: 25px;
        margin-bottom: 25px;
    }

    .search-form .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .search-form .form-group {
        display: flex;
        flex-direction: column;
    }

    .search-form .form-group label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .search-form .form-control,
    .search-form select {
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-family: inherit;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #fafbfc;
    }

    .search-form .form-control:focus,
    .search-form select:focus {
        outline: none;
        border-color: var(--accent);
        background-color: white;
        box-shadow: 0 0 0 3px rgba(31, 179, 122, 0.1);
    }

    .search-actions {
        display: flex;
        gap: 12px;
        margin-top: 20px;
    }

    .btn-search,
    .btn-reset {
        padding: 11px 24px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .btn-search {
        background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%);
        color: white;
    }

    .btn-search:hover {
        background: linear-gradient(135deg, #0aa770 0%, #0A5C42 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .btn-reset {
        background-color: #e9ecef;
        color: var(--text-dark);
    }

    .btn-reset:hover {
        background-color: #dee2e6;
        transform: translateY(-1px);
    }

    .results-section {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        overflow: hidden;
    }

    .results-header {
        padding: 20px;
        border-bottom: 2px solid rgba(31, 179, 122, 0.2);
    }

    .results-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0;
    }

    .results-title i {
        color: var(--accent);
        font-size: 1.3rem;
    }

    .results-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 0.9rem;
    }

    .results-table thead {
        background-color: rgba(31, 179, 122, 0.08);
    }

    .results-table thead th {
        color: var(--primary);
        font-weight: 700;
        padding: 15px 12px;
        text-align: left;
        border: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .results-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #f0f0f0;
        color: var(--text-dark);
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .results-table tbody tr {
        transition: all 0.3s ease;
    }

    .results-table tbody tr:hover {
        background-color: rgba(31, 179, 122, 0.03);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.08);
    }

    .results-table tbody tr:last-child td {
        border-bottom: 1px solid #f0f0f0;
    }

    .tramite-id {
        font-weight: 700;
        color: var(--primary);
        font-size: 1rem;
    }

    .badge-category {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-estado {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .badge-revision {
        background: rgba(255, 193, 7, 0.08);
        color: #ff9800;
    }

    .badge-pendiente {
        background: rgba(244, 67, 54, 0.08);
        color: #f44336;
    }

    .badge-proceso {
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
    }

    .badge-finalizado {
        background: rgba(76, 175, 80, 0.08);
        color: #4caf50;
    }

    .action-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
    }

    .btn-action-sm {
        padding: 6px 10px;
        border: none;
        background: white;
        color: var(--accent);
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.75rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 3px;
        min-width: 36px;
        height: 36px;
    }

    .btn-action-sm:hover {
        background: rgba(31, 179, 122, 0.1);
        color: var(--accent);
        transform: scale(1.05);
    }

    .no-results {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .no-results i {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
        color: var(--accent);
    }

    .no-results-text {
        font-size: 1.1rem;
        font-weight: 500;
    }

    /* Modal styling */
    .modal-header {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.05) 0%, rgba(10, 58, 102, 0.05) 100%);
        border-bottom: 2px solid rgba(31, 179, 122, 0.2);
        padding: 20px;
    }

    .modal-title {
        color: var(--primary);
        font-weight: 700;
    }

    .modal-body {
        padding: 25px;
    }

    .modal-footer {
        padding: 20px;
        background-color: #f8fafb;
        border-top: 1px solid #e0e0e0;
    }

    .btn-modal-cancel {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        background-color: #e9ecef;
        color: var(--text-dark);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-modal-cancel:hover {
        background-color: #dee2e6;
    }

    .btn-modal-save {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%);
        color: white;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-modal-save:hover {
        background: linear-gradient(135deg, #0aa770 0%, #0A5C42 100%);
    }

    /* View Toggle */
    .view-toggle {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .view-toggle button {
        padding: 10px 20px;
        border: 2px solid #e5e7eb;
        background: white;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        transition: all 0.3s ease;
        color: var(--text-muted);
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .view-toggle button:hover {
        border-color: var(--accent);
        color: var(--accent);
    }

    .view-toggle button.active {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .table-view {
        display: none;
    }

    .table-view.active {
        display: block;
    }

    .card-view {
        display: none;
    }

    .card-view.active {
        display: block;
    }

    /* Table Container with Scroll */
    .table-container {
        max-height: 400px;
        overflow-y: auto;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        padding: 20px;
    }

    .table-container::-webkit-scrollbar {
        width: 8px;
    }

    .table-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .table-container::-webkit-scrollbar-thumb {
        background: rgba(31, 179, 122, 0.4);
        border-radius: 10px;
    }

    .table-container::-webkit-scrollbar-thumb:hover {
        background: rgba(31, 179, 122, 0.7);
    }

    /* Card Grid View */
    .tramites-card {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .tramite-item {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .tramite-item:hover {
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.15);
        transform: translateY(-2px);
        border-color: var(--accent);
    }

    .tramite-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .tramite-id-card {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
    }

    .tramite-tipo {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-top: 5px;
    }

    .tramite-info {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 15px;
    }

    .tramite-info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: var(--text-dark);
    }

    .tramite-info-label {
        font-weight: 600;
        color: var(--primary);
        min-width: 80px;
    }

    .tramite-badges {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .tramite-actions-card {
        display: flex;
        gap: 8px;
        flex-direction: column;
    }

    .btn-action-card {
        padding: 10px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-weight: 600;
    }

    .btn-action-card-primary {
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
    }

    .btn-action-card-primary:hover {
        background-color: var(--accent);
        color: white;
    }

    .btn-action-card-secondary {
        background-color: rgba(33, 150, 243, 0.1);
        color: #2196f3;
    }

    .btn-action-card-secondary:hover {
        background-color: #2196f3;
        color: white;
    }

    .btn-action-card-danger {
        background-color: rgba(220, 38, 38, 0.1);
        color: #dc2626;
    }

    .btn-action-card-danger:hover {
        background-color: #dc2626;
        color: white;
    }
</style>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-header-title">
        <i class="ri-search-line"></i>
        <h1>Búsqueda de Procesos</h1>
    </div>
    <p class="page-header-subtitle"><i class="ri-filter-3-line"></i> Busque trámites por ID, solicitante o tipo</p>
</div>

<!-- SEARCH FORM -->
<div class="search-card">
    <form method="GET" action="{{ route('procesos.busqueda') }}">
        <div class="form-row">
            <div class="form-group">
                <label>ID Trámite</label>
                <input type="text" name="id" class="form-control" placeholder="Ej: 1/2025/AL/AU" value="{{ request('id') }}">
            </div>
            <div class="form-group">
                <label>Nombre del Solicitante</label>
                <input type="text" name="nombre" class="form-control" placeholder="Nombre o cliente" value="{{ request('nombre') }}">
            </div>
            <div class="form-group">
                <label>Tipo de Trámite</label>
                <select name="tipo" class="form-control">
                    <option value="">-- Todos los tipos --</option>
                    @if(!empty($tipos))
                        @foreach($tipos as $t)
                            <option value="{{ $t->id_tipo }}" {{ (string)request('tipo') === (string)$t->id_tipo ? 'selected' : '' }}>
                                {{ $t->nombre }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
        </div>

        <div class="search-actions">
            <button type="submit" class="btn-search">
                <i class="ri-search-line"></i> Buscar
            </button>
            <a href="{{ route('procesos.busqueda') }}" class="btn-reset">
                <i class="ri-refresh-line"></i> Limpiar
            </a>
        </div>
    </form>
</div>

<!-- RESULTS SECTION -->
<div class="results-section">
    <div class="results-header">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="results-title mb-0">
                <i class="ri-list-check-2-line"></i> Resultados de la Búsqueda
            </h3>
            <small style="color: var(--text-muted);">Total: {{ count($results ?? []) }}</small>
        </div>
    </div>
    
    @if(count($results) > 0)
    <!-- Vista Toggle -->
    <div style="padding: 20px; border-bottom: 1px solid #f0f0f0;">
        <div class="view-toggle">
            <button class="active" id="btnTableViewResults" onclick="switchViewResults('table')">
                <i class="ri-table-line"></i> Vista Tabla
            </button>
            <button id="btnCardViewResults" onclick="switchViewResults('card')">
                <i class="ri-layout-grid-line"></i> Vista Tarjetas
            </button>
        </div>
    </div>

    <!-- TABLE VIEW -->
    <div class="table-view active">
        <div class="table-container">
            <table class="results-table">
                <thead>
                    <tr>
                        <th style="width: 14%;">ID Trámite</th>
                        <th style="width: 14%;">Tipo</th>
                        <th style="width: 12%;">Categoría</th>
                        <th style="width: 18%;">Solicitante</th>
                        <th style="width: 11%;">Fecha</th>
                        <th style="width: 13%;">Estado</th>
                        <th style="width: 18%;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $r)
                        @php
                            $year = $r->fecha_solicitud ? date('Y', strtotime($r->fecha_solicitud)) : date('Y');
                            $tramite_id = $r->codigo ?? ($r->id_tramite . "/" . $year . "/AL/AU");
                            $fecha_formateada = $r->fecha_solicitud ? date('d/m/Y', strtotime($r->fecha_solicitud)) : '-';
                            $tipo_display = $r->tipo_nombre ?? 'Trámite';
                            $estado_text = strtolower($r->estado_nombre ?? 'en proceso');
                            $categoria = !empty($r->categoria) ? ucfirst($r->categoria) : '-';
                            
                            // Determinar clase de badge para estado
                            $badge_class = 'badge-proceso';
                            switch($estado_text) {
                                case 'en revisión':
                                    $badge_class = 'badge-revision';
                                    break;
                                case 'pendiente':
                                    $badge_class = 'badge-pendiente';
                                    break;
                                case 'finalizado':
                                    $badge_class = 'badge-finalizado';
                                    break;
                                case 'en proceso':
                                    $badge_class = 'badge-proceso';
                                    break;
                            }
                        @endphp
                        <tr>
                            <td><strong class="tramite-id">{{ $tramite_id }}</strong></td>
                            <td>{{ $tipo_display }}</td>
                            <td><span class="badge-category">{{ $categoria }}</span></td>
                            <td>{{ $r->cliente_nombre ?? $r->usuario_nombre ?? '-' }}</td>
                            <td><small style="color: var(--text-muted);">{{ $fecha_formateada }}</small></td>
                            <td><span class="badge-estado {{ $badge_class }}">{{ ucfirst($estado_text) }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn-action-sm cargar-requisitos" data-bs-toggle="modal" data-bs-target="#requisitosModal" 
                                        data-id="{{ $r->id_tramite }}" data-tramite-id="{{ $tramite_id }}" title="Ver requisitos">
                                        <i class="ri-checklist-line"></i> Req.
                                    </button>
                                    <button type="button" class="btn-action-sm editar-requisitos" data-bs-toggle="modal" data-bs-target="#editarRequisitosModal"
                                        data-id="{{ $r->id_tramite }}" data-tramite-id="{{ $tramite_id }}" title="Editar requisitos">
                                        <i class="ri-edit-line"></i> Ed.
                                    </button>
                                    <button type="button" class="btn-action-sm cambiar-estado" data-bs-toggle="modal" data-bs-target="#estadoModal"
                                        data-id="{{ $r->id_tramite }}" data-estado="{{ $estado_text }}" title="Cambiar estado">
                                        <i class="ri-arrow-right-line"></i> Est.
                                    </button>
                                    <button type="button" class="btn-action-sm eliminar-tramite" style="border-color: #dc3545; color: #dc3545;"
                                        data-id="{{ $r->id_tramite }}" data-tramite-id="{{ $tramite_id }}" title="Eliminar">
                                        <i class="ri-delete-bin-line"></i> Del.
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- CARD VIEW -->
    <div class="card-view" style="padding: 20px;">
        <div class="tramites-card">
            @forelse($results as $r)
                @php
                    $year = $r->fecha_solicitud ? date('Y', strtotime($r->fecha_solicitud)) : date('Y');
                    $tramite_id = $r->codigo ?? ($r->id_tramite . "/" . $year . "/AL/AU");
                    $fecha_formateada = $r->fecha_solicitud ? date('d/m/Y', strtotime($r->fecha_solicitud)) : '-';
                    $tipo_display = $r->tipo_nombre ?? 'Trámite';
                    $estado_text = strtolower($r->estado_nombre ?? 'en proceso');
                    $categoria = !empty($r->categoria) ? ucfirst($r->categoria) : '-';
                    
                    // Determinar clase de badge para estado
                    $badge_class = 'badge-proceso';
                    switch($estado_text) {
                        case 'en revisión':
                            $badge_class = 'badge-revision';
                            break;
                        case 'pendiente':
                            $badge_class = 'badge-pendiente';
                            break;
                        case 'finalizado':
                            $badge_class = 'badge-finalizado';
                            break;
                        case 'en proceso':
                            $badge_class = 'badge-proceso';
                            break;
                    }
                @endphp
                <div class="tramite-item">
                    <div class="tramite-header">
                        <div>
                            <div class="tramite-id-card">{{ $tramite_id }}</div>
                            <div class="tramite-tipo">{{ $tipo_display }}</div>
                        </div>
                    </div>

                    <div class="tramite-info">
                        <div class="tramite-info-item">
                            <i class="ri-user-line" style="color: var(--accent);"></i>
                            <span>{{ $r->cliente_nombre ?? $r->usuario_nombre ?? '-' }}</span>
                        </div>
                        <div class="tramite-info-item">
                            <i class="ri-calendar-line" style="color: var(--accent);"></i>
                            <span>{{ $fecha_formateada }}</span>
                        </div>
                    </div>

                    <div class="tramite-badges">
                        <span class="badge-category">{{ $categoria }}</span>
                        <span class="badge-estado {{ $badge_class }}">{{ ucfirst($estado_text) }}</span>
                    </div>

                    <div class="tramite-actions-card">
                        <button type="button" class="btn-action-card btn-action-card-primary cargar-requisitos" 
                            data-bs-toggle="modal" data-bs-target="#requisitosModal" 
                            data-id="{{ $r->id_tramite }}" data-tramite-id="{{ $tramite_id }}" title="Ver requisitos">
                            <i class="ri-checklist-line"></i> Ver Requisitos
                        </button>
                        <button type="button" class="btn-action-card btn-action-card-secondary editar-requisitos" 
                            data-bs-toggle="modal" data-bs-target="#editarRequisitosModal"
                            data-id="{{ $r->id_tramite }}" data-tramite-id="{{ $tramite_id }}" title="Editar requisitos">
                            <i class="ri-edit-line"></i> Editar
                        </button>
                        <button type="button" class="btn-action-card btn-action-card-primary cambiar-estado" 
                            data-bs-toggle="modal" data-bs-target="#estadoModal"
                            data-id="{{ $r->id_tramite }}" data-estado="{{ $estado_text }}" title="Cambiar estado">
                            <i class="ri-arrow-right-line"></i> Cambiar Estado
                        </button>
                        <button type="button" class="btn-action-card btn-action-card-danger eliminar-tramite"
                            data-id="{{ $r->id_tramite }}" data-tramite-id="{{ $tramite_id }}" title="Eliminar">
                            <i class="ri-delete-bin-line"></i> Eliminar
                        </button>
                    </div>
                </div>
            @empty
            @endforelse
        </div>
    </div>
    @else
    <div class="no-results">
        <div><i class="ri-search-2-line"></i></div>
        <div class="no-results-text">No se encontraron procesos que coincidan con tu búsqueda</div>
    </div>
    @endif
</div>

<!-- MODAL: Ver Requisitos -->
<div class="modal fade" id="requisitosModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ri-checklist-line me-2"></i> Requisitos del Trámite
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">
                        <strong>ID Trámite:</strong> <span id="reqTramiteId"></span>
                    </label>
                </div>
                <div id="requisitosContainer" class="mt-3">
                    <p class="text-muted">Cargando requisitos...</p>
                </div>
                <div class="mt-4 p-3 bg-light rounded">
                    <h6 class="mb-3">Resumen</h6>
                    <div class="row">
                        <div class="col-12">
                            <small class="text-muted">Requisitos Faltantes:</small>
                            <div class="h5" id="reqFaltantes">0</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                    <i class="ri-close-line me-2"></i> Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Cambiar Estado -->
<div class="modal fade" id="estadoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ri-arrow-right-line me-2"></i> Cambiar Estado del Trámite
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEstado" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label class="form-label">
                            <strong>ID Trámite:</strong> <span id="estadoTramiteId"></span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            <strong>Estado Actual:</strong> <span id="estadoActual"></span>
                        </label>
                    </div>
                    <div class="form-group mt-4">
                        <label class="form-label">Nuevo Estado *</label>
                        <select name="id_estado" id="selectEstado" class="form-control" required>
                            <option value="">-- Seleccione un estado --</option>
                            <option value="1">Pendiente</option>
                            <option value="2">En proceso</option>
                            <option value="3">En revision</option>
                            <option value="4">Finalizado</option>
                        </select>
                    </div>
                    <div class="form-group mt-3">
                        <label class="form-label">Observaciones (opcional)</label>
                        <textarea name="observaciones" id="obsEstado" class="form-control" rows="3" placeholder="Agregue alguna nota..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="ri-close-line me-2"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-modal-save">
                        <i class="ri-check-line me-2"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL: Editar Requisitos -->
<div class="modal fade" id="editarRequisitosModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="ri-edit-line me-2"></i> Editar Requisitos del Trámite
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditarRequisitos" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">
                            <strong>ID Trámite:</strong> <span id="editTramiteId"></span>
                        </label>
                    </div>
                    <div id="requisitosCheckboxes" class="mt-4">
                        <p class="text-muted">Cargando requisitos...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-modal-cancel" data-bs-dismiss="modal">
                        <i class="ri-close-line me-2"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-modal-save">
                        <i class="ri-check-line me-2"></i> Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Switch view function para resultados
    function switchViewResults(view) {
        const tableView = document.querySelector('.table-view');
        const cardView = document.querySelector('.card-view');
        const btnTableView = document.getElementById('btnTableViewResults');
        const btnCardView = document.getElementById('btnCardViewResults');

        if (view === 'table') {
            tableView.classList.add('active');
            cardView.classList.remove('active');
            btnTableView.classList.add('active');
            btnCardView.classList.remove('active');
            localStorage.setItem('busquedaView', 'table');
        } else {
            tableView.classList.remove('active');
            cardView.classList.add('active');
            btnTableView.classList.remove('active');
            btnCardView.classList.add('active');
            localStorage.setItem('busquedaView', 'card');
        }
    }

    let tramiteIdActual = null;

    // Cargar requisitos del trámite
    function cargarRequisitos(tramiteId, tramiteIdText) {
        document.getElementById('reqTramiteId').textContent = tramiteIdText;
        const container = document.getElementById('requisitosContainer');
        const baseUrl = window.location.pathname.includes('/matte_laravel') ? '/matte_laravel' : '';
        
        fetch(`${baseUrl}/tramites/${tramiteId}/requisitos`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.requisitos && data.requisitos.length > 0) {
                    let html = '';
                    let faltantes = 0;
                    
                    data.requisitos.forEach(req => {
                        const isCumplido = req.cumplido === true || req.cumplido === 1;
                        
                        // Solo mostrar los requisitos que faltan (cumplido = false)
                        if (!isCumplido) {
                            faltantes++;
                            html += `
                                <div class="requisito-item faltante">
                                    <div class="requisito-icon">!</div>
                                    <div class="requisito-info">
                                        <p class="requisito-nombre">${req.nombre}</p>
                                        <small class="requisito-estado">Pendiente</small>
                                    </div>
                                </div>
                            `;
                        }
                    });
                    
                    if (html === '') {
                        container.innerHTML = '<p class="text-success"><i class="bi bi-check-circle me-2"></i>Todos los requisitos están cumplidos</p>';
                    } else {
                        container.innerHTML = html;
                    }
                    document.getElementById('reqFaltantes').textContent = faltantes;
                } else {
                    container.innerHTML = '<p class="text-muted">Sin requisitos registrados</p>';
                    document.getElementById('reqFaltantes').textContent = '0';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                container.innerHTML = `<p class="text-danger">Error al cargar requisitos: ${error.message}</p>`;
            });
    }

    // Cargar estado actual
    function cargarEstado(tramiteId, estadoActual) {
        tramiteIdActual = tramiteId;
        document.getElementById('estadoTramiteId').textContent = tramiteId;
        document.getElementById('estadoActual').textContent = estadoActual;
        
        // Actualizar la acción del formulario
        const baseUrl = window.location.pathname.includes('/matte_laravel') ? '/matte_laravel' : '';
        const form = document.getElementById('formEstado');
        form.action = `${baseUrl}/tramites/${tramiteId}/estado`;
    }

    // Enviar cambio de estado
    document.getElementById('formEstado').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const estadoId = document.getElementById('selectEstado').value;
        
        if (!estadoId) {
            alert('Por favor seleccione un estado');
            return;
        }

        fetch(this.action, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                id_estado: estadoId,
                observaciones: document.getElementById('obsEstado').value
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✓ Estado actualizado correctamente');
                bootstrap.Modal.getInstance(document.getElementById('estadoModal')).hide();
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No se pudo actualizar el estado'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al actualizar el estado');
        });
    });

    // Abrir modal para editar requisitos
    function abrirEditarRequisitos(tramiteId, tramiteIdText) {
        tramiteIdActual = tramiteId;
        document.getElementById('editTramiteId').textContent = tramiteIdText;
        
        const baseUrl = window.location.pathname.includes('/matte_laravel') ? '/matte_laravel' : '';
        const form = document.getElementById('formEditarRequisitos');
        form.action = `${baseUrl}/tramites/${tramiteId}/requisitos`;
        
        // Cargar requisitos
        fetch(`${baseUrl}/tramites/${tramiteId}/requisitos`)
            .then(response => response.json())
            .then(data => {
                if (data.requisitos && data.requisitos.length > 0) {
                    let html = '';
                    
                    data.requisitos.forEach(req => {
                        const isCumplido = req.cumplido === true || req.cumplido === 1;
                        html += `
                            <div class="form-check mb-3">
                                <input class="form-check-input requisito-checkbox" type="checkbox" 
                                    id="req${req.id_requisito}" name="requisitos[]" value="${req.id_requisito}"
                                    ${isCumplido ? 'checked' : ''}>
                                <label class="form-check-label" for="req${req.id_requisito}">
                                    ${req.nombre}
                                    ${isCumplido ? '<span class="badge bg-success ms-2">Cumplido</span>' : '<span class="badge bg-warning ms-2">Pendiente</span>'}
                                </label>
                            </div>
                        `;
                    });
                    
                    document.getElementById('requisitosCheckboxes').innerHTML = html;
                } else {
                    document.getElementById('requisitosCheckboxes').innerHTML = '<p class="text-muted">Sin requisitos asignados</p>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                document.getElementById('requisitosCheckboxes').innerHTML = '<p class="text-danger">Error al cargar requisitos</p>';
            });
    }

    // Enviar cambios de requisitos
    document.getElementById('formEditarRequisitos').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const baseUrl = window.location.pathname.includes('/matte_laravel') ? '/matte_laravel' : '';
        const requisitosChecked = Array.from(document.querySelectorAll('.requisito-checkbox:checked'))
            .map(el => el.value);
        
        fetch(this.action, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({
                requisitos: requisitosChecked
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✓ Requisitos actualizados correctamente');
                bootstrap.Modal.getInstance(document.getElementById('editarRequisitosModal')).hide();
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No se pudieron actualizar los requisitos'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al actualizar los requisitos');
        });
    });
    
    // Event listeners para los botones con data-attributes
    document.addEventListener('DOMContentLoaded', function() {
        // Restaurar vista guardada
        const savedView = localStorage.getItem('busquedaView') || 'table';
        if (document.getElementById('btnTableViewResults')) {
            switchViewResults(savedView);
        }

        document.querySelectorAll('.cargar-requisitos').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const tramiteId = this.dataset.tramiteId;
                cargarRequisitos(id, tramiteId);
            });
        });
        
        document.querySelectorAll('.editar-requisitos').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const tramiteId = this.dataset.tramiteId;
                abrirEditarRequisitos(id, tramiteId);
            });
        });
        
        document.querySelectorAll('.cambiar-estado').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const estado = this.dataset.estado;
                cargarEstado(id, estado);
            });
        });
        
        document.querySelectorAll('.eliminar-tramite').forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.dataset.id;
                const tramiteId = this.dataset.tramiteId;
                eliminarTramite(id, tramiteId);
            });
        });
    });

    // Función para eliminar trámite
    function eliminarTramite(id, tramiteId) {
        if (!confirm(`¿Está seguro que desea eliminar el trámite ${tramiteId}? Esta acción no se puede deshacer.`)) {
            return;
        }

        const baseUrl = window.location.pathname.includes('/matte_laravel') ? '/matte_laravel' : '';
        const csrfToken = document.querySelector('input[name="_token"]').value;

        fetch(`${baseUrl}/tramites/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('✓ Trámite eliminado correctamente');
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'No se pudo eliminar el trámite'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al eliminar el trámite');
        });
    }
</script>
@endsection