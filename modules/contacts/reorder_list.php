<?php

$this->testEngine();

if (!empty($_POST['contacts'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `contacts` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
    json(['ok'=>1]);
}

if (!empty($_POST['social'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `social_networks` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
    json(['ok'=>1]);
}
