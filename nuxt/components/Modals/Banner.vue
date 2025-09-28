<template>
  <div
    v-if="banner && banner.showBanner"
    class="banner"
    :class="{ __visible: indexBannerShown }"
  >
    <div class="banner_title">
      <span class="banner_title-title" v-html="banner.title" />
      <span class="banner_title-subtitle" v-html="banner.subTitle" />
    </div>
    <div class="banner_title-text small-text" v-html="banner.text" />
    <div class="banner_btn" @click="openCallback">
      <div class="banner_btn-mob link __under" v-html="banner.btnTitle" />
      <v-button class="banner_btn-desk" orange>
        {{ banner.btnTitle }}
      </v-button>
    </div>
    <div class="banner_btn-close modal-body_close" @click="hideBanner">
      <modal-close-icon width="26" height="26" />
    </div>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import ModalCloseIcon from '@/assets/svg/modal-close.svg?inline'
import { BANNER, INDEX_BANNER_SHOWN } from '@/store/Index/getters'
import { HIDE_INDEX_BANNER, SHOW_INDEX_BANNER } from '@/store/Index/mutations'
import { CALLBACK } from '@/store/Modal/types'
import { SET_MODAL } from '@/store/mutations'
export default {
  components: {
    ModalCloseIcon
  },
  data () {
    return {
      isVisible: false,
      showDelay: 3000
    }
  },
  computed: {
    ...mapGetters('Index', {
      banner: BANNER,
      indexBannerShown: INDEX_BANNER_SHOWN
    }),
    isIndexPage () {
      return this.$route.name === 'index'
    }
  },
  watch: {
    $route () {
      this.isIndexPage ? this.showBanner() : this.hideBanner()
    }
  },
  methods: {
    ...mapMutations('Index', {
      hideIndexBanner: HIDE_INDEX_BANNER,
      showIndexBanner: SHOW_INDEX_BANNER
    }),
    ...mapMutations({
      setModal: SET_MODAL
    }),
    clientMounted () {
      this.showBanner()
    },
    showBanner () {
      const bannerShown = sessionStorage.getItem('banner-shown')
      const showBanner = !bannerShown && this.isIndexPage && this.banner.showBanner
      if (showBanner) {
        this.$gsap.to('.banner', {
          opacity: 1,
          y: 0,
          scrollTrigger: {
            trigger: '.location',
            start: 'top',
            once: true,
            onEnter: () => this.showIndexBanner()
          }
        })
      }
    },
    hideBanner () {
      this.$gsap.to('.banner', { opacity: 0 })
      this.hideIndexBanner()
      sessionStorage.setItem('banner-shown', '1')
    },
    openCallback () {
      this.hideBanner()
      this.setModal({
        type: CALLBACK
      })
    }
  }
}
</script>

<style lang="postcss">
.banner {
  position: fixed;
  top: 0;
  left: 0;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 0 2rem;
  height: 40px;
  width: 100%;
  background: var(--c-yellow);
  z-index: var(--z-modal-1);
  color: var(--c-dark-blue);
  opacity: 0;
  transform: translateY(-40px);
  visibility: hidden;
  &.__visible {
    visibility: visible;
  }
  @media (--min-tablet) {
    top: 230px;
    padding: 2rem;
    width: auto;
    height: auto;
    display: block;
    transform: none;
  }
}
.banner_title {
  display: flex;
  font-weight: var(--w-bold);
  font-size: 1.2rem;
  @media (--min-tablet) {
    display: block;
    margin-bottom: 1rem;
    & span {
      display: block;
      text-transform: uppercase;
    }
  }
}
.banner_title-title {
  @media (--min-tablet) {
    font-size: 1.8rem;
  }
}
.banner_title-subtitle {
  @media (--min-tablet) {
    font-size: 2.3rem;
  }
}
.banner_title-text {
  display: none;
  max-width: 170px;
  margin-bottom: 2rem;
  @media (--min-tablet) {
    display: block;
  }
}
.banner_btn-mob {
  font-size: 1.2rem;
  @media (--min-tablet) {
    display: none;
  }
}
.banner_btn-desk {
  display: none;
  @media (--min-tablet) {
    display: block;
  }
}
.banner_btn-close {
  &.modal-body_close {
    position: relative;
    width: 32px;
    height: 32px;
  }
  @media (--min-tablet) {
    &.modal-body_close {
      position: absolute;
      top: -32px;
      left: 0;
    }
  }
}
</style>
