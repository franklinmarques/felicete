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
                    <li class="active">Gestão Comercial - Gerenciar Pacientes</li>
                </ol>
                <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                    <div class="row">
                        <div class="col-md-3">
                            <br>
                            <button id="btnAdd" type="button" class="btn btn-info" onclick="addCliente()"
                                    autocomplete="off"><i
                                        class="glyphicon glyphicon-plus"></i> Novo paciente
                            </button>
                            <a id="pdf" class="btn btn-primary" href="<?= site_url('icom/clientes/relatorio'); ?>"
                               target="_blank"><i class="glyphicon glyphicon-print"></i> Imprimir
                            </a>
                        </div>
                        <div class="col-md-4">
                            <label>Profissional</label>
                            <?= form_dropdown('id_profissional', ['' => 'Todos'], '', 'onchange="reloadTable()" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-3">
                            <label>Status</label>
                            <?= form_dropdown('status', ['' => 'Todos'], '', 'onchange="reloadTable()" class="form-control input-sm"'); ?>
                        </div>
                    </div>
                </form>
                <br>
                <table id="table" class="table table-striped table-bordered" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Nome do paciente</th>
                        <th>Profissional</th>
                        <th>Produtos</th>
                        <th>Status</th>
                        <th>Telefone</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
            <!-- page end-->

            <!-- Bootstrap modal -->
            <div class="modal fade" id="modal_form" role="dialog">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div style="float:right;">
                                <button type="button" class="btn btn-success" id="btnSave" onclick="save()">Salvar
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                            </div>
                            <h3 class="modal-title">Gerenciar paciente</h3>
                        </div>
                        <div class="modal-body form">
                            <div id="alert"></div>
                            <form action="#" id="form" class="form-horizontal">
                                <input type="hidden" value="" name="id"/>
                                <input type="hidden" value="<?= $empresa; ?>" name="id_empresa"/>
                                <div class="form-body">
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Nome <span
                                                    class="text-danger">*</span></label>
                                        <div class="col-md-4">
                                            <input name="nome" class="form-control" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                        <label for="id_profissional" class="control-label col-md-1">Profissional</label>
                                        <div class="col-md-4">
                                            <select id="id_profissional" name="id_profissional" class="form-control"
                                                    onchange="atualizarProdutos();">
                                                <option value="">selecione...</option>
                                            </select>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <!--<div class="row form-group">
                                        <label class="control-label col-md-2">Nome fantasia</label>
                                        <div class="col-md-9">
                                            <input name="nome_fantasia" class="form-control" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                    </div>-->
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Observações</label>
                                        <div class="col-md-9">
                                            <textarea name="observacoes" class="form-control"></textarea>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Status</label>
                                        <div class="col-md-2">
                                            <?= form_dropdown('tipo', $tipos, '', 'class="form-control"'); ?>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">CPF</label>
                                        <div class="col-md-2">
                                            <input name="cpf" class="form-control cpf" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">Banco</label>
                                        <div class="col-md-3">
                                            <input name="banco" class="form-control" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Agência</label>
                                        <div class="col-md-3">
                                            <input name="agencia" class="form-control" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-1">Conta</label>
                                        <div class="col-md-3">
                                            <input name="conta" class="form-control" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <!--<div class="row form-group">
                                        <label class="control-label col-md-2">Endereço</label>
                                        <div class="col-md-9">
                                            <input name="endereco" class="form-control" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                    </div>-->
                                    <!--<div class="row form-group">
                                        <label class="control-label col-md-2">Status</label>
                                        <div class="col-md-3">
                                            <?php /*= form_dropdown('tipo', $tipos, '', 'class="form-control"'); */ ?>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-3">Valor contratual mensal</label>
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">R$</span>
                                                <input name="valor_contratual_mensal" class="form-control valor icom"
                                                       type="text">
                                            </div>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>-->
                                    <!--<div class="row form-group">
                                        <label class="control-label col-md-3">Valor minutos excedidos</label>
                                        <div class="col-md-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">R$</span>
                                                <input name="valor_minutos_excedidos" class="form-control valor icom"
                                                       type="text">
                                            </div>
                                            <span class="help-block"></span>
                                        </div>
                                        <label class="control-label col-md-3">Quantidade horas contratadas</label>
                                        <div class="col-md-2">
                                            <input name="qtde_horas_contratadas"
                                                   class="form-control text-center hora icom" type="text">
                                            <span class="help-block"></span>
                                        </div>
                                    </div>-->
                                    <hr>
                                    <div class="row">
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Telefone <span
                                                        class="text-danger">*</span></label>
                                            <div class="col-md-3">
                                                <input name="telefone_contato_principal" class="form-control"
                                                       type="text">
                                                <span class="help-block"></span>
                                            </div>
                                            <label class="control-label col-md-1">E-mail</label>
                                            <div class="col-md-5">
                                                <input name="email_contato_principal" class="form-control"
                                                       type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Endereço</label>
                                            <div class="col-md-9">
                                                <input name="endereco" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                            <!--<label class="control-label col-md-1">Número</label>
                                            <div class="col-md-2">
                                                <input name="numero" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>-->
                                        </div>
                                        <!--<div class="row form-group">
                                            <label class="control-label col-md-2">Complemento</label>
                                            <div class="col-md-4">
                                                <input name="complemento" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                            <label class="control-label col-md-1">Bairro</label>
                                            <div class="col-md-4">
                                                <input name="bairro" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <label class="control-label col-md-2">Estado</label>
                                            <div class="col-md-1">
                                                <?php /*= form_dropdown('id_estado', $estados, '', 'class="form-control" onchange="atualizarCidades();"') */ ?>
                                                <span class="help-block"></span>
                                            </div>
                                            <label class="control-label col-md-1">Cidade</label>
                                            <div class="col-md-4">
                                                <select name="id_cidade" class="form-control">
                                                    <option value="">selecione...</option>
                                                </select>
                                                <span class="help-block"></span>
                                            </div>
                                            <label class="control-label col-md-1">CEP</label>
                                            <div class="col-md-2">
                                                <input name="cep" class="form-control" type="text">
                                                <span class="help-block"></span>
                                            </div>
                                        </div>-->
                                    </div>
                                    <!--<div class="row">
                                        <div class="col-md-6">
                                            <h4>Contato principal</h4>
                                            <div class="row form-group">
                                                <label class="control-label col-md-2">Nome</label>
                                                <div class="col-md-9">
                                                    <input name="contato_principal" class="form-control"
                                                           type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>

                                            <div class="row form-group">
                                                <label class="control-label col-md-2">Cargo</label>
                                                <div class="col-md-9">
                                                    <input name="cargo_contato_principal" class="form-control"
                                                           type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6" style="border-left:1px solid #eee;">
                                            <h4>Contato secundário (faturamento)</h4>
                                            <div class="row form-group">
                                                <label class="control-label col-md-2">Nome</label>
                                                <div class="col-md-9">
                                                    <input name="contato_secundario" class="form-control"
                                                           type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <label class="control-label col-md-2">Telefone</label>
                                                <div class="col-md-9">
                                                    <input name="telefone_contato_secundario" class="form-control"
                                                           type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <label class="control-label col-md-2">E-mail</label>
                                                <div class="col-md-9">
                                                    <input name="email_contato_secundario" class="form-control"
                                                           type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                            <div class="row form-group">
                                                <label class="control-label col-md-2">Cargo</label>
                                                <div class="col-md-9">
                                                    <input name="cargo_contato_secundario" class="form-control"
                                                           type="text">
                                                    <span class="help-block"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>-->
                                    <fieldset>
                                        <legend><h4>Serviços</h4></legend>
                                        <div class="row form-group produto">
                                            <input type="hidden" name="id_cliente_produto[]" value="">
                                            <div class="col-md-4">
                                                <label class="control-label">Tipo de serviço <span
                                                            class="text-danger">*</span></label>
                                                <?= form_dropdown('id_produto[]', ['' => 'selecione...'] + $produtos, '', 'class="form-control" onchange="atualizarValoresDoProduto(this)"'); ?>
                                                <span class="help-block"></span>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="control-label">Valor pagamento/hora <span
                                                            class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-addon">R$</span>
                                                    <input name="valor_pagamento[]" type="text"
                                                           class="form-control valor">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="control-label">Valor faturamento/hora (empresa) </label>
                                                <div class="input-group">
                                                    <span class="input-group-addon">R$</span>
                                                    <input name="valor_faturamento[]" type="text"
                                                           class="form-control valor">
                                                </div>
                                            </div>
                                            <div class="col-sm-1 remover_produto" style="display: none;">
                                                <label class="control-label">&nbsp;</label>
                                                <button type="button" style="border-radius: 14px;"
                                                        class="btn btn-warning btn-sm"
                                                        onclick="removeProduto(this);">Remover
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row" id="adicionar_produto">
                                            <div class="col-sm-2">
                                                <button type="button" style="border-radius: 14px;"
                                                        class="btn btn-info btn-sm" onclick="addProduto();">
                                                    <i class="glyphicon glyphicon-plus"></i> Adicionar serviço
                                                </button>
                                            </div>
                                            <br>
                                            <br>
                                        </div>
                                    </fieldset>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-success" id="btnSave2" onclick="save()">Salvar</button>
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

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Comercial: Gerenciar Pacientes';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    let save_method;
    let table;

    // $('.cnpj').mask('00.000.000/0000-00');
    $('.cpf').mask('000.000.000-00');
    $('.date').mask('00/00/0000');
    $('.hora').mask('##0,00', {'reverse': true});
    $('.valor').mask('##.###.##0,00', {'reverse': true});

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'lengthChange': false,
            'searching': false,
            'iDisplayLength': 100,
            'ajax': {
                'url': '<?= site_url('icom/clientes/listar') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#busca select[name="id_profissional"]').html($(json.profissionais).html());
                    $('#busca select[name="status"]').html($(json.status).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '25%',
                    'targets': [0, 1, 2, 5]
                },
                {
                    'className': 'text-center',
                    'targets': [3]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [4]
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

    $('#form [name="tipo"]').on('change', function () {
        $('.icom').prop('disabled', this.value !== 'I' && this.value !== 'M');
    });


    function addCliente() {
        $.ajax({
            'url': '<?= site_url('icom/clientes/novo') ?>',
            'type': 'GET',
            'dataType': 'json',
            'beforeSend': function () {
                save_method = 'add';
                $('#form')[0].reset();
                $('#form [name="id"]').val('');
                removeProduto();
                $('#form [name="tipo"]').trigger('change');
                $('.produto:last input.valor').mask('#.###.##0,00', {reverse: true});
                $('.combo_nivel1').hide();
            },
            'success': function (json) {
                $('#id_profissional').html($(json.profissionais).html());

                $('#modal_form').modal('show');
                $('.modal-title').text('Adicionar paciente');
            }
        });
    }


    function editCliente(id) {
        $.ajax({
            'url': '<?= site_url('icom/clientes/editar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                removeProduto();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#id_profissional').html($(json.profissionais).html());

                $.each(json.clientes, function (key, value) {
                    $('#form [name="' + key + '"]').val(value);
                });

                $('.produto').find('[name="id_produto[]"]').html($(json.produtos).html());

                $.each(json.clientes_produtos, function (i, cliente_produto) {
                    if (i > 0) {
                        addProduto();
                    }
                    $.each(cliente_produto, function (key, value) {
                        $('#form [name="' + key + '[]"]:last').val(value);
                    });
                });

                $('#form [name="tipo"]').trigger('change');
                $('#modal_form').modal('show');
                $('.modal-title').text('Editar paciente');
            }
        });
    }


    function atualizarCidades() {
        const idEstado = $('#modal_form [name="id_estado"]').val();
        $.ajax({
            'url': '<?= site_url('icom/clientes/atualizar_cidades') ?>',
            'type': 'POST',
            'data': {'id_estado': idEstado},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_form [name="id_estado"], #modal_form [name="id_cidade"]').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_form [name="id_cidade"]').html($(json.cidades).html());
            },
            'complete': function () {
                $('#modal_form [name="id_estado"], #modal_form [name="id_cidade"]').removeAttr('disabled');
            }
        });
    }


    function atualizarProdutos() {
        $.ajax({
            'url': '<?= site_url('icom/clientes/atualizar_produtos') ?>',
            'type': 'POST',
            'data': {
                'id_profissional': $('#form [name="id_profissional"]').val()
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('.produto').find('.form-control').attr('disabled', true);
            },
            'success': function (json) {
                $('.produto').find('[name="id_produto[]"]').html($(json.produtos).html());
            },
            'complete': function () {
                $('.produto').find('.form-control').attr('disabled', false);
            }
        });
    }


    function addProduto() {
        var produto = $('.produto:last').html();

        $('<div class="row form-group produto">' + produto + '</div>').insertAfter('.produto:last');
        $('#form [name="id_cliente_produto[]"]:last, #form [name="id_produto[]"]:last').val('');
        $('.produto:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_produto:last').show();
    }


    function removeProduto(event = null) {
        if (event) {
            var qtde_inicial_produtos = $('.produto').length;

            $(event).parents('.produto').remove();
        } else {
            $('.produto:not(:first)').remove();
        }
    }


    function atualizarValoresDoProduto(event) {
        const id_cliente = $('#form [name="id"]').val();
        // if (id_cliente.length === 0 || event.value.length === 0) {
        //     return false;
        // }
        $.ajax({
            'url': '<?= site_url('icom/clientes/atualizar_valores_produto') ?>',
            'type': 'POST',
            'data': {
                'id_cliente': id_cliente,
                'id_produto': event.value,
                'id_cliente_produto': $(event).parents('.produto').find('[name="id_cliente_produto[]"]')[0].value,
            },
            'dataType': 'json',
            'beforeSend': function () {
                $(event).parents('.produto').find('.form-control').attr('disabled', true);
            },
            'success': function (json) {
                $(event).parents('.produto').find('[name="valor_pagamento[]"]').val(json.valor_pagamento);
                $(event).parents('.produto').find('[name="valor_faturamento[]"]').val(json.valor_faturamento);
            },
            'complete': function () {
                $(event).parents('.produto').find('.form-control').attr('disabled', false);
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        $.ajax({
            'url': '<?= site_url('icom/clientes/salvar') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave, #btnSave2').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSave, #btnSave2').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteCliente(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/clientes/excluir') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
