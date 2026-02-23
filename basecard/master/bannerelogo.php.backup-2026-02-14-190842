<?php  
require_once "topo.php";
?>


<div class="slim-mainpanel">
        <div class="container">
		  
		  <div class="row row-sm mg-t-20">
           
				<div class="col-lg-12">
				
				<?php if(isset($_GET["erro"])){?>
				<div class="alert alert-warning" role="alert">
            	<i class="fa fa-asterisk" aria-hidden="true"></i> Erro ao editar o cadastro.
          		</div>
				<?php }?>
				<?php if(isset($_GET["ok"])){?>
				<div class="alert alert-success" role="alert">
            	<i class="fa fa-thumbs-o-up" aria-hidden="true"></i> Cadastro editado com sucesso.
          		</div>
				<?php }?>
				
				
			<div class="card card-info">
						
			<div class="card-body pd-40" align="justify" style="margin-top:-40px">
			<label class="section-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> Formas de Atendimento</label>
			<hr>
			<?php  
			$atende = $connect->query("SELECT * FROM config WHERE id='$cod_id'"); 
			while ($dadosatende = $atende->fetch_object()) { 
			?>
			<form action="" method="post">
			<input type="hidden" name="atendimento" value="ok">
			
			<div class="row" align="justify">
				<div class="col-md-6">
					<div class="form-group">
						Delivery:
						<select name="delivery" class="form-control selec2" required>
						<option value="<?php print $dadosatende->delivery; ?>"><?php if($dadosatende->delivery==1) { print "Ativo"; } else { print "Desativado";} ?></option>								
						<option value="1">- Ativar</option>
						<option value="2">- Desativar</option>
						</select> 
					</div>
				</div>
				<div class="col-md-6">
					<div class="form-group">
						Balcão:
						<select name="balcao" class="form-control selec2" required>
						<option value="<?php print $dadosatende->balcao; ?>"><?php if($dadosatende->balcao==1) { print "Ativo"; } else { print "Desativado";} ?></option>								
						<option value="1">- Ativar</option>
						<option value="2">- Desativar</option>
						</select>
					</div>
				</div>
				
			</div>
			<div class="row">
				<div class="col-md-12">
				<hr>
					<div class="form-group">
						<div align="center"> <button type="submit" class="btn btn-primary" name="cart">Salvar <i class="fa fa-arrow-right"></i></button></div>
					</div>
				</div>
			</div>
			</div>
			</form>
<?php } ?>
				
			
			</div>	
			<br>
			
			<!-- PALETAS DE CORES PRÉ-DEFINIDAS -->
			<div class="card card-info">
				<div class="card-body pd-40" align="justify" style="margin-top:-40px">
					<label class="section-title"><i class="fa fa-paint-brush" aria-hidden="true"></i> Paletas de Cores Pré-definidas</label>
					<p class="tx-12 mg-b-20">Escolha uma paleta e aplique as cores automaticamente no seu cardápio</p>
					<hr>
					
					<!-- Grid de Paletas -->
					<div class="paletas-grid">
						
						<!-- Paleta 1: Vermelho Clássico -->
						<div class="paleta-card" data-menu="#DC143C" data-fundo="#F5F5F5" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #DC143C;"></div>
								<div class="cor-preview" style="background: #F5F5F5;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🔴 Vermelho Clássico</h6>
								<p>Ideal para churrascarias e espetinhos</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 2: Azul Moderno -->
						<div class="paleta-card" data-menu="#1E90FF" data-fundo="#F0F8FF" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #1E90FF;"></div>
								<div class="cor-preview" style="background: #F0F8FF;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🔵 Azul Moderno</h6>
								<p>Ideal para frutos do mar e restaurantes modernos</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 3: Verde Natural -->
						<div class="paleta-card" data-menu="#228B22" data-fundo="#F0FFF0" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #228B22;"></div>
								<div class="cor-preview" style="background: #F0FFF0;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🟢 Verde Natural</h6>
								<p>Ideal para vegetarianos e orgânicos</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 4: Roxo Elegante -->
						<div class="paleta-card" data-menu="#8B00FF" data-fundo="#F8F8FF" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #8B00FF;"></div>
								<div class="cor-preview" style="background: #F8F8FF;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🟣 Roxo Elegante</h6>
								<p>Ideal para restaurantes sofisticados</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 5: Laranja Vibrante -->
						<div class="paleta-card" data-menu="#FF8C00" data-fundo="#FFF8F0" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #FF8C00;"></div>
								<div class="cor-preview" style="background: #FFF8F0;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🟠 Laranja Vibrante</h6>
								<p>Ideal para fast food e lanches</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 6: Terra/Hambúrguer -->
						<div class="paleta-card" data-menu="#8B4513" data-fundo="#FFF8DC" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #8B4513;"></div>
								<div class="cor-preview" style="background: #FFF8DC;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🟤 Terra/Hambúrguer</h6>
								<p>Ideal para hamburguerias e pizzarias</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 7: Noturno/Dark -->
						<div class="paleta-card" data-menu="#2C3E50" data-fundo="#ECF0F1" data-rodape="#1C2833" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #ECF0F1;"></div>
								<div class="cor-preview" style="background: #1C2833;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>⚫ Noturno/Dark</h6>
								<p>Ideal para bares e pubs</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 8: Rosa Suave -->
						<div class="paleta-card" data-menu="#FF69B4" data-fundo="#FFF0F5" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #FF69B4;"></div>
								<div class="cor-preview" style="background: #FFF0F5;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🌸 Rosa Suave</h6>
								<p>Ideal para confeitarias e docerias</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 9: Oceano -->
						<div class="paleta-card" data-menu="#20B2AA" data-fundo="#F0FFFF" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #20B2AA;"></div>
								<div class="cor-preview" style="background: #F0FFFF;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>🌊 Oceano</h6>
								<p>Ideal para restaurantes de praia e japonês</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
						<!-- Paleta 10: Amarelo Alegre -->
						<div class="paleta-card" data-menu="#FFD700" data-fundo="#FFFACD" data-rodape="#2C3E50" data-carrinho="#FFFFFF">
							<div class="paleta-preview">
								<div class="cor-preview" style="background: #FFD700;"></div>
								<div class="cor-preview" style="background: #FFFACD;"></div>
								<div class="cor-preview" style="background: #2C3E50;"></div>
								<div class="cor-preview" style="background: #FFFFFF;"></div>
							</div>
							<div class="paleta-info">
								<h6>💛 Amarelo Alegre</h6>
								<p>Ideal para cafés e padarias</p>
							</div>
							<button type="button" class="btn-aplicar-paleta">Aplicar Paleta</button>
						</div>
						
					</div>
					
					<!-- CSS das Paletas -->
					<style>
					.paletas-grid {
						display: grid;
						grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
						gap: 20px;
						margin-top: 20px;
					}
					
					.paleta-card {
						background: white;
						border: 2px solid #e0e0e0;
						border-radius: 12px;
						padding: 15px;
						transition: all 0.3s ease;
						cursor: pointer;
					}
					
					.paleta-card:hover {
						border-color: #667eea;
						box-shadow: 0 8px 16px rgba(102, 126, 234, 0.2);
						transform: translateY(-5px);
					}
					
					.paleta-card.selected {
						border-color: #48bb78;
						background: #f0fff4;
						box-shadow: 0 8px 16px rgba(72, 187, 120, 0.3);
					}
					
					.paleta-preview {
						display: grid;
						grid-template-columns: repeat(4, 1fr);
						gap: 8px;
						margin-bottom: 15px;
					}
					
					.cor-preview {
						height: 50px;
						border-radius: 8px;
						border: 2px solid #e0e0e0;
						transition: transform 0.3s ease;
					}
					
					.paleta-card:hover .cor-preview {
						transform: scale(1.05);
					}
					
					.paleta-info h6 {
						margin: 10px 0 5px 0;
						font-size: 16px;
						font-weight: 700;
						color: #2d3748;
					}
					
					.paleta-info p {
						margin: 0;
						font-size: 12px;
						color: #718096;
					}
					
					.btn-aplicar-paleta {
						width: 100%;
						padding: 10px;
						margin-top: 15px;
						background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
						color: white;
						border: none;
						border-radius: 8px;
						font-weight: 600;
						cursor: pointer;
						transition: all 0.3s ease;
					}
					
					.btn-aplicar-paleta:hover {
						transform: translateY(-2px);
						box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
					}
					
					.paleta-card.selected .btn-aplicar-paleta {
						background: linear-gradient(135deg, #48bb78 0%, #38a169 100%);
					}
					
					.paleta-card.selected .btn-aplicar-paleta::before {
						content: "✓ ";
					}
					
					@media (max-width: 768px) {
						.paletas-grid {
							grid-template-columns: 1fr;
						}
					}
					</style>
					
					<!-- JavaScript para Aplicar Paletas -->
					<script>
					document.addEventListener('DOMContentLoaded', function() {
						const paletaCards = document.querySelectorAll('.paleta-card');
						const inputMenu = document.querySelector('input[name="cormenu"]');
						const inputFundo = document.querySelector('input[name="corfundo"]');
						const inputRodape = document.querySelector('input[name="corrodape"]');
						const inputCarrinho = document.querySelector('input[name="corcarrinho"]');
						
						paletaCards.forEach(card => {
							card.querySelector('.btn-aplicar-paleta').addEventListener('click', function(e) {
								e.stopPropagation();
								
								// Remover seleção de outros cards
								paletaCards.forEach(c => c.classList.remove('selected'));
								
								// Selecionar card atual
								card.classList.add('selected');
								
								// Pegar cores do card
								const corMenu = card.dataset.menu;
								const corFundo = card.dataset.fundo;
								const corRodape = card.dataset.rodape;
								const corCarrinho = card.dataset.carrinho;
								
								// Aplicar nos inputs
								inputMenu.value = corMenu;
								inputMenu.style.backgroundColor = corMenu;
								
								inputFundo.value = corFundo;
								inputFundo.style.backgroundColor = corFundo;
								
								inputRodape.value = corRodape;
								inputRodape.style.backgroundColor = corRodape;
								
								inputCarrinho.value = corCarrinho;
								inputCarrinho.style.backgroundColor = corCarrinho;
								
								// Scroll suave até o formulário
								document.querySelector('input[name="cormenu"]').scrollIntoView({ 
									behavior: 'smooth', 
									block: 'center' 
								});
								
								// Mostrar alerta de sucesso
								const alert = document.createElement('div');
								alert.className = 'alert alert-success';
								alert.innerHTML = '<i class="fa fa-check"></i> Paleta aplicada! Agora clique em "Salvar" abaixo para confirmar.';
								alert.style.position = 'fixed';
								alert.style.top = '20px';
								alert.style.right = '20px';
								alert.style.zIndex = '9999';
								alert.style.animation = 'fadeInOut 3s ease';
								document.body.appendChild(alert);
								
								setTimeout(() => alert.remove(), 3000);
							});
						});
					});
					</script>
					
				</div>
			</div>
			<br>
			
			<div class="card card-info">
						
			<div class="card-body pd-40" align="justify" style="margin-top:-40px">
			<label class="section-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> Cores do Sistema (Personalização Manual)</label>
			<p class="tx-12 mg-b-20">Ou personalize manualmente inserindo os códigos hexadecimais das cores</p>
			<hr>
			<?php  
			$editarcat = $connect->query("SELECT * FROM config WHERE id='$cod_id'"); 
			while ($dadoscat = $editarcat->fetch_object()) { 
			?>
			<form action="" method="post">
			<input type="hidden" name="editarempresacor" value="ok">
			<div class="row" align="justify">
				<div class="col-md-3">
					<div class="form-group">
						Fundo do Menu: 
<input type="text" class="form-control" name="cormenu" value="<?php print $dadoscat->cormenu; ?>" style="background-color:<?php print $dadoscat->cormenu; ?>" maxlength="7" required>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						Fundo do sistema:
						<input type="text" class="form-control" name="corfundo" value="<?php print $dadoscat->corfundo; ?>" style="background-color:<?php print $dadoscat->corfundo; ?>" maxlength="7" required>
					</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						Rodapé:
						<input type="text" class="form-control" name="corrodape" value="<?php print $dadoscat->corrodape; ?>" style="background-color:<?php print $dadoscat->corrodape; ?>" maxlength="7" required>
						</div>
				</div>
				<div class="col-md-3">
					<div class="form-group">
						Cor Carrinho:
						<input type="text" class="form-control" name="corcarrinho" value="<?php print $dadoscat->corcarrinho; ?>" style="background-color:<?php print $dadoscat->corcarrinho; ?>" maxlength="7" required>
						</div>
				</div>
				
			</div>
			<div class="row">
				<div class="col-md-12">
				<hr>
					<div class="form-group">
						<div align="center"> <button type="submit" class="btn btn-primary" name="cart">Salvar <i class="fa fa-arrow-right"></i></button></div>
					</div>
				</div>
			</div>
			</div>
			</form>
<?php } ?>
						</div>
					</div>
				</div>
				
			
		  
		  
		  <div class="row row-sm mg-t-20">
           
				<div class="col-lg-12">
					<div class="card card-info">
						<div class="card-body pd-40" align="justify" style="margin-top:-40px">
							<label class="section-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> Imagem de Fundo</label>
							<hr>
							<?php while ($dadosfundo = $fundotopo->fetch_object()) { ?>
							<form action="" method="post" enctype="multipart/form-data">
							<input type="hidden" name="idbanner" value="<?php print $dadosfundo->id;?>">
							<input type="hidden" name="bannerfundo" value="ok">
							
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label>Imagem sera cortada no tamanho 1400x400 pixels</label>
										<input type="file" name="imagem" id="imagem" class="form-control" required>
									</div>
								</div>
							</div>	
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<div align="center"><button type="submit" class="btn btn-primary" name="cart">Salvar <i class="fa fa-arrow-right"></i></button></div>
									</div>
								</div>
							</div>
							<!-- /row-->
							</form>
							<hr>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group" align="center">
										<img src="../img/fundo_banner/<?php print $dadosfundo->foto; ?>" width="100%"/>
										<?php }?> 
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
			</div>
			
			<div class="row row-sm mg-t-20">
           
				<div class="col-lg-12">
					<div class="card card-info">
						<div class="card-body pd-40" align="justify" style="margin-top:-40px">
						<label class="section-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> Logo</label>
						<hr>
						<form action="" method="post" enctype="multipart/form-data">
						<input type="hidden" name="idlogo" value="<?php print $dlogo->id;?>">
						<input type="hidden" name="logo" value="ok">
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label>Imagem sera cortada no tamanho 400x400 pixels</label>
									<input type="file" name="imagem" id="imagem" class="form-control" required>
								</div>
							</div>
						</div>
							 
						<!-- /row-->
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<div align="center"><button type="submit" class="btn btn-primary" name="cart">Salvar <i class="fa fa-arrow-right"></i></button></div>
								</div>
							</div>
						</div>
						<!-- /row-->
						</form>
						<hr>
						<div class="row">
							<div class="col-md-12" align="center">
								<div class="form-group" align="center">
									<img src="../img/logomarca/<?php print $dlogo->foto; ?>" width="200" class="img-thumbnail"/>
								</div>
							</div>
						</div>
							
						</div>
					</div>
				</div>
				
			</div>
			
			
			
			<div class="row row-sm mg-t-20">
           
				<div class="col-lg-12">
					<div class="card card-info">
						<div class="card-body pd-40" align="justify" style="margin-top:-40px">
							<label class="section-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> Banner Promocional</label>
							<hr>
							<?php while ($bannerp = $bannerpromo->fetch_object()) { ?>
							<form action="" method="post" enctype="multipart/form-data">
							<input type="hidden" name="idbannerp" value="<?php print $bannerp->id;?>">
							<input type="hidden" name="bannerpromo" value="ok">
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<label>Imagem sera cortada no tamanho 300x150 pixels</label>
										<input type="file" name="imagem" id="imagem" class="form-control" required>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group">
										<div align="center"><button type="submit" class="btn btn-primary" name="cart">Salvar <i class="fa fa-arrow-right"></i></button></div>
									</div>
								</div>
							</div>
							<!-- /row-->
							</form>
							<hr>
							<div class="row">
								<div class="col-md-12">
									<div class="form-group" align="center">
										<img src="../img/banner/<?php print $bannerp->img; ?>" width="350"/>
										<?php }?> 
									</div>
								</div>
							</div>	
							
						</div>
					</div>
				</div>
				
			</div>

						<div class="row row-sm mg-t-20">
           
				<div class="col-lg-12">
					<div class="card card-info">
						<div class="card-body pd-40" align="justify" style="margin-top:-40px">
							<label class="section-title"><i class="fa fa-check-square-o" aria-hidden="true"></i> Resetar Banco de Dados</label>
							<hr>
							<form action="" method="post">
							<input type="hidden" name="resetarb" value="ok">
							<div class="row">
								<div class="col-md-12">
									<center>ATENÇÃO AO EXECUTAR ESTA FUNÇÃO TODOS OS DADOS DE SUA LOJA SERÃO RESETADOS EXCEÇÃO DAS CONFIGURAÇÕES GERAIS E PERSONALIZAÇÕES</center>
									<br />
									<div class="form-group">
										<div align="center"><button type="submit" class="btn btn-danger" name="cart">Resetar Banco <i class="fa fa-arrow-right"></i></button></div>
									</div>
								</div>
							</div>
							<!-- /row-->
							</form>
							</div>
							
						</div>
					</div>
				</div>
				
			</div>
			
        </div>
		
      </div><!-- slim-mainpanel -->
    </div><!-- slim-body -->
    <script src="../lib/jquery/js/jquery.js"></script>
    <script src="../js/slim.js"></script>
   </body>
</html>
<?php
ob_end_flush();
?>