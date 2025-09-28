<template>
  <div class="infra-map-menu">
    <div class="infra-map-menu-wrap">
      <div class="infra-map-menu-title p __bold">
        Выберите, что хотите увидеть на карте
      </div>
      <div class="infra-map-menu_item" :class="{ __active: allVisible }">
        <v-toggle
          is-all
          :value="allVisible"
          @toggle="toggleAll"
        >
          Все
        </v-toggle>
      </div>
      <div
        v-for="item in mapMenu"
        :key="item.id"
        class="infra-map-menu_item"
        :class="{ __active: item.show }"
      >
        <v-toggle
          :icon="item.image"
          :value="item.show"
          @toggle="handleItemClick(item.id)"
        >
          {{ item.category }}
        </v-toggle>
      </div>
    </div>
  </div>
</template>

<script>
import { VToggle } from '@/components/UI'

export default {
  components: {
    VToggle
  },
  props: {
    mapMenu: {
      type: Array,
      default: () => []
    },
    allVisible: {
      type: Boolean,
      default: true
    },
    isMobile: {
      type: Boolean,
      default: false
    }
  },
  methods: {
    toggleAll () {
      this.$emit('toggle-all')
    },
    handleItemClick (itemId) {
      this.$emit('toggle', itemId)
    }
  }
}
</script>

<style lang="postcss">
.infra-map-menu {
  pointer-events: all;
  z-index: var(--z-content-2);
  overflow-y: auto;
  @media (--min-tablet) {
    position: absolute;
    display: flex;
    top: 30px;
    left: 30px;
    bottom: 30px;
  }
}
.infra-map-menu-wrap {
  height: 100%;
  width: 204px;
  padding: 2.4rem 2rem;
  background-color: var(--c-main-blue);
  color: var(--c-blue-60);
  font-size: 1.4rem;
  @media (--min-tablet) {
    width: 310px;
    padding: 4rem;
  }
}
.infra-map-menu-title {
  display: none;
  @media (--min-tablet) {
    display: block;
    color: var(--c-white);
    margin-bottom: 2.8rem;
  }
}
.infra-map-menu_btn {
  position: relative;
  display: flex;
  align-items: center;
  width: 48px;
  height: 100%;
}

.infra-map-menu_item {
  &.__active {
    color: var(--c-white);
  }
  &:hover {
    color: var(--c-white);
    & .toggle_square {
      background: var(--c-blue-60);
    }
  }
  &:not(:last-child) {
    margin-bottom: 2rem;
  }
}

.infra-map-menu_close {
  width: 100%;
  height: 204px;
}
</style>
