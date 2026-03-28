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

    .form-card-modern {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        padding: 30px;
        margin-bottom: 25px;
    }

    .form-section {
        margin-bottom: 30px;
    }

    .form-section:last-child {
        margin-bottom: 0;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 12px;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
        margin: 0 0 20px 0;
        padding-bottom: 15px;
        border-bottom: 2px solid rgba(31, 179, 122, 0.2);
    }

    .section-title i {
        color: var(--accent);
        font-size: 1.3rem;
    }

    .alert-error {
        background-color: #fee;
        border: 1px solid #fcc;
        border-radius: 6px;
        padding: 15px;
        margin-bottom: 20px;
        color: #c33;
    }

    .alert-error ul {
        margin: 0;
        padding-left: 20px;
    }

    .alert-error li {
        margin-bottom: 5px;
    }

    .checkbox-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 15px;
    }

    .checkbox-label {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        cursor: pointer;
        padding: 12px;
        border-radius: 6px;
        transition: all 0.3s ease;
        background-color: #fafbfc;
        border: 1px solid transparent;
    }

    .checkbox-label:hover {
        background-color: rgba(31, 179, 122, 0.05);
        border-color: rgba(31, 179, 122, 0.2);
    }

    .checkbox-label input[type="checkbox"] {
        margin-top: 3px;
        accent-color: var(--accent);
        cursor: pointer;
    }

    .checkbox-label span {
        font-size: 0.95rem;
        color: var(--text-dark);
        line-height: 1.4;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: var(--text-dark);
        margin-bottom: 8px;
        font-size: 0.95rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        padding: 12px 15px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-family: inherit;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #fafbfc;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--accent);
        background-color: white;
        box-shadow: 0 0 0 3px rgba(31, 179, 122, 0.1);
    }

    .form-group input:read-only {
        background-color: #f0f0f0;
        color: var(--text-muted);
        cursor: not-allowed;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .char-counter {
        font-size: 0.85rem;
        color: var(--text-muted);
        margin-top: 6px;
        text-align: right;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #f0f0f0;
    }

    .btn-action {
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

    .btn-clear {
        background-color: #e9ecef;
        color: var(--text-dark);
    }

    .btn-clear:hover {
        background-color: #dee2e6;
        transform: translateY(-1px);
    }

    .btn-submit {
        background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%);
        color: white;
    }

    .btn-submit:hover {
        background: linear-gradient(135deg, #0aa770 0%, #0A5C42 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .btn-new {
        background: linear-gradient(135deg, #0A3A66 0%, #0a5c9a 100%);
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
        margin-bottom: 0;
    }

    .btn-new:hover {
        background: linear-gradient(135deg, #0a5c9a 0%, #0A3A66 100%);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(10, 58, 102, 0.3);
    }

    .input-group-inline {
        display: flex;
        gap: 10px;
        align-items: flex-end;
    }

    .input-group-inline input {
        flex: 1;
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
    }
</style>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-header-title">
        <i class="ri-shuffle-line"></i>
        <h1>Transferencia de Autorización</h1>
    </div>
    <p class="page-header-subtitle">Complete los requisitos para solicitar una transferencia</p>
</div>

<!-- ERRORS -->
@if ($errors->any())
    <div class="alert-error">
        <strong>Errores encontrados:</strong>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- FORM -->
<form method="POST" action="{{ route('tramites.store') }}" class="form-card-modern">
    @csrf
    <input type="hidden" name="tipo" value="Transferencia">

    <!-- REQUISITOS SECTION -->
    <div class="form-section">
        <h3 class="section-title">
            <i class="ri-checkbox-multiple-line"></i>
            Requisitos para Transferencia
        </h3>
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

    <!-- SOLICITANTE SECTION -->
    <div class="form-section">
        <h3 class="section-title">
            <i class="ri-user-line"></i>
            Información del Solicitante
        </h3>
        <div class="form-row">
            <div class="form-group">
                <label for="responsable">Nombre del Solicitante *</label>
                <div class="input-group-inline">
                    <input type="text" id="responsable" name="responsable" required />
                    <button type="button" class="btn-new" data-bs-toggle="modal" data-bs-target="#clienteModal">
                        <i class="ri-add-circle-line"></i>Nuevo
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- TRÁMITE SECTION -->
    <div class="form-section">
        <h3 class="section-title">
            <i class="ri-file-text-line"></i>
            Información del Trámite
        </h3>
        <div class="form-row">
            <div class="form-group">
                <label for="tramite_id">ID del Trámite</label>
                <input type="text" id="tramite_id" value="{{ $tramite_id }}" readonly>
            </div>
            <div class="form-group">
                <label for="id_original">ID de Autorización Original *</label>
                <input type="text" name="id_original" id="id_original" placeholder="ID de Autorización Original" required>
            </div>
            <div class="form-group">
                <label for="categoria">Categoría *</label>
                <input type="text" name="categoria" id="categoria" placeholder="Categoría" readonly required>
            </div>
            <div class="form-group">
                <label for="fecha">Fecha de Solicitud *</label>
                <input type="date" id="fecha" name="fecha" value="{{ date('Y-m-d') }}" required>
            </div>
            <div class="form-group">
                <label for="estado">Estado *</label>
                <select id="estado" name="estado" required>
                    <option value="Pendiente" selected>Pendiente</option>
                    <option value="En proceso">En proceso</option>
                    <option value="En revisión">En revisión</option>
                    <option value="Finalizado">Finalizado</option>
                </select>
            </div>
        </div>
    </div>

    <!-- OBSERVACIONES SECTION -->
    <div class="form-section">
        <h3 class="section-title">
            <i class="ri-message-line"></i>
            Observaciones
        </h3>
        <div class="form-group">
            <label for="observaciones">Observaciones (máximo 75 caracteres)</label>
            <textarea id="observaciones" name="observaciones" maxlength="75" placeholder="Ingrese observaciones aquí..."></textarea>
            <div class="char-counter">
                <span id="char-count">0</span>/75 caracteres
            </div>
        </div>
    </div>

    <!-- FORM ACTIONS -->
    <div class="form-actions">
        <button type="button" class="btn-action btn-clear" onclick="if(confirm('¿Desea limpiar el formulario?')) { document.querySelector('form').reset(); document.getElementById('char-count').textContent = '0'; }">
            <i class="ri-refresh-line"></i>Limpiar
        </button>
        <button type="submit" class="btn-action btn-submit">
            <i class="ri-save-line"></i>Guardar Transferencia
        </button>
    </div>
</form>

<!-- MODAL: REGISTRAR NUEVO CLIENTE -->
<div class="modal fade" id="clienteModal" tabindex="-1" aria-labelledby="clienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clienteModalLabel">
                    <i class="ri-user-add-line me-2"></i>Registrar Nuevo Cliente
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
                <div class="modal-footer">
                    <button type="button" class="btn-action btn-clear" data-bs-dismiss="modal">
                        <i class="ri-close-line"></i>Cancelar
                    </button>
                    <button type="submit" class="btn-action btn-submit">
                        <i class="ri-check-line"></i>Registrar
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

// === CONSULTA DE CATEGORÍA POR ID ORIGINAL ===
document.addEventListener('DOMContentLoaded', function() {
    const idOriginalInput = document.getElementById('id_original');
    const categoriaInput = document.getElementById('categoria');

    if (idOriginalInput && categoriaInput) {
        idOriginalInput.addEventListener('blur', function() {
            const codigo = this.value.trim();
            if (!codigo) return;

            fetch(`/api/autorizaciones?codigo=${encodeURIComponent(codigo)}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success && data.categoria) {
                        categoriaInput.value = data.categoria;
                    } else {
                        categoriaInput.value = '';
                        alert('No existe un trámite con ese código.');
                    }
                })
                .catch(() => {
                    categoriaInput.value = '';
                    alert('Error al consultar el trámite.');
                });
        });
    }
});
</script>
@endsection

