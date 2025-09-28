<template>
  <div
    v-if="item"
    class="spoiler"
    :class="{ __active: active }"
  >
    <div class="spoiler_head" @click="handleClick">
      <slot name="head" :head="{ ...item }" />
      <arrow-icon class="spoiler_head-icon" :class="{ __active: active }" />
    </div>
    <collapse-transition>
      <div v-if="active">
        <div class="spoiler_body">
          <slot name="body" :body="{ ...item }" />
        </div>
      </div>
    </collapse-transition>
  </div>
  <div v-else class="spoiler skeleton">
    <div class="spoiler_head skeleton __contrast __no-anim">
      <div class="spoiler_title skeleton __invert" />
    </div>
  </div>
</template>

<script>
import { CollapseTransition } from 'vue2-transitions'
import ArrowIcon from '@/assets/svg/spoiler-arrow.svg?inline'
export default {
  components: {
    CollapseTransition,
    ArrowIcon
  },
  props: {
    item: Object,
    active: Boolean
  },
  methods: {
    handleClick () {
      this.$emit('spoiler-click', this.item)
    }
  }
}
</script>

<style lang="postcss">
.spoiler {
  background: var(--c-white);
  transition: background .123s ease-in;
  &.skeleton {
    width: 100%;
    height: 122px;
  }
  &:not(.__active):hover {
    background: color-mod(var(--c-white) a(60%));
    & .spoiler_head-icon {
      color: var(--c-main-orange);
    }
  }
}
.spoiler_head {
  padding: 2rem;
  display: flex;
  justify-content: space-between;
  cursor: pointer;
  &.skeleton {
    height: 100%;
  }
  @media (--min-tablet) {
    padding: 3rem;
    gap: 20px;
  }
}
.spoiler_title {
  &.skeleton {
    width: 80%;
    height: 32px;
  }
}
.spoiler_body {
  border-top: 1px solid var(--c-bg-blue);
  padding: 3rem 3rem 6rem;
}
.spoiler_head-icon {
  flex-shrink: 0;
  color: var(--c-dark-blue);
  transition:
    transform .123s ease-in,
    color .123s ease-in;
  &.__active {
    color: var(--c-main-orange);
    transform: rotate(90deg);
  }
}
</style>
