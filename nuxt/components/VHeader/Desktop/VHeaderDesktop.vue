<template>
  <div class="v-header-desktop">
    <wrapper class="v-header-desktop_content">
      <nuxt-link class="v-header-desktop_logo" to="/">
        <img
          loading="lazy"
          class="v-header-desktop_logo_img"
          src="@/assets/images/logo.svg"
          alt="ЖК «Твинс»"
        >
      </nuxt-link><!--
      <v-nav :list="menu.list" />
      <div class="v-header-desktop_contacts">
        <a :href="`tel: ${menu.phone}`" class="link h4 v-header-desktop_contacts_phone">
          {{ menu.phone }}
        </a>
        <v-button
          class="v-header-desktop_feedback"
          thin
          blue-light
          hover="transparent"
          @click="openCallback"
        >
          <phone-icon
            blue
            width="24"
            height="24"
          />
          Обратный звонок
        </v-button>
      </div>-->
    </wrapper>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
//import VNav from './VNav'
import { MENU } from '@/store/getters'
import PhoneIcon from '@/assets/svg/phone.svg?inline'
//import { SET_MODAL } from '@/store/mutations'
//import { CALLBACK } from '@/store/Modal/types'

export default {
  components: {
   // VNav,
    PhoneIcon
  },
  computed: {
    ...mapGetters({
      menu: MENU
    })
  },
  methods: {
    ...mapMutations({
     // setModal: SET_MODAL
    }),/*
    openCallback () {
      this.setModal({
        type: CALLBACK
      })
    }*/
  }
}
</script>

<style lang="postcss">
  .v-header-desktop {
    background: var(--c-main-blue);
    color: var(--c-white);
    min-height: 80px;
    display: none;
    @media (--min-tablet) {
      display: block;
    }
  }
  .v-header-desktop_content {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 44px;
    @media (--min-desktop-lg) {
      gap: 70px;
    }
  }
  .v-header-desktop_logo {
    padding: 13px 0;
  }
  .v-header-desktop_logo_img {
    display: block;
  }
  .v-header-desktop_contacts {
    display: flex;
    gap: 16px;
    align-items: center;
    flex-shrink: 0;
  }
  .v-header-desktop_contacts_phone {
    white-space: nowrap;
  }
</style>
