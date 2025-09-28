<template>
  <div
    v-if="premise"
    class="premise-card-inline"
    :class="{
      __popup: popup,
      __offscreen: offscreen
    }"
  >
    <div class="premise-card-inline_content __bold">
      <div class="p" v-html="premise.number" />
      <div class="p">
        {{ premise.area|toArea }}
      </div>
      <div class="p" v-html="premise.turn.title" />
      <div class="p">
        {{ price|toCurrency|toPrice }}
      </div>
      <v-button
        transparent
        class="premise-card-inline_button"
        @click="showCallbackForm"
      >
        Оставить заявку
      </v-button>
    </div>
  </div>
  <div
    v-else
    class="premise-card-inline"
  >
    <div class="premise-card-inline_content">
      <div class="premise-card-inline_title">
        <span class="premise-card-inline_title_placeholder skeleton __contrast" />
      </div>
      <div class="premise-card-inline_title_area skeleton">
        <span class="skeleton __accent" />
      </div>
      <div class="premise-card-inline_props">
        <span class="premise-card-inline_props_section skeleton __invert" />
        <span class="premise-card-inline_props_floor skeleton __invert" />
      </div>
      <div class="premise-card-inline_price skeleton __contrast" />
      <div class="v-button premise-card-inline_button skeleton __accent" />
    </div>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import { screenSize } from '@/mixins'
import { PREMISE_TYPE_MAP } from '@/store/getters'
import { getPremiseDescTemplate } from '@/components/Catalog/Common/getPremiseDescTemplate'
import { SET_MODAL } from '@/store/mutations'
import { CALLBACK } from '@/store/Modal/types'
import { toNumber, toRoom } from '@/filters'
import { FORM_RESERVE } from '@/store/Form/types'
export default {
  mixins: [screenSize],
  props: {
    premise: {
      type: Object
    },
    popup: {
      type: Boolean
    },
    offscreen: {
      type: Boolean
    }
  },
  computed: {
    ...mapGetters({
      premiseTypes: PREMISE_TYPE_MAP
    }),
    price () {
      return this.premise && getPropFromArray(this.premise.price, 'rub', 'currency', 'value')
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
            : `${toRoom(this.premise.room.title)} ${toNumber(this.premise.number)}`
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
          formType: FORM_RESERVE,
          title: 'Оставить заявку',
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
  .premise-card-inline {
    background: var(--c-white);
    text-decoration: none;
    position: relative;
  }
  .premise-card-inline_content {
    padding: 24px 24px 22px;
    & .p {
      margin-bottom: 5px;
    }
    @media (--min-phone) {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr 1fr 175px;
      align-items: center;
      & .p {
        margin-bottom: 0;
      }
    }
    @media (--min-tablet) {
      padding: 20px 40px 20px 40px;
    }
  }
  .premise-card-inline_title_area {
    color: var(--c-main-orange);
    &.skeleton {
      height: 22.4px;
      width: 46px;
    }
    &:before {
      background: var(--c-main-orange);
    }
  }
  .premise-card-inline_props {
    display: flex;
    flex-wrap: wrap;
    color: var(--c-blue-95);
  }
  .premise-card-inline_price {
    color: var(--c-main-blue);
  }
  .premise-card-inline_title_placeholder {
    &.skeleton {
      height: 22.4px;
      width: 130px;
    }
  }
  .premise-card-inline_props_section {
    &.skeleton {
      height: 16.8px;
      width: 74px;
    }
  }
  .premise-card-inline_props_floor {
    height: 16.8px;
    width: 40px;
  }
  .premise-card-inline_price {
    &.skeleton {
      height: 19px;
      width: 90px;
    }
  }
  .premise-card-inline_button {
    &.skeleton {
      height: 46px;
      width: 174px;
    }
  }
</style>
