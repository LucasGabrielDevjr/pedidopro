<?php
require_once "topo.php";
?>
<div class="slim-mainpanel">
    <div class="container">
	  
		<!-- Alertas -->
		<?php if(isset($_GET["erro"])){?>
		<div class="alert alert-danger">
			<i class="fa fa-exclamation-triangle"></i>
			<div>Erro ao processar a operação.</div>
		</div>
		<?php }?>
		
		<?php if(isset($_GET["ok"])){?>
		<div class="alert alert-success">
			<i class="fa fa-check-circle"></i>
			<div>Operação realizada com sucesso!</div>
		</div>
		<?php }?>
	  
		<!-- Card: Cadastrar Bairro -->
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fa fa-map-marker"></i> Cadastrar Bairros e Regiões
				</h3>
			</div>
			
			<form action="" method="post">
				<input type="hidden" name="cadbairro" value="ok">
				
				<div class="row">
					<div class="col-lg-6">
						<div class="form-group">
							<label>
								<i class="fa fa-map-pin"></i> Bairro ou Região
								<span style="color: #EA1D2C;">*</span>
							</label>
							<input 
								type="text" 
								class="form-control" 
								name="cad_nome" 
								placeholder="Digite o nome do bairro ou região"
								maxlength="120" 
								required
							>
						</div>
					</div>
					
					<div class="col-lg-4">
						<div class="form-group">
							<label>
								<i class="fa fa-money"></i> Taxa de Entrega
								<span style="color: #EA1D2C;">*</span>
							</label>
							<input 
								type="text" 
								class="dinheiro form-control" 
								id="dinheiro" 
								name="cad_taxa" 
								placeholder="0,00"
								value="0.00"
							>
							<small class="form-text text-muted">
								<i class="fa fa-info-circle"></i> 
								Se não houver taxa, deixe em 0,00
							</small>
						</div>
					</div>
					
					<div class="col-lg-2">
						<div class="form-group">
							<label style="opacity: 0;">Ação</label>
							<button type="submit" class="btn btn-primary btn-block">
								<i class="fa fa-plus"></i>
								Cadastrar
							</button>
						</div>
					</div>
				</div>
			</form>
		</div><!-- card -->
	  
		<!-- Card: Lista de Bairros -->
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">
					<i class="fa fa-list"></i> Bairros e Taxas Cadastradas
				</h3>
			</div>
			
			<div class="table-responsive">
				<table id="datatable1" class="table display responsive nowrap" width="100%">
					<thead>
						<tr>
							<th width="80">#</th>
							<th>Bairro / Região</th>
							<th width="150">Taxa de Entrega</th>
							<th width="100" class="text-center">Ações</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						while ($dadosbairro = $bairrosetaxas->fetch_object()) { 
						?>
						<tr>
							<td>
								<span class="badge badge-secondary">
									<?php print $dadosbairro->id;?>
								</span>
							</td>
							<td>
								<strong><?php print $dadosbairro->bairro;?></strong>
							</td>
							<td>
								<?php if($dadosbairro->taxa > 0) { ?>
									<span class="badge badge-success">
										<i class="fa fa-dollar"></i>
										R$ <?php print number_format($dadosbairro->taxa, 2, ',', '.'); ?>
									</span>
								<?php } else { ?>
									<span class="badge badge-info">
										<i class="fa fa-gift"></i>
										Grátis
									</span>
								<?php } ?>
							</td>
							<td class="text-center">
								<form action="" method="post" style="display: inline-block;" onsubmit="return confirm('Deseja realmente excluir este bairro?');">
									<input type="hidden" name="delbairro" value="<?php print $dadosbairro->id;?>"/>
									<button type="submit" class="btn btn-danger btn-sm" title="Excluir">
										<i class="fa fa-trash"></i>
									</button>
								</form>
							</td>
						</tr>
						<?php }?>  
					</tbody>
				</table>
			</div>
		</div><!-- card -->

    </div><!-- container -->
</div><!-- slim-mainpanel -->

<style>
/* Estilos específicos para esta página */
.table thead th {
	font-size: 12px;
	padding: 12px 15px;
}

.table tbody td {
	vertical-align: middle;
}

/* Badge customizado */
.badge {
	display: inline-flex;
	align-items: center;
	gap: 5px;
}

/* Confirmação de exclusão */
.btn-danger.btn-sm {
	padding: 6px 12px;
}

.btn-danger.btn-sm:hover {
	background: linear-gradient(135deg, #C41E3A, #A01828) !important;
}
</style>

<script src="../lib/jquery/js/jquery.js"></script>
<script src="../lib/datatables/js/jquery.dataTables.js"></script>
<script src="../lib/datatables-responsive/js/dataTables.responsive.js"></script>
<script src="../lib/select2/js/select2.min.js"></script>

<script>
$(function(){
	'use strict';

	$('#datatable1').DataTable({
		responsive: true,
		language: {
			searchPlaceholder: 'Buscar bairro...',
			sSearch: '',
			lengthMenu: '_MENU_ itens por página',
			info: 'Mostrando _START_ a _END_ de _TOTAL_ bairros',
			infoEmpty: 'Nenhum bairro cadastrado',
			infoFiltered: '(filtrado de _MAX_ bairros)',
			zeroRecords: 'Nenhum bairro encontrado',
			paginate: {
				first: 'Primeiro',
				last: 'Último',
				next: 'Próximo',
				previous: 'Anterior'
			}
		},
		order: [[0, 'asc']]
	});

	// Select2 para o filtro de quantidade
	$('.dataTables_length select').select2({ 
		minimumResultsForSearch: Infinity 
	});
});
</script>

<script src="../js/slim.js"></script>
<script src="../js/moeda.js"></script>
<script>
$('.dinheiro').mask('#.##0,00', {reverse: true});
</script>

</body>
</html>