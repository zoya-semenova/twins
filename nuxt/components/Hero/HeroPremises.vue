<template>
  <div
    v-if="complex"
    class="hero-premises"
  >
    <div
      class="hero-premises_wrapper wrapper"
    >
      <card-list
        class="hero-premises_content"
        :pose="pose"
      >
        <hero-premises-card
          v-for="(premiseItem) in complex.premise"
          :key="premiseItem.id"
          :premise-data="premiseItem"
        />
      </card-list>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import pose from 'vue-pose'
import { COMPLEX } from '@/store/getters'
import HeroPremisesCard from '@/components/Hero/HeroPremisesCard'
import { animateComponent } from '@/mixins'

export default {
  components: {
    HeroPremisesCard,
    CardList: pose.div({ visible: { staggerChildren: 80 } })
  },
  mixins: [animateComponent],
  props: {
    isAnimate: {
      type: Boolean,
      default: true
    }
  },
  data () {
    return {
      lazyComponentObserverConfig: {
        rootMargin: '0px 0px 0px 0px',
        threshold: 0.8
      }
    }
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX
    })
  }
}
</script>

<style lang="postcss">
.hero-premises_wrapper {
  padding: 4rem 0;
  @media (--min-phone) {
   padding: 0 0 8rem;
  }
  @media (--min-tablet) {
    padding: 0 0 10rem;
  }
}
.hero-premises_content {
  margin: 0 2rem;
  display: flex;
  gap: 20px;
  padding-bottom: 14px;
  overflow-x: auto;
  overflow-y: visible;
  @media (--min-phone) {
    margin: -8rem 2rem 0;
  }
  @media (--min-desktop) {
    margin: -18rem 0 0;
  }
}
</style>
