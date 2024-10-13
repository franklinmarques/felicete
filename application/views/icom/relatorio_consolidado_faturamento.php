<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico"); ?>">
    <title>CORPORATE RH - LMS - Planilha de Faturamento de Prestador de Serviços</title>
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
        /*@page {
            margin: 40px 20px;
        }*/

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

    <table id="table" class="table table-condensed">
        <thead>
        <tr>
            <td style="width: auto;">
                <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                     style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
            </td>
            <td style="width: 80%; vertical-align: top;">
                <p>
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                </p>
            </td>
            <?php if ($is_pdf == false): ?>
                <td nowrap>
                    <a id="pdf_pagamento_prestador" class="btn btn-sm btn-info btn-block" target="_blank"
                       href="<?= site_url('icom/sessoes_libras/pdf_faturamento_consolidado/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    <a id="pdf_pagamento_prestador" class="btn btn-sm btn-info btn-block" target="_blank"
                       href="<?= site_url('icom/sessoes_libras/xlsx_faturamento_consolidado/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar planilha</a>
                </td>
            <?php endif; ?>
        </tr>
        <?php if ($is_pdf == false): ?>
            <tr style='border-top: 5px solid #ddd;'>
                <th colspan="3">
                    <form action="#" id="form_consolidado_faturamento" class="form-horizontal">
                        <input type="hidden" value="<?= $aprovacao->id ?? null ?>" name="id"/>
                        <input type="hidden" value="<?= $aprovacao->mes_referencia ?? $mes ?>" name="mes"/>
                        <input type="hidden" value="<?= $aprovacao->ano_referencia ?? $ano ?>" name="ano"/>
                        <input type="hidden" value="<?= $recuperado ?>" name="recuperado"/>
                        <div class="row form-group">
                            <label class="control-label col-md-2 text-nowrap">Nome do aprovador</label>
                            <div class="col-md-6">
                                <input name="nome_aprovador" type="text"
                                       value="<?= $aprovacao->nome_usuario_aprovador ?? null ?>"
                                       class="form-control" readonly>
                            </div>
                            <label class="control-label col-md-2 text-nowrap">Data aprovação faturamento</label>
                            <div class="col-md-2">
                                <input name="data_aprovacao" type="text"
                                       value="<?= datetimeFormat(($aprovacao->data_aprovacao ?? null), true) ?>"
                                       class="form-control text-center datetime">
                            </div>
                        </div>
                        <div class="row form-group">
                            <label class="control-label col-md-2">Período</label>
                            <div class="col-md-2">
                                <p class="form-control-static"><?= $aprovacao->nome_mes_referencia . '/' . $aprovacao->ano_referencia; ?></p>
                            </div>
                            <label class="control-label col-md-1 text-nowrap">Tipo cliente</label>
                            <div class="col-md-2">
                                <?= form_dropdown('tipo_cliente', $tipos_clientes, $tipo_cliente, 'class="form-control input-sm" onchange="filtrarConsolidadoFaturamento(this);"'); ?>
                            </div>
                            <div class="col-md-5 text-right">
                                <button type="button" id="btnSaveFaturamentoConsolidado"
                                        onclick="savePagamentoPrestadores()" class="btn btn-success">
                                    Salvar
                                </button>
                                <?php if ($recuperado): ?>
                                    <a class="btn btn-primary" id="btnRecuperarFaturamentoConsolidado"
                                       href="<?= site_url('icom/sessoes_libras/consolidado_faturamento/q?' . $query_string); ?>"
                                       title="Recuperar salvo"><i class="glyphicon glyphicon-refresh"></i> Recuperar
                                        salvo</a>
                                <?php else: ?>
                                    <a class="btn btn-primary" id="btnRecuperarFaturamentoConsolidado"
                                       href="<?= site_url('icom/sessoes_libras/consolidado_faturamento/q?' . $query_string); ?>"
                                       title="Recuperar original"><i class="glyphicon glyphicon-refresh"></i> Recuperar
                                        original</a>
                                <?php endif; ?>
                                <?php if ($this->session->userdata('tipo') == 'empresa' or
                                    in_array($this->session->userdata('nivel'), [1, 3, 7, 8, 9, 18])): ?>
                                    <button type="button" id="btnAprovarFaturamentoConsolidado"
                                            onclick="aprovarFaturamentoConsolidado()" class="btn btn-success">Aprovar
                                        faturamento
                                    </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                </button>
                            </div>
                        </div>
                    </form>
                </th>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="<?= $is_pdf == false ? '2' : '1' ?>">
                    Período: <?= $aprovacao->nome_mes_referencia . '/' . $aprovacao->ano_referencia; ?></td>
                <td>Nome do aprovador: <?= $aprovacao->nome_usuario_aprovador ?? null; ?></td>
            </tr>
            <tr>
                <td colspan="<?= $is_pdf == false ? '2' : '1' ?>">Tipo
                    cliente: <?= $tipos_clientes[$tipo_cliente]; ?></td>
                <td>Data aprovação faturamento: <?= datetimeFormat(($aprovacao->data_aprovacao ?? null), true); ?></td>
            </tr>
        <?php endif; ?>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                <?php if ($is_pdf == false): ?>
                    <h3 class="text-center" style="font-weight: bold;">CONSOLIDADO DE FATURAMENTO - LIBRAS</h3>
                <?php else: ?>
                    <h2 class="text-center" style="font-weight: bold;">CONSOLIDADO DE FATURAMENTO - LIBRAS</h2>
                <?php endif; ?>
            </th>
        </tr>
        </thead>
    </table>

    <div>
        <form id="form_faturamento" action="#" autocomplete="off">
            <table id="periodo" class="table table-condensed table-bordered">
                <thead>
                <tr class="active">
                    <th>Cliente</th>
                    <th class="text-center">Qtde. horas mês<br><?= number_format($total_horas, 2, ',', '') ?></th>
                    <th class="text-center">Qtde. horas devidas<br><?= number_format($valor_total, 2, ',', ''); ?></th>
                    <th>Responsável validação</th>
                    <th class="text-center">Data validação</th>
                    <th class="text-center">Validação</th>
                    <th class="text-center">Aprovação</th>
                    <th class="text-center">Faturado</th>
                </tr>
                </thead>
                <tbody>
                <?php if ($faturamentos): ?>
                    <?php foreach ($faturamentos as $faturamento): ?>
                        <tr>
                            <td><?= $faturamento->nome ?></td>
                            <td class="text-center"><?= numberFormat($faturamento->total_horas) ?></td>
                            <td class="text-center"><?= numberFormat($faturamento->valor_total) ?></td>
                            <td><?= $faturamento->assinatura_validador ?></td>
                            <td class="text-center"><?= dateFormat($faturamento->data_validacao) ?></td>
                            <td class="text-center">
                                <input type="text" name="data_nova_validacao[<?= $faturamento->id ?>]"
                                       value="<?= dateFormat($faturamento->data_nova_validacao) ?>"
                                       class="form-control input-sm text-center date" placeholder="dd/mm/aaaa">
                            </td>
                            <td class="text-center">
                                <input type="text" name="data_aprovacao_faturamento[<?= $faturamento->id ?>]"
                                       value="<?= dateFormat($faturamento->data_aprovacao) ?>"
                                       class="form-control input-sm text-center date" placeholder="dd/mm/aaaa">
                            </td>
                            <td class="text-center">
                                <input type="text" name="data_faturado[<?= $faturamento->id ?>]"
                                       value="<?= dateFormat($faturamento->data_faturado) ?>"
                                       class="form-control input-sm text-center date" placeholder="dd/mm/aaaa">
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="8" class="text-center text-muted">Nenhum registro encontrado</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </form>
    </div>

    <?php if ($is_pdf): ?>
        <br>
        <br>
        <br>
        <br>
        <table>
            <tr>
                <td style="width: 60%;"></td>
                <td class="text-center text-danger">
                    <hr id="assinatura" class="text-danger"
                        style="margin-bottom: 1px; height: 1px;">
                    <h4> Coordenação do Departamento </h4>
                    <br>
                    <br>
                    <p>
                    <h5 style="font-weight: bold;">São Paulo, <?= $data_atual; ?></h5>
                    </p>
                    <br>
                    <p>
                    <h4 class="text-danger"><?= $usuario->nome; ?></h4>
                    <?= $usuario->departamento; ?><br>
                    (11)2360-8900 - <?= $usuario->email; ?>
                    </p>
                </td>
            </tr>
        </table>
    <?php endif; ?>

