<?php   

// ==================== CLASE PRODUTO ====================
class Produto {
    private $id;
    private $nome;
    private $descricao;
    private $preco;
    private $estoque;
    private $imagem;

    public function __construct($id, $nome, $descricao, $preco, $estoque, $imagem = null) {
        $this->setId($id);
        $this->setNome($nome);
        $this->setDescricao($descricao);
        $this->setPreco($preco);
        $this->setEstoque($estoque);
        $this->setImagem($imagem);
    }

    // GETTERS
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getDescricao() { return $this->descricao; }
    public function getPreco() { return $this->preco; }
    public function getEstoque() { return $this->estoque; }
    public function getImagem() { return $this->imagem; }

    // SETTERS
    public function setId($id) { $this->id = $id; }
    
    public function setNome($n) { $this->nome = trim($n); }
    
    public function setDescricao($d) { $this->descricao = trim($d); }
    
    public function setPreco($p) {
        if (!is_numeric($p) || $p < 0) {
            throw new Exception("Preço deve ser um número positivo");
        }
        $this->preco = (float)$p;
    }
    
    public function setEstoque($e) {
        if (!is_numeric($e) || $e < 0) {
            throw new Exception("Estoque deve ser um número não negativo");
        }
        $this->estoque = (int)$e;
    }
    
    public function setImagem($i) {
        $this->imagem = $i;
    }
}
?>