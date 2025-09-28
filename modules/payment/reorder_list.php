<?php

$this->testEngine();

if (!empty($_POST['payment'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `payment` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}
