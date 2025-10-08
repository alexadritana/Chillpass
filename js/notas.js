// notas.js - Manejo de la página de notas

// Array vacío para empezar sin datos predefinidos
let notasData = [];

// Variables globales
let filtrosActivos = {
    periodo: '2025-1',
    materia: 'all'
};

let vistaActual = 'tabla';
let notaEditando = null;

// Inicialización
$(document).ready(function() {
    inicializarEventos();
    renderizarTabla();
    actualizarResumen();
    configurarFiltros();
});

// Event listeners
function inicializarEventos() {
    // Botón agregar nota
    $('#addNotaBtn').click(function() {
        abrirModal('agregar');
    });

    // Cerrar modales
    $('.close-modal').click(function() {
        cerrarModal();
    });

    // Cerrar modal haciendo clic fuera
    $('.modal').click(function(e) {
        if (e.target === this) {
            cerrarModal();
        }
    });

    // Formulario de nota
    $('#notaForm').submit(function(e) {
        e.preventDefault();
        guardarNota();
    });

    // Botones de cancelar
    $('#cancelNotaBtn').click(function() {
        cerrarModal();
    });

    // Filtros
    $('#periodoFilter, #materiaFilter').change(function() {
        aplicarFiltros();
    });

    // Cambio de vista
    $('.view-btn').click(function() {
        cambiarVista($(this).data('view'));
    });

    // Eventos de la tabla (delegados)
    $(document).on('click', '.btn-view', function() {
        const id = $(this).closest('tr').data('id');
        verDetalles(id);
    });

    $(document).on('click', '.btn-edit', function() {
        const id = $(this).closest('tr').data('id');
        editarNota(id);
    });

    $(document).on('click', '.btn-delete', function() {
        const id = $(this).closest('tr').data('id');
        eliminarNota(id);
    });

    // Animaciones en hover para las cards de resumen
    $('.summary-card').hover(
        function() {
            $(this).addClass('animate__animated animate__pulse');
        },
        function() {
            $(this).removeClass('animate__animated animate__pulse');
        }
    );
}

// Renderizar tabla
function renderizarTabla() {
    const datos = filtrarDatos();
    const tbody = $('#notasTableBody');
    tbody.empty();

    if (datos.length === 0) {
        tbody.append(`
            <tr id="noDataRow">
                <td colspan="8" class="text-center">
                    <div class="no-data-message">
                        <div class="no-data-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h4>No hay materias registradas</h4>
                        <p>Haz clic en <strong>"Agregar Nota"</strong> para comenzar a registrar tus calificaciones</p>
                    </div>
                </td>
            </tr>
        `);
        return;
    }

    datos.forEach(nota => {
        const promedio = calcularPromedio(nota);
        const clasePromedio = obtenerClaseNota(promedio);
        const iconoMateria = obtenerIconoMateria(nota.materia);

        const row = `
            <tr data-id="${nota.id}" class="fade-in">
                <td>
                    <div class="materia-info">
                        <div class="materia-icon ${nota.materia}">
                            <i class="${iconoMateria}"></i>
                        </div>
                        <div>
                            <strong>${nota.nombre}</strong>
                            <small>${nota.codigo}</small>
                        </div>
                    </div>
                </td>
                <td>${nota.profesor}</td>
                <td><span class="nota-value ${obtenerClaseNota(nota.parcial1)}">${nota.parcial1 || '-'}</span></td>
                <td><span class="nota-value ${obtenerClaseNota(nota.parcial2)}">${nota.parcial2 || '-'}</span></td>
                <td><span class="nota-value ${nota.final ? obtenerClaseNota(nota.final) : 'pendiente'}">${nota.final || '-'}</span></td>
                <td><span class="nota-promedio ${clasePromedio}">${promedio.toFixed(1)}</span></td>
                <td><span class="estado-badge ${nota.estado}">${nota.estado.toUpperCase().replace('-', ' ')}</span></td>
                <td>
                    <button class="btn-action btn-view" title="Ver detalles">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn-action btn-edit" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn-action btn-delete" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </td>
            </tr>
        `;
        tbody.append(row);
    });

    // Aplicar animación a las filas
    setTimeout(() => {
        $('.fade-in').addClass('animate__animated animate__fadeInUp');
    }, 100);
}

