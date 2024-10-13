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

    .wizard > .steps a, .wizard > .steps a:hover, .wizard > .steps a:active {
        background: #eee !important;
    }

    .wizard > .steps .current a, .wizard > .steps .current a:hover, .wizard > .steps .current a:active {
        background: #111343 !important;
        color: #fff;
        cursor: default;
    }

    .wizard > .steps .done a, .wizard > .steps .done a:hover, .wizard > .steps .done a:active {
        background: #758fb0 !important;
        color: #fff;
    }
</style>

<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-sm-12">
                <section class="panel">
                    <header class="panel-heading">
                        <i class="glyphicons glyphicons-nameplate"></i>&nbsp;
                        Gerenciar Estrutura Organizacional
                    </header>
                    <div class="panel-body">

                        <div class="row">
                            <div class="col-md-4">
                                <label for="depto">Departamento</label>
                                <?= form_dropdown('', $depto, '', 'id="depto" class="form-control input-sm" onchange="filtrarEstrutura();" autocomplete="off"') ?>
                            </div>
                            <div class="col-md-4">
                                <label for="area">Area</label>
                                <?= form_dropdown('', $area, '', 'id="area" class="form-control input-sm" onchange="filtrarEstrutura();" autocomplete="off"') ?>
                            </div>
                            <div class="col-md-4">
                                <label for="setor">Setor</label>
                                <?= form_dropdown('', $setor, '', 'id="setor" class="form-control input-sm" onchange="filtrarEstrutura();" autocomplete="off"') ?>
                            </div>
                        </div>
                        <hr>

                        <div id="wizard">
                            <h6>Processos</h6>
                            <div style="padding: 0; border-top: 1px solid #ddd; height: auto;">
                                <br>
                                <button id="novo_processo" class="btn btn-warning" onclick="addProcesso();">
                                    <i class="glyphicon glyphicon-plus"></i> Novo processo
                                </button>
                                <br>
                                <div class="table-responsive">
                                    <table id="table_processo" class="table table-striped table-condensed"
                                           style="width: 100%; border-spacing: 0;">
                                        <thead>
                                        <tr>
                                            <th>Processos</th>
                                            <th>Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <h6>Atividades</h6>
                            <div style="padding: 0; border-top: 1px solid #ddd;">
                                <br>
                                <button id="nova_atividade" class="btn btn-info" onclick="addAtividade();">
                                    <i class="glyphicon glyphicon-plus"></i> Nova atividade
                                </button>
                                <br>
                                <div class="table-responsive">
                                    <table id="table_atividade" class="table table-striped table-condensed"
                                           style="width: 100%; border-spacing: 0;">
                                        <thead>
                                        <tr>
                                            <th>Processo</th>
                                            <th>Atividades</th>
                                            <th>Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <h6>Etapas</h6>
                            <div style="padding: 0; border-top: 1px solid #ddd;">
                                <br>
                                <button id="nova_etapa" class="btn btn-info" onclick="addEtapa();">
                                    <i class="glyphicon glyphicon-plus"></i> Nova etapa
                                </button>
                                <br>
                                <table id="table_etapa" class="table table-striped table-condensed" cellspacing="0"
                                       width="100%">
                                    <thead>
                                    <tr>
                                        <th>Processo</th>
                                        <th>Atividade</th>
                                        <th>Etapa</th>
                                        <th nowrap>Grau complexidade</th>
                                        <th>Ações</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <h6>Itens</h6>
                            <div style="padding: 0; border-top: 1px solid #ddd;">
                                <br>
                                <button id="novo_item" class="btn btn-info" onclick="addItem();">
                                    <i class="glyphicon glyphicon-plus"></i> Novo item
                                </button>
                                <br>
                                <table id="table_item" class="table table-striped table-condensed" cellspacing="0"
                                       width="100%">
                                    <thead>
                                    <tr>
                                        <th>Processo</th>
                                        <th>Atividade</th>
                                        <th>Etapa</th>
                                        <th>Item</th>
                                        <th>Descrição</th>
                                        <th>Ações</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_processo" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar processo</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_processo" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                            <input type="hidden" value="" name="id_depto"/>
                            <input type="hidden" value="" name="id_area"/>
                            <input type="hidden" value="" name="id_setor"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text" maxlength="255">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveProcesso" onclick="saveProcesso()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_atividade" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar atividade</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_atividade" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_processo"/>
                            <div class="form-body">
                                <div class="row">
                                    <label class="control-label col-md-2">Processo:</label>
                                    <div class="col-md-9">
                                        <p id="form_atividade_nome_processo" class="form-control-static"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text" maxlength="255">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAtividade" onclick="saveAtividade()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_etapa" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar etapa</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_etapa" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_atividade"/>
                            <div class="form-body">
                                <div class="row">
                                    <label class="control-label col-md-2">Processo:</label>
                                    <div class="col-md-9">
                                        <p id="form_etapa_nome_processo" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="control-label col-md-2">Atividade:</label>
                                    <div class="col-md-9">
                                        <p id="form_etapa_nome_atividade" class="form-control-static"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text" maxlength="255">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-5">Grau de complexidade da etapa</label>
                                    <div class="col-md-6">
                                        <?= form_dropdown('grau_complexidade', $graus_complexidade, '', 'class="form-control"') ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Tipo de atividade</label>
                                    <div class="col-md-8">
                                        <?= form_dropdown('tipo_atividade', $tipos_atividade, '', 'class="form-control"') ?>
                                    </div>
                                </div>
                                <div class="row form-group atividades_fisicas">
                                    <label class="control-label col-md-5 text-nowrap">Volume/tamanho do item
                                        envolvido</label>
                                    <div class="col-md-6">
                                        <?= form_dropdown('tamanho_item', $tamanhos_item, '', 'class="form-control"') ?>
                                    </div>
                                </div>
                                <div class="row form-group atividades_fisicas">
                                    <label class="control-label col-md-5">Peso do item envolvido</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input name="peso_item" class="form-control peso" type="text"
                                                   aria-describedby="basic-addon">
                                            <span class="input-group-addon" id="basic-addon">Kg</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEtapa" onclick="saveEtapa()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_item" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar item</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_item" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_etapa"/>
                            <div class="form-body">
                                <div class="row">
                                    <label class="control-label col-md-2">Processo:</label>
                                    <div class="col-md-9">
                                        <p id="form_item_nome_processo" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="control-label col-md-2">Atividade:</label>
                                    <div class="col-md-9">
                                        <p id="form_item_nome_atividade" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="control-label col-md-2">Etapa:</label>
                                    <div class="col-md-9">
                                        <p id="form_item_nome_etapa" class="form-control-static"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text" maxlength="50">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Descrição</label>
                                    <div class="col-md-9">
                                        <input name="descricao" class="form-control" type="text" maxlength="50">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Unidade</label>
                                    <div class="col-md-4">
                                        <input name="unidade_medida" class="form-control" type="text" maxlength="10">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Valor</label>
                                    <div class="col-md-4">
                                        <input name="valor" class="form-control valor" type="text" class="form-control">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveItem" onclick="saveItem()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- page end-->
    </section>
