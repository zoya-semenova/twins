<template>
  <nuxt-link to="/news/" class="link __with-icon small-text news-back-link">
    <news-arrow-icon width="20" height="20" />
    Ко всем новостям и акциям1
  </nuxt-link>
</template>

<script>
import NewsArrowIcon from '@/assets/svg/news-arrow.svg?inline'
export default {
  components: {
    NewsArrowIcon
  }
}
</script>

<style lang="postcss">
  .news-back-link {
    font-weight: var(--w-medium);
    &.__top {
      margin-bottom: 24px;
    }
    &.__bottom {
      @media (--max-tablet) {
        display: none;
      }
    }
  }
</style>
