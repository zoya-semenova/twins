<template>
  <modal
    v-if="modalData"
    :type="imgModal"
    stretch
    :modal-class-name="'media-modal'"
  >
    <div class="media-modal_wrap">
      <img
        v-if="modalData.img"
        loading="lazy"
        class="media-modal_img"
        :src="modalData.img"
      >
      <iframe
        :src="`https://www.youtube.com/embed/${modalData.video}`"
        loading="lazy"
        frameborder="0"
        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
        allowfullscreen
      />
    </div>
  </modal>
</template>

<script>
import { mapGetters } from 'vuex'
import { Modal } from '@/components/UI'
import { MEDIA_MODAL } from '@/store/Modal/types'
import { MODAL_DATA } from '@/store/getters'

export default {
  components: {
    Modal
  },
  data () {
    return {
      imgModal: MEDIA_MODAL
    }
  },
  computed: {
    ...mapGetters({
      modalData: MODAL_DATA
    })
  }
}
</script>

<style lang="postcss">
  .media-modal {
    width: 100%;
    height: 100%;
  }
  .media-modal_wrap {
    width: 100%;
    height: 100%;
    padding: 40px 0;
    & iframe {
      position: relative;
      width: 100%;
      height: 100%;
    }

    @media (--min-tablet) {
      padding: 40px;
    }
  }
  .media-modal_img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
  }
</style>
