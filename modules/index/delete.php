<?php

$this->testEngine();

if (!$this->getAccess('index', 'edit')) {
    error403();
}

if (!empty($_GET['image_block_id'])) {
    $seoModel->removeData('index_image_block', $_GET['image_block_id']);
}

redirect($_SERVER['HTTP_REFERER']);
