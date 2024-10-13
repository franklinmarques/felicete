<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico"); ?>">
    <title>CORPORATE RH - LMS - Solicitação de Faturamento</title>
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
        <table id="table" class="table table-condensed">
            <thead>
            <tr>
                <td style="width: auto;">
<!--                    <img src="--><?php //= base_url('imagens/usuarios/' . $faturamento->foto) ?><!--" align="left" style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">-->
                </td>
                <td style="width: 100%; vertical-align: top;">
                    <p>
<!--                        <img src="--><?php //= base_url('imagens/usuarios/' . $faturamento->foto_descricao) ?><!--" align="left" style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">-->
                        <img src="<?= base_url('imagens/usuarios/' . $this->session->userdata('logomarca')) ?>" align="left" style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </td>
                <?php if ($is_pdf == false): ?>
                    <td nowrap class="text-right">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm btn-info dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                Enviar <span class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <li><a href="#" onclick="enviarPagamentoPorEmail();">Por e-mail</a></li>
                                <li><a href="#" onclick="enviarPagamentoViaWhatsApp();">Via WhatsApp</a></li>
                            </ul>
                        </div>
                        <button onclick="salvarPagamento();" class="btn btn-sm btn-success" id="salvar"
                                title="Salvar"><i class="glyphicon glyphicon-floppy-disk"></i> Salvar
                        </button>
                        <button id="pdf" class="btn btn-sm btn-info" onclick="imprimirPagamento();"
                                title="Exportar PDF"><i class="glyphicon glyphicon-print"></i> Imprimir
                        </button>
                        <button class="btn btn-sm btn-default" onclick="javascript:window.close()"><i
                                    class="glyphicon glyphicon-remove"></i> Fechar
                        </button>
                        <br>
                        <br>
                        <label class="checkbox-inline">
                            <input type="checkbox" id="bloquear_alteracoes" value="1" autocomplete="off"
                                   onclick="alternarBloqueioFaturamento(this);" <?= $faturamento->bloqueado ? 'checked' : ''; ?>>
                            Bloquear alterações
                        </label>
                    </td>
                <?php endif; ?>
            </tr>
            <tr style='border-top: 5px solid #ddd; border-bottom: 5px solid #ddd;'>
                <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                    <h3 class="text-center" style="font-weight: bold;">RELATÓRIO DE PAGAMENTO</h3>
                </th>
            </tr>
            </thead>
        </table>
        <table id="faturamento" class="table table-condensed" style="width: 100%">
            <tr style='border-bottom: 1px solid #ddd;'>
                <td colspan="2">
                    <h4>Cliente: <?= $faturamento->nome_cliente ?></h4>
                </td>
                <td colspan="3">
					<span
                            style="font-weight: bold;">Período:</span> <?= $faturamento->nome_mes_referencia . '/' . $faturamento->ano_referencia; ?>
                </td>
            </tr>
            <?php if (!empty($faturamento->contato_secundario) or !empty($faturamento->email_secundario)) : ?>
                <tr>
                    <td colspan="2">
						<span
                                style="font-weight: bold;">E-mail de contato 2:</span> <?= $faturamento->email_secundario ?>
                    </td>
                    <td colspan="3">
						<span
                                style="font-weight: bold;">Pessoa de contato 2:</span> <?= $faturamento->contato_secundario ?>
                    </td>
                </tr>
            <?php endif; ?>
            <?php if ($is_pdf): ?>
                <?php if ($observacoes_impresso): ?>
                    <tr>
                        <td colspan="5">
                            <h5><strong>Observações de faturamento:</strong> <?= $observacoes ?></h5>
                        </td>
                    </tr>
                <?php endif; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5">
                        <div class="row">
                            <div class="col col-sm-12">
                                <div class="form-group">
                                    <label for="observacoes">Observações:</label>
                                    <textarea id="observacoes" name="observacoes" class="form-control"
                                              rows="1"><?= $observacoes ?></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col col-sm-8">
                                <label class="checkbox-inline">
                                    <input type="checkbox" id="observacoes_impressso" value="1" autocomplete="off"
                                           checked> incluir observações no relatório impresso
                                </label>
                            </div>
                        </div>
                        <br>
                    </td>
                </tr>
            <?php endif; ?>
            <br>
            <tr>
                <th colspan="5" class="text-center">
                    <h4><strong>Favor efetuar pagamento via PIX ou via depósito</strong></h4>
                    <h5>
                        <strong>Operação:</strong> <span><?= $faturamento->operacao_conta_bancaria ?></span>&emsp;&emsp;
                        <strong>Banco:</strong> <span><?= $faturamento->nome_banco ?></span>&emsp;&emsp;
                        <strong>Agência:</strong> <span><?= $faturamento->agencia_bancaria ?></span>&emsp;&emsp;
                        <strong>Conta:</strong> <span><?= $faturamento->conta_bancaria ?></span>
                        <strong>Chave PIX:</strong> <span><?= $faturamento->chave_pix ?></span>
                    </h5>
                    <br>
                    <h4><strong>Enviar comprovante de pagamento para:</strong></h4>
                    <h5><?= implode(' ou ', array_filter([$empresa->telefone ? '<strong>WhatsApp:</strong> ' . $empresa->telefone : '', '<strong>E-mail:</strong> ' . $empresa->email])) ?></h5>
                </th>
            </tr>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <!--    <hr>-->

    <div>
        <table id="table_faturamento" class="table table-bordered table-condensed">
            <thead>
            <tr class="success">
                <th colspan="8" class="text-center"><h3><strong>DESCRIÇÃO DOS SERVIÇOS PRESTADOS</strong></h3></th>
            </tr>
            <tr class="active">
                <th>N&ordm;</th>
                <th>Data</th>
                <?php if ($is_pdf): ?>
                    <th>Início/término</th>
                    <th>Qtde. horas</th>
                    <th>Descrição do serviço</th>
                    <th>Observações</th>
                    <th>Valor hora/minuto (R$)</th>
                    <th>Valor total (R$)</th>
                <?php else: ?>
                    <th nowrap>Início/término</th>
                    <th nowrap>Qtde. horas</th>
                    <th style="width: 30%;">Descrição do serviço</th>
                    <th style="width: 30%;">Observações</th>
                    <th nowrap>Valor hora/minuto (R$)</th>
                    <th nowrap>Valor total (R$)</th>
                <?php endif; ?>
            </tr>
            </thead>
            <tbody>
            <?php if (count($eventos) == 0): ?>
                <tr>
                    <td colspan="8" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($eventos as $k => $evento): ?>
                    <tr>
                        <td class="text-right"><?= $k + 1; ?></td>
                        <td class="text-center"><?= $evento->data_evento; ?></td>
                        <td class="text-center"><?= $evento->horario_inicio_termino; ?></td>
                        <td class="text-center"><?= number_format($evento->qtde_sessoes, 4, ',', ''); ?></td>
                        <td><?= $evento->nome_produto; ?></td>
