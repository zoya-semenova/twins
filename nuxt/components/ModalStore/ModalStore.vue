<template>
  <div>
    <component
      :is="modal"
      v-for="modal in modals"
      :key="modal"
    />
    <portal-target name="modal-container" multiple />
  </div>
</template>

<script>
import * as Modals from '@/components/Modals'
const components = { ...Modals }
export default {
  components,
  computed: {
    modals () {
      return Object.keys(Modals)
    }
  }
}
</script>
