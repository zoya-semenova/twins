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

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/footer/footer.test.js

describe('make sure footer is working', () => {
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

  test('site has footer', async () => {
    await page.evaluate(() => document.querySelector('.v-footer').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const siteFooter = await page.$('.v-footer')
    expect(siteFooter).toBeTruthy()
  })

  test('footer has dev link', async () => {
    const footerDevLink = await page.$('.v-footer_dev_text a'),
    footerDevLinkHref = await page.evaluate(footerDevLink => footerDevLink.getAttribute('href'), footerDevLink);
    expect(footerDevLinkHref.includes('https://phoenix-cg.ru/')).toBeTruthy()
  })

  
  test('footer has policy link', async () => {
    const policyLink = await page.$('.v-footer .v-footer_politics'),
    policyLinkHref = await page.evaluate(policyLink => policyLink.getAttribute('href'), policyLink);
    expect(policyLinkHref.includes('.pdf')).toBeTruthy()
  })
  
})