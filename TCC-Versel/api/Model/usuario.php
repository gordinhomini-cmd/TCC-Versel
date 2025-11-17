<?php

class Usuario{

    private $IdUsuario;
    private $usuario;
    private $senha;
    private $nome;
    
    public function __construct($dados) {
        if ($dados) {
            $this->nome = $dados['Nome'];
            $this->senha = $dados['Senha'];
            $this->usuario = $dados['Usuario'];
        }
    }

    public function getId(){
        return $this->IdUsuario;
    }

    public function getNome(){
        return $this->nome;
    }

    public function getSenha(){
        return $this->senha;
    }

    public function getUsuario(){
        return $this->usuario;
    }

    public function setId($id){
        $this->IdUsuario = $id;
    }

    public function setNome($nome){
        $this->nome = $nome;
    }

    public function setSenha($senha){
        $this->senha = $senha;
    }
    public function setUsuario(){   
        return $this->usuario;
    }
}