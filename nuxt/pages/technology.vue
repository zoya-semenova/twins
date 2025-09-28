<template>
  <div class="technology bg-white">
    <lazy-hydrate when-visible>
      <seo-hero :data="hero" />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <v-images-grid
        at-tech-page
        :images-data="imagesGrid"
      />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <v-image-block-slider
        title="Особенности строительства"
        :slider-data="slider"
      />
    </lazy-hydrate>

    <div class="bg-main-blue">
      <lazy-hydrate when-visible>
        <long-image-grid
          :data="longGrid"
        />
      </lazy-hydrate>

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
import { GET_HERO, GET_SLIDER, GET_IMAGES_GRID, GET_LONG_GRID } from '@/store/Technology/actions'
import { HERO, SLIDER, IMAGES_GRID, LONG_GRID } from '@/store/Technology/getters'
import SeoHero from '@/components/Seo/SeoHero'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'
import LongImageGrid from '@/components/LongImageGrid/LongImageGrid'
import { mixins } from '@/page-mixins'
export default {
  components: {
    SeoHero,
    FiltersShort,
    FormWithImage,
    LazyHydrate,
    LongImageGrid
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(`Technology/${GET_HERO}`)
    await store.dispatch(`Technology/${GET_IMAGES_GRID}`)
    await store.dispatch(`Technology/${GET_SLIDER}`)
    await store.dispatch(`Technology/${GET_LONG_GRID}`)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/technology/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Technology', {
      hero: HERO,
      slider: SLIDER,
      imagesGrid: IMAGES_GRID,
      longGrid: LONG_GRID
    })
  }
}
</script>
