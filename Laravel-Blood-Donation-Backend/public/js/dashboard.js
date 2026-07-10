// Mobile sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

// Close sidebar on window resize
window.addEventListener('resize', function() {
    if (window.innerWidth > 991) {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }
});

// Toggle submenu
function toggleSubmenu(event, element) {
    event.preventDefault();
    const menuItem = element.parentElement;
    const submenu = menuItem.querySelector('.submenu');

    if (submenu) {
        // Close all other submenus
        const allSubmenus = document.querySelectorAll('.submenu.open');
        allSubmenus.forEach(sm => {
            if (sm !== submenu) {
                sm.classList.remove('open');
                sm.parentElement.classList.remove('active');
            }
        });

        // Toggle current submenu
        submenu.classList.toggle('open');
        menuItem.classList.toggle('active');
    }
}

