<?php if ($is_pdf): ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Planilha de pagamento de Prestador de Serviços</title>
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
<?php endif; ?>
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
                    <a id="pdf_pagamento_prestador" class="btn btn-sm btn-info" target="_blank"
                       href="<?= site_url('icom/apontamento_totalizacao/pdf_pagamento_prestador/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                </td>
            <?php endif; ?>
        </tr>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                <?php if ($is_pdf == false): ?>
                    <h3 class="text-center" style="font-weight: bold;">SOLICITAÇÃO DE PAGAMENTO DE PRESTADOR DE
                        SERVIÇO</h3>
                <?php else: ?>
                    <h2 class="text-center" style="font-weight: bold;">SOLICITAÇÃO DE PAGAMENTO DE PRESTADOR DE
                        SERVIÇO</h2>
                <?php endif; ?>
            </th>
        </tr>
        </thead>
    </table>

    <table width="100%">
        <tr>
            <td style="vertical-align: top;" width="50%">
                <p>
                    <strong>Nome prestador de serviço:</strong> <span
                            id="pagamento_prestador_nome"><?= $colaborador->nome; ?></span><br>
                    <strong>CNPJ:</strong> <span id="pagamento_prestador_cnpj"><?= $colaborador->cnpj; ?></span><br>
                    <strong>Centro de custo:</strong> <span
                            id="pagamento_prestador_centro_custo"><?= $colaborador->centro_custo; ?></span><br>
                    <strong>Agência:</strong> <span
                            id="pagamento_prestador_agencia_bancaria"><?= $colaborador->agencia_bancaria; ?></span><br>
                    <strong>Conta:</strong> <span
                            id="pagamento_prestador_conta_bancaria"><?= $colaborador->conta_bancaria; ?></span><br>
                    <strong>Banco:</strong> <span
                            id="pagamento_prestador_nome_banco"><?= $colaborador->nome_banco; ?></span><br>
                </p>
            </td>
            <td style="vertical-align: top; padding-left: 15px;">
                <p>
                    <strong>Solicitante:</strong> <?= $posto->supervisor; ?><br>
                    <strong>Departamento:</strong> <?= $alocacao->departamento; ?><br>
                    <strong>Mês/ano de referência:</strong> <?= $mesAno; ?><br>
                </p>
                <?php if ($is_pdf == false): ?>
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label" style="font-weight: bold;">Observações:</label>
                            <textarea name="observacoes_pagto" id="observacoes_pagto" class="form-control"
                                      onchange="setPdfFaturamentoAttributes()"
                                      rows="3"><?= $alocado->observacoes_pagto; ?></textarea>
                        </div>
                    </div>
                <?php elseif (strlen($alocado->observacoes_pagto)): ?>
                    <p><strong>Observações:</strong> <?= $alocado->observacoes_pagto; ?></p>
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <br>

    <div>
        <table id="periodo" class="table table-condensed table-bordered">
            <thead>
            <tr>
                <th colspan="4" class="text-center">DESCRIÇÃO DOS SERVIÇOS PRESTADOS</th>
            </tr>
            <tr class="active">
                <th class="text-center">Período/dias</th>
                <th>Cliente/justificativa</th>
                <th class="text-center">Quantidade</th>
                <th class="text-center">Valor total (R$)</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td class="text-center"><?= $mesAno ?></td>
                <td><?= $alocacao->setor ?></td>
                <?php if ($is_pdf == false): ?>
                    <td class="text-center horas" style="width: 100px;">
                        <input name="qtde_horas_pagto" class="form-control hora text-center" type="text"
                               value="<?= timeSimpleFormat($alocado->qtde_horas_pagto) ?>" placeholder="hh:mm"
                               style="width: 100px;">
                    </td>
                    <td class="text-center" style="width: 100px;">
                        <input name="valor_total_pagto" class="form-control valor" type="text"
                               value="<?= priceFormat($alocado->valor_total_pagto) ?>">
                    </td>
                <?php else: ?>
                    <td class="text-center"><?= timeSimpleFormat($alocado->qtde_horas_pagto) ?></td>
                    <td class="text-center"><?= priceFormat($alocado->valor_total_pagto) ?></td>
                <?php endif; ?>
            </tr>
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

</body>
</html>