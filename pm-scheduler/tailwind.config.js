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
                'pm-dark': '#135D66',   
                'pm-primary': '#2D9DAA',
                'pm-light': '#E3F2FD',   
                'pm-accent': '#E6DD2C',  
                'pm-neutral': '#D1D1D1', 
            },
        },
    },

    plugins: [forms],
};