<template>
  <floor-layout
    v-if="currentFloor"
    :turn-id="currentTurn && currentTurn._id"
    :floor-id="currentFloor._id"
    :crumbs="crumbs"
    :premises="currentTurnPremises"
    :angle="angle"
    :emit-premise="['parking', 'storerooms'].includes(premiseType)"
    class="premise-choose"
    :premise-type="premiseType"
    @premise-click="handlePremiseClick"
  >
    <template #title>
      <h1>
        {{ title }}
      </h1>
      <tabs
        :list="turnsFiltered"
        :value="currentTurn"
        track-by="_id"
        :select-first="false"
        class="premise-choose_tabs __colored"
        @input="setCurrentTurn"
      >
        <template #single-tab="{ tab }">
          <div class="p">
            {{ tab.title }}
          </div>
        </template>
      </tabs>
    </template>
    <template
      v-if="currentFloor"
      #bottom-cell-title
    >
      {{ infoTitle }}
    </template>
    <template v-if="premiseType !== 'commerce'" #bottom-cell-content>
      <div class="user-text premise-choose_info-text" v-html="infoText" />
    </template>
    <template #premises>
      <h2 class="premise-choose_flats-title">
        {{ resultTitle }}
      </h2>
      <result-list
        :list="freePremises"
        :limit="limit"
        :loading="loading"
        :list-type="premiseType"
        :form-desc="formDesc"
      />
      <div
        v-if="freePremises.length === 0 && !loading"
        class="premise-choose_no-flats"
      >
        <div class="premise-choose_no-flats_desc">
          <p>
            {{ noFoundTitle }}
          </p>
        </div>
      </div>
    </template>
  </floor-layout>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { getPropFromArray } from '@phoenix-cg/utils'
import { getPremiseDescTemplate } from '../../Common/getPremiseDescTemplate'
import { mixins } from '@/page-mixins'
import FloorLayout from '@/components/Catalog/Visual/FloorLayout/FloorLayout'
import { GET_COMPLEX, GET_SECTIONS, GET_TURNS } from '@/store/actions'
import { CONTACTS, PREMISE_STATUS, PREMISE_TYPE_MAP, SECTIONS, TURNS } from '@/store/getters'
import CatalogService from '@/services/Catalog/Catalog.service'
import ResultList from '@/components/Catalog/Common/ResultList/ResultList'
import { toNumber } from '@/filters'
import { FORM_RESERVE } from '@/store/Form/types'
import { CALLBACK } from '@/store/Modal/types'
import { SET_MODAL } from '@/store/mutations'

