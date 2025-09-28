<template>
  <div class="v-nav-item" :class="{ __sub: menuItem.subItems }">
    <component
      :is="getTag(menuItem)"
      :to="menuItem.link"
      :href="menuItem.link"
      class="v-nav-item_head"
    >
      {{ menuItem.title }}
      <img
        v-if="menuItem.subItems"
        loading="lazy"
        src="@/assets/images/arrow-down.svg"
        class="v-nav-item_head_arrow"
      >
    </component>
    <div v-if="menuItem.subItems" class="v-nav-item_sub-list">
      <component
        :is="getTag(subItem)"
        v-for="subItem in menuItem.subItems"
        :key="subItem.id"
        class="v-nav-item_sub-list_item"
        :to="subItem.link"
        :href="subItem.link"
      >
        {{ subItem.title }}
      </component>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    menuItem: {
      type: Object
    }
  },
  methods: {
    getTag (item) {
      let tag = 'nuxt-link'
      if (item.subItems || !item.link) {
        tag = 'span'
      }
      if (item.external) {
        tag = 'a'
      }
      return tag
    }
  }
}
</script>

<style lang="postcss">
  .v-nav-item {
    position: relative;
    flex-shrink: 0;
    &:hover {
      & .v-nav-item_head {
        background: var(--c-dark-blue);
        color: var(--c-main-orange);
      }
      & .v-nav-item_head_arrow {
        transform: rotate(90deg);
      }
      & .v-nav-item_sub-list {
        opacity: 1;
        pointer-events: all;
      }
    }
  }
  .v-nav-item_head {
    height: 100%;
    background: transparent;
    padding: 0 16px;
    font-size: 1.4rem;
    display: flex;
    align-items: center;
    transition: background .3s ease-in-out;
    text-decoration: none;
    color: var(--c-white);
    cursor: pointer;
  }
  .v-nav-item_head_arrow {
    width: 24px;
    height: 24px;
    transition: transform .3s ease-in-out;
  }
  .v-nav-item_sub-list {
    position: absolute;
    top: 100%;
    left: 0;
    opacity: 0;
    transition: opacity .3s ease-in-out;
    pointer-events: none;
    min-width: 100%;
    background: var(--c-dark-blue);
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.25);
    padding-bottom: 8px;
  }
  .v-nav-item_sub-list_item {
    padding: 8px 16px;
    font-size: 1.4rem;
    line-height: 1.6em;
    color: var(--c-white);
    text-decoration: none;
    display: block;
    &:hover {
      color: var(--c-main-orange);
    }
  }
</style>
