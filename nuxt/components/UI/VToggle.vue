<template>
  <label
    class="toggle"
    :class="{ __active: value }"
    @click="handleToggle"
  >
    <span class="toggle_square">
      <img
        v-if="icon"
        loading="lazy"
        :src="icon"
      >
      <img
        v-else
        loading="lazy"
        src="@/assets/svg/check.svg"
      >
    </span>
    <span>
      <slot />
    </span>
  </label>
</template>

<script>
export default {
  props: {
    icon: { type: String },
    value: { type: Boolean, default: true }
  },
  methods: {
    handleToggle () {
      this.$emit('toggle')
    }
  }
}
</script>

<style lang="postcss">
.toggle {
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 16px;

  &:not(.__active) {
    & .toggle_square {
      background-color: var(--c-blue-95);
    }
  }
}

.toggle_square {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 32px;
  height: 32px;
  background-color: var(--c-main-orange);
  transition: background-color .3s ease-in-out;
}
</style>
