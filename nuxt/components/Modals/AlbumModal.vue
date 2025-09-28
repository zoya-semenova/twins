<template>
  <modal
    :type="modalType"
    :modal-class-name="['album-modal', modalClassName]"
    :light="light"
    stretch
    @open="getProgressImages"
  >
    <wrapper v-if="modalData && modalData.album" class="album-modal_wrap">
      <h1 v-if="modalData.album.title" class="album-modal_title">
        {{ modalData.album.title }}
      </h1>
      <div class="album-modal_slider-wrap">
        <slot name="slider" v-bind="{ handleSlideChange }">
          <v-slider
            ref="slider"
            class="album-modal_slider"
            :slider-conf="sliderConf"
            :list="images || externalImages"
            @slide-change="handleSlideChange"
          >
            <template #content="{ slide }">
              <div class="album-modal_image" :style="{ backgroundImage: `url(${slide.image})` }" />
            </template>
          </v-slider>
        </slot>
      </div>
      <div class="album-modal_thumbs">
        <v-slider
          ref="thumbs"
          class="album-modal_thumbs_slider"
          :slider-conf="thumbsConf"
          :list="images || externalImages"
        >
          <template #content="{ slide }">
            <div
              class="album-modal_thumbs_slider_slide"
              :class="{ __active: currentSlide && currentSlide.id === slide.id }"
              @click="handleThumbsClick(slide)"
            >
              <slot name="thumb" :thumb="slide">
                <img
                  loading="lazy"
                  class="album-modal_thumbs_slider_slide_image"
                  :src="slide.image"
                >
              </slot>
            </div>
          </template>
          <template #slides>
            <slot name="thumbs" v-bind="{ handleThumbsClick, currentSlide }" />
          </template>
        </v-slider>
      </div>
    </wrapper>
    <slider-arrow
      class="album-modal_arrows"
      left
      :blue="light"
    />
    <slider-arrow class="album-modal_arrows __right" :blue="light" />
  </modal>
</template>

<script>
import { mapGetters } from 'vuex'
import { Modal, VSlider, SliderArrow } from '@/components/UI'
import { ALBUM } from '@/store/Modal/types'
import { MODAL_DATA } from '@/store/getters'
import ProgressService from '@/services/Progress/Progress.service'

export default {
  components: {
    Modal,
    VSlider,
    SliderArrow
  },
  props: {
    light: {
      type: Boolean
    },
    externalImages: {
      type: Array
    },
    modalType: {
      type: String,
      default: ALBUM
    },
    externalSliderRef: {
      type: Object
    },
    modalClassName: {
      type: String
    },
    startIndex: {
      type: Number,
      default: 0
    }
  },
  data () {
    return {
      images: null,
      sliderConf: {
        navigation: {
          nextEl: '.album-modal_arrows.__right',
          prevEl: '.album-modal_arrows.__left'
        }
      },
      thumbsConf: {
        slidesPerView: 'auto',
        spaceBetween: 20
      },
      currentSlideIndex: 0
    }
  },
  computed: {
    ...mapGetters({
      modalData: MODAL_DATA
    }),
    currentSlide () {
      const images = this.images || this.externalImages
      return images && images[this.currentSlideIndex]
    }
  },
  methods: {
    async getProgressImages () {
      if (this.externalImages) {
        return
      }
      this.currentSlideIndex = 0
      const params = {
        albumId: [this.modalData.album.id]
      }
      const { album } = await ProgressService.getProgressAlbum(params)
      this.images = album.images
    },
    handleSlideChange (index) {
      this.currentSlideIndex = index
      this.syncSliders()
      this.$emit('slide-change', index)
    },
    handleThumbsClick (slide) {
      const images = this.images || this.externalImages
      const index = images.findIndex(image => image.id === slide.id)
      this.handleSlideChange(index)
    },
    syncSliders () {
      this.slideMain(this.currentSlideIndex)
      this.slideThumbs(this.currentSlideIndex)
    },
    slideMain (index) {
      this.$refs.slider?.slideTo(index)
    },
    slideThumbs (index) {
      this.$refs.thumbs?.slideTo(index)
    }
  }
}
</script>

<style lang="postcss">
  .album-modal {
    width: 100%;
    user-select: none;
    color: var(--c-white);
    & .modal-body {
      padding: 0;
    }
  }
  .album-modal_wrap {
    padding-top: 30px;
    padding-bottom: 20px;
    height: 100%;
    display: flex;
    flex-direction: column;
    margin: 0 auto;
    min-height: 0;
  }
  .album-modal_thumbs {
    height: 60px;
    & .swiper-slide {
      width: 80px;
    }
  }
  .album-modal_slider-wrap {
    margin-bottom: 30px;
    flex-grow: 1;
    @media (--min-phone) {
      min-height: 500px;
    }
  }
  .album-modal_image {
    height: 100%;
    width: 100%;
    background-position: center center;
    background-size: contain;
    background-repeat: no-repeat;
  }
  .album-modal_thumbs_slider_slide_image {
    width: 80px;
    height: 60px;
    object-fit: cover;
  }
  .album-modal_thumbs_slider_slide {
    cursor: pointer;
    position: relative;
    display: block;
    height: 100%;
    &:before {
      content: '';
      display: inline-block;
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      border: 2px solid var(--c-main-orange);
      opacity: 0;
      transition: opacity .3s ease-in-out;
    }
    &.__active {
      &:before {
        opacity: 1;
      }
    }
  }
  .album-modal_arrows {
    @media (--max-phone) {
      display: none;
    }
    &.__left {
      left: 40px;
    }
    &.__right {
      right: 40px;
    }
    &.swiper-button-disabled {
      pointer-events: none;
      opacity: .5;
    }
  }
</style>
