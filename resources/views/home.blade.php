@extends('layouts.app')

@section('content')
<div class="home-container">
  <!-- Header con título y estado del sistema -->
  <div class="home-header">
    <div class="home-title-section">
      <h1 class="page-title">Bienvenido al Sistema MAATE</h1>
      <p class="page-subtitle">Gestión de autorizaciones y usos de agua</p>
    </div>
    
    <div class="system-status">
      <div class="status-indicator">
        <div class="status-circle">
          <i class="bi bi-check-circle-fill"></i>
        </div>
        <div class="status-text">
          <div class="status-title">Sistema operativo</div>
          <div class="status-subtitle">Última conexión hoy</div>
        </div>
      </div>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success">
      <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    </div>
  @endif

  <!-- Acciones rápidas (solo Técnico y Admin) -->
  @unless(Auth::user() && Auth::user()->id_rol == 3)
  <div class="quick-actions-section">
    <h2 class="section-heading">Acciones rápidas</h2>
    <div class="grid">
      <a href="{{ route('procesos.nueva') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #0aa770, #1FB37A);">
          <i class="bi bi-file-earmark-plus"></i>
        </div>
        <h3>Nueva Autorización</h3>
        <p>Crear nueva solicitud</p>
      </a>

      <a href="{{ route('procesos.renovacion') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #0A5C42, #0aa770);">
          <i class="bi bi-arrow-clockwise"></i>
        </div>
        <h3>Solicitar Renovación</h3>
        <p>Renovar autorización</p>
      </a>

      <a href="{{ route('procesos.transferencia') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #3B82F6, #2563EB);">
          <i class="bi bi-shuffle"></i>
        </div>
        <h3>Transferencia</h3>
        <p>Transferir autorización</p>
      </a>

      <a href="{{ route('procesos.carga') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #3B82F6, #2563EB);">
          <i class="bi bi-shuffle"></i>
        </div>
        <h3>Carga</h3>
        <p>Carga de procesos</p>
      </a>

      <a href="{{ route('procesos.busqueda') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #cf9a27, #cc731b);">
          <i class="bi bi-search me-2"></i>
        </div>
        <h3>Búsqueda</h3>
        <p>Búsqueda de Procesos</p>
      </a>

      <a href="{{ route('procesos.reporte') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #6f42c1, #8b5cf6);">
          <i class="bi bi-file-earmark-text me-2"></i>
        </div>
        <h3>Reporte</h3>
        <p>Reporte de Procesos</p>
      </a>
    </div>
  </div>
  @endunless

  @if(Auth::user() && Auth::user()->id_rol == 1)
  {{-- Tarjeta rápida a Gestión de Usuarios para Admin --}}
  <div class="quick-actions-section mt-3">
    <div class="grid">
      <a href="{{ route('admin.usuarios') }}" class="quick-card">
        <div class="quick-icon" style="background: linear-gradient(135deg, #6f42c1, #8b5cf6);">
          <i class="bi bi-people-fill"></i>
        </div>
        <h3>Gestión de Usuarios</h3>
        <p>Crear y administrar usuarios</p>
      </a>
    </div>
  </div>
  @endif

  <!-- Reportes Recientes -->
  <div class="table-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2 class="section-heading">Reportes Recientes</h2>
      <div style="display: flex; gap: 10px;">
        <a href="{{ route('reportes.descargar', 'excel') }}" class="btn btn-success" title="Descargar en Excel">
          <i class="bi bi-file-earmark-spreadsheet me-2"></i>Excel
        </a>
        <a href="{{ route('reportes.descargar', 'pdf') }}" class="btn btn-danger" title="Descargar en PDF">
          <i class="bi bi-file-earmark-pdf me-2"></i>PDF
        </a>
      </div>
    </div>
    <div class="table-responsive">
      <table class="reports-table">
        <thead>
          <tr>
            <th>ID TRÁMITE</th>
            <th>TIPO</th>
            <th>CATEGORÍA</th>
            <th>SOLICITANTE</th>
            <th>FECHA</th>
            <th>ESTADO</th>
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
              $categoria = !empty($tramite->categoria) ? ucfirst($tramite->categoria) : '-';
              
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
              <td><span class="badge bg-info">{{ $categoria }}</span></td>
              <td>{{ $tramite->cliente_nombre ?? $tramite->usuario_nombre ?? '-' }}</td>
              <td>{{ $fecha_formateada }}</td>
              <td><span class="status-badge {{ $estado_class }}">{{ $estado_text }}</span></td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="no-data">No hay trámites recientes</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection