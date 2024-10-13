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
                    <li class="active"><?= $titulo; ?></li>
                </ol>
                <button class="btn btn-info" onclick="addAvaliacao()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar modelo de avaliação
                </button>
                <?php if ($tipo): ?>
                    <button class="btn btn-default" onclick="history.back()"><i
                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                    </button>
                <?php endif; ?>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Nome avaliação</th>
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
                        <h3 class="modal-title">Formulario de avaliacao</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="<?= $id_empresa; ?>" id="id_empresa" name="id_empresa"/>
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="tipo_original"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome avaliação</label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Digite o nome da avaliação"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Tipo de avaliação</label>
                                    <div class="col-md-9">
                                        <select name="tipo" class="form-control">
                                            <option value="A">Avaliação periódica (múltiplas alternativas)</option>
                                            <option value="D">Avaliação de desempenho</option>
                                            <option value="P">Período de experiência</option>
                                            <option value="M">Avaliação de experiência (respostas mistas)</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-3">Observação</label>
                                    <div class="col-md-9">
                                        <textarea name="observacao" class="form-control" rows="2"></textarea>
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
        <div class="modal fade" id="modal_copia" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Copiar modelo de avaliação</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_copia" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Modelo original</label>
                                    <div class="col-md-9">
                                        <p class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome da cópia</label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Digite o nome da avaliação"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveCopia" onclick="saveCopia()" class="btn btn-success">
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
<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>"
      rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - <?= $titulo ?>';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script>

    let save_method; //for save method string
    let table;
    const tipo = '<?= $tipo ?>';

    $(document).ready(function () {

//        if (tipo === '1') {
//            $('[name="tipo"] option[value="P"]').remove();
//        } else if (tipo === '2') {
//            $('[name="tipo"] option[value="A"]').remove();
//        }

        //datatables
        table = $('#table').DataTable({
            "info": false,
            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.
            'iDisplayLength': 250,
            'lengthMenu': [[5, 10, 25, 50, 100, 250, -1], [5, 10, 25, 50, 100, 250, 'Todos']],
            "language": {
                "url": "<?= base_url('assets/datatables/lang_pt-br.json'); ?>"
            },
            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?= site_url('avaliacaoexp_modelos/ajax_list/' . $tipo) ?>",
                "type": "POST"
            },

            //Set column definition initialisation properties.
            "columnDefs": [
                {
                    width: '60%',
                    targets: [0]
                },
                {
                    width: '40%',
                    targets: [1]
                },
                {
                    className: "text-nowrap",
                    "targets": [-1], //last column
                    "orderable": false, //set not orderable
                    "searchable": false //set not orderable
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


    function addAvaliacao() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('[name="id"], [name="tipo_original"]').val('');
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form').modal('show'); // show bootstrap modal
        $('.modal-title').text('Adicionar modelo de avaliação'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function editAvaliacao(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            url: "<?= site_url('avaliacaoexp_modelos/ajax_edit') ?>/" + id,
            type: "GET",
            dataType: "JSON",
            success: function (data) {
                $('[name="id"]').val(data.id);
                $('[name="id_empresa"]').val(data.id_empresa);
                $('[name="nome"]').val(data.nome);
                $('[name="tipo"], [name="tipo_original"]').val(data.tipo);
                $('[name="observacao"]').val(data.observacao);

                $('#modal_form').modal('show');
                $('.modal-title').text('Editar modelo de avaliação'); // Set title to Bootstrap modal title

            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function copiarAvaliacao(id) {
        save_method = 'update';
        $('#form_copia')[0].reset(); // reset form on modals
        $('#form_copia .form-group').removeClass('has-error'); // clear error class
        $('#form_copia .help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            'url': "<?= site_url('avaliacaoexp_modelos/ajax_edit') ?>/" + id,
            'type': 'GET',
            'dataType': 'json',
            success: function (data) {
                $('#form_copia [name="id"]').val(data.id);
                $('#form_copia p.form-control-static').html(data.nome);
                $('#form_copia [name="nome"]').val(data.nome);

                $('#modal_copia').modal('show');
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
        if ($('#form [name="tipo"]').val() === 'P' && (['', 'P']).includes($('#form [name="tipo_original"]').val()) === false) {
            if (!confirm('A troca do tipo de modelo poderá afetar as alternativas já existentes. Deseja continuar?')) {
                return false;
            }
        }

        $('#btnSave').text('Salvando...'); //change button text
        $('#btnSave').attr('disabled', true); //set button disable
        let url;
        if (save_method === 'add') {
            url = "<?= site_url('avaliacaoexp_modelos/ajax_add') ?>";
        } else {
            url = "<?= site_url('avaliacaoexp_modelos/ajax_update') ?>";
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


    function saveCopia() {
        $.ajax({
            'url': '<?= site_url('avaliacaoexp_modelos/salvar_copia') ?>',
            'type': 'POST',
            'data': $('#form_copia').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveCopia').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_copia').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveCopia').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteAvaliacao(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                url: "<?= site_url('avaliacaoexp_modelos/ajax_delete') ?>/" + id,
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
