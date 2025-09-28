<template>
  <div class="hero-shields-wrap">
    <div
      ref="realShields"
      class="hero-shields"
      :style="shieldsStyle"
    >
      <fade-transition>
        <letters-container
          v-if="isShieldVisible"
          class="hero-shields_item"
          :pose="pose"
        >
          <span
            v-for="(letter, index) in currentShield"
            :key="index"
            class="hero-shields_item_letter-wrap"
          >
            <letter class="hero-shields_item_letter" v-html="letter" />
          </span>
        </letters-container>
      </fade-transition>
    </div>
    <div ref="offscreenShields" class="hero-shields __offscreen">
      <p
        class="hero-shields_item"
      >
        <span
          v-for="(letter, index) in nextShield"
          :key="index"
          class="hero-shields_item_letter-wrap"
        >
          <span class="hero-shields_item_letter" v-html="letter" />
        </span>
      </p>
    </div>
  </div>
</template>

<script>
import { FadeTransition } from 'vue2-transitions'
import pose from 'vue-pose'
import { waitFor } from '@/utils'
import { animateComponent } from '@/mixins'
import { fadeIn } from '@/animations'

const lettersAnimationTimeout = 200

export default {
  components: {
    FadeTransition,
    LettersContainer: pose.p({ visible: { staggerChildren: 15 }, hidden: { staggerChildren: 15 } }),
    Letter: pose.span(fadeIn({ duration: lettersAnimationTimeout }))
  },
  mixins: [animateComponent],
  props: {
    shields: {
      type: Array
    }
  },
  data () {
    return {
      currentShieldIndex: 0,
      switchShieldTimeoutId: null,
      switchShieldTimeout: 5000,
      widthTransitionTimeout: 300,
      isShieldVisible: true,
      isSwitchEnabled: false,
      shieldsStyle: {
      }
    }
  },
  computed: {
    currentShield () {
      return this.shields[this.currentShieldIndex]
    },
    nextShieldIndex () {
      let nextIndex = this.currentShieldIndex + 1
      nextIndex = nextIndex === this.shields.length ? 0 : nextIndex
      return nextIndex
    },
    nextShield () {
      return this.shields[this.nextShieldIndex]
    }
  },
  methods: {
    clientMounted () {
      this.setShieldsStyle(this.$refs.realShields)
      this.runSwitchLoop()
    },
    __unbindEvnets () {
      this.disableSwitchLoop()
    },
    async switchShield () {
      if (this.isSwitchEnabled) {
        this.hideLetters()
        await waitFor(lettersAnimationTimeout)
        this.hideShield()
        await waitFor(this.widthTransitionTimeout)
        this.setShieldsStyle(this.$refs.offscreenShields)
        this.currentShieldIndex = this.nextShieldIndex
        await this.$nextTick()
        this.showShield()
        await waitFor(this.widthTransitionTimeout)
        this.showLetters()
        await waitFor(lettersAnimationTimeout)
        this.runSwitchLoop()
      }
    },
    showLetters () {
      this.animate = true
    },
    hideLetters () {
      this.animate = false
    },
    hideShield () {
      this.isShieldVisible = false
    },
    showShield () {
      this.isShieldVisible = true
    },
    setShieldsStyle (shieldEl) {
      const { width, height } = shieldEl.getBoundingClientRect()
      this.shieldsStyle = {
        width: `${width}px`,
        height: `${height}px`
      }
    },
    runSwitchLoop () {
      if (this.shields.length > 1) {
        this.isSwitchEnabled = true
        this.switchShieldTimeoutId = setTimeout(this.switchShield, this.switchShieldTimeout)
      }
    },
    disableSwitchLoop () {
      this.isSwitchEnabled = false
      clearTimeout(this.switchShieldTimeoutId)
    }
  }
}
</script>

<style lang="postcss">
  .hero-shields {
    position: relative;
    z-index: var(--z-content-);
    padding: .4rem 1.6rem;
    background: var(--c-white);
    margin-bottom: .8rem;
    display: inline-block;
    color: var(--c-main-blue);
    transition: .3s ease-in-out;
    transition-property: width, height;
    max-width: 1000px;
    text-transform: uppercase;
    overflow: hidden;
    animation-delay: .4s;
    @media (--min-phone) {
      background: var(--c-main-blue);
      color: var(--c-white);
    }
    @media (--min-tablet) {
      margin-bottom: 2rem;
    }
    &.__offscreen {
      position: absolute;
      top: 0;
      left: 0;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
    }
  }
  .hero-shields_item {
    margin-bottom: 0;
  }
</style>
