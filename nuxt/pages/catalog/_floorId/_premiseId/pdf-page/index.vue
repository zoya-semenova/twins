<template>
  <div class="v-premise-pdf">
    <premise-pdf-body v-if="premise" :premise="premise" />

    <div class="v-premise-pdf_footer">
      <div class="v-premise-pdf_qr">
        <vue-qrcode
          v-if="premsieLink"
          class="v-premise-pdf_footer_qrcode"
          :value="premsieLink"
          :width="94"
          :height="94"
          :quality="1"
        />
        <div class="v-premise-pdf_qr-desc p">
          Отсканируйте код, чтобы попасть на страницу квартиры
        </div>
      </div>
      <div class="v-premise-pdf_contacts">
        <contacts-list horizontal is-pdf />
      </div>
    </div>
  </div>
</template>

<script>
import VueQrcode from 'vue-qrcode'
import { GET_COMPLEX, GET_SECTIONS, GET_CONTACTS } from '@/store/actions'
import PremisePdfBody from '@/components/Catalog/Premise/PremisePdf/PremisePdfBody.vue'
import ContactsList from '@/components/Contacts/ContactsList'
import CatalogService from '@/services/Catalog/Catalog.service'
import { mixins } from '@/page-mixins'

export default {
  components: {
    PremisePdfBody,
    VueQrcode,
    ContactsList
  },
  mixins,
  layout: 'pdf',
  async asyncData ({ store }) {
    await store.dispatch(GET_COMPLEX)
    await store.dispatch(GET_SECTIONS)
    await store.dispatch(GET_CONTACTS)
  },
  data () {
    return {
      premise: null
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/catalog/pdf-page.tpl'
      }
    ]
  },
  computed: {
    premsieLink () {
      return this.premise && `${window.location.origin}${this.premise.link}`
    }
  },
  methods: {
    clientCreated () {
      this.getPremise()
    },
    async getPremise () {
      const { list } = await CatalogService.getPremises({ flatId: [this.params.premiseId] })
      if (list.length) {
        [this.premise] = list
      }
    }
  }
}
</script>

<style lang="postcss">
@page {
  size: a4 landscape;
  margin: 0;
}

.v-premise-pdf {
  width: 1440px;
  height: 1000px;
  display: flex;
  flex-direction: column;
  gap: 75px;
  background: var(--c-white);
  padding: 80px 100px 55px;
  page-break-after: always;
  color: var(--c-main-blue);
}
.v-premise-pdf_footer {
  display: flex;
  gap: 187px;
}
.v-premise-pdf_qr {
  display: flex;
  width: 270px;
  gap: 16px;
}
.v-premise-pdf_footer_qrcode {
  margin-top: -10px;
}
.v-premise-pdf_qr-desc {
  width: 173px;
  color: var(--c-blue-60);
}
</style>
