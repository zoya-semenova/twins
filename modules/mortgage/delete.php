<?php

$this->testEngine();

if (!$this->getAccess('mortgage', 'edit')) {
    error403();
}

if (isset($_GET['conditions_id']) && !empty($_GET['conditions_id'])) {
    $mortgageModel->removeData('conditions', $_GET['conditions_id']);
}

if (isset($_GET['bank_id']) && !empty($_GET['bank_id'])) {
    $mortgageModel->removeData('bank', $_GET['bank_id']);
}

if (isset($_GET['mortgage_id']) && !empty($_GET['mortgage_id'])) {
    $mortgageModel->removeData('mortgage', $_GET['mortgage_id']);
}

redirect($_SERVER['HTTP_REFERER']);
