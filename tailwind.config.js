import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                usls: {
                    primary: '#006633',
                    primaryDark: '#003a1a',
                    primaryLight: '#60b258',
                    accent: '#00E676',
                    black: '#000000',
                },
            },
        },
    },

    plugins: [forms],
};
