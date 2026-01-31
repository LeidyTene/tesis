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

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--text-dark);
        font-size: 0.9rem;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        background: white;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--accent);
        box-shadow: 0 0 0 3px rgba(31, 179, 122, 0.1);
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #e5e7eb;
    }

    .btn-primary, .btn-secondary, .btn-success {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary {
        background: var(--accent);
        color: white;
    }

    .btn-primary:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .btn-secondary {
        background: #e5e7eb;
        color: var(--text-dark);
    }

    .btn-secondary:hover {
        background: #d1d5db;
    }

    .btn-success {
        background: var(--accent);
        color: white;
    }

    .btn-success:hover {
        background: var(--primary-dark);
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .table-modern {
        margin-bottom: 0;
    }

    .table-modern thead {
        background-color: rgba(31, 179, 122, 0.08);
    }

    .table-modern thead th {
        color: var(--primary);
        font-weight: 700;
        border-color: #e0e0e0;
        padding: 18px 15px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }

    .table-modern tbody td {
        padding: 18px 15px;
        border-color: #f0f0f0;
        vertical-align: middle;
        font-size: 0.95rem;
    }

    .table-modern tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f0f0f0;
    }

    .table-modern tbody tr:hover {
        background-color: rgba(31, 179, 122, 0.03);
        box-shadow: 0 2px 8px rgba(31, 179, 122, 0.08);
    }

    .table-modern tbody tr:last-child td {
        border-bottom: 1px solid #f0f0f0;
    }

    .user-id-table {
        font-weight: 700;
        color: var(--primary);
        font-size: 1rem;
    }

    .user-name-table {
        font-weight: 600;
        color: var(--text-dark);
    }

    .user-username-table {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .badge-custom {
        padding: 8px 14px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .badge-admin {
        background-color: rgba(10, 58, 102, 0.1);
        color: var(--primary);
    }

    .badge-tecnico {
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
    }

    .badge-observador {
        background-color: rgba(166, 166, 166, 0.1);
        color: #666;
    }

    .badge-active {
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
    }

    .badge-inactive {
        background-color: rgba(220, 38, 38, 0.1);
        color: #dc2626;
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .btn-action {
        padding: 10px 12px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        min-width: 44px;
        height: 44px;
    }

    .btn-edit {
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
    }

    .btn-edit:hover {
        background-color: var(--accent);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .btn-delete {
        background-color: rgba(220, 38, 38, 0.1);
        color: #dc2626;
    }

    .btn-delete:hover {
        background-color: #dc2626;
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
        border-left: 4px solid var(--accent);
    }

    .alert-danger {
        background-color: rgba(220, 38, 38, 0.1);
        color: #dc2626;
        border-left: 4px solid #dc2626;
    }

    .form-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
    }

    .no-data {
        text-align: center;
        color: var(--text-muted);
        padding: 40px !important;
    }

    .table-container {
        max-height: 600px;
        overflow-y: auto;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        padding: 20px;
    }

    .table-container::-webkit-scrollbar {
        width: 8px;
    }

    .table-container::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .table-container::-webkit-scrollbar-thumb {
        background: rgba(31, 179, 122, 0.4);
        border-radius: 10px;
    }

    .table-container::-webkit-scrollbar-thumb:hover {
        background: rgba(31, 179, 122, 0.7);
    }

    .user-card {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }

    .user-item {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
    }

    .user-item:hover {
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.15);
        transform: translateY(-2px);
        border-color: var(--accent);
    }

    .user-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 2px solid #f0f0f0;
    }

    .user-id {
        font-size: 0.85rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    .user-name {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--primary);
        margin: 10px 0 5px 0;
    }

    .user-username {
        font-size: 0.9rem;
        color: var(--text-muted);
        margin-bottom: 15px;
    }

    .user-info {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-bottom: 15px;
    }

    .user-info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.9rem;
        color: var(--text-dark);
    }

    .user-info-label {
        font-weight: 600;
        color: var(--primary);
        min-width: 70px;
    }

    .user-badges {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #f0f0f0;
    }

    .user-actions-card {
        display: flex;
        gap: 8px;
        justify-content: flex-end;
    }

    .btn-action-card {
        flex: 1;
        padding: 10px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 0.85rem;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        font-weight: 600;
    }

    .btn-edit-card {
        background-color: rgba(31, 179, 122, 0.1);
        color: var(--accent);
    }

    .btn-edit-card:hover {
        background-color: var(--accent);
        color: white;
    }

    .btn-delete-card {
        background-color: rgba(220, 38, 38, 0.1);
        color: #dc2626;
    }

    .btn-delete-card:hover {
        background-color: #dc2626;
        color: white;
    }

    .view-toggle {
        display: flex;
        gap: 10px;
        margin-bottom: 20px;
    }

    .view-toggle button {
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

    .view-toggle button:hover {
        border-color: var(--accent);
        color: var(--accent);
    }

    .view-toggle button.active {
        background: var(--accent);
        color: white;
        border-color: var(--accent);
        box-shadow: 0 4px 12px rgba(31, 179, 122, 0.3);
    }

    .table-view {
        display: none;
    }

    .table-view.active {
        display: block;
    }

    .card-view {
        display: none;
    }

    .card-view.active {
        display: block;
    }
</style>

<div class="container-fluid py-4">
    <!-- HEADER PRINCIPAL -->
    <div class="mb-5 p-4" style="background: linear-gradient(135deg, rgba(31, 179, 122, 0.08) 0%, rgba(10, 58, 102, 0.08) 100%); border-radius: 1px; border-left: 5px solid var(--accent);">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h2 style="color: var(--primary); font-weight: 700; margin: 0;"><i class="ri-team-line me-2" style="color: var(--accent);"></i>Gestión de Usuarios</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin: 8px 0 0 0;"><i class="ri-user-add-line me-2" style="color: var(--accent);"></i>Administra los usuarios del sistema</p>
            </div>
        </div>
    </div>

    <!-- Mensajes de alerta -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="ri-check-circle-line"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="ri-error-warning-line"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="ri-error-warning-line"></i>
            <div>
                <strong>Errores en el formulario:</strong>
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- FORMULARIO -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card-modern">
                <div class="card-header-modern">
                    <h5 id="form-title"><i class="ri-user-add-line me-2"></i>Agregar Nuevo Usuario</h5>
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.usuarios.store') }}" id="userForm">
                        @csrf
                        <input type="hidden" name="_method" id="form-method" value="POST">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Nombres</label>
                                <input type="text" name="nombres" id="form-nombres" required />
                            </div>
                            <div class="form-group">
                                <label>Apellidos</label>
                                <input type="text" name="apellidos" id="form-apellidos" required />
                            </div>
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" id="form-email" />
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>Usuario</label>
                                <input type="text" name="usuario" id="form-usuario" required />
                            </div>
                            <div class="form-group">
                                <label>Contraseña</label>
                                <input type="password" name="password" id="form-password" required />
                                <small style="color: var(--text-muted);">Dejar vacío para no cambiar (solo al editar)</small>
                            </div>
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="text" name="telefono" id="form-telefono" />
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label>Rol</label>
                                <select name="rol" id="form-rol" required>
                                    <option value="1">Administrador</option>
                                    <option value="2" selected>Técnico</option>
                                    <option value="3">Observador</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Estado</label>
                                <select name="activo" id="form-estado" required>
                                    <option value="1" selected>Activo</option>
                                    <option value="0">Inactivo</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="button" class="btn-secondary" onclick="resetForm()">
                                <i class="ri-close-line"></i>Cancelar
                            </button>
                            <button type="submit" class="btn-success">
                                <i class="ri-save-line"></i>Guardar Usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLA DE USUARIOS -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card-modern">
                <div class="card-header-modern d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="ri-team-fill me-2"></i>Registros de Usuarios</h5>
                    <small style="color: var(--text-muted);">Total: {{ count($usuarios ?? []) }}</small>
                </div>
                <div class="card-body p-4">
                    <!-- Vista Toggle -->
                    <div class="view-toggle">
                        <button class="active" id="btnTableView" onclick="switchView('table')">
                            <i class="ri-table-line"></i> Vista Tabla
                        </button>
                        <button id="btnCardView" onclick="switchView('card')">
                            <i class="ri-layout-grid-line"></i> Vista Tarjetas
                        </button>
                    </div>

                    @if($usuarios && count($usuarios) > 0)
                        <!-- TABLA VIEW -->
                        <div class="table-view active">
                            <div class="table-container">
                                <table class="table table-modern">
                                    <thead>
                                        <tr>
                                            <th style="width: 12%;">ID</th>
                                            <th style="width: 20%;">Usuario</th>
                                            <th style="width: 28%;">Nombre Completo</th>
                                            <th style="width: 18%;">Rol</th>
                                            <th style="width: 12%;">Estado</th>
                                            <th style="width: 10%;">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($usuarios as $user)
                                            <tr>
                                                <td>
                                                    <span class="user-id-table">#{{ $user->id_usuario }}</span>
                                                </td>
                                                <td>
                                                    <div class="user-username-table">{{ $user->usuario }}</div>
                                                </td>
                                                <td>
                                                    <div class="user-name-table">{{ $user->nombres }} {{ $user->apellidos }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge-custom
                                                        @if($user->id_rol == 1) badge-admin
                                                        @elseif($user->id_rol == 2) badge-tecnico
                                                        @else badge-observador
                                                        @endif">
                                                        @if($user->id_rol == 1)
                                                            <i class="ri-shield-admin-line me-1"></i>Administrador
                                                        @elseif($user->id_rol == 2)
                                                            <i class="ri-tools-line me-1"></i>Técnico
                                                        @else
                                                            <i class="ri-eye-line me-1"></i>Observador
                                                        @endif
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge-custom
                                                        @if($user->activo == 1) badge-active
                                                        @else
                                                            badge-inactive
                                                        @endif">
                                                        @if($user->activo == 1)
                                                            <i class="ri-check-circle-line me-1"></i>Activo
                                                        @else
                                                            <i class="ri-close-circle-line me-1"></i>Inactivo
                                                        @endif
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="action-buttons">
                                                        <button type="button"
                                                                class="btn-action btn-edit"
                                                                data-user="{{ json_encode($user) }}"
                                                                onclick="editUserClick(this)"
                                                                title="Editar">
                                                            <i class="ri-edit-line"></i>
                                                        </button>

                                                        <button type="button"
                                                                class="btn-action btn-delete"
                                                                onclick="deleteUser({{ $user->id_usuario }}, '{{ $user->usuario }}'); return false;"
                                                                title="Eliminar">
                                                            <i class="ri-delete-bin-line"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- CARD VIEW -->
                        <div class="card-view">
                            <div class="user-card">
                                @foreach($usuarios as $user)
                                    <div class="user-item">
                                        <div class="user-header">
                                            <div>
                                                <div class="user-id">ID: #{{ $user->id_usuario }}</div>
                                                <div class="user-name">{{ $user->nombres }} {{ $user->apellidos }}</div>
                                                <div class="user-username">@{{ $user->usuario }}</div>
                                            </div>
                                        </div>

                                        <div class="user-info">
                                            @if($user->email)
                                                <div class="user-info-item">
                                                    <i class="ri-mail-line" style="color: var(--accent);"></i>
                                                    <span>{{ $user->email }}</span>
                                                </div>
                                            @endif
                                            @if($user->telefono)
                                                <div class="user-info-item">
                                                    <i class="ri-phone-line" style="color: var(--accent);"></i>
                                                    <span>{{ $user->telefono }}</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="user-badges">
                                            <span class="badge-custom
                                                @if($user->id_rol == 1) badge-admin
                                                @elseif($user->id_rol == 2) badge-tecnico
                                                @else badge-observador
                                                @endif">
                                                @if($user->id_rol == 1)
                                                    <i class="ri-shield-admin-line me-1"></i>Administrador
                                                @elseif($user->id_rol == 2)
                                                    <i class="ri-tools-line me-1"></i>Técnico
                                                @else
                                                    <i class="ri-eye-line me-1"></i>Observador
                                                @endif
                                            </span>
                                            <span class="badge-custom
                                                @if($user->activo == 1) badge-active
                                                @else badge-inactive
                                                @endif">
                                                @if($user->activo == 1)
                                                    <i class="ri-check-circle-line me-1"></i>Activo
                                                @else
                                                    <i class="ri-close-circle-line me-1"></i>Inactivo
                                                @endif
                                            </span>
                                        </div>

                                        <div class="user-actions-card">
                                            <button type="button"
                                                    class="btn-action-card btn-edit-card"
                                                    data-user="{{ json_encode($user) }}"
                                                    onclick="editUserClick(this)"
                                                    title="Editar">
                                                <i class="ri-edit-line"></i>Editar
                                            </button>

                                            <button type="button"
                                                    class="btn-action-card btn-delete-card"
                                                    onclick="deleteUser({{ $user->id_usuario }}, '{{ $user->usuario }}'); return false;"
                                                    title="Eliminar">
                                                <i class="ri-delete-bin-line"></i>Eliminar
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="ri-team-line" style="font-size: 3rem; color: #ddd;"></i>
                            <p class="text-muted mt-3">No hay usuarios registrados aún.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function switchView(view) {
    const tableView = document.querySelector('.table-view');
    const cardView = document.querySelector('.card-view');
    const btnTableView = document.getElementById('btnTableView');
    const btnCardView = document.getElementById('btnCardView');

    if (view === 'table') {
        tableView.classList.add('active');
        cardView.classList.remove('active');
        btnTableView.classList.add('active');
        btnCardView.classList.remove('active');
        localStorage.setItem('usuariosView', 'table');
    } else {
        tableView.classList.remove('active');
        cardView.classList.add('active');
        btnTableView.classList.remove('active');
        btnCardView.classList.add('active');
        localStorage.setItem('usuariosView', 'card');
    }
}

function editUserClick(button) {
    const userJson = button.getAttribute('data-user');
    const user = JSON.parse(userJson);
    editUser(user);
}

function editUser(user) {
    console.log('Editando usuario:', user);
    
    document.getElementById('form-title').innerHTML = '<i class="ri-edit-line me-2"></i>Editar Usuario';

    document.getElementById('form-usuario').value = user.usuario;
    document.getElementById('form-nombres').value = user.nombres;
    document.getElementById('form-apellidos').value = user.apellidos;
    document.getElementById('form-email').value = user.email || '';
    document.getElementById('form-telefono').value = user.telefono || '';
    document.getElementById('form-rol').value = user.id_rol;
    document.getElementById('form-estado').value = user.activo;

    document.getElementById('form-password').required = false;
    document.getElementById('form-password').value = '';
    document.getElementById('form-password').placeholder = 'Dejar vacío para no cambiar';

    const form = document.getElementById('userForm');
    form.action = '/admin/usuarios/' + user.id_usuario;
    document.getElementById('form-method').value = 'PUT';
    form.dataset.editId = user.id_usuario;

    console.log('Formulario actualizado, acción:', form.action, 'ID:', user.id_usuario);
    form.scrollIntoView({ behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('form-title').innerHTML = '<i class="ri-user-add-line me-2"></i>Agregar Nuevo Usuario';

    const form = document.getElementById('userForm');
    form.reset();
    form.action = '{{ route('admin.usuarios.store') }}';
    document.getElementById('form-method').value = 'POST';

    document.getElementById('form-password').required = true;
    document.getElementById('form-password').placeholder = '';
    document.getElementById('form-rol').value = '2';
    document.getElementById('form-estado').value = '1';
}

function deleteUser(id, usuario) {
    console.log('Eliminando usuario ID:', id, 'Usuario:', usuario);
    
    if (confirm('¿Está seguro de eliminar el usuario "' + usuario + '"? Esta acción no se puede deshacer.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/admin/usuarios/' + id;
        
        const methodInput = document.createElement('input');
        methodInput.type = 'hidden';
        methodInput.name = '_method';
        methodInput.value = 'DELETE';
        form.appendChild(methodInput);
        
        const csrfInput = document.createElement('input');
        csrfInput.type = 'hidden';
        csrfInput.name = '_token';
        csrfInput.value = '{{ csrf_token() }}';
        form.appendChild(csrfInput);
        
        console.log('Enviando formulario de eliminación a:', form.action);
        document.body.appendChild(form);
        form.submit();
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // Restaurar vista guardada
    const savedView = localStorage.getItem('usuariosView') || 'table';
    switchView(savedView);

    const userForm = document.getElementById('userForm');
    
    userForm.addEventListener('submit', function(e) {
        const editId = this.dataset.editId;
        
        if (editId) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.set('_method', 'PUT');
            
            const csrfToken = formData.get('_token');
            
            console.log('Editando ID:', editId);
            console.log('URL:', this.action);
            console.log('Método:', formData.get('_method'));
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: formData
            })
            .then(response => {
                console.log('Respuesta status:', response.status);
                
                if (response.redirected) {
                    console.log('Redirigiendo a:', response.url);
                    window.location.href = response.url;
                    return;
                }
                
                if (response.ok) {
                    console.log('Éxito, redirigiendo');
                    window.location.href = '/admin/usuarios';
                } else if (response.status === 422) {
                    return response.json().then(data => {
                        const errors = Object.values(data.errors).flat().join('\n');
                        console.log('Errores:', errors);
                        alert('Errores de validación:\n' + errors);
                    });
                } else if (response.status >= 300 && response.status < 400) {
                    console.log('Redireccionamiento, redirigiendo a /admin/usuarios');
                    window.location.href = '/admin/usuarios';
                } else {
                    console.log('Error:', response.status, response.statusText);
                    alert('Error en la actualización: ' + response.status + ' ' + response.statusText);
                }
            })
            .catch(error => {
                console.error('Error capturado:', error);
                alert('Error: ' + error.message);
            });
        }
    });
});
</script>

@endsection

