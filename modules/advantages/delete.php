<?php

$this->testEngine();

if (!$this->getAccess('progress', 'edit')) {
    error403();
}

if (!empty($_GET['advantages_id'])) {
    $progressModel->removeData('advantages', $_GET['advantages_id']);
}

redirect($_SERVER['HTTP_REFERER']);
