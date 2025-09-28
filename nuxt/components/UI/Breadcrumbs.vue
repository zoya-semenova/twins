<template>
  <div class="breadcrumbs" :class="{ __light: light }">
    <nuxt-link to="/" class="link breadcrumbs_item small-text">
      Главная
    </nuxt-link>
    <template v-if="list">
      <nuxt-link
        v-for="crumb in list"
        :key="crumb.link"
        :to="crumb"
        class="link breadcrumbs_item small-text"
      >
        {{ crumb.title }}
      </nuxt-link>
    </template>
    <template v-else>
      <div
        v-for="index in skeletonCount"
        :key="`skel-${index}`"
        class="breadcrumbs_item skeleton"
        :class="{
          __invert: light,
          __contrast: !light
        }"
      />
    </template>
  </div>
</template>

<script>
export default {
  props: {
    list: {
      type: Array
    },
    light: {
      type: Boolean
    },
    skeletonCount: {
      type: Number,
      default: 1
    }
  }
}
</script>

<style lang="postcss">
  .breadcrumbs {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 24px;
    overflow: hidden;
    &.__light {
      & .breadcrumbs_item {
        color: var(--c-white);
        &:before {
          background: var(--c-blue-95);
        }
        &:last-child {
          color: var(--c-blue-60);
        }
      }
    }
  }
  .breadcrumbs_item {
    position: relative;
    color: var(--c-main-blue);
    font-weight: var(--w-medium);
    &:first-letter {
      text-transform: capitalize;
    }
    &:before {
      content: '';
      display: inline-block;
      position: absolute;
      width: 4px;
      height: 4px;
      left: -12px;
      top: 50%;
      margin-top: -2px;
      background: var(--c-blue-60);
    }
    &:first-child {
      &:before {
        display: none;
      }
    }
    &:last-child {
      color: var(--c-blue-60);
    }
    &.skeleton {
      width: 50px;
      height: 16.8px;
    }
    &:hover {
      text-decoration: underline;
    }
  }
</style>
