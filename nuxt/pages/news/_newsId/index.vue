<template>
  <div class="news page bg-blue">
    <wrapper>
      <news-back-link class="__top" />
      <news-content :news-item="newsItem" />
      <news-latest :list="latestNews" />
    </wrapper>
  </div>
</template>

<script>
import { mixins } from '@/page-mixins'
import NewsService from '@/services/News/News.service'
import NewsContent from '@/components/News/NewsContent'
import NewsLatest from '@/components/News/NewsLatest'
import NewsBackLink from '@/components/News/NewsBackLink'

export default {
  components: {
    NewsContent,
    NewsLatest,
    NewsBackLink
  },
  mixins,
  data () {
    return {
      newsItem: null,
      latestNews: null
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/news/show.tpl'
      }
    ]
  },
  methods: {
    async clientCreated () {
      await this.getNewsItem()
      await this.getLatestNews()
    },
    async getNewsItem () {
      const params = {
        newsId: [this.params.newsId]
      }
      const newsItem = await NewsService.getNewsItem(params)
      this.newsItem = newsItem
    },
    async getLatestNews () {
      const params = {
        limit: [4],
        newsNotId: [this.newsItem.id]
      }
      const { list } = await NewsService.getNews(params)
      this.latestNews = list
    }
  }
}
</script>

<style lang="postcss">

</style>
