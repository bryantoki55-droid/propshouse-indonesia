/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/Http/Controllers/**/*.php',
        './config/propshouse.php',
    ],
    theme: {
        extend: {
            colors: {
                ink: '#111110',
                charcoal: '#1b1b1a',
                graphite: '#2c2c2a',
                ash: '#666662',
                muted: '#8b8b86',
                line: '#d9d9d5',
                fog: '#e8e8e4',
                paper: '#f2f2ef',
                chalk: '#fafaf8',
            },
            fontFamily: {
                display: ['Archivo', '"Helvetica Neue"', 'Arial', 'sans-serif'],
                sans: ['Archivo', '"Helvetica Neue"', 'Arial', 'sans-serif'],
                mono: ['"Courier Prime"', '"Courier New"', 'Courier', 'monospace'],
            },
            maxWidth: {
                site: '1360px',
            },
            letterSpacing: {
                label: '0.08em',
            },
        },
    },
    plugins: [],
};
