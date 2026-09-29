/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'uii-blue': {
          DEFAULT: '#2E3291',
          50: '#F0F2FA',
          100: '#DCE1F4',
          500: '#2E3291',
          600: '#25297A',
          700: '#21256E',
          800: '#1A1D54',
          900: '#12143A',
        },
        'uii-yellow': {
          DEFAULT: '#FAE62A',
          400: '#FDEE62',
          500: '#FAE62A',
          600: '#E5D21F',
        },
        'uii-bg': '#F4F6F9',
        'uii-danger': '#DC2626',
        'uii-success': '#16A34A',
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      boxShadow: {
        'card-custom': '0 4px 20px -2px rgba(46, 50, 145, 0.08), 0 2px 6px -1px rgba(0, 0, 0, 0.04)',
      }
    },
  },
  plugins: [],
}
