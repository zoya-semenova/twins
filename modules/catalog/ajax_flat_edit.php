<?php

$this->testEngine();

if (!$this->getAccess('catalog', 'edit')) {
    error403();
}

if (!empty($_POST['id'])) {
    if ($_POST['type'] == 'null') {
        $_POST['type'] = 0;
    }
    $db->query(
        'UPDATE `cat_flat`
                SET `num`=?s,
                    `area`=?s,
                    `price`=?i,
                    `room`=?s,
                    `cat_status_id`=?i,
                    `cat_view_id`=?i
                WHERE `id`=?i',
        $_POST['cat_flat__num'],
        $_POST['area'],
        $_POST['price'],
        $_POST['room'],
        $_POST['status'],
        $_POST['view'],
        $_POST['id']
    );
    json(['ok'=>1]);
}
