<?php

$this->testEngine();

if (!$this->getAccess('indexing', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $indexingModel->removeData('indexing', $_GET['id']);
}

redirect($_SERVER['HTTP_REFERER']);
