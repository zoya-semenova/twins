<template>
  <floor-layout
    v-if="flats && !loading"
    :turn-id="currentTurn && currentTurn._id"
    :floor-id="params.floorId"
    :crumbs="crumbs"
    :crumbs-count="2"
    :premises="flats"
    :angle="angle"
    class="flat-choose bg-white"
  >
    <template #title>
      <v-select
        v-if="floors && floors.length > 1"
        :options="floors"
        :value="currentFloor"
        class="flat-choose_select __light __big"
        @input="goToFloor"
      >
        <template #option="{ option }">
          {{ option.title }} этаж
        </template>
        <template #singleLabel="{ option }">
          <h1 class="flat-choose_title">
            {{ option.title }} этаж
          </h1>
        </template>
      </v-select>
      <h1 v-else-if="currentFloor">
        {{ currentFloor.title }} этаж
      </h1>
    </template>
    <template
      v-if="currentFloor"
      #bottom-cell-title
    >
      {{ currentFloor.title }} этаж
    </template>
    <template #premises>
      <h2 class="flat-choose_flats-title">
        Свободные квартиры на этаже
      </h2>
      <result-list
        :list="freeFlats"
        :limit="limit"
        :loading="loading"
      />
      <no-flats-notice v-if="freeFlats.length === 0 && !loading" />
    </template>
  </floor-layout>
</template>

<script>
import { mapGetters } from 'vuex'
import { mixins } from '@/page-mixins'
import FloorLayout from '@/components/Catalog/Visual/FloorLayout/FloorLayout'
import { GET_COMPLEX, GET_SECTIONS, GET_TURNS } from '@/store/actions'
import { PREMISE_STATUS, PREMISE_TYPE_MAP, SECTIONS, TURNS } from '@/store/getters'
import CatalogService from '@/services/Catalog/Catalog.service'
import ResultList from '@/components/Catalog/Common/ResultList/ResultList'
import NoFlatsNotice from '@/components/Catalog/Common/NoFlatsNotice'

export default {
  components: {
    FloorLayout,
    ResultList,
    NoFlatsNotice
  },
  mixins,
  beforeRouteUpdate (to, from, next) {
    this.loading = true
    this.flats = null
    next()
  },
  async asyncData ({ store }) {
    await store.dispatch(GET_COMPLEX)
    await store.dispatch(GET_TURNS)
    await store.dispatch(GET_SECTIONS)
  },
  data () {
    return {
      flats: [],
      loading: true,
      limit: 8
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/catalog/floor.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters({
      turns: TURNS,
      sections: SECTIONS,
      premiseTypes: PREMISE_TYPE_MAP,
      statusList: PREMISE_STATUS
    }),
    currentSection () {
      return this.sections.find(section => {
        return section.floor.some(floor => floor._id === this.params.floorId)
      })
    },
    angle () {
      return this.currentSection?.angle
    },
    currentTurn () {
      return this.turns.find(turn => turn._id === this.currentSection?.turn._id)
    },
    currentFloor () {
      return this.currentSection?.floor.find(floor => floor._id === this.params.floorId)
    },
    floors () {
      return this.currentSection?.floor.filter(floor => {
        return floor.premise.some(premise => premise.count > 0 && premise._type === this.premiseTypes.flat._id)
      }).sort((floorA, floorB) => Number(floorB.title) - Number(floorA.title))
    },
    crumbs () {
      let crumbs = null

      if (this.currentTurn && this.currentFloor) {
        crumbs = [
          {
            path: '/catalog/',
            title: `${this.currentTurn?.num} секция`,
            query: { turnId: this.currentTurn?._id }
          },
          {
            path: `/catalog/${this.params.floorId}/`,
            title: `${this.currentFloor?.title} этаж`
          }
        ]
      }
      return crumbs
    },
    freeFlats () {
      return this.flats.filter(flat => flat._status._name === 'free')
    }
  },
  methods: {
    clientMounted () {
      this.getFlats()
    },
    async getFlats () {
      const params = {
        floorId: [this.params.floorId],
        statusId: this.statusList.map(status => status._id),
        viewId: [this.premiseTypes.flat._id]
      }
      const { list } = await CatalogService.getPremises(params)
      this.flats = list
      this.loading = false
    },
    goToFloor (floor) {
      this.$router.push({ path: floor.link })
    }
  }
}
</script>

<style lang="postcss">
  .flat-choose_select {
    width: auto;
    display: inline-block;
    padding-right: 20px;
    margin-bottom: 38px;
    @media (--min-phone) {
      margin-bottom: 25px;
    }
    @media (--min-tablet) {
      margin-bottom: 40px;
    }
  }
  .flat-choose_title {
    margin: 0;
  }
</style>
