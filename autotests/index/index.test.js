const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/index/index.test.js

describe('make sure index page is working', () => {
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
    const indexSliderSlide = await page.$('.v-hero')
    expect(indexSliderSlide).toBeTruthy()

    const indexSliderSlidesPhotos = await page.$$('.v-hero-bg_img')
    for (let i=0; i<indexSliderSlidesPhotos.length; i++) {
      const slideItem = indexSliderSlidesPhotos[i],
      slideItemSrc = await page.evaluate(slideItem => slideItem.getAttribute('src'), slideItem)
      expect(slideItemSrc.includes('.webp')).toBeTruthy()
    }

    const heroBtn = await page.$('.v-hero-content .v-button'),
    heroBtnLink = await page.evaluate(heroBtn => heroBtn.getAttribute('href'), heroBtn)
    expect(heroBtnLink.includes('/filters/')).toBeTruthy()
  })

  test('page has objects cards', async () => {
    await page.evaluate(() => document.querySelector('.hero-premises_content').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const objectsCards = await page.$$('.hero-premises-card')
    expect(objectsCards.length).toEqual(4)

    for(let i=0; i<objectsCards.length; i++) {
      const objectsCardsItem = objectsCards[i],
      objectsCardsItemLink = await page.evaluate(objectsCardsItem => objectsCardsItem.getAttribute('href'), objectsCardsItem)
      expect(objectsCardsItemLink.length).toBeGreaterThan(1)
    }

    const objectsCardsHeads = await page.$$('.hero-premises-card_title_item')
    for(let i=0; i<objectsCardsHeads.length; i++) {
      const objectsCardsHeadItem = objectsCardsHeads[i],
      objectsCardsHeadItemContent = await page.evaluate(objectsCardsHeadItem => objectsCardsHeadItem.textContent, objectsCardsHeadItem)
      expect(objectsCardsHeadItemContent.length).toBeGreaterThan(5)      
    }

    const objectsCardsTexts = await page.$$('.hero-premises-card div p')
    for(let i=0; i<objectsCardsTexts.length; i++) {
      const objectsCardsTextsItem = objectsCardsHeads[i],
      objectsCardsTextsItemContent = await page.evaluate(objectsCardsTextsItem => objectsCardsTextsItem.textContent, objectsCardsTextsItem)
      expect(objectsCardsTextsItemContent.length).toBeGreaterThan(3)
    }

    const objectsCardsImgs = await page.$$('.hero-premises-card_image')
    for(let i=0; i<objectsCardsImgs.length; i++) {
      const objectsCardsImgItem = objectsCardsImgs[i],
      objectsCardsImgSrc = await page.evaluate(objectsCardsImgItem => objectsCardsImgItem.getAttribute('src'), objectsCardsImgItem)
      if (objectsCardsImgSrc !== null) {
        expect((objectsCardsImgSrc.includes('.webp')) || (objectsCardsImgSrc.includes('.png'))).toBeTruthy()
      }
    }
  })

  test('page has location block', async () => {
    await page.evaluate(() => document.querySelector('.location_content').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const locationBg = await page.$('.location_map_img'),
    locationBgSrc = await page.evaluate(locationBg => locationBg.getAttribute('src'), locationBg)
    expect(locationBgSrc.includes('.webp')).toBeTruthy()

    const locationChoosePlan = await page.$('.location_floor-choose-plan'),
    locationChoosePlanSrc = await page.evaluate(locationChoosePlan => locationChoosePlan.getAttribute('style'), locationChoosePlan)
    expect(locationChoosePlanSrc.includes('.webp')).toBeTruthy()

    await page.evaluate(() => document.querySelector('.v-images-grid.__index').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)
  })

  test('page has visual', async () => {
    await page.waitForSelector('.floor-choose.location_floor-choose')
    const visualBlock = await page.$('.floor-choose.location_floor-choose')
    expect(visualBlock).toBeTruthy()

    const visualBlockBg = await page.$('.floor-choose.location_floor-choose .visual-pane_image.visual-pane_graphics'),
    visualBlockBgSrc = await page.evaluate(visualBlockBg => visualBlockBg.getAttribute('src'), visualBlockBg)
    expect(visualBlockBgSrc.includes('.webp')).toBeTruthy()

    const visualBlockPaths = await page.$('.visual-pane_svg.visual-pane_graphics')
    expect(visualBlockPaths).toBeTruthy()

    await page.hover('.visual-pane_svg.visual-pane_graphics g')
    await page.waitForSelector('.floor-popup')
    const floorPopup = await page.$('.floor-popup')
    expect(floorPopup).toBeTruthy()
  })

  test('page has images grid', async () => {
    const imgsGrid = await page.$$('.v-images-grid_image_item')
    for(let i=0; i<imgsGrid.length; i++) {
      const imgsGridItem = imgsGrid[i],
      imgsGridItemSrc = await page.evaluate(imgsGridItem => imgsGridItem.getAttribute('src'), imgsGridItem)
      expect((imgsGridItemSrc.includes('.webp')) || (imgsGridItemSrc.includes('.png'))).toBeTruthy()
    }
  })

  test('page has image grid link', async () => {
    await page.evaluate(() => document.querySelector('.v-images-grid_link').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const imgGridLink = await page.$('.v-images-grid_link_card'),
    imgGridLinkHref = await page.evaluate(imgGridLink => imgGridLink.getAttribute('href'), imgGridLink)
    expect(imgGridLinkHref.includes('/infrastructure/')).toBeTruthy()

    const imgGridLinkImg = await page.$('.v-images-grid_link_card_image'),
    imgGridLinkImgSrc = await page.evaluate(imgGridLinkImg => imgGridLinkImg.getAttribute('src'), imgGridLinkImg)
    expect((imgGridLinkImgSrc.includes('.webp')) || (imgGridLinkImgSrc.includes('.png'))).toBeTruthy()
  })

  test('page has developer info', async () => {
    await page.evaluate(() => document.querySelector('.hero-developer').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const developerLogo = await page.$('.hero-developer_image'),
    developerLogoSrc = await page.evaluate(developerLogo => developerLogo.getAttribute('src'), developerLogo)
    expect(developerLogoSrc.includes('.svg')).toBeTruthy()

    const developerTitle = await page.$('.hero-developer_title'),
    developerTitleContent = await page.evaluate(developerTitle => developerTitle.textContent, developerTitle)
    expect(developerTitleContent.length).toBeGreaterThan(5)

    const developerAbout = await page.$('.hero-developer_text p'),
    developerAboutContent = await page.evaluate(developerAbout => developerAbout.textContent, developerAbout)
    expect(developerAboutContent.length).toBeGreaterThan(10)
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

  test('page has optional about content', async () => {
    await page.evaluate(() => document.querySelector('.v-image-block-slider_title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const optionalTitle = await page.$('.v-text-with-image_content h2'),
    optionalTitleContent = await page.evaluate(optionalTitle => optionalTitle.textContent, optionalTitle)
    expect(optionalTitleContent.length).toBeGreaterThan(5)

    const optionalAbout = await page.$('.v-text-with-image_content_text.user-text p'),
    optionalAboutContent = await page.evaluate(optionalAbout => optionalAbout.textContent, optionalAbout)
    expect(optionalAboutContent.length).toBeGreaterThan(10)

    const optionalImg = await page.$('.v-text-with-image_image_item'),
    optionalImgSrc = await page.evaluate(optionalImg => optionalImg.getAttribute('src'), optionalImg)
    expect((optionalImgSrc.includes('.webp')) || (optionalImgSrc.includes('.png'))).toBeTruthy()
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