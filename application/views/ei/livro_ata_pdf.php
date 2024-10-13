<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Livro ATA</title>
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

        #mapa_visitacao tbody tr td.success {
            background-color: #5cb85c;
            color: #fff;
        }

        #mapa_visitacao tbody tr td.warning {
            background-color: #f0ad4e;
            color: #fff;
        }

        #mapa_visitacao tbody tr td.danger {
            background-color: #c9302c;
            color: #fff;
        }
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">

    <htmlpageheader name="myHeader">
        <table>
            <tr>
                <td style="width: auto;">
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                </td>
                <td style="width: 100%; vertical-align: top;">
                    <p>
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </td>
            </tr>
        </table>
        <table id="table" class="table table-condensed">
            <thead>
            <tr style='border-top: 5px solid #ddd;'>
                <th colspan="2" style="padding-bottom: 8px; text-align: center;">
                    <h2 class="text-center" style="font-weight: bold;">LIVRO ATA</h2>
                </th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <?php if ($funcao): ?>
                    <td>
                        <span style="font-weight: bold;">Tipo de serviço prestado:</span> <?= $funcao; ?>
                    </td>
                    <td>
                        <span style="font-weight: bold;">Mês/ano:</span> <?= $mes_ano; ?>
                    </td>
                <?php else: ?>
                    <td colspan="2">
                        <span style="font-weight: bold;">Mês/ano:</span> <?= $mes_ano; ?>
                    </td>
                <?php endif; ?>
            </tr>
            <?php if ($profissional or $cnpj): ?>
                <tr>
                    <td>
                        <?php if ($profissional): ?>
                            <span style="font-weight: bold;">Nome:</span> <?= $profissional; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($cnpj): ?>
                            <span style="font-weight: bold;">CNPJ:</span> <?= $cnpj; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
            <?php if ($escola): ?>
                <tr>
                    <td colspan="2">
                        <span style="font-weight: bold;">Posto:</span> <?= $escola; ?>
                    </td>
                </tr>
            <?php endif; ?>
            <?php if ($periodo): ?>
                <tr>
                    <td colspan="2">
                        <span style="font-weight: bold;">Período:</span> <?= $periodo; ?>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <div>
        <table id="livro_ata" class="table table-condensed table-bordered" style="width: 100%; border-spacing: 0;"
               style="border-radius: 0 !important;">
            <thead>
            <tr class="active">
                <th style="width: auto;">Data</th>
                <th style="width: 14px;">Alunos</th>
                <th style="width: 14px;">Curso</th>
                <th style="width: 14px;">Módulo</th>
                <th style="width: 14px;">Escola</th>
                <th style="width: 14px;">Atividades</th>
                <th style="width: 14px;">Dificuldades</th>
                <th style="width: 14px;">Observações</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="8" class="text-center">Nenhum apontamento cadastrado</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td class="text-center"><?= $row->data; ?></td>
                    <td><?= $row->alunos; ?></td>
                    <td><?= $row->curso; ?></td>
                    <td><?= $row->modulo; ?></td>
                    <td><?= $row->escola; ?></td>
                    <td><?= nl2br($row->atividades_realizadas); ?></td>
                    <td><?= nl2br($row->dificuldades_encontradas); ?></td>
                    <td><?= nl2br($row->sugestoes_observacoes); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>