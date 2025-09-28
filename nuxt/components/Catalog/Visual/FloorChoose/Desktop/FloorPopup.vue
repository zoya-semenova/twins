<template>
  <div class="floor-popup framed" :class="{ __offscreen: offscreen }">
    <div class="floor-popup_title h3">
      {{ floorNum|toFloor }}
    </div>
    <div class="floor-popup_premise-count small-text">
      {{ premiseCountTitle }}
    </div>
    <div v-if="floor.hasPromo" class="floor-popup_premise-promo small-text">
      Есть со скидками!
    </div>
    <div class="floor-popup_premises">
      <div
        v-for="premise in premiseList"
        :key="premise.room"
        class="floor-popup_premises_item small-text"
      >
        <template v-if="premise.title">
          {{ premise.title|toRoomShort }} —
        </template>
        от {{ getMinPrice(premise)|toCurrency|toPrice }}
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { declension } from '@phoenix-cg/utils'
import { floorProps } from '../Common/floorProps'
import { PREMISE_TYPE } from '@/store/getters'

export default {
  mixins: [floorProps],
  props: {
    floor: {
      type: Object
    },
    offscreen: {
      type: Boolean
    }
  },
  computed: {
    ...mapGetters({
      premiseTypes: PREMISE_TYPE
    }),
    floorNum () {
      return this.getFloorNum(this.floor)
    },
    floorPremises () {
      return this.getFloorPremises(this.floor)
    },
    premiseCountTitle () {
      const words = {
        flat: ['квартира', 'квартир', 'квартиры'],
        commerce: ['офис', 'офисов', 'офиса']
      }
      const floorPremiseType = this.getFloorPremiseType(this.floor)
      const premiseCountWords = declension(+this.floorPremises.count, words[floorPremiseType])
      return `${this.floorPremises.count} ${premiseCountWords} в продаже`
    },
    premiseList () {
      return this.getFloorPremiseList(this.floor)
    }
  },
  updated () {
    this.handleUpdate()
  },
  methods: {
    clientMounted () {
      this.handleUpdate()
    },
    handleUpdate () {
      this.$emit('updated')
    }
  }
}
</script>

<style lang="postcss">
  .floor-popup {
    padding: 28px;
    background: var(--c-white);
    color: var(--c-main-blue);
    position: absolute;
    z-index: var(--z-content-1);
    transition: all .3s ease-in-out;
    &:before {
      content: '';
      position: absolute;
      display: inline-block;
      pointer-events: none;
      left: 8;
      top: 8;
      right: 8;
      bottom: 8;
      border: 1px solid var(--c-blue-20);
    }
    &.__offscreen {
      visibility: hidden;
      opacity: 0;
      top: 0;
      left: 0;
      pointer-events: none;
    }
  }
  .floor-popup_premise-count {
    color: var(--c-main-orange);
    font-weight: var(--w-medium);
  }
  .floor-popup_premises {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin-top: 16px;
  }
  .floor-popup_title {
    margin-bottom: 0;
  }
  .floor-popup_premises_item {
    font-weight: var(--w-medium);
  }
  .floor-popup_premise-promo {
    color: var(--c-red);
  }
</style>
