<?php
include('header.php');
date_default_timezone_set( ''.$dadosempresa->fuso.'' );
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1"/>

	<meta property="og:url" content="<?=$site;?>">
	<meta property="og:title" content="<?php print $dadosempresa->nomeempresa; ?>">
	<meta property="og:description" content="Nosso Cardápio Digital na palma de sua mão.">

	<meta property="og:image" content="<?=$site;?>img/logomarca/<?php print $dadoslogo->foto; ?>">
	<meta property="og:image:secure_url" content="<?=$site;?>img/logomarca/<?php print $dadoslogo->foto; ?>">
	<meta property="og:image:type" content="image/jpg">
	<meta property="og:image:width" content="1200">
	<meta property="og:image:height" content="600">

	<link rel="shortcut icon" type="image/png" href="img/logomarca/<?php print $dadoslogo->foto; ?>" />
	<title><?php print $dadosempresa->nomeempresa; ?> - Cardápio de pedidos Online via Whatsapp</title>
	<link href="lib/font-awesome/css/font-awesome.css" rel="stylesheet">
	<link href="lib/select2/css/select2.min.css" rel="stylesheet">
	<link rel="stylesheet" href="css/slim.css">
    <link rel='stylesheet' href='../cardapio/pedido-pro-cores.css'>
