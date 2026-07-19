// tailwind.preset-gradients.js
import plugin from 'tailwindcss/plugin'

const hexToRgba = (hex, alpha = 1) => {
  if (typeof hex !== 'string' || !hex.startsWith('#')) return hex
  let h = hex.replace('#', '')
  if (h.length === 3) h = [...h].map((c) => c + c).join('')
  const r = parseInt(h.slice(0, 2), 16)
  const g = parseInt(h.slice(2, 4), 16)
  const b = parseInt(h.slice(4, 6), 16)
  return `rgba(${r}, ${g}, ${b}, ${alpha})`
}

export default plugin(function ({ addUtilities, theme, e }) {
  const gradients = theme('gradients', {})
  const soft = theme('softGradient', { opacities: [0.18, 0.26, 0.34], meshOpacity: 0.35 })
  const opacities = Array.isArray(soft.opacities) ? soft.opacities : [0.18, 0.26, 0.34]
  const meshOpacity = typeof soft.meshOpacity === 'number' ? soft.meshOpacity : 0.35

  const directions = {
    '': 'to right',
    '-to-tr': 'to top right',
    '-to-br': 'to bottom right',
    '-to-bl': 'to bottom left',
    '-to-tl': 'to top left',
  }

  const utils = {}

  Object.keys(gradients).forEach((name) => {
    const { from, to } = gradients[name] || {}
    if (!from || !to) return

    // 1) Linear gradients (normal) + optional direction suffix
    Object.entries(directions).forEach(([suffix, dir]) => {
      utils[`.bg-gradient-${e(name)}${suffix}`] = {
        backgroundImage: `linear-gradient(${dir}, ${from}, ${to})`,
      }
    })

    // 2) Text & border gradients (normal)
    utils[`.text-gradient-${e(name)}`] = {
      backgroundImage: `linear-gradient(to right, ${from}, ${to})`,
      backgroundClip: 'text',
      WebkitBackgroundClip: 'text',
      color: 'transparent',
      WebkitTextFillColor: 'transparent',
    }
    utils[`.border-gradient-${e(name)}`] = {
      borderImage: `linear-gradient(to right, ${from}, ${to}) 1`,
      borderStyle: 'solid',
      borderWidth: '2px',
    }

    // 3) SOFT variants (linear)
    // default soft (pakai opacities[1] jika ada, else 0.24)
    const baseAlpha = opacities[1] ?? 0.24
    Object.entries(directions).forEach(([suffix, dir]) => {
      utils[`.bg-gradient-${e(name)}-soft${suffix}`] = {
        backgroundImage: `linear-gradient(${dir}, ${hexToRgba(from, baseAlpha)}, ${hexToRgba(to, baseAlpha)})`,
      }
    })

    // intensitas spesifik: -soft-12/-soft-18/-soft-26/...
    opacities.forEach((alpha) => {
      const pct = String(Math.round(alpha * 100))
      Object.entries(directions).forEach(([suffix, dir]) => {
        utils[`.bg-gradient-${e(name)}-soft-${pct}${suffix}`] = {
          backgroundImage: `linear-gradient(${dir}, ${hexToRgba(from, alpha)}, ${hexToRgba(to, alpha)})`,
        }
      })
    })

    // 4) SOFT MESH (dua radial + satu linear)
    // default mesh
    utils[`.bg-gradient-${e(name)}-mesh-soft`] = {
      backgroundImage: [
        `radial-gradient( 40rem 40rem at 20% 20%, ${hexToRgba(from, meshOpacity)}, transparent 60%)`,
        `radial-gradient( 45rem 45rem at 80% 60%, ${hexToRgba(to,   meshOpacity)}, transparent 65%)`,
        `linear-gradient( to right, ${hexToRgba(from, baseAlpha)}, ${hexToRgba(to, baseAlpha)} )`
      ].join(', '),
      backgroundBlendMode: 'normal',
    }

    // intensitas mesh khusus
    opacities.forEach((alpha) => {
      const pct = String(Math.round(alpha * 100))
      utils[`.bg-gradient-${e(name)}-mesh-soft-${pct}`] = {
        backgroundImage: [
          `radial-gradient( 40rem 40rem at 20% 20%, ${hexToRgba(from, meshOpacity)}, transparent 60%)`,
          `radial-gradient( 45rem 45rem at 80% 60%, ${hexToRgba(to,   meshOpacity)}, transparent 65%)`,
          `linear-gradient( to right, ${hexToRgba(from, alpha)}, ${hexToRgba(to, alpha)} )`
        ].join(', '),
        backgroundBlendMode: 'normal',
      }
    })
  })

  addUtilities(utils, ['responsive', 'hover'])
})
