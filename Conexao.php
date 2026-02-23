<?php
// CONFIGURAÇÕES DO BANCO DE DADOS
$servidor = '127.0.0.1:3307'; // PORTA 3307
$usuario  = 'erp_user';
$senha    = '123456';
$banco    = 'cardapio';

// CONFIGURAÇÕES DO SISTEMA
$nomesite  = 'Pedido Pro';
$urlmaster = 'http://localhost/cardapio';

date_default_timezone_set('America/Sao_Paulo');

// CRIAR CONEXÃO MYSQLI (variável $connect que o site/index.php espera)
$connect = new mysqli($servidor, $usuario, $senha, $banco);

// VERIFICAR CONEXÃO
if ($connect->connect_error) {
    die("Erro na conexão: " . $connect->connect_error);
}

// DEFINIR CHARSET UTF-8
$connect->set_charset("utf8mb4");

// FILTROS DE ENTRADA DO USUÁRIO (carregado DEPOIS das variáveis)
require_once(__DIR__."/filter-input.php");