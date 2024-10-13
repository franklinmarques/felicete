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
                    <li class="active">Gestão Comercial - Gerenciar Modelos de Propostas</li>
                </ol>
                <button id="btnAdd" type="button" class="btn btn-info" onclick="addModelo()" autocomplete="off"><i
                            class="glyphicon glyphicon-plus"></i> Novo modelo
                </button>
                <br>
                <table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Modelo</th>
                        <th>Produto</th>
                        <th>Abertura</th>
                        <th>Objeto</th>
                        <th>Complemento</th>
                        <th>Pagamento</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <!-- page end-->

            <!-- Bootstrap modal -->
            <div class="modal fade" id="modal_form" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div style="float:right;">
                                <button type="button" class="btn btn-success" id="btnSave" onclick="save()">Salvar
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            </div>
                            <h3 class="modal-title">Gerenciar modelo de proposta</h3>
                        </div>
                        <div class="modal-body form">
                            <div id="alert"></div>
                            <form action="#" id="form" class="form-horizontal">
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
                                        <label class="control-label col-md-2">Produto</label>
                                        <div class="col-md-9">
                                            <?= form_dropdown('id_produto', $produtos, '', 'class="form-control"'); ?>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Abertura</label>
                                        <div class="col-md-9">
											<textarea name="descricao_abertura"
                                                      class="form-control descricao"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Objeto</label>
                                        <div class="col-md-9">
                                            <textarea name="descricao_objeto" class="form-control descricao"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Complemento</label>
                                        <div class="col-md-9">
											<textarea name="descricao_complemento"
                                                      class="form-control descricao"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Condições de Pagamento</label>
                                        <div class="col-md-9">
											<textarea name="descricao_condicoes_pagamento"
                                                      class="form-control descricao"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                </div>
                            </form>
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

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Comercial: Gerenciar Modelos de Propostas';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/adapters/jquery.js'); ?>"></script>

<script>

    let save_method;
    let table;

    $('.descricao').ckeditor({
        'height': '150',
        'filebrowserBrowseUrl': '<?= base_url('browser/browse.php'); ?>',
        'toolbarGroups': [{
            'name': 'basicstyles',
            'groups': ['basicstyles']
        },
            {
                'name': 'links',
                'groups': ['links']
            },
            {
                'name': 'paragraph',
                'groups': ['list']
            },
            {
                'name': 'document',
                'groups': ['mode']
            },
            {
                'name': 'insert',
                'groups': ['insert']
            },
            {
                'name': 'styles',
                'groups': ['styles']
            },
            {
                'name': 'about',
                'groups': ['about']
            }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
        'removeButtons': 'Underline,Strike,Subscript,Superscript,NewPage,Preview,Save,Anchor,Styles,Specialchar,Flash,PageBreak,Slideshow'
    });

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'ajax': {
                'url': '<?= site_url('icom/modelos_propostas/listar') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

    });


    function addModelo() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form [name="id"]').val('');
        $('#form [name="descricao_abertura"]').val(CKEDITOR.instances.descricao_abertura.setData(''));
        $('#form [name="descricao_objeto"]').val(CKEDITOR.instances.descricao_objeto.setData(''));
        $('#form [name="descricao_complemento"]').val(CKEDITOR.instances.descricao_complemento.setData(''));
        $('#form [name="descricao_condicoes_pagamento"]').val(CKEDITOR.instances.descricao_condicoes_pagamento.setData(''));
        $('#modal_form').modal('show');
        $('.modal-title').text('Adicionar modelo de proposta');
        $('.combo_nivel1').hide();
    }


    function refreshDescricao() {
        $('#form [name="descricao_abertura"]').val(CKEDITOR.instances.descricao_abertura.getData());
        $('#form [name="descricao_objeto"]').val(CKEDITOR.instances.descricao_objeto.getData());
        $('#form [name="descricao_complemento"]').val(CKEDITOR.instances.descricao_complemento.getData());
        $('#form [name="descricao_condicoes_pagamento"]').val(CKEDITOR.instances.descricao_condicoes_pagamento.getData());
    }


    function editModelo(id) {
        $.ajax({
            'url': '<?= site_url('icom/modelos_propostas/editar') ?>',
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
                }

                $.each(json, function (key, value) {
                    $('#form [name="' + key + '"]').val(value);
                });
                refreshDescricao();

                $('#modal_form').modal('show');
                $('.modal-title').text('Editar modelo de proposta');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        $.ajax({
            'url': '<?= site_url('icom/modelos_propostas/salvar') ?>',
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
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteModelo(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/modelos_propostas/excluir') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
