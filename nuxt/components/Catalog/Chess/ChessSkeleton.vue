<template>
  <div class="v-chess v-chess-container_chess __skeleton">
    <div class="v-chess_wrap">
      <div class="v-chess_floors">
        <div class="v-chess_floors_title v-chess_label skeleton __contrast" />
        <div
          v-for="index in 10"
          :key="index"
          class="v-chess-flat __floor"
        >
          <div class="v-chess_flat_floor skeleton __contrast" />
        </div>
      </div>
      <div class="v-chess_scroll-wrap">
        <div class="v-chess_scroll">
          <div class="v-chess_sections __global-floors">
            <div class="v-chess_section">
              <div class="v-chess-section_content">
                <div
                  v-for="index in 10"
                  :key="index"
                  class="v-chess-sec_floor"
                >
                  <div
                    v-for="flatIndex in 10"
                    :key="flatIndex"
                    class="v-chess-flat __free"
                  >
                    <div class="v_chess_cell-slot">
                      <div class="v-chess-cell_head">
                        <p class="v-chess-cell_room __bold skeleton" />
                        <p class="v-chess-cell_num small-text skeleton __contrast" />
                      </div>
                      <div class="v-chess-cell_info">
                        <p class="v-chess-cell_area small-text __medium skeleton __contrast" />
                        <div class="v-chess-cell_price skeleton" />
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {

}
</script>

<style>

</style>
