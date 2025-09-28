<template>
  <div class="index-bg-content" :class="[isMobile && bgClass]">
    <slot />
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { ADD_BG_LAYOUT, RESET_BG_LAYOUTS, SET_BACKGROUND_CLASS, SET_BG_LAYOUT_VALUE } from '@/store/Index/mutations'
import { lazyComponent, screenSize } from '@/mixins'
import { BG_CLASS, BG_LAYOUTS } from '@/store/Index/getters'
export default {
  mixins: [lazyComponent, screenSize],
  props: {
    bgClass: {
      type: String
    }
  },
  data () {
    return {
      lazyComponentMethod: 'setBackground',
      lazyComponentNotIntersectingMehtod: 'resetBackground',
      lazyComponentObserverConfig: {
        rootMargin: '0px 0px 0px 0px',
        threshold: 0.1
      },
      useTimeout: false,
      disconnect: false
    }
  },
  computed: {
    ...mapGetters('Index', {
      currentBgClass: BG_CLASS,
      bgLayouts: BG_LAYOUTS
    }),
    isMobile () {
      return this.$vssWidth < 900
    }
  },
  methods: {
    ...mapMutations('Index', {
      setBgClass: SET_BACKGROUND_CLASS,
      resetLayouts: RESET_BG_LAYOUTS,
      setLayoutValue: SET_BG_LAYOUT_VALUE,
      addLayout: ADD_BG_LAYOUT
    }),
    __bindEvents () {
      this.initLayout()
    },
    __unbindEvents () {
      this.resetLayouts()
    },
    initLayout () {
      const layout = {
        uid: this._uid,
        bgClass: this.bgClass,
        active: false
      }
      this.addLayout(layout)
    },
    setBackground () {
      if (!this.isMobile) {
        this.setBgClass(this.bgClass)
        this.setLayoutValue({ uid: this._uid, value: true })
      }
    },
    resetBackground () {
      if (!this.isMobile) {
        this.setLayoutValue({ uid: this._uid, value: false })
        const restActiveLayout = this.bgLayouts.find(layout => layout.active)
        if (restActiveLayout && restActiveLayout.bgClass !== this.currentBgClass) {
          this.setBgClass(restActiveLayout.bgClass)
        }
      }
    }
  }
}
</script>
