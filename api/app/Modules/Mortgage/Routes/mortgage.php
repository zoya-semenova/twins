<?php

/** @var \Laravel\Lumen\Routing\Router $router */

/**
 *
 * Имя группы роутов (as) именовать так же как и модуль в ЦМС
 *
 */


$router->group(['prefix' => 'mortgage', 'as' => 'mortgage'], function ($router) {
    $router->get('/tabs/', [
        'uses' =>'MortgageController@tabs'
    ]);

    $router->get('/list/', [
        'uses' =>'MortgageController@list'
    ]);

    $router->get('/filter-fields/', [
        'uses' =>'MortgageController@fields'
    ]);

});
