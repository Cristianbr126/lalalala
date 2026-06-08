<?php
class ClienteDAO {
    private $conn;
    
    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function create(Cliente $p) {
        $sql = "INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getCpf(), $p->getEmail(), $p->getTelefone(), $p->getEndereco()]);
    }

    public function update(Cliente $p) {
        $sql = "UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getCpf(), $p->getEmail(), $p->getTelefone(), $p->getEndereco(), $p->getId()]);
    }

    public function delete($id) {
        $sql = "DELETE FROM clientes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }

    public function get($id) {
        $sql = "SELECT * FROM clientes WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getAll() {
        $sql = "SELECT * FROM clientes";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>