<?php require_once 'header.php'; ?>

<style>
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
        <div id="alert"></div>
        <section class="panel">
            <header class="panel-heading">
                <?php /*$this->load->view('modal_processos', ['url' => 'home']); */ ?>
                <i class="fa fa-home"></i> Agenda de atendimentos
            </header>
            <div class="panel-body">
                <!--<div id="eventCalendarDefault" style="border: 0px solid #ddd;"></div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="profile-nav alt">
                        </div>
                    </div>
                </div>
                <ul class="nav nav-tabs">
                    <li role="presentation" class="active"><a aria-controls="agenda-calendario" role="tab" data-toggle="tab" href="#agenda-calendario"><strong>Agenda de Avaliações</strong></a></li>
                    <li role="presentation"><a aria-controls="manutencao" role="tab" data-toggle="tab" href="#manutencao"><strong>Lista de Atividades</strong></a></li>
                    <li role="presentation"><a aria-controls="manutencao" role="tab" data-toggle="tab" href="#manutencao"><strong>Gestão de Reuniões</strong></a></li>
                    <li role="presentation"><a aria-controls="manutencao" role="tab" data-toggle="tab" href="#manutencao"><strong>Minha Agenda</strong></a></li>
                </ul>-->

                <!-- page end-->


                <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                    <input type="hidden" name="profissional" value="<?= $this->session->userdata('id') ?>">
                    <div class="row">
                        <div class="col-md-2">
                            <label>Mês</label>
                            <?= form_dropdown('mes', $meses, date('m'), 'onchange="reloadTable();" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-1">
                            <label>Ano</label>
                            <input name="ano" type="text" class="form-control text-center input-sm ano"
                                   onchange="reloadTable();" value="<?= date('Y'); ?>" placeholder="aaaa">
                        </div>
                        <div class="col-md-4 atendimentos">
                            <label>Pacientes ativos</label>
                            <?= form_dropdown('cliente', $filtroClientes, '', 'onchange="reloadTable();" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-3 atendimentos">
                            <label>Tipos de sessão</label>
                            <?= form_dropdown('status', ['' => 'Todos'] + $status, '', 'onchange="reloadTable();" class="form-control input-sm"'); ?>
                        </div>
                        <div class="col-md-2 atendimentos" id="pagamento_status" style="display: none;">
                            <label>Status financeiro</label>
                            <?= form_dropdown('status_financeiro', ['' => 'Todos'] + $status, '', 'onchange="table_pagamento.draw();" class="form-control input-sm"'); ?>
                        </div>
                    </div>
                </form>
                <br>


                <!-- Nav tabs -->
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#controle_eventos" aria-controls="controle_eventos" role="tab" data-toggle="tab">Controle
                            de atendimentos</a>
                    </li>
                    <li role="presentation"
                        style="display: <?= (in_array($this->session->userdata('nivel'), [NIVEL_ACESSO_CLIENTE_NIVEL_2])) ? 'block' : 'block' ?>">
                        <a href="#controle_pagamentos" aria-controls="controle_pagamentos" role="tab"
                           data-toggle="tab">Controle financeiro</a>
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
                                        <strong>Atendimentos no mês
                                            de <?= $this->calendar->get_month_name(date('m')) . ' de ' . date('Y'); ?></strong>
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
                                    <!--                                    <th>Observações</th>-->
                                    <!--                                    <th>Ações</th>-->
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Modal -->
        <div class='modal fade' id='modalInserir' tabindex='-1' role='dialog' aria-labelledby='myModalLabel'
             aria-hidden='true'>
            <div class='modal-dialog modal-lg'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id='myModalLabel' style="font-weight: normal;">Inserir evento</h4>
                    </div>
                    <div class='modal-body'>
                        <?= form_open('agenda/inserir', 'id="form" data-aviso="alert" class="form-horizontal ajax-upload"') ?>
                        <div id="alert"></div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Data/hora</label>

                            <div class="col-md-3">
                                <div class="input-group date form_datetime-component">
                                    <input type="text" class="form-control text-center" readonly=""
                                           value="<?= date('d/m/Y   H:i') ?>" size="16" name="date_to">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-primary date-set"><i
                                                    class="fa fa-calendar"></i></button>
                                    </span>
                                </div>
                            </div>

                            <label class="col-sm-1 control-label">Título</label>
                            <div class="col-lg-5 controls">
                                <input type="text" name="title" placeholder="Título" value=""
                                       class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Descrição</label>

                            <div class="col-lg-9 controls">
                                <textarea name="description" class="form-control" rows="1"></textarea>
                            </div>
                        </div>
                        <!--<div class="form-group">
                            <label class="col-sm-2 control-label">Link</label>

                            <div class="col-lg-9 controls">
                                <input type="text" name="link" placeholder="Link" value=""
                                       class="form-control"/>
                            </div>
                        </div>-->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Departamento</label>
                            <div class="col-lg-9 controls">
                                <?= form_dropdown('depto', $deptos, '', 'id="depto" class="form-control filtro"') ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Área</label>
                            <div class="col-lg-9 controls">
                                <?= form_dropdown('area', $areas, '', 'id="area" class="form-control filtro"') ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Compromisso agendado para</label>
                            <div class="col-lg-9 controls">
                                <?= form_dropdown('id_usuario_referenciado', $usuarios, '', 'id="id_usuario_referenciado" class="form-control"') ?>
                            </div>
                        </div>
                        <?= form_close() ?>
                    </div>
                    <div class='modal-footer'>
                        <button id="btnSave" type="button" name="button" class="btn btn-success"
                                onclick="salvarEvento();">
                            Cadastrar
                        </button>
                        <button type='button' class='btn btn-default' data-dismiss='modal' id='fechaModal'>Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- page end-->
    </section>
</section>
<!--main content end-->

<div id="modal_evento" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div style="float:right;">
                    <button type="button" class="btn btn-success" id="btnSaveEvento" onclick="saveEvento();">Salvar
                    </button>
                    <button type="button" class="btn btn-warning" id="btnExcluirEvento" onclick="excluirEvento();">
                        Excluir
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                </div>
                <h3 class="modal-title">Gerenciar sessão</h3>
            </div>
            <div class="modal-body form">
                <form action="#" id="form_evento" class="form-horizontal">
                    <input type="hidden" value="" name="id"/>
                    <input type="hidden" value="" name="dupla"/>
                    <input id="id_sessao" type="hidden" value="" name="id_sessao[]"/>
                    <input type="hidden" value="" name="id_profissional_alocado"/>
                    <input type="hidden" value="" name="id_depto_prestador_servico"/>
                    <input type="hidden" value="" id="form_data_evento"/>
                    <input type="hidden" value="" id="form_horario_evento"/>
                    <div class="form-body">
                        <div class="row form-group">
                            <label class="control-label col-md-2">Paciente <span
                                        class="text-danger"></span></label>
                            <div class="col-md-4">
                                <select name="id_cliente" class="form-control" onchange="editSessao();">
                                    <?php foreach ($clientes as $k => $cliente): ?>
                                        <?= '<option value="' . $k . '">' . $cliente . '</option>'; ?>
                                    <?php endforeach; ?>
                                </select>
                                <span class="help-block"></span>
                            </div>
                            <label class="control-label col-md-1 text-nowrap">Sessão de <span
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
                        <!--                        <hr>-->
                        <!--<div class="row form-group">

                            <div class="col-md-3">
                                <label class="control-label">Data cancelamento</label>
                                <input type="text" name="data_cancelamento"
                                       class="form-control status_cancelamento text-center date"
                                       placeholder="dd/mm/aaaa">
                                <span class="help-block"></span>
                            </div>
                            <div class="col-md-3">
                                <label class="control-label">Horário cancelamento</label>
                                <input type="text" name="horario_cancelamento"
                                       class="form-control status_cancelamento text-center time"
                                       placeholder="hh:mm">
                                <span class="help-block"></span>
                            </div>
                        </div>-->
                        <div class="row form-group">
                            <!--<label class="control-label col-md-2">Contrato</label>
                            <div class="col-md-3">
                                <?php /*= form_dropdown('codigo_contrato', $contratos, '', 'class="form-control"'); */ ?>
                                <span class="help-block"></span>
                            </div>-->
                            <label class="control-label col-md-2">Status sessão <span
                                        class="text-danger">*</span></label>
                            <div class="col-md-3">
                                <?= form_dropdown('status', $status, '', 'id="status" class="form-control"'); ?>
                                <span class="help-block"></span>
                            </div>
                            <label class="control-label col-md-2">Data sessão <span
                                        class="text-danger">*</span></label>
                            <div class="col-md-2">
                                <input name="data_evento" class="form-control text-center date"
                                       type="text" placeholder="dd/mm/aaaa">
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
                        <!--<h5 class="text-danger text-center"><strong>A qtde. de horas do evento deve ser
                                adequada em função da quantidade de intérpretes conforme orientado no
                                manual.</strong></h5>-->
                        <div class="row form-group">
                            <div class="col-md-2 col-md-offset-1">
                                <label class="control-label">Horário início <span class="text-danger">*</span></label>
                                <input name="horario_inicio" class="form-control text-center hora"
                                       type="text" placeholder="hh:mm">
                                <span class="help-block"></span>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">Horário término <span class="text-danger">*</span></label>
                                <input name="horario_termino" class="form-control text-center hora"
                                       type="text" placeholder="hh:mm">
                                <span class="help-block"></span>
                            </div>
                            <div class="col-md-2">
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
                            </div>
                            <div class="col-md-1">
                                <label class="control-label">&nbsp;</label>
                                <button id="btnCalcularValorProduto" type="button" class="btn btn-info"
                                        onclick="calcularQtdeHoras();"> Calcular
                                </button>
                            </div>
                        </div>
                        <!--<div class="row form-group">

                            <label class="control-label col-md-2">Desconto</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-addon" id="basic-addon1">R$</span>
                                    <input name="valor_desconto" type="text" class="form-control valor"
                                           aria-describedby="basic-addon1"
                                           onchange="calcularValorProduto();">
                                </div>
                                <span class="help-block"></span>
                            </div>

                        </div>-->
                        <!--<div class="row form-group">
                            <label class="control-label col-md-2">Custo operacional</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-addon" id="basic-addon1">R$</span>
                                    <input name="custo_operacional" type="text"
                                           class="form-control valor"
                                           aria-describedby="basic-addon1">
                                </div>
                                <span class="help-block"></span>
                            </div>
                            <label class="control-label col-md-1">Impostos</label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-addon" id="basic-addon1">R$</span>
                                    <input name="custo_impostos" type="text" class="form-control valor"
                                           aria-describedby="basic-addon1">
                                </div>
                                <span class="help-block"></span>
                            </div>
                        </div>-->
                        <!--<div class="row form-group">
                            <label class="control-label col-md-2">Título do evento</label>
                            <div class="col-md-9">
                                <input name="titulo_evento" class="form-control" value="">
                                <span class="help-block"></span>
                            </div>
                        </div>-->
                        <!--<div class="row form-group">
                            <label class="control-label col-md-2">Local do evento</label>
                            <div class="col-md-9">
                                <textarea name="local_evento" class="form-control"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>-->
                        <!--<div class="row form-group">
                            <label class="control-label col-md-2">Requisitante</label>
                            <div class="col-md-9">
                                <input type="text" name="requisitante_evento" class="form-control"></input>
                                <span class="help-block"></span>
                            </div>
                        </div>-->
                        <div class="row form-group">
                            <label class="control-label col-md-2">Observações sobre o evento</label>
                            <div class="col-md-9">
                                <textarea name="observacoes" class="form-control"></textarea>
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <!--<div class="row form-group">
                            <label for="valor_faturamento_profissional" class="control-label col-md-2">Faturamento pelo
                                profissional <span class="text-danger">*</span></label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-addon">R$</span>
                                    <input id="valor_faturamento_profissional" name="valor_faturamento_profissional"
                                           type="text" class="form-control valor valor_faturamento_profissional">
                                </div>
                            </div>
                            <label for="valor_pagamento_profissional" class="control-label col-md-2">Pagamento pelo
                                profissional <span class="text-danger">*</span></label>
                            <div class="col-md-3">
                                <div class="input-group">
                                    <span class="input-group-addon">R$</span>
                                    <input id="valor_pagamento_profissional" name="valor_pagamento_profissional"
                                           type="text" class="form-control valor valor_pagamento_profissional">
                                </div>
                            </div>
                        </div>-->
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


<div id="modal_scheduler" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <div style="float: right;">
                    <!--                        <button type="button" class="btn btn-warning" onclick="salvarScheduler();">Não lembrar-->
                    <!--                            novamente-->
                    <!--                        </button>-->
                    <a class="btn btn-primary" href="<?= site_url('atividades_scheduler') ?>">Scheduler -
                        Atividades</a>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Ok</button>
                </div>
                <h4 class="modal-title" style="color: #111343"><strong>Tarefas Pendentes</strong></h4>
            </div>
            <div class="modal-body">

                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#dia_mes" aria-controls="dia_mes" role="tab" data-toggle="tab">De hoje/deste fim de
                            semana</a>
                    </li>
                    <li role="presentation">
                        <a href="#dia" aria-controls="mes" role="tab" data-toggle="tab">De todos os dias deste
                            mês</a>
                    </li>
                    <li role="presentation">
                        <a href="#mes" aria-controls="dia" role="tab" data-toggle="tab">De todos os dias de qualquer
                            mês</a>
                    </li>
                </ul>

                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="dia_mes"
                         style="overflow-y: auto; max-height: 100%; margin: 20px 0;">
                        <?php if (isset($scheduler['atividades'])): ?>
                            <?php $total = 0; ?>
                            <?php foreach ($scheduler['atividades'] as $atividades): ?>
                                <?php if (!(($atividades->dia == date('d') or ($atividades->final_semana and $atividades->semana_valida)) and ($atividades->mes == date('m') or empty($atividades->mes)))) {
                                    continue;
                                } else {
                                    $total++;
                                } ?>
                                <?php if ($total > 1): ?>
                                    <hr style="border-width: medium;">
                                <?php endif; ?>
                                <div id="scheduler_diario_<?= $atividades->id ?>"
                                     class="scheduler_item <?= $atividades->class_dia ?> <?= $atividades->class_mes ?>">
                                    <h4 style="color: #111343;">
                                        <div style="float: left;">
                                            <button type="button" class="btn btn-danger btn-xs"
                                                    onclick="excluirScheduler('<?= $atividades->id ?>')">Excluir
                                            </button>
                                        </div>&nbsp;
                                        <strong>Atividade
                                            dia <?= implode('/', array_filter([$atividades->dia, $atividades->mes])) ?>
                                            :</strong>
                                    </h4>
                                    <h4 style="color: #111343;"><?= nl2br($atividades->atividade) ?></h4>
                                    <div>
                                        <strong>Objetivo(s):</strong> <?= nl2br($atividades->objetivos) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="dia"
                         style="overflow-y: auto; max-height: 100%; margin: 20px 0;">
                        <?php if (isset($scheduler['atividades'])): ?>
                            <?php $total = 0; ?>
                            <?php foreach ($scheduler['atividades'] as $atividades): ?>
                                <?php if (!($atividades->mes != date('m') or empty($atividades->mes))) {
                                    continue;
                                } else {
                                    $total++;
                                } ?>
                                <?php if ($total > 1): ?>
                                    <hr style="border-width: medium;">
                                <?php endif; ?>
                                <div id="scheduler_diario_<?= $atividades->id ?>"
                                     class="scheduler_item <?= $atividades->class_dia ?> <?= $atividades->class_mes ?>">
                                    <h4 style="color: #111343;">
                                        <div style="float: left;">
                                            <button type="button" class="btn btn-danger btn-xs"
                                                    onclick="excluirScheduler('<?= $atividades->id ?>')">Excluir
                                            </button>
                                        </div>&nbsp;
                                        <strong>Atividade
                                            dia <?= implode('/', array_filter([$atividades->dia, $atividades->mes])) ?>:
                                        </strong>
                                    </h4>
                                    <h4 style="color: #111343;"><?= nl2br($atividades->atividade) ?></h4>
                                    <div>
                                        <strong>Objetivo(s):</strong> <?= nl2br($atividades->objetivos) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="mes"
                         style="overflow-y: auto; max-height: 100%; margin: 20px 0;">
                        <?php if (isset($scheduler['atividades'])): ?>
                            <?php $total = 0; ?>
                            <?php foreach ($scheduler['atividades'] as $atividades): ?>
                                <?php if (!(empty($atividades->mes) and ($atividades->dia or ($atividades->final_semana and $atividades->semana_valida)))) {
                                    continue;
                                } else {
                                    $total++;
                                } ?>
                                <?php if ($total > 1): ?>
                                    <hr style="border-width: medium;">
                                <?php endif; ?>
                                <div id="scheduler_mensal_<?= $atividades->id ?>"
                                     class="scheduler_item <?= $atividades->class_dia ?> <?= $atividades->class_mes ?>">
                                    <h4 style="color: #111343;">
                                        <div style="float: left;">
                                            <button type="button" class="btn btn-danger btn-xs"
                                                    onclick="excluirScheduler('<?= $atividades->id ?>')">Excluir
                                            </button>
                                        </div>&nbsp;
                                        <strong>Atividade
                                            dia <?= implode('/', array_filter([$atividades->dia, $atividades->mes])) ?>:
                                        </strong>
                                    </h4>
                                    <h4 style="color: #111343;"><?= nl2br($atividades->atividade) ?></h4>
                                    <div>
                                        <strong>Objetivo(s):</strong> <?= nl2br($atividades->objetivos) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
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
                                <span class="input-group-addon" id="valor_residuo_addon">$</span>
                                <input type="text" name="valor_total" class="form-control valor"
                                       aria-describedby="valor_total_addon" readonly>
                            </div>
                            <span class="help-block"></span>
                        </div>
                        <div class="col-md-4">
                            <label class="control-label">Pagamento</label>
                            <div class="input-group">
                                <span class="input-group-addon" id="valor_residuo_addon">$</span>
                                <input type="text" name="valor_pagamento" class="form-control valor"
                                       aria-describedby="valor_pagamento_addon">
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
                            <textarea type="text" name="observacoes" class="form-control"></textarea>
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

<!-- Grid CSS File (only needed for demo page) -->
<!--    <link rel="stylesheet" href="--><?php //echo base_url('assets/js/eventCalendar/css/paragridma.css') ?><!--">-->

<!-- Core CSS File. The CSS code needed to make eventCalendar works -->
<link rel="stylesheet" href="<?= base_url('assets/js/eventCalendar/css/eventCalendar.css') ?>">

<!-- Theme CSS file: it makes eventCalendar nicer -->
<link rel="stylesheet" href="<?= base_url('assets/js/eventCalendar/css/eventCalendar_theme_responsive.css') ?>">

<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/datatables/extensions/fixedColumns.bootstrap.min.css') ?>">


<!--clock init-->
<script src="<?= base_url('assets/js/css3clock/js/css3clock.js') ?>"></script>

<!-- Date input -->
<link rel="stylesheet" href="<?= base_url('assets/js/bootstrap-datetimepicker/css/datetimepicker.css') ?>"/>
<script src="<?= base_url('assets/js/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js') ?>"></script>

<script src="<?= base_url('assets/js/eventCalendar/js/moment.js') ?>"></script>
<script src="<?= base_url('assets/js/eventCalendar/js/jquery.eventCalendar.js') ?>"></script>


<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.fixedColumns.min.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>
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
        document.title = 'CORPORATE RH - LMS - Home';

        /*$("#eventCalendarDefault").eventCalendar({
            'eventsjson': '<?= base_url('agenda/ver_agenda') ?>',
            'startWeekOnMonday': false,
            'openEventInNewWindow': true,
            'showDescription': true,
            'monthNames': ['Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho', 'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro'],
            'dayNames': ['Domingo', 'Segunda-Feira', 'Terça-Feira', 'Quarta-Feira', 'Quinta-Feira', 'Sexta-Feira', 'Sábado'],
            'dayNamesShort': ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab'],
            'txt_noEvents': 'Não há eventos para este período',
            'txt_SpecificEvents_prev': '',
            'txt_SpecificEvents_after': ' - Eventos:',
            'txt_next': 'Próximo',
            'txt_prev': 'Anterior',
            'txt_NextEvents': 'VEJA ABAIXO SUAS ATIVIDADES PROGRAMADAS PARA SEREM EXECUTADAS!',
            'txt_GoToEventUrl': 'Ir ao evento',
            'txt_NumAbbrevTh': '',
            'txt_NumAbbrevSt': '',
            'txt_NumAbbrevNd': '',
            'txt_NumAbbrevRd': '',
            'txt_loading': 'Carregando...',
            'jsonDateFormat': 'human'// link to events json
        });*/

        //datetime picker start


        $(".form_datetime-component").datetimepicker({
            'format': 'dd/mm/yyyy   hh:ii',
            'minuteStep': 1,
            'autoclose': true,
            'todayBtn': true,
            'language': 'pt',
            'pickerPosition': 'bottom-left'
        });

        //datetime picker end

        if (<?= !empty($scheduler['atividades']) ? 'true' : 'false'; ?>) {
            $('#modal_scheduler').modal('show');
        }

        table_periodo = $('#table_periodo').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'ordering': false,
            'searching': false,
            'info': false,
            'paging': false,
            'fixedColumns': true,
            'fixedHeader': true,
            'ajax': {
                'url': '<?= site_url('icom/sessoes_libras/listar_periodos') ?>',
                'type': 'POST',
                'data': function (d) {
                    $('#busca [name="profissional"]').val('<?= $this->session->userdata('id') ?>');
                    d.busca = $('#busca').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#busca [name="dia"]').html($(json.days).html());
                    $('#busca [name="cliente[]"]').html($(json.clientes).html());
                    // $('#busca [name="profissional"]').html($(json.profissionais).html());

                    let dataEvento = moment(json.lastDayOfMonth, 'YYYY-MM-DD', 'pt-br');

                    $('#nome_mes_ano').html('<strong>Atendimentos no mês de ' +
                        dataEvento.format('MMMM YYYY').replace(' ', ' de ') + '</strong>');

                    let dataAtual = moment().format('YYYY-MM-DD');
                    let totalDias = dataEvento.date();
                    dataEvento.date(1);

                    for (i = 1; i <= 31; i++) {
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
                            editarEvento(row, date)
                            // if (edicaoEvento === false || mesBloqueado === true) {
                            //     return false;
                            // }
                            // $('#form_substituto [name="id"]').val($(this).data('id'));
                            // $('#form_substituto [name="data_desligamento"]').val($(this).data('desligamento'));
                            // $('#form_substituto [name="id_usuario_sub"]').val($(this).data('id_usuario_sub'));
                            // $('#nome_usuario_desalocado').html(rowData[0][1]);
                            // if ($(this).data('desligamento') !== undefined) {
                            //
                            // } else {
                            //     $('#btnLimparSubstituto').hide();
                            // }
                        });
                    },
                    'className': 'text-center',
                    'targets': 'date-width'
                }
            ]
        });

        table_pagamento = $('#table_pagamento').DataTable({
            'dom': "<'row'<'col-sm-1'l><'#pagamento_totais.col-sm-11'f>>" +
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
                    $('#busca [name="profissional"]').val('<?= $this->session->userdata('id') ?>');
                    d.busca = $('#busca').serialize();
                    d.status = $('#pagamento_status [name="status_financeiro"]').val();
                    // d.status = $('#pagamento_status [name="status"]').val();
                    return d;
                },
                'dataSrc': function (json) {
                    // $('#pagamento_status').html('<div class="dataTables_filter"><label style="font-weight: normal;">Status ' + json.pagamento_status + '</label></div>');
                    $('#pagamento_status  [name="status_financeiro"]').html($(json.pagamento_status).html());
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
                    'visible': false,
                    'targets': [5]
                },

                // {
                //     'className': 'text-center text-nowrap',
                //     'orderable': false,
                //     'searchable': false,
                //     'targets': [-1]
                // }
            ]
        });
    });

    /*$('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr("href")
        if (target === '#controle_pagamentos') {
            $('#busca .atendimentos').hide();
        } else {
            $('#busca .atendimentos').show();
        }
    });*/

    $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
        const target = $(e.target).attr("href")
        if (target === '#controle_pagamentos') {
            $('#pagamento_status').show();
        } else {
            $('#pagamento_status').hide();
        }
    });

    $('#evento_recursivo').on('change', function () {
        if (this.checked) {
            $('#form_evento .add_evento_recursivo').show();
        } else {
            $('#form_evento .add_evento_recursivo').hide();
        }
    });

    function editarEvento(row, date) {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/editarEventoFuncionario') ?>',
            'data': {
                'horario': row,
                'data': date,
                'id_profissional': '<?= $this->session->userdata('id') ?>',
                'id_cliente': $('#busca [name="cliente"]').val()
            },
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_evento')[0].reset();
                $('#form_evento [name="id"]').val('');
                $('#status, #evento_recursivo').trigger('change');
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_evento [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_evento [name="' + key + '"]').val(value);
                    } else {
                        $('#form_evento [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });
                // if (json.status) {
                //     $('#modal_scheduler .btn').prop('disabled', false);
                //     $('#btnSaveScheduler').prop('disabled', true);
                // } else if (json.erro) {
                //     alert(json.erro);
                // }
                $('#id_sessao').val(json.id);
                $('#modal_horario_inicio').html(json.horario_inicio);
                $('#modal_horario_termino').html(json.horario_termino);
                $('#form_evento [name="id_cliente"]').html($(json.dropdown_clientes).html());
                $('#form_evento [name="id_produto"]').html($(json.dropdown_produtos).html());
                $('#modal_dia').html(json.data_evento);
                if (json.id) {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').show();
                    $('#modal_evento .modal-title').text('Editar sessão');
                } else {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').hide();
                    $('#modal_evento .modal-title').text('Adicionar sessão');
                }
                $('#form_data_evento').val(date);
                $('#form_horario_evento').val(row);
                $('#modal_evento').modal('show');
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
                'id_profissional': $('#form_evento [name="id_profissionai_alocado"]').val(),
                'id_cliente': $('#form_evento [name="id_cliente"]').val()
            },
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#status, #evento_recursivo').trigger('change');
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_evento [name="' + key + '"]').is(':checkbox') === false) {
                        $('#form_evento [name="' + key + '"]').val(value);
                    } else {
                        $('#form_evento [name="' + key + '"][value="' + value + '"]').prop('checked', value === '1');
                    }
                });
                $('#id_sessao').val(json.id);
                $('#modal_horario_inicio').html(json.horario_inicio);
                $('#modal_horario_termino').html(json.horario_termino);
                $('#form_evento [name="id_cliente"]').html($(json.dropdown_clientes).html());
                $('#form_evento [name="id_produto"]').html($(json.dropdown_produtos).html());
                $('#modal_dia').html(json.data_evento);
                if (json.id) {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').show();
                    $('#modal_evento .modal-title').text('Editar sessão');
                } else {
                    $('#btnExcluirEvento, #btnExcluirEvento2, #form .notificar_profissional, .update_evento_recursivo').hide();
                    $('#modal_evento .modal-title').text('Adicionar sessão');
                }
                $('#modal_evento').modal('show');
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
                'id_cliente': $('#form_evento [name="id_cliente"]').val(),
                'id_produto': $('#form_evento [name="id_produto"]').val(),
                'codigo_contrato': $('#form_evento [name="codigo_contrato"]').val()
            },
            'beforeSend': function () {
                $('#form_evento [name="id_produto"], #form_evento [name="codigo_contrato"]').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_evento [name="id_produto"]').html($(json.produtos).html());
                    $('#form_evento [name="codigo_contrato"]').html($(json.contratos).html());
                }
            },
            'complete': function () {
                $('#form_evento [name="id_produto"], #form_evento [name="codigo_contrato"]').attr('disabled', false);
            }
        });
    }

    function calcularQtdeHoras() {
        const horario_inicio = moment.duration($('#form_evento [name="horario_inicio"]').val(), 'HH:mm').asSeconds();
        const horario_termino = moment.duration($('#form_evento [name="horario_termino"]').val(), 'HH:mm').asSeconds();
        if (horario_inicio > 0 && horario_termino > 0) {
            const total_horas = parseFloat(((horario_termino - horario_inicio) / 3600).toFixed(4));
            if (total_horas > 0) {
                $('#form_evento [name="qtde_horas"]').val(total_horas.toString().replace('.', ','));
            } else {
                $('#form_evento [name="qtde_horas"]').val('');
            }
        } else {
            $('#form_evento [name="qtde_horas"]').val('');
        }
        calcularValorProduto();
    }


    function calcularValorProduto() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/calcular_valor_produto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_cliente': $('#form_evento [name="id_cliente"]').val(),
                'id_produto': $('#form_evento [name="id_produto"]').val()
            },
            'beforeSend': function () {
                $('#btnCalcularValorProduto, #form_evento .hora, #form_evento [name="valor_desconto"], #form_evento [name="valor_faturamento"]').attr('disabled', true);
                $('#btnCalcularValorProduto').text('Calculando...');
            },
            'success': function (json) {
                if (json.faturamento) {
                    $('#form_evento [name="dupla"]').val(json.dupla);
                    if (json.dupla === '1') {
                        // addProfissional();
                        // $('#form_evento [name="id_depto_prestador_servico[]"]:last').val(9).trigger('change');
                        $('#form_evento [name="id_depto_prestador_servico"]:last').val($('#form_evento [name="id_depto_prestador_servico"]').eq('-2').val()).trigger('change');
                    }
                    const qtde_horas = parseFloat($('#form_evento [name="qtde_horas"]').val().replace('.', '').replace(',', '.'));
                    // const desconto = parseFloat($('#form_evento [name="valor_desconto"]').val().replace('.', '').replace(',', '.'));
                    let valor_faturamento = 0;
                    let valor_pagamento_profissional = 0;
                    if (qtde_horas > 0) {
                        valor_faturamento = json.faturamento * qtde_horas;
                        valor_pagamento_profissional = json.pagamento * qtde_horas;
                        // valor_pagamento_profissional = (json.pagamento ? json.pagamento : json.faturamento) * qtde_horas;
                    }
                    // if (desconto > 0) {
                    //     valor_faturamento -= desconto;
                    // }

                    valor_faturamento = parseFloat(valor_faturamento.toFixed(2));

                    $('#form_evento [name="valor_faturamento"]').val(valor_faturamento.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
                    const valor_faturamento_profissional = parseFloat((valor_faturamento / $('#form_evento .valor_faturamento_profissional').length).toFixed(2));

                    $('#form_evento .valor_faturamento_profissional').val(valor_faturamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
                    $('#form_evento [name="valor_pagamento_profissional"]').val(valor_pagamento_profissional.toLocaleString('pt-BR', {'minimumFractionDigits': 2}));
                } else {
                    $('#form_evento [name="valor_faturamento"], #form_evento .valor_faturamento_profissional, #form_evento [name="valor_pagamento_profissional"]').val('');
                }
            },
            'complete': function () {
                $('#btnCalcularValorProduto, #form_evento .hora, #form_evento [name="valor_desconto"], #form_evento [name="valor_faturamento"]').attr('disabled', false);
                $('#btnCalcularValorProduto').text('Calcular');
            }
        });
    }

    function saveEvento() {
        $.ajax({
            'url': '<?= site_url('icom/sessoes_libras/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_evento').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEvento, #btnSaveEvento2, #btnExcluirEvento, #btnExcluirEvento2').attr('disabled', true);
                $('#btnSaveEvento, #btnSaveEvento2').text('Salvando...');
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_evento').modal('hide');
                    // table_periodo.draw();
                    reloadTable();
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
                'data': {id: $('#form_evento [name="id"]').val()},
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnSaveEvento, #btnSaveEvento2, #btnExcluirEvento, #btnExcluirEvento2').attr('disabled', true);
                    $('#btnExcluirEvento, #btnExcluirEvento2').text('Excluindo...');
                },
                'success': function (json) {
                    if (json.status) {
                        $('#modal_evento').modal('hide');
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

    function salvarScheduler() {
        $('#btnSaveScheduler').prop('disabled', true);
        $.ajax({
            'url': '<?= site_url('home/atualizar_scheduler') ?>',
            'data': {
                'dia': '<?= $scheduler['dia'] ?? '' ?>',
                'semana': '<?= $scheduler['semana'] ?? '' ?>',
                'mes': '<?= $scheduler['mes'] ?? '' ?>'
            },
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_scheduler .btn').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_scheduler .btn').prop('disabled', false);
                    $('#btnSaveScheduler').prop('disabled', true);
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#modal_scheduler .btn').prop('disabled', false);
            }
        });
    }

    function excluirScheduler(group_id) {
        if (confirm('Deseja excluir a atividade?')) {
            $.ajax({
                'url': '<?= site_url('home/excluir_scheduler') ?>',
                'data': {'id': group_id},
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnSaveScheduler').prop('disabled', true);
                    $('#modal_scheduler .btn').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.status) {
                        $('#scheduler_diario_' + group_id).remove();
                        $('#scheduler_mensal_' + group_id).remove();
                        if ($('.scheduler_item').size() === 0) {
                            $('#modal_scheduler').modal('hide');
                        }
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                },
                'complete': function () {
                    $('#btnSaveScheduler').prop('disabled', false);
                    $('#modal_scheduler .btn').prop('disabled', false);
                }
            });
        }
    }


    function insereEvento() {
        $('#modalInserir').modal('show');
    }

    $('#modalInserir').on('shown.bs.modal', function () {
        let date_to = $('#form [name="date_to"]').val();
        $('#form')[0].reset();
        $('#form [name="date_to"]').val(date_to);
        atualizarFiltro();
    });

    $('#modalInserir').on('hide.bs.modal', function () {
        if ($('#alert').html().length > 0) {
            $('#alert').html('');
        }
    });

    $('#form .filtro').on('change', function () {
        atualizarFiltro();
    });


    function atualizarFiltro() {
        let depto = $('#depto').val();
        let area = $('#area').val();
        let id_usuario_referenciado = $('#id_usuario_referenciado').val();

        $.ajax({
            'url': '<?= site_url('agenda/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('select.filtro, #id_usuario_referenciado').prop('disabled', true);
            },
            'data': {
                'depto': depto,
                'area': area,
                'id_usuario_referenciado': id_usuario_referenciado
            },
            'success': function (json) {
                $('#area').html($(json.areas).html());
                $('#id_usuario_referenciado').html($(json.usuarios).html());
            },
            'complete': function () {
                $('select.filtro, #id_usuario_referenciado').prop('disabled', false);
            }
        });
    }


    function salvarEvento() {
        $.ajax({
            'url': '<?= site_url('agenda/inserir') ?>',
            'data': $('#form').serialize(),
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modalInserir').modal('hide');
                    window.location.reload();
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


    function finalizaEvento(id) {
        if (confirm('Tem certeza que deseja finalizar esse evento?')) {
            const aviso = '#alert-function';

            $.ajax({
                'url': '<?= base_url('agenda/finalizar') ?>',
                'data': {'id': id},
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function () {
                    $('html, body').animate({'scrollTop': 0}, 1500);
                    $(aviso).html('<div class="alert alert-info">Carregando...</div>').hide().fadeIn('slow');
                },
                'success': function (json) {
                    $('html, body').animate({'scrollTop': 0}, 1500);
                    if (parseInt(json['retorno'])) {
                        window.location.reload();
                        /*$(aviso).html('<div class="alert alert-success">' + json['aviso'] + '</div>').hide().fadeIn('slow', function () {
                            window.location.reload();
                        });*/
                    } else {
                        $(aviso).html('<div class="alert alert-danger">' + json['aviso'] + '</div>').hide().fadeIn('slow');
                    }
                },
                'error': function () {
                    $(aviso).html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
    }


    function reloadTable() {
        table_periodo.ajax.reload(null, false);
        table_pagamento.ajax.reload(null, false);
    }


    function deletaEvento(id) {
        if (confirm('Tem certeza que deseja excluir esse evento?')) {
            const aviso = '#alert-function';

            $.ajax({
                'url': '<?= base_url('agenda/excluir') ?>',
                'data': {'id': id},
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function () {
                    $('html, body').animate({'scrollTop': 0}, 1500);
                    $(aviso).html('<div class="alert alert-info">Carregando...</div>').hide().fadeIn('slow');
                },
                'success': function (json) {
                    $('html, body').animate({'scrollTop': 0}, 1500);
                    if (parseInt(json['retorno'])) {
                        window.location.reload();
                        /*$(aviso).html('<div class="alert alert-success">' + json['aviso'] + '</div>').hide().fadeIn('slow', function () {
                            window.location.reload();
                        });*/
                    } else {
                        $(aviso).html('<div class="alert alert-danger">' + json['aviso'] + '</div>').hide().fadeIn('slow');
                    }
                },
                'error': function () {
                    $(aviso).html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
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

</script>

<?php
require_once 'end_js.php';
require_once 'end_html.php';
?>
