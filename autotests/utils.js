const puppeteer = require('puppeteer')

const getBrowser = async (config = {}) => {
  const browser = await puppeteer.launch({
    args: [
      '--no-sandbox',
      '--window-size=1920,1040',
      '--single-process',
      '--no-zygote',
      '--disable-infobars',
      '--window-position=0,0'
    ],
    ignoreDefaultArgs: ['--enable-automation'],
    headless: true,
    ...config
  })
  const page = await browser.newPage()
  await page.setViewport({ width: 1920, height: 1040 })
  return { browser, page }
}
 
const clickElement = async (page, selector) => {
  await page.waitForSelector(selector)
  const element = await page.$(selector)
  try {
    element && await page.evaluate((element) => {
      const event = new MouseEvent('click')
      element.dispatchEvent(event)
    }, element)
  } catch (error) {
    console.log('Error')
    console.log(`Selector: ${selector}`)
    console.log(error)
  }
}

const getHref = async (page, selector, host) => {
  await page.waitForSelector(selector)
  const element = await page.$(selector)
  let href
  const isSvg = await page.evaluate(element => /svg/.test(element.namespaceURI), element)
  if (isSvg) {
    href = await page.evaluate(element => element.getAttributeNS('http://www.w3.org/1999/xlink', 'href'), element)
  } else {
    href = await page.evaluate(element => element.getAttribute('href'), element)
  }
  href = `${host}${href}`
  return href
}

const setDomainLocalStorage = async (browser, url, values) => {
  const page = await browser.newPage();
  await page.setRequestInterception(true);
  page.on('request', r => {
    r.respond({
      status: 200,
      contentType: 'text/plain',
      body: 'tweak me.',
    });
  });
  await page.goto(url);
  await page.evaluate(values => {
    for (const key in values) {
      localStorage.setItem(key, values[key]);
    }
  }, values);
  await page.close();
};

const localStorage = {
  turnOffBanners: 'true'
}

const { addAttach } = require("jest-html-reporters/helper")
const path = require('path')

const makeScreenshot = async(page, description) => {
  const data = await page.screenshot()
  await addAttach({
    attach: data,
    description: 'chess presence',
  })
}

module.exports = {
  getBrowser,
  clickElement,
  getHref,
  setDomainLocalStorage,
  localStorage,
  addAttach,
  path,
  makeScreenshot
}