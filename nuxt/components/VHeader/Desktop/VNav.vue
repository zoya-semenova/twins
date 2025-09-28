<template>
  <div class="v-nav">
    <div class="v-nav_list-offscreen-wrap">
      <div class="v-nav_list __offscreen">
        <v-nav-item
          v-for="menuItem in list"
          :key="menuItem.id"
          ref="nav"
          :menu-item="menuItem"
        />
        <v-nav-item
          ref="moreEl"
          :menu-item="moreItem"
        />
      </div>
    </div>
    <div class="v-nav_list">
      <v-nav-item
        v-for="menuItem in menuVisible"
        :key="menuItem.id"
        :menu-item="menuItem"
      />
      <v-nav-item
        v-if="menuHidden.length"
        :menu-item="moreItem"
      />
    </div>
  </div>
</template>

<script>
import VNavItem from './VNavItem'
import { screenSize } from '@/mixins'
export default {
  components: {
    VNavItem
  },
  mixins: [screenSize],
  props: {
    list: {
      type: Array
    }
  },
  data () {
    return {
      menuVisible: [],
      menuHidden: []
    }
  },
  computed: {
    moreItem () {
      return {
        id: 'more',
        title: 'Еще',
        subItems: this.menuHidden
      }
    }
  },
  methods: {
    __bindEvents () {
      window.addEventListener('resize', this.processList)
    },
    __unbindEvents () {
      window.removeEventListener('resize', this.processList)
    },
    processList () {
      if (this.$vssWidth < 900) {
        return
      }

      const menuVisible = []
      let menuHidden = []

      const width = this.$el.offsetWidth
      const { offsetWidth: moreElWidth } = this.$refs.moreEl.$el
      const navWidth = width - moreElWidth
      let itemsWidth = 0

      this.list.forEach((menuItem, menuIndex) => {
        const menuEl = this.$refs.nav[menuIndex].$el
        itemsWidth += menuEl.offsetWidth

        if (itemsWidth < navWidth) {
          menuVisible.push(menuItem)
        } else {
          const list = menuItem.subItems || [menuItem]
          menuHidden = [...menuHidden, ...list]
        }

        this.menuVisible = menuVisible
        this.menuHidden = menuHidden
      })
    },
    clientMounted () {
      this.processList()
    }
  }
}
</script>

<style lang="postcss">
  .v-nav {
    flex-grow: 1;
    align-self: stretch;
    position: relative;
  }
  .v-nav_list {
    width: 100%;
    height: 100%;
    display: flex;
    &.__offscreen {
      opacity: 0;
      pointer-events: none;
      overflow: visible;
    }
  }
  .v-nav_list-offscreen-wrap {
    width: 100%;
    overflow: hidden;
    position: absolute;
    left: 0;
    top: 0;
  }
</style>
