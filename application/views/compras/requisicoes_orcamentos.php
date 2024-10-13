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

    .btn_fornecedor {
        border-radius: 1px;
        border-width: 2px !important;
        border-style: outset solid solid outset !important;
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
                    <li class="active">Gerenciar compras e orçamentos</li>
                </ol>
                <button class="btn btn-info" onclick="addRequisicao()"><i
                            class="glyphicon glyphicon-plus"></i>
                    Nova requisição de compras
                </button>
                <br>
                <hr style="margin-bottom: 10px;">
                <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                    <div class="form-group">
                        <div class="col-sm-3">
                            <label class="control-label">Departamento</label>
                            <?= form_dropdown('depto', ['' => 'Todos'], '', 'class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                        <div class="col-sm-3">
                            <label class="control-label">Área</label>
                            <?= form_dropdown('area', ['' => 'Todas'], '', 'class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                        <div class="col-sm-3">
                            <label class="control-label">Setor</label>
                            <?= form_dropdown('setor', ['' => 'Todos'], '', 'class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                        <div class="col-sm-3">
                            <label class="control-label">Status</label>
                            <?= form_dropdown('status', ['' => 'Todos'], '', 'class="form-control input-sm" onchange="reloadTable();"') ?>
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="col-sm-12">
                            Apresentar:&emsp;
                            <label class="checkbox-inline">
                                <input type="checkbox" class="toggle-vis" value="8"> Status
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" class="toggle-vis" value="9"> Ver
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" class="toggle-vis" value="10"> Selecionado
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" class="toggle-vis" value="11"> Índice de qualidade
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" class="toggle-vis" value="12"> Observacoes
                            </label>
                        </div>
                    </div>
                </form>
                <table id="table" class="table table-striped table-bordered table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <tr>
                        <th colspan="7" class="text-center">Item solicitado</th>
                        <th colspan="7" class="text-center">Fornecedores/orçamentos</th>
                    </tr>
                    <tr>
                        <th>#RC</th>
                        <th>Data req.</th>
                        <th>Requisitante</th>
                        <th>Itens</th>
                        <th>Prioridade</th>
                        <th>Status</th>
                        <th>Ações</th>
                        <th>Nome</th>
                        <th>Status</th>
                        <th>Ver</th>
                        <th>Selecionado</th>
                        <th>I.Q.</th>
                        <th>Observações</th>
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
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de requisição de orçamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">RC</label>
                                    <div class="col-md-2">
                                        <input name="id" class="form-control data text-center" type="text" readonly="">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Prioridade da RC</label>
                                    <div class="col-md-2">
                                        <?= form_dropdown('prioridade', $prioridades, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Status atual</label>
                                    <div class="col-md-6">
                                        <?= form_dropdown('status', $status, '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data desejada de recebimento</label>
                                    <div class="col-md-2">
                                        <input name="data_desejada" class="form-control data text-center" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Data abertura</label>
                                    <div class="col-md-2">
                                        <input name="data_abertura" class="form-control data text-center" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data recebimento produto</label>
                                    <div class="col-md-2">
                                        <input name="data_recebimento" class="form-control data text-center" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-3">Data encerramento processo</label>
                                    <div class="col-md-2">
                                        <input name="data_encerramento" class="form-control data text-center"
                                               type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Departamento</label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_depto', $deptos, $usuario->id_depto, 'class="form-control estrutura" onchange="filtrarEstruturas();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Área</label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_area', $areas, $usuario->id_area, 'class="form-control estrutura" onchange="filtrarEstruturas();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Setor</label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_setor', $setores, $usuario->id_setor, 'class="form-control estrutura" onchange="filtrarEstruturas();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Requisitante</label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_requisitante', ['' => 'selecione...'], '', 'class="form-control"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Itens solicitados</label>
                                    <div class="col-md-8">
                                        <textarea name="itens_solicitados" rows="4" class="form-control"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Sugestão de Fornecedor Preferencial (nome,
                                        site...)</label>
                                    <div class="col-md-8">
                                        <textarea name="sugestao_fornecedor_preferencial" rows="2"
                                                  class="form-control"></textarea>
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
        <div class="modal fade" id="modal_orcamento" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de orçamento/entrega</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_orcamento" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_requisicao"/>
                            <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-2">
                                        <input name="data" class="form-control data text-center" type="text"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Tipo</label>
                                    <div class="col-md-2">
                                        <?= form_dropdown('tipo', $tipos, '', 'class="form-control" onchange="filtrarFornecedores();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Produto/serviço</label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_subtipo', ['' => 'selecione...'], '', 'class="form-control" onchange="filtrarFornecedores();"') ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('empresas_orcadas[]', $empresas, [], 'id="empresas_orcadas" class="demo1"'); ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveOrcamento" onclick="saveOrcamento()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_fornecedor" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de orçamento/entrega</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_fornecedor" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_orcamento"/>

                            <div class="row form-group">
                                <label class="control-label col-md-2">Preço</label>
                                <div class="col-sm-3 col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input name="preco" class="form-control valor" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <label class="control-label col-md-1">Frete</label>
                                <div class="col-sm-3 col-md-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input name="frete" class="form-control valor" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <label class="control-label col-md-1">Desconto</label>
                                <div class="col-md-2">
                                    <div class="input-group">
                                        <input name="desconto" class="form-control porcentagem" type="text">
                                        <span class="input-group-addon">%</span>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Prazo de entrega</label>
                                <div class="col-md-2">
                                    <input name="prazo_entrega" class="form-control data text-center"
                                           type="text"
                                           placeholder="dd/mm/aaaa">
                                    <span class="help-block"></span>
                                </div>
                                <label class="control-label col-md-2">Validade proposta</label>
                                <div class="col-md-2">
                                    <input name="validade_proposta" class="form-control data text-center"
                                           type="text"
                                           placeholder="dd/mm/aaaa">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Contato</label>
                                <div class="col-md-7">
                                    <input name="contato" class="form-control" type="text">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Telefone</label>
                                <div class="col-md-3">
                                    <input name="telefone" class="form-control" type="text">
                                    <span class="help-block"></span>
                                </div>
                                <label class="control-label col-md-1">E-mail</label>
                                <div class="col-md-3">
                                    <input name="email" class="form-control" type="text">
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Status orçamento</label>
                                <div class="col-md-4">
                                    <?= form_dropdown('status', $status_orcamento, '', 'class="form-control"') ?>
                                </div>
                                <label class="control-label col-md-2">Índice de Qualidade</label>
                                <div class="col-md-2">
                                    <?= form_dropdown('iq', $iq, '', 'class="form-control"') ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Observações</label>
                                <div class="col-md-9">
                                    <textarea name="observacoes" class="form-control" rows="3"></textarea>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveFornecedor" onclick="saveOrcamentoFornecedor()"
                                class="btn btn-success">Salvar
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
        document.title = 'CORPORATE RH - LMS - Requisições de compras/orçamentos';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>
    let table;
    let demo1;

    $(document).ready(function () {
        $('.data').mask('00/00/0000');
        $('.valor').mask('##.###.##0,00', {'reverse': true});
        $('.porcentagem').mask('#00,0', {reverse: true});

        //datatables
        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'oLanguage': {
                'sSearch': 'Pesquisar produto'
            },
            'ajax': {
                'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#busca [name="depto"]').html($(json.deptos).html());
                    $('#busca [name="area"]').html($(json.areas).html());
                    $('#busca [name="setor"]').html($(json.setores).html());
                    $('#busca [name="status"]').html($(json.status).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [8, 10, 11, 12]
                },
                {
                    'className': 'text-right',
                    'targets': [0]
                },
                {
                    'width': '20%',
                    'targets': [3, 4, 7, 9, 12]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 4, 10]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[14] !== null) {
                            $(td).css('cursor', 'pointer')
                                .addClass('btn_fornecedor')
                                .on('click', function () {
                                    editEmpresaContratada(rowData[15]); // id
                                });
                            if (rowData[col] === '1') {
                                $(td).html('<i style="font-size: 2rem;" class="text-success fa fa-check"></i>');
                            } else if (rowData[col] === '0') {
                                $(td).html('<i style="font-size: 2rem;" class="text-danger fa fa-times"></i>');
                            } else {
                                $(td).html('');
                            }
                        }
                    },
                    'orderable': false,
                    'searchable': false,
                    'targets': [10]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1, 6, 9]
                }
            ],
            'rowsGroup': [0, 6, 1, 2, 3, 4, 5, -1]
        });

        demo1 = $('.demo1').bootstrapDualListbox({
            'nonSelectedListLabel': 'Empresas disponíveis',
            'selectedListLabel': 'Empresas orçadas',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

    });


    $('#busca input.toggle-vis').on('change', function (e) {
        let value = parseInt($(this).val());
        let column = table.column(value);
        column.visible(!column.visible());
    });


    function addRequisicao() {
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form [name="id"]').val('');
        $('#form [name="data_abertura"]').val(moment().format('DD/MM/YYYY'));

        $('.combo_nivel1').hide();
        $('.modal-title').text('Nova requisição de compras');
        $('#modal_form').modal('show');
    }


    function editRequisicao(id) {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                $('#form [name="id_area"]').html($(json.areas).html());
                $('#form [name="id_setor"]').html($(json.setores).html());
                $('#form [name="id_requisitante"]').html($(json.requisitantes).html());
                $.each(json.requisicao, function (key, value) {
                    $('#form [name="' + key + '"]').val(value);
                });

                $('.modal-title').text('Editar requisição de compras');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function filtrarEstruturas() {
        let depto = $('#form [name="id_depto"]').val();
        let area = $('#form [name="id_area"]').val();
        let setor = $('#form [name="id_setor"]').val();
        let requisitante = $('#form [name="id_requisitante"]').val();
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/filtrar_estruturas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_depto': depto,
                'id_area': area,
                'id_setor': setor,
                'id_requisitante': requisitante,
            },
            'beforeSend': function () {
                $('#form .estrutura, #form [name="id_requisitante"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form [name="id_area"]').html($(json.areas).html());
                $('#form [name="id_setor"]').html($(json.setores).html());
                $('#form [name="id_requisitante"]').html($(json.requisitantes).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#form .estrutura, #form [name="id_requisitante"]').prop('disabled', false);
            }
        });
    }


    function save() {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_save') ?>',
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


    function deleteRequisicao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function addOrcamento(id_requisicao) {
        $('#form_orcamento')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#form_orcamento [name="id"]').val('');
        $('#form_orcamento [name="id_requisicao"]').val(id_requisicao);
        $('#form_orcamento [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#empresas_orcadas, #empresas_contratadas').html('');

        demo1.bootstrapDualListbox('refresh', true);

        $('.combo_nivel1').hide();
        $('.modal-title').text('Novo orçamento/entrega');
        $('#modal_orcamento').modal('show');
    }


    function editOrcamento(id) {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_edit_orcamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_orcamento')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                $('#form_orcamento [name="id_subtipo"]').html($(json.subtipos).html());
                $('#empresas_orcadas').html($(json.empresas_orcadas).html());
                $.each(json.orcamento, function (key, value) {
                    if ($('#form_orcamento [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_orcamento [name="' + key + '"]').val(value);
                    } else {
                        $('#form_orcamento [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });

                demo1.bootstrapDualListbox('refresh', true);

                $('.modal-title').text('Editar orçamento/entrega');
                $('#modal_orcamento').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function filtrarFornecedores() {
        let tipo = $('#form_orcamento [name="tipo"]').val();
        let subtipo = $('#form_orcamento [name="id_subtipo"]').val();
        let fornecedores = $('#empresas_orcadas').val();
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/filtrar_fornecedores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'tipo': tipo,
                'subtipo': subtipo,
                'fornecedores': fornecedores,
            },
            'beforeSend': function () {
                $('#form_orcamento [name="tipo"], #form_orcamento [name="subtipo"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_orcamento [name="id_subtipo"]').html($(json.subtipos).html());
                $('#empresas_orcadas').html($(json.fornecedores_orcados).html());

                demo1.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#form_orcamento [name="tipo"], #form_orcamento [name="subtipo"]').prop('disabled', false);
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function saveOrcamento() {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_save_orcamento') ?>',
            'type': 'POST',
            'data': $('#form_orcamento').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_orcamento').modal('hide');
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


    function deleteOrcamento(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_delete_orcamento') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function editOrcamentoFornecedor(id) {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_edit_empresa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_fornecedor')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#form_fornecedor [name="' + key + '"]').val(value);
                });

                $('.modal-title').text('Editar orçamento/entrega');
                $('#modal_fornecedor').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveOrcamentoFornecedor() {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/ajax_save_empresa') ?>',
            'type': 'POST',
            'data': $('#form_fornecedor').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveFornecedor').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_fornecedor').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveFornecedor').text('Salvar').attr('disabled', false);
            }
        });
    }


    function editEmpresaContratada(id) {
        $.ajax({
            'url': '<?= site_url('compras/requisicoes_orcamentos/edit_empresa_contratada') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
