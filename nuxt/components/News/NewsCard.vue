<template>
  <component
    :is="massMedia ? 'a' : 'nuxt-link'"
    v-if="item"
    :to="item.link"
    :href="item.link"
    :target="massMedia ? '_blank' : '_self'"
    class="news-card framed"
    :class="{ __promo: item.promo }"
  >
    <img
      loading="lazy"
      :src="item.preview"
      :alt="item.title"
      class="news-card_preview"
    >
    <promo-tag v-if="item.promo" class="news-card_promo-tag" />
    <div
      v-if="massMedia"
      class="news-card_source h4"
      v-html="item.source"
    />
    <arrow-icon
      v-if="massMedia"
      class="news-card_arrow-icon"
      width="32"
      height="32"
    />
    <div class="news-card_content">
      <h3 class="news-card_title" v-html="item.title" />
      <news-dates :item="item" />
    </div>
  </component>
  <div v-else class="news-card">
    <div class="news-card_preview skeleton" />
    <div class="news-card_content">
      <div class="news-card_title skeleton __contrast" />
      <news-dates />
    </div>
  </div>
</template>

<script>
import PromoTag from './PromoTag'
import NewsDates from './NewsDates'
import ArrowIcon from '@/assets/svg/arrow.svg?inline'
export default {
  components: {
    PromoTag,
    NewsDates,
    ArrowIcon
  },
  props: {
    item: {
      type: Object
    },
    massMedia: Boolean
  }
}
</script>

<style lang="postcss">
  .news-card {
    background: var(--c-white);
    color: var(--c-main-blue);
    text-decoration: none;
    display: flex;
    flex-direction: column;
    transition: box-shadow .3s ease-in-out;
    &.__promo {
      background: var(--c-main-orange);
    }
    &:before {
      opacity: 0;
      left: 0;
      top: 0;
      bottom: 0;
      right: 0;
      transition: all .3s ease-in-out;
    }
    &:hover {
      box-shadow: 0px 4px 10px rgba(18, 49, 64, 0.12);
      &:before {
        opacity: .2;
        left: 8px;
        top: 8px;
        right: 8px;
        bottom: 8px;
      }
    }
  }
  .news-card_preview {
    aspect-ratio: 325 / 200;
    object-fit: cover;
    display: block;
  }
  .news-card_content {
    padding: 24px;
    display: flex;
    flex-grow: 1;
    flex-direction: column;
    gap: 60px;
  }
  .news-card_promo-tag {
    position: absolute;
    top: 24px;
    left: 24px;
    pointer-events: none;
  }
  .news-card_title {
    margin-bottom: auto;
    &.skeleton {
      width: 200px;
      height: 27px;
    }
  }
  .news-card_source {
    position: absolute;
    top: 2.4rem;
    left: 2.4rem;
    padding: .8rem 1.6rem;
    background: var(--c-bg-blue);
  }
  .news-card_arrow-icon {
    position: absolute;
    top: 2.4rem;
    right: 2.4rem;
    color: var(--c-white);
  }
</style>
