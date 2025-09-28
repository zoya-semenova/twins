<script>
import { equals } from 'ramda'
import VFilters from '@phoenix-cg/v-filters'
import componentsMap from './componentsMap'
export default {
  extends: VFilters,
  props: {
    componentsMap: {
      type: Object,
      default: () => componentsMap
    },
    fieldComponentName: {
      type: String,
      default: 'v-field'
    }
  },
  methods: {
    getUrlParams () {
      const params = { ...this.$route.query }
      // clear sort
      for (const name in params) {
        if (name.includes('sort')) {
          delete params[name]
        }
      }
      return params
    },
    setUrlParams (reset) {
      if (this.showParams) {
        const params = this.getUrlParams()

        for (const name in this.filters) {
          let filterValue = this.filters[name]
          if (this.editedFields.includes(name)) {
            if (Array.isArray(filterValue) && filterValue.length > 0) {
              params[name] = filterValue.map(val => val._id || val)
            } else if (filterValue instanceof Object) {
              filterValue = { ...filterValue }
              params[name] = [filterValue._id]
            }
          } else {
            delete params[name]
          }
        }

        const currentParams = this.getUrlParams()
        const newParamsLength = Object.keys(params).length
        if (((newParamsLength && !equals(params, currentParams)) || reset) && !this.humanLink) {
          this.$router.replace({ query: { ...params, ...this.paramsToInclude } })
        }
      }
    }
  }
}
</script>

<style lang="postcss">
</style>
