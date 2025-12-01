// Navigation enhancement - Handle clicks immediately without waiting for Alpine
document.addEventListener('DOMContentLoaded', () => {
    // Handle sidebar toggle for mobile
    const sidebarToggleButton = document.querySelector('[data-sidebar-toggle]');
    if (sidebarToggleButton) {
        sidebarToggleButton.addEventListener('click', (e) => {
            e.stopPropagation();
            const sidebar = document.querySelector('[data-sidebar]');
            if (sidebar) {
                const isOpen = sidebar.getAttribute('data-open') === 'true';
                sidebar.setAttribute('data-open', !isOpen);
            }
        });
    }

    // Handle sidebar overlay close
    const sidebarOverlay = document.querySelector('[data-sidebar-overlay]');
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', () => {
            const sidebar = document.querySelector('[data-sidebar]');
            if (sidebar) {
                sidebar.setAttribute('data-open', 'false');
            }
        });
    }

    // Ensure all links navigate properly without delay
    const navLinks = document.querySelectorAll('.sidebar-link, nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            // Only prevent default if there's a specific reason
            if (!link.hasAttribute('onclick') && !link.href.startsWith('#')) {
                // Let the natural navigation happen
                return true;
            }
        });
    });

    // Close mobile sidebar when a link is clicked
    const sidebarLinks = document.querySelectorAll('[data-sidebar] a');
    sidebarLinks.forEach(link => {
        link.addEventListener('click', () => {
            const sidebar = document.querySelector('[data-sidebar]');
            if (sidebar && window.innerWidth < 1024) {
                sidebar.setAttribute('data-open', 'false');
            }
        });
    });
});

// Handle fast navigation (prevent double clicks)
let navigationInProgress = false;
document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href]');
    if (link && link.href && !link.href.startsWith('#') && !link.target) {
        if (navigationInProgress) {
            e.preventDefault();
            e.stopPropagation();
            return;
        }
        navigationInProgress = true;
        setTimeout(() => {
            navigationInProgress = false;
        }, 500);
    }
});
