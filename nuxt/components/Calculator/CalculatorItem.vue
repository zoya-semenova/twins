<template>
  <div class="calculator-item">
    <spoiler
      v-if="item"
      :item="item"
      :active="active"
      @spoiler-click="handleClickItem"
    >
      <template #head>
        <div class="calculator-item_head">
          <div class="calculator-item_programm-info">
            <div class="calculator-item_logo">
              <img :src="item.bank.logo" :alt="item.bank.title">
            </div>
            <div class="calculator-item_programm">
              <div class="small-text">
                {{ item.bank.title }}
              </div>
              <h5>{{ item.title }}</h5>
            </div>
          </div>
          <div class="calculator-item_head-chars">
            <calculator-chars
              v-for="item in chars.head"
              :key="item._id"
              :item="item"
            />
          </div>
        </div>
      </template>
      <template #body>
        <div class="calculator-item_body-title small-text __bold">
          Условия кредитования
        </div>
        <div class="calculator-item_body-chars">
          <calculator-chars
            v-for="item in chars.body"
            :key="item._id"
            :item="item"
          />
        </div>
        <div class="calculator-item_body-desc user-text" v-html="item.desc" />
        <v-button
          orange
          hover="white"
          @click="openCallback"
        >
          Заказать консультацию
        </v-button>
      </template>
    </spoiler>
    <spoiler v-else skeleton />
  </div>
</template>

<script>
import CalculatorChars from './CalculatorChars'
import { Spoiler } from '@/components/UI'
import {
  toPercent,
  toCurrency
} from '@/filters'
export default {
  components: {
    Spoiler,
    CalculatorChars
  },
  props: {
    item: Object,
    active: Boolean
  },
  computed: {
    chars () {
      return {
        head: [
          { _id: 1, title: 'Ставка', value: toPercent(this.item.rate, true) },
          { _id: 2, title: 'Платеж', value: this.getPayment(this.item.payment) }
        ],
        body: [
          { _id: 1, title: 'Ставка', value: toPercent(this.item.rate, true) },
          { _id: 2, title: 'Срок кредита', value: this.getTerm(this.item.term) },
          { _id: 3, title: 'Сумма кредита', value: this.getCreditAmount(this.item.creditAmount) },
          { _id: 4, title: 'Первый взнос', value: toPercent(this.item.initialFee, true) }
        ]
      }
    }
  },
  methods: {
    getPayment (val) {
      return `от ${toCurrency(val)} <span>руб/мес</span>`
    },
    getTerm (val) {
      return `до ${val} лет`
    },
    getCreditAmount (val) {
      return `до ${toCurrency(val)} руб.`
    },
    openCallback () {
      this.$emit('open-callback', this.item)
    },
    handleClickItem (item) {
      this.$emit('click-program', item)
    }
  }
}
</script>

<style lang="postcss">
.calculator-item_head {
  @media (--min-tablet) {
    display: flex;
    flex-wrap: wrap;
    gap: 50px
  }
  @media (--min-desktop-md) {
    gap: 100px
  }
}
.calculator-item_programm-info {
  display: flex;
  gap: 26px;
  margin-bottom: 2.4rem;
  @media (--min-phone) {
    width: 265px;
  }
  @media (--min-tablet) {
    margin-bottom: 0;
  }
}
.calculator-item_logo {
  display: flex;
  flex-shrink: 0;
  align-items: center;
  justify-content: center;
  width: 62px;
  height: 62px;
  background: var(--c-bg-blue);
}
.calculator-item_programm {
  & .small-text {
    color: var(--c-dark-blue);
  }
}
.calculator-item_head-chars {
  display: flex;
  gap: 44px;
  flex-wrap: wrap;
  @media (--min-desktop-md) {
    gap: 80px;
  }
}
.calculator-item_body-title {
  margin-bottom: 16px;
}
.calculator-item_body-chars {
  display: flex;
  flex-direction: column;
  gap: 20px;
  margin-bottom: 30px;
  @media (--min-tablet) {
    flex-direction: row;
    flex-wrap: wrap;
    gap: 50px;
    margin-bottom: 30px;
  }
}
.calculator-item_body-desc {
  margin-bottom: 3rem;
}
</style>
