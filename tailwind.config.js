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
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
                poppins: ['Poppins', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: 'var(--color-primary)',
                    hover: 'var(--color-primary-hover)',
                    light: 'var(--color-primary-light)',
                    dark: 'var(--color-primary-dark)',
                },
                sky: {
                    50: 'var(--primitive-sky-50)',
                    100: 'var(--primitive-sky-100)',
                    200: 'var(--primitive-sky-200)',
                    400: 'var(--primitive-sky-400)',
                    500: 'var(--color-primary)',
                    600: 'var(--color-primary-hover)',
                    700: 'var(--color-primary-dark)',
                },
                dark: 'var(--primitive-gray-800)',
                light: 'var(--color-bg-body)',
                gray: {
                    DEFAULT: 'var(--primitive-gray-400)',
                    50: 'var(--primitive-gray-50)',
                    100: 'var(--primitive-gray-100)',
                    200: 'var(--primitive-gray-200)',
                    300: 'var(--primitive-gray-300)',
                    500: 'var(--primitive-gray-500)',
                    600: 'var(--primitive-gray-600)',
                    700: 'var(--primitive-gray-700)',
                    800: 'var(--primitive-gray-800)',
                    900: 'var(--primitive-gray-900)',
                },
                danger: 'var(--color-danger)',
                warning: 'var(--color-warning)',
                success: 'var(--color-success)',
            },
            boxShadow: {
                sm: '0 1px 2px 0 rgba(0, 0, 0, 0.05)',
                DEFAULT: '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)',
                md: '0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                lg: '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04)',
                xl: '0 25px 50px -12px rgba(0, 0, 0, 0.25)',
            },
            transitionProperty: {
                'height': 'height',
                'max-height': 'max-height',
            },
        },
    },

    plugins: [
        require('@tailwindcss/forms'),
    ],
};
