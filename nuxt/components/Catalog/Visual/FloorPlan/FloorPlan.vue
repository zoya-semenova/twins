<template>
  <div
    v-if="floor"
    class="floor-plan"
    :class="{ __preview: preview }"
    :style="planStyle"
  >
    <v-streets :streets="streets" />
    <visual-pane
      v-if="isPlanVisible && floorVisual"
      :visual="floorVisual"
      :visual-objects="premises"
      use-fade
      @updated="setPremiseInfo"
    >
      <template #visual-object="{ object: premise }">
        <component
          :is="getTag(premise)"
          :to="premise.link"
          class="floor-plan_path"
          :class="[
            {
              __active: premise._id === premiseId,
              __parking: premiseType === 'parking'
            },
            `__${premise._status._name}`
          ]"
          @mouseenter.native="handleMouseenter(premise)"
          @mousemove.native="updateCoords"
          @mouseleave.native="queueHidePremiseCard"
          @mouseenter="handleMouseenter(premise)"
          @mousemove="updateCoords"
          @mouseleave="queueHidePremiseCard"
          @click="handlePremiseClick(premise)"
          v-html="premise.visualInfo.path"
        />
      </template>
      <template #svg-context>
        <foreignObject
          v-for="info in premiseInfoList"
          :key="`info-${info._id}`"
          v-bind="info.coords"
          class="floor-plan_premise-info-wrap"
        >
          <div class="floor-plan_premise-info">
            <div
              class="floor-plan_premise-info_number"
              :class="[
                `__${premiseType}`,
                {
                  '__parking-large-text': parkingIncreasedFont
                }
              ]"
            >
              {{ info.number }}
            </div>
            <div
              class="floor-plan_premise-info_area"
              :class="[
                `__${premiseType}`,
                {
                  '__parking-large-text': parkingIncreasedFont
                }
              ]"
            >
              {{ info.area }}
            </div>
          </div>
        </foreignObject>
      </template>
    </visual-pane>
    <img
      ref="offscreenPlan"
      loading="lazy"
      :src="floorPlan"
      class="floor-plan_offscreen-plan"
      @load="showPlan"
    >
    <premise-card
      v-if="currentPremise"
      ref="offscreenCard"
      :premise="currentPremise"
      offscreen
      @updated="showPremiseCard"
    />
    <slide-y-up-transition>
      <premise-card
        v-if="isPremiseCardVisible"
        :premise="currentPremise"
        :style="premiseCardStyle"
        popup
      />
    </slide-y-up-transition>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import { SlideYUpTransition } from 'vue2-transitions'
import VisualPane from '../VisualPane'
import { VStreets } from '@/components/UI'
import { FLOORS, PREMISE_STATUS_MAP, PREMISE_TYPE_MAP, SECTIONS } from '@/store/getters'
import { screenSize } from '@/mixins'
import PremiseCard from '@/components/Catalog/Common/PremiseCard/PremiseCard'
import { SET_MODAL } from '@/store/mutations'
import { PREMISE_CARD } from '@/store/Modal/types'

