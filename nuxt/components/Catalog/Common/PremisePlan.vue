<template>
  <div v-if="premise" class="premise-plan">
    <v-streets :streets="premise.street" />
    <img
      loading="lazy"
      class="premise-plan_img"
      :src="plan"
    >
    <div v-if="premise._status._name !== 'free'" class="premise-plan_overlay">
      <h5 class="premise-plan_overlay_text">
        {{ status }}
      </h5>
    </div>
  </div>
  <div v-else class="premise-plan">
    <v-streets />
    <div class="premise-plan_img skeleton" />
  </div>
</template>

<script>
import { getPropFromArray } from '@phoenix-cg/utils'
import { VStreets } from '@/components/UI'

export default {
  components: {
    VStreets
  },
  props: {
    premise: {
      type: Object
    },
    showFurniture: {
      type: Boolean
    }
  },
  computed: {
    planName () {
      return this.showFurniture ? 'furniture' : 'noFurniture'
    },
    plan () {
      return this.premise && getPropFromArray(this.premise.images, this.planName, '_name', 'image')
    },
    status () {
      const statuses = {
        reserved: 'Бронь',
        sold: 'Продана'
      }
      return statuses[this.premise._status._name]
    }
  }
}
</script>

<style lang="postcss">
  .premise-plan {
    position: relative;
    padding: 14px;
  }
  .premise-plan_img {
    width: 100%;
    display: block;
    &.skeleton {
      width: 580px;
      height: 580px;
      max-width: 100%;
      max-height: 100%;
    }
  }
  .premise-plan_overlay {
    background: color-mod(var(--c-bg-blue) a(.4));
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    display: flex;
    justify-content: center;
    align-items: center;
  }
  .premise-plan_overlay_text {
    padding: 20px;
    background: var(--c-white);
  }
</style>
