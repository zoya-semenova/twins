module.exports = {
  root: true,
  env: {
    browser: true,
    node: true
  },
  parserOptions: {
    parser: '@babel/eslint-parser',
    requireConfigFile: false
  },
  extends: [
  //  '@nuxtjs',
    'plugin:nuxt/recommended',
    "eslint:recommended",
  ],
  plugins: [
   // 'promise'
  ],
  // add your custom rules here
  rules: {
    'vue/multi-word-component-names': 'off',
    'vue/no-v-text-v-html-on-component': 'off',
    'arrow-parens': 'off',
    'vue/component-definition-name-casing': 'off',
    'vue/no-v-html': 'off',
    'vue/require-default-prop': 'off',
    'vue/no-template-shadow': 'off',
    // 'vue/html-closing-bracket-newline': ['error', {
    //   singleline: 'never',
    //   multiline: 'always'
    // }],
    // 'vue/max-attributes-per-line': ['warn', {
    //   singleline: {
    //     max: 2
    //   },
    //   multiline: {
    //     max: 1
    //   }
    // }],
    'vue/no-v-text-v-html-on-component': 'off'
  }
}
