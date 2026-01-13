@extends('layouts.app')

@section('content')
<div class="admin-container">
    <div class="form-header">
        <h2 class="form-title">
            <i class="bi bi-people-fill me-2"></i>
            Gestión de Usuarios
        </h2>
    </div>

    <!-- Mensajes -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-circle me-2"></i>Errores en el formulario:
            <ul class="mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- JavaScript para funciones del formulario -->
    <script>
    function editUserClick(button) {
        const userJson = button.getAttribute('data-user');
        const user = JSON.parse(userJson);
        editUser(user);
    }

    function editUser(user) {
        console.log('Editando usuario:', user);
        
        // Cambiar título
        document.getElementById('form-title').textContent = 'Editar Usuario';

        // Llenar los campos del formulario
        document.getElementById('form-usuario').value = user.usuario;
        document.getElementById('form-nombres').value = user.nombres;
        document.getElementById('form-apellidos').value = user.apellidos;
        document.getElementById('form-email').value = user.email || '';
        document.getElementById('form-telefono').value = user.telefono || '';
        document.getElementById('form-rol').value = user.id_rol;
        document.getElementById('form-estado').value = user.activo;

        // Hacer que la contraseña no sea requerida al editar
        document.getElementById('form-password').required = false;
        document.getElementById('form-password').value = '';
        document.getElementById('form-password').placeholder = 'Dejar vacío para no cambiar';

        // Cambiar la acción del formulario a PUT
        const form = document.getElementById('userForm');
        form.action = '/admin/usuarios/' + user.id_usuario;
        document.getElementById('form-method').value = 'PUT';
        form.dataset.editId = user.id_usuario;  // Guardar el ID para edición

        console.log('Formulario actualizado, acción:', form.action, 'ID:', user.id_usuario);
        form.scrollIntoView({ behavior: 'smooth' });
    }

    function resetForm() {
        document.getElementById('form-title').textContent = 'Agregar Nuevo Usuario';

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

    // Event listener para interceptar el submit del formulario
    document.addEventListener('DOMContentLoaded', function() {
        const userForm = document.getElementById('userForm');
        
        userForm.addEventListener('submit', function(e) {
            const editId = this.dataset.editId;
            
            // Si estamos editando, usar FETCH con POST + _method
            if (editId) {
                e.preventDefault();
                
                const formData = new FormData(this);
                // Asegurar que _method esté en el FormData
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
            // Si es crear, dejar que se envíe normalmente
        });
    });
    </script>

    <!-- Formulario para agregar/editar usuario -->
    <div class="form-card-new">
        <h3 class="section-title" id="form-title">Agregar Nuevo Usuario</h3>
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
                <div class="form-group">
                    <label>Celular</label>
                    <input type="text" name="telefono" id="form-telefono" />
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
                    <small class="form-text">Dejar vacío para no cambiar (solo al editar)</small>
                </div>
                <div class="form-group">
                    <label>Rol</label>
                    <select name="rol" id="form-rol" required>
                        <option value="1">Administrador</option>
                        <option value="2" selected>Tecnico</option>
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
                <button type="button" class="btn btn-secondary" onclick="resetForm()">
                    <i class="bi bi-x-circle me-2"></i>Cancelar
                </button>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-2"></i>Guardar Usuario
                </button>
            </div>
        </form>
    </div>

    <!-- Tabla de usuarios -->
    <div class="table-card">
        <h2 class="section-heading">Registros de Usuarios</h2>
        <div class="table-responsive">
            <table class="reports-table">
                <thead>
                    <tr>
                         <th>ID</th>
                        <th>Usuario</th>
                        <th>Nombre Completo</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($usuarios as $user)
                    <tr>
                        <td>{{ $user->id_usuario }}</td>
                        <td>{{ $user->usuario }}</td>

                        {{-- Nombre completo --}}
                        <td>{{ $user->nombres }} {{ $user->apellidos }}</td>

                        {{-- Rol --}}
                        <td>
                            <span class="status-badge
                                @if($user->id_rol == 1) badge-completed
                                @elseif($user->id_rol == 2) badge-pending
                                @else badge-cancelled
                                @endif">
                                
                                @if($user->id_rol == 1)
                                    Administrador
                                @elseif($user->id_rol == 2)
                                    Técnico
                                @else
                                    Observador
                                @endif
                            </span>
                        </td>

                        {{-- Estado --}}
                        <td>
                            @if($user->activo == 1)
                                <span class="badge bg-success">Activo</span>
                            @else
                                <span class="badge bg-danger">Inactivo</span>
                            @endif
                        </td>

                        {{-- Acciones --}}
                        <td>
                            <div class="action-buttons">
                                <button type="button"
                                        class="btn-action btn-edit"
                                        data-user="{{ json_encode($user) }}"
                                        onclick="editUserClick(this)">
                                    <i class="bi bi-pencil"></i>
                                </button>

                                <button type="button"
                                        class="btn-action btn-delete"
                                        onclick="deleteUser({{ $user->id_usuario }}, '{{ $user->usuario }}'); return false;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="no-data">No hay usuarios registrados</td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>
    </div>

    <!-- Botón de salir -->
    <div class="logout-section">
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
            @csrf
            <button type="submit" class="btn-logout-admin">
                <i class="bi bi-box-arrow-right me-2"></i>Salir del Sistema
            </button>
        </form>
    </div>
</div>

@endsection

