<?php

$this->testEngine();

if (!empty($_POST['indexing'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `indexing` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}
