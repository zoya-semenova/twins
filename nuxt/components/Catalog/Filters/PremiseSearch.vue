<template>
  <filters
    v-if="fields && renderFilters"
    :fields="fields"
    :count="count"
    :show-params="showParams"
    :components-map="componentsMap"
    class="premise-search"
    :class="{ __vertical: vertical }"
    :params-to-include="includeQuery"
    @show-result="showResult"
    @request-count="requestFields"
    @reset-filters="resetFilters"
  >
    <template #actions>
      <span class="premise-search_placeholder" />
    </template>
    <template #actions-after="{ showResult, resetFilters, edited }">
      <div class="premise-search_actions">
        <v-button
          v-bind="buttonProps"
          @click="showResult"
        >
          <slot name="button-icon" />
          {{ showButtonSign }}
          <slot name="button-icon-after" />
        </v-button>
        <v-button
          :disabled="!edited"
          v-bind="buttonClearProps"
          @click="resetFilters"
        >
          <close-icon
            widht="24"
            height="24"
          />
          Сбросить фильтры
        </v-button>
      </div>
    </template>
  </filters>
  <div
    v-else
    class="premise-search"
    :class="{ __vertical: vertical }"
  >
    <div class="v-filters_fields">
      <v-field
        v-for="index in 3"
        :key="index"
        skeleton
      />
    </div>
    <div class="premise-search_actions">
      <div class="v-button skeleton __accent" />
      <div class="v-button skeleton" />
    </div>
  </div>
</template>

<script>
import { declension } from '@phoenix-cg/utils'
import { mapGetters } from 'vuex'
import { parse } from 'qs'
import Filters from './Filters'
import componentsMap from './componentsMap'
import CloseIcon from '@/assets/svg/close.svg?inline'
import { PREMISE_STATUS_MAP, PREMISE_TYPE_MAP } from '@/store/getters'
import CatalogService from '@/services/Catalog/Catalog.service'

export default {
  components: {
    Filters,
    CloseIcon
  },
  props: {
    showParams: {
      type: Boolean
    },
    vertical: {
      type: Boolean
    },
    includeQuery: {
      type: Object,
      default: () => ({})
    },
    renderFilters: {
      type: Boolean,
      default: true
    },
    buttonProps: {
      type: Object,
      default: () => ({ orange: true, hover: 'white' })
    },
    buttonClearProps: {
      type: Object,
      default: () => ({ transparent: true, hover: 'orange' })
    },
    redirectOnAction: {
      type: Boolean,
      default: true
    }
  },
  data () {
    return {
      componentsMap,
      inited: false,
      fields: null,
      count: 0,
      fieldKeys: ['room', 'area', 'price', 'featureId']
    }
  },
  computed: {
    ...mapGetters({
      premiseType: PREMISE_TYPE_MAP,
      premiseStatus: PREMISE_STATUS_MAP
    }),

    alwaysSendFields () {
      return {
        viewId: [this.premiseType?.flat?._id],
        statusId: [this.premiseStatus?.free?._id]
      }
    },
    showButtonSign () {
      const flatWords = ['квартира', 'квартир', 'квартиры']
      const foundWords = ['Найдена', 'Найдено', 'Найдено']

      const flats = declension(this.count, flatWords)
      const found = declension(this.count, foundWords)

      return `${found} ${this.count} ${flats}`
    }
  },
  methods: {
    __unbindEvents () {
      this.inited = false
    },
    clientMounted () {
      let query = this.showParams ? window.location.search.substring(1) : ''
      this.fieldKeys.forEach(fieldName => {
        if (query.includes(`${fieldName}=`)) {
          query = query.replace(`${fieldName}=`, `${fieldName}[]=`)
        }
      })
      const params = parse(query)
      !this.fields && this.requestFields(params)
    },
    showResult (params) {
      this.$emit('show-result', { ...params, ...this.alwaysSendFields })
      if (this.redirectOnAction && this.inited) {
        this.$router.push({ path: '/filters/', query: params })
      }
      this.inited = true
    },
    resetFilters () {
      this.requestFields()
      this.showParams && this.showResult(this.alwaysSendFields)
    },
    async requestFields (params = {}) {
      const { field, count, seo } = await CatalogService.getFields({ ...params, ...this.alwaysSendFields })
      this.fields = field
      this.count = count
      this.$emit('fields-change', { field, count, seo })
    }
  }
}
</script>

<style lang="postcss">
  .premise-search {
    & .v-filters_fields {
      display: grid;
      gap: 24px;
      grid-template-columns: 1fr;
      margin-bottom: 24px;
    }
    &:not(.__vertical) {
      & .v-filters_fields {
        @media (--min-tablet) {
          grid-template-columns: 1fr 1fr;
        }
        @media (--min-desktop) {
          grid-template-columns: 1fr 1fr 1fr 1fr;
        }
      }
      & .premise-search_actions {
        @media (--min-tablet) {
          grid-template-columns: 1fr 1fr;
        }
        @media (--min-desktop) {
          display: flex;
          gap: 16px;
          & .v-button {
            justify-content: flex-start;
          }
        }
      }
    }
  }
  .premise-search_actions {
    display: grid;
    grid-template-columns: 1fr;
    gap: 24px;
    & .v-button {
      justify-content: center;
      &.skeleton {
        min-width: 176px;
      }
    }
  }
  .premise-search_placeholder {
    display: none;
  }
</style>
