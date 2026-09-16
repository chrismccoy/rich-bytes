module.exports = {
  content: [
    './*.php',
    './template-parts/**/*.php',
    './template-pages/**/*.php',
    './inc/**/*.php',
    './js/**/*.js',
  ],
  safelist: [
    'md:col-span-3',
    'md:col-span-4',
    'md:col-span-5',
    'rot-1',
    'rot-2',
    'rot-3',
    'rot-4',
  ],
  theme: {
    extend: {
      colors: {
        paper: '#F5F1EB',
        ink: '#141413',
        line: '#E8E0D6',
        vermillon: '#FF5319',
        desk: '#EDE7DE',
        mac: {
          close: '#FF5F57',
          min: '#FFBD2E',
          max: '#28CA42',
        },
        swatch: {
          yellow: '#FFE45E',
          sky: '#B5E1FF',
          pink: '#FFC4D6',
          lime: '#C3FF95',
          white: '#FFFFFF',
          peach: '#FFD4A8',
          lilac: '#D8C5FF',
          coral: '#FFA8A8',
          mint: '#A8F0E3',
          sand: '#FFDBA8',
          periwinkle: '#C5D1FF',
          butter: '#F0E6A8',
          seafoam: '#B0FFD8',
          bubblegum: '#FFB5E8',
          ice: '#C8E6FF',
          clay: '#E8D5B5',
        },
      },
      fontFamily: {
        serif: ['"Instrument Serif"', 'Georgia', 'serif'],
        mono: ['"IBM Plex Mono"', 'ui-monospace', 'SFMono-Regular', 'monospace'],
      },
      maxWidth: {
        content: '1600px',
      },
      height: {
        nav: '72px',
      },
      spacing: {
        sticky: '96px',
      },
      borderRadius: {
        card: '12px',
        feature: '14px',
        modal: '16px',
        panel: '20px',
      },
      boxShadow: {
        paper: '0 1px 1px rgba(0, 0, 0, 0.05), 0 8px 30px rgba(0, 0, 0, 0.06)',
        'paper-md': '0 1px 1px rgba(0, 0, 0, 0.05), 0 8px 24px rgba(0, 0, 0, 0.06)',
        'paper-lg': '0 1px 1px rgba(0, 0, 0, 0.05), 0 20px 40px rgba(0, 0, 0, 0.08)',
      },
      transitionDuration: {
        card: '300ms',
      },
      zIndex: {
        card: '20',
        header: '40',
      },
    },
  },
  plugins: [require('@tailwindcss/typography')],
};
