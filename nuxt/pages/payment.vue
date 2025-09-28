<template>
  <div class="payment bg-blue">
    <lazy-hydrate when-idle>
      <seo-hero :data="hero" />
    </lazy-hydrate>
    <wrapper>
      <lazy-hydrate when-idle>
        <factoids
          class="payment_factoids"
          :list="payment"
          light
        />
      </lazy-hydrate>
      <lazy-hydrate when-idle>
        <calculator />
      </lazy-hydrate>
    </wrapper>
    <div class="payment_bg-main-blue bg-main-blue">
      <lazy-hydrate when-idle>
        <filters-short />
      </lazy-hydrate>
      <lazy-hydrate when-idle>
        <form-with-image />
      </lazy-hydrate>
    </div>
  </div>
</template>

<script>
/* eslint-disable */
import { mapGetters } from 'vuex'
import LazyHydrate from 'vue-lazy-hydration'
import { mixins } from '@/page-mixins'
import { GET_PAYMENT, GET_HERO } from '@/store/Payment/actions'
import { PAYMENT, HERO } from '@/store/Payment/getters'
import Calculator from '@/components/Calculator/Calculator'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'
import SeoHero from '@/components/Seo/SeoHero'
import Factoids from '@/components/Factoids/Factoids'

export default {
  components: {
    FiltersShort,
    FormWithImage,
    LazyHydrate,
    Calculator,
    SeoHero,
    Factoids
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(`Payment/${GET_PAYMENT}`)
    await store.dispatch(`Payment/${GET_HERO}`)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/payment/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Payment', {
      hero: HERO,
      payment: PAYMENT
    })
  }
}
</script>

<style lang="postcss">
.payment_bg-main-blue {
  padding-top: 10rem;
}
.payment_factoids {
  margin-bottom: 8rem;
  @media (--min-tablet) {
    margin-bottom: 10rem;
  }
}
</style>
