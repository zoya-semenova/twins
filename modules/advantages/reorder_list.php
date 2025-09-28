<?php

$this->testEngine();

if (!empty($_POST['advantages'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `advantages` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
    json(['ok'=>1]);
}
