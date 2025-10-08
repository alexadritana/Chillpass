function navigateTo(page) {
    // Mapeo de páginas a sus archivos HTML
    const pageRoutes = {
        'dashboard': '../views/index.html',
        'horarios': '../views/horario.html',
        'notas': '../views/Notas.html',
        'asistencias': '../views/Asistencias.html',
        'recordatorios': '../views/Recordatorios.html',
        'admin': '../views/admin.html'
    };

    // Verificar si estamos en la página actual para evitar recarga
    if (page === currentPage && window.location.pathname.includes(pageRoutes[page])) {
        return;
    }

    // Redirigir a la página correspondiente
    if (pageRoutes[page]) {
        window.location.href = pageRoutes[page];
    } else {
        // Si la página no está definida, redirigir al dashboard
        window.location.href = pageRoutes['dashboard'];
    }
}