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
                    <li class="active">Termos de Uso|Políticas de Privacidade|Termo de Consentimento</li>
                </ol>
                <button class="btn btn-info" onclick="addDocumento()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar documento
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-condensed" style="width:100%;">
                    <thead>
                    <tr>
                        <th>Nome</th>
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
                        <h3 class="modal-title">Formulario de documento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form enctype="multipart/form-data" action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Tipo</label>
                                    <div class="col-md-6">
                                        <?= form_dropdown('tipo', $tipos, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Arquivo</label>
                                    <div class="col-md-9">
                                        <div id="arquivo" class="fileinput fileinput-new input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" name="arquivo" accept=".pdf"/>
                                            </div>
                                            <a href="#" class="input-group-addon btn btn-default fileinput-exists"
                                               data-dismiss="fileinput">Remover</a>
                                        </div>
                                        <span id="nome_arquivo" class="help-block"></span>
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
        <div class="modal fade" id="modal_visualizacao_arquivo" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title"></h3>
                        <button type="button" class="btn btn-default" style="float: right;" data-dismiss="modal">
                            Fechar
                        </button>
                    </div>
                    <div class="modal-body form">
                        <div class='embed-responsive' style='padding-bottom:150%'>
                            <object id="visualizacao_arquivo" data="" type="application/pdf" width="100%"
                                    height="auto"></object>
                        </div>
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
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css") ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Termos de uso/consentimento';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js") ?>"></script>
<script src="<?= base_url('assets/js/jquery.fileDownload-master/src/Scripts/jquery.fileDownload.js') ?>"></script>

<script>

    let save_method;
    let table;

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('documentos_termos/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-nowrap',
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

    });


    function addDocumento() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form [name="id"]').val('');
        $('#form .form-group').removeClass('has-error');
        $('#form .help-block').empty();
        $('#form .combo_nivel1').hide();
        $('#arquivo').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
        $('#arquivo .fileinput-filename').html('');
        $('#modal_form .modal-title').text('Adicionar documento');
        $('#modal_form').modal('show');
    }


    function visualizarDocumento(id) {
        $.ajax({
            'url': '<?= site_url('documentos_termos/ajax_show') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#visualizacao_arquivo').prop('data', json.arquivo);
                $('#modal_visualizacao_arquivo .modal-title').html(json.nome);
                $('#modal_visualizacao_arquivo').modal('show');
            }
        });
    }


    function editDocumento(id) {
        $.ajax({
            'url': '<?= site_url('documentos_termos/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form')[0].reset();
                $('#form [name="id"]').val('');
                $('#form .form-group').removeClass('has-error');
                $('#form .help-block').empty();
            },
            'success': function (json) {
                $('#arquivo').removeClass('fileinput-new').addClass('fileinput-exists')
                    .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val(json.arquivo);
                $('#arquivo .fileinput-filename').html(json.arquivo);
                $.each(json, function (key, value) {
                    if ($('[name="' + key + '"]').prop('type') !== 'file') {
                        $('[name="' + key + '"]').val(value);
                    }
                });

                $('#modal_form .modal-title').text('Editar documento');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url = '<?= site_url('documentos_termos/ajax_update') ?>';
        if (save_method === 'add') {
            url = '<?= site_url('documentos_termos/ajax_add') ?>';
        }
        $.ajax({
            'url': url,
            'type': 'POST',
            'dataType': 'json',
            'data': new FormData($('#form')[0]),
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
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
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteDocumento(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('documentos_termos/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
//                    alert('Error deleting data');
                }
            });
        }
    }


    function downloadDocumento(id) {
        $.fileDownload('<?= site_url('documentos_termos/download') ?>', {
            httpMethod: "POST",
            data: {id: id}
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
