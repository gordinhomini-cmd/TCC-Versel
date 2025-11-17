<?php
class Login
{
	private $id;
	private $usuario;
	private $senha;
	private $sessaoID;

	public function __construct($dados)
	{
		$this->usuario = $dados['usuario'];
		$this->senha = $dados['senha'];
	}

	public function getId()
	{
		return $this->id;
	}

	public function getUsuario()
	{
		return $this->usuario;
	}

	public function getSenha()
	{
		return $this->senha;
	}

	public function getSessaoID()
	{
		return $this->sessaoID;
	}

	public function setId($id)
	{
		$this->id = $id;
	}

	public function setUsuario($usuario)
	{
		$this->usuario = $usuario;
	}

	public function setSenha($senha)
	{
		$this->senha = $senha;
	}

	public function setSessaoID($sessaoID)
	{
		$this->sessaoID = $sessaoID;
	}
}
