<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico"); ?>">
    <title>CORPORATE RH - LMS - Controle de Frequência Individual</title>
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
                <td style="width: auto;">
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                </td>
                <td style="width: calc(100% - 50px); vertical-align: top;">
                    <p>
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </td>
                <?php if ($is_pdf == false): ?>
                    <td class="text-right" nowrap>
                        <button onclick="mesAnterior()" class="btn btn-sm btn-info" id="mes_anterior"
                                title="Mês anterior"><i class="glyphicon glyphicon-arrow-left"></i> Mês anterior
                        </button>
                        <button onclick="mesSeguinte()" class="btn btn-sm btn-info" id="mes_seguinte"
                                title="Mês seguinte"><i class="glyphicon glyphicon-arrow-right"></i> Mês seguinte
                        </button>
                        <br>
                        <br>
                        <button id="btnRecuperar" onclick="recuperarMedicao()" class="btn btn-sm btn-info"
                                title="Recuperar">Recuperar
                        </button>
                        <button id="btnSalvar" onclick="salvarMedicao()" class="btn btn-sm btn-success" title="Salvar">
                            Salvar
                        </button>
                        <a id="pdf" class="btn btn-sm btn-info"
                           href="<?= site_url('ei/relatorios/pdf_medicao/q?' . $query_string); ?>"
                           title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    </td>
                <?php endif; ?>
            </tr>
            <tr style='border-top: 5px solid #ddd;'>
                <th colspan="2" style="padding-bottom: 8px; text-align: center;">
                    <?php if ($is_pdf == false): ?>
                        <h3 class="text-center" style="font-weight: bold;">RELATÓRIO DE MEDIÇÃO MENSAL - EDUCAÇÃO
                            INCLUSIVA<br><?= mb_strtoupper($mes_nome) ?> DE <?= $ano ?></h3>
                    <?php else: ?>
                        <h2 class="text-center" style="font-weight: bold;">RELATÓRIO DE MEDIÇÃO MENSAL - EDUCAÇÃO
                            INCLUSIVA<br><?= mb_strtoupper($mes_nome) ?> DE <?= $ano ?></h2>
                    <?php endif; ?>

                </th>
                <?php if ($is_pdf == false): ?>
                    <th>
                        <div class="form-group">
                            <label for="observacoes">Observações</label>
                            <textarea id="observacoes" class="form-control"
                                      rows="1"><?= $alocacao->observacoes ?></textarea>
                        </div>
                    </th>
                <?php endif; ?>
            </tr>
            </thead>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <div>
        <?php if ($is_pdf == false): ?>
        <form action="#" id="form" class="form-horizontal" autocomplete="off">
            <input type="hidden" name="id_medicao_mensal" value="<?= $alocacao->id_medicao_mensal; ?>">
            <input type="hidden" name="depto" value="<?= $depto; ?>">
            <input type="hidden" name="id_diretoria" value="<?= $id_diretoria; ?>">
            <input type="hidden" name="mes" value="<?= $mes; ?>">
            <input type="hidden" name="ano" value="<?= $ano; ?>">
            <input type="hidden" name="semestre" value="<?= $semestre; ?>">
            <input type="hidden" name="observacoes" value="">
            <?php endif; ?>

            <table id="quantitativo_recursos_humanos" class="table medicao table-bordered table-condensed">
                <thead>
                <tr class="success">
                    <th colspan="4" class="text-center"><h3><strong>Quantitativo de Recursos Humanos</strong></h3></th>
                </tr>
                <tr class="active">
                    <th>Colaborador(a)</th>
                    <th class="text-center">Quantidades</th>
                    <th class="text-center">Qtde horas realizadas</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>Quantidade de Escolas</td>
                    <?php if ($is_pdf): ?>
                        <td class="text-center"><?= $alocacao->total_escolas; ?></td>
                    <?php else: ?>
                        <th><input name="total_escolas" type="text" class="form-control text-center total"
                                   value="<?= $alocacao->total_escolas; ?>" autocomplete="off"></th>
                    <?php endif; ?>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td>Quantidade de Alunos</td>
                    <?php if ($is_pdf): ?>
                        <td class="text-center"><?= $alocacao->total_alunos; ?></td>
                    <?php else: ?>
                        <th><input name="total_alunos" type="text" class="form-control text-center total"
                                   value="<?= $alocacao->total_alunos; ?>" autocomplete="off"></th>
                    <?php endif; ?>
                    <td></td>
                    <td></td>
                </tr>
                <?php foreach ($funcoes as $funcao): ?>
                    <tr>
                        <td><?= $funcao->nome; ?></td>
                        <?php if ($is_pdf): ?>
                            <td class="text-center"><?= $funcao->total_pessoas; ?></td>
                            <td class="text-center"><?= secToTime($funcao->total_segundos_mes ?: $funcao->total_secs_realizados, false); ?></td>
                        <?php else: ?>
                            <input type="hidden" name="cargo[<?= $funcao->id_funcao ?>]" value="<?= $funcao->cargo ?>">
                            <input type="hidden" name="funcao[<?= $funcao->id_funcao ?>]" value="<?= $funcao->nome ?>">
                            <input type="hidden" name="id[<?= $funcao->id_funcao ?>]" value="<?= $funcao->id ?>">
                            <th><input name="total_cuidadores[<?= $funcao->id_funcao ?>]"
                                       value="<?= $funcao->total_pessoas; ?>"
                                       type="text"
                                       class="form-control text-center total" autocomplete="off"></th>
                            <th><input name="total_horas_realizadas[<?= $funcao->id_funcao ?>]"
                                       value="<?= secToTime($funcao->total_segundos_mes ?: $funcao->total_secs_realizados, false); ?>"
                                       type="text" class="form-control text-center horas" autocomplete="off"></th>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <pagebreak odd-header-name="myHeader"></pagebreak>
            <table id="balanco_financeiro" class="table medicao table-bordered table-condensed">
                <thead>
                <tr class="success">
                    <th colspan="6" class="text-center">
                        <h3>
                            <strong>Balanço Financeiro</strong>
                            <?php if ($is_pdf == false): ?>
                                <button type="button" class="btn btn-sm btn-default" onclick="calcularResultado();">
                                    Calcular resultados
                                </button>
                            <?php endif; ?>
                        </h3>
                    </th>
                </tr>
                <tr class="active">
                    <th>Colaborador(a)</th>
                    <th class="text-center">Receita Efetuada</th>
                    <th class="text-center">Pagamentos Efetuados</th>
                    <th class="text-center">Resultado (R$)</th>
                    <th class="text-center">Resultado (%)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($funcoes as $funcao): ?>
                    <tr>
                        <td><?= $funcao->nome; ?></td>
                        <?php if ($is_pdf): ?>
                            <td class="text-center"><?= $funcao->receita_efetuada; ?></td>
                            <td class="text-center"><?= $funcao->pagamentos_efetuados; ?></td>
                            <td class="text-center"><?= $funcao->resultado; ?></td>
                            <td class="text-center"><?= $funcao->resultado_percentual; ?></td>
                        <?php else: ?>
                            <th><input name="receita_efetuada[<?= $funcao->id_funcao ?>]"
                                       value="<?= $funcao->receita_efetuada; ?>"
                                       type="text"
                                       class="form-control text-center valor receita_efetuada" autocomplete="off"></th>
                            <th><input name="pagamentos_efetuados[<?= $funcao->id_funcao ?>]"
                                       value="<?= number_format($funcao->pagamentos_efetuados, 2, ',', '.'); ?>"
                                       type="text"
                                       class="form-control text-center valor pagamentos_efetuados" autocomplete="off">
                            </th>
                            <th><input name="resultado[<?= $funcao->id_funcao ?>]" type="text"
                                       value="<?= $funcao->resultado; ?>"
                                       class="form-control text-center valor resultado" autocomplete="off"></th>
                            <th><input name="resultado_percentual[<?= $funcao->id_funcao ?>]"
                                       value="<?= number_format($funcao->resultado_percentual, 1, ',', ''); ?>"
                                       type="text"
                                       class="form-control text-center porcentagem resultado_percentual"
                                       autocomplete="off"></th>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <?php if ($is_pdf == false): ?>
        </form>
    <?php endif; ?>

    </div>

