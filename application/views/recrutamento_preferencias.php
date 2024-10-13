<?php require_once 'header.php'; ?>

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

    tr.group, tr.group:hover {
        background-color: #ddd !important;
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
                    <li><a href="<?= site_url('recrutamento_modelos') ?>">Modelos de Teste de Seleção</a></li>
                    <li class="active">Questões para teste de seleção - <?= $modelo ?></li>
                </ol>
                <div class="row">
                    <div class="col-md-6">
                        <button class="btn btn-info" onclick="addPreferencia()"><i
                                    class="glyphicon glyphicon-plus"></i> Adicionar questão
                        </button>
                    </div>
                </div>
                <br/>
                <table id="table" class="table table-striped table-bordered table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <tr>
                        <th>Questão</th>
                        <th>Índice</th>
                        <th>Alternativa</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- page end-->

        <div class="modal fade" id="modal" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de perguntas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_modelo; ?>" id="id_modelo" name="id_modelo"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Pergunta</label>
                                    <div class="col-md-10">
                                        <textarea name="pergunta" class="form-control" rows="1"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <fieldset>
                                    <legend>Respostas</legend>
                                    <div class="form-group alternativa">
                                        <input type="hidden" value="" name="id_alternativa[]"/>
                                        <label class="control-label col-md-2">Resposta 1</label>
                                        <div class="col-md-7">
                                            <textarea name="alternativa[]" class="form-control" rows="1"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">Índice</label>
                                        <div class="col-md-2">
                                            <select name="peso[]" class="form-control">
                                                <option value="">selecione...</option>
                                                <option value="I">I</option>
                                                <option value="C">C</option>
                                                <option value="O">O</option>
                                                <option value="A">A</option>
                                            </select>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="form-group alternativa">
                                        <input type="hidden" value="" name="id_alternativa[]"/>
                                        <label class="control-label col-md-2">Resposta 2</label>
                                        <div class="col-md-7">
                                            <textarea name="alternativa[]" class="form-control" rows="1"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">Índice</label>
                                        <div class="col-md-2">
                                            <select name="peso[]" class="form-control">
                                                <option value="">selecione...</option>
                                                <option value="I">I</option>
                                                <option value="C">C</option>
                                                <option value="O">O</option>
                                                <option value="A">A</option>
                                            </select>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="form-group alternativa">
                                        <input type="hidden" value="" name="id_alternativa[]"/>
                                        <label class="control-label col-md-2">Resposta 3</label>
                                        <div class="col-md-7">
                                            <textarea name="alternativa[]" class="form-control" rows="1"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">Índice</label>
                                        <div class="col-md-2">
                                            <select name="peso[]" class="form-control">
                                                <option value="">selecione...</option>
                                                <option value="I">I</option>
                                                <option value="C">C</option>
                                                <option value="O">O</option>
                                                <option value="A">A</option>
                                            </select>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="form-group alternativa">
                                        <input type="hidden" value="" name="id_alternativa[]"/>
                                        <label class="control-label col-md-2">Resposta 4</label>
                                        <div class="col-md-7">
                                            <textarea name="alternativa[]" class="form-control" rows="1"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">Índice</label>
                                        <div class="col-md-2">
                                            <select name="peso[]" class="form-control">
                                                <option value="">selecione...</option>
                                                <option value="I">I</option>
                                                <option value="C">C</option>
                                                <option value="O">O</option>
                                                <option value="A">A</option>
                                            </select>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="savePreferencia()" class="btn btn-success">
                            Salvar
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

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Questões para teste de seleção - <?= $modelo ?>';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>

<script>

    let table;

    $(document).ready(function () {


        table = $('#table').DataTable({
            'info': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('recrutamento_preferencias/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_modelo = '<?= $id_modelo; ?>';
                    return d;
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
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1],
                }
            ],
            'rowsGroup': [0, -1]

        });

    });


    function reloadTable() {
        table.ajax.reload(null, false); //reload datatable ajax
    }


    function addPreferencia() {
        $('#form')[0].reset();
        $('#form .form-group').removeClass('has-error');
        $('#form .help-block').empty();
        $('#form .combo_nivel1').hide();
        $('#modal .modal-title').text('Adicionar questão');
        $('#modal').modal('show');
    }


    function editPreferencia(id) {
        $.ajax({
            'url': '<?= site_url('recrutamento_preferencias/ajax_edit'); ?>',
            'type': 'GET',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form')[0].reset();
                $('#form .form-group').removeClass('has-error');
                $('#form .help-block').empty();
            },
            'success': function (json) {
                $.each(json.pergunta, function (key, value) {
                    $('#form [name="' + key + '"]').val(value);
                });
                $(json.alternativas).each(function (index, field) {
                    $('.alternativa:eq(' + index + ') [name="id_alternativa[]"]').val(field.id);
                    $('.alternativa:eq(' + index + ') [name="alternativa[]"]').val(field.alternativa);
                    $('.alternativa:eq(' + index + ') [name="peso[]"]').val(field.peso);
                });

                $('#modal .modal-title').text('Editar questão');
                $('#modal').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

    }


    function savePreferencia() {
        $.ajax({
            'url': '<?= site_url('recrutamento_preferencias/ajax_save'); ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal').modal('hide');
                    reloadTable();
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


    function deletePreferencia(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('recrutamento_preferencias/ajax_delete'); ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                success: function () {
                    reloadTable();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }

</script>

<?php require_once 'end_html.php'; ?>
