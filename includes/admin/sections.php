<?php

$pcgCore->testEngine();

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$template->assign_vars($temp);

if (!$pcgCore->getAccess('admin', 'sections')) {
    error403();
}

$sections = $pcgCore->getSections(0, 0, (isset($_REQUEST['lang']) && $_REQUEST['lang']) ? $_REQUEST['lang'] : null);
$template->assign_block_vars('list', ['SECTIONS' => $pcgCore->makeSectionsList($sections)]);

$template->assign_block_vars('list.add', ['LINK' => $SITE_URL.'/'.ADMIN_PATH.'/section_add.php']);

$selected_lang = ($_REQUEST && isset($_REQUEST['lang']) && $_REQUEST['lang'] ? LangSettings::getInstance()->getLanguage($_REQUEST['lang']) : null);
$langs = LangSettings::getInstance()->getListForDropdown();
$template->assign_block_vars('list.filters', []);
foreach ($langs as $lang) {
    $template->assign_block_vars('list.filters.lang', $lang);

    if ($lang['CODE'] === $selected_lang) {
        $template->assign_block_vars('list.filters.lang.selected', []);
    } else {
        $template->assign_block_vars('list.filters.lang.unselected', []);
    }
}
