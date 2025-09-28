<template>
  <div
    v-if="about"
    class="hero-developer"
  >
    <div class="hero-developer_wrapper wrapper">
      <img
        loading="lazy"
        class="hero-developer_image"
        :src="about.image"
      >
      <h2 class="hero-developer_title">
        {{ about.title }}
      </h2>
      <div
        class="hero-developer_text"
        v-html="about.text"
      />
      <v-button
        class="hero-developer_button"
        to="/filters/"
        orange
      >
        Подобрать квартиру на Эльмаше от застройщика
      </v-button>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { ABOUT } from '@/store/Index/getters'

export default {
  computed: {
    ...mapGetters('Index', {
      about: ABOUT
    })
  }
}
</script>

<style lang="postcss">
.hero-developer {
  margin: 80px 0;
  @media (--min-desktop) {
    margin: 200px 0;
  }
}
.hero-developer_wrapper {
  display: grid;
  grid-template-columns: calc(30% - 12px) calc(70% - 12px);
  grid-template-rows: repeat(3, max-content);
  grid-column-gap: 24px;
  grid-row-gap: 24px;
  @media (--min-phone) {
    grid-template-columns: calc(30% - 45px) calc(70% - 45px);
    grid-column-gap: 90px;
  }
  @media (--min-tablet) {
    grid-template-columns: calc(30% - 60px) calc(70% - 75px);
    grid-column-gap: 135px;
    grid-row-gap: 32px;
  }
  @media (--min-desktop-lg) {
    grid-template-columns: calc(30% - 35px) calc(70% - 125px);
    grid-column-gap: 160px;
    grid-row-gap: 40px;
  }
}
.hero-developer_image {
  width: 100%;
  @media (--min-phone) {
    grid-area: 1 / 1 / 3 / 2;
  }
}
.hero-developer_title {
  margin: 0;
  @media (--min-phone) {
    grid-area: 1 / 2 / 2 / 3;
  }
}
.hero-developer_text {
  grid-area: 2 / 1 / 3 / 3;
  @media (--min-phone) {
    grid-area: 2 / 2 / 3 / 3;
  }
}
.hero-developer_button {
  width: max-content;
  max-width: 100%;
  text-align: center;
  grid-area: 3 / 1 / 4 / 3;
  @media (--min-phone) {
    grid-area: 3 / 2 / 4 / 3;
  }
}
</style>
