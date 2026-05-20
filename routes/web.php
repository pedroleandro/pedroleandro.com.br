<?php

use CoffeeCode\Router\Router;

$router = new Router(url(), '@');

$router->namespace('App\Controllers\Web');

$router->get('/', 'HomeController@index');
$router->get('/sobre', 'PageController@about');
$router->get('/projetos', 'PageController@projects');
$router->get('/experiencias', 'PageController@experiences');
$router->get('/contato', 'PageController@contact');

$router->group(null);
$router->namespace('App\Controllers\Auth')->group('/arena');

$router->get('/login', 'AuthController@authenticate');

$router->group(null);
$router->namespace('App\Controllers\Web')->group('/error');
$router->get('/{errorCode}', 'ErrorController@error');

$router->dispatch();

if ($router->error()) {
    redirect("/error/{$router->error()}");
}