const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')
  
const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 2000)

const testUrl = siteDomain

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/header/header.test.js

describe('make sure header is working', () => {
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

  test('site has header block', async () => {
    const siteHeader = await page.$('.v-header-desktop');
    expect(siteHeader).toBeTruthy()
  })

  test('site header has logo', async () => {
    const headerLogo = await page.$('.v-header-desktop_logo_img'),
    headerLogoSrc = await page.evaluate(headerLogo => headerLogo.getAttribute('src'), headerLogo)

    expect(headerLogo).toBeTruthy()
    expect(headerLogoSrc.includes('.svg')).toBeTruthy()
  })

  test('site header has menu, phone', async () => {
    const siteMenuLinks = await page.$$('.v-nav .v-nav-item_head')
    expect(siteMenuLinks.length > 1).toBeTruthy()

    const siteHeaderPhone = await page.$('.v-header-desktop_contacts a.v-header-desktop_contacts_phone'),
    siteHeaderPhoneLink = await page.evaluate(siteHeaderPhone => siteHeaderPhone.getAttribute('href'), siteHeaderPhone)
    expect(siteHeaderPhoneLink.includes('tel:')).toBeTruthy()
  })

  test('site header has feedback form', async () => {
    await clickElement(page, '.v-header-desktop_contacts .v-button.v-header-desktop_feedback')
    await page.waitForTimeout(400)

    const modalFeedbackForm = await page.$('.modal-wrap .v-form.v-form-basic.form-modal_form')
    expect(modalFeedbackForm).toBeTruthy()

    await clickElement(page, '.modal-wrap .v-form.v-form-basic.form-modal_form .v-button.v-form_submit')
    await page.waitForTimeout(400)

    const feedbackInputError = await page.$('.modal-wrap .v-form.v-form-basic.form-modal_form .v-input_input.__error')
    expect(feedbackInputError).toBeTruthy()

    await clickElement(page, '.modal-wrap .modal-body_close.__inside')
    await page.waitForTimeout(400)
  })
  
})