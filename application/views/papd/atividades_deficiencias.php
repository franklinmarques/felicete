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
                    <li class="active">Gerenciar Atividades & Deficiências</li>
                </ol>
                <br/>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12 text-right">
                <a id="pdf" class="btn btn-sm btn-primary" target="_blank"
                   href="<?= site_url('papd/relatorios/atividades_deficiencias/'); ?>"
                   title="Relatório de Atividades e Deficiências"><i class="glyphicon glyphicon-list-alt"></i> Relatório
                    de Atividades e Deficiências</a>
            </div>
        </div>
        <div class="row">
            <div class="col col-sm-5">
                <form action="#" id="form_deficiencia" class="form-horizontal">
                    <input name="id" id="id_deficiencia" type="hidden">
                    <label>Hipótese Diagnóstica</label>
                    <div class="input-group">
                        <input name="nome" id="deficiencia" type="text" class="form-control"
                               placeholder="Digite o nome da hipótese diagnóstica" autocomplete="off">
                        <span class="input-group-btn">
                            <button class="btn btn-default" id="btnCancelDeficiencia" type="button"
                                    style="display: none;" onclick="addDeficiencia();">Cancelar</button>
                            <button class="btn btn-success disabled" id="btnSaveDeficiencia"
                                    type="button" onclick="saveDeficiencia();">Cadastrar</button>
                        </span>
                    </div>
                </form>
                <table id="table_deficiencias" class="table table-striped table-hover table-condensed table-bordered"
                       style="width: 100%;">
                    <thead>
                    <tr>
                        <th>Lista de hipóteses diagnósticas</th>
                        <th>Ação</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <div class="col col-sm-7">
                <form action="#" id="form_atividade" class="form-horizontal">
                    <input name="id" id="id_atividade" type="hidden">
                    <label>Atividade e valor de atendimento</label>
                    <div class="row form-group">
                        <div class="col-md-12 form-inline">
                            <div class="input-group">
                                <input name="nome" id="atividade" type="text" class="form-control"
                                       placeholder="Digite o nome da atividade" autocomplete="off"
                                       style="width: calc(100% + 60px);">
                                <span class="input-group-addon" style="position: relative; left: 60px">R$</span>
                                <input name="valor" id="valor" type="text" class="form-control text-right"
                                       placeholder="Digite o valor" autocomplete="off"
                                       style="width: calc(100% - 60px); float:right;">
                                <span class="input-group-btn">
                                    <button class="btn btn-default" id="btnCancelAtividade" type="button"
                                            style="display: none;" onclick="addAtividade();">Cancelar</button>
                                    <button class="btn btn-success disabled" id="btnSaveAtividade" type="button"
                                            onclick="saveAtividade();">Cadastrar</button>
                                </span>
                            </div>
                        </div>
                    </div>
                </form>
                <table id="table_atividades" class="table table-striped table-hover table-condensed table-bordered"
                       style="width: 100%;">
                    <thead>
                    <tr>
                        <th>Lista de atividades</th>
                        <th nowrap>Valor (R$)</th>
                        <th>Ação</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- page end-->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Atividades & Deficiências';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    let save_method_deficiencia, save_method_atividade;
    let table_deficiencias, table_atividades;
    let language_url = '<?= base_url('assets/datatables/lang_pt-br.json') ?>';

    $('#valor').mask('##.###.##0,00', {'reverse': true});

    $(document).ready(function () {
        table_deficiencias = $('#table_deficiencias').DataTable({
            'info': false,
            'searching': false,
            'bLengthChange': false,
            'processing': true,
            'serverSide': true,
            'language': {
                'url': language_url
            },
            'ajax': {
                'url': '<?= site_url('papd/atividades_deficiencias/ajax_list_deficiencias') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td)
                            .on('click', function () {
                                editDeficiencia(rowData[2]);
                            })
                            .css({'cursor': 'pointer', 'width': '100%'})
                            .html(rowData[col]);
                    },
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });

        table_atividades = $('#table_atividades').DataTable({
            'info': false,
            'searching': false,
            'bLengthChange': false,
            'processing': true,
            'serverSide': true,
            'language': {
                'url': language_url
            },
            'ajax': {
                'url': '<?= site_url('papd/atividades_deficiencias/ajax_list_atividades') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td)
                            .on('click', function () {
                                editAtividade(rowData[3]);
                            })
                            .css({'cursor': 'pointer', 'width': '100%'})
                            .html(rowData[col]);
                    },
                    'targets': [0, 1]
                },
                {
                    'className': 'text-nowrap text-right',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });

    });

    $('#deficiencia').on('keyup', function () {
        if (this.value.length > 0) {
            $('#btnSaveDeficiencia').removeClass('disabled');
        } else {
            $('#btnSaveDeficiencia').addClass('disabled');
        }
    });

    $('#atividade, #valor').on('keyup', function () {
        if (this.value.length > 0) {
            $('#btnSaveAtividade').removeClass('disabled');
        } else {
            $('#btnSaveAtividade').addClass('disabled');
        }
    });


    function addDeficiencia() {
        save_method_deficiencia = 'add';
        $('#form_deficiencia input').val('');
        $('#btnCancelDeficiencia').hide();
        $('#btnSaveDeficiencia').addClass('disabled').text('Cadastrar');
    }


    function addAtividade() {
        save_method_atividade = 'add';
        $('#form_atividade input').val('');
        $('#btnCancelAtividade').hide();
        $('#btnSaveAtividade').addClass('disabled').text('Cadastrar');
    }


    function editDeficiencia(id) {
        $.ajax({
            'url': '<?= site_url('papd/atividades_deficiencias/ajax_edit_deficiencia') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                } else {
                    save_method_deficiencia = 'update';
                    $.each(json, function (key, value) {
                        $('#form_deficiencia [name="' + key + '"]').val(value);
                    });
                    $('#btnSaveDeficiencia').removeClass('disabled').text('Atualizar');
                    $('#btnCancelDeficiencia').show();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAtividade(id) {
        $.ajax({
            'url': '<?= site_url('papd/atividades_deficiencias/ajax_edit_atividade') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                } else {
                    save_method_atividade = 'update';
                    $.each(json, function (key, value) {
                        $('#form_atividade [name="' + key + '"]').val(value);
                    });
                    $('#btnSaveAtividade').removeClass('disabled').text('Atualizar');
                    $('#btnCancelAtividade').show();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTableDeficiencias() {
        table_deficiencias.ajax.reload(null, false);
    }


    function reloadTableAtividades() {
        table_atividades.ajax.reload(null, false);
    }


    function saveDeficiencia() {
        let url = '<?= site_url('papd/atividades_deficiencias/ajax_add_deficiencia') ?>';
        if (save_method_deficiencia === 'update') {
            url = '<?= site_url('papd/atividades_deficiencias/ajax_update_deficiencia') ?>';
        }
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_deficiencia').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveDeficiencia').html(save_method_deficiencia === 'add' ? 'Cadastrando...' : 'Atualizando...');
                $('#btnSaveDeficiencia, #btnCancelDeficiencia').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    addDeficiencia();
                    reloadTableDeficiencias();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveDeficiencia').html(save_method_deficiencia === 'add' ? 'Cadastrar' : 'Atualizar');
                $('#btnSaveDeficiencia, #btnCancelDeficiencia').prop('disabled', false);
            }
        });
    }


    function saveAtividade() {
        let url = '<?= site_url('papd/atividades_deficiencias/ajax_add_atividade') ?>';
        if (save_method_atividade === 'update') {
            url = '<?= site_url('papd/atividades_deficiencias/ajax_update_atividade') ?>';
        }
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_atividade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAtividade').html(save_method_atividade === 'add' ? 'Cadastrando...' : 'Atualizando...');
                $('#btnSaveAtividade, #btnCancelAtividade').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    addAtividade();
                    reloadTableAtividades();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAtividade').html(save_method_atividade === 'add' ? 'Cadastrar' : 'Atualizar');
                $('#btnSaveAtividade, #btnCancelAtividade').prop('disabled', false);
            },
        });
    }


    function deleteDeficiencia(id) {
        if (confirm('Deseja remover hipótese diagnóstica?')) {
            $.ajax({
                'url': '<?= site_url('papd/atividades_deficiencias/ajax_delete_deficiencia') ?>',
                'type': 'POST',
                'dataType': 'JSON',
                'data': {'id': id},
                success: function () {
                    reloadTableDeficiencias();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function deleteAtividade(id) {
        if (confirm('Deseja remover atividade?')) {
            $.ajax({
                'url': '<?= site_url('papd/atividades_deficiencias/ajax_delete_atividade') ?>',
                'type': 'POST',
                'dataType': 'JSON',
                'data': {'id': id},
                success: function () {
                    reloadTableAtividades();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
