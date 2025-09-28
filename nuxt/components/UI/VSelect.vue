<script>
import Multiselect from 'vue-multiselect'
export default {
  extends: Multiselect,
  props: {
    showLabels: {
      type: Boolean,
      default: false
    },
    searchable: {
      type: Boolean,
      default: false
    },
    allowEmpty: {
      type: Boolean,
      default: false
    },
    trackBy: {
      type: String,
      default: '_id'
    },
    maxHeight: {
      type: Number,
      default: 200
    },
    label: {
      type: String,
      default: 'title'
    },
    hideSelected: {
      type: Boolean,
      default: true
    }
  }
}
</script>

<style lang="postcss">
  .multiselect {
    z-index: var(--z-content-1);
    &.multiselect--active {
      z-index: var(--z-content-2);
      & .multiselect__select {
        transform: rotate(90deg);
      }
    }
    & .multiselect__tags {
      background: var(--c-blue-95);
      border-radius: 0;
      border: none;
      min-height: 46px;
      padding: 0 10px;
      display: flex;
      align-items: center;
      cursor: pointer;
    }
    & .multiselect__single {
      background: transparent;
      padding: 0;
      margin: 0;
      font-size: 1.4rem;
      font-weight: var(--w-medium);
      color: var(--c-white);
    }
    & .multiselect__select {
      width: 24px;
      height: 24px;
      top: 11px;
      right: 10px;
      &:before {
        right: 1px;
        top: 12px;
        border-color: var(--c-white) transparent transparent;
        opacity: 0.4;
      }
    }
    & .multiselect__content-wrapper {
      border: none;
      background: var(--c-blue-95);
      color: var(--c-white);
      border-radius: 0;
      box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.25);
    }
    & .multiselect__option {
      font-size: 1.4rem;
      font-weight: var(--w-medium);
      padding: 0 10px;
      line-height: 38px;
      &.multiselect__option--highlight {
        background: var(--c-main-blue);
      }
    }
    &.__light {
      & .multiselect__tags {
        background: var(--c-white);
      }
      & .multiselect__single {
        color: var(--c-main-blue);
      }
      & .multiselect__select {
        &:before {
          border-color: var(--c-main-blue) transparent transparent;
        }
      }
      & .multiselect__content-wrapper {
        background: var(--c-white);
        color: var(--c-main-blue);
      }
      & .multiselect__option {
        &.multiselect__option--highlight {
          background: var(--c-bg-blue);
          color: var(--c-main-blue);
        }
      }
    }
    &.__big {
      border-bottom: 1px solid var(--c-main-blue);
      & .multiselect__select {
        width: 32px;
        height: 32px;
        top: 6px;
        right: 0;
        &:before {
          border-width: 6px 6px 0;
          right: 0px;
          top: 18px;
          border-color: var(--c-main-blue) transparent transparent;
          opacity: 1;
        }
      }
    }
    &.__small {
      min-height: 24px;
      border-bottom: 1px solid var(--c-main-blue);
      & .multiselect__tags {
        min-height: 24px;
        padding: 0;
      }
      & .multiselect__select {
        top: 0;
        right: 0;
      }
    }
  }
</style>
