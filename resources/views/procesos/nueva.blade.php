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

    .process-tabs {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
        gap: 10px;
        margin-bottom: 20px;
    }

    .process-tab {
        padding: 12px 20px;
        border: 2px solid #e0e0e0;
        background: white;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.95rem;
        color: var(--text-dark);
        transition: all 0.3s ease;
    }

    .process-tab:hover {
        border-color: var(--accent);
        color: var(--accent);
    }

    .process-tab.active {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.1) 0%, rgba(31, 179, 122, 0.05) 100%);
        border-color: var(--accent);
        color: var(--accent);
    }

    .tab-content {
        display: none;
    }

    .tab-content.active {
        display: block;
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
</style>

<!-- PAGE HEADER -->
<div class="page-header">
    <div class="page-header-title">
        <i class="ri-file-add-line"></i>
        <h1>Autorización Nueva</h1>
    </div>
    <p class="page-header-subtitle"><i class="ri-information-line"></i> Complete los requisitos para solicitar una nueva autorización</p>
</div>

@if ($errors->any())
    <div class="alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- FORM CARD -->
<div class="form-card-modern">
        @csrf
        <input type="hidden" name="tipo" value="Autorización Nueva">
        
        <!-- Requisitos Generales -->
        <div class="form-section">
            <h3 class="section-title">Requisitos Generales</h3>
            <div class="checkbox-grid">
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Solicitudes originales a computadora con nombres completos">
                    <span>Solicitudes originales a computadora con nombres completos</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Caudal que necesita en L/s">
                    <span>Caudal que necesita en L/s</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Certificado de gravamen (Art. 108)">
                    <span>Certificado de gravamen (Art. 108)</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Nombre del cuerpo hídrico">
                    <span>Nombre del cuerpo hídrico</span>
                </label>
                <label class="checkbox-label">
                    <input type="checkbox" name="req[]" value="Correo electrónico para notificaciones">
                    <span>Correo electrónico para notificaciones</span>
                </label>
            </div>
        </div>

        <!-- Tabs para tipos de proceso -->
        <div class="form-section">
            <div class="process-tabs">
                <button type="button" class="process-tab active" data-tab="consumo-humano">Consumo Humano</button>
                <button type="button" class="process-tab" data-tab="riego">Riego</button>
                <button type="button" class="process-tab" data-tab="abrevadero">Abrevadero</button>
                <button type="button" class="process-tab" data-tab="obras">Obras</button>
            </div>

            <!-- Tab: Consumo Humano -->
            <div class="tab-content active" id="consumo-humano-tab">
                <h3 class="section-title">Requisitos Consumo Humano</h3>
                <div class="checkbox-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Censo poblacional">
                        <span>Censo poblacional</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Nombres y apellidos completos de cada consumidor">
                        <span>Nombres y apellidos completos de cada consumidor</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Cédula física de ciudadanía de cada consumidor">
                        <span>Cédula física de ciudadanía de cada consumidor</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Número de cédula">
                        <span>Número de cédula</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Integrantes por familia">
                        <span>Integrantes por familia</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Ubicación de vivienda">
                        <span>Ubicación de vivienda</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Firma de cada consumidor">
                        <span>Firma de cada consumidor</span>
                    </label>
                </div>
            </div>

            <!-- Tab: Riego -->
            <div class="tab-content" id="riego-tab">
                <h3 class="section-title">Requisitos Riego</h3>
                <div class="checkbox-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Nombres y apellidos completos">
                        <span>Nombres y apellidos completos</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Cédula física de ciudadanía">
                        <span>Cédula física de ciudadanía</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Número de cédula">
                        <span>Número de cédula</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Área de riego">
                        <span>Área de riego</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Firma de cada consumidor">
                        <span>Firma de cada consumidor</span>
                    </label>
                </div>
            </div>

            <!-- Tab: Abrevadero -->
            <div class="tab-content" id="abrevadero-tab">
                <h3 class="section-title">Requisitos Abrevadero</h3>
                <div class="checkbox-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Nombres y apellidos completos">
                        <span>Nombres y apellidos completos</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Número de animales">
                        <span>Número de animales</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Cédula física de ciudadanía">
                        <span>Cédula física de ciudadanía</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Número de cédula">
                        <span>Número de cédula</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Firma de cada consumidor">
                        <span>Firma de cada consumidor</span>
                    </label>
                </div>
            </div>

            <!-- Tab: Obras -->
            <div class="tab-content" id="obras-tab">
                <h3 class="section-title">Requisitos Obras</h3>
                <div class="checkbox-grid">
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Solicitud">
                        <span>Solicitud</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Planos firmados">
                        <span>Planos firmados</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Memoria técnica">
                        <span>Memoria técnica</span>
                    </label>
                    <label class="checkbox-label">
                        <input type="checkbox" name="req[]" value="Resolución de uso de agua">
                        <span>Resolución de uso de agua</span>
                    </label>
                </div>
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
                        <button type="button" class="btn-new" data-bs-toggle="modal" data-bs-target="#clienteModal" style="align-self: flex-end;">
                        <i class="ri-add-circle-line"></i> Nuevo Cliente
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
                    <label>Fecha de Solicitud *</label>
                    <input type="date" name="fecha" value="{{ date('Y-m-d') }}" required />
                </div>
                <div class="form-group">
                    <label>Estado *</label>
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

        <input type="hidden" name="tipo" value="Autorización Nueva" />
        <input type="hidden" name="categoria" id="categoria-input" value="Consumo Humano" />

        <!-- Botones de Acción -->
        <div class="form-actions">
            <button type="button" class="btn-action btn-clear" onclick="if(confirm('¿Desea limpiar el formulario?')) { this.form.reset(); document.getElementById('char-count').textContent = '0'; }">
                <i class="ri-refresh-line"></i> Limpiar
            </button>
            <button type="submit" class="btn-action btn-submit">
                <i class="ri-save-line"></i> Guardar Autorización
            </button>
        </div>
    </form>
</div>

<!-- MODAL: REGISTRAR NUEVO CLIENTE -->
<div class="modal fade" id="clienteModal" tabindex="-1" aria-labelledby="clienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="clienteModalLabel">
                    <i class="ri-user-add-line me-2"></i> Registrar Nuevo Cliente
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
                        <i class="ri-close-line"></i> Cancelar
                    </button>
                    <button type="submit" class="btn-action btn-submit">
                        <i class="ri-check-line"></i> Registrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// === FUNCIÓN PARA MOSTRAR NOTIFICACIÓN PERSONALIZADA ===
function showCustomToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `custom-toast ${type}`;
    toast.innerHTML = `<i class="bi bi-check-circle"></i>${message}`;
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 3000);
}

