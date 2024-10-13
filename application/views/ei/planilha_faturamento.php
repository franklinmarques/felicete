<?php if ($is_pdf): ?>
    <!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Planilha de faturamento</title>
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
            <td style="width: 100%; vertical-align: top;">
                <p>
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                </p>
            </td>
            <?php if ($is_pdf == false): ?>
                <td nowrap>
                    <a id="pdf_faturamento" class="btn btn-sm btn-info" target="_blank"
                       href="<?= site_url('ei/apontamento_totalizacoes/pdf_faturamento/?' . $query_string); ?>"
                       title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    <!-- <button id="email_faturamento" type="button" class="btn btn-warning btn-sm"
                             onclick="enviarEmailFaturamento();" title="Enviar PDF por e-amil">
                         <i class="glyphicon glyphicon-envelope"></i> Enviar por e-mail
                     </button>-->
                </td>
            <?php endif; ?>
        </tr>
        <tr style='border-top: 5px solid #ddd;'>
            <th colspan="<?= $is_pdf == false ? '3' : '2' ?>" style="padding-bottom: 8px; text-align: center;">
                <?php if ($is_pdf == false): ?>
                    <h2 class="text-center" style="font-weight: bold;">Planilha de Faturamento</h2>
                    <h3 class="text-center" style="font-weight: bold;"><?= ucfirst($mesFaturamento); ?>
                        de <?= $anoFaturamento; ?></h3>
                <?php else: ?>
                    <h1 class="text-center" style="font-weight: bold;">Planilha de Faturamento</h1>
                    <h2 class="text-center" style="font-weight: bold;"><?= ucfirst($mesFaturamento); ?>
                        de <?= $anoFaturamento; ?></h2>
                <?php endif; ?>
            </th>
        </tr>
        </thead>
    </table>

    <p>
        Prestação de serviço contínuo de apoio à educação inclusiva, com fornecimento de mão-de-obra aos atendidos
        pelo Centro Paulo Souza, conforme dados abaixo.
    </p>

    <table width="100%">
        <tr>
            <td style="vertical-align: top;" width="<?= $is_pdf ? '100%' : '50%'; ?>">
                <p><strong>Contrato(s):</strong> <?= $contrato; ?><br>
                    <strong>Unidade escolar:</strong> <?= $escola; ?><br>
                    <strong>Ordem(ns) de Execução de Serviço:</strong> <?= $ordemServico; ?></p>
                <p><strong>Período:</strong> <?= $nomePeriodo; ?></p>
                <?php if ($is_pdf): ?>
                    <p><strong>Observações:</strong> <?= $observacoes; ?></p>
                <?php endif; ?>
            </td>
            <?php if ($is_pdf == false): ?>
                <td style="vertical-align: top;" width="50%">
                    <div class="row">
                        <div class="col-md-12">
                            <label class="control-label" style="font-weight: bold;">Observações:</label>
                            <textarea id="observacoes_faturamento" class="form-control"
                                      onchange="setPdfFaturamentoAttributes()" rows="4"><?= $observacoes; ?></textarea>
                        </div>
                    </div>
                    <?php if (strlen($observacoes)): ?>
                        <p><strong>Observações:</strong> <?= $observacoes; ?></p>
                    <?php endif; ?>
                    <br>
                </td>
            <?php endif; ?>
        </tr>
        <tr>
            <td style="vertical-align: top;">
                <p>
                    <strong>Horário(s) de trabalho:</strong>
                    <?php foreach ($diasSemana as $k => $diaSemana): ?>
                        <?= implode('', $diaSemana); ?><?= $k < count($diasSemana) - 1 ? ';<br>' : ''; ?>
                    <?php endforeach; ?>
                </p>
            </td>
            <td style="vertical-align: top;">
                <?php if ($is_pdf == false): ?>
                    <!--<div class="row">
                        <label class="control-label col-md-7" style="font-weight: bold;">Atrasos + Saídas antecipadas +
                            Eventos (mês corrente):</label>
                        <div class="col-md-4">
                            <input id="horas_descontadas" type="text" value="<? /*= $horasDescontadas */ ?>"
                                   class="form-control text-center hora" onchange="setPdfFaturamentoAttributes()"
                                   placeholder="hhh:mm">
                        </div>
                    </div>-->
                    <div class="row">
                        <label class="control-label col-md-7" style="font-weight: bold;">Data de impressão:</label>
                        <div class="col-md-5">
                            <input id="data_impressao_faturamento" type="text" value="<?= date('d/m/Y'); ?>"
                                   class="form-control text-center data" onchange="setPdfFaturamentoAttributes()"
                                   placeholder="dd/mm/aaaa">
                        </div>
                    </div>
                <?php endif; ?>
            </td>
        </tr>
    </table>
    <br>

    <div>
        <table id="periodo_faturamento" class="table table-condensed table-bordered">
            <thead>
            <tr class="active">
                <th class="text-center">Mes/ano</th>
                <th class="text-center">Função</th>
                <th class="text-center">Período</th>
                <th class="text-center">Dias</th>
                <?php if ($is_pdf == false): ?>
                    <th class="text-center">AT+SA+(EE/HE)</th>
                <?php endif; ?>
                <th class="text-center">Horas</th>
            </tr>
            </thead>
            <tbody>
            <?php $flagIdAlocado = null; ?>
            <?php if ($is_pdf == false): ?>
                <?php foreach ($faturamentos as $faturamento): ?>
                    <?php if ($faturamento['id_alocado'] . $faturamento['alunos'] !== $flagIdAlocado): ?>
                        <tr>
                            <td colspan="6">
                                <strong><?= strpos($faturamento['nome_alocado'], ',') === false ? 'Profissional' : 'Profissionais'; ?>
                                    :</strong> <?= $faturamento['nome_alocado']; ?><br>
                                <strong>Aluno(s) atendido(s):</strong> <?= $faturamento['alunos']; ?>
                            </td>
                        </tr>
                        <?php $flagIdAlocado = $faturamento['id_alocado'] . $faturamento['alunos']; ?>
                    <?php endif; ?>
                    <tr>
                        <td class="text-center"><?= $mesAno ?></td>
                        <input type="hidden" value="<?= $faturamento['id'] ?>" name="id_totalizacao[]">
                        <input type="hidden" value="<?= $faturamento['id_alocado'] ?>" name="id_alocado[]">
                        <input type="hidden" value="<?= $faturamento['periodo'] ?>" name="periodo[]">
                        <td class="text-center" style="width: 60%;"><?= $faturamento['funcao'] ?></td>
                        <td class="text-center"><?= $faturamento['nome_periodo'] ?></td>
                        <td class="text-center" style="width: 60px;"><input name="total_dias[]" class="form-control dia"
                                                                            type="text" placeholder="dd"
                                                                            value="<?= $faturamento['dias'] ?>"
                                                                            style="width: 50px;">
                        </td>
                        <td class="text-center" style="width: 110px;"><input name="total_descontos[]" type="text"
                                                                             class="form-control hora text-center"
                                                                             value="<?= $faturamento['descontos'] ?>"
                                                                             placeholder="hhh:mm" style="width: 100px;">
                        </td>
                        <td class="text-center" style="width: 110px;"><input name="total_horas[]" type="text"
                                                                             class="form-control hora text-center"
                                                                             value="<?= $faturamento['horas'] ?>"
                                                                             placeholder="hhh:mm" style="width: 100px;">
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <?php foreach ($faturamentos as $faturamento): ?>
                    <?php if ($faturamento['id_alocado'] . $faturamento['alunos'] !== $flagIdAlocado): ?>
                        <tr>
                            <td colspan="5">
                                <span style="font-weight: bold;"><?= strpos($faturamento['nome_alocado'], ',') === false ? 'Profissional' : 'Profissionais'; ?>:</span> <?= $faturamento['nome_alocado']; ?>
                                <br>
                                <span style="font-weight: bold;">Aluno(s) atendido(s):</span> <?= $faturamento['alunos']; ?>
                            </td>
                        </tr>
                        <?php $flagIdAlocado = $faturamento['id_alocado'] . $faturamento['alunos']; ?>
                    <?php endif; ?>
                    <tr>
                        <td class="text-center"><?= $mesAno ?></td>
                        <td class="text-center"><?= $faturamento['funcao'] ?></td>
                        <td class="text-center"><?= $faturamento['nome_periodo'] ?></td>
                        <td class="text-center"><?= $faturamento['dias'] ?></td>
                        <!--                        <td class="text-center">-->
                        <? //= $faturamento['descontos'] ?><!--</td>-->
                        <td class="text-center"><?= $faturamento['horas'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php if ($is_pdf): ?>
        <br>
        <br>
        <br>
        <table>
            <tr>
                <td style="width: 60%;"></td>
                <td class="text-center text-danger">
                    <p>
                    <h5 style="font-weight: bold;">São
                        Paulo, <?= $diaAtual; ?> de <?= $mesAtual; ?> de <?= $anoAtual; ?></h5>
                    </p>
                    <br>
                    <p>
                    <h5 class="text-danger"><?= $supervisor->nome_supervisor ?></h5>
                    <?= $supervisor->funcao_supervisor ?><br>
                    <?= $supervisor->email_supervisor ?><br>
                    Programa de Apoio à Educação Inclusiva<br>
                    Tel.: (11)2360-8900
                    </p>
                </td>
            </tr>
        </table>
    <?php endif; ?>

</div>

<?php if ($is_pdf == false): ?>
    <script>

        $('.dia').mask('00');
        // $('.hora').mask('#00:00', {'reverse': true});

        $(document).ready(function () {
            setPdfFaturamentoAttributes();
        });

        $('#observacoes_faturamento').on('change', function () {
            $('#form_totalizacao [name="observacoes"]').val(this.value);
            setPdfFaturamentoAttributes();
        });


        function setPdfFaturamentoAttributes() {
            let search = '';
            let data_atual = $('#data_impressao_faturamento').val();
            let observacoes = $('#observacoes_faturamento').val();
            if (moment(data_atual, 'DD/MM/YYYY').isValid()) {
                search = '&data_atual=' + data_atual;
            }
            if (observacoes.length > 0) {
                search = search + '&observacoes=' + observacoes;
            }
            $('#pdf_faturamento').prop('href', '<?= site_url('ei/apontamento_totalizacoes/pdf_faturamento/?' . $query_string); ?>' + search);
        }


        function enviarEmailFaturamento() {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_totalizacoes/email_totalizacao/?' . $query_string) ?>',
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function () {
                    $('#email_faturamento').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.status) {
                        alert('E-mail enviado com sucesso!');
                    } else if (json.erro) {
                        alert(json.erro);
                    } else {
                        alert('Não foi possível enviar o e-mail.');
                    }
                },
                'error': function () {
                    alert('Não foi possível enviar o e-mail.');
                },
                'complete': function () {
                    $('#email_faturamento').prop('disabled', false);
                }
            });
        }

    </script>

<?php else: ?>
</body>
</html>
<?php endif; ?>

