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
                    <li class="active">Gerenciar Fornecedores/Prestadores de Serviço</li>
                </ol>
                <button class="btn btn-info" onclick="addFornecedorPrestador()"><i
                            class="glyphicon glyphicon-plus"></i>
                    Novo fornecedor/prestador
                </button>
                <a class="btn btn-primary" href="<?= site_url('facilities/subtipos_fornecedores') ?>"><i
                            class="glyphicon glyphicon-list-alt"></i>
                    Gerenciar subtipos de fornecedor
                </a>
                <br/>
                <hr/>
                <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                    <div class="form-group">
                        <label class="control-label col-md-1">Status</label>
                        <div class="col-sm-2">
                            <?= form_dropdown('status', $status, '', 'id="status" class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                        <label class="control-label col-md-1">Tipo</label>
                        <div class="col-sm-2">
                            <?= form_dropdown('tipo', $tipos, '', 'id="tipo" class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                        <label class="control-label col-md-1">Subtipo</label>
                        <div class="col-sm-5">
                            <?= form_dropdown('subtipo', $subtipos, '', 'id="subtipo" class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                    </div>
                </form>
                <table id="table" class="table table-striped table-striped table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <tr>
                        <th nowrap>Nome fornecedor(a)/prestador(a)</th>
                        <th>Tipo</th>
                        <th>Subtipo</th>
                        <th>Vínculo</th>
                        <th nowrap>Pessoa de contato</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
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
                        <h3 class="modal-title">Gerenciar fornecedor/prestador</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="id_empresa" value="<?= $idEmpresa; ?>">
                            <div class="form-body">
                                <div class="form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" type="text" class="form-control"
                                               placeholder="Digite o nome do fornecedor/prestador">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Tipo</label>
                                    <div class="col-md-3">
                                        <?= form_dropdown('tipo', $tipos, '', 'class="form-control"'); ?>
                                    </div>
                                    <label class="control-label col-md-1">Status</label>
                                    <div class="col-md-3">
                                        <div class="checkbox">
                                            <label>
                                                <input name="status" type="checkbox" value="1"> Ativo
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Subtipo</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_subtipo', $subtipos, '', 'class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Vínculo</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('vinculo', $vinculos, '', 'class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Contato</label>
                                    <div class="col-md-9">
                                        <input name="pessoa_contato" type="text" class="form-control"
                                               placeholder="Pessoa de contato">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Telefone</label>
                                    <div class="col-md-9">
                                        <input name="telefone" type="text" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">E-mail</label>
                                    <div class="col-md-9">
                                        <input name="email" type="text" class="form-control">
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
    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Fornecedores/Prestadores de Serviço';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script>

    let table;

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('facilities/fornecedores_prestadores/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.status = $('#status').val();
                    d.tipo = $('#tipo').val();
                    d.subtipo = $('#subtipo').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#subtipo').html($(json.subtipo).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '20%',
                    'targets': [0]
                },
                {
                    'width': '16%',
                    'targets': [1, 2, 3, 4, 5]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });
    });


    function addFornecedorPrestador() {
        $('#form')[0].reset();
        $('#form [name="id"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('.modal-title').text('Novo fornecedor/prestador de serviço');
        $('.combo_nivel1').hide();
        $('#modal_form').modal('show');
    }


    function editFornecedorPrestador(id) {
        $.ajax({
            'url': '<?= site_url('facilities/fornecedores_prestadores/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form [name="' + key + '"]').val(value);
                    } else {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });
                $('#modal_form').modal('show');
                $('.modal-title').text('Editar fornecedor/prestador de serviço'); // Set title to Bootstrap modal title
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
        $.ajax({
            'url': '<?= site_url('facilities/fornecedores_prestadores/ajax_save') ?>',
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


    function deleteFornecedorPrestador(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('facilities/fornecedores_prestadores/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