export default {
  components: {
    FloorLayout,
    ResultList
  },
  mixins,
  props: {
    premiseType: {
      type: String,
      default: 'commerce'
    }
  },
  async asyncData ({ store }) {
    await store.dispatch(GET_COMPLEX)
    await store.dispatch(GET_TURNS)
    await store.dispatch(GET_SECTIONS)
  },
  data () {
    return {
      premises: [],
      loading: true,
      limit: 8,
      currentTurn: null
    }
  },
  computed: {
    ...mapGetters({
      turns: TURNS,
      sections: SECTIONS,
      premiseTypes: PREMISE_TYPE_MAP,
      statusList: PREMISE_STATUS,
      contacts: CONTACTS
    }),
    currentSection () {
      return this.sections.find(section => {
        return section.turn._id === this.currentTurn?._id
      })
    },
    angle () {
      return this.currentSection?.angle
    },
    turnsFiltered () {
      return this.turns.filter(turn => {
        return turn.premise.some(premise => premise._type === this.premiseTypes[this.premiseType]._id)
      })
    },
    currentFloor () {
      return this.currentSection?.floor.find(floor => {
        return floor.premise.some(premise => premise._type === this.premiseTypes[this.premiseType]._id)
      })
    },
    crumbs () {
      const crumbsMap = {
        commerce: {
          path: '/commerce/',
          title: 'Коммерция'
        },
        parking: {
          path: '/parking/',
          title: 'Паркинг'
        },
        storerooms: {
          path: '/storerooms/',
          title: 'Кладовые'
        }
      }
      return [
        crumbsMap[this.premiseType]
      ]
    },
    freePremises () {
      return this.premises.filter(premise => premise.turn._id === this.currentTurn?._id && premise._status._name === 'free')
    },
    currentTurnPremises () {
      return this.premises.filter(premise => {
        return premise.turn._id === this.currentTurn?._id
      })
    },
    title () {
      const titleMap = {
        commerce: 'Коммерческая недвижимость',
        parking: 'Паркинг',
        storerooms: 'Кладовые'
      }
      return titleMap[this.premiseType]
    },
    resultTitle () {
      const titleMap = {
        commerce: 'Свободные помещения',
        parking: 'Свободные места',
        storerooms: 'Свободные кладовые'
      }
      return titleMap[this.premiseType]
    },
    noFoundTitle () {
      const titleMap = {
        commerce: 'Нет свободных помещений',
        parking: 'Нет свободный мест',
        storerooms: 'Нет свободных кладовых'
      }
      return titleMap[this.premiseType]
    },
    infoTitle () {
      const titleMap = {
        commerce: `${this.currentFloor?.title} этаж`,
        default: 'Описание'
      }
      return titleMap[this.premiseType] || titleMap.default
    },
    infoText () {
      const useVisualDesc = [
        'parking',
        'storerooms'
      ]
      return useVisualDesc.includes(this.premiseType) && this.currentTurn?.optionalProps.visualDesc
    },
    formDesc () {
      const [office] = this.contacts.offices
      const [phone] = office.phone
      const descMap = {
        commerce: `<p>По вопросам покупки коммерческих помещений звоните по телефону
                  <a class="link" href="tel: ${phone}">${phone}</a>
                  <p>Или оставьте заявку</p>`,
        parking: `<p>По вопросам покупки парковочных мест звоните по телефону
                  <a class="link" href="tel: ${phone}">${phone}</a>
                  <p>Или оставьте заявку</p>`,
        storerooms: `<p>По вопросам покупки кладовых звоните по телефону
                      <a class="link" href="tel: ${phone}">${phone}</a>
                      <p>Или оставьте заявку</p>`
      }
      return descMap[this.premiseType]
    }
  },
  watch: {
    '$route.query.turnId' (newTurnId, oldTurnId) {
      if (newTurnId !== oldTurnId || !newTurnId) {
        const turnId = newTurnId || oldTurnId
        const turn = this.turnsFiltered.find(turn => turn._id === turnId)
        this.setCurrentTurn(turn)
      }
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    clientMounted () {
      this.setDefaultTurn()
      this.getPremises()
    },
    async getPremises () {
      const params = {
        statusId: this.statusList.map(status => status._id),
        viewId: [this.premiseTypes[this.premiseType]._id]
      }
      const { list } = await CatalogService.getPremises(params)
      this.premises = list
      this.loading = false
    },
    setDefaultTurn () {
      const { turnId } = this.$route.query
      const defaultTurnTabIndexMap = {
        parking: 1,
        default: 0
      }
      const defaultTabIndex = defaultTurnTabIndexMap[this.premiseType] || defaultTurnTabIndexMap.default
      const turn = this.turnsFiltered.find(turn => turn._id === turnId) || this.turnsFiltered[defaultTabIndex]
      this.setCurrentTurn(turn)
    },
    setCurrentTurn (turn) {
      this.currentTurn = turn
      this.syncRouteTurnId(turn)
    },
    syncRouteTurnId (turn) {
      const { turnId } = this.$route.query
      if (turnId !== turn._id) {
        this.$router.replace({ query: { turnId: turn._id } })
      }
    },
    handlePremiseClick (premise) {
      const price = getPropFromArray(premise.price, 'rub', 'currency', 'value')
      const titleMap = {
        parking: `Помещение ${toNumber(premise.number)}`,
        storerooms: `Кладовая ${toNumber(premise.number)}`
      }
      const title = titleMap[this.premiseType]
      this.setModal({
        type: CALLBACK,
        data: {
          fields: {
            flatId: premise._id
          },
          formType: FORM_RESERVE,
          title: 'Оставить заявку',
          desc: getPremiseDescTemplate({
            title,
            area: premise.area,
            price
          })
        }
      })
    },
    goToFloor (floor) {
      this.$router.push(floor.url)
    }
  }
}
</script>

<style lang="postcss">
  .premise-choose_no-flats {
    @media (--min-tablet) {
      display: flex;
      gap: 82px;
    }
  }
  .premise-choose_no-flats_image {
    width: 460px;
    margin: 0 auto;
    display: block;
    @media (--min-tablet) {
      margin: 0;
    }
  }
  .premise-choose_select {
    width: auto;
    display: inline-block;
    padding-right: 20px;
    margin-bottom: 38px;
    @media (--min-phone) {
      margin-bottom: 25px;
    }
    @media (--min-tablet) {
      margin-bottom: 40px;
    }
  }
  .premise-choose_title {
    margin: 0;
  }
  .premise-choose_tabs {
    margin-bottom: 24px;
  }
  .premise-choose_info-text {
    margin: 0;
  }
</style>
