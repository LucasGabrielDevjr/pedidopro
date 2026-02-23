<?php
ob_start();
session_start();
if((!isset ($_SESSION['cod_id']) == true)) { unset($_SESSION['cod_id']); header('location: ./'); }
$cod_id = $_SESSION['cod_id'];
require_once "../../funcoes/Conexao.php";
require_once "../../funcoes/Key.php";
require_once "db/Funcoes.php";
date_default_timezone_set( ''.$dadosgerais->fuso.'' );
require_once "db/Mobile_Detect.php";
$detect = new Mobile_Detect;
require_once "../db/base.php";
$sitexx = HOME;
?>
<!DOCTYPE html>
<html lang="pt-br">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Painel Administrativo.">
    <meta name="author" content="MDINELLY">
    <title>:: PAINEL ADMINISTRATIVO ::</title>
    
    <!-- CSS Libs -->
    <link href="../lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../lib/Ionicons/css/ionicons.css" rel="stylesheet">
	<link href="../lib/datatables/css/jquery.dataTables.css" rel="stylesheet">
    <link href="../lib/select2/css/select2.min.css" rel="stylesheet">
    
    <style>
    /* ==========================================
       PEDIDO PRO - PAINEL ADMIN MODERNO COMPLETO
       Todos os estilos em um único lugar
       ========================================== */
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    
    body {
        font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, sans-serif;
        background: #f5f7fa;
        color: #333;
        overflow-x: hidden;
    }
    
    /* ===== HEADER ===== */
    
    .slim-header {
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        padding: 0;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        height: 60px;
        z-index: 1000;
    }
    
    .slim-header .container-fluid {
        display: flex;
        align-items: center;
        justify-content: space-between;
        height: 60px;
        padding: 0 20px;
    }
    
    .slim-header-left {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    .slim-logo {
        margin: 0;
        font-size: 24px;
        font-weight: 700;
    }
    
    .slim-logo a {
        color: #EA1D2C;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .slim-logo a:hover {
        color: #C41E3A;
    }
    
    .slim-sidebar-menu {
        display: none;
        width: 40px;
        height: 40px;
        background: #EA1D2C;
        border-radius: 8px;
        position: relative;
        cursor: pointer;
    }
    
    .slim-sidebar-menu span,
    .slim-sidebar-menu span:before,
    .slim-sidebar-menu span:after {
        position: absolute;
        width: 24px;
        height: 3px;
        background: white;
        border-radius: 2px;
        left: 8px;
    }
    
    .slim-sidebar-menu span {
        top: 18px;
    }
    
    .slim-sidebar-menu span:before {
        content: '';
        top: -8px;
    }
    
    .slim-sidebar-menu span:after {
        content: '';
        top: 8px;
    }
    
    .slim-header-right {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .logged-user {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 8px 15px;
        background: #f5f7fa;
        border-radius: 8px;
        color: #333;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
    }
    
    .logged-user:hover {
        background: #e8ebef;
        color: #EA1D2C;
    }
    
    /* ===== SIDEBAR ===== */
    
    .slim-body {
        display: flex;
        padding-top: 60px;
        min-height: 100vh;
    }
    
    .slim-sidebar {
        width: 260px;
        background: #2C3E50;
        position: fixed;
        left: 0;
        top: 60px;
        bottom: 0;
        overflow-y: auto;
        z-index: 999;
        transition: all 0.3s ease;
        box-shadow: 2px 0 8px rgba(0,0,0,0.1);
    }
    
    .slim-sidebar::-webkit-scrollbar {
        width: 6px;
    }
    
    .slim-sidebar::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.05);
    }
    
    .slim-sidebar::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.2);
        border-radius: 3px;
    }
    
    .sidebar-label {
        display: block;
        padding: 20px 20px 10px;
        font-size: 11px;
        font-weight: 700;
        color: rgba(255,255,255,0.5);
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .nav-sidebar {
        list-style: none;
        padding: 10px 0;
    }
    
    .sidebar-nav-item {
        margin: 2px 10px;
    }
    
    .sidebar-nav-link {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 8px;
        transition: all 0.3s ease;
        font-size: 14px;
        font-weight: 500;
    }
    
    .sidebar-nav-link i {
        width: 24px;
        margin-right: 12px;
        font-size: 18px;
        text-align: center;
    }
    
    .sidebar-nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: white;
        transform: translateX(5px);
    }
    
    .sidebar-nav-link.active {
        background: #EA1D2C;
        color: white;
        box-shadow: 0 4px 12px rgba(234,29,44,0.3);
    }
    
    /* ===== MAIN PANEL ===== */
    
    .slim-mainpanel {
        flex: 1;
        margin-left: 260px;
        background: #f5f7fa;
        min-height: calc(100vh - 60px);
        padding: 30px;
        transition: all 0.3s ease;
    }
    
    .container,
    .container-fluid {
        max-width: 100%;
        padding: 0;
    }
    
    /* ===== CARDS ===== */
    
    .card,
    .section-wrapper,
    .card-info,
    .card-body {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        border: none;
        padding: 25px;
        margin-bottom: 24px;
    }
    
    .card-header {
        background: linear-gradient(135deg, rgba(234,29,44,0.05), rgba(234,29,44,0.02));
        border-bottom: 1px solid #e8e8e8;
        padding: 20px 25px;
        border-radius: 12px 12px 0 0;
        margin: -25px -25px 25px -25px;
    }
    
    .card-title,
    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #333;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    /* ===== FORMULÁRIOS ===== */
    
    .form-group {
        margin-bottom: 20px;
    }
    
    .form-group label,
    label,
    .form-control-label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        font-size: 14px;
    }
    
    .form-control,
    input[type="text"],
    input[type="email"],
    input[type="password"],
    input[type="number"],
    input[type="tel"],
    input[type="date"],
    input[type="time"],
    textarea,
    select {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e0e0e0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s ease;
        background: #f8f9fa;
        color: #333;
    }
    
    .form-control:focus,
    input:focus,
    textarea:focus,
    select:focus {
        outline: none;
        border-color: #EA1D2C;
        background: white;
        box-shadow: 0 0 0 3px rgba(234,29,44,0.1);
    }
    
    textarea {
        min-height: 100px;
        resize: vertical;
    }
    
    select {
        cursor: pointer;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%23333' d='M6 9L1 4h10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 35px;
    }
    
    input[type="checkbox"],
    input[type="radio"] {
        width: 18px;
        height: 18px;
        margin-right: 8px;
        cursor: pointer;
    }
    
    .form-text {
        font-size: 12px;
        color: #999;
        margin-top: 5px;
        display: block;
    }
    
    /* ===== BOTÕES ===== */
    
    .btn,
    button,
    input[type="submit"],
    input[type="button"] {
        padding: 12px 24px;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
        justify-content: center;
    }
    
    .btn:hover,
    button:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .btn-primary,
    button[type="submit"] {
        background: linear-gradient(135deg, #EA1D2C, #C41E3A);
        color: white;
        box-shadow: 0 4px 10px rgba(234,29,44,0.3);
    }
    
    .btn-primary:hover,
    button[type="submit"]:hover {
        background: linear-gradient(135deg, #C41E3A, #A01828);
        color: white;
    }
    
    .btn-success {
        background: linear-gradient(135deg, #00CC66, #00B359);
        color: white;
        box-shadow: 0 4px 10px rgba(0,204,102,0.3);
    }
    
    .btn-danger {
        background: linear-gradient(135deg, #EA1D2C, #C41E3A);
        color: white;
        box-shadow: 0 4px 10px rgba(234,29,44,0.3);
    }
    
    .btn-info {
        background: linear-gradient(135deg, #2196F3, #1976D2);
        color: white;
        box-shadow: 0 4px 10px rgba(33,150,243,0.3);
    }
    
    .btn-warning {
        background: linear-gradient(135deg, #FFA500, #FF8C00);
        color: white;
        box-shadow: 0 4px 10px rgba(255,165,0,0.3);
    }
    
    .btn-secondary {
        background: white;
        color: #333;
        border: 2px solid #e0e0e0;
        box-shadow: 0 2px 4px rgba(0,0,0,0.08);
    }
    
    .btn-secondary:hover {
        border-color: #EA1D2C;
        color: #EA1D2C;
    }
    
    .btn-sm {
        padding: 8px 16px;
        font-size: 13px;
    }
    
    .btn-lg {
        padding: 15px 30px;
        font-size: 16px;
    }
    
    .btn-block {
        width: 100%;
        display: flex;
    }
    
    .bd-0 {
        border: none;
    }
    
    /* ===== TABELAS ===== */
    
    .table-responsive,
    .table-wrapper {
        overflow-x: auto;
        margin: 0 -25px;
        padding: 0 25px;
    }
    
    table,
    .table,
    .dataTable {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }
    
    table thead,
    .table thead,
    .dataTable thead {
        background: linear-gradient(135deg, #2C3E50, #34495E);
    }
    
    table thead th,
    .table thead th,
    .dataTable thead th {
        padding: 15px;
        color: white;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: none;
    }
    
    table tbody tr,
    .table tbody tr,
    .dataTable tbody tr {
        border-bottom: 1px solid #f0f0f0;
        transition: all 0.3s ease;
    }
    
    table tbody tr:hover,
    .table tbody tr:hover,
    .dataTable tbody tr:hover {
        background: #f8f9fa;
    }
    
    table tbody td,
    .table tbody td,
    .dataTable tbody td {
        padding: 15px;
        color: #333;
        font-size: 14px;
        border: none;
    }
    
    table tbody tr:nth-child(even),
    .table tbody tr:nth-child(even) {
        background: #fafafa;
    }
    
    /* DataTables custom */
    .dataTables_wrapper {
        padding: 0;
    }
    
    .dataTables_filter input {
        margin-left: 10px;
    }
    
    .dataTables_length select {
        margin: 0 10px;
    }
    
    /* ===== ALERTAS ===== */
    
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        border: none;
    }
    
    .alert i {
        font-size: 20px;
        margin-top: 2px;
    }
    
    .alert-success {
        background: rgba(0,204,102,0.1);
        color: #00B359;
        border-left: 4px solid #00CC66;
    }
    
    .alert-danger,
    .alert-error {
        background: rgba(234,29,44,0.1);
        color: #C41E3A;
        border-left: 4px solid #EA1D2C;
    }
    
    .alert-warning {
        background: rgba(255,165,0,0.1);
        color: #FF8C00;
        border-left: 4px solid #FFA500;
    }
    
    .alert-info {
        background: rgba(33,150,243,0.1);
        color: #1976D2;
        border-left: 4px solid #2196F3;
    }
    
    /* ===== BADGES ===== */
    
    .badge,
    .label {
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    
    .badge-success,
    .label-success {
        background: #00CC66;
        color: white;
    }
    
    .badge-danger,
    .label-danger {
        background: #EA1D2C;
        color: white;
    }
    
    .badge-warning,
    .label-warning {
        background: #FFA500;
        color: white;
    }
    
    .badge-info,
    .label-info {
        background: #2196F3;
        color: white;
    }
    
    .badge-secondary,
    .label-secondary {
        background: #6c757d;
        color: white;
    }
    
    /* ===== UTILITÁRIOS ===== */
    
    .text-center { text-align: center; }
    .text-right { text-align: right; }
    .text-left { text-align: left; }
    
    .mt-1 { margin-top: 8px; }
    .mt-2 { margin-top: 16px; }
    .mt-3 { margin-top: 24px; }
    .mt-4 { margin-top: 32px; }
    
    .mb-1 { margin-bottom: 8px; }
    .mb-2 { margin-bottom: 16px; }
    .mb-3 { margin-bottom: 24px; }
    .mb-4 { margin-bottom: 32px; }
    
    .mg-b-20 { margin-bottom: 20px; }
    .mg-b-25 { margin-bottom: 25px; }
    
    .pd-40 { padding: 40px; }
    
    .d-none { display: none; }
    .d-block { display: block; }
    .d-flex { display: flex; }
    
    hr {
        border: none;
        border-top: 1px solid #e8e8e8;
        margin: 20px 0;
    }
    
    /* ===== GRID BOOTSTRAP ===== */
    
    .row {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -15px;
    }
    
    .row-sm {
        margin: 0 -10px;
    }
    
    [class*="col-"] {
        padding: 0 15px;
    }
    
    .col-md-1 { flex: 0 0 8.333333%; max-width: 8.333333%; }
    .col-md-2 { flex: 0 0 16.666667%; max-width: 16.666667%; }
    .col-md-3 { flex: 0 0 25%; max-width: 25%; }
    .col-md-4 { flex: 0 0 33.333333%; max-width: 33.333333%; }
    .col-md-5 { flex: 0 0 41.666667%; max-width: 41.666667%; }
    .col-md-6 { flex: 0 0 50%; max-width: 50%; }
    .col-md-7 { flex: 0 0 58.333333%; max-width: 58.333333%; }
    .col-md-8 { flex: 0 0 66.666667%; max-width: 66.666667%; }
    .col-md-9 { flex: 0 0 75%; max-width: 75%; }
    .col-md-10 { flex: 0 0 83.333333%; max-width: 83.333333%; }
    .col-md-11 { flex: 0 0 91.666667%; max-width: 91.666667%; }
    .col-md-12 { flex: 0 0 100%; max-width: 100%; }
    
    .col-lg-1 { flex: 0 0 8.333333%; max-width: 8.333333%; }
    .col-lg-2 { flex: 0 0 16.666667%; max-width: 16.666667%; }
    .col-lg-3 { flex: 0 0 25%; max-width: 25%; }
    .col-lg-4 { flex: 0 0 33.333333%; max-width: 33.333333%; }
    .col-lg-5 { flex: 0 0 41.666667%; max-width: 41.666667%; }
    .col-lg-6 { flex: 0 0 50%; max-width: 50%; }
    .col-lg-7 { flex: 0 0 58.333333%; max-width: 58.333333%; }
    .col-lg-8 { flex: 0 0 66.666667%; max-width: 66.666667%; }
    .col-lg-9 { flex: 0 0 75%; max-width: 75%; }
    .col-lg-10 { flex: 0 0 83.333333%; max-width: 83.333333%; }
    .col-lg-11 { flex: 0 0 91.666667%; max-width: 91.666667%; }
    .col-lg-12 { flex: 0 0 100%; max-width: 100%; }
    
    /* ===== RESPONSIVO ===== */
    
    @media (max-width: 991px) {
        .slim-sidebar {
            transform: translateX(-100%);
        }
        
        .slim-sidebar.show {
            transform: translateX(0);
        }
        
        .slim-mainpanel {
            margin-left: 0;
        }
        
        .slim-sidebar-menu {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        [class*="col-md-"] {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
    
    @media (max-width: 768px) {
        .slim-mainpanel {
            padding: 15px;
        }
        
        .card,
        .section-wrapper {
            padding: 15px;
        }
        
        .btn {
            width: 100%;
            justify-content: center;
            margin-bottom: 10px;
        }
        
        table,
        .table {
            font-size: 12px;
        }
        
        .logged-user span {
            display: none;
        }
        
        [class*="col-lg-"],
        [class*="col-md-"] {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
    
    /* ===== ANIMAÇÕES ===== */
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .card,
    .section-wrapper {
        animation: fadeIn 0.5s ease;
    }
    
    /* ===== ESTILOS LEGADOS (compatibilidade) ===== */
    
    .form-layout {
        padding: 0;
    }
    
    .form-layout-footer {
        margin-top: 20px;
        padding-top: 20px;
        border-top: 1px solid #e8e8e8;
    }
    
    .fix_spacing {
        display: block;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .tx-danger {
        color: #EA1D2C;
    }
    
    .styled-select {
        position: relative;
    }
    </style>
    
	<?php if($prazo <= 5){?> 
	<style>
	@keyframes fa-blink {
     0% { opacity: 1; }
     50% { opacity: 0.5; }
     100% { opacity: 0; }
	 }
	.fa-blink {
	   -webkit-animation: fa-blink .95s linear infinite;
	   -moz-animation: fa-blink .95s linear infinite;
	   -ms-animation: fa-blink .95s linear infinite;
	   -o-animation: fa-blink .95s linear infinite;
	   animation: fa-blink .95s linear infinite;
	}
	</style>
	<?php } ?>
  </head>
  <body>

    <div class="slim-header with-sidebar">
      <div class="container-fluid">
        <div class="slim-header-left">
          <h3 class="slim-logo"><a href="home.php">Painel Admin<span></span></a></h3>
          <a href="javascript:void(0);" id="slimSidebarMenu" class="slim-sidebar-menu"><span></span></a>
        </div>
        <div class="slim-header-right">
          <div class="dropdown dropdown-c">
            <a href="#" class="logged-user" data-toggle="dropdown">
              <i class="fa fa-user-circle"></i>
              <span>ADMINISTRADOR MASTER</span>
              <i class="fa fa-angle-down"></i>
            </a>
          </div>
        </div>
      </div>
    </div>

    <div class="slim-body">
      <div class="slim-sidebar">
        <label class="sidebar-label">MENU</label>

        <ul class="nav nav-sidebar">
          <li class="sidebar-nav-item">
            <a href="home.php" class="sidebar-nav-link active">
              <i class="icon ion-ios-home-outline"></i>
              <span>Dashboard</span>
            </a>
          </li>
          
		  <?php if($configadmin->statuslink == 1){?>
		  <?php if($prazo <= 5 && $prazo >= 1){?> 
		  <li class="sidebar-nav-item">
            <a href="pagamento.php" class="sidebar-nav-link fa-blink" style="background-color:#FF6633; color:#FFFFFF">
              <i class="fa fa-usd" style="color:#FFFFFF"></i>
              <span><?php print $prazo;?> Dias para Vencimento</span>
            </a>
          </li>
		  <?php } ?>
		  <?php if($prazo <= 0){?> 
		  <li class="sidebar-nav-item">
            <a href="pagamento.php" class="sidebar-nav-link fa-blink" style="background-color:#FF6633; color:#FFFFFF">
              <i class="fa fa-usd" style="color:#FFFFFF"></i>
              <span>CONTA EXPIRADA</span>
            </a>
          </li>
		  <?php } ?>
		  <?php } ?> 
		  
          <li class="sidebar-nav-item">
            <a href="dadosempresa.php" class="sidebar-nav-link">
              <i class="fa fa-cogs"></i>
              <span>Dados Gerais</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="bannerelogo.php" class="sidebar-nav-link">
              <i class="fa fa-cutlery"></i>
              <span>Personalizações</span>
            </a>
          </li>
          
          <li class="sidebar-nav-item">
            <a href="mesas.php" class="sidebar-nav-link">
              <i class="fa fa-qrcode"></i>
              <span>QRCode para Mesa</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="bairros.php" class="sidebar-nav-link">
              <i class="fa fa-car"></i>
              <span>Delivery e Taxas</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="categorias.php" class="sidebar-nav-link">
              <i class="fa fa-server"></i>
              <span>Categorias</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="grupos.php" class="sidebar-nav-link">
              <i class="fa fa-object-group"></i>
              <span>Grupos e Opcionais</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="produtos.php" class="sidebar-nav-link">
              <i class="fa fa-shopping-bag"></i>
              <span>Produtos</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="usuario.php" class="sidebar-nav-link">
              <i class="fa fa-user"></i>
              <span>Dados do Usuários</span>
            </a>
          </li>
          
		  <li class="sidebar-nav-item">
            <a href="funcionarios.php" class="sidebar-nav-link">
              <i class="fa fa-users"></i>
              <span>Acesso Funcionários</span>
            </a>
          </li>
          
          <li class="sidebar-nav-item">
            <a href="relatorios.php" class="sidebar-nav-link">
              <i class="fa fa-print"></i>
              <span>Relatórios</span>
            </a>
          </li>
          
          <li class="sidebar-nav-item">
            <a href="sair.php" class="sidebar-nav-link">
              <i class="fa fa-sign-out"></i>
              <span>Sair</span>
            </a>
          </li>
        </ul>
      </div>
      
      <script>
      // Toggle sidebar mobile
      document.addEventListener('DOMContentLoaded', function() {
          const menuBtn = document.getElementById('slimSidebarMenu');
          const sidebar = document.querySelector('.slim-sidebar');
          
          if(menuBtn) {
              menuBtn.addEventListener('click', function() {
                  sidebar.classList.toggle('show');
              });
              
              // Fechar ao clicar fora
              document.addEventListener('click', function(e) {
                  if(window.innerWidth <= 991) {
                      if(!sidebar.contains(e.target) && !menuBtn.contains(e.target)) {
                          sidebar.classList.remove('show');
                      }
                  }
              });
          }
      });
      </script>