<!--                        <td>--><?php //= $evento->nome_solicitante; ?><!--</td>-->
                        <td><?= $evento->observacoes; ?></td>
                        <td class="text-center"><?= number_format($evento->valor_hora, 2, ',', ''); ?></td>
                        <td class="text-center"><?= number_format($evento->valor_total, 2, ',', ''); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
            <tfoot>
            <tr class="active">
                <th colspan="3" class=" text-right text-nowrap">Total horas</th>
                <th class="text-center"><?= number_format($faturamento->total_horas, 4, ',', '.'); ?></th>
                <th colspan="3" class=" text-right text-nowrap">Valor Total Mensal (R$)</th>
                <th class="text-center"><?= number_format($faturamento->valor_franquia, 2, ',', '.'); ?></th>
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
                    <h4>São Paulo, <?= $data_atual; ?></h4>
                </td>
            </tr>
            </tbody>
        </table>

    </div>


</div>

<script src="<?= base_url('assets/bs3/js/bootstrap.min.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    const query_string = "<?= $query_string ?>";
    const id = "<?= $faturamento->id; ?>";
    const id_cliente = "<?= $faturamento->id_cliente; ?>";
    const id_profissional = "<?= $faturamento->id_profissional; ?>";
    const ids_profissional = <?= json_encode(array_unique(array_column($eventos, 'id_profissional_alocado'))) ?>;
    const cpf = "<?= $faturamento->cpf; ?>";
    const endereco = "<?= $faturamento->endereco; ?>";
    const email = "<?= $faturamento->email; ?>";
    const contato = "<?= $faturamento->contato; ?>";
    const email_secundario = "<?= $faturamento->email_secundario; ?>";
    const contato_secundario = "<?= $faturamento->contato_secundario; ?>";
    const mes_referencia = "<?= $faturamento->mes_referencia; ?>";
    const ano_referencia = "<?= $faturamento->ano_referencia; ?>";
    const total_sessoes = "<?= $faturamento->total_sessoes; ?>";
    const valor_franquia = "<?= $faturamento->valor_franquia; ?>";
    let valor_total = "<?= $faturamento->valor_total; ?>";

    $('.date').mask('00/00/0000');
    $('.hora').mask('##0,00', {'reverse': true});
    $('.valor').mask('##.###.##0,00', {'reverse': true});

    $('.calculo_automatico').on('change', function () {
        if ($('#calculo_automatico').is(':checked')) {
            calculoAutomatico(true);
        }
    });

    $('#observacoes_impressso').on('change', function () {
        let href = $('#pdf').prop('href');
        href = href.replace(/&obs=1/, '');
        if (this.checked) {
            href = href + '&obs=1';
        }
        $('#pdf').prop('href', href);
    });


    function calculoAutomatico(reset = false) {
        let qtde_minutos_excedentes;
        if ($('#calculo_automatico').is(':checked')) {
            const qtde_horas_contratadas = parseFloat($('#qtde_horas_contratadas').val().replace('.', '').replace(',', '.'));
            // qtde_minutos_excedentes = (parseFloat(total_sessoes) - qtde_horas_contratadas) * 60;
            if (reset) {
                qtde_minutos_excedentes = 0;
            } else {
                qtde_minutos_excedentes = parseFloat($('#qtde_minutos_excedentes').val().replace('.', '').replace(',', '.'));
            }
        } else {
            qtde_minutos_excedentes = parseFloat($('#qtde_minutos_excedentes').val().replace('.', '').replace(',', '.'));
        }

        const valor_minutos_excedidos = parseFloat($('#valor_minutos_excedidos').val().replace('.', '').replace(',', '.'));
        const total = parseFloat((qtde_minutos_excedentes * valor_minutos_excedidos).toFixed(2)).toLocaleString('pt-BR', {'minimumFractionDigits': 2});
        valor_total = ((qtde_minutos_excedentes * valor_minutos_excedidos) + parseFloat(valor_franquia)).toFixed(2);
        valor_total = parseFloat(valor_total).toLocaleString('pt-BR', {'minimumFractionDigits': 2});

        qtde_minutos_excedentes = parseFloat(qtde_minutos_excedentes.toFixed(2)).toLocaleString('pt-BR', {'minimumFractionDigits': 2});
        $('#qtde_minutos_excedentes').val(qtde_minutos_excedentes);
        $('#minutos_excedentes').text(qtde_minutos_excedentes);

        $('#valor_faturamento_excedente').val(total);
        $('#total_excedente').html(total);

        $('#valor_total_mensal').html(valor_total);
    }


    function toggleVis(e) {
        let column = $('#table_faturamento tr th:eq(' + e + ')');
        let column2 = $('#table_faturamento tr th:eq(6)');
        // column.visible(!column.visible());
        column.visible($('#apontamento_web_coordenadas').is(':checked'));
        // column2.visible(!column2.visible());
        column2.visible($('#apontamento_web_coordenadas').is(':checked'));
    }


    function validarFaturamento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/validar_solicitacao_faturamento') ?>',
            'type': 'POST',
            'data': {
                'id': id,
                'id_cliente': id_cliente,
                'id_profissional': id_profissional,
                'cpf': cpf,
                'endereco': endereco,
                'email': email,
                'contato': contato,
                'email_secundario': email_secundario,
                'contato_secundario': contato_secundario,
                'mes_referencia': mes_referencia,
                'ano_referencia': ano_referencia,
                'total_sessoes': total_sessoes,
                'valor_total': valor_total,
                'condicoes_pagamento': $('#condicoes_pagamento').val(),
                'centro_custo': $('#centro_custo').val(),
                'valor_hora_contratado': $('#valor_hora_contratado').val(),
                'valor_minutos_excedidos': $('#valor_minutos_excedidos').val(),
                'qtde_horas_contratadas': $('#qtde_horas_contratadas').val(),
                'qtde_minutos_excedentes': $('#qtde_minutos_excedentes').val(),
                'valor_faturamento_excedente': $('#valor_faturamento_excedente').val(),
                'observacoes': $('#observacoes').val(),
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#validar').prop('disabled', true).html('<i class="glyphicon glyphicon-saved"></i> Validando...');
            },
            'success': function (json) {
                if (json.status === true) {
                    alert('Solicitação de faturamento validada com sucesso!');
                    window.location = window.location.href.replace(/&recuperar=\w*/, '');
                } else {
                    alert(json.status);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Não foi possível validar a solicitação de faturamento');
            },
            'complete': function () {
                $('#validar').prop('disabled', false).html('<i class="glyphicon glyphicon-saved"></i> Validar');
            }
        });
    }


    function salvarPagamento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/salvar_relatorio_pagamento') ?>',
            'type': 'POST',
            'data': {
                'id_cliente': id_cliente,
                'id_profissional': id_profissional,
                'ids_profissional': ids_profissional,
                'mes_referencia': mes_referencia,
                'ano_referencia': ano_referencia,
                'valor_total': valor_total,
                'observacoes': $('#observacoes').val(),
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#salvar').prop('disabled', true).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvando...');
            },
            'success': function (json) {
                if (json.status === true) {
                    alert('Pagamento mensal salvo com sucesso!');
                    window.location = window.location.href.replace(/&recuperar=\w*/, '');
                } else {
                    alert(json.status);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Não foi possível salvar o pagamento mensal');
            },
            'complete': function () {
                $('#salvar').prop('disabled', false).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvar');
            }
        });
    }


    function imprimirPagamento() {
        window.open('<?= site_url('icom/sessoes_libras/imprimir_solicitacao_faturamento/q?') . $query_string_pdf; ?>&observacoes=' + $('#observacoes').val(), '_blank');
    }


    function enviarPagamentoPorEmail() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/enviar_faturamento_email/q?') . $query_string_pdf ?>',
            'type': 'GET',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.status) {
                    alert('Pagamento enviado com sucesso!');
                } else if (json.erro) {
                    alert(json.erro);
                }
            }
        });
    }

    function enviarPagamentoViaWhatsApp() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/enviar_faturamento_whatsapp/q?') . $query_string_pdf ?>',
            'type': 'GET',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.status) {
                    alert('Pagamento enviado com sucesso!');
                } else if (json.erro) {
                    alert(json.erro);
                }
            }
        });
    }


    function salvarFaturamento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/salvar_solicitacao_faturamento') ?>',
            'type': 'POST',
            'data': {
                'id': id,
                'id_cliente': id_cliente,
                'cpf': cpf,
                'endereco': endereco,
                'email': email,
                'contato': contato,
                'email_secundario': email_secundario,
                'contato_secundario': contato_secundario,
                'mes_referencia': mes_referencia,
                'ano_referencia': ano_referencia,
                'total_sessoes': total_sessoes,
                'valor_total': valor_total,
                'condicoes_pagamento': $('#condicoes_pagamento').val(),
                'centro_custo': $('#centro_custo').val(),
                'assinatura_validador': $('#assinatura_validador').val(),
                'telefone_validador': $('#telefone_validador').val(),
                'email_validador': $('#email_validador').val(),
                'data_validacao': $('#data_validacao').val(),
                'valor_hora_contratado': $('#valor_hora_contratado').val(),
                'valor_minutos_excedidos': $('#valor_minutos_excedidos').val(),
                'qtde_horas_contratadas': $('#qtde_horas_contratadas').val(),
                'qtde_minutos_excedentes': $('#qtde_minutos_excedentes').val(),
                'valor_faturamento_excedente': $('#valor_faturamento_excedente').val(),
                'observacoes': $('#observacoes').val(),
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#salvar').prop('disabled', true).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvando...');
            },
            'success': function (json) {
                if (json.status === true) {
                    alert('Solicitação de faturamento salva com sucesso!');
                    window.location = window.location.href.replace(/&recuperar=\w*/, '');
                } else {
                    alert(json.status);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Não foi possível salvar a solicitação de faturamento');
            },
            'complete': function () {
                $('#salvar').prop('disabled', false).html('<i class="glyphicon glyphicon-floppy-disk"></i> Salvar');
            }
        });
    }


    function excluirFaturamento() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/sessoes_libras/excluir_faturamento') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.status) {
                        alert('Solicitação de faturamento excluída com sucesso!');
                        window.location = window.location.href.replace(/&recuperar=\w*/, '');
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                }
            });
        }
    }


    function alternarBloqueioFaturamento(elem) {
        let bloqueado = elem.checked ? '1' : '0';
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/alternar_bloqueio_faturamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': '<?= $faturamento->id; ?>',
                'bloqueado': bloqueado
            },
            'success': function (json) {
                if (json.status) {
                    if (bloqueado) {
                        alert('Solicitação de faturamento bloqueada com sucesso!');
                    } else {
                        alert('Solicitação de faturamento desbloqueada com sucesso!');
                    }
                } else if (json.erro) {
                    alert(json.erro);
                }
            }
        });
    }

</script>

</body>
</html>