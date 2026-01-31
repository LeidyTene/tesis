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

    .reports-section {
        margin-bottom: 30px;
    }

    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 0 20px;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0;
    }

    .section-title i {
        color: var(--accent);
        font-size: 1.5rem;
    }

    .btn-group-export {
        display: flex;
        gap: 10px;
    }

    .btn-export {
        padding: 10px 20px;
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
        color: white;
    }

    .btn-export-excel {
        background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%);
    }

    .btn-export-excel:hover {
        background: linear-gradient(135deg, #0aa770 0%, #0A5C42 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .btn-export-pdf {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
    }

    .btn-export-pdf:hover {
        background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3);
    }

    .reports-table-wrapper {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        overflow: hidden;
    }

    .reports-table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
        font-size: 0.9rem;
    }

    .reports-table thead {
        background-color: rgba(31, 179, 122, 0.08);
    }

    .reports-table thead th {
        color: var(--primary);
        font-weight: 700;
        padding: 15px 12px;
        text-align: left;
        border: none;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .reports-table tbody td {
        padding: 14px 12px;
        border-bottom: 1px solid #f0f0f0;
        color: var(--text-dark);
        font-size: 0.9rem;
        vertical-align: middle;
    }

    .reports-table tbody tr {
        transition: all 0.3s ease;
    }

    .reports-table tbody tr:hover {
        background-color: rgba(31, 179, 122, 0.03);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.08);
    }

    .reports-table tbody tr:last-child td {
        border-bottom: 1px solid #f0f0f0;
    }

    .tramite-id {
        font-weight: 700;
        color: var(--primary);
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

    /* Tabla scroll container */
    .table-container-reports {
        max-height: 600px;
        overflow-y: auto;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: white;
        padding: 20px;
    }

    .table-container-reports::-webkit-scrollbar {
        width: 8px;
    }

    .table-container-reports::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .table-container-reports::-webkit-scrollbar-thumb {
        background: var(--accent);
        border-radius: 10px;
        cursor: pointer;
    }

    .table-container-reports::-webkit-scrollbar-thumb:hover {
        background: var(--primary-dark);
    }

    /* Vista toggle */
    .view-toggle-reports {
        display: flex;
        gap: 8px;
        margin-bottom: 20px;
    }

    .view-toggle-reports button {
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

    .view-toggle-reports button.active {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(31, 179, 122, 0.1);
    }

    .view-toggle-reports button:hover:not(.active) {
        background: #f8fafb;
        color: var(--text-dark);
    }

    /* Card view styling */
    .card-view-reports {
        display: none;
    }

    .tramites-card-reports {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 16px;
    }

    .tramite-item-reports {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .tramite-item-reports:hover {
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.08);
        transform: translateY(-2px);
    }

    .tramite-item-reports .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f0f0f0;
    }

    .tramite-item-reports .id {
        font-weight: 700;
        color: var(--primary);
        font-size: 0.9rem;
    }

    .tramite-item-reports .type {
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .tramite-item-reports .info-item {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 0.9rem;
        color: var(--text-dark);
    }

    .tramite-item-reports .info-label {
        font-weight: 600;
        color: var(--text-muted);
        min-width: 70px;
    }

    .tramite-item-reports .info-value {
        color: var(--text-dark);
    }

    .tramite-item-reports .footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #f0f0f0;
    }

    .tramite-item-reports .action-btn {
        background: var(--accent);
        color: white;
        border: none;
        padding: 6px 12px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 0.85rem;
        font-weight: 600;
        transition: all 0.2s ease;
        min-width: 36px;
        min-height: 36px;
    }

    .tramite-item-reports .action-btn:hover {
        background: var(--primary-dark);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.2);
    }

    .table-view-reports {
        display: block;
    }

    .table-view-reports.hidden {
        display: none;
    }

    .card-view-reports.active {
        display: block;
    }

    .no-data-message {
        text-align: center;
        padding: 60px 20px;
        color: var(--text-muted);
    }

    .no-data-icon {
        font-size: 3rem;
        margin-bottom: 15px;
        opacity: 0.5;
        color: var(--accent);
    }

    .no-data-text {
        font-size: 1.1rem;
        font-weight: 500;
    }

    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 30px;
        padding: 0 20px;
    }

    .stat-box {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-box:hover {
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.15);
        transform: translateY(-2px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
        margin: 10px 0;
    }

    .stat-label {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }


    .card-modern { 
        border: none !important; 
        border-radius: 12px !important; 
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08) !important; 
        transition: all 0.3s ease !important; 
        margin-bottom: 25px !important; 
        background: white !important;
    }
    .card-modern:hover { 
        box-shadow: 0 6px 16px rgba(31, 179, 122, 0.12) !important; 
    }
    .card-header-modern { 
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.05) 0%, rgba(10, 58, 102, 0.05) 100%) !important; 
        border: none !important; 
        border-bottom: 2px solid var(--accent) !important; 
        padding: 20px !important; 
    }
    .card-header-modern h5 { 
        margin: 0 !important; 
        font-weight: 700 !important; 
        color: var(--primary) !important; 
    }
    .card-header-modern i {
        color: var(--accent) !important;
    }
    .table-modern { 
        margin-bottom: 0 !important; 
    }
    .table-modern thead { 
        background-color: rgba(31, 179, 122, 0.08) !important; 
    }
    .table-modern thead th {
        color: var(--primary) !important;
        font-weight: 600 !important;
        border-color: #e0e0e0 !important;
        padding: 15px !important;
    }
    .table-modern tbody tr { 
        transition: background-color 0.2s !important; 
        border-color: #f0f0f0 !important;
    }
    .table-modern tbody tr:hover { 
        background-color: rgba(31, 179, 122, 0.05) !important; 
    }
    .table-modern tbody td {
        padding: 15px !important;
        vertical-align: middle !important;
    }
    .badge-custom { 
        padding: 6px 12px !important; 
        border-radius: 20px !important; 
        font-weight: 600 !important; 
        font-size: 0.8rem !important;
        background-color: rgba(31, 179, 122, 0.1) !important;
        color: var(--accent) !important;
    }
    .stat-card { 
        background: white !important; 
        border: none !important; 
        border-radius: 12px !important; 
        padding: 20px !important; 
        margin-bottom: 20px !important; 
        transition: all 0.3s ease !important; 
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08) !important; 
        text-align: center !important;
    }
    .stat-card:hover { 
        transform: translateY(-5px) !important; 
        box-shadow: 0 8px 20px rgba(31, 179, 122, 0.15) !important; 
    }
    .stat-number { 
        font-size: 2rem !important; 
        font-weight: 800 !important; 
        margin: 10px 0 !important; 
        color: var(--primary) !important;
    }
    .stat-label { 
        font-size: 0.85rem !important; 
        text-transform: uppercase !important; 
        letter-spacing: 1px !important; 
        font-weight: 600 !important; 
        color: var(--accent) !important;
        margin-bottom: 5px !important;
    }
    .stat-icon { 
        font-size: 2rem !important; 
        color: var(--accent) !important;
        margin-bottom: 10px !important;
    }
    .btn-modern {
        border-radius: 8px !important;
        padding: 10px 18px !important;
        font-weight: 600 !important;
        transition: all 0.3s ease !important;
        border: none !important;
    }
    .btn-export-excel {
        background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%) !important;
        color: white !important;
    }
    .btn-export-excel:hover {
        background: linear-gradient(135deg, #0aa770 0%, #0A5C42 100%) !important;
        color: white !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3) !important;
    }
    .btn-export-pdf {
        background: linear-gradient(135deg, #dc3545 0%, #c82333 100%) !important;
        color: white !important;
    }
    .btn-export-pdf:hover {
        background: linear-gradient(135deg, #c82333 0%, #a71d2a 100%) !important;
        color: white !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 4px 12px rgba(220, 53, 69, 0.3) !important;
    }
    .no-data {
        text-align: center !important;
        color: var(--text-muted) !important;
        padding: 40px !important;
        font-style: italic !important;
    }
    .header-section {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.08) 100%) !important;
        border-radius: 12px !important;
        border-left: 5px solid var(--accent) !important;
        padding: 25px !important;
        margin-bottom: 30px !important;
    }
    .header-section h2 {
        color: var(--primary) !important;
        font-weight: 700 !important;
        margin: 0 !important;
    }
    .header-section p {
        color: var(--text-muted) !important;
        font-size: 0.95rem !important;
        margin: 8px 0 0 0 !important;
    }
