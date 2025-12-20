import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            // TAMBAHKAN BAGIAN INI:
            colors: {
                primary: "#5B3E31", // Cokelat Tua
                accent: "#D4AF37", // Emas / Gold
                cream: "#FDF8F5", // Krem Background
            },
        },
    },

    plugins: [forms],
};
