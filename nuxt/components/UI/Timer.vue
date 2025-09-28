<template>
  <div class="timer">
    <div class="timer_title small-text">
      <slot>
        До окончания акции осталось:
      </slot>
    </div>
    <div class="timer_cards">
      <div
        v-for="card in timerCards"
        :key="card._id"
        class="timer_card"
      >
        <div
          v-if="!init"
          ref="number"
          class="timer_card-num h3"
          :data-name="card.name"
          v-html="'00'"
        />
        <div
          v-else
          class="timer_card-num h3"
          :data-name="card.name"
        >
          {{ addZeroToBegin(card.num) ? `0${card.num}` : card.num }}
        </div>
        <div class="timer_card-text small-text" v-html="card.text" />
      </div>
    </div>
  </div>
</template>

<script>
import anime from 'animejs'
import { declension } from '@phoenix-cg/utils'

export default {
  props: {
    end: String,
    delay: String
  },
  data () {
    return {
      days: 0,
      hours: 0,
      minutes: 0,
      seconds: 0,
      init: false
    }
  },
  computed: {
    timerCards () {
      return [
        { _id: 0, num: this.days, text: declension(this.days, ['день', 'дней', 'дня']), name: 'days' },
        { _id: 1, num: this.hours, text: declension(this.hours, ['час', 'часов', 'часа']), name: 'hours' },
        { _id: 2, num: this.minutes, text: 'мин.', name: 'minutes' },
        { _id: 3, num: this.seconds, text: 'сек.', name: 'seconds' }
      ]
    }
  },
  methods: {
    clientMounted () {
      const end = new Date(this.end).getTime()

      setTimeout(async () => {
        this.initTimer(end)
        await this.$nextTick()
        this.startTimer(end)
      }, this.delay)
    },
    initTimer (end) {
      this.timerCount(end)
      this.$refs.number.forEach(el => {
        const elValue = { value: 0 }
        const $this = this

        const animation = anime({
          targets: elValue,
          value: $this[el.dataset.name],
          round: 1,
          easing: 'easeInOutExpo',
          update () {
            el.innerHTML = $this.addZeroToBegin($this[el.dataset.name])
              ? `0${JSON.stringify(elValue.value)}`
              : JSON.stringify(elValue.value)
          },
          complete (anim) {
            $this.init = anim.completed
          }
        })

        anime.remove(animation)
      })
    },
    startTimer (end) {
      setInterval(() => {
        this.timerCount(end)
      }, 1000)
    },
    timerCount (end) {
      const now = new Date().getTime()
      const distance = end - now

      if (distance > 0) {
        this.calcTime(distance)
      }
    },
    calcTime (distance) {
      this.days = Math.floor(distance / (1000 * 60 * 60 * 24))
      this.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))
      this.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))
      this.seconds = Math.floor((distance % (1000 * 60)) / 1000)
    },
    addZeroToBegin (num) {
      const arr = Array.from(String(num), num => Number(num))

      return arr.length === 1
    }
  }
}
</script>

<style lang="postcss">
.timer_title {
  margin-bottom: 1rem;
}
.timer_cards {
  display: flex;
  gap: 2rem;
}
.timer_card {
  position: relative;
  width: 6rem;
  height: 6rem;
  background: var(--c-main-orange);
  color: var(--c-white);
  padding: 1rem .5rem;
  justify-content: center;
  align-items: center;
  text-align: center;
  &:not(:last-child):after {
    content: ':';
    display: block;
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    right: -12px;
    color: var(--c-dark-blue);
    font-size: 1.5rem;
  }
}
.timer_card-num {
  margin-bottom: 0;
}
</style>
