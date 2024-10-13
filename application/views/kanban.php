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

    .sortable-box-placeholder {
        height: 50px !important;
        border: 1px dashed #337ab7;
        margin-bottom: 20px;
        background: #eee;
    }

    #draggable_portlets thead tr th {
        border: 1px solid #ddd;
        padding: 8px;
    }

    #draggable_portlets tbody {
        min-height: 100vh;
        background-color: #eee;
    }

    #draggable_portlets tbody tr td {
        vertical-align: top;
    }

    .sortable {
        min-height: 40px !important;
        padding: 5px;
    }

    .sortable .panel {
        border-radius: 0;
        margin: 10px 0;
        cursor: pointer;
    }

    .sortable-d {
        border-left: 4px solid #17a2b8;
        box-shadow: 2px -1px 0 -1px #ddd inset;
    }

    .sortable-n {
        border-left: 4px solid #ffc107;
        box-shadow: 2px -1px 0 -1px #ddd inset;
    }

    .sortable-a {
        border-left: 4px solid #dc3545;
        box-shadow: 2px -1px 0 -1px #ddd inset;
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
                    <li class="active">Atividades - Kanban</li>
                </ol>
                <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                    <div class="row">
                        <div class="col-md-4">
                            <label>Filtrar por departamento</label>
                            <?= form_dropdown('id_depto', $deptos, $depto_atual, 'onchange="filtrar()" class="form-control"'); ?>
                        </div>
                        <div class="col-md-4">
                            <label>Filtrar por área</label>
                            <?= form_dropdown('id_area', $areas, $area_atual, 'onchange="filtrar();" class="form-control"'); ?>
                        </div>
                        <div class="col-md-4">
                            <label>Filtrar por setor</label>
                            <?= form_dropdown('id_setor', $setores, $setor_atual, 'onchange="filtrar();" class="form-control"'); ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Filtrar por executor(a)</label>
                            <?= form_dropdown('id_executor', $executores, $executor_atual, 'onchange="filtrar();" class="form-control"'); ?>
                        </div>
                        <div class="col-md-2">
                            <label>Filtrar por status</label>
                            <?= form_dropdown('status', $status, 'P', 'onchange="filtrar();" class="form-control"'); ?>
                        </div>
                        <div class="col-md-4">
                            <label>Filtrar por projeto/grupo</label>
                            <?= form_dropdown('id_quadro', $quadros, '', 'onchange="filtrar();" class="form-control"'); ?>
                        </div>
                        <div class="col-md-2">
                            <br>
                            <button type="button" class="btn btn-info" onclick="addQuadro();"><i
                                        class="fa fa-plus"></i> Novo projeto/grupo
                            </button>
                        </div>
                    </div>
                </form>
                <br/>
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#estruturas" aria-controls="estruturas" role="tab" data-toggle="tab">Estrutura dos
                            quadros e colunas</a>
                    </li>
                    <li role="presentation">
                        <a href="#dados" aria-controls="dados" role="tab" data-toggle="tab">Dados de Atividades e
                            etapas</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active table-responsive" id="estruturas">
                        <table id="table_estruturas" class="table table-striped table-bordered table-condensed"
                               style="width: 100%; border-spacing: 0;">
                            <thead>
                            <tr>
                                <th colspan="2" class="text-center active">Quadro</th>
                                <th colspan="2" class="text-center active">Coluna</th>
                            </tr>
                            <tr>
                                <th>Nome</th>
                                <th>Ações</th>
                                <th>Nome</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="dados">
                        <br>
                        <div class="table_dados table-responsive">
                            <table id="draggable_portlets" style="width: 100%; border-spacing: 0;">
                                <thead>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <!--<br>
                        <div class="row-fluid" id="draggable_portlets">
                            <div class="col-md-4 column sortable">
                                <div class="panel panel-default">
                                    <div class="panel-body">
                                        Atividade1
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 column sortable">
                                <div class="panel panel-default">
                                    <div class="panel-body">
                                        Atividade4
                                    </div>
                                </div>
                            </div>
                        </div>-->


                        <!--<div class="row">
                            <div class="col-sm-12">
                                <div class="row-fluid" id="draggable_portlets2">
                                    <div class="col-md-4 column sortable">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade1
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade2
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade3
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 column sortable">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade4
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade5
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade6
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 column sortable">
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade7
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade8
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel panel-default">
                                                    <div class="panel-body">
                                                        Atividade9
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>-->


                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_quadro" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de evento de apontamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_quadro" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-1">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveQuadro" onclick="saveQuadro()" class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_coluna" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de evento de apontamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_coluna" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_quadro"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome do quadro:</label>
                                    <div class="col-md-9">
                                        <p id="nome_quadro" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome da coluna:</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Cor de destaque:</label>
                                    <div class="col-md-3">
                                        <input name="cor" type="text" class="form-control"
                                               onchange="mudarCorColuna(this);">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-2">
                                        <input id="cor_coluna" class="form-control" type="color"
                                               onchange="mudarCorColuna(this);">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveColuna" onclick="saveColuna()" class="btn btn-success">Salvar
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
                        <h3 class="modal-title">Formulario de evento de apontamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_atividade" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_quadro"/>
                            <input type="hidden" value="" name="ordem"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Atividade:</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text"
                                               placeholder="Nome da atividade">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Descrição:</label>
                                    <div class="col-md-9">
                                        <textarea name="descricao" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Estágio:</label>
                                    <div class="col-md-9">
                                        <select name="id_etapa_atual" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Responsável:</label>
                                    <div class="col-md-9">
                                        <select name="id_usuario_responsavel" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Tempo estimado:</label>
                                    <div class="col-md-3">
                                        <input name="tempo_estimado" class="form-control text-center hora" type="text"
                                               placeholder="hhh:mm">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-3">Tempo gasto:</label>
                                    <div class="col-md-3">
                                        <input name="tempo_gasto" class="form-control text-center hora" type="text"
                                               placeholder="hhh:mm">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data limite:</label>
                                    <div class="col-md-3">
                                        <input name="data_limite" class="form-control text-center date" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Status:</label>
                                    <div class="col-md-4">
                                        <?= form_dropdown('status', $status, 'P', 'class="form-control"'); ?>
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
                        <button type="button" id="btnCopiaAtividade" onclick="copia_atividade()"
                                class="btn btn-success form_atividade_btn_edit">Salvar cópia
                        </button>
                        <button type="button" id="btnDeleteAtividade" onclick="deleteAtividade()"
                                class="btn btn-danger form_atividade_btn_edit">Excluir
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

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar detalhes de eventos';
    });
