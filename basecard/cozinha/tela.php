<?php 
if(isset($_COOKIE['pdvx'])){
$cod_id = $_COOKIE['pdvx'];
} else {
header("location: sair.php"); 
}
include_once('../../funcoes/Conexao.php');
include_once('../../funcoes/Key.php');

if(isset($_GET["confirmar"]))  {
$update = $connect->query("UPDATE pedidos SET status='7' WHERE id='".$_GET["confirmar"]."'");
header("location: tela.php");  
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Tela da Cozinha - Sistema PDV">
    <meta name="author" content="Sistema Pedido Pro">
    <title>👨‍🍳 Cozinha - Pedidos em Preparo</title>
    
    <!-- Estilos Base -->
    <link href="../lib/font-awesome/css/font-awesome.css" rel="stylesheet">
    <link href="../lib/Ionicons/css/ionicons.css" rel="stylesheet">
    <link href="../lib/select2/css/select2.min.css" rel="stylesheet">
    <link href="../lib/SpinKit/css/spinkit.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/slim.css">
    
    <!-- CSS MODERNO DA COZINHA -->
    <link rel="stylesheet" href="cozinha-moderna.css">
  </head>
  <body>
    
	<div class="slim-navbar">
      <div class="container">
        <ul class="nav">
		  <li class="nav-item">
            <a class="nav-link" href="#">
              <i class="icon ion-ios-home-outline"></i>
              <span>👨‍🍳 COZINHA - PEDIDOS EM PREPARO</span>
            </a>
          </li>
		  <li class="nav-item">
            <a class="nav-link" href="#">
              <span>
                <div class="sk-wave">
                  <div class="sk-rect sk-rect1 bg-gray-800"></div>
                  <div class="sk-rect sk-rect2 bg-gray-800"></div>
                  <div class="sk-rect sk-rect3 bg-gray-800"></div>
                  <div class="sk-rect sk-rect4 bg-gray-800"></div>
                  <div class="sk-rect sk-rect5 bg-gray-800"></div>
                </div>
			  </span>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="sair.php">
              <i class="icon ion-ios-analytics-outline"></i>
              <span>SAIR</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <div class="slim-mainpanel">
      <div class="container">
          
          <div class="row row-sm mg-t-20">
           
				<?php
				$dia = date("d-m-Y"); 
	            $pedidoss = $connect->query("SELECT * FROM pedidos WHERE idu='".$cod_id."' AND data = '".$dia."' AND status='2' ORDER BY id ASC");
				$total_pedidos = $pedidoss->num_rows;
				
				// Se não houver pedidos, mostrar mensagem
				if($total_pedidos == 0) {
				?>
					<div class="col-lg-12">
						<div class="empty-state">
							<i class="fa fa-check-circle"></i>
							<h3>🎉 Tudo Pronto!</h3>
							<p>Não há pedidos aguardando preparo no momento.</p>
						</div>
					</div>
				<?php
				} else {
					// Loop pelos pedidos
					while ($pedidossx = $pedidoss->fetch_object()) {
						
					// Calcular tempo decorrido desde o pedido
					$hora_pedido = strtotime($pedidossx->data . ' ' . $pedidossx->hora);
					$hora_atual = time();
					$tempo_decorrido = round(($hora_atual - $hora_pedido) / 60); // em minutos
					
					// Determinar urgência
					$classe_urgencia = 'normal';
					$texto_urgencia = '🟢 Normal';
					if($tempo_decorrido > 20) {
						$classe_urgencia = 'urgente';
						$texto_urgencia = '🔴 URGENTE';
					} elseif($tempo_decorrido > 10) {
						$classe_urgencia = 'atencao';
						$texto_urgencia = '🟠 Atenção';
					}
				?>
				
				<div class="col-lg-12 mg-b-20">
					<div class="card card-pedido <?=$classe_urgencia;?>">
						<div class="card-body">
						    
						  <!-- HEADER DO PEDIDO -->
						  <div class="pedido-header">
						  
						      <!-- Número do Pedido -->
						      <div class="pedido-numero">
							    <span>Pedido</span>
							    <div class="numero">#<?=$pedidossx->idpedido;?></div>
							  </div>
							  
							  <!-- Badge de Urgência -->
							  <div class="badge-urgencia <?=$classe_urgencia;?>">
							      <?=$texto_urgencia;?>
							  </div>
							  
							  <!-- Timer -->
							  <div class="pedido-timer">
							      <i class="fa fa-clock-o"></i>
							      <span><?=$tempo_decorrido;?> min</span>
							  </div>
						  
						  </div>
						  
						  <!-- INFORMAÇÕES DO CLIENTE -->
						  <div class="cliente-info">
						      <span><b>👤 Cliente:</b> <?=$pedidossx->nome;?></span>
	                          <span><b>📱 Celular:</b> <?=$pedidossx->celular;?></span>
	                          <span><b>📅 Data/Hora:</b> <?=$pedidossx->data;?> às <?=$pedidossx->hora;?></span>
						  </div>
							
						  <hr style="margin: 2rem 0; border-color: #e2e8f0;" />	
							
						  <!-- ITENS DO PEDIDO -->
						  <div class="itens-grid">
								
						  <?php
						  $produtoscaxy = $connect->query("SELECT * FROM store WHERE idsecao = '$pedidossx->idpedido' AND status = '1' ORDER BY id ASC");
                		  while ($carpro2 = $produtoscaxy->fetch_object()) { 
                			$nomepro2  = $connect->query("SELECT nome FROM produtos WHERE id = '".$carpro2->produto_id."'");
                			$nomeprox2 = $nomepro2->fetch_object(); 
                		  ?>
				
							<div class="item-card">
								
							    <!-- Título do Item -->
								<div class="item-titulo">
									<i class="fa fa-cutlery"></i>
									<?php print $nomeprox2->nome;?>
								</div>
								
								<!-- Tamanho -->
								<?php if($carpro2->tamanho != "N" ) { ?>
								<div class="item-detalhe">
									<b>📏 Tamanho:</b> <?php print $carpro2->tamanho;?>
								</div>
								<?php } ?>
								
								<!-- Quantidade -->
								<div class="item-detalhe">
									<b>🔢 Quantidade:</b> <?php print $carpro2->quantidade; ?>
								</div>
								
								<!-- Observação -->
								<div class="item-detalhe">
									<b>💬 Obs:</b> 
									<?php if($carpro2->obs) {
										echo $carpro2->obs;
									} else {
										echo "Não";
									} ?>
								</div>
								
								<!-- Sabores (Meio a Meio) -->
								<?php
								$meiom2  = $connect->query("SELECT * FROM store_o WHERE idp = '".$carpro2->idpedido."' AND status = '1' AND idu='$cod_id' AND meioameio='1'"); 
								$meiomc2 = $meiom2->num_rows;
								?>
								
								<?php if($meiomc2>0){ ?>
								<div class="sabores-lista">
									<div class="item-detalhe"><b>🍕 <?=$meiomc2;?> Sabores:</b></div>
									<?php while ($meiomv2 = $meiom2->fetch_object()) { ?>
										<span>• <?=$meiomv2->nome;?></span>
									<?php } ?>
								</div>
								<?php } ?>
								
								<!-- Adicionais -->
								<?php
								$adcionais2  = $connect->query("SELECT * FROM store_o WHERE idp = '".$carpro2->idpedido."' AND status = '1' AND idu='$cod_id' AND meioameio='0'"); 
								$adcionaisc2 = $adcionais2->num_rows;
								?>
								
								<?php if($adcionaisc2>0){ ?>
								<div class="adicionais-lista">
									<div class="item-detalhe"><b>➕ Adicionais:</b></div>
									<?php while ($adcionaisv2 = $adcionais2->fetch_object()) { ?>
										<span>• <?=$adcionaisv2->nome;?> (R$ <?=$adcionaisv2->valor;?>)</span>
									<?php } ?>
								</div>
								<?php } ?>
								
							</div>

						  <?php } ?>			
									
						  </div>
						  
						  <!-- BOTÃO CONFIRMAR PREPARO -->
						  <a href="tela.php?confirmar=<?=$pedidossx->id;?>" style="text-decoration: none;">
						      <button class="btn-confirmar">
						          <i class="fa fa-check-circle"></i>
						          CONFIRMAR PREPARO
						      </button>
						  </a>
						  
						</div>
					</div>
				</div>
	
				<?php 
					}  // fim while
				}  // fim else
				?>			
			 
		  </div>
          
      </div><!-- container -->
    </div><!-- slim-mainpanel -->
	
	<!-- Botão Fullscreen -->
	<button class="fullscreen-toggle" onclick="toggleFullscreen()" title="Modo Tela Cheia">
	    <i class="fa fa-expand"></i>
	</button>

    <script src="../lib/jquery/js/jquery.js"></script>
    <script src="../lib/select2/js/select2.min.js"></script>
    
    <!-- Script Fullscreen -->
    <script>
    function toggleFullscreen() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    }
    
    // Tocar som se houver pedidos
    <?php if($total_pedidos > 0) { ?>
    window.addEventListener('load', function() {
        // Som de sino de cozinha
        var audio = new Audio('campainha.mp3');
        audio.volume = 0.5;
        audio.play().catch(function(error) {
            console.log('Áudio bloqueado pelo navegador');
        });
    });
    <?php } ?>
    </script>
    
	<!-- Auto-reload a cada 15 segundos -->
	<script type="text/javascript">
	  setTimeout(function() {
	    window.location.reload(1);
	  }, 15000);
	</script>	
  </body>
</html>