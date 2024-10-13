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
                    <li class="active">Análises CFE</li>
                </ol>
                <button class="btn btn-info" onclick="addAnaliseCfe()"><i class="glyphicon glyphicon-plus"></i>
                    Nova análise CFE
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
                        <h3 class="modal-title">Formulario de análise CFE</h3>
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
        <div class="modal fade" id="modal_fator_chave" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Fatores chave de sucesso</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_fator_chave" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Novo fator chave de
                                                sucesso</strong></label>
                                        <textarea name="fator_chave" class="form-control" rows="2"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id_fatores_chaves[]', [], [], 'id="avaliacao_fator_chave" class="form-control demo1"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_fatores_chave" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Data</th>
                                    <th>Fator chave de sucesso</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveFatorChaveSucesso" onclick="saveFatorChave()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" id="btnDeleteFatorChaveSucesso" onclick="deleteFatoresChaves()"
                                class="btn btn-danger">Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_peso_impacto" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Ponderação Peso x Impacto</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col-sm-2 text-right">
                                <p class="text-primary"><strong>Peso:<br>Impacto:</strong></p>
                            </div>
                            <div class="col-sm-7">
                                <p class="text-primary">De 0% a 100%.<br>1 - Muito reduzido; 2 - Reduzido; 3 - Médio; 4
                                    - Elevado; 5 - Muito elevado.</p>
                            </div>
                            <div class="col-sm-3 text-right">
                                <button type="button" id="btnSavePesoImpacto" onclick="savePesoImpacto()"
                                        class="btn btn-success">Salvar
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                        <div id="alert"></div>
                        <form action="#" id="form_peso_impacto" class="form-horizontal">
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body">
                                <div class="table-responsive">
                                    <table id="table_peso_impacto_fatores_chave"
                                           class="table table-bordered table-condensed"
                                           style="width: 100%;">
                                        <thead>
                                        <tr class="active">
                                            <th>Fatores chave de sucesso</th>
                                            <th>Peso (soma = 100)</th>
                                            <th>Impacto</th>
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
        <div class="modal fade" id="modal_consolidacao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Consolidação CFE</h3>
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
        document.title = 'CORPORATE RH - LMS - Análises CFE';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let save_method;
    let table, table_fatores_chave, table_peso_impacto_fatores_chave;


    $('.date').mask('00/00/0000');
    $('.numero').mask('000');

    let demo1 = $('.demo1').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Fatores chave de análises passados</strong>',
        'selectedListLabel': '<strong>Fatores chave a serem analisados ou excluídos</strong>',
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
                'url': '<?= site_url('analises_cfe/ajax_list') ?>',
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

        table_fatores_chave = $('#table_fatores_chave').DataTable({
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
                'url': '<?= site_url('analises_cfe/ajax_list_fator_chave') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_fator_chave [name="id_analise"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#avaliacao_fator_chave').html($(json.id_fatores_chave).html());
                    demo1.bootstrapDualListbox('refresh', true);
                    $('#btnDeleteFatorChaveSucesso').prop('disabled', demo1[0].length === 0);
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

        table_peso_impacto_fatores_chave = $('#table_peso_impacto_fatores_chave').DataTable({
            'info': false,
            'searching': false,
            'ordering': false,
            'paging': false,
            'language': {
                'emptyTable': 'Nenhum fator chave interno encontrado'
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
        $.fn.dataTable.tables({'visible': true, 'api': true}).columns.adjust();
    });


    function addAnaliseCfe() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar analise CFE');
        $('.combo_nivel1').hide();
    }


    function addFatorChave(id_analise) {
        $('#form_fator_chave')[0].reset();
        $('#form_fator_chave [name="id"]').val('');
        $('#form_fator_chave [name="id_analise"]').val(id_analise);
        $('#form_fator_chave .form-group').removeClass('has-error');
        $('#form_fator_chave .help-block').empty();
        $('#form_fator_chave .combo_nivel1').hide();
        table_fatores_chave.ajax.reload(null, false);
        $('#modal_fator_chave').modal('show');
    }


    function editAnaliseCfe(id) {
        $.ajax({
            'url': '<?= site_url('analises_cfe/ajax_edit') ?>',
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

                    $('#modal_form .modal-title').text('Editar analise CFE');
                    $('#modal_form').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editFatorChave(id) {
        $.ajax({
            'url': '<?= site_url('analises_cfe/ajax_edit_fator_chave') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_fator_chave [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_fator_chave [name="' + key + '"]').val(value);
                    });
                    $('#avaliacao_fator_chave').val(json.id);
                    demo1.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }


    function editPesoImpacto(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_cfe/ajax_edit_peso_impacto') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_peso_impacto')[0].reset();
                $('#form_peso_impacto [name="id_analise"]').val(id_analise);
                $('#form_peso_impacto .form-group').removeClass('has-error');
                $('#form_peso_impacto .help-block').empty();
                $('#form_peso_impacto .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_peso_impacto_fatores_chave.clear();
                    $.each(json.fatores_chave, function (key, row) {
                        table_peso_impacto_fatores_chave.row.add(Object.values(row)).draw();
                    });
                    $('#modal_peso_impacto').modal('show');
                }
            }
        });
    }


    function visualizarConsolidacao(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_cfe/visualizar_consolidacao') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_consolidacao .modal-body').html(json.table);
                    $('#modal_consolidacao').modal('show');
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
            url = '<?= site_url('analises_cfe/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_cfe/ajax_update') ?>';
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


    function saveFatorChave() {
        $.ajax({
            'url': '<?= site_url('analises_cfe/ajax_save_fator_chave') ?>',
            'type': 'POST',
            'data': $('#form_fator_chave').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveFatorChaveSucesso').text('Salvando...');
                $('#btnSaveFatorChaveSucesso, #btnDeleteFatorChaveSucesso').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_fator_chave')[0].reset();
                    $('#form_fator_chave [name="id"]').val('');
                    table_fatores_chave.ajax.reload(null, false);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveFatorChaveSucesso').text('Salvar');
                $('#btnSaveFatorChaveSucesso, #btnDeleteFatorChaveSucesso').prop('disabled', false);
            }
        });
    }


    function savePesoImpacto() {
        $.ajax({
            'url': '<?= site_url('analises_cfe/ajax_save_peso_impacto') ?>',
            'type': 'POST',
            'data': $('#form_peso_impacto').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePesoImpacto').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_peso_impacto').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePesoImpacto').text('Salvar').prop('disabled', false);
            }
        });
    }


    function deleteAnaliseCfe(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_cfe/ajax_delete') ?>',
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


    function deleteFatoresChaves() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_cfe/ajax_delete_fatores_chaves') ?>',
                'type': 'POST',
                'data': $('#form_fator_chave').serialize(),
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnDeleteFatorChaveSucesso').text('Excluindo...');
                    $('#btnSaveFatorChaveSucesso, #btnDeleteFatorChaveSucesso').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_fator_chave').modal('hide');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                },
                'complete': function () {
                    $('#btnDeleteFatorChaveSucesso').text('Excluir');
                    $('#btnSaveFatorChaveSucesso, #btnDeleteFatorChaveSucesso').prop('disabled', false);
                }
            });
        }
    }


    function deleteFatorChave(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_cfe/ajax_delete_fator_chave') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_fator_chave')[0].reset();
                        $('#form_fator_chave [name="id"]').val('');
                        table_fatores_chave.ajax.reload(null, false);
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
