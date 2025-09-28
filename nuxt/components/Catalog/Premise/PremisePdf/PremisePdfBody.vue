<template>
  <div class="premise-pdf-body">
    <div class="price-disclaimer_content small-text __pdf">
      <info-icon />
      <p>
        Стоимость указана без учета действующих специальных предложений.
        Подробности Вы можете уточнить в отделе продаж
      </p>
    </div>
    <div class="premise-pdf-body_logo">
      <img
        loading="lazy"
        src="@/assets/images/logo-dark.svg"
        alt="ЖК «Твинс»"
      >
    </div>

    <div class="premise-pdf-body_info">
      <div class="premise-pdf-body_info-wrap">
        <h1 class="premise-info_title" v-html="title" />
        <div class="premise-info_price h3">
          <template v-if="price && price !== 0">
            {{ price|toCurrency|toPrice }}
          </template>
          <template v-else>
            Цена по запросу
          </template>
        </div>
        <premise-specs
          :premise="premise"
        />
      </div>
      <div class="premise-pdf-body_visual-floor">
        <floor-plan
          :premises="[premise]"
          class="plan-views_slide_floor-plan"
          preview
          :premise-id="premise._id"
          :floor-id="premise.floor._id"
        />
      </div>
    </div>

    <div class="premise-pdf-body_plan">
      <premise-plan
        :premise="premise"
        class="plan-views_slide_img-plan"
      />
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import { PREMISE_TYPE_MAP } from '@/store/getters'
import { toNumber, toRoom } from '@/filters'
import PremiseSpecs from '@/components/Catalog/Premise/PremiseSpecs'
import FloorPlan from '@/components/Catalog/Visual/FloorPlan/FloorPlan'
import PremisePlan from '@/components/Catalog/Common/PremisePlan'
import InfoIcon from '@/assets/svg/info.svg?inline'
export default {
  components: {
    PremiseSpecs,
    FloorPlan,
    PremisePlan,
    InfoIcon
  },
  props: {
    premise: {
      type: Object
    }
  },
  computed: {
    ...mapGetters({
      premiseTypes: PREMISE_TYPE_MAP
    }),
    price () {
      return getPropFromArray(this.premise.price, 'rub', 'currency', 'value')
    },
    isCommerce () {
      return this.premise._type._id === this.premiseTypes.commerce._id
    },
    title () {
      return this.isCommerce ? `Помещение ${toNumber(this.premise.number)}` : toRoom(this.premise.room.title)
    }
  }
}
</script>

<style lang="postcss">
.premise-pdf-body {
  position: relative;
  display: flex;
  gap: 187px;
  & .premise-info_title {
    margin-bottom: 16px;
  }
  & .premise-info_price {
    margin-bottom: 40px;
  }
}
.premise-pdf-body_logo {
  position: absolute;
  top: 0;
  right: 0;
  width: 108px;
  height: 48px;
  & img {
    width: 100%;
  }
}
.premise-pdf-body_info {
  display: flex;
  flex-direction: column;
  width: 270px;
  gap: 128px;
}
.premise-pdf-body_plan {
  margin-top: 48px;
  flex: 1;
  & img {
    max-height: 650px;
  }
}
</style>
