const {
  getBrowser,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'contacts/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/contacts/contacts.test.js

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

  test('contacts page has heading', async () => {
    const pageTitle = await page.$('.contacts_title'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('page has text contents', async () => {
    const contactsInfoItems = await page.$$('.contacts_office_item')
    expect(contactsInfoItems.length > 0).toBeTruthy()
  })

  test('page has feedback form', async () => {
    await clickElement(page, 'button.v-button.contacts_callback')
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

  test('page has yandex map', async () => {
    const map = await page.$('.contacts_content_map_iframe')
    expect(map).toBeTruthy()
  })

})