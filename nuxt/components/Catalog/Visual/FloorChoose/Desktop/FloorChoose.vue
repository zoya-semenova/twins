<template>
  <div class="floor-choose">
    <div
      v-if="floorsAvailable.length === 0"
      class="floor-choose_no-flats"
    >
      <wrapper>
        <no-flats-notice-floor />
      </wrapper>
    </div>
    <visual-pane
      class="floor-choose_pane"
      :visual="complex.visual"
      :visual-objects="floors"
      name="visual"
      :preserve-aspect-ratio="preserveAspectRatio"
      use-fade
    >
      <template #visual-object="{ object: floor }">
        <component
          :is="isFloorActive(floor) ? 'nuxt-link' : 'g'"
          :to="floor.link"
          class="floor-choose-path"
          :class="{
            __disabled: !isFloorActive(floor)
          }"
          @mouseenter.native="setCurrentFloor(floor, $event)"
          @mouseleave.native="queueResetFloor"
          v-html="floor.visualInfo.path"
        />
      </template>
    </visual-pane>
    <div
      class="floor-choose_notice"
      :class="{ __hide: turnNoticeHidden }"
    >
      <floor-choose-notice class="floor-choose_notice_svg" />
    </div>
    <floor-popup
      v-if="currentFloor"
      ref="offscreenPopup"
      :floor="currentFloor"
      offscreen
      @updated="setFloorPopupCoords"
    />
    <fade-transition>
      <floor-popup
        v-if="currentFloor && floorPopupCoords"
        ref="offscreenPopup"
        :floor="currentFloor"
        :style="floorPopupCoords"
      />
    </fade-transition>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { FadeTransition } from 'vue2-transitions'
import { getPropFromArray } from '@phoenix-cg/utils'
import NoFlatsNoticeFloor from '../Common/NoFlatsNoticeFloor'
import FloorPopup from './FloorPopup'
import { COMPLEX, SECTIONS } from '@/store/getters'
import VisualPane from '@/components/Catalog/Visual/VisualPane'
import FloorChooseNotice from '@/assets/svg/floor-choose-notice.svg?inline'

