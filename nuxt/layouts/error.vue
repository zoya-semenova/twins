<template>
  <div class="error page bg-main-blue">
    <v-error :status-code="error.statusCode" />
  </div>
</template>

<script>
import VError from '@/components/VError/VError'
export default {
  components: {
    VError
  },
  props: {
    error: {
      type: Object
    }
  }
}
</script>
