<template>
  <div class="v-slider-image-card">
    <img
      loading="lazy"
      class="v-slider-image-card_image"
      :src="imageData.image"
    >
    <h4
      class="v-slider-image-card_title __inline"
      v-html="imageData.title"
    />
  </div>
</template>

<script>
export default {
  props: {
    imageData: {
      type: Object,
      required: true
    }
  }
}
</script>

<style lang="postcss">
.v-slider-image-card {
  margin: 0 20px;
  position: relative;
  width: calc(100% - 100px);
  padding: 8px;
  height: 100%;
  @media (--min-phone) {
    padding: 24px;
  }
  @media (--min-tablet) {
    width: 100%;
    margin: 0;
  }
  &:after {
    content: '';
    display: block;
    padding-bottom: 110%;
    @media (--min-phone) {
      padding-bottom: 65%;
    }
    @media (--min-tablet) {
      padding-bottom: 70%;
    }
    @media (--min-desktop-lg) {
      padding-bottom: 55%;
    }
  }
}
.v-slider-image-card_image {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}
</style>
