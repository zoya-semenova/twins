<template>
  <div
    class="v-arrow"
    :class="{
      __blue: blue,
      __right: right
    }"
  >
    <v-slider-arrow
      class="v-arrow_icon"
      width="24"
      height="24"
    />
  </div>
</template>

<script>
import VSliderArrow from '@/assets/svg/slider-arrow.svg?inline'
export default {
  components: {
    VSliderArrow
  },
  props: {
    right: {
      type: Boolean,
      default: false
    },
    blue: {
      type: Boolean,
      default: false
    }
  }
}
</script>

<style lang="postcss">
.v-arrow {
  pointer-events: all;
  width: 46px;
  height: 46px;
  min-width: 46px;
  min-height: 46px;
  display: flex;
  align-items: center;
  justify-content: center;
  background-color: var(--c-white);
  transition: all .3s ease-in-out;
  cursor: pointer;
  opacity: 1;
  &:hover {
    background-color: color-mod(var(--c-white) a(.6));
  }
  &.__blue {
    background-color: var(--c-bg-blue);
    &:hover {
      background-color: color-mod(var(--c-bg-blue) a(.6));
    }
  }
  &.__right {
    transform: rotate(180deg);
  }
  &.__disabled {
    opacity: 0;
  }
}
.v-arrow_icon {
  min-width: 24px;
  min-height: 24px;
}
</style>
