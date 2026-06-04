import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                navy: {
                    50:  '#eef2ff',
                    100: '#e0e7ff',
                    200: '#c7d2fe',
                    300: '#a5b4fc',
                    400: '#818cf8',
                    500: '#6366f1',
                    600: '#1e3a5f',
                    700: '#162d4a',
                    800: '#0f2035',
                    900: '#0a1628',
                    950: '#060e1a',
                    DEFAULT: '#1e3a5f',
                },
                brand: {
                    yellow: '#f5c518',
                    'yellow-hover': '#e3b000',
                    navy: '#1e3a5f',
                    'navy-dark': '#0f2035',
                    'navy-light': '#2a4f7c',
                    gray: '#f0f2f5',
                    'gray-mid': '#9ca3af',
                },
            },
            animation: {
                'fade-in': 'fadeIn 0.3s ease-in-out',
                'slide-up': 'slideUp 0.3s ease-out',
                'pulse-slow': 'pulse 3s cubic-bezier(0.4, 0, 0.6, 1) infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
            },
            boxShadow: {
                'card': '0 4px 20px rgba(0,0,0,0.08)',
                'card-hover': '0 8px 30px rgba(0,0,0,0.15)',
                'navy': '0 4px 15px rgba(30,58,95,0.3)',
            },
        },
    },

    plugins: [forms],
};
