<template>
  <div v-if="socialList.length" class="v-social">
    <a
      v-for="social in socialList"
      :key="social.id"
      :href="social.link"
      target="_blank"
      class="v-social_item"
      :class="{ __light: light }"
      :title="social.title"
    >
      <img
        loading="lazy"
        :src="social[iconProp]"
        :alt="social.title"
        class="v-social_item_icon"
      >
    </a>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { SOCIAL } from '@/store/getters'
export default {
  props: {
    light: {
      type: Boolean
    }
  },
  computed: {
    ...mapGetters({
      socialList: SOCIAL
    }),
    iconProp () {
      return this.light ? 'iconDark' : 'iconLight'
    }
  }
}
</script>

<style lang="postcss">
  .v-social {
    display: flex;
    gap: 10px;
  }
  .v-social_item {
    width: 32px;
    height: 32px;
    background: var(--c-blue-95);
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    transition: background .3s ease-in-out;
    &:hover {
      background: var(--c-blue-60);
    }
    &.__light {
      background: var(--c-white);
      &:hover {
        background: var(--c-blue-20);
      }
    }
  }
  .v-social_item_icon {
    width: 16px;
    height: 16px;
    display: block;
  }
</style>
