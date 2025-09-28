<template>
  <premise-choose class="parking bg-white" premise-type="storerooms" />
</template>

<script>
import PremiseChoose from '@/components/Catalog/Visual/PremiseChoose/PremiseChoose'
import { mixins } from '@/page-mixins'
import { GET_COMPLEX, GET_SECTIONS, GET_TURNS } from '@/store/actions'
export default {
  components: {
    PremiseChoose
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
        content: '/page/storerooms.tpl'
      }
    ]
  }
}
</script>
