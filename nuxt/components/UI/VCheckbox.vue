<template>
  <div class="v-checkbox">
    <div
      v-for="checkbox in list"
      :key="checkbox[trackBy]"
      :class="{ __active: isActive(checkbox) }"
      class="v-checkbox_item"
      @click="handleClick(checkbox)"
    >
      <slot name="item" v-bind="{ checkbox }">
        {{ filterValue(checkbox.title, true) }}
      </slot>
    </div>
  </div>
</template>

<script>
import { toRoom } from '@/filters'
export default {
  props: {
    list: {
      type: Array,
      required: true
    },
    value: {
      type: Array
    },
    flatValue: {
      type: Boolean,
      default: false
    },
    trackBy: {
      type: String,
      default: '_id'
    },
    label: {
      type: String,
      default: 'title'
    },
    filterValue: {
      type: Function,
      default: toRoom
    }
  },
  methods: {
    isActive (checkbox) {
      return this.value.some(checkboxInList => checkboxInList[this.trackBy] === checkbox[this.trackBy])
    },
    handleClick (checkbox) {
      const isActive = this.isActive(checkbox)

      const value = isActive
        ? this.value.filter(checkboxInList => checkboxInList[this.trackBy] !== checkbox[this.trackBy])
        : [...this.value, checkbox]

      this.$emit('input', this.flatValue ? value.map(checkboxInList => checkboxInList[this.trackBy]) : value)
    }
  }
}
</script>

<style lang="postcss">
  .v-checkbox {
    display: flex;
    gap: 4px;
  }
  .v-checkbox_item {
    cursor: pointer;
    min-width: 60px;
    line-height: 46px;
    background: var(--c-blue-95);
    transition: all .3s ease-in-out;
    font-size: 1.4rem;
    color: var(--c-white);
    font-weight: var(--w-medium);
    padding: 0 12px;
    text-align: center;
    flex-grow: 1;
    &.__active,
    &:hover {
      background: var(--c-main-orange);
      color: var(--c-main-blue);
    }
    @media (--min-tablet) {
      min-width: 78px;
    }
  }
</style>
