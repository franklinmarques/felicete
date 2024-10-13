<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    .btn-success {
        background-color: #5cb85c;
        border-color: #4cae4c;
        color: #fff;
    }f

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
                    <li class="active">Análises multicritérios</li>
                </ol>
                <button class="btn btn-info" onclick="addAnaliseMulticriterio()"><i
                            class="glyphicon glyphicon-plus"></i>
                    Nova análise multicritério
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
                        <h3 class="modal-title">Formulario de análise multicritérios</h3>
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
        <div class="modal fade" id="modal_dimensao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Dimensões a serem analisadas</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_dimensao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label class="control-label"><strong>Nome dimensão</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col col-sm-6 text-right">
                                        <button type="button" id="btnSaveDimensao" onclick="saveDimensao()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairDimensao" onclick="saveDimensao(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label class="control-label"><strong>Descrição</strong></label>
                                        <textarea name="descricao" class="form-control" rows="3"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addDimensao();">
                                    <i class="fa fa-plus"></i> Nova dimensão
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_dimensoes" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Data</th>
                                    <th>Dimensão</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_criterio" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Critérios a serem analisadas</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_criterio" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" id="id_analise_criterio"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col col-sm-12 text-right">
                                        <button type="button" id="btnSaveCriterio" onclick="saveCriterio()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairCriterio" onclick="saveCriterio(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Dimensão</strong></label>
                                        <select name="id_dimensao" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label"><strong>Nome critério</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <label class="control-label"><strong>Descrição</strong></label>
                                        <textarea name="descricao" class="form-control" rows="3"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addCriterio();">
                                    <i class="fa fa-plus"></i> Novo critério
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_criterios" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Dimensão</th>
                                    <th>Critério</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_concorrente" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Gerenciar concorrentes</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_concorrente" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body" style="padding-top: 0;">
                                <div class="row form-group">
                                    <div class="col-sm-6">
                                        <label class="control-label"><strong>Nome concorrente</strong></label>
                                        <input type="text" name="nome" class="form-control">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-sm-6 text-right">
                                        <button type="button" id="btnSaveConcorrente" onclick="saveConcorrente()"
                                                class="btn btn-success">Salvar
                                        </button>
                                        <button type="button" id="btnSaveSairConcorrente"
                                                onclick="saveConcorrente(true)"
                                                class="btn btn-success">Salvar e sair
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row">
                            <div class="col-md-12">
                                <button type="button" class="btn btn-sm btn-info" onclick="addConcorrente();">
                                    <i class="fa fa-plus"></i> Novo concorrente
                                </button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="table_concorrentes" class="table table-striped table-condensed"
                                   style="width: 100%; border-spacing: 0;">
                                <thead>
                                <tr>
                                    <th>Nome análise</th>
                                    <th>Concorrente</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_peso_desempenho" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Ponderação Peso x Desempenho</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="row">
                            <div class="col-sm-2 text-right">
                                <p class="text-primary"><strong>Peso:<br>Desempenho:</strong></p>
                            </div>
                            <div class="col-sm-7">
                                <p class="text-primary">De 0% a 100% (a soma dos pesos em cada dimensão deve ser igual
                                    ou inferior a 100).<br>De 1 a 10.</p>
                            </div>
                            <div class="col-sm-3 text-right">
                                <button type="button" id="btnSavePesoImpacto" onclick="savePesoDesempenho()"
                                        class="btn btn-success">Salvar
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            </div>
                        </div>
                        <div id="alert"></div>
                        <form action="#" id="form_peso_desempenho" class="form-horizontal">
                            <input type="hidden" value="" name="id_analise"/>
                            <div class="form-body">
                                <div class="table-responsive">
                                    <table id="table_peso_desempenho"
                                           class="table table-bordered table-condensed"
                                           style="width: 100%;">
                                        <thead>
                                        <tr class="active">
                                            <th rowspan="2">Dimensão</th>
                                            <th colspan="2">Fatores em análise</th>
                                        </tr>
                                        <tr class="active">
                                            <th>Critério</th>
                                            <th>Peso (soma = 100)</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_consolidacao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Consolidação multicritérios</h3>
                    </div>
                    <h3 class="text-center">ANÁLISE DE CONCORRÊNCIA (MULTICRITÉRIOS)</h3>
                    <div class="modal-body form">
                    </div>
                    <div class="modal-footer">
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

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Análises multicritérios';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.rowGroup.min.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let save_method;
    let table, table_dimensoes, table_criterios, table_concorrentes;


    $('.date').mask('00/00/0000');
    $('.numero').mask('000');


    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('analises_multicriterios/ajax_list') ?>',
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

        table_dimensoes = $('#table_dimensoes').DataTable({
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
                'url': '<?= site_url('analises_multicriterios/ajax_list_dimensoes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_dimensao [name="id_analise"]').val();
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
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_criterios = $('#table_criterios').DataTable({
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
                'url': '<?= site_url('analises_multicriterios/ajax_list_criterios') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#id_analise_criterio').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_criterio [name="id_dimensao"]').html($(json.id_dimensoes).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_concorrentes = $('#table_concorrentes').DataTable({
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
                'url': '<?= site_url('analises_multicriterios/ajax_list_concorrentes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_analise = $('#form_concorrente [name="id_analise"]').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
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
        $.fn.dataTable.tables({'visible': true, 'api': true}).columns.adjust();
    });


    function addAnaliseMulticriterio() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('#modal_form .modal-title').text('Adicionar analise multicritério');
        $('.combo_nivel1').hide();
    }


    function gerenciarDimensoes(id_analise) {
        $('#form_dimensao')[0].reset();
        $('#form_dimensao [name="id"]').val('');
        $('#form_dimensao [name="id_analise"]').val(id_analise);
        $('#form_dimensao .form-group').removeClass('has-error');
        $('#form_dimensao .help-block').empty();
        $('#form_dimensao .combo_nivel1').hide();
        table_dimensoes.ajax.reload(null, false);
        $('#modal_dimensao').modal('show');
    }


    function addDimensao() {
        $('#form_dimensao')[0].reset();
        $('#form_dimensao [name="id"]').val('');
    }


    function gerenciarCriterios(id_analise) {
        $('#form_criterio')[0].reset();
        $('#form_criterio [name="id"]').val('');
        $('#id_analise_criterio').val(id_analise);
        $('#form_criterio .form-group').removeClass('has-error');
        $('#form_criterio .help-block').empty();
        $('#form_criterio .combo_nivel1').hide();
        table_criterios.ajax.reload(null, false);
        $('#modal_criterio').modal('show');
    }


    function addCriterio() {
        $('#form_criterio')[0].reset();
        $('#form_criterio [name="id"]').val('');
    }


    function gerenciarConcorrentes(id_analise) {
        $('#form_concorrente')[0].reset();
        $('#form_concorrente [name="id"]').val('');
        $('#form_concorrente [name="id_analise"]').val(id_analise);
        $('#form_concorrente .form-group').removeClass('has-error');
        $('#form_concorrente .help-block').empty();
        $('#form_concorrente .combo_nivel1').hide();
        table_concorrentes.ajax.reload(null, false);
        $('#modal_concorrente').modal('show');
    }


    function addConcorrente() {
        $('#form_concorrente')[0].reset();
        $('#form_concorrente [name="id"]').val('');
    }


    function editAnaliseMulticriterio(id) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_edit') ?>',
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

                    $('#modal_form .modal-title').text('Editar analise multicritério');
                    $('#modal_form').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editDimensao(id) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_edit_dimensao') ?>',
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
                        $('#form_dimensao [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function editCriterio(id) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_edit_criterio') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_criterio [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_criterio [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function editConcorrente(id) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_edit_concorrente') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_concorrente [name="id"]').val(id);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_concorrente [name="' + key + '"]').val(value);
                    });
                }
            }
        });
    }


    function editPesoDesempenho(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_edit_peso_desempenho') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_peso_desempenho')[0].reset();
                $('#form_peso_desempenho [name="id_analise"]').val(id_analise);
                $('#form_peso_desempenho .form-group').removeClass('has-error');
                $('#form_peso_desempenho .help-block').empty();
                $('#form_peso_desempenho .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#table_peso_desempenho').html(json.table);
                    $('#modal_peso_desempenho').modal('show');
                }
            }
        });
    }


    function visualizarConsolidacao(id_analise) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/visualizar_consolidacao') ?>',
            'type': 'POST',
            'data': {
                'id_analise': id_analise
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_consolidacao .modal-body').html(json.table);
                    $('#modal_consolidacao').modal('show');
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
            url = '<?= site_url('analises_multicriterios/ajax_add') ?>';
        } else {
            url = '<?= site_url('analises_multicriterios/ajax_update') ?>';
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


    function saveDimensao(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_save_dimensao') ?>',
            'type': 'POST',
            'data': $('#form_dimensao').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairDimensao').text('Salvando...');
                } else {
                    $('#btnSaveDimensao').text('Salvando...');
                }
                $('#btnSaveDimensao, #btnSaveSairDimensao').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_dimensao')[0].reset();
                    $('#form_dimensao [name="id"]').val('');
                    table_dimensoes.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_dimensao').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveDimensao').text('Salvar').prop('disabled', false);
                $('#btnSaveSairDimensao').text('Salvar e sair').prop('disabled', false);
            }
        });
    }


    function saveCriterio(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_save_criterio') ?>',
            'type': 'POST',
            'data': $('#form_criterio').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairCriterio').text('Salvando...');
                } else {
                    $('#btnSaveCriterio').text('Salvando...');
                }
                $('#btnSaveCriterio, #btnSaveSairCriterio').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_criterio')[0].reset();
                    $('#form_criterio [name="id"]').val('');
                    table_criterios.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_criterio').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveCriterio').text('Salvar').prop('disabled', false);
                $('#btnSaveSairCriterio').text('Salvar e sair').prop('disabled', false);
            }
        });
    }


    function saveConcorrente(sair = false) {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_save_concorrente') ?>',
            'type': 'POST',
            'data': $('#form_concorrente').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                if (sair) {
                    $('#btnSaveSairConcorrente').text('Salvando...');
                } else {
                    $('#btnSaveConcorrente').text('Salvando...');
                }
                $('#btnSaveConcorrente, #btnSaveSairConcorrente').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_concorrente')[0].reset();
                    $('#form_concorrente [name="id"]').val('');
                    table_concorrentes.ajax.reload(null, false);
                    if (sair) {
                        $('#modal_concorrente').modal('hide');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveConcorrente').text('Salvar').prop('disabled', false);
                $('#btnSaveSairConcorrente').text('Salvar e sair').prop('disabled', false);
            }
        });
    }


    function savePesoDesempenho() {
        $.ajax({
            'url': '<?= site_url('analises_multicriterios/ajax_save_peso_desempenho') ?>',
            'type': 'POST',
            'data': $('#form_peso_desempenho').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePesoDesempenho').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_peso_desempenho').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePesoDesempenho').text('Salvar').prop('disabled', false);
            }
        });
    }


    function deleteAnaliseMulticriterio(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_multicriterios/ajax_delete') ?>',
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


    function deleteDimensao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_multicriterios/ajax_delete_dimensao') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_dimensao')[0].reset();
                        $('#form_dimensao [name="id"]').val('');
                        table_dimensoes.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteCriterio(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_multicriterios/ajax_delete_criterio') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_criterio')[0].reset();
                        $('#form_criterio [name="id"]').val('');
                        table_criterios.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding / update data');
                }
            });
        }
    }


    function deleteConcorrente(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('analises_multicriterios/ajax_delete_concorrente') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_concorrente')[0].reset();
                        $('#form_concorrente [name="id"]').val('');
                        table_concorrentes.ajax.reload(null, false);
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