// Filtrar datos
function filtrarDatos() {
    return notasData.filter(nota => {
        const cumplePeriodo = filtrosActivos.periodo === 'all' || nota.periodo === filtrosActivos.periodo;
        const cumpleMateria = filtrosActivos.materia === 'all' || nota.materia === filtrosActivos.materia;
        return cumplePeriodo && cumpleMateria;
    });
}

// Aplicar filtros
function aplicarFiltros() {
    filtrosActivos.periodo = $('#periodoFilter').val();
    filtrosActivos.materia = $('#materiaFilter').val();
    renderizarTabla();
    actualizarResumen();
}

// Calcular promedio
function calcularPromedio(nota) {
    const notas = [nota.parcial1, nota.parcial2, nota.final].filter(n => n !== null);
    return notas.length > 0 ? notas.reduce((a, b) => a + b, 0) / notas.length : 0;
}

// Obtener clase CSS según la nota
function obtenerClaseNota(nota) {
    if (!nota) return 'pendiente';
    if (nota >= 9) return 'excelente';
    if (nota >= 8) return 'bueno';
    if (nota >= 7) return 'regular';
    return 'deficiente';
}

// Obtener icono de materia
function obtenerIconoMateria(materia) {
    const iconos = {
        'matematicas': 'fas fa-calculator',
        'fisica': 'fas fa-atom',
        'quimica': 'fas fa-flask',
        'historia': 'fas fa-landmark',
        'literatura': 'fas fa-book',
        'programacion': 'fas fa-code',
        'ingles': 'fas fa-language',
        'biologia': 'fas fa-dna',
        'arte': 'fas fa-palette'
    };
    return iconos[materia.toLowerCase()] || 'fas fa-book';
}

// Actualizar resumen
function actualizarResumen() {
    const datos = filtrarDatos();
    
    if (datos.length === 0) {
        $('.summary-card:nth-child(1) .summary-value').text('0.0');
        $('.summary-card:nth-child(1) .summary-label').text('Sin datos');
        
        $('.summary-card:nth-child(2) .summary-value').text('-');
        $('.summary-card:nth-child(2) .summary-label').text('Sin materias');
        
        $('.summary-card:nth-child(3) .summary-value').text('0');
        $('.summary-card:nth-child(3) .summary-label').text('Sin materias');
        
        $('.summary-card:nth-child(4) .summary-value').text('0/0');
        $('.summary-card:nth-child(4) .summary-label').text('0% completado');
        return;
    }

    // Promedio general
    const promedioGeneral = datos.reduce((sum, nota) => sum + calcularPromedio(nota), 0) / datos.length;
    $('.summary-card:nth-child(1) .summary-value').text(promedioGeneral.toFixed(1));
    $('.summary-card:nth-child(1) .summary-label').text(promedioGeneral >= 8 ? 'Excelente' : promedioGeneral >= 7 ? 'Buen rendimiento' : 'Mejorar');

    // Mejor nota
    const mejorNota = Math.max(...datos.map(nota => calcularPromedio(nota)));
    const materiaMejor = datos.find(nota => calcularPromedio(nota) === mejorNota);
    $('.summary-card:nth-child(2) .summary-value').text(mejorNota.toFixed(1));
    $('.summary-card:nth-child(2) .summary-label').text(materiaMejor.nombre);

    // Materias en riesgo (promedio < 7)
    const materiasRiesgo = datos.filter(nota => calcularPromedio(nota) < 7).length;
    $('.summary-card:nth-child(3) .summary-value').text(materiasRiesgo);
    $('.summary-card:nth-child(3) .summary-label').text(materiasRiesgo === 0 ? 'Todas aprobadas' : materiasRiesgo === 1 ? '1 materia' : `${materiasRiesgo} materias`);

    // Créditos (ejemplo)
    const creditosAprobados = datos.filter(nota => nota.estado === 'aprobado').length * 3;
    const creditosTotales = datos.length * 3;
    $('.summary-card:nth-child(4) .summary-value').text(`${creditosAprobados}/${creditosTotales}`);
    $('.summary-card:nth-child(4) .summary-label').text(creditosTotales > 0 ? `${Math.round((creditosAprobados / creditosTotales) * 100)}% completado` : '0% completado');
}

