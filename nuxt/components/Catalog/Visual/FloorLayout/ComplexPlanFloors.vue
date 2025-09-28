<template>
  <div class="complex-plan-floors">
    <visual-pane
      class="complex-plan-floors_pane"
      :visual-objects="floors"
      :visual="complex.visual"
      name="subVisual"
      use-fade
    >
      <template #visual-object="{ object: floor }">
        <component
          :is="isFloorDisabled(floor) ? 'g' : 'nuxt-link'"
          :to="floor.link"
          class="complex-plan-floor_path"
          v-html="floor.visualInfo.path"
        />
      </template>
    </visual-pane>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import VisualPane from '../VisualPane'
import { COMPLEX, SECTIONS } from '@/store/getters'
export default {
  components: {
    VisualPane
  },
  props: {
    floorId: {
      type: String
    }
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX,
      sections: SECTIONS
    }),
    floors () {
      return this.sections.reduce((floors, section) => {
        return [...floors, ...section.floor]
      }, [])
    }
  },
  methods: {
    isFloorDisabled (floor) {
      return !floor.premise.some(premise => premise.count > 0)
    }
  }
}
</script>

<style lang="postcss">
  .complex-plan-floors {
    position: relative;
  }
  .complex-plan-floor_path {
    & [d],
    & polygon,
    & rect {
      fill: transparent;
      transition: fill .3s ease-in-out;
    }
    &:hover,
    &.__active-exact {
      & [d],
      & polygon,
      & rect {
        fill: var(--c-main-orange);
      }
    }
  }
</style>
