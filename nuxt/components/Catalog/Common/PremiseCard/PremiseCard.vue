<template>
  <component
    :is="tag"
    v-if="premise"
    :to="link"
    class="premise-card"
    :class="{
      __popup: popup,
      __offscreen: offscreen,
      '__type-flat': typeFlat
    }"
  >
    <div class="premise-card_content">
      <card-plan
        v-if="plan"
        :plan="plan"
        :premise="premise"
        :show-floor="showFloor"
      />
      <div class="premise-card_title">
        <div
          class="p premise-card_title_text __bold"
          :class="{ '__full': altView }"
          v-html="title"
        />
        <span
          v-if="!isParking && !isStoreroom"
          class="p premise-card_title_area __bold"
          :class="{
            'premise-prop-dotted': !altView
          }"
        >
          {{ typeFlat ? 'от ' : '' }}{{ premise.area|toArea }}
        </span>
      </div>
      <div class="premise-card_props small-text">
        <template v-if="!isParking && !isStoreroom">
          <span v-html="sectionTitle" />
          <span v-if="!typeFlat" class="premise-prop-dotted">
            Этаж {{ premise.floor.title }} из {{ maxFloor }}
          </span>
          <span v-else class="premise-prop-dotted">
            от {{ price|toCurrency|toPrice }}
          </span>
        </template>
        <template v-else>
          Площадь {{ premise.area|toArea }}
        </template>
      </div>
      <div v-if="!typeFlat" class="premise-card_price h4">
        <!-- {{ price|toCurrency|toPrice }} -->
        <premise-price :premise="premise" />
      </div>
    </div>
    <v-button
      v-if="isMobile && (isFlat || isCommerce) && !typeFlat"
      :to="premise.link"
      orange
      full
      class="premise-card_button"
    >
      Подробнее
    </v-button>
    <v-button
      v-if="isMobile && (isParking || isStoreroom)"
      orange
      full
      class="premise-card_button"
      @click="showCallbackForm"
    >
      Оставить заявку
    </v-button>
  </component>
  <div
    v-else
    class="premise-card"
  >
    <div class="premise-card_content">
      <card-plan />
      <div class="premise-card_title">
        <span class="premise-card_title_placeholder skeleton __contrast" />
        <span class="premise-prop-dotted">
          <span class="premise-card_title_area skeleton __accent" />
        </span>
      </div>
      <div class="premise-card_props">
        <span class="premise-card_props_section skeleton __invert" />
        <div class="premise-prop-dotted">
          <span class="premise-card_props_floor skeleton __invert" />
        </div>
      </div>
      <div class="premise-card_price skeleton __contrast" />
    </div>
    <div class="v-button premise-card_button skeleton __accent __full" />
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import CardPlan from './CardPlan'
import { VStreets, VSlider } from '@/components/UI'
import { screenSize } from '@/mixins'
import { PREMISE_TYPE_MAP, SECTIONS } from '@/store/getters'
import { toRoom, toNumber } from '@/filters'
import { SET_MODAL } from '@/store/mutations'
import { CALLBACK } from '@/store/Modal/types'
import { getPremiseDescTemplate } from '@/components/Catalog/Common/getPremiseDescTemplate'
import { FORM_RESERVE } from '@/store/Form/types'
import PremisePrice from '@/components/Catalog/Common/PremisePrice'

