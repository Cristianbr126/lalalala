<?php 


class ContatoDAO {
    public $conn;  
    
    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function create(Contato $p) {  // ← Cambiado de Contacto a Contato
        $sql = "INSERT INTO contactos (nome, email, telefone) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getEmail(), $p->getTelefone()]);
    }

    public function update(Contato $p) {  // ← Cambiado de Contacto a Contato
        $sql = "UPDATE contactos SET nome = ?, email = ?, telefone = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getEmail(), $p->getTelefone(), $p->getId()]);
    }

    public function delete($id) {
        $sql = "DELETE FROM contactos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }
}
?>