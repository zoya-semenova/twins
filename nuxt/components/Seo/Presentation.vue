<template>
  <div v-if="links.complexPresentation" class="presentation">
    <img class="presentation_img" src="@/assets/images/presentation.webp">
    <div class="presentation_content">
      <h3>
        Презентация жилого комплекса «Твинс»
      </h3>
      <v-button
        :href="links.complexPresentation"
        target="_blank"
        transparent
        hover="orange"
      >
        <download-icon width="24" height="24" />
        Скачать презентацию
      </v-button>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import DownloadIcon from '@/assets/svg/download.svg?inline'
import { LINKS } from '@/store/getters'
export default {
  components: {
    DownloadIcon
  },
  computed: {
    ...mapGetters({
      links: LINKS
    })
  }
}
</script>

<style lang="postcss">
.presentation {
  position: relative;
  background: var(--c-main-blue);
  color: var(--c-white);
  padding: 0 30px 40px;
  outline: 1px solid var(--c-blue-60);
  outline-offset: -8px;
  z-index: var(--z-content-1);
  @media (min-width: 700px) {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    max-height: 180px;
  }
  @media (--min-desktop) {
    padding: 0 110px;
    gap: 100px;
    justify-content: flex-start;
  }
  @media (--min-desktop-lg) {
    padding: 0 210px;
    gap: 200px;
  }
}
.presentation_content {
  max-width: 255px;
}
.presentation_img {
  position: relative;
  margin-top: -29px;
  z-index: var(--z-content-2);
  @media (--min-phone) {
    margin-top: 0;
  }
}
</style>
