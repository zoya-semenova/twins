<template>
  <div v-if="newsItem" class="news-content">
    <img
      v-if="newsItem.img"
      loading="lazy"
      :src="newsItem.img"
      :alt="newsItem.title"
      class="news-content_image"
    >
    <promo-tag v-if="newsItem.promo" class="news-content_promo-tag" />
    <h1 class="news-content_title" v-html="newsItem.title" />
    <news-dates class="news-content_dates" :item="newsItem" />
    <div class="news-content_text user-text" v-html="newsItem.text" />

    <news-back-link class="__bottom" />
  </div>
  <div v-else class="news-content">
    <div class="news-content_image skeleton" />
    <h1 class="news-content_title skeleton __contrast" />
    <news-dates class="news-content_dates" />
    <div class="news-content_text skeleton __contrast" />
    <news-back-link class="__bottom" />
  </div>
</template>

<script>
import PromoTag from './PromoTag'
import NewsDates from './NewsDates'
import NewsBackLink from './NewsBackLink'
export default {
  components: {
    NewsBackLink,
    PromoTag,
    NewsDates
  },
  props: {
    newsItem: {
      type: Object
    }
  }
}
</script>

<style lang="postcss">
  .news-content {
    max-width: 930px;
    margin-bottom: 80px;
    @media (--min-tablet) {
      margin-bottom: 200px;
    }
  }
  .news-content_image {
    width: 100%;
    display: block;
    aspect-ratio: 930 / 570;
    margin-bottom: 24px;
    object-fit: cover;
    @media (--min-tablet) {
      margin-bottom: 30px;
    }
  }
  .news-content_promo-tag {
    margin-bottom: 16px;
    display: inline-block;
  }
  .news-content_dates {
    margin-bottom: 16px;
  }
  .news-content_text {
    &.skeleton {
      width: 100%;
      height: 400px;
    }
    @media (--min-tablet) {
      margin-bottom: 60px;
    }
  }
  .news-content_title {
    &.skeleton {
      height: 29px;
      width: 260px;
      @media (--min-tablet) {
        height: 37px;
        width: 330px;
      }
      @media (--min-desktop-lg) {
        height: 47px;
        width: 420px;
      }
    }
  }
</style>
