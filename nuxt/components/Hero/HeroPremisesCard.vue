<template>
  <card-container class="hero-premises-card-container">
    <nuxt-link
      class="hero-premises-card __no_decor"
      :to="premiseData.link"
      :class="{ __disabled: premiseData._count === 0 }"
    >
      <div class="hero-premises-card_title">
        <h3 class="hero-premises-card_title_item">
          {{ premiseData.title }}
        </h3>
        <arrow-icon
          class="hero-premises-card_title_icon"
          width="32"
          height="32"
        />
      </div>
      <div v-html="premiseData._count === 0 ? premiseData.emptyDesc : premiseData.desc" />
      <img
        loading="lazy"
        class="hero-premises-card_image"
        :src="premiseData.image"
      >
    </nuxt-link>
  </card-container>
</template>

<script>
import pose from 'vue-pose'
import ArrowIcon from '@/assets/svg/arrow.svg?inline'
import { fadeIn } from '@/animations'

export default {
  components: {
    ArrowIcon,
    CardContainer: pose.div(fadeIn({ duration: 1100 }))
  },
  props: {
    premiseData: {
      type: Object,
      required: true
    }
  }
}
</script>

<style lang="postcss">
.hero-premises-card-container {
  width: 250px;
  min-width: 250px;
  height: 320px;
  opacity: 0;
  @media (--min-tablet) {
    width: calc(100% / 4);
    height: 400px;
  }
  @media (--min-desktop-lg) {
    height: 420px;
  }
}
.hero-premises-card {
  position: relative;
  transition: all .3s ease-in-out;
  display: block;
  width: 100%;
  height: 100%;
  padding: 28px;
  background: var(--c-white);
  outline: 1px solid color-mod(var(--c-main-blue) a(.4));
  outline-offset: -8px;
  color: var(--c-main-blue);
  &:hover {
    background: var(--c-dark-blue);
    color: var(--c-white);
    outline: 1px solid color-mod(var(--c-white) a(.4));
    @media (--min-tablet) {
      & .hero-premises-card_title_icon {
        opacity: 1;
      }
    }
  }
  &.__disabled {
    pointer-events: none;
  }
}
.hero-premises-card_title {
  display: flex;
  justify-content: space-between;
}
.hero-premises-card_image {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  width: 100%;
}
.hero-premises-card_title_item {
  width: 170px;
}
.hero-premises-card_title_icon {
  transition: opacity .3s ease-in-out;
  min-width: 32px;
  min-height: 32px;
  opacity: 1;
  @media (--min-tablet) {
    opacity: 0;
  }
}

</style>