// === TABS DE CATEGORÍAS ===
document.querySelectorAll('.process-tab').forEach(tab => {
    tab.addEventListener('click', function(e) {
        e.preventDefault();
        const targetTab = this.dataset.tab;
        
        document.querySelectorAll('.process-tab').forEach(t => t.classList.remove('active'));
        document.querySelectorAll('.tab-content').forEach(tc => tc.classList.remove('active'));
        
        this.classList.add('active');
        document.getElementById(targetTab + '-tab').classList.add('active');
        
        const categoriaMap = {
            'consumo-humano': 'Consumo Humano',
            'riego': 'Riego',
            'abrevadero': 'Abrevadero',
            'obras': 'Obras'
        };
        document.getElementById('categoria-input').value = categoriaMap[targetTab];
    });
});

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
    const mainForm = document.querySelector('.form-card-new');

    // === FORMULARIO PRINCIPAL DE TRÁMITES ===
    if (mainForm) {
        mainForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const routeUrl = this.getAttribute('action') || '{{ route("tramites.store") }}';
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
                    const tramiteId = data.tramite_id || data.codigo || 'Trámite';
                    showCustomToast('✓ Trámite guardado exitosamente: ' + tramiteId, 'success');
                    
                    // Redirigir después de 2 segundos
                    setTimeout(() => {
                        window.location.href = '{{ route("procesos.busqueda") }}';
                    }, 2000);
                } else {
                    showCustomToast('Error: ' + (data.message || 'No se pudo guardar'), 'error');
                }
            })
            .catch(err => {
                if (err.type === 'validation' && err.data) {
                    const errors = err.data.errors || err.data;
                    const msg = Object.values(errors).flat().join(', ');
                    showCustomToast('Errores: ' + msg, 'error');
                } else if (err.type === 'http') {
                    showCustomToast('Error HTTP ' + err.status, 'error');
                } else {
                    showCustomToast('Error: ' + err.message, 'error');
                }
            });
        });
    }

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
                showCustomToast('✓ Cliente registrado: ' + nombre, 'success');
            } else {
                showCustomToast('Error: ' + (data.message || 'No se pudo registrar'), 'error');
            }
        })
        .catch(err => {
            if (err.type === 'validation' && err.data) {
                const errors = err.data.errors || err.data;
                const msg = Object.values(errors).flat().join('\n');
                showCustomToast('Errores: ' + msg, 'error');
            } else if (err.type === 'http') {
                showCustomToast('Error HTTP ' + err.status, 'error');
            } else {
                showCustomToast('Error: ' + err.message, 'error');
            }
        });
    });
});
</script>
@endsection

