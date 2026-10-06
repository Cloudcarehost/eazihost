import './bootstrap';
import Alpine from 'alpinejs';
import { initializeContentEditor } from './content-editor';

document.addEventListener('DOMContentLoaded', function() {
    try {
        initializeContentEditor();
    } catch (error) {
        const status = document.querySelector('[data-content-editor-status]');
        if (status) {
            status.textContent = `Editor failed to initialize: ${error.message}`;
            status.classList.add('text-red-600');
        }
        console.error(error);
    }
});
window.Alpine = Alpine;
Alpine.start();
