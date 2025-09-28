<template>
  <wrapper class="location" :class="{ '__padding-bottom': !seoTitle }">
    <div ref="content" class="location_content">
      <div class="location_floor-choose-wrap" :class="{__hidden: currentTab && currentTab.id === 1}">
        <floor-choose
          v-if="floorChooseVisible"
          class="location_floor-choose"
          preserve-aspect-ratio="xMidYMid slice"
        />
        <div
          class="location_floor-choose-plan"
          :style="floorImageStyle"
        />
        <div class="location_content_factoids" :class="{__hidden: scrollProgress !== 100}">
          <img src="@/assets/images/factoids.svg">
        </div>
      </div>
      <div class="location_map">
        <img
          ref="map"
          loading="lazy"
          src="@/assets/images/location.webp"
          alt="ЖК «Твинс» находится в жилом районе «Изумрудный бор»"
          class="location_map_img"
          @load="setDimensions"
        >
        <h2 class="location_map_title">
          ЖК «Твинс» находится<br>
          в жилом районе<br>
          «Изумрудный бор»
        </h2>
        <h3 class="location_seo-text">
          ЖК "Твинс" - стильная новостройка рядом с проспектом Космонавтов в микрорайоне Эльмаш
        </h3>
      </div>
      <div class="location_overlay" :class="{__hidden: scrollProgress !== 100}">
        <tabs
          v-model="currentTab"
          :list="tabsList"
          :select-first="false"
        >
          <template #single-tab="{ tab }">
            <p>
              {{ tab.title }}
            </p>
          </template>
        </tabs>
      </div>
      <h1 v-if="seoTitle" class="location_content-title">
        {{ seoTitle }}
      </h1>
    </div>
  </wrapper>
</template>

<script>
import { mapGetters } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import anime from 'animejs'
import FloorChoose from '@/components/Catalog/Visual/FloorChoose/Desktop/FloorChoose'
import { COMPLEX } from '@/store/getters'
import { screenSize } from '@/mixins'

export default {
  components: {
    FloorChoose
  },
  mixins: [screenSize],
  data () {
    return {
      pinCoords: { // coords in percent
        left: 31.13,
        top: 7.63,
        right: 58.45,
        bottom: 73.75
      },
      floorImageDimensions: { // dimensions in px
        top: 0,
        left: 0,
        right: 0,
        bottom: 0
      },
      pinBorder: {
        start: 1400,
        value: 1400
      },
      scrollProgress: 0,
      floorImageScaleTimeline: null,
      isElementInViewport: false,
      tabsList: [
        {
          id: 1,
          title: 'Карта'
        },
        {
          id: 2,
          title: 'Визуальный выбор'
        }
      ],
      currentTab: null
    }
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX
    }),
    visualImage () {
      return getPropFromArray(this.complex.visual.desktop, 'visual', '_name', 'img')
    },
    floorImageStyle () {
      return {
        backgroundImage: `url(${this.visualImage})`,
        borderRadius: `${this.pinBorder.value}px`,
        ...this.floorImageDimensions
      }
    },
    floorChooseVisible () {
      return this.scrollProgress === 100
    },
    isDesktop () {
      return this.$vssWidth >= 900
    },
    seoTitle () {
      return this.complex && this.complex.seoTitle
    }
  },
  methods: {
    __bindEvents () {
      window.addEventListener('scroll', this.handleScroll)
      window.addEventListener('resize', this.handleResize)
    },
    __unbindEvents () {
      window.removeEventListener('scroll', this.handleScroll)
      window.removeEventListener('resize', this.handleResize)
    },
    setObserver () {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          this.isElementInViewport = entry.isIntersecting
        })
      }, { threshold: 0.1 })
      observer.observe(this.$el)
    },
    setDimensions () {
      const mapCoords = this.$refs.map.getBoundingClientRect()
      const {
        width: mapWidth,
        height: mapHeight
      } = mapCoords

      const pinLeft = mapWidth / 100 * this.pinCoords.left
      const pinTop = mapHeight / 100 * this.pinCoords.top
      const pinRight = mapWidth / 100 * this.pinCoords.right
      const pinBottom = mapHeight / 100 * this.pinCoords.bottom

      this.floorImageDimensions = {
        top: `${pinTop}px`,
        right: `${pinRight}px`,
        bottom: `${pinBottom}px`,
        left: `${pinLeft}px`,
        opacity: 1
      }
      this.pinBorder.value = this.pinBorder.start
      this.createAnimation()
      this.handleScroll(true)
    },
    handleResize () {
      this.clearAnimation()
      this.setDimensions()
    },
    handleScroll (forceCalc) {
      if (!this.isDesktop) {
        return
      }
      if (forceCalc || this.isElementInViewport) {
        const containerCoords = this.$el.getBoundingClientRect()
        const contentCoords = this.$refs.content.getBoundingClientRect()
        const paddingBottom = 110
        const endOffset = 300

        const {
          height: containerHeight,
          top: containerViewportTop
        } = containerCoords

        const {
          top: contentTop,
          height: contentHeight
        } = contentCoords
        const containerPageTop = window.scrollY + containerViewportTop
        const contentPageTop = window.scrollY + contentTop - containerPageTop
        const contentEndPosition = containerHeight - contentHeight - paddingBottom - endOffset
        const maxPercent = 100
        let progress = contentPageTop / contentEndPosition * maxPercent
        if (progress > maxPercent) {
          progress = maxPercent
        }
        this.scrollProgress = progress
        if (this.scrollProgress === 100) {
          this.currentTab = this.tabsList[1]
        }
        if (this.floorImageScaleTimeline) {
          this.floorImageScaleTimeline.seek(progress)
        }
      }
    },
    createAnimation () {
      this.floorImageScaleTimeline = anime.timeline({
        easing: 'cubicBezier(.5, .05, .1, .3)',
        autoplay: false
      }).add({
        targets: this.floorImageDimensions,
        top: 0,
        right: 0,
        left: 0,
        bottom: 0,
        duration: 100
      }, 0).add({
        targets: this.pinBorder,
        value: 0,
        duration: 100
      }, 0)
    },
    clearAnimation () {
      anime.remove(this.floorImageScaleTimeline)
    }
  }
}
</script>

