<?php

global $template;
global $engine_path;
global $LANG;
include_once $engine_path.'/includes/components/settings/langAdminClass.php';

$langAdmin = new langAdminClass($template, $engine_path, $LANG);
$temp = $langAdmin->setConstWords();
$_access = [
    'admin' => [
        'title' => $langAdmin->setArrayMeanings('AD_ACCESS_ADMIN_PANEL'),
        'items' => [
            'admin'              => ['title' => $langAdmin->setArrayMeanings('AD_ACCESS_SISTEM_ADMIN_PANEL'), 'type' => 'checkbox', 'default' => false, 'hint' => $langAdmin->setArrayMeanings('AD_ACCESS_SISTEM_ADMIN_PANEL_TOOLTIP')],
            'sections'           => ['title' => $langAdmin->setArrayMeanings('AD_MANAGE_SECTIONS'), 'type' => 'checkbox', 'default' => false, 'hint' => $langAdmin->setArrayMeanings('AD_MANAGE_SECTIONS_TOOLTIP')],
            'sections_content'   => ['title' => $langAdmin->setArrayMeanings('AD_EDITING_INFORMATION_SECTIONS'), 'type' => 'checkbox', 'default' => false, 'hint' => $langAdmin->setArrayMeanings('AD_EDITING_INFORMATION_SECTIONS_TOOLTIP')],
            'templates'          => ['title' => $langAdmin->setArrayMeanings('AD_EDITING_TEMPLATES'), 'type' => 'checkbox', 'default' => false, 'hint' => $langAdmin->setArrayMeanings('AD_EDITING_TEMPLATES_ACCESS_TOOLTIP')],
            'robots_txt'         => ['title' => $langAdmin->setArrayMeanings('AD_EDITING_ROBOTS'), 'type' => 'checkbox', 'default' => false, 'hint' => $langAdmin->setArrayMeanings('AD_EDITING_ROBOTS_TOOLTIP')],
            'users'              => ['title' => $langAdmin->setArrayMeanings('AD_USER_MANAGMENT'), 'type' => 'checkbox', 'default' => false, 'hint' => $langAdmin->setArrayMeanings('AD_USER_MANAGMENT_TOOLTIP')],
            'stat'               => ['title' => 'Статистика загрузки сайта', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, пользователь увидит статистику по формировнаии страницы сайта'],
            'clear_cache'        => ['title' => 'Кнопка кэша/сборка проекта', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, пользователю будет доступна кнопка'],
            'applied_migrations' => ['title' => 'Применение миграций', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, пользователь сможет применять миграции'],
            'view_errors'        => ['title' => 'Просмотр ошибок', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, пользователь сможет смотреть ошибки сайта'],
            'instruction_edit'   => ['title' => 'Редактирование инструкции', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, пользователь сможет редактировать инструкции в разделах сайта'],
            'email'              => ['title' => 'Редактирование Email', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, пользователь сможет добавлять электронные почты.'],
            'logs'               => ['title' => 'Логирование действий пользователя', 'type' => 'checkbox', 'default' => true, 'hint' => 'Если эта функция включена, все действия пользователя будут легироваться.'],
            'cache_or_build'     => ['title' => 'Функционал кеширования / сборки ', 'type' => 'checkbox', 'default' => false, 'hint' => 'Если эта функция включена, то будет доступен сброс кеша, если отключена то будет фронтенд сборка проекта'],
          ],
        ],
  ];
