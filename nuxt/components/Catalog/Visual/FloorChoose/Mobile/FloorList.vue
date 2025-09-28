<template>
  <div v-if="floors && currentFloor" class="floor-list">
    <div
      class="floor-list_nav __prev"
      :class="{ __disabled: !canSlidePrev }"
      @click="slidePrev"
    >
      <floor-nav-arrow-icon />
    </div>
    <div
      ref="content"
      class="floor-list_content"
    >
      <div
        v-for="floor in floors"
        :key="floor._id"
        ref="floorEl"
        class="floor-list_floor"
        :class="{ __active: isFloorActive(floor) }"
        @click="setCurrentFloor(floor)"
      >
        <div class="floor-list_floor_head p __bold">
          {{ getFloorNum(floor) }} этаж
        </div>
        <collapse-transition>
          <div v-if="isFloorActive(floor)" class="floor-list_floor_content">
            <div class="floor-list_floor_premises">
              <div
                v-for="premise in getFloorPremiseList(floor)"
                :key="premise.room"
                class="floor-list_floor_premises_item small-text"
              >
                <template v-if="premise.title">
                  {{ premise.title|toRoomShort }}
                </template>
                <template v-else>
                  Оф.
                </template>
                {{ getMinPrice(premise)|toMillions }}
              </div>
            </div>
            <nuxt-link
              v-if="floor.link"
              class="floor-list_floor_link p __bold"
              :to="floor.link"
            >
              Далее
              <floor-link-arrow-icon width="24" height="24" />
            </nuxt-link>
          </div>
        </collapse-transition>
      </div>
    </div>
    <div
      class="floor-list_nav __next"
      :class="{ __disabled: !canSlideNext }"
      @click="slideNext"
    >
      <floor-nav-arrow-icon />
    </div>
  </div>
  <div v-else class="floor-list">
    <div class="floor-list_nav skeleton __invert" />
    <div class="floor-list_content">
      <div
        v-for="index in 25"
        :key="index"
        class="floor-list_floor skeleton __contrast"
      />
    </div>
    <div class="floor-list_nav skeleton __invert" />
  </div>
</template>

<script>
import { CollapseTransition } from 'vue2-transitions'
import { floorProps } from '../Common/floorProps'
import FloorNavArrowIcon from '@/assets/svg/floor-nav-arrow.svg?inline'
import FloorLinkArrowIcon from '@/assets/svg/floor-link-arrow.svg?inline'
export default {
  components: {
    FloorNavArrowIcon,
    FloorLinkArrowIcon,
    CollapseTransition
  },
  mixins: [floorProps],
  props: {
    floors: {
      type: Array
    },
    currentFloor: {
      type: Object
    }
  },
  data () {
    return {
      scrollAmount: 120,
      scrollHeight: 0,
      scrollTop: 0,
      trackTimeout: 200
    }
  },
  computed: {
    canSlideNext () {
      return this.scrollTop + this.$refs.content?.offsetHeight < this.scrollHeight
    },
    canSlidePrev () {
      return this.scrollTop > 0
    }
  },
  watch: {
    currentFloor () {
      this.syncCurrentFloorScroll()
    }
  },
  methods: {
    setCurrentFloor (floor) {
      this.$emit('floor-change', floor)
    },
    syncCurrentFloorScroll () {
      setTimeout(() => {
        const floorIndex = this.floors.findIndex(floorInList => floorInList._id === this.currentFloor._id)
        if (this.$refs.floorEl && this.$refs.content && floorIndex > -1) {
          const floorEl = this.$refs.floorEl[floorIndex]
          const content = this.$refs.content

          if (floorEl) {
            const {
              top: contentTop,
              height: contentHeight
            } = content.getBoundingClientRect()

            const {
              top: elTop,
              height: elHeight
            } = floorEl.getBoundingClientRect()

            const elTopInsideContent = elTop - contentTop
            const elTopCenter = elTopInsideContent - contentHeight / 2 + elHeight / 2

            this.scrollContent(elTopCenter)
          }
        }
      }, 300)
    },
    isFloorActive (floor) {
      return floor._id === this.currentFloor?._id
    },
    scrollContent (deltaScroll) {
      const content = this.$refs.content
      const contentScroll = content.scrollTop
      this.$refs.content.scrollTo({ top: contentScroll + deltaScroll, behavior: 'smooth' })
    },
    slideNext () {
      this.scrollContent(this.scrollAmount)
    },
    slidePrev () {
      this.scrollContent(-this.scrollAmount)
    }
  }
}
</script>

<style lang="postcss">
  .floor-list {
    height: 100%;
    overflow: hidden;
    background: var(--c-white);
    width: 128px;
    @media (--min-phone) {
      width: 200px;
    }
  }
  .floor-list_floor {
    color: var(--c-main-blue);
    flex-shrink: 0;
    &.skeleton {
      height: 40px;
    }
    &.__active {
      color: var(--c-white);
      background: var(--c-blue-95);
      & .floor-list_floor_head {
        background: transparent;
      }
    }
  }
  .floor-list_floor_head {
    height: 40px;
    padding: 0 20px;
    display: flex;
    align-items: center;
    background: var(--c-white);
  }
  .floor-list_nav {
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-top: 1px solid var(--c-blue-20);
    color: var(--c-main-blue);
    &.__disabled {
      color: var(--c-blue-20);
      /* pointer-events: none; */
    }
    &.__prev {
      transform: scaleY(-1);
    }
  }
  .floor-list_content {
    overflow-y: auto;
    /* 100% - nav buttons */
    max-height: calc(100% - 92px);
    background: var(--c-blue-20);
    display: flex;
    flex-direction: column;
    gap: 1px;
  }
  .floor-list_floor_premises {
    padding: 0 20px 10px;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }
  .floor-list_floor_link {
    background: var(--c-main-blue);
    color: var(--c-white);
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    text-decoration: none;
    height: 46px;
    padding: 0 24px;
  }
</style>
