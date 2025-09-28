<script>
import VTabs from '@phoenix-cg/v-tabs'
import '@phoenix-cg/v-tabs/dist/v-tabs.css'
export default {
  extends: VTabs
}
</script>

<style lang="postcss">
  .v-tabs {
    overflow-x: auto;
    &.__wide {
      width: 100%;
      & .v-tabs_tab {
        flex-grow: 1;
        text-align: center;
      }
    }
    &.__small {
      & .v-tabs_tab {
        background: transparent;
        color: var(--c-blue-60);
        font-size: 14px;
        font-weight: var(--w-medium);
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 1rem;
        &:before {
          content: '';
          display: inline-block;
          width: 4px;
          height: 4px;
          background: currentColor;

        }
        &.__active {
          color: var(--c-main-blue);
        }
      }
    }
    &.__colored {
      & .v-tabs_tab {
        &:not(.__active) {
          background: var(--c-bg-blue);
        }
      }
    }
    &.__center {
      & .v-tabs_inner {
        justify-content: center;
      }
    }
  }
  .v-tabs_tab {
    color: var(--c-main-blue);
    background: var(--c-white);
    padding: .6rem 1rem;
    transition: color .3s ease-in-out;
    text-align: center;
    margin-right: 0.1rem;
    &.__active {
        background: var(--c-main-orange);
    }
  }
</style>
