<template>
  <div class="contacts-list" :class="{ __horizontal: horizontal }">
    <v-field
      v-for="field in fields"
      :key="field.id"
      :title="field.title"
    >
      <p v-if="typeof field.value === 'string'" v-html="field.value" />
      <template v-else>
        <div
          v-for="(work, index) in field.value"
          :key="index"
          class="contacts-list_work"
        >
          <p v-html="work.day" />
          <p v-html="work.time" />
        </div>
      </template>
    </v-field>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import { CONTACTS } from '@/store/getters'
export default {
  props: {
    horizontal: {
      type: Boolean,
      default: false
    },
    isPdf: {
      type: Boolean,
      default: false
    }
  },
  computed: {
    ...mapGetters({
      contacts: CONTACTS
    }),
    fields () {
      const [office] = this.contacts.offices
      return [
        {
          id: 1,
          title: this.isPdf ? 'Отдел продаж1:' : 'Адрес1',
          value: office.address
        },
        {
          id: 2,
          title: this.isPdf ? 'Часы работы::' : 'Режим работы',
          value: office.work
        },
        {
          id: 3,
          title: this.isPdf ? 'Телефон и почта:' : 'Телефон',
          value: this.isPdf ? `${office.phone[0]}<br>${office.email[0]}` : office.phone[0]
        },
        {
          id: 4,
          title: this.isPdf ? 'Сайт:' : 'E-mail',
          value: this.isPdf ? 'https://up-twins.ru/' : office.email[0]
        }
      ]
    }
  }
}
</script>

<style lang="postcss">
.contacts-list {
  &.__horizontal {
    display: flex;
    gap: 80px;
  }
}
.contacts-list {
  & .v-field {
    white-space: nowrap;
  }
}
.contacts-list_work {
  display: flex;
  gap: 5px;
}
</style>
