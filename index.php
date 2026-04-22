<?php
require (__DIR__ .'/vendor/autoload.php');

use Slim\Factory\AppFactory;
use App\Controllers\HomeController;
use App\Controllers\ContactoController;
use App\Controllers\BlogController;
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

$app->get('/contacto', ContactoController::class.':index');

$app->get('/blog', BlogController::class.':index');


$app->run();