<style lang="postcss">
  .location {
    aspect-ratio: 1100 / 1340;
    position: relative;
    z-index: var(--z-content-1);
    display: none;
    & .location_floor-choose {
      z-index: var(--z-content-3);
      position: relative;
    }
    &.__padding-bottom {
      padding-bottom: 100px;
    }
    @media (--min-tablet) {
      display: block;
    }
  }
  .location_content {
    position: sticky;
    top: 100px;
  }
  .location_map {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
  }
  .location_map_title {
    text-align: right;
    position: absolute;
    top: 0;
    right: 0;
    z-index: var(--z-content-1);
  }
  .location_floor-choose-wrap {
    position: relative;
    opacity: 1;
    transition: opacity .3s ease-in-out;
    pointer-events: all;
    z-index: var(--z-content-2);
    &,
    & .visual-pane_image{
      aspect-ratio: 1420 / 800;
    }
    &.__hidden {
      opacity: 0;
      pointer-events: none;
    }
  }
  .location_seo-text {
    position: absolute;
    bottom: 12%;
    left: 0;
    max-width: 440px;
    color: var(--c-main-orange);
  }
  .location_floor-choose-plan {
    background-size: cover;
    background-position: center center;
    background-repeat: no-repeat;
    position: absolute;
    left: 0;
    top: 0;
    z-index: var(--z-content-2);
    border-radius: 50%;
    opacity: 0;
  }
  .location_overlay {
    display: flex;
    pointer-events: none;
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: var(--z-content-4);
    padding: 25px 20px;
    opacity: 1;
    transition: opacity .3s ease-in-out;
    &.__hidden {
      opacity: 0;
      pointer-events: none;
      & .v-tabs {
        pointer-events: none;
      }
    }
    & .v-tabs {
      pointer-events: all;
    }
  }
  .location_content_factoids {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    pointer-events: none;
    z-index: var(--z-content-3);
    padding: 25px 20px;
    display: flex;
    gap: 30px;
    opacity: 1;
    transition: opacity .3s ease-in-out;
    pointer-events: none;
    &.__hidden {
      opacity: 0;
    }
  }
  .location_content-title {
    margin: 100px 0 60px;
  }
</style>
