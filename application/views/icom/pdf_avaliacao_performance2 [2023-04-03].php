<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Gestão Comercial: Avaliação de Performance</title>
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
            <th colspan="3" style="padding-bottom: 12px;">
                <h3 class="text-center" style="font-weight: bold;">AVALIAÇÃO DE DESEMPENHO ICOM - <?= $mes_ano; ?></h3>
            </th>
        </tr>
        </thead>
        <tbody>
        <tr style='border-top: 5px solid #ddd; border-bottom: 1px solid #ddd;'>
            <td>
                <h5><span style="font-weight: bold;">Departamento: </span><?= $depto ?></h5>
            </td>
            <td>
                <h5><span style="font-weight: bold;">Área: </span><?= $area ?></h5>
            </td>
            <td>
                <h5><span style="font-weight: bold;">Setor: </span><?= $setor ?></h5>
            </td>
        </tr>
        </tbody>
    </table>
    <table id="table" class="table table-bordered table-condensed" width="100%">
        <thead>
        <tr>
            <th colspan="5" class="warning text-center">Intérpretes</th>
            <!--<th colspan="2" class="warning text-center">Profissionalismo</th>
            <th colspan="5" class="warning text-center">Atendimento</th>
            <th colspan="5" class="warning text-center">Aspectos técnicos</th>
            <th colspan="6" class="warning text-center">Desempenho quantitativo</th>-->
        </tr>
        <tr>
            <th class="warning">Nome</th>
            <!--<th class="warning">Comprometimeto</th>
            <th class="warning">Pontualidade</th>
            <th class="warning">Script</th>
            <th class="warning">Simpatia</th>
            <th class="warning">Empatia</th>
            <th class="warning">Postura</th>
            <th class="warning">Ferramenta</th>
            <th class="warning">Tradutório</th>
            <th class="warning">Linguístico</th>
            <th class="warning">Neutralidade</th>
            <th class="warning">Discrição</th>
            <th class="warning">Fidelidade</th>
            <th class="warning">TMO</th>
            <th class="warning">Qtde. atendidas</th>
            <th class="warning">Qtde. recusadas</th>
            <th class="warning">Taxa de ocupação</th>
            <th class="warning">Taxa de absenteísmo</th>
            <th class="warning">Qtde. reclamações</th>-->
            <th class="warning">Total</th>
            <th class="warning">Comportamental</th>
            <th class="warning">Qualidade</th>
            <th class="warning">Quantitativo</th>
        </tr>
        <tr>
            <th class="warning text-nowrap">Igual ou abaixo da média (%)</th>
            <?php foreach ($rows->abaixo_media as $k => $columnaAbaixoMedia): ?>
                <?php if (!in_array($k, [0, 1, 4, 15])) {
                    continue;
                }
                ?>
                <th class="text-center active"><?= $columnaAbaixoMedia; ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <th class="warning text-nowrap">Acima da média (%)</th>
            <?php foreach ($rows->acima_media as $k => $columnaAcimaMedia): ?>
                <?php if (!in_array($k, [0, 1, 4, 15])) {
                    continue;
                }
                ?>
                <th class="text-center active"><?= $columnaAcimaMedia; ?></th>
            <?php endforeach; ?>
        </tr>
        <tr>
            <th class="warning">Média</th>
            <?php foreach ($rows->media as $k => $columnaMedia): ?>
                <?php if (!in_array($k, [0, 1, 4, 15])) {
                    continue;
                }
                ?>
                <th class="text-center active"><?= $columnaMedia; ?></th>
            <?php endforeach; ?>
        </tr>
        </thead>
        <tbody>
        <?php if ($rows->data): ?>
            <?php foreach ($rows->data as $row): ?>
                <tr>
                    <?php foreach ($row as $k => $column): ?>
                        <?php if (!in_array($k, [0, 2, 3, 6, 17])) {
                            continue;
                        }
                        ?>
                        <td class="<?= $k > 0 ? 'text-center' : 'text-left'; ?>"><?= $column; ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td class="text-center text-muted" colspan="4">Nenhum registro encontrado</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    <!--</div>-->
</div>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script>

    let table;

    $(document).ready(function () {
        //datatables
        table = $('#table').DataTable();

    });

</script>
</body>
</html>