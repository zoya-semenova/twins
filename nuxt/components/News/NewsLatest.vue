<template>
  <div v-if="!list || list.length > 0" class="news-latest">
    <h2 class="news-latest_title">
      Последние новости и акции
    </h2>
    <content-grid>
      <template v-if="list">
        <news-card
          v-for="newsItem in list"
          :key="newsItem.id"
          :item="newsItem"
        />
      </template>
      <template v-else>
        <news-card
          v-for="index in 4"
          :key="index"
        />
      </template>
    </content-grid>
  </div>
</template>

<script>
import NewsCard from './NewsCard'
import ContentGrid from '@/components/ContentGrid/ContentGrid'
export default {
  components: {
    NewsCard,
    ContentGrid
  },
  props: {
    list: {
      type: [Array, Object]
    }
  }
}
</script>

<style lang="postcss">

</style>
