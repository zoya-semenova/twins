<template>
  <modal :type="flatCard">
    <premise-card
      v-if="modalData"
      :premise="modalData.premise"
      alt-view
    />
  </modal>
</template>

<script>
import { mapGetters } from 'vuex'
import { PREMISE_CARD } from '@/store/Modal/types'
import { Modal } from '@/components/UI'
import PremiseCard from '@/components/Catalog/Common/PremiseCard/PremiseCard'
import { MODAL_TYPE, MODAL_DATA } from '@/store/getters'
export default {
  components: {
    Modal,
    PremiseCard
  },
  computed: {
    ...mapGetters({
      modalType: MODAL_TYPE,
      modalData: MODAL_DATA
    }),
    flatCard () {
      return PREMISE_CARD
    }
  }
}
</script>
