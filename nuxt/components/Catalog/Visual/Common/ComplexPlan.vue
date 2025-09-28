<template>
  <div class="complex-plan" :class="{ __preview: preview }">
    <visual-pane
      class="complex-plan"
      :visual="complex.visual"
      name="plan"
      :visual-objects="turnsVisual"
      use-fade
    >
      <template #visual-object="{ object: turn }">
        <component
          :is="turn.link ? 'nuxt-link' : 'g'"
          :to="turn.link"
          :class="{ __current: turn._id === turnId }"
          class="complex-plan_path"
          v-html="turn.visualInfo.path"
        />
      </template>
    </visual-pane>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import VisualPane from '../VisualPane'
import { COMPLEX, PREMISE_TYPE_MAP, SECTIONS, TURNS } from '@/store/getters'
export default {
  components: {
    VisualPane
  },
  props: {
    turnId: {
      type: String
    },
    preview: {
      type: Boolean
    },
    premiseType: {
      type: String,
      default: 'flat'
    }
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX,
      turns: TURNS,
      sections: SECTIONS,
      premiseTypes: PREMISE_TYPE_MAP
    }),
    turnsVisual () {
      return this.turns.map(turn => {
        let link = ''
        if (turn !== this.turnId) {
          const { floor: floors } = this.sections.find(section => section.turn._id === turn._id)
          const floor = [...floors].sort((floorA, floorB) => Number(floorB.title) - Number(floorA.title))
            .find(floor => floor.premise.some(premise => premise.count > 0))
          link = floor?.link || ''
          if (this.premiseType !== 'flat') {
            const floor = floors.find(floor => {
              return floor.premise.some(premise => premise._type === this.premiseTypes[this.premiseType]._id)
            })
            if (floor) {
              link = floor.link
            }
          }
        }
        return {
          ...turn,
          link
        }
      })
    }
  }
}
</script>

<style lang="postcss">
  .complex-plan {
    &.__preview {
      & * {
        pointer-events: none;
      }
    }
  }
  .complex-plan_path {
    opacity: 0;
    transition: opacity .3s ease-in-out;
    & [d],
    & polygon,
    & rect {
      fill: var(--c-main-orange);
    }
    &.__active-exact,
    &.__current,
    &:hover {
      opacity: .7;
    }
  }
</style>
