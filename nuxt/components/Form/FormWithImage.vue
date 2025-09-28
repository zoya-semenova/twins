<template>
  <div class="form-with-image">
    <div class="form-with-image_img">
      <img loading="lazy" src="@/assets/images/form-complex.webp">
    </div>
    <form-inline class="form-with-image_form" />
  </div>
</template>

<script>
import FormInline from './FormInline'
export default {
  components: {
    FormInline
  }
}
</script>

<style lang="postcss">
.form-with-image {
  width: 100%;
  @media (--min-phone) {
    display: flex;
    align-items: stretch;
    gap: 20px;
    padding: 0 2rem 8rem;
  }
  @media (--min-tablet) {
    gap: 40px;
    padding: 0 2rem 20rem;
  }
  @media (--min-desktop) {
    padding: 0 0 20rem;
    width: 1100px;
    margin: 0 auto;
  }
  @media (--min-desktop-lg) {
    width: 1420px;
  }
}
.form-with-image_img {
  display: none;
  & img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }
  @media (--min-phone) {
    display: block;
  }
}
.form-with-image_form {
  @media (--min-phone) {
    min-width: 420px;
  }
}
</style>
