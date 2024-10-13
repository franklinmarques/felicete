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
                    <?php if ($nome_cargo): ?>
                        <li><a href="<?= site_url('requisicao_pessoal') ?>">Gerenciar Requisições de Pessoal</a></li>
                        <li>
                            <a href="<?= site_url('recrutamento_presencial_cargos/gerenciar/' . $requisicao) ?>"><?= $nome_requisicao ?></a>
                        </li>
                        <li class="active"><?= $nome_cargo ?> - <?= $nome_candidato ?></li>
                    <?php else: ?>
                        <li><a href="<?= site_url('recrutamento_candidatos') ?>">Gerenciamento de candidatos</a>
                        </li>
                        <li><a href="<?= site_url('recrutamento/candidatos/' . $id_usuario) ?>">Gestão de processos
                                seletivos - <?= $nome_candidato ?></a></li>
                        <li class="active"><?= $nome_requisicao ?></li>
                    <?php endif; ?>
                </ol>
                <?php if ($nome_cargo): ?>
                    <button class="btn btn-info" onclick="addTeste()"><i class="glyphicon glyphicon-plus"></i>
                        Adicionar teste
                    </button>
                <?php else: ?>
                    <button class="btn btn-info" onclick="addCargo()"><i class="glyphicon glyphicon-plus"></i>
                        Adicionar cargo-função
                    </button>
                <?php endif; ?>

                <a class="btn btn-primary" href="<?= site_url('recrutamento_modelos'); ?>"><i
                            class="glyphicon glyphicon-list-alt"></i>
                    Ver modelos de testes
                </a>
                <button class="btn btn-default" onclick="history.back()"><i
                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th id="sorter">Cargo/função</th>
                        <th>Ação para cargo</th>
                        <th>Teste Seletivo realizado</th>
                        <th>Início</th>
                        <th>Término</th>
                        <th>Aproveitamento</th>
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
        <div class="modal fade" id="modal_cargos" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de cargo/função</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_cargos" class="form-horizontal">
                            <input type="hidden" value="<?= $requisicao ?>" name="id_requisicao"/>
                            <input type="hidden" value="<?= $id_usuario ?>" name="id_usuario"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome do cargo/função</label>
                                    <div class="col-md-9">
                                        <input name="cargo" id="cargo" placeholder="Nome do cargo/função"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSalvar_cargo" onclick="salvarCargo()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de teste</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="O" name="tipo_teste"/>
                            <input type="hidden" value="<?= $id_candidato ?>" name="id_candidato"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>Modelo de teste</strong></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_modelo', $modelos, '', 'class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>Data e hora de
                                            início</strong></label>
                                    <div class="col-md-9 form-inline">
                                        <input name="data_inicio" id="data_inicio" placeholder="dd/mm/aaaa"
                                               class="form-control text-center" type="text" style="width: 150px;">
                                        <input name="hora_inicio" id="hora_inicio" placeholder="hh:mm"
                                               class="form-control text-center" type="text" style="width: 80px;">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>Data e hora de
                                            término</strong></label>
                                    <div class="col-md-9 form-inline">
                                        <input name="data_termino" id="data_termino" placeholder="dd/mm/aaaa"
                                               class="form-control text-center" type="text" style="width: 150px;">
                                        <input name="hora_termino" id="hora_termino" placeholder="hh:mm"
                                               class="form-control text-center" type="text" style="width: 80px;">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-inline form-group">
                                    <label class="control-label col-md-3 text-danger"><strong>Tempo
                                            máximo</strong></label>
                                    <div class="col-md-9">
                                        <input type="number" class="form-control text-right" name="minutos_duracao"
                                               style="width: 130px;"> <span class="text-danger"><strong>minutos para a realização do teste; o teste deve ser realizado de forma contínua sem pausas</strong></span>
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

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão de testes de processo seletivo - <?= $nome_candidato ?>';
    });</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let save_method; //for save method string
    let table;

    $('#data_inicio, #data_termino').mask('00/00/0000');
    $('#hora_inicio, #hora_termino').mask('00:00');

    $(document).ready(function () {

        //datatables
        table = $('#table').DataTable({
            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "language": {
                "url": "<?= base_url('assets/datatables/lang_pt-br.json'); ?>"
            },
            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?= site_url('recrutamento_presencial_processos/ajax_list/' . $id_usuario . '/' . ($nome_cargo ? $id_candidato : '')) . '/1' ?>",
                "type": "POST"
            },
            rowsGroup: [0, 1],
            //Set column definition initialisation properties.
            "columnDefs": [
//                {
//                    orderData: [0,2,3,4,5],
//                    targets: [0]
//                },
//                {
//                    orderData: [2,3,4,5],
//                    targets: [2]
//                },
//                {
//                    orderData: [3,4,5],
//                    targets: [3]
//                },
//                {
//                    orderData: [4,5],
//                    targets: [4]
//                },
                {
                    width: "<?= $nome_cargo ? '100%' : '50%' ?>",
                    targets: [0, 2]
                },
                {
                    visible: <?= $nome_cargo ? 'false' : 'true' ?>,
                    targets: [0, 1]
                },
                {
                    className: 'text-center',
                    targets: [-3, -4, 5]
                },
                {
                    "mRender": function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Nenhum modelo de teste encontrado</span>';
                        }
                        return data;
                    },
                    "targets": [2]
                },
                {
                    "mRender": function (data) {
                        if (data !== null) {
                            data += '%';
                        }
                        return data;
                    },
                    "targets": [5]
                },
                {
                    title: " <?= $nome_cargo ? 'Ações' : 'Ações para teste' ?>"
                },
                {
                    className: "text-nowrap",
                    orderable: false,
                    searchable: false,
                    targets: [1, -1]
                }
            ]
        });
        //datepicker
        $('.datepicker').datepicker({
            autoclose: true,
            format: "yyyy-mm-dd",
            todayHighlight: true,
            orientation: "top auto",
            todayBtn: true
        });
    });


    function addCargo() {
        $('#cargo').val(''); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_cargos').modal('show'); // show bootstrap modal
        $('#modal_cargos .modal-title').text('Adicionar cargo/função'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function addTeste() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('#form input[type="hidden"]:not([name="id_candidato"], [name="tipo_teste"])').val(''); // reset hidden input form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#hora_inicio').val('00:00');
        $('#hora_termino').val('23:59');
        $('#form [name="minutos_duracao"]').val(0);
        $('#modal_form').modal('show'); // show bootstrap modal
        $('#modal_form .modal-title').text('Adicionar teste'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function editTeste(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('#form input[type="hidden"]:not([name="id_candidato"], [name="tipo_teste"])').val(''); // reset hidden input form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            url: "<?= site_url('recrutamento_presencial_processos/ajax_edit') ?>/" + id,
            type: "POST",
            dataType: "JSON",
            success: function (json) {
                $('[name="id"]').val(json.id);
                $('[name="id_modelo"]').val(json.id_modelo);
                $('[name="data_inicio"]').val(json.data_inicio);
                $('[name="data_termino"]').val(json.data_termino);
                $('[name="hora_inicio"]').val(json.hora_inicio);
                $('[name="hora_termino"]').val(json.hora_termino);
                $('[name="minutos_duracao"]').val(json.minutos_duracao);

                $('#modal_form').modal('show');
                $('#modal_form .modal-title').text('Editar teste'); // Set title to Bootstrap modal title
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false); //reload datatable ajax
    }


    function save() {
        $('#btnSave').text('Salvando...'); //change button text
        $('#btnSave').attr('disabled', true); //set button disable
        let url;
        if (save_method === 'add') {
            url = "<?= site_url('recrutamento_presencial_processos/ajax_add') ?>";
        } else {
            url = "<?= site_url('recrutamento_presencial_processos/ajax_update') ?>";
        }

        // ajax adding data to database
        $.ajax({
            url: url,
            type: "POST",
            data: $('#form').serialize(),
            dataType: "JSON",
            success: function (data) {
                if (data.status) //if success close modal and reload ajax table
                {
                    $('#modal_form').modal('hide');
                    reloadTable();
                }

                $('#btnSave').text('Salvar'); //change button text
                $('#btnSave').attr('disabled', false); //set button enable
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSave').text('Salvar'); //change button text
                $('#btnSave').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarCargo() {
        $('#btnSalvar_cargo').text('Salvando...'); //change button text
        $('#btnSalvar_cargo').attr('disabled', true); //set button disable

        // ajax adding data to database
        $.ajax({
            url: "<?= site_url('recrutamento_presencial_processos/ajax_add_cargo') ?>",
            type: "POST",
            data: $('#form_cargos').serialize(),
            dataType: "JSON",
            success: function (data) {
                if (data.status) //if success close modal and reload ajax table
                {
                    $('#modal_cargos').modal('hide');
                    reloadTable();
                }

                $('#btnSalvar_cargo').text('Salvar'); //change button text
                $('#btnSalvar_cargo').attr('disabled', false); //set button enable
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSalvar_cargo').text('Salvar'); //change button text
                $('#btnSalvar_cargo').attr('disabled', false); //set button enable
            }
        });
    }


    function deleteTeste(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                url: "<?= site_url('recrutamento_presencial_processos/ajax_delete') ?>/" + id,
                type: "POST",
                dataType: "JSON",
                success: function (data) {
                    //if success reload ajax table
                    $('#modal_form').modal('hide');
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
