<?php require_once APPPATH . 'views/header.php'; ?>

<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Workflow</li>
                </ol>
                <button class="btn btn-info" onclick="addWorkflow()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar workflow
                </button>
                <br/>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="control-label">Workflow</label>
                                        <?= form_dropdown('id_workflow', $workflow, '', 'onchange="reloadTable()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label">Etapa</label>
                                        <?= form_dropdown('id_etapa', $etapas, '', 'onchange="reloadTable()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label">Atividade</label>
                                        <?= form_dropdown('id_atividade', $atividades, '', 'onchange="reloadTable()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <table id="table" class="table table-striped table-bordered table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <tr>
                        <th colspan="2">Workflow</th>
                        <th colspan="2" class="text-center">Etapas</th>
                        <th colspan="2" class="text-center">Atividades</th>
                    </tr>
                    <tr>
                        <th>Nome</th>
                        <th>Ações</th>
                        <th>Nome</th>
                        <th>Ações</th>
                        <th>Nome</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar workflow</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" enctype="multipart/form-data" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Workflow<span class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Nome do workflow" class="form-control" type="text" size="255">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_etapa" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar etapa</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_etapa" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_workflow"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Workflow:</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static workflow"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Etapa<span class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Nome da etapa" class="form-control" type="text" size="255">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="saveEtapa()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_atividade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar atividade</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_atividade" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_etapa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Workflow:</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static workflow"></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Etapa:</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static etapa"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Atividade<span class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Nome da atividade" class="form-control" type="text" size="255">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAtividade" onclick="saveAtividade()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

    </section>
</section>

<?php require_once APPPATH . 'views/end_js.php'; ?>

<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar workflow';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>

<script>

    var save_method;
    var table;

    $(document).ready(function () {

        table = $('#table').DataTable({
            'dom': "<'row'<'#campos_filtro.col-sm-12'>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthChange': false,
            // 'lengthMenu': [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
            'ajax': {
                'url': '<?= site_url('atividades_workflow/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('[name="id_workflow"]').html($(json.dropdown.workflow).html());
                    $('[name="id_etapa"]').html($(json.dropdown.etapas).html());
                    $('[name="id_atividade"]').html($(json.dropdown.atividades).html());
                        
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '33%',
                    'targets': [0, 2, 4]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Nenhuma etapa cadastrada</span>';
                        }
                        return data;
                    },
                    'targets': [2]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Nenhuma atividade cadastrada</span>';
                        }
                        return data;
                    },
                    'targets': [4]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [1, 3, -1]
                }
            ],
            'rowsGroup': [1, 0, 3, 2, 5, 4]
        });

    });


    function addWorkflow() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('.combo_nivel1').hide();
        $('.modal-title').text('Adicionar workflow');
        $('#modal_form').modal('show');
    }


    function addEtapa(idWorkflow, nomeWorkflow = '') {
        save_method = 'add';
        $('#form_etapa')[0].reset();
        $('#form_etapa input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form_etapa [name="id_workflow"]').val(idWorkflow);
        $('.combo_nivel1').hide();
        $('#form_etapa .workflow').html(nomeWorkflow);
        $('.modal-title').text('Adicionar etapa');
        $('#modal_etapa').modal('show');
    }


    function addAtividade(idEtapa, nomeWorkflow = '', nomeEtapa = '') {
        save_method = 'add';
        $('#form_atividade')[0].reset();
        $('#form_atividade input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form_atividade [name="id_etapa"]').val(idEtapa);
        $('.combo_nivel1').hide();
        $('#form_atividade .workflow').html(nomeWorkflow);
        $('#form_atividade .etapa').html(nomeEtapa);
        $('.modal-title').text('Adicionar atividade');
        $('#modal_atividade').modal('show');
    }


    function editWorkflow(id) {
        save_method = 'update';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('atividades_workflow/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':file') === false && key !== 'id_coordenador') {
                        $('#form [name="' + key + '"]').val(value);
                    }
                });
                $('.modal-title').text('Editar workflow - ' + json.nome);
                $('#modal_form').modal('show');
            }
        });
    }


    function editEtapa(id) {
        save_method = 'update';
        $('#form_etapa')[0].reset();
        $('#form_etapa input[type="hidden"]').val('');
        $('#form_etapa .form-group').removeClass('has-error');
        $('#form_etapa .help-block').empty();

        $.ajax({
            'url': '<?= site_url('atividades_workflow/ajax_edit_etapa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form_etapa .workflow').html(json.nome_workflow);
                $.each(json, function (key, value) {
                    $('#form_etapa [name="' + key + '"]').val(value);
                });

                $('.modal-title').text('Editar etapa - ' + json.nome);
                $('#modal_etapa').modal('show');
            }
        });
    }


    function editAtividade(id) {
        save_method = 'update';
        $('#form_atividade')[0].reset();
        $('#form_atividade input[type="hidden"]').val('');
        $('#form_atividade .form-group').removeClass('has-error');
        $('#form_atividade .help-block').empty();

        $.ajax({
            'url': '<?= site_url('atividades_workflow/ajax_edit_atividade') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form_atividade .workflow').html(json.nome_workflow);
                $('#form_atividade .etapa').html(json.nome_etapa);
                $.each(json, function (key, value) {
                    $('#form_atividade [name="' + key + '"]').val(value);
                });
                $('.modal-title').text('Editar atividade - ' + json.nome);
                $('#modal_atividade').modal('show');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('atividades_workflow/ajax_add') ?>';
        } else {
            url = '<?= site_url('atividades_workflow/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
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
                }
            },
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveEtapa() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('atividades_workflow/ajax_add_etapa') ?>';
        } else {
            url = '<?= site_url('atividades_workflow/ajax_update_etapa') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_etapa').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEtapa').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_etapa').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveEtapa').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveAtividade() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('atividades_workflow/ajax_add_atividade') ?>';
        } else {
            url = '<?= site_url('atividades_workflow/ajax_update_atividade') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_atividade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAtividade').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_atividade').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveAtividade').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteWorkflow(id) {
        if (confirm('Deseja remover o workflow?')) {
            $.ajax({
                'url': '<?= site_url('atividades_workflow/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                }
            });
        }
    }


    function deleteEtapa(id) {
        if (confirm('Deseja remover a etapa?')) {
            $.ajax({
                'url': '<?= site_url('atividades_workflow/ajax_delete_etapa') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                }
            });
        }
    }


    function deleteAtividade(id) {
        if (confirm('Deseja remover a atividade?')) {
            $.ajax({
                'url': '<?= site_url('atividades_workflow/ajax_delete_atividade') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
