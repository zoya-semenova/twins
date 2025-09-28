<?php

use HeadlessChromium\BrowserFactory;
use HeadlessChromium\Page;

$browserFactory = new BrowserFactory('/usr/bin/chromium-browser');
$browserFactory->addOptions(['noSandbox' => true]);
$browser = $browserFactory->createBrowser();

try {
    // creates a new page and navigate to an URL
    $page = $browser->createPage();
    $page->navigate("{$GLOBALS['SITE_URL']}/catalog/{$rule['ids'][0]}/{$rule['ids'][1]}/pdf-page/")->waitForNavigation(Page::NETWORK_IDLE, 10000);
    // pdf
    $page->pdf(['printBackground' => false])->saveToFile("{$engine_path}/data/pdf/{$rule['ids'][1]}.pdf");

    if(file_exists("{$engine_path}/data/pdf/{$rule['ids'][1]}.pdf")){
      header('Content-type:application/pdf');
      header('Content-disposition: inline; filename="'.$filename.'"');
      header('content-Transfer-Encoding:binary');
      header('Accept-Ranges:bytes');
      readfile("{$GLOBALS['SITE_URL']}/data/pdf/{$rule['ids'][1]}.pdf");
    }

} finally {
    // bye
    $browser->close();
}
