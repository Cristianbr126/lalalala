<?php
// ==================== CLASE CLIENTE ====================
class Cliente {
    private $id;
    private $nome;
    private $CPF;
    private $email;
    private $telefone;
    private $endereco;

    public function __construct($id, $nome, $CPF, $email, $telefone, $endereco) {
        $this->setId($id);   
        $this->setNome($nome);
        $this->setCpf($CPF);
        $this->setEmail($email);
        $this->setTelefone($telefone);
        $this->setEndereco($endereco);
    }

    // GETTERS
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getCpf() { return $this->CPF; }
    public function getEmail() { return $this->email; }
    public function getTelefone() { return $this->telefone; }
    public function getEndereco() { return $this->endereco; }

    // SETTERS
    public function setId($id) { $this->id = $id; }
    public function setNome($nome) { $this->nome = trim($nome); }
    public function setCpf($CPF) { $this->CPF = $CPF; }
    public function setEmail($email) { 
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email inválido");
        }
        $this->email = $email; 
    }
    public function setTelefone($telefone) { $this->telefone = $telefone; }
    public function setEndereco($endereco) { $this->endereco = $endereco; }
}

?>