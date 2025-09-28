<template>
  <div class="progress page bg-blue">
    <wrapper>
      <breadcrumbs :list="crumbs" />
      <h1 class="progress_title">
        Ход строительства
      </h1>
      <lazy-hydrate when-visible>
        <album-slider />
      </lazy-hydrate>
    </wrapper>
    <lazy-hydrate when-visible>
      <form-with-image />
    </lazy-hydrate>
  </div>
</template>

<script>
import LazyHydrate from 'vue-lazy-hydration'
import { mixins } from '@/page-mixins'
import { Breadcrumbs } from '@/components/UI'
import { GET_PROGRESS_LIST } from '@/store/Progress/actions'
import AlbumSlider from '@/components/Progress/AlbumSlider'
import FormWithImage from '@/components/Form/FormWithImage'

export default {
  components: {
    Breadcrumbs,
    AlbumSlider,
    LazyHydrate,
    FormWithImage
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(`Progress/${GET_PROGRESS_LIST}`)
  },
  data () {
    return {
      crumbs: [
        {
          link: '/progress/',
          title: 'Ход строительства'
        }
      ]
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/progress/list.tpl'
      }
    ]
  }
}
</script>

<style lang="postcss">

</style>
