<?php  
require_once "topo.php";
$editarcat = $connect->query("SELECT * FROM config WHERE id='$cod_id'"); 
while ($dadoscat = $editarcat->fetch_object()) {
$dom 			= $dadoscat->dom;
$seg 			= $dadoscat->seg;
$ter 			= $dadoscat->ter;
$qua 			= $dadoscat->qua;
$qui 			= $dadoscat->qui;
$sex 			= $dadoscat->sex;
$sab 			= $dadoscat->sab;
?>

<div class="slim-mainpanel">
	<div class="container">
	
		<!-- Alertas -->
		<?php if(isset($_GET["erro"])){?>
		<div class="alert alert-danger">
			<i class="fa fa-exclamation-triangle"></i>
			<div>Erro ao editar o cadastro.</div>
		</div>
		<?php }?>
		
		<?php if(isset($_GET["ok"])){?>
		<div class="alert alert-success">
			<i class="fa fa-check-circle"></i>
			<div>Cadastro editado com sucesso!</div>
		</div>
		<?php }?>
		
		<form action="" method="post">
		<input type="hidden" name="editarempresa" value="ok">
		
		<!-- Card: Dados Gerais -->
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fa fa-building"></i> Dados Gerais
				</h3>
			</div>
			
			<div class="row">
				<div class="col-md-4">
					<div class="form-group">
						<label>
							<i class="fa fa-building"></i> Nome da Empresa
						</label>
						<input type="text" class="form-control" name="nome" value="<?php print $dadoscat->nomeempresa; ?>" maxlength="60" required>
					</div>
				</div>
				
				<div class="col-md-2">
					<div class="form-group">
						<label>
							<i class="fa fa-whatsapp"></i> Nº com WhatsApp
						</label>
						<input type="text" name="celular" class="form-control" value="<?php print $dadoscat->celular; ?>" maxlength="11" required>
					</div>
				</div>
				
				<div class="col-md-2">
					<div class="form-group">
						<label>
							<i class="fa fa-clock-o"></i> Tempo Delivery
						</label>
						<input type="text" class="form-control" name="timerdelivery" value="<?php print $dadoscat->timerdelivery; ?>" placeholder="40 a 50min" required>
					</div>
				</div>
				
				<div class="col-md-2">
					<div class="form-group">
						<label>
							<i class="fa fa-clock-o"></i> Tempo Balcão
						</label>
						<input type="text" class="form-control" name="timerbalcao" value="<?php print $dadoscat->timerbalcao; ?>" placeholder="20min" required>
					</div>
				</div>
				
				<div class="col-md-2">
					<div class="form-group">
						<label>
							<i class="fa fa-money"></i> Entrega Free?
						</label>
						<input type="text" class="dinheiro form-control" id="dinheiro" name="dfree" value="<?php print $dadoscat->dfree; ?>" placeholder="100.00" required>
						<small class="form-text text-muted">Valor mínimo para entrega grátis</small>
					</div>
				</div>
			</div>
		</div><!-- card -->
		
		<!-- Card: Endereço -->
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fa fa-map-marker"></i> Endereço
				</h3>
			</div>
			
			<div class="row">
				<div class="col-md-2">
					<div class="form-group">
						<label>
							<i class="fa fa-map-pin"></i> CEP
						</label>
						<input type="text" class="form-control" name="cep" id="cep" value="<?php print $dadoscat->cep; ?>" maxlength="8" required>
					</div>
				</div>
				
				<div class="col-md-3">
					<div class="form-group">
						<label>Bairro</label>
						<input type="text" class="form-control" name="bairro" id="bairro" value="<?php print $dadoscat->bairro; ?>" required>
					</div>
				</div>
				
				<div class="col-md-2">
					<div class="form-group">
						<label>Número</label>
						<input type="number" class="form-control" name="numero" value="<?php print $dadoscat->numero; ?>" maxlength="5" required>
					</div>
				</div>
				
				<div class="col-md-5">
					<div class="form-group">
						<label>Complemento</label>
						<input type="text" class="form-control" name="complemento" value="<?php print $dadoscat->complemento; ?>" placeholder="Apto, bloco, etc...">
					</div>
				</div>
			</div>
			
			<div class="row">
				<div class="col-md-5">
					<div class="form-group">
						<label>Endereço</label>
						<input type="text" class="form-control" name="rua" id='rua' value="<?php print $dadoscat->rua; ?>" required>
					</div>
				</div>
				
				<div class="col-md-3">
					<div class="form-group">
						<label>Cidade</label>
						<input type="text" class="form-control" name="cidade" id="cidade" value="<?php print $dadoscat->cidade; ?>" required>
					</div>
				</div>
				
				<div class="col-md-1">
					<div class="form-group">
						<label>UF</label>
						<input type="text" class="form-control" name="uf" id="uf" value="<?php print $dadoscat->uf; ?>" maxlength="2" required style="text-transform: uppercase;">
					</div>
				</div>
				
				<div class="col-md-3">
					<div class="form-group">
						<label>
							<i class="fa fa-globe"></i> Fuso Horário
						</label>
						<select class="form-control" name="fuso" required>
							<option value="<?php print $dadoscat->fuso;?>" selected>Hora Atual: <?=date("H:i:s");?></option>
							<option></option>
							<option value="America/Rio_branco">AC - Acre</option>
							<option value="America/Maceio">AL - Alagoas</option>
							<option value="America/Belem">AP - Amapá</option>
							<option value="America/Manaus">AM - Amazonas</option>
							<option value="America/Bahia">BA - Bahia</option>
							<option value="America/Fortaleza">CE - Ceará</option>
							<option value="America/Sao_Paulo">DF - Distrito Federal</option>
							<option value="America/Sao_Paulo">ES - Espírito Santo</option>
							<option value="America/Sao_Paulo">GO - Goiás</option>
							<option value="America/Fortaleza">MA - Maranhão</option>
							<option value="America/Cuiaba">MT - Mato Grosso</option>
							<option value="America/Campo_Grande">MS - Mato Grosso do Sul</option>
							<option value="America/Sao_Paulo">MG - Minas Gerais</option>
							<option value="America/Sao_Paulo">PR - Paraná</option>
							<option value="America/Fortaleza">PB - Paraíba</option>
							<option value="America/Belem">PA - Pará</option>
							<option value="America/Recife">PE - Pernambuco</option>
							<option value="America/Fortaleza">PI - Piauí</option>
							<option value="America/Sao_Paulo">RJ - Rio de Janeiro</option>
							<option value="America/Fortaleza">RN - Rio Grande do Norte</option>
							<option value="America/Sao_Paulo">RS - Rio Grande do Sul</option>
							<option value="America/Porto_Velho">RO - Rondônia</option>
							<option value="America/Boa_Vista">RR - Roraima</option>
							<option value="America/Sao_Paulo">SC - Santa Catarina</option>
							<option value="America/Maceio">SE - Sergipe</option>
							<option value="America/Sao_Paulo">SP - São Paulo</option>
							<option value="America/Araguaia">TO - Tocantins</option>
						</select>
					</div>
				</div>
			</div>
		</div><!-- card -->
		
		<!-- Card: Horário de Funcionamento -->
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fa fa-clock-o"></i> Horário de Funcionamento
				</h3>
			</div>
			
			<div class="alert alert-info">
				<i class="fa fa-info-circle"></i>
				<div>
					Configure os horários de funcionamento do seu estabelecimento. 
					Os clientes só poderão fazer pedidos dentro desses horários.
				</div>
			</div>
			
			<!-- Segunda-feira -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Segunda-feira
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$seg); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="seg1" value="<?php echo $arrayx[0]; ?>" maxlength="8" placeholder="08:00:00" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="seg2" value="<?php echo $arrayx[1]; ?>" maxlength="8" placeholder="12:00:00" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="seg3" value="<?php echo $arrayx[2]; ?>" maxlength="8" placeholder="14:00:00" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="seg4" value="<?php echo $arrayx[3]; ?>" maxlength="8" placeholder="23:00:00" required>
						</div>
					</div>
				</div>
			</div>
			
			<hr>
			
			<!-- Terça-feira -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Terça-feira
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$ter); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="ter1" value="<?php echo $arrayx[0]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="ter2" value="<?php echo $arrayx[1]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="ter3" value="<?php echo $arrayx[2]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="ter4" value="<?php echo $arrayx[3]; ?>" maxlength="8" required>
						</div>
					</div>
				</div>
			</div>
			
			<hr>
			
			<!-- Quarta-feira -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Quarta-feira
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$qua); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="qua1" value="<?php echo $arrayx[0]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="qua2" value="<?php echo $arrayx[1]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="qua3" value="<?php echo $arrayx[2]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="qua4" value="<?php echo $arrayx[3]; ?>" maxlength="8" required>
						</div>
					</div>
				</div>
			</div>
			
			<hr>
			
			<!-- Quinta-feira -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Quinta-feira
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$qui); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="qui1" value="<?php echo $arrayx[0]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="qui2" value="<?php echo $arrayx[1]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="qui3" value="<?php echo $arrayx[2]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="qui4" value="<?php echo $arrayx[3]; ?>" maxlength="8" required>
						</div>
					</div>
				</div>
			</div>
			
			<hr>
			
			<!-- Sexta-feira -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Sexta-feira
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$sex); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="sex1" value="<?php echo $arrayx[0]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="sex2" value="<?php echo $arrayx[1]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="sex3" value="<?php echo $arrayx[2]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="sex4" value="<?php echo $arrayx[3]; ?>" maxlength="8" required>
						</div>
					</div>
				</div>
			</div>
			
			<hr>
			
			<!-- Sábado -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Sábado
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$sab); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="sab1" value="<?php echo $arrayx[0]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="sab2" value="<?php echo $arrayx[1]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="sab3" value="<?php echo $arrayx[2]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="sab4" value="<?php echo $arrayx[3]; ?>" maxlength="8" required>
						</div>
					</div>
				</div>
			</div>
			
			<hr>
			
			<!-- Domingo -->
			<div class="horario-dia">
				<div class="row align-items-center">
					<div class="col-md-2">
						<label class="dia-label">
							<i class="fa fa-calendar"></i> Domingo
						</label>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<?php $arrayx = explode(',',$dom); ?>
							<label>Abertura (AM)</label>
							<input type="text" class="form-control" name="dom1" value="<?php echo $arrayx[0]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (AM)</label>
							<input type="text" class="form-control" name="dom2" value="<?php echo $arrayx[1]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Abertura (PM)</label>
							<input type="text" class="form-control" name="dom3" value="<?php echo $arrayx[2]; ?>" maxlength="8" required>
						</div>
					</div>
					<div class="col-md-2">
						<div class="form-group">
							<label>Fechamento (PM)</label>
							<input type="text" class="form-control" name="dom4" value="<?php echo $arrayx[3]; ?>" maxlength="8" required>
						</div>
					</div>
				</div>
			</div>
		</div><!-- card -->
		
		<!-- Botões de Ação -->
		<div class="text-right mb-4">
			<button type="reset" class="btn btn-secondary">
				<i class="fa fa-times"></i>
				Cancelar
			</button>
			<button type="submit" class="btn btn-primary" name="cart">
				<i class="fa fa-save"></i>
				Salvar Alterações
			</button>
		</div>
		
		</form>
		
	</div><!-- container -->
</div><!-- slim-mainpanel -->

<style>
/* Estilos específicos para horários */
.horario-dia {
	margin-bottom: 20px;
}

.dia-label {
	font-size: 16px;
	font-weight: 700;
	color: #333;
	display: flex;
	align-items: center;
	gap: 8px;
	margin-bottom: 0;
}

.dia-label i {
	color: #EA1D2C;
	font-size: 18px;
}

hr {
	border: none;
	border-top: 1px solid #e8e8e8;
	margin: 25px 0;
}

.form-text {
	font-size: 12px;
	color: #999;
	margin-top: 5px;
}

/* Alinhamento */
.align-items-center {
	align-items: center;
}
</style>

<?php } ?>	
    <script src="../lib/jquery/js/jquery.js"></script>
    <script src="../js/slim.js"></script>
    <script src="../js/moeda.js"></script>
	<script>
	$('.dinheiro').mask('#.##0.00', {reverse: true});
	</script>
  </body>
</html>
<?php
ob_end_flush();
?>