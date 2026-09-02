import './bootstrap';
import Alpine from 'alpinejs';
import { initializeBlogEditor } from './blog-editor';

document.addEventListener('DOMContentLoaded', function() {
    try {
        initializeBlogEditor();
    } catch (error) {
        const status = document.querySelector('[data-blog-editor-status]');
        if (status) {
            status.textContent = `Editor failed to initialize: ${error.message}`;
            status.classList.add('text-red-600');
        }
        console.error(error);
    }
});
window.Alpine = Alpine;
Alpine.start();
