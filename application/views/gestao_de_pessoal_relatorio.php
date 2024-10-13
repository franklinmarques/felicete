<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Consolidado de Gestão de Pessoas</title>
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
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">

    <htmlpageheader name="myHeader">
        <table id="table" class="table table-condensed">
            <thead>
            <tr>
                <th style="width: auto;">
                    <img src="<?= base_url($foto) ?>" align="left"
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                </th>
                <th style="width: 100%; vertical-align: top;">
                    <p>
                        <img src="<?= base_url($foto_descricao) ?>" align="left"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </th>
                <th>
                    <?php if ($is_pdf == false): ?>
                        <a href="<?= site_url('gestao_de_pessoal/pdf/q?&ano=' . $ano); ?>" class="btn btn-info"><i
                                    class="glyphicon glyphicon-print"></i> Imprimir</a>
                    <?php endif; ?>
                </th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td colspan="3" style='border-bottom: 5px solid #ddd;'>
                    <?php if ($is_pdf == false): ?>
                        <h2 class="text-center"><strong>CONSOLIDADO DE GESTÃO DE PESSOAS - <?= $ano; ?></strong>
                        </h2>
                    <?php else: ?>
                        <h3 class="text-center"><strong>CONSOLIDADO DE GESTÃO DE PESSOAS - <?= $ano; ?></strong>
                        </h3>
                    <?php endif; ?>
                </td>
            </tr>
            </tbody>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <div>
        <h3 style="color: #111343;"><strong>Consolidado de Quadro de Colaboradores</strong></h3>
        <table id="table_quadro_colaboradores" class="table table_gestao table-bordered table-condensed"
               style="width: 100%; border-spacing: 0;">
            <thead>
            <tr class="active">
                <th>Departamento (unidade de negócios)</th>
                <th class="text-center meses_quadro_colaboradores">Jan</th>
                <th class="text-center meses_quadro_colaboradores">Fev</th>
                <th class="text-center meses_quadro_colaboradores">Mar</th>
                <th class="text-center meses_quadro_colaboradores">Abr</th>
                <th class="text-center meses_quadro_colaboradores">Mai</th>
                <th class="text-center meses_quadro_colaboradores">Jun</th>
                <th class="text-center meses_quadro_colaboradores">Jul</th>
                <th class="text-center meses_quadro_colaboradores">Ago</th>
                <th class="text-center meses_quadro_colaboradores">Set</th>
                <th class="text-center meses_quadro_colaboradores">Out</th>
                <th class="text-center meses_quadro_colaboradores">Nov</th>
                <th class="text-center meses_quadro_colaboradores">Dez</th>
                <th class="text-center">Média anual</th>
            </tr>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 0; $i < 13; $i++): ?>
                    <th class="text-center total_quadro_colaboradores"><?= $quadroColaboradores['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($quadroColaboradores['data'])): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($quadroColaboradores['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>

        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Requisições de Pessoal</strong></h3>
        <table id="table_requisicoes_pessoal" class="table table_gestao table-bordered table-condensed"
               style="width: 100%; border-spacing: 0;">
            <thead>
            <tr class="active">
                <th rowspan="3" style="vertical-align: middle;">Mês</th>
                <th colspan="8" class="text-center">Vagas abertas</th>
                <th colspan="8" class="text-center">Vagas fechadas</th>
                <th colspan="2" rowspan="2" class="text-center">Vagas canceladas</th>
                <th colspan="3" class="text-center">Carga trabalho</th>
                <th colspan="3" class="text-center">Candidatos contratados</th>

            </tr>
            <tr class="active">
                <th colspan="2" class="text-center">Substituição</th>
                <th colspan="2" class="text-center">Transferência</th>
                <th colspan="2" class="text-center">Aumento quadro</th>
                <th colspan="2" class="text-center">Temporário</th>
                <th colspan="2" class="text-center">Substituição</th>
                <th colspan="2" class="text-center">Transferência</th>
                <th colspan="2" class="text-center">Aumento quadro</th>
                <th colspan="2" class="text-center">Temporário</th>
                <th rowspan="2" class="text-center">Contatados</th>
                <th rowspan="2" class="text-center">Entrev. RH</th>
                <th rowspan="2" class="text-center">Entrev. Req</th>
                <th rowspan="2" class="text-center">Substituição</th>
                <th rowspan="2" class="text-center">Aumento quadro</th>
                <th rowspan="2" class="text-center">Total</th>
            </tr>
            <tr class="active">
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
                <th class="text-center">RPs</th>
                <th class="text-center">Vagas</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($requisicoesPessoal['data'])): ?>
                <tr>
                    <td colspan="25" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($requisicoesPessoal['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 25; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
            <tfoot>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 1; $i < 25; $i++): ?>
                    <th class="text-center"><?= $requisicoesPessoal['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
            </tr>
            </tfoot>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Movimentação de Pessoal</strong></h3>
        <table id="table_turnover" class="table table_gestao table-bordered table-condensed" cellspacing="0"
               width="100%">
            <thead>
            <tr class="active">
                <th>Indicadores</th>
                <th class="text-center meses_turnover">Jan</th>
                <th class="text-center meses_turnover">Fev</th>
                <th class="text-center meses_turnover">Mar</th>
                <th class="text-center meses_turnover">Abr</th>
                <th class="text-center meses_turnover">Mai</th>
                <th class="text-center meses_turnover">Jun</th>
                <th class="text-center meses_turnover">Jul</th>
                <th class="text-center meses_turnover">Ago</th>
                <th class="text-center meses_turnover">Set</th>
                <th class="text-center meses_turnover">Out</th>
                <th class="text-center meses_turnover">Nov</th>
                <th class="text-center meses_turnover">Dez</th>
                <th class="text-center">Média anual</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($turnover)): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($turnover as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado do Quadro de Afastados</strong></h3>
        <table id="table_afastamentos" class="table table_gestao table-bordered table-condensed" cellspacing="0"
               width="100%">
            <thead>
            <tr class="active">
                <th>Indicadores</th>
                <th class="text-center meses_afastamentos">Jan</th>
                <th class="text-center meses_afastamentos">Fev</th>
                <th class="text-center meses_afastamentos">Mar</th>
                <th class="text-center meses_afastamentos">Abr</th>
                <th class="text-center meses_afastamentos">Mai</th>
                <th class="text-center meses_afastamentos">Jun</th>
                <th class="text-center meses_afastamentos">Jul</th>
                <th class="text-center meses_afastamentos">Ago</th>
                <th class="text-center meses_afastamentos">Set</th>
                <th class="text-center meses_afastamentos">Out</th>
                <th class="text-center meses_afastamentos">Nov</th>
                <th class="text-center meses_afastamentos">Dez</th>
                <th class="text-center">Média anual</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($afastamentos)): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($afastamentos as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Faltas e Atrasos</strong></h3>
        <table id="table_faltas_atrasos" class="table table_gestao table-bordered table-condensed"
               style="width: 100%; border-spacing: 0;">
            <thead>
            <tr class="active">
                <th rowspan="2" class="text-center">Departamento (unidade de negócios)</th>
                <th colspan="2" class="text-center">Jan</th>
                <th colspan="2" class="text-center">Fev</th>
                <th colspan="2" class="text-center">Mar</th>
                <th colspan="2" class="text-center">Abr</th>
                <th colspan="2" class="text-center">Mai</th>
                <th colspan="2" class="text-center">Jun</th>
                <th colspan="2" class="text-center">Jul</th>
                <th colspan="2" class="text-center">Ago</th>
                <th colspan="2" class="text-center">Set</th>
                <th colspan="2" class="text-center">Out</th>
                <th colspan="2" class="text-center">Nov</th>
                <th colspan="2" class="text-center">Dez</th>
                <th colspan="2" class="text-center">Média anual</th>
            </tr>
            <tr class="active">
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_faltas">F</th>
                <th class="text-center meses_atrasos">A</th>
                <th class="text-center meses_atrasos">F</th>
                <th class="text-center meses_atrasos">A</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($faltasAtrasos)): ?>
                <tr>
                    <td colspan="27" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($faltasAtrasos as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 27; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Período de Experiência</strong></h3>
        <table id="table_periodo_experiencia" class="table table_gestao table-bordered table-condensed" cellspacing="0"
               width="100%">
            <thead>
            <tr class="active">
                <th>Departamento (unidade de negócios)</th>
                <th class="text-center meses_periodo_experiencia">Jan</th>
                <th class="text-center meses_periodo_experiencia">Fev</th>
                <th class="text-center meses_periodo_experiencia">Mar</th>
                <th class="text-center meses_periodo_experiencia">Abr</th>
                <th class="text-center meses_periodo_experiencia">Mai</th>
                <th class="text-center meses_periodo_experiencia">Jun</th>
                <th class="text-center meses_periodo_experiencia">Jul</th>
                <th class="text-center meses_periodo_experiencia">Ago</th>
                <th class="text-center meses_periodo_experiencia">Set</th>
                <th class="text-center meses_periodo_experiencia">Out</th>
                <th class="text-center meses_periodo_experiencia">Nov</th>
                <th class="text-center meses_periodo_experiencia">Dez</th>
                <th class="text-center">Total</th>
            </tr>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 0; $i < 12; $i++): ?>
                    <th class="text-center total_periodo_experiencia"><?= $periodoExperiencia['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($periodoExperiencia['data'])): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($periodoExperiencia['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Exames Peródicos</strong></h3>
        <table id="table_exame_periodico" class="table table_gestao table-bordered table-condensed" cellspacing="0"
               width="100%">
            <thead>
            <tr class="active">
                <th>Departamento (unidade de negócios)</th>
                <th class="text-center meses_exame_periodico">Jan</th>
                <th class="text-center meses_exame_periodico">Fev</th>
                <th class="text-center meses_exame_periodico">Mar</th>
                <th class="text-center meses_exame_periodico">Abr</th>
                <th class="text-center meses_exame_periodico">Mai</th>
                <th class="text-center meses_exame_periodico">Jun</th>
                <th class="text-center meses_exame_periodico">Jul</th>
                <th class="text-center meses_exame_periodico">Ago</th>
                <th class="text-center meses_exame_periodico">Set</th>
                <th class="text-center meses_exame_periodico">Out</th>
                <th class="text-center meses_exame_periodico">Nov</th>
                <th class="text-center meses_exame_periodico">Dez</th>
                <th class="text-center">Total</th>
            </tr>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 0; $i < 12; $i++): ?>
                    <th class="text-center total_exame_periodico"><?= $examePeriodico['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($examePeriodico['data'])): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($examePeriodico['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Treinamentos</strong></h3>
        <table id="table_treinamentos" class="table table_gestao table-bordered table-condensed" cellspacing="0"
               width="100%">
            <thead>
            <tr class="active">
                <th>Departamento (unidade de negócios)</th>
                <th class="text-center meses_treinamentos">Jan</th>
                <th class="text-center meses_treinamentos">Fev</th>
                <th class="text-center meses_treinamentos">Mar</th>
                <th class="text-center meses_treinamentos">Abr</th>
                <th class="text-center meses_treinamentos">Mai</th>
                <th class="text-center meses_treinamentos">Jun</th>
                <th class="text-center meses_treinamentos">Jul</th>
                <th class="text-center meses_treinamentos">Ago</th>
                <th class="text-center meses_treinamentos">Set</th>
                <th class="text-center meses_treinamentos">Out</th>
                <th class="text-center meses_treinamentos">Nov</th>
                <th class="text-center meses_treinamentos">Dez</th>
                <th class="text-center">Total</th>
            </tr>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 0; $i < 12; $i++): ?>
                    <th class="text-center total_treinamentos"><?= $treinamentos['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($treinamentos['data'])): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($treinamentos['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Admissões</strong></h3>
        <table id="table_admissoes" class="table table_gestao table-bordered table-condensed" cellspacing="0"
               width="100%">
            <thead>
            <tr class="active">
                <th>Departamento (unidade de negócios)</th>
                <th class="text-center meses_admissoes">Jan</th>
                <th class="text-center meses_admissoes">Fev</th>
                <th class="text-center meses_admissoes">Mar</th>
                <th class="text-center meses_admissoes">Abr</th>
                <th class="text-center meses_admissoes">Mai</th>
                <th class="text-center meses_admissoes">Jun</th>
                <th class="text-center meses_admissoes">Jul</th>
                <th class="text-center meses_admissoes">Ago</th>
                <th class="text-center meses_admissoes">Set</th>
                <th class="text-center meses_admissoes">Out</th>
                <th class="text-center meses_admissoes">Nov</th>
                <th class="text-center meses_admissoes">Dez</th>
                <th class="text-center">Total</th>
            </tr>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 0; $i < 12; $i++): ?>
                    <th class="text-center total_admissoes"><?= $admissoes['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($admissoes['data'])): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($admissoes['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>


        <hr>
        <h3 style="color: #111343;"><strong>Consolidado de Demissões e Desligamentos</strong></h3>
        <table id="table_demissoes_desligamentos" class="table table_gestao table-bordered table-condensed"
               style="width: 100%; border-spacing: 0;">
            <thead>
            <tr class="active">
                <th>Departamento (unidade de negócios)</th>
                <th class="text-center meses_demissoes">Jan</th>
                <th class="text-center meses_demissoes">Fev</th>
                <th class="text-center meses_demissoes">Mar</th>
                <th class="text-center meses_demissoes">Abr</th>
                <th class="text-center meses_demissoes">Mai</th>
                <th class="text-center meses_demissoes">Jun</th>
                <th class="text-center meses_demissoes">Jul</th>
                <th class="text-center meses_demissoes">Ago</th>
                <th class="text-center meses_demissoes">Set</th>
                <th class="text-center meses_demissoes">Out</th>
                <th class="text-center meses_demissoes">Nov</th>
                <th class="text-center meses_demissoes">Dez</th>
                <th class="text-center">Total</th>
            </tr>
            <tr class="active">
                <th>Total</th>
                <?php for ($i = 0; $i < 12; $i++): ?>
                    <th class="text-center total_demissoes"><?= $demissoes['total'][$i] ?? ''; ?></th>
                <?php endfor; ?>
                <th></th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($demissoes['data'])): ?>
                <tr>
                    <td colspan="14" class="text-center">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($demissoes['data'] as $row): ?>
                    <tr>
                        <td><?= $row[0]; ?></td>
                        <?php for ($i = 1; $i < 14; $i++): ?>
                            <td class="text-center"><?= $row[$i]; ?></td>
                        <?php endfor; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>


<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

</body>
</html>