<template>
  <div class="premise-price">
    <template v-if="price && price.value !== 0">
      <template v-if="price.valueOld">
        <div class="premise-price_promo">
          {{ price.value|toCurrency|toPrice }}
          <div class="premise-price_shield">
            СКИДКА
          </div>
        </div>
        <div class="premise-price_old small-text">
          {{ price.valueOld|toCurrency|toPrice }}
        </div>
      </template>
      <template v-else>
        {{ price.value|toCurrency|toPrice }}
      </template>
    </template>
    <template v-else>
      Цена по запросу
    </template>
  </div>
</template>

<script>
import { getPropFromArray } from '@phoenix-cg/utils'
export default {
  props: {
    premise: Object
  },
  computed: {
    price () {
      let price = ''
      if (this.premise) {
        price = getPropFromArray(this.premise.price, 'rub', 'currency')
      }
      return price
    }
  }
}
</script>

<style lang="postcss">
.premise-price {
  margin-bottom: 0;
}
.premise-price_promo {
  display: flex;
  align-items: center;
  gap: 6px;
  color: var(--c-red);
}
.premise-price_shield {
  display: inline-flex;
  align-items: center;
  background: var(--c-red);
  line-height: 140%;
  font-size: 10px;
  color: var(--c-white);
  max-height: 18px;
  padding: 2px 6px;
  font-weight: var(--w-bold);
  text-transform: uppercase;
}
.premise-price_old {
  color: var(--c-blue-60);
  text-decoration: line-through;
}
</style>
