<template>
  <div>
    <slot />
    <div class="v-range single-range">
      <div class="v-range_fields">
        <div class="v-range_fields_item">
          <div class="v-range_input-wrap">
            <mask-input
              class="v-range_input"
              :mask="Number"
              :scale="fractial"
              thousands-separator=" "
              :pad-fractional-zeros="!!fractial"
              :value="options.value"
              @change.native="onInput"
            />
          </div>
          <div class="v-range_fields_item_units v-range_fields_item_info small-text">
            {{ unit }}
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
    unit: { type: String }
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
    }
  },
  watch: {
    value: {
      deep: true,
      handler () {
        this.options.value = (Math.round(this.value[0] * 100) / 100) + ''
      }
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
      this.options.value = (Math.round(data * 100) / 100) + ''
    },
    onInput (e) {
      this.edited = true
      let value = e.target.value
      if (value) {
        value = unprettyNum(value.replace(/,/g, '.'))
      } else {
        value = this.options.min
      }
      value = Math.min(value, this.options.max)
      value = Math.max(value, this.options.min)

      e.target.value = value
      this.options.value = '' + value
      this.$refs.range.setValue(this.options.value)

      this.$emit('input', [this.options.value])
    },
    onSlide () {
      this.$emit('input', [this.options.value])
    },
    setFractial () {
      const fractial = (this.options.value + '').split('.')[1]
      if (fractial && fractial.length > this.fractial) {
        this.fractial = fractial.length
      }
    },
    initSlider () {
      const obj = {
        min: +this.interval[0],
        max: +this.interval[1],
        interval: +this.step,
        value: String(this.value[0])
      }
      this.options = Object.assign(this.options, obj)
    }
  }
}
</script>
<style lang="postcss">
.single-range {
  & .vue-slider-rail {
    margin-top: -5px;
  }
  & .vue-slider-dot {
    margin-top: -4px;
  }
  & .v-range_fields_item {
    flex-basis: 100%;
  }
  & .v-range_input {
    text-align: left;
  }
}
</style>
