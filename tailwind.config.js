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
                sans: ['Cairo', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'bio-darkest': '#050a14',
                'bio-navy': '#0d1d38',
                'bio-blue': '#204688',
                'bio-primary': '#3b80f7',
                'bio-cyan': '#00adee',
                'bio-ice': '#f2fbff',
                'bio-white': '#fcfeff',
            },
        },
    },

    plugins: [forms],
};
