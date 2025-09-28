<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'contacts', 'as' => 'contacts'], function ($router) {
    $router->get('/contacts/', [
        'uses' =>'ContactController@contacts'
    ]);
    $router->get('/social/', [
        'uses' =>'ContactController@social'
    ]);

});