// Cambiar vista
function cambiarVista(vista) {
    vistaActual = vista;
    
    // Actualizar botones
    $('.view-btn').removeClass('active');
    $(`.view-btn[data-view="${vista}"]`).addClass('active');
    
    // Mostrar/ocultar vistas
    if (vista === 'tabla') {
        $('#tablaView').show().addClass('animate__animated animate__fadeIn');
        $('#graficosView').hide();
    } else {
        $('#tablaView').hide();
        $('#graficosView').show().addClass('animate__animated animate__fadeIn');
    }
}

// Configurar filtros
function configurarFiltros() {
    // Establecer fecha actual como default
    const fechaActual = new Date().toISOString().split('T')[0];
    $('#fechaNota').val(fechaActual);
    
    // Configurar período actual
    $('#periodo').val('2025-1');
}

// Abrir modal
function abrirModal(tipo, id = null) {
    notaEditando = id;
    
    if (tipo === 'agregar') {
        $('#modalTitle').text('Agregar Nueva Nota');
        $('#notaForm')[0].reset();
        configurarFiltros();
    } else if (tipo === 'editar' && id) {
        $('#modalTitle').text('Editar Nota');
        cargarDatosNota(id);
    }
    
    $('#notaModal').addClass('show animate__animated animate__fadeIn');
    $('body').addClass('modal-open');
}

// Cerrar modal
function cerrarModal() {
    $('.modal').removeClass('show animate__animated animate__fadeIn');
    $('body').removeClass('modal-open');
    notaEditando = null;
    
    // Limpiar animaciones después de cerrar
    setTimeout(() => {
        $('.modal').removeClass('animate__animated animate__fadeIn');
    }, 300);
}

// Cargar datos de nota para edición
function cargarDatosNota(id) {
    const nota = notasData.find(n => n.id === id);
    if (!nota) return;
    
    $('#materia').val(nota.nombre);
    $('#profesor').val(nota.profesor);
    $('#periodo').val(nota.periodo);
    
    // Cargar la última nota agregada para edición
    if (nota.notas.length > 0) {
        const ultimaNota = nota.notas[nota.notas.length - 1];
        $('#tipoNota').val(ultimaNota.tipo.toLowerCase().replace(' ', ''));
        $('#valorNota').val(ultimaNota.valor);
        $('#fechaNota').val(ultimaNota.fecha);
    }
}

// Guardar nota
function guardarNota() {
    const formData = {
        materia: $('#materia').val().trim(),
        profesor: $('#profesor').val().trim(),
        tipoNota: $('#tipoNota').val(),
        valorNota: parseFloat($('#valorNota').val()),
        fechaNota: $('#fechaNota').val(),
        periodo: $('#periodo').val(),
        observaciones: $('#observaciones').val().trim()
    };
    
    // Validar formulario
    if (!validarFormulario(formData)) {
        return;
    }
    
    if (notaEditando) {
        actualizarNota(notaEditando, formData);
    } else {
        agregarNuevaNota(formData);
    }
    
    // Agregar materia al filtro
    agregarMateriaAlFiltro(formData.materia);
    
    cerrarModal();
    renderizarTabla();
    actualizarResumen();
    
    // Mostrar mensaje de éxito
    Swal.fire({
        icon: 'success',
        title: '¡Éxito!',
        text: notaEditando ? 'Nota actualizada correctamente' : 'Nota agregada correctamente',
        showConfirmButton: false,
        timer: 1500
    });
}

// Validar formulario
function validarFormulario(data) {
    if (!data.materia || !data.profesor || !data.tipoNota || !data.valorNota || !data.fechaNota) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Por favor complete todos los campos obligatorios'
        });
        return false;
    }
    
    if (data.valorNota < 0 || data.valorNota > 10) {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'La nota debe estar entre 0 y 10'
        });
        return false;
    }
    
    return true;
}

