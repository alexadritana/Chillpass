// Variables globales
let sidebarCollapsed = false;
let currentPage = 'dashboard';

// Inicialización
document.addEventListener('DOMContentLoaded', function() {
    initializeDashboard();
    setupEventListeners();
});

function initializeDashboard() {
    // Aquí podrías cargar datos del usuario desde PHP/API
    document.getElementById('userName').textContent = 'Juan Pérez';
}

function setupEventListeners() {
    // Toggle sidebar
    document.getElementById('toggleSidebar').addEventListener('click', toggleSidebar);

    // Overlay click para cerrar sidebar en móvil
    document.getElementById('sidebarOverlay').addEventListener('click', closeSidebar);

    // Navigation links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const page = this.dataset.page;
            navigateTo(page);
            // Cerrar sidebar en móvil después de navegar
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.toggle('show');
    overlay.classList.toggle('active');
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    sidebar.classList.remove('show');
    overlay.classList.remove('active');
}


// Función para cargar el contenido específico (ya no es necesaria si cada página tiene su propio HTML)
// function loadPageContent(page) {
//     // Esta función ya no es necesaria ya que cada página tiene su propio HTML
// }

function logout() {
    Swal.fire({
        title: '¿Cerrar sesión?',
        text: 'Estás a punto de salir de tu cuenta',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Sí, cerrar sesión',
        cancelButtonText: 'Cancelar',
        backdrop: true,
        allowOutsideClick: false,
        allowEscapeKey: true,
        showClass: {
            popup: 'animate__animated animate__fadeInDown'
        },
        hideClass: {
            popup: 'animate__animated animate__fadeOutUp'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = '../login.php';
        }
    });
}
