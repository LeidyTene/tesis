@extends('layouts.app')

@section('content')
<div class="home-container">
  <!-- Header -->
  <div class="home-header">
    <div class="home-title-section">
      <h1 class="page-title">Reportes de Procesos</h1>
      <p class="page-subtitle">Descargue y visualice los reportes de trámites</p>
    </div>
  </div>

  <!-- Reportes Recientes -->
  <div class="table-card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
      <h2 class="section-heading">Reportes Disponibles</h2>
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
              <td colspan="6" class="no-data">No hay trámites registrados</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
