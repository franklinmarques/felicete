<?php require_once APPPATH . 'views/header.php'; ?>

<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li><a href="<?= site_url('ei/apontamento') ?>">Apontamentos diários</a></li>
                    <li class="active">Gerenciar contratos</li>
                </ol>
                <button class="btn btn-info" onclick="addCliente()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar cliente
                </button>
                <button class="btn btn-default" onclick="history.back()"><i
                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                </button>
                <br/>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label">Departamento</label>
                                        <?= form_dropdown('busca[depto]', $depto, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Área/cliente</label>
                                        <?= form_dropdown('busca[diretoria]', $diretoria, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">coordenador</label>
                                        <?= form_dropdown('busca[coordenador]', $coordenador, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="control-label">Contrato</label>
                                        <?= form_dropdown('busca[contrato]', $contrato, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-1">
                                        <label>&nbsp;</label><br>
                                        <div class="btn-group" role="group" aria-label="...">
                                            <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">
                                                Limpar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <table id="table" class="table table-striped table-bordered table-condensed" cellspacing="0"
                       width="100%">
                    <thead>
                    <tr>
                        <th colspan="2">Área/cliente</th>
                        <th colspan="2" class="text-center">Contrato</th>
                        <th colspan="9" class="text-center">Valor período</th>
                    </tr>
                    <tr>
                        <th>Nome</th>
                        <th>Ações</th>
                        <th>Nome</th>
                        <th>Ações</th>
                        <th>Ano/semestre</th>
                        <th>Cód.Tipo</th>
                        <th>Tipo funcionário</th>
                        <th>Qtde. horas</th>
                        <th>Valor Fat.1</th>
                        <th>Valor Pagto.1</th>
                        <th>Valor Fat.2</th>
                        <th>Valor Pagto.2</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar cliente</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" enctype="multipart/form-data" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cliente<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Nome da Diretoria de Ensino"
                                               class="form-control" type="text" size="100">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cliente (alias)</label>
                                    <div class="col-md-9">
                                        <input name="alias"
                                               placeholder="Nome resumido da Diretoria de Ensino (alias)"
                                               class="form-control" type="text" size="100">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Departamento<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('depto', $deptos_disponiveis, $cuidadores, 'id="depto" class="estrutura form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Município/Estado<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <input name="municipio" placeholder="Nome do município e do estado"
                                               id="area"
                                               class="form-control" type="text" size="100">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Coordenador(a)</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_coordenador', $coordenadores, '', 'id="id_coordenador" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome coordenador</label>
                                    <div class="col-md-4">
                                        <input name="nome_coordenador" placeholder="Nome do coordenador"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2">E-mail coordenador</label>
                                    <div class="col-md-4">
                                        <input name="email_coordenador" placeholder="E-mail do coordenador"
                                               class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome supervisor</label>
                                    <div class="col-md-4">
                                        <input name="nome_supervisor" placeholder="Nome do supervisor"
                                               class="form-control"
                                               type="text">
                                    </div>
                                    <label class="control-label col-md-2">E-mail supervisor</label>
                                    <div class="col-md-4">
                                        <input name="email_supervisor" placeholder="E-mail do supervisor"
                                               class="form-control"
                                               type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Nome administrativo</label>
                                    <div class="col-md-4">
                                        <input name="nome_administrativo" placeholder="Nome do administrativo"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">E-mail administrativo</label>
                                    <div class="col-md-4">
                                        <input name="email_administrativo" placeholder="E-mail do administrativo"
                                               class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Telefone de envio</label>
                                    <div class="col-md-3">
                                        <input name="telefone" placeholder="Telefone de envio" id="telefone"
                                               class="form-control" type="text" size="30">
                                    </div>
                                    <label class="control-label col-md-2">Senha exclusão</label>
                                    <div class="col-md-4">
                                        <input name="senha_exclusao" placeholder="Senha para exclusão de O.S."
                                               class="form-control" type="text" size="255">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Departamento cliente</label>
                                    <div class="col-md-9">
                                        <input name="depto_cliente" placeholder="Departamento do cliente"
                                               class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Cargo coordenador</label>
                                    <div class="col-md-4">
                                        <input name="cargo_coordenador" placeholder="Cargo do coordenador"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Cargo supervisor</label>
                                    <div class="col-md-4">
                                        <input name="cargo_supervisor" placeholder="Cargo do supervisor"
                                               class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Assinatura coordenador</label>
                                    <div class="col-md-9">
                                        <div id="assinatura_digital_coordenador"
                                             class="fileinput fileinput-new input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" name="assinatura_digital_coordenador"
                                                       accept="image/*"/>
                                            </div>
                                            <a href="#" class="input-group-addon btn btn-default fileinput-exists"
                                               data-dismiss="fileinput">Remover</a>
                                        </div>
                                        <span id="nome_assinatura_digital" class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_contrato" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar contrato</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_contrato" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_cliente"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Contrato<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <input name="contrato" placeholder="Nome do contrato"
                                               class="form-control" type="text" size="100">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data início<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-3">
                                        <input name="data_inicio"
                                               placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" type="text" size="100">
                                    </div>
                                    <label class="control-label col-md-3">Data término<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-3">
                                        <input name="data_termino"
                                               placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" type="text" size="100">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-6">Minutos de tolerância entrada/saída</label>
                                    <div class="col-md-3">
                                        <input name="minutos_tolerancia_entrada_saida" class="form-control numero"
                                               maxlength="11" autocomplete="off" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-8 text-right">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="horario_padrao_banda_morta" value="1">
                                                Utilizar horário padrão dentro da banda morta
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>1&ordm; reajuste</strong></label>
                                    <label class="control-label col-md-1">Data</label>
                                    <div class="col-md-3">
                                        <input name="data_reajuste1" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" maxlength="10"
                                               autocomplete="off" type="text">
                                    </div>
                                    <label class="control-label col-md-1">Índice</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input name="indice_reajuste1" type="text"
                                                   class="form-control text-right reajuste">
                                            <span class="input-group-addon" id="basic-addon1">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>2&ordm; reajuste</strong></label>
                                    <label class="control-label col-md-1">Data</label>
                                    <div class="col-md-3">
                                        <input name="data_reajuste2" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" maxlength="10"
                                               autocomplete="off" type="text">
                                    </div>
                                    <label class="control-label col-md-1">Índice</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input name="indice_reajuste2" type="text"
                                                   class="form-control text-right reajuste">
                                            <span class="input-group-addon" id="basic-addon1">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>3&ordm; reajuste</strong></label>
                                    <label class="control-label col-md-1">Data</label>
                                    <div class="col-md-3">
                                        <input name="data_reajuste3" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" maxlength="10"
                                               autocomplete="off" type="text">
                                    </div>
                                    <label class="control-label col-md-1">Índice</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input name="indice_reajuste3" type="text"
                                                   class="form-control text-right reajuste">
                                            <span class="input-group-addon" id="basic-addon1">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>4&ordm; reajuste</strong></label>
                                    <label class="control-label col-md-1">Data</label>
                                    <div class="col-md-3">
                                        <input name="data_reajuste4" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" maxlength="10"
                                               autocomplete="off" type="text">
                                    </div>
                                    <label class="control-label col-md-1">Índice</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input name="indice_reajuste4" type="text"
                                                   class="form-control text-right reajuste">
                                            <span class="input-group-addon" id="basic-addon1">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3"><strong>5&ordm; reajuste</strong></label>
                                    <label class="control-label col-md-1">Data</label>
                                    <div class="col-md-3">
                                        <input name="data_reajuste5" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" maxlength="10"
                                               autocomplete="off" type="text">
                                    </div>
                                    <label class="control-label col-md-1">Índice</label>
                                    <div class="col-md-4">
                                        <div class="input-group">
                                            <input name="indice_reajuste5" type="text"
                                                   class="form-control text-right valor">
                                            <span class="input-group-addon" id="basic-addon1">%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="saveContrato()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_valores" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar valores de contrato</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_valores" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_contrato"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Contrato:</label>
                                    <div class="col-md-8">
                                        <p class="form-control-static contrato"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Ano/semestre<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-2">
                                        <input name="ano" class="form-control text-center ano" placeholder="aaaa"
                                               type="text">
                                    </div>
                                    <div class="col-md-5">
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre" value="1" checked> 1&ordm; semestre
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre" value="2"> 2&ordm; semestre
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Tipo prestador<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-7">
                                        <?= form_dropdown('id_funcao', array(), '', 'class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Qtde. horas</label>
                                    <div class="col-sm-3">
                                        <input name="qtde_horas" type="text" value=""
                                               class="form-control text-center valor2">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Valor de faturamento 1</label>
                                    <div class="col-sm-4 input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input name="valor" type="text" value=""
                                               class="form-control text-right valor">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Valor de pagamento 1</label>
                                    <div class="col-sm-4 input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input name="valor_pagamento" type="text" value=""
                                               class="form-control text-right valor">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Valor de faturamento 2</label>
                                    <div class="col-sm-4 input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input name="valor2" type="text" value=""
                                               class="form-control text-right valor">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Valor de pagamento 2</label>
                                    <div class="col-sm-4 input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input name="valor_pagamento2" type="text" value=""
                                               class="form-control text-right valor">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveValores" onclick="saveValores()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

    </section>
</section>

<?php require_once APPPATH . 'views/end_js.php'; ?>

<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css") ?>">

<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar diretorias';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js") ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    var save_method;
    var table;

    $(document).ready(function () {

        $('.data').mask('00/00/0000');
        $('.reajuste').mask('##0,00000000');
        $('.valor').mask('###.###.##0,00', {'reverse': true});
        $('.valor2').mask('########0,00', {'reverse': true});
        $('.ano').mask('0000', {'reverse': true});
        $('.numero').mask('00000000000', {'reverse': true});


        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 100,
            'lengthMenu': [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
            'ajax': {
                'url': '<?= site_url('ei/diretorias/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 6]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Nenhum contrato encontrado</span>';
                        }
                        return data;
                    },
                    'targets': [2]
                },
                {
                    'className': 'text-center',
                    'targets': [4, 5, 7, 8, 9, 10]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [1, 3, -1]
                }
            ],
            'rowsGroup': [1, 0, 3, 2, 4]
        });

    });

    $('#limpa_filtro').on('click', function () {
        var busca = unescape($('#busca').serialize());
        $.each(busca.split('&'), function (index, elem) {
            var vals = elem.split('=');
            $("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
        });
        atualizarFiltro();
    });

    $('.estrutura').on('change', function () {
        atualizarEstrutura();
    });


    function atualizarFiltro() {
        $.ajax({
            'url': '<?= site_url('ei/diretorias/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                $('[name="busca[diretoria]"]').html($(json.diretoria).html());
                $('[name="busca[coordenador]"]').html($(json.coordenador).html());
                $('[name="busca[contrato]"]').html($(json.contrato).html());
                reloadTable();
            }
        });
    }


    function atualizarEstrutura(id_coordenador = '') {
        $.ajax({
            'url': '<?= site_url('ei/diretorias/ajax_estrutura') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'depto': $('#depto').val(),
                'id_coordenador': id_coordenador
            },
            'success': function (json) {
                $('[name="id_coordenador"]').html($(json.id_coordenador).html());
            }
        });
    }


    function addCliente() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('[name="tipo"] option').prop('disabled', false);
        $('#assinatura_digital_coordenador').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': 'assinatura_digital_coordenador'}).find('[type="hidden"]').val('');
        $('#assinatura_digital_coordenador .fileinput-filename').html('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('.combo_nivel1').hide();
        $('.modal-title').text('Adicionar cliente');
        $('#modal_form').modal('show');
    }


    function addContrato(id) {
        save_method = 'add';
        $('#form_contrato')[0].reset();
        $('#form_contrato input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('[name="id_cliente"]').val(id);
        $('.combo_nivel1').hide();
        $('.modal-title').text('Adicionar contrato');
        $('#modal_contrato').modal('show');
    }


    function addValorFaturamento(id) {
        save_method = 'add';
        $('#form_valores')[0].reset();
        $('#form_valores input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $.ajax({
            'url': '<?= site_url('ei/diretorias/ajax_valores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#modal_valores [name="id_contrato"]').val(id);
                $('.contrato').html(json.contrato);
                $('#modal_valores [name="id_funcao"]').html($(json.funcoes).html());

                $('.modal-title').text('Adicionar valores para faturamento');
                $('.combo_nivel1').hide();
                $('#modal_valores').modal('show');
            }
        });
    }


    function editCliente(id) {
        save_method = 'update';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('ei/diretorias/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':file') === false && key !== 'id_coordenador') {
                        $('#form [name="' + key + '"]').val(value);
                    }
                });
                if (json.assinatura_digital_coordenador) {
                    $('#assinatura_digital_coordenador').removeClass('fileinput-new').addClass('fileinput-exists')
                        .fileinput({'name': 'assinatura_digital_coordenador'}).find('[type="hidden"]').val(json.assinatura_digital_coordenador);
                    $('#assinatura_digital_coordenador .fileinput-filename').html(json.assinatura_digital_coordenador);
                } else {
                    $('#assinatura_digital_coordenador').removeClass('fileinput-exists').addClass('fileinput-new')
                        .fileinput({'name': 'assinatura_digital_coordenador'}).find('[type="hidden"]').val('');
                    $('#assinatura_digital_coordenador .fileinput-filename').html('');
                }
                atualizarEstrutura(json.id_coordenador);

                $('.modal-title').text('Editar cliente');
                $('#modal_form').modal('show');
            }
        });
    }


    function editContrato(id) {
        save_method = 'update';
        $('#form_contrato')[0].reset();
        $('#form_contrato input[type="hidden"]').val('');
        $('#form_contrato .form-group').removeClass('has-error');
        $('#form_contrato .help-block').empty();

        $.ajax({
            'url': '<?= site_url('ei/diretorias/ajax_edit_contrato') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_contrato [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_contrato [name="' + key + '"]').val(value);
                    } else {
                        $('#form_contrato [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });

                $('.modal-title').text('Editar contrato - ' + json.contrato);
                $('#modal_contrato').modal('show');
            }
        });
    }


    function editValorFaturamento(id) {
        save_method = 'update';
        $('#form_valores')[0].reset();
        $('#form_valores input[type="hidden"]').val('');
        $('#form_valores .form-group').removeClass('has-error');
        $('#form_valores .help-block').empty();

        $.ajax({
            'url': '<?= site_url('ei/diretorias/ajax_edit_valores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#modal_valores [name="id"]').val(json.id);
                $('#modal_valores [name="id_contrato"]').val(json.id_contrato);
                $('.contrato').html(json.contrato);
                $('#modal_valores [name="ano"]').val(json.ano);
                $('#modal_valores [name="semestre"][value="' + json.semestre + '"]').prop('checked', true);
                $('#modal_valores [name="id_funcao"]').html($(json.funcoes).html());
                $('#modal_valores [name="qtde_horas"]').val(json.qtde_horas);
                $('#modal_valores [name="valor"]').val(json.valor);
                // $('#modal_valores [name="valor_faturamento"]').val(json.valor_faturamento);
                $('#modal_valores [name="valor_pagamento"]').val(json.valor_pagamento);
                $('#modal_valores [name="valor2"]').val(json.valor2);
                $('#modal_valores [name="valor_pagamento2"]').val(json.valor_pagamento2);

                $('.contrato').html(json.contrato);
                $('.modal-title').text('Editar valores para faturamento');
                $('#modal_valores').modal('show');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/diretorias/ajax_add') ?>';
        } else {
            url = '<?= site_url('ei/diretorias/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': new FormData($('#form')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');
                    atualizarFiltro();
                }
            },
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveContrato() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/diretorias/ajax_add_contrato') ?>';
        } else {
            url = '<?= site_url('ei/diretorias/ajax_update_contrato') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_contrato').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveContrato').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_contrato').modal('hide');
                    atualizarFiltro();
                }
            },
            'complete': function () {
                $('#btnSaveContrato').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveValores() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/diretorias/ajax_add_valores') ?>';
        } else {
            url = '<?= site_url('ei/diretorias/ajax_update_valores') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_valores').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveValores').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_valores').modal('hide');
                    atualizarFiltro();
                }
            },
            'complete': function () {
                $('#btnSaveValores').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteCliente(id) {
        if (confirm('Deseja remover o cliente?')) {
            $.ajax({
                'url': '<?= site_url('ei/diretorias/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    $('#modal_form').modal('hide');
                    atualizarFiltro();
                }
            });
        }
    }


    function deleteContrato(id) {
        if (confirm('Deseja remover o contrato?')) {
            $.ajax({
                'url': '<?= site_url('ei/diretorias/ajax_delete_contrato') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    $('#modal_contrato').modal('hide');
                    atualizarFiltro();
                }
            });
        }
    }


    function deleteValorFaturamento(id) {
        if (confirm('Deseja remover o valor de faturamento?')) {
            $.ajax({
                'url': '<?= site_url('ei/diretorias/ajax_delete_valores') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    reloadTable();
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
