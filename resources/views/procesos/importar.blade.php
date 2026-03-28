@extends('layouts.app')

@section('content')
<style>
    :root {
        --primary: #0A3A66;
        --accent: #1fb37a;
        --primary-dark: #0A5C42;
        --bg: #f4f7fa;
        --text-dark: #1f2937;
        --text-muted: #6b7280;
    }

    .container-main {
        width: 100%;
        max-width: 100%;
        margin: 0;
        padding: 0;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .page-header {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.05) 100%);
        border-left: 5px solid var(--accent);
        padding: 20px 25px;
        margin: 0;
        width: 100%;
        flex-shrink: 0;
    }

    .content-wrapper {
        padding: 0 25px 25px 25px;
        overflow-y: auto;
        flex: 1;
    }

    .page-header h1 {
        color: var(--primary);
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 15px;
        font-size: 1.8rem;
    }

    .page-header i {
        font-size: 2rem;
        color: var(--accent);
    }

    .page-header p {
        margin: 5px 0 0 50px !important;
        font-size: 0.9rem;
    }

    /* Stats Section */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
        margin-top: 20px;
    }

    .stat-box {
        background: white;
        padding: 20px;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        text-align: center;
        border-top: 4px solid var(--accent);
        transition: all 0.3s ease;
    }

    .stat-box:hover {
        box-shadow: 0 4px 16px rgba(31, 179, 122, 0.15);
        transform: translateY(-4px);
    }

    .stat-number {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary);
        margin: 10px 0;
    }

    .stat-label {
        font-size: 0.8rem;
        color: var(--text-muted);
        font-weight: 600;
        text-transform: uppercase;
    }

    .stat-box small {
        font-size: 0.8rem;
        color: var(--text-muted);
    }

    /* Search Section */
    .search-section {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        overflow: visible;
        margin-bottom: 20px;
        display: block;
    }

    .search-header {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.05) 100%);
        padding: 15px 20px;
        border-bottom: 2px solid var(--accent);
    }

    .search-header h3 {
        margin: 0;
        color: var(--primary);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1rem;
    }

    .search-form {
        padding: 20px;
        display: grid;
        grid-template-columns: 1fr 1fr 1fr auto;
        gap: 12px;
        align-items: flex-end;
        background: white;
    }

    .form-group {
        display: flex;
        flex-direction: column;
    }

    .form-group label {
        font-weight: 600;
        color: var(--primary);
        margin-bottom: 6px;
        font-size: 0.9rem;
    }

    .form-group input,
    .form-group select {
        padding: 10px 12px;
        border: 1px solid #e0e0e0;
        border-radius: 6px;
        font-size: 0.9rem;
        font-family: inherit;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(31, 179, 122, 0.1);
    }

    .form-buttons {
        display: flex;
        gap: 10px;
        height: 36px;
    }

    .btn-search,
    .btn-clear {
        padding: 0 16px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all 0.3s ease;
        font-size: 0.9rem;
        height: 36px;
    }

    .btn-search {
        background: linear-gradient(135deg, #1fb37a 0%, #0aa770 100%);
        color: white;
        min-width: 110px;
    }

    .btn-search:hover {
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
        transform: translateY(-2px);
    }

    .btn-clear {
        background: #f0f0f0;
        color: var(--text-muted);
        text-decoration: none !important;
        min-width: 110px;
    }

    .btn-clear:hover {
        background: #e0e0e0;
    }

    /* Table Section */
    .table-section {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(10, 58, 102, 0.08);
        overflow: hidden;
    }

    .table-header {
        background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.05) 100%);
        padding: 15px 20px;
        border-bottom: 2px solid var(--accent);
    }

    .table-header h3 {
        margin: 0;
        color: var(--primary);
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1rem;
    }

    .table-container {
        overflow-x: auto;
        padding: 15px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.85rem;
    }

    thead {
        background-color: rgba(31, 179, 122, 0.08);
    }

    thead th {
        color: var(--primary);
        font-weight: 700;
        padding: 12px;
        text-align: left;
        border-bottom: 2px solid #e0e0e0;
        font-size: 0.8rem;
        text-transform: uppercase;
    }

    tbody td {
        padding: 12px;
        border-bottom: 1px solid #f0f0f0;
        color: var(--text-dark);
        vertical-align: middle;
    }

    tbody tr:hover {
        background-color: rgba(31, 179, 122, 0.03);
    }

    .tramite-id {
        font-weight: 700;
        color: var(--primary);
    }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.7rem;
    }

    .badge-tipo {
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
    }

    .badge-finalizado {
        background: rgba(76, 175, 80, 0.08);
        color: #4caf50;
    }

    .badge-proceso {
        background: rgba(31, 179, 122, 0.08);
        color: var(--accent);
    }

    .badge-revision {
        background: rgba(255, 193, 7, 0.08);
        color: #ff9800;
    }

    .badge-pendiente {
        background: rgba(244, 67, 54, 0.08);
        color: #f44336;
    }

    .btn-action {
        padding: 6px 12px;
        border: none;
        border-radius: 6px;
        background: var(--accent);
        color: white;
        cursor: pointer;
        font-weight: 600;
        font-size: 0.75rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
    }

    .btn-action:hover {
        background: var(--primary-dark);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.3);
        transform: translateY(-2px);
    }

    .no-data {
        text-align: center;
        padding: 50px 30px;
        color: var(--text-muted);
    }

    .no-data i {
        font-size: 2.5rem;
        margin-bottom: 15px;
        opacity: 0.5;
        color: var(--accent);
    }

    /* Modal */
    .modal-requisitos {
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
    }

    .modal-content {
        background: white;
        border-radius: 12px;
        padding: 25px;
        max-width: 600px;
        max-height: 80vh;
        overflow-y: auto;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding-bottom: 15px;
        border-bottom: 2px solid var(--accent);
    }

    .modal-header h2 {
        margin: 0;
        color: var(--primary);
        font-size: 1.4rem;
        font-weight: 700;
    }

    .btn-close {
        background: none;
        border: none;
        font-size: 24px;
        cursor: pointer;
        color: #999;
    }

    .btn-close:hover {
        color: var(--text-dark);
    }

    .requisito-item {
        margin: 12px 0;
        padding: 12px;
        border-left: 3px solid #ff9800;
        background: #fff3e0;
        border-radius: 6px;
        display: flex;
        gap: 12px;
    }

    .requisito-item i {
        color: #ff9800;
        font-size: 18px;
        margin-top: 2px;
    }

    .requisito-info strong {
        display: block;
        color: var(--text-dark);
        margin-bottom: 4px;
        font-size: 0.95rem;
    }

    .requisito-status {
        font-size: 0.8rem;
        color: #ff9800;
        font-weight: 600;
    }

    .btn-modal {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        cursor: pointer;
        background: var(--accent);
        color: white;
        transition: all 0.3s ease;
        margin-top: 20px;
    }

    .btn-modal:hover {
        background: var(--primary-dark);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.3);
    }

    @media (max-width: 768px) {
        .search-form {
            grid-template-columns: 1fr;
        }

        .form-buttons {
            grid-column: 1 / -1;
            height: auto;
        }

        .btn-search,
        .btn-clear {
            flex: 1;
            height: 40px;
        }

        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }

        table {
            font-size: 0.8rem;
        }

        thead th,
        tbody td {
            padding: 8px;
        }
    }
