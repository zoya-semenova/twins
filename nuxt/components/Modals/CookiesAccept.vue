<template>
  <slide-y-down-transition>
    <div v-if="isVisible" class="cookies-accept">
      <div class="cookies-accept_content small-text">
        Мы используем cookie. Это позволяет нам анализировать взаимодействие посетителей с сайтом и делать его лучше. Продолжая пользоваться сайтом, вы соглашаетесь с использованием файлов cookie.
      </div>
      <v-button
        orange
        hover="blue"
        @click="hideCookie"
      >
        Ок
      </v-button>
    </div>
  </slide-y-down-transition>
</template>

<script>
import { SlideYDownTransition } from 'vue2-transitions'
export default {
  components: {
    SlideYDownTransition
  },
  data () {
    return {
      isVisible: false,
      showDelay: 3000
    }
  },
  methods: {
    clientCreated () {
      setTimeout(this.showCookie, this.showDelay)
    },
    showCookie () {
      const cookieShown = localStorage.getItem('cookie-shown')
      if (!cookieShown) {
        this.isVisible = true
      }
    },
    hideCookie () {
      this.isVisible = false
      localStorage.setItem('cookie-shown', '1')
    }
  }
}
</script>

<style lang="postcss">
  .cookies-accept {
    background: var(--c-white);
    padding: 12px 20px;
    max-width: 100%;
    position: fixed;
    z-index: var(--z-modal-3);
    color: var(--c-dark-blue);
    width: 100%;
    bottom: 0;
    left: 0;
    @media (--min-phone) {
      bottom: 30px;
      left: 20px;
      width: 278px;
    }
    @media (--min-desktop-lg) {
      left: 30px;
    }
  }
  .cookies-accept_content {
    margin-bottom: 16px;
    line-height: 1.4em;
  }
</style>
