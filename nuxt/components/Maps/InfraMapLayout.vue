<template>
  <div ref="map" class="infra-map-layout" />
</template>

<script>
import { mapScroll, includeYandexMap } from '@/mixins/index'

export default {
  mixins: [mapScroll, includeYandexMap],
  props: {
    mapOptions: {
      type: Object,
      default: () => ({})
    },
    mapFeatures: {
      type: Object,
      default: () => ({})
    },
    mapMenu: {
      type: Array,
      default: () => []
    },
    geoObjects: {
      type: Array,
      default: () => []
    }
  },
  data () {
    return {
      map: null,
      objectManager: null,
      debug: false,
      coords: [],
      currentCategory: ''
    }
  },
  watch: {
    mapMenu: {
      handler (newValue = []) {
        const activeFeatures = newValue
          .filter(feature => feature.show)
          .map(feature => feature.category)
        this.objectManager.setFilter(feature => {
          return activeFeatures.includes(feature.properties.type)
        })
      },
      deep: true
    },
    ymaps (ready) {
      ready && this.loadMap()
    }
  },
  methods: {
    loadMap () {
      this.ymaps.ready(this.initMap)
    },
    initMap () {
      this.map = new this.ymaps.Map(this.$refs.map, {
        ...this.mapOptions,
        controls: []
      })
      this.map.controls.add('fullscreenControl', { position: { top: 10, right: 10 } })
      this.map.controls.add('zoomControl', { position: { top: 60, right: 10 } })
      this.addObjectManager()
      this.addComplex()
      this.setMapListener()
    },
    addObjectManager () {
      const objectManager = new this.ymaps.ObjectManager({ clusterize: false })
      objectManager.add(this.mapFeatures)
      objectManager.objects.events
        .add('mouseenter', this.toggleHover)
        .add('mouseleave', this.toggleHover)
      this.map.geoObjects.add(objectManager)
      this.objectManager = objectManager
      this.addGeoObjects()
    },
    toggleHover (e, el = null) {
      const id = e !== null && e._sourceEvent.originalEvent.objectId
      el = el || document.querySelector(`#icon-placemark-${id}`).classList[1]
      const allEl = [...document.querySelectorAll(`.${el}`)]
      this.currentCategory = this.currentCategory === '' ? el : ''
      allEl.forEach(item => item.classList.toggle('__hover'))
    },
    addComplex () {
      const complexCoords = this.mapOptions.center
      const complexPlacemark = new this.ymaps.Placemark(complexCoords, {
        iconContent: this.complexIconContent(require('@/assets/images/logo.svg'))
      }, {
        iconLayout: 'default#imageWithContent',
        iconImageHref: '',
        iconImageSize: [87, 57],
        iconImageOffset: [0, -57]
      })
      this.map.geoObjects.add(complexPlacemark)
    },
    complexIconContent (img) {
      return `<div class="infra-map_icon __complex">
        <img src="${img}">
        <svg width="87" height="57" viewBox="0 0 87 57" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="86.4" height="48" fill="#123140"/>
          <path d="M0 57V48H9L0 57Z" fill="#123140"/>
        </svg>
      </div>`
    },
    addGeoObjects () {
      this.geoObjects.forEach((object, index) => {
        const geoObject = new this.ymaps.Polygon(object.coords,
          {
            hintContent: object.hintContent
          },
          {
            fillImageHref: require(`@/assets/images/${object.img}.png`),
            fillMethod: 'stretch',
            strokeWidth: this.debug ? '1' : '0',
            strokeColor: '#0000FF',
            draggable: this.debug,
            cursor: 'default'
          })
        this.coords.push({ name: object.name, coords: object.coords })
        geoObject.geometry.events.add('change', (oldCoords, newCoords) => {
          this.coords[index].coords = geoObject.geometry.getCoordinates()
        })
        this.map.geoObjects.add(geoObject)
        if (this.debug) {
          geoObject.editor.startEditing()
        }
      })
    }
  }
}
</script>

<style lang="postcss">
.infra-map-layout {
  height: 100%;
  width: 100%;
}
</style>
