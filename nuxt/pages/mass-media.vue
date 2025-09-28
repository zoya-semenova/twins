<template>
  <div class="mass-media page bg-blue">
    <wrapper>
      <breadcrumbs :list="crumbs" />
      <h1 class="mass-media_title">
        СМИ о нас
      </h1>
      <content-grid>
        <news-card
          v-for="newsItem in media.list"
          :key="newsItem.id"
          :item="newsItem"
          mass-media
        />
        <template v-if="loading">
          <news-card
            v-for="index in newsLimit"
            :key="index"
          />
        </template>
      </content-grid>
      <div v-if="media.paginate.remainderValue > 0" class="mass-media-more">
        <v-button
          transparent
          hover="blue"
          class="mass-media-more_button"
          @click="getNextMedia"
        >
          Загрузить еще
        </v-button>
      </div>
    </wrapper>
  </div>
</template>

<script>
import { mapActions, mapGetters } from 'vuex'
import { GET_MASS_MEDIA } from '@/store/actions'
import { mixins } from '@/page-mixins'
import ContentGrid from '@/components/ContentGrid/ContentGrid'
import NewsCard from '@/components/News/NewsCard'
import { Breadcrumbs } from '@/components/UI'
import { MASS_MEDIA } from '@/store/getters'
const mediaLimit = 20
export default {
  components: {
    ContentGrid,
    NewsCard,
    Breadcrumbs
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(GET_MASS_MEDIA, {
      limit: [mediaLimit],
      page: [1]
    })
  },
  data () {
    return {
      page: 1,
      loading: false,
      mediaLimit,
      crumbs: [
        {
          link: '/mass-media/',
          title: 'Сми о нас'
        }
      ]
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/page/mass-media.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters({
      media: MASS_MEDIA
    })
  },
  methods: {
    ...mapActions({
      getMassMedia: GET_MASS_MEDIA
    }),
    setLoading (value) {
      this.loading = value
    },
    async getNextMedia () {
      this.setLoading(true)
      this.page++
      await this.getMassMedia({
        limit: [mediaLimit],
        page: [this.page]
      })
      this.setLoading(false)
    }
  }
}
</script>

<style lang="postcss">
.mass-media {
  padding-bottom: 200px;
}
.mass-media-more {
  text-align: center;
  margin-top: 40px;
}
</style>
