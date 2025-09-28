<?php

$this->testEngine();

if (!$this->getAccess('news', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $newsModel->removeData('news', $_GET['id']);
}
redirect($_SERVER['HTTP_REFERER']);
