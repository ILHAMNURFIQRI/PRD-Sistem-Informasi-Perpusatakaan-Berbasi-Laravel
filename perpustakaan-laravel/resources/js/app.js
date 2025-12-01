import './bootstrap';
import './navigation';

import Alpine from 'alpinejs';

// Ensure Alpine is only initialized once
window.Alpine = Alpine;

// Initialize Alpine when DOM is ready
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        if (!window.alpineInitialized) {
            Alpine.start();
            window.alpineInitialized = true;
        }
    });
} else {
    if (!window.alpineInitialized) {
        Alpine.start();
        window.alpineInitialized = true;
    }
}
