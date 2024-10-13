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
                    <li class="active">Análises GE - Atratividade da Indústria/Segmento x Força de um Produto/Unidade de
                        Negócios
                    </li>
                </ol>
                <button class="btn btn-info" onclick="addAnaliseGe()"><i class="glyphicon glyphicon-plus"></i>
                    Nova análise GE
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
                        <th>Data</th>
                        <th>Tipo</th>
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
                        <h3 class="modal-title">Formulario de análise GE</h3>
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
                                    <label class="control-label col-md-1">Tipo</label>
                                    <div class="col-md-4">
                                        <?= form_dropdown('tipo', $tipos_analise, '', 'class="form-control"') ?>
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
        <div class="modal fade" id="modal_produtos" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastro de Produtos/Unidades Estratégicas de Negócios</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col col-sm-12 text-right">
                                <button type="button" id="btnSaveProdutos" onclick="saveProdutos()"
                                        class="btn btn-success">Salvar
                                </button>
                                <button type="button" id="btnSaveSairProdutos" onclick="saveProdutos(true)"
                                        class="btn btn-success">Salvar e sair
                                </button>
                                <button type="button" id="btnDeleteProdutos" onclick="deleteProduts()"
                                        class="btn btn-danger">Excluir
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                        <div id="alert"></div>
                        <form action="#" id="form_produtos" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">

                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Nome do produto/UEN</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Posição do produto/UEN no mercado</strong></label>
                                        <?= form_dropdown('posicao', $posicoes_produto, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id_produtos[]', [], [], 'id="id_produtos" class="form-control demo1"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addProduto();">
                                    <i class="fa fa-plus"></i> Novo produto
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_produtos" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Data</th>
                                    <th>Produto</th>
                                    <th>Posição</th>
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
        <div class="modal fade" id="modal_atratividades" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Grau de atratividade da indústria/segmento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_atratividade" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Atributos sugestão</strong></label>
                                        <?= form_dropdown('indice_padrao', $padroes_atratividade, '', 'class="form-control" onchange="selecionarPadraoAtratividade();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-8 text-right">
                                        <br>
                                        <button type="button" id="btnSaveAtratividade" onclick="saveAtratividade()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairAtratividade"
                                                onclick="saveAtratividade(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Nome atributo para análise</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Produto</strong></label>
                                        <select name="id_produto" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-2">
                                        <label class="control-label"><strong>Peso</strong></label>
                                        <div class="input-group">
                                            <input type="text" name="peso" class="form-control porcentagem">
                                            <span class="input-group-addon">%</span>
                                        </div>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-2">
                                        <label class="control-label"><strong>Classificação</strong></label>
                                        <?= form_dropdown('classificacao', $classificacoes_atratividade, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!--<div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addAtratividade();">
                                    <i class="fa fa-plus"></i> Novo atributo para análise
                                </button>
                            </div>
                        </div>-->
                        <div class="table-responsive">
                            <table id="table_atratividades" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Atributo</th>
                                    <th>Produto</th>
                                    <th>Peso (%)</th>
                                    <th>Classificação</th>
                                    <th>Índice relativo</th>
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
        <div class="modal fade" id="modal_forca_negocios" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Força do negócio (produto/unidade de negócios)</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_forca_negocio" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Atributos sugestão</strong></label>
                                        <?= form_dropdown('indice_padrao', $padroes_forca_negocio, '', 'class="form-control" onchange="selecionarPadraoForcaNegocio();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-8 text-right">
                                        <br>
                                        <button type="button" id="btnSaveAtratividade" onclick="saveForcaNegocio()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairAtratividade"
                                                onclick="saveForcaNegocio(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Nome atributo para análise</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Produto</strong></label>
                                        <select name="id_produto" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-2">
                                        <label class="control-label"><strong>Peso</strong></label>
                                        <div class="input-group">
                                            <input type="text" name="peso" class="form-control porcentagem">
                                            <span class="input-group-addon">%</span>
                                        </div>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-2">
                                        <label class="control-label"><strong>Classificação</strong></label>
                                        <?= form_dropdown('classificacao', $classificacoes_forca_negocio, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <!--<div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addForcaNegocio();">
                                    <i class="fa fa-plus"></i> Novo atributo para análise
                                </button>
                            </div>
                        </div>-->
                        <div class="table-responsive">
                            <table id="table_forca_negocios" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Atributo</th>
                                    <th>Produto</th>
                                    <th>Peso (%)</th>
                                    <th>Classificação</th>
                                    <th>Índice relativo</th>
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
        <div class="modal fade" id="modal_analise_ge" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Análise GE</h3>
                    </div>
                    <h3 class="text-center">MATRIZ DE ATRATIVIDADE DA INDÚSTRIA x VIGOR NO NEGÓCIO - GE</h3>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col col-sm-12 text-center">
                                <?= $table_analise_ge_legenda ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col col-sm-12 text-center">
                                <div id="chart_div" style="width: 900px; height: 500px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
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
        document.title = 'CORPORATE RH - LMS - Análises GE - Atratividade da Indústria/Segmento x Força de um Produto/Unidade de Negócios';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>

<script>

    let save_method;
    let table, table_produtos, table_atratividades, table_forca_negocios;

    google.charts.load('current', {'packages': ['corechart']});
    google.charts.setOnLoadCallback(drawChartAnaliseGe);

    $('.date').mask('00/00/0000');
    $('.porcentagem').mask('000');

    let demo1 = $('.demo1').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Produtos/UENs analisados anteriormente</strong>',
        'selectedListLabel': '<strong>Produtos/UENs a serem cadastrados ou excluídos</strong>',
        'preserveSelectionOnMove': 'moved',
        'moveOnSelect': false,
        'filterPlaceHolder': 'Filtrar',
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 132,
        'infoText': false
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
                'url': '<?= site_url('analises_ge/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_produtos = $('#table_produtos').DataTable({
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
                'url': '<?= site_url('analises_ge/ajax_list_produtos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_produtos [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#id_produtos').html($(json.id_produtos).html());
                    demo1.bootstrapDualListbox('refresh', true);
                    $('#btnDeleteProdutos').prop('disabled', demo1[0].length === 0);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 2]
                },
                {
                    'className': 'text-center',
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

        table_atratividades = $('#table_atratividades').DataTable({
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
                'url': '<?= site_url('analises_ge/ajax_list_atratividades') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_atratividade [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_atratividade [name="id_produto"]').html($(json.produtos).html());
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

        table_forca_negocios = $('#table_forca_negocios').DataTable({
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
                'url': '<?= site_url('analises_ge/ajax_list_forca_negocios') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_forca_negocio [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_forca_negocio [name="id_produto"]').html($(json.produtos).html());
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


    function drawChartAnaliseGe(jsonData) {
        let emptyData = new google.visualization.DataTable({
            'cols': [
                {'label': 'ID', 'type': 'string'},
                {'label': 'Vigor/posição competitiva do negócio', 'type': 'number'},
                {'label': 'Atratividade de longo prazo', 'type': 'number'},
                {'label': 'Atratividade/Força de negócio', 'type': 'string'}
            ]
        });

        let data = emptyData.clone();

        if (jsonData) {
            data.addRows(jsonData.data);
        }

        let options = {
            'width': 900,
            'height': 500,
            isStacked: 'true',
            hAxis: {
                "minValue": 0,
                "maxValue": 5,
                title: 'Vigor/posição competitiva do negócio',
                ticks: [
                    {v: 0, f: ' '},
                    {v: 1, f: 'Fraca'},
                    {v: 3, f: 'Média'},
                    {v: 5, f: 'Forte'},
                    {v: 6, f: ' '}
                ]
            },
            vAxis: {
                title: 'Atratividade de longo prazo',
                ticks: [
                    {v: 0, f: ' '},
                    {v: 1, f: 'Baixa'},
                    {v: 3, f: 'Média'},
                    {v: 5, f: 'Alta'},
                    {v: 6, f: ' '}
                ]
            },
            bubble: {textStyle: {fontSize: 11}}
        };

        let chart = new google.visualization.BubbleChart(document.getElementById('chart_div'));
        chart.draw(data, options);
    }


    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });


    function addAnaliseGe() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar analise GE');
        $('.combo_nivel1').hide();
    }


    function gerenciarProdutos(id_analise) {
        $('#form_produtos')[0].reset();
        $('#form_produtos [name="id"]').val('');
        $('#form_produtos [name="id_analise"]').val(id_analise);
        $('#form_produtos .form-group').removeClass('has-error');
        $('#form_produtos .help-block').empty();
        $('#form_produtos .combo_nivel1').hide();
        table_produtos.ajax.reload(null, false);
        $('#modal_produtos').modal('show');
    }


    function addProduto() {
        $('#form_produtos')[0].reset();
        $('#form_produtos [name="id"]').val('');
        demo1.bootstrapDualListbox('refresh', true);
    }


    function gerenciarAtratividades(id_analise) {
        $('#form_atratividade')[0].reset();
        $('#form_atratividade [name="id"]').val('');
        $('#form_atratividade [name="id_analise"]').val(id_analise);
        $('#form_atratividade .form-group').removeClass('has-error');
        $('#form_atratividade .help-block').empty();
        $('#form_atratividade .combo_nivel1').hide();
        table_atratividades.ajax.reload(null, false);
        $('#modal_atratividades').modal('show');
    }


    function addAtratividade() {
        $('#form_atratividade')[0].reset();
        $('#form_atratividade [name="id"]').val('');
    }


    function gerenciarForcaNegocios(id_analise) {
        $('#form_forca_negocio')[0].reset();
        $('#form_forca_negocio [name="id"]').val('');
        $('#form_forca_negocio [name="id_analise"]').val(id_analise);
        $('#form_forca_negocio .form-group').removeClass('has-error');
        $('#form_forca_negocio .help-block').empty();
        $('#form_forca_negocio .combo_nivel1').hide();
        table_forca_negocios.ajax.reload(null, false);
        $('#modal_forca_negocios').modal('show');
    }


    function addForcaNegocio() {
        $('#form_forca_negocio')[0].reset();
        $('#form_forca_negocio [name="id"]').val('');
    }


    function editAnaliseGe(id) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_edit') ?>',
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

                    $('#modal_form .modal-title').text('Editar analise GE');
                    $('#modal_form').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editProduto(id) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_edit_produto') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_produtos [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_produtos [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_produtos [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_produtos [name="' + key + '"]').val(value);
                        }
                    });
                    $('#id_produtos').val(json.id);
                    demo1.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }


    function editAtratividade(id) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_edit_atratividade') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_atratividade')[0].reset();
                $('#form_atratividade .form-group').removeClass('has-error');
                $('#form_atratividade .help-block').empty();
                $('#form_atratividade .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_atratividade [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function selecionarPadraoAtratividade() {
        const indice_padrao = $('#form_atratividade [name="indice_padrao"]').val();
        if (indice_padrao === '') {
            $('#form_atratividade [name="nome"], #form_atratividade [name="peso"], #form_atratividade [name="classificacao"]').val('');
            return false;
        }
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_edit_padrao_atratividade') ?>',
            'type': 'POST',
            'data': {'indice_padrao': indice_padrao},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_atratividade input, #form_atratividade select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_atratividade [name="' + key + '"]').val(value);
                    });
                }
            },
            'complete': function () {
                $('#form_atratividade input, #form_atratividade select').prop('disabled', false);
            }
        });
    }


    function editForcaNegocio(id) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_edit_forca_negocio') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_forca_negocio')[0].reset();
                $('#form_forca_negocio .form-group').removeClass('has-error');
                $('#form_forca_negocio .help-block').empty();
                $('#form_forca_negocio .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_forca_negocio [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function selecionarPadraoForcaNegocio() {
        const indice_padrao = $('#form_forca_negocio [name="indice_padrao"]').val();
        if (indice_padrao === '') {
            $('#form_forca_negocio [name="nome"], #form_forca_negocio [name="peso"], #form_forca_negocio [name="classificacao"]').val('');
            return false;
        }
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_edit_padrao_forca_negocio') ?>',
            'type': 'POST',
            'data': {'indice_padrao': indice_padrao},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_forca_negocio input, #form_forca_negocio select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_forca_negocio [name="' + key + '"]').val(value);
                    });
                }
            },
            'complete': function () {
                $('#form_forca_negocio input, #form_forca_negocio select').prop('disabled', false);
            }
        });
    }


    function visualizarAnaliseGe(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_ge/visualizar_analise_ge') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_analise_ge').modal('show').on('shown.bs.modal', function (e) {
                        drawChartAnaliseGe(json.table);
                    })
                }
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('analises_ge/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_ge/ajax_update') ?>';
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


    function saveProdutos(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_save_produtos') ?>',
            'type': 'POST',
            'data': $('#form_produtos').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairProdutos').text('Salvando...');
                } else {
                    $('#btnSaveProdutos').text('Salvando...');
                }
                $('#btnSaveProdutos, #btnSaveSairProdutos, #btnDeleteProdutos').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_produtos')[0].reset();
                    $('#form_produtos [name="id"]').val('');
                    table_produtos.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_produtos').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                if (sair) {
                    $('#btnSaveSairProdutos').text('Salvar e sair');
                } else {
                    $('#btnSaveProdutos').text('Salvar');
                }
                $('#btnSaveProdutos, #btnSaveSairProdutos, #btnDeleteProdutos').prop('disabled', false);
            }
        });
    }


    function saveAtratividade(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_save_atratividade') ?>',
            'type': 'POST',
            'data': $('#form_atratividade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairAtratividade').text('Salvando...');
                } else {
                    $('#btnSaveAtratividade').text('Salvando...');
                }
                $('#btnSaveAtratividade, #btnSaveSairAtratividade').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_atratividade')[0].reset();
                    $('#form_atratividade [name="id"]').val('');
                    table_atratividades.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_atratividades').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                if (sair) {
                    $('#btnSaveSairAtratividade').text('Salvar e sair');
                } else {
                    $('#btnSaveAtratividade').text('Salvar');
                }
                $('#btnSaveAtratividade, #btnSaveSairAtratividade').prop('disabled', false);
            }
        });
    }


    function saveForcaNegocio(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_ge/ajax_save_forca_negocio') ?>',
            'type': 'POST',
            'data': $('#form_forca_negocio').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairForcaNegocio').text('Salvando...');
                } else {
                    $('#btnSaveForcaNegocio').text('Salvando...');
                }
                $('#btnSaveForcaNegocio, #btnSaveSairForcaNegocio').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_forca_negocio')[0].reset();
                    $('#form_forca_negocio [name="id"]').val('');
                    table_forca_negocios.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_forca_negocios').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                if (sair) {
                    $('#btnSaveSairForcaNegocio').text('Salvar e sair');
                } else {
                    $('#btnSaveForcaNegocio').text('Salvar');
                }
                $('#btnSaveForcaNegocio, #btnSaveSairForcaNegocio').prop('disabled', false);
            }
        });
    }


    function deleteAnaliseGe(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_ge/ajax_delete') ?>',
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


    function deleteProdutos() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_ge/ajax_delete_produtos') ?>',
                'type': 'POST',
                'data': $('#form_produtos').serialize(),
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnDeleteProdutos').text('Excluindo...');
                    $('#btnSaveProdutos, #btnSaveSairProdutos, #btnDeleteProdutos').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_produtos').modal('hide');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                },
                'complete': function () {
                    $('#btnDeleteProdutos').text('Excluir');
                    $('#btnSaveProdutos, #btnSaveSairProdutos, #btnDeleteProdutos').prop('disabled', false);
                }
            });
        }
    }


    function deleteProduto(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_ge/ajax_delete_produto') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_produtos')[0].reset();
                        $('#form_produtos [name="id"]').val('');
                        table_produtos.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteAtratividade(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_ge/ajax_delete_atratividade') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_atratividade')[0].reset();
                        $('#form_atratividade [name="id"]').val('');
                        table_atratividades.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteForcaNegocio(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_ge/ajax_delete_forca_negocio') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_forca_negocio')[0].reset();
                        $('#form_forca_negocio [name="id"]').val('');
                        table_forca_negocios.ajax.reload(null, false);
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
