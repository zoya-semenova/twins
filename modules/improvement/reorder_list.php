<?php

$this->testEngine();

if (!empty($_POST['improvement_image_block'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `improvement_image_block` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

if (!empty($_POST['slide'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `improvement_slider` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}


