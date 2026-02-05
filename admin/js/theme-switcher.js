/**
 * Autopublix Theme Switcher
 * Handles Light/Dark/System theme modes with localStorage persistence
 */
(function ($) {
    'use strict';

    const THEME_KEY = 'ap-theme-preference';

    // Get current theme
    function getCurrentTheme() {
        return localStorage.getItem(THEME_KEY) || 'system';
    }

    // Get system preference
    function getSystemTheme() {
        return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    }

    // Apply theme to HTML element
    function applyTheme(theme) {
        const html = document.documentElement;
        const actualTheme = theme === 'system' ? getSystemTheme() : theme;

        if (actualTheme === 'dark') {
            html.classList.add('dark');
        } else {
            html.classList.remove('dark');
        }
    }

    // Update checkmarks in dropdown
    function updateThemeCheckmarks(selectedTheme) {
        $('.ap-theme-option').each(function () {
            const theme = $(this).data('theme');
            const checkmark = $(this).find('.ap-theme-check');

            if (theme === selectedTheme) {
                checkmark.show();
            } else {
                checkmark.hide();
            }
        });
    }

    // Initialize theme on page load
    function initTheme() {
        const savedTheme = getCurrentTheme();
        applyTheme(savedTheme);
        updateThemeCheckmarks(savedTheme);
    }

    // Set theme
    function setTheme(theme) {
        localStorage.setItem(THEME_KEY, theme);
        applyTheme(theme);
        updateThemeCheckmarks(theme);
    }

    // Profile dropdown toggle
    function initDropdown() {
        const trigger = $('#ap-profile-trigger');
        const dropdown = $('#ap-profile-dropdown');

        // Toggle dropdown
        trigger.on('click', function (e) {
            e.stopPropagation();
            dropdown.toggle();
        });

        // Close on click outside
        $(document).on('click', function (e) {
            if (!$(e.target).closest('.ap-profile-dropdown-container').length) {
                dropdown.hide();
            }
        });

        // Prevent dropdown close when clicking inside
        dropdown.on('click', function (e) {
            e.stopPropagation();
        });
    }

    // Theme option click handlers
    function initThemeOptions() {
        $('.ap-theme-option').on('click', function () {
            const theme = $(this).data('theme');
            setTheme(theme);
        });
    }

    // Listen for system theme changes
    function watchSystemTheme() {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function () {
            const currentTheme = getCurrentTheme();
            if (currentTheme === 'system') {
                applyTheme('system');
            }
        });
    }

    // Initialize everything when DOM is ready
    $(document).ready(function () {
        initTheme();
        initDropdown();
        initThemeOptions();
        watchSystemTheme();
    });

})(jQuery);
