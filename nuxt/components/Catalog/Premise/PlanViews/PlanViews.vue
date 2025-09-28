<template>
  <div v-if="premise" class="plan-views">
    <tabs
      key="1"
      v-model="currentView"
      :list="viewList"
      :select-first="false"
      class="plan-views_tabs __small __center"
      @input="slideToView"
    />
    <div class="plan-views_plan">
      <plan-views-slider
        key="1"
        ref="slider"
        class="plan-views_plan_slider"
        :navigation="navigation"
        zoom
        :start-index="startIndex"
        @slide-change="setCurrentView"
        @slide-click="showPlanAlbum"
      />
      <slider-arrow
        :disabled="firstView"
        class="plan-views_arrow"
        left
      />
      <slider-arrow :disabled="lastView" class="plan-views_arrow __right" />
      <div class="plan-views_notice">
        <div class="plan-views_notice_text small-text">
          Площади на планировке являются ориентировочными.<br>
          Подробную информацию уточняйте в отделе продаж.
        </div>
        <compass :angle="premise.angle" />
      </div>
    </div>
  </div>
  <div v-else class="plan-views">
    <tabs
      key="2"
      :list="plansSkeleton"
      class="plan-views_tabs __small __center"
    >
      <template #single-tab>
        <div class="plan-views_tabs_tab skeleton __contrast" />
      </template>
    </tabs>
    <div class="plan-views_plan">
      <plan-views-slider key="2" />
      <div class="plan-views_notice">
        <div class="plan-views_notice_text skeleton __contrast" />
        <compass class="__contrast" skeleton />
      </div>
    </div>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import PlanViewsSlider from './PlanViewsSlider'
import {
  Compass,
  SliderArrow
} from '@/components/UI'
import { SET_MODAL } from '@/store/mutations'
import { PREMISE_VIEWS } from '@/store/Modal/types'
import { PREMISE_PLANS, VIEW_LIST } from '@/store/Premise/getters'

export default {
  components: {
    Compass,
    PlanViewsSlider,
    SliderArrow
  },
  props: {
    premise: {
      type: Object
    }
  },
  data () {
    return {
      currentView: null,
      navigation: {
        nextEl: '.plan-views_arrow.__right',
        prevEl: '.plan-views_arrow.__left'
      },
      plansSkeleton: [
        {
          id: 'skel-1'
        },
        {
          id: 'skel-2'
        },
        {
          id: 'skel-3'
        },
        {
          id: 'skel-4'
        }
      ]
    }
  },
  computed: {
    ...mapGetters('Premise', {
      plans: PREMISE_PLANS,
      viewList: VIEW_LIST
    }),
    viewIndex () {
      return this.viewList.findIndex(view => view.id === this.currentView?.id)
    },
    lastView () {
      return this.viewIndex === this.viewList.length - 1
    },
    firstView () {
      return this.viewIndex === 0
    },
    startIndex () {
      return this.plans.length - 1
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    clientCreated () {
      this.setCurrentView(this.startIndex)
    },
    setCurrentView (index) {
      this.currentView = this.viewList[index]
    },
    slideToView (view) {
      const index = this.viewList.findIndex(viewInList => viewInList.id === view.id)
      this.$refs.slider?.slideTo(index)
    },
    showPlanAlbum (startIndex) {
      this.setModal({
        type: PREMISE_VIEWS,
        data: {
          album: this.viewList,
          startIndex
        }
      })
    }
  }
}
</script>

<style lang="postcss">
  .plan-views {
    flex-grow: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
  }
  .plan-views_tabs {
    margin-bottom: 4px;
    display: none;
    @media (--min-desktop) {
      display: block;
    }
  }
  .plan-views_plan {
    position: relative;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }
  .plan-views_notice {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 40px;
    color: var(--c-main-blue);
  }
  .plan-views_plan_arrow {
    @media (--max-tablet) {
      display: none;
    }
  }
  .plan-views_tabs_tab {
    &.skeleton {
      width: 80px;
      height: 18px;
    }
  }
  .plan-views_notice_text {
    &.skeleton {
      width: 360px;
      height: 33.59px;
      max-width: 100%;
    }
  }
  .plan-views_plan_slider {
    max-height: 495px;
    margin-bottom: 24px;
    @media (--min-tablet) {
      margin-bottom: 0;
    }
    @media (--min-desktop) {
      max-height: 505px;
    }
    @media (--min-desktop-lg) {
      max-height: 605px;
    }
    & .plan-views-slider_slide_img-plan {
      & .premise-plan_img {
        min-width: 300px;
        max-height: 405px;
        @media (--min-desktop) {
          max-height: 455px;
        }
        @media (--min-desktop-lg) {
          max-height: 570px;
        }
      }
    }
    & .plan-views-slider_slide_floor-plan {
      & .visual-pane_image {
        max-height: 405px;
        @media (--min-desktop-lg) {
          max-height: 570px;
        }
      }
    }
  }
  .plan-views_arrow {
    @media (--max-tablet) {
      display: none;
    }
  }
</style>
