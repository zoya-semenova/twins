<template>
  <div class="seo-hero">
    <div class="seo-hero_bg">
      <img loading="lazy" :src="data.image">
    </div>
    <div class="seo-hero_info">
      <wrapper>
        <div class="seo-hero_info-wrap">
          <h1 v-html="data.title" />
          <p v-html="data.text" />
          <slot />
        </div>
      </wrapper>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    data: {
      type: Object
    }
  }
}
</script>

<style lang="postcss">
  .seo-hero {
    position: relative;
    margin-bottom: 8rem;
    @media (--min-tablet) {
      margin-bottom: 4rem;
    }
    @media (--min-desktop) {
      margin-bottom: 10rem;
    }
  }
  .seo-hero_bg {
    margin-bottom: 2.8rem;
    & img {
      width: 100%;
      aspect-ratio: 1920 / 800;
      object-fit: cover;
    }
    @media (--min-tablet) {
      margin: 0;
    }
  }
  .seo-hero_info {
    @media (--min-tablet) {
      position: absolute;
      width: 100%;
      top: 4rem;
    }
    @media (--min-desktop) {
      top: 8rem;
    }
  }
  .seo-hero_info-wrap {
    color: inherit;
    @media (--min-tablet) {
      color: var(--c-main-blue);
      position: relative;
      padding: 2.8rem;
      max-width: 435px;
      background: var(--c-white);
      &:before {
        pointer-events: none;
        content: '';
        position: absolute;
        top: .8rem;
        left: .8rem;
        bottom: .8rem;
        right: .8rem;
        border: 1px solid var(--c-main-blue);
        opacity: .4;
      }
    }
    @media (--min-desktop-lg) {
      padding: 4rem;
      max-width: 568px;
      &:before {
        top: 1.2rem;
        left: 1.2rem;
        bottom: 1.2rem;
        right: 1.2rem;
      }
    }
  }
</style>
