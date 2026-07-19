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
  brand:   { from: '#3b82f6', to: '#22d3ee' },
  campus:  { from: '#10b981', to: '#84cc16' },
  sunrise: { from: '#ec4899', to: '#f59e0b' },
  ocean:   { from: '#38bdf8', to: '#6366f1' },
  mint:    { from: '#14b8a6', to: '#10b981' },
  aurora:  { from: '#8b5cf6', to: '#f472b6' }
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
        sans: ['"Quicksand"', '"Segoe UI"', 'system-ui', '-apple-system', 'BlinkMacSystemFont', ...defaultTheme.fontFamily.sans],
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
          50:  '#e6f0f8',
          100: '#cce1f1',
          200: '#99c3e3',
          300: '#66a6d5',
          400: '#3388c7',
          500: '#00529c',
          600: '#004a8c',
          700: '#003b70',
          800: '#002c54',
          900: '#001d38',
          950: '#001526',
        },
        primary: {
          50:  '#e6f0f8',
          100: '#cce1f1',
          200: '#99c3e3',
          300: '#66a6d5',
          400: '#3388c7',
          500: '#00529c',
          600: '#004a8c',
          700: '#003b70',
          800: '#002c54',
          900: '#001d38',
          950: '#001526',
        },
        secondary: {
          50:  '#e6f5ee',
          100: '#ccebdd',
          200: '#99d7bb',
          300: '#66c399',
          400: '#33af77',
          500: '#007b3a',
          600: '#006f34',
          700: '#005a2a',
          800: '#00451f',
          900: '#003014',
          950: '#00210e',
        },
        accent: {
          50:  '#e7f7f0',
          100: '#d1efdf',
          200: '#a3dfbf',
          300: '#75cf9f',
          400: '#47bf7f',
          500: '#1aae6b',
          600: '#169a5e',
          700: '#11774a',
          800: '#0d5a38',
          900: '#083d26',
          950: '#052a1a',
        },
        ...tokenColors,
      },

      // Expose gradients + soft config to plugin
      gradients: themeConfig?.gradients || defaultGradients,
      softGradient: themeConfig?.softGradient || { opacities: [0.18, 0.26, 0.34], meshOpacity: 0.35 },

      boxShadow: {
        'brand-soft': '0 0 24px rgba(0,82,156,0.25)',
        'info-soft':  '0 0 24px rgba(0,123,58,0.22)',
      },
    },
  },

  plugins: [forms, typography, lineClamp, presetGradients],
}
