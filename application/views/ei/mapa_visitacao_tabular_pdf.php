<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CORPORATE RH - LMS - Mapa de Atividades Tabular de Educação Inclusiva</title>
	<link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
	<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>"
		  rel="stylesheet">

	<!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
	<!--WARNING: Respond.js doesn't work if you view the page via file://-->
	<!--[if lt IE 9]>
	<script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
	<![endif]-->

	<script src="<?= base_url("assets/js/jquery.js"); ?>"></script>
	<style>
		@page {
			margin: 40px 20px;
		}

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

		.text-nowrap {
			white-space: nowrap;
		}

		tr.group, tr.group:hover {
			background-color: #ddd !important;
		}

		#mapa_visitacao tbody tr td.success {
			background-color: #5cb85c;
			color: #fff;
		}

		#mapa_visitacao tbody tr td.warning {
			background-color: #f0ad4e;
			color: #fff;
		}

		#mapa_visitacao tbody tr td.danger {
			background-color: #c9302c;
			color: #fff;
		}
	</style>
</head>
<body style="color: #000;">
<div class="container-fluid">

	<htmlpageheader name="myHeader">
		<table id="table" class="table table-condensed" style="border-bottom: 2px solid #ddd;">
			<thead>
			<tr>
				<td style="width: auto;">
					<img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
						 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
				</td>
				<td style="width: 100%; vertical-align: top;">
					<p>
						<img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
							 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
					</p>
				</td>
			</tr>
			<tr style='border-top: 5px solid #ddd;'>
				<th colspan="2" style="padding-bottom: 8px; text-align: center;">
					<h3 class="text-center" style="font-weight: bold;">RELATÓRIO DE MAPA DE ATIVIDADES TABULAR</h3>
				</th>
			</tr>
			</thead>
			<tbody>
			<tr>
				<td colspan="2">
					<span style="font-weight: bold;">Departamento:</span> <?= $departamento; ?>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<span style="font-weight: bold;">Cliente:</span> <?= $diretoria; ?>
				</td>
			</tr>
			<tr>
				<td colspan="2">
					<span style="font-weight: bold;">Supervisor(a):</span> <?= $supervisor; ?>
				</td>
			</tr>
			</tbody>
		</table>
	</htmlpageheader>
	<sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

	<?php if (empty($rows)): ?>
		<table style="width: 100%; border-bottom: 2px solid #000;">
			<tr>
				<th><h5>Nenhuma atividade cadastrada</h5></th>
			</tr>
		</table>
	<?php endif; ?>
	<?php foreach ($rows as $municipio => $escolas): ?>
		<table style="width: 100%; border-bottom: 2px solid #000;">
			<tr>
				<th><h5>MUNICÍPIO: <?= $municipio; ?></h5></th>
			</tr>
		</table>
		<?php foreach ($escolas as $escola => $atividades): ?>
			<fieldset style="padding-left: 10px;">
				<legend><h5>UNIDADE DE ENSINO: <?= $escola; ?></h5></legend>
				<?php foreach ($atividades as $atividade): ?>
					<p style="font-size:11px;">
						<span style="font-weight: bold;">Data atividade:</span> <?= $atividade->data_visita ?><br>
						<span style="font-weight: bold;">Data atividade anterior:</span> <?= $atividade->data_visita_anterior ?>
						<br>
						<span style="font-weight: bold;">Tipo atividade:</span> <?= $tiposAtividades[$atividade->tipo_atividade] ?? null ?>
						<br>
						<span style="font-weight: bold;">Supervisor realizador:</span> <?= $atividade->supervisor_visitante ?>
						<br>
						<span style="font-weight: bold;">Cliente:</span> <?= $atividade->nome_cliente ?><br>
						<span style="font-weight: bold;">Município:</span> <?= $atividade->atividade_municipio ?><br>
						<span style="font-weight: bold;">Unidade:</span> <?= $atividade->nome_unidade_visitada ?><br>
						<span style="font-weight: bold;">Prestadores de serviços tratados:</span> <?= $atividade->prestadores_servicos_tratados ?>
						<br>
						<span style="font-weight: bold;">Coordenador responsável:</span> <?= $atividade->nome_coordenador_responsavel ?>
						<br>
						<span style="font-weight: bold;">Motivos da atividade - Itens tratados:</span> <?= $motivosAtividades[$atividade->motivo_visita] ?? null ?>
						<br>
						<span style="font-weight: bold;">Gastos com materiais pelo funcionário:</span>
						R$ <?= $atividade->gastos_materiais ?><br>
						<span style="font-weight: bold;">Sumário da atividade (horário de início e término / atividades desenvolvidas):</span> <?= $atividade->sumario_visita ?>
						<br>
						<span style="font-weight: bold;">Observações gerais da atividade:</span> <?= $atividade->observacoes ?>
					</p>
					<br>
				<?php endforeach; ?>
			</fieldset>
		<?php endforeach; ?>
	<?php endforeach; ?>

</div>

</body>
</html>