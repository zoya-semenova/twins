<template>
  <div class="offline page bg-main-blue">
    <wrapper class="offline_content">
      <div class="offline_content_wrap">
        <h1 class="__big offline_title">
          Offline
        </h1>
        <p>
          Cоединение с интернетом прервано.<br>
          Пожалуйста, проверьте соединение с интернетом.
        </p>
      </div>
    </wrapper>
  </div>
</template>

<script>
export default {
}
</script>

<style lang="postcss">
  .offline_title {
    text-transform: uppercase;
  }
  .offline_content {
    padding-top: 180px;
    display: flex;
    justify-content: center;
    text-align: center;
  }
</style>