export default {
  components: {
    VisualPane,
    PremiseCard,
    VStreets,
    SlideYUpTransition
  },
  mixins: [screenSize],
  props: {
    floorId: {
      type: String
    },
    premiseId: {
      type: String
    },
    premises: {
      type: Array,
      default: () => ([])
    },
    preview: {
      type: Boolean
    },
    emitPremise: {
      type: Boolean
    },
    premiseType: {
      type: String
    }
  },
  data () {
    return {
      isPlanVisible: false,
      isPremiseCardVisible: false,
      premiseCardStyle: {},
      currentPremise: null,
      hidePremiseCard: true,
      premiseCardHideTimeout: 500,
      premiseCardHideTimeoutId: null,
      premiseInfoList: [],
      parkingInfoDisabledTurns: ['5'],
      debug: false,
      cardSize: {
        width: 0,
        height: 0
      },
      planStyle: {}
    }
  },
  computed: {
    ...mapGetters({
      floors: FLOORS,
      sections: SECTIONS,
      premiseTypes: PREMISE_TYPE_MAP,
      statusMap: PREMISE_STATUS_MAP
    }),
    floor () {
      return this.floors.find(floor => floor._id === this.floorId)
    },
    section () {
      return this.sections.find(section => {
        return section.floor.some(floor => floor._id === this.floorId)
      })
    },
    turnId () {
      return this.section?.turn._id
    },
    streets () {
      return this.section?.street
    },
    floorVisual () {
      return this.floor?.visual
    },
    floorPlan () {
      return getPropFromArray(this.floorVisual?.desktop, '2d', '_name', 'img')
    },
    isMobile () {
      return this.$vssWidth < 900
    },
    parkingIncreasedFont () {
      return this.turnId === '5'
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    handlePremiseClick (premise) {
      if (!this.emitPremise) {
        if (!this.isMobile) { return }
        const data = {
          premise
        }
        this.setModal({ type: PREMISE_CARD, data })
      } else {
        this.$emit('premise-click', premise)
      }
    },
    isParking (premise) {
      return premise._type._id === this.premiseTypes.parking._id
    },
    isStorerooms (premise) {
      return premise._type._id === this.premiseTypes.storerooms._id
    },
    showPlan () {
      const {
        offsetWidth: width,
        offsetHeight: height
      } = this.$refs.offscreenPlan
      const ratio = width / height
      const planStyle = {
        aspectRatio: `${width} / ${height}`
      }

      // Safari flex bug
      const userAgent = navigator.userAgent
      const isSafari = userAgent.includes('Safari') && !userAgent.includes('Chrome')
      const safariMaxPlanWidth = '550px'
      if (isSafari && Math.round(ratio) === 1) {
        planStyle.maxWidth = safariMaxPlanWidth
      }

      this.planStyle = planStyle
      this.isPlanVisible = true
    },
    getTag (premise) {
      let tag = 'g'
      if (!this.isMobile && premise.link && !this.isParking(premise) && !this.isStorerooms(premise)) {
        tag = 'nuxt-link'
      }
      return tag
    },
    handleMouseenter (premise) {
      if (this.isMobile) {
        return
      }
      this.currentPremise = premise
    },
    showPremiseCard () {
      this.hidePremiseCard = false
      const {
        offsetHeight: height,
        offsetWidth: width
      } = this.$refs.offscreenCard.$el
      this.cardSize = {
        height,
        width
      }
      this.isPremiseCardVisible = true
    },
    queueHidePremiseCard () {
      this.hidePremiseCard = true
      clearTimeout(this.premiseCardHideTimeoutId)
      this.premiseCardHideTimeoutId = setTimeout(() => {
        if (this.hidePremiseCard && !this.debug) {
          this.isPremiseCardVisible = false
          this.currentPremise = null
        }
      }, this.premiseCardHideTimeout)
    },
    updateCoords ({ layerX, layerY }) {
      if (this.isMobile) {
        return
      }
      const elCoords = this.$el.getBoundingClientRect()
      const {
        left: elLeft,
        top: elTop
      } = elCoords
      const boundaryPadding = 20
      const headerHeight = 80

      const bottomBoundary = window.scrollY + window.innerHeight - boundaryPadding
      const topBoundary = window.scrollY + headerHeight + boundaryPadding
      const rightBoundary = window.innerWidth - boundaryPadding
      const cardHeightMiddle = this.cardSize.height / 2
      const layerOffset = 20
      const padding = 20
      let top = layerY + layerOffset - cardHeightMiddle
      let left = layerX + layerOffset + padding

      if (window.scrollY + elTop + top + this.cardSize.height >= bottomBoundary) {
        top = bottomBoundary - elTop - this.cardSize.height - window.scrollY
      }

      if (elTop + top + window.scrollY <= topBoundary) {
        top = topBoundary - elTop - window.scrollY
      }
      if (elLeft + left + this.cardSize.width >= rightBoundary) {
        left = layerX + layerOffset - this.cardSize.width - padding
      }
      this.premiseCardStyle = {
        left: `${left}px`,
        top: `${top}px`
      }
    },
    async setPremiseInfo () {
      await this.$nextTick()
      const premiseTypesWithInfo = ['parking', 'storerooms']
      if (!premiseTypesWithInfo.includes(this.premiseType) ||
         this.premiseInfoList.length > 0) {
        return
      }
      const pathList = this.$el.querySelectorAll('[data-object]')
      const infoSizeMap = { // turn ids
        4: {
          width: 50,
          height: 50
        },
        5: {
          width: 75,
          height: 75
        },
        default: {
          width: 90,
          height: 90
        }
      }
      const infoSize = infoSizeMap[this.turnId] || infoSizeMap.default
      if (pathList) {
        [...pathList].forEach(path => {
          const pathBoundingBox = path.getBBox()
          const premiseId = path.dataset.object
          const premise = this.premises.find(premise => premise._id === premiseId)
          const infoPadding = 10
          if (premise._status._id === this.statusMap.free._id) {
            const {
              x: pathX,
              y: pathY,
              width: pathWidth,
              height: pathHeight
            } = pathBoundingBox
            const height = infoSize.height > pathHeight ? pathHeight - infoPadding : infoSize.height
            const width = infoSize.width > pathWidth ? pathWidth - infoPadding : infoSize.width
            const coords = {
              x: pathX + (pathWidth / 2) - (width / 2),
              y: pathY + (pathHeight / 2) - (height / 2),
              width,
              height
            }
            const { number, area } = premise
            this.premiseInfoList.push({
              _id: premiseId,
              number,
              area,
              coords
            })
          }
        })
      }
    },
    async handleImageLoad () {
      await this.$nextTick()
      this.setPremiseInfo()
    }
  }
}
</script>

<style lang="postcss">
  .floor-plan {
    position: relative;
    max-height: 100%;
    max-width: 100%;
    padding: 20px;
    &.__preview {
      pointer-events: none;
    }
  }
  .floor-plan_offscreen-plan {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
    min-width: 100px;
  }
  .floor-plan_path {
    opacity: 0;
    transition: opacity .3s ease-in-out;
    cursor: pointer;
    & [d],
    & polygon,
    & rect {
      fill: var(--c-main-orange);
      transition: fill .3s ease-in-out;
    }
    &:hover,
    &.__active {
      opacity: .7;
    }
    &:not(.__free) {
      opacity: .7;
      pointer-events: none;
      & [d],
      & polygon,
      & rect {
        fill: var(--c-white);
      }
    }
    &.__parking {
      opacity: 1;
      & [d],
      & polygon,
      & rect {
        fill: var(--c-orange-light);
      }
      &:not(.__free) {
        opacity: 0;
      }
      &:hover {
        & [d],
        & polygon,
        & rect {
          fill: var(--c-main-orange);
        }
      }
    }
  }
  .floor-plan_premise-info {
    width: 100%;
    height: 100%;
    background: var(--c-white);
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    color: var(--c-main-blue);
    text-align: center;
  }
  .floor-plan_premise-info_number,
  .floor-plan_premise-info_area {
    font-size: 12px;
    line-height: 14px;
    font-weight: var(--w-medium);
    &.__parking-large-text {
      font-size: 24px;
      line-height: 28px;
    }
    &.__storerooms {
      font-size: 22px;
      line-height: 25px;
    }
  }
  .floor-plan_premise-info_number {
    font-weight: var(--w-bold);
  }
  .floor-plan_premise-info-wrap {
    pointer-events: none;
  }
</style>
