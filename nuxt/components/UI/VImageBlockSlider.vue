<template>
  <client-only>
    <div
      v-if="sliderData"
      class="v-image-block-slider"
      :class="{__index: withButton}"
    >
      <div class="v-image-block-slider_wrapper wrapper">
        <div
          v-if="title"
          class="v-image-block-slider_title"
        >
          <h2 class="v-image-block-slider_title_item">
            {{ title }}
          </h2>
          <v-button
            v-if="$vssWidth > 900 && withButton"
            to="/technology/"
            orange
          >
            <p class="__bold">
              Подробнее
            </p>
          </v-button>
        </div>
        <div class="v-image-block-slider_content">
          <swiper
            class="v-image-block-slider_content_swiper"
            :options="swiperOptions"
          >
            <swiper-slide
              v-for="sliderItem in sliderData"
              :key="sliderItem.id"
              class="v-image-block-slider_content_swiper_slide"
            >
              <v-slider-image-card :image-data="sliderItem" />
            </swiper-slide>
          </swiper>
          <div
            v-show="$vssWidth > 900"
            class="v-image-block-slider_content_nav"
          >
            <v-arrow
              class="v-image-block-slider_content_nav_button __prev"
              blue
              right
            />
            <v-arrow
              class="v-image-block-slider_content_nav_button __next"
              blue
            />
          </div>
          <div
            v-show="$vssWidth > 900"
            class="v-image-block-slider_content_pagination"
          />
        </div>
        <v-button
          v-if="$vssWidth < 900 && withButton"
          class="v-image-block-slider_button"
          to="/technology/"
          orange
        >
          <p class="__bold">
            Подробнее
          </p>
        </v-button>
      </div>
    </div>
  </client-only>
</template>

<script>
import { screenSize } from '@/mixins'

export default {
  mixins: [screenSize],
  props: {
    title: {
      type: String,
      default: ''
    },
    withButton: {
      type: Boolean,
      default: false
    },
    sliderData: {
      type: Array,
      required: true
    }
  },
  data () {
    return {
      swiperOptions: {
        slidesPerView: 3,
        spaceBetween: 40,
        navigation: {
          nextEl: '.v-image-block-slider_content_nav_button.__next',
          prevEl: '.v-image-block-slider_content_nav_button.__prev',
          disabledClass: '__disabled'
        },
        pagination: {
          el: '.v-image-block-slider_content_pagination',
          type: 'bullets'
        },
        breakpoints: {
          639: {
            slidesPerView: 1,
            spaceBetween: -80
          },
          899: {
            slidesPerView: 2,
            spaceBetween: -80
          },
          1519: {
            slidesPerView: 3,
            spaceBetween: 20
          }
        }
      }
    }
  }
}
</script>

<style lang="postcss">
.v-image-block-slider {
  margin: 80px 0 40px;
  @media (--min-tablet) {
    margin: 200px 0 100px;
  }
  &.__index {
    margin: 80px 0;
    @media (--min-tablet) {
      margin: 200px 0;
    }
  }
}
.v-image-block-slider_wrapper {
  display: flex;
  flex-direction: column;
  gap: 24px;
  @media (--min-tablet) {
    gap: 32px;
  }
  @media (--min-desktop-lg) {
    gap: 40px;
  }
}
.v-image-block-slider_title {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.v-image-block-slider_title_item {
  margin: 0;
}
.v-image-block-slider_content {
  position: relative;
  margin: 0 -20px;
  @media (--min-tablet) {
    width: 100%;
    margin: 0;
  }
}
.v-image-block-slider_button {
  width: 100%;
  align-self: center;
  @media (--min-phone) {
    width: max-content;
  }
}
.v-image-block-slider_content_nav {
  pointer-events: none;
  position: absolute;
  top: 0;
  left: -20px;
  right: -20px;
  bottom: 28px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  z-index: var(--z-content-2);
  @media (--min-desktop-lg) {
    left: -23px;
    right: -23px;
  }
}
.v-image-block-slider_content_pagination {
  margin-top: 24px;
  width: 100%;
  display: flex;
  justify-content: center;
  gap: 8px;
  & .swiper-pagination-bullet {
    width: 4px;
    height: 4px;
    border-radius: 0;
    background-color: var(--c-blue-60);
    transition: background-color .3s ease-in-out;
  }
  & .swiper-pagination-bullet-active {
    background-color: var(--c-main-blue);
  }
}
.v-image-block-slider_content_swiper_slide {
  height: unset;
}
</style>
