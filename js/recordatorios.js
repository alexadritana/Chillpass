$(document).ready(function() {
    // Efecto fadeIn al cargar
    $('#mainContent').hide().fadeIn(1000);

    // Cargar recordatorios guardados
    loadReminders();

    // Manejo del formulario
    $('#reminder-form').on('submit', function(e) {
        e.preventDefault();
        const reminderText = $('#reminder-text').val();
        const reminderDate = $('#reminder-date').val();
        const reminderTime = $('#reminder-time').val();

        if (reminderText && reminderDate) {
            const reminder = {
                id: Date.now(),
                text: reminderText,
                date: reminderDate,
                time: reminderTime || '',
                completed: false
            };

            // Guardar en localStorage (simulado)
            let reminders = JSON.parse(localStorage.getItem('reminders') || '[]');
            reminders.push(reminder);
            localStorage.setItem('reminders', JSON.stringify(reminders));

            // Limpiar formulario
            $('#reminder-text').val('');
            $('#reminder-date').val('');
            $('#reminder-time').val('');

            // Recargar lista
            loadReminders();

            // Mostrar mensaje de éxito
            Swal.fire({
                icon: 'success',
                title: 'Recordatorio agregado',
                text: 'El recordatorio se ha guardado correctamente',
                timer: 2000,
                showConfirmButton: false
            });
        }
    });

    // Editar recordatorio
    $(document).on('click', '.edit-btn', function() {
        const reminderId = $(this).data('id');
        editReminder(reminderId);
    });

    // Marcar recordatorio como completado
    $(document).on('click', '.complete-btn', function() {
        const reminderId = $(this).data('id');
        completeReminder(reminderId);
    });

    // Eliminar recordatorio
    $(document).on('click', '.delete-btn', function() {
        const reminderId = $(this).data('id');
        deleteReminder(reminderId);
    });

    function loadReminders() {
        const reminders = JSON.parse(localStorage.getItem('reminders') || '[]');
        const activeReminders = reminders.filter(r => !r.completed);
        
        if (activeReminders.length === 0) {
            $('#reminder-list').html(`
                <div class="empty-state">
                    <i class="fas fa-bell-slash"></i>
                    <p>No tienes recordatorios pendientes</p>
                </div>
            `);
            return;
        }

        const reminderHTML = activeReminders.map(reminder => {
            const dateTime = reminder.time ? 
                `${reminder.date} ${reminder.time}` : 
                reminder.date;
            
            return `
                <div class="reminder-item animate__animated animate__fadeIn">
                    <div class="reminder-content">
                        <div class="reminder-text">${reminder.text}</div>
                        <div class="reminder-date">
                            <i class="fas fa-calendar"></i> ${dateTime}
                        </div>
                    </div>
                    <div class="reminder-actions">
                        <button class="btn btn-warning btn-sm edit-btn" data-id="${reminder.id}" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-success btn-sm complete-btn" data-id="${reminder.id}" title="Completar">
                            <i class="fas fa-check"></i>
                        </button>
                        <button class="btn btn-danger btn-sm delete-btn" data-id="${reminder.id}" title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            `;
        }).join('');

        $('#reminder-list').html(reminderHTML);
    }

    function editReminder(id) {
        let reminders = JSON.parse(localStorage.getItem('reminders') || '[]');
        const reminder = reminders.find(r => r.id === id);
        
        if (!reminder) return;

        // Usar SweetAlert2 para editar
        Swal.fire({
            title: 'Editar Recordatorio',
            html: `
                <div style="text-align: left;">
                    <label for="edit-text" style="display: block; margin-bottom: 5px; font-weight: bold;">Recordatorio:</label>
                    <input type="text" id="edit-text" class="swal2-input" value="${reminder.text}" style="margin-bottom: 15px;">
                    
                    <label for="edit-date" style="display: block; margin-bottom: 5px; font-weight: bold;">Fecha:</label>
                    <input type="date" id="edit-date" class="swal2-input" value="${reminder.date}" style="margin-bottom: 15px;">
                    
                    <label for="edit-time" style="display: block; margin-bottom: 5px; font-weight: bold;">Hora:</label>
                    <input type="time" id="edit-time" class="swal2-input" value="${reminder.time || ''}" style="margin-bottom: 15px;">
                </div>
            `,
            showCancelButton: true,
            confirmButtonText: 'Guardar cambios',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#007bff',
            cancelButtonColor: '#6c757d',
            preConfirm: () => {
                const text = document.getElementById('edit-text').value;
                const date = document.getElementById('edit-date').value;
                const time = document.getElementById('edit-time').value;
                
                if (!text || !date) {
                    Swal.showValidationMessage('Por favor completa los campos obligatorios');
                    return false;
                }
                
                return { text, date, time };
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // Actualizar recordatorio
                reminders = reminders.map(r => {
                    if (r.id === id) {
                        return {
                            ...r,
                            text: result.value.text,
                            date: result.value.date,
                            time: result.value.time
                        };
                    }
                    return r;
                });
                
                localStorage.setItem('reminders', JSON.stringify(reminders));
                loadReminders();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Recordatorio actualizado',
                    text: 'Los cambios se guardaron correctamente',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
        });
    }

    function completeReminder(id) {
        let reminders = JSON.parse(localStorage.getItem('reminders') || '[]');
        reminders = reminders.map(reminder => {
            if (reminder.id === id) {
                reminder.completed = true;
            }
            return reminder;
        });
        localStorage.setItem('reminders', JSON.stringify(reminders));
        loadReminders();

        Swal.fire({
            icon: 'success',
            title: 'Recordatorio completado',
            timer: 1500,
            showConfirmButton: false
        });
    }

    function deleteReminder(id) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: "No podrás recuperar este recordatorio",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Sí, eliminar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                let reminders = JSON.parse(localStorage.getItem('reminders') || '[]');
                reminders = reminders.filter(reminder => reminder.id !== id);
                localStorage.setItem('reminders', JSON.stringify(reminders));
                loadReminders();

                Swal.fire({
                    icon: 'success',
                    title: 'Recordatorio eliminado',
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        });
    }
});