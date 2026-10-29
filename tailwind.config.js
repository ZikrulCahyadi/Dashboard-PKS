import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/views/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                // Mapping the exact 4 colors requested by user (the final palette)
                green: {
                    50: '#F0F9ED', // Keep a very light tint just in case it breaks contrast completely somewhere
                    100: '#8BBB92', // Light Muted Green (#8BBB92)
                    200: '#8BBB92',
                    300: '#8BBB92', 
                    400: '#2A835F',
                    500: '#2A835F', 
                    600: '#2A835F', // Medium Green (#2A835F)
                    700: '#12544F', 
                    800: '#12544F', // Dark Teal (#12544F)
                    900: '#092328', // Very Dark Teal (#092328)
                },
                emerald: {
                    50: '#F0F9ED',
                    100: '#8BBB92', // Light Muted Green (#8BBB92)
                    200: '#8BBB92',
                    300: '#8BBB92', 
                    400: '#2A835F',
                    500: '#2A835F', 
                    600: '#2A835F', // Medium Green (#2A835F)
                    700: '#12544F', 
                    800: '#12544F', // Dark Teal (#12544F)
                    900: '#092328', // Very Dark Teal (#092328)
                }
            }
        },
    },

    plugins: [forms],
};
