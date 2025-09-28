<template>
  <div class="contacts1 page bg-blue">
    <wrapper>
      <breadcrumbs :list="crumbs" />
      <h1 class="contacts_title">
        Контакты
      </h1>
      <div
        v-for="office in contacts.offices"
        :key="office._id"
        class="contacts_content"
      >
        <div class="contacts_content_info">
          <div class="contacts_office">
            <div class="contacts_office_item">
              <p class="contacts_office_item_title __bold">
                Адресsadfsd1
              </p>
              <p v-html="office.address" />
            </div>

            <div class="contacts_office_item">
              <p class="contacts_office_item_title __bold">
                Режим работы
              </p>
              <p>
                <span
                  v-for="day in office.work"
                  :key="day.day"
                  class="contacts_row"
                >
                  {{ day.day }} {{ day.time }}
                </span>
              </p>
            </div>

            <div class="contacts_office_item">
              <p class="contacts_office_item_title __bold">
                Телефон
              </p>
              <p>
                <span
                  v-for="phone in office.phone"
                  :key="phone"
                  class="contacts_row"
                >
                  <a
                    class="link __under"
                    :href="`tel: ${phone}`"
                  >
                    {{ phone }}
                  </a>
                </span>
              </p>
            </div>

            <div class="contacts_office_item">
              <p class="contacts_office_item-email">
                <span
                  v-for="email in office.email"
                  :key="email._id"
                  class="contacts_row"
                >
                  <p v-if="email.title" class="contacts_office_item_title __bold">
                    {{ email.title }}:
                  </p>
                  <a
                    class="link __under"
                    :href="`mailto: ${email}`"
                  >
                    {{ email.email }}
                  </a>
                </span>
              </p>
            </div>
          </div>
          <v-social class="contacts_social" />
          <v-button
            class="contacts_callback"
            orange
            hover="blue"
            @click="openCallback"
          >
            Задать вопрос
          </v-button>
        </div>
        <div class="contacts_content_map">
          <contacts-map />
        </div>
      </div>
    </wrapper>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from 'vuex'
import { mixins } from '@/page-mixins'
import { Breadcrumbs, VSocial } from '@/components/UI'
import { CONTACTS } from '@/store/getters'
import { SET_MODAL } from '@/store/mutations'
import { CALLBACK } from '@/store/Modal/types'
import ContactsMap from '@/components/Maps/ContactsMap'
export default {
  components: {
    Breadcrumbs,
    VSocial,
    ContactsMap
  },
  mixins,
  data () {
    return {
      crumbs: [
        {
          link: '/contacts/',
          title: 'Контакты'
        }
      ]
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/contacts/show.tpl'
      }
    ]
  },
  computed: {
    ...mapGetters({
      contacts: CONTACTS
    })
  },
  methods: {
    ...mapMutations({
      setModal: SET_MODAL
    }),
    openCallback () {
      this.setModal({
        type: CALLBACK,
        data: {
          showMessageInput: true,
          title: 'Задать вопрос',
          desc: '<span />'
        }
      })
    }
  }
}
</script>

<style lang="postcss">
  .contacts {
    padding-bottom: 80px;
    @media (--min-tablet) {
      padding-bottom: 200px;
    }
    & .contacts_callback {
      @media (--max-phone) {
        width: 100%;
      }
    }
  }
  .contacts_row {
    display: block;
  }
  .contacts_office_item-email {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }
  .contacts_office {
    display: flex;
    flex-direction: column;
    gap: 24px;
    margin-bottom: 40px;
  }
  .contacts_social {
    margin-bottom: 40px;
  }
  .contacts_office_item_title {
    margin-bottom: 8px;
  }
  .contacts_content_info {
    margin-bottom: 80px;
    flex-shrink: 0;
    @media (--min-tablet) {
      margin-bottom: 0;
    }
  }
  .contacts_content {
    @media (--min-tablet) {
      display: flex;
      gap: 80px;
    }
    @media (--min-desktop-lg) {
      gap: 170px;
    }
  }
  .contacts_content_map {
    flex-grow: 1;
  }
  .contacts_content_map_iframe {
    height: 520px;
    width: 100%;
    @media (--min-desktop) {
      height: 600px;
    }
  }
</style>
