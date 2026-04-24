<?php 

require_once __DIR__ . '/../app/core/Autoload.php';
require_once __DIR__ . '/../app/config/Config.php';

use app\core\Router;

$router = new Router();

$router->get('/clientes', 'ClienteController@index');
$router->get('/clientes/cadastrar', 'ClienteController@cadastrar');
$router->post('/clientes/salvar', 'ClienteController@salvar');

$router->get('/clientes/editar', 'ClienteController@editar');
$router->post('/clientes/atualizar', 'ClienteController@atualizar');

$router->get('/clientes/excluir', 'ClienteController@excluir');


$router->run();
