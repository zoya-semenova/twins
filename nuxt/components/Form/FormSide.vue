<template>
  <form-inline class="form-side" dark>
    <template #title>
      <slot name="title">
        <span />
      </slot>
    </template>
    <template #desc>
      <slot name="desc" />
    </template>
    <template #inputs="{ handleInput, form, initInput }">
      <v-input
        placeholder="Ваш вопрос..."
        legend="Вопрос"
        name="comment"
        textarea
        white
        :value="form.comment"
        @input="handleInput"
        @init="initInput"
      />
    </template>
  </form-inline>
</template>

<script>
import FormInline from './FormInline'
import { VInput } from '@/components/UI'
export default {
  components: {
    FormInline,
    VInput
  }
}
</script>

<style lang="postcss">
  .form-side {
    & .link {
      color: var(--c-blue-20);
      &:hover {
        color: var(--c-main-orange);
      }
    }
  }
</style>
