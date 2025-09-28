<?php

$this->testEngine();

if (!$this->getAccess('seo', 'edit')) {
    error403();
}

if (!empty($_GET['seo_block_id'])) {
    $seoModel->removeData('seo_text_block', $_GET['seo_block_id']);
}

redirect($_SERVER['HTTP_REFERER']);
