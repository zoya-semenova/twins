<template>
  <div class="filters-chess">
    <div
      v-if="turns"
      class="chess_tabs"
    >
      <tabs
        v-if="turnsFiltered && turnsFiltered.length > 1"
        v-model="currentTurn"
        :list="turnsFiltered"
        track-by="_id"
        :select-first="false"
        @input="setCurrentTurn"
      >
        <template #single-tab="{ tab }">
          <p>
            {{ tab.title }}
          </p>
        </template>
      </tabs>
      <div
        v-else-if="currentTurn"
        class="chess_tabs-single h4"
      >
        {{ currentTurn.title }} секция
      </div>
    </div>
    <div class="chess_filters">
      <filters
        v-if="filteredFields"
        :fields="filteredFields"
        :components-map="componentsMap"
        immediate
        :show-params="false"
        @show-result="setFilters"
      >
        <template slot="actions">
          <div />
        </template>
      </filters>
      <v-field
        v-else
        class="chess_filters_room"
        skeleton
      />
    </div>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { PREMISE_TYPE_MAP, TURNS } from '@/store/getters'
import { CURRENT_TURN } from '@/store/Chess/getters'
import { SET_CURRENT_TURN } from '@/store/Chess/mutations'
import Filters from '@/components/Catalog/Filters/Filters'
import componentsMap from '@/components/Catalog/Filters/componentsMap'
import CatalogService from '@/services/Catalog/Catalog.service'

export default {
  components: {
    Filters
  },
  data () {
    return {
      componentsMap,
      fields: null
    }
  },
  computed: {
    ...mapGetters({
      turns: TURNS,
      premiseTypes: PREMISE_TYPE_MAP
    }),
    ...mapGetters('Chess', {
      turnFromStorage: CURRENT_TURN
    }),
    turnsFiltered () {
      return this.turns.filter(turn => {
        return turn.premise.some(premise => premise._type === this.premiseTypes.flat._id)
      })
    },
    currentTurn: {
      get () {
        return this.turnFromStorage
      },
      set (tab) {
        this.setCurrentTurnStore(tab)
      }
    },
    filteredFields () {
      return this.fields && this.fields.filter(field => field._name === 'room')
    }
  },
  methods: {
    ...mapMutations('Chess', {
      setCurrentTurnStore: SET_CURRENT_TURN
    }),
    clientCreated () {
      const { turnId } = this.$route.query
      const turn = this.turns.find(turn => turn._id === turnId) || this.turns[0]
      this.setCurrentTurn(turn)
    },
    setCurrentTurn (turn) {
      this.setCurrentTurnStore(turn)
      this.$router.replace({ query: { turnId: turn._id } })
      this.getFields({ turnId: [turn._id] })
      this.$emit('turn-change', { turnId: [turn._id] })
    },
    setFilters (params) {
      this.$emit('filters-change', { ...params })
    },
    async getFields (params) {
      const { field } = await CatalogService.getFields(params)
      this.fields = field
    }
  }
}
</script>

<style lang="postcss">
  .filters-chess {
    margin-bottom: 24px;
  }
  .chess_filters {
    & .v-checkbox_item {
      flex-grow: unset;
      padding: 10px;
      color: var(--c-main-blue);
      background: var(--c-white);
      min-width: 46px;
      line-height: 26px;
      &.__active,
      &:hover {
        background: var(--c-main-orange);
        color: var(--c-main-blue);
      }
    }
  }
  .chess_filters_room {
    width: 220px;
  }
</style>
