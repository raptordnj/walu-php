import type { Config } from 'tailwindcss';

export default {
  content: [
    './resources/ts/**/*.{ts,tsx,vue}',
    './resources/css/**/*.css',
    './src/App/Views/**/*.tpl',
  ],
  theme: {
    extend: {},
  },
  plugins: [],
} satisfies Config;
