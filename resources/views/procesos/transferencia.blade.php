@extends('layouts.app')

@section('content')
<div class="form-container">
    <div class="form-header">
        <h2 class="form-title">
            <i class="bi bi-shuffle me-2"></i>
            Transferencia de Autorización
        </h2>
        <p class="form-subtitle">Complete los requisitos para solicitar una transferencia</p>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('tramites.store') }}" class="form-card-new">
        @csrf
        <input type="hidden" name="tipo" value="Transferencia">
        
        <!-- Requisitos para Transferencia -->
        <div class="form-section">
            <h3 class="section-title">Requisitos para Transferencia</h3>
            <div class="checkbox-grid">
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Tres solicitudes originales indicando motivos de transferencia">
                    <span>Tres solicitudes originales indicando motivos de transferencia</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Nombre del anterior titular, número de proceso y fecha de resolución">
                    <span>Nombre del anterior titular, número de proceso y fecha de resolución</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Domicilio del anterior usuario y lugar de notificación">
                    <span>Domicilio del anterior usuario y lugar de notificación</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Transferencia de dominio del bien inmueble realizada en forma total">
                    <span>Transferencia de dominio del bien inmueble realizada en forma total</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Indicar si se usará el recurso en mismas condiciones y objeto">
                    <span>Indicar si se usará el recurso en mismas condiciones y objeto</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Pago por tarifa de agua actualizada (factura o comprobante)">
                    <span>Pago por tarifa de agua actualizada (factura o comprobante)</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Copia de autorización de uso del agua">
                    <span>Copia de autorización de uso del agua</span>
                </label>
            </div>
        </div>

        <!-- Información del Solicitante -->
        <div class="form-section">
            <h3 class="section-title">Información del Solicitante</h3>
            <div class="form-row">
                <div class="form-group" style="flex: 1;">
                    <label>Nombre del Solicitante *</label>
                    <div style="display: flex; gap: 10px; align-items: flex-end;">
                        <input type="text" id="responsable" name="responsable" required style="flex: 1;" />
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#clienteModal" style="white-space: nowrap; margin-bottom: 0;">
                            <i class="bi bi-plus-circle me-2"></i>Nuevo
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Información del Trámite -->
        <div class="form-section">
            <h3 class="section-title">Información del Trámite</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>ID del Trámite</label>
                    <input type="text" value="{{ $tramite_id }}" readonly class="readonly-input" />
                </div>
                <div class="form-group">
                    <label>ID de Autorización Original</label>
                    <input type="text" name="id_original" placeholder="Ingrese ID de autorización original" required />
                </div>
                <div class="form-group">
                    <label>Fecha de Solicitud</label>
                    <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required />
                </div>
                <div class="form-group">
                    <label>Estado</label>
                    <select name="estado" required>
                        <option value="Pendiente" selected>Pendiente</option>
                        <option value="En proceso">En proceso</option>
                        <option value="En revisión">En revisión</option>
                        <option value="Finalizado">Finalizado</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Observaciones -->
        <div class="form-section">
            <h3 class="section-title">Observaciones</h3>
            <div class="form-group">
                <label>Observaciones (máximo 75 caracteres)</label>
                <textarea name="observaciones" id="observaciones" maxlength="75" placeholder="Ingrese observaciones aquí..."></textarea>
                <div class="char-counter">
                    <span id="char-count">0</span>/75 caracteres
                </div>
            </div>
        </div>

        <input type="hidden" name="tipo" value="Transferencia" />

        <!-- Botones de Acción -->
        <div class="form-actions">
            <button type="button" class="btn btn-secondary" onclick="if(confirm('¿Desea limpiar el formulario?')) { this.form.reset(); document.getElementById('char-count').textContent = '0'; }">
                <i class="bi bi-x-circle me-2"></i>Limpiar
            </button>
            <button type="submit" class="btn btn-success">
                <i class="bi bi-save me-2"></i>Guardar Transferencia
            </button>
        </div>
    </form>
</div>

<!-- MODAL: REGISTRAR NUEVO CLIENTE -->
<div class="modal fade" id="clienteModal" tabindex="-1" aria-labelledby="clienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title" id="clienteModalLabel">
                    <i class="bi bi-person-plus me-2 text-primary"></i>Registrar Nuevo Cliente
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="clienteForm" method="POST" action="{{ route('clientes.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="nombres" class="form-label">Nombres *</label>
                        <input type="text" class="form-control" id="nombres" name="nombres" required>
                    </div>
                    <div class="form-group">
                        <label for="documento" class="form-label">Documento (Cédula/RUC)</label>
                        <input type="text" class="form-control" id="documento" name="documento">
                    </div>
                    <div class="form-group">
                        <label for="telefono" class="form-label">Teléfono *</label>
                        <input type="text" class="form-control" id="telefono" name="telefono" required>
                    </div>
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    <div class="form-group">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-2"></i>Cancelar
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-2"></i>Registrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// === CONTADOR DE CARACTERES ===
const observacionesTextarea = document.getElementById('observaciones');
const charCount = document.getElementById('char-count');

if (observacionesTextarea && charCount) {
    observacionesTextarea.addEventListener('input', function() {
        charCount.textContent = this.value.length;
    });
}

// === FORMULARIO DE NUEVO CLIENTE ===
document.addEventListener('DOMContentLoaded', function() {
    const clienteForm = document.getElementById('clienteForm');
    const clienteModal = document.getElementById('clienteModal');

    if (!clienteForm) return;

    clienteForm.addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const routeUrl = this.getAttribute('action') || '{{ route("clientes.store") }}';
        const csrfToken = document.querySelector('input[name="_token"]').value;

        fetch(routeUrl, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async response => {
            const contentType = response.headers.get('content-type') || '';
            let data = null;
            if (contentType.includes('application/json')) {
                data = await response.json();
            } else {
                const text = await response.text();
                try { data = JSON.parse(text); } catch { data = { success: false, message: text }; }
            }

            if (response.ok) return data;
            if (response.status === 422) return Promise.reject({ type: 'validation', data });
            return Promise.reject({ type: 'http', status: response.status, data });
        })
        .then(data => {
            if (data && data.success) {
                const nombre = data.cliente?.nombre_completo || data.cliente?.nombres || '';
                document.getElementById('responsable').value = nombre;

                const modal = bootstrap.Modal.getInstance(clienteModal);
                if (modal) modal.hide();

                clienteForm.reset();
                alert('✓ Cliente registrado: ' + nombre);
            } else {
                alert('Error: ' + (data.message || 'No se pudo registrar'));
            }
        })
        .catch(err => {
            if (err.type === 'validation' && err.data) {
                const errors = err.data.errors || err.data;
                const msg = Object.values(errors).flat().join('\n');
                alert('Errores:\n' + msg);
            } else if (err.type === 'http') {
                alert('Error HTTP ' + err.status);
            } else {
                alert('Error: ' + err.message);
            }
        });
    });
});
</script>
@endsection