</div>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    $('.date').mask('00/00/0000');
    $('.datetime').mask('00/00/0000 00:00');


    function aprovarFaturamentoConsolidado() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/aprovar_faturamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_consolidado_faturamento [name="id"]').val(),
                'mes': $('#form_consolidado_faturamento [name="mes"]').val(),
                'ano': $('#form_consolidado_faturamento [name="ano"]').val()
            },
            'beforeSend': function () {
                $('#btnAprovarFaturamentoConsolidadoes').text('Aprovando faturamento....');
                $('#btnSaveFaturamentoConsolidadoes, #btnRecuperarFaturamentoConsolidadoes, #btnAprovarFaturamentoConsolidadoes').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Consolidação de faturamento aprovada com sucesso!');
                    var url = window.location.href.replace(/&recuperar=\w*/, '');
                    window.location = url;
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnAprovarFaturamentoConsolidadoes').text('Aprovar faturamento');
                $('#btnSaveFaturamentoConsolidadoes, #btnRecuperarFaturamentoConsolidadoes, #btnAprovarFaturamentoConsolidadoes').prop('disabled', false);
            }
        });
    }


    function savePagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/salvar_faturamento_consolidado') ?>',
            'type': 'POST',
            'data': $('#form_consolidado_faturamento, #form_faturamento').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveFaturamentoConsolidadoes').text('Salvando...');
                $('#btnSaveFaturamentoConsolidadoes, #btnRecuperarFaturamentoConsolidadoes, #btnAprovarFaturamentoConsolidadoes').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    alert('Consolidação de faturamento salva com sucesso!');
                    var url = window.location.href.replace(/&recuperar=\w*/, '');
                    window.location = url;
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveFaturamentoConsolidadoes').text('Salvar');
                $('#btnSaveFaturamentoConsolidadoes, #btnRecuperarFaturamentoConsolidadoes, #btnAprovarFaturamentoConsolidadoes').prop('disabled', false);
            }
        });
    }


    function excluirFaturamentoAprovacao() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/sessoes_libras/excluir_faturamento_aprovacao') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': $('#form_consolidado_faturamento [name="id"]').val()},
                'success': function (json) {
                    if (json.status) {
                        alert('Consolidação de faturamento excluída com sucesso!');
                        var url = window.location.href.replace(/&recuperar=\w*/, '');
                        window.location = url;
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                }
            });
        }
    }


    function filtrarConsolidadoFaturamento(elem) {
        let q = [];
        q.push("mes=" + <?= $mes ?>);
        q.push("ano=" + <?= $ano ?>);
        q.push("tipo_cliente=" + elem.value);

        location.href = location.href + q.join('&');
    }

</script>

</body>
</html>