<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'media', 'as' => 'media'], function ($router) {
    $router->get('/list/', [
        'uses' =>'MediaController@list'
    ]);

});
