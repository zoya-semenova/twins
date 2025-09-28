<template>
  <div
    v-once
    class="floor-plan-preview"
  >
    <v-streets :streets="section.street" />
    <visual-pane
      :visual="floor.visual"
      :visual-objects="premises"
      :preserve-aspect-ratio="preserveAspectRatio"
      use-fade
    >
      <template #visual-object="{ object: premise }">
        <g
          class="floor-plan-preview_path"
          :class="[
            {
              __active: premise._id === premiseId
            },
            `__${premise._status._name}`
          ]"
          v-html="premise.visualInfo.path"
        />
      </template>
    </visual-pane>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import VisualPane from '../VisualPane'
import { VStreets } from '@/components/UI'
import { FLOORS, PREMISE_TYPE_MAP, SECTIONS } from '@/store/getters'
import { screenSize } from '@/mixins'

export default {
  components: {
    VisualPane,
    VStreets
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
    preserveAspectRatio: {
      type: String
    }
  },
  computed: {
    ...mapGetters({
      floors: FLOORS,
      sections: SECTIONS,
      premiseTypes: PREMISE_TYPE_MAP
    }),
    floor () {
      return this.floors.find(floor => floor._id === this.floorId)
    },
    section () {
      return this.sections.find(section => {
        return section.floor.some(floor => floor._id === this.floorId)
      })
    },
    floorPlan () {
      return getPropFromArray(this.floor.visual.desktop, '2d', '_name', 'img')
    },
    isMobile () {
      return this.$vssWidth < 900
    }
  }
}
</script>

<style lang="postcss">
  .floor-plan-preview {
    position: relative;
    max-height: 100%;
    max-width: 100%;
    padding: 20px;
  }
  .floor-plan-preview_path {
    opacity: 0;
    transition: opacity .3s ease-in-out;
    & [d],
    & polygon,
    & rect {
      fill: var(--c-main-orange);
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
  }
</style>
