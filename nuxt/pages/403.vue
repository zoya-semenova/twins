<template>
  <div class="error page bg-main-blue">
    <v-error status-code="403" />
  </div>
</template>

<script>
import VError from '@/components/VError/VError'
export default {
  components: {
    VError
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/errors/403.tpl'
      }
    ]
  }
}
</script>
