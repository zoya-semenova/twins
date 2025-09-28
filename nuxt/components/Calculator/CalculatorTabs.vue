<template>
  <div
    v-if="list"
    ref="container"
    class="calculator-tabs"
  >
    <tabs
      class="calculator-tabs_tabs"
      :value="currentTab"
      :list="list"
      track-by="_id"
      @input="setCurrentTab"
    >
      <template #single-tab="{ tab }">
        <div class="calculator-tabs_tab">
          <p>
            {{ tab.title }}
          </p>
          <div
            v-if="tab.desc"
            class="calculator-tabs_tab-question"
            @mouseenter="handleMousenter($event, tab)"
            @mouseleave="handleMouseleave"
          >
            <question-icon />
          </div>
        </div>
      </template>
    </tabs>
    <fade-transition>
      <div
        v-if="currentTooltip && tooltipPosition"
        class="calculator-tabs_tab-tooltip"
        :style="tooltipPosition"
        v-html="currentTooltip.desc"
      />
    </fade-transition>
    <div
      v-for="tab in list"
      :key="tab._id"
      :ref="`tooltipOffscreen-${tab._id}`"
      class="calculator-tabs_tab-tooltip __offscreen"
      v-html="tab.desc"
    />
  </div>
  <div v-else class="calculator-tabs">
    <tabs
      key="2"
      :list="tabsSkeleton"
      class="calculator-tabs_tabs"
    >
      <template #single-tab>
        <div class="calculator-tabs_tab skeleton __contrast" />
      </template>
    </tabs>
  </div>
</template>

<script>
import { FadeTransition } from 'vue2-transitions'
import QuestionIcon from '@/assets/svg/question.svg?inline'
export default {
  components: {
    QuestionIcon,
    FadeTransition
  },
  props: {
    list: Array
  },
  data () {
    return {
      currentTab: null,
      currentTooltip: null,
      tooltipPosition: null,
      tabsSkeleton: [
        { id: 'skel-1' },
        { id: 'skel-2' },
        { id: 'skel-3' },
        { id: 'skel-4' }
      ]
    }
  },
  methods: {
    setCurrentTab (tab) {
      this.currentTab = tab
      this.$emit('change-tab', this.currentTab)
    },
    handleMousenter ({ target }, data) {
      this.currentTooltip = data

      const {
        top: topContainer,
        left: leftContainer
      } = this.$refs.container.getBoundingClientRect()
      const {
        top: topTarget,
        left: leftTarget,
        width: widthTarget
      } = target.getBoundingClientRect()
      const {
        height: heightTooltip,
        width: widthTooltip
      } = this.$refs[`tooltipOffscreen-${data._id}`][0].getBoundingClientRect()
      const offset = 14

      const top = topTarget - topContainer - heightTooltip - offset
      const left = leftTarget - leftContainer - (widthTooltip / 2) + (widthTarget / 2)

      this.tooltipPosition = { top: `${top}px`, left: `${left}px` }
    },
    handleMouseleave () {
      setTimeout(() => {
        this.currentTooltip = null
      }, 100)
    }
  }
}
</script>

<style lang="postcss">
.calculator-tabs_tabs {
  margin-bottom: 2rem;
  padding: 0 0 0 2rem;
  margin: 0 -2rem 2rem;
  & .v-tabs_inner {
    gap: 1px;
  }
  & .v-tabs_tab._disabled {
    opacity: 0.4;
    pointer-events: none;
  }
  @media (--min-tablet) {
    padding: 0;
    margin: 0 0 2rem;
  }
}
.calculator-tabs_tab {
  display: flex;
  align-items: center;
  gap: 4px;
  white-space: nowrap;
  &.skeleton {
    width: 100px;
    height: 22px;
  }
}
.calculator-tabs_tab-question {
  position: relative;
  display: none;
  width: 18px;
  height: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  background: var(--c-bg-blue);
  transition: background .123s ease-in;
  &:hover {
    background: var(--c-main-orange);
  }
  @media (--min-tablet) {
    display: flex;
  }
}
.calculator-tabs_tab-tooltip {
  position: absolute;
  padding: 1rem;
  background: var(--c-dark-blue);
  color: var(--c-white);
  max-width: 340px;
  &:before {
    content: '';
    position: absolute;
    left: 50%;
    bottom: -9px;
    transform: translateX(-50%);
    width: 0;
    height: 0;
    border-style: solid;
    border-width: 9px 9px 0 9px;
    border-color: var(--c-dark-blue) transparent transparent transparent;
  }
  &.__offscreen {
    top: 0;
    left: 0;
    opacity: 0;
    visibility: hidden;
    pointer-events: none;
  }
}
</style>
