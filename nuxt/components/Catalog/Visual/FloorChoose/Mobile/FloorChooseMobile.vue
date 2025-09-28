<template>
  <div class="floor-choose-mobile bg-blue">
    <wrapper>
      <breadcrumbs :list="breadcrumbsList" class="floor-choose-mobile_crumbs" />
      <h1>Визуальный выбор</h1>
    </wrapper>
    <tabs
      v-if="floorsAvailable.length > 0"
      class="floor-choose-mobile_tabs __wide"
      :list="turnsFiltered"
      :value="currentTurn"
      track-by="_id"
      :select-first="false"
      @input="setCurrentTurn"
    >
      <template #single-tab="{ tab }">
        <div class="floor-choose-mobile_tabs_title p">
          {{ tab.title }}
        </div>
      </template>
    </tabs>
    <div v-if="floorsAvailable.length > 0" class="floor-choose-mobile_content">
      <floor-list
        v-if="currentTurnFloorsAvailable.length > 0"
        :floors="currentTurnFloorsAvailable"
        :current-floor="currentFloor"
        @floor-change="setCurrentFloor"
      />
      <no-flats-notice-floor v-else-if="currentTurn" class="floor-choose-mobile_no-flats __turn">
        <template #title>
          0 Квартир<br>
          в секции {{ currentTurn.num }}
        </template>
        <template #desc>
          В секции {{ currentTurn.num }} не осталось свободных квартир. Выберите другую секцию
        </template>
      </no-flats-notice-floor>
      <div ref="visualContainer" class="floor-choose-mobile_pane-wrap">
        <visual-pane
          ref="visualPane"
          class="floor-choose-mobile_pane"
          :class="{ __transition: visualTransition }"
          :style="visualPosition"
          :visual="complex.visual"
          :visual-objects="floors"
          name="visual"
          use-fade
        >
          <template #visual-object="{ object: floor }">
            <g
              class="floor-choose-path"
              :class="{
                __disabled: isFloorDisabled(floor),
                __active: isFloorActive(floor)
              }"
              @click="setCurrentFloor(floor)"
              v-html="floor.visualInfo.path"
            />
          </template>
        </visual-pane>
      </div>
    </div>
    <wrapper v-else>
      <no-flats-notice class="floor-choose-mobile_no-flats" />
    </wrapper>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import NoFlatsNoticeFloor from '../Common/NoFlatsNoticeFloor'
import FloorList from './FloorList'
import { COMPLEX, PREMISE_TYPE_MAP, SECTIONS, TURNS } from '@/store/getters'
import { Breadcrumbs } from '@/components/UI'
import VisualPane from '@/components/Catalog/Visual/VisualPane'

