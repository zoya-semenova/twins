<template>
  <div class="docs page bg-blue">
    <wrapper>
      <breadcrumbs :list="crumbs" />
      <h1 class="docs_title">
        Документы
      </h1>
    </wrapper>
    <lazy-hydrate never>
      <v-text-with-image
        class="docs_content"
        :block-data="docs"
        with-link
        image-title="Перейти на сайт наш.дом.рф"
      />
    </lazy-hydrate>
    <lazy-hydrate when-visible>
      <form-with-image />
    </lazy-hydrate>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import LazyHydrate from 'vue-lazy-hydration'
import { Breadcrumbs } from '@/components/UI'
import { GET_DOCS } from '@/store/Docs/actions'
import { DOCS } from '@/store/Docs/getters'
import FormWithImage from '@/components/Form/FormWithImage'

export default {
  components: {
    Breadcrumbs,
    LazyHydrate,
    FormWithImage
  },
  async asyncData ({ store }) {
    await store.dispatch(`Docs/${GET_DOCS}`)
  },
  data () {
    return {
      crumbs: [
        {
          link: '/docs/',
          title: 'Документы'
        }
      ]
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/docs/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters('Docs', {
      docs: DOCS
    })
  }
}
</script>

<style lang="postcss">
  .docs_content {
    margin-bottom: 80px;
    @media (--min-desktop) {
      margin-bottom: 200px;
    }
  }
</style>
