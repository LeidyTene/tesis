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

    /* Table Container with Scroll */
    .table-container-reports {
        max-height: 600px;
        overflow-y: auto;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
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
        background: rgba(31, 179, 122, 0.4);
        border-radius: 10px;
    }

    .table-container-reports::-webkit-scrollbar-thumb:hover {
        background: rgba(31, 179, 122, 0.7);
    }

    /* View Toggle */
    .view-toggle-reports {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .view-toggle-reports button {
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

    .view-toggle-reports button:hover {
        border-color: var(--accent);
        color: var(--accent);
    }

    .view-toggle-reports button.active {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .table-view-reports {
        display: none;
    }

    .table-view-reports.active {
        display: block;
    }

    .card-view-reports {
        display: none;
    }

    .card-view-reports.active {
        display: block;
    }

    /* Tramite Card Grid */
    .tramites-card-reports {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .tramite-item-reports {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .tramite-item-reports:hover {
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.15);
        transform: translateY(-2px);
        border-color: var(--accent);
    }

    .tramite-header-reports {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .tramite-id-card-reports {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary);
    }

    .tramite-tipo-reports {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-top: 5px;
    }

    .tramite-info-reports {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-bottom: 15px;
    }

    .tramite-info-item-reports {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: var(--text-dark);
    }

    .tramite-badges-reports {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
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
        <div class="stat-label" style="color: #ff9800;">En Revision</div>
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

    <div class="reports-table-wrapper">
        <!-- View Toggle -->
        <div style="padding: 20px; border-bottom: 1px solid #f0f0f0;">
            <div class="view-toggle-reports">
                <button class="active" id="btnTableViewReports" onclick="switchViewReports('table')">
                    <i class="ri-table-line"></i> Vista Tabla
                </button>
                <button id="btnCardViewReports" onclick="switchViewReports('card')">
                    <i class="ri-layout-grid-line"></i> Vista Tarjetas
                </button>
            </div>
        </div>

        @if(count($tramites) > 0)
            <!-- TABLE VIEW -->
            <div class="table-view-reports active">
                <div class="table-container-reports">
                    <table class="reports-table">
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
                                    <td><strong class="tramite-id">{{ $tramite_id }}</strong></td>
                                    <td>{{ $tipo_display }}</td>
                                    <td><span class="badge-category">{{ $categoria }}</span></td>
                                    <td>{{ $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-' }}</td>
                                    <td><small style="color: var(--text-muted);">{{ $fecha_formateada }}</small></td>
                                    <td><span class="badge-estado {{ $badge_class }}">{{ ucfirst($estado_text) }}</span></td>
                                    <td>
                                        <a href="#" onclick="abrirRequisitos({{ $tramite->id_tramite }}); return false;" class="btn btn-sm" title="Ver requisitos" style="border-radius: 6px; padding: 6px 10px; border: none; background: rgba(31, 179, 122, 0.1); color: var(--accent); font-weight: 600;">
                                            <i class="ri-file-list-line"></i> Requisitos
                                        </a>
                                    </td>
                                </tr>
                            @empty
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- CARD VIEW -->
            <div class="card-view-reports" style="padding: 20px;">
                <div class="tramites-card-reports">
                    @forelse($tramites as $tramite)
                        @php
                            $year = $tramite->fecha_solicitud ? date('Y', strtotime($tramite->fecha_solicitud)) : date('Y');
                            $tramite_id = $tramite->codigo ?? ($tramite->id_tramite . "/" . $year . "/AL/AU");
                            $fecha_formateada = $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-';
                            $tipo_display = $tramite->tipo_nombre ?? 'Trámite';
                            $estado_text = strtolower($tramite->estado_nombre ?? 'en proceso');
                            $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
                            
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
                            <div class="tramite-header-reports">
                                <div>
                                    <div class="tramite-id-card-reports">{{ $tramite_id }}</div>
                                    <div class="tramite-tipo-reports">{{ $tipo_display }}</div>
                                </div>
                            </div>

                            <div class="tramite-info-reports">
                                <div class="tramite-info-item-reports">
                                    <i class="ri-user-line" style="color: var(--accent);"></i>
                                    <span>{{ $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-' }}</span>
                                </div>
                                <div class="tramite-info-item-reports">
                                    <i class="ri-calendar-line" style="color: var(--accent);"></i>
                                    <span>{{ $fecha_formateada }}</span>
                                </div>
                            </div>

                            <div class="tramite-badges-reports">
                                <span class="badge-category">{{ $categoria }}</span>
                                <span class="badge-estado {{ $badge_class }}">{{ ucfirst($estado_text) }}</span>
                            </div>

                            <div style="display: flex; gap: 8px;">
                                <button onclick="abrirRequisitos({{ $tramite->id_tramite }})" class="btn btn-sm btn-outline-primary" title="Ver requisitos" style="border-radius: 6px; padding: 8px 12px; border: none; background: rgba(31, 179, 122, 0.1); color: var(--accent); flex: 1; text-align: center; display: inline-flex; align-items: center; justify-content: center; font-weight: 600; cursor: pointer;">
                                    <i class="ri-file-list-line"></i> Requisitos
                                </button>
                            </div>
                        </div>
                    @empty
                    @endforelse
                </div>
            </div>
        @else
            <div class="no-data-message">
                <div class="no-data-icon"><i class="ri-inbox-2-line"></i></div>
                <div class="no-data-text">No hay trámites registrados</div>
            </div>
        @endif
    </div>
</div>

@endsection

<script>
    // Switch view function para reportes
    function switchViewReports(view) {
        const tableView = document.querySelector('.table-view-reports');
        const cardView = document.querySelector('.card-view-reports');
        const btnTableView = document.getElementById('btnTableViewReports');
        const btnCardView = document.getElementById('btnCardViewReports');

        if (view === 'table') {
            tableView.classList.add('active');
            cardView.classList.remove('active');
            btnTableView.classList.add('active');
            btnCardView.classList.remove('active');
            localStorage.setItem('reporteView', 'table');
        } else {
            tableView.classList.remove('active');
            cardView.classList.add('active');
            btnTableView.classList.remove('active');
            btnCardView.classList.add('active');
            localStorage.setItem('reporteView', 'card');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // Restaurar vista guardada
        const savedView = localStorage.getItem('reporteView') || 'table';
        if (document.getElementById('btnTableViewReports')) {
            switchViewReports(savedView);
        }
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
                const requisitosIncompletos = data.requisitos.filter(req => !esCumplido(req));
                const contenido = requisitosIncompletos.map(req => `
                    <div style="margin: 15px 0; padding: 12px; border-left: 3px solid #ff9800; background: #fff3e0;">
                        <div style="display: flex; align-items: start; gap: 10px;">
                            <i class="ri-alert-circle-line" style="color: #ff9800; font-size: 18px; margin-top: 2px;"></i>
                            <div>
                                <strong>${req.nombre}</strong>
                                <div style="font-size: 0.9rem; color: #ff9800; \">Pendiente</div>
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
