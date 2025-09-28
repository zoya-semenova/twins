<template>
  <div class="filters">
    <div class="bg-dark-blue filters_head">
      <wrapper>
        <breadcrumbs
          :list="breadcrumbs"
          light
        />
        <h1 v-html="title" />
        <premise-search
          show-params
          :render-filters="renderFilters"
          :include-query="sortQuery"
          :redirect-on-action="false"
          @show-result="showResult"
          @fields-change="handleFieldsChange"
        />
      </wrapper>
    </div>
    <div class="bg-blue filters_flats">
      <wrapper>
        <content-grid class="filters_sort">
          <v-field
            v-if="sort && (flats.length > 0 || isLoading)"
            title="Сортировка"
            light
          >
            <v-select
              :options="sortList"
              class="__light"
              track-by="id"
              :value="sort"
              @input="setSort($event, true)"
            />
          </v-field>
          <v-field
            v-else-if="isLoading"
            skeleton
            light
          />
        </content-grid>
        <result-list
          :limit="limitPerPage"
          :loading="isLoading"
          :list="flats"
        />
        <no-flats-notice v-if="flats.length === 0 && !isLoading">
          <template #title>
            <h3>Найдено 0 квартир</h3>
          </template>
          <template #desc>
            По данным параметрам квартиры не найдены,<br>
            выберите другие или позвоните нам по телефону:<br>
          </template>
        </no-flats-notice>
        <div
          v-if="showLoadMore"
          class="filters_load-more"
        >
          <v-button
            transparent
            @click="getNextPage"
          >
            Загрузить еще
          </v-button>
        </div>
        <presentation class="filters_presentation" />
      </wrapper>
    </div>
    <div class="bg-white filters_seo">
      <wrapper>
        <seo-filters>
          <template v-if="text" #text>
            <div class="user-text" v-html="text" />
          </template>
        </seo-filters>
      </wrapper>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import PremiseSearch from '@/components/Catalog/Filters/PremiseSearch'
import ResultList from '@/components/Catalog/Common/ResultList/ResultList'
import Presentation from '@/components/Seo/Presentation'
import { Breadcrumbs } from '@/components/UI'
import ContentGrid from '@/components/ContentGrid/ContentGrid'
import NoFlatsNotice from '@/components/Catalog/Common/NoFlatsNotice'
import { GET_SECTIONS, GET_SORT_LIST } from '@/store/actions'
import { SORT_LIST } from '@/store/getters'
import { mixins } from '@/page-mixins'
import CatalogService from '@/services/Catalog/Catalog.service'
import { GET_SEO_TEXT } from '@/store/Seo/actions'
import { GET_ADVANTAGES } from '@/store/Advantages/actions'
import SeoFilters from '@/components/Seo/SeoFilters'

export default {
  components: {
    PremiseSearch,
    ResultList,
    ContentGrid,
    Breadcrumbs,
    NoFlatsNotice,
    SeoFilters,
    Presentation
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(GET_SORT_LIST)
    await store.dispatch(GET_SECTIONS)
    await store.dispatch(`Seo/${GET_SEO_TEXT}`)
    await store.dispatch(`Advantages/${GET_ADVANTAGES}`)
  },
  data () {
    return {
      sort: null,
      limitPerPage: 20,
      currentPage: 1,
      filtersCache: {},
      flats: [],
      isLoading: true,
      inited: false,
      pagination: {
        remainderValue: 0
      },
      breadcrumbs: [
        {
          link: '/filters/',
          title: 'Подбор по параметрам'
        }
      ],
      seo: null,
      seoNext: null,
      defaultTitle: 'Подбор по параметрам'
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/catalog/filters.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters({
      sortList: SORT_LIST
    }),
    title () {
      return this.seo?.h1 || this.defaultTitle
    },
    text () {
      return this.seo?.text
    },
    sortQuery () {
      let sortQuery = null
      if (this.sort) {
        sortQuery = this.sort?.value?.field
          ? { [this.sort.value.field]: [this.sort.value.value] }
          : {}
      }
      return sortQuery
    },
    renderFilters () {
      return Boolean(this.sortQuery)
    },
    showLoadMore () {
      return this.pagination?.remainderValue > 0
    }
  },
  methods: {
    clientMounted () {
      this.setDefaultSort()
    },
    setDefaultSort () {
      const queryKeys = Object.keys(this.query)
      const sortKey = queryKeys.find(key => key.includes('sort'))
      let sort = this.sortList[0]

      if (sortKey) {
        const sortValue = this.query[sortKey]
        sort = this.sortList.find(sort => sort.value.field === sortKey && sort.value.value === sortValue)
      }
      this.setSort(sort, false)
    },
    setSort (sort, getFlats = true) {
      this.sort = sort
      getFlats && this.showResult(this.filtersCache)
    },
    showResult (params) {
      this.filtersCache = params
      this.resetPages()
      this.resetFlats()
      this.getFlats(params)
      this.seo = this.seoNext
    },
    async getFlats (params, nextPage) {
      this.setLoading(true)
      const pageParams = {
        page: [this.currentPage],
        limit: [this.limitPerPage]
      }
      const { list, paginate } = await CatalogService.getPremises({ ...params, ...pageParams, ...this.sortQuery })
      this.flats = list
      this.pagination = paginate
      this.setLoading(false)
    },
    setLoading (value) {
      this.isLoading = value
    },
    resetFlats () {
      this.flats = []
    },
    getNextPage () {
      this.currentPage++
      this.getFlats(this.filtersCache, true)
    },
    resetPages () {
      this.currentPage = 1
      this.pagination = {
        remainderValue: 0
      }
    },
    handleFieldsChange ({ seo }) {
      this.seoNext = seo
      if (!this.inited) {
        this.seo = seo
        this.inited = true
      }
    }
  }
}
</script>

<style lang="postcss">
  .filters {
    display: flex;
    flex-grow: 1;
    flex-direction: column;
  }
  .filters_head {
    padding: 8px 0 40px;
    @media (--min-tablet) {
      padding: 16px 0 40px;
    }
  }
  .filters_flats {
    flex-grow: 1;
    padding: 40px 0 200px;
  }
  .filters_sort {
    margin-bottom: 24px;
  }
  .filters_load-more {
    padding-top: 40px;
    text-align: center;
  }
  .filters_presentation {
    margin-top: 100px;
  }
</style>
