<?php require_once 'header.php'; ?>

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

    #table_laudo tr th,
    #table_laudo tr td {
        border-top: 1px solid #fff !important;
    }
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <div style="color: #000;">
            <table class="table table-condensed recrutamento">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="3">
                        <div class="row">
                            <div class="col-sm-12">
                                <img src="<?= base_url($foto) ?>" align="left"
                                     style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                <p class="text-left">
                                    <img src="<?= base_url($foto_descricao) ?>" align="left"
                                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                </p>
                            </div>
                        </div>
                    </th>
                </tr>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="3">
                        <h3 class="text-center" style="margin-top: 10px;">RELATÓRIO DE PREFERÊNCIA CEREBRAL & PERFIL
                            COMPORTAMENTAL</h3>
                    </th>
                </tr>
                </thead>
                <tbody>
                </tr>
                <tr style='border-top: 5px solid #ddd;'>
                    <td nowrap>
                        <h5><strong>Profissional avaliado:</strong> <?= $teste->candidato ?></h5>
                        <h5><strong>Data atual: </strong><?= date('d/m/Y') ?></h5>
                        <h5><strong>Processo seletivo: </strong>RP <?= $teste->id_requisicao ?>
                            - <?= $teste->data_abertura ?></h5>
                    </td>
                    <td nowrap>
                        <h5><strong>Data início teste: </strong><?= $teste->data_inicio ?></h5>
                        <h5><strong>Data término teste: </strong><?= $teste->data_termino ?></h5>
                        <h5>
                            <strong>I</strong> = <?= $resultado_total['I'] ?>%;
                            <strong>O</strong> = <?= $resultado_total['O'] ?>%;
                            <strong>A</strong> = <?= $resultado_total['A'] ?>%;
                            <strong>C</strong> = <?= $resultado_total['C'] ?>%
                        </h5>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <p><i>Fonte: www.ibccoaching.com.br Copyright © 2007-2010 IBC - Todos os direitos reservados</i>
                        </p>
                    </td>
                </tr>
                </tbody>
            </table>

            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active"><a href="#questionario" aria-controls="questionario" role="tab"
                                                          data-toggle="tab"><strong>Questionário</strong></a></li>
                <li role="presentation"><a href="#laudo_preferencia_cerebral" aria-controls="laudo_preferencia_cerebral"
                                           role="tab" data-toggle="tab"><strong>Laudo de preferência
                            cerebral</strong></a></li>
                <li role="presentation"><a href="#laudo_perfil_comportamental"
                                           aria-controls="laudo_perfil_comportamental" role="tab"
                                           data-toggle="tab"><strong>Laudo
                            de perfil comportamental</strong></a></li>
            </ul>

            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="questionario">
                    <br>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="checkbox">
                                <label>
                                    <input id="cabecalho_questionario" type="checkbox" value="1" checked>
                                    Habilitar impressão do cabeçalho da empresa
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a id="pdf_questionario" class="btn btn-sm btn-info" target="_blank"
                               href="<?= site_url('recrutamento_presencial/pdf_preferencia_questionario/' . $this->uri->rsegment(3) . '?cabecalho=1'); ?>"
                               title="Imprimir questionário"><i class="fa fa-print"></i> Imprimir questionário</a>
                            <button class="btn btn-sm btn-default" onclick="history.back()"><i
                                        class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                            </button>
                        </div>
                    </div>
                    <br>
                    <table id="table" class="table table-striped table-bordered resultado"
                           style="width: 100%; border-spacing: 0; border-radius: 0 !important;">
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
                </div>
                <div role="tabpanel" class="tab-pane" id="laudo_preferencia_cerebral">
                    <br>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="checkbox">
                                <label>
                                    <input id="cabecalho_preferencia_cerebral" type="checkbox" value="1" checked>
                                    Habliltar impressão do cabeçalho da empresa
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a id="pdf_preferencia_cerebral" class="btn btn-sm btn-info" target="_blank"
                               href="<?= site_url('recrutamento_presencial/pdf_preferencia_laudo/' . $this->uri->rsegment(3) . '?cabecalho=1'); ?>"
                               title="Imprimir laudo"><i class="fa fa-print"></i> Imprimir laudo
                                de preferência cerebral</a>
                            <button class="btn btn-sm btn-default" onclick="history.back()"><i
                                        class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                            </button>
                        </div>
                    </div>
                    <br>
                    <table id="table_laudo_preferencia_cerebral" class="table table-condensed" cellspacing="2"
                           width="100%">
                        <thead>
                        <!--<tr>
							<th colspan="5">
								<div class="row">
									<div class="col col-sm-5 text-right">Anterior (O+I)</div>
									<div class="col col-sm-2 text-center"><? /*= $resultado['anterior']; */ ?></div>
									<div class="col col-sm-5 text-left"><? /*= $resultado_percentual['anterior']; */ ?></div>
								</div>
								<div class="row">
									<div class="col col-sm-5 text-right">Direito (I+C)</div>
									<div class="col col-sm-2 text-center"><? /*= $resultado['direito']; */ ?></div>
									<div class="col col-sm-5 text-left"><? /*= $resultado_percentual['direito']; */ ?></div>
								</div>
								<div class="row">
									<div class="col col-sm-5 text-right">Posterior (C+A)</div>
									<div class="col col-sm-2 text-center"><? /*= $resultado['posterior']; */ ?></div>
									<div class="col col-sm-5 text-left"><? /*= $resultado_percentual['posterior']; */ ?></div>
								</div>
								<div class="row">
									<div class="col col-sm-5 text-right">Esquerdo (O+A)</div>
									<div class="col col-sm-2 text-center"><? /*= $resultado['esquerdo']; */ ?></div>
									<div class="col col-sm-5 text-left"><? /*= $resultado_percentual['esquerdo']; */ ?></div>
								</div>
							</th>
						</tr>-->
                        <tr>
                            <th colspan="5" class="text-center"><h2><strong>LAUDO DE PREFERÊNCIA CEREBRAL</strong></h2>
                            </th>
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
                                    DIREITO<br><?= $resultado_percentual['direito']; ?></div>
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
                        </tbody>
                    </table>
                </div>
                <div role="tabpanel" class="tab-pane" id="laudo_perfil_comportamental">
                    <br>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="checkbox">
                                <label>
                                    <input id="cabecalho_perfil_comportamental" type="checkbox" value="1" checked>
                                    Habliltar impressão do cabeçalho da empresa
                                </label>
                            </div>
                        </div>
                        <div class="col-sm-6 text-right">
                            <a id="pdf_perfil_comportamental" class="btn btn-sm btn-info" target="_blank"
                               href="<?= site_url('recrutamento_presencial/pdf_preferencia_laudo/' . $this->uri->rsegment(3) . '?cabecalho=1'); ?>"
                               title="Imprimir laudo"><i class="fa fa-print"></i> Imprimir
                                laudo de perfil comportamental</a>
                            <button class="btn btn-sm btn-default" onclick="history.back()"><i
                                        class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                            </button>
                        </div>
                    </div>
                    <br>

                    <table id="table_laudo_perfil_comportamental" class="table table-condensed" cellspacing="2"
                           width="100%">
                        <thead>
                        <tr>
                            <th class="text-center"><h2><strong>LAUDO DE PERFIL COMPORTAMENTAL</strong></h2>
                            </th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($perfil_comportamental as $field => $value): ?>
                            <tr>
                                <td>
                                    <h3><?= $field; ?></h3>
                                    <ul>
                                        <li><?= $value[0]; ?></li>
                                        <li><?= $value[1]; ?></li>
                                    </ul>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </section>
