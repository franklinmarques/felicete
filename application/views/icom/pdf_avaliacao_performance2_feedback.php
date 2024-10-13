<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Gestão Comercial: Avaliação de Performance 2</title>
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

    <!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
    <!--WARNING: Respond.js doesn't work if you view the page via file://-->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
    <style>
        @page {
            margin: 40px 20px;
        }
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">
    <table>
        <tr>
            <td>
                <img src="<?= base_url('imagens/usuarios/' . $foto) ?>" align="left"
                     style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
            </td>
            <td style="vertical-align: top;">
                <p>
                    <img src="<?= base_url('imagens/usuarios/' . $foto_descricao) ?>" align="left"
                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                </p>
            </td>
        </tr>
    </table>
    <table id="avaliacao_performance" class="table table-condensed table-condensed">
        <thead>
        <tr style='border-top: 5px solid #ddd;'>
            <th style="padding-bottom: 12px;">
                <h3 class="text-center" style="font-weight: bold;">AVALIAÇÃO DE PERFORMANCE - <?= $mes_ano; ?></h3>
            </th>
        </tr>
        </thead>
        <tbody>
        <tr style='border-top: 5px solid #ddd; border-bottom: 1px solid #ddd;'>
            <td>
                <h5><span style="font-weight: bold;">Colaborador(a): </span><?= $nome_usuario ?></h5>
            </td>
        </tr>
        <tr>
            <td>
                <h5><span style="font-weight: bold;">Avaliação: </span><?= $nome_usuario_orientador ?></h5>
            </td>
        </tr>
        </tbody>
    </table>
    <br>
    <span style="border-top: 5px solid #ddd; border-bottom: 1px solid #ddd; font-weight: bold;">
        <h2 class="text-center"><?= $nome_campo ?></h2>
    </span>
    <hr style="margin-top: 5px;">
    <p><?= $valor_campo ?></p>
    <!--<table id="table" class="table page-break-inside:avoid table-bordered table-condensed" width="100%">
        <thead>
        <tr class="active">
            <th class="text-center"><h4><? /*= $nome_campo */ ?></h4></th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td><? /*= $valor_campo */ ?></td>
        </tr>
        </tbody>
    </table>-->
    <!--</div>-->
</div>
</body>
</html>