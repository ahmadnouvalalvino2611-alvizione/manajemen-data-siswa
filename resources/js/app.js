import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const themeToggle = document.querySelector('[data-theme-toggle]');

if (themeToggle) {
    const icon = themeToggle.querySelector('i');
    const label = themeToggle.querySelector('.theme-label');

    const updateThemeButton = () => {
        const isDark = document.documentElement.dataset.theme === 'dark';
        icon.className = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-stars-fill';
        label.textContent = isDark ? 'Terang' : 'Gelap';
        themeToggle.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
        themeToggle.title = isDark ? 'Mode terang' : 'Mode gelap';
    };

    updateThemeButton();
    themeToggle.addEventListener('click', () => {
        const isDark = document.documentElement.dataset.theme === 'dark';
        document.documentElement.dataset.theme = isDark ? 'light' : 'dark';
        localStorage.setItem('theme', isDark ? 'light' : 'dark');
        updateThemeButton();
        document.dispatchEvent(new CustomEvent('themechange'));
    });
}
