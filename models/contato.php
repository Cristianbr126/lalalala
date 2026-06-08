<?php
class Contato {
    private $id;
    private $nome;
    private $email;
    private $telefone;

    public function __construct($id = null, $nome = null, $email = null, $telefone = null) {
        $this->setId($id);
        $this->setNome($nome);
        $this->setEmail($email);
        $this->setTelefone($telefone);
    }
    
    // GETTERS
    public function getId() { 
        return $this->id; 
    }
    
    public function getNome() { 
        return $this->nome; 
    }
    
    public function getEmail() { 
        return $this->email; 
    }
    
    public function getTelefone() { 
        return $this->telefone; 
    }
    
    // SETTERS
    public function setId($id) { 
        $this->id = $id; 
    }
    
    public function setNome($n) { 
        $this->nome = trim($n); 
    }
    
    public function setEmail($e) { 
        if (!filter_var($e, FILTER_VALIDATE_EMAIL)) { 
            throw new Exception("Email Inválido"); 
        } 
        $this->email = $e; 
    }
    
    public function setTelefone($t) { 
        $this->telefone = $t; 
    }
}