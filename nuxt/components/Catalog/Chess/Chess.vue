<template>
  <div
    ref="chessContainer"
    class="chess-container"
  >
    <v-chess
      v-if="flats && section"
      ref="chess"
      class="v-chess-container_chess"
      :flats="flats"
      :sections="section"
      :use-nuxt-link="useChessNuxtLink"
      @flat-click="showPremiseModal"
      @mouse-enter="handleMouseenter({target: $event.target}, $event.flat)"
      @mouse-leave="handleMouseleave"
    >
      <template slot="left-arrow">
        <chess-arrow-icon
          width="10"
          height="20"
        />
      </template>

      <template slot="right-arrow">
        <chess-arrow-icon
          width="10"
          height="20"
        />
      </template>

      <template #floor-heading>
        <div />
      </template>

      <template #floor-title="{ floor }">
        <a
          :href="floor.url"
          class="__no_decor"
        >
          <p class="v-chess-floor_name __bold">
            {{ floor.title }}
          </p>
        </a>
      </template>

      <template #section-title>
        <div />
      </template>

      <template #flat-cell="{ flat }">
        <div
          class="v_chess_cell-slot"
          :class="{ '__hide-info': !flat.showFlatInfo }"
        >
          <div class="v-chess-cell_head" :class="{ __promo: getOldPrice(flat) }">
            <p
              v-if="flat.room"
              class="v-chess-cell_room __bold"
            >
              {{ flat.room.title|toRoom(true, true) }}
            </p>
            <p
              v-if="flat.number"
              class="v-chess-cell_num small-text"
            >
              {{ flat.number }}
            </p>
          </div>
          <div
            v-if="flat._status._name === flatStatusList.free._name"
            class="v-chess-cell_info"
          >
            <p
              v-if="flat.area"
              class="v-chess-cell_area small-text __medium"
            >
              {{ flat.area }} м<sup>2</sup>
            </p>
            <div class="v-chess-cell_price">
              <template v-if="getOldPrice(flat)">
                <p class="v-chess-cell_price-promo small-text __medium">
                  {{ getPrice(flat)|toCurrency|toPrice }}
                  <chess-promo-icon />
                </p>
                <p class="v-chess-cell_price-old small-text __medium">
                  {{ getOldPrice(flat)|toCurrency|toPrice }}
                </p>
              </template>
              <template v-else>
                <p class="small-text __medium">
                  {{ getPrice(flat)|toCurrency|toPrice }}
                </p>
              </template>
            </div>
          </div>
          <div
            v-else
            class="v-chess-cell_info"
          >
            <p class="small-text __medium">
              {{ flat._status._name === flatStatusList.sold._name ? 'Продана' : 'Бронь' }}
            </p>
          </div>
        </div>
      </template>
    </v-chess>
    <chess-skeleton v-else />
    <slide-y-up-transition>
      <premise-card
        v-if="currentFlat"
        popup
        :style="popupPosition"
        :premise="currentFlat"
        alt-view
      />
    </slide-y-up-transition>
  </div>
</template>

