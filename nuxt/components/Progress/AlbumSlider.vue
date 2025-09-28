<template>
  <div class="album-slider">
    <v-slider
      class="album-slider_slider"
      :slider-conf="sliderConf"
      :list="progress"
      pagination
    >
      <template #content="{ slide }">
        <div
          class="album-slider_slide"
          :style="{ backgroundImage: `url(${slide.image})` }"
          @click="openAlbum(slide)"
        >
          <h4 class="albums-slider_slide_image-count">
            {{ slide.count }} фото
          </h4>
          <h3 class="albums-slider_slide_title">
            {{ slide.title }}
          </h3>
          <div class="albums-slider_slide_overlay framed">
            <div class="albums-slider_slide_overlay_zoom">
              <progress-zoom-icon width="24" height="24" />
            </div>
          </div>
        </div>
      </template>
      <template #pagination>
        <div class="swiper-pagination" />
      </template>
    </v-slider>
    <slider-arrow
      class="albums-slider_arrows"
      left
    />
    <slider-arrow class="albums-slider_arrows __right" />
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { VSlider, SliderArrow } from '@/components/UI'
import { PROGRESS } from '@/store/Progress/getters'
import ProgressZoomIcon from '@/assets/svg/progress-zoom.svg?inline'
import { SET_MODAL } from '@/store/mutations'
import { ALBUM } from '@/store/Modal/types'

export default {
  components: {
    VSlider,
    SliderArrow,
    ProgressZoomIcon
  },
  data () {
    return {
      sliderConf: {
        slidesPerView: 4,
        spaceBetween: 40,
        navigation: {
          nextEl: '.albums-slider_arrows.__right',
          prevEl: '.albums-slider_arrows.__left'
        },
        breakpoints: {
          1500: {
            spaceBetween: 20
          },
          1200: {
            slidesPerView: 3
          },
          900: {
            slidesPerView: 2
          },
          640: {
            slidesPerView: 1.2
          }
        }
      }
    }
  },
  computed: {
    ...mapGetters('Progress', {
      progress: PROGRESS
    })
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    openAlbum (album) {
      this.setModal({
        type: ALBUM,
        data: {
          album
        }
      })
    }
  }
}
</script>

<style lang="postcss">
  .album-slider {
    position: relative;
    height: 395px;
    margin-bottom: 80px;
    @media (--min-desktop) {
      margin-bottom: 230px;
    }
  }
  .albums-slider_arrows {
    &.__left {
      left: -20px;
      @media (--min-desktop) {
        left: -23px;
      }
    }
    &.__right {
      right: -20px;
      @media (--min-desktop) {
        right: -23px;
      }
    }
    &.swiper-button-disabled {
      display: none;
    }
    @media (--max-phone) {
      display: none;
    }
  }
  .album-slider_slide {
    height: 380px;
    background-position: center center;
    background-size: cover;
    color: var(--c-white);
    padding: 24px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    z-index: var(--z-content-1);
    cursor: pointer;
    &:before {
      content: '';
      display: inline-block;
      position: absolute;
      width: 100%;
      height: 160px;
      background: linear-gradient(180deg, rgba(0, 0, 0, 0) 0%, rgba(0, 0, 0, 0.8) 100%);
      bottom: 0;
      left: 0;
      z-index: var(--z-content-0);
    }
    &:hover {
      & .albums-slider_slide_overlay {
        opacity: 1;
        &:before {
          left: 12px;
          top: 12px;
          right: 12px;
          bottom: 12px;
        }
      }
    }
  }
  .albums-slider_slide_title {
    margin: 0;
    position: relative;
    z-index: var(--z-content-2);
  }
  .albums-slider_slide_image-count {
    line-height: 35px;
    padding: 0 16px;
    background: var(--c-main-blue);
    align-self: flex-start;
    z-index: var(--z-content-2);
  }
  .albums-slider_slide_overlay {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    display: flex;
    justify-content: center;
    align-items: center;
    background: color-mod(var(--c-dark-blue) a(70%));
    z-index: var(--z-content-1);
    opacity: 0;
    transition: opacity .3s ease-in-out;
    &:before {
      left: 0;
      top: 0;
      right: 0;
      bottom: 0;
      transition: all .15s ease-in-out;
      transition-delay: .1s;
    }
  }
  .albums-slider_slide_overlay_zoom {
    background: var(--c-main-blue);
    width: 46px;
    height: 46px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
</style>
