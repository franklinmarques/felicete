<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico"); ?>">
    <title>CORPORATE RH - LMS - Solicitação de Pagamento</title>
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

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
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">

    <htmlpageheader name="myHeader">
        <table class="table table-condensed">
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
                <?php if ($is_pdf == false): ?>
                    <td nowrap>
                        <?php if ($recuperar): ?>
                            <a class="btn btn-sm btn-primary"
                               href="<?= site_url('icom/sessoes_libras/solicitacao_pagamento/q?' . $query_string); ?>"
                               title="Recuperar original"><i class="glyphicon glyphicon-refresh"></i> Recuperar original</a>
                        <?php else: ?>
                            <a class="btn btn-sm btn-primary"
                               href="<?= site_url('icom/sessoes_libras/solicitacao_pagamento/q?' . $query_string); ?>"
                               title="Recuperar salvo"><i class="glyphicon glyphicon-refresh"></i> Recuperar salvo</a>
                        <?php endif; ?>
                        <button onclick="validarPagamento();" class="btn btn-sm btn-info" id="validar"
                                title="Validar"><i class="glyphicon glyphicon-saved"></i> Validar
                        </button>
                        <button onclick="salvarPagamento();" class="btn btn-sm btn-success" id="salvar"
                                title="Salvar"><i class="glyphicon glyphicon-floppy-disk"></i> Salvar
                        </button>
                        <!--<button onclick="excluirPagamento();" class="btn btn-sm btn-danger" id="excluir"
                                title="Apagar"><i class="glyphicon glyphicon-trash"></i> Apagar
                        </button>-->
                        <a id="pdf" class="btn btn-sm btn-info"
                           href="<?= site_url('icom/sessoes_libras/imprimir_solicitacao_pagamento/q?' . str_replace('recuperar=1', '', $query_string)); ?>"
                           title="Exportar PDF"><i class="glyphicon glyphicon-print"></i> Imprimir</a>
                        <button class="btn btn-sm btn-default" onclick="javascript:window.close()"><i
                                    class="glyphicon glyphicon-remove"></i> Fechar
                        </button>
                    </td>
                <?php endif; ?>
            </tr>
            <tr style='border-top: 5px solid #ddd; border-bottom: 5px solid #ddd;'>
                <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                    <h3 class="text-center" style="font-weight: bold;">SOLICITAÇÃO DE PAGAMENTO - INTÉRPRETE DE
                        LIBRAS</h3>
                </th>
            </tr>
            </thead>
        </table>
        <table id="pagamento" class="table table-condensed" width="100%">
            <tr style='border-bottom: 1px solid #ddd;'>
                <td colspan="2">
                    <?php if ($is_pdf == false): ?>
                        <form class="form-inline">
                            <div class="form-group">
                                <label for="nome_solicitante">Solicitante:</label>
                                <input style="width: 300px;" type="text" class="form-control input-sm"
                                       id="nome_solicitante" value="<?= $profissional->nome_solicitante ?>">
                            </div>
                        </form>
                    <?php else: ?>
                        <span style="font-weight: bold;">Solicitante: </span><?= $profissional->nome_solicitante ?>
                    <?php endif; ?>
                </td>
                <td></td>
            </tr>
            <tr style='border-bottom: 1px solid #ddd;'>
                <td width="33%">
                    <?php if ($is_pdf == false): ?>
                        <form class="form-inline">
                            <div class="form-group">
                                <label for="data_emissao">Data emissão nota:</label>
                                <input type="text" class="form-control text-center date input-sm" id="data_emissao"
                                       value="<?= $profissional->data_emissao ?>">
                            </div>
                        </form>
                    <?php else: ?>
                        <span style="font-weight: bold;">Data emissão nota: </span><?= $profissional->data_emissao ?>
                    <?php endif; ?>
                </td>
                <td width="33%">
                    <span style="font-weight: bold;">CC: </span><?= $profissional->centro_custo ?>
                </td>
                <td width="33%">
                    <span style="font-weight: bold;">Departamento: </span><?= $profissional->nome_depto_prestador_servico ?>
                </td>
            </tr>
            <tr style='border-bottom: 1px solid #ddd;'>
                <td>
                    <span style="font-weight: bold;">Nome do intérprete: </span><?= $profissional->nome_profissional_alocado ?>
                </td>
                <td>
                    <span style="font-weight: bold;">CNPJ: </span><?= $profissional->cnpj ?>
                </td>
                <td>
                    <?php if ($is_pdf == false): ?>
                        <form class="form-inline">
                            <div class="form-group">
                                <label for="nota_fiscal">N&ordm; Nota Fiscal:</label>
                                <input type="text" class="form-control input-sm" id="nota_fiscal"
                                       value="<?= $profissional->nota_fiscal ?>">
                            </div>
                        </form>
                    <?php else: ?>
                        <span style="font-weight: bold;">N&ordm; Nota Fiscal: </span><?= $profissional->nota_fiscal ?>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td>
                    <span style="font-weight: bold;">Banco: </span><?= $profissional->nome_banco ?>
                </td>
                <td>
                    <span style="font-weight: bold;">Agência: </span><?= $profissional->agencia_bancaria ?>
                </td>
                <td>
                    <span style="font-weight: bold;">N&ordm; Conta: </span><?= $profissional->conta_bancaria ?>
                </td>
            </tr>
            <tr style='border-bottom: 5px solid #ddd;'>
                <td>
                    <?php if ($is_pdf == false): ?>
                        <form class="form-inline">
                            <div class="form-group">
                                <label for="data_validacao">Data validação:</label>
                                <input type="text" class="form-control text-center date input-sm" id="data_validacao"
                                       value="<?= $profissional->data_validacao ?>">
                            </div>
                        </form>
                    <?php else: ?>
                        <span style="font-weight: bold;">Data validação: </span><?= $profissional->data_validacao ?>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($is_pdf == false): ?>
                        <form class="form-inline">
                            <div class="form-group">
                                <label for="assinatura_validador">Responsável validação:</label>
                                <input style="width: 300px;" type="text" class="form-control input-sm"
                                       id="assinatura_validador" value="<?= $profissional->assinatura_validador ?>">
                            </div>
                        </form>
                    <?php else: ?>
                        <span style="font-weight: bold;">Responsável validação: </span><?= $profissional->assinatura_validador ?>
                    <?php endif; ?>
                </td>
                <td>
                    <span style="font-weight: bold;">Mês referência: </span><?= $meses[$profissional->mes_referencia] ?>
                </td>
            </tr>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>


    <br>

    <div>
        <table id="table" class="table table-bordered table-condensed">
            <thead>
            <tr class="success">
                <th colspan="5" class="text-center"><h3><strong>DESCRIÇÃO DOS SERVIÇOS PRESTADOS</strong></h3></th>
            </tr>
            <tr class="active">
                <th>N&ordm;</th>
                <th nowrap>Data evento</th>
                <th width="40%">Cliente</th>
                <th nowrap>Qtde. horas</th>
                <th nowrap>Valor total (R$)</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($clientes): ?>
                <?php foreach ($clientes as $k => $cliente): ?>
                    <tr>
                        <td class="text-right"><?= $k + 1; ?></td>
                        <td class="text-center"><?= $cliente->data_evento; ?></td>
                        <td><?= $cliente->nome_cliente; ?></td>
                        <td class="text-center"><?= $cliente->qtde_horas; ?></td>
                        <td class="text-center"><?= $cliente->valor_total; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Nenhum registro encontrado</td>
                </tr>
            <?php endif; ?>
            </tbody>
            <tfoot>
            <tr class="active">
                <th colspan="3" class=" text-center">VALOR TOTAL A SER PAGO (R$)</th>
                <th class="text-center"><?= number_format($profissional->total_horas, 2, ',', '.'); ?></th>
                <th class="text-center"><?= number_format($profissional->valor_total, 2, ',', '.'); ?></th>
            </tr>
            </tfoot>
        </table>

        <br>
        <br>
        <br>
        <table class="table table-condensed">
            <tbody>
            <tr>
                <td style="border: 0; text-align: center; width: 50%;"><br><br>&nbsp;</td>
                <td style="border: 0; text-align: center;">
                    <!--<td style="border: 0; text-align: center; width: 50%;">Solicitado por: <span
							id="solicitado_por"><?php // $profissional->assinatura_validador ?></span><br><br>&nbsp;
				</td>
				<td style="border: 0; text-align: center;">_____________________________________________________________<br><?php //$profissional->nome_solicitante ?> -->
                    <h4>São Paulo, <?= $data_atual; ?></h4>
                    <img src="<?= base_url('arquivos/icom/Assinatura-Coordenador.jpg'); ?>">
                </td>
            </tr>
            <!--<tr>
				<td style="border: 0; text-align: center; width: 50%;">Autorizado por:<br><br>&nbsp;</td>
				<td style="border: 0; text-align: center;">
					<?php if ($is_pdf == false): ?>
						<input type="text" class="form-control" id="assinatura" value="<?php // $profissional->assinatura ?>"
							   placeholder="Assinatura">
					<?php else: ?>
						<p><?php // $profissional->assinatura ?></p>
					<?php endif; ?>
				</td>
			</tr>-->
            </tbody>
        </table>

    </div>


