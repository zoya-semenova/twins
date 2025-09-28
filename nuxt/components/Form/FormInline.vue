<template>
  <div class="v-form-inline" :class="{ __dark: dark }">
    <div class="v-form-inline_content">
      <div class="v-form-inline_text">
        <slot name="title">
          <h3 v-html="title" />
        </slot>
        <slot name="desc">
          <p v-html="desc" />
        </slot>
      </div>
      <form-basic
        :additional-fields="additionalFields"
        :type="type"
        class="v-form-inline_form"
        :white="dark"
      >
        <template #inputs="{ handleInput, form, initInput, validity }">
          <slot
            name="inputs"
            v-bind="{
              handleInput,
              form: form,
              initInput,
              validity: validity
            }"
          />
        </template>
      </form-basic>
    </div>
    <div class="v-form-inline_agreement small-text">
      Нажимая на кнопку Вы соглашаетесь с
      <a
        :href="links.politics"
        target="_blank"
        class="link small-text __bold"
      >политикой конфиденциальности</a>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import FormBasic from './FormBasic'
import { LINKS } from '@/store/getters'
import { FORM_BUY } from '@/store/Form/types'

export default {
  components: {
    FormBasic
  },
  props: {
    additionalFields: {
      type: Object,
      default: () => ({})
    },
    type: {
      type: String,
      default: FORM_BUY
    },
    title: {
      type: String,
      default: 'Оставьте заявку'
    },
    desc: {
      type: String,
      default: 'Подробно расскажем о домах, вариантах планировок, рассчитаем стоимость ипотеки, подготовим индивидуальное предложение!'
    },
    dark: {
      type: Boolean
    }
  },
  computed: {
    ...mapGetters({
      links: LINKS
    })
  }
}
</script>

<style lang="postcss">
.v-form-inline {
  color: var(--c-blue-95);
  padding: 4rem 2rem;
  width: 100%;
  background: var(--c-white);
  flex-shrink: 0;
  @media (--min-phone) {
    padding: 4rem;
    width: 420px;
  }
  &.__dark {
    color: var(--c-white);
    background: var(--c-main-blue);
    padding: 28px;
    @media (--min-phone) {
      width: 325px;
    }
  }
}
.v-form-inline_text {
  margin-bottom: 2.4rem;
  & .link {
    white-space: nowrap;
  }
}
.v-form-inline_agreement {
  padding-top: 1.6rem;
  & a {
    text-decoration: none;
    color: var(--c-blue-60);
    &:hover {
      color: var(--c-main-blue);
    }
  }
}
</style>
