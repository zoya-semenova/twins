<?php
$this->testEngine();

if (!$this->getAccess('redirect', 'edit')) {
    error403();
}

$id = !empty($_GET['id']) && is_numeric($_GET['id']) ? $_GET['id'] : 0;

if ($_POST) {
    $_POST['redirect__request'] = prepareUrl($_POST['redirect__request']);
    $_POST['redirect__redirect'] = prepareUrl($_POST['redirect__redirect']);

    $id = $redirectModel->setData($_POST, $id, $_FILES);

    if (detectAjax()) {
        exit(json_encode(['id' => $id]));
    }
    redirect('?load=redirect&action=list');
}

$redirectForm = new formCreator($redirectModel, $template, 'redirect', [
    'request' => [
        'title' => 'URL запроса',
        'hint' => 'URL запроса без указания домена'
    ],
    'redirect' => [
        'title' => 'URL редиректа',
        'hint' => 'URL редиректа без указания домена'
    ],
], $id);

\PCG\Pages::createEditPage([
    'title' => ($id === 0 ? 'Создание' : 'Редактирование').' редиректа',
    'blocks' => [
        'Общие параметры' => [
            'FORM'      => $redirectForm->createForm(),
        ],
    ],
], $template);
