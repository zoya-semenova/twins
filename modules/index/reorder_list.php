<?php

$this->testEngine();

if (!empty($_POST['index_image_block'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `index_image_block` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}


