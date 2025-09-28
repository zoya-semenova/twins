<template>
  <div
    v-if="streets"
    class="v-streets small-text"
  >
    <div
      v-for="(street, streetKey) in streets"
      :key="streetKey"
      :class="[`__${streetKey}`]"
      class="v-streets_street"
    >
      {{ street }}
    </div>
  </div>
  <div
    v-else
    class="v-streets"
  >
    <div
      v-for="(street, streetKey) in skeletonStreets"
      :key="streetKey"
      :class="[`__${streetKey}`]"
      class="v-streets_street skeleton __invert"
    />
  </div>
</template>

<script>
export default {
  props: {
    streets: {
      type: Object
    },
    light: {
      type: Boolean
    }
  },
  data () {
    return {
      skeletonStreets: { top: '', bottom: '', left: '', right: '' }
    }
  }
}
</script>

<style lang="postcss">
.v-streets {
  position: absolute;
  top: 0;
  right: 0;
  left: 0;
  bottom: 0;
  pointer-events: none;
  color: var(--c-blue-60);
}
.v-streets_street {
  position: absolute;
  color: currentColor;
  font-size: 1rem;
  white-space: nowrap;
  font-weight: var(--w-regular);
  &.__top {
    top: 0;
    left: 50%;
    transform: translateX(-50%);
  }
  &.__right {
    right: 0;
    top: 50%;
    transform: translateX(50%) rotate(90deg) translateY(50%);
  }
  &.__bottom {
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
  }
  &.__left {
    left: 0;
    top: 50%;
    transform: translateX(-50%) rotate(-90deg) translateY(50%);
  }
  &.skeleton {
    width: 98px;
    height: 8px;
  }
}
</style>
