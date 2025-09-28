<template>
  <div class="v-field">
    <div
      v-if="title || skeleton"
      class="v-field_title"
      :class="{
        __light: light,
        skeleton: skeleton,
        __invert: skeleton && light
      }"
    >
      <template v-if="title">
        {{ title }}
      </template>
    </div>
    <slot />
    <div
      v-if="skeleton"
      class="v-field_skeleton skeleton"
      :class="{
        __invert: light,
        __small: small
      }"
    />
  </div>
</template>

<script>
export default {
  props: {
    title: {
      type: String
    },
    light: {
      type: Boolean
    },
    small: {
      type: Boolean
    },
    skeleton: {
      type: Boolean,
      default: false
    }
  }
}
</script>

<style lang="postcss">
  .v-field {
    flex-grow: 1;
  }
  .v-field_title {
    color: var(--c-blue-60);
    margin-bottom: .4rem;
    font-size: 1.2rem;
    line-height: 1.4em;
    letter-spacing: 0.02em;
    &.__light {
      color: var(--c-main-blue);
    }
    &.skeleton {
      width: 50px;
      height: 16.8px;
    }
  }
  .v-field_skeleton {
    height: 48px;
    &.__small {
      height: 24px;
    }
  }
</style>
