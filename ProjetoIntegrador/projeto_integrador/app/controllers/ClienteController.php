<?php

namespace app\controllers;

use app\core\Controller;
use app\models\Cliente;
use app\services\ClienteService;

class ClienteController extends Controller
{
    private ClienteService $service;

    public function __construct() {
        $this->service = new ClienteService();
    }

    public function index() {
        $data['clientes'] = $this->service->getClientes();
        $this->view('usuarios/cliente_list', $data);
    }

    public function cadastrar() {
        $this->view('usuarios/cliente_create');
    }

    public function salvar() {
        $cliente = new Cliente(
            0,
            $_POST['nomeCliente'],
            $_POST['email'],
            $_POST['senha'],
            $_POST['perfil']
        );

        if ($this->service->saveCliente($cliente)) {
            $this->redirect(URL_BASE . '/clientes');
        } else {
            echo "Este e-mail já foi cadastrado no sistema!";
        }
    }


    public function editar() {
        $id = $_GET['id'];
        $data['cliente'] = $this->service->getClienteById($id);
        $this->view('usuarios/cliente_edit', $data);
    }

    public function atualizar() {
        $cliente = new Cliente(
            $_POST['id'],
            $_POST['nomeCliente'],
            $_POST['email'],
            $_POST['senha'] ?? '',
            $_POST['perfil']
        );
        $this->service->updateCliente($cliente);
        $this->redirect(URL_BASE . '/clientes');
    }

    public function excluir() {
        $id = $_GET['id'];
        $this->service->deleteCliente($id);
        $this->redirect(URL_BASE . '/clientes');
    }
}
