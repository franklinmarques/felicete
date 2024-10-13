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
                    <li class="active">Gerenciar Executores Analisados</li>
                </ol>
                <?php if ($nome_crono_analise): ?>
                    <h4><strong>Crono Análise:</strong> <?= $nome_crono_analise ?></h4>
                <?php endif; ?>
                <button class="btn btn-info" onclick="addExecutores()"><i class="glyphicon glyphicon-plus"></i>
                    Incluir analisado
                </button>
                <br>
                <br>
                <form id="busca" autocomplete="off">
                    <div class="row form-group">
                        <div class="col-sm-4">
                            <label>Filtrar por processo</label>
                            <?= form_dropdown('id_processo_apuracao', $processos, '', 'class="form-control" onchange="reloadTable()"') ?>
                        </div>
                        <div class="col-sm-4">
                            <label>Filtrar por atividade</label>
                            <?= form_dropdown('id_atividade_apuracao', ['' => 'Todas'], '', 'class="form-control" onchange="reloadTable()"') ?>
                        </div>
                        <div class="col-sm-4">
                            <label>Filtrar por etapa</label>
                            <?= form_dropdown('id_etapa_apuracao', ['' => 'Todas'], '', 'class="form-control" onchange="reloadTable()"') ?>
                        </div>
                    </div>
                    <div class="row form-group">
                        <label class="control-label col-sm-1">Visualizar</label>
                        <div class="col-sm-11">
                            <label class="checkbox-inline">
                                <input type="checkbox" id="visualizar_processo" value="4" onchange="toggleVis(this);">
                                Processo
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" id="visualizar_atividade" value="5" onchange="toggleVis(this);">
                                Atividade
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" id="visualizar_etapa" value="6" onchange="toggleVis(this);">
                                Etapa
                            </label>
                        </div>
                    </div>
                </form>
                <table id="table" class="table table-striped table-condensed" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Agente/Equipe</th>
                        <th>Status</th>
                        <th>Tipo de apuração</th>
                        <th>Nível de apuração</th>
                        <th>Processo</th>
                        <th>Atividade</th>
                        <th>Etapa</th>
                        <th>Início</th>
                        <th>Término</th>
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
                            <input type="hidden" value="<?= $id_crono_analise ?>" name="id_crono_analise"/>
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
                                    <?= form_multiselect('id_equipes[]', [], [], 'id="id_equipes" class="form-control demo1"'); ?>
                                </div>
                            </div>
                            <div id="colaboradores" class="row form-group" style="display: none;">
                                <div class="col-md-12">
                                    <?= form_multiselect('id_usuarios[]', [], [], 'id="id_usuarios" class="form-control demo2"'); ?>
                                </div>
                            </div>
                            <div id="equipe" class="row form-group">
                                <label class="col-sm-3 control-label">Equipe</label>
                                <div class="col-md-6">
                                    <?= form_dropdown('id_equipe', [], '', 'id="id_equipe" class="form-control"'); ?>
                                </div>
                            </div>
                            <div id="colaborador" class="row form-group" style="display: none;">
                                <label class="col-sm-3 control-label">Colaborador(a)</label>
                                <div class="col-md-6">
                                    <?= form_dropdown('id_usuario', [], '', 'id="id_usuario" class="form-control"'); ?>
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
                                    <?= form_dropdown('status_apontamento_ativo', $status_apontamento, '', 'class="form-control"') ?>
                                </div>
                                <label class="col-sm-2 control-label">Tipo de apuração</label>
                                <div class="col-sm-2">
                                    <?= form_dropdown('tipo_apuracao', $tipos_apuracao, '', 'class="form-control"') ?>
                                </div>
                                <label class="col-sm-2 control-label">Nível de apuração</label>
                                <div class="col-sm-2">
                                    <?= form_dropdown('nivel_apuracao', $niveis_apuracao, '', 'class="form-control nivel_apuracao" onchange="selecionarNivelMedicao()"') ?>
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
        document.title = 'CORPORATE RH - LMS - Gerenciar Executores';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>

