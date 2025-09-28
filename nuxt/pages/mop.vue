<template>
  <div class="mop bg-white">
    <lazy-hydrate when-visible>
      <seo-hero :data="hero" />
    </lazy-hydrate>
    <lazy-hydrate when-visible>
      <v-images-grid
        at-tech-page
        :images-data="imagesGrid"
      />
    </lazy-hydrate>

    <div class="mop_forms bg-main-blue">
      <lazy-hydrate when-visible>
        <filters-short vertical />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <form-with-image />
      </lazy-hydrate>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import LazyHydrate from 'vue-lazy-hydration'
import { GET_HERO, GET_IMAGES_GRID } from '@/store/Mop/actions'
import { HERO, IMAGES_GRID } from '@/store/Mop/getters'
import SeoHero from '@/components/Seo/SeoHero'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'

export default {
  name: 'mop',
  components: {
    LazyHydrate,
    SeoHero,
    FiltersShort,
    FormWithImage
  },
  async asyncData ({ store }) {
    await store.dispatch(`Mop/${GET_HERO}`)
    await store.dispatch(`Mop/${GET_IMAGES_GRID}`)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/mop/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Mop', {
      hero: HERO,
      imagesGrid: IMAGES_GRID
    })
  }
}
</script>

<style lang="postcss">
  .mop_forms {
    padding-top: 100px;
  }
</style>
