<template>
  <div class="calculator-chars">
    <div class="small-text" v-html="item.title" />
    <h4 v-html="item.value" />
  </div>
</template>

<script>
export default {
  props: {
    item: Object
  }
}
</script>

<style lang="postcss">
.calculator-chars {
  & .small-text {
    color: var(--c-blue-60);
  }
  & span {
    color: var(--c-blue-60);
  }
}
</style>
