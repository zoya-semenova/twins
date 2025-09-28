export const routerParams = {
  computed: {
    params () {
      return this.$route.params
    },
    query () {
      return this.$route.query
    }
  }
}
