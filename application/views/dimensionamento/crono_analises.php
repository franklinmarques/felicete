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
                    <li class="active">Gerenciar Crono Análises</li>
                </ol>
                <button class="btn btn-info" onclick="addCronoAnalise()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar crono análise
                </button>
                <br/>
                <br/>
                <table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Nome da análise</th>
                        <th>Status</th>
                        <th>Processo analisado</th>
                        <th>Período inicial</th>
                        <th>Período final</th>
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
                        <h3 class="modal-title">Formulario de crono análise</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Padrão <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_processo', $processos, '', 'class="form-control"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Data início <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <input name="data_inicio" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-3">Data término <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <input name="data_termino" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Staus</label>
                                    <div class="col-md-3">
                                        <select name="status" class="form-control">
                                            <option value="A">Ativa</option>
                                            <option value="I">Inativa</option>
                                        </select>
                                    </div>
                                    <label class="control-label col-md-3">Base tempo</label>
                                    <div class="col-md-3">
                                        <select name="base_tempo" class="form-control">
                                            <option value="S">Segundo</option>
                                            <option value="I">Minuto</option>
                                            <option value="H">Hora</option>
                                            <option value="D">Dias</option>
                                            <option value="W">Semana</option>
                                            <option value="Q">Quinzena</option>
                                            <option value="M">Mês</option>
                                            <option value="B">Bimestre</option>
                                            <option value="T">Trimestre</option>
                                            <option value="E">Semestre</option>
                                            <option value="Y">Ano</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3 text-nowrap">Unidade produção</label>
                                    <div class="col-md-8">
                                        <input name="unidade_producao" class="form-control" type="text">
                                        <i class="text-muted">Ex.: peças, caixas, processos, lotes, propostas,
                                            volumes</i>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSave" onclick="save()">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_executores" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Gerenciar executores</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_executores" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id_crono_analise"/>
                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo" class="tipo" value="E" checked> Selecionar
                                        equipes
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo" class="tipo" value="C"> Selecionar
                                        colaboradores
                                    </label>
                                </div>
                            </div>
                            <div id="equipes" class="row form-group">
                                <div class="col-md-12">
                                    <?= form_multiselect('id_equipe[]', [], [], 'id="id_equipes" class="form-control demo1"'); ?>
                                </div>
                            </div>
                            <div id="colaboradores" class="row form-group" style="display: none;">
                                <div class="col-md-12">
                                    <?= form_multiselect('id_usuario[]', [], [], 'id="id_usuarios" class="form-control demo2"'); ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-4">
                                    <label>Processo</label>
                                    <select id="id_processo_apuracao" name="id_processo_apuracao"
                                            class="form-control nivel_apuracao" onchange="filtrarNivelApuracao()">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label>Atividade</label>
                                    <select id="id_atividade_apuracao" name="id_atividade_apuracao"
                                            class="form-control nivel_apuracao" onchange="filtrarNivelApuracao()">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <div class="col-sm-4">
                                    <label>Etapa</label>
                                    <select id="id_etapa_apuracao" name="id_etapa_apuracao"
                                            class="form-control nivel_apuracao">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label">Status apontamento</label>
                                <div class="col-sm-2">
                                    <select name="status_apontamento" class="form-control">
                                        <option value="1">Ativo</option>
                                        <option value="0">Inativo</option>
                                    </select>
                                </div>
                                <label class="col-sm-2 control-label">Tipo de apuração</label>
                                <div class="col-sm-2">
                                    <select name="tipo_apuracao" class="form-control">
                                        <option value="A">Automático</option>
                                        <option value="M">Manual</option>
                                    </select>
                                </div>
                                <label class="col-sm-2 control-label">Nível de apuração</label>
                                <div class="col-sm-2">
                                    <select name="nivel_apuracao" class="form-control nivel_apuracao"
                                            onchange="selecionarNivelMedicao()">
                                        <option value="1">Processo</option>
                                        <option value="2">Atividade</option>
                                        <option value="3">Etapa</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label">Data início apuração</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_inicio_apuracao"
                                           class="form-control text-center date" placeholder="dd/mm/aaaa">
                                </div>
                                <label class="col-sm-3 control-label">Data término apuração</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_termino_apuracao"
                                           class="form-control text-center date" placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEscolas" onclick="salvarExecutores();"
                                class="btn btn-success">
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

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Crono Análises';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>

