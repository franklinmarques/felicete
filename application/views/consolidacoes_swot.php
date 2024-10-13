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
<section id="main-content" class="merge-left">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Consolidações SWOT</li>
                </ol>
                <button class="btn btn-default" onclick="window.close();">
                    Fechar
                </button>
                <!--<button class="btn btn-info" onclick="add_analise_swot()"><i class="glyphicon glyphicon-plus"></i>
                    Nova análise SWOT
                </button>
                <button class="btn btn-info" data-toggle="modal" data-target="#modal_pdf" style="float: right;">Sobre
                    a análise
                </button>-->
                <br/>
                <br/>
                <h4 class="text-primary"><strong>Consolidação SWOT dos Riscos x Pontos Fortes e Pontos Fracos</strong>
                </h4>
                <table id="table_riscos" class="table table-bordered table-condensed"
                       style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th></th>
                        <th>Riscos</th>
                        <th>Ações</th>
                        <th>Ponto forte/fraco</th>
                        <th>Ações</th>
                        <th>Estratégia</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
                <hr>
                <h4 class="text-primary"><strong>Consolidação SWOT das Oportunidades x Pontos Fortes e Pontos
                        Fracos</strong>
                </h4>
                <table id="table_oportunidades" class="table table-bordered table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <tr>
                        <th></th>
                        <th>Oportunidades</th>
                        <th>Ações</th>
                        <th>Ponto forte/fraco</th>
                        <th>Ações</th>
                        <th>Estratégia</th>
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
                        <h3 class="modal-title">Formulario de análise SWOT</h3>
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
        <div class="modal fade" id="modal_dimensao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Dimensões para análise</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_dimensao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <label class="col-sm-4 control-label"><br><strong>Tipo de ambiente a ser
                                            cadastrado:</strong></label>
                                    <div class="col-sm-2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_ambiente" value="I"
                                                       onchange="table_dimensoes.ajax.reload(null, false);" checked>
                                                Interno
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_ambiente" value="E"
                                                       onchange="table_dimensoes.ajax.reload(null, false);"> Externo
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Nova dimensao a ser
                                                analisada</strong></label>
                                        <input type="text" name="avaliacao" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('avaliacoes[]', [], [], 'id="avaliacao_dimensao" class="form-control demo1"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_dimensoes" class="table table-striped table-condensed" cellspacing="0"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th>Dimensão</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDimensao" onclick="save_dimensao()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" id="btnDeleteDimensao" onclick="delete_dimensoes()"
                                class="btn btn-danger">
                            Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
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
                        <h3 class="modal-title">Adicionar pontos fracos/fortes</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_consolidacao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_ambiente_externo"/>
                            <div class="row form-group">
                                <label class="col-md-2 control-label" id="form_consolidacao_status"></label>
                                <div class="col-md-8">
                                    <p class="form-control-static" id="form_consolidacao_risco_oportunidade"></p>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_ambientes_internos" class="table table-bordered table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr class="active">
                                    <th colspan="2" class="text-center">Ponto fraco</th>
                                    <th colspan="2" class="text-center">Ponto forte</th>
                                </tr>
                                <tr class="active">
                                    <th>Descrição</th>
                                    <th>Ação</th>
                                    <th>Descrição</th>
                                    <th>Ação</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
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
        <div class="modal fade" id="modal_estrategia" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Análise de estratégia</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_estrategia" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_consolidacao"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label class="control-label"><strong>Estratégia correlata</strong></label>
                                        <textarea name="estrategia" class="form-control" rows="4"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEstrategia" onclick="saveEstrategia()"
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
        document.title = 'CORPORATE RH - LMS - Análises SWOT';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.rowGroup.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>

<script>

    let save_method;
    let table_riscos, table_oportunidades, table_ambientes_internos;

    $(document).ready(function () {

        table_riscos = $('#table_riscos').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'info': false,
            'paging': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'rowGroup': {
                'className': 'active text-center',
                'startRender': function (rows, title) {
                    return '<strong>' + title + '</strong>';
                },
                'dataSrc': 0
            },
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('consolidacoes_swot/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = '<?= $idAnalise ?>';
                    d.status = 0;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0]
                },
                {
                    'width': '33%',
                    'targets': [1, 3, 5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [2],
                    'orderable': false,
                    'searchable': false
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [4],
                    'orderable': false,
                    'searchable': false
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [6],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [2, 1, 4, 3, 6, 5]
        });

        table_oportunidades = $('#table_oportunidades').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'info': false,
            'paging': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'rowGroup': {
                'className': 'active text-center',
                'startRender': function (rows, title) {
                    return '<strong>' + title + '</strong>';
                },
                'dataSrc': 0
            },
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('consolidacoes_swot/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = '<?= $idAnalise ?>';
                    d.status = 1;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0]
                },
                {
                    'width': '33%',
                    'targets': [1, 3, 5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [2],
                    'orderable': false,
                    'searchable': false
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [4],
                    'orderable': false,
                    'searchable': false
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [6],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [2, 1, 4, 3, 6, 5]
        });

        table_ambientes_internos = $('#table_ambientes_internos').DataTable({
            'info': false,
            'searching': false,
            'ordering': false,
            'paging': false,
            'language': {
                'emptyTable': 'Nenhum ponto fraco/forte encontrado'
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 2]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [1, 3],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

    });

    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });


    function deleteRisco(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('consolidacoes_swot/ajax_delete_ambiente_externo') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_riscos.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteOportunidade(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('consolidacoes_swot/ajax_delete_ambiente_externo') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_oportunidades.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function addPontosFracosFortes(id_ambiente_externo) {
        $.ajax({
            'url': '<?= site_url('consolidacoes_swot/ajax_new') ?>',
            'type': 'POST',
            'data': {
                'id_ambiente_externo': id_ambiente_externo
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_consolidacao')[0].reset();
                $('#form_consolidacao [name="id_ambiente_externo"]').val(id_ambiente_externo);
                $('#form_consolidacao .form-group').removeClass('has-error');
                $('#form_consolidacao .help-block').empty();
                $('#form_consolidacao .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_consolidacao_status').html('<strong>' + json.status + '</strong>:');
                    $('#form_consolidacao_risco_oportunidade').html(json.risco_oportunidade);
                    table_ambientes_internos.clear();
                    $.each(json.datatable, function (key, row) {
                        table_ambientes_internos.row.add(Object.values(row)).draw();
                    });
                    $('#modal_consolidacao').modal('show');
                }
            }
        });
    }


    function addEstrategiaPontoForte(id_consolidacao) {
        save_method = 'add';
        $('#form_estrategia')[0].reset();
        $('#form_estrategia [name="id"]').val('');
        $('#form_estrategia [name="id_consolidacao"]').val(id_consolidacao);
        $('#form_estrategia .form-group').removeClass('has-error');
        $('#form_estrategia .help-block').empty();
        $('#form_estrategia .combo_nivel1').hide();
        $('#modal_estrategia .modal-title').text('Adicionar estratégia de ponto forte');
        $('#modal_estrategia').modal('show');
    }


    function addEstrategiaPontoFraco(id_consolidacao) {
        save_method = 'add';
        $('#form_estrategia')[0].reset();
        $('#form_estrategia [name="id"]').val('');
        $('#form_estrategia [name="id_consolidacao"]').val(id_consolidacao);
        $('#form_estrategia .form-group').removeClass('has-error');
        $('#form_estrategia .help-block').empty();
        $('#form_estrategia .combo_nivel1').hide();
        $('#modal_estrategia .modal-title').text('Adicionar estratégia de ponto fraco');
        $('#modal_estrategia').modal('show');
    }


    function editEstrategiaPontoForte(id) {
        $.ajax({
            'url': '<?= site_url('consolidacoes_swot/ajax_edit_estrategia') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_estrategia [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_estrategia [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_estrategia [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_estrategia [name="' + key + '"]').val(value);
                        }
                    });
                    $('#modal_estrategia .modal-title').text('Editar estratégia de ponto forte');
                    $('#modal_estrategia').modal('show');
                }
            }
        });
    }


    function editEstrategiaPontoFraco(id) {
        $.ajax({
            'url': '<?= site_url('consolidacoes_swot/ajax_edit_estrategia') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_estrategia [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_estrategia [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_estrategia [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_estrategia [name="' + key + '"]').val(value);
                        }
                    });
                    $('#modal_estrategia .modal-title').text('Editar estratégia de ponto fraco');
                    $('#modal_estrategia').modal('show');
                }
            }
        });
    }


    function reloadTable() {
        table_riscos.ajax.reload(null, false);
        table_oportunidades.ajax.reload(null, false);
    }


    function saveConsolidacao(id_ambiente_interno) {
        $.ajax({
            'url': '<?= site_url('consolidacoes_swot/ajax_add') ?>',
            'type': 'POST',
            'data': {
                'id_ambiente_externo': $('#form_consolidacao [name="id_ambiente_externo"]').val(),
                'id_ambiente_interno': id_ambiente_interno
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_ambientes_internos.clear();
                    $.each(json.datatable, function (key, row) {
                        table_ambientes_internos.row.add(Object.values(row)).draw();
                    });
                    if (json.status) {
                        table_oportunidades.ajax.reload(null, false);
                    } else {
                        table_riscos.ajax.reload(null, false);
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function saveEstrategia() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('consolidacoes_swot/ajax_add_estrategia') ?>';
        } else {
            url = '<?= site_url('consolidacoes_swot/ajax_update_estrategia') ?>';
        }
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_estrategia').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEstrategia').text('Salvando...');
                $('#btnSaveEstrategia, #btnDeleteEstrategia').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_estrategia').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveEstrategia').text('Salvar');
                $('#btnSaveEstrategia, #btnDeleteEstrategia').prop('disabled', false);
            }
        });
    }


    function deleteConsolidacao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('consolidacoes_swot/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
    }


    function deleteEstrategia(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('consolidacoes_swot/ajax_delete_estrategia') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
