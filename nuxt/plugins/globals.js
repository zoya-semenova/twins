/* eslint-disable vue/component-definition-name-casing */
import Vue from 'vue'
import { VueMaskDirective } from 'v-mask'
import { ssrMethods } from './ssrMethods'
import {
  VButton,
  VField,
  Wrapper,
  VCheckbox,
  VSelect,
  VSelectAdvantages,
  VRange,
  Tabs,
  VImagesGrid,
  VTextWithImage,
  VSlider,
  VSliderImageCard,
  VArrow,
  VImageBlockSlider,
  VTypeFlatsSlider,
  SingleRange
} from '@/components/UI'

import {
  toCurrency,
  toPrice,
  toRoom,
  toArea,
  toRoomShort,
  toFloor,
  toMillions,
  toNumber
} from '@/filters'

Vue.config.devtools = true

Vue.use(ssrMethods)
Vue.component('v-button', VButton)
Vue.component('v-field', VField)
Vue.component('v-checkbox', VCheckbox)
Vue.component('v-select', VSelect)
Vue.component('v-select-advantages', VSelectAdvantages)
Vue.component('v-range', VRange)
Vue.component('wrapper', Wrapper)
Vue.component('tabs', Tabs)
Vue.component('v-images-grid', VImagesGrid)
Vue.component('v-text-with-image', VTextWithImage)
Vue.component('v-slider', VSlider)
Vue.component('v-image-block-slider', VImageBlockSlider)
Vue.component('v-slider-image-card', VSliderImageCard)
Vue.component('v-type-flats-slider', VTypeFlatsSlider)
Vue.component('v-arrow', VArrow)
Vue.component('single-range', SingleRange)
Vue.directive('mask', VueMaskDirective)

Vue.filter('toPrice', toPrice)
Vue.filter('toCurrency', toCurrency)
Vue.filter('toMillions', toMillions)
Vue.filter('toRoom', toRoom)
Vue.filter('toRoomShort', toRoomShort)
Vue.filter('toArea', toArea)
Vue.filter('toFloor', toFloor)
Vue.filter('toNumber', toNumber)
