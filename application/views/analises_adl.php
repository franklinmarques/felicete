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
                    <li class="active">Análises ADL - Matriz do ciclo de vida de produtos/portifólio</li>
                </ol>
                <button class="btn btn-info" onclick="addAnaliseAdl()"><i class="glyphicon glyphicon-plus"></i>
                    Nova análise ADL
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
                        <h3 class="modal-title">Formulario de análise ADL</h3>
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
                        <h3 class="modal-title">Cadastro de produtos/Unidades Estratégicas de Negócios</h3>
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
                                <button type="button" id="btnDeleteProdutos" onclick="delete_produts()"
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
        <div class="modal fade" id="modal_maturidades" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastro de grau de maturidade da indústria</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_maturidade" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-4">
                                        <label class="control-label"><strong>Grau de maturidade</strong></label>
                                        <?= form_dropdown('grau_maturidade', $graus_maturidade, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-8 text-right">
                                        <br>
                                        <button type="button" id="btnSaveMaturidade" onclick="saveMaturidade()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairMaturidade" onclick="saveMaturidade(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-12">
                                        <label class="control-label"><strong>Produto</strong></label>
                                        <select name="id_produto" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addMaturidade();">
                                    <i class="fa fa-plus"></i> Novo grau de maturidade
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_maturidades" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Análise</th>
                                    <th>Produto</th>
                                    <th>Grau maturidade</th>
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
        <div class="modal fade" id="modal_matriz_adl" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Consolidação ADL</h3>
                    </div>
                    <h3 class="text-center">MATRIZ ADL - Matriz do Ciclo de Vida do Produtos/Portifólio</h3>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col col-sm-12 text-center">
                                <?= $table_matriz_adl_legenda ?>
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
        document.title = 'CORPORATE RH - LMS - Análises ADL - Matriz do ciclo de vida de produtos/portifólio';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>

<script>

    let save_method;
    let table, table_produtos, table_maturidades, table_matriz_adl;

    google.charts.load('current', {'packages': ['corechart']});
    google.charts.setOnLoadCallback(drawChartMatrizAdl);

    $('.date').mask('00/00/0000');
    $('.numero').mask('000');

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
                'url': '<?= site_url('analises_adl/ajax_list') ?>',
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
                'url': '<?= site_url('analises_adl/ajax_list_produtos') ?>',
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

        table_maturidades = $('#table_maturidades').DataTable({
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
                'url': '<?= site_url('analises_adl/ajax_list_maturidades') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_maturidade [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_maturidade [name="id_produto"]').html($(json.produtos).html());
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

        table_matriz_adl = $('#table_matriz_adl').DataTable({
            'info': false,
            'searching': false,
            'ordering': false,
            'paging': false,
            'language': {
                'emptyTable': 'Nenhum ambiente interno encontrado'
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                }
            ]
        });

    });


    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });


    function drawChartMatrizAdl(jsonData) {
        let emptyData = new google.visualization.DataTable({
            'cols': [
                {'label': 'ID', 'type': 'string'},
                {'label': 'Posição competitiva', 'type': 'number'},
                {'label': 'Grau de maturidade', 'type': 'number'},
                {'label': 'Produto/UEN', 'type': 'string'}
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
                title: 'Posição competitiva',
                showTextEvery: 1,
                ticks: [
                    {v: 0, f: ' '},
                    {v: 1, f: 'Inviável'},
                    {v: 2, f: 'Fraco'},
                    {v: 3, f: 'Sustentável'},
                    {v: 4, f: 'Favorável'},
                    {v: 5, f: 'Forte'},
                    {v: 6, f: 'Dominante'},
                    {v: 7, f: ' '}
                ]
            },
            vAxis: {
                "minValue": 0,
                "maxValue": 5,
                showTextEvery: 1,
                title: 'Grau de maturidade',
                ticks: [
                    {v: 0, f: ' '},
                    {v: 1, f: 'Embrionário'},
                    {v: 2, f: 'Crescimento'},
                    {v: 3, f: 'Maturidade'},
                    {v: 4, f: 'Declínio'},
                    {v: 5, f: ' '}
                ]
            },
            axes: {
                x: {
                    0: {side: 'top'}
                },
                y: {
                    0: {side: 'left'}
                }
            },
            bubble: {textStyle: {fontSize: 11}}
        };

        let chart = new google.visualization.BubbleChart(document.getElementById('chart_div'));
        chart.draw(data, options);

    }


    function addAnaliseAdl() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar analise ADL');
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


    function gerenciarMaturidades(id_analise) {
        $('#form_maturidade')[0].reset();
        $('#form_maturidade [name="id"]').val('');
        $('#form_maturidade [name="id_analise"]').val(id_analise);
        $('#form_maturidade .form-group').removeClass('has-error');
        $('#form_maturidade .help-block').empty();
        $('#form_maturidade .combo_nivel1').hide();
        table_maturidades.ajax.reload(null, false);
        $('#modal_maturidades').modal('show');
    }


    function addMaturidade() {
        $('#form_maturidade')[0].reset();
        $('#form_maturidade [name="id"]').val('');
    }


    function editAnaliseAdl(id) {
        $.ajax({
            'url': '<?= site_url('analises_adl/ajax_edit') ?>',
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

                    $('#modal_form .modal-title').text('Editar analise ADL');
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
            'url': '<?= site_url('analises_adl/ajax_edit_produto') ?>',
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


    function editMaturidade(id) {
        $.ajax({
            'url': '<?= site_url('analises_adl/ajax_edit_maturidade') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_maturidade')[0].reset();
                $('#form_maturidade .form-group').removeClass('has-error');
                $('#form_maturidade .help-block').empty();
                $('#form_maturidade .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_maturidade [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function visualizarMatriz(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_adl/visualizar_matriz') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_matriz_adl').modal('show').on('shown.bs.modal', function (e) {
                        drawChartMatrizAdl(json.table);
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
            url = '<?= site_url('analises_adl/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_adl/ajax_update') ?>';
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
            'url': '<?= site_url('analises_adl/ajax_save_produtos') ?>',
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


    function saveMaturidade(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_adl/ajax_save_maturidade') ?>',
            'type': 'POST',
            'data': $('#form_maturidade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairMaturidade').text('Salvando...');
                } else {
                    $('#btnSaveMaturidade').text('Salvando...');
                }
                $('#btnSaveMaturidade, #btnSaveSairMaturidade').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_maturidade')[0].reset();
                    $('#form_maturidade [name="id"]').val('');
                    table_produtos.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_maturidades').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                if (sair) {
                    $('#btnSaveSairMaturidade').text('Salvar e sair');
                } else {
                    $('#btnSaveMaturidade').text('Salvar');
                }
                $('#btnSaveMaturidade, #btnSaveSairMaturidade').prop('disabled', false);
            }
        });
    }


    function deleteAnaliseAdl(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_adl/ajax_delete') ?>',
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
                'url': '<?= site_url('analises_adl/ajax_delete_produtos') ?>',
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
                'url': '<?= site_url('analises_adl/ajax_delete_produto') ?>',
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


    function deleteMaturidade(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_adl/ajax_delete_maturidade') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_maturidade')[0].reset();
                        $('#form_maturidade [name="id"]').val('');
                        table_maturidades.ajax.reload(null, false);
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
