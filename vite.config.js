import { defineConfig } from 'vite'

import laravel from 'laravel-vite-plugin'


export default defineConfig({

  base: '/overseas-placement/public/',        // <— important for subfolder

  plugins: [

    laravel({

      input: ['resources/css/app.css', 'resources/js/app.js'],

      refresh: true,

    }),

  ],

  server: {

    host: true,

    port: 5173,

    strictPort: true,

    hmr: { host: '3.6.59.182', protocol: 'ws', port: 5173 },

  },

})

