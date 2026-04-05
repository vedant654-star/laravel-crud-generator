/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.{js,jsx,ts,tsx,blade.php}',
        './resources/views/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    50:  'color-mix(in srgb, {{ primaryColor }} 10%, white)',
                    100: 'color-mix(in srgb, {{ primaryColor }} 20%, white)',
                    200: 'color-mix(in srgb, {{ primaryColor }} 40%, white)',
                    300: 'color-mix(in srgb, {{ primaryColor }} 60%, white)',
                    400: 'color-mix(in srgb, {{ primaryColor }} 80%, white)',
                    500: '{{ primaryColor }}',
                    600: 'color-mix(in srgb, {{ primaryColor }} 85%, black)',
                    700: 'color-mix(in srgb, {{ primaryColor }} 70%, black)',
                    800: 'color-mix(in srgb, {{ primaryColor }} 55%, black)',
                    900: 'color-mix(in srgb, {{ primaryColor }} 40%, black)',
                },
            },
            fontFamily: {
                sans: ['Inter', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
