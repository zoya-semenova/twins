<template>
  <div class="calculator-filters">
    <h3 class="calculator-filters_title">
      Ипотечный калькулятор
    </h3>
    <v-filters
      v-if="fields"
      class="calculator-filters_filters"
      :fields="fields"
      :components-map="componentsMap"
      field-component-name="v-field"
      :show-params="false"
      immediate
      send-all-fields
      @show-result="handleFiltersChange"
    >
      <template #actions>
        <span />
      </template>
      <template #after-fields>
        <v-field v-if="initialFeeInited" title="Первоначальный взнос,₽">
          <single-range
            single
            name="initialFee"
            v-bind="initialFee"
            :unit="initialFeePercent"
            @input="handleInitialFeeChange"
          />
        </v-field>
        <v-field
          v-else
          skeleton
        />
      </template>
    </v-filters>
    <div v-else class="calculator-filters_filters">
      <div class="v-filters_fields">
        <v-field
          v-for="field in 3"
          :key="field"
          skeleton
        />
      </div>
    </div>
    <div class="calculator-filters_sum">
      <p>Сумма кредита:</p>
      <h5 v-if="creditSum">
        {{ creditSum|toCurrency|toPrice }}
      </h5>
    </div>
    <v-button
      full
      orange
      hover="white"
      @click="openCallback"
    >
      Заказать консультацию
    </v-button>
  </div>
</template>

<script>
import VFilters from '@phoenix-cg/v-filters'
import componentsMap from './componentsMap'
import { VField } from '@/components/UI'
export default {
  components: {
    VField,
    VFilters
  },
  props: {
    fields: Array
  },
  data () {
    return {
      componentsMap,
      params: {},
      processedFields: null,
      initialFeePercentRange: [20.1, 90],
      initialFeeInited: false,
      initialFee: {
        interval: [0, 1],
        min: 0,
        max: 1,
        value: [0]
      }
    }
  },
  computed: {
    paramsToSend () {
      return {
        ...this.params,
        initialFee: this.initialFee.value
      }
    },
    initialFeePercent () {
      let initialFeePercent = 0
      const [initialFee] = this.initialFee.value
      if (this.params.price && initialFee) {
        const [price] = this.params.price
        const fraction = 100
        initialFeePercent = Math.round(initialFee / price * fraction)
      }
      return `${initialFeePercent}%`
    },
    creditSum () {
      let creditSum = 0
      const [initialFee] = this.initialFee.value
      if (this.params.price && initialFee) {
        const [price] = this.params.price
        creditSum = price - initialFee
      }
      return creditSum
    }
  },
  methods: {
    getPercent (price, percent) {
      const fraction = 100
      return Math.round(+price / fraction * +percent)
    },
    setInitialFee (params) {
      if (!params.price) {
        return
      }
      const [price] = params.price
      const priceRange = this.initialFeePercentRange.map(percent => this.getPercent(price, percent))
      let [initialFee] = this.initialFee.value
      initialFee = Math.min(priceRange[1], initialFee)
      initialFee = Math.max(priceRange[0], initialFee)
      this.initialFee = {
        interval: priceRange,
        min: priceRange[0],
        max: priceRange[1],
        value: [initialFee]
      }
      this.initialFeeInited = true
    },
    handleFiltersChange (params) {
      this.params = params
      this.setInitialFee(params)
      this.showResult()
    },
    handleInitialFeeChange (value) {
      this.initialFee.value = value
      this.showResult()
    },
    showResult () {
      this.$emit('show-result', this.paramsToSend)
    },
    openCallback () {
      this.$emit('open-callback')
    }
  }
}
</script>

<style lang="postcss">
.calculator-filters {
  position: relative;
  background: var(--c-dark-blue);
  width: calc(100% + 4rem);
  padding: 4rem 2rem;
  color: var(--c-white);
  flex-shrink: 0;
  margin: 0 -2rem;
  &:before {
    content: '';
    position: absolute;
    display: none;
    left: 8px;
    top: 8px;
    right: 8px;
    bottom: 8px;
    border: 1px solid var(--c-blue-60);
    pointer-events: none;
  }
  @media (--min-tablet) {
    margin: 0;
    width: 100%;
  }
  @media (--min-desktop) {
    padding: 6rem;
    &:before {
      display: block;
    }
  }
  @media (--min-desktop) {
    position: sticky;
    top: 96px;
    margin-bottom: 0;
  }
}
.calculator-filters_title {
  margin-bottom: 3.2rem;
}
.calculator-filters_filters {
  margin-bottom: 3.8rem;
  & .v-filters_fields {
    display: grid;
    gap: 3rem;
  }
}
.calculator-filters_sum {
  display: flex;
  justify-content: space-between;
  margin-bottom: 3.5rem;
}
</style>
