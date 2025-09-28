<template>
  <menu-container class="v-menu" :pose="pose">
    <div
      v-for="menuItem in list"
      :key="menuItem.id"
      class="v-menu_item"
      :class="{ __active: isActive(menuItem) }"
      @click="handleItemClick(menuItem)"
    >
      <component
        :is="getTag(menuItem)"
        class="v-menu_item_head h4 link"
        :to="menuItem.link"
        :href="menuItem.link"
      >
        <div class="v-menu_item_head_title">
          <menu-item-title class="v-menu_item_head_title_inner">
            {{ menuItem.title }}
            <img
              v-if="menuItem.subItems"
              loading="lazy"
              src="@/assets/images/arrow-down.svg"
              class="v-menu_item_head_arrow"
            >
          </menu-item-title>
        </div>
      </component>
      <collapse-transition v-if="menuItem.subItems">
        <div v-if="isActive(menuItem)" class="v-menu_item_sub_wrapper">
          <div class="v-menu_item_sub">
            <component
              :is="getTag(subItem)"
              v-for="subItem in menuItem.subItems"
              :key="subItem.id"
              :to="subItem.link"
              :href="subItem.link"
              class="v-menu_item_sub_item p link"
            >
              {{ subItem.title }}
            </component>
          </div>
        </div>
      </collapse-transition>
    </div>
  </menu-container>
</template>

<script>
import { CollapseTransition } from 'vue2-transitions'
import pose from 'vue-pose'
import { animateComponent } from '@/mixins'
import { revealYUp } from '@/animations'

export default {
  components: {
    CollapseTransition,
    MenuContainer: pose.div({ visible: { staggerChildren: 50 } }),
    MenuItemTitle: pose.div(revealYUp({ duration: 600 }))
  },
  mixins: [animateComponent],
  props: {
    list: {
      type: Array
    }
  },
  data () {
    return {
      currentItem: null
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
    },
    isActive (menuItem) {
      return menuItem.id === this.currentItem?.id
    },
    handleItemClick (menuItem) {
      this.currentItem = this.isActive(menuItem)
        ? null
        : menuItem
    }
  }
}
</script>

<style lang="postcss">
  .v-menu {
    /* header height */
    height: calc(100vh - 50px);
    width: 90%;
    max-width: 370px;
    padding: 22px 0;
    position: fixed;
    background: var(--c-dark-blue);
    right: 0;
    top: 50px;
    color: var(--c-white);
  }
  .v-menu_item {
    padding: 12px 32px;
    display: block;
    &.__active {
      color: var(--c-main-orange);
      & .v-menu_item_head_arrow {
        transform: rotate(90deg);
      }
    }
  }
  .v-menu_item_head {
    color: currentColor;
  }
  .v-menu_item_head_title {
    overflow: hidden;
  }
  .v-menu_item_head_title_inner {
    display: flex;
    align-items: center;
  }
  .v-menu_item_sub {
    padding: 6px 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  .v-menu_item_sub_item {
    padding: 6px 20px;
    color: var(--c-white);
  }
  .v-menu_item_head_arrow {
    transition: transform .3s ease-in-out;
  }
</style>