// Agregar nueva nota
function agregarNuevaNota(data) {
    const materiaKey = data.materia.toLowerCase().replace(/\s+/g, '');
    
    // Buscar si ya existe una materia con el mismo nombre y período
    let materiaExistente = notasData.find(n => 
        n.nombre.toLowerCase() === data.materia.toLowerCase() && 
        n.periodo === data.periodo
    );
    
    if (materiaExistente) {
        // Agregar nota a materia existente
        const nuevaNota = {
            tipo: data.tipoNota.charAt(0).toUpperCase() + data.tipoNota.slice(1),
            fecha: data.fechaNota,
            valor: data.valorNota
        };
        
        materiaExistente.notas.push(nuevaNota);
        
        // Actualizar notas según tipo
        if (data.tipoNota === 'parcial1') {
            materiaExistente.parcial1 = data.valorNota;
        } else if (data.tipoNota === 'parcial2') {
            materiaExistente.parcial2 = data.valorNota;
        } else if (data.tipoNota === 'final') {
            materiaExistente.final = data.valorNota;
        }
        
        // Actualizar estado
        materiaExistente.estado = calcularEstado(materiaExistente);
        
    } else {
        // Crear nueva materia
        const nuevaId = notasData.length > 0 ? Math.max(...notasData.map(n => n.id)) + 1 : 1;
        
        const nuevaMateria = {
            id: nuevaId,
            materia: materiaKey,
            nombre: data.materia,
            codigo: generarCodigoMateria(data.materia),
            profesor: data.profesor,
            periodo: data.periodo,
            parcial1: data.tipoNota === 'parcial1' ? data.valorNota : null,
            parcial2: data.tipoNota === 'parcial2' ? data.valorNota : null,
            final: data.tipoNota === 'final' ? data.valorNota : null,
            estado: 'en-curso',
            notas: [{
                tipo: data.tipoNota.charAt(0).toUpperCase() + data.tipoNota.slice(1),
                fecha: data.fechaNota,
                valor: data.valorNota
            }]
        };
        
        nuevaMateria.estado = calcularEstado(nuevaMateria);
        notasData.push(nuevaMateria);
    }
}

// Generar código de materia automáticamente
function generarCodigoMateria(nombreMateria) {
    const palabras = nombreMateria.trim().split(' ');
    let codigo = '';
    
    if (palabras.length === 1) {
        codigo = palabras[0].substring(0, 3).toUpperCase();
    } else {
        codigo = palabras.map(palabra => palabra.charAt(0)).join('').toUpperCase();
    }
    
    // Generar número aleatorio
    const numero = Math.floor(Math.random() * 900) + 100;
    
    return `${codigo}-${numero}`;
}

// Actualizar nota existente
function actualizarNota(id, data) {
    const nota = notasData.find(n => n.id === id);
    if (!nota) return;
    
    // Actualizar datos básicos
    nota.profesor = data.profesor;
    nota.periodo = data.periodo;
    
    // Actualizar nota específica
    if (data.tipoNota === 'parcial1') {
        nota.parcial1 = data.valorNota;
    } else if (data.tipoNota === 'parcial2') {
        nota.parcial2 = data.valorNota;
    } else if (data.tipoNota === 'final') {
        nota.final = data.valorNota;
    }
    
    // Actualizar en el historial
    const tipoNormalized = data.tipoNota.charAt(0).toUpperCase() + data.tipoNota.slice(1);
    const notaHistorial = nota.notas.find(n => n.tipo.toLowerCase().replace(' ', '') === data.tipoNota);
    if (notaHistorial) {
        notaHistorial.valor = data.valorNota;
        notaHistorial.fecha = data.fechaNota;
    } else {
        nota.notas.push({
            tipo: tipoNormalized,
            fecha: data.fechaNota,
            valor: data.valorNota
        });
    }
    
    // Actualizar estado
    nota.estado = calcularEstado(nota);
}

// Calcular estado de la materia
function calcularEstado(nota) {
    const promedio = calcularPromedio(nota);
    
    if (nota.final !== null) {
        return promedio >= 7 ? 'aprobado' : 'reprobado';
    } else {
        return 'en-curso';
    }
}

