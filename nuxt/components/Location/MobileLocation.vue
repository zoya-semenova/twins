<template>
  <div class="mobile-location">
    <wrapper>
      <h2>ЖК «Твинс» находится в жилом районе «Изумрудный бор»</h2>
      <h3>ЖК "Твинс" - стильная новостройка рядом с проспектом Космонавтов в микрорайоне Эльмаш</h3>
      <img src="@/assets/images/location-mobile.webp">
    </wrapper>
  </div>
</template>

<script>
export default {
  name: 'MobileLocation'
}
</script>

<style lang="postcss">
  .mobile-location {
    padding: 4rem 0;
    display: block;
    & h3 {
      color: var(--c-main-orange);
    }
    & img {
      width: 100%;
    }
    @media (--min-tablet) {
      display: none;
    }
  }
</style>
