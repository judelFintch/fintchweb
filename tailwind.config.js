/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./public/assets/main.js",
    "./vendor/livewire/livewire/src/Features/SupportPagination/views/tailwind.blade.php",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}

