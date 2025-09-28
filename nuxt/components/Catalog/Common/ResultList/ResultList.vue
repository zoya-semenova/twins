<template>
  <div class="result-list" :class="{ __flex: listType !== 'flat' }">
    <content-grid :content-type="listType">
      <component
        :is="tag"
        v-for="premise in list"
        :key="premise._id"
        :premise="premise"
        show-floor
      />
      <template v-if="loading">
        <component
          :is="tag"
          v-for="index in limit"
          :key="`skeleton-${index}`"
        />
      </template>
    </content-grid>
    <form-side v-if="listType !== 'flat'" class="result-list-form">
      <template #desc>
        <div class="user-text" v-html="formDesc" />
      </template>
    </form-side>
  </div>
</template>

<script>
import PremiseCard from '@/components/Catalog/Common/PremiseCard/PremiseCard'
import PremiseCardInline from '@/components/Catalog/Common/PremiseCard/PremiseCardInline'
import ContentGrid from '@/components/ContentGrid/ContentGrid'
import FormSide from '@/components/Form/FormSide'
import { screenSize } from '@/mixins'
export default {
  components: {
    PremiseCard,
    PremiseCardInline,
    ContentGrid,
    FormSide
  },
  mixins: [screenSize],
  props: {
    list: {
      type: Array
    },
    limit: {
      type: Number
    },
    loading: {
      type: Boolean
    },
    listType: {
      type: String,
      default: 'flat'
    },
    formDesc: {
      type: String
    }
  },
  computed: {
    isDesktop () {
      return this.$vssWidth > 900
    },
    tag () {
      return this.isDesktop && (this.listType === 'parking' || this.listType === 'storerooms')
        ? 'premise-card-inline'
        : 'premise-card'
    }
  }
}
</script>

<style lang="postcss">
.result-list {
  position: relative;
  &.__flex {
    display: flex;
    flex-direction: column;
    gap: 80px;
    @media (--min-desktop) {
      flex-direction: row;
      gap: 14px;
    }
    @media (--min-desktop-lg) {
      gap: 40px;
    }
  }
}
.result-list-form {
  position: sticky;
  top: 100px;
  align-self: flex-start;
}
</style>
