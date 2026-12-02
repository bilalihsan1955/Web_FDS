import js from '@eslint/js';
import globals from 'globals';

export default [
  {
    ignores: ['public/**', 'vendor/**', 'node_modules/**', 'scratch/**', '.agents/**'],
  },
  js.configs.recommended,
  {
    files: ['resources/js/**/*.js'],
    languageOptions: {
      ecmaVersion: 'latest',
      sourceType: 'module',
      globals: {
        ...globals.browser,
        gtag: 'readonly',
        dataLayer: 'writable',
      },
    },
  },
  {
    files: ['*.config.js', 'scripts/**/*.mjs'],
    languageOptions: {
      ecmaVersion: 'latest',
      sourceType: 'module',
      globals: globals.node,
    },
  },
];
