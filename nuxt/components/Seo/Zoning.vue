<template>
  <div class="zoning">
    <wrapper>
      <h2 v-html="data.title" />
      <div class="zoning-wrapper">
        <div class="zoning-plan" @click="openPlanInModal">
          <img loading="lazy" :src="data.image">
          <zoom-icon
            class="zoning-plan-zoom"
            width="46"
            height="46"
          />
        </div>
        <ol class="zoning-list">
          <li v-for="item in data.objects" :key="item.id">
            {{ item.title }}
          </li>
        </ol>
      </div>
    </wrapper>
  </div>
</template>

<script>
import { mapMutations } from 'vuex'
import ZoomIcon from '@/assets/svg/zoning-zoom.svg?inline'
import { SET_MODAL } from '@/store/mutations'
import { MEDIA_MODAL } from '@/store/Modal/types'
export default {
  components: {
    ZoomIcon
  },
  props: {
    data: {
      type: Object
    }
  },
  computed: {
    objects () {
      return [
        { id: 1, title: 'Детская площадка' },
        { id: 2, title: 'Спортивная площадка' }
      ]
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    openPlanInModal () {
      const data = {
        img: this.data.image
      }
      this.setModal({ type: MEDIA_MODAL, data })
    }
  }
}
</script>

<style lang="postcss">
.zoning-plan {
  position: relative;
  cursor: pointer;
  margin-bottom: 2.5rem;
  @media (--min-desktop) {
    cursor: auto;
    pointer-events: none;
  }
}
.zoning-wrapper {
  @media (--min-tablet) {
    display: flex;
    gap: 2rem;
  }
  @media (--min-desktop) {
    gap: 4rem;
  }
}
.zoning-plan-zoom {
  position: absolute;
  top: 0;
  right: 0;
  @media (--min-desktop) {
    display: none;
  }
}
.zoning-list {
  counter-reset: number;
  & li {
    display: flex;
    align-items: center;
    gap: 16px;
    &:not(:last-child) {
      margin-bottom: 2rem;
    }
    &:before {
      counter-increment: number;
      content: counter(number) '';
      color: currentColor;
      background: var(--c-main-orange);
      display: flex;
      width: 30px;
      height: 30px;
      font-size: 1.4rem;
      font-weight: var(--w-medium);
      justify-content: center;
      align-items: center;
    }
  }
  @media (--min-tablet) {
    min-width: 220px;
  }
}
</style>
