<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>CORPORATE RH - LMS - Relatório de Preferencia Cerebral & Perfil Comportamental</title>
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

		.text-nowrap {
			white-space: nowrap;
		}

		tr.group, tr.group:hover {
			background-color: #ddd !important;
		}
	</style>
</head>
<body style="color: #000;">
<div class="container-fluid">
	<?php if ($this->input->get('cabecalho')): ?>
		<table>
			<tr>
				<td>
					<img src="<?= base_url($foto) ?>" align="left"
						 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
				</td>
				<td style="vertical-align: top;">
					<p>
						<img src="<?= base_url($foto_descricao) ?>" align="left"
							 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
					</p>
				</td>
			</tr>
		</table>
	<?php endif; ?>
	<table class="table table-condensed recrutamento">
		<thead>
		<tr style='border-top: 5px solid #ddd;'>
			<th colspan="2" style="padding-bottom: 12px;">
				<h4 class="text-center" style="font-weight: bold;">RELATÓRIO DE PREFERÊNCIA CEREBRAL & PERFIL
					COMPORTAMENTA</h4>
			</th>
		</tr>
		</thead>
		<tbody>
		<tr style='border-top: 5px solid #ddd; border-bottom: 5px solid #ddd;'>
			<td nowrap>
				<h6><strong>Profissional avaliado:</strong> <?= $teste->candidato ?></h6>
				<h6><strong>Data atual: </strong><?= date('d/m/Y') ?></h6>
				<h6><strong>Processo seletivo: </strong>RP <?= $teste->id_requisicao ?>
					- <?= $teste->data_abertura ?></h6>
			</td>
			<td nowrap>
				<h6><strong>Data início teste: </strong><?= $teste->data_inicio ?></h6>
				<h6><strong>Data término teste: </strong><?= $teste->data_termino ?></h6>
				<h6>
					<strong>I</strong> = <?= $resultado_total['I'] ?>%;
					<strong>O</strong> = <?= $resultado_total['O'] ?>%;
					<strong>A</strong> = <?= $resultado_total['A'] ?>%;
					<strong>C</strong> = <?= $resultado_total['C'] ?>%
				</h6>
			</td>
		</tr>
		</tbody>
	</table>

	<?php if ($aba_impressa == 'questionario'): ?>
		<table id="table" class="table table-striped table-bordered resultado" style="width: 100%; border-spacing: 0;"
			   style="border-radius: 0 !important;">
			<thead>
			<tr class="active">
				<th width="45%">Questão</th>
				<th width="45%">Resposta</th>
				<th class="text-center" width="10%">Índice</th>
			</tr>
			</thead>
			<tbody>
			<form id="form" method="post" autocomplete="off">
				<input type="hidden" name="id_teste" value="<?= $teste->id_teste; ?>">
				<?php foreach ($perguntas as $pergunta): ?>
					<tr>
						<td><strong><?= $pergunta->pergunta; ?></strong></td>
						<td style="word-break: break-all;"><?= $pergunta->alternativa; ?></td>
						<td class="text-center"><?= $pergunta->resposta; ?></td>
					</tr>
				<?php endforeach; ?>
			</form>
			</tbody>
		</table>
	<?php elseif ($aba_impressa == 'laudo'): ?>
		<table id="table_laudo" class="table table-condensed" cellspacing="2"
			   width="100%">
			<thead>
			<tr>
				<th colspan="5" class="text-center"><h3><strong>LAUDO DE PREFERÊNCIA CEREBRAL</strong></h3></th>
			</tr>
			</thead>
			<tbody>
			<tr>
				<td colspan="2"></td>
				<th class="text-center">
					<br>
					<div <?= $resultado_percentual_majoritario['anterior'] ? 'style="border: 2px solid #000;"' : ''; ?>>
						PENSANTE<br><?= $resultado_percentual['anterior']; ?>
					</div>
				</th>
				<td colspan="2"></td>
			</tr>
			<tr>
				<td style="vertical-align: middle;">
					Detalhista<br>
					Mecânico<br>
					Substância<br>
					Preto/branco<br>
					Cético<br>
					Linguagem<br>
					Lógico<br>
					Fechado<br>
					Cauteloso<br>
					Repetitivo<br>
					Verbal<br>
					Memória<br>
					Analítico
				</td>
				<th style="vertical-align: middle;" class="text-center">
					<div <?= $resultado_percentual_majoritario['esquerdo'] ? 'style="border: 2px solid #000;"' : ''; ?>>
						ESQUERDO<br><?= $resultado_percentual['esquerdo']; ?>
					</div>
				</th>
				<td class="text-center">
					<img src="<?= base_url('assets/img/laudo_recrutamento.png'); ?>" width="100%"
						 style="min-width; 50%;">
				</td>
				<th style="vertical-align: middle;" class="text-center">
					<div <?= $resultado_percentual_majoritario['direito'] ? 'style="border: 2px solid #000;"' : ''; ?>>
						DIREITO<br><?= $resultado_percentual['direito']; ?>
					</div>
				</th>
				<td style="vertical-align: middle;">
					Amplo<br>
					Criativo<br>
					Essência<br>
					Colorido<br>
					Receptivo<br>
					Meditativo<br>
					Artístico<br>
					Aberto<br>
					Aventureiro<br>
					Novos caminhos<br>
					Intuitivo<br>
					Espacial<br>
					Sintético
				</td>
			</tr>
			<tr>
				<td colspan="2"></td>
				<th class="text-center">
					<div <?= $resultado_percentual_majoritario['posterior'] ? 'style="border: 2px solid #000;"' : ''; ?>>
						ATUANTE<br><?= $resultado_percentual['posterior']; ?>
					</div>
				</th>
				<td colspan="2"></td>
			</tr>
			<tr>
				<th colspan="5" class="text-center"><h3><strong>LAUDO DE PERFIL COMPORTAMENTAL</strong></h3></th>
			</tr>
			<?php foreach ($perfil_comportamental as $field => $value): ?>
				<tr>
					<td colspan="5">
						<hr>
						<fieldset>
							<legend><?= $field; ?></legend>
							<ul>
								<li><?= $value[0]; ?></li>
								<li><?= $value[1]; ?></li>
							</ul>
						</fieldset>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>

</div>
<small><i>Fonte: www.ibccoaching.com.br Copyright © 2007-2010 IBC - Todos os direitos reservados</i></small>
</body>
</html>
