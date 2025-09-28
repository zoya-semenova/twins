<?php

$this->testEngine();

if (!$this->getAccess('infrastructure', 'edit')) {
    error403();
}

if (isset($_GET['cat_id']) && !empty($_GET['cat_id'])) {
    $infrastructureModel->removeData('cat_infrastructure', $_GET['cat_id']);
}

if (isset($_GET['item_id']) && !empty($_GET['item_id'])) {
    $infrastructureModel->removeData('infrastructure_object', $_GET['item_id']);
}

if (isset($_GET['image_block_id']) && !empty($_GET['image_block_id'])) {
  $infrastructureModel->removeData('infrastructure_image_block', $_GET['image_block_id']);
}


redirect($_SERVER['HTTP_REFERER']);
