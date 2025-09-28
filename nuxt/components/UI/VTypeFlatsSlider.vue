<template>
  <div v-if="data && data.length" class="v-type-flats-slider">
    <wrapper>
      <h2>Выберите свою идеальную планировку</h2>
      <client-only>
        <div class="v-type-flats-slider_content">
          <swiper class="v-type-flats-slider_content_swiper" :options="swiperOption">
            <swiper-slide
              v-for="item in data"
              :key="item.id"
              class="v-type-flats-slider_content_swiper_slide"
            >
              <premise-card
                :premise="item"
                show-floor
                type-flat
              />
            </swiper-slide>
          </swiper>
          <div class="v-type-flats-slider_content_arrows">
            <v-arrow class="v-type-flats-slider_content_arrows_item __next" right />
            <v-arrow class="v-type-flats-slider_content_arrows_item __prev" />
          </div>
          <div class="v-type-flats-slider_content_paginator" />
        </div>
      </client-only>
    </wrapper>
  </div>
</template>

<script>
import PremiseCard from '@/components/Catalog/Common/PremiseCard/PremiseCard'

export default {
  name: 'VTypeFlatsSlider',
  components: {
    PremiseCard
  },
  props: {
    data: {
      type: Array,
      required: true
    }
  },
  data () {
    return {
      swiperOption: {
        spaceBetween: 30,
        observer: true,
        observeParents: true,
        slidesPerView: 4,
        navigation: {
          nextEl: '.v-type-flats-slider_content_arrows_item.__prev',
          prevEl: '.v-type-flats-slider_content_arrows_item.__next'
        },
        pagination: {
          el: '.v-type-flats-slider_content_paginator'
        },
        breakpoints: {
          1519: {
            slidesPerView: 3
          },
          900: {
            slidesPerView: 2
          },
          640: {
            slidesPerView: 1
          }
        }
      }
    }
  }
}
</script>

<style lang="postcss">
.v-type-flats-slider {
  padding: 100px 0;
}
.v-type-flats-slider_content {
  position: relative;
}
.v-type-flats-slider_content_arrows {
  display: none;
  @media (--min-desktop) {
    position: absolute;
    top: 50%;
    left: -23px;
    right: -23px;
    transform: translateY(-50%);
    display: flex;
    justify-content: space-between;
    pointer-events: none;
    z-index: var(--z-content-2);
  }
}
.v-type-flats-slider_content_paginator {
  display: none;
  @media (--min-phone) {
    margin-top: 24px;
    width: 100%;
    display: flex;
    justify-content: center;
    gap: 8px;
  }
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
.v-type-flats-slider_content_swiper_slide {
  height: unset !important;
}
</style>
