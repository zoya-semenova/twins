<template>
  <div class="cabinet">
    <seo-hero :data="cabinetData">
      <div
        class="mcrm-inline-form"
        data-type="agent"
      />
      <v-button
        class="cabinet_macro"
        orange
        @click="openMacro"
      >
        Войти в агентский кабинет
      </v-button>
    </seo-hero>
    <form-with-image />
  </div>
</template>

<script>
import SeoHero from '@/components/Seo/SeoHero'
import FormWithImage from '@/components/Form/FormWithImage'

export default {
  name: 'cabinet',
  components: {
    SeoHero,
    FormWithImage
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/page/cabinet.tpl'
      }
    ]
  },
  computed: {
    cabinetData () {
      return {
        title: 'Агентский кабинет',
        text: 'Агенты через личный кабинет могут размещать клиентские заявки, которые сразу же попадают в MacroCRM и закрепляются за агентом.',
        image: require('@/assets/images/cabinet.webp')
      }
    }
  },
  methods: {
    clientMounted () {
      this.initMacro()
    },
    initMacro () {
      (function (d, w) {
        const n = d.getElementsByTagName('script')[0]
        const s = d.createElement('script')
        s.type = 'text/javascript'
        s.async = true
        s.src = 'https://api.macro.sbercrm.com/estate/embedjs/?domain=' + window.location.host
        n.parentNode.insertBefore(s, n)
      })(document, window)
    },
    openMacro () {
      // eslint-disable-next-line no-undef
      if (macrocrm) {
        // eslint-disable-next-line no-undef
        macrocrm.initCatalogAndShow({ type: 'agent' })
      }
    }
  }
}
</script>

<style lang="postcss">
.cabinet_macro {
  margin-top: 40px;
}
#MacroCabinetBtn {
  display: none;
}
</style>
