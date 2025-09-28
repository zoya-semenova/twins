<template>
  <div class="image-grid-item">
    <comopnent
      :is="isEven ? 'slide-left' : 'slide-right'"
      :pose="pose"
      class="image-grid-item_img"
      :class="{ __hidden: isAnimate }"
    >
      <img loading="lazy" :src="factoid.image">
    </comopnent>
    <div class="image-grid-item_info-wrap">
      <div class="image-grid-item_info-inner">
        <component
          :is="isEven ? 'slide-right' : 'slide-left'"
          :pose="pose"
          class="image-grid-item_info"
          :class="{ __hidden: isAnimate }"
        >
          <div class="image-grid-item_icon">
            <img loading="lazy" :src="factoid.icon">
          </div>
          <div class="image-grid-item_text">
            <h3 v-html="factoid.title" />
            <p v-html="factoid.text" />
          </div>
        </component>
      </div>
    </div>
  </div>
</template>

<script>
import pose from 'vue-pose'
import { animateComponent } from '@/mixins'
import { revealXLeft, revealXRight } from '@/animations'
export default {
  components: {
    SlideRight: pose.div(revealXRight({ duration: 1000 })),
    SlideLeft: pose.div(revealXLeft({ duration: 1000 }))
  },
  mixins: [animateComponent],
  props: {
    factoid: {
      type: Object
    },
    index: {
      type: Number
    }
  },
  data () {
    return {
      lazyComponentObserverConfig: {
        rootMargin: '0px 0px 0px 0px',
        threshold: 0.7
      }
    }
  },
  computed: {
    isEven () {
      return (this.index + 1) % 2 === 0
    }
  }
}
</script>

<style lang="postcss">
 .image-grid-item {
    position: relative;
    overflow: hidden;
    &:nth-child(even) {
      @media (--min-tablet) {
        & .image-grid-item_info {
          margin-left: 0;
          margin-right: auto;
        }
        & .image-grid-item_img {
          margin-left: auto;
        }
      }
    }
  }
  .image-grid-item_img {
    width: 100%;
    &.__hidden {
      opacity: 0;
    }
    & img {
      width: 100%;
      aspect-ratio: 1305 / 800;
      object-fit: cover;
    }
    @media (--min-tablet) {
      min-width: 880px;
      max-width: 68%;
    }
  }
  .image-grid-item_info-wrap {
    @media (--min-tablet) {
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
    }
  }
  .image-grid-item_info-inner {
    @media (--min-tablet) {
      display: flex;
      align-items: center;
      padding: 0 2rem 0;
      height: 100%;
    }
    @media (--min-desktop) {
      padding: 0;
      width: 1100px;
      margin: 0 auto;
    }
    @media (--min-desktop-lg) {
      width: 1420px;
    }
  }
  .image-grid-item_info {
    position: relative;
    padding: 2.8rem;
    margin: -80px 2rem 0;
    background: var(--c-white);
    color: var(--c-main-blue);
    z-index: var(--z-content-1);
    &.__hidden {
      opacity: 0;
    }
    &:before {
      content: '';
      position: absolute;
      top: 8px;
      left: 8px;
      right: 8px;
      bottom: 8px;
      border: 1px solid var(--c-main-blue);
      opacity: .4;
    }
    @media (--min-phone) {
      display: flex;
      gap: 16px;
      margin: -80px 15rem 0;
    }
    @media (--min-tablet) {
      flex-direction: column;
      max-width: 435px;
      min-height: 300px;
      margin: 0;
      margin-left: auto;
    }
    @media (--min-desktop-lg) {
      max-width: 568px;
      min-height: 400px;
    }
  }
  .image-grid-item_icon {
    display: none;
    @media (--min-phone) {
      display: block;
      width: 40px;
      height: 40px;
    }
  }
</style>
