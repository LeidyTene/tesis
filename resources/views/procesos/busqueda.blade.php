@extends('layouts.app')

@section('content')
<div class="form-container">
    <!-- ENCABEZADO -->
    <div class="form-header">
        <h2 class="form-title">
            <i class="bi bi-search me-2"></i>
            Búsqueda de Procesos
        </h2>
        <p class="form-subtitle">Busque trámites por ID, solicitante o tipo</p>
    </div>

    <!-- FORMULARIO DE BÚSQUEDA -->
    <div class="form-card-new" style="margin-bottom: 30px;">
        <form method="GET" action="{{ route('procesos.busqueda') }}" class="search-form">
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

            <div class="form-actions" style="padding-top: 0; border-top: none; margin-top: 20px;">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search me-2"></i>Buscar
                </button>
                <a href="{{ route('procesos.busqueda') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-clockwise me-2"></i>Limpiar
                </a>
            </div>
        </form>
    </div>

    <!-- RESULTADOS -->
    <div class="table-card">
        <h3 class="section-title">
            <i class="bi bi-list-check me-2"></i>Resultados de la Búsqueda
        </h3>
        <div class="table-responsive">
            <table class="reports-table">
                <thead>
                    <tr>
                        <th>ID Trámite</th>
                        <th>Tipo</th>
                        <th>Categoría</th>
                        <th>Solicitante</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($results as $r)
                        @php
                            $year = $r->fecha_solicitud ? date('Y', strtotime($r->fecha_solicitud)) : date('Y');
                            $tramite_id = $r->codigo ?? ($r->id_tramite . "/" . $year . "/AL/AU");
                            $fecha_formateada = $r->fecha_solicitud ? date('d/m/Y', strtotime($r->fecha_solicitud)) : '-';
                            $tipo_display = $r->tipo_nombre ?? 'Trámite';
                            $estado_text = $r->estado_nombre ?? 'En proceso';
                            $categoria = !empty($r->categoria) ? ucfirst($r->categoria) : '-';
                            
                            $estado_class = 'badge-review';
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
                            }
                        @endphp
                        <tr>
                            <td><strong>{{ $tramite_id }}</strong></td>
                            <td>{{ $tipo_display }}</td>
                            <td><span class="badge bg-info">{{ $categoria }}</span></td>
                            <td>{{ $r->cliente_nombre ?? $r->usuario_nombre ?? '-' }}</td>
                            <td>{{ $fecha_formateada }}</td>
                            <td><span class="status-badge {{ $estado_class }}">{{ $estado_text }}</span></td>
                            <td>
                                <div class="action-buttons">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#requisitosModal" 
                                        onclick="cargarRequisitos({{ $r->id_tramite }}, '{{ $tramite_id }}')">
                                        <i class="bi bi-checklist me-1"></i>Requisitos
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#editarRequisitosModal"
                                        onclick="abrirEditarRequisitos({{ $r->id_tramite }}, '{{ $tramite_id }}')">
                                        <i class="bi bi-pencil me-1"></i>Editar
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#estadoModal"
                                        onclick="cargarEstado({{ $r->id_tramite }}, '{{ $estado_text }}')">
                                        <i class="bi bi-arrow-repeat me-1"></i>Cambiar
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="no-data" style="text-align: center; padding: 40px; color: #999;">
                                <i class="bi bi-inbox" style="font-size: 24px; display: block; margin-bottom: 10px;"></i>
                                No se encontraron procesos
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: Ver Requisitos -->
<div class="modal fade" id="requisitosModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">
                    <i class="bi bi-checklist me-2"></i>Requisitos del Trámite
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
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-2"></i>Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Cambiar Estado -->
<div class="modal fade" id="estadoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-bottom">
                <h5 class="modal-title">
                    <i class="bi bi-arrow-repeat me-2"></i>Cambiar Estado del Trámite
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
                        <select name="id_estado" id="selectEstado" class="form-select" required>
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
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Guardar Cambios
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
            <div class="modal-header border-bottom">
                <h5 class="modal-title">
                    <i class="bi bi-pencil me-2"></i>Editar Requisitos del Trámite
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
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Guardar Cambios
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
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
    });</script>
@endsection