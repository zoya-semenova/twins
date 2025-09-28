<template>
  <div class="improvement bg-white">
    <lazy-hydrate when-visible>
      <seo-hero :data="hero">
        <v-button
          blue
          hover="orange"
          class="improvement_seo-hero-btn"
          @click="openVideoModal"
        >
          <play-icon width="24" height="24" />
          Смотреть видео
        </v-button>
      </seo-hero>
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <zoning :data="zoning" />
    </lazy-hydrate>

    <lazy-hydrate when-visible>
      <v-image-block-slider
        title="Особенности двора"
        :slider-data="slider"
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
import { mapGetters, mapMutations } from 'vuex'
import LazyHydrate from 'vue-lazy-hydration'
import { GET_HERO, GET_SLIDER, GET_ZONING, GET_LONG_GRID } from '@/store/Improvement/actions'
import { HERO, SLIDER, ZONING, LONG_GRID } from '@/store/Improvement/getters'
import SeoHero from '@/components/Seo/SeoHero'
import Zoning from '@/components/Seo/Zoning'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'
import LongImageGrid from '@/components/LongImageGrid/LongImageGrid'
import PlayIcon from '@/assets/svg/play.svg?inline'
import { mixins } from '@/page-mixins'
import { GET_TYPE_FLATS } from '@/store/actions'
import { TYPE_FLATS } from '@/store/getters'
import { SET_MODAL } from '@/store/mutations'
import { MEDIA_MODAL } from '@/store/Modal/types'

export default {
  components: {
    SeoHero,
    Zoning,
    FiltersShort,
    FormWithImage,
    LazyHydrate,
    LongImageGrid,
    PlayIcon
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(`Improvement/${GET_HERO}`)
    await store.dispatch(`Improvement/${GET_ZONING}`)
    await store.dispatch(`Improvement/${GET_SLIDER}`)
    await store.dispatch(`Improvement/${GET_LONG_GRID}`)
    await store.dispatch(GET_TYPE_FLATS)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/improvement/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Improvement', {
      hero: HERO,
      slider: SLIDER,
      zoning: ZONING,
      longGrid: LONG_GRID
    }),
    ...mapGetters({
      typeFlats: TYPE_FLATS
    })
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    openVideoModal () {
      this.setModal({
        type: MEDIA_MODAL,
        data: {
          video: 'CIMLnTvTWBQ'
        }
      })
    }
  }
}
</script>

<style lang="postcss">
.improvement_seo-hero-btn {
  margin-top: 30px;
}
</style>
