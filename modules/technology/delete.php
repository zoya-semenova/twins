<?php

$this->testEngine();

if (!$this->getAccess('technology', 'edit')) {
    error403();
}

if (isset($_GET['image_block_id']) && !empty($_GET['image_block_id'])) {
  $technologyModel->removeData('technology_image_block', $_GET['image_block_id']);
}

if (isset($_GET['slider_id']) && !empty($_GET['slider_id'])) {
  $technologyModel->removeData('technology_slider', $_GET['slider_id']);
}


redirect($_SERVER['HTTP_REFERER']);
