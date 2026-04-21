<?php
require (__DIR__ .'/vendor/autoload.php');

use Slim\Factory\AppFactory;
use App\Controllers\HomeController;
use Slim\Views\Twig;
use Slim\Views\TwigMiddleware;

$app = AppFactory::create();

$twig= Twig::create('templates',['cache'=>false]);
$app->add(TwigMiddleware::create($app,$twig));

// 🔥 SOLUCIÓN
$app->setBasePath('/slim4');

$app->addRoutingMiddleware();
$app->addErrorMiddleware(true, true, true);

$app->get('/',HomeController::class.':index' );


$app->get('/contacto', function($request, $response, $args){
    $response->getBody()->write('Pagina contacto');
    return $response;
});

$app->get('/blog', function($request, $response, $args){
    $response->getBody()->write('Pagina blog');
    return $response;
});


$app->run();