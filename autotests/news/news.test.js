const {
    getBrowser,
    clickElement,
    setDomainLocalStorage,
    localStorage
  } = require('../utils')
  
  const siteDomain = process.env.SITE_URL
  jest.setTimeout(180 * 1000 * 3000)
  
  const testUrl = siteDomain + 'news/'
  
  let page
  let browser
  
  // export SITE_URL=https://twins.pg-test.ru/ && jest --config=jest.config.js autotests/news/news.test.js
  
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
  
    test('news page has heading', async () => {
      const pageTitle = await page.$('.news_title'),
      pageTitleContent = await page.evaluate(pageTitle => pageTitle.textContent, pageTitle)
      expect(pageTitleContent.length).toBeGreaterThan(2)
    })

    test('news page has news cards', async () => {
        const newsCards = await page.$$('.news-card')
        for (let i=0; i<newsCards.length; i++) {
            const newsCardsItem = await newsCards[i],
            newsCardsItemLink = await page.evaluate(newsCardsItem => newsCardsItem.getAttribute('href'), newsCardsItem),
            newsCardsItemImg = await newsCardsItem.$('.news-card_preview'),
            newsCardsItemImgSrc = await page.evaluate(newsCardsItemImg => newsCardsItemImg.getAttribute('src'), newsCardsItemImg),
            newsCardsItemTitle = await newsCardsItem.$('.news-card_title'),
            newsCardsItemTitleContent = await page.evaluate(newsCardsItemTitle => newsCardsItemTitle.textContent, newsCardsItemTitle),
            newsCardsItemDate = await newsCardsItem.$('.news-dates_publish'),
            newsCardsItemDateContent = await page.evaluate(newsCardsItemDate => newsCardsItemDate.textContent, newsCardsItemDate)

            expect(newsCardsItemLink.length > 6).toBeTruthy()
            expect(newsCardsItemLink.includes('/news/')).toBeTruthy()
            expect((newsCardsItemImgSrc.includes('.jpg')) || (newsCardsItemImgSrc.includes('.webp'))).toBeTruthy()
            expect(newsCardsItemTitleContent.length > 1).toBeTruthy()
            expect(newsCardsItemDateContent.length > 1).toBeTruthy()
        }
    })

    test('news page item has contents', async () => {
        await clickElement(page, '.news-card')
        await page.waitForNavigation()
    })

    test('news page item has back links', async () => {
        const backLink = await page.$('.news.page .link.__with-icon'),
        backLinkHref = await page.evaluate(backLink => backLink.getAttribute('href'), backLink)
        expect(backLinkHref.includes('/news/')).toBeTruthy()
    })

    test('news page item has preview image', async () => {
        const previewImg = await page.$('.news-content_image'),
        previewImgSrc = await page.evaluate(previewImg => previewImg.getAttribute('src'), previewImg)
        expect((previewImgSrc.includes('.jpg')) || (previewImgSrc.includes('.webp'))).toBeTruthy()
    })

    test('news page item has title', async () => {
        const newsItemTitle = await page.$('.news-content_title'),
        newsItemTitleContent = await page.evaluate(newsItemTitle => newsItemTitle.textContent, newsItemTitle)
        expect(newsItemTitleContent.length > 2).toBeTruthy()
    })

    test('news page item has other news block', async () => {
        await page.evaluate(() => document.querySelector('.news-latest_title').scrollIntoView({behavior: 'smooth'}))
        await page.waitForTimeout(1500)

        const newsCards = await page.$$('.news-card')
        for (let i=0; i<newsCards.length; i++) {
            const newsCardsItem = await newsCards[i],
            newsCardsItemLink = await page.evaluate(newsCardsItem => newsCardsItem.getAttribute('href'), newsCardsItem),
            newsCardsItemImg = await newsCardsItem.$('.news-card_preview'),
            newsCardsItemImgSrc = await page.evaluate(newsCardsItemImg => newsCardsItemImg.getAttribute('src'), newsCardsItemImg),
            newsCardsItemTitle = await newsCardsItem.$('.news-card_title'),
            newsCardsItemTitleContent = await page.evaluate(newsCardsItemTitle => newsCardsItemTitle.textContent, newsCardsItemTitle),
            newsCardsItemDate = await newsCardsItem.$('.news-dates_publish'),
            newsCardsItemDateContent = await page.evaluate(newsCardsItemDate => newsCardsItemDate.textContent, newsCardsItemDate)

            expect(newsCardsItemLink.length > 6).toBeTruthy()
            expect(newsCardsItemLink.includes('/news/')).toBeTruthy()
            expect((newsCardsItemImgSrc.includes('.jpg')) || (newsCardsItemImgSrc.includes('.webp'))).toBeTruthy()
            expect(newsCardsItemTitleContent.length > 1).toBeTruthy()
            expect(newsCardsItemDateContent.length > 1).toBeTruthy()
        }
    })
  
  })