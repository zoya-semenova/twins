<?php

$this->testEngine();

if (!empty($_POST['bank'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `bank` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

if (!empty($_POST['mortgage'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `mortgage` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

if (!empty($_POST['conditions'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `conditions` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

