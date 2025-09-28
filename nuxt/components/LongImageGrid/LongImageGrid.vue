<template>
  <div class="long-image-grid">
    <image-grid-item
      v-for="(factoid, index) in data"
      :key="factoid.id"
      :index="index"
      :factoid="factoid"
      :is-animate="isAnimate"
    />
  </div>
</template>

<script>
import ImageGridItem from './ImageGridItem'
export default {
  components: {
    ImageGridItem
  },
  props: {
    data: {
      type: Array
    },
    isAnimate: {
      type: Boolean
    }
  }
}
</script>

<style lang="postcss">
.long-image-grid {
  display: flex;
  flex-direction: column;
  gap: 80px;
  padding: 40px 0 80px;
  @media (--min-tablet) {
    padding: 100px 0 200px;
    gap: 200px;
  }
}
</style>
