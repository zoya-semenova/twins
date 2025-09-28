<?php

$this->testEngine();

if (!$this->getAccess('catalog', 'edit')) {
    error403();
}

if (isset($_GET['complex_id']) && !empty($_GET['complex_id'])) {
    $catalogModel->removeData('cat_complex', $_GET['complex_id']);
}

if (isset($_GET['turn_id']) && !empty($_GET['turn_id'])) {
    $catalogModel->removeData('cat_turn', $_GET['turn_id']);
}

if (isset($_GET['section_id']) && !empty($_GET['section_id'])) {
    $catalogModel->removeData('cat_section', $_GET['section_id']);
}

if (isset($_GET['floor_id']) && !empty($_GET['floor_id'])) {
    $catalogModel->removeData('cat_floor', $_GET['floor_id']);
}

if (isset($_GET['flat_id']) && !empty($_GET['flat_id'])) {
    $catalogModel->removeData('cat_flat', $_GET['flat_id']);
}

if (isset($_GET['street_id']) && !empty($_GET['street_id'])) {
    $catalogModel->removeData('cat_street', $_GET['street_id']);
}

if (isset($_GET['type_id']) && !empty($_GET['type_id'])) {
    $catalogModel->removeData('cat_type', $_GET['type_id']);
}

if (!empty($_GET['features_id'])) {
    $catalogModel->removeData('flat_features', $_GET['features_id']);
    $db->query('DELETE FROM `flat_features_view` WHERE flat_features_id=?i', $_GET['features_id']);

}

redirect($_SERVER['HTTP_REFERER']);
