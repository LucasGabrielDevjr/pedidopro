<?php
ob_start();
session_start();

// Criar ID do cliente/sessão se não existir
if(!isset($_SESSION['id_cliente'])) {
	for ($i = 0; $i < 10; $i++) {
		$id_pedido = rand(100000, 999999)."PW";
		$_SESSION["id_cliente"] = $id_pedido;
	}
} else { 
	$id_cliente = $_SESSION['id_cliente'];
}

if(!isset($id_cliente)) { 
	header("location: ./"); 
	exit; 
}

// Includes necessários
include('../funcoes/Conexao.php');
include('../funcoes/Key.php');
include('db/base.php');

$xurl = 'espetinhorei';
$site = HOME;

include('db/Funcoes.php');

// ============================================
// ROTEAMENTO - ADICIONAR ESTE CÓDIGO
// ============================================
if(isset($_GET['url'])){
    $Url = explode('/', $_GET['url']);
} else {
    $Url = array();
}

// Definir índices do array para evitar warnings
$Url[0] = (empty($Url[0]) ? null : $Url[0]);
$Url[1] = (empty($Url[1]) ? null : $Url[1]);
// ============================================
?>