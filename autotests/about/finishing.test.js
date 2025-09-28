const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'finishing/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/about/finishing.test.js

describe('make sure page is working', () => {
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

  test('page hero block works', async () => {
    const pageHeading = await page.$('.seo-hero_info-wrap h1'),
    pageHeadingContent = await page.evaluate(pageHeading => pageHeading.textContent, pageHeading)
    expect(pageHeadingContent.length).toBeGreaterThan(2)

    const pageDescription = await page.$('.seo-hero_info-wrap p'),
    pageDescriptionContent = await page.evaluate(pageDescription => pageDescription.textContent, pageDescription)
    expect(pageDescriptionContent.length).toBeGreaterThan(10)

    const pageHeroBg = await page.$('.seo-hero_bg img'),
    pageHeroBgSrc = await page.evaluate(pageHeroBg => pageHeroBg.getAttribute('src'), pageHeroBg)
    expect(pageHeroBgSrc.includes('.webp')).toBeTruthy()
  })

  test('page has text content', async () => {
    const finishingTitle = await page.$('.v-text-with-image_content h2'),
    finishingTitleContent = await page.evaluate(finishingTitle => finishingTitle.textContent, finishingTitle)
    expect(finishingTitleContent.length).toBeGreaterThan(2)

    const finishingDescription = await page.$('.v-text-with-image_content_text.user-text')
    expect(finishingDescription).toBeTruthy()

    const finishingImg = await page.$('.v-text-with-image_image_item'),
    finishingImgSrc = await page.evaluate(finishingImg => finishingImg.getAttribute('src'), finishingImg)
    expect(finishingImgSrc.includes('.webp')).toBeTruthy()
  })

  test('page has big imgs grid', async () => {
    await page.evaluate(() => document.querySelector('.filters-short').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const bigGridImgs = await page.$$('.image-grid-item_img img')
    for(let i=0; i<bigGridImgs.length; i++) {
      const bigGridImgsItem = bigGridImgs[i],
      bigGridImgsItemSrc = await page.evaluate(bigGridImgsItem => bigGridImgsItem.getAttribute('src'), bigGridImgsItem)
      expect((bigGridImgsItemSrc.includes('.webp')) || (bigGridImgsItemSrc.includes('.png'))).toBeTruthy()
    }
  })

  test('page has short filters', async () => {
    const shortFilters = await page.$('.filters-short .v-filters_fields')
    expect(shortFilters).toBeTruthy()

    const filtersButton = await page.$('.filters-short .v-button.__blue.__hover-white')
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