const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'infrastructure/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/about/infrastructure.test.js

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

  test('page has infra block', async () => {
    await page.evaluate(() => document.querySelector('.infra-map').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const infraBlock = await page.$('.infra-map')
    expect(infraBlock).toBeTruthy()

    const infraLegendItems = await page.$$('.infra-map-menu_item')
    for(let i=0; i<infraLegendItems.length; i++) {
      const infraLegendItem = infraLegendItems[i]
      let infraLegendItemIcon = await infraLegendItem.$('.toggle_square img'),
      infraLegendItemIconSrc = await page.evaluate(infraLegendItemIcon => infraLegendItemIcon.getAttribute('src'), infraLegendItemIcon)
      expect(infraLegendItemIconSrc.includes('.svg')).toBeTruthy()
    }
  })

  test('page has images grid', async () => {
    const imgsGrid = await page.$$('.v-images-grid_image_item')
    for(let i=0; i<imgsGrid.length; i++) {
      const imgsGridItem = imgsGrid[i],
      imgsGridItemSrc = await page.evaluate(imgsGridItem => imgsGridItem.getAttribute('src'), imgsGridItem)
      expect((imgsGridItemSrc.includes('.webp')) || (imgsGridItemSrc.includes('.png'))).toBeTruthy()
    }
  })

  test('page has cards slider', async () => {
    await page.evaluate(() => document.querySelector('.v-image-block-slider_title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const cardsSliderTitle = await page.$('.v-image-block-slider_title_item'),
    cardsSliderTitleContent = await page.evaluate(cardsSliderTitle => cardsSliderTitle.textContent, cardsSliderTitle)
    expect(cardsSliderTitleContent.length).toBeGreaterThan(1)

    const cardsSliderTitles = await page.$$('.v-slider-image-card_title')
    for(let i=0; i<cardsSliderTitles.length; i++) {
      const cardsSliderTitlesItem = cardsSliderTitles[i],
      cardsSliderTitlesItemContent = await page.evaluate(cardsSliderTitlesItem => cardsSliderTitlesItem.textContent, cardsSliderTitlesItem)
      expect(cardsSliderTitlesItemContent.length).toBeGreaterThan(1)
    }

    const cardsSliderImgs = await page.$$('.v-slider-image-card_image')
    for(let i=0; i<cardsSliderImgs.length; i++) {
      const cardsSliderImgsItem = cardsSliderImgs[i],
      cardsSliderImgsItemSrc = await page.evaluate(cardsSliderImgsItem => cardsSliderImgsItem.getAttribute('src'), cardsSliderImgsItem)
      expect((cardsSliderImgsItemSrc.includes('.webp')) || (cardsSliderImgsItemSrc.includes('.png'))).toBeTruthy()
    }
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