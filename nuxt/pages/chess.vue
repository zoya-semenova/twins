<template>
  <div class="chess page bg-blue">
    <wrapper>
      <breadcrumbs :list="breadcrumbs" />
      <h1>Шахматка</h1>
      <filters-chess @turn-change="turnChange" @filters-change="filtersChange" />
      <chess />
    </wrapper>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { mixins } from '@/page-mixins'
import { GET_TURNS, GET_PREMISE_TYPES_LIST, GET_SECTIONS } from '@/store/actions'
import { PREMISE_TYPE_MAP } from '@/store/getters'
import { SET_CURRENT_SECTION, SET_FLATS } from '@/store/Chess/mutations'
import CatalogService from '@/services/Catalog/Catalog.service'
import { Breadcrumbs } from '@/components/UI'
import FiltersChess from '@/components/Catalog/Filters/FiltersChess'
import Chess from '@/components/Catalog/Chess/Chess'

export default {
  components: {
    Breadcrumbs,
    FiltersChess,
    Chess
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(GET_TURNS)
    await store.dispatch(GET_SECTIONS)
    await store.dispatch(GET_PREMISE_TYPES_LIST)
  },
  data () {
    return {
      breadcrumbs: [
        {
          link: '/chess/',
          title: 'Шахматка'
        }
      ],
      flatList: null
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/catalog/chess.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters({
      types: PREMISE_TYPE_MAP
    })
  },
  methods: {
    ...mapMutations('Chess', {
      setCurrentSection: SET_CURRENT_SECTION,
      setFlats: SET_FLATS
    }),
    turnChange (params) {
      this.getSections(params)
      this.getFlats(params)
    },
    async getSections (params) {
      const { section } = await CatalogService.getSections({ ...params, viewId: [this.types.flat._id] })
      const currentSection = section.filter(item => item.active)
      currentSection.forEach(section => {
        section.floor = section.floor.filter(item => item.active)
      })
      this.setCurrentSection(currentSection)
    },
    async getFlats (params) {
      this.setFlats(null)
      const { list } = await CatalogService.getPremises({ ...params, viewId: [this.types.flat._id] })
      this.flatList = list.filter(flat => flat.active)
      this.flatList.forEach(flat => {
        flat.showFlatInfo = true
      })
      this.setFlats(this.flatList)
    },
    filtersChange (params) {
      if (!this.flatList) { return }
      const list = this.flatList.map(flat => {
        params.room && params.room.length
          ? flat.showFlatInfo = params.room.includes(flat.room._id)
          : flat.showFlatInfo = true
        return flat
      })
      this.setFlats(list)
    }
  }
}
</script>

<style lang="postcss">
.chess {
  padding-bottom: 200px;
}
.chess_tabs {
  margin-bottom: 2.4rem;
}
</style>
