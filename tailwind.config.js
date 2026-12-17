/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
  ],
  theme: {
    extend: {
      colors: {
        // Mapped to CYM Legal Associates Obsidian Black & Luminous Logo Gold palette
        navy: {
          950: '#0D0F14',
          900: '#161B24',
          800: '#212834',
          700: '#313B4B',
          600: '#475569',
        },
        gold: {
          400: '#F5D469',
          500: '#D9AD36',
          600: '#B5891A',
        },
      },
      fontFamily: {
        sans: ['"Inter"', 'system-ui', '-apple-system', 'sans-serif'],
        serif: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
