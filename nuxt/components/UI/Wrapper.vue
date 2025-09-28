<template>
  <div class="wrapper">
    <slot />
  </div>
</template>

<style lang="postcss">
  .wrapper {
    padding: 0 2rem 0;
    @media (--min-desktop) {
      padding: 0;
      width: 1100px;
      margin: 0 auto;
    }
    @media (--min-desktop-lg) {
      width: 1420px;
    }
  }
</style>
