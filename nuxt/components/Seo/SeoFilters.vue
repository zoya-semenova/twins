<template>
  <div class="seo-filters">
    <slot name="text">
      <div v-if="seoText && seoText.length" class="seo-filters_text">
        <div
          v-for="item in seoText"
          :key="item.id"
          class="seo-filters_text_item"
        >
          <div class="seo-filters_text_item_side">
            <h2> {{ item.title }} </h2>
            <div class="user-text" v-html="item.text" />
          </div>
          <img
            class="seo-filters_text_item_image"
            :src="item.img"
          >
        </div>
      </div>
    </slot>
    <div v-if="advantages && advantages.length" class="seo-filters_advantages">
      <h2>Преимущества ЖК «Твинс»</h2>
      <factoids :list="advantages" />
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import Factoids from '@/components/Factoids/Factoids'
import { SEO_TEXT } from '@/store/Seo/getters'
import { ADVANTAGES } from '@/store/Advantages/getters'

export default {
  components: {
    Factoids
  },
  computed: {
    ...mapGetters('Seo', {
      seoText: SEO_TEXT
    }),
    ...mapGetters('Advantages', {
      advantages: ADVANTAGES
    })
  }
}
</script>

<style lang="postcss">
.seo-filters {
  padding: 100px 0 200px;
  display: flex;
  flex-direction: column;
  gap: 100px;
  @media (--min-tablet) {
    gap: 200px;
  }
}
.seo-filters_text {
  display: flex;
  flex-direction: column;
  gap: 100px;
  @media (--min-tablet) {
    gap: 200px;
  }
}
.seo-filters_text_item {
  display: flex;
  flex-direction: column;
  gap: 40px;
  @media (--min-tablet) {
    flex-direction: row;
    &:nth-child(even) {
      flex-direction: row-reverse;
    }
  }
}
.seo-filters_text_item_side {
  width: 100%;
  @media (--min-tablet) {
    width: calc(35% - 20px);
  }
}
.seo-filters_text_item_image {
  width: 100%;
  @media (--min-tablet) {
    width: calc(65% - 20px);
  }
}
</style>
