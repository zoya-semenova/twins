<template>
  <div class="v-header-mobile" :class="{ '__banner-shown': indexBannerShown }">
    <nuxt-link class="v-header-mobile_logo" to="/">
      <img
        loading="lazy"
        src="@/assets/images/logo.svg"
        class="v-header-mobile_logo_img"
      >
    </nuxt-link><!--
    <a :href="`tel: ${menu.phone}`" class="link v-header-mobile_phone small-text">
      <phone-icon width="24" height="24" />
      {{ menu.phone }}
    </a>
    <burger-toggle
      class="v-header-mobile_toggle"
      :value="menuOpen"
      @toggle="toggleMenu"
    />

    <slide-x-right-transition :duration="700">
      <v-menu
        v-if="menuOpen"
        :list="menu.list"
        :is-animate="true"
      />
    </slide-x-right-transition>-->
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { SlideXRightTransition } from 'vue2-transitions'
import BurgerToggle from './BurgerToggle'
//import VMenu from './VMenu'
import { MENU, MENU_OPEN } from '@/store/getters'
import PhoneIcon from '@/assets/svg/phone-small.svg?inline'
import { TOGGLE_MENU } from '@/store/mutations'
import { INDEX_BANNER_SHOWN } from '@/store/Index/getters'

export default {
  components: {
    PhoneIcon,
  //  BurgerToggle,
    SlideXRightTransition,
 //   VMenu
  },
  computed: {
    ...mapGetters({
  //    menu: MENU,
  //    menuOpen: MENU_OPEN
    }),
    ...mapGetters('Index', {
      indexBannerShown: INDEX_BANNER_SHOWN
    })
  },
  methods: {
    ...mapMutations({
   //  toggleMenu: TOGGLE_MENU
    })
  }
}
</script>

<style lang="postcss">
  .v-header-mobile {
    background: var(--c-main-blue);
    padding: 0 20px;
    min-height: 50px;
    display: flex;
    align-items: center;
    gap: 20px;
    translate: transform .3s ease-in-out;
    &.__banner-shown {
      transform: translateY(40px);
    }
    @media (--min-tablet) {
      display: none;
    }
  }
  .v-header-mobile_logo_img {
    width: 68px;
  }
  .v-header-mobile_phone {
    display: flex;
    align-items: center;
    color: var(--c-white);
  }
  .v-header-mobile_toggle {
    margin-left: auto;
  }
</style>
