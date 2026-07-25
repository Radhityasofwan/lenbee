// tailwind.config.js
import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'
import typography from '@tailwindcss/typography'
import lineClamp from '@tailwindcss/line-clamp'

import themeConfig from './config/theme.json' assert { type: 'json' }
import presetGradients from './tailwind.preset-gradients.js'

// Hindari menimpa skala warna utama
const tokenColors = themeConfig?.colors
  ? Object.fromEntries(
      Object.entries(themeConfig.colors).filter(
        ([k, v]) => typeof v === 'string' && !['neutral', 'brand', 'primary', 'secondary', 'accent'].includes(k)
      )
    )
  : {}

const defaultGradients = {
  brand:   { from: '#C4A882', to: '#A88B6A' },
  campus:  { from: '#8BAA8B', to: '#A8C4A8' },
  sunrise: { from: '#C49A72', to: '#D4B89A' },
  ocean:   { from: '#BEA58A', to: '#C4A882' },
  mint:    { from: '#A8C4A8', to: '#8BAA8B' },
  aurora:  { from: '#B09EB0', to: '#C49A72' }
}

/** @type {import('tailwindcss').Config} */
export default {
  darkMode: false, // disabled for performance — saves ~40% CSS
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/views/**/*.blade.php',
    './resources/js/**/*.js',
    './app/View/**/*.php',
  ],

  safelist: [
    // base gradients + directions
    {
      pattern: /(bg|text|border)-gradient-(brand|primary|secondary|info|success|warning|danger|sunset|ocean|mint|aurora|campus)(-to-(tr|br|bl|tl))?/,
    },
    // SOFT variants (linear) + intensities + directions
    {
      pattern: /bg-gradient-(brand|primary|secondary|info|success|warning|danger|sunset|ocean|mint|aurora|campus)-soft(-(12|18|26|34|42))?(-to-(tr|br|bl|tl))?/,
    },
    // SOFT MESH variants + intensities
    {
      pattern: /bg-gradient-(brand|primary|secondary|info|success|warning|danger|sunset|ocean|mint|aurora|campus)-mesh-soft(-(12|18|26|34|42))?/,
    },
  ],

  theme: {
    extend: {
      fontFamily: {
        sans: ['"Poppins"', '"Segoe UI"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', ...defaultTheme.fontFamily.sans],
      },

      colors: {
        neutral: {
          50: '#f8fafc',
          100: '#f1f5f9',
          200: '#e2e8f0',
          300: '#cbd5e1',
          400: '#94a3b8',
          500: '#64748b',
          600: '#475569',
          700: '#334155',
          800: '#1e293b',
          900: '#0f172a',
          950: '#020617',
        },
        brand: {
          50:  '#FEFCFA',
          100: '#F8F3EC',
          200: '#F0EAE0',
          300: '#EDE6DC',
          400: '#D4C4B0',
          500: '#C4A882',
          600: '#A88B6A',
          700: '#8B7355',
          800: '#6B5B4A',
          900: '#4A3728',
          950: '#3A2A1E',
        },
        primary: {
          50:  '#FEFCFA',
          100: '#F8F3EC',
          200: '#F0EAE0',
          300: '#EDE6DC',
          400: '#D4C4B0',
          500: '#C4A882',
          600: '#A88B6A',
          700: '#8B7355',
          800: '#6B5B4A',
          900: '#4A3728',
          950: '#3A2A1E',
        },
        secondary: {
          50:  '#F6F5F0',
          100: '#EDEAE0',
          200: '#DBD5C1',
          300: '#C9C0A2',
          400: '#B7AB83',
          500: '#A89878',
          600: '#8A7D62',
          700: '#6C614D',
          800: '#4E4638',
          900: '#302B23',
          950: '#1E1A15',
        },
        accent: {
          50:  '#F9F4EF',
          100: '#F3E9DE',
          200: '#E7D3BD',
          300: '#DBBD9C',
          400: '#CFA77B',
          500: '#C49A72',
          600: '#B08050',
          700: '#8B6540',
          800: '#6A4C30',
          900: '#493420',
          950: '#2E2012',
        },
        ...tokenColors,
      },

      // Expose gradients + soft config to plugin
      gradients: themeConfig?.gradients || defaultGradients,
      softGradient: themeConfig?.softGradient || { opacities: [0.18, 0.26, 0.34], meshOpacity: 0.35 },

      boxShadow: {
        'brand-soft': '0 0 24px rgba(196,168,130,0.25)',
        'info-soft':  '0 0 24px rgba(168,139,106,0.22)',
      },
    },
  },

  plugins: [forms, typography, lineClamp, presetGradients],
}
