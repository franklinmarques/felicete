<?php require_once APPPATH . 'views/header.php'; ?>

<style>
	.btn-success {
		background-color: #5cb85c;
		border-color: #4cae4c;
		color: #fff;
	}

	.btn-primary {
		background-color: #337ab7 !important;
		border-color: #2e6da4 !important;
		color: #fff;
	}

	.btn-info {
		color: #fff;
		background-color: #5bc0de;
		border-color: #46b8da;
	}

	.btn-warning {
		color: #fff;
		background-color: #f0ad4e;
		border-color: #eea236;
	}

	.btn-danger {
		color: #fff;
		background-color: #d9534f;
		border-color: #d43f3a;
	}

	.nav-tabs > li.active > a,
	.nav-tabs > li.active > a:hover,
	.nav-tabs > li.active > a:focus {
		color: #d43f3a;
	}

	.nav > li > a {
		position: relative;
		display: block;
		padding: 10px 8px;
	}

	.text-nowrap {
		white-space: nowrap;
	}

	#form_contato label,
	#form_contato input,
	#form_contato select,
	#form_contato textarea {
		font-size: 16px;
	}
</style>
<!--main content start-->
<section id="main-content">
	<section class="wrapper">

		<!-- page start-->
		<div class="row">
			<div class="col-md-12">
				<div id="alert"></div>
				<ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
					<li class="active">Portal ICOM CML</li>
				</ol>
				<br>

				<div class="panel panel-default">
					<!-- Default panel contents -->
					<div class="panel-heading">
						<span id="mes_ano"><?= $meses[date('m')] . ' ' . date('Y') ?></span>
						<div style="float:right; margin-top: -0.5%;">
							<button id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
									onclick="mes_anterior()">
								<i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
							</button>
							<div class="btn-group">
								<button type="button" class="btn btn-primary btn-sm dropdown-toggle"
										data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
									Opções do mês <span class="caret"></span>
								</button>
								<ul class="dropdown-menu dropdown-menu-right">
									<li><a href="javascript:void(0)" onclick="relatorio_feedback_mensal();"><i
													class="glyphicon glyphicon-list text-info"></i>
											Relatório de Feedback</a></li>
								</ul>
							</div>
							<button title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
									onclick="mes_seguinte()">
								<span class="hidden-xs hidden-sm">Mês seguinte</span> <i
										class="glyphicon glyphicon-arrow-right"></i>
							</button>
						</div>
					</div>
					<div class="panel-body">

						<ul class="nav nav-tabs" role="tablist">
							<li role="presentation" style="font-size: 13px; font-weight: bolder" class="active"><a
										href="#contatos" aria-controls="contatos" role="tab"
										data-toggle="tab">Empresas atendidas</a></li>
							<li role="presentation" style="font-size: 13px; font-weight: bolder"><a
										href="#ligacoes" aria-controls="ligacoes" role="tab"
										data-toggle="tab">Ligações SAC</a></li>
						</ul>

						<div class="tab-content" style="border: 1px solid #ddd; border-top-width: 0;">

							<div role="tabpanel" class="tab-pane active" id="contatos">
								<br>
								<div class="row" style="margin: 0 2px;">
									<div class="col col-sm-6">
										<button type="button" class="btn btn-sm btn-info"
												onclick="addContato();"><i class="fa fa-plus"></i>
											Adicionar contato
										</button>
									</div>
									<div class="col col-sm-6 text-right">
										<a class="btn btn-sm btn-info" target="_blank"
										   href="<?= site_url('icom/recursos_apoio_cml/exportar_contatos') ?>"><i
													class="fa fa-download"></i> Exportar para Excel</a>
										<button type="button" class="btn btn-sm btn-danger"
												onclick="truncateContatos();"><i class="fa fa-trash"></i>
											Limpar tudo
										</button>
									</div>
								</div>
								<br>
								<table id="table_contatos" class="table table-striped table-bordered" cellspacing="0"
									   width="100%">
									<thead>
									<tr>
										<th>Data</th>
										<th>Responsável</th>
										<th>E-mail</th>
										<th>Empresa</th>
										<th>Telefone</th>
										<th>Motivo da ligação</th>
										<th>Comercial</th>
										<th>Interesse?</th>
										<th>Ações</th>
									</tr>
									</thead>
									<tbody>
									</tbody>
								</table>
							</div>

							<div role="tabpanel" class="tab-pane" id="ligacoes">
								<br>
								<div class="row" style="margin: 0 2px;">
									<div class="col col-sm-6">
										<button type="button" class="btn btn-sm btn-info"
												onclick="addLigacao();"><i class="fa fa-plus"></i>
											Adicionar ligação
										</button>
									</div>
									<div class="col col-sm-6 text-right">
										<a class="btn btn-sm btn-info" target="_blank"
										   href="<?= site_url('icom/recursos_apoio_cml/exportar_ligacoes_sac') ?>"><i
													class="fa fa-download"></i> Exportar para Excel</a>
										<button type="button" class="btn btn-sm btn-danger"
												onclick="truncateLigacoes();"><i class="fa fa-trash"></i>
											Limpar tudo
										</button>
									</div>
								</div>
								<br>
								<div class="row">
									<div class="col col-sm-12">
										<table id="table_ligacoes" class="table table-striped table-bordered"
											   style="width: 100%; border-spacing: 0;">
											<thead>
											<tr>
												<th>Data</th>
												<th>Empresa</th>
												<th>N&ordm; protocolo</th>
												<th>Telefone</th>
												<th>Atendimento</th>
												<th>Tipo de serviço/Motivo ligação</th>
												<th>Ações</th>
											</tr>
											</thead>
											<tbody>
											</tbody>
										</table>
									</div>
								</div>
							</div>

						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Bootstrap modal -->
		<div class="modal fade" id="modal_contato" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
									aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Formulario de contato</h3>
					</div>
					<div class="modal-body form">
						<div id="alert"></div>
						<form action="#" id="form_contato" class="form-horizontal">
							<input type="hidden" value="" name="id"/>
							<input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
							<div class="form-body">
								<div class="row form-group">
									<label class="control-label col-md-2">Data</label>
									<div class="col-md-2">
										<input name="data" placeholder="dd/mm/aaaa"
											   class="form-control text-center date"
											   type="text">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-1">Responsável</label>
									<div class="col-md-6">
										<input name="nome_responsavel" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Empresa</label>
									<div class="col-md-9">
										<input name="nome_empresa" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Telefone</label>
									<div class="col-md-4">
										<input name="telefone" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-1">E-mail</label>
									<div class="col-md-4">
										<input name="email" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Motivo ligação</label>
									<div class="col-md-9">
										<textarea name="motivo_ligacao" class="form-control" rows="3"></textarea>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Agente comercial</label>
									<div class="col-md-6">
										<input name="agente_comercial" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-2 text-nowrap">Possui interesse</label>
									<div class="col-md-1">
										<div class="radio">
											<label>
												<input type="radio" name="possui_interesse" value="1">
												Sim
											</label>
										</div>
										<div class="radio">
											<label>
												<input type="radio" name="possui_interesse" value="0">
												Não
											</label>
										</div>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnSaveContato" onclick="saveContato();" class="btn btn-success">
							Salvar
						</button>
						<button type="button" id="btnSaveContatoContinuar" onclick="saveContato(true);"
								class="btn btn-success">Salvar e continuar
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->
		<!-- End Bootstrap modal -->

		<!-- Bootstrap modal -->
		<div class="modal fade" id="modal_ligacao" role="dialog">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
									aria-hidden="true">&times;</span></button>
						<h3 class="modal-title">Formulario de ligacoes</h3>
					</div>
					<div class="modal-body form">
						<div id="alert"></div>
						<form action="#" id="form_ligacao" class="form-horizontal">
							<input type="hidden" value="" name="id"/>
							<input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
							<div class="form-body">
								<div class="row form-group">
									<label class="control-label col-md-2">Empresa</label>
									<div class="col-md-9">
										<input name="nome_empresa" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Data</label>
									<div class="col-md-2">
										<input name="data" placeholder="dd/mm/aaaa"
											   class="form-control text-center date"
											   type="text">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-2 text-nowrap">Exibir item</label>
									<div class="col-md-2">
										<label class="radio-inline">
											<input type="radio" name="privado" value="0"> Sim
										</label>
										<label class="radio-inline">
											<input type="radio" name="privado" value="1"> Não
										</label>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Protocolo</label>
									<div class="col-md-4">
										<input name="protocolo" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
									<label class="control-label col-md-1">Telefone</label>
									<div class="col-md-4">
										<input name="telefone" class="form-control" type="text">
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Atendimento</label>
									<div class="col-md-9">
										<?= form_dropdown('atendimento', $atendimentos, '', 'class="form-control"'); ?>
										<span class="help-block"></span>
									</div>
								</div>
								<div class="row form-group">
									<label class="control-label col-md-2">Tipo de serviço</label>
									<div class="col-md-9">
										<textarea name="tipo_servico" class="form-control" rows="3"></textarea>
										<span class="help-block"></span>
									</div>
								</div>
							</div>
						</form>
					</div>
					<div class="modal-footer">
						<button type="button" id="btnSaveLigacao" onclick="saveLigacao();" class="btn btn-success">
							Salvar
						</button>
						<button type="button" id="btnSaveLigacaoContinuar" onclick="saveLigacao(true);"
								class="btn btn-success">Salvar e continuar
						</button>
						<button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
					</div>
				</div><!-- /.modal-content -->
			</div><!-- /.modal-dialog -->
		</div><!-- /.modal -->
		<!-- End Bootstrap modal -->

	</section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
	$(document).ready(function () {
		document.title = 'CORPORATE RH - LMS - Portal ICOM Supervisão';
	});
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

    let table_contatos;
    let table_ligacoes;

    $('.date').mask('00/00/0000');

	$(document).ready(function () {

		table_contatos = $('#table_contatos').DataTable({
			"dom": "fltpi",
			'processing': true,
			'serverSide': true,
			'order': [],
			'iDisplayLength': -1,
			'lengthChange': false,
			'language': {
				'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
			},
			'oLanguage': {
				'sSearch': 'Pesquisar por empresa'
			},
			// 'searching': false,
			'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
			'ajax': {
				'url': '<?= site_url('icom/recursos_apoio_cml/listar_contatos') ?>',
				'type': 'POST'
			},
			'columnDefs': [
				{
					'className': 'text-center',
					'targets': [0, 7]
				},
				{
					'createdCell': function (td, cellData, rowData, row, col) {
						$(td).css('word-break', 'break-word');
					},
					'width': '20%',
					'targets': [1, 2, 3, 4, 5]
				},
				{
					'className': 'text-center text-nowrap',
					'targets': [-1],
					'orderable': false
				}
			]
		});

		table_ligacoes = $('#table_ligacoes').DataTable({
			'processing': true,
			'serverSide': true,
			'order': [],
			'iDisplayLength': -1,
			'lengthChange': false,
			'searching': false,
			'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
			'ajax': {
				'url': '<?= site_url('icom/recursos_apoio_cml/listar_ligacoes') ?>',
				'type': 'POST'
			},
			'columnDefs': [
				{
					'width': '15%',
					'targets': [1, 2]
				},
				{
					'className': 'text-center',
					'targets': [0]
				},
				{
					'className': 'text-nowrap',
					'targets': [2, 3]
				},
				{
					'width': '40%',
					'targets': [5]
				},
				{
					'className': 'text-center text-nowrap',
					'targets': [-1],
					'orderable': false
				}
			]
		});

	});
	// Ajusta a largura das colunas dos tabelas do tipo DataTables em uma aba
	$(document).on('shown.bs.tab', function () {
		$.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
	});


	function addContato() {
		$('#form_contato')[0].reset();
		$('#form_contato [name="id"]').val('');
		$('#form_contato [name="data"]').val(moment().format('DD/MM/YYYY'));
		$('#btnSaveContato').text('Salvar e encerrar');
		$('#btnSaveContatoContinuar').show();
		$('#modal_contato').modal('show');
		$('#modal_contato .modal-title').text('Adicionar contato');
		$('#modal_contato .combo_nivel1').hide();
	}


	function editContato(id) {
		$.ajax({
			'url': '<?= site_url('icom/recursos_apoio_cml/editar_contato') ?>',
			'type': 'POST',
			'data': {'id': id},
			'dataType': 'json',
			'beforeSend': function () {
				$('#modal_contato .combo_nivel1, #btnSaveContatoContinuar').hide();
				$('#btnSaveContato').text('Salvar');
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					$.each(json, function (key, value) {
						if ($('#form_contato [name="' + key + '"]').prop('type') === 'radio') {
							$('#form_contato [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
						} else {
							$('#form_contato [name="' + key + '"]').val(value);
						}
					});

					$('#modal_contato .modal-title').text('Editar contato');
					$('#modal_contato').modal('show');
				}
			}
		});
	}


	function saveContato(continuar = false) {
		$.ajax({
			'url': '<?= site_url('icom/recursos_apoio_cml/salvar_contato') ?>',
			'type': 'POST',
			'data': $('#form_contato').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSaveContato, #btnSaveContatoContinuar').text('Salvando...').attr('disabled', true);
			},
			'success': function (json) {
				if (json.status) {
					if (continuar) {
						alert('Contato cadastrado com sucesso!');
						$('#form_contato [name="id"]').val('');
					} else {
						$('#modal_contato').modal('hide');
					}
					reloadTable();
				} else if (json.erro) {
					alert(json.erro);
				}
			},
			'complete': function () {
				$('#btnSaveContato').text('Salvar').attr('disabled', false);
				$('#btnSaveContatoContinuar').text('Salvar e continuar').attr('disabled', false);
			}
		});
	}


	function deleteContato(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				'url': '<?= site_url('icom/recursos_apoio_cml/excluir_contato') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					if (json.status) {
						reloadTable();
					} else if (json.erro) {
						alert(json.erro);
					}
				}
			});
		}
	}


	function truncateContatos() {
		if (confirm('Deseja remover todos?')) {
			$.ajax({
				'url': '<?= site_url('icom/recursos_apoio_cml/limpar_contatos') ?>',
				'type': 'POST',
				'dataType': 'json',
				'success': function (json) {
					if (json.status) {
						reloadTable();
					} else if (json.erro) {
						alert(json.erro);
					}
				}
			});
		}
	}


	function addLigacao() {
		$('#form_ligacao')[0].reset();
		$('#form_ligacao [name="id"]').val('');
		$('#form_ligacao [name="data"]').val(moment().format('DD/MM/YYYY'));
		$('#btnSaveLigacao').text('Salvar e encerrar');
		$('#btnSaveLigacaoContinuar').show();
		$('#modal_ligacao').modal('show');
		$('#modal_ligacao .modal-title').text('Adicionar ligação');
		$('#modal_ligacao .combo_nivel1').hide();
	}


	function editLigacao(id) {
		$.ajax({
			'url': '<?= site_url('icom/recursos_apoio_cml/editar_ligacao') ?>',
			'type': 'POST',
			'data': {'id': id},
			'dataType': 'json',
			'beforeSend': function () {
				$('#modal_ligacao .combo_nivel1, #btnSaveLigacaoContinuar').hide();
				$('#btnSaveLigacao').text('Salvar');
			},
			'success': function (json) {
				if (json.erro) {
					alert(json.erro);
				} else {
					$.each(json, function (key, value) {
						if ($('#form_ligacao [name="' + key + '"]').prop('type') === 'radio') {
							$('#form_ligacao [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
						} else {
							$('#form_ligacao [name="' + key + '"]').val(value);
						}
					});

					$('#modal_ligacao .modal-title').text('Editar ligação');
					$('#modal_ligacao').modal('show');
				}
			}
		});
	}


	function saveLigacao(continuar = false) {
		$.ajax({
			'url': '<?= site_url('icom/recursos_apoio_cml/salvar_ligacao') ?>',
			'type': 'POST',
			'data': $('#form_ligacao').serialize(),
			'dataType': 'json',
			'beforeSend': function () {
				$('#btnSaveLigacao, #btnSaveLigacaoContinuar').text('Salvando...').attr('disabled', true);
			},
			'success': function (json) {
				if (json.status) {
					if (continuar) {
						alert('Ligação cadastrada com sucesso!');
						$('#form_ligacao [name="id"]').val('');
					} else {
						$('#modal_ligacao').modal('hide');
					}
					reloadTable();
				} else if (json.erro) {
					alert(json.erro);
				}
			},
			'complete': function () {
				$('#btnSaveLigacao').text('Salvar').attr('disabled', false);
				$('#btnSaveLigacaoContinuar').text('Salvar e continuar').attr('disabled', false);
			}
		});
	}


	function deleteLigacao(id) {
		if (confirm('Deseja remover?')) {
			$.ajax({
				'url': '<?= site_url('icom/recursos_apoio_cml/excluir_ligacao') ?>',
				'type': 'POST',
				'dataType': 'json',
				'data': {'id': id},
				'success': function (json) {
					if (json.status) {
						reloadTable();
					} else if (json.erro) {
						alert(json.erro);
					}
				}
			});
		}
	}


	function truncateLigacoes() {
		if (confirm('Deseja remover todas?')) {
			$.ajax({
				'url': '<?= site_url('icom/recursos_apoio_cml/limpar_ligacoes_sac') ?>',
				'type': 'POST',
				'dataType': 'json',
				'success': function (json) {
					if (json.status) {
						reloadTable();
					} else if (json.erro) {
						alert(json.erro);
					}
				}
			});
		}
	}


	function reloadTable() {
		table_contatos.ajax.reload(null, false);
		table_ligacoes.ajax.reload(null, false);
	}

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
