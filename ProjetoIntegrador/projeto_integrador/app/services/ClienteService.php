<?php

namespace app\services;

use app\models\Cliente;
use app\repositories\ClienteRepository;

class ClienteService
{
    private ClienteRepository $repository;

    public function __construct() {
        $this->repository = new ClienteRepository();
    }

    public function getClientes(): array {
        return $this->repository->getClientes();
    }

    public function saveCliente(Cliente $cliente): bool {
        $clienteExistente = $this->repository->getClienteByEmail($cliente->getEmail());

        if ($clienteExistente) {
            return false;
        }

        return $this->repository->saveCliente($cliente);
    }
    public function getClienteById(int $id) {
        return $this->repository->getClienteById($id);
    }

    public function updateCliente(Cliente $cliente): bool {
        return $this->repository->updateCliente($cliente);
    }
    public function deleteCliente(int $id): bool {
        return $this->repository->deleteCliente($id);
    }
}