export default {
  name: 'premise-card',
  components: {
    VStreets,
    VSlider,
    CardPlan,
    PremisePrice
  },
  mixins: [screenSize],
  props: {
    premise: {
      type: Object
    },
    showFloor: {
      type: Boolean
    },
    popup: {
      type: Boolean
    },
    offscreen: {
      type: Boolean
    },
    altView: {
      type: Boolean
    },
    typeFlat: {
      type: Boolean
    }
  },
  computed: {
    ...mapGetters({
      premiseTypes: PREMISE_TYPE_MAP,
      sections: SECTIONS
    }),
    link () {
      return this.typeFlat ? `/filters/?room=${this.premise.room.title}` : this.premise.link
    },
    price () {
      return this.premise && getPropFromArray(this.premise.price, 'rub', 'currency', 'value')
    },
    section () {
      return this.premise && this.sections.find(section => section._id === this.premise.section._id)
    },
    maxFloor () {
      const floorNums = this.section?.floor.map(floor => Number(floor.title))
      return Math.max(...floorNums)
    },
    plan () {
      let plan = ''
      if (this.premise) {
        plan = getPropFromArray(this.premise.images, 'furniture', '_name')
        if (!plan) {
          plan = getPropFromArray(this.premise.images, 'noFurniture', '_name')
        }
      }
      return plan
    },
    isMobile () {
      return this.$vssWidth < 900
    },
    tag () {
      let tag = 'nuxt-link'
      if (this.isMobile || this.popup || this.isParking) {
        tag = 'div'
      }
      return tag
    },
    isFlat () {
      return this.premise._type._id === this.premiseTypes.flat._id
    },
    isCommerce () {
      return this.premise._type._id === this.premiseTypes.commerce._id
    },
    isParking () {
      return this.premise._type._id === this.premiseTypes.parking._id
    },
    isStoreroom () {
      return this.premise._type._id === this.premiseTypes.storerooms._id
    },
    title () {
      return this.isCommerce
        ? `Помещение ${toNumber(this.premise.number)}`
        : this.isParking
          ? `Место ${toNumber(this.premise.number)}`
          : this.isStoreroom
            ? `Кладовая ${toNumber(this.premise.number)}`
            : this.typeFlat
              ? `${toRoom(this.premise.room.title)}`
              : `${toRoom(this.premise.room.title)} ${toNumber(this.premise.number)}`
    },
    sectionTitle () {
      return this.isParking
        ? `${this.premise.turn.title}`
        : `Секция ${toNumber(this.premise.turn.num)}`
    }
  },
  updated () {
    this.handleUpdate()
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    clientMounted () {
      this.handleUpdate()
    },
    handleUpdate () {
      this.$emit('updated')
    },
    showCallbackForm () {
      this.setModal({
        type: CALLBACK,
        data: {
          fields: {
            flatId: this.premise._id
          },
          title: 'Оставить заявку',
          formType: FORM_RESERVE,
          desc: getPremiseDescTemplate({
            title: this.title,
            area: this.premise.area,
            price: this.price
          })
        }
      })
    }
  }
}
</script>

<style lang="postcss">
  .premise-card {
    background: var(--c-white);
    text-decoration: none;
    position: relative;
    min-width: 0;
    @media (--min-tablet) {
      transition: box-shadow .3s ease-in-out;
      &:before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        right: 0;
        pointer-events: none;
        border: 1px solid var(--c-blue-20);
        transition: all .3s ease-in-out;
        opacity: 0;
      }
      &:hover {
        box-shadow: 0px 4px 10px rgba(18, 49, 64, 0.12);
      }
      &:hover,
      &.__popup {
        &:before {
          left: 8px;
          top: 8px;
          bottom: 8px;
          right: 8px;
          opacity: 1;
        }
      }
      &.__popup {
        position: absolute;
        pointer-events: none;
        max-width: 260px;
        width: max-content;
        z-index: var(--z-content-1);
      }
      &.__offscreen {
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        max-width: 260px;
      }
    }
    &.__type-flat {
      display: block;
      height: 100%;
      & .premise-card_content {
        background: var(--c-white);
      }
    }
  }
  .premise-card_content {
    padding: 24px 24px 22px;
    @media (--min-tablet) {
      padding-bottom: 30px;
    }
  }
  .premise-card_title {
    color: var(--c-main-blue);
    font-weight: var(--w-bold);
    display: flex;
    flex-wrap: wrap;
    margin-bottom: 5px;
  }
  .premise-prop-dotted {
    position: relative;
    display: inline-block;
    padding-left: 20px;
    &:before {
      content: '';
      position: absolute;
      top: 50%;
      margin-top: -2px;
      left: 8px;
      width: 4px;
      height: 4px;
      background: var(--c-blue-20);
    }
  }
  .premise-card_title_area {
    color: var(--c-main-orange);
    &.skeleton {
      height: 22.4px;
      width: 46px;
    }
    &:before {
      background: var(--c-main-orange);
    }
  }
  .premise-card_props {
    display: flex;
    flex-wrap: wrap;
    color: var(--c-blue-95);
    margin-bottom: 16px;
  }
  .premise-card_price {
    color: var(--c-main-blue);
  }
  .premise-card_button {
    @media (--min-tablet) {
      display: none;
    }
  }
  .premise-card_title_placeholder {
    &.skeleton {
      height: 22.4px;
      width: 130px;
    }
  }
  .premise-card_props_section {
    &.skeleton {
      height: 16.8px;
      width: 74px;
    }
  }
  .premise-card_props_floor {
    height: 16.8px;
    width: 40px;
  }
  .premise-card_price {
    &.skeleton {
      height: 19px;
      width: 90px;
    }
  }
  .premise-card_title_text {
    &.__full {
      width: 100%;
    }
  }
</style>
