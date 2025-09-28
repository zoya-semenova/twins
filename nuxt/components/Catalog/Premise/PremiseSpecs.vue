<template>
  <div v-if="premise" class="premise-specs">
    <v-field
      v-for="spec in specs"
      :key="spec._id"
      :title="spec.title"
    >
      <p class="premise-info_specs_value" v-html="spec.value" />
    </v-field>
    <v-field v-if="premiseFloorList" title="Этаж:">
      <v-select
        v-if="premiseFloorList.length && !isCommerce"
        class="__small __light"
        :options="premiseFloorList"
        :value="premise"
        @input="goToPremise"
      >
        <template #option="{ option }">
          {{ option.floor.title }} этаж
        </template>
        <template #singleLabel="{ option }">
          <div class="premise-specs_floor">
            <span>
              {{ option.floor.title }}
            </span>
            из {{ maxFloor }}
          </div>
        </template>
      </v-select>
      <p v-else class="premise-info_specs_value premise-specs_floor">
        <span>
          {{ premise.floor.title }}
        </span>
        из {{ maxFloor }}
      </p>
    </v-field>
  </div>
  <div v-else class="premise-specs">
    <v-field
      v-for="index in 6"
      :key="`skel-${index}`"
      light
      small
      skeleton
    />
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { SECTIONS, PREMISE_TYPE_MAP } from '@/store/getters'
import { toArea, toNumber } from '@/filters'
export default {
  props: {
    premiseFloorList: {
      type: Array,
      default: () => []
    },
    premise: {
      type: Object
    }
  },
  computed: {
    ...mapGetters({
      sections: SECTIONS,
      premiseTypes: PREMISE_TYPE_MAP
    }),
    section () {
      return this.sections?.find(section => section._id === this.premise.section._id)
    },
    maxFloor () {
      const floorNums = this.section?.floor.map(floor => Number(floor.title))
      return Math.max(...floorNums)
    },
    specs () {
      return [
        {
          _id: '1',
          title: 'Площадь:',
          value: toArea(this.premise?.area)
        },
        {
          _id: '2',
          title: 'Квартира:',
          value: `№&nbsp;${this.premise?.number}`
        },
        {
          _id: '3',
          title: 'Сдача дома:',
          value: this.premise?.turn.ready
        },
        {
          _id: '4',
          title: 'Секция:',
          value: toNumber(this.premise?.turn.num)
        },
        ...this.premise?.characteristics.map(char => {
          return { ...char, title: char.name, _id: `char-${char._id}` }
        })
      ]
    },
    isCommerce () {
      return this.premise?._type._id === this.premiseTypes.commerce._id
    }
  },
  methods: {
    goToPremise (premise) {
      this.$router.push(premise.link)
    }
  }
}
</script>

<style lang="postcss">
  .premise-specs {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px 48px;
    margin-bottom: 24px;
    max-width: 265px;
    @media (--min-desktop) {
      margin-bottom: 40px;
    }
  }
  .premise-specs_floor {
    color: var(--c-blue-60);
    & span {
      color: var(--c-main-blue);
    }
  }
</style>
