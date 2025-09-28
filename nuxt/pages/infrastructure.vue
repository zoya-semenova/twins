<template>
  <div class="infrastructure bg-white">
    <lazy-hydrate when-visible>
      <seo-hero :data="hero" />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <infra-map />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <v-images-grid
        at-infra-page
        :images-data="imagesGrid"
      />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <v-image-block-slider
        title="Ещё рядом"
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
import { GET_HERO, GET_SLIDER, GET_IMAGES_GRID, GET_LONG_GRID, GET_MAP_DATA } from '@/store/Infrastructure/actions'
import { HERO, SLIDER, IMAGES_GRID, LONG_GRID } from '@/store/Infrastructure/getters'
import InfraMap from '@/components/Maps/InfraMap'
import SeoHero from '@/components/Seo/SeoHero'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'
import LongImageGrid from '@/components/LongImageGrid/LongImageGrid'
import { mixins } from '@/page-mixins'
export default {
  components: {
    InfraMap,
    SeoHero,
    FiltersShort,
    FormWithImage,
    LazyHydrate,
    LongImageGrid
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(`Infrastructure/${GET_HERO}`)
    await store.dispatch(`Infrastructure/${GET_IMAGES_GRID}`)
    await store.dispatch(`Infrastructure/${GET_SLIDER}`)
    await store.dispatch(`Infrastructure/${GET_LONG_GRID}`)
    await store.dispatch(`Infrastructure/${GET_MAP_DATA}`)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/infrastructure/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Infrastructure', {
      hero: HERO,
      slider: SLIDER,
      imagesGrid: IMAGES_GRID,
      longGrid: LONG_GRID
    })
  }
}
</script>
