<template>
  <slide-y-down-transition>
    <div v-if="isVisible" class="price-disclaimer">
      <wrapper class="price-disclaimer_wrap">
        <div class="price-disclaimer_content small-text">
          <div class="price-disclaimer_close" @click="hideDisclaimer">
            <modal-close-icon width="32" height="32" />
          </div>
          <p>
            Стоимость указана без учета действующих специальных предложений.
            Подробности Вы можете уточнить в отделе продаж
          </p>
        </div>
      </wrapper>
    </div>
  </slide-y-down-transition>
</template>

<script>
import { SlideYDownTransition } from 'vue2-transitions'
import ModalCloseIcon from '@/assets/svg/modal-close.svg?inline'
export default {
  components: {
    SlideYDownTransition,
    ModalCloseIcon
  },
  data () {
    return {
      isVisible: false,
      showDelay: 3000
    }
  },
  computed: {
    disclaimerShown () {
      const allowedRoutes = ['catalog', 'chess', 'filters']
      return allowedRoutes.some(route => this.$route.path.includes(route))
    }
  },
  watch: {
    $route () {
      this.disclaimerShown ? this.showDisclaimer() : this.hideDisclaimer()
    }
  },
  methods: {
    clientCreated () {
      this.disclaimerShown ? this.showDisclaimer() : this.hideDisclaimer()
    },
    showDisclaimer () {
      if (!this.isVisible) {
        setTimeout(() => {
          this.isVisible = true
        }, this.showDelay)
      }
    },
    hideDisclaimer () {
      this.isVisible = false
    }
  }
}
</script>

<style lang="postcss">
  .price-disclaimer {
    position: fixed;
    background: var(--c-main-orange);
    padding: 17px 0;
    max-width: 100%;
    z-index: var(--z-modal-3);
    color: var(--c-dark-blue);
    width: 100%;
    min-height: 80px;
    bottom: 0;
    left: 0;
  }
  .price-disclaimer_wrap {
    display: flex;
    justify-content: space-between;
  }
  .price-disclaimer_content {
    display: flex;
    gap: 18px;
    & p {
      padding-right: 80px;
    }
    & svg {
      flex-shrink: 0;
    }
    &.__pdf {
      position: absolute;
      top: -57px;
    }
    @media (--min-tablet) {
      align-items: center;
    }
    @media (--min-desktop) {
      & p {
        padding-right: 0;
      }
    }
  }
  .price-disclaimer_close {
    display: flex;
    width: 46px;
    height: 46px;
    align-items: center;
    justify-content: center;
    background: #FFFFFF;
    cursor: pointer;
    background: var(--c-white);
    flex-shrink: 0;
    @media (--min-tablet) {
      position: relative;
      top: initial;
      right: initial;
    }
  }
</style>
