const {
  getBrowser,
  getHref,
  clickElement,
  setDomainLocalStorage,
  localStorage
} = require('../utils')

const siteDomain = process.env.SITE_URL
jest.setTimeout(180 * 1000 * 3000)

const testUrl = siteDomain + 'catalog/'

let page
let browser

// export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/catalog/visual.test.js

describe('make sure visual is working', () => {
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

  test('visual block appear', async () => {
    const visualBlock = await page.$('.visual-pane_svg.visual-pane_graphics.__fade.__fade-show')
    expect(visualBlock).toBeTruthy()
  })

  test('on turn path hover popup is shown', async () => {
    await page.waitForSelector('.visual-pane_svg.visual-pane_graphics g')
    await page.hover('.visual-pane_svg.visual-pane_graphics g')
    await page.waitForTimeout(1000)

    await page.waitForSelector('.floor-popup')
    await page.waitForTimeout(1000)

    const popup = await page.$('.floor-popup')
    expect(popup).toBeTruthy()
  })

  test('turn path redirects to floor page on click', async () => {
    const currentUrl = await page.url()
    const floorsLinks = await page.$$('a.floor-choose-path')

    let isValid = true;
    for( let i = 0; isValid && i < floorsLinks.length; i++) {
      const floorsLinksHrefItem = floorsLinks[i],
      floorsLinksHref = await page.evaluate(floorsLinksHrefItem => floorsLinksHrefItem.getAttribute('href'), floorsLinksHrefItem)

      if (floorsLinksHref.includes('/catalog/')) {
        isValid = false
        let floorLink = siteDomain + floorsLinksHref
        await page.goto(floorLink, {
          waitUntil: 'networkidle0', 
          timeout: 0
        })
      }
    }

    const endUrl = await page.url()
    expect(currentUrl).not.toEqual(endUrl)
  })

  test('floor page has breadcrumbs block', async () => {
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 0).toBeTruthy()
  })

  test('floor page has heading', async () => {
    const pageTitle = await page.$('.floor-layout .wrapper h1'),
    pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
    expect(pageTitleContent.length).toBeGreaterThan(2)
  })

  test('floor page has tabs', async () => {
    let pageUrl = await page.url()
    
    if (pageUrl.includes('/commerce/')) {
      const tabs = await page.$$('.v-tabs_tab')
      if (tabs.length > 0) {
        expect(tabs.length > 0).toBeTruthy()
      }
    }
  })

  test('floor page has floors selector', async () => {
    let pageUrl = await page.url()

    if (pageUrl.includes('/catalog/')) {
      const floorsSelector = await page.$('.multiselect.flat-choose_select')
      expect(floorsSelector).toBeTruthy()
    }
  })

  test('floor page has complex scheme', async () => {
    const complexPlan = await page.$('.floor-layout_content_side .complex-plan .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    complexPlanSrc = await page.evaluate(complexPlan => complexPlan.getAttribute('src'), complexPlan)
    expect(complexPlan).toBeTruthy()
    expect(complexPlanSrc.includes('.svg')).toBeTruthy()

    const complexScheme = await page.$('.floor-layout_content_side .complex-plan-floors .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    complexSchemeSrc = await page.evaluate(complexScheme => complexScheme.getAttribute('src'), complexScheme)
    expect(complexScheme).toBeTruthy()
    expect(complexSchemeSrc.includes('.svg')).toBeTruthy()
  })

  test('floor page has floor plan', async () => {
    const floorPlan = await page.$('.floor-layout_content_plan .visual-pane .visual-pane_image.visual-pane_graphics.__fade.__fade-show'),
    floorPlanSrc = await page.evaluate(floorPlan => floorPlan.getAttribute('src'), floorPlan)

    expect(floorPlan).toBeTruthy()
    expect((floorPlanSrc.includes('floor_')) && (floorPlanSrc.includes('.svg'))).toBeTruthy()
  })

  test('on floor path hover popup is shown', async () => {
    await page.hover('.visual-pane_svg.visual-pane_graphics .floor-plan_path.__free')
    await page.waitForSelector('.premise-card.__popup')
    await page.waitForTimeout(1000)

    const popup = await page.$('.premise-card.__popup')
    expect(popup).toBeTruthy()

    const popupPlan = await page.$('.premise-card.__popup .card-plan_plan .card-plan_img'),
    popupPlanSrc = await page.evaluate(popupPlan => popupPlan.getAttribute('src'), popupPlan)
    expect(popupPlan).toBeTruthy()
    expect(popupPlanSrc.includes('.svg')).toBeTruthy()

    const popupPrice = await page.$('.premise-card_price.h4'),
    popupPriceContent = await page.evaluate(popupPrice => popupPrice.textContent, popupPrice)
    expect(popupPriceContent.length).toBeGreaterThan(5)
    
  })

  test('floor plan has streets', async () => {
    const planStreets = await page.$$('.v-streets_street')
    expect(planStreets.length > 0).toBeTruthy()
  })

  test('floor plan has compass', async () => {
    const planCompass = await page.$('.compass-icon'),
    planCompassSrc = await page.evaluate(planCompass => planCompass.getAttribute('src'), planCompass)
    expect(planCompass).toBeTruthy()
    expect(planCompassSrc.includes('.svg')).toBeTruthy()
  })

  test('floor plan has disclaimer text', async () => {
    const floorPlanDisclaimer = await page.$('.floor-layout_content_plan_desc .small-text'),
    floorPlanDisclaimerContent = await page.evaluate(floorPlanDisclaimer => floorPlanDisclaimer.textContent, floorPlanDisclaimer)
    expect(floorPlanDisclaimerContent.length).toBeGreaterThan(5)
  })

  test('floor has free flats', async () => {
    const freeObjectsOnPlan = await page.$$('.visual-pane_svg.visual-pane_graphics .floor-plan_path.__free')

    await page.evaluate(() => document.querySelector('.flat-choose_flats-title').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(1000)

    const freeObjectsList = await page.$$('.content-grid.__flat .premise-card')
    expect(freeObjectsOnPlan.length).toEqual(freeObjectsList.length)

    for(let i = 0; i < freeObjectsList.length; i++) {
      const objectListItem = freeObjectsList[i],
      objectListItemPrice = await objectListItem.$('.premise-card_price.h4'),
      objectListItemPriceContent = await page.evaluate(objectListItemPrice => objectListItemPrice.textContent, objectListItemPrice),
      objectListItemPlan = await objectListItem.$('.card-plan_img'),
      objectListItemPlanSrc = await page.evaluate(objectListItemPlan => objectListItemPlan.getAttribute('src'), objectListItemPlan),
      objectListItemFloorPlan = await objectListItem.$('.floor-plan-preview .visual-pane_image'),
      objectListItemFloorPlanSrc = await page.evaluate(objectListItemFloorPlan => objectListItemFloorPlan.getAttribute('src'), objectListItemFloorPlan)

      expect(objectListItemPriceContent.length > 5).toBeTruthy()
      expect(objectListItemPlanSrc.includes('.svg')).toBeTruthy()
      expect(objectListItemFloorPlanSrc.includes('.svg')).toBeTruthy()
    }
  })

  test('floor path navigates to floor page', async () => {
    await page.evaluate(() => document.querySelector('.floor-layout_content_plan_floor-wrap').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(500)

    let currentUrl = await page.url()

    await page.hover('.visual-pane_svg.visual-pane_graphics .floor-plan_path.__free')
    await clickElement(page, '.visual-pane_svg.visual-pane_graphics .floor-plan_path.__free')
    await page.waitForNavigation()

    let currentUrl2 = await page.url()
    expect(currentUrl).not.toEqual(currentUrl2)
  })

  test('flat page has breadcrumbs', async () => {
    await page.waitForTimeout(500)
    const breadcrumbs = await page.$$('.breadcrumbs .link')
    expect(breadcrumbs.length > 3).toBeTruthy()
  })

  test('flat page has plans tabs', async () => {
    const plansTabs = await page.$$('.v-tabs_tab')
    for(let i=0; i<plansTabs.length; i++) {
      const plansTabItem = plansTabs[i],
      plansTabItemContent = await page.evaluate(plansTabItem => plansTabItem.textContent, plansTabItem)
      expect((plansTabItemContent.includes('Планировка')) || (plansTabItemContent.includes('С мебелью')) || (plansTabItemContent.includes('На плане этажа')) || (plansTabItemContent.includes('На плане комплекса')))
    }
  })

  test('flat page has plans images', async () => {
    await clickElement(page, '.v-tabs_tab:not(.__active)')
    await page.waitForTimeout(1000)
    const plansImgs = await page.$$('.premise-plan_img')
    for (let i=0; i<plansImgs.length; i++) {
      const plansImgsItem = plansImgs[i],
      plansImgsItemSrc = await page.evaluate(plansImgsItem => plansImgsItem.getAttribute('src'), plansImgsItem)
      expect(plansImgsItemSrc.includes('.svg')).toBeTruthy()
    }

    const floorPlan = await page.$('.floor-plan-preview .visual-pane_image.visual-pane_graphics'),
    floorPlanSrc = await page.evaluate(floorPlan => floorPlan.getAttribute('src'), floorPlan)
    expect(floorPlanSrc.includes('.svg')).toBeTruthy()

    const complexPlan = await page.$('.plan-views_slider_slide .visual-pane.complex-plan .visual-pane_image.visual-pane_graphics'),
    complexPlanSrc = await page.evaluate(complexPlan => complexPlan.getAttribute('src'), complexPlan)
    expect(complexPlanSrc.includes('.svg')).toBeTruthy()
  })

  test('flat page has compass', async () => {
    const planCompass = await page.$('.compass-icon'),
    planCompassSrc = await page.evaluate(planCompass => planCompass.getAttribute('src'), planCompass)
    expect(planCompass).toBeTruthy()
    expect(planCompassSrc.includes('.svg')).toBeTruthy()
  })

  test('flat page has disclaimer text', async () => {
    const floorPlanDisclaimer = await page.$('.plan-views_notice_text'),
    floorPlanDisclaimerContent = await page.evaluate(floorPlanDisclaimer => floorPlanDisclaimer.textContent, floorPlanDisclaimer)
    expect(floorPlanDisclaimerContent.length).toBeGreaterThan(5)
  })

  test('flat page has info', async () => {
    await page.waitForTimeout(1000)
    const flatTitle = await page.$('.premise-info_title'),
    flatTitleContent = await page.evaluate(flatTitle => flatTitle.textContent, flatTitle)
    expect(flatTitleContent.length).toBeGreaterThan(5)
    expect(flatTitleContent.includes('-к квартира')).toBeTruthy()
  })

  test('flat page has square', async () => {
    const squareBlock = await page.$('.premise-info_specs_value'),
    squareBlockContent = await page.evaluate(squareBlock => squareBlock.textContent, squareBlock)
    
    const squareRegExp = /^\d.\.\d.\sм²$/gm,
    squareTest = squareRegExp.test(squareBlockContent)
    expect(squareTest).toBeTruthy()
  })

  test('flat page has price', async () => {
    const flatPrice = await page.$('.premise-info_top .premise-info_price')
    let flatPriceContent = await page.evaluate(flatPrice => flatPrice.textContent, flatPrice)
    flatPriceContent = flatPriceContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')

    const priceRegExp = /^(?!0\.00)[1-9]\d{0,2}(\s\d{3})*(\.\d\d)?\s₽$/gm,
    priceTest = priceRegExp.test(flatPriceContent)
    expect(priceTest).toBeTruthy()
  })

  test('flat page has feedback form', async () => {
    await clickElement(page, '.premise-info_bottom button.v-button')
    await page.waitForTimeout(500)

    const modalForm = await page.$('.modal-wrap .v-form.v-form-basic.form-modal_form')
    expect(modalForm).toBeTruthy()

    const modalTitle = await page.$('.form-modal_wrap h3'),
    modalTitleContent = await page.evaluate(modalTitle => modalTitle.textContent, modalTitle)
    expect(modalTitleContent.includes('Оставить заявку')).toBeTruthy()

    const modalFlatTitle = await page.$('.form-modal_desc .__bold'),
    modalFlatTitleContent = await page.evaluate(modalFlatTitle => modalFlatTitle.textContent, modalFlatTitle)
    expect(modalFlatTitleContent.includes('-к квартира')).toBeTruthy()

    const modalSquare = await page.$('.form-modal_desc p:nth-child(2)')
    let modalSquareContent = await page.evaluate(modalSquare => modalSquare.textContent, modalSquare)
    modalSquareContent = modalSquareContent.replace(/^\s\s*/, '').replace(/\s\s*$/, '')
    expect(modalSquareContent.includes('Площадь')).toBeTruthy()

    await clickElement(page, '.modal-wrap .v-form.v-form-basic.form-modal_form .v-button.v-form_submit')
    await page.waitForTimeout(400)

    const feedbackInputError = await page.$('.modal-wrap .v-form.v-form-basic.form-modal_form .v-input_input.__error')
    expect(feedbackInputError).toBeTruthy()

    await clickElement(page, '.modal-wrap .modal-body_close.__inside')
    await page.waitForTimeout(400)
  })

  test('flat page has pdf button', async () => {
    const pdfBtn = await page.$('.premise-info_bottom a.v-button'),
    pdfBtnHref = await page.evaluate(pdfBtn => pdfBtn.getAttribute('href'), pdfBtn),
    pdfBtnTarget = await page.evaluate(pdfBtn => pdfBtn.getAttribute('target'), pdfBtn)
    expect(pdfBtnHref.includes('/catalog/')).toBeTruthy()
    expect(pdfBtnHref.includes('/pdf/')).toBeTruthy()
    expect(pdfBtnTarget.includes('blank')).toBeTruthy()
  })

  test('flat page has payment info', async () => {
    await page.evaluate(() => document.querySelector('.premise-payment.bg-main-blue').scrollIntoView({behavior: 'smooth'}))
    await page.waitForTimeout(500)

    const paymentTitle = await page.$('.premise-payment_title'),
    paymentTitleContent = await page.evaluate(paymentTitle => paymentTitle.textContent, paymentTitle)
    expect(paymentTitleContent.includes('Способы покупки')).toBeTruthy()

    const paymentTerms = await page.$$('.premise-payment_list_item')
    for(let i=0; i<paymentTerms.length; i++) {
      const paymentTermsItem = paymentTerms[i],
      paymentTermsItemIcon = await paymentTermsItem.$('.premise-payment_list_item_icon'),
      paymentTermsItemIconSrc = await page.evaluate(paymentTermsItemIcon => paymentTermsItemIcon.getAttribute('src'), paymentTermsItemIcon),
      paymentTermsItemTitle = await paymentTermsItem.$('.premise-payment_list_item_title'),
      paymentTermsItemTitleContent = await page.evaluate(paymentTermsItemTitle => paymentTermsItemTitle.textContent, paymentTermsItemTitle),
      paymentTermsItemText = await paymentTermsItem.$('.premise-payment_list_item_desc p'),
      paymentTermsItemTextContent = await page.evaluate(paymentTermsItemText => paymentTermsItemText.textContent, paymentTermsItemText)
      expect(paymentTermsItemIconSrc.includes('.svg')).toBeTruthy()
      expect(paymentTermsItemTitleContent.length > 2).toBeTruthy()
      expect(paymentTermsItemTextContent.length > 3).toBeTruthy()
    }
  })
  
})