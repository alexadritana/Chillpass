// api-simulada.js - Simulación de API con tus registros específicos
class APISimulada {
    constructor() {
        this.baseUrl = 'http://localhost:3000/api'; // URL base simulada
        this.usuarios = [
            {
                id: 1,
                nombre: 'Andres',
                correo: 'ajushina@espe.edu.ec',
                password: '$2y$10$HoiHbsiJ1mJ0vUITKf7X.nRNsY4Z8zg3yRK8bYb1U...',
                rol: 'admin',
                fechaRegistro: '2024-01-15'
            },
            {
                id: 4,
                nombre: 'Alan',
                correo: 'lana@espe.edu.ec',
                password: '$2y$10$.6Lc1s4mJyxT8c0YAuVPxeam1sW6xuF/DEVr.d7HnU3...',
                rol: 'usuario',
                fechaRegistro: '2024-01-17'
            },
            {
                id: 5,
                nombre: 'Alexandra Tana',
                correo: 'aatana@espe.edu.ec',
                password: 'cocsis',
                rol: 'usuario',
                fechaRegistro: '2024-01-18'
            }
        ];
        this.nextId = 6;
    }

    // Simular delay de red
    async delay(ms = 500) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }

    // GET /api/users - Obtener todos los usuarios
    async obtenerUsuarios() {
        await this.delay();
        return {
            status: 200,
            data: this.usuarios.map(user => ({
                id: user.id,
                nombre: user.nombre,
                correo: user.correo,
                rol: user.rol,
                fechaRegistro: user.fechaRegistro
            }))
        };
    }

    // GET /api/users/:id - Obtener usuario por ID
    async obtenerUsuario(id) {
        await this.delay();
        const usuario = this.usuarios.find(u => u.id === parseInt(id));
        if (!usuario) {
            return { status: 404, error: 'Usuario no encontrado' };
        }
        return {
            status: 200,
            data: {
                id: usuario.id,
                nombre: usuario.nombre,
                correo: usuario.correo,
                rol: usuario.rol,
                fechaRegistro: usuario.fechaRegistro
            }
        };
    }

    // POST /api/users - Crear nuevo usuario
    async crearUsuario(datosUsuario) {
        await this.delay();
        
        // Validar que el correo no exista
        const correoExiste = this.usuarios.some(u => u.correo === datosUsuario.correo);
        if (correoExiste) {
            return { status: 400, error: 'El correo ya está en uso' };
        }

        const nuevoUsuario = {
            id: this.nextId++,
            nombre: datosUsuario.nombre,
            correo: datosUsuario.correo,
            password: datosUsuario.password, // En producción debería hashearse
            rol: datosUsuario.rol || 'usuario',
            fechaRegistro: new Date().toISOString().split('T')[0]
        };

        this.usuarios.push(nuevoUsuario);
        
        return {
            status: 201,
            data: {
                id: nuevoUsuario.id,
                nombre: nuevoUsuario.nombre,
                correo: nuevoUsuario.correo,
                rol: nuevoUsuario.rol,
                fechaRegistro: nuevoUsuario.fechaRegistro
            }
        };
    }

    // PUT /api/users/:id - Actualizar usuario
    async actualizarUsuario(id, datosUsuario) {
        await this.delay();
        
        const index = this.usuarios.findIndex(u => u.id === parseInt(id));
        if (index === -1) {
            return { status: 404, error: 'Usuario no encontrado' };
        }

        // Validar que el correo no exista en otros usuarios
        const correoExiste = this.usuarios.some(u => 
            u.correo === datosUsuario.correo && u.id !== parseInt(id)
        );
        if (correoExiste) {
            return { status: 400, error: 'El correo ya está en uso' };
        }

        // Actualizar usuario
        this.usuarios[index] = {
            ...this.usuarios[index],
            nombre: datosUsuario.nombre,
            correo: datosUsuario.correo,
            rol: datosUsuario.rol
        };

        return {
            status: 200,
            data: {
                id: this.usuarios[index].id,
                nombre: this.usuarios[index].nombre,
                correo: this.usuarios[index].correo,
                rol: this.usuarios[index].rol,
                fechaRegistro: this.usuarios[index].fechaRegistro
            }
        };
    }

    // DELETE /api/users/:id - Eliminar usuario
    async eliminarUsuario(id) {
        await this.delay();
        
        const index = this.usuarios.findIndex(u => u.id === parseInt(id));
        if (index === -1) {
            return { status: 404, error: 'Usuario no encontrado' };
        }

        this.usuarios.splice(index, 1);
        return { status: 200, message: 'Usuario eliminado correctamente' };
    }

    // Método para obtener estadísticas
    async obtenerEstadisticas() {
        await this.delay();
        const total = this.usuarios.length;
        const admins = this.usuarios.filter(u => u.rol === 'admin').length;
        const usuarios = this.usuarios.filter(u => u.rol === 'usuario').length;
        const hoy = new Date().toISOString().split('T')[0];
        const registrosHoy = this.usuarios.filter(u => u.fechaRegistro === hoy).length;

        return {
            status: 200,
            data: {
                total,
                admins,
                usuarios,
                registrosHoy
            }
        };
    }
}

// Crear instancia global de la API
const apiSimulada = new APISimulada();

// Funciones auxiliares para simular fetch
async function fetchAPI(endpoint, options = {}) {
    const url = endpoint.replace('http://localhost:3000/api', '');
    const method = options.method || 'GET';
    
    try {
        switch (method) {
            case 'GET':
                if (url === '/users') {
                    return await apiSimulada.obtenerUsuarios();
                } else if (url.match(/\/users\/\d+/)) {
                    const id = url.split('/')[2];
                    return await apiSimulada.obtenerUsuario(id);
                } else if (url === '/users/stats') {
                    return await apiSimulada.obtenerEstadisticas();
                }
                break;
                
            case 'POST':
                if (url === '/users') {
                    return await apiSimulada.crearUsuario(options.body);
                }
                break;
                
            case 'PUT':
                if (url.match(/\/users\/\d+/)) {
                    const id = url.split('/')[2];
                    return await apiSimulada.actualizarUsuario(id, options.body);
                }
                break;
                
            case 'DELETE':
                if (url.match(/\/users\/\d+/)) {
                    const id = url.split('/')[2];
                    return await apiSimulada.eliminarUsuario(id);
                }
                break;
        }
        
        return { status: 404, error: 'Endpoint no encontrado' };
    } catch (error) {
        return { status: 500, error: error.message };
    }
}