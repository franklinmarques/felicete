<?php require_once APPPATH . 'views/header.php'; ?>

<style>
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
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Análise da percepção de clientes</li>
                </ol>
                <button class="btn btn-info" onclick="addAnalisePercepcao()"><i class="glyphicon glyphicon-plus"></i>
                    Novo mapa de percepção
                </button>
                <button class="btn btn-info" data-toggle="modal" data-target="#modal_pdf" style="float: right;">Sobre
                    a análise
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-condensed" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Nome da análise</th>
                        <th>Data análise</th>
                        <th>Tipo análise</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de análise de grupos</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" class="form-control text-center date" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Descrição</label>
                                    <div class="col-md-9">
                                        <textarea name="descricao" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Tipo de análise</label>
                                    <div class="col-md-8">
                                        <?= form_dropdown('tipo', $tipos_analise, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_atributos" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastramento de atributos de análise</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_atributo" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label class="control-label"><strong>Nome atributo</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-6 text-right">
                                        <button type="button" id="btnSaveAtributo" onclick="saveAtributo()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairAtributo" onclick="saveAtributo(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="col-md-3 control-label">Descritivo de nível superior</label>
                                    <div class="col-md-2">
                                        <select name="descritivo_superior" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="col-md-3 control-label">Descritivo de nível inferior</label>
                                    <div class="col-md-2">
                                        <select name="descritivo_inferior" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addAtributo();">
                                    <i class="fa fa-plus"></i> Novo atributo
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_atributos" class="table table-striped table-condensed" cellspacing="0"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Data</th>
                                    <th>Atributo</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_concorrentes" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastramento de concorrentes de análise</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_concorrente" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label class="control-label"><strong>Nome concorrente</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-6 text-right">
                                        <button type="button" id="btnSaveConcorrente" onclick="saveConcorrente()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairConcorrente"
                                                onclick="saveConcorrente(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addConcorrente();">
                                    <i class="fa fa-plus"></i> Novo concorrente
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_concorrentes" class="table table-striped table-condensed" cellspacing="0"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Data</th>
                                    <th>Concorrente</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_grupos" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastramento de grupos de concorrentes de análise</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_grupo" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label class="control-label"><strong>Nome grupo concorrentes</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-6 text-right">
                                        <button type="button" id="btnSaveGrupo" onclick="saveGrupo()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairGrupo" onclick="saveGrupo(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id_concorrentes[]', [], [], 'id="id_concorrentes" class="form-control demo1"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addGrupo();">
                                    <i class="fa fa-plus"></i> Novo grupo de concorrentes
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_grupos" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Nome grupo</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_pontuacoes" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Pontuação dos concorrentes</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col-sm-2 text-right">
                                <p class="text-primary"><strong>Pontuação:<br>Maior que 0:<br>Menor que 0:</strong></p>
                            </div>
                            <div class="col-sm-7">
                                <p class="text-primary">De -10 a 10.<br>Extremidade superior (Muito bom, muito boa,
                                    excelente, máximo...).<br>Extremidade inferior (Muito reduzido, muito pequena, muito
                                    ruim, mínimo/mínima...).</p>
                            </div>
                            <div class="col-sm-3 text-right">
                                <button type="button" id="btnSavePontuacoes" onclick="savePontuacoes()"
                                        class="btn btn-success">Salvar
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                        <div id="alert"></div>
                        <form action="#" id="form_pontuacoes" class="form-horizontal">
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body">
                                <div class="table-responsive">
                                    <table id="table_pontuacoes" class="table table-bordered table-condensed"
                                           style="width: 100%;">
                                        <thead>
                                        <tr class="active">
                                            <th>Atributos</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_mapa_consolidado" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Mapa de percepção consolidado</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col-sm-5 text-center">
                                <h4>Selecione as dimensões para análise</h4>
                            </div>
                            <div class="col-sm-7 text-right">
                                <button type="button" id="btnImprimirMapaConsolidado"
                                        onclick="imprimir_mapa_consolidado()"
                                        class="btn btn-info"><i class="fa fa-print"></i> Imprimir
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                        <div id="alert"></div>
                        <form action="#" id="form_mapa_consolidado" class="form-horizontal">
                            <input type="hidden" name="id_analise" value="">
                            <div class="form-body">
                                <div class="row">
                                    <div class="col col-sm-6">
                                        <label class="control-label">Dimensão horizontal</label>
                                        <select name="x" class="form-control superior"
                                                onchange="montarMapaConsolidado1();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                    <div class="col col-sm-6">
                                        <label class="control-label">Dimensão horizontal</label>
                                        <select name="-x" class="form-control inferior"
                                                onchange="montarMapaConsolidado2();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-6">
                                        <label class="control-label">Dimensão vertical</label>
                                        <select name="y" class="form-control superior"
                                                onchange="montarMapaConsolidado1();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                    <div class="col col-sm-6">
                                        <label class="control-label">Dimensão vertical</label>
                                        <select name="-y" class="form-control inferior"
                                                onchange="montarMapaConsolidado2();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-6 text-center">
                                        <div id="chart_div1"></div>
                                    </div>
                                    <div class="col col-sm-6 text-center">
                                        <div id="chart_div2"></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_pdf" role="dialog">
            <div class="modal-dialog" style="width: 70%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Sobre essa análise</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="500">
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Análise da percepção de clientes';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>

<script>

    let save_method;
    let table, table_atributos, table_concorrentes, table_grupos;

    google.charts.load('current', {'packages': ['corechart']});
    google.charts.setOnLoadCallback(drawChartMapaConsolidado1);
    google.charts.setOnLoadCallback(drawChartMapaConsolidado2);

    $('.date').mask('00/00/0000');

    let demo1 = $('.demo1').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Concorrentes analisados em outras análises</strong>',
        'selectedListLabel': '<strong>Concorrentes a serem adicionados ou removidos</strong>',
        'preserveSelectionOnMove': 'moved',
        'moveOnSelect': false,
        'filterPlaceHolder': 'Filtrar',
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 132,
        'infoText': false,
        'showFilterInputs': false
    });


    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_percepcao/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_atributos = $('#table_atributos').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_percepcao/ajax_list_atributos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_atributo [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_atributo [name="descritivo_superior"]').html($(json.descritivos_superiores).html());
                    $('#form_atributo [name="descritivo_inferior"]').html($(json.descritivos_inferiores).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 3]
                },
                {
                    'className': 'text-center',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [2]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_concorrentes = $('#table_concorrentes').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_percepcao/ajax_list_concorrentes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_concorrente [name="id_analise"]').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 3]
                },
                {
                    'className': 'text-center',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [2]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_grupos = $('#table_grupos').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_percepcao/ajax_list_grupos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_grupo [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#id_concorrentes').html($(json.id_concorrentes).html());
                    demo1.bootstrapDualListbox('refresh', true);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

    });


    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });


    function drawChartMapaConsolidado1(jsonData) {
        drawChartMapaConsolidado(jsonData, 'chart_div1');
    }


    function drawChartMapaConsolidado2(jsonData) {
        drawChartMapaConsolidado(jsonData, 'chart_div2');
    }


    function drawChartMapaConsolidado(jsonData, id) {
        let emptyData = new google.visualization.DataTable({
            'cols': [
                {'label': 'ID', 'type': 'string'},
                {'label': 'Preço', 'type': 'number'},
                {'label': 'Qualidade', 'type': 'number'},
                {'label': 'Concorrente', 'type': 'string'}
            ]
        });

        let data = emptyData.clone();

        if (jsonData) {
            data.addRows(jsonData);
        }

        let options = {
            'width': 400,
            'height': 300,
            'chartArea': {'left': 50, 'width': '100%'},
            'title': 'MAPA DE PERCEPÇÃO',
            'subtitle': 'Posição relativa dos concorrentes sob a ótica dos clientes',
            'legend': {'position': 'bottom'},
            'hAxis': {'title': 'Preço', 'minValue': -10, 'maxValue': 10},
            'vAxis': {'title': 'Qualidade', 'minValue': -10, 'maxValue': 10},
            'bubble': {'textStyle': {'fontSize': 11}}
        };

        let chart = new google.visualization.BubbleChart(document.getElementById(id));

        chart.draw(data, options);
    }


    function addAnalisePercepcao() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar análise de percepção');
        $('.combo_nivel1').hide();
    }


    function gerenciarAtributos(id_analise) {
        $('#form_atributo')[0].reset();
        $('#form_atributo [name="id"]').val('');
        $('#form_atributo [name="id_analise"]').val(id_analise);
        $('#form_atributo .form-group').removeClass('has-error');
        $('#form_atributo .help-block').empty();
        $('#form_atributo .combo_nivel1').hide();
        table_atributos.ajax.reload(null, false);
        $('#modal_atributos').modal('show');
    }


    function addAtributo() {
        $('#form_atributo')[0].reset();
        $('#form_atributo [name="id"]').val('');
    }


    function gerenciarConcorrentes(id_analise) {
        $('#form_concorrente')[0].reset();
        $('#form_concorrente [name="id"]').val('');
        $('#form_concorrente [name="id_analise"]').val(id_analise);
        $('#form_concorrente .form-group').removeClass('has-error');
        $('#form_concorrente .help-block').empty();
        $('#form_concorrente .combo_nivel1').hide();
        table_concorrentes.ajax.reload(null, false);
        $('#modal_concorrentes').modal('show');
    }


    function addConcorrente() {
        $('#form_concorrente')[0].reset();
        $('#form_concorrente [name="id"]').val('');
    }


    function gerenciarGrupos(id_analise) {
        $('#form_grupo')[0].reset();
        $('#form_grupo [name="id"]').val('');
        $('#form_grupo [name="id_analise"]').val(id_analise);
        $('#form_grupo .form-group').removeClass('has-error');
        $('#form_grupo .help-block').empty();
        $('#form_grupo .combo_nivel1').hide();
        table_grupos.ajax.reload(null, false);
        $('#modal_grupos').modal('show');
    }


    function addGrupo() {
        $('#form_grupo')[0].reset();
        $('#form_grupo [name="id"]').val('');
    }


    function editAnalisePercepcao(id) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                } else {
                    $.each(json, function (key, value) {
                        $('#form [name="' + key + '"]').val(value);
                    });

                    $('#modal_form .modal-title').text('Editar análise de percepção');
                    $('#modal_form').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAtributo(id) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_edit_atributo') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_atributo [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_atributo [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function editConcorrente(id) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_edit_concorrente') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_concorrente [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_concorrente [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function editGrupo(id) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_edit_grupo') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_grupo [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_grupo [name="' + key + '"]').prop('multiple') == false) {
                            $('#form_grupo [name="' + key + '"]').val(value);
                        } else {
                            $('#form_grupo [name="' + key + '[]"]').val(value);
                        }
                    });
                    demo1.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }


    function editPontuacoes(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_edit_pontuacoes') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_pontuacoes')[0].reset();
                $('#form_pontuacoes [name="id_analise"]').val(id_analise);
                $('#form_pontuacoes .form-group').removeClass('has-error');
                $('#form_pontuacoes .help-block').empty();
                $('#form_pontuacoes .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#table_pontuacoes').html(json.table);
                    $('#modal_pontuacoes').modal('show');
                }
            }
        });
    }


    function visualizarMapaConsolidado(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/visualizar_mapa_consolidado') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_mapa_consolidado')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_mapa_consolidado [name="id_analise"]').val(id_analise);
                    $('#form_mapa_consolidado [name="x"], #form_mapa_consolidado [name="y"]').html($(json.atributos).html());
                    $('#form_mapa_consolidado [name="-x"], #form_mapa_consolidado [name="-y"]').html($(json.atributos).html());
                    $('#modal_mapa_consolidado').modal('show');
                    $('#modal_mapa_consolidado').modal('show').on('shown.bs.modal', function (e) {
                        drawChartMapaConsolidado1();
                        drawChartMapaConsolidado2();
                    })
                }
            }
        });
    }


    function montarMapaConsolidado1() {
        const x = $('#form_mapa_consolidado [name="x"]').val();
        const y = $('#form_mapa_consolidado [name="y"]').val();
        $.ajax({
            'url': '<?= site_url('analises_percepcao/montar_mapa_consolidado') ?>',
            'type': 'POST',
            'data': {
                'id_analise': $('#form_mapa_consolidado [name="id_analise"]').val(),
                'x': x,
                'y': y
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_mapa_consolidado select.superior').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    drawChartMapaConsolidado1(json.data);
                }
            },
            'complete': function () {
                $('#form_mapa_consolidado select.superior').prop('disabled', false);
            }
        });
    }


    function montarMapaConsolidado2() {
        const x = $('#form_mapa_consolidado [name="-x"]').val();
        const y = $('#form_mapa_consolidado [name="-y"]').val();
        $.ajax({
            'url': '<?= site_url('analises_percepcao/montar_mapa_consolidado') ?>',
            'type': 'POST',
            'data': {
                'id_analise': $('#form_mapa_consolidado [name="id_analise"]').val(),
                'x': x,
                'y': y
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_mapa_consolidado select.inferior').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    drawChartMapaConsolidado2(json.data);
                }
            },
            'complete': function () {
                $('#form_mapa_consolidado select.inferior').prop('disabled', false);
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('analises_percepcao/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_percepcao/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_form').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSave').text('Salvar').prop('disabled', false);
            }
        });
    }


    function saveAtributo(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_save_atributo') ?>',
            'type': 'POST',
            'data': $('#form_atributo').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairAtributo').text('Salvando...');
                } else {
                    $('#btnSaveAtributo').text('Salvando...');
                }
                $('#btnSaveAtributo, #btnSaveSairAtributo').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_atributo')[0].reset();
                    $('#form_atributo [name="id"]').val('');
                    table_atributos.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_atributos').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAtributo').text('Salvar').prop('disabled', false);
                $('#btnSaveSairAtributo').text('Salvar e sair').prop('disabled', false);
            }
        });
    }


    function saveConcorrente(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_save_concorrente') ?>',
            'type': 'POST',
            'data': $('#form_concorrente').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairConcorrente').text('Salvando...');
                } else {
                    $('#btnSaveConcorrente').text('Salvando...');
                }
                $('#btnSaveConcorrente, #btnSaveSairConcorrente').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_concorrente')[0].reset();
                    $('#form_concorrente [name="id"]').val('');
                    table_concorrentes.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_concorrente').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveConcorrente').text('Salvar').prop('disabled', false);
                $('#btnSaveSairConcorrente').text('Salvar e sair').prop('disabled', false);
            }
        });
    }


    function saveGrupo(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_save_grupo') ?>',
            'type': 'POST',
            'data': $('#form_grupo').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairGrupo').text('Salvando...');
                } else {
                    $('#btnSaveGrupo').text('Salvando...');
                }
                $('#btnSaveGrupo, #btnSaveSairGrupo').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_grupo')[0].reset();
                    $('#form_grupo [name="id"]').val('');
                    table_grupos.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_grupos').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveGrupo').text('Salvar').prop('disabled', false);
                $('#btnSaveSairGrupo').text('Salvar e sair').prop('disabled', false);
            }
        });
    }


    function savePontuacoes() {
        $.ajax({
            'url': '<?= site_url('analises_percepcao/ajax_save_pontuacoes') ?>',
            'type': 'POST',
            'data': $('#form_pontuacoes').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePontuacoes').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_pontuacoes').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePontuacoes').text('Salvar').prop('disabled', false);
            }
        });
    }


    function deleteAnalisePercepcao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_percepcao/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
    }


    function deleteAtributo(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_percepcao/ajax_delete_atributo') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_atributo')[0].reset();
                        $('#form_atributo [name="id"]').val('');
                        table_atributos.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteConcorrente(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_percepcao/ajax_delete_concorrente') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_concorrente')[0].reset();
                        $('#form_concorrente [name="id"]').val('');
                        table_concorrentes.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteGrupo(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_percepcao/ajax_delete_grupo') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_grupo')[0].reset();
                        $('#form_grupo [name="id"]').val('');
                        table_grupos.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
