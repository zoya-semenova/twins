export const popupCard = {
  data () {
    return {
      popupResetTimeoutId: null,
      popupPosition: { left: 0, top: 0 },
      popupSize: { width: 260, height: 391 },
      smallPopup: false,
      debug: false,
      resultChosen: 'currentFlat',
      refContainerName: 'chessContainer'
    }
  },
  methods: {
    handleMouseenter ({ target }, cardData) {
      if (this.isMobile) { return }
      clearTimeout(this.popupResetTimeoutId)

      // Контейнер шахматки и его координаты
      const container = this.$refs[this.refContainerName]
      const {
        top: containerTop,
        left: containerLeft
      } = container.getBoundingClientRect()
      // Координаты ячейки
      const {
        top: cellTop,
        right: cellRight,
        bottom: cellBottom,
        left: cellLeft,
        height: cellHeight
      } = target.getBoundingClientRect()
      // Размеры экрана, попапа, отступов, хэдера
      const screen = { width: window.innerWidth, height: window.innerHeight }
      const popup = this.popupSize
      const offset = 4
      const header = 80
      // Проверки свободных областей
      const freeZones = []
      // Справа
      const checkRight = cellRight + popup.width + offset < screen.width &&
        cellTop + cellHeight / 2 - header > popup.height / 2 &&
        screen.height - cellBottom - cellHeight / 2 > popup.height / 2
      if (checkRight) {
        freeZones.push('right')
      }
      // Слева
      const checkLeft = cellLeft > popup.width + offset &&
        cellTop + cellHeight / 2 - header > popup.height / 2 &&
        screen.height - cellBottom - cellHeight / 2 > popup.height / 2
      if (checkLeft) {
        freeZones.push('left')
      }
      // Справа-cверху
      const checkRightTop = cellRight + popup.width + offset < screen.width &&
        cellBottom - header > popup.height
      if (checkRightTop) {
        freeZones.push('rightTop')
      }
      // Слева-cверху
      const checkLeftTop = cellLeft > popup.width + offset &&
        cellBottom - header > popup.height
      if (checkLeftTop) {
        freeZones.push('leftTop')
      }
      // Справа-cнизу
      const checkRightBottom = cellRight + popup.width + offset < screen.width &&
        screen.height - cellTop > popup.height
      if (checkRightBottom) {
        freeZones.push('rightBottom')
      }
      // Слева-cнизу
      const checkLeftBottom = cellLeft > popup.width + offset &&
        screen.height - cellTop > popup.height
      if (checkLeftBottom) {
        freeZones.push('leftBottom')
      }

      const side = freeZones[0]
      // Координаты попапа

      const sideMap = {
        left: {
          left: cellLeft - containerLeft - popup.width - offset,
          top: cellTop + cellHeight / 2 - containerTop - popup.height / 2
        },
        right: {
          left: cellRight - containerLeft + offset,
          top: cellTop + cellHeight / 2 - containerTop - popup.height / 2
        },
        leftTop: {
          left: cellLeft - containerLeft - popup.width - offset,
          top: cellBottom - containerTop - popup.height
        },
        leftBottom: {
          left: cellLeft - containerLeft - popup.width - offset,
          top: cellTop - containerTop
        },
        rightTop: {
          left: cellRight - containerLeft + offset,
          top: cellBottom - containerTop - popup.height
        },
        rightBottom: {
          left: cellRight - containerLeft + offset,
          top: cellTop - containerTop
        }
      }

      const { left, top } = sideMap[side]
      this[this.resultChosen] = cardData
      this.popupPosition = { top: `${top}px`, left: `${left}px`, position: 'absolute' }
    },
    handleMouseleave () {
      if (!this.isMobile && !this.debug) {
        this.popupResetTimeoutId = setTimeout(() => {
          this[this.resultChosen] = null
        }, 100)
      }
    }
  }
}