</div>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    const query_string = "<?= $query_string ?>";
    const id_profissional_alocado = "<?= $profissional->id; ?>";
    const cnpj = "<?= $profissional->cnpj; ?>";
    const centro_custo = "<?= $profissional->centro_custo; ?>";
    const id_depto_prestador = "<?= $profissional->id_depto_prestador; ?>";
    const id_pagamento = "<?= $profissional->id_pagamento; ?>";
    const mes_referencia = "<?= $profissional->mes_referencia; ?>";
    const ano_referencia = "<?= $profissional->ano_referencia; ?>";
    const total_sessoes = "<?= count($clientes); ?>";
    const total_horas = "<?= $profissional->total_horas; ?>";
    const valor_total = "<?= $profissional->valor_total; ?>";

    $('.date').mask('00/00/0000');


    function validarPagamento() {
        $('#nome_solicitante, #assinatura_validador').val('<?= $this->session->userdata('nome') ?>');
        $('#data_validacao').val('<?= date('d/m/Y') ?>');
        $('#solicitado_por').html('<?= $this->session->userdata('nome') ?>');
    }


    function salvarPagamento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/salvar_solicitacao_pagamento') ?>',
            'type': 'POST',
            'data': {
                'id': id_pagamento,
                'id_profissional_alocado': id_profissional_alocado,
                'id_depto_prestador': id_depto_prestador,
                'cnpj': cnpj,
                'centro_custo': centro_custo,
                'nome_solicitante': $('#nome_solicitante').val(),
                'mes_referencia': mes_referencia,
                'ano_referencia': ano_referencia,
                'total_sessoes': total_sessoes,
                'total_horas': total_horas,
                'valor_total': valor_total,
                'data_validacao': $('#data_validacao').val(),
                'assinatura_validador': $('#assinatura_validador').val(),
                'nota_fiscal': $('#nota_fiscal').val(),
                'assinatura': $('#assinatura').val()
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#salvar').prop('disabled', true).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvando...');
            },
            'success': function (json) {
                if (json.status === true) {
                    alert('Solicitação de pagamento salva com sucesso!');
                    window.location = window.location.href.replace(/&recuperar=\w*/, '');
                } else {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Não foi possível salvar a solicitação de pagamento.');
            },
            'complete': function () {
                $('#salvar').prop('disabled', false).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvar');
            }
        });
    }


    function excluirPagamento() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/sessoes_libras/excluir_pagamento') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.status) {
                        alert('Solicitação de pagamento excluída com sucesso!');
                        window.location = window.location.href.replace(/&recuperar=\w*/, '');
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                }
            });
        }
    }

</script>

</body>
</html>