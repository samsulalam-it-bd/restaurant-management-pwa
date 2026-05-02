/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./index.html",
        "./src/**/*.{vue,js,ts,jsx,tsx}",
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#0D6B3F',
                    50: '#E8F5E9',
                    100: '#C8E6C9',
                    200: '#A5D6A7',
                    300: '#81C784',
                    400: '#66BB6A',
                    500: '#0D6B3F',
                    600: '#0D6B3F',
                    700: '#0D6B3F',
                    800: '#052E1A',
                    900: '#021F11',
                },
                accent: '#C5A059',
                success: '#10B981',
                error: '#EF4444',
                warning: '#F59E0B',
            },
            fontFamily: {
                sans: ['Tajawal', 'IBM Plex Sans Arabic', 'sans-serif'],
            },
        },
    },
    plugins: [],
}