$(document).ready(function() {
    // Efecto fadeIn al cargar
    $('#mainContent').hide().fadeIn(1000);

    // Generar horario inicial
    generateScheduleGrid();
    
    // Cargar clases guardadas al inicio
    loadClasses();

    // Manejo de selección de colores
    $('.color-option').on('click', function() {
        const color = $(this).data('color');
        $('#class-color').val(color);
        $('.color-option').removeClass('active');
        $(this).addClass('active');
    });

    // Manejo del formulario
    $('#class-form').on('submit', function(e) {
        e.preventDefault();
        const className = $('#class-name').val();
        const professor = $('#class-professor').val();
        const room = $('#class-room').val();
        const day = $('#class-day').val();
        const startTime = $('#class-start-time').val();
        const endTime = $('#class-end-time').val();
        const color = $('#class-color').val();

        if (className && professor && room && day && startTime && endTime) {
            const classData = {
                id: Date.now(),
                name: className,
                professor: professor,
                room: room,
                day: day,
                startTime: startTime,
                endTime: endTime,
                color: color
            };

            // Guardar en localStorage
            let classes = JSON.parse(localStorage.getItem('classes') || '[]');
            classes.push(classData);
            localStorage.setItem('classes', JSON.stringify(classes));

            // Limpiar formulario
            $('#class-form')[0].reset();
            $('#class-color').val('#007bff');
            $('.color-option').removeClass('active');

            // Recargar lista y horario
            loadClasses();

            // Mostrar mensaje de éxito
            Swal.fire({
                icon: 'success',
                title: 'Clase agregada',
                text: 'La clase se ha guardado y aparece en el horario',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });

    // Eliminar clase
    $(document).on('click', '.delete-class-btn', function() {
        const classId = $(this).data('id');
        deleteClass(classId);
    });

    // Editar clase
    $(document).on('click', '.edit-class-btn', function() {
        const classId = $(this).data('id');
        editClass(classId);
    });

    function generateScheduleGrid() {
        const days = ['', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'];
        const hours = ['07:00', '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00'];
        
        let gridHTML = '';
        
        // Generar headers
        days.forEach(day => {
            gridHTML += `<div class="schedule-header">${day}</div>`;
        });
        
        // Generar celdas
        hours.forEach(hour => {
            gridHTML += `<div class="schedule-time">${hour}</div>`;
            for (let i = 1; i < days.length; i++) {
                gridHTML += `<div class="schedule-cell" data-day="${days[i]}" data-hour="${hour}"></div>`;
            }
        });
        
        $('#schedule-grid').html(gridHTML);
    }

    function updateScheduleGrid() {
        // Limpiar clases existentes
        $('.schedule-class').remove();
        
        const classes = JSON.parse(localStorage.getItem('classes') || '[]');
        
        classes.forEach(classData => {
            const startHour = parseInt(classData.startTime.split(':')[0]);
            const startMinute = parseInt(classData.startTime.split(':')[1]);
            const endHour = parseInt(classData.endTime.split(':')[0]);
            const endMinute = parseInt(classData.endTime.split(':')[1]);
            
            // Calcular duración en horas decimales
            const duration = (endHour + endMinute/60) - (startHour + startMinute/60);
            
            // Buscar la celda correspondiente
            const cell = $(`.schedule-cell[data-day="${classData.day}"][data-hour="${startHour.toString().padStart(2, '0')}:00"]`);
            
            if (cell.length) {
                // Calcular posición vertical basada en minutos
                const topOffset = (startMinute / 60) * 100;
                const heightPercentage = duration * 100;
                        
                const classElement = $(`
                    <div class="schedule-class animate__animated animate__fadeIn" 
                         style="background-color: ${classData.color}; 
                                height: ${duration * 100}%; 
                                top: ${topOffset}%;
                                z-index: 10;">
                        <div class="schedule-class-name">${classData.name}</div>
                        <div class="schedule-class-info">
                            <i class="fas fa-user"></i> ${classData.professor}
                        </div>
                        <div class="schedule-class-info">
                            <i class="fas fa-door-open"></i> ${classData.room}
                        </div>
                        <div class="schedule-class-info">
                            <i class="fas fa-clock"></i> ${classData.startTime} - ${classData.endTime}
                        </div>
                    </div>
                `);
                        
                cell.append(classElement);
            }
        });
    }

    function loadClasses() {
        const classes = JSON.parse(localStorage.getItem('classes') || '[]');
        
        if (classes.length === 0) {
            $('#class-list').html(`
                <div class="empty-state">
                    <i class="fas fa-calendar-times"></i>
                    <p>No tienes clases registradas</p>
                </div>
            `);
            return;
        }

        const classHTML = classes.map(classData => `
            <div class="class-item animate__animated animate__fadeIn" style="border-left-color: ${classData.color};">
                <div class="class-content">
                    <div class="class-name">
                        <div class="class-color-indicator" style="background-color: ${classData.color}; display: inline-block; vertical-align: middle;"></div>
                        ${classData.name}
                    </div>
                    <div class="class-details">
                        <i class="fas fa-user"></i> ${classData.professor} | 
                        <i class="fas fa-door-open"></i> ${classData.room} | 
                        <i class="fas fa-calendar-day"></i> ${classData.day} | 
                        <span class="class-time">${classData.startTime} - ${classData.endTime}</span>
                    </div>
                </div>
                <div class="class-actions">
                    <button class="btn btn-warning btn-sm edit-class-btn" data-id="${classData.id}" title="Editar">
                        <i class="fas fa-edit"></i>
                    </button>
                    <button class="btn btn-danger btn-sm delete-class-btn" data-id="${classData.id}" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `).join('');

        $('#class-list').html(classHTML);
        updateScheduleGrid();
    }

    function editClass(id) {
        let classes = JSON.parse(localStorage.getItem('classes') || '[]');
        const classData = classes.find(c => c.id === id);
        
        if (!classData) return;

        Swal.fire({
            title: 'Editar Clase',
            html: `
                <div style="text-align: left;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Materia:</label>
                    <input type="text" id="edit-name" class="swal2-input" value="${classData.name}" style="margin-bottom: 15px;">
                    
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Profesor:</label>
                    <input type="text" id="edit-professor" class="swal2-input" value="${classData.professor}" style="margin-bottom: 15px;">
                    
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Aula:</label>
                    <input type="text" id="edit-room" class="swal2-input" value="${classData.room}" style="margin-bottom: 15px;">
                    
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Día:</label>
                    <select id="edit-day" class="swal2-input" style="margin-bottom: 15px;">
                        <option value="Lunes" ${classData.day === 'Lunes' ? 'selected' : ''}>Lunes</option>
                        <option value="Martes" ${classData.day === 'Martes' ? 'selected' : ''}>Martes</option>
                        <option value="Miércoles" ${classData.day === 'Miércoles' ? 'selected' : ''}>Miércoles</option>
                        <option value="Jueves" ${classData.day === 'Jueves' ? 'selected' : ''}>Jueves</option>
                        <option value="Viernes" ${classData.day === 'Viernes' ? 'selected' : ''}>Viernes</option>
                        <option value="Sábado" ${classData.day === 'Sábado' ? 'selected' : ''}>Sábado</option>
                    </select>
                    
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Hora de Inicio:</label>
                    <input type="time" id="edit-start-time" class="swal2-input" value="${classData.startTime}" style="margin-bottom: 15px;">
                    
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Hora de Fin:</label>
                    <input type="time" id="edit-end-time" class="swal2-input" value="${classData.endTime}" style="margin-bottom: 15px;">
                    
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Color:</label>
                    <input type="color" id="edit-color" class="swal2-input" value="${classData.color}" style="margin-bottom: 15px;">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Guardar cambios',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#007bff',
            preConfirm: () => {
                return {
                    name: document.getElementById('edit-name').value,
                    professor: document.getElementById('edit-professor').value,
                    room: document.getElementById('edit-room').value,
                    day: document.getElementById('edit-day').value,
                    startTime: document.getElementById('edit-start-time').value,
                    endTime: document.getElementById('edit-end-time').value,
                    color: document.getElementById('edit-color').value
                };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                classes = classes.map(c => {
                    if (c.id === id) {
                        return { ...c, ...result.value };
                    }
                    return c;
                });
                
                localStorage.setItem('classes', JSON.stringify(classes));
                loadClasses();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Clase actualizada',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    }

    function deleteClass(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás recuperar esta clase",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                let classes = JSON.parse(localStorage.getItem('classes') || '[]');
                classes = classes.filter(c => c.id !== id);
                localStorage.setItem('classes', JSON.stringify(classes));
                loadClasses();

                Swal.fire({
                    icon: 'success',
                    title: 'Clase eliminada',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
});