<script>

    let save_method, demo1, demo2;
    let table;

    $('.date').mask('00/00/0000');

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('dimensionamento/executores/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_crono_analise = '<?= $id_crono_analise ?>';
                    d.id_processo_apuracao = $('#busca [name="id_processo_apuracao"]').val();
                    d.id_atividade_apuracao = $('#busca [name="id_atividade_apuracao"]').val();
                    d.id_etapa_apuracao = $('#busca [name="id_etapa_apuracao"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#busca [name="id_atividade_apuracao"]').html($(json.atividades).html());
                    $('#busca [name="id_etapa_apuracao"]').html($(json.etapas).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '25%',
                    'targets': [0, 4, 5, 6]
                },
                {
                    'visible': false,
                    'targets': [4, 5, 6]
                },
                {
                    'className': 'text-center',
                    'targets': [7, 8]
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
            if (save_method === 'add') {
                $('#equipes').show();
                $('#colaboradores').hide();
            } else {
                $('#equipe').show();
                $('#colaborador').hide();
            }
        } else if (this.value === 'C') {
            if (save_method === 'add') {
                $('#equipes').hide();
                $('#colaboradores').show();
            } else {
                $('#equipe').hide();
                $('#colaborador').show();
            }
        }
    });


    function toggleVis(elem) {
        let column = table.column(elem.value);
        column.visible($(elem).is(':checked'));
    }


    function addExecutores() {
        $.ajax({
            'url': '<?= site_url('dimensionamento/executores/ajax_novo') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_crono_analise': '<?= $id_crono_analise ?>'
            },
            'beforeSend': function () {
                save_method = 'add';
                $('#form_executores')[0].reset();
                $('.form-group').removeClass('has-error');
                $('#equipes, #colaboradores').show();
                $('#equipe, #colaborador').hide();
                $('.help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_executores [name="tipo"][value="E"]').prop('checked', true).trigger('change');
                $('#id_equipes').html($(json.equipes).html());
                $('#id_usuarios').html($(json.executores).html());
                $('#id_processo_apuracao').html($(json.processos).html());
                $('#id_atividade_apuracao').html($(json.atividades).html());
                $('#id_etapa_apuracao').html($(json.etapas).html());

                selecionarNivelMedicao();
                demo1.bootstrapDualListbox('refresh', true);
                demo2.bootstrapDualListbox('refresh', true);
                $('#modal_executores .modal-title').text('Gerenciar executores');
                $('#modal_executores').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editExecutor(id) {
        $.ajax({
            'url': '<?= site_url('dimensionamento/executores/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form_executores')[0].reset();
                $('.form-group').removeClass('has-error');
                $('#equipe, #colaborador').show();
                $('#equipes, #colaboradores').hide();
                $('.help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#id_equipe').html($(json.equipes).html());
                $('#id_usuario').html($(json.executores).html());
                $('#id_processo_apuracao').html($(json.processos).html());
                $('#id_atividade_apuracao').html($(json.atividades).html());
                $('#id_etapa_apuracao').html($(json.etapas).html());

                $.each(json.data, function (key, value) {
                    if ($('#form_executores [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_executores [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null).trigger('change');
                    } else {
                        $('#form_executores [name="' + key + '"]').val(value);
                    }
                });
                selecionarNivelMedicao();

                $('#modal_executores .modal-title').text('Editar executor');
                $('#modal_executores').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function filtrarNivelApuracao() {
        let data = $('#form_executores .nivel_apuracao').serialize();
        $.ajax({
            'url': '<?= site_url('dimensionamento/executores/filtrar_nivel_apuracao') ?>',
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
            case '':
            case '3':
                $('#id_etapa_apuracao').prop('disabled', false);
            case '2':
                $('#id_atividade_apuracao').prop('disabled', false);
            case '1':
                $('#id_processo_apuracao').prop('disabled', false);
            default:
                $('#form_executores [name="nivel_apuracao"]').prop('disabled', false);
        }
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function salvarExecutores() {
        $.ajax({
            'url': '<?= site_url('dimensionamento/executores/ajax_') ?>' + save_method,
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


    function deleteExecutor(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('dimensionamento/executores/ajax_delete') ?>',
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
