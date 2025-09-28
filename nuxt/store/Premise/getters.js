export const PREMISE = 'PREMISE'
export const PREMISE_PLANS = 'PREMISE_PLANS'
export const VIEW_LIST = 'VIEW_LIST'

export default {
  [PREMISE]: state => state.premise,
  [PREMISE_PLANS]: (state, getters) => {
    const flatPlansInfo = [
      {
        key: 'noFurniture',
        title: 'Планировка',
        props: {}
      },
      {
        key: 'furniture',
        title: 'С мебелью',
        props: { showFurniture: true }
      }
    ]
    const plans = []
    flatPlansInfo.forEach((planInfo, index) => {
      const plan = getters[PREMISE]?.images.find(image => image._name === planInfo.key)
      if (plan) {
        plans.push({
          id: `plan-${index}`,
          data: plan,
          ...planInfo
        })
      }
    })
    return plans
  },
  [VIEW_LIST]: (state, getters) => {
    return [
      ...getters[PREMISE_PLANS],
      {
        id: '1',
        title: 'На плане этажа'
      },
      {
        id: '2',
        title: 'На плане комплекса'
      }
    ]
  }
}
