<template>
  <div
    class="burger-toggle"
    :class="{ __open: value }"
    @click="toggleBurger"
  >
    <div class="burger-toggle-wrap">
      <span />
      <span />
      <span />
    </div>
    <div class="burger-toggle-cross">
      <span />
      <span />
    </div>
  </div>
</template>

<script>
export default {
  props: {
    value: {
      type: Boolean
    }
  },
  methods: {
    toggleBurger () {
      this.$emit('toggle', !this.value)
    }
  }
}
</script>

<style lang="postcss">
.burger-toggle {
  width: 20px;
  height: 24px;
  position: relative;
  cursor: pointer;
  & .burger-toggle-wrap {
    position: absolute;
    padding-top: 4px;
    & span {
      width: 20px;
      height: 2px;
      display: flex;
      flex-direction: column;
      align-items: center;
      &:nth-child(1) {
        transition-delay: 0.5s;
        margin-bottom: 4px;
      }
      &:nth-child(2) {
        transition-delay: 0.625s;
        margin-bottom: 4px;
      }
      &:nth-child(3) {
        transition-delay: 0.75s;
      }
    }
  }
  & .burger-toggle-cross {
    position: absolute;
    height: 18px;
    width: 18px;
    top: 3px;
    left: 2px;
    & span {
      position: absolute;
      top: 0;
      transform-origin: top left;
      &:nth-child(1) {
        right: 0;
        height: 0%;
        width: 2px;
        transform: rotate(45deg);
        transition-delay: s;
      }
      &:nth-child(2) {
        left: .5px;
        width: 0%;
        height: 2px;
        transform: rotate(45deg);
        transition-delay: 0.25s;
      }
    }
  }
  &.__open {
    & .burger-toggle-wrap {
      & span {
        width: 0%;
        &:nth-child(1) {
          transition-delay: 0s;
        }
        &:nth-child(2) {
          transition-delay: 0.125s;
        }
        &:nth-child(3) {
          transition-delay: 0.25s;
        }
      }
    }
    & .burger-toggle-cross {
      & span {
        &:nth-child(1) {
          height: 133%;
          transition-delay: 0.625s;
        }
        &:nth-child(2) {
          width: 133%;
          transition-delay: 0.375s;
        }
      }
    }
  }
  & span {
    display: block;
    background: var(--c-white);
    transition: 0.25s ease-in-out;
    box-sizing: border-box;
  }
}
</style>
