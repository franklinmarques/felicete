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
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Gerenciar geolocalizações</li>
                </ol>
                <button class="btn btn-info" onclick="addLocal()"><i class="glyphicon glyphicon-plus"></i> Adicionar
                    local
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Local</th>
                        <th>E-mail</th>
                        <th>Usuário</th>
                        <th>Senha</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Status</th>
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
                        <h3 class="modal-title">Formulario de geolocalização</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Local</label>
                                    <div class="col-md-10">
                                        <input name="local" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Usuario</label>
                                    <div class="col-md-10">
                                        <input name="usuario" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">E-mail</label>
                                    <div class="col-md-10">
                                        <input name="email" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Endereço</label>
                                    <div class="col-md-10">
                                        <input name="endereco" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Número</label>
                                    <div class="col-md-10">
                                        <input name="numero" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Bairro</label>
                                    <div class="col-md-10">
                                        <input name="bairro" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Estado</label>
                                    <div class="col-md-10">
                                        <?= form_dropdown('id_estado', $estados, '35', 'class="form-control" onchange="montarCidades();"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cidade</label>
                                    <div class="col-md-10">
                                        <select name="id_cidade" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Latitude</label>
                                    <div class="col-md-3">
                                        <input name="latitude" class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2">Longitude</label>
                                    <div class="col-md-3">
                                        <input name="longitude" class="form-control" type="text">
                                    </div>
                                    <div class="col-md-2">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="ativo" value="1"> Ativo
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Senha</label>
                                    <div class="col-md-3">
                                        <input name="senha" class="form-control senha" type="text">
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

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar geolocalizações';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let table;

    $('.senha').mask('00000');

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('geolocalizacao/listar') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [0, 1, 2]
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


    function addLocal() {
        $('#form')[0].reset();
        $('#form [name="id_estado"]').val('35');
        montarCidades();
        $('#form [name="ativo"]').prop('checked', true);
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('.modal-title').text('Adicionar geolocalização');
        $('.combo_nivel1').hide();
    }


    function editLocal(id) {
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        $.ajax({
            'url': "<?= site_url('geolocalizacao/editar') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form [name="id_cidade"]').html($(json.cidades).html());
                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').prop('type') === 'checkbox') {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form [name="' + key + '"]').val(value);
                    }
                });

                $('#modal_form').modal('show');
                $('.modal-title').text('Editar geolocalização');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function montarCidades() {
        const id_estado = $('#form [name="id_estado"]').val();
        $.ajax({
            'url': '<?= site_url('geolocalizacao/montar_cidades') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_estado': id_estado
            },
            'beforeSend': function () {
                $('#form [name="id_estado"], #form [name="id_cidade"]').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form [name="id_cidade"]').html($(json.cidades).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#form [name="id_estado"], #form [name="id_cidade"]').prop('disabled', false);
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        $.ajax({
            'url': '<?= site_url('geolocalizacao/salvar') ?>',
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


    function deleteLocal(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('geolocalizacao/excluir') ?>',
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

<?php require_once 'end_html.php'; ?>
