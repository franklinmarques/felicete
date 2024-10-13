<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Banco de Horas de Educação Inclusiva</title>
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
        <?php if (!empty($cabecalho) and false): ?>
            <table id="table" class="table table-condensed" style="width: 100%">
                <tr>
                    <td style="width: auto;">
                        <?php if ($this->input->get('aprovacao')): ?>
                            <img src="<?= base_url('imagens/usuarios/' . 'CPS-ANGEL.jpg') ?>"
                                 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <?php else: ?>
                            <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>"
                                 style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <?php endif; ?>
                    </td>
                    <td style="width: 100%; vertical-align: top;">
                        <p>
                            <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                                 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                        </p>
                        <?php if ($is_pdf == false and !isset($btn_upload_medicoes)): ?>
                            <div class="text-right">
                                <button type="button" class="btn btn-info"
                                        onclick="imprimirUsuarioFrequencias();"><i
                                            class="glyphicon glyphicon-print"></i> Imprimir
                                </button>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            </table>
        <?php endif; ?>
        <table id="table_2" class="table table-condensed" style="width: 100%;">
            <thead>
            <tr style='border-top: 5px solid #ddd;'>
                <th colspan="3" style="padding-bottom: 8px; text-align: center;">
                    <h2 class="text-center" style="font-weight: bold;">MEDIÇÃO DE SERVIÇOS PRESTADOS</h2>
                    <?php if (empty($btn_upload_medicoes) and $is_pdf == false): ?>
                        <button type="button" class="btn btn-info" style="float: right;"
                                onclick="imprimirUsuarioFrequencias();"><i
                                    class="glyphicon glyphicon-print"></i> Imprimir
                        </button>
                    <?php endif; ?>
                </th>
            </tr>
            <?php if (isset($btn_upload_medicoes)): ?>
                <tr>
                    <td colspan="3" class="text-right">
                        <?php if ($this->session->userdata('nivel') != NIVEL_ACESSO_CLIENTE_NIVEL_2): ?>
                            <div class="checkbox">
                                <label>
                                    <input type="checkbox" value="1" id="incluir_cabecalho">
                                    Incluir cabeçalho na impressão
                                </label>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
            </thead>
            <tbody>
            <tr>
                <td colspan="3">
                    <span style="font-weight: bold;">Tipo de serviço prestado:</span> <?= $funcao; ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-nowrap">
                    <span style="font-weight: bold;">Nome:</span> <?= $profissional; ?>
                </td>
                <td>
                    <span style="font-weight: bold;">CNPJ:</span> <?= $cnpj; ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-nowrap">
                    <span style="font-weight: bold;">Posto:</span> <?= $escola; ?>
                </td>
                <td>
                    <span style="font-weight: bold;">Mês/ano:</span> <?= $mes_ano; ?>
                </td>
            </tr>
            <tr>
                <td colspan="2" class="text-nowrap">
                    <?php if ($is_pdf === true): ?>
                        <span style="font-weight: bold;">Total de dias:</span> <?= $total_dias; ?>
                    <?php else: ?>
                        <div class="form-inline">
                            <div class="form-group">
                                <label for="total_dias">Total de dias:</label>
                                <input type="text" id="total_dias" value="<?= $total_dias; ?>"
                                       class="form-control dia input-sm"
                                    <?= in_array($this->session->userdata('nivel'), [5, 24, 25]) ? 'readonly' : ''; ?>
                                       style="width: 50px;" autocomplete="off">
                            </div>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($is_pdf === true): ?>
                        <span style="font-weight: bold;">Total de horas:</span> <?= $total_horas; ?>
                    <?php else: ?>
                        <div class="form-inline">
                            <div class="form-group">
                                <label for="total_horas">Total de horas:</label>
                                <input type="text" id="total_horas" style="width: 80px;"
                                       value="<?= $total_horas; ?>" <?= in_array($this->session->userdata('nivel'), [5, 24, 25]) ? 'readonly' : ''; ?>
                                       class="form-control text-center hora input-sm" placeholder="hhh:mm"
                                       autocomplete="off">
                            </div>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
            <tr>
                <td class="text-center" style="vertical-align: bottom;">
                    <?php if (strlen($assinatura_digital_prestador) > 0): ?>
                        <img src="<?= base_url('imagens/usuarios/' . $assinatura_digital_prestador) ?>" align="center"
                             style="height: auto; width: auto; max-height: 70px; max-width:200px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <br>
                    <?php else: ?>
                        <br><br>
                    <?php endif; ?>
                    _________________________________________<br>
                    <span style="font-weight: bold;">Assinatura prestador</span>
                </td>
                <td class="text-center" style="vertical-align: bottom;">
                    <?php if (strlen($assinatura_digital_coordenador) > 0): ?>
                        <img src="<?= base_url('imagens/usuarios/' . $assinatura_digital_coordenador) ?>" align="center"
                             style="height: auto; width: auto; max-height: 70px; max-width:200px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <br>
                    <?php else: ?>
                        <br><br>
                    <?php endif; ?>
                    _________________________________________<br>
                    <span style="font-weight: bold;">Coordenador/Supervisor ANGEL</span>
                </td>
                <td class="text-center" style="vertical-align: bottom;">
                    <?php if (isset($assinatura_digital_aprovacao) and strlen($assinatura_digital_aprovacao) > 0): ?>
                        <img src="<?= base_url('arquivos/ei/assinatura_digital/' . $assinatura_digital_aprovacao) ?>"
                             align="center"
                             style="height: auto; width: auto; max-height: 70px; max-width:200px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <br>
                    <?php elseif (strlen($assinatura_digital_supervisor) > 0): ?>
                        <img src="<?= base_url('imagens/usuarios/' . $assinatura_digital_supervisor) ?>" align="center"
                             style="height: auto; width: auto; max-height: 70px; max-width:200px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <br>
                    <?php else: ?>
                        <br><br>
                    <?php endif; ?>
                    _________________________________________<br>
                    <span style="font-weight: bold;">Diretor/Coordenador Unidade</span>
                </td>
            </tr>
            <tr>
                <td class="text-center">
                    <span style="font-weight: bold;">Data:</span>
                    <?= $data_atual ?>&emsp;&emsp;
                </td>
                <td class="text-center">
                    <span style="font-weight: bold;">Data:</span>
                    <?= $data_atual ?>&emsp;&emsp;
                </td>
                <td class="text-center">
                    <span style="font-weight: bold;">Data:</span>
                    <?= $data_atual ?>&emsp;&emsp;
                </td>
            </tr>
            </tbody>
        </table>

    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <div>
        <table id="livro_ata" class="table table-condensed table-bordered" style="width: 100%; border-spacing: 0;"
               style="border-radius: 0 !important;">
            <thead>
            <tr class="active">
                <th rowspan="2">Dia</th>
                <th colspan="2">Manhã</th>
                <th colspan="2">Tarde</th>
                <th colspan="2">Noite</th>
                <th rowspan="2">Observações</th>
            </tr>
            <tr class="active">
                <th>Entrada<?= $horario_real ?></th>
                <th>Saída<?= $horario_real ?></th>
                <th>Entrada<?= $horario_real ?></th>
                <th>Saída<?= $horario_real ?></th>
                <th>Entrada<?= $horario_real ?></th>
                <th>Saída<?= $horario_real ?></th>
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
                    <td class="text-center"><?= $row->dia; ?></td>
                    <td class="text-center"><?= $status[$row->status_entrada_1] ?? $row->horario_entrada_1; ?></td>
                    <td class="text-center"><?= $status[$row->status_saida_1] ?? $row->horario_saida_1; ?></td>
                    <td class="text-center"><?= $status[$row->status_entrada_2] ?? $row->horario_entrada_2; ?></td>
                    <td class="text-center"><?= $status[$row->status_saida_2] ?? $row->horario_saida_2; ?></td>
                    <td class="text-center"><?= $status[$row->status_entrada_3] ?? $row->horario_entrada_3; ?></td>
                    <td class="text-center"><?= $status[$row->status_saida_3] ?? $row->horario_saida_3; ?></td>
                    <td width="50%"><?= nl2br($row->observacoes); ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

    </div>

</div>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    // $('.dia').mask('00');
    // $('.hora').mask('##00:00');

    function imprimirUsuarioFrequencias() {
        let q = ('<?= $query_string ?>').split('&');
        q.push('total_dias=' + $('#total_dias').val());
        q.push('total_horas=' + $('#total_horas').val());
        q.push('cabecalho=' + ($('#incluir_cabecalho').is(':checked') ? '1' : ''));

        window.open('<?= site_url('ei/relatorios/pdf_usuario_frequencias') . '/q?'; ?>' + q.join('&'), '_blank');
    }

</script>

</body>
</html>