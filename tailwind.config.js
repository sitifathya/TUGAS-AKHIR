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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                serif: ['"Playfair Display"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                'wedding-gold': '#D4AF37', // Champagne Gold
                'wedding-cream': '#FDFBF7', // Ivory/Cream
                'wedding-rose': '#F4E1E1', // Soft Rose for accents (keeping this for subtle backgrounds)
                'wedding-black': '#1A1A1A', // Deep Black
            },
        },
    },

    plugins: [forms],
};
