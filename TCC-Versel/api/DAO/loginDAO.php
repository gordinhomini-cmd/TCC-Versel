<?php

session_start();

include_once __DIR__ . '/../config/Conexao.php';
include_once __DIR__ . '/../Model/login.php';
include_once __DIR__ . '/../Model/usuario.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$dao = new loginDAO();
	$dao->login();
	exit;
}
class loginDAO
{
	private $conexao;

	public function __construct()
	{
		$this->conexao = Conexao::getConexao();
	}

	public function login()
{

	$login = new Login($_POST);
	$stmt = $this->conexao->prepare("SELECT * FROM Usuario WHERE Usuario = :Usuario");
	$stmt->bindValue(":Usuario", $login->getUsuario());
	$stmt->execute();

	$linha = $stmt->fetch();

	if ($linha != null) {
		$senhaBanco = $linha['Senha'];
		$senhaDigitada = $login->getSenha();

		
		if (
			(password_verify($senhaDigitada, $senhaBanco)) || 
			($senhaDigitada === $senhaBanco) 
		) {
			$login->setId($linha['id']);
			$login->setSessaoID(session_id());

			//session_regenerate_id();
			//$sessaoID = session_id();

			//$stmt = $this->conexao->prepare("UPDATE Usuario SET sessaoID = :sessaoID WHERE IdUsuario = :IdUsuario");
			//$stmt->bindValue(":sessaoID", $sessaoID);
			//$stmt->bindValue(":id", $login->getId());
			//$stmt->execute();

			$_SESSION['IdUsuario'] = $linha['IdUsuario'];
			$_SESSION['Usuario'] = $linha['Usuario'];

			header("Location: ../View/inicial.php");
			
			exit;
			
		}
	}

}

	public function logout()
	{
		session_id($_SESSION['sessaoID']);
		session_start();
		$_SESSION = array();
		session_destroy();
		header('location:/../View/index.php');
	}

	public function checkLogin()
	{
		session_start();
		$stmt = $this->conexao->prepare("SELECT sessaoID FROM usuario WHERE IdUsuario = :IdUsuario");
		$stmt->bindValue(":id", $_SESSION['id']);
		$stmt->execute();
		$linha = $stmt->fetch();
		if ($linha != null) {
			if ($_SESSION['sessaoID'] != $linha['sessaoID']) {
				$data['saida'] = 'logout';
			} else {
				$data['saida'] = 'login';
			}
			echo json_encode($data);
		}
	}
}
