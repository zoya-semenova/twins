<template>
  <modal
    :type="modalType"
    modal-class-name="form-success-modal"
    :close-button-outside="false"
    @mounted="handleMounted"
  >
    <div class="form-success-modal_content">
      <h3 class="form-success-modal_title">
        Ваша заявка успешно<br>отправлена
      </h3>
      <p class="form-success-modal_text">
        Наш менеджер свяжется с вами в ближайшее время.
      </p>
    </div>
  </modal>
</template>

<script>
import { mapMutations } from 'vuex'
import { Modal } from '@/components/UI'
import { SUCCESS } from '@/store/Modal/types'
import { RESET_MODAL } from '@/store/mutations'

export default {
  components: {
    Modal
  },
  data () {
    return {
      modalType: SUCCESS,
      closeTimeout: 2000
    }
  },
  methods: {
    ...mapMutations({
      resetModal: RESET_MODAL
    }),
    handleMounted () {
      setTimeout(this.resetModal, this.closeTimeout)
    }
  }
}
</script>

<style lang="postcss">
  .form-success-modal {
    & .v-modal-body_close {
      display: none;
    }
  }
  .form-success-modal_content {
    width: 400px;
    max-width: 100%;
    padding: 40px;
    background: var(--c-white);
  }
</style>
