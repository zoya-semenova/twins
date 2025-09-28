const {
  getBrowser,
  getHref,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'filters/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/catalog/filters.test.js

describe('make sure filters is working', () => {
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

  test('filters page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('filters page has heading', async () => {
    const pageTitle = await page.$('.bg-dark-blue.filters_head h1'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('filters presence', async () => {
    const filters = await page.$('.v-filters_fields')
    expect(filters).toBeTruthy()
  })

  test('page has filters', async () => {
    const filters = await page.$('.v-filters.premise-search')
    expect(filters).toBeTruthy()

    const filtersButton = await page.$('.premise-search_actions button.v-button.__orange')
    const startButtonContent = await page.evaluate(filtersButton => filtersButton.innerHTML, filtersButton)

    await page.waitForSelector('.v-filters_fields .v-checkbox_item')
    await clickElement(page, '.v-filters_fields .v-checkbox_item')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)

    let endButtonContent = await page.evaluate(filtersButton => filtersButton.innerHTML, filtersButton)
    expect(startButtonContent).not.toBe(endButtonContent)

    await page.waitForSelector('.premise-search_actions .v-button.__transparent')
    await clickElement(page, '.premise-search_actions .v-button.__transparent')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)
    endButtonContent = await page.evaluate(filtersButton => filtersButton.innerHTML, filtersButton)
    expect(endButtonContent).toBe(startButtonContent)
  })

  test('all flats cards have content', async () => {
    await page.evaluate(() => document.querySelector('.v-footer').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    let test = true
    let filtersMoreBtn

    while (test) {
      filtersMoreBtn = await page.$('.filters_load-more button.v-button')
      if (filtersMoreBtn) {
        await page.evaluate(() => document.querySelector('.v-footer').scrollIntoView({behavior: 'smooth'}))
        await page.waitForTimeout(500)

        await clickElement(page, '.filters_load-more button.v-button')
        await page.waitForResponse(response => response.status() === 200)

        await page.evaluate(() => document.querySelector('.v-footer').scrollIntoView({behavior: 'smooth'}))
        await page.waitForTimeout(500)
      } else {
        test = false
        return test
      }
    }
    await page.waitForTimeout(2000)

    const freeFlats = await page.$$('.premise-card')
    if (freeFlats.length > 0) {
      for (let i=0; i<freeFlats.length; i++) {
        const freeFlatItem = freeFlats[i]

        const freeFlatItemPlan = await freeFlatItem.$('.card-plan_img'),
        freeFlatItemPlanSrc = await page.evaluate(freeFlatItemPlan => freeFlatItemPlan.getAttribute('src'), freeFlatItemPlan)
        expect(freeFlatItemPlanSrc.includes('.svg')).toBeTruthy()
        
        const freeFlatItemNum = await freeFlatItem.$('.premise-card_title .p.premise-card_title_text.__bold')
        let freeFlatItemNumContent = await page.evaluate(freeFlatItemNum => freeFlatItemNum.textContent, freeFlatItemNum)
        freeFlatItemNumContent = freeFlatItemNumContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')
        expect(freeFlatItemNumContent.length).toBeGreaterThan(1)

        const freeFlatItemPrice = await freeFlatItem.$('.premise-card_price.h4')
        let freeFlatItemPriceContent = await page.evaluate(freeFlatItemPrice => freeFlatItemPrice.textContent, freeFlatItemPrice)
        freeFlatItemPriceContent = freeFlatItemPriceContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')

        const priceRegExp = /^(?!0\.00)[1-9]\d{0,2}(\s\d{3})*(\.\d\d)?\s₽$/gm,
        priceTest = priceRegExp.test(freeFlatItemPriceContent)
        expect(priceTest).toBeTruthy()
      }
    }
    await page.waitForTimeout(1000)
  })
  
})