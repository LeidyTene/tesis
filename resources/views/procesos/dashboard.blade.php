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
    .chart-container { 
        position: relative; 
        height: 350px; 
        margin-bottom: 20px; 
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
    .progress-container { 
        margin-bottom: 25px; 
    }
    .progress-label { 
        display: flex; 
        justify-content: space-between; 
        margin-bottom: 8px; 
        font-size: 0.9rem; 
        font-weight: 600;
        color: var(--text-dark);
    }
    .progress { 
        height: 10px; 
        border-radius: 10px; 
        background-color: #e0e0e0; 
        overflow: hidden; 
    }
    .progress-bar-animated { 
        height: 100%; 
        border-radius: 10px; 
        transition: width 0.6s ease; 
        background: linear-gradient(90deg, var(--accent), var(--primary-light));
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
    .recent-item { 
        padding: 15px 0; 
        border-bottom: 1px solid #f0f0f0; 
    }
    .recent-item:last-child { 
        border-bottom: none; 
    }
    .metric-box { 
        text-align: center; 
        padding: 20px; 
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.08) 100%); 
        border-radius: 10px; 
        margin-bottom: 15px;
        border-left: 3px solid var(--accent);
    }
    .metric-number { 
        font-size: 2rem; 
        font-weight: 800; 
        color: var(--primary);
    }
    .metric-text { 
        font-size: 0.85rem; 
        color: var(--text-muted); 
        margin-top: 5px; 
    }
</style>

