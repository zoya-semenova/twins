<?php

$this->testEngine();

if (!$this->getAccess('finishing', 'edit')) {
    error403();
}

if (isset($_GET['image_block_id']) && !empty($_GET['image_block_id'])) {
  $finishingModel->removeData('finishing_image_block', $_GET['image_block_id']);
}


redirect($_SERVER['HTTP_REFERER']);