// Ver detalles de materia
function verDetalles(id) {
    const nota = notasData.find(n => n.id === id);
    if (!nota) return;
    
    // Cargar datos en el modal de detalles
    $('#detalleMateriaName').text(nota.nombre);
    $('#detalleMateriaCode').text(nota.codigo);
    $('#detalleProfesor').text(nota.profesor);
    $('#detallePeriodo').text(nota.periodo);
    
    // Cargar historial de notas
    const historialContainer = $('.notas-history');
    historialContainer.empty();
    
    if (nota.notas.length === 0) {
        historialContainer.append('<p class="text-center" style="color: #6c757d;">No hay notas registradas</p>');
    } else {
        nota.notas.forEach(notaItem => {
            const claseNota = obtenerClaseNota(notaItem.valor);
            const fechaFormateada = new Date(notaItem.fecha).toLocaleDateString('es-ES');
            
            const notaHTML = `
                <div class="nota-item animate__animated animate__fadeInUp">
                    <div class="nota-info">
                        <span class="nota-tipo">${notaItem.tipo}</span>
                        <span class="nota-fecha">${fechaFormateada}</span>
                    </div>
                    <span class="nota-valor ${claseNota}">${notaItem.valor}</span>
                </div>
            `;
            historialContainer.append(notaHTML);
        });
    }
    
    // Mostrar modal
    $('#detalleModal').addClass('show animate__animated animate__fadeIn');
    $('body').addClass('modal-open');
}

// Editar nota
function editarNota(id) {
    abrirModal('editar', id);
}

// Eliminar nota
function eliminarNota(id) {
    Swal.fire({
        title: '¿Estás seguro?',
        text: 'Esta acción no se puede deshacer',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Obtener el nombre de la materia antes de eliminar
            const materiaEliminada = notasData.find(n => n.id === id);
            
            // Eliminar de los datos
            notasData = notasData.filter(n => n.id !== id);
            
            // Eliminar del filtro si no hay más materias con ese nombre
            if (materiaEliminada && !notasData.some(n => n.nombre === materiaEliminada.nombre)) {
                const filtro = document.getElementById('materiaFilter');
                const option = Array.from(filtro.options).find(opt => 
                    opt.value === materiaEliminada.nombre.toLowerCase()
                );
                if (option) {
                    option.remove();
                }
            }
            
            // Actualizar vista
            renderizarTabla();
            actualizarResumen();
            
            Swal.fire({
                icon: 'success',
                title: '¡Eliminado!',
                text: 'La nota ha sido eliminada correctamente',
                showConfirmButton: false,
                timer: 1500
            });
        }
    });
}

// Cerrar modal de detalles
$('#closeDetalleModal').click(function() {
    $('#detalleModal').removeClass('show animate__animated animate__fadeIn');
    $('body').removeClass('modal-open');
});

// Cerrar modal de detalles haciendo clic fuera
$('#detalleModal').click(function(e) {
    if (e.target === this) {
        $('#detalleModal').removeClass('show animate__animated animate__fadeIn');
        $('body').removeClass('modal-open');
    }
});

// Función para agregar materias al filtro cuando se guarden
function agregarMateriaAlFiltro(nombreMateria) {
    const filtro = document.getElementById('materiaFilter');
    const materiaKey = nombreMateria.toLowerCase();
    const existe = Array.from(filtro.options).some(option => option.value === materiaKey);
    
    if (!existe) {
        const option = document.createElement('option');
        option.value = materiaKey;
        option.textContent = nombreMateria;
        filtro.appendChild(option);
    }
}

// Inicializar funciones adicionales
$(document).ready(function() {
    // Aplicar animaciones de carga
    setTimeout(() => {
        $('.summary-card').each(function(index) {
            $(this).delay(index * 100).queue(function() {
                $(this).addClass('animate__animated animate__fadeInUp').dequeue();
            });
        });
    }, 500);
    
    // Configurar efectos de hover mejorados
    $('.summary-card').hover(
        function() {
            $(this).css('transform', 'translateY(-5px)');
        },
        function() {
            $(this).css('transform', 'translateY(0)');
        }
    );
});