<?php require_once 'header.php'; ?>

<style>

    .commentlist {
        word-wrap: break-word;
    }
</style>

<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <section class="panel">
                    <header class="panel-heading">
                        <i class="fa fa-search"></i> Itens de PDI <?= $id_pdi ?> do funcionário
                        - <?= $nome_usuario . ' - ' . $funcao_usuario ?>
                        <a class="btn btn-success btn-sm"
                           style="float:right;border-radius: 20px !important; margin-top: -0.5%;"
                           href="javascript:void(0);" onclick="addPdi()">
                            <i class="fa fa-plus"></i>
                            <span>Adicionar</span>
                        </a>
                    </header>
                    <div class="panel-body">
                        <button class="btn btn-default" onclick="history.back()"><i
                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                        </button>

                        <table id="table" class="table table-striped table-condensed" style="width:100%;">
                            <thead>
                            <tr>
                                <th>Competência/item a desenvolver</th>
                                <th>Ações para desenvolvimento</th>
                                <th>Resultados esperados</th>
                                <th>Resultados alcançados</th>
                                <th class='text-center'>Data início</th>
                                <th class='text-center'>Data término</th>
                                <th>Status</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de itens do PDI</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_pdi; ?>" name="id_pdi"/>
                            <div class="form-body">
                                <div class="form-group">
                                    <label class="control-label col-md-2">Competência/item a desenvolver</label>
                                    <div class="col-md-7">
                                        <input type="text" name="competencia" placeholder="Competencia" value=""
                                               class="form-control"/>
                                    </div>
                                    <div class="text-right">
                                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">
                                            Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Ações para desenvolvimento</label>
                                    <div class="col-md-10">
                                        <textarea name="descricao" class="form-control" rows="1"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Resultados esperados</label>
                                    <div class="col-md-10">
                                        <textarea name="expectativa" class="form-control" rows="1"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="control-label col-md-2">Resultados alcançados</label>
                                    <div class="col-md-10">
                                        <textarea name="resultado" class="form-control" rows="1"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="control-label col-md-6">Data de início</label>
                                            <div class="col-md-6">
                                                <input name="data_inicio" id="data_inicio" placeholder="dd/mm/aaaa"
                                                       size="7" class="form-control text-center" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="control-label col-md-6">Data de término</label>
                                            <div class="col-md-6">
                                                <input name="data_termino" id="data_termino"
                                                       placeholder="dd/mm/aaaa" size="7"
                                                       class="form-control text-center"
                                                       type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label class="control-label col-md-3">Status</label>
                                            <div class="col-md-9">
                                                <select name="status" class="form-control">
                                                    <option value="N">Não iniciado</option>
                                                    <option value="A">Atrasado</option>
                                                    <option value="E">Em andamento</option>
                                                    <option value="F">Finalizado</option>
                                                    <option value="C">Cancelado</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!--                    <div class="modal-footer">
                                            <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Salvar</button>
                                            <button type="button" class="btn btn-danger" data-dismiss="modal">Cancelar</button>
                                        </div>-->
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Itens de PDI <?= $id_pdi ?> do funcionário - <?= $nome_usuario . ' - ' . $funcao_usuario ?>';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let save_method; //for save method string

    $('#data_inicio, #data_termino').mask('00/00/0000');

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('pdi_desenvolvimento/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_pdi = '<?= $this->uri->rsegment(4) ?>';
                    return d
                }
            },
            'columnDefs': [
                {
                    'width': '25%',
                    'className': 'commentList',
                    'targets': [0, 1, 2, 3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'targets': [1, 2]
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


    function addPdi() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#alert').html('');
        $('#modal_form').modal('show'); // show bootstrap modal
        $('#main-content .modal-title').text('Adicionar competência/item'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function editPdi(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('#alert').html('');
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            url: "<?= site_url('pdi_desenvolvimento/ajax_edit'); ?>/" + id,
            type: "GET",
            dataType: "JSON",
            success: function (data) {
                $('[name="id"]').val(data.id);
                $('[name="id_pdi"]').val(data.id_pdi);
                $('[name="competencia"]').val(data.competencia);
                $('[name="descricao"]').val(data.descricao);
                $('[name="expectativa"]').val(data.expectativa);
                $('[name="resultado"]').val(data.resultado);
                $('[name="data_inicio"]').val(data.data_inicio);
                $('[name="data_termino"]').val(data.data_termino);
                $('[name="status"]').val(data.status);

                $('#modal_form').modal('show');
                $('.modal-title').text('Editar competência/item'); // Set title to Bootstrap modal title

            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function save() {
        $('#alert').html('');
        $('#btnSave').text('Salvando...'); //change button text
        $('#btnSave').attr('disabled', true); //set button disable
        var url;

        if (save_method === 'add') {
            url = "<?= site_url('pdi_desenvolvimento/ajax_add'); ?>";
        } else {
            url = "<?= site_url('pdi_desenvolvimento/ajax_update'); ?>";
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
                } else {
                    $('#alert').html('<div class="alert alert-danger">' + data['aviso'] + '</div>').hide().fadeIn('slow');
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


    function deletePdi(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                url: "<?= site_url('pdi_desenvolvimento/ajax_delete'); ?>/" + id,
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


    function reloadTable() {
        $('.glyphicon-search').trigger('click');
    }

</script>

<?php require_once 'end_html.php'; ?>
