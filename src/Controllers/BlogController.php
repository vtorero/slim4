<?php
namespace App\Controllers;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Slim\Views\Twig;

class BlogController{
    function index($req,$res,$args){
        $view = Twig::fromRequest($req);
        $parametros=['title'=>'Pagina Blog / Sitio Web' ];
        return $view->render($res,"blog.html",$parametros);

       }
}