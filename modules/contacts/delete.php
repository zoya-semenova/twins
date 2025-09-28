<?php

$this->testEngine();

if (!$this->getAccess('contacts', 'edit')) {
    error403();
}

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $contactsModel->removeData('contacts', $_GET['id']);
}

if (isset($_GET['social_id']) && !empty($_GET['social_id'])) {
  $contactsModel->removeData('social_networks', $_GET['social_id']);
}

redirect($_SERVER['HTTP_REFERER']);
