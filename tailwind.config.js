/** @type {import('tailwindcss').Config} */
module.exports = { 
  darkMode: 'class',// bisa juga 'media'
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        primary: '#FEFCFF',       // PUTIH SUSU
        secondary: '#051133',     // BIRU TUA
        tertiary: '#081F5C',      // BIRU MUDA (perbaikan)
        vanilla: '#FFF3B0',       // VANILLA
      },
    },
  },
  plugins: [],
}
