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

    #table_periodo > thead > tr > th {
        padding-right: 5px;
    }

    ul.nav-tabs li {
        font-weight: bold;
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
                    <li class="active">Gestão Comercial</li>
                </ol>
                <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                    <div class="row">
                        <div class="col-md-5">
                            <br>
                            <button id="btnFaturamento" class="btn btn-primary btn-sm" type="button"
                                    onclick="emitirSolicitacaoFaturamento();" disabled>Emitir
                                Relatório de Faturamento
                            </button>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-2">
                            <label class="control-label">Mês</label>
                            <?= form_dropdown('mes', $meses, date('m'), 'onchange="reloadTable();" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-1">
                            <label class="control-label">Ano</label>
                            <input name="ano" type="text" class="form-control text-center input-sm ano"
                                   onchange="reloadTable();" value="<?= date('Y'); ?>" placeholder="aaaa">
                        </div>
                        <!--<div class="col-md-1">
                            <label class="control-label">Dia</label>
                            <?php /*= form_dropdown('dia', $dias, '', 'onchange="reloadTable();" class="form-control input-sm"'); */ ?>
                        </div>-->
                        <div class="col-md-3">
                            <label class="control-label">Profissional</label>
                            <?= form_dropdown('profissional', $filtro_profissionais, '', 'onchange="filtrarProfissional(this);" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label">Pacientes ativos</label>
                            <?= form_multiselect('cliente[]', $filtro_clientes, [], 'onchange="filtrarCliente(this);" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-2">
                            <br>
                            <button type="button" class="btn btn-success"><i class="fa fa-file"></i> Emitir NFe</button>
                        </div>
                    </div>
                </form>

                <div>
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active">
                            <a href="#controle_eventos" aria-controls="controle_eventos" role="tab" data-toggle="tab">Controle
                                de eventos</a>
                        </li>
                        <li role="presentation">
                            <a href="#controle_pagamentos" aria-controls="controle_pagamentos" role="tab"
                               data-toggle="tab">Controle de pagamentos</a>
                        </li>
                    </ul>

                    <!-- Tab panes -->
                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane active" id="controle_eventos">
                            <div class="table-responsive">
                                <table id="table_periodo" class="table table-hover table-condensed table-bordered"
                                       style="width: 100%">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="warning">Horário</th>
                                        <td colspan="31" class="text-center date-width" id="nome_mes_ano">
                                            <strong>Total de eventos no mês de <?= $mes_ano; ?></strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <?php for ($i = 1; $i <= 31; $i++): ?>
                                            <?php if (date('N', mktime(0, 0, 0, date('m'), $i, date('Y'))) < 6): ?>
                                                <th class="date-width"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></th>
                                            <?php else: ?>
                                                <th class="date-width"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></th>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div role="tabpanel" class="tab-pane" id="controle_pagamentos">
                            <div class="table-responsive">
                                <table id="table_pagamento" class="table table-hover table-condensed table-bordered"
                                       style="width: 100%">
                                    <thead>
                                    <tr>
                                        <!--                                        <th>Profissional</th>-->
                                        <th>Cliente</th>
                                        <th>Sessão</th>
                                        <th>Data</th>
                                        <th>Início</th>
                                        <th>Término</th>
                                        <th>Qtde. horas</th>
                                        <th>$ programado</th>
                                        <th>$ cobrado</th>
                                        <th>$ recebido</th>
                                        <th>Valor a receber</th>
                                        <th>Data pagto.</th>
                                        <th>Status</th>
                                        <!--                                        <th>Observações</th>-->
                                        <th>Ações</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div id="modal_form" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <div style="float:right;">
                            <button type="button" class="btn btn-success" id="btnSaveEvento" onclick="saveEvento();">
                                Salvar
                            </button>
                            <button type="button" class="btn btn-warning" id="btnExcluirEvento"
                                    onclick="excluirEvento();">
                                Excluir
                            </button>
                            <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        </div>
                        <h3 class="modal-title">Gerenciar produto</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="dupla"/>
                            <input id="id_sessao" type="hidden" value="" name="id_sessao[]"/>
                            <input type="hidden" value="" name="id_depto_prestador_servico"/>
                            <input type="hidden" value="" id="form_data_evento"/>
                            <input type="hidden" value="" id="form_horario_evento"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Profissional <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-4">
                                        <select name="id_profissional_alocado" class="form-control"
                                                onchange="editSessao();">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Paciente <span
                                                class="text-danger"></span></label>
                                    <div class="col-md-4">
                                        <select name="id_cliente" class="form-control" onchange="editSessao();">
                                            <?php foreach ($clientes as $k => $cliente): ?>
                                                <?= '<option value="' . $k . '">' . $cliente . '</option>'; ?>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Status <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <?= form_dropdown('status', $status, '', 'id="status" class="form-control"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Produto <span
                                                class="text-danger"></span></label>

                                    <div class="col-md-4">
                                        <select name="id_produto" class="form-control"
                                                onchange="calcularValorProduto();">
                                            <?php foreach ($produtos as $k2 => $produto): ?>
                                                <?= '<option value="' . $k2 . '">' . $produto . '</option>'; ?>
                                            <?php endforeach; ?>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <!--<div class="row form-group">
                                    <label class="control-label col-md-2">Data cancelamento</label>
                                    <div class="col-md-3">
                                        <input type="text" name="data_cancelamento"
                                               class="form-control status_cancelamento text-center date"
                                               placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Horário cancelamento</label>
                                    <div class="col-md-3">
                                        <input type="text" name="horario_cancelamento"
                                               class="form-control status_cancelamento text-center time"
                                               placeholder="hh:mm">
                                        <span class="help-block"></span>
                                    </div>
                                </div>-->
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data evento <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <input name="data_evento" class="form-control text-center date"
                                               type="text" placeholder="dd/mm/aaaa">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Horário início <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <input name="horario_inicio" class="form-control text-center hora"
                                               type="text" placeholder="hh:mm">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Horário término <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <input name="horario_termino" class="form-control text-center hora"
                                               type="text" placeholder="hh:mm">
                                        <span class="help-block"></span>
                                    </div>
                                    <!--<div class="col-md-3">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" id="evento_recursivo" name="evento_recursivo"
                                                       value="1"> Evento recursivo
                                            </label>
                                        </div>
                                    </div>-->
                                </div>
                                <!--<div class="row form-group add_evento_recursivo">
                                    <label class="control-label col-md-2">Datas de eventos recursivos</label>
                                    <div class="col-md-9">
                                        <div class="well well-sm evento_recursivo">
                                            <div class="well well-sm" style="border: 1px solid #bbb;">
                                                <div class="row form-group">
                                                    <label class="control-label col-md-3">Repetir a cada</label>
                                                    <div class="col-md-2">
                                                        <select id="qtde_evento" name="qtde_recursoes"
                                                                class="form-control">
                                                            <option value="">--</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                            <option value="6">6</option>
                                                            <option value="7">7</option>
                                                            <option value="8">8</option>
                                                            <option value="9">9</option>
                                                            <option value="10">10</option>
                                                            <option value="15">15</option>
                                                            <option value="20">20</option>
                                                            <option value="30">30</option>
                                                            <option value="45">45</option>
                                                            <option value="60">60</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <?php /*= form_dropdown('tipo_recursao', $tipo_recursao, '', 'id="tipo_evento" class="form-control"'); */ ?>
                                                    </div>
                                                    <label class="control-label col-md-1">Até</label>
                                                    <div class="col-md-3">
                                                        <input name="data_termino_recursao"
                                                               class="form-control text-center date"
                                                               type="text" placeholder="dd/mm/aaaa">
                                                        <span class="help-block"></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="well well-sm" style="border: 1px solid #bbb;">
                                                <div class="row form-group">
                                                    <label class="control-label col-md-4">Repetir nos dias da
                                                        semana</label>
                                                    <div class="col-md-8 dias_semana_evento">
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[1]" value="1">
                                                            Dom
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[2]" value="2">
                                                            Seg
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[3]" value="3">
                                                            Ter
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[4]" value="4">
                                                            Qua
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[5]" value="5">
                                                            Qui
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[6]" value="6">
                                                            Sex
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" name="semanas_recursao[7]" value="7">
                                                            Sáb
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row form-group">
                                                    <label class="control-label col-md-3">No período de</label>
                                                    <div class="col-md-3">
                                                        <input name="data_inicio_recursao_periodo"
                                                               class="form-control text-center date"
                                                               type="text" placeholder="dd/mm/aaaa">
                                                        <span class="help-block"></span>
                                                    </div>
                                                    <label class="control-label col-md-1">até</label>
                                                    <div class="col-md-3">
                                                        <input name="data_termino_recursao_periodo"
                                                               class="form-control text-center date"
                                                               type="text" placeholder="dd/mm/aaaa">
                                                        <span class="help-block"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>-->
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Qtde. horas</label>
                                    <div class="col-md-2">
                                        <input name="qtde_horas" class="form-control qtde" type="text"
                                               onchange="calcularValorProduto();">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Valor a ser faturado</label>
                                    <div class="col-md-2">
                                        <div class="input-group">
                                            <span class="input-group-addon" id="basic-addon1">R$</span>
                                            <input name="valor_faturamento" type="text"
                                                   class="form-control valor"
                                                   aria-describedby="basic-addon1">
                                        </div>
                                        <span class="help-block"></span>
                                    </div>


                                    <!--<div class="col-md-2">
                                        <label class="control-label">Qtde. horas</label>
                                        <input name="qtde_horas" class="form-control qtde" type="text"
                                               onchange="calcularValorProduto();">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Valor a ser faturado</label>
                                        <div class="input-group">
                                            <span class="input-group-addon" id="basic-addon1">R$</span>
                                            <input name="valor_faturamento" type="text"
                                                   class="form-control valor"
                                                   aria-describedby="basic-addon1">
                                        </div>
                                        <span class="help-block"></span>
                                    </div>-->
                                    <div class="col-md-1">
                                        <!--                                        <label class="control-label">&nbsp;</label>-->
                                        <button id="btnCalcularValorProduto" type="button" class="btn btn-info"
                                                onclick="calcularQtdeHoras();"> Calcular
                                        </button>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <label class="control-label col-md-2">Local do evento</label>
                                    <div class="col-md-9">
                                        <textarea name="local_evento" class="form-control"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Observações sobre o evento</label>
                                    <div class="col-md-9">
                                        <textarea name="observacoes" class="form-control"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <!--<div class="row form-group update_evento_recursivo">
                                    <div class="col-md-8 col-md-offset-4">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="eventos_recursivos_posteriores" value="1">
                                                <strong>Aplicar as mudanças também aos eventos recursivos posteriores a
                                                    este evento</strong>
                                            </label>
                                        </div>
                                    </div>
                                </div>-->
                            </div>
                        </form>
                    </div>
                    <!--<div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveEvento2" onclick="saveEvento();">Salvar
                        </button>
                        <button type="button" class="btn btn-warning" id="btnExcluirEvento2" onclick="excluirEvento();">
                            Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>-->
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <div class="modal fade" id="modal_pagamento" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title" id="myModalLabel">Editar pagamento</h3>
                    </div>
                    <div class="modal-body">
                        <form id="form_pagamento" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <div class="row form-group">
                                <div class="col-md-6">
                                    <label class="control-label">Profissional</label>
                                    <input type="text" name="nome_profissional" class="form-control" readonly>
                                    <span class="help-block"></span>
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label">Cliente</label>
                                    <input type="text" name="nome_cliente" class="form-control" readonly>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-4">
                                    <label class="control-label">Mês/ano referência</label>
                                    <input type="text" name="mes_ano_referencia" class="form-control text-center"
                                           readonly>
                                    <span class="help-block"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label">Valor/mês</label>
                                    <div class="input-group">
                                        <span class="input-group-addon" id="valor_total_addon">$</span>
                                        <input type="text" name="valor_total" class="form-control valor"
                                               aria-describedby="valor_total_addon" readonly>
                                    </div>
                                    <span class="help-block"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label">Valor recebido</label>
                                    <div class="input-group">
                                        <span class="input-group-addon" id="valor_recebido_addon">$</span>
                                        <input type="text" name="valor_recebido" class="form-control valor"
                                               aria-describedby="valor_recebido_addon">
                                    </div>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-4">
                                    <label class="control-label">Resíduo</label>
                                    <div class="input-group">
                                        <span class="input-group-addon" id="valor_residuo_addon">$</span>
                                        <input type="text" name="valor_residuo" class="form-control valor"
                                               aria-describedby="valor_residuo_addon">
                                    </div>
                                    <span class="help-block"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label">Data pagamento</label>
                                    <input type="text" name="data_pagamento" class="form-control text-center date">
                                    <span class="help-block"></span>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label">Status</label>
                                    <?= form_dropdown('status', $pagamento_status, '', 'class="form-control"') ?>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-12">
                                    <label class="control-label">Observações</label>
                                    <textarea name="observacoes" class="form-control"></textarea>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSavePagamento" onclick="savePagamento();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Comercial: Gerenciar Sessões de Libras';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

    let save_method;
    let table_periodo;
    let table_pagamento;

    $('.date').mask('00/00/0000');
    $('.time').mask('00:00');
    $('.ano').mask('0000');
    $('.qtde').mask('#0,0000', {reverse: true});
    $('.valor').mask('#.###.##0,00', {reverse: true});
    $('.hora').on('change', function () {
        calcularQtdeHoras();
    }).mask('00:00');


    $(document).ready(function () {

        table_periodo = $('#table_periodo').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'ordering': false,
            'searching': false,
            'info': false,
            'paging': false,
            'fixedHeader': true,
            'ajax': {
                'url': '<?= site_url('icom/sessoes_libras/listar_periodos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    // $('#busca [name="dia"]').html($(json.days).html());
                    $('#busca [name="cliente[]"]').html($(json.clientes).html());
                    $('#busca [name="profissional"]').html($(json.profissionais).html());

                    let dataEvento = moment(json.lastDayOfMonth, 'YYYY-MM-DD', 'pt-br');

                    $('#nome_mes_ano').html('<strong>Total de eventos no mês de ' +
                        dataEvento.format('MMMM YYYY').replace(' ', ' de ') + '</strong>');

                    let dataAtual = moment().format('YYYY-MM-DD');
                    let totalDias = dataEvento.date();
                    dataEvento.date(1);

                    for (let i = 1; i <= 31; i++) {
                        if (totalDias < i) {
                            table_periodo.column(i).visible(false);
                        } else {
                            table_periodo.column(i).visible(true);

                            let coluna = $(table_periodo.columns(i).header());
                            coluna.removeClass('text-danger').css('background-color', '')
                                .attr('title', dataEvento.format('dddd, DD # MMMM # YYYY').replace(/#/g, 'de'));

                            if (dataEvento.day() === 6 || dataEvento.day() === 0) {
                                coluna.addClass('text-danger').css('background-color', '#dbdbdb');
                            }

                            if (dataEvento.isSame(dataAtual)) {
                                coluna.css('background-color', '#0f0');
                            }

                            dataEvento.add(1, 'days');
                        }
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'className': 'text-nowrap',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        const tooltip = table_periodo.ajax.json().tooltip[row][col];
                        if (tooltip !== null) {
                            $(td).prop('title', tooltip);
                        }
                        if (rowData[col]) {
                            let bg_color = '#ff0';
                            switch (table_periodo.ajax.json().status[row][col]) {
                                case '1':
                                    bg_color = '#08b';
                                    break;
                                case '3':
                                    bg_color = '#d43f3a';
                                    break;
                                case '4':
                                    bg_color = '#47a447';
                                    break;
                            }
                            $(td).css({'color': '#fff', 'background-color': bg_color});
                        } else if ($(table_periodo.column(col).header()).hasClass('text-danger')) {
                            $(td).css('background-color', '#e9e9e9');
                        }
                        $(td).css({'cursor': 'pointer'}).html('').on('click', function () {
                            let date = table_periodo.ajax.json().lastDayOfMonth;
                            if (date === undefined) {
                                date = $('#busca [name="ano"]').val() + '-' + $('#busca [name="mes"]').val() + ('00' + col).slice(-2);
                            } else {
                                date = moment(date).date(col).format('YYYY-MM-DD');
                            }
                            editarEvento(row, date);
                        });
                    },
                    'className': 'text-center',
                    'targets': 'date-width'
                }
            ]
        });

        table_pagamento = $('#table_pagamento').DataTable({
            'dom': "<'row'<'#pagamento_status.col-sm-3'l><'#pagamento_totais.col-sm-9'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'iDisplayLength': -1,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('icom/sessoes_libras/listar_pagamentos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    d.status = $('#pagamento_status [name="status"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#pagamento_status').html('<div class="dataTables_filter"><label style="font-weight: bold;">Status de pagamento ' + json.pagamento_status + '</label></div>');
                    $('#pagamento_totais').html('<br><h5 class="text-primary" style="font-weight: bold">' + json.pagamento_totais + '</h5>');
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-center',
                    'targets': [2, 3, 4]
                },
                {
                    'className': 'text-right',
                    'targets': [5, 6, 7]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });

    });

    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });

    $('#status').on('change', function () {
        $('.status_cancelamento').prop('disabled', this.value !== '2' && this.value !== '3');
    });

    $('#evento_recursivo').on('change', function () {
        if (save_method === 'update') {
            $('.update_evento_recursivo input[type="checkbox"]').prop('disabled', this.checked === false);
        }
        $('.evento_recursivo input[type="text"], .evento_recursivo select').prop('disabled', this.checked === false);
        $('.dias_semana_evento input[type="checkbox"]').prop('disabled', this.checked === false);
    });

    $('.dias_semana_evento input[type="checkbox"]').on('change', function () {
        if (this.checked) {
            $('#tipo_evento').val('2');
        }
    });

    $('#form_delete [name="recursao"]').on('change', function () {
        $('.data_exclusao').prop('disabled', this.value !== '4');
    });


    function filtrarCliente(elem) {
        $('#btnFaturamento').prop('disabled', elem.value.length === 0);
        reloadTable();
    }


    function filtrarProfissional(elem) {
        $('#btnPagamento').prop('disabled', elem.value.length === 0);
        reloadTable();
    }


    function addProfissional(calculo_valor_faturamento = false) {
        if ($('#form [name="dupla"]').val() == 1 && $('.profissional').length > 1) {
            return false;
        }

        let profissional = $('.profissional:last').html();
        let qtde_inicial_profissionais = $('.profissional').length;

        $('<div class="row form-group profissional">' + profissional + '</div>').insertAfter('.profissional:last');
        $('#form [name="id_sessao[]"]:last').val('');
        $('#form [name="id_profissional_alocado[]"]:last').html('<option value="">selecione...</option>');
        $('.profissional:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_profissional:last').show();

        if (calculo_valor_faturamento) {
            calcularValorFaturamento(qtde_inicial_profissionais);
        }
    }


    function notifyProfissional(event) {
        let id_usuario = $(event).parents('.profissional').find('[name="id_profissional_alocado[]"]').val();
        if (id_usuario.length === 0) {
            alert('Profissional não selecionado.');
            return false;
        }
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/notificar_profissional') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form [name="id"]').val(),
                'id_usuario': id_usuario
            },
            'beforeSend': function () {
                $(event).prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Notificação enviada com sucesso!')
                }
            },
            'complete': function () {
                $(event).prop('disabled', false);
            }
        });
    }


    function removeProfissional(event = null) {
        if (event) {
            let qtde_inicial_profissionais = $('.profissional').length;

            $(event).parents('.profissional').remove();
            calcularValorFaturamento(qtde_inicial_profissionais);
        } else {
            $('.profissional:not(:first)').remove();
        }
    }


    function resetProfissional(id = 0) {
        $('#form [name="id_profissional_alocado[]"]:eq(' + id + ')').html('<option value="">selecione...</option>');
    }


    function calcularValorFaturamento(qtde_anterior_profissionais = 1) {
        let valor_faturamento = parseFloat($('#form [name="valor_faturamento"]').val().replace('.', '').replace(',', '.'));
        let qtde_atual_profissionais = $('.profissional').length;

        valor_faturamento = valor_faturamento * qtde_anterior_profissionais / qtde_atual_profissionais;
        if (isNaN(valor_faturamento) === false) {
            $('#form .valor_faturamento_profissional').val(valor_faturamento.toLocaleString('pt-BR', {
                'minimumFractionDigits': 2,
                'maximumFractionDigits': 2
            }));
        }
    }


    function addSessao() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form [name="id"]').val('');
        $('#status, #evento_recursivo').trigger('change');
        $('#btnDuplicar, #btnDuplicar2, #form .notificar_profissional, .update_evento_recursivo').hide();
        $('#form [name="valor_desconto"], #form [name="custo_operacional"], #form [name="custo_impostos"]').val('0,00');
        removeProfissional();
        resetProfissional();
        $('#form [name="id_sessao[]"]').val('');
        $('#adicionar_profissional').show();
        // $('#adicionar_profissional, .add_evento_recursivo').show();
        $('#form [name="id_depto_prestador_servico[]"]:last').val(9).trigger('change');
        $('#modal_form').modal('show');
        $('.modal-title').text('Adicionar sessão de atividades');
        $('.combo_nivel1').hide();
    }


    $('#evento_recursivo').on('change', function () {
        if (this.checked) {
            $('#form .add_evento_recursivo').show();
        } else {
            $('#form .add_evento_recursivo').hide();
        }
    });


    function editarEvento(row, date) {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/editarEventoProfissional') ?>',
            'data': {
                'horario': row,
                'data': date,
                'mes': $('#busca [name="mes"]').val(),
                'ano': $('#busca [name="ano"]').val(),
                'profissional': $('#busca [name="profissional"]').val(),
                'clientes': $('#busca [name="cliente[]"]').val()
            },
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#form')[0].reset();
                $('#form [name="id"], #form_data_evento, #form_horario_evento').val('');
                $('#status, #evento_recursivo').trigger('change');
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form [name="' + key + '"]').val(value);
                    } else {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });
                $('#id_sessao').val(json.id);
                $('#modal_horario_inicio').html(json.horario_inicio);
                $('#modal_horario_termino').html(json.horario_termino);
                calcularQtdeHoras(false);
                $('#form_horario_evento').val(row);
                $('#form_data_evento').val(date);
                $('#form [name="id_cliente"]').html($(json.dropdown_clientes).html());
                $('#form [name="id_produto"]').html($(json.dropdown_produtos).html());
                $('#form [name="id_profissional_alocado"]').html($(json.dropdown_profissionais).html());
                $('#modal_dia').html(json.data_evento);
                if (json.id) {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').show();
                    $('#modal_form .modal-title').text('Editar sessão de atividades');
                } else {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').hide();
                    $('#modal_form .modal-title').text('Adicionar sessão de atividades');
                }
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert(jqXHR.responseText);
            }
        });
    }


    function editarEvento2(row, date) {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/editarEventoProfissional') ?>',
            'data': {
                'horario': row,
                'data': date,
                'mes': $('#busca [name="mes"]').val(),
                'ano': $('#busca [name="ano"]').val(),
                'profissional': $('#busca [name="profissional"]').val(),
                'clientes': $('#busca [name="cliente[]"]').val()
            },
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#form')[0].reset();
                $('#form [name="id"], #form_data_evento, #form_horario_evento').val('');
                $('#status, #evento_recursivo').trigger('change');
            },
            'success': function (json) {
                $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').hide();
                $('#form [name="id_profissional_alocado"]').html($(json.profissionais).html());
                $('#form_data_evento').val(date);
                $('#form_horario_evento').val(row);
                if ($('#form [name="id_profissional_alocado"]').val().length > 0) {
                    editSessao();
                }
                $('#modal_form').modal('show');
            },
            'error': function (json) {
                alert(json.erro);
            }
        });
    }

    function editSessao() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/editarEventoFuncionario') ?>',
            'data': {
                'horario': $('#form_horario_evento').val(),
                'data': $('#form_data_evento').val(),
                'id_profissional': $('#form [name="id_profissional_alocado"]').val(),
                'id_cliente': $('#form [name="id_cliente"]').val()
            },
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                save_method = 'update';
                $('#status, #evento_recursivo').trigger('change');
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form [name="' + key + '"]').val(value);
                    } else {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });
                $('#id_sessao').val(json.id);
                $('#modal_horario_inicio').html(json.horario_inicio);
                $('#modal_horario_termino').html(json.horario_termino);
                calcularQtdeHoras(false);
                $('#form [name="id_cliente"]').html($(json.dropdown_clientes).html());
                $('#form [name="id_produto"]').html($(json.dropdown_produtos).html());
                $('#modal_dia').html(json.data_evento);
                if (json.id) {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').show();
                    $('#modal_form .modal-title').text('Editar sessão de atividades');
                } else {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').hide();
                    $('#modal_form .modal-title').text('Adicionar sessão de atividades');
                }
                $('#modal_form').modal('show');
            },
            'error': function (json) {
                alert(json.erro);
            }
        });
    }


    function filtrarContratos() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/filtrar_contratos') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_cliente': $('#form [name="id_cliente"]').val(),
                'id_produto': $('#form [name="id_produto"]').val(),
                'codigo_contrato': $('#form [name="codigo_contrato"]').val()
            },
            'beforeSend': function () {
                $('#form [name="id_produto"], #form [name="codigo_contrato"]').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form [name="id_produto"]').html($(json.produtos).html());
                    $('#form [name="codigo_contrato"]').html($(json.contratos).html());
                }
            },
            'complete': function () {
                $('#form [name="id_produto"], #form [name="codigo_contrato"]').attr('disabled', false);
            }
        });
    }


    function filtrarProfissionais(elem) {
        let id = 0;
        $('#form [name="id_depto_prestador_servico[]"]').each(function (i, elem2) {
            if (elem2 === elem) {
                id = i;
            }
        });

        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/filtrar_profissionais') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_depto': $('#form [name="id_depto_prestador_servico[]"]:eq(' + id + ')').val(),
                'id_usuario': $('#form [name="id_profissional_alocado[]"]:eq(' + id + ')').val()
            },
            'beforeSend': function () {
                $('#form [name="id_depto_prestador_servico[]"]:eq(' + id + '), #form [name="id_profissional_alocado[]"]:eq(' + id + ')').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    resetProfissional(id);
                    $('#form [name="id_profissional_alocado[]"]:eq(' + id + ')').html($(json.usuarios).html());
                }
            },
            'complete': function () {
                $('#form [name="id_depto_prestador_servico[]"]:eq(' + id + '), #form [name="id_profissional_alocado[]"]:eq(' + id + ')').attr('disabled', false);
            }
        });
    }


    function calcularQtdeHoras(calcular_valor = true) {
        const horario_inicio = moment.duration($('#form [name="horario_inicio"]').val(), 'HH:mm').asSeconds();
        const horario_termino = moment.duration($('#form [name="horario_termino"]').val(), 'HH:mm').asSeconds();
        const produto = $('#form [name="id_produto"]').val();
        if (horario_inicio > 0 && horario_termino > 0) {
            const total_horas = parseFloat(((horario_termino - horario_inicio) / 3600).toFixed(4));
            if (total_horas > 0) {
                $('#form [name="qtde_horas"]').val(total_horas.toString().replace('.', ','));
            } else {
                $('#form [name="qtde_horas"]').val('');
            }
        } else {
            $('#form [name="qtde_horas"]').val('');
        }
        if (calcular_valor) {
            calcularValorProduto();
        }
    }


    function calcularValorProduto() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/calcular_valor_produto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_cliente': $('#form [name="id_cliente"]').val(),
                'id_produto': $('#form [name="id_produto"]').val()
            },
            'beforeSend': function () {
                // $('#btnCalcularValorProduto, #form .hora, #form [name="valor_desconto"], #form [name="valor_faturamento"]').attr('disabled', true);
                $('#btnCalcularValorProduto, #form .hora, #form [name="valor_faturamento"]').attr('disabled', true);
                $('#btnCalcularValorProduto').text('Calculando...');
            },
            'success': function (json) {
                if (json.faturamento !== null) {
                    $('#form [name="dupla"]').val(json.dupla);
                    if (json.dupla === '1') {
                        addProfissional();
                        // $('#form [name="id_depto_prestador_servico[]"]:last').val(9).trigger('change');
                        $('#form [name="id_depto_prestador_servico[]"]:last').val($('#form [name="id_depto_prestador_servico[]"]').eq('-2').val()).trigger('change');
                    }
                    const qtde_horas = parseFloat($('#form [name="qtde_horas"]').val().replace('.', '').replace(',', '.'));
                    // const desconto = parseFloat($('#form [name="valor_desconto"]').val().replace('.', '').replace(',', '.'));
                    let valor_pagamento = 0;
                    let valor_pagamento_profissional = 0;
                    if (qtde_horas > 0) {
                        valor_pagamento = json.pagamento * qtde_horas;
                        valor_pagamento_profissional = json.pagamento * qtde_horas;
                        // valor_pagamento_profissional = (json.pagamento ? json.pagamento : json.faturamento) * qtde_horas;
                    }
                    // if (desconto > 0) {
                    //     valor_faturamento -= desconto;
                    // }

                    valor_pagamento = parseFloat(valor_pagamento.toFixed(2));

                    $('#form [name="valor_faturamento"]').val(valor_pagamento.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
                    const valor_faturamento_profissional = parseFloat((valor_pagamento / $('#form .valor_faturamento_profissional').length).toFixed(2));

                    $('#form .valor_faturamento_profissional').val(valor_faturamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
                    $('#form [name="valor_pagamento_profissional[]"]').val(valor_pagamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
                } else {
                    $('#form [name="valor_faturamento"], #form .valor_faturamento_profissional, #form [name="valor_pagamento_profissional[]"]').val('');
                }
            },
            'complete': function () {
                $('#btnCalcularValorProduto, #form .hora, #form [name="valor_faturamento"]').attr('disabled', false);
                $('#btnCalcularValorProduto').text('Calcular');
            }
        });
    }


    function editPagamento(id) {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/editar_pagamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form_pagamento')[0].reset();
                $('#form_pagamento .form-group').removeClass('has-error');
                $('#form_pagamento .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    $('#form_pagamento [name="' + key + '"]').val(value);
                });
                $('#modal_pagamento').modal('show');
            }
        });
    }


    function reloadTable() {
        table_periodo.ajax.reload(null, false);
        table_pagamento.ajax.reload(null, false);
    }


    function save() {
        let url = '<?= site_url('icom/sessoes_libras/ajax_add') ?>'
        if (save_method === 'update') {
            url = '<?= site_url('icom/sessoes_libras/ajax_update') ?>'
        }
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', true);
                $('#btnSave, #btnSave2').text('Salvando...');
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
                $('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', false);
            }
        });
    }


    function duplicar() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/duplicar') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', true);
                $('#btnDuplicar, #btnDuplicar2').text('Duplicando...');
            },
            'success': function (json) {
                if (json.status) {
                    $('#form [name="id"]').val(json.id);
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnDuplicar, #btnDuplicar2').text('Duplicar').attr('disabled', false);
                $('#btnSave, #btnSave2, #btnDuplicar, #btnDuplicar2').attr('disabled', false);
            }
        });
    }


    function prepararDeleteSessao(id, data_evento, data_inicio_recursao, data_termino_recursao) {
        $('#form_delete')[0].reset();
        $('#form_delete [name="id"]').val(id);
        $('#form_delete .data_exclusao').prop('disabled', true);
        $('#form_delete .data_evento').html(data_evento);
        $('#form_delete [name="data_inicio"]').val(data_inicio_recursao ? data_inicio_recursao : data_evento);
        $('#form_delete [name="data_termino"]').val(data_termino_recursao ? data_termino_recursao : data_evento);
        $('.modal-title').text('Exclusão de evento');
        $('#modal_delete').modal('show');
    }


    function deleteSessao() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/validar_senha_exclusao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_delete').serialize(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                if (confirm('Deseja remover?')) {
                    $.ajax({
                        'url': '<?= site_url('icom/sessoes_libras/excluir') ?>',
                        'type': 'POST',
                        'dataType': 'json',
                        'data': $('#form_delete').serialize(),
                        'success': function (json) {
                            if (json.status) {
                                $('#modal_delete').modal('hide');
                                reloadTable();
                            } else if (json.erro) {
                                alert(json.erro);
                            }
                        }
                    });
                }
            }
        });
    }


    function emitirSolicitacaoFaturamento() {
        let q = [];
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("profissional=" + $('#busca [name="profissional"]').val());
        let clientes = $('#busca [name="cliente[]"]').val();
        $.each(clientes, function (i, v) {
            q.push("cliente[" + i + "]=" + v);
        });

        window.open('<?= site_url('icom/sessoes_libras/solicitacao_faturamento'); ?>/q?' + q.join('&'), '_blank');
    }


    function emitirSolicitacaoPagamento() {
        let q = [];
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("profissional=" + $('#busca [name="profissional"]').val());

        window.open('<?= site_url('icom/sessoes_libras/solicitacao_pagamento'); ?>/q?' + q.join('&'), '_blank');
    }


    function emitirConsolidadoFaturamento() {
        let q = [];
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());

        window.open('<?= site_url('icom/sessoes_libras/consolidado_faturamento'); ?>/q?' + q.join('&'), '_blank');
    }


    function emitirConsolidadoPagamento() {
        let q = [];
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());

        window.open('<?= site_url('icom/sessoes_libras/consolidado_pagamento'); ?>/q?' + q.join('&'), '_blank');
    }

    function savePagamento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/ajax_save_pagamento') ?>',
            'type': 'POST',
            'data': $('#form_pagamento').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePagamento').attr('disabled', true).text('Salvando...');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_pagamento').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSavePagamento').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deletePagamento(id) {
        if (confirm('Deseja remover o pagamento?')) {
            $.ajax({
                'url': '<?= site_url('icom/sessoes_libras/excluir_sessao_pagamento') ?>',
                'type': 'POST',
                'data': {'id': id},
                'dataType': 'json',
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_pagamento.draw();
                    }
                }
            });
        }
    }


    function saveEvento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEvento, #btnSaveEvento2, #btnExcluirEvento, #btnExcluirEvento2').attr('disabled', true);
                $('#btnSaveEvento, #btnSaveEvento2').text('Salvando...');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');
                    reloadTable();
                    // table_periodo.draw();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveEvento, #btnSaveEvento2').text('Salvar').attr('disabled', false);
                $('#btnSaveEvento, #btnSaveEvento2, #btnExcluirEvento, #btnExcluirEvento2').attr('disabled', false);
            }
        });
    }


    function excluirEvento() {
        if (confirm('Deseja excluir o evento?')) {
            $.ajax({
                'url': '<?= site_url('icom/sessoes_libras/excluirEventoFuncionario') ?>',
                'type': 'POST',
                'data': {id: $('#form [name="id"]').val()},
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnSaveEvento, #btnSaveEvento2, #btnExcluirEvento, #btnExcluirEvento2').attr('disabled', true);
                    $('#btnExcluirEvento, #btnExcluirEvento2').text('Excluindo...');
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
                    $('#btnExcluirEvento, #btnExcluirEvento2').text('Excluir').attr('disabled', false);
                    $('#btnSaveEvento, #btnSaveEvento2, #btnExcluirEvento, #btnExcluirEvento2').attr('disabled', false);
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
