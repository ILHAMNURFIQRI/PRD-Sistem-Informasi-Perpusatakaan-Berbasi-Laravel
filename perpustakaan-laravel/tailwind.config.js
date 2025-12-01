import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',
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
                // Primary - Biru Cerah
                primary: {
                    50: '#EEF2FF',
                    100: '#E0E7FF',
                    200: '#C7D2FE',
                    300: '#A5B4FC',
                    400: '#818CF8',
                    500: '#435EBE',
                    600: '#3B52A8',
                    700: '#334692',
                    800: '#2B3A7C',
                    900: '#232E66',
                },
                // Secondary - Abu-abu Netral
                secondary: {
                    50: '#F8F9FA',
                    100: '#E9ECEF',
                    200: '#DEE2E6',
                    300: '#CED4DA',
                    400: '#ADB5BD',
                    500: '#6C757D',
                    600: '#5A6268',
                    700: '#495057',
                    800: '#343A40',
                    900: '#212529',
                },
                // Success - Hijau
                success: {
                    50: '#F0FDF4',
                    100: '#DCFCE7',
                    200: '#BBF7D0',
                    300: '#86EFAC',
                    400: '#4ADE80',
                    500: '#28C76F',
                    600: '#22A55D',
                    700: '#1C834B',
                    800: '#166139',
                    900: '#104F27',
                },
                // Warning - Oranye
                warning: {
                    50: '#FFF7ED',
                    100: '#FFEDD5',
                    200: '#FED7AA',
                    300: '#FDBA74',
                    400: '#FB923C',
                    500: '#FF9F43',
                    600: '#E68A3A',
                    700: '#CC7531',
                    800: '#B36028',
                    900: '#994B1F',
                },
                // Danger - Merah
                danger: {
                    50: '#FEF2F2',
                    100: '#FEE2E2',
                    200: '#FECACA',
                    300: '#FCA5A5',
                    400: '#F87171',
                    500: '#EA5455',
                    600: '#D14849',
                    700: '#B83C3D',
                    800: '#9F3031',
                    900: '#862425',
                },
                // Info - Teal
                info: {
                    50: '#F0FDFA',
                    100: '#CCFBF1',
                    200: '#99F6E4',
                    300: '#5EEAD4',
                    400: '#2DD4BF',
                    500: '#17A2B8',
                    600: '#148DA0',
                    700: '#117888',
                    800: '#0E6370',
                    900: '#0B4E58',
                },
                // Chart Colors
                chart: {
                    orange: '#FFAA00',
                    pink: '#E91E63',
                    purple: '#7367F0',
                },
                // Background & Text
                body: '#F8F9FA',
                card: '#FFFFFF',
                textPrimary: '#333333',
                textSecondary: '#6C757D',
            },
        },
    },

    plugins: [forms],
};
