/** @type {import('tailwindcss').Config} */
export default {
  darkMode: 'class',
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./app/Http/**/*.php",
  ],
  theme: {
    container: {
      center: true,
      screens: {
        sm: '100%',
        md: '100%',
        lg: '100%',
        xl: '100%',
        '2xl': '100%',
      },
    },
    extend: {
      colors: {
        forest: {
          DEFAULT: '#174D35',
          dark: '#103B29',
          deep: '#174D35',
          natural: '#315C36',
          hover: '#376B48',
          leaf: '#376B48',
        },
        sage: {
          DEFAULT: '#EEF3ED',
          light: '#EEF3ED',
          card: '#EEF3ED',
        },
        ivory: {
          DEFAULT: '#F8F7F1',
          soft: '#F8F7F1',
          bg: '#F8F7F1',
        },
        charcoal: {
          DEFAULT: '#292D27',
          title: '#292D27',
          text: '#292D27',
        },
        gold: {
          DEFAULT: '#C5A04A',
          300: 'rgb(var(--color-gold-300-rgb) / <alpha-value>)',
          400: 'rgb(var(--color-gold-400-rgb) / <alpha-value>)',
          500: 'rgb(var(--color-gold-500-rgb) / <alpha-value>)',
          700: 'rgb(var(--color-gold-700-rgb) / <alpha-value>)',
          900: 'rgb(var(--color-gold-900-rgb) / <alpha-value>)',
          border: '#E5D5A5',
          card: '#E5D5A5',
          accent: '#C5A04A',
          badge: '#D5A52B',
          price: '#B28A36',
        },
        leaf: {
          300: '#A4C639',
          400: '#8AB45B',
          500: '#376B48',
          600: '#315C36',
          800: '#174D35',
        },
        'surface-elevated': '#0B0B0B',
        surface: {
          DEFAULT: '#141414',
          elevated: '#0B0B0B',
          card: '#111111',
          glass: 'rgba(255, 255, 255, 0.05)',
        },
        dark: {
          bg: '#000000',
          elevated: '#0B0B0B',
          surface: '#141414',
          'surface-glass': 'rgba(255, 255, 255, 0.05)',
          border: 'var(--border, rgba(200, 168, 88, 0.25))',
          text: '#F5F1E8',
          muted: '#A59F90',
        },
        light: {
          bg: '#FFFFFF',
          surface: '#FAF7F0',
          text: '#1A1A1A',
        },
        status: {
          success: '#3C861E',
          warning: '#D5AE67',
          danger: '#C0392B',
          info: '#4A90A4',
        }
      },
      backgroundImage: {
        'gold-gradient': 'linear-gradient(135deg, #A87818 0%, #D5AE67 45%, #C8A858 70%, #A87818 100%)',
        'gold-gradient-hover': 'linear-gradient(135deg, #D5AE67 0%, #C8A858 50%, #A87818 100%)',
        'green-gradient': 'linear-gradient(135deg, #3C861E 0%, #639C38 50%, #A4C639 100%)',
        'green-gradient-hover': 'linear-gradient(135deg, #639C38 0%, #A4C639 50%, #3C861E 100%)',
        'dark-glass': 'linear-gradient(135deg, rgba(255, 255, 255, 0.06) 0%, rgba(255, 255, 255, 0.02) 100%)',
      },
      boxShadow: {
        'gold-glow': '0 0 24px rgba(200, 168, 88, 0.35)',
        'gold-glow-sm': '0 0 12px rgba(200, 168, 88, 0.25)',
        'green-glow': '0 0 24px rgba(99, 156, 56, 0.35)',
      },
      fontFamily: {
        heading: ['Cinzel', 'Playfair Display', 'serif'],
        body: ['Inter', 'Poppins', 'sans-serif'],
        tamil: ['Noto Sans Tamil', 'Inter', 'sans-serif'],
        'tamil-heading': ['Noto Serif Tamil', 'Playfair Display', 'serif'],
      },
    },
  },
  plugins: [],
}
