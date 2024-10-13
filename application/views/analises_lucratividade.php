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
                    <li class="active">Matriz de Lucratividade x Mercados x Clientes</li>
                </ol>
                <button class="btn btn-info" onclick="addAnaliseLucratividade()"><i
                            class="glyphicon glyphicon-plus"></i>
                    Nova análise de lucratividade
                </button>
                <button class="btn btn-info" data-toggle="modal" data-target="#modal_pdf" style="float: right;">Sobre
                    a análise
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-condensed" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Data</th>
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
                        <h3 class="modal-title">Formulario de análise de lucratividade</h3>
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
                        <h3 class="modal-title">Cadastro de Mercados e Clientes</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_produtos" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Nome mercado/cliente</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <div class="modal-footer">
                                            <button type="button" id="btnSaveProdutos" onclick="saveProdutos()"
                                                    class="btn btn-success">Salvar
                                            </button>
                                            <button type="button" id="btnSaveSairProdutos" onclick="saveProdutos(true)"
                                                    class="btn btn-success">Salvar e sair
                                            </button>
                                            <button type="button" id="btnDeleteProdutos" onclick="deleteProdutos()"
                                                    class="btn btn-danger">Excluir
                                            </button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-2">
                                        <label class="control-label"><strong>Categoria</strong></label>
                                        <?= form_dropdown('categoria', $categorias, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label"><strong>Nível de lucratividade</strong></label>
                                        <?= form_dropdown('nivel', $niveis, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label"><strong>Potencial do
                                                mercado/cliente</strong></label>
                                        <div class="input-group">
                                            <span class="input-group-addon">$</span>
                                            <input type="text" name="potencial_valor" class="form-control valor">
                                        </div>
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
                                    <i class="fa fa-plus"></i> Novo mercado/cliente
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_produtos" class="table table-striped table-condensed" cellspacing="0"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Data</th>
                                    <th>Mercado/cliente</th>
                                    <th>Categoria</th>
                                    <th>Nível lucratividade</th>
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
        <div class="modal fade" id="modal_mapa_mercados" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Consolidação Lucratividade</h3>
                    </div>
                    <h3 class="text-center">MATRIZ DE ANÁLISE DOS FATORES CHAVE DE SUCESSO</h3>
                    <div class="modal-body form">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_mapa_clientes" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Consolidação Lucratividade</h3>
                    </div>
                    <h3 class="text-center">MATRIZ DE ANÁLISE DOS FATORES CHAVE DE SUCESSO</h3>
                    <div class="modal-body form">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
        document.title = 'CORPORATE RH - LMS - Análises Lucratividade';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let save_method;
    let table, table_produtos;


    $('.date').mask('00/00/0000');
    $('.valor').mask('##.###.##0,00', {'reverse': true});

    let demo1 = $('.demo1').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Mercados/clientes de análises passados</strong>',
        'selectedListLabel': '<strong>Mercados/clientes a serem analisados ou excluídos</strong>',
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
                'url': '<?= site_url('analises_lucratividade/ajax_list') ?>',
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
                'url': '<?= site_url('analises_lucratividade/ajax_list_produtos') ?>',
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
                    'targets': [1, 3, 4]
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
        $.fn.dataTable.tables({'visible': true, 'api': true}).columns.adjust();
    });


    function addAnaliseLucratividade() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar analise Lucratividade');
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


    function editAnaliseLucratividade(id) {
        $.ajax({
            'url': '<?= site_url('analises_lucratividade/ajax_edit') ?>',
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

                    $('#modal_form .modal-title').text('Editar analise Lucratividade');
                    $('#modal_form').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editProdutos(id) {
        $.ajax({
            'url': '<?= site_url('analises_lucratividade/ajax_edit_produtos') ?>',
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
                        $('#form_produtos [name="' + key + '"]').val(value);
                    });
                    $('#id_produtos').val(json.id);
                    demo1.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }


    function visualizarMapaMercados(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_lucratividade/visualizar_mapa_mercados') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_mapa_mercados .modal-body').html(json.table);
                    $('#modal_mapa_mercados').modal('show');
                }
            }
        });
    }


    function visualizarMapaClientes(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_lucratividade/visualizar_mapa_clientes') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_mapa_clientes .modal-body').html(json.table);
                    $('#modal_mapa_clientes').modal('show');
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
            url = '<?= site_url('analises_lucratividade/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_lucratividade/ajax_update') ?>';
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
            'url': '<?= site_url('analises_lucratividade/ajax_save_produtos') ?>',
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


    function deleteAnaliseLucratividade(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_lucratividade/ajax_delete') ?>',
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
                'url': '<?= site_url('analises_lucratividade/ajax_delete_produtos') ?>',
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
                'url': '<?= site_url('analises_lucratividade/ajax_delete_produto') ?>',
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

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
