<template>
  <div class="floor-layout">
    <wrapper>
      <breadcrumbs :list="crumbs" :skeleton-count="crumbsCount" />
      <slot name="title" />
      <div class="floor-layout_content">
        <aside class="floor-layout_content_side">
          <div class="floor-layout_content_side_item __top">
            <div class="floor-layout_content_side_item_title p __bold">
              На плане комплекса
            </div>
            <complex-plan
              class="floor-layout_content_side_item_plan"
              :turn-id="turnId"
              :premise-type="premiseType"
            />
          </div>
          <div class="floor-layout_content_side_item __bottom">
            <div class="floor-layout_content_side_item_title p __bold">
              <slot name="bottom-cell-title" />
            </div>
            <slot name="bottom-cell-content">
              <complex-plan-floors class="floor-layout_content_side_item_plan" :floor-id="floorId" />
            </slot>
          </div>
        </aside>
        <main class="floor-layout_content_plan">
          <div class="floor-layout_content_plan_floor-wrap">
            <floor-plan
              :key="floorId"
              class="floor-layout_content_plan_floor"
              :premises="premises"
              :floor-id="floorId"
              :emit-premise="emitPremise"
              :premise-type="premiseType"
              @premise-click="handlePremiseClick"
            />
          </div>
          <div class="floor-layout_content_plan_desc">
            <span class="small-text">
              Площади на планировке являются ориентировочными. Подробную информацию уточняйте в отделе продаж.
            </span>
            <compass
              v-if="angle"
              class="floor-layout_content_plan_compass"
              :angle="angle"
              frame
            />
          </div>
        </main>
      </div>
    </wrapper>
    <div class="floor-layout_premises bg-blue">
      <wrapper>
        <slot name="premises" />
      </wrapper>
    </div>
  </div>
</template>

<script>
import FloorPlan from '../FloorPlan/FloorPlan'
import ComplexPlan from '../Common/ComplexPlan'
import ComplexPlanFloors from './ComplexPlanFloors'
import { Breadcrumbs, Compass } from '@/components/UI'

export default {
  components: {
    Breadcrumbs,
    ComplexPlan,
    FloorPlan,
    ComplexPlanFloors,
    Compass
  },
  props: {
    crumbs: {
      type: Array
    },
    crumbsCount: {
      type: Number
    },
    turnId: {
      type: String
    },
    floorId: {
      type: String
    },
    premises: {
      type: Array
    },
    angle: {
      type: String
    },
    emitPremise: {
      type: Boolean
    },
    premiseType: {
      type: String,
      default: 'flat'
    }
  },
  methods: {
    handlePremiseClick (premise) {
      this.$emit('premise-click', premise)
    }
  }
}
</script>

<style lang="postcss">
  .floor-layout {
    padding-top: 8px;
  }
  .floor-layout_content {
    display: flex;
    flex-direction: column;
    gap: 1px;
    margin-bottom: 40px;
    @media (--min-phone) {
      border: 1px solid var(--c-blue-20);
      background: var(--c-blue-20);
    }
    @media (--min-tablet) {
      flex-direction: row;
      min-height: 680px;
      margin-bottom: 100px;
    }
  }
  .floor-layout_content_side {
    display: flex;
    gap: 1px;
    order: 1;
    flex-shrink: 0;
    background: var(--c-blue-20);
    border: 1px solid var(--c-blue-20);
    @media (--min-phone) {
      background: transparent;
      border: none;
    }
    @media (--min-tablet) {
      order: 0;
      flex-direction: column;
      height: auto;
      width: 245px;
    }
  }
  .floor-layout_content_side_item {
    flex-grow: 1;
    background: var(--c-white);
    padding: 16px 24px;
    display: flex;
    flex-basis: 50%;
    flex-direction: column;
  }
  .floor-layout_content_side_item_title {
    margin-bottom: 20px;
  }
  .floor-layout_content_plan {
    flex-grow: 1;
    background: var(--c-white);
    display: flex;
    flex-direction: column;
    position: relative;
    & .visual-pane_image {
      max-height: 545px;
    }
  }
  .floor-layout_content_plan_floor-wrap {
    display: flex;
    flex-grow: 1;
    justify-content: center;
    align-items: center;
    @media (--min-phone) {
      padding: 40px 24px 28px;
    }
  }
  .floor-layout_content_plan_compass {
    @media (--min-tablet) {
      position: absolute;
      right: -1px;
      top: -1px;
    }
  }
  .floor-layout_content_plan_desc {
    padding: 16px 16px 22px;
    color: var(--c-main-blue);
    display: flex;
    align-items: center;
    gap: 40px;
    justify-content: space-between;
    @media (--min-tablet) {
      display: block;
      text-align: center;
      padding: 16px;
    }
  }
  .floor-layout_premises {
    padding: 40px 0 80px;
    @media (--min-tablet) {
      padding: 100px 0 200px;
    }
  }
  .floor-layout_content_side_item_plan {
    margin: auto;
  }
</style>
