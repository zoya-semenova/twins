<template>
  <div class="premise-payment bg-blue">
    <wrapper>
      <h2 class="premise-payment_title">
        Способы покупки
      </h2>
      <div class="premise-payment_list">
        <div
          v-for="payment in paymentList"
          :key="payment.id"
          class="premise-payment_list_item"
        >
          <img
            loading="lazy"
            :src="payment.icon"
            :alt="payment.title"
            class="premise-payment_list_item_icon"
          >
          <div class="premise-payment_list_item_content">
            <h3 class="premise-payment_list_item_title" v-html="payment.title" />
            <div class="premise-payment_list_item_desc" v-html="payment.text" />
          </div>
        </div>
      </div>
      <calculator :premise-id="premiseId" />
    </wrapper>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { PAYMENT } from '@/store/Payment/getters'
import Calculator from '@/components/Calculator/Calculator'

export default {
  components: {
    Calculator
  },
  props: {
    premiseId: {
      type: String
    }
  },
  computed: {
    ...mapGetters('Payment', {
      paymentList: PAYMENT
    })
  }
}
</script>

<style lang="postcss">
  .premise-payment {
    padding: 40px 0;
    @media (--min-desktop) {
      padding: 100px 0;
    }
    @media (--min-desktop-lg) {
      padding: 100px 0 200px
    }
  }
  .premise-payment_list {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    margin-bottom: 10rem;
    @media (--min-tablet) {
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    @media (--min-desktop) {
      gap: 40px;
    }
  }
  .premise-payment_list_item_title {
    color: var(--c-main-orange);
  }
  .premise-payment_list_item_icon {
    width: 24px;
    height: 24px;
  }
  .premise-payment_list_item {
    display: flex;
    gap: 40px;
    background: var(--c-white);
    padding: 40px;
    @media (--min-tablet) {
      flex-direction: column;
      gap: 24px;
    }
  }
</style>
