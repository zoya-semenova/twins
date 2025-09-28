<?php

use HeadlessChromium\BrowserFactory;
use PCG\catalog\CatalogData;
use PCG\SectionText;

$this->testEngine();
$template->set_filenames([
  'head' => 'head_pdf.tpl',
  'footer' => 'footer_pdf.tpl',
  'module' => 'catalog/pdf-page.tpl']);

$template->assign_block_vars('show', [
    'FLOOR_ID'=>$rule['ids'][0],
    'FLAT_ID'=>$rule['ids'][1],
]);
