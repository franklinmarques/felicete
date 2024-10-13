<?php require_once APPPATH . 'views/header.php'; ?>

<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Workflow Boards</li>
                </ol>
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
                    </thead>
                    <tbody>
                    </tbody>
                </table>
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
        reloadTable();
    });

    function reloadTable() {
        $.ajax({
            'url': '<?= site_url('atividades_workflow_boards/ajax_list') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'busca': $('#busca').serialize()},
            'success': function (json) {
                $('[name="id_workflow"]').html($(json.workflow).html());
                $('[name="id_etapa"]').html($(json.etapas).html());
                $('[name="id_atividade"]').html($(json.atividades).html());
                $('#table').html(json.table);
            }
        });
    }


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
