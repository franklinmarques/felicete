<?php //if ($is_pdf == false): ?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico"); ?>">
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
<?php //endif; ?>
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
            <td nowrap>
                <?php if ($is_pdf == false): ?>
                    <a id="pdf" class="btn btn-sm btn-info"
                       href="<?= site_url('ei/relatorios/pdf_faturamento_consolidado_cps/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    <a id="pdf" class="btn btn-sm btn-info"
                       href="<?= site_url('ei/relatorios/xlsx_faturamento_consolidado_cps/?' . $query_string); ?>"
                       title="Exportar para Excel"><i class="glyphicon glyphicon-download-alt"></i> Exportar para Excel</a>
                <?php endif; ?>
            </td>
        </tr>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                <?php if ($is_pdf == false): ?>
                    <h3 class="text-center" style="font-weight: bold;">CONSOLIDADO DE FATURAMENTO</h3>
                <?php else: ?>
                    <h2 class="text-center" style="font-weight: bold;">CONSOLIDADO DE FATURAMENTO</h2>
                <?php endif; ?>
            </th>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td colspan="3"><h3 class="text-center"><?= ucfirst($nomeMes) . ' de ' . $ano; ?></h3></td>
        </tr>
        <?php if ($is_pdf == false): ?>
            <tr>
                <td colspan="3">
                    <div class="row">
                        <label class="control-label col-sm-2 text-right">Filtrar por supervisor(a)</label>
                        <div class="col-sm-4">
                            <?= form_dropdown('supervisor', $supervisores, $supervisor, 'class="form-control input-sm" onchange="reloadPage();"'); ?>
                        </div>
                        <label class="control-label col-sm-2 text-right">Filtrar por função</label>
                        <div class="col-sm-4">
                            <?= form_dropdown('funcao', $funcoes, $funcao, 'class="form-control input-sm" onchange="reloadPage();"'); ?>
                        </div>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div>
        <table id="faturamento_consolidado" class="table table-condensed table-bordered">
            <thead>
            <tr class="active">
                <?php if ($is_pdf == false): ?>
                    <th rowspan="2" width="25%" class="text-nowrap">Unidade Ensino</th>
                    <th rowspan="2" width="25%" class="text-nowrap">Aluno(s)</th>
                    <th rowspan="2" width="25%" class="text-nowrap">Curso(s)</th>
                    <th rowspan="2" width="25%">Profissionais</th>
                    <th rowspan="2" width="25%">Função</th>
                    <th colspan="3" class="text-center text-nowrap">Qtde. dias</th>
                    <th colspan="3" class="text-center text-nowrap">Qtde. horas</th>
                    <th rowspan="2" class="text-nowrap">Data solicitação<br>faturamento</th>
                    <th rowspan="2" class="text-nowrap">Data aprovação<br>faturamento</th>
                <?php else: ?>
                    <th rowspan="2">Unidade Ensino</th>
                    <th rowspan="2">Aluno(s)</th>
                    <th rowspan="2">Curso(s)</th>
                    <th rowspan="2">Profissionais</th>
                    <th rowspan="2">Função</th>
                    <th colspan="3" class="text-center">Qtde. dias</th>
                    <th colspan="3" class="text-center">Qtde. horas</th>
                    <th rowspan="2">Data solicitação faturamento</th>
                    <th rowspan="2">Data aprovação faturamento</th>
                <?php endif; ?>
            </tr>
            <tr class="active">
                <th>ANGEL</th>
                <th>CPS</th>
                <th>Dif.</th>
                <th>ANGEL<br>[<?= $totalHorasAme ?>]</th>
                <th>CPS<br>[<?= $totalHorasCps ?>]</th>
                <th>Dif.<br>[<?= $totalHorasDif ?>]</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= $row->escola ?></td>
                    <td><?= $row->alunos ?></td>
                    <td><?= $row->cursos ?></td>
                    <td><?= $row->cuidador ?></td>
                    <td><?= $row->funcao ?></td>
                    <td class="text-center"><?= $row->total_dias_ame ?></td>
                    <td class="text-center"><?= $row->total_dias_cps ?></td>
                    <td class="text-center"><?= $row->total_dias_dif ?></td>
                    <td class="text-center"><?= $row->total_horas_ame ?></td>
                    <td class="text-center"><?= $row->total_horas_cps ?></td>
                    <td class="text-center"><?= $row->total_horas_dif ?></td>
                    <td class="text-center"><?= $row->data_envio_solicitacao ?></td>
                    <td class="text-center"><?= $row->data_aprovacao ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

</div>

<?php //if ($is_pdf == false): ?>

<script>

    function reloadPage() {
        let search = '<?= $query_string; ?>';
        const supervisor = $('[name="supervisor"]').val();
        const funcao = $('[name="funcao"]').val();
        search = search + '&supervisor=' + supervisor + '&funcao=' + funcao;
        window.location.href = '<?= site_url('ei/relatorios/faturamento_consolidado_cps'); ?>/q?' + search;
    }

</script>
</body>
</html>

<?php //endif; ?>
