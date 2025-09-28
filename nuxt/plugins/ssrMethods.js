/* eslint-disable nuxt/no-env-in-hooks */
export const ssrMethods = {
  install (Vue) {
    Vue.mixin({
      mounted () {
        if (process.client) {
          this.__bindEvents()
          this.clientMounted()
        }
      },
      created () {
        if (process.client) {
          this.clientCreated()
        }
      },
      activated () {
        if (process.client) {
          this.__bindEvents()
        }
      },
      deactivated () {
        if (process.client) {
          this.__unbindEvents()
        }
      },
      beforeDestroy () {
        if (process.client) {
          this.__unbindEvents()
        }
      },
      methods: {
        __bindEvents () {},
        __unbindEvents () {},
        clientCreated () {},
        clientMounted () {}
      }
    })
  }
}