</script>

<script src="<?= base_url('assets/js/jquery-ui/jquery-ui-1.10.1.custom.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<!--<script src="--><?php //echo base_url('assets/js/draggable-portlet.js') ?><!--"></script>-->

<script>
    const DraggablePortlet = function () {

        return {
            //main function to initiate the module
            init: function () {
                if (!jQuery().sortable) {
                    return;
                }
                $("#draggable_portlets").sortable({
                    // containment: ".sortable",

                    'connectWith': '.buu',
                    'items': '.sortable .panel',
                    'opacity': 0.8,
                    'coneHelperSize': true,
                    'placeholder': 'sortable-box-placeholder round-all',
                    'forcePlaceholderSize': true,
                    'tolerance': 'pointer',
                    'update': function (event, ui) {
                        moverAtividade(ui.item.data('id'), $(ui.item).parent().index(), ui.item.index());
                    }
                }),
                    $(".column").disableSelection();
            }
        };

    }();

</script>

<script>

    let table_estruturas, table_dados;

    $('.date').mask('00/00/0000');
    $('.hora').mask('#00:00', {'reverse': true});

    // $('.portlet').portlet();

    $(document).ready(function () {

        DraggablePortlet.init();

        table_estruturas = $('#table_estruturas').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('kanban/listar_estruturas') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_quadro = $('#busca select[name="id_quadro"]').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 2]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[4] !== null) {
                            $(td).css({
                                'border-left': '4px solid ' + rowData[4],
                                'box-shadow': '2px -1px 0 -1px #ddd inset'
                            });
                        }
                    },
                    "mRender": function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Nenhuma coluna existente</span>';
                        }
                        return data;
                    },
                    "targets": [2]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1, -3],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [1, 0, 3, 2]
        });

        /*table_dados = $('#table_dados').DataTable({
            'info': false,
            'lengthChange': false,
            'searching': false,
            'paging': false,
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?php //echo base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?php //echo site_url('kanban/listar_dados') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_quadro = $('#busca select[name="id_quadro"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    // table_dados.columns.data(json.columns);
                    let tableHeaders = '<tr>';
                    $.each(json.columns, function (i, val) {
                        //     table_dados.columns(i).data(val);
                        tableHeaders += val;
                    });
                    tableHeaders += '</tr>';
                    $('#table_dados thead').empty().append(tableHeaders);
                    // alert(JSON.stringify(json.data));

                    let tableRows = '<tr class="column sortable">';
                    $.each(json.data, function (i, col) {
                        $.each(col, function (a, val) {
                            tableRows += '<td>' + val + '</td>';
                            //     table_dados.row.add(json.data);
                        });
                    });
                    tableRows += '</tr>';
                    // console.log(tableRows);
                    $('#table_dados tbody').empty().append(tableRows);
                    // // table_dados.rows.add(json.data);
                    // table_dados.columns.adjust();
                    // return json.data;
                }
            }
        });*/

    });

    $('#modal_atividade').on('show.bs.modal', function (event) {
        const panel = $(event.relatedTarget);
        const recipient = panel.data('id');
        if (recipient) {
            editAtividade(recipient);
        }
    });


    function filtrar() {
        const busca = $('#busca').serialize();
        $.ajax({
            'url': '<?= site_url('kanban/filtrar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca,
            'beforeSend': function () {
                $('#busca select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#busca select[name="' + key + '"]').html($(value).html());
                    });
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#busca select').prop('disabled', false);
            }
        });
    }


    function listarDados() {
        $.ajax({
            'url': '<?= site_url('kanban/listar_dados') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_quadro': $('#busca select[name="id_quadro"]').val()
            },
            'beforeSend': function () {
                $('#form_coluna')[0].reset();
                $('#form_coluna input[name="id"]').val('');
                $('#modal_coluna .form-group').removeClass('has-error');
                $('#modal_coluna .help-block').empty();
                $('#modal_coluna .modal-title').text('Adicionar coluna');
                $('#modal_coluna .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    let tableHeaders = '';
                    let tableRows = '<tr>';

                    if (json.data) {
                        tableHeaders += '<tr>';
                        $.each(json.columns, function (i, val) {
                            tableHeaders += val;
                            tableRows += '<td class="column sortable"></td>';
                        });
                        tableHeaders += '</tr>';
                    } else {
                        tableRows += '<td>Nenhum registro encontrado</td>';
                    }
                    tableRows += '</tr>';

                    $('#draggable_portlets thead').empty().append(tableHeaders);
                    $('#draggable_portlets tbody').empty().append(tableRows);

                    $.each(json.data, function (i, col) {
                        $.each(col, function (a, val) {
                            $('#draggable_portlets tbody tr td:eq(' + a + ')').append(val);
                        });
                    });
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function mudarCorColuna(elem) {
        $('#form_coluna input[name="cor"], #cor_coluna').val(elem.value);
    }


    function addQuadro() {
        $('#form_quadro')[0].reset();
        $('#form_quadro input[name="id"]').val('');
        $('#modal_quadro .form-group').removeClass('has-error');
        $('#modal_quadro .help-block').empty();
        $('#modal_quadro').modal('show');
        $('#modal_quadro .modal-title').text('Adicionar quadro');
        $('#modal_quadro .combo_nivel1').hide();
    }


    function addColuna(id_quadro) {
        $.ajax({
            'url': '<?= site_url('kanban/nova_coluna') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_quadro': id_quadro},
            'beforeSend': function () {
                $('#form_coluna')[0].reset();
                $('#form_coluna input[name="id"]').val('');
                $('#modal_coluna .form-group').removeClass('has-error');
                $('#modal_coluna .help-block').empty();
                $('#modal_coluna .modal-title').text('Adicionar coluna');
                $('#modal_coluna .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_coluna [name="id_quadro"]').val(json.id);
                    $('#nome_quadro').html(json.nome);

                    $('#modal_coluna').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addAtividade(id_coluna) {
        $.ajax({
            'url': '<?= site_url('kanban/nova_atividade') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_coluna': id_coluna,
                'id_depto': $('#busca select[name="id_depto"]').val(),
                'id_area': $('#busca select[name="id_area"]').val(),
                'id_setor': $('#busca select[name="id_setor"]').val()
            },
            'beforeSend': function () {
                $('#form_atividade')[0].reset();
                $('#form_atividade input[name="id"]').val('');
                $('#modal_atividade .form-group').removeClass('has-error');
                $('#modal_atividade .help-block').empty();
                $('#modal_atividade .modal-title').text('Adicionar atividade');
                $('#modal_atividade .combo_nivel1').hide();
                $('#modal_atividade .form_atividade_btn_edit').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_atividade [name="id_quadro"]').val(json.id_quadro);
                    $('#form_atividade [name="id_usuario_responsavel"]').html($(json.id_usuario_responsavel).html());
                    $('#form_atividade [name="id_etapa_atual"]').html($(json.id_etapa_atual).html());
                    $('#nome_coluna').html(json.nome);

                    $('#modal_atividade').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addEtapa() {
        $('#form_etapa')[0].reset();
        $('#form_etapa input[name="id"]').val('');
        $('#modal_etapa .form-group').removeClass('has-error');
        $('#modal_etapa .help-block').empty();
        $('#modal_etapa').modal('show');
        $('#modal_etapa .modal-title').text('Adicionar etapa');
        $('#modal_etapa .combo_nivel1').hide();
    }


    function editQuadro(id) {
        $.ajax({
            'url': '<?= site_url('kanban/editar_quadro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_quadro')[0].reset();
                $('#modal_quadro .form-group').removeClass('has-error');
                $('#modal_quadro .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_quadro [name="' + key + '"]').val(value);
                    });

                    $('#modal_quadro').modal('show');
                    $('#modal_quadro .modal-title').text('Editar quadro');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editColuna(id) {
        $.ajax({
            'url': '<?= site_url('kanban/editar_coluna') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_coluna')[0].reset();
                $('#modal_coluna .form-group').removeClass('has-error');
                $('#modal_coluna .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_coluna [name="id"]').val(json.id);
                    $('#form_coluna [name="id_quadro"]').val(json.id_quadro);
                    $('#form_coluna [name="nome"]').val(json.nome);
                    $('#form_coluna [name="cor"], #cor_coluna').val(json.cor);
                    $('#nome_quadro').html(json.nome_quadro);

                    $('#modal_coluna').modal('show');
                    $('#modal_coluna .modal-title').text('Editar coluna');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAtividade(id) {
        $.ajax({
            'url': '<?= site_url('kanban/editar_atividade') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_atividade')[0].reset();
                $('#modal_atividade .form-group').removeClass('has-error');
                $('#modal_atividade .help-block').empty();
                $('#modal_atividade .form_atividade_btn_edit').show();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_atividade [name="' + key + '"]').val(value);
                    });
                    $('#form_atividade [name="id_usuario_responsavel"]').html($(json.id_usuario_responsavel).html());
                    $('#form_atividade [name="id_etapa_atual"]').html($(json.id_etapa_atual).html());

                    $('#modal_atividade .modal-title').text('Editar atividade');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editEtapa(id) {
        $.ajax({
            'url': '<?= site_url('kanban/editar_etapa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_etapa')[0].reset();
                $('#modal_etapa .form-group').removeClass('has-error');
                $('#modal_etapa .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_etapa [name="' + key + '"]').val(value);
                    });

                    $('#modal_etapa').modal('show');
                    $('#modal_etapa .modal-title').text('Editar etapa');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTable() {
        table_estruturas.ajax.reload(null, false);
        // table_dados.ajax.reload(null, false);
        listarDados();
    }


    function saveQuadro() {
        $.ajax({
            'url': '<?= site_url('kanban/salvar_quadro') ?>',
            'type': 'POST',
            'data': $('#form_quadro').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveQuadro').text('Salvando..').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_quadro').modal('hide');
                    $('#busca select[name="id_quadro"]').html($(json.quadros).html());
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveQuadro').text('Salvar').prop('disabled', false);
            }
        });
    }


    function saveColuna() {
        $.ajax({
            'url': '<?= site_url('kanban/salvar_coluna') ?>',
            'type': 'POST',
            'data': $('#form_coluna').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveColuna').text('Salvando..').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_coluna').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveColuna').text('Salvar').prop('disabled', false);
            }
        });
    }


    function saveAtividade() {
        $.ajax({
            'url': '<?= site_url('kanban/salvar_atividade') ?>',
            'type': 'POST',
            'data': $('#form_atividade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAtividade').text('Salvando...');
                $('#modal_atividade .modal-footer .btn').prop('disabled', true);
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
                $('#btnSaveAtividade').text('Salvar');
                $('#modal_atividade .modal-footer .btn').prop('disabled', false);
            }
        });
    }


    function copiarAtividade() {
        $.ajax({
            'url': '<?= site_url('kanban/copiar_atividade') ?>',
            'type': 'POST',
            'data': $('#form_atividade').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAtividade').text('Salvando cópia...');
                $('#modal_atividade .modal-footer .btn').prop('disabled', true);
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
                $('#btnSaveAtividade').text('Salvar cópia');
                $('#modal_atividade .modal-footer .btn').prop('disabled', false);
            }
        });
    }


    function moverAtividade(id, eixo_x, eixo_y) {
        $.ajax({
            'url': '<?= site_url('kanban/mover_atividade') ?>',
            'type': 'POST',
            'data': {
                'id': id,
                'eixo_x': eixo_x,
                'eixo_y': eixo_y,
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#draggable_portlets').sortable('disable');
                $('.sortable .panel').css({'cursor': 'default'});
            },
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                    $('#draggable_portlets').sortable('refreshPositions');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#draggable_portlets').sortable('enable');
                $('.sortable .panel').css({'cursor': 'pointer'});
            }
        });
    }


    function saveEtapa() {
        $.ajax({
            'url': '<?= site_url('kanban/salvar_etapa') ?>',
            'type': 'POST',
            'data': $('#form_etapa').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEtapa').text('Salvando..').prop('disabled', true);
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
                $('#btnSaveEtapa').text('Salvar').prop('disabled', false);
            }
        });
    }


    function deleteQuadro(id) {
        if (confirm('Deseja remover o quadro?')) {
            $.ajax({
                'url': '<?= site_url('kanban/excluir_quadro') ?>',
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


    function deleteColuna(id) {
        if (confirm('Deseja remover a coluna?')) {
            $.ajax({
                'url': '<?= site_url('kanban/excluir_coluna') ?>',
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


    function deleteAtividade() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('kanban/excluir_atividade') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form_atividade input[name="id"]').val()
                },
                'beforeSend': function () {
                    $('#btnDeleteAtividade').text('Excluindo...');
                    $('#modal_atividade .modal-footer .btn').prop('disabled', true);
                },
                'success': function () {
                    if (json.status) {
                        $('#modal_atividade').modal('hide');
                        reloadTable();
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                },
                'complete': function () {
                    $('#btnDeleteAtividade').text('Excluir');
                    $('#modal_atividade .modal-footer .btn').prop('disabled', false);
                }
            });
        }
    }


    function deleteEtapa(id) {
        if (confirm('Deseja remover a etapa?')) {
            $.ajax({
                'url': '<?= site_url('kanban/excluir_etapa') ?>',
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

<?php require_once 'end_html.php'; ?>
