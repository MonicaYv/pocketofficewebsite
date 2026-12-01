import './bootstrap';

// 1. Load jQuery first and immediately bind it globally
import $ from 'jquery';
window.jQuery = $;
window.$ = $;

// Keep the base bundle lean; route-specific pages load their own UI libraries.
document.addEventListener('DOMContentLoaded', () => {
    // Activate non-blocking async stylesheets (Font Awesome & Google Fonts)
    document.querySelectorAll('link[data-async-css]').forEach((link) => {
        link.media = 'all';
    });

    // Intentionally lightweight. Page-specific behaviors live in route bundles.
});