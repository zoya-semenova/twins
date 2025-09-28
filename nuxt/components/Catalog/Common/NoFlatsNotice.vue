<template>
  <div class="no-flats-notice">
    <div class="no-flats-notice_desc">
      <slot name="title" />
      <p>
        <slot name="desc">
          На данном этаже нет свободных квартир, выберите<br>
          другой или позвоните  нам по телефону:<br>
        </slot>
        <a
          href="tel: +7 (922) 127-30-53"
          class="link"
        >+7 (922) 127-30-53</a>
      </p>
    </div>
    <img
      loading="lazy"
      class="no-flats-notice_image"
      src="@/assets/images/no-flats-placeholder.svg"
    >
  </div>
</template>

<script>
export default {

}
</script>

<style lang="postcss">
 .no-flats-notice {
    @media (--min-tablet) {
      display: flex;
      gap: 82px;
    }
  }
  .no-flats-notice_image {
    width: 460px;
    margin: 0 auto;
    display: block;
    @media (--min-tablet) {
      margin: 0;
    }
  }
</style>
