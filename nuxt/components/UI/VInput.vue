<template>
  <div class="v-input">
    <div class="v-input_legend small-text">
      {{ legend }}
    </div>
    <div class="v-input_input-wrap">
      <div :class="{ __show: value === ''}" class="v-input_placeholder">
        {{ placeholder }}
      </div>
      <input
        v-if="!textarea"
        v-mask="mask"
        :class="{ __error: !isValid, __white: white }"
        :value="value"
        :type="type"
        :name="name"
        class="v-input_input"
        @input="handleInput"
        @blur="checkError"
      >
      <textarea
        v-else
        v-mask="mask"
        :class="{ __error: !isValid, __white: white }"
        :value="value"
        :type="type"
        :name="name"
        class="v-input_input __textarea"
        @input="handleInput"
        @blur="checkError"
      />
      <slide-y-up-transition>
        <warning-icon
          v-if="!isValid"
          width="24"
          height="24"
          class="v-input_error"
        />
      </slide-y-up-transition>
    </div>
    <slide-y-down-transition>
      <div
        v-if="!isValid"
        class="v-input_error-message small-text"
        :class="{ __white: white }"
      >
        {{ errorMessage }}
      </div>
    </slide-y-down-transition>
  </div>
</template>

<script>
import { SlideYUpTransition, SlideYDownTransition } from 'vue2-transitions'
import WarningIcon from '@/assets/svg/warning.svg?inline'
export default {
  components: {
    SlideYUpTransition,
    SlideYDownTransition,
    WarningIcon
  },
  props: {
    dark: {
      type: Boolean
    },
    placeholder: {
      type: String
    },
    type: {
      type: String,
      default: 'text'
    },
    legend: {
      type: String
    },
    name: {
      type: String
    },
    validate: {
      type: Function,
      default: (val) => {
        return val !== ''
      }
    },
    mask: {
      type: String,
      default: ''
    },
    value: {
      type: String,
      default: ''
    },
    validity: {
      type: Object,
      default: () => ({ value: '', show: false })
    },
    errorMessage: {
      type: String,
      default: 'Заполните поле'
    },
    textarea: {
      type: Boolean
    },
    white: {
      type: Boolean
    }
  },
  data () {
    return {
      isFocused: false,
      edited: false
    }
  },
  computed: {
    isValid () {
      let valid = true
      if (this.validity.show) {
        valid = this.validity.value
      }
      return valid
    }
  },
  mounted () {
    this.init()
  },
  methods: {
    init () {
      const validity = { value: true, show: false }
      this.$emit('init', { name: this.name, value: '', validate: this.validate, validity })
    },
    checkError ({ target }) {
      if (!this.edited) {
        return
      }
      const { value: input } = target
      const validity = {
        value: this.validate(input),
        show: true
      }
      this.handleInput({ target }, validity)
    },
    handleInput ({ target }, validity) {
      this.edited = true
      const { value } = target
      validity = validity || { ...this.validity }
      this.$emit('input', { name: this.name, value, isValid: this.isValid, validity })
    }
  }
}
</script>

<style lang="postcss">
.v-input {
  position: relative;
  width: 100%;
}
.v-input_input {
  background: var(--c-bg-blue);
  padding: 1.2rem 1rem;
  width: 100%;
  border: 1px solid transparent;
  resize: none;
  &:focus {
    outline: none;
  }
  &.__textarea {
    height: 150px;
  }
  &.__white {
    background: var(--c-white);
  }
  &.__error {
    border-color: var(--c-red);
  }
}
.v-input_legend {
  margin-bottom: 4px;
}
.v-input_input,
.v-input_placeholder {
  color: var(--c-main-blue);
  font-weight: var(--w-medium);
  line-height: 160%;
  font-size: 1.4rem;
}
.v-input_placeholder {
  position: absolute;
  pointer-events: none;
  opacity: 0;
  transition: opacity .3s ease-in-out;
  left: 1rem;
  top: 1.2rem;
  &.__show {
    opacity: 1;
  }
}
.v-input_error {
  position: absolute;
  right: 1.5rem;
  top: 50%;
  transform: translateY(-50%);
}
.v-input_error-message {
  position: absolute;
  right: 0;
  bottom: -2rem;
  color: var(--c-red);
  &.__white {
    color: var(--c-white);
  }
}
.v-input_input-wrap {
  position: relative;
}
</style>
