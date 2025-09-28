<template>
  <form
    class="v-form"
    @submit.prevent="submit"
  >
    <slot
      name="inputs"
      v-bind="{
        handleInput,
        form: context.form,
        initInput,
        validity: context.validity
      }"
    />
    <input
      type="hidden"
      name="text"
      :value="context.form.text"
      @input="handleInput({ value: $event, name: 'next', validity: true })"
    >
    <v-button
      class="v-form_submit"
      :disabled="state.matches('submitting')"
      :class="{ __invalid: state.matches('submitting') }"
      orange
      full
      hover="blue"
    >
      <slot name="send-button-text">
        {{ state.matches('submitting') ? 'Отправка' : 'Отправить' }}
      </slot>
    </v-button>
  </form>
</template>

<script>
import { interpret, createMachine } from 'xstate'
import { formMachine } from './formMachine'
import { jsonToFormData } from '@/utils'
import { FORM_BUY } from '@/store/Form/types'

export default {
  props: {
    type: {
      type: String,
      default: FORM_BUY
    },
    additionalFields: {
      type: Object,
      default: () => ({})
    },
    submitEvent: {
      type: Function,
      default: () => {}
    },
    formId: {
      type: String
    }
  },
  data () {
    return {
      formMachine: null,
      state: null,
      context: null
    }
  },
  created () {
    const machineConfig = {
      id: this.formId,
      submit: this.submitEvent
    }
    const currentFormMachine = createMachine(...formMachine(machineConfig))
    this.formMachine = interpret(currentFormMachine)
    this.state = this.formMachine.initialState
    this.context = this.formMachine.context
    this.formMachine
      .onTransition(state => {
        this.state = state
        this.context = state.context
      })
      .start()
  },
  destroyed () {
    this.formMachine.stop()
  },
  methods: {
    initInput (payload) {
      this.formMachine.send('INIT_INPUT', payload)
    },
    handleInput (payload) {
      this.formMachine.send('INPUT', payload)
    },
    buildFormData () {
      const form = { ...this.additionalFields, ...this.context.form, type: this.type }
      const formData = jsonToFormData(form)
      return formData
    },
    submit () {
      const formData = this.buildFormData()
      this.formMachine.send('VALIDATE')
      this.formMachine.send('SEND_FORM', { formData })
    }
  }
}
</script>

<style lang="postcss">
.v-form_submit {
  &.__invalid {
    cursor: not-allowed;
  }
}
</style>
