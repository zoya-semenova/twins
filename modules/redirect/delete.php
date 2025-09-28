<?php

$this->testEngine();

if (!$this->getAccess('redirect', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $redirectModel->removeData('redirect', $_GET['id']);
}

redirect($_SERVER['HTTP_REFERER']);
