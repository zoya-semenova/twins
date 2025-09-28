<template>
  <div class="content-grid" :class="[contentType && `__${contentType}`]">
    <slot />
  </div>
</template>

<script>
export default {
  props: {
    contentType: {
      type: String
    }
  }
}
</script>

<style lang="postcss">
  .content-grid {
    display: grid;
    grid-template-columns: 1fr;
    gap: 40px;
    flex-grow: 1;
    @media (--min-phone) {
      grid-template-columns: 1fr 1fr;
    }
    @media (--min-tablet) {
      grid-template-columns: 1fr 1fr 1fr;
    }
    @media (--min-desktop-lg) {
      grid-template-columns: 1fr 1fr 1fr 1fr;
    }
    &.__commerce {
      display: grid;
      grid-template-columns: 1fr;
      gap: 20px;
      @media (--min-phone) {
        grid-template-columns: 1fr 1fr;
      }
      @media (--min-tablet) {
        max-width: 800px;
        grid-template-columns: 1fr 1fr 1fr;
      }
      @media (--min-desktop-lg) {
        max-width: 1055px;
        gap: 40px;
      }
    }
    &.__parking {
      display: grid;
      grid-template-columns: 1fr;
      gap: 40px;
      @media (--min-phone) {
        grid-template-columns: 1fr 1fr;
      }
      @media (--min-tablet) {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
      }
    }
    &.__storerooms {
      display: grid;
      grid-template-columns: 1fr;
      gap: 40px;
      @media (--min-phone) {
        grid-template-columns: 1fr 1fr;
      }
      @media (--min-tablet) {
        display: flex;
        flex-direction: column;
        gap: 4px;
        flex: 1;
      }
    }
  }
</style>
