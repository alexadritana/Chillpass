// js/main.js
function loadComponent(componentPath, targetElement) {
    return fetch(componentPath)
        .then(response => {
            if (!response.ok) {
                throw new Error(`Error loading component: ${response.status}`);
            }
            return response.text();
        })
        .then(html => {
            const container = document.querySelector(targetElement);
            if (container) {
                container.innerHTML = html;
            }
        })
        .catch(error => {
            console.error('Error cargando componente:', error);
        });
}

// Marcar enlace activo en sidebar
function markActiveNavLink(currentPage) {
    // Remover clase active de todos los enlaces
    document.querySelectorAll('.nav-link').forEach(link => {
        link.classList.remove('active');
    });
    
    // Agregar clase active al enlace actual
    const activeLink = document.querySelector(`[data-page="${currentPage}"]`);
    if (activeLink) {
        activeLink.classList.add('active');
    }
}

// Cargar componentes al iniciar la página
document.addEventListener('DOMContentLoaded', function() {
    // Cargar sidebar
    loadComponent('../includes/sidebar.html', '#sidebar-container')
        .then(() => {
            // Inicializar funcionalidades después de cargar sidebar
            initializePage();
        });
});

function initializePage() {
    // Configurar título de página
    const pageTitle = document.body.getAttribute('data-page-title') || 'Dashboard';
    const titleElement = document.getElementById('pageTitle');
    if (titleElement) {
        titleElement.textContent = pageTitle;
    }
    
    // Marcar enlace activo en sidebar
    const currentPage = document.body.getAttribute('data-current-page') || 'dashboard';
    markActiveNavLink(currentPage);
    
    // Configurar eventos del sidebar
    setupSidebarEvents();
}

function setupSidebarEvents() {
    // Toggle sidebar
    const toggleBtn = document.getElementById('toggleSidebar');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', toggleSidebar);
    }

    // Overlay click para cerrar sidebar en móvil
    const overlay = document.getElementById('sidebarOverlay');
    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    // Navigation links
    document.querySelectorAll('.nav-link').forEach(link => {
        link.addEventListener('click', function(e) {
            // Cerrar sidebar en móvil después de hacer click
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });
}

function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (sidebar && overlay) {
        sidebar.classList.toggle('show');
        overlay.classList.toggle('active');
    }
}

function closeSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    
    if (sidebar && overlay) {
        sidebar.classList.remove('show');
        overlay.classList.remove('active');
    }
}