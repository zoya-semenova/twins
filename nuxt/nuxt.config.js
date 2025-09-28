import postcssPresetEnv from 'postcss-preset-env'
import { stringify } from 'qs'

export default {
  // Target: https://go.nuxtjs.dev/config-target
  target: 'server',
  server: {
    host: '0.0.0.0', // или '0.0.0.0'
  },
  watchers: {
    webpack: {
      poll: true // Enables polling for file changes
    }
  },
/*
  vite: {
    server: {
      hmr: {
        protocol: 'ws',
        host: 'localhost'
      },
      watch: {
        usePolling: true,
        interval: 1000,
      },
    },
  },

 */
  // Global page headers: https://go.nuxtjs.dev/config-head
  head () {
    const head = {
      htmlAttrs: {
        lang: 'ru'
      },
      meta: [
        { charset: 'utf-8' },
        { name: 'viewport', content: 'width=device-width, initial-scale=1' },
        { name: 'format-detection', content: 'telephone=no' }
      ],
      link: []
    }
    if (process.isDev) {
      head.link.push({ rel: 'icon', type: 'image/x-icon', href: '/favicon.ico' })
    }
    return head
  },

  // Global CSS: https://go.nuxtjs.dev/config-css
  css: [
    'swiper/dist/css/swiper.css',
    'vue-multiselect/dist/vue-multiselect.min.css',
    'swiper/dist/css/swiper.css',
    '@/assets/styles/vars.css',
    '@/assets/styles/main.css',
    '@/assets/styles/typography.css',
    '@/assets/styles/UI/link.css',
    '@/assets/styles/UI.css',
    '@phoenix-cg/v-chess/dist/v-chess.css',
    '@phoenix-cg/v-tabs/dist/v-tabs.css'
  ],

  // Plugins to run before rendering page: https://go.nuxtjs.dev/config-plugins
  plugins: [
    { src: './plugins/globals' },
    { src: './plugins/gsap.js', ssr: false },
    { src: './plugins/client', mode: 'client' }
  ],

  // Auto import components: https://go.nuxtjs.dev/config-components
  components: false,

  // Modules for dev and build (recommended): https://go.nuxtjs.dev/config-modules
  buildModules: [
    // https://go.nuxtjs.dev/eslint
    '@nuxtjs/eslint-module',
    // https://go.nuxtjs.dev/stylelint
     '@nuxtjs/stylelint-module',
    '@nuxtjs/svg',
    //'@phoenix-cg/nuxt-esbuild',
    '@nuxtjs/pwa'
  ],

  // Modules: https://go.nuxtjs.dev/config-modules
  modules: [
    'portal-vue/nuxt'
  ],

  vue: {
    config: {
      devtools: true
    }
  },

  router: {
    linkActiveClass: '__active',
    linkExactActiveClass: '__active-exact',
    middleware: ['close-menu', 'reset-modal'],
    parseQuery (query) {
      return require('qs').parse(query)
    },
    stringifyQuery (params) {
      let paramsString = require('qs').stringify(params, { arrayFormat: 'brackets' })
      paramsString = decodeURIComponent(paramsString)
      return paramsString ? `?${paramsString}` : ''
    }
  },
  loading: {
    color: '#F49A11',
    height: '3px'
  },
  pwa: {
    icon: {
      fileName: 'favicon.png'
    },
    manifest: {
      short_name: 'ЖК «Твинс»',
      name: 'ЖК «Твинс»',
      description: '',
      lang: 'ru',
      background_color: '#123140',
      theme_color: '#d08918',
      start_url: ''
    },
    workbox: false
  },

  // Build Configuration: https://go.nuxtjs.dev/config-build
  generate: {
    devtools: false,
    exclude: [
      /^\/catalog/,
      /^\/news/,
      /^\/filters/
    ],
    routes: [
    //  '/catalog',
    //  '/catalog/1',
     // '/catalog/1/1',
     // '/catalog/1/1/pdf-page',
      '/news/',
    //  '/news/1',
    //  '/filters/'
    ]
  },
  build: {
    babel: {
      babelrc: false
    },
    extractCSS: {
      ignoreOrder: true
    },
    transpile: [
      '@phoenix-cg/utils',
      '@phoenix-cg/model',
      'vue-lottie',
      '@phoenix-cg/pcg-alert'
    ],
    postcss: {
      plugins: [
        postcssPresetEnv({
          stage: 0,
          importFrom: [
            './assets/styles/vars.css',
            {
              customMedia: {
                '--min-phone': '(min-width: 640px)',
                '--min-tablet': '(min-width: 900px)',
                '--min-desktop': '(min-width: 1200px)',
                '--min-desktop-lg': '(min-width: 1520px)',
                '--max-phone': '(max-width: 639px)',
                '--max-tablet': '(max-width: 899px)',
                '--max-desktop': '(max-width: 1279px)',
                '--max-desktop-lg': '(max-width: 1519px)',
                '--min-desktop-extra-lg': '(min-width: 1920px)',
                '--hover': '(hover: hover), (-ms-high-contrast: none), (-ms-high-contrast: active)'
              }
            }
          ],
          features: {
            'color-mod-function': { unresolved: 'warn' }
          }
        })
      ]
    }
  }
}
