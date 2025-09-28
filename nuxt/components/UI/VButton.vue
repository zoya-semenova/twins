<template>
  <component
    :is="tag"
    :to="to"
    :href="href"
    class="v-button"
    :disabled="disabled"
    :target="target"
    :class="[
      {
        __thin: thin,
        __full: full,
        __orange: orange,
        __blue: blue,
        '__blue-light': blueLight,
        __white: white,
        __transparent: transparent,
        __disabled: disabled
      },
      `__hover-${hover}`
    ]"
    @click="$emit('click')"
  >
    <slot />
  </component>
</template>

<script>
export default {
  props: {
    orange: {
      type: Boolean
    },
    blue: {
      type: Boolean
    },
    blueLight: {
      type: Boolean
    },
    white: {
      type: Boolean
    },
    transparent: {
      type: Boolean
    },
    hover: {
      type: String,
      default: 'blue' // orange | blue | white | transparent
    },
    disabled: {
      type: Boolean
    },
    thin: {
      type: Boolean
    },
    full: {
      type: Boolean
    },
    href: {
      type: String
    },
    to: {
      type: [String, Object]
    },
    icon: {
      type: String
    },
    target: {
      type: String
    }
  },
  computed: {
    tag () {
      let tag = 'button'
      if (this.href || this.to) {
        tag = this.href ? 'a' : 'nuxt-link'
      }
      return tag
    }
  }
}
</script>

<style lang="postcss">
  .v-button {
    height: 46px;
    display: inline-flex;
    gap: 8px;
    padding: 0 24px;
    align-items: center;
    transition: all .3s ease-in-out;
    border: none;
    cursor: pointer;
    text-decoration: none;
    font-weight: var(--w-bold);
    font-size: 1.4rem;
    border: 1px solid;
    justify-content: center;
    &.__thin {
      height: 40px;
    }
    &.__full {
      width: 100%;
      justify-content: center;
    }
    &.__orange {
      background: var(--c-main-orange);
      color: var(--c-main-blue);
      border-color: var(--c-main-orange);
    }
    &.__blue {
      background: var(--c-main-blue);
      color: var(--c-white);
      border-color: var(--c-main-blue);
    }
    &.__blue-light {
      background: var(--c-blue-95);
      color: var(--c-white);
      border-color: var(--c-blue-95);
    }
    &.__white {
      background: var(--c-white);
      color: var(--c-main-blue);
      border-color: var(--c-white);
    }
    &.__transparent {
      background: transparent;
      color: currentColor;
      border-color: currentColor;
    }
    &.__disabled {
      opacity: .2;
      pointer-events: none;
    }
    &:hover {
      transition-duration: .1s;
      &.__hover-orange {
        background: var(--c-main-orange);
        color: var(--c-white);
        border-color: var(--c-main-orange);
      }
      &.__hover-blue {
        background: var(--c-main-blue);
        color: var(--c-white);
        border-color: var(--c-main-blue);
      }
      &.__hover-white {
        background: var(--c-white);
        color: var(--c-main-blue);
        border-color: var(--c-white);
      }
      &.__hover-transparent {
        background: transparent;
        color: currentColor;
        border-color: currentColor;
      }
    }
    &.skeleton {
      border: none;
    }
  }
</style>
