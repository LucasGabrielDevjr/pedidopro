<?php
session_start();
	require_once "../../funcoes/Conexao.php";
	require_once "../../funcoes/Key.php";
	require_once "../db/base.php";
	$site = HOME;
	
	
	
	if(isset($_POST["loginCPF"]))  {
	$login_cpf 	     = $_POST['loginCPF'];
	$login_sn1 		 = $_POST['loginSENHA'];
	$login_snh 		 = sha1($login_sn1); 
	$buscauser       = $connect->query("SELECT id, url FROM config WHERE cpf='$login_cpf' AND senha='$login_snh' AND status='1'");
	$count_user      = $buscauser->num_rows;
	if ($count_user  <=0 ) {
	header("location: ./?erro=login"); 
	exit; 
	}
	$dadoscliente 	 = $buscauser->fetch_object();
	$comparaid		 = $dadoscliente->url;
	$tagsArray = explode('/', $site);
	$termo = $comparaid;
	
	$count = 0;
	foreach ($tagsArray as $tag) {
	  if ($tag == $termo) {
		$count++;
	  }
	}
	
	if ($count == 0) {
	header("location: ./?erro=login"); 
	exit;
	}
	
 	if ($count_user 	>=1 ) {
	$_SESSION["cod_id"] = $dadoscliente->id;
	$cookie_cel = "pdvx";
	$cookie_value2 = $dadoscliente->id;
	setcookie($cookie_cel, $cookie_value2, time() + (86400 * 90));
	header("location: home.php"); 
	exit;
	}
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Painel Administrativo Delivery.">
    <meta name="author" content="MDINELLY">
    <title>:: PAINEL ADMINISTRATIVO ::</title>
    <link href="../lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../lib/Ionicons/css/ionicons.css" rel="stylesheet">

    <!-- Slim CSS -->
    <link rel="stylesheet" href="../css/slim.css">

  
    <link rel='stylesheet' href='../../pedido-pro-cores.css'>

    <!-- Pedido Pro - Layout Moderno -->
    <link rel='stylesheet' href='../../assets/css/admin-modern.css'>
    <link rel='stylesheet' href='../../assets/css/components.css'>
    <script src='../../assets/js/admin-modern.js'></script>
    <!-- Fim Layout Moderno -->
<style>
/* PEDIDO PRO - CSS INLINE FORÇADO */

/* Sobrescrever Sidebar */
.slim-sidebar,
.sidebar,
aside,
.side-menu,
nav.side-nav {
    background: linear-gradient(180deg, #2C3E50 0%, #1a252f 100%) !important;
}

/* Sobrescrever Header */
.slim-header,
.header,
.top-bar,
header {
    background: #FFFFFF !important;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08) !important;
}

/* Sobrescrever Menu Items */
.slim-sidebar .side-nav .nav-link,
.sidebar ul li a,
.menu-item {
    color: rgba(255,255,255,0.8) !important;
    padding: 12px 16px !important;
    border-radius: 6px !important;
    transition: all 0.3s ease !important;
}

.slim-sidebar .side-nav .nav-link:hover,
.sidebar ul li a:hover,
.menu-item:hover {
    background: rgba(255,255,255,0.1) !important;
    color: #FFFFFF !important;
}

.slim-sidebar .side-nav .nav-link.active,
.sidebar ul li a.active,
.menu-item.active {
    background: linear-gradient(90deg, #EA1D2C 0%, #C41E3A 100%) !important;
    color: #FFFFFF !important;
}

/* Sobrescrever Botões */
.btn-primary,
.btn.btn-primary,
button[type="submit"],
.btn-success {
    background: linear-gradient(135deg, #EA1D2C 0%, #C41E3A 100%) !important;
    border-color: #EA1D2C !important;
    color: white !important;
    border-radius: 8px !important;
    padding: 10px 20px !important;
    font-weight: 600 !important;
}

.btn-primary:hover,
.btn.btn-primary:hover,
button[type="submit"]:hover {
    transform: translateY(-2px) !important;
    box-shadow: 0 6px 16px rgba(234, 29, 44, 0.3) !important;
}

/* Sobrescrever Cards */
.card,
.panel,
.box {
    border-radius: 12px !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    border: 1px solid rgba(0,0,0,0.05) !important;
    background: #FFFFFF !important;
}

/* Sobrescrever Tabelas */
table,
.table {
    border-collapse: separate !important;
    border-spacing: 0 8px !important;
}

table thead tr,
.table thead tr {
    background: #F5F7FA !important;
}

table tbody tr,
.table tbody tr {
    background: #FFFFFF !important;
    box-shadow: 0 2px 4px rgba(0,0,0,0.08) !important;
}

table tbody tr:hover,
.table tbody tr:hover {
    transform: scale(1.01) !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.12) !important;
}

/* Sobrescrever Título da Página */
h1, h2, h3, h4 {
    color: #2C3E50 !important;
}

/* Sobrescrever Fundo do Body */
body {
    background: #F5F7FA !important;
}

/* Sobrescrever Content Area */
.slim-mainpanel,
.content,
.main-content,
main {
    background: #F5F7FA !important;
}

/* Ícones do Menu */
.slim-sidebar .side-nav i,
.sidebar ul li a i,
.menu-item i {
    margin-right: 12px !important;
    width: 20px !important;
    text-align: center !important;
}

/* Logo da Sidebar */
.slim-logo img,
.sidebar .logo img {
    filter: brightness(0) invert(1) !important;
    max-width: 140px !important;
}

/* Inputs e Forms */
.form-control,
input[type="text"],
input[type="email"],
input[type="password"],
select,
textarea {
    border: 2px solid rgba(0,0,0,0.1) !important;
    border-radius: 6px !important;
    padding: 10px 14px !important;
}

.form-control:focus,
input:focus,
select:focus,
textarea:focus {
    border-color: #EA1D2C !important;
    box-shadow: 0 0 0 3px rgba(234, 29, 44, 0.1) !important;
}

/* Badges */
.badge-primary,
.label-primary {
    background: #EA1D2C !important;
}

.badge-success,
.label-success {
    background: #00CC66 !important;
}

/* Links */
a {
    color: #EA1D2C !important;
    transition: all 0.3s ease !important;
}

a:hover {
    color: #C41E3A !important;
}

/* Scrollbar */
::-webkit-scrollbar {
    width: 8px !important;
}

::-webkit-scrollbar-track {
    background: #F5F7FA !important;
}

::-webkit-scrollbar-thumb {
    background: #EA1D2C !important;
    border-radius: 4px !important;
}
</style>
</head>
  <body>

    <div class="signin-wrapper">

      <div class="signin-box" align="center">
        <h3 class="slim-logo">Painel do Cliente<span></h3>
        <form action="" method="post">
		<div class="form-group">
          <input type="text" class="form-control" name="loginCPF" placeholder="CPF/CNPJ" maxlength="11" required>
        </div><!-- form-group -->
        <div class="form-group">
          <input type="password" class="form-control" name="loginSENHA" placeholder="Senha" maxlength="8" required>
        </div><!-- form-group -->
		<?php if(isset($_GET["erro"]))  { ?>
		<div class="form-group" style="color:#FF0000">
			<i class="fa fa-certificate"></i> Login ou Senha incorreto.
		</div>
		<?php } ?>
        <button type="submit" class="btn btn-primary btn-block btn-signin">Entrar</button>
		</form>
        <p class="mg-b-0">Esqueceu sua senha? <a href="recuperar.php">Clique aqui...</a></p>
      </div>
    </div>
  </body>
</html>