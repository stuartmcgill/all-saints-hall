/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./storage/framework/views/*.php",
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
        borderColor: {
            primary: '#999',
            secondary: '#ccc',
        }
    },
  },
  plugins: [
      require('@tailwindcss/typography'),
  ],
}
