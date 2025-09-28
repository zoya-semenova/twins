import { getPropFromArray } from '@phoenix-cg/utils'
import { mapGetters } from 'vuex'
import { PREMISE_TYPE } from '@/store/getters'

export const floorProps = {
  computed: {
    ...mapGetters({
      premiseTypes: PREMISE_TYPE
    })
  },
  methods: {
    getFloorNum (floor) {
      return Number(floor.title)
    },
    getFloorPremises (floor) {
      const [premises] = floor.premise
      return premises
    },
    getFloorPremiseType (floor) {
      const premises = this.getFloorPremises(floor)
      return getPropFromArray(this.premiseTypes, premises._type, '_id', '_name')
    },
    getFloorPremiseList (floor) {
      const floorPremiseType = this.getFloorPremiseType(floor)
      const premises = this.getFloorPremises(floor)
      return premises.list.map(premise => {
        const title = floorPremiseType === 'flat' ? premise.room : null
        return {
          ...premise,
          title
        }
      }).sort((premiseA, premiseB) => {
        return premiseB.room ? premiseB.room - premiseA.room : true
      })
    },
    getMinPrice (premise) {
      const price = getPropFromArray(premise.price, 'rub', 'currency', 'value').min
      return price
    }
  }
}
