import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        // Models/controllers build Tailwind class strings too (e.g. Sponsor::TIER_LOGO_HEIGHT
        // 'md:h-24'/'md:h-20', tier grid + badge colours) — scan them so JIT emits those utilities.
        './app/**/*.php',
    ],

    theme: {
        extend: {
            // Professional Typography - Gen Z Focused
            fontFamily: {
                sans: ['Roboto', 'system-ui', ...defaultTheme.fontFamily.sans],
                display: ['Roboto', ...defaultTheme.fontFamily.sans],
                body: ['Roboto', ...defaultTheme.fontFamily.sans],
            },

            // Luxury Color Palette - Vibrant & Modern
            colors: {
                // Primary Brand Colors
                'brand': {
                    50: '#f0f5ff',
                    100: '#e0eaff',
                    200: '#c2d6ff',
                    300: '#94b5ff',
                    400: '#5e8eff',
                    500: '#2369e6', // User requested bright blue
                    600: '#1b4fd0',
                    700: '#163ea3',
                    800: '#203a72', // User requested dark blue
                    900: '#1a2f5a',
                    950: '#101c36',
                },
                'accent': {
                    50: '#fef3c7',
                    100: '#fde68a',
                    200: '#fcd34d',
                    300: '#fbbf24',
                    400: '#f59e0b',
                    500: '#d97706', // Gold Accent
                    600: '#b45309',
                    700: '#92400e',
                    800: '#78350f',
                    900: '#451a03',
                },
                'luxury': {
                    purple: '#8b5cf6',
                    pink: '#ec4899',
                    blue: '#3b82f6',
                    teal: '#14b8a6',
                    emerald: '#10b981',
                },
            },

            // Modern Gradients
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'gradient-conic': 'conic-gradient(from 180deg at 50% 50%, var(--tw-gradient-stops))',
                'gradient-luxury': 'linear-gradient(135deg, #2369e6 0%, #203a72 100%)',
                'gradient-royal': 'linear-gradient(135deg, #1a2f5a 0%, #2369e6 50%, #203a72 100%)',
                'gradient-sunset': 'linear-gradient(135deg, #f093fb 0%, #f5576c 100%)',
                'gradient-ocean': 'linear-gradient(135deg, #4facfe 0%, #00f2fe 100%)',
                'gradient-forest': 'linear-gradient(135deg, #43e97b 0%, #38f9d7 100%)',
                'gradient-dark': 'linear-gradient(135deg, #101c36 0%, #203a72 100%)',
            },

            // Z-Index Scale for consistent stacking
            zIndex: {
                'dropdown': '50',
                'sticky': '100',
                'modal': '200',
                'toast': '300',
                'skip-nav': '400',
                'tooltip': '500',
            },

            // Custom Animations
            animation: {
                'fade-in': 'fadeIn 0.5s ease-in-out',
                'fade-up': 'fadeUp 0.6s ease-out',
                'fade-out': 'fadeOut 0.3s ease-out forwards',
                'slide-in': 'slideIn 0.4s ease-out',
                'scale-in': 'scaleIn 0.3s ease-out',
                'bounce-slow': 'bounce 3s infinite',
                'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'shimmer': 'shimmer 2s linear infinite',
            },

            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                fadeUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                fadeOut: {
                    '0%': { opacity: '1', transform: 'translateY(0)' },
                    '100%': { opacity: '0', transform: 'translateY(-10px)' },
                },
                slideIn: {
                    '0%': { transform: 'translateX(-100%)' },
                    '100%': { transform: 'translateX(0)' },
                },
                scaleIn: {
                    '0%': { transform: 'scale(0.9)', opacity: '0' },
                    '100%': { transform: 'scale(1)', opacity: '1' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-1000px 0' },
                    '100%': { backgroundPosition: '1000px 0' },
                },
            },

            // Extended Spacing
            spacing: {
                '18': '4.5rem',
                '88': '22rem',
                '100': '25rem',
                '112': '28rem',
                '128': '32rem',
            },

            // Border Radius
            borderRadius: {
                '4xl': '2rem',
                '5xl': '2.5rem',
            },

            // Box Shadow - Luxury Effects
            boxShadow: {
                'luxury': '0 10px 40px rgba(99, 102, 241, 0.2)',
                'luxury-lg': '0 20px 60px rgba(99, 102, 241, 0.3)',
                'glow': '0 0 20px rgba(99, 102, 241, 0.5)',
                'glow-lg': '0 0 40px rgba(99, 102, 241, 0.6)',
                'inner-luxury': 'inset 0 2px 4px 0 rgba(99, 102, 241, 0.1)',
            },

            // Backdrop Blur for Glassmorphism
            backdropBlur: {
                xs: '2px',
            },

            // Typography for better hierarchy
            fontSize: {
                '2xs': ['0.625rem', { lineHeight: '0.75rem' }],
            },
        },
    },

    plugins: [
        forms,
        // Custom Plugin for Glassmorphism and Focus Utilities
        function ({ addUtilities }) {
            const newUtilities = {
                '.glass': {
                    background: 'rgba(255, 255, 255, 0.1)',
                    '-webkit-backdrop-filter': 'blur(10px)',
                    backdropFilter: 'blur(10px)',
                    border: '1px solid rgba(255, 255, 255, 0.2)',
                },
                '.glass-dark': {
                    background: 'rgba(0, 0, 0, 0.2)',
                    '-webkit-backdrop-filter': 'blur(10px)',
                    backdropFilter: 'blur(10px)',
                    border: '1px solid rgba(255, 255, 255, 0.1)',
                },
                // Focus ring utility for accessibility
                '.focus-ring': {
                    outline: 'none',
                    'outline-offset': '2px',
                },
                '.focus-ring-brand': {
                    'focus:outline': 'none',
                    'focus:ring': '2px',
                    'focus:ring-color': '#2369e6',
                    'focus:ring-offset': '2px',
                },
            }
            addUtilities(newUtilities)
        },
    ],
};