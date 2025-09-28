<?php

$this->testEngine();

if (!$this->getAccess('filterAllies', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $filterAlliesModel->removeData('filterAllies', $_GET['id']);
}

redirect($_SERVER['HTTP_REFERER']);
