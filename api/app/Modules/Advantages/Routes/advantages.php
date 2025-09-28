<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'advantages', 'as' => 'advantages'], function ($router) {
    $router->get('/list/', [
        'uses' =>'AdvantagesController@list'
    ]);
});
