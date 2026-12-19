/**
 * Dark Mode Toggle Utility for IESL WA
 * Handles toggling, system preference detection, and localStorage persistence
 */

(function() {
    'use strict';

    const DARK_MODE_KEY = 'iesl-theme';
    const DARK_MODE_CLASS = 'dark';

    // Get the stored theme preference or default to system preference
    function getThemePreference() {
        const stored = localStorage.getItem(DARK_MODE_KEY);
        if (stored) {
            return stored;
        }
        // Check system preference
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            return 'dark';
        }
        return 'light';
    }

    // Apply the theme to the document
    function applyTheme(theme) {
        const html = document.documentElement;
        const toggleButtons = document.querySelectorAll('[data-dark-mode-toggle]');

        if (theme === 'dark') {
            html.classList.add(DARK_MODE_CLASS);
        } else {
            html.classList.remove(DARK_MODE_CLASS);
        }

        // Update toggle button states with smooth animation
        toggleButtons.forEach(button => {
            const sunIcon = button.querySelector('.dark-mode-icon-sun');
            const moonIcon = button.querySelector('.dark-mode-icon-moon');
            const label = button.querySelector('.dark-mode-label');

            if (theme === 'dark') {
                button.setAttribute('aria-pressed', 'true');
                button.setAttribute('aria-label', 'Switch to light mode');

                // Smooth icon transition - moon fades out, sun fades in
                if (moonIcon && sunIcon) {
                    moonIcon.classList.add('opacity-0', 'scale-75');
                    moonIcon.classList.remove('opacity-100', 'scale-100');
                    sunIcon.classList.remove('opacity-0', 'scale-75', 'hidden');
                    sunIcon.classList.add('opacity-100', 'scale-100');
                }

                if (label) label.textContent = 'Light Mode';
            } else {
                button.setAttribute('aria-pressed', 'false');
                button.setAttribute('aria-label', 'Switch to dark mode');

                // Smooth icon transition - sun fades out, moon fades in
                if (moonIcon && sunIcon) {
                    sunIcon.classList.add('opacity-0', 'scale-75');
                    sunIcon.classList.remove('opacity-100', 'scale-100');
                    moonIcon.classList.remove('opacity-0', 'scale-75', 'hidden');
                    moonIcon.classList.add('opacity-100', 'scale-100');
                }

                if (label) label.textContent = 'Dark Mode';
            }
        });

        // Store the preference
        localStorage.setItem(DARK_MODE_KEY, theme);

        // Dispatch custom event for other components to react
        window.dispatchEvent(new CustomEvent('themechange', { detail: { theme } }));
    }

    // Toggle between light and dark mode
    function toggleDarkMode() {
        const currentTheme = document.documentElement.classList.contains(DARK_MODE_CLASS) ? 'dark' : 'light';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        applyTheme(newTheme);
    }

    // Initialize dark mode on page load
    function initDarkMode() {
        const theme = getThemePreference();
        applyTheme(theme);

        // Listen for system preference changes
        if (window.matchMedia) {
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
                // Only auto-switch if user hasn't set a preference
                if (!localStorage.getItem(DARK_MODE_KEY)) {
                    applyTheme(e.matches ? 'dark' : 'light');
                }
            });
        }

        // Set up toggle button click handlers
        document.querySelectorAll('[data-dark-mode-toggle]').forEach(button => {
            button.addEventListener('click', toggleDarkMode);
        });
    }

    // Expose functions globally
    window.darkMode = {
        init: initDarkMode,
        toggle: toggleDarkMode,
        apply: applyTheme,
        getTheme: () => document.documentElement.classList.contains(DARK_MODE_CLASS) ? 'dark' : 'light'
    };

    // Initialize on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDarkMode);
    } else {
        initDarkMode();
    }
})();