</section>
<!--main content end-->

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/jquery.steps.css?1') ?>" rel="stylesheet">

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'RhSuite - Corporate RH Tools: Gerenciar Estruturas de Dimensionamento';
    });

</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery-steps/jquery.steps.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>
    let save_method;
    let table_processo, table_atividade, table_etapa, table_item;
    let estruturas = false;
    let processo = '';
    let atividade = '';
    let etapa = '';

    $('.valor').mask('#######0,00', {'reverse': true});
    $('.peso').mask('#####0,000', {'reverse': true});

    let steps = $('#wizard').steps({
        'headerTag': 'h6',
        'bodyTag': 'div',
        'transitionEffect': 0,
        'autoFocus': true,
        'enableFinishButton': false,
        'enablePagination': false,
        'enableAllSteps': true,
        'titleTemplate': '#title#',
        'startIndex': <?= $indice ?>
    });


    $(document).ready(function () {

        let url_language = '<?= base_url('assets/datatables/lang_pt-br.json') ?>';

        table_processo = $('#table_processo').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'bLengthChange': false,
            'searching': false,
            'paging': false,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('dimensionamento/estruturas/ajax_list_processos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.depto = $('#depto').val();
                    d.area = $('#area').val();
                    d.setor = $('#setor').val();
                    return d;
                }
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
            ],
            'drawCallback': function () {
                if (estruturas) {
                    $('#novo_processo').addClass('btn-info').removeClass('btn-warning');
                } else {
                    $('#novo_processo').addClass('btn-warning').removeClass('btn-info');
                }
            }
        });

        table_atividade = $('#table_atividade').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'bLengthChange': false,
            'searching': false,
            'paging': false,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('dimensionamento/estruturas/ajax_list_atividades') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.depto = $('#depto').val();
                    d.area = $('#area').val();
                    d.setor = $('#setor').val();
                    d.id_processo = processo;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Não há atividades cadastradas</span>';
                        }
                        return data;
                    },
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [0],
            'drawCallback': function () {
                if (processo.length === 0) {
                    $('#nova_atividade').addClass('btn-warning').removeClass('btn-info');
                } else {
                    $('#nova_atividade').addClass('btn-info').removeClass('btn-warning');
                }
            }
        });

        table_etapa = $('#table_etapa').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'bLengthChange': false,
            'searching': false,
            'paging': false,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('dimensionamento/estruturas/ajax_list_etapas') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.depto = $('#depto').val();
                    d.area = $('#area').val();
                    d.setor = $('#setor').val();
                    d.id_processo = processo;
                    d.id_atividade = atividade;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '33%',
                    'targets': [0, 1, 2]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Não há etapas cadastradas</span>';
                        }
                        return data;
                    },
                    "targets": [2]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [0, 1, 2],
            'drawCallback': function () {
                if (atividade.length === 0) {
                    $('#nova_etapa').addClass('btn-warning').removeClass('btn-info');
                } else {
                    $('#nova_etapa').addClass('btn-info').removeClass('btn-warning');
                }
            }
        });

        table_item = $('#table_item').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'bLengthChange': false,
            'searching': false,
            'paging': false,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('dimensionamento/estruturas/ajax_list_itens') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.depto = $('#depto').val();
                    d.area = $('#area').val();
                    d.setor = $('#setor').val();
                    d.id_processo = processo;
                    d.id_atividade = atividade;
                    d.id_etapa = etapa;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '20%',
                    'targets': [0, 1, 2, 3, 4]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Não há itens cadastrados</span>';
                        }
                        return data;
                    },
                    "targets": [3]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [0, 1, 2],
            'drawCallback': function () {
                if (etapa.length === 0) {
                    $('#novo_item').addClass('btn-warning').removeClass('btn-info');
                } else {
                    $('#novo_item').addClass('btn-info').removeClass('btn-warning');
                }
            }
        });

    });

    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({'visible': true, 'api': true}).columns.adjust();
    });

    $('#form_etapa [name="tipo_atividade"]').on('change', function () {
        if (this.value === '2') {
            $('.atividades_fisicas').show();
        } else {
            $('.atividades_fisicas').hide().find('select,input').val('');
        }
    });


    function filtrarEstrutura() {
        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/filtrar_estrutura') ?>',
            'type': 'POST',
            'data': {
                'depto': $('#depto').val(),
                'area': $('#area').val(),
                'setor': $('#setor').val()
            },
            'dataType': 'json',
            'success': function (json) {
                $('#area').html($(json.area).html());
                $('#setor').html($(json.setor).html());
                estruturas = ($('#depto').val() !== '' && $('#area').val() !== '' && $('#setor').val() !== '');
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function addProcesso() {
        if (estruturas === false) {
            alert('Selecione o departamento, a área e o setor onde será adicionada o novo processo.');
            return false;
        }

        save_method = 'add';
        $('#form_processo')[0].reset();
        $('#form_processo [name="id"]').val('');
        $('#form_processo [name="id_depto"]').val($('#depto').val());
        $('#form_processo [name="id_area"]').val($('#area').val());
        $('#form_processo [name="id_setor"]').val($('#setor').val());
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('.combo_nivel1').hide();
        $('.modal-title').text('Adicionar novo processo');
        $('#modal_processo').modal('show');
    }


    function addAtividade(id_processo = null) {
        if (id_processo === null) {
            id_processo = processo;
            if (id_processo.length === 0) {
                alert('Selecione o processo onde será cadastrado a nova atividade.');
                return false;
            }
        }

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_nova_atividade') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_processo': id_processo},
            'beforeSend': function () {
                save_method = 'add';
                $('#form_atividade')[0].reset();
                $('#form_atividade [name="id"], #form_atividade [name="id_processo"]').val('');
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                $('.combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_atividade [name="id_processo"]').val(id_processo);
                $.each(json, function (key, value) {
                    $('#form_atividade_nome_' + key).text(value);
                });

                $('.modal-title').text('Adicionar nova atividade');
                $('#modal_atividade').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addEtapa(id_atividade = null) {
        if (id_atividade === null) {
            id_atividade = atividade;
            if (processo.length === 0 && id_atividade.length === 0) {
                alert('Selecione o processo e a atividade onde serão cadastrados a nova etapa.');
                return false;
            } else if (id_atividade.length === 0) {
                alert('Selecione a atividade onde será cadastrada a nova etapa.');
                return false;
            }
        }

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_nova_etapa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_atividade': id_atividade},
            'beforeSend': function () {
                save_method = 'add';
                $('#form_etapa')[0].reset();
                $('#form_etapa [name="id"], #form_etapa [name="id_atividade"]').val('');
                $('.atividades_fisicas').hide().find('select,input').val('');
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                $('.combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_etapa [name="id_atividade"]').val(id_atividade);
                $('#form_etapa [name="nome"]').val(json.atividade);
                $('#form_etapa [name="grau_complexidade"]').val(json.grau_complexidade);
                $.each(json, function (key, value) {
                    $('#form_etapa_nome_' + key).text(value);
                });

                $('.modal-title').text('Adicionar nova etapa');
                $('#modal_etapa').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addItem(id_etapa = null) {
        if (id_etapa === null) {
            id_etapa = etapa;
            if (processo.length === 0 && atividade.length === 0 && id_etapa.length === 0) {
                alert('Selecione o processo, a atividade e a etapa onde serão cadastrados o novo item.');
                return false;
            } else if (atividade.length === 0 && id_etapa.length === 0) {
                alert('Selecione a atividade e a etapa onde serão cadastradas o novo item.');
                return false;
            } else if (id_etapa.length === 0) {
                alert('Selecione a etapa onde será cadastrada o novo item.');
                return false;
            }
        }

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_novo_item') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_etapa': id_etapa},
            'beforeSend': function () {
                save_method = 'add';
                $('#form_item')[0].reset();
                $('#form_item [name="id"], #form_item [name="id_etapa"]').val('');
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                $('.combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_item [name="id_etapa"]').val(id_etapa);
                $.each(json, function (key, value) {
                    $('#form_item_nome_' + key).text(value);
                });

                $('.modal-title').text('Adicionar novo item');
                $('#modal_item').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editProcesso(id) {
        save_method = 'update';
        $('#form_processo')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_edit_processo') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    $('#form_processo [name="' + key + '"]').val(value);
                });

                $('.modal-title').text('Editar processo - ' + json.nome);
                $('#modal_processo').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAtividade(id) {
        save_method = 'update';
        $('#form_atividade')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_edit_atividade') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    if (key === 'nomes') {
                        $.each(value, function (p, nome) {
                            $('#form_atividade_nome_' + p).text(nome);
                        });
                    } else {
                        $('#form_atividade [name="' + key + '"]').val(value);
                    }
                });

                $('.modal-title').text('Editar atividade - ' + json.nome);
                $('#modal_atividade').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editEtapa(id) {
        save_method = 'update';
        $('#form_etapa')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_edit_etapa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    if (key === 'nomes') {
                        $.each(value, function (p, nome) {
                            $('#form_etapa_nome_' + p).text(nome);
                        });
                    } else {
                        $('#form_etapa [name="' + key + '"]').val(value);
                    }
                });

                $('#form_etapa [name="tipo_atividade"]').trigger('change');
                $('.modal-title').text('Editar etapa - ' + json.nome);
                $('#modal_etapa').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editItem(id) {
        save_method = 'update';
        $('#form_item')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('dimensionamento/estruturas/ajax_edit_item') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    if (key === 'nomes') {
                        $.each(value, function (p, nome) {
                            $('#form_item_nome_' + p).text(nome);
                        });
                    } else {
                        $('#form_item [name="' + key + '"]').val(value);
                    }
                });

                $('.modal-title').text('Editar item - ' + json.nome);
                $('#modal_item').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveProcesso() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('dimensionamento/estruturas/ajax_add_processo') ?>';
        } else {
            url = '<?= site_url('dimensionamento/estruturas/ajax_update_processo') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_processo').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveProcesso').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_processo').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveProcesso').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveAtividade() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('dimensionamento/estruturas/ajax_add_atividade') ?>';
        } else {
            url = '<?= site_url('dimensionamento/estruturas/ajax_update_atividade') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_atividade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAtividade').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_atividade').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAtividade').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveEtapa() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('dimensionamento/estruturas/ajax_add_etapa') ?>';
        } else {
            url = '<?= site_url('dimensionamento/estruturas/ajax_update_etapa') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_etapa').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEtapa').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_etapa').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveEtapa').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveItem() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('dimensionamento/estruturas/ajax_add_item') ?>';
        } else {
            url = '<?= site_url('dimensionamento/estruturas/ajax_update_item') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_item').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveItem').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_item').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveItem').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteProcesso(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('dimensionamento/estruturas/ajax_delete_processo') ?>',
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
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }


    function deleteAtividade(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('dimensionamento/estruturas/ajax_delete_atividade') ?>',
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
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }


    function deleteEtapa(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('dimensionamento/estruturas/ajax_delete_etapa') ?>',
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
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }


    function deleteItem(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('dimensionamento/estruturas/ajax_delete_item') ?>',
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
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }


    function reloadTable() {
        table_processo.ajax.reload(null, false);
        table_atividade.ajax.reload(null, false);
        table_etapa.ajax.reload(null, false);
        table_item.ajax.reload(null, false);
    }


    function nextAtividade(processo_pai) {
        if (processo !== processo_pai || processo === '') {
            processo = processo_pai;
            atividade = '';
            etapa = '';
        }
        $('#wizard-t-1').trigger('click');
        reloadTable();
    }


    function nextEtapa(atividade_mae) {
        if (atividade !== atividade_mae || atividade === '') {
            atividade = atividade_mae;
            etapa = '';
        }
        $('#wizard-t-2').trigger('click');
        reloadTable();
    }


    function nextItem(etapa_mae) {
        etapa = etapa_mae;
        $('#wizard-t-3').trigger('click');
        reloadTable();
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
