const {
  getBrowser,
  getHref,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'storerooms/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/catalog/storerooms.test.js

describe('make sure parking is working', () => {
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

  test('storerooms page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('storerooms page has heading', async () => {
    const pageTitle = await page.$('.floor-layout.premise-choose.parking h1'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('floor page has complex scheme', async () => {
    const complexPlan = await page.$('.floor-layout_content_side .complex-plan .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    complexPlanSrc = await page.evaluate(complexPlan => complexPlan.getAttribute('src'), complexPlan)
    expect(complexPlan).toBeTruthy()
    expect(complexPlanSrc.includes('.svg')).toBeTruthy()
  })

  test('floor plan has streets', async () => {
    const planStreets = await page.$$('.v-streets_street')
    expect(planStreets.length > 0).toBeTruthy()
  })

  test('floor plan has compass', async () => {
    const planCompass = await page.$('.compass-icon'),
    planCompassSrc = await page.evaluate(planCompass => planCompass.getAttribute('src'), planCompass)
    expect(planCompass).toBeTruthy()
    expect(planCompassSrc.includes('.svg')).toBeTruthy()
  })

  test('floor plan has disclaimer text', async () => {
    const floorPlanDisclaimer = await page.$('.floor-layout_content_plan_desc .small-text'),
    floorPlanDisclaimerContent = await page.evaluate(floorPlanDisclaimer => floorPlanDisclaimer.textContent, floorPlanDisclaimer)
    expect(floorPlanDisclaimerContent.length).toBeGreaterThan(5)
  })

  test('storerooms tabs switching works', async () => {
    let pageUrl1 = page.url()
    expect(pageUrl1.includes('?turnId=1'))

    await page.waitForSelector('.v-tabs.__horizontal')
    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForTimeout(1000)

    let pageUrl2 = page.url()
    expect(pageUrl2.includes('?turnId=3'))

    await page.waitForSelector('.v-tabs.__horizontal')
    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForTimeout(1000)

    let pageUrl3 = page.url()
    expect(pageUrl3.includes('?turnId=1'))

  })

  test('on floor path hover popup is shown', async () => {
    await page.hover('.visual-pane_svg.visual-pane_graphics .floor-plan_path.__free')
    await page.waitForSelector('.premise-card.__popup')
    await page.waitForTimeout(1000)

    const popup = await page.$('.premise-card.__popup')
    expect(popup).toBeTruthy()

    const popupPrice = await page.$('.premise-card_price.h4'),
    popupPriceContent = await page.evaluate(popupPrice => popupPrice.textContent, popupPrice)
    expect(popupPriceContent.length).toBeGreaterThan(5)
  })

  test('page has free stores list', async () => {
    await page.evaluate(() => document.querySelector('.premise-choose_flats-title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const freeObjectsList = await page.$$('.content-grid,__storerooms .premise-card-inline')

    for(let i = 0; i < freeObjectsList.length; i++) {
      const objectListItem = freeObjectsList[i],
      objectListItemNum = await objectListItem.$('.premise-card-inline_content .p:first-child'),
      objectListItemPriceContent = await page.evaluate(objectListItemNum => objectListItemNum.textContent, objectListItemNum)
      let objectListItemSquare = await objectListItem.$('.premise-card-inline_content .p:nth-child(2)'),
      objectListItemSquareContent = await page.evaluate(objectListItemSquare => objectListItemSquare.textContent, objectListItemSquare)
      objectListItemSquareContent = objectListItemSquareContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')
      
      expect(objectListItemPriceContent.length > 1).toBeTruthy()
      expect(objectListItemSquareContent.length > 1).toBeTruthy()   
    }
  })

  test('store rooms has feedback', async () => {
    await page.evaluate(() => document.querySelector('.premise-choose_flats-title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    await clickElement(page, '.premise-card-inline button.v-button.premise-card-inline_button')
    await page.waitForTimeout(1000)

    const modalStoreNum = await page.$('.modal-wrap .form-modal_desc.user-text p.__bold'),
    modalStoreNumContent = await page.evaluate(modalStoreNum => modalStoreNum.textContent, modalStoreNum)
    expect(modalStoreNumContent.length > 1).toBeTruthy()

    const modalStoreSquare = await page.$('.modal-wrap .form-modal_desc.user-text p:nth-child(2)'),
    modalStoreSquareContent = await page.evaluate(modalStoreSquare => modalStoreSquare.textContent, modalStoreSquare)
    expect(modalStoreSquareContent.length > 1).toBeTruthy()

    const modalStorePrice = await page.$('.modal-wrap .form-modal_desc.user-text p:nth-child(3)'),
    modalStorePriceContent = await page.evaluate(modalStorePrice => modalStorePrice.textContent, modalStorePrice)
    expect(modalStorePriceContent.length > 1).toBeTruthy()

    await clickElement(page, '.modal-wrap .modal-body_close.__inside')
    await page.waitForTimeout(400)
  })

  test('page has feedback form', async () => {
    await page.evaluate(() => document.querySelector('.v-footer').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    await clickElement(page, '.v-form-inline.form-side.result-list-form button.v-button.v-form_submit')
    await page.waitForTimeout(400)

    const feedbackInputError = await page.$('.v-form-inline.form-side.result-list-form .v-input_input.__error')
    expect(feedbackInputError).toBeTruthy()
  })
  
})