<script>
import { getPropFromArray } from '@phoenix-cg/utils'
import VChess from '@phoenix-cg/v-chess'
import { SlideYUpTransition } from 'vue2-transitions'
import { mapGetters, mapMutations } from 'vuex'
import ChessSkeleton from './ChessSkeleton'
import { CURRENT_SECTION, FLATS } from '@/store/Chess/getters'
import { PREMISE_CARD } from '@/store/Modal/types'
import { PREMISE_STATUS_MAP } from '@/store/getters'
import { SET_MODAL } from '@/store/mutations'
import { screenSize, popupCard } from '@/mixins'
import PremiseCard from '@/components/Catalog/Common/PremiseCard/PremiseCard'
import ChessArrowIcon from '@/assets/svg/chess-arrow.svg?inline'
import ChessPromoIcon from '@/assets/svg/chess-promo.svg?inline'
export default {
  components: {
    VChess,
    SlideYUpTransition,
    PremiseCard,
    ChessArrowIcon,
    ChessSkeleton,
    ChessPromoIcon
  },
  mixins: [screenSize, popupCard],
  data () {
    return {
      currentFlat: null,
      chessCardPosition: { left: 0, top: 0 }
    }
  },
  computed: {
    ...mapGetters('Chess', {
      section: CURRENT_SECTION,
      flats: FLATS
    }),
    ...mapGetters({
      flatStatusList: PREMISE_STATUS_MAP
    }),
    isMobile () {
      return this.$vssWidth < 900
    },
    useChessNuxtLink () {
      return !this.isMobile
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    showPremiseModal ({ event, flat }) {
      if (!this.isMobile) { return }
      event.preventDefault()
      const data = {
        premise: flat
      }
      this.setModal({ type: PREMISE_CARD, data })
    },
    getPrice (premise) {
      return getPropFromArray(premise.price, 'rub', 'currency', 'value')
    },
    getOldPrice (premise) {
      return getPropFromArray(premise.price, 'rub', 'currency', 'valueOld')
    }
  }
}
</script>

<style lang="postcss">
.v-chess-container_chess {
  &.__skeleton {
    overflow: hidden;
  }
}
.chess-container {
  position: relative;
}
.v-chess_floors {
  background: transparent;
}
.v-chess-floor_name {
  color: var(--c-white);
}
.v-chess-flat.__floor {
  background: var(--c-main-blue);
  @media (--min-phone) {
    width: 42px;
  }
}
.v-chess_sections.__global-floors {
  padding-left: 50px;
}
.v-chess-sec_floor {
  gap: 4px;
  min-height: 100px;
}
.v_chess_cell-slot {
  opacity: 1;
  transition: opacity .3s ease-in-out;
  &.__hide-info {
    opacity: 0;
  }
}
.v-chess-flat {
  height: 100px;
  background: var(--c-white);
  border: none;
  padding: 1rem 1rem 1.6rem;
  transition: all .3s ease-in-out;
  &:hover,
  &.__active {
    background: var(--c-main-blue);
    color: var(--c-white);
    & .v-chess-cell_price-promo {
      color: var(--c-white);
    }
  }
  &.__free {
    border: none;
  }
  &.__empty {
    opacity: 0;
  }
  &.__reserved {
    background: var(--c-blue-20);
    border: 1px solid var(--c-blue-60);
  }
  &.__sold {
    background: var(--c-bg-blue);
    border: 1px solid var(--c-blue-60);
  }
}
.v-chess-cell_head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  margin-bottom: 16px;
  &.__promo {
    margin-bottom: 3px;
  }
}
.v-chess-cell_room {
  line-height: 100%;
  &.skeleton {
    width: 20px;
    height: 22.56px;
  }
}
.v-chess-cell_num {
  &.skeleton {
    width: 39px;
    height: 16.8px;
  }
}
.v-chess-cell_area {
  margin-bottom: 4px;
  &.skeleton {
    width: 43px;
    height: 20.8px;
  }
}
.v-chess-cell_price {
  &.skeleton {
    width: 70px;
    height: 16.8px;
  }
}
.v-chess_scroll_arrow {
  background: transparent;
  margin: 8px 0;
  width: 46px;
  z-index: var(--z-content-1);
  padding: 16px 0;
  align-items: flex-start;
  &.__left {
    left: 42px;
    transform: scaleX(-1);
  }
  &:before {
    content: '';
    position: absolute;
    display: inline-block;
    width: 100%;
    height: calc(100% - 16px);
    left: 0;
    top: 0;
    background: color-mod(var(--c-bg-blue) a(.8));
  }
  & svg {
    position: sticky;
    top: 50vh;
    transform: translateY(-50%);
    z-index: var(--z-content-1);
  }
}
.v-chess-cell_price-promo {
  display: flex;
  align-items: center;
  gap: 2px;
  font-size: 10px;
  color: var(--c-red);
  transition: all .3s ease-in-out;
}
.v-chess-cell_price-old {
  font-size: 10px;
  color: var(--c-blue-60);
  text-decoration: line-through;
}
</style>
