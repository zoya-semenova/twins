<template>
  <client-only>
    <swiper
      ref="slider"
      class="v-slider"
      :class="{
        __page: pagination,
        '__mob-page': mobilePagination
      }"
      :options="swiperOption"
      @slideChange="slideChange"
    >
      <slot name="slides">
        <swiper-slide v-for="slide in list" :key="slide.id">
          <slot name="content" :slide="slide">
            <img
              v-if="slide.imgBg"
              loading="lazy"
              :src="slide.imgBg"
            >
            <img
              v-if="slide.img"
              loading="lazy"
              :src="slide.img"
            >
          </slot>
        </swiper-slide>
      </slot>
      <template #pagination>
        <slot name="pagination" />
      </template>
    </swiper>
  </client-only>
</template>

<script>
export default {
  props: {
    list: {
      type: Array,
      default: () => []
    },
    sliderConf: {
      type: Object,
      default: () => ({})
    },
    mobilePagination: {
      type: Boolean
    },
    pagination: {
      type: Boolean
    }
  },
  data () {
    return {
      swiperOption: {
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        slidesPerView: 1,
        navigation: {
          nextEl: '.swiper-button-next',
          prevEl: '.swiper-button-prev'
        },
        pagination: {
          el: '.swiper-pagination'
        }
      }
    }
  },
  created () {
    this.swiperOption = { ...this.swiperOption, ...this.sliderConf }
  },
  methods: {
    slideChange () {
      const activeSlide = this.$refs.slider.swiper.realIndex
      this.$emit('slide-change', activeSlide)
    },
    slideTo (index) {
      if (this.$refs.slider) {
        this.$refs.slider.swiper.slideTo(index)
      }
    }
  }
}
</script>

<style lang="postcss">
.v-slider {
  position: relative;
  height: 100%;
  &.__page,
  &.__mob-page {
    padding-bottom: 15px;
  }
  &.__mob-page {
    @media (--min-tablet) {
      padding-bottom: 0;
      & .swiper-pagination {
        display: none;
      }
    }
  }
  & .swiper-slide {
    height: auto;
    align-self: stretch;
  }
  & .swiper-pagination {
    display: flex;
    gap: 8px;
    width: 100%;
    justify-content: center;
    bottom: 0;
  }
  & .swiper-pagination-bullet {
    height: 4px;
    width: 4px;
    border-radius: 0;
    opacity: 1;
    background: var(--c-blue-20) !important;
    transition: background .3s ease-in-out;
    margin: 0 !important;
    &.swiper-pagination-bullet-active {
      background: var(--c-main-blue) !important;
    }
  }
}
</style>
