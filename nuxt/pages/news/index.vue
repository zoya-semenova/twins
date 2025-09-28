<template>
  <div class="page news bg-blue">
    <wrapper>
      <breadcrumbs :list="crumbs" />
      <h1 class="news_title11">
        Новости и акции22kk34567899991234567891234567891234
      </h1>
      <content-grid>
        <news-card
          v-for="newsItem in news.list"
          :key="newsItem.id"
          :item="newsItem"
        />
        <template v-if="loading">
          <news-card
            v-for="index in newsLimit"
            :key="index"
          />
        </template>
      </content-grid>
      <!--
      <div v-if="news.paginate.remainderValue > 0" class="news_load-more">
        <v-button
          transparent
          hover="blue"
          class="news_load-more_button"
          @click="getNextNews"
        >
          Загрузить еще
        </v-button>
      </div>
      -->
    </wrapper>
  </div>
</template>

<script>
import { mapActions, mapGetters } from 'vuex'
import { mixins } from '@/page-mixins'
import { GET_NEWS } from '@/store/News/actions'
import ContentGrid from '@/components/ContentGrid/ContentGrid'
import NewsCard from '@/components/News/NewsCard'
import { NEWS } from '@/store/News/getters'
import { Breadcrumbs } from '@/components/UI'

const newsLimit = 20

export default {
  components: {
    ContentGrid,
    NewsCard,
    Breadcrumbs
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(`News/${GET_NEWS}`, {
      limit: [newsLimit],
      page: [1]
    })
  },
  data () {
    return {
      page: 1,
      loading: false,
      newsLimit,
      crumbs: [
        {
          link: '/news/',
          title: 'Новости и акции'
        }
      ]
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/news/list.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('News', {
      news: NEWS
    })
  },
  methods: {
    ...mapActions('News', {
      getNews: GET_NEWS
    }),
    setLoading (value) {
      this.loading = value
    },
    async getNextNews () {
      this.setLoading(true)
      this.page++
      await this.getNews({
        limit: [newsLimit],
        page: [this.page]
      })
      this.setLoading(false)
    }
  }
}
</script>

<style lang="postcss">
  .news {
    padding-bottom: 200px;
  }
  .news_load-more {
    text-align: center;
    margin-top: 40px;
  }
</style>
