<template>
  <div class="contacts-map-wrap">
    <div ref="map" class="contacts-map" />
    <div class="contacts-map-notice">
      <img
        loading="lazy"
        class="contacts-map-notice_icon"
        src="@/assets/images/contacts-map/parking-notice.svg"
      >
      <div class="small-text">
        Вы можете припарковать Ваш автомобиль в паркинге ТЦ Гринвич
      </div>
    </div>
  </div>
</template>

<script>
import { mapScroll, includeYandexMap } from '@/mixins/index'

export default {
  name: 'contacts-map',
  mixins: [mapScroll, includeYandexMap],
  props: {
    coords: { type: Array },
    coordsCenter: { type: Array }
  },
  data () {
    return {
      map: {},
      center: [56.82936176724609, 60.599169423427746]
    }
  },
  watch: {
    coords () {
      this.map.geoObjects.removeAll()
      this.addPlacemark(true)
    },
    ymaps (ready) {
      ready && this.initMap()
    }
  },
  methods: {
    initMap () {
      const center = this.center
      const zoom = 15
      this.map = new this.ymaps.Map(this.$refs.map, {
        center,
        zoom,
        controls: []
      })
      this.addControls()
      this.addPlacemark()
      this.setMapListener()
    },
    addControls () {
      this.map.controls.add('zoomControl', {
        size: 'small',
        position: {
          top: 20,
          right: 20,
          left: 'auto'
        }
      })
    },
    addPlacemark () {
      const coords = {
        office: [56.83109984524678, 60.59896557554264],
        parking: [56.82935588528795, 60.59949128850953],
        subway: [56.82828512526273, 60.60108589302676]
      }
      const officePlacemark = new this.ymaps.Placemark(coords.office, {
        iconContent: this.officeIconContent(require('@/assets/images/contacts-map/office.svg'))
      }, {
        iconLayout: 'default#imageWithContent',
        iconImageHref: '',
        iconImageSize: [82, 80],
        iconImageOffset: [-10, -92]
      })
      const parkingPlacemark = new this.ymaps.Placemark(coords.parking, {
        iconContent: this.iconContent(require('@/assets/images/contacts-map/parking.svg'))
      }, {
        iconLayout: 'default#imageWithContent',
        iconImageHref: '',
        iconImageSize: [32, 41],
        iconImageOffset: [0, -32]
      })
      const subwayPlacemark = new this.ymaps.Placemark(coords.subway, {
        iconContent: this.iconContent(require('@/assets/images/contacts-map/subway.svg'))
      }, {
        iconLayout: 'default#imageWithContent',
        iconImageHref: '',
        iconImageSize: [32, 41],
        iconImageOffset: [0, -32]
      })
      const placemarks = [
        officePlacemark,
        parkingPlacemark,
        subwayPlacemark
      ]
      placemarks.forEach(placemark => {
        this.map.geoObjects.add(placemark)
      })
    },
    iconContent (img) {
      return `<div class="contacts-map_icon">
        <img src="${img}">
        <svg width="32" height="41" viewBox="0 0 32 41" fill="none" xmlns="http://www.w3.org/2000/svg">
          <rect width="32" height="32" fill="currentColor"/>
          <path d="M0 41V32H9L0 41Z" fill="currentColor"/>
        </svg>
      </div>`
    },
    officeIconContent (img) {
      return `<div class="contacts-map_icon __office">
        <img src="${img}">
        <svg width="82" height="80" viewBox="0 0 82 80" fill="none" xmlns="http://www.w3.org/2000/svg">
          <g filter="url(#filter0_d_2140_16942)">
            <rect width="73.693" height="63" transform="translate(4)" fill="white"/>
            <path d="M4 72V63H13L4 72Z" fill="white"/>
          </g>
          <defs>
            <filter id="filter0_d_2140_16942" x="0" y="0" width="81.6931" height="80" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
            <feFlood flood-opacity="0" result="BackgroundImageFix"/>
            <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
            <feOffset dy="4"/>
            <feGaussianBlur stdDeviation="2"/>
            <feComposite in2="hardAlpha" operator="out"/>
            <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
            <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_2140_16942"/>
            <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_2140_16942" result="shape"/>
            </filter>
          </defs>
        </svg>
      </div>`
    }
  }
}
</script>

<style lang="postcss">
.contacts-map-wrap {
  height: 520px;
  width: 100%;
  position: relative;
  z-index: var(--z-content-1);
  @media (--min-desktop) {
    height: 600px;
  }
}
.contacts-map-notice {
  width: 220px;
  gap: 10px;
  align-items: flex-start;
  padding: 6px;
  position: absolute;
  left: 16px;
  top: 16px;
  background: var(--c-white);
  box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.16);
  display: none;
  z-index: var(--z-content-2);
  @media (--min-phone) {
    display: flex;
  }
}
.contacts-map {
  width: 100%;
  height: 100%;
  position: absolute;
  left: 0;
  top: 0;
  z-index: var(--z-content-1);
}
.contacts-map_icon {
  color: var(--c-main-blue);
  width: 32px;
  height: 41px;
  position: relative;
  z-index: var(--z-content-1);
  & img {
    width: 16px;
    height: 16px;
    display: block;
    position: absolute;
    left: 8px;
    top: 8px;
    z-index: var(--z-content-1);
  }
  &.__office {
    width: 87px;
    height: 73px;
    filter: drop-shadow(0px 4px 4px rgba(0, 0, 0, 0.25));
    & img {
      width: 71px;
      height: 48px;
    }
  }
}
</style>
