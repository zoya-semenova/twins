<template>
  <div class="filters-short">
    <wrapper>
      <h2>Подобрать квартиру в новостройке</h2>
      <div class="filters-short_inner">
        <div class="filters-short_bg">
          <div class="filters-short_bg-top" />
          <div class="filters-short_bg-bot" />
        </div>
        <div class="filters-short_filters-wrap">
          <premise-search
            :button-props="buttonSearchColor"
            :button-clear-props="buttonClearColor"
            redirect-on-action
            vertical
          >
            <template #button-icon-after>
              <arrow-icon
                class="filters-short-arrow-icon"
                width="24"
                height="24"
              />
            </template>
          </premise-search>
        </div>
      </div>
    </wrapper>
    <div class="filters-short-decor-wrap">
      <div class="filters-short-decor">
        <img src="@/assets/images/filters-decor.webp">
      </div>
    </div>
  </div>
</template>

<script>
import PremiseSearch from './PremiseSearch'
import ArrowIcon from '@/assets/svg/arrow.svg?inline'
import { screenSize } from '@/mixins'
export default {
  components: {
    PremiseSearch,
    ArrowIcon
  },
  mixins: [screenSize],
  computed: {
    isMobile () {
      return this.$vssWidth < 640
    },
    buttonSearchColor () {
      return this.isMobile
        ? { orange: true, hover: 'white' }
        : { orange: false, blue: true, hover: 'white' }
    },
    buttonClearColor () {
      return this.isMobile
        ? { transparent: true, hover: 'orange' }
        : { transparent: true, hover: 'white' }
    }
  }
}
</script>

<style lang="postcss">
.filters-short {
  position: relative;
  z-index: var(--z-content-1);
  margin-bottom: 40px;
  & .wrapper {
    z-index: var(--z-content-2);
  }
  & .premise-search .v-filters_fields {
    margin-bottom: 40px;
  }
  @media (--min-phone) {
    margin-bottom: 80px;
    & .premise-search_actions .v-button {
      &:first-child:hover svg {
        color: var(--c-main-blue);
      }
      &:last-child {
        color: var(--c-main-blue);
      }
    }
  }
  @media (--min-tablet) {
    margin-bottom: 200px;
  }
}
.filters-short-arrow-icon {
  color: var(--c-white);
}
.filters-short_filters-wrap {
  position: relative;
  z-index: var(--z-content-1);
  @media (--min-phone) {
    max-width: 325px;
  }
}
.filters-short_inner {
  position: relative;
  @media (--min-phone) {
    padding: 40px 73px;
  }
}
.filters-short_bg {
  display: none;
  @media (--min-phone) {
    position: absolute;
    display: block;
    width: 100%;
    height: 100%;
    top: 0;
    left: 0;
    z-index: var(--z-content-1);
  }
}
.filters-short_bg-top {
  background: var(--c-dark-blue);
  width: 100%;
  height: 402px;
  position: absolute;
  top: 0;
  left: 0;
  &:before {
    content: '';
    position: absolute;
    width: calc(100% - 24px);
    height: calc(100% - 12px);
    margin: 12px;
    border: 1px solid var(--c-main-orange);
    border-bottom: none;
  }
}
.filters-short_bg-bot {
  background: var(--c-main-orange);
  width: 100%;
  height: 172px;
  position: absolute;
  bottom: 0;
  left: 0;
  &:before {
    content: '';
    position: absolute;
    width: calc(100% - 24px);
    height: calc(100% - 12px);
    margin: 12px;
    margin-top: 0;
    border: 1px solid var(--c-dark-blue);
    border-top: none;
  }
}
.filters-short-decor-wrap {
  position: absolute;
  width: 100%;
  height: calc(100% + 200px);
  top: 0;
  left: 0;
  margin-top: -200px;
  overflow: hidden;
  z-index: var(--z-content-1);
  pointer-events: none;
  @media (--min-tablet) {
    width: calc(100% - 4rem);
    left: 50%;
    transform: translateX(-50%);
  }
  @media (--min-desktop) {
    width: 1100px;
  }
  @media (--min-desktop-lg) {
    width: 1420px;
  }
}
.filters-short-decor {
  pointer-events: none;
  display: none;
  @media (--min-phone) {
    display: block;
    position: absolute;
    bottom: -5px;
    right: -295px;
  }
  @media (min-width: 720px) {
    right: -195px;
  }
  @media (min-width: 820px) {
    right: -105px;
  }
  @media (--min-tablet) {
    right: -50px;
  }
  @media (min-width: 1000px) {
    right: 55px;
  }
  @media (--min-desktop-lg) {
    right: 100px;
  }
}
</style>
