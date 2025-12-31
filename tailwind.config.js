/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./assets/**/*.{js,css}",
    "./demo/**/*.{html,php,blade.php}",
    "./test.html",
    "./index.html"
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        slate: {
          850: '#172033',
          950: '#020617',
        },
        primary: {
          DEFAULT: 'var(--primary)',
          hover: 'var(--primary-hover)',
          20: 'var(--primary-20)',
          5: 'var(--primary-5)',
        },
        success: {
          DEFAULT: 'var(--success)',
          hover: 'var(--success-hover)',
          20: 'var(--success-20)',
          5: 'var(--success-5)',
        },
        error: {
          DEFAULT: 'var(--error)',
          hover: 'var(--error-hover)',
          20: 'var(--error-20)',
          5: 'var(--error-5)',
        },
        warning: {
          DEFAULT: 'var(--warning)',
          hover: 'var(--warning-hover)',
          20: 'var(--warning-20)',
          5: 'var(--warning-5)',
        },
        info: {
          DEFAULT: 'var(--info)',
          hover: 'var(--info-hover)',
          20: 'var(--info-20)',
          5: 'var(--info-5)',
        },
      },
      backgroundColor: {
        main: 'var(--bg-main)',
        panel: 'var(--bg-panel)',
        hover: 'var(--bg-hover)',
      },
      borderColor: {
        DEFAULT: 'var(--border)',
      },
      textColor: {
        primary: 'var(--text-primary)',
        secondary: 'var(--text-secondary)',
        disabled: 'var(--text-disabled)',
      },
      fontFamily: {
        sans: ['Play', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
