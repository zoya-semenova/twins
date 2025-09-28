<template>
  <v-form
    :type="type"
    :additional-fields="additionalFields"
    class="v-form-basic"
    :submit-event="handleSubmit"
    form-id="form-basic"
  >
    <template #inputs="{ handleInput, form, initInput, validity }">
      <div class="v-form-basic_inputs">
        <v-input
          :white="white"
          :dark="dark"
          :validity="validity.name"
          placeholder="Имя"
          legend="Имя"
          name="name"
          :value="form.name"
          @input="handleInput"
          @init="initInput"
        />
        <v-input
          :white="white"
          mask="+7 (###) ###-##-##"
          :dark="dark"
          :validate="validatePhone"
          :validity="validity.phone"
          placeholder="Телефон"
          legend="Телефон"
          name="phone"
          :value="form.phone"
          error-message="Неправильно заполнен номер"
          @input="handleInput"
          @init="initInput"
        />
        <slot
          name="inputs"
          v-bind="{
            handleInput,
            form: form,
            initInput,
            validity: validity
          }"
        />
      </div>
    </template>
  </v-form>
</template>

<script>
import { mapMutations } from 'vuex'
import VForm from './VForm'
import { validatePhone } from './validators'
import { VInput } from '@/components/UI'
import FeedbackService from '@/services/Feedback/Feedback.service'
import { SET_MODAL } from '@/store/mutations'
import { SUCCESS } from '@/store/Modal/types'
import { FORM_BUY } from '@/store/Form/types'

export default {
  components: {
    VInput,
    VForm
  },
  props: {
    type: {
      type: String,
      default: FORM_BUY
    },
    dark: {
      type: Boolean,
      default: false
    },
    additionalFields: {
      type: Object,
      default: () => ({})
    },
    white: {
      type: Boolean
    }
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    validatePhone,
    async handleSubmit (ctx, { formData }) {
      try {
        await FeedbackService.sendFeedback(formData)
        this.setModal({ type: SUCCESS })
      } catch (e) {
        throw new Error(e)
      }
    }
  }
}
</script>

<style lang="postcss">
  .v-form-basic_inputs {
    display: flex;
    flex-direction: column;
    gap: 24px;
    margin-bottom: 40px;
  }
</style>
