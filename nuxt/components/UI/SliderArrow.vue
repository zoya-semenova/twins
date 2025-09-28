<template>
  <div
    class="slider-arrow"
    :class="{
      __blue: blue,
      __disabled: disabled,
      __left: left
    }"
    @click="handleClick"
  >
    <slider-arrow-icon class="slider-arrow_icon" />
  </div>
</template>

<script>
import SliderArrowIcon from '@/assets/svg/slider-arrow.svg?inline'
export default {
  components: {
    SliderArrowIcon
  },
  props: {
    left: {
      type: Boolean
    },
    disabled: {
      type: Boolean
    },
    blue: {
      type: Boolean
    }
  },
  methods: {
    handleClick () {
      this.$emit('click')
    }
  }
}
</script>

<style lang="postcss">
  .slider-arrow {
    display: inline-flex;
    width: 46px;
    height: 46px;
    cursor: pointer;
    transition: opacity .3s ease-in-out;
    position: absolute;
    justify-content: center;
    align-items: center;
    top: 50%;
    right: 0;
    transform: translateY(-50%);
    background: var(--c-white);
    z-index: var(--z-content-1);
    &.__blue {
      background: var(--c-bg-blue);
    }
    &:hover {
      opacity: .9;
    }
    &.__disabled {
      opacity: .5;
      pointer-events: none;
    }
    &.__left {
      right: auto;
      left: 0;
      transform: translateY(-50%) scaleX(-1);
    }
  }
</style>
