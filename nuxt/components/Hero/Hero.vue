<template>
  <div v-if="data" class="v-hero">
    <div class="v-hero_scroll-notice-wrap">
      <div class="v-hero_scroll-notice p __bold">
        <img src="@/assets/images/scroll-notice.svg" class="v-hero_scroll-notice_icon">
        Скроллить вниз
      </div>
    </div>
    <div class="v-hero_screen">
      <div v-if="data.images" class="v-hero-bg">
        <img
          loading="lazy"
          :src="data.images.desktop"
          class="v-hero-bg_img __desktop"
        >
        <img
          loading="lazy"
          :src="data.images.tablet"
          class="v-hero-bg_img __tablet"
        >
        <img
          loading="lazy"
          :src="data.images.mobile"
          class="v-hero-bg_img __mobile"
        >
      </div>
      <div class="v-hero-content">
        <wrapper>
          <hero-shields :shields="data.shield" class="v-hero_animated" />
          <div class="v-hero-content_title v-hero_animated __big h1" v-html="data.title" />
          <lottie
            v-if="data.desc.includes('{')"
            class="v-hero-content_animation v-hero_animated"
            :class="{__clickable: data.descLink}"
            :options="description"
            :height="description.animationData.h"
            :width="description.animationData.w"
            @click.native="openLink"
          />
          <div
            v-else
            class="v-hero-content_desc v-hero_animated h3"
            v-html="data.desc"
          />
          <timer
            v-if="data.timer"
            class="v-hero-content_timer v-hero_animated"
            :end="data.timer"
            delay="800"
            @click.native="openLink"
          />
          <div class="v-hero-content_btns" :class="{__margin: data.desc.includes('{')}">
            <v-button
              orange
              :to="data.link"
              class="v-hero-content_btn v-hero_animated"
            >
              <key-icon width="24" height="24" />
              {{ data.button }}
            </v-button>
            <v-button
              blue
              hover="orange"
              class="v-hero-content_btn v-hero_animated"
              @click="openVideoModal"
            >
              <play-icon width="24" height="24" />
              Смотреть видео
            </v-button>
          </div>
        </wrapper>
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import Lottie from 'vue-lottie'
import HeroShields from './HeroShields'
import { Timer } from '@/components/UI'
import { HERO } from '@/store/Index/getters'
import KeyIcon from '@/assets/svg/key.svg?inline'
import PlayIcon from '@/assets/svg/play.svg?inline'
import { SET_MODAL } from '@/store/mutations'
import { MEDIA_MODAL } from '@/store/Modal/types'

export default {
  components: {
    KeyIcon,
    Lottie,
    HeroShields,
    PlayIcon,
    Timer
  },
  computed: {
    ...mapGetters('Index', {
      data: HERO
    }),
    description () {
      // Из админки могут присылать как v-html, так и объект Lottie анимации.
      let desc = this.data.desc
      // Объект определяем по фигурной скобке, если она в v-html есть,
      // то убираем теги, парсим строку в объект и возвращаем в компонент Lottie.
      // Если объекта нет, то возвращаем обычный v-html
      if (desc.includes('{')) {
        desc = {
          animationData: JSON.parse(desc.slice(desc.indexOf('>') + 1, desc.indexOf('<', desc.indexOf('>'))))
        }
      }
      return desc
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    openLink () {
      if (this.data.descLink) {
        this.$router.push(this.data.descLink)
      }
    },
    openVideoModal () {
      this.setModal({
        type: MEDIA_MODAL,
        data: {
          video: 'CIMLnTvTWBQ'
        }
      })
    }
  }
}
</script>

<style lang="postcss">
.v-hero {
  position: relative;
}
.v-hero_screen {
  position: relative;
  overflow: hidden;
}
.v-hero-bg_img {
  display: none;
  object-fit: cover;
  @media (--max-phone) {
    &.__mobile {
      display: block;
    }
  }
  @media (--min-phone) and (--max-tablet) {
    &.__tablet {
      display: block;
    }
  }
  @media (--min-tablet) {
    animation: bg-reveal 1s cubic-bezier(0.215, 0.610, 0.355, 1);
    animation-fill-mode: both;
    &.__desktop {
      display: block;
    }
  }
}
.v-hero-bg {
  aspect-ratio: 360 / 577;
  min-height: 577px;
  overflow: hidden;
  position: relative;
  display: flex;
  @media (--min-phone) {
    aspect-ratio: 900 / 700;
    min-height: 700px;
  }
  @media (--min-tablet) {
    aspect-ratio: 1920 / 1200;
    min-height: 1200px;
  }
  &:after {
    content: '';
    display: inline-block;
    width: 100%;
    height: 100%;
    position: absolute;
    bottom: 0;
    left: 0;
    background: linear-gradient(180deg, rgba(18, 49, 64, 0) 0%, #123140 100%);
    @media (--min-phone) {
      height: 290px;
    }
    @media (--min-tablet) {
      height: 375px;
    }
    @media (--min-desktop-lg) {
      height: 500px;
    }
  }
}
.v-hero-content {
  position: absolute;
  width: 100%;
  bottom: 60px;
  color: var(--c-white);
  @media (--min-phone) {
    bottom: auto;
    top: 70px;
    color: var(--c-main-blue);
  }
  @media (--min-tablet) {
    top: 110px;
  }
}
.v-hero_animated {
  @media (--min-tablet) {
    animation: slide-x-left .8s cubic-bezier(0.215, 0.610, 0.355, 1);
    animation-fill-mode: both;
  }
}
.v-hero-content_title {
  animation-delay: .55s;
}
.v-hero-content_desc {
  margin-bottom: 4rem;
  animation-delay: .7s;
}
.v-hero-content_timer {
  display: inline-block;
  padding-top: 2rem;
  cursor: pointer;
  animation-delay: .6s;
}
.v-hero-content_animation {
  margin: 0 !important;
  animation-delay: .7s;
  &.__clickable {
    cursor: pointer;
  }
}
.v-hero-content_btns {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  &.__margin {
    margin-top: 50px;
  }
  @media (--min-phone) {
    flex-direction: row;
  }
}
.v-hero-content_btn {
  width: 100%;
  justify-content: center;
  animation-delay: .85s;
  & svg {
    transition: fill .3s ease-in-out;
    fill: var(--c-main-blue);
  }
  &:hover svg {
    transition-duration: .1s;
    fill: var(--c-white);
  }
  @media (--min-phone) {
    width: auto;
    justify-content: flex-start;
  }
}
@keyframes bg-reveal {
  0% {
    opacity: 0;
    transform: scale(1.2);
  }
  30% {
    opacity: 0;
    transform: scale(1.2);
  }
  100% {
    opacity: 1;
    transform: scale(1);
  }
}
@keyframes slide-x-left {
  0% {
    opacity: 0;
    transform: translateX(100px);
  }
  100% {
    opacity: 1;
    transform: translateX(0);
  }
}
.v-hero_scroll-notice-wrap {
  position: absolute;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  pointer-events: none;
  padding-bottom: 21.4rem;
  text-align: center;
  display: none;
  justify-content: center;
  align-items: flex-end;
  z-index: var(--z-content-2);
  animation: scrollNoticeBounding 2s infinite;
  @media (--min-desktop) {
    display: flex;
  }
}
.v-hero_scroll-notice {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  color: var(--c-white);
  position: sticky;
  bottom: 34px;
}

@keyframes scrollNoticeBounding {
  0% {
    transform: translateY(5px);
  }
  50% {
    transform: translateY(-5px);
  }
  100% {
    transform: translateY(5px);
  }
}
</style>
