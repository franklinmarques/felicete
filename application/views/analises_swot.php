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
                    <li class="active">Análises SWOT</li>
                </ol>
                <button class="btn btn-info" onclick="addAnaliseSwot()"><i class="glyphicon glyphicon-plus"></i>
                    Nova análise SWOT
                </button>
                <button class="btn btn-info" data-toggle="modal" data-target="#modal_pdf" style="float: right;">Sobre
                    a análise
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-condensed" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Data</th>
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
                        <h3 class="modal-title">Formulario de análise SWOT</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" class="form-control text-center date" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Descrição</label>
                                    <div class="col-md-9">
                                        <textarea name="descricao" class="form-control" rows="5"></textarea>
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
        <!--<div class="modal fade" id="modal_dimensao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Dimensões para análise</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_dimensao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <label class="col-sm-4 control-label"><br><strong>Tipo de ambiente a ser
                                            cadastrado:</strong></label>
                                    <div class="col-sm-2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_ambiente" value="I"
                                                       onchange="table_dimensoes.ajax.reload(null, false);" checked>
                                                Interno
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_ambiente" value="E"
                                                       onchange="table_dimensoes.ajax.reload(null, false);"> Externo
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Nova dimensao a ser
                                                analisada</strong></label>
                                        <textarea name="avaliacao" class="form-control" rows="2"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?php /*echo form_multiselect('avaliacoes[]', [], [], 'id="avaliacao_dimensao" class="form-control demo1"'); */ ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_dimensoes" class="table table-striped table-condensed" cellspacing="0"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th>Dimensão</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDimensao" onclick="saveDimensao()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" id="btnDeleteDimensao" onclick="deleteDimensoes()"
                                class="btn btn-danger">
                            Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div>
            </div>
        </div>--><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ambiente_externo" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Análise de ambiente externo</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_ambiente_externo" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <label class="col-sm-4 control-label"><br><strong>Tipo de ponto a ser
                                            cadastrado:</strong></label>
                                    <div class="col-sm-2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="0"
                                                       onchange="table_ambiente_externo.ajax.reload(null, false);"
                                                       checked> Risco
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="1"
                                                       onchange="table_ambiente_externo.ajax.reload(null, false);">
                                                Oportunidade
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Novo risco/oportunidade a ser
                                                analisado</strong></label>
                                        <textarea name="risco_oportunidade" class="form-control" rows="2"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id_ambientes_externos[]', [], [], 'id="avaliacao_ambiente_externo" class="form-control demo3"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_ambiente_externo" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th>Dimensão</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAmbienteExterno" onclick="saveAmbienteExterno()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" id="btnDeleteAmbienteExterno" onclick="deleteAmbientesExternos()"
                                class="btn btn-danger">Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ambiente_interno" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Análise de ambiente interno</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_ambiente_interno" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <label class="col-sm-4 control-label"><br><strong>Tipo de ponto a ser
                                            cadastrado:</strong></label>
                                    <div class="col-sm-2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="0"
                                                       onchange="table_ambiente_interno.ajax.reload(null, false);"
                                                       checked> Ponto fraco
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status" value="1"
                                                       onchange="table_ambiente_interno.ajax.reload(null, false);">
                                                Ponto forte
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Novo ponto fraco/forte a ser
                                                analisado</strong></label>
                                        <textarea name="ponto_fraco_forte" class="form-control" rows="2"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id_ambientes_internos[]', [], [], 'id="avaliacao_ambiente_interno" class="form-control demo2"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="table-responsive">
                            <table id="table_ambiente_interno" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome</th>
                                    <th>Data</th>
                                    <th>Tipo</th>
                                    <th>Dimensão</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAmbienteInterno" onclick="saveAmbienteInterno()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" id="btnDeleteAmbienteInterno" onclick="deleteAmbientesInternos()"
                                class="btn btn-danger">Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_pdf" role="dialog">
            <div class="modal-dialog" style="width: 70%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Sobre essa análise</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="500">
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
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Análises SWOT';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let save_method;
    let table, table_dimensoes, table_ambiente_externo, table_ambiente_interno;

    $('.date').mask('00/00/0000');

    /*let demo1 = $('.demo1').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Dimensões passadas</strong>',
        'selectedListLabel': '<strong>Dimensões a serem analisadas ou excluídas</strong>',
        'preserveSelectionOnMove': 'moved',
        'moveOnSelect': false,
        'filterPlaceHolder': 'Filtrar',
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 132,
        'infoText': false,
        'showFilterInputs': false
    });*/

    let demo2 = $('.demo2').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Pontos fortes/fracos passados</strong>',
        'selectedListLabel': '<strong>Pontos fracos/fortes a serem analisados ou excluídos</strong>',
        'preserveSelectionOnMove': 'moved',
        'moveOnSelect': false,
        'filterPlaceHolder': 'Filtrar',
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 132,
        'infoText': false,
        'showFilterInputs': false
    });

    let demo3 = $('.demo3').bootstrapDualListbox({
        'nonSelectedListLabel': '<strong>Riscos/oportunidades passados</strong>',
        'selectedListLabel': '<strong>Riscos/oportunidades a serem analisados ou excluídos</strong>',
        'preserveSelectionOnMove': 'moved',
        'moveOnSelect': false,
        'filterPlaceHolder': 'Filtrar',
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 132,
        'infoText': false,
        'showFilterInputs': false
    });


    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_swot/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        /*table_dimensoes = $('#table_dimensoes').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?php //echo base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?php //echo site_url('analises_swot/ajax_list_dimensoes'); ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_dimensao [name="id_analise"]').val();
                    d.tipo_ambiente = $('#form_dimensao [name="tipo_ambiente"]:checked').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 3]
                },
                {
                    'className': 'text-center',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });*/

        table_ambiente_externo = $('#table_ambiente_externo').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_swot/ajax_list_ambiente_externo') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_ambiente_externo [name="id_analise"]').val();
                    d.status = $('#form_ambiente_externo [name="status"]:checked').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#avaliacao_ambiente_externo').html($(json.id_ambientes_externos).html());
                    demo3.bootstrapDualListbox('refresh', true);
                    $('#btnDeleteAmbienteExterno').prop('disabled', demo3[0].length === 0);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 3]
                },
                {
                    'className': 'text-center',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [2]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_ambiente_interno = $('#table_ambiente_interno').DataTable({
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_swot/ajax_list_ambiente_interno') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_ambiente_interno [name="id_analise"]').val();
                    d.status = $('#form_ambiente_interno [name="status"]:checked').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#avaliacao_ambiente_interno').html($(json.id_ambientes_internos).html());
                    demo2.bootstrapDualListbox('refresh', true);
                    $('#btnDeleteAmbienteInterno').prop('disabled', demo2[0].length === 0);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 3]
                },
                {
                    'className': 'text-center',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [2]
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


    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });


    function addAnaliseSwot() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar analise SWOT');
        $('.combo_nivel1').hide();
    }


    /*function addDimensao(id_analise) {
        $.ajax({
            'url': '<?php //echo site_url('analises_swot/ajax_new_dimensao'); ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_dimensao')[0].reset();
                $('#form_dimensao [name="id"]').val('');
                $('#form_dimensao [name="id_analise"]').val(id_analise);
                $('#form_dimensao .form-group').removeClass('has-error');
                $('#form_dimensao .help-block').empty();
                $('#form_dimensao .combo_nivel1').hide();
                table_dimensoes.ajax.reload(null, false);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#avaliacao_dimensao').html($(json.avaliacoes).html());
                    demo1.bootstrapDualListbox('refresh', true);
                    $('#btnDeleteDimensao').prop('disabled', demo1[0].length === 0);
                    $('#modal_dimensao').modal('show');
                }
            }
        });
    }*/


    function addAmbienteExterno(id_analise) {
        $('#form_ambiente_externo')[0].reset();
        $('#form_ambiente_externo [name="id"]').val('');
        $('#form_ambiente_externo [name="id_analise"]').val(id_analise);
        $('#form_ambiente_externo .form-group').removeClass('has-error');
        $('#form_ambiente_externo .help-block').empty();
        $('#form_ambiente_externo .combo_nivel1').hide();
        table_ambiente_externo.ajax.reload(null, false);
        $('#modal_ambiente_externo').modal('show');
    }


    function addAmbienteInterno(id_analise) {
        $('#form_ambiente_interno')[0].reset();
        $('#form_ambiente_interno [name="id"]').val('');
        $('#form_ambiente_interno [name="id_analise"]').val(id_analise);
        $('#form_ambiente_interno .form-group').removeClass('has-error');
        $('#form_ambiente_interno .help-block').empty();
        $('#form_ambiente_interno .combo_nivel1').hide();
        table_ambiente_interno.ajax.reload(null, false);
        $('#modal_ambiente_interno').modal('show');
    }


    function editAnaliseSwot(id) {
        $.ajax({
            'url': '<?= site_url('analises_swot/ajax_edit') ?>',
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
                } else {
                    $.each(json, function (key, value) {
                        $('#form [name="' + key + '"]').val(value);
                    });

                    $('#modal_form .modal-title').text('Editar analise SWOT');
                    $('#modal_form').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    /*function editDimensao(id) {
        $.ajax({
            'url': '<?php //echo site_url('analises_swot/ajax_edit_dimensao'); ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_dimensao [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_dimensao [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_dimensao [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_dimensao [name="' + key + '"]').val(value);
                        }
                    });
                    $('#avaliacao_dimensao').val(json.avaliacao);
                    demo1.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }*/


    function editAmbienteExterno(id) {
        $.ajax({
            'url': '<?= site_url('analises_swot/ajax_edit_ambiente_externo') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_ambiente_externo [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_ambiente_externo [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_ambiente_externo [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_ambiente_externo [name="' + key + '"]').val(value);
                        }
                    });
                    $('#avaliacao_ambiente_externo').val(json.risco_oportunidade);
                    demo3.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }


    function editAmbienteInterno(id) {
        $.ajax({
            'url': '<?= site_url('analises_swot/ajax_edit_ambiente_interno') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_ambiente_interno [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_ambiente_interno [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_ambiente_interno [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_ambiente_interno [name="' + key + '"]').val(value);
                        }
                    });
                    $('#avaliacao_ambiente_interno').val(json.ponto_fraco_forte);
                    demo2.bootstrapDualListbox('refresh', true);
                }
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('analises_swot/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_swot/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').prop('disabled', true);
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
                $('#btnSave').text('Salvar').prop('disabled', false);
            }
        });
    }


    /*function saveDimensao() {
        $.ajax({
            'url': '<?php //echo site_url('analises_swot/ajax_save_dimensao'); ?>',
            'type': 'POST',
            'data': $('#form_dimensao').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveDimensao').text('Salvando...');
                $('#btnSaveDimensao, #btnDeleteDimensao').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    // $('#modal_dimensao').modal('hide');

                    $('#form_dimensaoo')[0].reset();
                    $('#form_dimensao [name="id"]').val('');
                    table_dimensoes.ajax.reload(null, false);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveDimensao').text('Salvar');
                $('#btnSaveDimensao, #btnDeleteDimensao').prop('disabled', false);
            }
        });
    }*/


    function saveAmbienteExterno() {
        $.ajax({
            'url': '<?= site_url('analises_swot/ajax_save_ambiente_externo') ?>',
            'type': 'POST',
            'data': $('#form_ambiente_externo').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAmbienteExterno').text('Salvando...');
                $('#btnSaveAmbienteExterno, #btnDeleteAmbienteExterno').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    let status = $('#form_ambiente_externo [name="status"]:checked').val();
                    $('#form_ambiente_externo')[0].reset();
                    $('#form_ambiente_externo [name="id"]').val('');
                    $('#form_ambiente_externo [name="status"][value="' + status + '"]').prop('checked', true);
                    table_ambiente_externo.ajax.reload(null, false);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAmbienteExterno').text('Salvar');
                $('#btnSaveAmbienteExterno, #btnDeleteAmbienteExterno').prop('disabled', false);
            }
        });
    }


    function saveAmbienteInterno() {
        $.ajax({
            'url': '<?= site_url('analises_swot/ajax_save_ambiente_interno') ?>',
            'type': 'POST',
            'data': $('#form_ambiente_interno').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAmbienteInterno').text('Salvando...');
                $('#btnSaveAmbienteInterno, #btnDeleteAmbienteInterno').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    let status = $('#form_ambiente_interno [name="status"]:checked').val();
                    $('#form_ambiente_interno')[0].reset();
                    $('#form_ambiente_interno [name="id"]').val('');
                    $('#form_ambiente_interno [name="status"][value="' + status + '"]').prop('checked', true);
                    table_ambiente_interno.ajax.reload(null, false);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAmbienteInterno').text('Salvar');
                $('#btnSaveAmbienteInterno, #btnDeleteAmbienteInterno').prop('disabled', false);
            }
        });
    }


    function deleteAnaliseSwot(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_swot/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
    }


    /*function deleteDimensoes() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?php //echo site_url('analises_swot/ajax_delete_dimensoes'); ?>',
                'type': 'POST',
                'data': $('#form_dimensao').serialize(),
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnDeleteDimensao').text('Excluindo...');
                    $('#btnSaveDimensao, #btnDeleteDimensao').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_dimensao').modal('hide');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                },
                'complete': function () {
                    $('#btnDeleteDimensao').text('Excluir');
                    $('#btnSaveDimensao, #btnDeleteDimensao').prop('disabled', false);
                }
            });
        }
    }*/


    function deleteAmbientesExternos() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_swot/ajax_delete_ambientes_externos') ?>',
                'type': 'POST',
                'data': $('#form_ambiente_externo').serialize(),
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnDeleteAmbienteExterno').text('Excluindo...');
                    $('#btnSaveAmbienteExterno, #btnDeleteAmbienteExterno').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_ambiente_externo').modal('hide');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                },
                'complete': function () {
                    $('#btnDeleteAmbienteExterno').text('Excluir');
                    $('#btnSaveAmbienteExterno, #btnDeleteAmbienteExterno').prop('disabled', false);
                }
            });
        }
    }


    function deleteAmbientesInternos() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_swot/ajax_delete_ambientes_internos') ?>',
                'type': 'POST',
                'data': $('#form_ambiente_interno').serialize(),
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnDeleteAmbienteInterno').text('Excluindo...');
                    $('#btnSaveAmbienteInterno, #btnDeleteAmbienteInterno').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_ambiente_interno').modal('hide');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                },
                'complete': function () {
                    $('#btnDeleteAmbienteInterno').text('Excluir');
                    $('#btnSaveAmbienteInterno, #btnDeleteAmbienteInterno').prop('disabled', false);
                }
            });
        }
    }


    /*function deleteDimensao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?php //echo site_url('analises_swot/ajax_delete_dimensao'); ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_dimensaoo')[0].reset();
                        $('#form_dimensao [name="id"]').val('');
                        table_dimensoes.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }*/


    function deleteAmbienteExterno(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_swot/ajax_delete_ambiente_externo') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_ambiente_externo')[0].reset();
                        $('#form_ambiente_externo [name="id"]').val('');
                        table_ambiente_externo.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteAmbienteInterno(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_swot/ajax_delete_ambiente_interno') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_ambiente_interno')[0].reset();
                        $('#form_ambiente_interno [name="id"]').val('');
                        table_ambiente_interno.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
