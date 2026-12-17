/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/views/*.blade.php',
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    "./resources/**/*.vue"
  ],
  theme: {
    extend: {
      colors: {
        accent: '#C39BE1',
        lavender: '#E8DFFF',
        beige: '#F7F3E9',
        dark: '#2E2B26',
      },
      fontFamily: {
        sans: [
          'system-ui',
          '-apple-system',
          'BlinkMacSystemFont',
          'Segoe UI',
          'Roboto',
          'Ubuntu',
          'Cantarell',
          'Noto Sans',
          'Helvetica Neue',
          'Arial',
          'sans-serif',
        ],
      },

    },
  },
  plugins: [],
};
