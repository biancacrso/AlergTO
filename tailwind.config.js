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
                sans: [
                    'Inter Variable',
                    'Inter',
                    ...defaultTheme.fontFamily.sans,
                ],
            },

            colors: {
                primary: {
                    50: '#EFF6FF',
                    100: '#DBEAFE',
                    200: '#BFDBFE',
                    300: '#93C5FD',
                    400: '#60A5FA',
                    500: '#3B82F6',
                    600: '#2563EB',
                    700: '#1D4ED8',
                    800: '#1E40AF',
                    900: '#1E3A8A',
                    950: '#172554',
                    DEFAULT: '#2563EB',
                },

                success: '#10B981',
                danger: '#EF4444',
                warning: '#F59E0B',

                surface: '#F8FAFC',
                heading: '#1E293B',
                muted: '#64748B',
                border: '#E2E8F0',
            },

            boxShadow: {
                card: '0 2px 8px rgba(15, 23, 42, 0.04)',
            },

            borderRadius: {
                card: '0.75rem',
            },
        },
    },

    plugins: [forms],
};