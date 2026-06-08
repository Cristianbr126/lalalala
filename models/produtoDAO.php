<?php

// ==================== CLASE PRODUTODAO ====================
class ProdutoDAO {
    public $conn;
    
    public function __construct() {
        $this->conn = Conexao::getConexao();
    }

    public function create(Produto $p) {
        $sql = "INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getDescricao(), $p->getPreco(), $p->getEstoque(), $p->getImagem()]);
    }

    public function update(Produto $p) {
        $sql = "UPDATE produtos SET nome = ?, descricao = ?, preco = ?, estoque = ?, imagem = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$p->getNome(), $p->getDescricao(), $p->getPreco(), $p->getEstoque(), $p->getImagem(), $p->getId()]);
    }

    public function delete($id) {
        $sql = "DELETE FROM produtos WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([$id]);
    }
}
?>