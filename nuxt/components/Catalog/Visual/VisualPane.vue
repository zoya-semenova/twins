<template>
  <div
    v-if="visualProcessed"
    class="visual-pane"
  >
    <img
      loading="lazy"
      class="visual-pane_image visual-pane_graphics"
      :class="{
        __static: imageStatic,
        __fade: useFade,
        '__fade-show': showImage
      }"
      :src="visualProcessed.img"
      @load="handleLoadImage"
    >
    <svg
      :preserveAspectRatio="preserveAspectRatio"
      class="visual-pane_svg visual-pane_graphics"
      :class="{ __fade: useFade, '__fade-show': showImage }"
      :viewBox="visualProcessed.viewBox"
    >
      <template v-for="(object, index) in visualObjectsProcessed">
        <g
          :key="object._id"
          :data-object="object._id"
        >
          <slot
            name="visual-object"
            v-bind="{ object, index }"
          >
            <component
              :is="object.url ? 'nuxt-link' : 'g'"
              class="visual-pane_svg_object"
              :class="{ __inactive: !object.url }"
              :to="object.url"
              @mouseenter="handleMouseenter($event, object)"
              @mouseleave="handleMouseleave"
              v-html="object.visualInfo.path"
            />
          </slot>
        </g>
      </template>
      <slot name="svg-context" />
    </svg>
    <slot />
  </div>
</template>

<script>
import { getPropFromArray } from '@phoenix-cg/utils'
export default {
  props: {
    useFade: {
      type: Boolean,
      default: false
    },
    visual: {
      type: Object,
      required: true
    },
    visualObjects: {
      type: Array,
      required: true
    },
    mode: {
      type: String,
      default: 'desktop' // desktop || mobile
    },
    name: {
      type: String,
      default: '2d'
    },
    currentElement: {
      type: Object,
      default: null
    },
    imageStatic: {
      type: Boolean
    },
    preserveAspectRatio: {
      type: String,
      default: 'xMidYMin slice'
    }
  },
  data () {
    return {
      showImage: false
    }
  },
  computed: {
    visualProcessed () {
      let visual = null
      if (this.visual[this.mode]) {
        visual = getPropFromArray(this.visual[this.mode], this.name, '_name')
      }
      return visual
    },
    visualObjectsProcessed () {
      return this.visualObjects.filter(object => {
        return object.visualInfo[this.mode] &&
          Object.values(object.visualInfo[this.mode]).some(objectVisual => objectVisual._name === this.name)
      }).map(object => {
        return {
          ...object,
          visualInfo: getPropFromArray(object.visualInfo[this.mode], this.name, '_name')
        }
      })
    }
  },
  updated () {
    this.$emit('updated')
  },
  methods: {
    handleLoadImage () {
      this.$emit('image-load')
      if (!process.server) {
        this.showImage = true
      }
    },
    emitPath () {
      const path = this.$el.querySelector(`[data-path="${this.currentElement._id}"]`)
      this.$emit('path-change', { path, el: this.$el })
    },
    handleMouseenter () {},
    handleMouseleave () {}
  }
}
</script>

<style lang="postcss">
  .visual-pane {
    position: relative;
  }
  .visual-pane_image {
    width: 100%;
    display: block;
    &.__static {
      & .visual-pane_image {
        position: static;
      }
    }
  }
  .visual-pane_graphics {
    &.__fade {
      opacity: 0;
      transition: opacity .3s ease-in-out;
      &.__fade-show {
        opacity: 1;
      }
    }
  }
  .visual-pane_svg {
    width: 100%;
    position: absolute;
    left: 0;
    top: 0;
  }
</style>
