<template>
  <div class="promo-tag h4">
    <slot>
      Акция
    </slot>
  </div>
</template>

<script>
export default {

}
</script>

<style lang="postcss">
  .promo-tag {
    background: var(--c-main-blue);
    color: var(--c-white);
    line-height: 35px;
    padding: 0 16px;
  }
</style>
