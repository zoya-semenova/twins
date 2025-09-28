<template>
  <v-select
    ref="select"
    class="v-select-advantages"
    select-label=""
    selected-label=""
    deselect-label=""
    :value="value"
    :options="options"
    multiple
    :close-on-select="false"
    :hide-selected="false"
    :allow-empty="true"
    @select="handleSelect"
    @remove="handleRemove"
  >
    <label
      slot="option"
      slot-scope="scope"
      class="v-select-advantages_option-label"
      :class="{__disabled: !scope.option.active}"
    >
      <span
        v-if="scope.option._id !== '0'"
        class="v-select-advantages_checkbox"
      >
        <img
          loading="lazy"
          class="v-select-advantages_checkbox_icon"
          :class="{ __visible: isActive(scope.option._id) }"
          src="@/assets/images/select-advantages-check.svg"
        >
      </span>
      {{ scope.option.title }}
    </label>
  </v-select>
</template>

<script>
import VSelect from './VSelect'

export default {
  components: {
    VSelect
  },
  props: {
    value: {
      type: Array
    },
    options: {
      type: Array,
      default: () => ([])
    }
  },
  methods: {
    isActive (optionId) {
      return this.value.some(item => item._id === optionId)
    },
    handleSelect (option) {
      if (!option.active) { return }
      if (this.value.some(item => item._id === option._id)) { return }

      const emitArr = option._id === '0'
        ? [option]
        : [...this.value.filter(item => item._id !== '0'), option]

      this.$emit('input', emitArr)
    },
    handleRemove (option) {
      if (!option.active) { return }
      if (option._id === '0' && this.value[0]._id === '0') { return }

      const emitArr = option._id === '0'
        ? [option]
        : this.value.filter(item => item._id !== option._id)
      !emitArr.length && emitArr.push(this.options[0])

      this.$emit('input', emitArr)
    }
  }
}
</script>

<style lang="postcss">
.v-select-advantages {
  & .multiselect__tags-wrap {
    display: inline;
  }
  & .multiselect__tags {
    position: absolute;
    width: 100%;
    height: 100%;
    left: 0;
    top: 0;
    white-space: nowrap;
    overflow: hidden;
    &:after {
      content: '';
      display: inline-block;
      position: absolute;
      height: 100%;
      width: 60px;
      right: 0;
      top: 0;
      background: linear-gradient(to right, transparent 0%, var(--c-blue-95) 15px);
    }
  }
  & .multiselect__select {
    z-index: var(--z-content-1);
  }
  & .multiselect__tags-wrap {
    display: flex;
    gap: 8px;
  }
  & .multiselect__tag {
    margin: 0;
    padding: 0;
    background: transparent;
    color: var(--c-white);
    font-size: 14px;
    font-weight: var(--w-medium);
  }
  & .multiselect__tag-icon {
    display: none;
  }
  & .multiselect__content-wrapper {
    top: 46px;
  }
  & .multiselect__option--selected {
    background: var(--c-blue-95);
    color: var(--c-white);
  }
}
.v-select-advantages_option-label {
  display: flex;
  align-items: center;
  gap: 8px;
  cursor: pointer;
  &.__disabled {
    pointer-events: none;
    opacity: .4;
  }
}
.v-select-advantages_checkbox {
  width: 16px;
  height: 16px;
  border: 1px solid var(--c-blue-60);
  position: relative;
  display: block;
}
.v-select-advantages_checkbox_icon {
  position: absolute;
  width: 100%;
  height: 100%;
  left: 0;
  top: 0;
  opacity: 0;
  z-index: var(--z-content-1);
  transition: opacity .3s ease-in-out;
  &.__visible {
    opacity: 1;
  }
}
</style>