</div>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

    let query_string = '<?= $query_string ?>';

    $('.horas').mask('###00:00', {'reverse': true});
    $('.valor').mask('##.###.##0,00', {'reverse': true});
    $('.porcentagem').mask('000,0', {'reverse': true});
    $('.total').mask('00000000000');

    $('[name="calculo_totalizacao"]').on('change', function () {
        let queryStr = query_string;
        let arrQuery = {};
        $.each(queryStr.split('&'), function (i, v) {
            let q = v.split('=');
            arrQuery[q[0]] = q[1];
        });
        if (this.value === '2') {
            $('.totalizacao_1').hide();
            $('.totalizacao_2').show();
            arrQuery['calculo_totalizacao'] = '2';
        } else {
            $('.totalizacao_1').show();
            $('.totalizacao_2').hide();
            arrQuery['calculo_totalizacao'] = '1';
        }

        let search = [];
        $.each(arrQuery, function (i, v) {
            search.push(i + '=' + v);
        });
        query_string = search.join('&');
        $('#pdf').prop('href', "<?= site_url('apontamento_relatorios/pdf'); ?>/" + query_string);
    });


    function mesAnterior() {
        let depto = '<?= $depto ?>';
        let diretoria = parseInt('<?= $id_diretoria ?>');
        let semestre = parseInt('<?= $semestre ?>');
        let mes_ano = moment('<?= $ano; ?>-<?= $mes; ?>-01');

        if (mes_ano.format('MM') === '07' && semestre === 2) {
            semestre = 1;
        } else {
            mes_ano = mes_ano.subtract(1, 'month');
            semestre = Math.ceil(mes_ano.format('Q') / 2);
        }

        let search = 'depto=' + depto + '&diretoria=' + diretoria + '&mes=' + mes_ano.format('MM') + '&ano=' + mes_ano.format('YYYY') + '&semestre=' + semestre;
        window.location.href = '<?= site_url('ei/relatorios/medicao'); ?>/q?' + search;
    }


    function mesSeguinte() {
        let depto = '<?= $depto ?>';
        let diretoria = parseInt('<?= $id_diretoria ?>');
        let semestre = parseInt('<?= $semestre ?>');
        let mes_ano = moment('<?= $ano; ?>-<?= $mes; ?>-01');

        if (mes_ano.format('MM') === '06') {
            mes_ano = mes_ano.add(1, 'month');
        } else if (mes_ano.format('MM') === '07' && semestre === 1) {
            semestre = 2;
        } else {
            mes_ano = mes_ano.add(1, 'month');
            semestre = Math.ceil(mes_ano.format('Q') / 2);
        }

        let search = 'depto=' + depto + '&diretoria=' + diretoria + '&mes=' + mes_ano.format('MM') + '&ano=' + mes_ano.format('YYYY') + '&semestre=' + semestre;
        window.location.href = '<?= site_url('ei/relatorios/medicao'); ?>/q?' + search;
    }


    /*function fecharMes() {
        $.ajax({
            'url': '<?php //echo site_url('ei/relatorios/ajax_save_medicao') ?>',
            'type': 'POST',
            'data': $('form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#fechar_mes').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status === true) {
                    alert('Mês fechado com sucesso!');
                } else {
                    alert(json.status);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Não foi possível fechar o mês');
            },
            'complete': function () {
                $('#fechar_mes').prop('disabled', false);
            }
        });
    }*/


    function recuperarMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/relatorios/recuperar_medicao_mensal') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                // $('#form')[0].reset();
                $('#btnRecuperar, #btnSave').attr('disabled', true);
                $('#btnRecuperar').text('Recuperando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json.alocacao, function (key, value) {
                        $('#form [name="' + key + '"]').val(value);
                    });
                    $.each(json.funcoes, function (id_funcao, funcao) {
                        $.each(funcao, function (key3, value3) {
                            $('#form [name="' + key3 + '[' + id_funcao + ']"]').val(value3);
                        });
                    });
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnRecuperar, #btnSave').attr('disabled', false);
                $('#btnRecuperar').text('Recuperar');
            }
        });
    }


    function salvarMedicao() {
        $('#form [name="observacoes"]').val($('#observacoes').val());
        $.ajax({
            'url': '<?= site_url('ei/relatorios/salvar_medicao_mensal') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnRecuperar, #btnSave').attr('disabled', false);
                $('#btnSave').text('Salvando...');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Medição mensal salva com sucesso.');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnRecuperar, #btnSave').attr('disabled', false);
                $('#btnSave').text('Salvar');
            }
        });
    }


    function calcularResultado() {
        let receita_efetuada = $('.receita_efetuada').map(function () {
            return parseFloat((this.value).replace('.', '').replace(',', '.'));
        }).get();

        let pagamentos_efetuados = $('.pagamentos_efetuados').map(function () {
            return parseFloat((this.value).replace('.', '').replace(',', '.'));
        }).get();

        let resultados = $('.resultado').map(function (i) {
            let resultado = receita_efetuada[i] - pagamentos_efetuados[i];
            if (isNaN(resultado)) {
                this.value = '0,0';
            } else {
                this.value = (resultado).toLocaleString('pt-BR', {
                    'minimumFractionDigits': 2,
                    'maximumFractionDigits': 2
                });
            }
            return resultado;
        }).get();

        $('.resultado_percentual').map(function (i) {
            let resultado_percentual = resultados[i] / receita_efetuada[i] * 100;
            if (isNaN(resultado_percentual)) {
                this.value = '0,0';
            } else {
                this.value = (resultado_percentual).toLocaleString('pt-BR', {
                    'minimumFractionDigits': 1,
                    'maximumFractionDigits': 1
                });
            }
        });
    }

</script>

</body>
</html>