<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico"); ?>">
    <title>CORPORATE RH - LMS - Planilha de Pagamento de Prestador de Serviços</title>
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
                       href="<?= site_url('icom/sessoes_libras/pdf_pagamento_consolidado/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    <a id="pdf_pagamento_prestador" class="btn btn-sm btn-info btn-block" target="_blank"
                       href="<?= site_url('icom/sessoes_libras/xlsx_pagamento_consolidado/?mes=' . $mes . '&ano=' . $ano); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar planilha</a>
                </td>
            <?php endif; ?>
        </tr>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="3">
                <form action="#" id="form_consolidado_pagamento" class="form-horizontal">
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
                        <label class="control-label col-md-2 text-nowrap">Data aprovação pagto.</label>
                        <div class="col-md-2">
                            <input name="data_aprovacao" type="text"
                                   value="<?= datetimeFormat(($aprovacao->data_aprovacao ?? null), true) ?>"
                                   class="form-control text-center date">
                        </div>
                    </div>
                    <div class="row form-group">
                        <label class="control-label col-md-2">Período</label>
                        <div class="col-md-4">
                            <p class="form-control-static"><?= $aprovacao->nome_mes_referencia . '/' . $aprovacao->ano_referencia; ?></p>
                        </div>
                        <div class="col-md-6 text-right">
                            <button type="button" id="btnSavePagamentoPrestador"
                                    onclick="savePagamentoPrestadores()" class="btn btn-success">
                                Salvar
                            </button>
                            <?php if ($recuperado): ?>
                                <a class="btn btn-primary" id="btnRecuperarPagamentoPrestador"
                                   href="<?= site_url('icom/sessoes_libras/consolidado_pagamento/q?' . $query_string); ?>"
                                   title="Recuperar salvo"><i class="glyphicon glyphicon-refresh"></i> Recuperar
                                    salvo</a>
                            <?php else: ?>
                                <a class="btn btn-primary" id="btnRecuperarPagamentoPrestador"
                                   href="<?= site_url('icom/sessoes_libras/consolidado_pagamento/q?' . $query_string); ?>"
                                   title="Recuperar original"><i class="glyphicon glyphicon-refresh"></i> Recuperar
                                    original</a>
                            <?php endif; ?>
                            <?php if ($this->session->userdata('tipo') == 'empresa' or
                                in_array($this->session->userdata('nivel'), [1, 3, 7, 8, 9, 18])): ?>
                                <button type="button" id="btnAprovarPagamentoPrestador"
                                        onclick="aprovarPagamentoPrestadores()" class="btn btn-success">
                                    Aprovar pagto.
                                </button>
                            <?php endif; ?>
                            <!--<button type="button" id="btnExcluirPagamentoConsolidado"
                                    onclick="excluirPagamentoAprovacao()" class="btn btn-danger">
                                Apagar
                            </button>-->
                            <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                            </button>
                        </div>
                    </div>
                </form>
            </th>
        </tr>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                <?php if ($is_pdf == false): ?>
                    <h3 class="text-center" style="font-weight: bold;">CONSOLIDADO DE PAGAMENTO DE PRESTADORES DE
                        SERVIÇO</h3>
                <?php else: ?>
                    <h2 class="text-center" style="font-weight: bold;">CONSOLIDADO DE PAGAMENTO DE PRESTADORES DE
                        SERVIÇO</h2>
                <?php endif; ?>
            </th>
        </tr>
        </thead>
    </table>

    <div>
        <table id="periodo" class="table table-condensed table-bordered">
            <thead>
            <tr class="active">
                <th>Prestador(a)</th>
                <th class="text-center">Qtde. horas mês</th>
                <th class="text-center">Qtde. horas devidas</th>
                <th>Responsável validação</th>
                <th class="text-center">Data validação</th>
            </tr>
            </thead>
            <tbody>
            <?php if ($pagamentos): ?>
                <?php foreach ($pagamentos as $pagamento): ?>
                    <tr>
                        <td><?= $pagamento->nome ?></td>
                        <td class="text-center"><?= numberFormat($pagamento->total_horas) ?></td>
                        <td class="text-center"><?= numberFormat($pagamento->valor_total) ?></td>
                        <td><?= $pagamento->assinatura_validador ?></td>
                        <td class="text-center"><?= dateFormat($pagamento->data_validacao) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">Nenhum registro encontrado</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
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
                    <h5 style="font-weight: bold;">São Paulo, <?= strftime("%d de {$mesAtual} de %Y"); ?></h5>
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

    $('.date').mask('00/00/0000 00:00');


    function aprovarPagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/aprovar_pagamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_consolidado_pagamento [name="id"]').val(),
                'mes': $('#form_consolidado_pagamento [name="mes"]').val(),
                'ano': $('#form_consolidado_pagamento [name="ano"]').val()
            },
            'beforeSend': function () {
                $('#btnAprovarPagamentoConsolidado').text('Aprovando pagto....');
                $('#btnSavePagamentoConsolidado, #btnRecuperarPagamentoConsolidado, #btnAprovarPagamentoConsolidado').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Consolidação de pagamento aprovada com sucesso!');
                    const url = window.location.href.replace(/&recuperar=\w*/, '');
                    window.location = url;
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnAprovarPagamentoConsolidado').text('Aprovar pagto.');
                $('#btnSavePagamentoConsolidado, #btnRecuperarPagamentoConsolidado, #btnAprovarPagamentoConsolidado').prop('disabled', false);
            }
        });
    }


    function savePagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/salvar_pagamento_consolidado') ?>',
            'type': 'POST',
            'data': $('#form_consolidado_pagamento').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePagamentoConsolidado').text('Salvando...');
                $('#btnSavePagamentoConsolidado, #btnRecuperarPagamentoConsolidado, #btnAprovarPagamentoConsolidado').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    alert('Consolidação de pagamento salva com sucesso!');
                    const url = window.location.href.replace(/&recuperar=\w*/, '');
                    window.location = url;
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePagamentoConsolidado').text('Salvar');
                $('#btnSavePagamentoConsolidado, #btnRecuperarPagamentoConsolidado, #btnAprovarPagamentoConsolidado').prop('disabled', false);
            }
        });
    }


    function excluirPagamentoAprovacao() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/sessoes_libras/excluir_pagamento_aprovacao') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': $('#form_consolidado_pagamento [name="id"]').val()},
                'success': function (json) {
                    if (json.status) {
                        alert('Consolidação de pagamento excluída com sucesso!');
                        const url = window.location.href.replace(/&recuperar=\w*/, '');
                        window.location = url;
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