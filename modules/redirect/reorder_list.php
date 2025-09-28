<?php

$this->testEngine();

if (!empty($_POST['redirects'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `redirect` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}
