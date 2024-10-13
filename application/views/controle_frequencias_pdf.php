<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Gestão Comercial: Relatório de Totalização</title>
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
    <table id="totalizacao" class="table table-condensed table-condensed">
        <thead>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="3" style="padding-bottom: 12px;">
                <h3 class="text-center" style="font-weight: bold;">FOLHA DE CONTROLE DE FREQUÊNCIA</h3>
            </th>
        </tr>
        </thead>
        <tbody>
        <tr style='border-top: 5px solid #ddd;'>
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
        <tr style='border-bottom: 1px solid #ddd;'>
            <?php if ($data_inicio or $data_termino): ?>
                <td>
                    <h5><span style="font-weight: bold;">Colaborador(a): </span><?= $nome ?></h5>
                </td>
                <td>
                    <?php if ($data_inicio): ?>
                        <h5><span style="font-weight: bold;">Data de início: </span><?= $data_inicio ?></h5>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($data_termino): ?>
                        <h5><span style="font-weight: bold;">Data de término: </span><?= $data_termino ?></h5>
                    <?php endif; ?>
                </td>
            <?php else: ?>
                <td colspan="2">
                    <h5><span style="font-weight: bold;">Colaborador(a): </span><?= $nome ?></h5>
                </td>
                <td>
                    <h5><span style="font-weight: bold;">Mês/ano de referência: </span><?= $mes_ano ?></h5>
                </td>
            <?php endif; ?>
        </tr>
        </tbody>
    </table>
    <table id="table" class="table table-bordered table-condensed" width="100%">
        <thead>
        <tr>
            <th rowspan="2">Colaborador(a)</th>
            <th rowspan="2" class="text-center">Data</th>
            <th rowspan="2" class="text-center">Hora</th>
            <th rowspan="2" class="text-center">Tipo evento</th>
            <th rowspan="2" class="text-center">Gap E./S.</th>
            <th rowspan="2" class="text-center">Banco horas</th>
            <th rowspan="2" class="text-center">Desc. folha</th>
            <th colspan="5" class="text-center">Tratamento</th>
        </tr>
        <tr>
            <th class="text-center">Justificativa</th>
            <th class="text-center">Status</th>
            <th class="text-center">Data/hora</th>
            <th class="text-center">Responsável</th>
            <th class="text-center">Observações</th>
        </tr>
        </thead>
        <tbody>
        <?php if ($rows): ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row->nome; ?></td>
                    <td class="text-center"><?= $row->data; ?></td>
                    <td class="text-center"><?= $row->hora; ?></td>
                    <td class="text-center"><?= $turnoEvento[$row->turno_evento] ?? null ?></td>
                    <td class="text-center"><?= timeSimpleFormat($row->saldo_horas); ?></td>
                    <td class="text-center"><?= timeSimpleFormat($row->banco_horas); ?></td>
                    <td class="text-center"><?= timeSimpleFormat($row->descontos_folha); ?></td>
                    <td><?= $row->justificativa; ?></td>
                    <td><?= $row->aceite_justificativa ? ($statusAceite[$row->status] ?? null) : ($modoCadastramento[$row->status] ?? null); ?></td>
                    <td><?= $row->data_aceite; ?></td>
                    <td><?= $row->usuario_aceite; ?></td>
                    <td><?= $row->observacoes_aceite; ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td class="text-center text-muted" colspan="5">Nenhum registro encontrado</td>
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
