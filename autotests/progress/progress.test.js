const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'progress/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/progress/progress.test.js

describe('make sure progress page is working', () => {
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
    const pageTitle = await page.$('.progress_title'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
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

  test('page has progress albums', async () => {
    await page.evaluate(() => document.querySelector('.progress_title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const progressAlbums = await page.$$('.album-slider_slide')
    for (let i=0; i<progressAlbums.length; i++) {
      const progressAblumItem = await progressAlbums[i],
      progressAblumItemBg = await page.evaluate(progressAblumItem => progressAblumItem.getAttribute('style'), progressAblumItem)
      expect(progressAblumItemBg.includes('.webp')).toBeTruthy()

      const albumName = await progressAblumItem.$('.albums-slider_slide_title'),
      albumNameContent = await page.evaluate(albumName => albumName.textContent, albumName)
      expect(albumNameContent.length > 1).toBeTruthy()

      
    }
  })

})