<?php

$this->testEngine();

if (!$this->getAccess('payment', 'edit')) {
    error403();
}

if (isset($_GET['payment_id']) && !empty($_GET['payment_id'])) {
    $paymentModel->removeData('payment', $_GET['payment_id']);
}

redirect($_SERVER['HTTP_REFERER']);
