const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'docs/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/about/docs.test.js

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

  test('page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('page has docs block', async () => {
    const pageTitle = await page.$('.docs_title'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)

    const docLink = await page.$('.v-text-with-image_content .v-button.v-text-with-image_content_button'),
    docLinkHref = await page.evaluate(docLink => docLink.getAttribute('href'), docLink)
    expect(docLinkHref.includes('.pdf')).toBeTruthy()

    const houserfLinkImg = await page.$('.v-text-with-image_image_item'),
    houserfLinkImgSrc = await page.evaluate(houserfLinkImg => houserfLinkImg.getAttribute('src'), houserfLinkImg)
    expect(houserfLinkImgSrc.includes('.webp')).toBeTruthy()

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