<template>
  <div
    v-if="blockData"
    class="v-text-with-image"
  >
    <wrapper class="v-text-with-image_wrapper">
      <div class="v-text-with-image_content">
        <h2
          v-if="blockData.title"
        >
          {{ blockData.title }}
        </h2>
        <div
          class="v-text-with-image_content_text user-text"
          v-html="blockData.text"
        />
        <v-button
          v-if="blockData.file && blockData.fileTitle"
          class="v-text-with-image_content_button"
          :href="blockData.file"
          target="_blank"
          white
        >
          <download-arrow-icon
            width="24"
            height="24"
          />
          <p class="__bold">
            {{ blockData.fileTitle }}
          </p>
        </v-button>
      </div>
      <component
        :is="!withLink
          ? 'div'
          : blockData.link
            ? 'a'
            : 'nuxt-link'"
        to="/finishing/"
        :href="blockData.link"
        class="v-text-with-image_image"
        :class="{
          __link: withLink
        }"
        :target="{__blank: blockData.link}"
      >
        <img
          loading="lazy"
          class="v-text-with-image_image_item"
          :src="image"
        >
        <div
          v-if="withLink && imageTitle"
          class="v-text-with-image_image_text"
        >
          <h3>
            {{ imageTitle }}
          </h3>
          <arrow-icon
            class="v-text-with-image_image_text_icon"
            width="32"
            height="32"
          />
        </div>
      </component>
    </wrapper>
  </div>
</template>

<script>
import ArrowIcon from '@/assets/svg/arrow.svg?inline'
import DownloadArrowIcon from '@/assets/svg/download_arrow.svg?inline'

export default {
  components: {
    ArrowIcon,
    DownloadArrowIcon
  },
  props: {
    blockData: {
      type: Object,
      required: true
    },
    withLink: {
      type: Boolean,
      default: false
    },
    imageTitle: {
      type: String,
      default: ''
    }
  },
  computed: {
    image () {
      return this.blockData?.images
        ? this.blockData.images[0].image
        : this.blockData.image
    }
  }
}
</script>

<style lang="postcss">
  .v-text-with-image {
    margin: 80px 0 40px;
  }
  .v-text-with-image_wrapper {
    display: flex;
    flex-direction: column;
    gap: 24px;
    @media (--min-phone) {
      flex-direction: row;
      gap: 40px;
    }
  }
  .v-text-with-image_content {
    width: 100%;
    @media (--min-phone) {
      width: 50%;
    }
    @media (--min-tablet) {
      width: 35%;
    }
  }
  .v-text-with-image_image {
    position: relative;
    width: 100%;
    height: 100%;
    padding: 28px;
    text-decoration-color: transparent;
    transition: all .3s ease-in-out;
    @media (--min-phone) {
      width: 50%;
    }
    @media (--min-tablet) {
      width: 65%;
    }
    @media (--min-desktop-lg) {
      padding: 32px;
    }
    &:after {
      content: '';
      display: block;
      padding-bottom: 40%;
      @media (--min-phone) {
        padding-bottom: 100%;
      }
      @media (--min-tablet) {
        padding-bottom: 65%;
      }
    }
    &.__link {
      & .v-text-with-image_image_item {
        outline: 1px solid var(--c-white);
        outline-offset: -8px;
      }
    }
    &:hover {
      text-decoration-color: var(--c-white);
    }
  }
  .v-text-with-image_image_item {
    position: absolute;
    top: 0;
    left: 0;
    bottom: 0;
    right: 0;
    height: 100%;
    width: 100%;
    object-fit: cover;
  }
  .v-text-with-image_image_text {
    position: relative;
    color: var(--c-white);
    display: flex;
    justify-content: space-between;
    gap: 5px;
  }
  .v-text-with-image_image_text_icon {
    min-width: 32px;
    max-height: 32px;
  }
  .v-text-with-image_content_button {
    margin-top: 24px;
    @media (--min-tablet) {
      margin-top: 40px;
    }
  }
</style>
