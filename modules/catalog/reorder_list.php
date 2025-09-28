<?php

$this->testEngine();

if (!empty($_POST['complex_info'])) {
    foreach ($_POST['order'] as $id => $order) {
        $db->query('UPDATE `complex_info` SET `order`=?i WHERE `id`=?i', $order, $id);
    }
}

if (!empty($_POST['cat_complex'])) {
  foreach ($_POST['order'] as $id => $order) {
      $db->query('UPDATE `cat_complex` SET `order`=?i WHERE `id`=?i', $order, $id);
  }
}

if (!empty($_POST['view'])) {
  foreach ($_POST['order'] as $id => $order) {
      $db->query('UPDATE `cat_view` SET `order`=?i WHERE `id`=?i', $order, $id);
  }
}

if (!empty($_POST['flat'])) {
  foreach ($_POST['order'] as $id => $order) {
      $db->query('UPDATE `cat_flat` SET `order`=?i WHERE `id`=?i', $order, $id);
  }
}
