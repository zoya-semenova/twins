<?php

$this->testEngine();

if (!empty($_POST['finishing_image_block'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `finishing_image_block` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

if (!empty($_POST['slide'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `technology_slider` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}