export default {
  components: {
    VisualPane,
    FloorPopup,
    FadeTransition,
    FloorChooseNotice,
    NoFlatsNoticeFloor
  },
  props: {
    preserveAspectRatio: {
      type: String
    }
  },
  data () {
    return {
      currentFloor: null,
      floorPopupCoords: null,
      floorTarget: null,
      containerHeight: 0,
      hidePopup: true,
      hidePopupTimeoutId: null,
      hidePopupTimeout: 1000,
      debug: false,
      pointsOnPath: null,
      turnNoticeHidden: false,
      turnNoticeHideTimeout: 5000
    }
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX,
      sections: SECTIONS
    }),
    floors () {
      return this.sections.reduce((acc, section) => {
        return [...acc, ...section.floor]
      }, [])
    },
    floorsAvailable () {
      return this.floors.filter(floor => {
        return floor.premise.some(premise => premise.count > 0)
      })
    },
    visualScale () {
      const visualViewbox = getPropFromArray(this.complex.visual.desktop, 'visual', '_name', 'viewBox')
      const visualHeight = +visualViewbox.split(' ')[3]
      return this.containerHeight / visualHeight
    }
  },
  methods: {
    clientMounted () {
      this.updateVisualData()
      const { pointsOnPath } = require('points-on-path')
      this.pointsOnPath = pointsOnPath
      this.queueHideNotice()
    },
    __bindEvents () {
      window.addEventListener('resize', this.updateVisualData)
    },
    __unbindEvents () {
      window.removeEventListener('resize', this.updateVisualData)
    },
    isFloorActive (floor) {
      return floor.premise.some(premise => premise.count > 0)
    },
    setCurrentFloor (floor, { target }) {
      this.hidePopup = false
      this.floorTarget = target
      this.currentFloor = floor
    },
    updateVisualData () {
      this.setContainerHeight()
      this.setFloorPopupCoords()
    },
    setContainerHeight () {
      this.containerHeight = this.$el.offsetHeight
    },
    queueHideNotice () {
      setTimeout(() => {
        this.turnNoticeHidden = true
      }, this.turnNoticeHideTimeout)
    },
    queueResetFloor () {
      this.hidePopup = true
      clearTimeout(this.hidePopupTimeoutId)

      this.hidePopupTimeoutId = setTimeout(this.resetFloor, this.hidePopupTimeout)
    },
    resetFloor () {
      if (this.hidePopup && !this.debug) {
        this.currentFloor = null
        this.floorPopupCoords = null
        this.floorTarget = null
      }
    },
    setFloorPopupCoords () {
      const target = this.floorTarget
      const floor = this.currentFloor

      if (target && floor) {
        const containerRect = this.$el.getBoundingClientRect()
        const floorRect = target.getBoundingClientRect()

        const {
          left: containerLeft,
          top: containerTop,
          width: containerWidth
        } = containerRect

        const {
          top: floorTop,
          left: floorLeft,
          width: floorWidth,
          height: floorHeight
        } = floorRect

        const {
          offsetWidth: popupWidth,
          offsetHeight: popupHeight
        } = this.$refs.offscreenPopup.$el
        const popupHeightMiddle = popupHeight / 2

        const padding = 10 // Отступ от подсветки
        const boundaryPadding = 10 // Отступ от границ вьюпорта/элемента
        const rightBoundary = containerWidth - boundaryPadding
        const viewportBottomBoundary = window.innerHeight - boundaryPadding - containerTop

        const floorToContainerLeftPos = floorLeft - containerLeft
        const floorToContainerRightPos = floorToContainerLeftPos + floorWidth
        const floorToContainerTopPos = floorTop - containerTop

        let top = 0
        let left = 0
        const realPath = target.querySelector('[d]')

        if (realPath) {
          // Вычисление середины левого и правого ребра подсветки
          const [pathPoints] = this.pointsOnPath(realPath.getAttribute('d'))

          const sortedXPoints = pathPoints.sort((a, b) => a[0] - b[0])
          const [firstEdgePoint, secondEdgePoint] = sortedXPoints
          sortedXPoints.reverse()
          const [lastEdgePoint, beforeLastEdgePoint] = sortedXPoints

          const pathLeftEdgeTop = Math.min(firstEdgePoint[1], secondEdgePoint[1])
          const pathLeftEdgeBottom = Math.max(firstEdgePoint[1], secondEdgePoint[1])
          const pathLeftEdgeMiddle = pathLeftEdgeTop + (pathLeftEdgeBottom - pathLeftEdgeTop) / 2

          const pathRightEdgeTop = Math.min(lastEdgePoint[1], beforeLastEdgePoint[1])
          const pathRightEdgeBottom = Math.max(lastEdgePoint[1], beforeLastEdgePoint[1])
          const pathRightEdgeMiddle = pathRightEdgeTop + (pathRightEdgeBottom - pathRightEdgeTop) / 2

          left = floorToContainerRightPos + padding

          let floorEdgeMiddle = pathRightEdgeMiddle

          if (left + popupWidth >= rightBoundary) {
            left = floorToContainerLeftPos - popupWidth - padding
            floorEdgeMiddle = pathLeftEdgeMiddle
          }

          floorEdgeMiddle *= this.visualScale

          top = floorEdgeMiddle - popupHeightMiddle

          const popupBottomPosition = top + popupHeightMiddle

          if (popupBottomPosition >= viewportBottomBoundary) {
            const bottomOverflow = popupBottomPosition - viewportBottomBoundary
            top -= bottomOverflow
          }
        } else {
          left = floorToContainerLeftPos + padding

          if (left + popupWidth >= rightBoundary) {
            left = floorToContainerLeftPos - popupWidth - padding
          }

          const floorMiddle = floorToContainerTopPos + floorHeight / 2

          top = floorMiddle - popupHeightMiddle

          const popupBottomPosition = top + popupHeightMiddle

          if (popupBottomPosition >= viewportBottomBoundary) {
            const bottomOverflow = popupBottomPosition - viewportBottomBoundary
            top -= bottomOverflow
          }
        }

        this.floorPopupCoords = {
          top: `${top}px`,
          left: `${left}px`
        }
      }
    }
  }
}
</script>

<style lang="postcss">
  .floor-choose {
    position: relative;
    flex-grow: 1;
    flex-direction: column;
    display: none;
    @media (--min-tablet) {
      display: flex;
    }
  }
  .floor-choose_pane {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    & .visual-pane_image {
      flex-grow: 1;
      object-fit: cover;
    }
    & .visual-pane_svg {
      height: 100%;
    }
  }
  .floor-choose_no-flats {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    padding-top: 40px;
    z-index: var(--z-content-1);
  }
  .floor-choose_notice {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: var(--z-content-1);
    pointer-events: none;
    &.__hide {
      & .floor-choose_notice-text {
        opacity: 1;
        animation: fadeOut .5s 1.5s ease-in-out forwards;
      }
      & .floor-choose_notice-arrows {
        opacity: 1;
        animation: fadeOut .5s 1s ease-in-out forwards;
      }
    }
  }
  .floor-choose_notice-text {
    opacity: 0;
    animation: fadeIn 1s 1s ease-in-out forwards;
  }
  .floor-choose_notice-arrows {
    opacity: 0;
    animation: fadeIn .5s 2s ease-in-out forwards;
  }
  .floor-choose_notice_svg {
    width: 100%;
    height: 100%;
  }
  .floor-choose-path {
    opacity: 0;
    transition: opacity .3s ease-in-out;
    & [d],
    & rect,
    & polygon {
      fill: var(--c-main-orange);
    }
    &:hover,
    &.__active {
      opacity: .7;
    }
    &.__disabled {
      opacity: .7;
      & [d],
      & rect,
      & polygon {
        fill: var(--c-blue-60);
      }
    }
  }
  @keyframes fadeIn {
    to {
      opacity: 1;
    }
  }
  @keyframes fadeOut {
    to {
      opacity: 0;
    }
  }
</style>
