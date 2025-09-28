import MetaService from '@/services/Meta/Meta.service'
import { parseMeta } from '@/utils'

export const syncMeta = {
  created () {
    this.syncMeta()
  },
  methods: {
    async syncMeta () {
      if (!process.server) {
        const query = this.$route.query
        const { meta } = await MetaService.getMeta("http://localhost:80/news/", query)
        const metaTags = parseMeta(meta)
        const head = document.head
        metaTags.forEach(tag => {
          const tagProperty = tag.getAttribute('property')
          switch (tag.tagName) {
            case 'TITLE':
              document.title = tag.innerText
              break
            case 'META':
              if (tag.name === 'description') {
                const documentDesc = head.querySelector('[name=description]')
                if (documentDesc) {
                  documentDesc.content = tag.content
                } else {
                  const documentDesc = document.createElement('meta')
                  documentDesc.name = 'description'
                  documentDesc.content = tag.content
                  head.appendChild(documentDesc)
                }
              } else if (tagProperty && tagProperty.includes('og:')) {
                const headTag = head.querySelector(`[property="${tagProperty}"]`)
                if (headTag) {
                  headTag.content = tag.content
                } else {
                  const headTag = document.createElement('meta')
                  headTag.property = tagProperty
                  headTag.content = tag.content
                  head.appendChild(headTag)
                }
              }
              break
          }
        })
      }
    }
  }
}
