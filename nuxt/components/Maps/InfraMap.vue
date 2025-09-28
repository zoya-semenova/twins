<template>
  <wrapper>
    <div class="infra-map">
      <infra-map-menu
        v-if="showMenu"
        :map-menu="mapMenu"
        :all-visible="allVisible"
        @toggle-all="toggleAll"
        @toggle="toggleItem"
      />
      <slide-x-left-transition
        v-else
        class="infra-map_menu-wrap"
        group
      >
        <infra-map-menu
          v-if="isOpen"
          key="map"
          :map-menu="mapMenu"
          :all-visible="allVisible"
          @toggle-all="toggleAll"
          @toggle="toggleItem"
        />
        <div
          key="btn"
          class="infra-map_menu_btn"
          @click="toggleMapFilters"
        >
          <div class="infra-map_menu_btn-text">
            <span>
              {{ isOpen ? 'Свернуть' : 'Объекты на карте' }}
            </span>
          </div>
          <div class="infra-map_menu_btn-arrow" :class="{ __open: isOpen }">
            <filter-icon width="24" height="24" />
          </div>
        </div>
      </slide-x-left-transition>
      <infra-map-layout
        v-if="mapOptions"
        v-bind="{
          mapFeatures,
          mapMenu,
          geoObjects,
          mapOptions
        }"
      />
    </div>
  </wrapper>
</template>

<script>
import { mapGetters } from 'vuex'
import { SlideXLeftTransition } from 'vue2-transitions'
import InfraMapLayout from './InfraMapLayout'
import InfraMapMenu from './InfraMapMenu'
import FilterIcon from '@/assets/svg/infra-arrow.svg?inline'
import { screenSize, mapScroll } from '@/mixins/index'
import { OBJECT_LIST, MAP_OPTIONS } from '@/store/Infrastructure/getters'

export default {
  components: {
    InfraMapLayout,
    InfraMapMenu,
    FilterIcon,
    SlideXLeftTransition
  },
  mixins: [screenSize, mapScroll],

  data () {
    return {
      mapMenu: [],
      mapFeatures: {},
      geoObjects: [],
      isOpen: false
    }
  },
  computed: {
    ...mapGetters('Infrastructure', {
      objectList: OBJECT_LIST,
      mapOptions: MAP_OPTIONS
    }),
    isPhone () {
      return this.$vssWidth <= 900
    },
    showMenu () {
      return !this.isPhone
    },
    allVisible () {
      return this.mapMenu.filter(item => !item.show).length === 0
    }
  },
  created () {
    this.startConfiguration()
  },
  methods: {
    startConfiguration () {
      if (this.objectList && this.mapOptions) {
        this.configureMapDetails()
      } else {
        setTimeout(() => this.startConfiguration(), 500)
      }
    },
    configureMapDetails () {
      const {
        features,
        ...restOfObjectList
      } = { ...this.objectList }
      const [mapMenu, _features] = this.reduceFeatures(features)
      this.mapMenu = [
        ...mapMenu
      ]
      this.mapFeatures = {
        ...this.mapFeatures,
        features: _features,
        ...restOfObjectList
      }
    },
    toggleItem (itemId) {
      const item = this.mapMenu.find(item => item.id === itemId)
      item.show = !item.show
    },
    reduceFeatures (arr) {
      return arr.reduce(([mapMenu, features, arrHelper], item) => {
        const {
          id,
          category,
          options: {
            iconImageHref: image,
            ...restOfoptions
          },
          properties
        } = item
        const menuObj = {
          id,
          category,
          image,
          show: true
        }
        const featureObj = {
          ...item,
          id,
          options: {
            ...restOfoptions,
            iconImageHref: ''
          },
          properties: {
            ...properties,
            iconContent: this.iconContent(image, id)
          }
        }
        const _features = [...features, featureObj]
        if (!arrHelper.includes(category)) {
          const _mapMenu = [...mapMenu, menuObj]
          const _arrHelper = [...arrHelper, category]
          return [_mapMenu, _features, _arrHelper]
        }
        const _arrHelper = [...arrHelper, category]
        return [mapMenu, _features, _arrHelper]
      }, [[], [], []])
    },
    iconContent (img, id) {
      const fileName = img?.split('/')
      const className = fileName && fileName[fileName.length - 1].split('.')[0]
      return `<div id="icon-placemark-${id}" class="infra-map_icon ${className}">
        ${className ? `<img src="${img}">` : ''}
        <svg width="32" height="41" viewBox="0 0 32 41" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="32" height="32" fill="#F49A11"/>
          <path d="M0 41V32H9L0 41Z" fill="#F49A11"/>
        </svg>
      </div>`
    },
    toggleAll () {
      const newValue = !this.allVisible
      this.mapMenu.forEach(item => (item.show = newValue))
    },
    toggleMapFilters () {
      this.isOpen = !this.isOpen
    }
  }
}
</script>

<style lang="postcss">
  .infra-map {
    position: relative;
    height: 550px;
    width: 100%;
    @media (--min-phone) {
      height: 700px;
    }
  }
  .infra-map_icon {
    width: 24px;
    height: 30px;
    position: relative;
    & img {
      z-index: var(--z-content-2);
      position: absolute;
      width: 14px;
      height: 14px;
      left: 50%;
      top: 5px;
      transform: translateX(-50%);
    }
  }
  .infra-map_menu-wrap {
    position: absolute;
    pointer-events: none;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    z-index: var(--z-content-2);
    display: flex;
  }
  .infra-map_menu_btn {
    align-self: center;
    display: flex;
    flex-direction: column;
    pointer-events: all;
    width: 48px;
    height: 204px;
    background-color: var(--c-main-blue);
    color: var(--c-white);
    border-left: 1px solid var(--c-blue-95);
    z-index: var(--z-content-2);
  }
  .infra-map_menu_btn-text {
    display: flex;
    justify-content: center;
    align-items: flex-end;
    padding-bottom: 12px;
    flex: 1;
    & span {
      display: block;
      writing-mode: vertical-rl;
      transform: rotate(180deg);
      font-size: 1.4rem;
    }
  }
  .infra-map_menu_btn-arrow {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 48px;
    border-top: 1px solid var(--c-blue-95);
    &.__open {
      transform: scaleX(-1);
    }
  }
  .infra-map_icon {
    width: 32px;
    height: 32px;
    position: relative;
    & img {
      position: absolute;
      width: 16px;
      height: 16px;
      left: 50%;
      top: 50%;
      transform: translate(-50%, -50%);
    }
    &.__complex {
      width: 87px;
      height: 57px;
      & img {
        width: 70px;
        height: 32px;
        transform: none;
        left: 8px;
        top: 8px;
      }
    }
  }
</style>