</style>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-header-title">
        <i class="ri-file-list-3-line"></i>
        <h1>Reportes de Procesos</h1>
    </div>
    <p class="page-header-subtitle"><i class="ri-calendar-today-line"></i> Descargue y visualice los reportes de trámites</p>
</div>

<!-- STATISTICS ROW -->
<div class="stats-row">
    <div class="stat-box">
        <div class="stat-label">Total Trámites</div>
        <div class="stat-number">{{ count($tramites) }}</div>
        <small style="color: var(--text-muted);">Registrados en el sistema</small>
    </div>
    <div class="stat-box">
        <div class="stat-label" style="color: #4caf50;">Finalizados</div>
        <div class="stat-number" style="color: #4caf50;">
            {{ ($tramites ?? collect())->filter(fn($t) => strtolower($t->estado_nombre ?? '') === 'finalizado')->count() }}
        </div>
        <small style="color: var(--text-muted);">Completados exitosamente</small>
    </div>
    <div class="stat-box">
        <div class="stat-label" style="color: #ff9800;">En Proceso</div>
        <div class="stat-number" style="color: #ff9800;">
            {{ ($tramites ?? collect())->filter(fn($t) => in_array(strtolower($t->estado_nombre ?? ''), ['en proceso', 'en revisión']))->count() }}
        </div>
        <small style="color: var(--text-muted);">Being processed</small>
    </div>
    <div class="stat-box">
        <div class="stat-label" style="color: #f44336;">Pendientes</div>
        <div class="stat-number" style="color: #f44336;">
            {{ ($tramites ?? collect())->filter(fn($t) => strtolower($t->estado_nombre ?? '') === 'pendiente')->count() }}
        </div>
        <small style="color: var(--text-muted);">Esperan procesamiento</small>
    </div>