export default {
  components: {
    Breadcrumbs,
    VisualPane,
    FloorList,
    NoFlatsNoticeFloor
  },
  data () {
    return {
      currentTurn: null,
      currentFloor: null,
      containerWidth: 0,
      visualPaneHeight: 0,
      visualPosition: {},
      visualTransition: true,
      breadcrumbsList: [
        {
          link: '/catalog/',
          title: 'Визуальный выбор'
        }
      ]
    }
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX,
      sections: SECTIONS,
      turns: TURNS,
      premiseTypes: PREMISE_TYPE_MAP
    }),
    turnsFiltered () {
      return this.turns.filter(turn => {
        return turn.premise.some(premise => premise._type === this.premiseTypes.flat._id)
      })
    },
    allowedPremiseTypes () {
      return [
        this.premiseTypes.flat._id,
        this.premiseTypes.commerce._id
      ]
    },
    floors () {
      return this.sections.reduce((acc, section) => {
        return [...acc, ...section.floor]
      }, []).filter(floor => {
        return floor.premise.some(premise => this.allowedPremiseTypes.includes(premise._type))
      })
    },
    floorsAvailable () {
      return this.floors.filter(floor => {
        return floor.premise.some(premise => premise.count > 0)
      })
    },
    currentTurnFloors () {
      const section = this.sections.find(section => section.turn._id === this.currentTurn?._id)
      return section?.floor.filter(floor => {
        return floor.premise.some(premise => this.allowedPremiseTypes.includes(premise._type))
      }).sort((floorA, floorB) => floorB.title - floorA.title)
    },
    currentTurnFloorsAvailable () {
      return this.currentTurnFloors?.filter(floor => {
        return floor.premise.some(premise => {
          return premise.count > 0
        })
      }) || []
    },
    visualViewbox () {
      const visualViewbox = getPropFromArray(this.complex.visual.desktop, 'visual', '_name', 'viewBox')
      const viewboxValues = visualViewbox.split(' ')
      // eslint-disable-next-line no-unused-vars
      const [offsetX, ofsetY, width, height] = viewboxValues
      return {
        width,
        height,
        raw: visualViewbox
      }
    },
    visualScale () {
      const { height: visualHeight } = this.visualViewbox
      return this.visualPaneHeight / visualHeight
    }
  },
  methods: {
    clientMounted () {
      this.setContainerWidth()
      this.setDefaultTurn()
    },
    __bindEvents () {
      window.addEventListener('resize', this.updateVisualPosition)
    },
    __unbindEvents () {
      window.removeEventListener('resize', this.updateVisualPosition)
    },
    async setCurrentTurn (turn) {
      this.setVisualTransition(true)
      if (turn._id !== this.$route.query.turnId) {
        this.$router.replace({ query: { turnId: turn._id } })
      }
      this.currentTurn = turn
      await this.$nextTick()
      this.setContainerWidth()
      this.scrollTurnIntoView()
      this.setDefaultFloor()
    },
    setDefaultTurn () {
      const { turnId } = this.$route.query
      const turn = this.turns.find(turn => turn._id === turnId) || this.turns[0]
      this.setCurrentTurn(turn)
    },
    setDefaultFloor () {
      let floor = null
      if (this.currentTurnFloors.length) {
        floor = this.currentTurnFloors[0]
      }
      this.setCurrentFloor(floor)
    },
    setCurrentFloor (floor) {
      if (!floor || this.currentTurnFloors.some(turnFloor => turnFloor._id === floor._id)) {
        this.currentFloor = floor
      }
    },
    isFloorDisabled (floor) {
      return !floor.premise.some(premise => premise.count > 0)
    },
    isFloorActive (floor) {
      return floor._id === this.currentFloor?._id
    },
    setContainerWidth () {
      if (this.$refs.visualContainer && this.$refs.visualPane) {
        this.containerWidth = this.$refs.visualContainer.offsetWidth
        this.visualPaneHeight = this.$refs.visualContainer.offsetHeight
      }
    },
    updateVisualPosition () {
      this.setVisualTransition(false)
      this.setContainerWidth()
      this.scrollTurnIntoView()
    },
    setVisualTransition (value) {
      this.visualTransition = value
    },
    scrollTurnIntoView () {
      const { topLeft, bottomRight } = this.currentTurn.optionalProps.visualImagePosition
      const turnWidth = bottomRight.x - topLeft.x
      const turnMiddle = topLeft.x + turnWidth / 2
      const turnMiddlePx = turnMiddle * this.visualScale
      const containerMiddle = this.containerWidth / 2
      const left = -turnMiddlePx + containerMiddle
      this.visualPosition = {
        transform: `translateX(${left}px)`
      }
    },
    getRect (turn) {
      const { topLeft, bottomRight } = turn.optionalProps.visualImagePosition
      return {
        x: topLeft.x,
        y: topLeft.y,
        width: bottomRight.x - topLeft.x,
        height: bottomRight.y - topLeft.y
      }
    }
  }
}
</script>

<style lang="postcss">
  .floor-choose-mobile {
    padding-top: 8px;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
    @media (--min-tablet) {
      display: none;
    }
    & .floor-choose-mobile_crumbs {
      margin-bottom: 16px;
    }
  }
  .floor-choose-mobile_tabs {
    width: 100%;
    position: sticky;
    top: 50px;
    background: var(--c-bg-blue);
    z-index: var(--z-content-1);
  }
  .floor-choose-mobile_content {
    display: flex;
    flex-grow: 1;
    min-height: 0;
    position: relative;
    /* width * percent */
    height: calc(100vw * 1.44);
    @supports (aspect-ratio: 360 / 440) {
      aspect-ratio: 360 / 440;
      height: auto;
    }
    @media (--min-phone) {
      height: calc(100vw * .9);
      @supports (aspect-ratio: 900 / 880) {
        aspect-ratio: 900 / 880;
        height: auto;
      }
    }
  }
  .floor-choose-mobile_pane-wrap {
    overflow: hidden;
    position: relative;
    flex-grow: 1;
  }
  .floor-choose-mobile_pane {
    position: absolute;
    top: 0;
    left: 0;
    height: 100%;
    &.__transition {
      transition: transform .3s ease-in-out;
    }
    & .visual-pane_image {
      width: auto;
      max-width: initial;
      height: 100%
    }
  }
  .floor-choose-mobile_no-flats {
    width: 215px;
    &.__turn {
      position: absolute;
      left: 20px;
      top: 20px;
      z-index: var(--z-content-1);
    }
  }
</style>
