<template>
  <div
    v-if="imagesData"
    class="v-images-grid"
    :class="{
      __index: atIndexPage,
      __infra: atInfraPage,
      __tech: atTechPage
    }"
  >
    <div class="v-images-grid_wrapper wrapper">
      <div class="v-images-grid_text">
        <h2>
          {{ imagesData.title }}
        </h2>
        <div v-html="imagesData.text" />
      </div>
      <template
        v-for="(imageItem, index) in imagesData.images"
      >
        <div
          v-if="atIndexPage && index === 3"
          :key="imageItem.id"
          class="v-images-grid_link"
        >
          <v-button
            v-if="$vssWidth < 900"
            to="/infrastructure/"
            full
            orange
          >
            <p class="__bold">
              Все о районе и инфраструктуре
            </p>
          </v-button>
          <nuxt-link
            v-else
            class="v-images-grid_link_card"
            to="/infrastructure/"
          >
            <div class="v-images-grid_link_card_decor __top" />
            <div class="v-images-grid_link_card_decor __bottom" />
            <img
              loading="lazy"
              class="v-images-grid_link_card_image"
              src="@/assets/images/houses.png"
            >
            <div class="v-images-grid_link_card_title">
              <h3 class="v-images-grid_link_card_title_item">
                Все о районе <br>и инфраструктуре
              </h3>
              <arrow-icon
                class="v-images-grid_link_card_title_icon"
                width="32"
                height="32"
              />
            </div>
          </nuxt-link>
        </div>
        <div
          v-else
          :key="imageItem.id"
          class="v-images-grid_image"
          :class="`__${index}`"
        >
          <img
            loading="lazy"
            class="v-images-grid_image_item"
            :src="imageItem.image"
          >
          <h4
            class="v-images-grid_image_title __inline"
            v-html="imageItem.title"
          />
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import { screenSize } from '@/mixins'
import ArrowIcon from '@/assets/svg/arrow.svg?inline'

export default {
  components: {
    ArrowIcon
  },
  mixins: [screenSize],
  props: {
    imagesData: {
      type: Object,
      required: true
    },
    atIndexPage: {
      type: Boolean,
      default: false
    },
    atInfraPage: {
      type: Boolean,
      default: false
    },
    atTechPage: {
      type: Boolean,
      default: false
    }
  }
}
</script>

<style lang="postcss">
.v-images-grid {
  &.__index {
    margin: 40px 0 80px;
    @media (--min-tablet) {
      margin: 80px 0 200px;
    }
    @media (--min-desktop-lg) {
      margin: 100px 0 200px;
    }
  }
  &.__infra {
    margin: 80px 0;
    @media (--min-tablet) {
      margin: 200px 0;
    }
  }
  &.__tech {
    margin: 80px 0;
    @media (--min-tablet) {
      margin: 100px 0 200px;
    }
  }
}
.v-images-grid_wrapper {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  grid-template-rows: auto-fit;
  gap: 10px;
  @media (--min-tablet) {
    gap: 20px;
  }
  @media (--min-desktop) {
    grid-template-columns: repeat(3, 1fr);
    gap: 40px;
  }
}
.v-images-grid_text {
  grid-column-end: span 2;
  margin-bottom: 14px;
  @media (--min-phone) {
    margin-bottom: 30px;
  }
  @media (--min-desktop) {
    margin-bottom: 0;
    grid-column-end: auto;
  }
}
.v-images-grid_image {
  overflow: hidden;
  position: relative;
  padding: 8px;
  &:after {
    content: '';
    display: block;
    padding-bottom: 150%;
    @media (--min-phone) {
      padding-bottom: 120%;
    }
    @media (--min-desktop) {
      padding-bottom: 65%;
    }
  }
  @media (--min-phone) {
    padding: 24px;
  }
  @media (--min-desktop) {
    min-height: 463px;
  }
  @media (--min-desktop-lg) {
    min-height: 600px;
  }
  &:nth-child(n + 4) {
    grid-column-end: span 2;
    aspect-ratio: 320 / 208;
    @media (--min-tablet) {
      grid-column-end: auto;
      aspect-ratio: initial;
    }
  }
  &:nth-child(3n + 4):nth-child(-n + 8),
  &:nth-child(3n + 8):nth-child(-n + 12),
  &:nth-child(3n + 12):nth-child(-n + 16) {
    @media (--min-desktop) {
      grid-column-end: span 2;
    }
  }
}
.v-images-grid_image_item {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
}
.v-images-grid_link {
  grid-column-end: span 2;
  @media (--min-tablet) {
    grid-column-end: auto;
  }
}
.v-images-grid_link_card {
  display: flex;
  height: 100%;
  position: relative;
  padding: 28px;
  @media (--min-desktop) {
    width: 100%;
    height: 100%;
  }
  @media (--min-desktop-lg) {
    padding: 32px;
  }
  &:hover {
    & .v-images-grid_link_card_title_item {
      text-decoration-color: var(--c-white);
    }
  }
}
.v-images-grid_link_card_decor {
  position: absolute;
  left: 0;
  right: 0;
  &.__top {
    top: 0;
    height: 70%;
    background: var(--c-main-blue);
    &:after {
      content: '';
      position: absolute;
      top: 8px;
      left: 8px;
      right: 8px;
      bottom: 0;
      border-top: 1px solid var(--c-white);
      border-left: 1px solid var(--c-white);
      border-right: 1px solid var(--c-white);
    }
  }
  &.__bottom {
    bottom: 0;
    height: 30%;
    background: var(--c-main-orange);
    &:after {
      content: '';
      position: absolute;
      top: 0;
      left: 8px;
      right: 8px;
      bottom: 8px;
      border-bottom: 1px solid var(--c-main-blue);
      border-left: 1px solid var(--c-main-blue);
      border-right: 1px solid var(--c-main-blue);
    }
  }
}
.v-images-grid_link_card_title {
  color: var(--c-white);
  z-index: var(--z-content-2);
  display: flex;
  justify-content: space-between;
  gap: 5px;
  width: 100%;
}
.v-images-grid_link_card_title_item {
  text-decoration: underline;
  transition: all .3s ease-in-out;
  text-decoration-color: var(--c-main-blue);
}
.v-images-grid_link_card_title_icon {
  min-height: 32px;
  min-width: 32px;
}
.v-images-grid_link_card_image {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 65%;
  @media (--min-desktop) {
    width: 80%;
  }
}
</style>
