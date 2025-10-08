// admin.js - Sistema de gestión de usuarios con API simulada
class AdminManager {
    constructor() {
        this.apiUrl = 'http://localhost:3000/api'; // URL de la API simulada
        this.usuarios = [];
        this.usuariosFiltrados = [];
        this.init();
    }

    async init() {
        await this.cargarUsuarios();
        this.setupEventListeners();
        this.renderizarTabla();
        this.mostrarEstadisticas();
    }

    setupEventListeners() {
        // Búsqueda en tiempo real
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                this.buscarUsuarios(e.target.value);
            });
        }

        // Configurar formulario
        const formUsuario = document.getElementById('formUsuario');
        if (formUsuario) {
            formUsuario.addEventListener('submit', (e) => {
                e.preventDefault();
                this.guardarUsuario();
            });
        }
    }

    async cargarUsuarios() {
        try {
            this.mostrarCargando(true);

            // Usar la API simulada
            const response = await fetchAPI(`${this.apiUrl}/users`);

            if (response.status === 200) {
                this.usuarios = response.data.map(user => ({
                    id: user.id,
                    nombre: user.nombre,
                    correo: user.correo,
                    rol: user.rol,
                    fechaRegistro: new Date(user.fechaRegistro).toLocaleDateString('es-ES')
                }));

                this.usuariosFiltrados = [...this.usuarios];
                this.mostrarCargando(false);
            } else {
                throw new Error('Error al cargar usuarios');
            }

        } catch (error) {
            console.error('Error cargando usuarios:', error);
            this.mostrarError('Error al cargar usuarios desde la API');
            this.mostrarCargando(false);
        }
    }

    buscarUsuarios(termino) {
        if (!termino.trim()) {
            this.usuariosFiltrados = [...this.usuarios];
        } else {
            this.usuariosFiltrados = this.usuarios.filter(usuario =>
                usuario.nombre.toLowerCase().includes(termino.toLowerCase()) ||
                usuario.correo.toLowerCase().includes(termino.toLowerCase())
            );
        }
        this.renderizarTabla();
    }

    renderizarTabla() {
        const tbody = document.getElementById('tablaUsuarios');
        if (!tbody) return;

        if (this.usuariosFiltrados.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        <i class="fas fa-users" style="font-size: 2rem; margin-bottom: 1rem; color: var(--gray-400);"></i><br>
                        No se encontraron usuarios
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = this.usuariosFiltrados.map(usuario => `
            <tr>
                <td>${usuario.id}</td>
                <td>${usuario.nombre}</td>
                <td>${usuario.correo}</td>
                <td>
                    <span class="badge ${usuario.rol === 'admin' ? 'bg-danger' : 'bg-primary'}">
                        ${usuario.rol === 'admin' ? 'Administrador' : 'Usuario'}
                    </span>
                </td>
                <td>${usuario.fechaRegistro}</td>
                <td>
                    <div class="btn-actions">
                        <button class="btn btn-sm btn-edit" onclick="adminManager.editarUsuario(${usuario.id})" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-delete" onclick="adminManager.eliminarUsuario(${usuario.id})" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    mostrarEstadisticas() {
        const totalUsuarios = this.usuarios.length;
        const totalAdmins = this.usuarios.filter(u => u.rol === 'admin').length;

        const pageContent = document.getElementById('pageContent');
        const existingStats = document.querySelector('.stats-cards');

        if (existingStats) {
            existingStats.remove();
        }

        const statsHtml = `
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">${totalUsuarios}</div>
                    <div class="stat-label">Total Usuarios</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="stat-number">${totalAdmins}</div>
                    <div class="stat-label">Administradores</div>
                </div>
            </div>
        `;

        const adminControls = document.querySelector('.admin-controls');
        if (adminControls) {
            adminControls.insertAdjacentHTML('afterend', statsHtml);
        }
    }

    abrirModalCrear() {
        const modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
        document.getElementById('modalTitle').textContent = 'Crear Usuario';
        document.getElementById('usuarioId').value = '';
        document.getElementById('formUsuario').reset();
        document.getElementById('passwordContainer').style.display = 'block';
        document.getElementById('password').required = true;
        modal.show();
    }

    async editarUsuario(id) {
        try {
            const response = await fetchAPI(`${this.apiUrl}/users/${id}`);

            if (response.status === 200) {
                const usuario = response.data;
                const modal = new bootstrap.Modal(document.getElementById('modalUsuario'));
                document.getElementById('modalTitle').textContent = 'Editar Usuario';
                document.getElementById('usuarioId').value = usuario.id;
                document.getElementById('nombre').value = usuario.nombre;
                document.getElementById('correo').value = usuario.correo;
                document.getElementById('rol').value = usuario.rol;
                document.getElementById('passwordContainer').style.display = 'none';
                document.getElementById('password').required = false;
                modal.show();
            } else {
                this.mostrarError('Error al cargar usuario');
            }
        } catch (error) {
            console.error('Error editando usuario:', error);
            this.mostrarError('Error al cargar usuario');
        }
    }

    async guardarUsuario() {
        const form = document.getElementById('formUsuario');
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const usuarioId = document.getElementById('usuarioId').value;
        const nombre = document.getElementById('nombre').value;
        const correo = document.getElementById('correo').value;
        const password = document.getElementById('password').value;
        const rol = document.getElementById('rol').value;

        try {
            let response;

            if (usuarioId) {
                response = await fetchAPI(`${this.apiUrl}/users/${usuarioId}`, {
                    method: 'PUT',
                    body: { nombre, correo, rol }
                });
            } else {
                response = await fetchAPI(`${this.apiUrl}/users`, {
                    method: 'POST',
                    body: { nombre, correo, password, rol }
                });
            }

            if (response.status === 200 || response.status === 201) {
                const modal = bootstrap.Modal.getInstance(document.getElementById('modalUsuario'));
                modal.hide();

                await this.cargarUsuarios();
                this.renderizarTabla();
                this.mostrarEstadisticas();

                this.mostrarExito(usuarioId ? 'Usuario actualizado exitosamente' : 'Usuario creado exitosamente');
            } else {
                this.mostrarError(response.error || 'Error al guardar usuario');
            }

        } catch (error) {
            console.error('Error guardando usuario:', error);
            this.mostrarError('Error al guardar usuario');
        }
    }

    async eliminarUsuario(id) {
        const usuario = this.usuarios.find(u => u.id === id);
        if (!usuario) return;

        const result = await Swal.fire({
            title: '¿Estás seguro?',
            text: `¿Deseas eliminar al usuario "${usuario.nombre}"?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar',
            showClass: {
                popup: 'animate__animated animate__zoomIn'
            },
            hideClass: {
                popup: 'animate__animated animate__zoomOut'
            }
        });

        if (result.isConfirmed) {
            try {
                const response = await fetchAPI(`${this.apiUrl}/users/${id}`, {
                    method: 'DELETE'
                });

                if (response.status === 200) {
                    await this.cargarUsuarios();
                    this.renderizarTabla();
                    this.mostrarEstadisticas();
                    this.mostrarExito('Usuario eliminado exitosamente');
                } else {
                    this.mostrarError(response.error || 'Error al eliminar usuario');
                }

            } catch (error) {
                console.error('Error eliminando usuario:', error);
                this.mostrarError('Error al eliminar usuario');
            }
        }
    }

    mostrarCargando(mostrar) {
        const loading = document.getElementById('loading');
        if (loading) {
            loading.style.display = mostrar ? 'block' : 'none';
        }
    }

    mostrarExito(mensaje) {
        Swal.fire({
            icon: 'success',
            title: '¡Éxito!',
            text: mensaje,
            timer: 3000,
            showConfirmButton: false,
            showClass: {
                popup: 'animate__animated animate__fadeInDown'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOutUp'
            }
        });
    }

    mostrarError(mensaje) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: mensaje,
            showClass: {
                popup: 'animate__animated animate__shakeX'
            },
            hideClass: {
                popup: 'animate__animated animate__fadeOut'
            }
        });
    }
}

// Funciones globales para uso en HTML
let adminManager;

document.addEventListener('DOMContentLoaded', function () {
    const pageTitle = document.getElementById('pageTitle');
    if (pageTitle) {
        pageTitle.textContent = 'Administrador';
    }

    const adminLink = document.querySelector('[data-page="administrador"]');
    if (adminLink) {
        document.querySelectorAll('.nav-link').forEach(link => {
            link.classList.remove('active');
        });
        adminLink.classList.add('active');
    }

    adminManager = new AdminManager();
});

function abrirModalCrear() {
    if (adminManager) {
        adminManager.abrirModalCrear();
    }
}

function guardarUsuario() {
    if (adminManager) {
        adminManager.guardarUsuario();
    }
}

function logout() {
    Swal.fire({
        title: '¿Cerrar sesión?',
        text: '¿Estás seguro de que deseas cerrar sesión?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar',
        showClass: {
            popup: 'animate__animated animate__fadeIn'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOut'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            localStorage.removeItem('usuario_actual');
            window.location.href = '../login.php';
        }
    });
}
