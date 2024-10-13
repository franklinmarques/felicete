<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    #table_processing,
    #table_funcionarios_processing,
    #table_cuidadores_processing,
    #table_controle_materiais_processing,
    #table_colaboradores_processing {
        position: fixed;
        font-weight: bold;
        left: 56%;
        color: #c9302c;
        font-size: 16px;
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

    #nome_mes_atual,
    #nome_mes_seguinte {
        text-transform: capitalize;
    }

    #dias_folga .btn,
    #dias_folga_2 .btn {
        padding: 7px 2px;
    }

    #dias_folga .btn-default.active,
    #dias_folga_2 .btn-default.active {
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    #dias_folga .btn-default.active:hover,
    #dias_folga_2 .btn-default.active:hover {
        color: #fff;
        background-color: #0069d9;
        border-color: #0062cc;
    }

    .text-nowrap {
        white-space: nowrap;
    }

    .date-width {
        padding-right: 3px !important;
        padding-left: 3px !important;
        text-align: center;
        vertical-align: middle !important;
        white-space: normal;
    }

    .evento, .desconto_mes, .total_horas_mes {
        border-radius: 1px;
        border-width: 2px !important;
        border-style: outset solid solid outset !important;
    }

    .DTFC_RightWrapper {
        display: none;
    }

    .table_apontamento > tbody > tr > td {
        background-color: #fff;
    }

    .table_apontamento > tbody > tr > td:hover {
        background-color: #e8e8e8;
    }

    .table_apontamento > tbody > tr > td.colaborador-success,
    .table_apontamento > tbody > tr > td.date-width-success {
        color: #fff;
        background-color: #5cb85c !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-success:hover,
    .table_apontamento > tbody > tr > td.date-width-success:hover {
        background-color: #47a447 !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-primary,
    .table_apontamento > tbody > tr > td.date-width-primary {
        color: #fff;
        background-color: #337ab7 !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-primary:hover,
    .table_apontamento > tbody > tr > td.date-width-primary:hover {
        background-color: #23527c;
    }

    .table_apontamento > tbody > tr > td.colaborador-info,
    .table_apontamento > tbody > tr > td.date-width-info {
        color: #fff;
        background-color: #5bc0de !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-info:hover,
    .table_apontamento > tbody > tr > td.date-width-info:hover {
        background-color: #23527c;
    }

    .table_apontamento > tbody > tr > td.date-width-warning {
        /*color: #fff;*/
        background-color: #f0ad4e !important;
    }

    .table_apontamento > tbody > tr > td.date-width-warning:hover {
        background-color: #ed9c28 !important;
    }

    .table_apontamento > tbody > tr > td.date-width-danger {
        color: #fff;
        background-color: #d9534f !important;
    }

    .table_apontamento > tbody > tr > td.date-width-danger:hover {
        background-color: #d2322d !important;
    }

    #insumos .table tr td:first-child, insumos .table tr td:last-child {
        width: 50%;
    }


</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">ICOM - Medição/Notas</li>
                </ol>

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= $meses[date('m')] . ' ' . date('Y') ?></span>
                        <div style="float:right; margin-top: -0.5%;">
                            <button id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
                                    onclick="mesAnterior()">
                                <i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
                            </button>
                            <button title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
                                    onclick="mesSeguinte()">
                                <span class="hidden-xs hidden-sm">Mês seguinte</span> <i
                                        class="glyphicon glyphicon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" style="font-size: 13px; font-weight: bolder" class="active"><a
                                        href="#medicao" aria-controls="medicao" role="tab"
                                        data-toggle="tab">Medição</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#notas_fiscais" aria-controls="notas_fiscais" role="tab"
                                        data-toggle="tab">Notas fiscais</a></li>
                            </li>
                        </ul>

                        <div class="tab-content" style="border: 1px solid #ddd; border-top-width: 0;">
                            <div role="tabpanel" class="tab-pane active" id="medicao">
                                <br>
                                <form id="filtro_medicao" class="form" autocomplete="off">
                                    <div class="row from-inline" style="margin: 0 2px;">
                                        <div class="col col-sm-3">
                                            <label style="font-size:14px;">Colaborador(a)</label>
                                            <select name="profissional" class="form-control input-sm">
                                                <option value="<?= $id_usuario ?>"><?= $nome_usuario ?></option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Data início</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_inicio" placeholder="dd/mm/aaaa"
                                                   onchange="table_medicao.ajax.reload();">
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Data término</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_termino" placeholder="dd/mm/aaaa"
                                                   onchange="table_medicao.ajax.reload();">
                                        </div>
                                    </div>
                                </form>
                                <table id="table_medicao"
                                       class="table table-hover table-striped table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Colaborador(a)
                                        </th>
                                        <th colspan="3" class="warning text-center">Entrada</th>
                                        <th colspan="3" class="warning text-center">Saída</th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Qtde. horas
                                            trabalho
                                        </th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Gap Ent./Saí.
                                        </th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Banco horas</th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Desc. folha</th>
                                    </tr>
                                    <tr>
                                        <th class="warning">Dia/mês</th>
                                        <th class="warning">Hora</th>
                                        <th class="warning">Tipo evento</th>
                                        <th class="warning">Dia/mês</th>
                                        <th class="warning">Hora</th>
                                        <th class="warning">Tipo evento</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <br>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="notas_fiscais">
                                <br>
                                <form id="filtro_notas_fiscais" class="form" autocomplete="off">
                                    <div class="row from-inline" style="margin: 0 2px;">
                                        <div class="col col-sm-3">
                                            <label style="font-size:14px;">Colaborador(a)</label>
                                            <select name="profissional" class="form-control input-sm">
                                                <option value="<?= $id_usuario ?>"><?= $nome_usuario ?></option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Data início</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_inicio" placeholder="dd/mm/aaaa"
                                                   onchange="table_notas_fiscais.ajax.reload();">
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Data término</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_termino" placeholder="dd/mm/aaaa"
                                                   onchange="table_notas_fiscais.ajax.reload();">
                                        </div>
                                    </div>
                                </form>
                                <table id="table_notas_fiscais"
                                       class="table table-hover table-striped table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th>Mês</th>
                                        <th>Valor a receber (R$)</th>
                                        <th>N&ordm; nota</th>
                                        <th nowrap>Data emissão</th>
                                        <th>Código alfa</th>
                                        <th>Status</th>
                                        <th>Ação</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <div id="modal_nota_fiscal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar nota fiscal</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_nota_fiscal" class="form-horizontal">
                            <input type="hidden" name="id" value="">
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">N&ordm; nota</label>
                                <div class="col col-sm-7">
                                    <input type="text" name="nota_fiscal_pagto" class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Data emissão</label>
                                <div class="col col-sm-3">
                                    <input type="text" name="data_emissao_pagto" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Código alfa</label>
                                <div class="col col-sm-7">
                                    <input type="text" name="codigo_alfa_pagto" class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Status</label>
                                <div class="col col-sm-7">
                                    <select name="status_pagto" class="form-control">
                                        <option value="">Validar valor</option>
                                        <option value="1">Eu concordo com o valor a ser pago</option>
                                    </select>
                                </div>
                            </div>

                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="brnSaveNotaFiscal"
                                onclick="saveNotaFiscal();">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Medição/Notas ICOM';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script
        src="<?= base_url('assets/js/jquery.fileDownload-master/src/Scripts/jquery.fileDownload.js'); ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/adapters/jquery.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.maskMoney.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment-with-locales.min.js'); ?>"></script>

<script>

    let table, table_medicao, table_notas_fiscais;
    let tabs = 2;
    let tabs_max = 2;
    let data_mes_atual = moment().locale('pt-br');

    $('.data').mask('00/00/0000');
    $('.hora').mask('00:00');
    $('.hora_completa').mask('00:00:00');
    $('.banco_horas').mask('Z00:00', {
        'translation': {
            'Z': {
                'pattern': /[\-\+]/, 'optional': true
            }
        }
    });
    $('.hora_mes').mask('#00:00', {'reverse': true});
    $('.horas2').mask('Z###00:00', {
        'reverse': true,
        'translation': {
            ':': {
                'pattern': /:-/, 'optional': true
            },
            '0': {
                'pattern': /[0-9]-/, 'optional': true
            },
            '#': {
                'pattern': /[0-9]-/, 'optional': true
            },
            'Z': {
                'pattern': /-/, 'optional': true
            }
        }
    });
    $('.valor').mask('##.###.##0,00', {'reverse': true});
    $('.numero').mask('00000000000');

    $('.descritivo_feedback').ckeditor({
        'height': '150',
        'toolbarGroups': [{
            'name': 'basicstyles',
            'groups': ['basicstyles']
        },
            {
                'name': 'links',
                'groups': ['links']
            },
            {
                'name': 'paragraph',
                'groups': ['list']
            },
            // {
            // 	'name': 'insert',
            // 	'groups': ['insert']
            // },
            {
                'name': 'styles',
                'groups': ['styles']
            },
            {
                'name': 'about',
                'groups': ['about']
            }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
        'removeButtons': 'Strike,Subscript,Superscript,NewPage,Preview,Save,Anchor,Styles,Specialchar,Flash,PageBreak,Slideshow'
    });

    $(document).ready(function () {
        busca = $('#busca').serialize();
        var language = "<?= base_url('assets/datatables/lang_pt-br.json'); ?>";


        table_medicao = $('#table_medicao').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'ajax': {
                'url': '<?= site_url('icom/medicao_notas/listar_medicao') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.mes = data_mes_atual.format('MM');
                    d.ano = data_mes_atual.format('YYYY');
                    d.filtro = $('#filtro_medicao').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    // $('#filtro_medicao [name="profissional"]').html($(json.colaboradores).html());
                    $('#filtro_medicao [name="escola"]').html($(json.escolas).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8, 10]
                }
            ],
            'drawCallback': function () {
                atualizarMesAno();
            }
        });

        table_notas_fiscais = $('#table_notas_fiscais').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'ajax': {
                'url': '<?= site_url('icom/medicao_notas/listar_notas_fiscais') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.mes = data_mes_atual.format('MM');
                    d.ano = data_mes_atual.format('YYYY');
                    d.filtro = $('#filtro_notas_fiscais').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#filtro_notas_fiscais [name="escola"]').html($(json.escolas).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [4]
                },
                {
                    'width': '25%',
                    'targets': [1, 2, 4, 5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ],
            'drawCallback': function () {
                atualizarMesAno();
            }
        });

    });


    function mesAnterior() {
        data_mes_atual.subtract(1, 'month');
        reloadTable(true);
    }


    function mesSeguinte() {
        if ($('#mes_seguinte').hasClass('disabled')) {
            return false;
        }
        data_mes_atual.add(1, 'month');
        reloadTable(true);
    }


    function reloadTable(reset = false) {
        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();
        $('#mes_ano').append('&ensp;(Processando - Aguarde...)');
        table_medicao.ajax.reload(null, reset);
        table_notas_fiscais.ajax.reload(null, reset);
    }


    function atualizarMesAno() {
        tabs = tabs - 1;
        if (tabs === 0) {
            $('#mes_ano').html(data_mes_atual.format('MMMM') + ' ' + data_mes_atual.format('YYYY'));
            tabs = tabs_max;
            $('#mes_anterior, #mes_seguinte').prop('disabled', false);
        }
    }


    function editNotaFiscal(id, mes) {
        $.ajax({
            'url': '<?= site_url('icom/medicao_notas/editar_nota_fiscal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': id,
                'mes': mes,
            },
            'beforeSend': function () {
                $('#form_nota_fiscal')[0].reset();
                $('#form_nota_fiscal [name="id"], #form_nota_fiscal [name="mes"]').val('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    $('#form_nota_fiscal [name="' + key + '"]').val(value);
                });

                $('#modal_nota_fiscal').modal('show');
            }
        });
    }


    function saveNotaFiscal() {
        $.ajax({
            'url': '<?= site_url('icom/medicao_notas/atualizar_nota_fiscal') ?>',
            'type': 'POST',
            'data': $('#form_nota_fiscal').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveNotaFiscal').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_nota_fiscal').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveNotaFiscal').text('Salvar').attr('disabled', false);
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
