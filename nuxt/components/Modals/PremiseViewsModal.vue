<template>
  <album-modal
    light
    :modal-type="premiseViews"
    :external-images="modalData && modalData.album"
    :external-slider-ref="sliderRef"
    modal-class-name="premise-views-modal"
    @slide-change="slidePremiseViews"
  >
    <template #slider="{ handleSlideChange }">
      <premise-views-slider
        ref="slider"
        :navigation="navigation"
        :start-index="modalData.startIndex"
        class="premise-views-modal_slider"
        @slide-change="handleSlideChange"
      />
    </template>
    <template #thumbs="{ handleThumbsClick, currentSlide }">
      <swiper-slide
        v-for="plan in plans"
        :key="plan.id"
      >
        <div
          class="album-modal_thumbs_slider_slide"
          :class="{ __active: currentSlide && currentSlide.id === plan.id }"
          @click="handleThumbsClick(plan)"
        >
          <img
            loading="lazy"
            class="premise-views-modal_thumbs-img"
            :src="plan.data.image"
          >
        </div>
      </swiper-slide>
      <swiper-slide>
        <div
          class="album-modal_thumbs_slider_slide"
          :class="{ __active: currentSlide && currentSlide.id === getVisualPlan(0).id }"
          @click="handleThumbsClick(getVisualPlan(0))"
        >
          <floor-plan-preview
            class="premise-views-modal_thumbs-floor"
            :premises="[premise]"
            :premise-id="premise._id"
            :floor-id="premise.floor._id"
            preserve-aspect-ratio="xMidYMid meet"
          />
        </div>
      </swiper-slide>
      <swiper-slide>
        <div
          class="album-modal_thumbs_slider_slide"
          :class="{ __active: currentSlide && currentSlide.id === getVisualPlan(1).id }"
          @click="handleThumbsClick(getVisualPlan(1))"
        >
          <complex-plan
            :turn-id="premise.turn._id"
            preview
          />
        </div>
      </swiper-slide>
    </template>
  </album-modal>
</template>

<script>
import { mapGetters } from 'vuex'
import AlbumModal from './AlbumModal'
import { PREMISE_VIEWS } from '@/store/Modal/types'
import { MODAL_DATA } from '@/store/getters'
import PremiseViewsSlider from '@/components/Catalog/Premise/PlanViews/PlanViewsSlider'
import FloorPlanPreview from '@/components/Catalog/Visual/FloorPlan/FloorPlanPreview'
import ComplexPlan from '@/components/Catalog/Visual/Common/ComplexPlan'
import { PREMISE, PREMISE_PLANS, VIEW_LIST } from '@/store/Premise/getters'
export default {
  components: {
    AlbumModal,
    PremiseViewsSlider,
    FloorPlanPreview,
    ComplexPlan
  },
  data () {
    return {
      premiseViews: PREMISE_VIEWS,
      sliderRef: null,
      navigation: {
        nextEl: '.album-modal_arrows.__right',
        prevEl: '.album-modal_arrows.__left'
      }
    }
  },
  computed: {
    ...mapGetters({
      modalData: MODAL_DATA
    }),
    ...mapGetters('Premise', {
      plans: PREMISE_PLANS,
      viewList: VIEW_LIST,
      premise: PREMISE
    })
  },
  methods: {
    getVisualPlan (relIndex) {
      const index = relIndex + this.plans.length
      return this.viewList[index]
    },
    slidePremiseViews (index) {
      this.$refs.slider?.slideTo(index)
    }
  }
}
</script>

<style lang="postcss">
  .premise-views-modal {
    & .album-modal_slider-wrap {
      display: flex;
      flex-direction: column;
    }
    & .album-modal_thumbs {
      @media (--min-tablet) {
        display: flex;
      }
    }
  }
  .premise-views-modal_slider {
    & .plan-views-slider_slide_img-plan {
      & .premise-plan_img {
        max-height: 70vh;
      }
    }
    & .plan-views-slider_slide_floor-plan {
      & .visual-pane_image {
        max-height: 70vh;
      }
    }
    & .plan-views-slider_pagination {
      display: none;
    }
  }
  .premise-views-modal_thumbs-img {
    object-fit: contain;
    width: 100%;
    height: 100%;
  }
  .premise-views-modal_thumbs-floor {
    padding: 0;
    &,
    & .visual-pane,
    & .visual-pane_graphics {
      width: 100%;
      height: 100%;
    }
    & .v-streets {
      display: none;
    }
  }
</style>
