<template>
  <wrapper class="v-error">
    <div class="v-error_content">
      <h1 class="v-error_title __big">
        {{ statusCode }}
      </h1>
      <h3 class="v-error_subtitle">
        Ошибка
      </h3>
      <p class="v-error_text">
        {{ text }}
      </p>
      <v-button
        orange
        hover="white"
        class="v-error_button"
        href="/"
      >
        Перейти на главную
      </v-button>
    </div>
  </wrapper>
</template>

<script>
export default {
  props: {
    statusCode: {
      type: [Number, String]
    }
  },
  computed: {
    text () {
      const textMap = {
        404: 'Кажется что-то пошло не так! Страница, которую вы запрашиваете, не существует. Возможно она устарела, была удалена, или был введен неверный адрес в адресной строке.',
        403: 'Вы запросили страницу, доступ к которой ограничен специальными правами. Возможно, это закрытая группа или личные файлы пользователя.',
        default: 'Кажется что-то пошло не так!'
      }
      return textMap[this.statusCode] || textMap.default
    }
  }
}
</script>

<style lang="postcss">
  .v-error {
    display: flex;
    justify-content: center;
    text-align: center;
  }
  .v-error_text {
    max-width: 470px;
  }
  .v-error_content {
    padding-top: 80px;
    @media (--min-tablet) {
      padding-top: 170px;
    }
  }
  .v-error_text {
    margin-bottom: 24px;
  }
</style>