</div>

<!-- REPORTS SECTION -->
<div class="reports-section">
    <div class="section-header">
        <h2 class="section-title">
            <i class="ri-table-2"></i> Reportes Disponibles
        </h2>
        <div class="btn-group-export">
            <a href="{{ route('reportes.descargar', 'excel') }}" class="btn-export btn-export-excel" title="Descargar en Excel">
                <i class="ri-file-excel-2-line"></i> Descargar Excel
            </a>
            <a href="{{ route('reportes.descargar', 'pdf') }}" class="btn-export btn-export-pdf" title="Descargar en PDF">
                <i class="ri-file-pdf-line"></i> Descargar PDF
            </a>
        </div>
    </div>

    <!-- Vista Toggle -->
    <div class="view-toggle-reports">
        <button class="active" onclick="switchViewReports('table')" title="Vista Tabla">
            <i class="ri-table-line"></i> Vista Tabla
        </button>
        <button onclick="switchViewReports('card')" title="Vista Tarjetas">
            <i class="ri-layout-grid-line"></i> Vista Tarjetas
        </button>
    </div>

    <!-- TABLA VIEW -->
    <div class="table-view-reports" id="tableViewReports">
        @if(count($tramites) > 0)
        <div class="table-container-reports">
            <table class="reports-table">
                <thead>
                    <tr>
                        <th style="width: 14%;">ID TRÁMITE</th>
                        <th style="width: 14%;">TIPO</th>
                        <th style="width: 12%;">CATEGORÍA</th>
                        <th style="width: 18%;">SOLICITANTE</th>
                        <th style="width: 11%;">FECHA</th>
                        <th style="width: 13%;">ESTADO</th>
                        <th style="width: 18%;">REQUISITOS FALTANTES</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tramites as $tramite)
                        @php
                            $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
                            $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
                            $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
                            $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
                            $estado_text = strtolower($tramite->estado_nombre ?? 'en proceso');
                            $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
                            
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
                            <td class="tramite-id">{{ $tramite_id }}</td>
                            <td>{{ $tipo_display }}</td>
                            <td><span class="badge-category">{{ $categoria }}</span></td>
                            <td>{{ $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-' }}</td>
                            <td><small style="color: var(--text-muted);">{{ $fecha_formateada }}</small></td>
                            <td><span class="badge-estado {{ $badge_class }}">{{ ucfirst($estado_text) }}</span></td>
                            <td>
                                <button class="btn btn-sm" onclick="abrirRequisitos({{ $tramite->id_tramite }})" title="Ver requisitos" style="border-radius: 4px; background: var(--accent); color: white; border: none; padding: 6px 12px; min-height: 36px; cursor: pointer;">
                                    <i class="ri-file-list-line"></i> Ver
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data-message">
                                <div class="no-data-icon"><i class="ri-inbox-2-line"></i></div>
                                <div class="no-data-text">No hay trámites registrados</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <div class="no-data-message">
            <div class="no-data-icon"><i class="ri-inbox-2-line"></i></div>
            <div class="no-data-text">No hay trámites registrados</div>
        </div>
        @endif
    </div>

    <!-- CARD VIEW -->
    <div class="card-view-reports" id="cardViewReports">
        @if(count($tramites) > 0)
        <div class="tramites-card-reports">
            @forelse($tramites as $tramite)
                @php
                    $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
                    $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
                    $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
                    $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
                    $estado_text = strtolower($tramite->estado_nombre ?? 'en proceso');
                    $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
                    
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
                <div class="tramite-item-reports">
                    <div class="header">
                        <div class="id">{{ $tramite_id }}</div>
                        <div class="type">{{ $tipo_display }}</div>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Categoría:</span>
                        <span class="badge-category">{{ $categoria }}</span>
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
                        <span class="badge-estado {{ $badge_class }}">{{ ucfirst($estado_text) }}</span>
                    </div>
                    <div class="footer">
                        <button onclick="abrirRequisitos({{ $tramite->id_tramite }})" class="action-btn" title="Ver requisitos faltantes" style="width: 100%;">
                            <i class="ri-alert-circle-line"></i> Requisitos
                        </button>
                    </div>
                </div>
            @empty
                <div class="no-data-message" style="grid-column: 1 / -1;">
                    <div class="no-data-icon"><i class="ri-inbox-2-line"></i></div>
                    <div class="no-data-text">No hay trámites registrados</div>
                </div>
            @endforelse
        </div>
        @else
        <div class="no-data-message">
            <div class="no-data-icon"><i class="ri-inbox-2-line"></i></div>
            <div class="no-data-text">No hay trámites registrados</div>
        </div>
        @endif
    </div>
</div>

<script>
function switchViewReports(view) {
    const tableView = document.getElementById('tableViewReports');
    const cardView = document.getElementById('cardViewReports');
    const buttons = document.querySelectorAll('.view-toggle-reports button');
    
    buttons.forEach(btn => btn.classList.remove('active'));
    
    if (view === 'table') {
        tableView.style.display = 'block';
        cardView.classList.remove('active');
        buttons[0].classList.add('active');
        localStorage.setItem('reporteViewProcessos', 'table');
    } else {
        tableView.style.display = 'none';
        cardView.classList.add('active');
        buttons[1].classList.add('active');
        localStorage.setItem('reporteViewProcessos', 'card');
    }
}

// Restaurar vista guardada
document.addEventListener('DOMContentLoaded', function() {
    const savedView = localStorage.getItem('reporteViewProcessos') || 'table';
    switchViewReports(savedView);
});

// Función para abrir modal de requisitos
function abrirRequisitos(tramiteId) {
    fetch(`{{ route('tramites.requisitos', '') }}/${tramiteId}`)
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
                            <div style="font-size: 0.9rem; color: ${esCumplido(req) ? '#4caf50' : '#ff9800'};">${esCumplido(req) ? 'Completado' : 'Pendiente'}</div>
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
                console.error('Error al parsear requisitos:', e);
            }
        })
        .catch(error => console.error('Error:', error));
}
</script>

@endsection