</head>
<body style="background-color:<?php print $dadosempresa->corfundo; ?>">
	<div class="slim-navbar" style="height:320px; background-image:url(img/fundo_banner/<?php print $dadosfundo->foto; ?>); background-attachment:fixed; height: 100%; background-position: center; background-repeat: no-repeat; background-size: cover;">
		<div class="container">
			<div class="row mg-t-20">
				
				<div class="col-md-4" align="center">
					<div class="mg-b-10"><img src="img/logomarca/<?php print $dadoslogo->foto; ?>" width="180" height="180" class="bd bd-3 rounded-20"/></div>
						<?php if(isset($_GET["up"])){ echo unlink("".$_GET["up"].""); } ?>
				</div>

				<div class="col-md-8" align="center">
					<h2 class="mg-b-10"><span style="color:#FFFFFF; text-shadow: 2px 2px black;"><?php print $dadosempresa->nomeempresa; ?></span></h2>
					<?php if(isset($_COOKIE['nomecli'])){?>
						<h6 class="mg-b-10"><span style="color:#FFFFFF; text-shadow: 2px 2px black;">OLÁ <?php print $_COOKIE['nomecli']; ?></span></h6>
					<?php } ?>
					
					<?php if($aberto && $dadosempresa->funcionamento == 1 ) { ?>
						<button class="btn btn-success btn-oblong btn-sm"><i class="fa fa-thumbs-o-up mg-r-5" aria-hidden="true"></i> ABERTO</button>
					<?php } else { ?>
						<button class="btn btn-danger btn-oblong btn-sm"><i class="fa fa-window-close mg-r-5" aria-hidden="true"></i> FECHADO</button>
					<?php } ?>

					<h6 class="mg-t-10">
						<a href="#" class="view_local" id="<?php print $idu; ?>">
							<span style="color:#FFFFFF; text-shadow: 2px 2px black;">
								<i class="fa fa-map-marker tx-20"></i>
							</span>
						</a>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="https://api.whatsapp.com/send?phone=55<?=$dadosempresa->celular;?>&text=Olá gostaria de falar com um atendente." target='_blanck'>	
							<span style="color:#FFFFFF; text-shadow: 2px 2px black;">
								<i class="fa fa-whatsapp tx-30"></i>
							</span>
						</a>
						&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<a href="#" class="view_hora" id="<?php print $idu; ?>">
							<span style="color:#FFFFFF; text-shadow: 2px 2px black;">
								<i class="fa fa-history tx-20"></i>
							</span>
						</a>
					</h6>
				</div>

			</div>
		</div>
	</div>

	<?php 
	if(isset($Url[0]) && file_exists('include/'.$Url[0] . '.php')):
		require_once 'include/'.$Url[0] . '.php';
	else:
		require_once 'include/home.php';
	endif; 
	?>

	<a href="#top" style="color:#999999"><i class="fa fa-chevron-circle-up" aria-hidden="true"></i></a>

	<!-- MODAL: ENDEREÇO -->
	<div id="visulLocalModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h6 class="modal-title" id="visulLocalModalLabel">NOSSO ENDEREÇO</h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<span id="visul_local"></span>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL: HORÁRIOS -->
	<div id="visulHoraModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h6 class="modal-title" id="visulHoraModalLabel">HORÁRIOS DE FUNCIONAMENTO</h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<span id="visul_hora"></span>
				</div>
			</div>
		</div>
	</div>

	<!-- MODAL: PEDIDOS (CARRINHO) -->
	<div id="visulPedidoModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h6 class="modal-title" id="visulPedidoModalLabel"><i class="fa fa-cutlery mg-r-10"></i> SEUS PEDIDOS</h6>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<span id="visul_pedido"></span>
				</div>
			</div>
		</div>
	</div>

	<?php require 'include/fundo.php'; ?> 

	<!-- SCRIPTS -->
	<script src="lib/jquery/js/jquery.js"></script>
	<script src="lib/bootstrap/js/bootstrap.js"></script>
	<script src="lib/jquery.cookie/js/jquery.cookie.js"></script>
	<script src="lib/jquery.maskedinput/js/jquery.maskedinput.js"></script>
	<script src="lib/select2/js/select2.full.min.js"></script>
	<script src="js/moeda.js"></script>

	<!-- MÁSCARAS DE INPUT -->
	<script>
		$(function(){
			'use strict';
			$('#cel').mask('(99)99999-9999');  
			$('#numb').mask('9999');	
		});
	</script>

	<!-- VERIFICAÇÃO DE FORMA DE PAGAMENTO -->
	<script>
		function verifica(value){
			var input = document.getElementById("troco");
			if(value == 'DINHEIRO'){
				input.disabled = false;
			}else if(value == 'CARTAO'){
				input.disabled = true;
			}
		};
	</script> 

	<!-- NUMBER SPINNER (QUANTIDADE) -->
	<script>
		$(document).on('click', '.number-spinner button', function () {    
			var btn = $(this),
			oldValue = btn.closest('.number-spinner').find('input').val().trim(),
			newVal = 0;

			if (btn.attr('data-dir') == 'up') {
				newVal = parseInt(oldValue) + 1;
			} else {
				if (oldValue > 1) {
					newVal = parseInt(oldValue) - 1;
				} else {
					newVal = 1;
				}
			}
			btn.closest('.number-spinner').find('input').val(newVal);
		});
	</script>

	<!-- DESABILITAR MENU DE CONTEXTO E ATALHOS -->
	<script language="JavaScript">
		window.onload = function() {
			document.addEventListener("contextmenu", function(e){
				e.preventDefault();
			}, false);
			document.addEventListener("keydown", function(e) {
				// "I" key
				if (e.ctrlKey && e.shiftKey && e.keyCode == 73) {
					disabledEvent(e);
				}
				// "J" key
				if (e.ctrlKey && e.shiftKey && e.keyCode == 74) {
					disabledEvent(e);
				}
				// "S" key + macOS
				if (e.keyCode == 83 && (navigator.platform.match("Mac") ? e.metaKey : e.ctrlKey)) {
					disabledEvent(e);
				}
				// "U" key
				if (e.ctrlKey && e.keyCode == 85) {
					disabledEvent(e);
				}
				// "F12" key
				if (event.keyCode == 123) {
					disabledEvent(e);
				}
			}, false);
			function disabledEvent(e){
				if (e.stopPropagation){
					e.stopPropagation();
				} else if (window.event){
					window.event.cancelBubble = true;
				}
				e.preventDefault();
				return false;
			}
		};
	</script>

	<!-- SCROLL TO TOP -->
	<script>
		$(document).ready(function(){
			$(window).scroll(function(){
				if ($(this).scrollTop() > 100) {
					$('a[href="#top"]').fadeIn();
				} else {
					$('a[href="#top"]').fadeOut();
				}
			});

			$('a[href="#top"]').click(function(){
				$('html, body').animate({scrollTop : 0},800);
				return false;
			});
		});
	</script>

	<!-- AJAX: MODAL DE PRODUTOS -->
	<script>
		$(document).ready(function(){
			$(document).on('click','.view_data', function(){
				var user_id = $(this).attr("id");
				if(user_id !== ''){
					var dados = {
						user_id: user_id
					};
					$.post('ajax/produtom.php', dados, function(retorna){
						$("#visul_usuario").html(retorna);
						$('#visulUsuarioModal').modal('show'); 
					});
				}
			});
		});
	</script>

	<!-- AJAX: MODAL DE ENDEREÇO -->
	<script>
		$(document).ready(function(){
			$(document).on('click','.view_local', function(){
				var user_idx = $(this).attr("id");
				if(user_idx !== ''){
					var dados = {
						user_idx: user_idx
					};
					$.post('ajax/local.php', dados, function(retorna){
						$("#visul_local").html(retorna);
						$('#visulLocalModal').modal('show'); 
					});
				}
			});
		});
	</script>

	<!-- AJAX: MODAL DE HORÁRIO -->
	<script>
		$(document).ready(function(){
			$(document).on('click','.view_hora', function(){
				var user_idx = $(this).attr("id");
				if(user_idx !== ''){
					var dados = {
						user_idx: user_idx
					};
					$.post('ajax/horario.php', dados, function(retorna){
						$("#visul_hora").html(retorna);
						$('#visulHoraModal').modal('show'); 
					});
				}
			});
		});
	</script>

	<!-- AJAX: MODAL DE PEDIDOS (CARRINHO) - ESSENCIAL -->
	<script>
		$(document).ready(function(){
			$(document).on('click','.view_pedido', function(){
				var user_idx = $(this).attr("id");
				if(user_idx !== ''){
					var dados = {
						user_idx: user_idx
					};
					$.post('ajax/pedido.php', dados, function(retorna){
						$("#visul_pedido").html(retorna);
						$('#visulPedidoModal').modal('show'); 
					});
				}
			});
		});
	</script>

	<!-- MÁSCARA DE DINHEIRO -->
	<script>
		$('.dinheiro').mask('#.##0,00', {reverse: true});
	</script>

	<!-- SELECT DE TAXA DE ENTREGA -->
	<script>
		$('#select-taxa').change(function() {
			window.location = $(this).val();
		});
	</script>

	<!-- SELECT2 CONFIGURATION -->
	<script>
		$(function(){
			'use strict';

			$('.select2').select2({
				minimumResultsForSearch: Infinity
			});

			$('.select2-show-search').select2({
				minimumResultsForSearch: ''
			});

			$('#select2').select2({
				dropdownCssClass: 'hover-success',
				minimumResultsForSearch: Infinity
			});

			$('#select3').select2({
				dropdownCssClass: 'hover-danger',
				minimumResultsForSearch: Infinity
			});

			$('#select4').select2({
				containerCssClass: 'select2-outline-success',
				dropdownCssClass: 'bd-success hover-success',
				minimumResultsForSearch: Infinity
			});

			$('#select5').select2({
				containerCssClass: 'select2-outline-info',
				dropdownCssClass: 'bd-info hover-info',
				minimumResultsForSearch: Infinity
			});

			$('#select6').select2({
				containerCssClass: 'select2-full-color select2-primary',
				minimumResultsForSearch: Infinity
			});

			$('#select7').select2({
				containerCssClass: 'select2-full-color select2-danger',
				dropdownCssClass: 'hover-danger',
				minimumResultsForSearch: Infinity
			});

			$('#select8').select2({
				dropdownCssClass: 'select2-drop-color select2-drop-primary',
				minimumResultsForSearch: Infinity
			});

			$('#select9').select2({
				dropdownCssClass: 'select2-drop-color select2-drop-indigo',
				minimumResultsForSearch: Infinity
			});

			$('#select10').select2({
				containerCssClass: 'select2-full-color select2-primary',
				dropdownCssClass: 'select2-drop-color select2-drop-primary',
				minimumResultsForSearch: Infinity
			});

			$('#select11').select2({
				containerCssClass: 'select2-full-color select2-indigo',
				dropdownCssClass: 'select2-drop-color select2-drop-indigo',
				minimumResultsForSearch: Infinity
			});
		});
	</script>

	<!-- BUSCA DE CEP (ViaCEP API) -->
	<script>
		$(document).ready(function() {

			function limpa_formulário_cep() {
				$("#rua").val("");
				$("#bairro").val("");
				$("#cidade").val("");
				$("#uf").val("");
				$("#ibge").val("");
			}
			
			$("#cep").blur(function() {
				var cep = $(this).val().replace(/\D/g, '');

				if (cep != "") {
					var validacep = /^[0-9]{8}$/;

					if(validacep.test(cep)) {
						$("#rua").val("...");
						$("#bairro").val("...");
						$("#cidade").val("...");
						$("#uf").val("...");
						$("#ibge").val("...");

						$.getJSON("https://viacep.com.br/ws/"+ cep +"/json/?callback=?", function(dados) {
							if (!("erro" in dados)) {
								$("#rua").val(dados.logradouro);
								$("#bairro").val(dados.bairro);
								$("#cidade").val(dados.localidade);
								$("#uf").val(dados.uf);
								$("#ibge").val(dados.ibge);
							} else {
								limpa_formulário_cep();
								alert("CEP não encontrado.");
							}
						});
					} else {
						limpa_formulário_cep();
						alert("Formato de CEP inválido.");
					}
				} else {
					limpa_formulário_cep();
				}
			});
		});
	</script>

</body>
</html>
<?php
ob_end_flush();
?>