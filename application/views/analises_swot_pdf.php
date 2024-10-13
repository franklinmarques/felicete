<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Análises SWOT</title>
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
    <table style="width: 100%;">
        <tr>
            <td>
                <img src="<?= base_url('imagens/usuarios/' . $foto) ?>" align="left"
                     style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
            </td>
            <td style="text-align: center; vertical-align: top;">
                <h3 class="text-center" style="font-weight: bold;">ANÁLISES SWOT<br>Relatório de Consolidação</h3>
            </td>
        </tr>
    </table>
    <table id="analises" class="table table-condensed table-condensed">
        <tbody>
        <tr style='border-top: 5px solid #ddd; border-bottom: 1px solid #ddd;'>
            <td style="padding: 4px 0px;">
                <h5><span style="font-weight: bold;">Identificação: </span><?= $row->nome ?></h5>
            </td>
            <td style="padding: 4px 0px;">
                <h5><span style="font-weight: bold;">Data: </span><?= dateFormat($row->data) ?></h5>
            </td>
        </tr>
        <tr style='border-bottom: 5px solid #ddd;'>
            <td colspan="2" style="padding: 4px 0px;">
                <h5><span style="font-weight: bold;">Premissas/observações: </span><?= $row->descricao ?></h5>
            </td>
        </tr>
        </tbody>
    </table>

    <?php if (!empty($oportunidades)): ?>
        <?php $i = 1; ?>
        <h4 class="text-center"><strong>CONSOLIDAÇÃO SWOT DAS OPORTUNIDADES</strong></h4>
        <?php foreach ($oportunidades as $k => $oportunidade): ?>
            <table id="table_oportunidades_<?= $k ?>" class="table table_oportunidades table-bordered table-condensed"
                   width="100%">
                <thead>
                <tr class='bg-success'>
                    <th colspan="2"><h5><strong>Oportunidade <?= $i ?>: <?= $oportunidade['nome'] ?></strong></h5>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr class="active">
                    <td width="50%"><u>Pontos fortes</u></td>
                    <td width="50%"><u>Estratégias correlatas</u></td>
                </tr>
                <?php if (!empty($oportunidade['pontos_fortes'])): ?>
                    <?php foreach ($oportunidade['pontos_fortes'] as $row): ?>
                        <tr>
                            <td width="50%"><?= $row['avaliacao']; ?></td>
                            <td width="50%"><?= $row['estrategia']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                <?php endif; ?>
                <tr class="active">
                    <td width="50%"><u>Pontos fracos</u></td>
                    <td width="50%"><u>Estratégias correlatas</u></td>
                </tr>
                <?php if (!empty($oportunidade['pontos_fracos'])): ?>
                    <?php foreach ($oportunidade['pontos_fracos'] as $row): ?>
                        <tr>
                            <td width="50%"><?= $row['avaliacao']; ?></td>
                            <td width="50%"><?= $row['estrategia']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
            <?php $i++; ?>
        <?php endforeach; ?>
    <?php endif; ?>

    <br>

    <?php if (!empty($riscos)): ?>
        <h4 class="text-center"><strong>CONSOLIDAÇÃO SWOT DOS RISCOS</strong></h4>
        <?php $i = 1; ?>
        <?php foreach ($riscos as $k => $risco): ?>
            <table id="table_riscos_<?= $k ?>" class="table table_riscos table-bordered table-condensed" width="100%">
                <thead>
                <tr class="bg-success">
                    <th colspan="2"><h5><strong>Risco <?= $i ?>: <?= $risco['nome'] ?></strong></h5></th>
                </tr>
                </thead>
                <tbody>
                <tr class="active">
                    <td width="50%"><u>Pontos fortes</u></td>
                    <td width="50%"><u>Estratégias correlatas</u></td>
                </tr>
                <?php if (!empty($risco['pontos_fortes'])): ?>
                    <?php foreach ($risco['pontos_fortes'] as $row): ?>
                        <tr>
                            <td width="50%"><?= $row['avaliacao']; ?></td>
                            <td width="50%"><?= $row['estrategia']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                <?php endif; ?>
                <tr class="active">
                    <td width="50%"><u>Pontos fracos</u></td>
                    <td width="50%"><u>Estratégias correlatas</u></td>
                </tr>
                <?php if (!empty($risco['pontos_fracos'])): ?>
                    <?php foreach ($risco['pontos_fracos'] as $row): ?>
                        <tr>
                            <td width="50%"><?= $row['avaliacao']; ?></td>
                            <td width="50%"><?= $row['estrategia']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="2">&nbsp;</td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
            <?php $i++; ?>
        <?php endforeach; ?>
    <?php endif; ?>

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