<template>
  <div class="index-page" :class="[!isMobile && bgClass, isMobile && 'bg-white']">
    <index-bg-content bg-class="bg-main-blue">
      <hero />

      <lazy-hydrate when-visible>
        <hero-premises />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <mobile-location />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <location />
      </lazy-hydrate>
    </index-bg-content>

    <index-bg-content bg-class="bg-white">
      <lazy-hydrate when-visible>
        <v-images-grid
          at-index-page
          :images-data="walkingDistance"
        />
      </lazy-hydrate>
    </index-bg-content>

    <index-bg-content bg-class="bg-blue">
      <lazy-hydrate when-visible>
        <v-type-flats-slider :data="typeFlats" />
      </lazy-hydrate>
    </index-bg-content>

    <index-bg-content bg-class="bg-white">
      <lazy-hydrate when-visible>
        <developer />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <v-image-block-slider
          title="Технологии строительства"
          :slider-data="techSlider"
          with-button
        />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <v-text-with-image
          :block-data="finishing"
          image-title="Выберите свой вариант отделки"
          with-link
        />
      </lazy-hydrate>
    </index-bg-content>

    <index-bg-content bg-class="bg-main-blue">
      <lazy-hydrate when-visible>
        <long-image-grid
          :data="longGrid"
          is-animate
        />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <filters-short vertical />
      </lazy-hydrate>

      <lazy-hydrate when-visible>
        <form-with-image />
      </lazy-hydrate>
    </index-bg-content>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import LazyHydrate from 'vue-lazy-hydration'
import Hero from '@/components/Hero/Hero'
import HeroPremises from '@/components/Hero/HeroPremises'
import Developer from '@/components/Developer/Developer'
import FiltersShort from '@/components/Catalog/Filters/FiltersShort'
import FormWithImage from '@/components/Form/FormWithImage'
import Location from '@/components/Location/Location'
import LongImageGrid from '@/components/LongImageGrid/LongImageGrid'
import { mixins } from '@/page-mixins'
import { GET_COMPLEX, GET_LINKS, GET_SECTIONS, GET_TURNS, GET_TYPE_FLATS } from '@/store/actions'
import { GET_ABOUT, GET_HERO, GET_LONG_GRID, GET_BANNER } from '@/store/Index/actions'
import { BG_CLASS, LONG_GRID } from '@/store/Index/getters'
import { GET_IMAGES_GRID } from '@/store/Infrastructure/actions'
import { IMAGES_GRID } from '@/store/Infrastructure/getters'
import { GET_HERO as GET_HERO_FINISHING } from '@/store/Finishing/actions'
import { HERO } from '@/store/Finishing/getters'
import { GET_SLIDER } from '@/store/Technology/actions'
import { SLIDER } from '@/store/Technology/getters'
import IndexBgContent from '@/components/IndexBgContent/IndexBgContent'
import { screenSize } from '@/mixins'
import MobileLocation from '@/components/Location/MobileLocation'
import { TYPE_FLATS } from '@/store/getters'

export default {
  components: {
    Hero,
    HeroPremises,
    Developer,
    FiltersShort,
    FormWithImage,
    LazyHydrate,
    Location,
    MobileLocation,
    IndexBgContent,
    LongImageGrid
  },
  mixins: [...mixins, screenSize],
  async asyncData ({ store }) {
    await store.dispatch(`Index/${GET_HERO}`)
    await store.dispatch(`Index/${GET_ABOUT}`)
    await store.dispatch(`Index/${GET_BANNER}`)
    await store.dispatch(`Finishing/${GET_HERO_FINISHING}`)
    await store.dispatch(`Infrastructure/${GET_IMAGES_GRID}`)
    await store.dispatch(`Technology/${GET_SLIDER}`)
    await store.dispatch(`Index/${GET_LONG_GRID}`)
    await store.dispatch(GET_COMPLEX)
    await store.dispatch(GET_TURNS)
    await store.dispatch(GET_SECTIONS)
    await store.dispatch(GET_LINKS)
    await store.dispatch(GET_TYPE_FLATS)
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/page/index.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Infrastructure', {
      walkingDistance: IMAGES_GRID
    }),
    ...mapGetters('Finishing', {
      finishing: HERO
    }),
    ...mapGetters('Technology', {
      techSlider: SLIDER
    }),
    ...mapGetters('Index', {
      longGrid: LONG_GRID,
      bgClass: BG_CLASS
    }),
    ...mapGetters({
      typeFlats: TYPE_FLATS
    }),
    isMobile () {
      return this.$vssWidth < 900
    }
  }
}
</script>

<style lang="postcss">
  .index-page {
    transition: background .6s ease-in-out;
  }
</style>
