<template>
  <modal :type="callback" :close-button-outside="false">
    <div class="form-modal_wrap">
      <h3 v-if="title" v-html="title" />
      <div
        v-if="desc"
        class="form-modal_desc user-text __compact"
        v-html="desc"
      />
      <form-basic
        class="form-modal_form"
        :type="formType"
        :additional-fields="fields"
      >
        <template v-if="showMessageInput" #inputs="{ handleInput, form, initInput }">
          <v-input
            placeholder="Ваш вопрос..."
            legend="Вопрос"
            name="comment"
            textarea
            :value="form.comment"
            @input="handleInput"
            @init="initInput"
          />
        </template>
      </form-basic>
      <div class="form-modal_agreement small-text">
        Нажимая на кнопку Вы соглашаетесь с
        <a
          :href="links.politics"
          target="_blank"
          class="link small-text __bold"
        >политикой конфиденциальности</a>
      </div>
    </div>
  </modal>
</template>

<script>
import { mapGetters } from 'vuex'
import { Modal, VInput } from '@/components/UI'
import { CALLBACK } from '@/store/Modal/types'
import { LINKS, MODAL_DATA } from '@/store/getters'
import FormBasic from '@/components/Form/FormBasic'
import { FORM_BUY } from '@/store/Form/types'

export default {
  components: {
    Modal,
    FormBasic,
    VInput
  },
  data () {
    return {
      callback: CALLBACK,
      defaultTitle: 'Заказать звонок',
      defaultDesc: '<p>Подробно расскажем о домах, вариантах планировок, рассчитаем стоимость ипотеки, подготовим индивидуальное предложение!</p>',
      defaultFormType: FORM_BUY
    }
  },
  computed: {
    ...mapGetters({
      modalData: MODAL_DATA,
      links: LINKS
    }),
    title () {
      return this.modalData?.title || this.defaultTitle
    },
    desc () {
      return this.modalData?.desc || this.defaultDesc
    },
    formType () {
      return this.modalData?.formType || this.defaultFormType
    },
    fields () {
      return this.modalData?.fields || {}
    },
    showMessageInput () {
      return this.modalData?.showMessageInput
    }
  }
}
</script>

<style lang="postcss">
  .form-modal_wrap {
    width: 400px;
    max-width: 100%;
    padding: 24px;
    background: var(--c-white);
    @media (--min-tablet) {
      padding: 40px;
    }
  }
  .form-modal_desc {
    margin-bottom: 24px;
  }
  .form-modal_agreement {
    color: var(--c-blue-60);
  }
  .form-modal_form {
    margin-bottom: 16px;
  }
</style>
