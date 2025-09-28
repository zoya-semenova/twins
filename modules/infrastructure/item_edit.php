<?php

$catGet = !empty($_GET['cat_id']) ? $_GET['cat_id'] : '';
$redirectCat = !empty($_POST['infrastructure_object__cat_infrastructure_id'])
            ? "&cat_id={$_POST['infrastructure_object__cat_infrastructure_id']}"
            : '';

$id = \PCG\Pages::initEditPage( $this,'infrastructure','edit',$infrastructureModel,"?load=infrastructure&action=item_list{$redirectCat}");

$typesForm = new formCreator($infrastructureModel, $template, 'infrastructure_object', [
    'cat_infrastructure_id' => [
        'title' => 'Категория объекта',
        'value' => $catGet,
    ],
    'title' => [
        'title' => 'Название объекта',
    ],
    'address' => [
        'title' => 'Адрес объекта',
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' категории инфраструктуры',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $typesForm->createForm(),
        ],
        'Местоположение на карте'=>[
            $typesForm->createFormMap('title', 'latitude', 'longitude', '13', '56.9178', '60.6157'),
        ],
    ],
], $template);