</style>

<!-- PAGE HEADER -->
<div class="container-main">
   <div class="page-header">
    <div class="page-header-title">
        <i class="fas fa-file-plus"></i>
        <h1>Importar tramités</h1>
    </div>
    <p class="page-header-subtitle"><i class="fas fa-info-circle"></i> Complete los requisitos para solicitar una nueva autorización</p>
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
    
    <!-- SEARCH SECTION -->
    <div class="search-section">
        <div class="search-header">
            <h3><i class="ri-search-line"></i> Buscar Trámites</h3>
        </div>
        <div class="search-form">
            <div class="form-group">
                <label>ID Trámite</label>
                <input type="text" id="searchId" placeholder="Ej: 1/2025/AL/AU" onkeyup="filtrarTabla()">
            </div>
            <div class="form-group">
                <label>Nombre del Solicitante</label>
                <input type="text" id="searchNombre" placeholder="Nombre o cliente" onkeyup="filtrarTabla()">
            </div>
            <div class="form-group">
                <label>Tipo de Trámite</label>
                <select id="searchTipo" onchange="filtrarTabla()">
                    <option value="">-- Todos los tipos --</option>
                    @if(!empty($tipos))
                        @foreach($tipos as $t)
                            <option value="{{ $t->nombre }}">
                                {{ $t->nombre }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="form-buttons">
                <button type="button" class="btn-search" onclick="filtrarTabla()">
                    <i class="ri-search-line"></i> Buscar
                </button>
                <button type="button" class="btn-clear" onclick="limpiarFiltros()">
                    <i class="ri-refresh-line"></i> Limpiar
                </button>
            </div>
        </div>
    </div>

    <!-- FORMULARIO DE IMPORTACIÓN DE EXCEL -->
    <div class="search-section" style="margin-bottom: 30px;">
        <div class="search-header">
            <h3><i class="ri-upload-2-line"></i> Importar desde Excel</h3>
        </div>
        <form action="{{ route('procesos.importar.excel') }}" method="POST" enctype="multipart/form-data" style="padding: 20px; display: flex; gap: 16px; align-items: flex-end; background: white; border-radius: 12px;">
            @csrf
            <div class="form-group" style="flex: 1;">
                <label for="excel_file">Archivo Excel</label>
                <input type="file" name="excel_file" id="excel_file" accept=".xlsx,.xls" required>
            </div>
            <button type="submit" class="btn-search" style="height: 40px;">
                <i class="ri-upload-cloud-2-line"></i> Subir Excel
            </button>
        </form>
    </div>


    <!-- TABLE SECTION -->
    <div class="table-section">
        <div class="table-header">
            <h3><i class="ri-table-2"></i> Trámites Registrados</h3>
        </div>

        @if(count($tramites ?? []) > 0)
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ruaa_id</th>
                        <th>codigo_unico</th>
                        <th>fecha_de_inicio</th>
                        <th>nombre_usuario_autorizado</th>
                        <th>cota_de_fuente</th>
                        <th>nombre_fuente</th>
                        <th>estado_tramite</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rua as $registro)
                        <tr>
                            <td>{{ $registro->ruaa_id }}</td>
                            <td>{{ $registro->codigo_unico }}</td>
                            <td>{{ $registro->fecha_de_inicio }}</td>
                            <td>{{ $registro->nombre_usuario_autorizado }}</td>
                            <td>{{ $registro->cota_de_fuente }}</td>
                            <td>{{ $registro->nombre_fuente }}</td>
                            <td>{{ $registro->estado_tramite }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="no-data">
                                    <i class="ri-inbox-line"></i>
                                    <p>No hay registros en la tabla rua</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @else
        <div class="no-data">
            <i class="ri-inbox-line"></i>
            <p>No hay trámites registrados en el sistema</p>
        </div>
        @endif
    </div>
    </div>
</div>

<script>
// Función para filtrar la tabla
function filtrarTabla() {
    const searchId = document.getElementById('searchId').value.toLowerCase();
    const searchNombre = document.getElementById('searchNombre').value.toLowerCase();
    const searchTipo = document.getElementById('searchTipo').value.toLowerCase();
    
    const tabla = document.querySelector('table tbody');
    const filas = tabla.querySelectorAll('tr');
    let filasVisibles = 0;
    
    filas.forEach(fila => {
        // Obtener datos de la fila
        const celdas = fila.querySelectorAll('td');
        
        if (celdas.length > 0) {
            const id = celdas[0].textContent.toLowerCase().trim();
            const nombre = celdas[3].textContent.toLowerCase().trim();
            const tipo = celdas[1].textContent.toLowerCase().trim();
            
            // Verificar si coincide con los filtros
            const coincideId = id.includes(searchId);
            const coincideNombre = nombre.includes(searchNombre);
            const coincideTipo = searchTipo === '' || tipo.includes(searchTipo);
            
            if (coincideId && coincideNombre && coincideTipo) {
                fila.style.display = '';
                filasVisibles++;
            } else {
                fila.style.display = 'none';
            }
        }
    });
    
    // Mostrar mensaje si no hay resultados
    if (filasVisibles === 0) {
        // Crear fila de "no hay resultados" si no existe
        let noResultsRow = tabla.querySelector('.no-results-row');
        if (!noResultsRow) {
            noResultsRow = document.createElement('tr');
            noResultsRow.className = 'no-results-row';
            noResultsRow.innerHTML = `
                <td colspan="7" style="text-align: center; padding: 40px; color: #6b7280;">
                    <i class="ri-search-x-line" style="font-size: 2rem; opacity: 0.5;"></i>
                    <p>No se encontraron trámites que coincidan con tu búsqueda</p>
                </td>
            `;
            tabla.appendChild(noResultsRow);
        }
        noResultsRow.style.display = '';
    } else {
        // Eliminar fila de "no hay resultados"
        const noResultsRow = tabla.querySelector('.no-results-row');
        if (noResultsRow) {
            noResultsRow.style.display = 'none';
        }
    }
}

// Función para limpiar filtros
function limpiarFiltros() {
    document.getElementById('searchId').value = '';
    document.getElementById('searchNombre').value = '';
    document.getElementById('searchTipo').value = '';
    
    const tabla = document.querySelector('table tbody');
    const filas = tabla.querySelectorAll('tr');
    filas.forEach(fila => {
        fila.style.display = '';
    });
    
    const noResultsRow = tabla.querySelector('.no-results-row');
    if (noResultsRow) {
        noResultsRow.style.display = 'none';
    }
}

function abrirRequisitos(tramiteId) {
    fetch(`{{ route('tramites.requisitos', ':id') }}`.replace(':id', tramiteId))
        .then(response => response.json())
        .then(data => {
            const esCumplido = req => req.cumplido === 1;
            const requisitosIncompletos = data.requisitos.filter(req => !esCumplido(req));
            
            if (requisitosIncompletos.length === 0) {
                alert('Todos los requisitos han sido completados para este trámite');
                return;
            }

            const contenido = requisitosIncompletos.map(req => `
                <div class="requisito-item">
                    <i class="ri-alert-circle-line"></i>
                    <div class="requisito-info">
                        <strong>${req.nombre}</strong>
                        <div class="requisito-status">Pendiente</div>
                    </div>
                </div>
            `).join('');

            const faltantes = requisitosIncompletos.length;

            const modal = document.createElement('div');
            modal.className = 'modal-requisitos';
            modal.innerHTML = `
                <div class="modal-content">
                    <div class="modal-header">
                        <h2>Requisitos Faltantes</h2>
                        <button type="button" class="btn-close" onclick="this.closest('.modal-requisitos').remove()">×</button>
                    </div>
                    <div style="margin-bottom: 20px;">
                        <strong>Requisitos Pendientes:</strong> ${faltantes} de ${data.requisitos.length}
                    </div>
                    ${contenido}
                    <button type="button" onclick="this.closest('.modal-requisitos').remove()" class="btn-modal">
                        Cerrar
                    </button>
                </div>
            `;
            modal.onclick = function(e) {
                if (e.target === modal) modal.remove();
            };
            document.body.appendChild(modal);
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al cargar los requisitos');
        });
}
</script>

@endsection
