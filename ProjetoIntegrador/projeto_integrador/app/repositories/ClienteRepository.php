<?php

namespace app\repositories;

use app\database\ConnectionFactory;
use app\models\Cliente;
use PDO;

class ClienteRepository
{
    private PDO $connection;

    public function __construct() {
        $this->connection = ConnectionFactory::getConnection();
    }

    public function getClientes(): array {
        $sql = "SELECT id, nome_usuario as nomeCliente, email, perfil FROM cliente";
        $stmt = $this->connection->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function saveCliente(Cliente $cliente): bool {
        $sql = "INSERT INTO cliente (nome_usuario, email, senha, perfil) VALUES (:nome, :email, :senha, :perfil)";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome', $cliente->getNomeCliente());
        $stmt->bindValue(':email', $cliente->getEmail());
        $stmt->bindValue(':senha', password_hash($cliente->getSenha(), PASSWORD_DEFAULT));
        $stmt->bindValue(':perfil', $cliente->getPerfil());
        return $stmt->execute();
    }

    public function getClienteById(int $id) {
        $sql = "SELECT id, nome_usuario as nomeCliente, email, perfil FROM cliente WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function updateCliente(Cliente $cliente): bool {
        $sql = "UPDATE cliente SET nome_usuario = :nome, email = :email, perfil = :perfil WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':nome', $cliente->getNomeCliente());
        $stmt->bindValue(':email', $cliente->getEmail());
        $stmt->bindValue(':perfil', $cliente->getPerfil());
        $stmt->bindValue(':id', $cliente->getId());
        return $stmt->execute();
    }

    public function deleteCliente(int $id): bool {
        $sql = "DELETE FROM cliente WHERE id = :id";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function getClienteByEmail(string $email)  {
        $sql = "SELECT id FROM cliente WHERE email = :email";
        $stmt = $this->connection->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetch(); 
    }
}
