<template>
  <div class="factoids">
    <div class="factoids_list">
      <div
        v-for="item in list"
        :key="item.id"
        class="factoids_item"
        :class="{ __light: light }"
      >
        <img class="factoids_icon" :src="item.icon">
        <h3>
          {{ item.title }}
        </h3>
        <div class="user-text" v-html="item.text" />
      </div>
    </div>
  </div>
</template>

<script>
export default {
  props: {
    list: Array,
    light: Boolean
  }
}
</script>

<style lang="postcss">
.factoids_list {
  display: flex;
  flex-direction: column;
  gap: 20px 40px;
  @media (--min-phone) {
    flex-direction: row;
    flex-wrap: wrap;
  }
}
.factoids_item {
  background: var(--c-bg-blue);
  outline: 1px solid var(--c-blue-20);
  outline-offset: -8px;
  padding: 20px 20px 60px;
  width: 100%;
  &.__light {
    background: var(--c-white);
  }
  @media (--min-phone) {
    width: calc(50% - 20px);
  }
  @media (--min-tablet) {
    width: calc(100% / 3 - 27px);
  }
}
.factoids_icon {
  width: 40px;
  height: 40px;
  margin-bottom: 2.4rem;
}
</style>
