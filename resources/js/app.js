import './bootstrap';

const THEME_STORAGE_KEY = 'theme';

const getPreferredTheme = () => {
    const stored = localStorage.getItem(THEME_STORAGE_KEY);
    if (stored === 'light' || stored === 'dark') {
        return stored;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
};

const applyTheme = (theme) => {
    const root = document.documentElement;
    root.classList.toggle('dark', theme === 'dark');
    root.dataset.theme = theme;
};

const updateToggleButtons = (theme) => {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        const isDark = theme === 'dark';
        button.setAttribute('aria-pressed', isDark ? 'true' : 'false');
        button.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');

        const sun = button.querySelector('[data-theme-icon="sun"]');
        const moon = button.querySelector('[data-theme-icon="moon"]');
        const label = button.querySelector('[data-theme-label]');

        if (sun && moon) {
            sun.classList.toggle('hidden', !isDark);
            moon.classList.toggle('hidden', isDark);
        }

        if (label) {
            label.textContent = isDark ? 'Light' : 'Dark';
        }
    });
};

const setTheme = (theme) => {
    applyTheme(theme);
    localStorage.setItem(THEME_STORAGE_KEY, theme);
    updateToggleButtons(theme);
};

const initTheme = () => {
    const theme = getPreferredTheme();
    applyTheme(theme);
    updateToggleButtons(theme);

    const media = window.matchMedia('(prefers-color-scheme: dark)');
    media.addEventListener('change', (event) => {
        const stored = localStorage.getItem(THEME_STORAGE_KEY);
        if (stored !== 'light' && stored !== 'dark') {
            const nextTheme = event.matches ? 'dark' : 'light';
            applyTheme(nextTheme);
            updateToggleButtons(nextTheme);
        }
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initTheme();

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.contains('dark');
            setTheme(isDark ? 'light' : 'dark');
        });
    });
});
