<template>
  <div v-if="item" class="news-dates">
    <div class="news-dates_publish small-text">
      {{ item.date }}
    </div>
    <div v-if="item.promo" class="news-dates_due small-text __bold">

    </div>
  </div>
  <div v-else class="news-dates">
    <div class="news-dates_publish skeleton __invert" />
  </div>
</template>

<script>
export default {
  props: {
    item: {
      type: Object
    }
  }
}
</script>

<style lang="postcss">
  .news-dates {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
  }
  .news-dates_publish {
    &.skeleton {
      width: 100px;
      height: 16.8px;
    }
  }
</style>
