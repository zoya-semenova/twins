const {
  getBrowser,
  getHref,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'parking/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/catalog/parking.test.js

describe('make sure parking is working', () => {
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

  test('parking page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('parking page has heading', async () => {
    const pageTitle = await page.$('.floor-layout.premise-choose h1'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('page has parking', async () => {
    const parking = await page.$('.floor-layout_content .floor-plan_offscreen-plan')
    expect(parking).toBeTruthy()
  })

  test('parking tabs switching works, flats count changes', async () => {
    let pageUrl1 = page.url()
    let parkingCells1 = await page.$$('.visual-pane_svg.visual-pane_graphics.__fade.__fade-show g.floor-plan_path.__free')
    expect(pageUrl1.includes('?turnId=4')).toBeTruthy()

    await page.waitForSelector('.v-tabs.__horizontal')
    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForResponse(response => response.status() === 200)
    await page.waitForTimeout(1000)

    let pageUrl2 = page.url()
    let parkingCells2 = await page.$$('.visual-pane_svg.visual-pane_graphics.__fade.__fade-show g.floor-plan_path.__free')

    expect(pageUrl2.includes('?turnId=5')).toBeTruthy()
    expect(parkingCells1.length < parkingCells2.length).toBeTruthy()

    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForTimeout(1000)

    let pageUrl3 = page.url()
    let parkingCells3 = await page.$$('.visual-pane_svg.visual-pane_graphics.__fade.__fade-show g.floor-plan_path.__free')
    expect(pageUrl3.includes('?turnId=4')).toBeTruthy()
    expect(parkingCells1.length === parkingCells3.length).toBeTruthy()   
  })

  test('on parking item hover popup shows', async () => {
    let parkingCells4 = await page.$$('.visual-pane_svg.visual-pane_graphics.__fade.__fade-show g.floor-plan_path.__free')
    if (parkingCells4.length > 0) {
      await page.hover('g.floor-plan_path.__free')
      await page.waitForTimeout(1000)

      const parkingPopup = await page.$('.premise-card.__popup')
      expect(parkingPopup).toBeTruthy()

      const parkingPopupTitle = await page.$('.premise-card_title .p.premise-card_title_text.__bold'),
      parkingPopupTitleContent = await page.evaluate(parkingPopupTitle => parkingPopupTitle.textContent, parkingPopupTitle)
      expect(parkingPopupTitleContent.includes('Место №')).toBeTruthy()
      expect(parkingPopupTitleContent.length > 7).toBeTruthy()

      const parkingPopupSquare = await page.$('.premise-card_content .premise-card_props.small-text'),
      parkingPopupSquareContent = await page.evaluate(parkingPopupSquare => parkingPopupSquare.textContent, parkingPopupSquare)

      expect(parkingPopupSquareContent.includes('Площадь')).toBeTruthy()
      expect(parkingPopupSquareContent.length > 10).toBeTruthy()
    }
  })

  test('parking page has complex scheme', async () => {
    const complexPlan = await page.$('.floor-layout_content_side .complex-plan .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    complexPlanSrc = await page.evaluate(complexPlan => complexPlan.getAttribute('src'), complexPlan)
    expect(complexPlan).toBeTruthy()
    expect(complexPlanSrc.includes('.svg')).toBeTruthy()
  })

  test('parking page has disclaimer text', async () => {
    const disclaimerText = await page.$('.floor-layout_content_plan_desc .small-text'),
    disclaimerTextContent = await page.evaluate(disclaimerText => disclaimerText.textContent, disclaimerText)
    expect(disclaimerTextContent.length > 10).toBeTruthy()
  })

  test('parking page has free parkings list', async () => {
    await page.evaluate(() => document.querySelector('.v-footer').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const parkList = await page.$$('.premise-card-inline')
    for (let i=0; i<parkList.length; i++) {
      const parkListItem = parkList[i],
      parkListItemNum = await parkListItem.$('.premise-card-inline_content .p:first-child'),
      parkListItemNumContent = await page.evaluate(parkListItemNum => parkListItemNum.textContent, parkListItemNum)
      expect(parkListItemNumContent.length > 0).toBeTruthy()

      const parkListItemSquare = await parkListItem.$('.premise-card-inline_content .p:nth-child(2)')
      let parkListItemSquareContent = await page.evaluate(parkListItemSquare => parkListItemSquare.textContent, parkListItemSquare)
      parkListItemSquareContent = parkListItemSquareContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')

      const squareRegExp = /^\d*\.\d*\sм²$/gm
      let squareTest = squareRegExp.test(parkListItemSquareContent)
      expect(squareTest).toBeTruthy()

      const parkListItemType = await parkListItem.$('.premise-card-inline_content .p:nth-child(3)')
      let parkListItemTypeContent = await page.evaluate(parkListItemType => parkListItemType.textContent, parkListItemType)
      expect((parkListItemTypeContent.includes('Крытый')) || parkListItemTypeContent.includes('Открытый')).toBeTruthy()
    }
  })

  test('parking list item has feedback modal', async () => {
    await clickElement(page, '.premise-card-inline .premise-card-inline_button')

    const modalForm = await page.$('.modal-wrap .v-form.v-form-basic.form-modal_form')
    expect(modalForm).toBeTruthy()

    const modalTitle = await page.$('.form-modal_wrap h3'),
    modalTitleContent = await page.evaluate(modalTitle => modalTitle.textContent, modalTitle)
    expect(modalTitleContent.includes('Оставить заявку')).toBeTruthy()

    const modalFlatTitle = await page.$('.form-modal_desc .__bold'),
    modalFlatTitleContent = await page.evaluate(modalFlatTitle => modalFlatTitle.textContent, modalFlatTitle)
    expect(modalFlatTitleContent.includes('Место №')).toBeTruthy()

    const modalSquare = await page.$('.form-modal_desc p:nth-child(2)')
    let modalSquareContent = await page.evaluate(modalSquare => modalSquare.textContent, modalSquare)
    modalSquareContent = modalSquareContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')
    expect(modalSquareContent.includes('Площадь')).toBeTruthy()

    await clickElement(page, '.modal-wrap .v-form.v-form-basic.form-modal_form .v-button.v-form_submit')
    await page.waitForTimeout(1000)

    const feedbackInputError = await page.$('.modal-wrap .v-form.v-form-basic.form-modal_form .v-input_input.__error')
    expect(feedbackInputError).toBeTruthy()

    await clickElement(page, '.modal-wrap .modal-body_close.__inside')
    await page.waitForTimeout(1000)

  })

  test('parking page has feedback form', async () => {
    await clickElement(page, '.v-form.v-form-basic.v-form-inline_form button.v-button.v-form_submit')
    await page.waitForTimeout(1000)

    const feedbackInputErrorInline = await page.$('.v-form.v-form-basic.v-form-inline_form .v-input_input.__error.__white')
    expect(feedbackInputErrorInline).toBeTruthy()

    const feedbackPolicy = await page.$('.v-form-inline .v-form-inline_agreement a.small-text.__bold'),
    feedbackPolicyHref = await page.evaluate(feedbackPolicy => feedbackPolicy.getAttribute('href'), feedbackPolicy)
    expect(feedbackPolicyHref.includes('.pdf'))
  })
  
})