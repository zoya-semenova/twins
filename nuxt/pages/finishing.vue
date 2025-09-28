<template>
  <div class="finishing bg-white">
    <lazy-hydrate when-visible>
      <seo-hero :data="hero" />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <v-text-with-image
        :block-data="finishing"
        image-title="По умолчанию отделки под чистовую"
      />
    </lazy-hydrate>

    <div class="bg-blue">
      <lazy-hydrate when-visible>
        <v-type-flats-slider v-if="typeFlats" :data="typeFlats" />
      </lazy-hydrate>
    </div>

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
import { GET_HERO, GET_DEFAULT, GET_LONG_GRID } from '@/store/Finishing/actions'
import { HERO, LONG_GRID, DEFAULT } from '@/store/Finishing/getters'
import SeoHero from '@/components/Seo/SeoHero'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'
import LongImageGrid from '@/components/LongImageGrid/LongImageGrid'
import { mixins } from '@/page-mixins'
import { TYPE_FLATS } from '@/store/getters'
import { GET_TYPE_FLATS } from '@/store/actions'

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
    await store.dispatch(`Finishing/${GET_HERO}`)
    await store.dispatch(`Finishing/${GET_DEFAULT}`)
    await store.dispatch(`Finishing/${GET_LONG_GRID}`)
    await store.dispatch(GET_TYPE_FLATS)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/finishing/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Finishing', {
      hero: HERO,
      finishing: DEFAULT,
      longGrid: LONG_GRID
    }),
    ...mapGetters({
      typeFlats: TYPE_FLATS
    })
  }
}
</script>

<style lang="postcss">
  .finishing .v-text-with-image {
    margin-bottom: 10rem;
  }
</style>
