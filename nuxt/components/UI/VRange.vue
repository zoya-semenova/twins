<template>
  <div>
    <slot />
    <div class="v-range">
      <div class="v-range_fields">
        <div
          v-for="(input, index) in options.value"
          :key="index"
          class="v-range_fields_item"
        >
          <div class="v-range_fields_item_from-to v-range_fields_item_info small-text">
            {{ getFromTo(index) }}
          </div>
          <div class="v-range_input-wrap">
            <mask-input
              class="v-range_input"
              :mask="Number"
              :scale="fractial"
              thousands-separator=" "
              :pad-fractional-zeros="!!fractial"
              :value="input"
              @change.native="onInput($event, index)"
            />
          </div>
          <div class="v-range_fields_item_units v-range_fields_item_info small-text">
            {{ units }}
          </div>
        </div>
      </div>
      <div class="v-range_slider">
        <vue-slider
          ref="range"
          v-bind="options"
          :value="options.value"
          @dragging="onCallback"
          @drag-start="edited = true"
          @drag-end="onSlide"
        />
        <div class="v-range_slider-recommended-value_wrapper">
          <div class="v-range_slider-recommended-value" :style="countAvailableSelection" />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { IMaskComponent as MaskInput } from 'vue-imask'
import VueSlider from 'vue-slider-component/dist-css/vue-slider-component.umd'

import { unprettyNum, throttle } from '@/utils'

export default {
  components: {
    VueSlider,
    MaskInput
  },
  props: {
    name: {
      type: String
    },
    value: { type: Array },
    interval: { type: Array },
    step: { type: [String, Number], default: 1 },
    availableSelection: { type: Array, default: null },
    dark: {
      type: Boolean,
      default: false
    }
  },
  data () {
    return {
      edited: false,
      fractial: 0,
      options: {
        value: [],
        min: 0,
        max: 100,
        interval: 1,
        fixed: false,
        processDragable: true,
        tooltip: 'none',
        dotSize: 11,
        height: 2,
        clickable: false
      }
    }
  },
  computed: {
    onSlideThrottled () {
      return throttle(this.onSlide, 500)
    },
    countAvailableSelection () {
      // Далее интервал - это крайняя левая и крайняя правая точки ренджа
      // Далее диапазон - это крайняя левая и крайняя правая точки ренджа, в котором есть квартиры

      // Разница интервала
      const diffInterval = this.interval[1] - this.interval[0]
      // Разница диапазона
      const diffAvailableSelection = this.availableSelection[1] - this.availableSelection[0]
      // Ширина диапазона
      const widthAvailableSelection = (diffAvailableSelection / diffInterval) * 100
      // Отступ диапазона слева
      const left = (this.availableSelection[0] - this.interval[0]) / diffInterval * 100

      return `width: ${widthAvailableSelection}%; left: ${left}%;`
    },
    units () {
      const units = {
        area: 'м²',
        price: '₽'
      }
      return units[this.name]
    }
  },
  watch: {
    value () {
      this.options.value = this.value.slice()
    },
    interval: {
      deep: true,
      handler () {
        this.initSlider()
      }
    }
  },
  methods: {
    clientCreated () {
      this.initSlider()
      this.setFractial()
    },
    onCallback (data) {
      this.options.value = data.map(val => {
        return (Math.round(val * 100) / 100) + ''
      })
    },
    getFromTo (index) {
      const fromTo = {
        0: 'от',
        1: 'до'
      }
      return fromTo[index]
    },
    onInput (e, index) {
      this.edited = true
      let value = e.target.value
      if (value) {
        value = unprettyNum(value.replace(/,/g, '.'))
      } else {
        value = index === 0 ? this.options.min : this.options.max
      }
      if (index === 0) { // Инпут минимального значения
        if (value > this.options.value[1]) {
          value = this.options.value[1]
        } else if (value < this.options.min) {
          value = this.options.min
        }
      } else if (index === 1) { // Инпут максимального значения
        if (value < this.options.value[0]) {
          value = this.options.value[0]
        } else if (value > this.options.max) {
          value = this.options.max
        }
      }
      e.target.value = value
      this.options.value[index] = '' + value
      this.$refs.range.setValue(this.options.value)

      this.$emit('input', this.options.value)
    },
    onSlide () {
      this.$emit('input', this.options.value)
    },
    setFractial () {
      this.options.value.forEach(input => {
        const fractial = (input + '').split('.')[1]
        if (fractial && fractial.length > this.fractial) {
          this.fractial = fractial.length
        }
      })
    },
    initSlider () {
      const obj = {
        min: +this.interval[0],
        max: +this.interval[1],
        interval: +this.step,
        value: [String(this.value[0]), String(this.value[1])]
      }
      this.options = Object.assign(this.options, obj)
    }
  }
}
</script>
<style lang="postcss">
.v-range {
  position: relative;
  width: 100%;
  height: 48px;
}

.v-range_fields {
  position: relative;
  display: flex;
  align-items: center;
  width: 100%;
  gap: 1px;
}

.v-range_fields_item {
  background: var(--c-blue-95);
  display: flex;
  align-items: center;
  padding: 0 10px;
  flex-shrink: 0;
  flex-basis: 50%;
  gap: 4px;
}
.v-range_input-wrap {
  flex-grow: 1;
}

.v-range_input {
  background-color: transparent;
  border: none;
  width: 100%;
  text-align: center;
  min-height: 48px;
  color: var(--c-white);
  padding: 0;
  height: 46px;
  font-size: 1.4rem;
  font-weight: var(--w-medium);
  line-height: 2.4rem;
  &:focus {
    outline: none;
  }
}
.v-range_slider {
  position: relative;
}
.vue-slider {
  margin-top: -3px;
}
.v-range_slider-recommended-value_wrapper {
  position: absolute;
  width: 100%;
  height: 2px;
  overflow: hidden;
  top: 0;
  transform: translateY(-50%);
  z-index: 1;
}
.v-range_slider-recommended-value {
  position: absolute;
  height: 100%;
  left: 0;
  right: 0;
  background: var(--c-white);
  transition: all .3s ease-in-out;
}
.vue-slider-rail {
  height: 2px;
  background: var(--c-blue-60);
  margin-top: -7px;
}

.vue-slider-process {
  background-color: transparent;
}
.vue-slider-dot {
  position: absolute;
  margin-top: -6px;
  z-index: var(--z-content-2);
}
.vue-slider-dot-handle {
  width: 100%;
  height: 100%;
  background: var(--c-white);
  box-shadow: none;
  cursor: pointer;
  &:hover {
    background: var(--c-main-orange);
  }
}
.v-range_fields_item_info {
  color: var(--c-blue-60);
}
</style>
