<?php

$this->testEngine();

if (!$this->getAccess('redirect', 'edit')) {
    error403();
}

if (!empty($_POST['id'])) {

    $_POST['request'] = prepareUrl($_POST['request']);
    $_POST['redirect'] = prepareUrl($_POST['redirect']);

    $db->query(
        'UPDATE `redirect` 
         SET `request`=?s, `redirect`=?s
         WHERE `id`=?i',
        $_POST['request'],
        $_POST['redirect'],
        $_POST['id']
    );
}
