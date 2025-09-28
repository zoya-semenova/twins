const {
  getBrowser,
  getHref,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'commerce/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/catalog/commerce.test.js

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

  test('commerce page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('commerce page has heading', async () => {
    const pageTitle = await page.$('.floor-layout.premise-choose.commerce h1'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('floor page has complex scheme', async () => {
    const complexPlan = await page.$('.floor-layout_content_side .complex-plan .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    complexPlanSrc = await page.evaluate(complexPlan => complexPlan.getAttribute('src'), complexPlan)
    expect(complexPlan).toBeTruthy()
    expect(complexPlanSrc.includes('.svg')).toBeTruthy()

    const complexScheme = await page.$('.floor-layout_content_side .complex-plan-floors .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    complexSchemeSrc = await page.evaluate(complexScheme => complexScheme.getAttribute('src'), complexScheme)
    expect(complexScheme).toBeTruthy()
    expect(complexSchemeSrc.includes('.svg')).toBeTruthy()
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

  test('commerce tabs switching works', async () => {
    let pageUrl1 = page.url()
    expect(pageUrl1.includes('?turnId=1'))

    await page.waitForSelector('.v-tabs.__horizontal')
    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForTimeout(1000)

    let pageUrl2 = page.url()
    expect(pageUrl2.includes('?turnId=2'))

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

    const popupPlan = await page.$('.premise-card.__popup .card-plan_plan .card-plan_img'),
    popupPlanSrc = await page.evaluate(popupPlan => popupPlan.getAttribute('src'), popupPlan)
    expect(popupPlan).toBeTruthy()
    expect(popupPlanSrc.includes('.svg')).toBeTruthy()

    const popupPrice = await page.$('.premise-card_price.h4'),
    popupPriceContent = await page.evaluate(popupPrice => popupPrice.textContent, popupPrice)
    expect(popupPriceContent.length).toBeGreaterThan(5)
  })

  test('page has free commerce list', async () => {
    await page.evaluate(() => document.querySelector('.premise-choose_flats-title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const freeObjectsList = await page.$$('.content-grid.__commerce .premise-card')

    for(let i = 0; i < freeObjectsList.length; i++) {
      const objectListItem = freeObjectsList[i],
      objectListItemPrice = await objectListItem.$('.premise-card_price.h4'),
      objectListItemPriceContent = await page.evaluate(objectListItemPrice => objectListItemPrice.textContent, objectListItemPrice),
      objectListItemPlan = await objectListItem.$('.card-plan_img'),
      objectListItemPlanSrc = await page.evaluate(objectListItemPlan => objectListItemPlan.getAttribute('src'), objectListItemPlan),
      objectListItemFloorPlan = await objectListItem.$('.floor-plan-preview .visual-pane_image'),
      objectListItemFloorPlanSrc = await page.evaluate(objectListItemFloorPlan => objectListItemFloorPlan.getAttribute('src'), objectListItemFloorPlan)

      expect(objectListItemPriceContent.length > 5).toBeTruthy()
      expect(objectListItemPlanSrc.includes('.svg')).toBeTruthy()
      expect(objectListItemFloorPlanSrc.includes('.svg')).toBeTruthy()      
    }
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