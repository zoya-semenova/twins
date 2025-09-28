<?php

$this->testEngine();

if (!empty($_POST['cat_infrastructure'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `cat_infrastructure` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

if (!empty($_POST['infrastructure_image_block'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `infrastructure_image_block` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}


