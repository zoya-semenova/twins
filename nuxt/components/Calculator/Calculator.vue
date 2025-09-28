<template>
  <div class="calculator">
    <div class="calculator_wrapper-filters">
      <calculator-filters
        :fields="fields"
        @show-result="changeFilters"
        @open-callback="openCallback"
      />
    </div>
    <calculator-content
      :tabs="tabs"
      :programs="programs"
      :remainder-value="remainderValue"
      @change-tab="changeTab"
      @load-more="getNextPage"
      @open-callback="openProgramCallback"
    />
  </div>
</template>

<script>
import { mapMutations } from 'vuex'
import CalculatorFilters from './CalculatorFilters'
import CalculatorContent from './CalculatorContent'
import MortgageService from '@/services/Mortgage/Mortgage.service'
import { SET_MODAL } from '@/store/mutations'
import { CALLBACK } from '@/store/Modal/types'
import { MORTGAGE } from '@/store/Form/types'
import { toCurrency } from '@/filters'
export default {
  components: {
    CalculatorFilters,
    CalculatorContent
  },
  props: {
    premiseId: {
      type: String
    }
  },
  data () {
    return {
      fields: null,
      tabs: null,
      programs: null,
      filtersParams: null,
      tabParams: null,
      defaultPage: 1,
      currentPage: 1,
      limit: 8,
      remainderValue: null,
      params: {}
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    clientMounted () {
      this.getFields()
    },
    async getFields () {
      const params = {}
      if (this.premiseId) {
        params.flatId = [this.premiseId]
      }
      const { field } = await MortgageService.getFields(params)
      this.fields = field
    },
    async getTabs (params) {
      const { mortgage } = await MortgageService.getTabs(params)
      this.tabs = mortgage
    },
    async getPrograms (params) {
      const { mortgage, paginate } = await MortgageService.getPrograms(params)
      this.programs = mortgage
      this.remainderValue = paginate.remainderValue
    },
    changeFilters (params) {
      this.filtersParams = params
      this.currentPage = this.defaultPage
      this.getTabs(params)
      this.getPrograms(params)
    },
    changeTab (tab) {
      const params = {
        ...this.filtersParams,
        tabId: [tab._id],
        limit: [this.limit],
        page: [this.currentPage]
      }
      this.getPrograms(params)
    },
    getNextPage () {
      this.currentPage++
      const params = {
        ...this.filtersParams,
        limit: [this.limit],
        page: [this.currentPage]
      }
      this.getPrograms(params)
    },
    openProgramCallback (program) {
      const programText = `<p>Программа: ${program.bank.title} ${program.title}</p>`
      this.openCallback(programText)
    },
    openCallback (commentText = '') {
      const paramsMap = {
        price: (field) => `<p>Цена: ${toCurrency(field[0])} ₽</p>`,
        term: (field) => `<p>Срок кредита: ${field[0]} лет</p>`,
        initialFee: (field) => `<p>Первоначальный взнос: ${toCurrency(field[0])} ₽</p>`
      }
      let comment = Object.keys(paramsMap).reduce((acc, fieldKey) => {
        const field = this.filtersParams[fieldKey]
        if (field) {
          acc += paramsMap[fieldKey](field)
        }
        return acc
      }, commentText)
      if (this.premiseId) {
        const link = window.location.href
        comment += `<p>Квартира: <a href="${link}">${link}</a></p>`
      }
      this.setModal({
        type: CALLBACK,
        data: {
          formType: MORTGAGE,
          fields: {
            comment
          }
        }
      })
    }
  }
}
</script>

<style lang="postcss">
.calculator {
  margin-bottom: 10rem;
  @media (--min-tablet) {
    display: grid;
    gap: 4rem;
    grid-template-columns: 360px 1fr;
  }
  @media (--min-desktop) {
    grid-template-columns: 445px 1fr;
  }
}
.calculator_wrapper-filters {
  margin-bottom: 4rem;
  @media (--min-tablet) {
    margin-bottom: 0;
    padding: 0 2rem 0;
  }
  @media (--min-desktop) {
    padding: 0;
  }
}
</style>
