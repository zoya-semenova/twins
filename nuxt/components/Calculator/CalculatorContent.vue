<template>
  <div class="calculator-content">
    <calculator-tabs :list="tabs" @change-tab="changeTab" />
    <div class="calculator-content_list">
      <template v-if="programs">
        <calculator-item
          v-for="item in programs"
          :key="item._id"
          :item="item"
          :active="currentProgram && currentProgram._id === item._id"
          @open-callback="openCallback"
          @click-program="setCurrentProgram"
        />
      </template>
      <template v-else>
        <calculator-item
          v-for="item in 5"
          :key="item"
        />
      </template>
    </div>
    <div class="calculator-content_more">
      <v-button
        v-if="remainderValue"
        transparent
        @click="loadMore"
      >
        Загрузить еще
      </v-button>
    </div>
  </div>
</template>

<script>
import CalculatorTabs from './CalculatorTabs'
import CalculatorItem from './CalculatorItem'
export default {
  components: {
    CalculatorTabs,
    CalculatorItem
  },
  props: {
    tabs: Array,
    programs: Array,
    remainderValue: [String, Number]
  },
  data () {
    return {
      currentProgram: null
    }
  },
  methods: {
    changeTab (tab) {
      this.$emit('change-tab', tab)
    },
    loadMore () {
      this.$emit('load-more')
    },
    setCurrentProgram (program) {
      if (this.currentProgram && this.currentProgram._id === program._id) {
        this.currentProgram = null
      } else {
        this.currentProgram = program
      }
    },
    openCallback (program) {
      this.$emit('open-callback', program)
    }
  }
}
</script>

<style lang="postcss">
.calculator-content {
  position: relative;
  flex-grow: 1;
}
.calculator-content_list {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}
.calculator-content_more {
  display: flex;
  justify-content: center;
  padding-top: 3rem;
}
</style>
