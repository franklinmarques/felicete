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
                    <a id="pdf_pagamento_prestador" class="btn btn-sm btn-info btn-block" target="_blank"
                       href="<?= site_url('icom/apontamento_totalizacao/pdf_pagamento_prestadores/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    <a id="pdf_pagamento_prestador" class="btn btn-sm btn-info btn-block" target="_blank"
                       href="<?= site_url('icom/apontamento_totalizacao/xlsx_pagamento_prestadores/?id=' . $alocacao->id); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar planilha</a>
                </td>
            <?php endif; ?>
        </tr>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                <?php if ($is_pdf == false): ?>
                    <h3 class="text-center" style="font-weight: bold;">SOLICITAÇÃO DE PAGAMENTO DE PRESTADORES DE
                        SERVIÇO</h3>
                <?php else: ?>
                    <h2 class="text-center" style="font-weight: bold;">SOLICITAÇÃO DE PAGAMENTO DE PRESTADORES DE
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
                <th>Colaborador(a)</th>
                <th class="text-center">Desconto crédito (horas)</th>
                <th class="text-center">Qtde. horas mês</th>
                <th class="text-center">Qtde. horas devidas</th>
                <th class="text-center">Valor devido (R$)</th>
                <th>Conferência supervisão</th>
                <th class="text-center">Data conferência</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($alocados as $alocado): ?>
                <tr>
                    <td><?= $alocado->nome_usuario ?></td>
                    <td class="text-center"><?= timeSimpleFormat($alocado->desconto_folha) ?></td>
                    <td class="text-center"><?= timeSimpleFormat($alocado->qtde_horas_mes) ?></td>
                    <td class="text-center"><?= timeSimpleFormat($alocado->qtde_horas_pagto) ?></td>
                    <td class="text-center"><?= priceFormat($alocado->valor_total_pagto) ?></td>
                    <td><?= $alocado->nome_aprovador_pagto ?></td>
                    <td class="text-center"><?= datetimeFormat($alocado->data_aprovacao_pagto, true) ?></td>
                </tr>
            <?php endforeach; ?>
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