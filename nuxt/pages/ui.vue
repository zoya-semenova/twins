<template>
  <div class="bg-white">
    <wrapper>
      <h1>UI kit</h1>
      <h2>Background classes</h2>
    </wrapper>
    <div class="bg-dark-blue bg-block">
      <wrapper>
        <div class="wrapper">
          <h3>bg-dark-blue</h3>
          <p>На северной границе Екатеринбурга формируется альтернативный центр. Здесь на Эльмаше, в нескольких километрах от Верхней Пышмы, по соседству с огромным ТРЦ VEER mall вырастают новые красивые высотки, стремительно развивается инфраструктура, что делает этот микрорайон по-новому привлекательным. Ведь здесь есть все для комфортного проживания и к тому же природа практически заглядывает в окна.</p>
        </div>
      </wrapper>
    </div>
    <div class="bg-main-blue bg-block">
      <wrapper>
        <div class="wrapper">
          <h3>bg-main-blue</h3>
          <p>На северной границе Екатеринбурга формируется альтернативный центр. Здесь на Эльмаше, в нескольких километрах от Верхней Пышмы, по соседству с огромным ТРЦ VEER mall вырастают новые красивые высотки, стремительно развивается инфраструктура, что делает этот микрорайон по-новому привлекательным. Ведь здесь есть все для комфортного проживания и к тому же природа практически заглядывает в окна.</p>
        </div>
      </wrapper>
    </div>
    <div class="bg-blue bg-block">
      <wrapper>
        <h3>bg-blue</h3>
        <p>На северной границе Екатеринбурга формируется альтернативный центр. Здесь на Эльмаше, в нескольких километрах от Верхней Пышмы, по соседству с огромным ТРЦ VEER mall вырастают новые красивые высотки, стремительно развивается инфраструктура, что делает этот микрорайон по-новому привлекательным. Ведь здесь есть все для комфортного проживания и к тому же природа практически заглядывает в окна.</p>
      </wrapper>
    </div>
    <wrapper>
      <h2>Buttons</h2>
      <h5>
        4 different hovers: orange, blue, white, transparent
      </h5>
      <h3>Orange</h3>
      <div class="view-box">
        <v-button orange hover="blue">
          Подробнее
        </v-button>
        <v-button orange hover="white">
          Подробнее
        </v-button>
        <v-button orange hover="transparent">
          Подробнее
        </v-button>
        <v-button orange disabled>
          Подробнее
        </v-button>
      </div>
      <h3>Blue</h3>
      <div class="view-box">
        <v-button blue hover="orange">
          Подробнее
        </v-button>
        <v-button blue hover="white">
          Подробнее
        </v-button>
        <v-button blue hover="transparent">
          Подробнее
        </v-button>
        <v-button blue disabled>
          Подробнее
        </v-button>
      </div>
      <h3>White</h3>
      <div class="view-box">
        <v-button white hover="blue">
          Подробнее
        </v-button>
        <v-button white hover="orange">
          Подробнее
        </v-button>
        <v-button white hover="transparent">
          Подробнее
        </v-button>
        <v-button white disabled>
          Подробнее
        </v-button>
      </div>
      <h3>Transparent</h3>
      <div class="view-box">
        <v-button transparent hover="blue">
          Подробнее
        </v-button>
        <v-button transparent hover="orange">
          Подробнее
        </v-button>
        <v-button transparent hover="white">
          Подробнее
        </v-button>
        <v-button transparent disabled>
          Подробнее
        </v-button>
      </div>
      <h2>
        Selects
      </h2>
    </wrapper>
    <div class="bg-dark bg-block">
      <wrapper>
        <h3>Default</h3>
        <v-field title="Особенности">
          <v-select v-model="selectValue" :options="selectList" />
        </v-field>
      </wrapper>
    </div>
    <div class="bg-blue bg-block">
      <wrapper>
        <h3>Light</h3>
        <v-field light title="Особенности">
          <v-select
            v-model="selectValue"
            class="__light"
            :options="selectList"
          />
        </v-field>
      </wrapper>
    </div>
    <div class="bg-dark bg-block">
      <wrapper>
        <h2>Checkbox</h2>
        <v-field title="Комнат">
          <v-checkbox
            v-model="currentCheckboxData"
            :list="checkboxList"
          />
        </v-field>
      </wrapper>
    </div>
    <wrapper>
      <h2>Typography</h2>
      <div class="user-text">
        <h1>Новость</h1>
        <h2>Квартал ипотеки за наш счет!</h2>
        <p>На северной границе Екатеринбурга формируется альтернативный центр. Здесь на Эльмаше, в нескольких километрах от Верхней Пышмы, по соседству с огромным ТРЦ VEER mall вырастают новые красивые высотки, стремительно развивается инфраструктура, что делает этот микрорайон по-новому привлекательным. Ведь здесь есть все для комфортного проживания и к тому же природа практически заглядывает в окна.</p>
        <h3>Вторая жизнь Эльмаша</h3>
        <p>На северной границе Екатеринбурга формируется альтернативный центр. Здесь на Эльмаше, в нескольких километрах от Верхней Пышмы, по соседству с огромным ТРЦ VEER mall вырастают новые красивые высотки, стремительно развивается инфраструктура, что делает этот микрорайон по-новому привлекательным. Ведь здесь есть все для комфортного проживания и к тому же природа практически заглядывает в окна. Какие еще преимущества нового проекта выделяют его на градостроительной карте современного Екатеринбурга — в обзоре и свежем фоторепортаже со стройки ЖК Twins.</p>
        <h3>Вторая жизнь Эльмаша</h3>
        <ul>
          <li>Во-первых, дом со временем даёт усадку, что в случае с газобетонными или гипсовыми перегородками даёт на них микротрещины, а кирпич практически исключает это. </li>
          <li>Во-вторых, стены из кирпича обладают отличной звуко- и теплоизоляцией. </li>
          <li>В-третьих, этот материал особо прочен – кирпичная стена легко выдержит вес любой кухонной мебели.</li>
        </ul>
        <ol>
          <li>Во-первых, дом со временем даёт усадку, что в случае с газобетонными или гипсовыми перегородками даёт на них микротрещины, а кирпич практически исключает это. </li>
          <li>Во-вторых, стены из кирпича обладают отличной звуко- и теплоизоляцией. </li>
          <li>В-третьих, этот материал особо прочен – кирпичная стена легко выдержит вес любой кухонной мебели.</li>
        </ol>
      </div>
    </wrapper>
  </div>
</template>

<script>
import { mixins } from '@/page-mixins'
export default {
  components: {
  },
  mixins,
  data () {
    return {
      selectList: [
        {
          _id: 0,
          title: 'Любой'
        },
        {
          _id: 1,
          title: 'Виз'
        },
        {
          _id: 2,
          title: 'Центр'
        }
      ],
      selectValue: {
        _id: 0,
        title: 'Любой'
      },
      checkboxList: [
        {
          title: '0',
          _id: 0
        },
        {
          title: '1',
          _id: 1
        },
        {
          title: '2',
          _id: 2
        },
        {
          title: '3',
          _id: 3
        }
      ],
      currentCheckboxData: []
    }
  },
  head: {
    meta: [
      {
        name: 'target',
        hid: 'target',
        content: '/page/ui.tpl'
      }
    ]
  }
}
</script>

<style lang="postcss">
  .bg-block {
    padding: 30px 0;
  }
  .view-box {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }
</style>
