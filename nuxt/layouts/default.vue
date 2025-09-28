<template>
  <main class="main">
    <v-header />
    <div class="main_content">
      <Nuxt />
    </div>
    <!--
    <modal-store />
    -->
    <v-footer />
  </main>
</template>

<script>
import VHeader from '@/components/VHeader/VHeader'
import VFooter from '@/components/VFooter/VFooter'
//import ModalStore from '@/components/ModalStore/ModalStore'
export default {
  components: {
    VHeader,
    VFooter,
  //  ModalStore
  }
}
</script>
