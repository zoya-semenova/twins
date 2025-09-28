<?php

$this->testEngine();

if (!$this->getAccess('media', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $mediaModel->removeData('media', $_GET['id']);
}

if (isset($_GET['platform_id']) && !empty($_GET['platform_id'])) {
  $mediaModel->removeData('media_platform', $_GET['platform_id']);
}
redirect($_SERVER['HTTP_REFERER']);
