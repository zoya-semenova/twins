<template>
  <div
    v-if="plan && premise"
    class="card-plan"
    :class="{ __floor: showFloor }"
    :title="plan.title"
    @mouseout="setFloorVisibility(false)"
  >
    <div v-show="!floorVisible" class="card-plan_plan card-plan_slide">
      <v-streets
        v-if="premise.street"
        :streets="premise.street"
      />
      <img
        loading="lazy"
        :src="plan.image"
        :title="plan.title"
        :alt="plan.title"
        class="card-plan_img"
      >
    </div>
    <template v-if="showFloor">
      <floor-plan-preview
        v-show="floorVisible"
        class="card-plan_floor-slide card-plan_slide"
        :premises="[premise]"
        :floor-id="premise.floor._id"
        :premise-id="premise._id"
      />
    </template>
    <div
      v-if="showFloor"
      class="card-plan_overlay"
      @touchstart="handleTouchStart"
      @touchmove="handleTouchMove"
      @touchend="handleTouchEnd"
    >
      <div
        class="card-plan_overlay_region"
        @mouseenter="setFloorVisibility(false)"
      />
      <div
        class="card-plan_overlay_region"
        @mouseenter="setFloorVisibility(true)"
      />
      <div class="card-plan_overlay_pagination">
        <div class="card-plan_overlay_pagination_page" :class="{ __active: !floorVisible }" />
        <div class="card-plan_overlay_pagination_page" :class="{ __active: floorVisible }" />
      </div>
    </div>
  </div>
  <div v-else class="card-plan">
    <v-streets />
    <div class="card-plan_img skeleton __invert" />
  </div>
</template>

<script>
import { VStreets } from '@/components/UI'
import FloorPlanPreview from '@/components/Catalog/Visual/FloorPlan/FloorPlanPreview'
export default {
  components: {
    VStreets,
    FloorPlanPreview
  },
  props: {
    plan: {
      type: Object
    },
    premise: {
      type: Object
    },
    showFloor: {
      type: Boolean
    }
  },
  data () {
    return {
      floorVisible: false,
      touchData: {
        startX: 0,
        endX: 0
      }
    }
  },
  methods: {
    setFloorVisibility (value) {
      this.floorVisible = value
    },
    handleTouchStart ({ touches }) {
      const [touch] = touches
      this.touchData.startX = touch.clientX
    },
    handleTouchMove ({ touches }) {
      const [touch] = touches
      this.touchData.endX = touch.clientX
    },
    handleTouchEnd () {
      const swipeTrigger = 10
      const delta = Math.abs(this.touchData.endX - this.touchData.startX)
      if (delta > swipeTrigger) {
        const floorVisibility = this.touchData.endX < this.touchData.startX
        this.setFloorVisibility(floorVisibility)
        this.touchData = {
          startX: 0,
          endX: 0
        }
      }
    }
  }
}
</script>

<style lang="postcss">
  .card-plan {
    margin-bottom: 24px;
    position: relative;
    display: flex;
    align-items: center;
    width: 100%;
    padding-top: 100%;
    z-index: var(--z-content-1);
    &.__floor {
      margin-bottom: 48px;
    }
    @supports (aspect-ratio: 1 / 1) {
      aspect-ratio: 1 / 1;
      padding: 0;
    }
  }
  .card-plan_plan {
    position: relative;
    padding: 14px;
    width: 100%;
  }
  .card-plan_img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    @supports (aspect-ratio: 1 / 1) {
      height: auto;
      aspect-ratio: 1 / 1;
    }
  }
  .card-plan_overlay {
    position: absolute;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    display: flex;
  }
  .card-plan_overlay_region {
    flex-grow: 1;
  }
  .card-plan_overlay_pagination {
    display: flex;
    gap: 4px;
    justify-content: center;
    position: absolute;
    width: 100%;
    bottom: -24px;
    left: 0;
  }
  .card-plan_overlay_pagination_page {
    width: 40px;
    height: 2px;
    background: var(--c-blue-20);
    transition: background .3s ease-in-out;
    &.__active {
      background: var(--c-main-blue);
    }
  }
  .card-plan_slide {
    position: absolute;
    width: 100%;
    height: 100%;
    left: 0;
    top: 0;
    @supports (aspect-ratio: 1 / 1) {
      position: relative;
      height: auto;
    }
  }
</style>
