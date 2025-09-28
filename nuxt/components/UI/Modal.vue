<template>
  <portal to="modal-container">
    <div :class="[wrapClassName, { __stretch: stretch, __light: light }]" class="modal-wrap">
      <fade-transition>
        <div
          v-if="open"
          class="modal-overlay"
          :class="{ __light: light }"
          @click="close"
        />
      </fade-transition>
      <template v-if="!useVShow">
        <div
          v-if="open && closeButtonOutside"
          class="modal-body_close"
          :class="{ __light: light }"
          @click="close"
        >
          <modal-close-icon width="32" height="32" />
        </div>
        <transition
          :name="`modal-fade-${direction}`"
          appear
          @after-enter="$emit('mounted')"
        >
          <div
            v-if="open"
            :class="[modalClassName, { __small: small, __transparent: transparent, '__close-inside': !closeButtonOutside }]"
            class="modal-body"
          >
            <div
              v-if="!closeButtonOutside"
              class="modal-body_close __inside"
              :class="{ __light: light }"
              @click="close"
            >
              <modal-close-icon width="32" height="32" />
            </div>
            <slot />
          </div>
        </transition>
      </template>
      <template v-else>
        <transition
          :name="`modal-fade-${direction}`"
          appear
          @after-enter="$emit('mounted')"
        >
          <div
            v-show="open && vShowCondition"
            :class="[modalClassName, { __small: small, __transparent: transparent }]"
            class="modal-body"
          >
            <div class="modal-body_close" @click="close">
              <modal-close-icon width="32" height="32" />
            </div>
            <slot />
          </div>
        </transition>
      </template>
    </div>
  </portal>
</template>

<script>
import { FadeTransition } from 'vue2-transitions'
import { mapGetters, mapMutations } from 'vuex'
import { MODAL_TYPE } from '@/store/getters'
import ModalCloseIcon from '@/assets/svg/modal-close.svg?inline'
import { RESET_MODAL } from '@/store/mutations'
export default {
  components: {
    FadeTransition,
    ModalCloseIcon
  },
  props: {
    type: {
      type: String
    },
    small: {
      type: Boolean
    },
    modalClassName: {
      type: [String, Array],
      default: ''
    },
    wrapClassName: {
      type: String,
      default: ''
    },
    decorations: {
      type: Boolean,
      default: true
    },
    transitionIn: {
      type: String,
      default: 'top'
    },
    transitionOut: {
      type: String,
      default: 'bottom'
    },
    usePortalNavigation: {
      type: Boolean,
      default: true
    },
    transparent: {
      type: Boolean,
      default: false
    },
    useVShow: {
      type: Boolean,
      default: false
    },
    vShowCondition: {
      type: Boolean
    },
    stretch: {
      type: Boolean
    },
    scrollLock: {
      type: Boolean,
      default: true
    },
    closeButtonOutside: {
      type: Boolean,
      default: true
    },
    light: {
      type: Boolean
    }
  },
  computed: {
    ...mapGetters({
      currentModalType: MODAL_TYPE
    }),
    isMobile () {
      return this.$root.screenWidth < 800
    },
    direction () {
      return this.open ? this.transitionIn : this.transitionOut
    },
    open () {
      return this.currentModalType === this.type
    }
  },
  watch: {
    open (newOpen, oldOpen) {
      if (newOpen && !oldOpen) {
        this.$emit('open')
        this.disableScroll()
      } else if (!newOpen) {
        this.enableScroll()
      }
    }
  },
  methods: {
    ...mapMutations({
      resetModal: RESET_MODAL
    }),
    close () {
      this.$emit('close')
      this.resetModal()
      this.enableScroll()
    },
    disableScroll () {
      if (this.scrollLock) {
        const body = document.querySelector('body')
        body.classList.add('scroll-disable')
      }
    },
    enableScroll () {
      if (this.scrollLock) {
        const body = document.querySelector('body')
        body.classList.remove('scroll-disable')
      }
    }
  }
}
</script>

<style lang="postcss">
  .modal-fade-bottom-enter-active,
  .modal-fade-top-enter-active {
    transition: all 0.6s cubic-bezier(0.14, 0.76, 0.37, 0.97);
    & .modal-body {
      transition: all 0.6s cubic-bezier(0.14, 0.76, 0.37, 0.97);
    }
  }
  .modal-fade-top-leave-active,
  .modal-fade-bottom-leave-active {
    transition: all 0.4s;
    & .modal-body {
      transition: all 0.4s;
    }
  }
  .modal-fade-top-enter,
  .modal-fade-bottom-leave-to {
    opacity: 0;
    transform: scale(.9);
    width: 100%;
    & .modal-body {
      opacity: 0;
    }
  }
  .modal-fade-bottom-enter,
  .modal-fade-top-leave-to {
    opacity: 0;
    transform: scale(.9);
    width: 100%;
    & .modal-body {
      opacity: 0;
    }
  }
  .modal-wrap {
    position: fixed;
    left: 0;
    top: 0;
    z-index: var(--z-modal-1);
    width: 100%;
    height: 100%;
    display: flex;
    pointer-events: none;
    justify-content: center;
    align-items: center;
    &.__stretch {
      align-items: stretch;
    }
    &.__light {
      color: var(--c-main-blue);
    }
    @media (max-height: 720px) {
      align-items: stretch;
    }
  }
  .modal-overlay {
    background: color-mod(var(--c-dark-blue) a(.8));
    position: absolute;
    left: 0;
    top: 0;
    right: 0;
    bottom: 0;
    z-index: var(--z-content-1);
    @media (--min-phone) {
      backdrop-filter: blur(2px);
    }
    &.__light {
      background: var(--c-white);
      backdrop-filter: none;
    }
  }
  .modal-overlay,
  .modal-body,
  .modal-body_close {
    pointer-events: all;
  }
  .modal-body {
    overflow-y: auto;
    position: relative;
    z-index: var(--z-content-2);
    color: var(--c-main-blue);
    max-width: 100%;
    &.__close-inside {
      overflow: visible;
    }
    &.__small {
      min-height: auto;
    }
    @media (--min-phone) {
      min-height: auto;
      width: auto;
    }
    &.__transparent {
      background-color: transparent;
    }
  }
  .modal-body_close {
    position: absolute;
    right: 0;
    top: 0;
    z-index: var(--z-content-3);
    cursor: pointer;
    display: flex;
    width: 46px;
    height: 46px;
    align-items: center;
    justify-content: center;
    background: var(--c-white);
    color: var(--c-main-blue);
    &.__inside {
      @media (--min-tablet) {
        transform: translate(100%, -100%);
      }
    }
    &.__light {
      background: var(--c-main-blue);
      color: var(--c-white);
    }
  }
</style>
