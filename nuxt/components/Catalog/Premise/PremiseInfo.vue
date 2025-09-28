<template>
  <div v-if="premise" class="premise-info framed">
    <div class="premise-info_top">
      <h1 class="premise-info_title" v-html="title" />
      <premise-specs
        key="1"
        :premise="premise"
        :premise-floor-list="premiseFloorList"
      />
      <div v-if="premise._status._name !== 'sold'" class="premise-info_price h3">
        <premise-price :premise="premise" />
        <p v-if="premise._status._name === 'reserved'">
          Квартира забронирована. Вы можете
          встать в очередь на эту квартиру.
        </p>
      </div>
      <p v-else>
        Квартира продана. Вы можете посмотреть
        на другом этаже или оставьте заявку и мы
        подберем по Ваши пожеланиям.
      </p>
    </div>
    <div class="premise-info_bottom">
      <v-button
        :orange="isMobile"
        :blue="!isMobile"
        full
        :hover="isMobile ? 'blue' : 'transparent'"
        @click="showCallbackForm"
      >
        Отправить заявку
      </v-button>
      <v-button
        v-if="premise._status._name !== 'sold'"
        class="premise-info_pdf-button"
        white
        :href="premise.linkPdf"
        target="blank"
        full
        hover="transparent"
      >
        <download-icon width="24" height="24" />
        Скачать pdf
      </v-button>
    </div>
  </div>
  <div v-else class="premise-info framed">
    <div class="premise-info_top">
      <h1 class="premise-info_title skeleton" />
      <premise-specs key="2" />
      <div class="premise-info_price skeleton" />
    </div>
    <div class="premise-info_bottom">
      <div class="v-button __full __accent skeleton" />
      <div class="v-button __full skeleton __invert premise-info_pdf-button" />
    </div>
  </div>
</template>

<script>
import { getPropFromArray } from '@phoenix-cg/utils'
import { mapGetters, mapMutations } from 'vuex'
import PremiseSpecs from './PremiseSpecs'
import { PREMISE_TYPE_MAP } from '@/store/getters'
import DownloadIcon from '@/assets/svg/download.svg?inline'
import { screenSize } from '@/mixins'
import CatalogService from '@/services/Catalog/Catalog.service'
import { toRoom, toNumber } from '@/filters'
import { SET_MODAL } from '@/store/mutations'
import { CALLBACK } from '@/store/Modal/types'
import { getPremiseDescTemplate } from '@/components/Catalog/Common/getPremiseDescTemplate'
import { FORM_RESERVE } from '@/store/Form/types'
import PremisePrice from '@/components/Catalog/Common/PremisePrice'

export default {
  components: {
    DownloadIcon,
    PremiseSpecs,
    PremisePrice
  },
  mixins: [screenSize],
  props: {
    premise: {
      type: Object
    }
  },
  data () {
    return {
      premiseFloorList: null
    }
  },
  computed: {
    ...mapGetters({
      premiseTypes: PREMISE_TYPE_MAP
    }),
    isMobile () {
      return this.$vssWidth < 1200
    },
    price () {
      let price = ''
      if (this.premise) {
        price = getPropFromArray(this.premise.price, 'rub', 'currency', 'value')
      }
      return price
    },
    isCommerce () {
      return this.premise?._type._id === this.premiseTypes.commerce._id
    },
    title () {
      return this.isCommerce ? `Помещение ${toNumber(this.premise?.number)}` : toRoom(this.premise?.room.title)
    }
  },
  watch: {
    premise (premise) {
      if (premise) {
        this.getPremisesOnOtherFloors()
      }
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    async getPremisesOnOtherFloors () {
      const params = {
        typeId: [this.premise.flatType?._id]
      }
      const { list } = await CatalogService.getPremises(params)
      this.premiseFloorList = list.sort((premiseA, premiseB) => {
        return Number(premiseB.floor.title) - Number(premiseA.floor.title)
      })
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
  .premise-info {
    background: var(--c-white);
    color: var(--c-main-blue);
    flex-shrink: 0;
    display: flex;
    flex-direction: column;
    margin: 0 -20px;
    &:before {
      top: 12px;
      left: 12px;
      right: 12px;
      bottom: 12px;
      display: none;
    }
    @media (--min-tablet) {
      max-width: 300px;
      margin: 0;
    }
    @media (--min-desktop) {
      max-width: 350px;
      &:before {
        display: block;
      }
    }
    @media (--min-desktop-lg) {
      max-width: 448px;
      width: 448px;
    }
  }
  .premise-info_top {
    padding: 24px 20px;
    flex-grow: 1;
    @media (--min-desktop) {
      padding: 60px 40px 40px;
    }
    @media (--min-desktop-lg) {
      padding: 60px 60px 40px;
    }
  }
  .premise-info_bottom {
    padding: 0 20px 40px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    & .premise-info_pdf-button {
      @media (--max-desktop) {
        background: var(--c-bg-blue);
      }
    }
    @media (--min-tablet) {
      padding-bottom: 70px;
    }
    @media (--min-desktop) {
      background: var(--c-main-orange);
      padding: 40px 40px 64px;
    }
    @media (--min-desktop-lg) {
      padding: 40px 60px 155px;
    }
  }
  .premise-info_title {
    &.skeleton {
      width: 260px;
      max-width: 100%;
      height: 28.8em;
      @media (--min-tablet) {
        height: 36px;
      }
      @media (--min-desktop-lg) {
        height: 45.59px;
      }
    }
  }
  .premise-info_price {
    margin-bottom: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
    &.skeleton {
      height: 24px;
      width: 125px;
      @media (--min-desktop-lg) {
        height: 26.39px;
      }
    }
  }
</style>
