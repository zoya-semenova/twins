<template>
  <div class="floor-choose-wrap">
    <floor-choose />
    <floor-choose-mobile />
  </div>
</template>

<script>
import { mixins } from '@/page-mixins'
import { GET_COMPLEX, GET_SECTIONS, GET_TURNS } from '@/store/actions'
import FloorChoose from '@/components/Catalog/Visual/FloorChoose/Desktop/FloorChoose'
import FloorChooseMobile from '@/components/Catalog/Visual/FloorChoose/Mobile/FloorChooseMobile'
export default {
  components: {
    FloorChoose,
    FloorChooseMobile
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(GET_COMPLEX)
    await store.dispatch(GET_TURNS)
    await store.dispatch(GET_SECTIONS)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/catalog/complex.tpl'
      }
    ]
  }
}
</script>

<style lang="postcss">
  .floor-choose-wrap {
    display: flex;
    flex-direction: column;
    flex-grow: 1;
  }
  .floor-choose-path {
    opacity: .7;
    & [d],
    & polygon,
    & rect {
      fill: transparent;
      transition: fill .3s ease-in-out;
    }
    &:hover,
    &.__active {
      & [d],
      & polygon,
      & rect {
        fill: var(--c-main-orange);
      }
    }
    &.__disabled {
      & [d],
      & polygon,
      & rect {
        fill: var(--c-blue-60);
      }
    }
  }
</style>
