import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
                card: ['"Montserrat"', '"Plus Jakarta Sans"', 'sans-serif'],
                serif: ['"Cormorant Garamond"', '"Abhaya Libre"', '"Noto Serif Sinhala"', 'Georgia', 'serif'],
                editorial: ['"Playfair Display"', '"Cormorant Garamond"', '"Abhaya Libre"', 'serif'],
                display: ['"Playfair Display"', '"Abhaya Libre"', '"Noto Serif Sinhala"', 'serif'],
                sinhala: ['"Abhaya Libre"', '"Noto Serif Sinhala"', 'serif'],
            },
            colors: {
                gold: {
                    50: '#fdfaf2',
                    100: '#f8efd8',
                    200: '#efdbac',
                    300: '#e3c37b',
                    400: '#d4b475',
                    500: '#b8924a',
                    600: '#9e7a38',
                    700: '#82612b',
                    800: '#684c23',
                    900: '#513b1c',
                },
                concert: {
                    paper: '#faf6ee',
                    cream: '#f5efe2',
                    ink: '#1f242d',
                    navy: '#1d3557',
                    indigo: '#2a4569',
                    lavender: '#7c6a96',
                    teal: '#4e8a88',
                    ochre: '#b8924a',
                },
                linen: {
                    50: '#fcfaf5',
                    100: '#f7f2e7',
                    200: '#efe6d5',
                    300: '#e3d6bc',
                    400: '#cfbda0',
                },
                navy: {
                    700: '#274469',
                    800: '#1d3557',
                    900: '#13243b',
                    950: '#0b1626',
                },
            },
            animation: {
                'float-gentle': 'float 5s ease-in-out infinite',
                'pulse-subtle': 'pulseSubtle 3s ease-in-out infinite',
                'shimmer': 'shimmer 2.5s infinite linear',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-6px)' },
                },
                pulseSubtle: {
                    '0%, 100%': { opacity: '0.9', transform: 'scale(1)' },
                    '50%': { opacity: '1', transform: 'scale(1.02)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
            },
        },
    },

    plugins: [forms],
};
