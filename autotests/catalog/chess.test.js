const {
  getBrowser,
  getHref,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'chess/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/catalog/chess.test.js

describe('make sure chess is working', () => {
  beforeAll(async () => {
    const browserAngPage = await getBrowser()
    page = browserAngPage.page
    browser = browserAngPage.browser
    await page.goto(testUrl, {
      waitUntil: 'networkidle0', 
      timeout: 0
    })
  })
  afterAll(async () => {
    await browser.close()
  })

  test('chess page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('chess page has heading', async () => {
    const pageTitle = await page.$('.chess.page.bg-blue h1'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('chess page has floors and flats', async () => {
    let floors = await page.$$('.v-chess-sec_floor')
    expect(floors.length).toBeGreaterThan(0)

    let flatsCells0 = await page.$$('.v-chess-flat')
    expect(flatsCells0.length).toBeGreaterThan(5)
  })

  test('chess tabs switching works, flats count changes', async () => {
    let pageUrl1 = page.url()
    let flatsCells1 = await page.$$('.v-chess-flat')
    expect(pageUrl1.includes('?turnId=1')).toBeTruthy()

    await page.waitForSelector('.v-tabs.__horizontal')
    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)

    let pageUrl2 = page.url()
    let flatsCells2 = await page.$$('.v-chess-flat')
    expect(pageUrl2.includes('?turnId=2')).toBeTruthy()
    expect(flatsCells1.length > flatsCells2.length).toBeTruthy()

    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)

    let pageUrl3 = page.url()
    let flatsCells3 = await page.$$('.v-chess-flat')
    expect(pageUrl3.includes('?turnId=1')).toBeTruthy()
    expect(flatsCells1.length === flatsCells3.length).toBeTruthy()   
  })

  test('chess room checkbox works, flats hide and show', async () => {
    await clickElement(page, '.v-filters_fields .v-checkbox_item:nth-child(2)')
    await page.waitForTimeout(1000)

    const allFlats = await page.$$('.v-chess-flat'),
    allFlatsCount = allFlats.length,
    hiddenFlats = await page.$$('.v_chess_cell-slot.__hide-info'),
    hiddenFlatsCount = hiddenFlats.length,
    visibleFlats = await page.$$('.v_chess_cell-slot:not(.__hide-info)'),
    visibleFlatsCount = visibleFlats.length

    expect(allFlatsCount).toBeGreaterThan(0)
    expect(hiddenFlatsCount).toBeGreaterThan(0)
    expect(visibleFlatsCount).toBeGreaterThan(0)

    await clickElement(page, '.v-filters_fields .v-checkbox_item.__active')
    await page.waitForTimeout(1000)
    let hiddenFlats2 = await page.$$('.v_chess_cell-slot.__hide-info')

    expect(hiddenFlats2.length === 0).toBeTruthy()  
  })

  test('chess flat cell has modal, info in modal', async () => {
    const freeFlats = await page.$$('.v-chess-flat.__free')
    if (freeFlats.length > 0) {
      await page.hover('.v-chess-flat.__free')
      await page.waitForTimeout(2000)

      const flatPopup = await page.$('.premise-card.__popup')
      expect(flatPopup).toBeTruthy()
    }
    
  })

  test('chess flat modal has info', async () => {
    const flatPopupStreets = await page.$$('.premise-card.__popup .v-streets_street')
    expect(flatPopupStreets.length > 0).toBeTruthy()

    const flatPopupPlan = await page.$('.premise-card.__popup .card-plan_img'),
    flatPopupPlanSrc = await page.evaluate(flatPopupPlan => flatPopupPlan.getAttribute('src'), flatPopupPlan)
    expect(flatPopupPlanSrc.includes('.svg')).toBeTruthy()

    const flatPopupTitle = await page.$('.premise-card.__popup .p.premise-card_title_text.__bold.__full'),
    flatPopupTitleContent = await page.evaluate(flatPopupTitle => flatPopupTitle.textContent, flatPopupTitle)
    expect(flatPopupTitleContent.includes('-к квартира №')).toBeTruthy()
    expect(flatPopupTitleContent.length).toBeGreaterThan(5)

    const flatPopupSquare = await page.$('.premise-card.__popup .p.premise-card_title_area.__bold:not(.__full)')
    let flatPopupSquareContent = await page.evaluate(flatPopupSquare => flatPopupSquare.textContent, flatPopupSquare)
    flatPopupSquareContent = flatPopupSquareContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')

    const squareRegExp = /^\d.\.\d.\sм²$/gm,
    squareTest = squareRegExp.test(flatPopupSquareContent)
    expect(squareTest).toBeTruthy()

    const flatPopupPrice = await page.$('.premise-card.__popup .premise-card_price.h4')
    let flatPopupPriceContent = await page.evaluate(flatPopupPrice => flatPopupPrice.textContent, flatPopupPrice)
    flatPopupPriceContent = flatPopupPriceContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')

    const priceRegExp = /^(?!0\.00)[1-9]\d{0,2}(\s\d{3})*(\.\d\d)?\s₽$/gm,
    priceTest = priceRegExp.test(flatPopupPriceContent)
    expect(priceTest).toBeTruthy()
  })

  test('all flats cells have content', async () => {
    const freeFlats = await page.$$('.v-chess-flat.__free')
    if (freeFlats.length > 0) {
      for (let i=0; i<freeFlats.length; i++) {
        let freeFlatItem = freeFlats[i],
        freeFlatItemRoom = await freeFlatItem.$('.v-chess-cell_room.__bold'),
        freeFlatItemRoomContent = await page.evaluate(freeFlatItemRoom => freeFlatItemRoom.textContent, freeFlatItemRoom)
        freeFlatItemRoomContent = freeFlatItemRoomContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')
        expect((freeFlatItemRoomContent.includes('-к')) || freeFlatItemRoomContent.includes('Ст')).toBeTruthy()
        
        const freeFlatItemNum = await freeFlatItem.$('.v-chess-cell_num')
        let freeFlatItemNumContent = await page.evaluate(freeFlatItemNum => freeFlatItemNum.textContent, freeFlatItemNum)
        freeFlatItemNumContent = freeFlatItemNumContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')
        expect(freeFlatItemNumContent.length).toBeGreaterThan(1)

        const freeFlatItemPrice = await freeFlatItem.$('.v-chess-cell_price .small-text.__medium')
        let freeFlatItemPriceContent = await page.evaluate(freeFlatItemPrice => freeFlatItemPrice.textContent, freeFlatItemPrice)
        freeFlatItemPriceContent = freeFlatItemPriceContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')

        const priceRegExp = /^(?!0\.00)[1-9]\d{0,2}(\s\d{3})*(\.\d\d)?\s₽$/gm,
        priceTest = priceRegExp.test(freeFlatItemPriceContent)
        expect(priceTest).toBeTruthy()
      }
    }
  })
  
})