<template>
  <div
    v-if="angle && !skeleton"
    class="compass"
    :class="{ __frame: frame }"
  >
    <div
      class="compass_content"
      :style="`transform:rotate(${angle}deg)`"
    >
      <img
        loading="lazy"
        src="@/assets/images/compass.svg"
        class="compass-icon"
      >
      <div class="compass_labels">
        <span
          class="compass_label small-text"
          :style="`transform:rotate(${-angle}deg)`"
        >
          <span>З</span>
        </span>
        <span
          class="compass_label small-text"
          :style="`transform:rotate(${-angle}deg)`"
        >
          <span>С</span>
        </span>
        <span
          class="compass_label small-text"
          :style="`transform:rotate(${-angle}deg)`"
        >
          <span>В</span>
        </span>
        <span
          class="compass_label small-text"
          :style="`transform:rotate(${-angle}deg)`"
        >
          <span>Ю</span>
        </span>
      </div>
    </div>
  </div>
  <div v-else-if="skeleton" class="compass skeleton" />
</template>

<script>
export default {
  props: {
    angle: { type: [Number, String], default: '0' },
    light: {
      type: Boolean
    },
    frame: {
      type: Boolean
    },
    skeleton: {
      type: Boolean
    }
  }
}
</script>

<style lang="postcss">
.compass {
  position: relative;
  display: flex;
  justify-content: center;
  align-items: center;
  width: 70px;
  height: 70px;
  flex-shrink: 0;
  transition: all 0.2s ease;
  color: var(--c-main-blue);
  &:not(.skeleton) {
    background: var(--c-white);
  }
  &.__frame {
    border: 1px solid var(--c-blue-20);
  }
}
.compass-icon {
  width: 19px;
  height: 26px;
}
.compass_labels {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  color: currentColor;
}
.compass_label {
  position: absolute;
  font-weight: var(--w-medium);
  &:nth-child(1) {
    top: 50%;
    left: 1px;
  }
  &:nth-child(2) {
    left: 50%;
    top: 5px;
  }
  &:nth-child(3) {
    right: 1px;
    top: 51%;
  }
  &:nth-child(4) {
    left: 50%;
    bottom: 5px;
  }
  & span {
    position: absolute;
    top: 0;
    left: 0;
    transform: translate(-50%, -50%);
  }
}
.compass_content {
  display: flex;
  justify-content: center;
  align-items: center;
  width: 55px;
  height: 55px;
}
</style>
