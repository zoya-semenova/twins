const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'payment/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/payment/payment.test.js

describe('make sure payment page is working', () => {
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

  test('page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('page has heading', async () => {
    const pageTitle = await page.$('.payment_title'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('page has payment infos', async () => {
    await page.evaluate(() => document.querySelector('.filters-short').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(500)

    const paymentBlocks = await page.$$('.image-grid-item')

    for (let i=0; i<paymentBlocks.length; i++) {
      const paymentItem = await paymentBlocks[i],
      paymentItemImg = await paymentItem.$('.image-grid-item_img img'),
      paymentItemImgSrc = await page.evaluate(paymentItemImg => paymentItemImg.getAttribute('src'), paymentItemImg)
      expect((paymentItemImgSrc.includes('.jpg')) || (paymentItemImgSrc.includes('.webp'))).toBeTruthy()

      const paymentItemIcon = await paymentItem.$('.image-grid-item_icon img'),
      paymentItemIconSrc = await page.evaluate(paymentItemIcon => paymentItemIcon.getAttribute('src'), paymentItemIcon)
      expect(paymentItemIconSrc.includes('.svg')).toBeTruthy()

      const paymentItemTitle = await paymentItem.$('.image-grid-item_text h3'),
      paymentItemTitleContent = await page.evaluate(paymentItemTitle => paymentItemTitle.textContent, paymentItemTitle)
      expect(paymentItemTitleContent.length > 0).toBeTruthy()
    }
  })

  test('page has short filters', async () => {
    await page.waitForTimeout(1500)
    const shortFilters = await page.$('.filters-short_filters-wrap .v-filters_fields')
    expect(shortFilters).toBeTruthy()

    await page.waitForSelector('.filters-short_filters-wrap .premise-search_actions button.v-button.__blue.__hover-white')
    const filtersButton = await page.$('.filters-short_filters-wrap .premise-search_actions button.v-button.__blue.__hover-white')
    const startButtonContent = await page.evaluate(filtersButton => filtersButton.innerHTML, filtersButton)

    await page.waitForSelector('.filters-short .v-checkbox_item')
    await clickElement(page, '.filters-short .v-checkbox_item')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)

    let endButtonContent = await page.evaluate(filtersButton => filtersButton.innerHTML, filtersButton)
    expect(startButtonContent).not.toBe(endButtonContent)

    await page.waitForSelector('.filters-short .v-button.__transparent')
    await clickElement(page, '.filters-short .v-button.__transparent')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)
    endButtonContent = await page.evaluate(filtersButton => filtersButton.innerHTML, filtersButton)
    expect(endButtonContent).toBe(startButtonContent)
  })

  test('page has form with image', async () => {
    await page.evaluate(() => document.querySelector('.form-with-image').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const formImage = await page.$('.form-with-image_img img'),
    formImageSrc = await page.evaluate(formImage => formImage.getAttribute('src'), formImage)
    expect(formImageSrc.includes('.webp')).toBeTruthy()

    const inlineForm = await page.$('.form-with-image .v-form.v-form-basic.v-form-inline_form')
    expect(inlineForm).toBeTruthy()

    await clickElement(page, '.form-with-image .v-button.v-form_submit')
    await page.waitForTimeout(500)
    const feedbackInputError = await page.$('.form-with-image .v-input_input.__error')
    expect(feedbackInputError).toBeTruthy()

  })

})