</section>
<!--main content end-->

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - RELATÓRIO DE PREFERÊNCIA CEREBRAL & PERFIL COMPORTAMENTAL';
    });
</script>

<script>

    $('#cabecalho_questionario').on('change', function () {
        if (this.checked) {
            $('#pdf_questionario').prop('href', '<?= site_url('recrutamento_presencial/pdf_preferencia_questionario/' . $this->uri->rsegment(3) . '?cabecalho=1'); ?>');
        } else {
            $('#pdf_questionario').prop('href', '<?= site_url('recrutamento_presencial/pdf_preferencia_questionario/' . $this->uri->rsegment(3)); ?>');
        }
    });

    $('#cabecalho_preferencia_cerebral').on('change', function () {
        if (this.checked) {
            $('#pdf_preferencia_cerebral').prop('href', '<?= site_url('recrutamento_presencial/pdf_preferencia_laudo/' . $this->uri->rsegment(3) . '?cabecalho=1'); ?>');
        } else {
            $('#pdf_preferencia_cerebral').prop('href', '<?= site_url('recrutamento_presencial/pdf_preferencia_laudo/' . $this->uri->rsegment(3)); ?>');
        }
    });

    $('#cabecalho_perfil_comportamental').on('change', function () {
        if (this.checked) {
            $('#pdf_perfil_comportamental').prop('href', '<?= site_url('recrutamento_presencial/pdf_preferencia_laudo/' . $this->uri->rsegment(3) . '?cabecalho=1'); ?>');
        } else {
            $('#pdf_perfil_comportamental').prop('href', '<?= site_url('recrutamento_presencial/pdf_preferencia_laudo/' . $this->uri->rsegment(3)); ?>');
        }
    });

</script>

<?php
require_once 'end_js.php';
require_once 'end_html.php';
?>