<script>

    let save_method;
    let demo1;
    let table;

    $('.date').mask('00/00/0000');

    $(document).ready(function () {

        table = $('#table').DataTable({
            'dom': "<'row'<'#status.col-sm-6'><'col-sm-6'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('dimensionamento/crono_analises/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.status = $('#status select').val();

                    return d;
                },
                'dataSrc': function (json) {
                    if (json.draw === 1) {
                        $("#status").html(
                            '<br>Status&ensp;' +
                            '<select class="form-control input-sm" onchange="reloadTable();">\n' +
                            '<option value="">Todas</option>\n' +
                            '<option value="A">Ativas</option>\n' +
                            '<option value="I">Inativas</option>\n' +
                            '</select>'
                        );
                    }
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '60%',
                    'targets': [0]
                },
                {
                    'width': '40%',
                    'targets': [2]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 3, 4]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });


        demo1 = $('.demo1').bootstrapDualListbox({
            'nonSelectedListLabel': 'Equipes disponíveis',
            'selectedListLabel': 'Equipes crono analisadas',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

        demo2 = $('.demo2').bootstrapDualListbox({
            'nonSelectedListLabel': 'Colaboradores disponíveis',
            'selectedListLabel': 'Colaboradores crono analisados',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

    });

    $('.tipo').on('change', function () {
        if (this.value === 'E') {
            $('#equipes').show();
            $('#colaboradores').hide();
        } else if (this.value === 'C') {
            $('#equipes').hide();
            $('#colaboradores').show();
        }
    });


    function addCronoAnalise() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('.modal-title').text('Adicionar crono análise');
        $('.combo_nivel1').hide();
    }


    function editCronoAnalise(id) {
        save_method = 'update';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('dimensionamento/crono_analises/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    $('#form [name="' + key + '"]').val(value);
                });

                $('.modal-title').text('Editar crono análise');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editExecutores(id) {
        $.ajax({
            'url': '<?= site_url('dimensionamento/crono_analises/editar_executores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form_executores')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_executores [name="id_crono_analise"]').val(id);
                $('#form_executores [name="tipo"][value="E"]').prop('checked', true).trigger('change');
                $('#id_equipes').html($(json.equipes).html());
                $('#id_usuarios').html($(json.executores).html());
                $('#id_processo_apuracao').html($(json.processos).html());
                $('#id_atividade_apuracao').html($(json.atividades).html());
                $('#id_etapa_apuracao').html($(json.etapas).html());

                demo1.bootstrapDualListbox('refresh', true);
                demo2.bootstrapDualListbox('refresh', true);
                $('#modal_executores').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function filtrarNivelApuracao() {
        const data = $('#form_executores .nivel_apuracao').serialize();
        $.ajax({
            'url': '<?= site_url('dimensionamento/crono_analises/filtrar_nivel_apuracao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'beforeSend': function () {
                $('#form_executores .nivel_apuracao').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#id_atividade_apuracao').html($(json.atividades).html());
                $('#id_etapa_apuracao').html($(json.etapas).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                selecionarNivelMedicao();
            }
        });
    }


    function selecionarNivelMedicao() {
        $('#form_executores .nivel_apuracao').prop('disabled', true);
        const elem = $('#form_executores [name="nivel_apuracao"]').val();
        switch (elem) {
            case '1':
                $('#id_processo_apuracao').prop('disabled', false);
            case '2':
                $('#id_atividade_apuracao').prop('disabled', false);
            case '3':
                $('#id_etapa_apuracao').prop('disabled', false);
            default:
                $('#form_executores [name="nivel_apuracao"]').prop('disabled', false);
        }
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('dimensionamento/crono_analises/ajax_add') ?>';
        } else {
            url = '<?= site_url('dimensionamento/crono_analises/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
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


    function salvarExecutores() {
        $.ajax({
            'url': '<?= site_url('dimensionamento/crono_analises/salvar_executores') ?>',
            'type': 'POST',
            'data': $('#form_executores').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveExecutores').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_executores').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveExecutores').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteCronoAnalise(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('dimensionamento/crono_analises/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });

        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
