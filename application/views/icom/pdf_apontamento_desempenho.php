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
                <h3 class="text-center" style="font-weight: bold;">AVALIAÇÃO DE PERFORMANCE</h3>
            </th>
        </tr>
        </thead>
        <tbody>
        <tr style='border-top: 5px solid #ddd; border-bottom: 1px solid #ddd;'>
            <td>
                <h5><span style="font-weight: bold;">Colaborador(a): </span><?= $nome_usuario ?></h5>
            </td>
        </tr>
        <tr style='border-bottom: 1px solid #ddd;'>
            <td>
                <h5><span style="font-weight: bold;">Mês/ano: </span><?= $mes_ano ?></h5>
            </td>
        </tr>
        <tr>
            <td>
                <h5><span style="font-weight: bold;">Avaliação: </span><?= $data_nome_usuario_orientador ?></h5>
            </td>
        </tr>
        </tbody>
    </table>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Desempenho nas dimensões</legend>
        <table class="table table-bordered">
            <thead>
            <tr>
                <th class="text-center">Comportamental</th>
                <th class="text-center">Qualidade</th>
                <th class="text-center">Infraestrutura</th>
                <th class="text-center" style="font-size: 14px;">Global</th>
            </tr>
            </thead>
            <tr>
                <td class="text-center"><?= number_format($desempenho_cp_percentual, 1, ',', '') . '%' ?></td>
                <td class="text-center"><?= number_format($desempenho_mq_percentual, 1, ',', '') . '%' ?></td>
                <td class="text-center"><?= number_format($desempenho_dq_percentual, 1, ',', '') . '%' ?></td>
                <td class="text-center"
                    style="font-size: 14px;"><?= number_format($desempenho_global, 1, ',', '') . '%' ?></td>
            </tr>
        </table>
    </fieldset>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Comportamental</legend>
        <table class="table table-bordered">
            <?php foreach ($comportamental as $peso): ?>
                <tr>
                    <th><?= $peso['descricao'] ?></th>
                    <td><?= $peso['valor'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </fieldset>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Monitoria de qualidade</legend>
        <table class="table table-bordered">
            <?php foreach ($qualidade as $peso): ?>
                <tr>
                    <th><?= $peso['descricao'] ?></th>
                    <td><?= $peso['valor'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </fieldset>

    <pagebreak/>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Desempenho de infraestrutura</legend>
        <table class="table table-bordered">
            <?php foreach ($infraestrutura as $peso): ?>
                <tr>
                    <th><?= $peso['descricao'] ?></th>
                    <td><?= $peso['valor'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </fieldset>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Quantitativo</legend>
        <table class="table table-bordered">
            <?php foreach ($quantitativo as $peso): ?>
                <tr>
                    <th><?= $peso['descricao'] ?></th>
                    <td><?= $peso['valor'] ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </fieldset>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Feedback da monitoria</legend>
        <table class="table table-bordered">
            <tr>
                <td style="padding: 20px;"><?= $avaliacao_desempenho ?></td>
            </tr>
        </table>
    </fieldset>

    <fieldset class="form_avaliado_3">
        <legend class="text-primary">Plano de desenvovimento e melhorias</legend>
        <table class="table table-bordered">
            <tr>
                <td style="padding: 20px;"><?= $plano_desenvolvimento_melhorias ?></td>
            </tr>
        </table>
    </fieldset>
</div>
</body>
</html>