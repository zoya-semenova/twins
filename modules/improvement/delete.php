<?php

$this->testEngine();

if (!$this->getAccess('improvement', 'edit')) {
    error403();
}

if (isset($_GET['image_block_id']) && !empty($_GET['image_block_id'])) {
  $improvementModel->removeData('improvement_image_block', $_GET['image_block_id']);
}


redirect($_SERVER['HTTP_REFERER']);
