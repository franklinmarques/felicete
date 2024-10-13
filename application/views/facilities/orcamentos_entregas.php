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

    .btn_fornecedor {
        border-radius: 1px;
        border-width: 2px !important;
        border-style: outset solid solid outset !important;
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
                    <li class="active">Gerenciar orçamentos e entregas</li>
                </ol>
                <button class="btn btn-info" onclick="addOrcamentoEntrega()"><i
                            class="glyphicon glyphicon-plus"></i>
                    Novo orçamento/entrega
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-bordered table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <!--<tr>
                        <th colspan="7" class="text-center">Orçamento</th>
                        <th colspan="3" class="text-center">Empresa(s)</th>
                    </tr>-->
                    <tr>
                        <th>Orçamento</th>
                        <th>Data</th>
                        <th>Tipo</th>
                        <th>Empresa orçada</th>
                        <th>Orçamento</th>
                        <th>Contratada</th>
                        <th>Status</th>
                        <th>IQ</th>
                        <th>Observações</th>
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
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de orçamento/entrega</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-2">
                                        <input name="data" class="form-control data text-center" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Tipo</label>
                                    <div class="col-md-2">
                                        <?= form_dropdown('tipo', $tipos, '', 'class="form-control" onchange="filtrarFornecedores();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Produto/serviço</label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_subtipo', ['' => 'selecione...'], '', 'class="form-control" onchange="filtrarFornecedores();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('empresas_orcadas[]', $empresas, [], 'id="empresas_orcadas" class="demo1"'); ?>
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
        <div class="modal fade" id="modal_fornecedor" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de orçamento/entrega</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_fornecedor" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_orcamento"/>

                            <ul class="nav nav-tabs" role="tablist" style="font-weight: bold;">
                                <li role="presentation" class="active">
                                    <a href="#fornecedor_detalhes" aria-controls="fornecedor_detalhes" role="tab"
                                       data-toggle="tab">Detalhes</a>
                                </li>
                                <li role="presentation">
                                    <a href="#fornecedor_status" aria-controls="fornecedor_status" role="tab"
                                       data-toggle="tab">Status</a>
                                </li>
                                <li role="presentation">
                                    <a href="#fornecedor_iq" aria-controls="fornecedor_iq" role="tab"
                                       data-toggle="tab">Í.Q.</a>
                                </li>
                                <li role="presentation">
                                    <a href="#fornecedor_obs" aria-controls="fornecedor_obs" role="tab"
                                       data-toggle="tab">Observações</a>
                                </li>
                            </ul>

                            <div class="form-body">

                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active" id="fornecedor_detalhes">
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Preço</label>
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-addon">R$</span>
                                                    <input name="preco" class="form-control valor" type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                            <label class="control-label col-md-1">Frete</label>
                                            <div class="col-md-3">
                                                <div class="input-group">
                                                    <span class="input-group-addon">R$</span>
                                                    <input name="frete" class="form-control valor" type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                            <label class="control-label col-md-1">Desconto</label>
                                            <div class="col-md-2">
                                                <div class="input-group">
                                                    <input name="desconto" class="form-control porcentagem" type="text">
                                                    <span class="input-group-addon">%</span>
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Prazo de entrega</label>
                                            <div class="col-md-2">
                                                <input name="prazo_entrega" class="form-control data text-center"
                                                       type="text"
                                                       placeholder="dd/mm/aaaa">
                                                <span class="help-block"></span>
                                            </div>
                                            <label class="control-label col-md-3">Validade da proposta</label>
                                            <div class="col-md-2">
                                                <input name="validade_proposta" class="form-control data text-center"
                                                       type="text"
                                                       placeholder="dd/mm/aaaa">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Contato</label>
                                            <div class="col-md-10">
                                                <input name="contato" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Telefone</label>
                                            <div class="col-md-4">
                                                <input name="telefone" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                            <label class="control-label col-md-1">E-mail</label>
                                            <div class="col-md-5">
                                                <input name="email" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="fornecedor_status">
                                        <div class="row form-group">
                                            <label class="control-label col-md-3">Status do orçamento</label>
                                            <div class="col-md-4">
                                                <?= form_dropdown('status', $status, '', 'class="form-control"') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="fornecedor_iq">
                                        <div class="row form-group">
                                            <label class="control-label col-md-3">Índice de Qualidade</label>
                                            <div class="col-md-2">
                                                <?= form_dropdown('iq', $iq, '', 'class="form-control"') ?>
                                            </div>
                                        </div>
                                    </div>

                                    <div role="tabpanel" class="tab-pane" id="fornecedor_obs">
                                        <div class="row form-group">
                                            <div class="col-md-12">
                                                <label class="control-label">Observações do orçamento</label>
                                                <textarea name="observacoes" class="form-control" rows="5"></textarea>
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveFornecedor" onclick="saveOrcamentoFornecedor()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
        document.title = 'CORPORATE RH - LMS - Itens de Facilities';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

    let table;
    let demo1;

    $(document).ready(function () {
        $('.data').mask('00/00/0000');
        $('.valor').mask('##.###.##0,00', {'reverse': true});
        $('.porcentagem').mask('#00,0', {reverse: true});

        //datatables
        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('facilities/orcamentos_entregas/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'className': 'text-right',
                    'targets': [0]
                },
                {
                    'width': '50%',
                    'targets': [3, 8]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 2, 5, 6, 7]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css('cursor', 'pointer')
                            .addClass('btn_fornecedor')
                            .on('click', function () {
                                editOrcamentoFornecedor(rowData[10]); // id
                            });
                    },
                    'targets': [4]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css('cursor', 'pointer')
                            .addClass('btn_fornecedor')
                            .on('click', function () {
                                editEmpresaContratada(rowData[10]); // id
                            });
                        if (rowData[col] === '1') {
                            $(td).html('<i style="font-size: 2rem;" class="text-success fa fa-check"></i>');
                        } else if (rowData[col] === '0') {
                            $(td).html('<i style="font-size: 2rem;" class="text-danger fa fa-times"></i>');
                        } else {
                            $(td).html('');
                        }
                    },
                    'orderable': false,
                    'searchable': false,
                    'targets': [5]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ],
            'rowsGroup': [0, 1, 2, -1]
        });

        demo1 = $('.demo1').bootstrapDualListbox({
            'nonSelectedListLabel': 'Empresas disponíveis',
            'selectedListLabel': 'Empresas orçadas',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

    });


    function addOrcamentoEntrega() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form [name="id"]').val('');
        $('#form [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#empresas_orcadas, #empresas_contratadas').html('');

        demo1.bootstrapDualListbox('refresh', true);

        $('.combo_nivel1').hide();
        $('.modal-title').text('Novo orçamento/entrega');
        $('#modal_form').modal('show');
    }


    function editOrcamentoEntrega(id) {
        $.ajax({
            'url': '<?= site_url('facilities/orcamentos_entregas/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                $('#form [name="id_subtipo"]').html($(json.subtipos).html());
                $('#empresas_orcadas').html($(json.empresas_orcadas).html());
                $.each(json.orcamento, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form [name="' + key + '"]').val(value);
                    } else {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });

                demo1.bootstrapDualListbox('refresh', true);

                $('.modal-title').text('Editar orçamento/entrega');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function filtrarFornecedores() {
        let tipo = $('#form [name="tipo"]').val();
        let subtipo = $('#form [name="id_subtipo"]').val();
        let fornecedores = $('#empresas_orcadas').val();
        $.ajax({
            'url': '<?= site_url('facilities/orcamentos_entregas/filtrar_fornecedores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'tipo': tipo,
                'subtipo': subtipo,
                'fornecedores': fornecedores,
            },
            'beforeSend': function () {
                $('#form [name="tipo"], #form [name="subtipo"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form [name="id_subtipo"]').html($(json.subtipos).html());
                $('#empresas_orcadas').html($(json.fornecedores_orcados).html());

                demo1.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#form [name="tipo"], #form [name="subtipo"]').prop('disabled', false);
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        $.ajax({
            'url': '<?= site_url('facilities/orcamentos_entregas/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteOrcamentoEntrega(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('facilities/orcamentos_entregas/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function editOrcamentoFornecedor(id) {
        $.ajax({
            'url': '<?= site_url('facilities/orcamentos_entregas/ajax_edit_empresa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_fornecedor')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#form_fornecedor [name="' + key + '"]').val(value);
                });

                $('.modal-title').text('Editar orçamento/entrega');
                $('#modal_fornecedor').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveOrcamentoFornecedor() {
        $.ajax({
            'url': '<?= site_url('facilities/orcamentos_entregas/ajax_save_empresa') ?>',
            'type': 'POST',
            'data': $('#form_fornecedor').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveFornecedor').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_fornecedor').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveFornecedor').text('Salvar').attr('disabled', false);
            }
        });
    }


    function editEmpresaContratada(id) {
        $.ajax({
            'url': '<?= site_url('facilities/orcamentos_entregas/edit_empresa_contratada') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
