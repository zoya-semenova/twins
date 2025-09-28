<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'about', 'as' => 'about'], function ($router) {
    $router->get('/index/', [
        'uses' =>'AboutController@index'
    ]);

});
