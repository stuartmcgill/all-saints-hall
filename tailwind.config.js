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
        typography: {
            DEFAULT: {
                css: {
                    maxWidth: '100ch',
                }
            }
        },
        colors: {
            primary: {
                50:  '#fbf4f3',
                100: '#f5e6e4',
                200: '#e9cac7',
                300: '#d6a29d',
                400: '#bd726b',
                500: '#9c4a42',
                600: '#7c2f28',
                700: '#6b2a24',
                800: '#5a1a14',
                900: '#490400', // logo burgundy
                950: '#2b0300',
            },
            secondary: {
                50:  '#eef8f6',
                100: '#d2eeea',
                200: '#a6dcd2',
                300: '#7dc2b6', // logo light teal
                400: '#4bb3a2',
                500: '#16a08b',
                600: '#008671', // logo teal
                700: '#006b5a',
                800: '#00564a',
                900: '#00453c',
                950: '#00261f',
            },
        },
    },
  },
  plugins: [
      require('@tailwindcss/typography'),
  ],
}
