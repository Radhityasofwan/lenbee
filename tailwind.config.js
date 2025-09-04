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
  darkMode: 'class',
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
        sans: ['Poppins', ...defaultTheme.fontFamily.sans],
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
          50:  '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#3b82f6',
          600: '#2563eb',
          700: '#1d4ed8',
          800: '#1e40af',
          900: '#1e3a8a',
          950: '#172554',
        },
        primary: {
          50:  '#eff6ff',
          100: '#dbeafe',
          200: '#bfdbfe',
          300: '#93c5fd',
          400: '#60a5fa',
          500: '#3b82f6',
          600: '#2563eb',
          700: '#1d4ed8',
          800: '#1e40af',
          900: '#1e3a8a',
          950: '#172554',
        },
        secondary: {
          50: '#fff1f2',
          100: '#ffe4e6',
          200: '#fecdd3',
          300: '#fda4af',
          400: '#fb7185',
          500: '#f43f5e',
          600: '#e11d48',
          700: '#be123c',
          800: '#9f1239',
          900: '#881337',
          950: '#4c0519',
        },
        accent: {
          50: '#fffbeb',
          100: '#fef3c7',
          200: '#fde68a',
          300: '#fcd34d',
          400: '#fbbf24',
          500: '#f59e0b',
          600: '#d97706',
          700: '#b45309',
          800: '#92400e',
          900: '#78350f',
          950: '#451a03',
        },
        ...tokenColors,
      },

      // Expose gradients + soft config to plugin
      gradients: themeConfig?.gradients || defaultGradients,
      softGradient: themeConfig?.softGradient || { opacities: [0.18, 0.26, 0.34], meshOpacity: 0.35 },

      boxShadow: {
        'brand-soft': '0 0 24px rgba(56,189,248,0.25)',
        'info-soft':  '0 0 24px rgba(34,211,238,0.25)',
      },
    },
  },

  plugins: [forms, typography, lineClamp, presetGradients],
}
