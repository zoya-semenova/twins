<template>
  <div class="premise-view">
    <div class="premise-view_premise-info bg-blue">
      <wrapper>
        <breadcrumbs :list="crumbs" :skeleton-count="3" />
        <div class="premise-view_content">
          <plan-views :premise="premise" />
          <premise-info :premise="premise" />
        </div>
        <presentation class="premise-view_presentation" />
      </wrapper>
    </div>
    <premise-payment :premise-id="params.premiseId" />
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import CatalogService from '@/services/Catalog/Catalog.service'
import { mixins } from '@/page-mixins'
import { Breadcrumbs } from '@/components/UI'
import { COMPLEX, PREMISE_TYPE } from '@/store/getters'
import { toRoom } from '@/filters'
import PlanViews from '@/components/Catalog/Premise/PlanViews/PlanViews'
import Presentation from '@/components/Seo/Presentation'
import { GET_COMPLEX, GET_SECTIONS, GET_TURNS } from '@/store/actions'
import { GET_PAYMENT } from '@/store/Payment/actions'
import PremiseInfo from '@/components/Catalog/Premise/PremiseInfo'
import PremisePayment from '@/components/Catalog/Premise/PremisePayment'
import { SET_PREMISE } from '@/store/Premise/mutations'

export default {
  components: {
    Breadcrumbs,
    PlanViews,
    PremiseInfo,
    PremisePayment,
    Presentation
  },
  mixins,
  async asyncData ({ store }) {
    await store.dispatch(GET_COMPLEX)
    await store.dispatch(GET_TURNS)
    await store.dispatch(GET_SECTIONS)
    await store.dispatch(`Payment/${GET_PAYMENT}`)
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
        content: '/catalog/flat.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters({
      complex: COMPLEX,
      premiseTypes: PREMISE_TYPE
    }),
    premiseType () {
      let premiseType = null
      if (this.premise) {
        premiseType = getPropFromArray(this.premiseTypes, this.premise._type._id, '_id', '_name')
      }
      return premiseType
    },
    crumbs () {
      let crumbs = null
      if (this.premiseType) {
        const crumbsMap = {
          flat: [
            {
              path: '/catalog/',
              title: `${this.premise?.turn.title}`,
              query: { turnId: this.premise?.turn._id }
            },
            {
              path: `/catalog/${this.params.floorId}`,
              title: `${this.premise?.floor.title} этаж`
            },
            {
              path: this.$route.path,
              title: this.premise && `${toRoom(this.premise.room.title, true).toLowerCase()} №${this.premise.number}`
            }
          ],
          commerce: [
            {
              path: `/commerce/?turnId=${this.premise?.turn._id}`,
              title: 'Коммерческая недвижимость'
            },
            {
              path: this.$route.path,
              title: this.premise && `Помещение № ${this.premise.number}`
            }
          ]
        }
        crumbs = crumbsMap[this.premiseType]
      }
      return crumbs
    }
  },
  methods: {
    ...mapMutations('Premise', {
      setPremise: SET_PREMISE
    }),
    clientCreated () {
      this.getPremise()
    },
    async getPremise () {
      const { list } = await CatalogService.getPremises({ flatId: [this.params.premiseId] })
      if (list.length) {
        [this.premise] = list
        this.setPremise(this.premise)
      }
    }
  }
}
</script>

<style lang="postcss">
  .premise-view_premise-info {
    padding-top: 8px;
    padding-bottom: 60px;
    @media (--min-desktop) {
      padding-bottom: 100px;
    }
  }
  .premise-view_content {
    display: flex;
    flex-direction: column;
    gap: 24px;
    @media (--min-tablet) {
      flex-direction: row;
      gap: 40px;
    }
  }
  .premise-view_presentation {
    margin-top: 6rem;
    @media (--min-tablet) {
      margin-top: 10rem;
    }
  }
</style>