<div class="container-fluid py-4">
    <!-- HEADER PRINCIPAL -->
    <div class="mb-5 p-4" style="background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.08) 100%); border-radius: 1px; border-left: 5px solid var(--accent);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 style="color: var(--primary); font-weight: 700; margin: 0;"><i class="ri-dashboard-3-fill me-2" style="color: var(--accent);"></i>Dashboard</h1>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin: 8px 0 0 0;"><i class="ri-calendar-today-line me-2" style="color: var(--accent);"></i>{{ now()->format('l, d \\de F \\de Y') }}</p>
            </div>
            <div class="text-end">
                <p style="color: var(--primary); font-size: 0.95rem; margin: 0;">  Bienvenido, <strong style="color: var(--accent);">{{ Auth::user()->nombre }}</strong></p>
            </div>
        </div>
    </div>

    <!-- FILA 1: ESTADÍSTICAS PRINCIPALES (4 FASES) -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <p class="stat-label text-info">En Revisión</p>
                        <h3 class="stat-number text-info">{{ $tramitesEnRevision ?? 0 }}</h3>
                        <small class="text-muted">Siendo revisados</small>
                    </div>
                    <div class="stat-icon text-info"><i class="ri-search-line"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <p class="stat-label text-warning">Pendientes</p>
                        <h3 class="stat-number text-warning">{{ $tramitesPendiente ?? 0 }}</h3>
                        <small class="text-muted">Esperan procesamiento</small>
                    </div>
                    <div class="stat-icon text-warning"><i class="ri-time-line"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <p class="stat-label text-primary">En Proceso</p>
                        <h3 class="stat-number text-primary">{{ $tramitesEnProceso ?? 0 }}</h3>
                        <small class="text-muted">Siendo gestionados</small>
                    </div>
                    <div class="stat-icon text-primary"><i class="ri-loader-4-line"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <p class="stat-label text-success">Finalizados</p>
                        <h3 class="stat-number text-success">{{ $tramitesFinalizados ?? 0 }}</h3>
                        <small class="text-muted">Completados exitosamente</small>
                    </div>
                    <div class="stat-icon text-success"><i class="ri-check-double-line"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILA 2: GRÁFICOS PRINCIPALES -->
    <div class="row mb-4">
        <!-- Gráfico Estados (Dona) - 4 FASES -->
        <div class="col-lg-6">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5><i class="ri-pie-chart-2-line me-2"></i>Distribución de Fases (4 Estados)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="estadosChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico Tipos (Barras) - 3 TIPOS -->
        <div class="col-lg-6">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5><i class="ri-bar-chart-2-line me-2"></i>Trámites por Tipo (3 Tipos)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="tiposChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILA 3: GRÁFICO CATEGORÍAS (solo Autorización Nueva) -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5><i class="ri-layout-grid-fill me-2"></i>Categorías de Autorización Nueva (Riego, Consumo, Abrevadero, Obras)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="categoriasChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FILA 4: PROGRESO Y ESTADÍSTICAS -->
    <div class="row mb-4">
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5><i class="ri-checkbox-circle-line me-2"></i>Progreso por Fase</h5>
                </div>
                <div class="card-body p-4">
                    @php
                        $totalTramites = $totalTramites ?? 1;
                        $porcentajeFinalizado = $tramitesFinalizados ? ($tramitesFinalizados / $totalTramites * 100) : 0;
                        $porcentajeEnProceso = $tramitesEnProceso ? ($tramitesEnProceso / $totalTramites * 100) : 0;
                        $porcentajePendiente = $tramitesPendiente ? ($tramitesPendiente / $totalTramites * 100) : 0;
                        $porcentajeEnRevision = $tramitesEnRevision ? ($tramitesEnRevision / $totalTramites * 100) : 0;
                    @endphp
                    
                    <div class="progress-container">
                        <div class="progress-label">
                            <span>En Revisión</span>
                            <strong>{{ round($porcentajeEnRevision, 1) }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar-animated" style="width: {{ $porcentajeEnRevision }}%; background: linear-gradient(90deg, #17a2b8, #20b5d3);"></div>
                        </div>
                    </div>

                    <div class="progress-container">
                        <div class="progress-label">
                            <span>Pendientes</span>
                            <strong>{{ round($porcentajePendiente, 1) }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar-animated" style="width: {{ $porcentajePendiente }}%; background: linear-gradient(90deg, #ffc107, #ffb300);"></div>
                        </div>
                    </div>

                    <div class="progress-container">
                        <div class="progress-label">
                            <span>En Proceso</span>
                            <strong>{{ round($porcentajeEnProceso, 1) }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar-animated" style="width: {{ $porcentajeEnProceso }}%; background: linear-gradient(90deg, #667eea, #764ba2);"></div>
                        </div>
                    </div>

                    <div class="progress-container mb-0">
                        <div class="progress-label">
                            <span>Finalizados</span>
                            <strong>{{ round($porcentajeFinalizado, 1) }}%</strong>
                        </div>
                        <div class="progress">
                            <div class="progress-bar-animated" style="width: {{ $porcentajeFinalizado }}%; background: linear-gradient(90deg, #28a745, #20c997);"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estadísticas Rápidas -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5><i class="ri-bar-chart-fill me-2"></i>Estadísticas Rápidas</h5>
                </div>
                <div class="card-body p-4">
                    <div class="metric-box">
                        <div class="metric-number">{{ $totalTramites ?? 0 }}</div>
                        <div class="metric-text">Trámites Totales</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-number" style="color: #28a745;">{{ round(($tramitesFinalizados / max($totalTramites, 1) * 100), 1) }}%</div>
                        <div class="metric-text">Tasa Finalización</div>
                    </div>
                    <div class="metric-box">
                        <div class="metric-number" style="color: #ffc107;">{{ $tramitesPendiente ?? 0 }}</div>
                        <div class="metric-text">Por Procesar</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Distribución por Tipo de Trámite -->
        <div class="col-lg-4">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5><i class="ri-layout-list-fill me-2"></i>Por Tipo de Trámite</h5>
                </div>
                <div class="card-body p-4">
                    @foreach($tiposLabels ?? [] as $index => $tipo)
                    <div class="recent-item">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">{{ $tipo }}</span>
                            <span class="badge badge-custom" style="background-color: rgba(102, 126, 234, 0.1); color: #667eea;">
                                {{ $tiposDatos[$index] ?? 0 }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- FILA 5: TABLA ÚLTIMOS TRÁMITES -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="ri-inbox-line me-2"></i>Últimos Trámites Registrados</h5>
                    <small class="text-muted">Total: {{ count($tramitesRecientes ?? []) }}</small>
                </div>
                <div class="card-body p-4">
                    @if($tramitesRecientes && count($tramitesRecientes) > 0)
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">ID</th>
                                    <th style="width: 20%;">Cliente</th>
                                    <th style="width: 20%;">Tipo</th>
                                    <th style="width: 20%;">Categoría</th>
                                    <th style="width: 20%;">Fase</th>
                                    <th style="width: 10%;">Fecha</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($tramitesRecientes as $tramite)
                                <tr>
                                    <td><strong>#{{ $tramite->id_tramite }}</strong></td>
                                    <td>{{ $tramite->nombre_completo ?? 'N/A' }}</td>
                                    <td><span class="badge badge-custom" style="background-color: rgba(102, 126, 234, 0.1); color: #667eea;">{{ $tramite->tipo ?? '-' }}</span></td>
                                    <td>{{ $tramite->categoria ?? '-' }}</td>
                                    <td>
                                        @php
                                            $faseColor = match($tramite->id_estado ?? 0) {
                                                1 => 'info',
                                                2 => 'warning',
                                                3 => 'primary',
                                                4 => 'success',
                                                default => 'secondary'
                                            };
                                            $faseTexto = match($tramite->id_estado ?? 0) {
                                                1 => 'En Revisión',
                                                2 => 'Pendiente',
                                                3 => 'En Proceso',
                                                4 => 'Finalizado',
                                                default => 'Desconocido'
                                            };
                                        @endphp
                                        <span class="badge bg-{{ $faseColor }}">{{ $faseTexto }}</span>
                                    </td>
                                    <td><small class="text-muted">{{ $tramite->fecha_solicitud ? date('d/m/Y', strtotime($tramite->fecha_solicitud)) : '-' }}</small></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="ri-inbox-2-line" style="font-size: 3rem; color: #ddd;"></i>
                        <p class="text-muted mt-3">No hay trámites registrados aún.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Datos para gráficos - LAS 4 FASES
    var enRevision = {{ $tramitesEnRevision ?? 0 }};
    var pendiente = {{ $tramitesPendiente ?? 0 }};
    var enProceso = {{ $tramitesEnProceso ?? 0 }};
    var finalizado = {{ $tramitesFinalizados ?? 0 }};
    
    // LOS 3 TIPOS DE TRÁMITES
    var tipos = {!! json_encode($tiposLabels ?? ['Autorización Nueva', 'Transferencia', 'Renovación']) !!};
    var tiposDatos = {!! json_encode($tiposDatos ?? [0, 0, 0]) !!};
    
    // CATEGORÍAS (solo Autorización Nueva)
    var categorias = {!! json_encode($categoriasLabels ?? ['Consumo Humano', 'Riego', 'Abrevadero', 'Obras']) !!};
    var categoriasDatos = {!! json_encode($categoriasDatos ?? [0, 0, 0, 0]) !!};

    // 1. GRÁFICO DE FASES (Dona con 4 estados)
    var ctxEstados = document.getElementById('estadosChart').getContext('2d');
    new Chart(ctxEstados, {
        type: 'doughnut',
        data: {
            labels: ['En Revisión', 'Pendiente', 'En Proceso', 'Finalizado'],
            datasets: [{
                data: [enRevision, pendiente, enProceso, finalizado],
                backgroundColor: ['#0A3A66', '#1fb37a', '#0aa770', '#0A5C42'],
                borderColor: ['#fff'],
                borderWidth: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: { size: 14, weight: 600 },
                        usePointStyle: true,
                        color: '#1f2937'
                    }
                }
            }
        }
    });

    // 2. GRÁFICO DE TIPOS (Barras con 3 tipos)
    var ctxTipos = document.getElementById('tiposChart').getContext('2d');
    new Chart(ctxTipos, {
        type: 'bar',
        data: {
            labels: tipos,
            datasets: [{
                label: 'Cantidad de Trámites',
                data: tiposDatos,
                backgroundColor: ['#1fb37a', '#0A3A66', '#0aa770'],
                borderColor: ['#1fb37a', '#0A3A66', '#0aa770'],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 },
                        color: '#6b7280'
                    },
                    grid: { drawBorder: false, color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#1f2937' }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { padding: 15, font: { size: 12 }, color: '#1f2937' }
                }
            }
        }
    });

    // 3. GRÁFICO DE CATEGORÍAS (Barras con 4 categorías de Autorización Nueva)
    var ctxCategorias = document.getElementById('categoriasChart').getContext('2d');
    new Chart(ctxCategorias, {
        type: 'bar',
        data: {
            labels: categorias,
            datasets: [{
                label: 'Cantidad de Autorizaciones',
                data: categoriasDatos,
                backgroundColor: ['#0A3A66', '#1fb37a', '#0aa770', '#0A5C42'],
                borderColor: ['#0A3A66', '#1fb37a', '#0aa770', '#0A5C42'],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
                barPercentage: 0.7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        font: { size: 12 },
                        color: '#6b7280'
                    },
                    grid: { drawBorder: false, color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#1f2937' }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                    labels: { padding: 15, font: { size: 12 }, color: '#1f2937' }
                }
            }
        }
    });
});
</script>
@endsection
