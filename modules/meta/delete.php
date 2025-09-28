<?php

$this->testEngine();

if (!$this->getAccess('meta', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $metaModel->removeData('cat_filter_meta', $_GET['id']);
}

if (isset($_GET['section_id']) && !empty($_GET['section_id'])) {
    $metaModel->removeData('cat_section_meta', $_GET['id']);
}

redirect($_SERVER['HTTP_REFERER']);
