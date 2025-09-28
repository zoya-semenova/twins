<?php

$this->testEngine();

if (!$this->getAccess('progress', 'edit')) {
    error403();
}

if (!empty($_GET['progress_id'])) {
    $progressModel->removeData('progress', $_GET['progress_id']);
}

redirect($_SERVER['HTTP_REFERER']);
