<template>
  <header class="v-header">
    <v-header-desktop />
    <v-header-mobile />
  </header>
</template>

<script>
import VHeaderDesktop from './Desktop/VHeaderDesktop'
import VHeaderMobile from './Mobile/VHeaderMobile'
export default {
  components: {
    VHeaderDesktop,
    VHeaderMobile
  }
}
</script>

<style lang="postcss">
  .v-header {
    position: sticky;
    top: 0;
    z-index: var(--z-header-1);
  }
</style>
