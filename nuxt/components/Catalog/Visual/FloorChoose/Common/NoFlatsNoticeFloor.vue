<template>
  <div class="no-flats-notice-floor_wrap">
    <div class="no-flats-notice-floor">
      <h5 class="no-flats-notice-floor_title">
        <slot name="title">
          0 квартир
        </slot>
      </h5>
      <p class="no-flats-notice-floor_desc">
        <slot name="desc">
          В ЖК «Твинс» не осталось свободных квартир
        </slot>
      </p>
    </div>
  </div>
</template>

<style lang="postcss">
  .no-flats-notice-floor {
    padding: 28px;
    position: relative;
    display: inline-block;
    background: var(--c-white);
    &:before {
      content: '';
      display: block;
      position: absolute;
      left: 8px;
      top: 8px;
      right: 8px;
      bottom: 8px;
      border: 1px solid var(--c-blue-20);
      pointer-events: none;
    }
  }
  .no-flats-notice-floor_title {
    margin-bottom: 16px;
  }
</style>
