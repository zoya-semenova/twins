<?php

$this->testEngine();

if (!empty($_POST['progress'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `progress` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}
