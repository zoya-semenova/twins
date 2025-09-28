<template>
  <div
    v-if="premise"
    class="plan-views-slider"
    :class="{ __zoom: zoom }"
  >
    <v-slider
      ref="slider"
      class="plan-views-slider_slider"
      mobile-pagination
      :slider-conf="sliderConf"
      @slide-change="handleSlideChange"
    >
      <template #slides>
        <swiper-slide
          v-for="(plan, index) in plans"
          :key="plan._id"
          class="plan-views-slider_slider_slide"
        >
          <premise-plan
            :premise="premise"
            class="plan-views-slider_slide_img-plan plan-views-slider_slide_obj"
            v-bind="plan.props"
            @click.native="handleSlideClick(index)"
          />
        </swiper-slide>
        <swiper-slide
          class="plan-views-slider_slider_slide"
        >
          <floor-plan-preview
            class="plan-views-slider_slide_floor-plan plan-views-slider_slide_obj"
            :premises="[premise]"
            :premise-id="premise._id"
            :floor-id="premise.floor._id"
            preserve-aspect-ratio="xMidYMid meet"
            @click.native="handleSlideClick(getVisualPlanIndex(0))"
          />
        </swiper-slide>
        <swiper-slide
          class="plan-views-slider_slider_slide"
        >
          <complex-plan
            class="plan-views-slider_complex plan-views-slider_slide_obj"
            :turn-id="premise.turn._id"
            preview
            @click.native="handleSlideClick(getVisualPlanIndex(1))"
          />
        </swiper-slide>
      </template>
      <template #pagination>
        <div class="plan-views-slider_pagination swiper-pagination" />
      </template>
    </v-slider>
  </div>
  <div v-else class="plan-views-slider_slider">
    <div class="plan-views-slider_slider_slide">
      <premise-plan />
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import FloorPlanPreview from '@/components/Catalog/Visual/FloorPlan/FloorPlanPreview'
import ComplexPlan from '@/components/Catalog/Visual/Common/ComplexPlan'
import PremisePlan from '@/components/Catalog/Common/PremisePlan'
import { PREMISE, PREMISE_PLANS, VIEW_LIST } from '@/store/Premise/getters'
import {
  VSlider
} from '@/components/UI'
export default {
  components: {
    VSlider,
    FloorPlanPreview,
    ComplexPlan,
    PremisePlan
  },
  props: {
    navigation: {
      type: Object
    },
    startIndex: {
      type: Number,
      default: 0
    },
    zoom: {
      type: Boolean
    }
  },
  data () {
    return {
      currentIndex: 0,
      sliderConf: {
        initialSlide: this.startIndex,
        pagination: {
          el: '.plan-views-slider_pagination'
        }
      }
    }
  },
  computed: {
    ...mapGetters('Premise', {
      premise: PREMISE,
      plans: PREMISE_PLANS,
      viewList: VIEW_LIST
    }),
    lastView () {
      return this.currentIndex === this.viewList.length - 1
    },
    firstView () {
      return this.currentIndex === 0
    }
  },
  created () {
    if (this.navigation) {
      this.sliderConf.navigation = this.navigation
    }
  },
  methods: {
    __bindEvents () {
      this.handleSlideChange(this.startIndex)
    },
    handleSlideChange (index) {
      this.currentIndex = index
      this.$emit('slide-change', index)
    },
    slideTo (index) {
      this.$refs.slider?.slideTo(index)
    },
    handleSlideClick (index) {
      this.$emit('slide-click', index)
    },
    getVisualPlanIndex (index) {
      return index + this.plans.length
    }
  }
}
</script>

<style lang="postcss">
  .plan-views-slider_slider_slide {
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .plan-views-slider {
    flex-grow: 1;
    &.__zoom {
      & .plan-views-slider_slide_obj {
        cursor: zoom-in;
      }
    }
  }
  .plan-views-slider_complex {
    width: 70%;
  }
  .plan-views-slider_slide_floor-plan {
    & .visual-pane_svg {
      height: 100%;
    }
  }
</style>
