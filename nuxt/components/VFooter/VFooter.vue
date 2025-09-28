<template>
  <footer class="v-footer bg-dark-blue">
    <wrapper class="v-footer_content">
      <div class="v-footer_links-social">
        <!--
        <v-social />
        -->
        <a
          :href="politics"
          target="_blank"
          class="v-footer_politics link __under"
        >
          Политика конфиденциальности
        </a>
      </div>
      <!--
      <div class="v-footer_links-catalog">
        <nuxt-link
          v-for="link in linksCatalog"
          :key="link._id"
          :to="link.link"
          class="link __under"
        >
          {{ link.title }}
        </nuxt-link>
      </div>
      -->
      <div class="v-footer_dev-wrap">
        <div class="v-footer_callback"><!--
          <a :href="`tel: ${menu.phone}`" class="link h3">
            {{ menu.phone }}
          </a>-->
          <v-button
            thin
            blue-light
            hover="transparent"
            @click="openCallback"
          >
            <phone-icon
              width="24"
              height="24"
            />
            Обратный звонок
          </v-button>
        </div>
        <div class="v-footer_dev">
          <img
            loading="lazy"
            src="@/assets/images/phoenix-logo.svg"
            class="v-footer_dev_icon"
            alt="Креативная группа «Феникс"
          >
          <div class="v-footer_dev_text">
            Феникс
            <a
              href="https://phoenix-cg.ru/"
              target="blank"
              class="link __under"
            >
              Сайты для застройщиков
            </a>
          </div>
        </div>
      </div>
    </wrapper>
  </footer>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
//import { LINKS, MENU } from '@/store/getters'
import { VSocial } from '@/components/UI'
import PhoneIcon from '@/assets/svg/phone.svg?inline'
import { SET_MODAL } from '@/store/mutations'
import { CALLBACK } from '@/store/Modal/types'

export default {
  components: {
   // VSocial,
    PhoneIcon
  },
  data () {
    return {
      linksCatalog: [
        { _id: 0, title: 'Купить однокомнатную квартиру', link: '/filters/?room[]=1' },
        { _id: 1, title: 'Купить двухкомнатную квартиру', link: '/filters/?room[]=2' },
        { _id: 2, title: 'Купить трехкомнатную квартиру', link: '/filters/?room[]=3' },
        { _id: 3, title: 'Купить студию на Уралмаше', link: '/filters/?room[]=0' }
      ]
    }
  },
  computed: {
    ...mapGetters({
   //   links: LINKS,
   //   menu: MENU
    }),
    politics () {
      //return this.links?.politics
    }
  },
  methods: {
    ...mapMutations({
     // setModal: SET_MODAL
    }),
    openCallback () {
      this.setModal({
      //  type: CALLBACK
      })
    }
  }
}
</script>

<style lang="postcss">
  .v-footer {
    padding: 50px 20px 40px;
    font-size: 1.2rem;
    letter-spacing: 0.02em;
    text-align: center;
    margin-top: auto;
    @media (--min-tablet) {
      padding: 26px 0;
      text-align: left;
    }
  }
  .v-footer_content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 32px;
    @media (--min-tablet) {
      flex-direction: row;
      justify-content: space-between;
      align-items: initial;
      gap: 0;
    }
  }
  .v-footer_links-social {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 26px;
    @media (--min-tablet) {
      align-items: flex-start;
      justify-content: space-between;
    }
  }
  .v-footer_links-catalog {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 18px;
    @media (--min-tablet) {
      justify-content: space-between;
    }
  }
  .v-footer_dev-wrap {
    display: flex;
    flex-direction: column;
    gap: 60px;
    @media (--min-tablet) {
      gap: 38px;
      align-items: flex-end;
    }
  }
  .v-footer_callback {
    display: flex;
    flex-direction: column;
    gap: 32px;
    align-items: center;
    & .h3 {
      margin-bottom: 0;
    }
    @media (--min-tablet) {
      flex-direction: row;
    }
  }
  .v-footer_dev {
    display: flex;
    gap: 12px;
    align-items: center;
  }
  .v-footer_dev_icon {
    width: 42px;
    height: 42px;
  }
  .v-footer_dev_text {
    white-space: nowrap;
    font-size: 18px;
    font-weight: 700;
    line-height: 160%;
    display: flex;
    flex-direction: column;
    text-align: left;
    & a {
      font-size: 12px;
      font-weight: 500;
      line-height: 160%;
      text-decoration-line: underline;
    }
  }
</style>
