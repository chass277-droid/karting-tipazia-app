/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{js,jsx}'],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#fff3ed',
          100: '#ffe4d3',
          500: '#f5670a',
          600: '#e6540a',
          700: '#c2410c',
        },
        dark: '#1a1d23',
      },
    },
  },
  plugins: [],
}
