<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    #table_processing,
    #table_funcionarios_processing,
    #table_cuidadores_processing,
    #table_controle_materiais_processing,
    #table_colaboradores_processing {
        position: fixed;
        font-weight: bold;
        left: 56%;
        color: #c9302c;
        font-size: 16px;
    }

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

    #nome_mes_atual,
    #nome_mes_seguinte {
        text-transform: capitalize;
    }

    #dias_folga .btn,
    #dias_folga_2 .btn {
        padding: 7px 2px;
    }

    #dias_folga .btn-default.active,
    #dias_folga_2 .btn-default.active {
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    #dias_folga .btn-default.active:hover,
    #dias_folga_2 .btn-default.active:hover {
        color: #fff;
        background-color: #0069d9;
        border-color: #0062cc;
    }

    .text-nowrap {
        white-space: nowrap;
    }

    .date-width {
        padding-right: 3px !important;
        padding-left: 3px !important;
        text-align: center;
        vertical-align: middle !important;
        white-space: normal;
    }

    .evento, .desconto_mes, .total_horas_mes {
        border-radius: 1px;
        border-width: 2px !important;
        border-style: outset solid solid outset !important;
    }

    .DTFC_RightWrapper {
        display: none;
    }

    .table_apontamento > tbody > tr > td {
        background-color: #fff;
    }

    .table_apontamento > tbody > tr > td:hover {
        background-color: #e8e8e8;
    }

    .table_apontamento > tbody > tr > td.colaborador-success,
    .table_apontamento > tbody > tr > td.date-width-success {
        color: #fff;
        background-color: #5cb85c !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-success:hover,
    .table_apontamento > tbody > tr > td.date-width-success:hover {
        background-color: #47a447 !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-primary,
    .table_apontamento > tbody > tr > td.date-width-primary {
        color: #fff;
        background-color: #337ab7 !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-primary:hover,
    .table_apontamento > tbody > tr > td.date-width-primary:hover {
        background-color: #23527c;
    }

    .table_apontamento > tbody > tr > td.colaborador-info,
    .table_apontamento > tbody > tr > td.date-width-info {
        color: #fff;
        background-color: #5bc0de !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-info:hover,
    .table_apontamento > tbody > tr > td.date-width-info:hover {
        background-color: #23527c;
    }

    .table_apontamento > tbody > tr > td.date-width-warning {
        /*color: #fff;*/
        background-color: #f0ad4e !important;
    }

    .table_apontamento > tbody > tr > td.date-width-warning:hover {
        background-color: #ed9c28 !important;
    }

    .table_apontamento > tbody > tr > td.date-width-danger {
        color: #fff;
        background-color: #d9534f !important;
    }

    .table_apontamento > tbody > tr > td.date-width-danger:hover {
        background-color: #d2322d !important;
    }

    #insumos .table tr td:first-child, insumos .table tr td:last-child {
        width: 50%;
    }

    .chart {
        align-content: center;
        display: flex;
        justify-content: center;
    }

    #tab_avaliacoes2 fieldset div.row {
        display: flex;
        align-items: flex-end !important;
    }

    #tab_avaliacoes2 fieldset label {
        word-wrap: break-word;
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
                    <li class="active">ICOM - Apontamentos Diários</li>
                    <?php $this->load->view('modal_processos', ['url' => 'icom/apontamento']); ?>
                </ol>
                <div class="row">
                    <div class="col-md-6">
                        <div class="btn-group">
                            <button type="button" class="btn btn-success dropdown-toggle" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                <i class="glyphicon glyphicon-list-alt"></i> Gerenciar <span
                                        class="caret"></span>
                            </button>
                            <ul class="dropdown-menu">
                                <?php if ($this->session->userdata('nivel') != 11): ?>
                                    <li><a href="<?= site_url('icom/colaboradores'); ?>"><i
                                                    class="glyphicon glyphicon-list text-primary"></i> Colaboradores</a>
                                    </li>
                                <?php endif; ?>
                                <li><a href="<?= site_url('icom/contratos'); ?>"><i
                                                class="glyphicon glyphicon-list text-primary"></i> Contratos</a>
                                </li>
                                <li><a href="javascript:void(0)" onclick="editPosto();"><i
                                                class="glyphicon glyphicon-list text-primary"></i> Postos</a>
                                </li>
                                <li role="separator" class="divider"></li>
                                <li><a href="javascript:;" onclick="iniciarMes();"><i
                                                class="glyphicon glyphicon-plus text-info"></i> Iniciar
                                        mês</a></li>
                                <li><a href="javascript:;" onclick="limparMes();"><i
                                                class="glyphicon glyphicon-minus text-danger"></i> Limpar
                                        mês</a>
                                </li>
                                <li><a href="javascript:void(0)" onclick="prepararNovoAlocado();"><i
                                                class="glyphicon glyphicon-plus text-info"></i> Alocar novo(s)
                                        colaborador(es)</a>
                                </li>
                                <!--								<li><a href="eventos"><i class="glyphicon glyphicon-list-alt text-primary"></i>-->
                                <!--										Relatório de eventos</a></li>-->
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 right">
                        <p class="bg-info text-info" style="padding: 5px;">
                            <button type="button" style="float: right; margin: 12px 8px 0;" title="Pesquisa avançada"
                                    class="btn btn-info btn-sm" data-toggle="modal" data-target="#modal_filtro">
                                <i class="glyphicon glyphicon-filter"></i> <span class="hidden-xs">Filtrar</span>
                            </button>
                            <span>
                                <small>&emsp;<strong>Departamento:</strong> <span
                                            id="alerta_depto"><?= empty($depto_atual) ? 'Todos' : $deptos[$depto_atual] ?></span></small><br>
                                <small>&emsp;<strong>Área:</strong> <span
                                            id="alerta_area"><?= empty($area_atual) ? 'Todos' : $areas[$area_atual] ?></span></small><br>
                                <small>&emsp;<strong>Setor:</strong> <span
                                            id="alerta_setor"><?= empty($setor_atual) ? 'Todos' : $setores[$setor_atual] ?></span></small><br>
                                </span>
                        </p>
                    </div>
                </div>

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= $meses[date('m')] . ' ' . date('Y') ?></span>
                        <div style="float:right; margin-top: -0.5%;">
                            <button type="button" id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
                                    onclick="mesAnterior()">
                                <i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opções do mês <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <!--<li><a href="javascript:void(0);" onclick="add_mes()"><i
                                                    class="glyphicon glyphicon-import text-success"></i> Alocar
                                            mês</a></li>
                                    <li><a href="javascript:void(0);" onclick="excluir_mes()"><i
                                                    class="glyphicon glyphicon-erase text-danger"></i> Limpar
                                            mês</a></li>
                                    <li><a href="#" data-toggle="modal" data-target="#modal_colaborador"><i
                                                    class="glyphicon glyphicon-plus text-info"></i> Alocar
                                            novo colaborador</a></li>-->
                                    <li><a href="javascript:void(0)" onclick="relatorioFeedbackMensal();"><i
                                                    class="glyphicon glyphicon-list text-info"></i>
                                            Relatório de Feedback</a></li>
                                    <!--<li><a href="javascript:void(0)" onclick="mapaCarregamentoDeOS();"><i
                                                class="glyphicon glyphicon-list text-info"></i>
                                            Rel. Mapa de Carregamento de O.S.</a></li>
                                    <li><a href="javascript:void(0)" onclick="medicao();"><i
                                                class="glyphicon glyphicon-list text-info"></i> Relatório de
                                            Medição Mensal</a></li>
                                    <li><a href="javascript:void(0)" onclick="pagamentoPrestadores();"><i
                                                class="glyphicon glyphicon-list text-info"></i> Relatório
                                            consolidado de Pagamento</a></li>
                                    <li><a href="javascript:void(0)" onclick="faturamentoConsolidado();"><i
                                                class="glyphicon glyphicon-list text-info"></i> Relatório
                                            consolidado de Faturamento</a></li>-->
                                </ul>
                            </div>
                            <button type="button" title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
                                    onclick="mesSeguinte()">
                                <span class="hidden-xs hidden-sm">Mês seguinte</span> <i
                                        class="glyphicon glyphicon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist">
                            <!--<li role="presentation" style="font-size: 13px; font-weight: bolder" class="active"><a
                                    href="#apontamento" aria-controls="apontamento" role="tab"
                                    data-toggle="tab">Mapa de Colaboradores</a></li>-->
                            <!--<li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#totalizacao" aria-controls="totalizacao" role="tab"
                                        data-toggle="tab">Totalização/Fechamento</a></li>-->
                            <!--<li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#avaliacao_performance" aria-controls="colaboradores" role="tab"
                                        data-toggle="tab">Avaliação Performance/Monitoria</a></li>-->
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#avaliacao_performance_2" aria-controls="colaboradores2" role="tab"
                                        data-toggle="tab">Avaliação de Desempenho</a></li>
                        </ul>

                        <div class="tab-content" style="border: 1px solid #ddd; border-top-width: 0;">
                            <div role="tabpanel" class="tab-pane" id="apontamento">
                                <br>
                                <div class="row from-inline" style="margin: 0 2px;">
                                    <div class="col-sm-4">
                                        <label class="control-label">Supervisor(a):</label>
                                        <?= form_dropdown('', $supervisores, '', 'id="supervisor" class="form-control input-sm" onchange="table.ajax.reload();"'); ?>
                                    </div>
                                    <div class="col-sm-8">
                                        <br>
                                        <!--<button type="button" class="btn btn-sm btn-info"
												onclick="prepararEventosFaltas();"><i
													class="glyphicon glyphicon-plus"></i> Verificar faltas
										</button>-->
                                        <!--<button type="button" class="btn btn-sm btn-info"
												onclick="visualizarApontamentoWeb();"><i
													class="glyphicon glyphicon-list"></i> Apontamentos
										</button>-->
                                        <!--<button type="button" class="btn btn-sm btn-info"
                                                onclick="visualizarApontamentoWeb2();"><i
                                                    class="glyphicon glyphicon-list"></i> Apontamentos
                                        </button>-->
                                        <!--<button type="button" title="Mostrar legenda de eventos" data-toggle="modal"
                                                data-target="#modal_legenda" class="btn btn-default btn-sm"><i
                                                    class="glyphicon glyphicon-exclamation-sign"></i> Mostrar legenda de
                                            eventos
                                        </button>-->
                                    </div>
                                </div>
                                <table id="table"
                                       class="table table-hover table-striped table_apontamento table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th colspan="2" class="warning text-center">Colaborador(a)</th>
                                        <th rowspan="2" class="warning">Horario</th>
                                        <th rowspan="2" class="warning">Regime<br>contratação</th>
                                        <th rowspan="2" class="warning">Banco<br>horas</th>
                                        <th rowspan="2" class="warning">Desc.<br>folha</th>
                                        <td colspan="31" class="date-width" id="dias"><strong>Dias</strong></td>
                                    </tr>
                                    <tr>
                                        <th class="warning" style="padding-right: 5px;">Ação</th>
                                        <th class="warning">Nome</th>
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
                                <br>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="totalizacao">
                                <br>
                                <div class="row from-inline" style="margin: 0 2px;">
                                    <div class="col-sm-5">
                                        <label class="control-label">Colaborador(a):</label>
                                        <?= form_dropdown('', ['' => 'Todos'], '', 'id="colaborador" class="form-control input-sm" onchange="table_totalizacao.ajax.reload();"'); ?>
                                    </div>
                                    <div class="col-sm-7 text-right">
                                        <br>
                                        <?php if ($this->session->userdata('tipo') != 'funcionario' or in_array($this->session->userdata('nivel'), [1, 4, 7, 8, 9, 10, 16, 18])): ?>
                                            <button type="button" class="btn btn-sm btn-info"
                                                    onclick="editPagamentoPrestadores();"><i
                                                        class="glyphicon glyphicon-list-alt"></i> Pagamento prestadores
                                            </button>
                                        <?php endif; ?>
                                        <button type="button" class="btn btn-sm btn-info"
                                                id="pdfTotalizacao"
                                                onclick="imprimirTotalizacao();"><i
                                                    class="glyphicon glyphicon-print"></i> Imprimir
                                        </button>
                                    </div>
                                </div>
                                <table id="table_totalizacao"
                                       class="table table-hover table-striped table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="warning">Nome colaborador</th>
                                        <th colspan="3" class="text-center">Horarios</th>
                                        <th colspan="5" class="text-center">Saldo mensal</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center">Entrada</th>
                                        <th class="text-center">Saída</th>
                                        <th class="text-center">Banco horas</th>
                                        <th class="text-center">Positivo</th>
                                        <th class="text-center">Negativo</th>
                                        <th class="text-center">Total</th>
                                        <th class="text-center">Desconto em folha</th>
                                        <th class="text-center">Hora extra</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <br>
                            </div>

                            <!--<div role="tabpanel" class="tab-pane" id="avaliacao_performance">
                                <br>
                                <div class="row from-inline" style="margin: 0 2px;">
                                    <div class="col-sm-5">
                                        <label class="control-label">Supervisor(a):</label>
                                        <?php /*echo form_dropdown('', $supervisores, '', 'id="supervisor_av" class="form-control input-sm" onchange="table_avaliacao_performance.ajax.reload();"'); */ ?>
                                    </div>
                                    <div class="col-sm-5" id="status_av">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status_av" value="1"
                                                       onchange="table_avaliacao_performance.ajax.reload();" checked>Apresentar
                                                somente ativos</label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status_av" value=""
                                                       onchange="table_avaliacao_performance.ajax.reload();">Apresentar
                                                todos</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 text-right">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info" id="pdfAvaliacaoPerformance"
                                                onclick="imprimirAvaliacaoPerformance();"><i
                                                    class="glyphicon glyphicon-print"></i> Imprimir
                                        </button>
                                    </div>
                                </div>
                                <table id="table_avaliacao_performance"
                                       class="table table-hover table-striped table_apontamento table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th colspan="2" class="warning">Intérpretes</th>
                                        <th colspan="2" class="warning text-center">Profissionalismo</th>
                                        <th colspan="5" class="warning text-center">Atendimento</th>
                                        <th colspan="5" class="warning text-center">Aspectos técnicos</th>
                                        <th rowspan="2" class="warning text-center" style="vertical-align: middle;">
                                            Média
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="warning">Nome</th>
                                        <th class="warning">Ações</th>
                                        <th class="warning">Compromet.</th>
                                        <th class="warning">Pontualidade</th>
                                        <th class="warning">Script</th>
                                        <th class="warning">Simpatia</th>
                                        <th class="warning">Empatia</th>
                                        <th class="warning">Postura</th>
                                        <th class="warning">Ferramenta</th>
                                        <th class="warning">Tradutório</th>
                                        <th class="warning">Linguístico</th>
                                        <th class="warning">Neutralidade</th>
                                        <th class="warning">Discrição</th>
                                        <th class="warning">Fidelidade</th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="warning text-nowrap">Igual ou abaixo da média (%)</th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="warning text-nowrap">Acima da média (%)</th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="2" class="warning">Média</th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                        <th class="active"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <br>
                            </div>-->

                            <div role="tabpanel" class="tab-pane active" id="avaliacao_performance_2">
                                <br>
                                <div class="row from-inline" style="margin: 0 2px;">
                                    <div class="col-sm-5">
                                        <label class="control-label">Supervisor(a):</label>
                                        <?= form_dropdown('', $supervisores, '', 'id="supervisor_av2" class="form-control input-sm" onchange="table_avaliacao_performance_2.ajax.reload();"'); ?>
                                    </div>
                                    <!--<div class="col-sm-1" id="coluna_2">
                                        <div class="checkbox">
                                            <label><input type="checkbox" id="avaliacao_performance_cp" value="3"
                                                          onchange="toggleVis3();">CP</label>
                                        </div>
                                        <div class="checkbox">
                                            <label><input type="checkbox" id="avaliacao_performance_mq" value="6"
                                                          onchange="toggleVis3();">MQ</label>
                                        </div>
                                        <div class="checkbox">
                                            <label><input type="checkbox" id="avaliacao_performance_dq" value="17"
                                                          onchange="toggleVis3();">DQ</label>
                                        </div>
                                    </div>-->
                                    <div class="col-sm-4" id="status_av2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status_av" value="1,3"
                                                       onchange="table_avaliacao_performance_2.ajax.reload();" checked>Apresentar
                                                ativos + em experiência</label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status_av" value="1"
                                                       onchange="table_avaliacao_performance_2.ajax.reload();">Apresentar
                                                somente ativos</label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="status_av" value=""
                                                       onchange="table_avaliacao_performance_2.ajax.reload();">Apresentar
                                                todos</label>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 text-right">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info" id="pdfAvaliacaoPerformance2"
                                                onclick="imprimirAvaliacaoPerformance2();"><i
                                                    class="glyphicon glyphicon-print"></i> Imprimir
                                        </button>
                                        <br>
                                        <br>
                                        <button type="button" class="btn btn-sm btn-success" id="btnSaveMediaMensal"
                                                onclick="salvarMediaMensal();">Salvar média mensal
                                        </button>
                                    </div>
                                </div>
                                <table id="table_avaliacao_performance_2"
                                       class="table table-hover table-striped table_apontamento table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th rowspan="5" class="warning">Ações</th>
                                        <th colspan="12" class="warning">Intérpretes</th>
                                    </tr>
                                    <tr>
                                        <th class="warning">Nome</th>
                                        <th class="warning text-center">TOTAL</th>
                                        <th class="warning text-center" title="Comportamental">CP</th>
                                        <th class="warning text-center" title="Qualidade">QL</th>
                                        <th class="warning text-center" title="Infraestrutura">IF</th>
                                        <th class="warning text-center" title="Tempo de pausa excedente">Tpe</th>
                                        <th class="warning text-center" title="Taxa de ocupação">Txocp</th>
                                        <th class="warning text-center" title="Tempo de atendimento">TAte</th>
                                        <th class="warning text-center" title="Quantidade de elogios">Qtdelo</th>
                                        <th class="warning text-center" title="Quantidade de reclamações">Qtdrcl</th>
                                        <th class="warning text-center" title="Modalidade (online/presencial)">Mod</th>
                                        <th class="warning text-center" title="Tempo de atraso">TAtrz</th>
                                    </tr>
                                    <tr>
                                        <th class="warning">Porcentagem de colaboradores com desempenho igual ou abaixo
                                            da média
                                        </th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                    </tr>
                                    <tr>
                                        <th class="warning">Porcentagem de colaboradores com desempenho superior à
                                            média
                                        </th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                    </tr>
                                    <tr>
                                        <th class="warning">Média</th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                        <th class="active text-center"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                                <br>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_filtro" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Pesquisa avançada</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id_empresa" value="<?= $id_empresa ?>">
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="control-label">Filtrar por departamento</label>
                                    <?= form_dropdown('id_depto', $deptos, $depto_atual, 'onchange="filtrarAlocacao()" class="form-control input-sm"'); ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label">Filtrar por área</label>
                                    <?= form_dropdown('id_area', $areas, $area_atual, 'onchange="filtrarAlocacao();" class="form-control input-sm"'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="control-label">Filtrar por setor</label>
                                    <?= form_dropdown('id_setor', $setores, $setor_atual, 'class="form-control input-sm"'); ?>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Mês</label>
                                    <?= form_dropdown('mes', $meses, date('m'), 'class="form-control input-sm"'); ?>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Ano</label>
                                    <input name="ano" type="number" value="<?= date('Y') ?>" size="4"
                                           class="form-control input-sm" placeholder="aaaa">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveFiltro" onclick="filtrar()" class="btn btn-info"
                                data-dismiss="modal">OK
                        </button>
                        <button type="button" id="limpar" class="btn btn-default">Limpar filtros</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Relatório de eventos</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_alocado"/>
                            <input type="hidden" value="" name="data"/>
                            <input type="hidden" value="" name="modo_acesso"/>
                            <div class="row form-group">
                                <label class="control-label col-md-2"><strong>Colaborador(a):<br>Data:</strong></label>
                                <div class="col-md-6">
                                    <p id="colaborador_data" class="form-control-static"></p>
                                </div>
                                <div class="col-sm-4 text-right text-nowrap">
                                    <button type="button" class="btn btn-success" id="btnSaveEvento"
                                            onclick="saveEvento();"> Salvar
                                    </button>
                                    <!--<button type="button" class="btn btn-danger" id="btnLimparEvento"
											onclick="deleteEvento('M');"> Excluir
									</button>-->
                                    <div class="btn-group" id="btnLimparEvento">
                                        <button type="button" class="btn btn-danger dropdown-toggle"
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            Excluir <span class="caret"></span>
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li><a href="javascript:void(0);" onclick="deleteEvento('M','E');">Excluir
                                                    somente entrada</a>
                                            </li>
                                            <li><a href="javascript:void(0);" onclick="deleteEvento('M','S');">Excluir
                                                    somente saída</a>
                                            </li>
                                            <li><a href="javascript:void(0);" onclick="deleteEvento('M');">Excluir
                                                    ambos</a></li>
                                        </ul>
                                    </div>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <h5>Dias alvo do evento</h5>
                            <div class="row">
                                <div class="col-sm-6">
                                    <label id="nome_mes_atual" class="control-label">Mês atual</label>
                                    <div id="dias_folga" class="btn-group btn-group-sm" data-toggle="buttons">
                                        <label class="btn btn-default active">
                                            <input type="checkbox" name="dias[]" value="01"> 01
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="02"> 02
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="03"> 03
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="04"> 04
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="05"> 05
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="06"> 06
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="07"> 07
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="08"> 08
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="09"> 09
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="10"> 10
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="11"> 11
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="12"> 12
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="13"> 13
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="14"> 14
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="15"> 15
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="16"> 16
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="17"> 17
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="18"> 18
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="19"> 19
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="20"> 20
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="21"> 21
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="22"> 22
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="23"> 23
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="24"> 24
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="25"> 25
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="26"> 26
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="27"> 27
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="28"> 28
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="29"> 29
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="30"> 30
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias[]" value="31"> 31
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label id="nome_mes_seguinte" class="control-label">Mês seguinte</label>
                                    <div id="dias_folga_2" class="btn-group btn-group-sm" data-toggle="buttons">
                                        <label class="btn btn-default active">
                                            <input type="checkbox" name="dias_2[]" value="01"> 01
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="02"> 02
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="03"> 03
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="04"> 04
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="05"> 05
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="06"> 06
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="07"> 07
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="08"> 08
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="09"> 09
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="10"> 10
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="11"> 11
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="12"> 12
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="13"> 13
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="14"> 14
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="15"> 15
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="16"> 16
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="17"> 17
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="18"> 18
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="19"> 19
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="20"> 20
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="21"> 21
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="22"> 22
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="23"> 23
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="24"> 24
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="25"> 25
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="26"> 26
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="27"> 27
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="28"> 28
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="29"> 29
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="30"> 30
                                        </label>
                                        <label class="btn btn-default">
                                            <input type="checkbox" name="dias_2[]" value="31"> 31
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col col-md-8 col-md-offset-2">
                                    <input type="hidden" name="horario_especial" value="">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" id="folga" name="folga" value="1"> Folga
                                    </label>
                                    <!--<label class="checkbox-inline">
										<input type="checkbox" id="horario_especial" name="horario_especial"
											   value="1"> Horário especial
									</label>-->
                                    <label class="checkbox-inline">
                                        <input type="checkbox" id="horario_fracionado" name="horario_fracionado"
                                               value="1"> Horário fracionado
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Tipo de evento <span
                                            class="text-primary">*</span></label>
                                <div class="col col-md-10">
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo_evento" value="FO"> Folga
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo_evento" value="HF"> Horário fracionado
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo_evento" value="FR"> Férias
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo_evento" value="DL"> Desligamento
                                    </label>
                                    <label class="radio-inline" style="display:none;">
                                        <input type="radio" name="tipo_evento" value="HE"> Horário especial
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Horário entrada M</label>
                                <div class="col-md-1">
                                    <input name="horario_entrada_especial" type="text" value=""
                                           class="form-control text-center hora horario_especial" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Horário saída M</label>
                                <div class="col-md-1">
                                    <input name="horario_saida_especial" type="text" value=""
                                           class="form-control text-center hora horario_especial" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Qtde. horas/dia M</label>
                                <div class="col-md-1">
                                    <input name="qtde_horas_diarias" type="text" value=""
                                           class="form-control text-center hora horario_especial" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2 text-nowrap">Qtde. minutos folga M</label>
                                <div class="col-md-1">
                                    <input name="qtde_minutos_folga" type="text" value=""
                                           class="form-control text-center hora horario_especial" placeholder="hh:mm">
                                </div>
                            </div>

                            <br>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Outros eventos <span
                                            class="text-primary">*</span></label>
                                <div class="col col-md-3">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="PN" checked>
                                            Presença normal
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="FJ">
                                            Falta com atestado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="FN">
                                            Falta sem atestado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="FC">
                                            Falta a compensar
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="FA">
                                            Falta abonada
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="BH">
                                            Compensação (horas)
                                        </label>
                                    </div>
                                </div>
                                <div class="col col-md-3">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="AJ">
                                            Atraso com atestado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="AS">
                                            Atraso sem atestado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="AC">
                                            Atraso/saída antecipada a compensar
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="SJ">
                                            Saída antec. com atestado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="SN">
                                            Saída antecipada sem atestado
                                        </label>
                                    </div>
                                </div>
                                <div class="col col-md-4">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="CO">
                                            Compensação (dia)
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="EA">
                                            Entrada antecipada
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="SP">
                                            Saída pós-horário
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_evento" value="EX">
                                            Hora extra (acréscimo em folha)
                                        </label>
                                    </div>
                                    <input name="credito_folha" type="text" value="" style="width:127px"
                                           class="form-control text-center banco_horas" placeholder="hh:mm">
                                </div>
                            </div>
                            <br>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Horário entrada M</label>
                                <div class="col-md-1">
                                    <input name="horario_entrada" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Banco de horas de entrada M</label>
                                <div class="col-md-1">
                                    <input name="saldo_banco_horas" type="text" value=""
                                           class="form-control text-center banco_horas" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Desconto em folha entrada M</label>
                                <div class="col-md-1">
                                    <input name="desconto_folha" type="text" value=""
                                           class="form-control text-center banco_horas" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Horário saída M</label>
                                <div class="col-md-1">
                                    <input name="horario_saida" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Banco de horas de saída M</label>
                                <div class="col-md-1">
                                    <input name="saida_banco_horas" type="text" value=""
                                           class="form-control text-center banco_horas" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Desconto em folha saída M</label>
                                <div class="col-md-1">
                                    <input name="desconto_folha_saida" type="text" value=""
                                           class="form-control text-center banco_horas" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Horário saída intervalo M</label>
                                <div class="col-md-1">
                                    <input name="horario_intervalo" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-2">Horário retorno intervalo M</label>
                                <div class="col-md-1">
                                    <input name="horario_retorno" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                            </div>
                            <!--<div class="row form-group">
                                <label class="control-label col-md-2">Hora extra</label>
                                <div class="col-md-2">
                                    <input name="credito_folha" type="text" value=""
                                           class="form-control text-center banco_horas" placeholder="hh:mm">
                                </div>
                            </div>-->
                            <div class="row form-group">
                                <label class="control-label col-md-2">Observações</label>
                                <div class="col-md-8">
                                        <textarea name="observacoes" class="form-control"
                                                  rows="3"></textarea>
                                </div>
                            </div>

                            <div id="campos_horario_fracionado" style="display:none;">
                                <hr>
                                <div class="row">
                                    <div class="col-sm-12 text-right">
                                        <button type="button" class="btn btn-success" id="btnSaveEvento2"
                                                onclick="saveEvento();"> Salvar
                                        </button>
                                        <!--<button type="button" class="btn btn-success" id="btnLimparEvento2"
												onclick="deleteEvento('M');"> Excluir
										</button>-->
                                        <div class="btn-group" id="btnLimparEvento2">
                                            <button type="button" class="btn btn-danger dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Excluir <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="javascript:void(0);" onclick="deleteEvento('T','E');">Excluir
                                                        somente entrada</a>
                                                </li>
                                                <li><a href="javascript:void(0);" onclick="deleteEvento('T','S');">Excluir
                                                        somente saída</a>
                                                </li>
                                                <!--<li><a href="javascript:void(0);" onclick="deleteEvento('T');">Excluir
														ambos</a></li>-->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <label class="control-label col-md-2">Horário entrada T</label>
                                    <div class="col-md-1">
                                        <input name="horario_entrada_especial_2" type="text" value=""
                                               class="form-control text-center hora horario_especial_2"
                                               placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Horário saída T</label>
                                    <div class="col-md-1">
                                        <input name="horario_saida_especial_2" type="text" value=""
                                               class="form-control text-center hora horario_especial_2"
                                               placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Qtde. horas/dia T</label>
                                    <div class="col-md-1">
                                        <input name="qtde_horas_diarias_2" type="text" value=""
                                               class="form-control text-center hora horario_especial_2"
                                               placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Qtde. minutos folga T</label>
                                    <div class="col-md-1">
                                        <input name="qtde_minutos_folga_2" type="text" value=""
                                               class="form-control text-center hora horario_especial_2"
                                               placeholder="hh:mm">
                                    </div>
                                </div>


                                <br>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Outros eventos (fracionado)<span
                                                class="text-primary">*</span></label>
                                    <div class="col col-md-3">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="PN" checked>
                                                Presença normal T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="FJ">
                                                Falta com atestado T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="FN">
                                                Falta sem atestado T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="FC">
                                                Falta a compensar T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="FA">
                                                Falta abonada T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="BH">
                                                Compensação T (horas)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col col-md-3">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="AJ">
                                                Atraso com atestado T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="AS">
                                                Atraso sem atestado T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="AC">
                                                Atraso/saída antecipada a compensar T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="SJ">
                                                Saída antec. com atestado T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="SN">
                                                Saída antecipada sem atestado T
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col col-md-4">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="CO">
                                                Compensação T (dia)
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="EA">
                                                Entrada antecipada T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="SP">
                                                Saída pós-horário T
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_2" value="EX">
                                                Hora extra T (acréscimo em folha)
                                            </label>
                                        </div>
                                        <input name="credito_folha_2" type="text" value="" style="width:127px"
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                </div>
                                <br>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário entrada T</label>
                                    <div class="col-md-1">
                                        <input name="horario_entrada_2" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Banco de horas de entrada T</label>
                                    <div class="col-md-1">
                                        <input name="saldo_banco_horas_2" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Desconto em folha entrada T</label>
                                    <div class="col-md-1">
                                        <input name="desconto_folha_2" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário saída T</label>
                                    <div class="col-md-1">
                                        <input name="horario_saida_2" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Banco de horas de saída T</label>
                                    <div class="col-md-1">
                                        <input name="saida_banco_horas_2" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Desconto em folha saída T</label>
                                    <div class="col-md-1">
                                        <input name="desconto_folha_saida_2" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário saída intervalo T</label>
                                    <div class="col-md-1">
                                        <input name="horario_intervalo_2" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Horário retorno intervalo T</label>
                                    <div class="col-md-1">
                                        <input name="horario_retorno_2" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                </div>
                                <!--<div class="row form-group">
									<label class="control-label col-md-2">Hora extra T</label>
									<div class="col-md-2">
										<input name="credito_folha_2" type="text" value=""
											   class="form-control text-center banco_horas" placeholder="hh:mm">
									</div>
								</div>-->
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Observações T</label>
                                    <div class="col-md-8">
                                        <textarea name="observacoes_2" class="form-control"
                                                  rows="3"></textarea>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-sm-12 text-right">
                                        <button type="button" class="btn btn-success" id="btnSaveEvento3"
                                                onclick="saveEvento();"> Salvar
                                        </button>
                                        <!--<button type="button" class="btn btn-danger" id="btnLimparEvento3"
												onclick="deleteEvento('M');"> Excluir
										</button>-->
                                        <div class="btn-group" id="btnLimparEvento3">
                                            <button type="button" class="btn btn-danger dropdown-toggle"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Excluir <span class="caret"></span>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a href="javascript:void(0);" onclick="deleteEvento('N','E');">Excluir
                                                        somente entrada</a>
                                                </li>
                                                <li><a href="javascript:void(0);" onclick="deleteEvento('N','S');">Excluir
                                                        somente saída</a>
                                                </li>
                                                <!--<li><a href="javascript:void(0);" onclick="deleteEvento('N');">Excluir
														ambos</a></li>-->
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <label class="control-label col-md-2">Horário entrada N</label>
                                    <div class="col-md-1">
                                        <input name="horario_entrada_especial_3" type="text" value=""
                                               class="form-control text-center hora horario_especial_3"
                                               placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Horário saída N</label>
                                    <div class="col-md-1">
                                        <input name="horario_saida_especial_3" type="text" value=""
                                               class="form-control text-center hora horario_especial_3"
                                               placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Qtde. horas/dia N</label>
                                    <div class="col-md-1">
                                        <input name="qtde_horas_diarias_3" type="text" value=""
                                               class="form-control text-center hora horario_especial_3"
                                               placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Qtde. minutos folga N</label>
                                    <div class="col-md-1">
                                        <input name="qtde_minutos_folga_3" type="text" value=""
                                               class="form-control text-center hora horario_especial_3"
                                               placeholder="hh:mm">
                                    </div>
                                </div>


                                <br>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Outros eventos (fracionado)<span
                                                class="text-primary">*</span></label>
                                    <div class="col col-md-3">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="PN" checked>
                                                Presença normal N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="FJ">
                                                Falta com atestado N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="FN">
                                                Falta sem atestado N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="FC">
                                                Falta a compensar N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="FA">
                                                Falta abonada N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="BH">
                                                Compensação N (horas)
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col col-md-3">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="AJ">
                                                Atraso com atestado N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="AS">
                                                Atraso sem atestado N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="AC">
                                                Atraso/saída antecipada a compensar N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="SJ">
                                                Saída antec. com atestado N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="SN">
                                                Saída antecipada sem atestado N
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col col-md-4">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="CO">
                                                Compensação N (dia)
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="EA">
                                                Entrada antecipada N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="SP">
                                                Saída pós-horário N
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="tipo_evento_3" value="EX">
                                                Hora extra N (acréscimo em folha)
                                            </label>
                                        </div>
                                        <input name="credito_folha_3" type="text" value="" style="width:127px"
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                </div>
                                <br>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário entrada N</label>
                                    <div class="col-md-1">
                                        <input name="horario_entrada_3" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Banco de horas de entrada N</label>
                                    <div class="col-md-1">
                                        <input name="saldo_banco_horas_3" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Desconto em folha entrada N</label>
                                    <div class="col-md-1">
                                        <input name="desconto_folha_3" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário saída N</label>
                                    <div class="col-md-1">
                                        <input name="horario_saida_3" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Banco de horas de saída N</label>
                                    <div class="col-md-1">
                                        <input name="saida_banco_horas_3" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Desconto em folha saída N</label>
                                    <div class="col-md-1">
                                        <input name="desconto_folha_saida_3" type="text" value=""
                                               class="form-control text-center banco_horas" placeholder="hh:mm">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário saída intervalo N</label>
                                    <div class="col-md-1">
                                        <input name="horario_intervalo_3" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                    <label class="control-label col-md-2">Horário retorno intervalo N</label>
                                    <div class="col-md-1">
                                        <input name="horario_retorno_3" type="text" value=""
                                               class="form-control text-center hora" placeholder="hh:mm">
                                    </div>
                                </div>
                                <!--<div class="row form-group">
									<label class="control-label col-md-2">Hora extra N</label>
									<div class="col-md-2">
										<input name="credito_folha_3" type="text" value=""
											   class="form-control text-center banco_horas" placeholder="hh:mm">
									</div>
								</div>-->
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Observações N</label>
                                    <div class="col-md-8">
                                        <textarea name="observacoes_3" class="form-control"
                                                  rows="3"></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_eventos_faltas" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Verificar faltas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_eventos_faltas" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id_alocacao"/>
                            <div class="row form-group">
                                <label class="control-label col-md-4">Dia</label>
                                <div class="col-md-4">
                                    <select name="dia" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveEventosFaltas"
                                onclick="saveEventosFaltas();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_avaliado" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Avaliação de performance</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_avaliado" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_alocacao"/>
                            <input type="hidden" value="" name="id_usuario"/>
                            <div class="row form-group">
                                <label
                                        class="control-label col-md-2"><strong>Colaborador(a):<br>Mês/ano:</strong></label>
                                <div class="col-md-7">
                                    <p id="form_avaliado_dados" class="form-control-static"></p>
                                </div>
                                <div class="col-sm-3 text-right text-nowrap">
                                    <button type="button" class="btn btn-success" id="btnSaveAvaliado"
                                            onclick="saveAlocado();"> Salvar
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-2"><strong>Legenda:</strong></label>
                                <div class="col-md-9">
                                    <p class="form-control-static"><?= $nivel_performance; ?>.</p>
                                </div>
                            </div>
                            <br>
                            <div class="row form-group">
                                <div class="col-md-2 col-md-offset-1">
                                    <label class="control-label">Comprometimento</label>
                                    <select name="comprometimento" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Simpatia</label>
                                    <select name="simpatia" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Script</label>
                                    <select name="script" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Pontualidade</label>
                                    <select name="pontualidade" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Empatia</label>
                                    <select name="empatia" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-2 col-md-offset-1">
                                    <label class="control-label">Postura</label>
                                    <select name="postura" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Ferramenta</label>
                                    <select name="ferramenta" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Tradutório</label>
                                    <select name="tradutorio" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Linguístico</label>
                                    <select name="linguistico" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Neutralidade</label>
                                    <select name="neutralidade" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-2 col-md-offset-1">
                                    <label class="control-label">Discrição</label>
                                    <select name="discricao" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Fidelidade</label>
                                    <select name="fidelidade" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Extra 1</label>
                                    <select name="extra_1" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Extra 2</label>
                                    <select name="extra_2" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Extra 3</label>
                                    <select name="extra_3" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                    </select>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <div class="col-sm-8 col-sm-offset-3">
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo_feedback" id="feedback_novo1" value="0" checked>
                                        Novo feedback
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo_feedback" id="feedback_existente1" value="1">
                                        Ver/editar feedbacks existentes
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group feedback_novo">
                                <label class="control-label col-md-3">Colaborador(a) orientador(a)</label>
                                <div class="col-md-5">
                                    <input type="text" name="nome_usuario_orientador" class="form-control feedback">
                                </div>
                                <label class="control-label col-md-1">Data</label>
                                <div class="col-md-2">
                                    <input type="text" name="data_feedback"
                                           class="form-control text-center data feedback"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group feedback_existente" style="display: none;">
                                <label class="control-label col-md-3">Colaborador(a) orientador(a)</label>
                                <div class="col-md-8">
                                    <select name="id_feedback" class="form-control feedback"
                                            onchange="selecionarFeedbackAvaliado(this);">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-10 col-md-offset-1">
                                    <label class="control-label">Feedback repassado + Plano de ações de melhoria</label>
                                    <textarea name="descricao" class="form-control descritivo_feedback feedback"
                                              rows="5"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_avaliado_2" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Avaliação de performance</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_avaliado_2" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_alocacao"/>
                            <input type="hidden" value="" name="id_usuario"/>
                            <input type="hidden" value="" id="form_avaliado_2_mes_ano"/>
                            <div class="row form-group" style="margin-bottom: 0;">
                                <label id="form_avaliado_2_label"
                                       class="control-label col-md-2"><strong>Colaborador(a):</strong></label>
                                <div class="col-md-7">
                                    <p id="form_avaliado_2_dados" class="form-control-static"></p>
                                </div>
                                <div class="col-sm-3 text-right text-nowrap">
                                    <!--                                    <button type="button" class="btn btn-success" id="btnSaveAvaliado2"-->
                                    <!--                                            onclick="saveAvaliacaoPerformance2();"> Salvar-->
                                    <!--                                    </button>-->
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <div class="col-sm-4">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_feedback"
                                                   id="feedback_novo2"
                                                   value="0" checked>
                                            Nova avaliação (somente uma avaliação por mês)
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_feedback"
                                                   id="feedback_existente2"
                                                   value="1">
                                            Ver/editar avaliações existentes
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-8">
                                    <div class="row form-group feedback_novo">
                                        <div class="col-md-7">
                                            <label class="control-label">Avaliação</label>
                                            <input type="text" name="nome_usuario_orientador"
                                                   class="form-control feedback">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="control-label">Data</label>
                                            <input type="text" name="data_feedback"
                                                   class="form-control text-center data feedback"
                                                   placeholder="dd/mm/aaaa">
                                        </div>
                                    </div>
                                    <div class="row form-group feedback_existente" style="display: none;">
                                        <div class="col-md-7">
                                            <label class="control-label">Avaliação (após selecionar a avaliação, clique
                                                em "carregar")</label>
                                            <select name="id_feedback" class="form-control feedback"
                                                    onchange="selecionarFeedbackAvaliado2(this);">
                                                <option value="">selecione...</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <br>
                                            <button type="button" id="carrega_feedback_2" class="btn btn-sm btn-info"
                                                    onclick="carregarFeedback2();">Carregar
                                            </button>
                                            <button type="button" id="delete_feedback_2" class="btn btn-sm btn-danger"
                                                    onclick="deletarFeedback2();">Excluir
                                            </button>
                                            <button type="button" id="imprime_feedback_2" class="btn btn-sm btn-info"
                                                    onclick="imprimirFeedback2();" disabled><i class="fa fa-print"></i>
                                                Imprimir
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <ul class="nav nav-tabs" role="tablist">
                                    <li role="presentation" class="active"><a href="#tab_avaliacoes2"
                                                                              aria-controls="tab_avaliacoes2"
                                                                              role="tab" data-toggle="tab"><strong>Avaliações</strong></a>
                                    </li>
                                    <!--<li role="presentation" class="active"><a href="#tab_avaliacoes"
                                                                              aria-controls="tab_avaliacoes" role="tab"
                                                                              data-toggle="tab"><strong>Avaliações</strong></a>
                                    </li>-->
                                    <!--<li role="presentation"><a href="#tab_feedback" aria-controls="tab_feedback"
                                                               role="tab"
                                                               data-toggle="tab"><strong>Feedback</strong></a></li>-->
                                    <li role="presentation"><a href="#tab_evolucao_cp" aria-controls="tab_evolucao_cp"
                                                               role="tab" data-toggle="tab"><strong>Evolução do
                                                colaborador</strong></a>
                                    </li>
                                    <li role="presentation"><a href="#tab_evolucao_mq" aria-controls="tab_evolucao_mq"
                                                               role="tab" data-toggle="tab"><strong>Evolução do
                                                colaborador (MQ)</strong></a>
                                    </li>
                                    <li role="presentation"><a href="#tab_evolucao_dq" aria-controls="tab_evolucao_dq"
                                                               role="tab" data-toggle="tab"><strong>Evolução do
                                                colaborador (DQ)</strong></a>
                                    </li>
                                </ul>
                                <div class="tab-content">
                                    <!--<div role="tabpanel" class="tab-pane" id="tab_avaliacoes">
                                        <br>
                                        <div class="row">
                                            <div class="col col-xs-12 col-sm-6">
                                                <div class="row form-group">
                                                    <label class="control-label col-md-2"><strong>Legenda:</strong></label>
                                                    <div class="col-md-9">
                                                        <p class="form-control-static"><?php /*= $nivel_performance; */ ?>.</p>
                                                    </div>
                                                </div>
                                                <div class="row form-group">
                                                    <div class="col-md-12">
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" id="form_avaliado_2_cp"
                                                                   onchange="visualizarTiposPerformance('cp')">
                                                            Comportamental
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" id="form_avaliado_2_mq"
                                                                   onchange="visualizarTiposPerformance('mq')">
                                                            Monitoria de Qualidade
                                                        </label>
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" id="form_avaliado_2_dq"
                                                                   onchange="visualizarTiposPerformance('dq')">
                                                            Desempenho Quantitativo
                                                        </label>
                                                    </div>
                                                </div>
                                                <br>
                                                <fieldset class="form_avaliado_2_cp">
                                                    <legend><h4 class="text-primary"><strong>Avaliação CP -
                                                                Comportamental</strong>
                                                        </h4></legend>
                                                    <div class="row form-group">
                                                        <div class="col-md-3"
                                                             title="Colaborar com equipe, manter ambiente saudável, limpeza, organização, ética, confidencialidade, respeito e compartilhar experiências com os demais.">
                                                            <label class="control-label">Comprometimento</label>
                                                            <select name="comprometimento" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-3"
                                                             title="Ser pontual a fim de não comprometer o atendimento e o trabalho em equipe.">
                                                            <label class="control-label">Pontualidade</label>
                                                            <select name="pontualidade" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <fieldset class="form_avaliado_2_mq">
                                                    <legend><h4 class="text-primary"><strong>MQ - Monitoria de
                                                                Qualidade</strong>
                                                        </h4></legend>
                                                    <div class="row form-group">
                                                        <div class="col-md-2"
                                                             title="Demonstrar cortesia e interesse em ajudar.">
                                                            <label class="control-label">Simpatia</label>
                                                            <select name="simpatia" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2"
                                                             title="Seguir o script durante o atendimento inicial, final e caso ocorra uma intervenção.">
                                                            <label class="control-label">Script</label>
                                                            <select name="script" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2"
                                                             title="Dispor-se a compreender e respeitar os diversos níveis da Língua Brasileira de Sinais bem como da Língua Portuguesa.">
                                                            <label class="control-label">Empatia</label>
                                                            <select name="empatia" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2" title="Postura">
                                                            <label class="control-label">Postura</label>
                                                            <select name="postura" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2" title="Ferramenta">
                                                            <label class="control-label">Ferramenta</label>
                                                            <select name="ferramenta" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="row form-group">
                                                        <div class="col-md-2"
                                                             title="Adequação sentido/significado; Equivalência textual entre as línguas; Adequação dos níveis de registro de vocabulário em função do público-alvo.">
                                                            <label class="control-label">Tradutório</label>
                                                            <select name="tradutorio" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2"
                                                             title="Domínio da LIBRAS – Língua Brasileira de Sinais e da LP Língua Portuguesa, entendendo o que é dito e fazer-se entender.">
                                                            <label class="control-label">Linguístico</label>
                                                            <select name="linguistico" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2" style="width: auto;"
                                                             title="Manter atitude imparcial durante o transcurso da interpretação, evitando interferências e opiniões próprias, a menos que seja requerido pelo grupo a fazê-lo.">
                                                            <label class="control-label">Neutralidade</label>
                                                            <select name="neutralidade" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2"
                                                             title="O intérprete deve estabelecer limites no seu envolvimento durante a atuação.">
                                                            <label class="control-label">Discrição</label>
                                                            <select name="discricao" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-md-2"
                                                             title="A interpretação deve ser fiel, não alterar a informação por querer ajudar ou ter opiniões a respeito de algum assunto.">
                                                            <label class="control-label">Fidelidade</label>
                                                            <select name="fidelidade" class="form-control">
                                                                <option value="">...</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                                <option value="4">4</option>
                                                                <option value="5">5</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <fieldset class="form_avaliado_2_dq">
                                                    <legend><h4 class="text-primary"><strong>DQ - Desempenho
                                                                Quantitativo</strong>
                                                        </h4></legend>
                                                    <div class="row form-group">
                                                        <div class="col-md-4" title="Tempo médio">
                                                            <label class="control-label">TMO</label>
                                                            <input type="text"
                                                                   class="form-control text-center hora_completa"
                                                                   name="tempo_medio" placeholder="hh:mm:ss">
                                                        </div>
                                                        <div class="col-md-4" title="Qtde. atendidas">
                                                            <label class="control-label">Qtde. atendidas</label>
                                                            <input type="text" class="form-control text-center numero"
                                                                   name="qtde_atendidas">
                                                        </div>
                                                        <div class="col-md-4" title="Qtde. recusadas">
                                                            <label class="control-label">Qtde. recusadas</label>
                                                            <input type="text" class="form-control text-center numero"
                                                                   name="qtde_recusadas">
                                                        </div>
                                                    </div>
                                                    <div class="row form-group">
                                                        <div class="col-md-4" title="Taxa de ocupação">
                                                            <label class="control-label text-nowrap">Taxa de
                                                                ocupação</label>
                                                            <div class="input-group">
                                                                <input type="text"
                                                                       class="form-control text-center percentual"
                                                                       name="taxa_ocupacao">
                                                                <span class="input-group-addon">%</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4" title="Taxa de absenteísmo">
                                                            <label class="control-label text-nowrap">Taxa de
                                                                absenteísmo</label>
                                                            <div class="input-group">
                                                                <input type="text"
                                                                       class="form-control text-center percentual"
                                                                       name="taxa_absenteismo">
                                                                <span class="input-group-addon">%</span>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4" title="Qtde. reclamações">
                                                            <label class="control-label">Qtde. reclamações</label>
                                                            <input type="text" class="form-control text-center numero"
                                                                   name="qtde_reclamacoes">
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                            <div class="col col-xs-12 col-sm-6">
                                                <div class="row form-group">
                                                    <div class="col-md-12" style="padding-left: 0;">
                                                        <button type="button" class="btn btn-xs btn-info"
                                                                style="float: right;"
                                                                onclick="imprimirAvaliacaoPerformance2Feedback('descricao');">
                                                            Imprimir
                                                        </button>
                                                        <label>Parecer da avaliação (comportamental, monitoria de<br>
                                                            qualidade e desempenho quantitativo)</label>
                                                        <textarea class="form-control descritivo_feedback_2 feedback"
                                                                  name="descricao" rows="8"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row form-group">
                                            <div class="col-md-10 col-md-offset-1">
                                                <label class="control-label">Feedback da monitoria</label>
                                                <button type="button" class="btn btn-xs btn-info" style="float: right;"
                                                        onclick="imprimirAvaliacaoPerformance2Feedback('feedback');">
                                                    Imprimir
                                                </button>
                                                <textarea name="feedback" rows="5"
                                                          class="form-control descritivo_feedback feedback"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="tab_feedback">


                                        <br>
                                        <div class="row">
                                            <div class="col col-xs-12 col-sm-6">
                                                <div class="row form-group">
                                                    <div class="col-md-12" style="padding-right: 5px;">
                                                        <button type="button" class="btn btn-xs btn-info"
                                                                style="float: right;"
                                                                onclick="imprimirAvaliacaoPerformance2Feedback('descricao_2');">
                                                            Imprimir
                                                        </button>
                                                        <label>Parecer da avaliação (comportamental, monitoria de<br>
                                                            qualidade e desempenho quantitativo)</label>
                                                        <textarea class="form-control descritivo_feedback_2 feedback"
                                                                  name="descricao_2" rows="8"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col col-xs-12 col-sm-6">
                                                <div class="row form-group">
                                                    <div class="col-md-12" style="padding-left: 5px;">
                                                        <br>
                                                        <button type="button" class="btn btn-xs btn-info"
                                                                style="float: right;"
                                                                onclick="imprimirAvaliacaoPerformance2Feedback('avaliacao_desempenho');">
                                                            Imprimir
                                                        </button>
                                                        <label>Feedback de avaliação de desempenho</label>
                                                        <textarea class="form-control descritivo_feedback_2 feedback"
                                                                  name="avaliacao_desempenho" rows="8"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row form-group">
                                            <div class="col-md-10 col-md-offset-1">
                                                <button type="button" class="btn btn-xs btn-info" style="float: right;"
                                                        onclick="imprimirAvaliacaoPerformance2Feedback('plano_desenvolvimento_melhorias');">
                                                    Imprimir
                                                </button>
                                                <label class="control-label">Plano de desenvovimento e melhorias</label>
                                                <textarea name="plano_desenvolvimento_melhorias" rows="5"
                                                          class="form-control descritivo_feedback feedback"></textarea>
                                            </div>
                                        </div>
                                    </div>-->
                                    <div role="tabpanel" class="tab-pane" id="tab_evolucao_cp">
                                        <br>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="colFilter_div_cp"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_div_global"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_media_div_global"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="tab_evolucao_mq">
                                        <br>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="colFilter_div_mq"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_div_mq"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_media_div_mq"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="tab_evolucao_dq">
                                        <br>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="colFilter_div_dq1"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_div_dq1"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_media_div_dq1"></div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="colFilter_div_dq2"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_div_dq2"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_media_div_dq2"></div>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="colFilter_div_dq3"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_div_dq3"></div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-10 col-md-offset-1">
                                                <div id="chart_media_div_dq3"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div role="tabpanel" class="tab-pane active" id="tab_avaliacoes2">
                                        <br>

                                        <div class="row">
                                            <div class="col col-xs-12 col-sm-6 col-sm-offset-6 text-right">
                                                <!--<button type="button" id="carregar_peso"
                                                        class="btn btn-info btn-sm">Carregar
                                                </button>-->
                                                <button type="button" id="zerar_peso" onclick="zerarPeso()"
                                                        class="btn btn-default btn-sm">Limpar avaliação
                                                </button>
                                                <button type="button" onclick="consolidarPesos()"
                                                        class="btn btn-default btn-sm"> Consolidar
                                                </button>
                                                <button type="button" class="btn btn-success btn-sm"
                                                        id="btnSaveAvaliado2" onclick="saveAvaliacaoPerformance2();">
                                                    Salvar
                                                </button>
                                            </div>
                                        </div>
                                        <div class="row form-inline">
                                            <div class="col col-xs-12 col-sm-3">
                                                <div class="row">
                                                    <div class="col col-sm-12">
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" id="form_avaliado_3_cp"
                                                                   onchange="visualizarTiposPerformance2('cp')">
                                                            Comportamental
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col col-sm-11">
                                                        <label class="control-label text-nowrap">Desempenho na
                                                            dimensão</label>
                                                        <div class="input-group">
                                                            <input type="hidden" name="desempenho_cp"
                                                                   id="desempenho_cp_valor">
                                                            <input type="text" class="form-control"
                                                                   name="desempenho_cp_percentual"
                                                                   id="desempenho_cp"
                                                                   aria-describedby="desempenho_cp-addon">
                                                            <span class="input-group-addon"
                                                                  id="desempenho_cp-addon">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col col-sm-1 text-center"
                                                         style="padding-left: 0; padding-right: 0; font-size: 20px;">
                                                        <br>
                                                        <i class="fa fa-plus"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col col-xs-12 col-sm-3">
                                                <div class="row">
                                                    <div class="col col-sm-12">
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" id="form_avaliado_3_mq"
                                                                   onchange="visualizarTiposPerformance2('mq')">
                                                            Monitoria de
                                                            Qualidade
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col col-sm-11">
                                                        <label class="control-label text-nowrap">Desempenho na
                                                            dimensão</label>
                                                        <div class="input-group">
                                                            <input type="hidden" name="desempenho_mq"
                                                                   id="desempenho_mq_valor">
                                                            <input type="text" class="form-control"
                                                                   name="desempenho_mq_percentual"
                                                                   id="desempenho_mq"
                                                                   aria-describedby="desempenho_mq-addon">
                                                            <span class="input-group-addon"
                                                                  id="desempenho_mq-addon">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col col-sm-1 text-center"
                                                         style="padding-left: 0; padding-right: 0; font-size: 20px;">
                                                        <br>
                                                        <i class="fa fa-plus"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col col-xs-12 col-sm-3">
                                                <div class="row">
                                                    <div class="col col-sm-12">
                                                        <label class="checkbox-inline">
                                                            <input type="checkbox" id="form_avaliado_3_dq"
                                                                   onchange="visualizarTiposPerformance2('dq')">
                                                            Desempenho de Infraestrutura
                                                        </label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col col-sm-11">
                                                        <label class="control-label text-nowrap">Desempenho na
                                                            dimensão</label>
                                                        <div class="input-group">
                                                            <input type="hidden" name="desempenho_dq"
                                                                   id="desempenho_dq_valor">
                                                            <input type="text" class="form-control"
                                                                   name="desempenho_dq_percentual"
                                                                   id="desempenho_dq"
                                                                   aria-describedby="desempenho_dq-addon">
                                                            <span class="input-group-addon"
                                                                  id="desempenho_dq-addon">%</span>
                                                        </div>
                                                    </div>
                                                    <div class="col col-sm-1 text-center"
                                                         style="padding-left: 0; padding-right: 0; font-size: 20px;">
                                                        <br>
                                                        <i class="fa fa-arrow-right"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col col-xs-12 col-sm-3">
                                                <div class="row">
                                                    <div class="col col-sm-12">
                                                        <label>&nbsp;</label>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col col-sm-12">
                                                        <label class="control-label text-nowrap">Desempenho
                                                            global</label>
                                                        <div class="input-group">
                                                            <input type="text" class="form-control"
                                                                   name="desempenho_global"
                                                                   id="desempenho_global"
                                                                   aria-describedby="desempenho_global-addon">
                                                            <span class="input-group-addon"
                                                                  id="desempenho_global-addon">%</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col col-sm-12">
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" id="form_avaliado_3_iq"
                                                           onchange="visualizarTiposPerformance2('iq')">
                                                    Indicadores Quantitativos
                                                </label>
                                            </div>
                                        </div>

                                        <hr>

                                        <fieldset class="form_avaliado_3_cp">
                                            <hr style="border-width: 3px;">
                                            <h4 class="text-primary"><strong>Comportamental</strong></h4>
                                            <!--<div class="row form-group">
                                                <div class="col-md-10" title="Evento crítico (comportamental)">
                                                    <div class="checkbox">
                                                        <label>
                                                            <input type="checkbox" value="1" class="evento_critico"
                                                                   name="evento_critico_comportamental"> Evento crítico
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>-->
                                            <div class="row">
                                                <!--<div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Colaborar com equipe, manter ambiente saudável, limpeza, organização, ética, confidencialidade, respeito e compartilhar experiências com os demais.">
                                                            <label class="control-label">Comprometimento</label>
                                                            <select name="comprometimento" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comprometimento)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comprometimento">
                                                        </div>
                                                    </div>
                                                </div>-->
                                                <!--<div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Ser pontual a fim de não comprometer o atendimento e o trabalho em equipe.">
                                                            <label class="control-label">Pontualidade</label>
                                                            <select name="pontualidade" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (pontualidade)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_pontualidade">
                                                        </div>
                                                    </div>
                                                </div>-->
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Comportamental 1.">
                                                            <label class="control-label">Comportamental 1</label>
                                                            <select name="comportamental_1" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comportamental 1)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comportamental_1">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Comportamental 2.">
                                                            <label class="control-label">Comportamental 2</label>
                                                            <select name="comportamental_2" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comportamental 2)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comportamental_2">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Comportamental 3.">
                                                            <label class="control-label">Comportamental 3</label>
                                                            <select name="comportamental_3" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comportamental 3)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comportamental_3">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Comportamental 4.">
                                                            <label class="control-label">Comportamental 4</label>
                                                            <select name="comportamental_4" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comportamental 4)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comportamental_4">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Comportamental 5.">
                                                            <label class="control-label">Comportamental 5</label>
                                                            <select name="comportamental_5" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comportamental 5)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comportamental_5">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12"
                                                             title="Comportamental 6.">
                                                            <label class="control-label">Comportamental 6</label>
                                                            <select name="comportamental_6" class="form-control">
                                                                <option value="">selecione...</option>
                                                                <option value="0.2">0% a 20%</option>
                                                                <option value="0.4">21% a 40%</option>
                                                                <option value="0.6">41% a 60%</option>
                                                                <option value="0.8">61% a 80%</option>
                                                                <option value="1.0">81% a 100%</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (comportamental 6)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_comportamental_6">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>

                                        <fieldset class="form_avaliado_3_mq">
                                            <hr style="border-width: 3px;">
                                            <h4 class="text-primary"><strong>Qualidade</strong></h4>
                                            <!--<div class="row form-group">
                                                <div class="col-md-3" title="Evento crítico (qualidade)">
                                                    <div class="checkbox">
                                                        <label>
                                                            <input type="checkbox" value="1"
                                                                   class="evento_critico"
                                                                   name="evento_critico_qualidade"> Evento
                                                            crítico
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>-->
                                            <h4>Conhecimento em técnicas de atendimento</h4>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 1">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                1</label>
                                                            <select name="qualidade_1" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 1)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_1">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 2">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                2</label>
                                                            <select name="qualidade_2" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 2)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_2">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 3">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                3</label>
                                                            <select name="qualidade_3" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 3)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_3">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 4">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                4</label>
                                                            <select name="qualidade_4" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 4)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_4">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 5">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                5</label>
                                                            <select name="qualidade_5" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 5)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_5">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <h4>Habilidades de comunicação</h4>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 6">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                6</label>
                                                            <select name="qualidade_6" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 6)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_6">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 7">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                7</label>
                                                            <select name="qualidade_7" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 7)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_7">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 8">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                8</label>
                                                            <select name="qualidade_8" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 8)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_8">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <h4>Habilidades de identificar a situação</h4>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 9">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                9</label>
                                                            <select name="qualidade_9" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 9)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_9">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 10">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                10</label>
                                                            <select name="qualidade_10" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 10)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_10">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 11">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                11</label>
                                                            <select name="qualidade_11" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 11)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_11">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 12">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                12</label>
                                                            <select name="qualidade_12" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 12)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_12">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <h4>Habilidades técnicas</h4>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 13">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                13</label>
                                                            <select name="qualidade_13" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 13)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_13">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 14">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                14</label>
                                                            <select name="qualidade_14" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 14)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_14">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 15">
                                                            <label class="control-label" style="text-align: left;">Parâmetro
                                                                15</label>
                                                            <select name="qualidade_15" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 15)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_qualidade_15">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>

                                        <fieldset class="form_avaliado_3_dq">
                                            <hr style="border-width: 3px;">
                                            <h4 class="text-primary"><strong>Infraestrutura</strong></h4>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 1">
                                                            <label class="control-label">Parâmetro 1</label>
                                                            <select name="infraestrutura_1" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 1)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_1">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 2">
                                                            <label class="control-label">Parâmetro 2</label>
                                                            <select name="infraestrutura_2" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 2)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_2">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 3">
                                                            <label class="control-label">Parâmetro 3</label>
                                                            <select name="infraestrutura_3" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 3)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_3">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 4">
                                                            <label class="control-label">Parâmetro 4</label>
                                                            <select name="infraestrutura_4" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 4)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_4">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 5">
                                                            <label class="control-label">Parâmetro 5</label>
                                                            <select name="infraestrutura_5" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 5)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_5">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 6">
                                                            <label class="control-label">Parâmetro 6</label>
                                                            <select name="infraestrutura_6" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 6)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_6">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 7">
                                                            <label class="control-label">Parâmetro 7</label>
                                                            <select name="infraestrutura_7" class="form-control">
                                                                <option value="">selecione...</option>
                                                            </select>
                                                        </div>
                                                        <div class="col-xs-6 col-md-12" style="display:none;"
                                                             title="Peso (parâmetro 7)">
                                                            <label class="control-label text-nowrap">Peso (%)</label>
                                                            <input type="text" readonly
                                                                   class="form-control text-center percentual peso"
                                                                   name="peso_infraestrutura_7">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>

                                        <fieldset class="form_avaliado_3_iq">
                                            <hr style="border-width: 3px;">
                                            <h4 class="text-primary"><strong>Indicadores quantitativos</strong></h4>
                                            <div class="row">
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 1">
                                                            <label class="control-label">Parâmetro 1</label>
                                                            <input name="quantitativo_1"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 2">
                                                            <label class="control-label">Parâmetro 2</label>
                                                            <input name="quantitativo_2"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 3">
                                                            <label class="control-label">Parâmetro 3</label>
                                                            <input name="quantitativo_3"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 4">
                                                            <label class="control-label">Parâmetro 4</label>
                                                            <input name="quantitativo_4"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 5">
                                                            <label class="control-label">Parâmetro 5</label>
                                                            <input name="quantitativo_5"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 6">
                                                            <label class="control-label">Parâmetro 6</label>
                                                            <input name="quantitativo_6"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-md-2">
                                                    <div class="row form-group">
                                                        <div class="col-xs-6 col-md-12" title="Parâmetro 7">
                                                            <label class="control-label">Parâmetro 7</label>
                                                            <input name="quantitativo_7"
                                                                   class="form-control text-center">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>

                                        <hr>
                                        <div class="row">
                                            <div class="col col-xs-12 col-sm-6">
                                                <label><strong>Parecer da avaliação (comportamental, monitoria de<br>
                                                        qualidade e desempenho quantitativo)</strong></label>
                                                <textarea class="form-control descritivo_feedback feedback"
                                                          name="descricao" rows="5"></textarea>
                                            </div>
                                            <div class="col col-xs-12 col-sm-6">
                                                <label class="control-label"><strong>Feedback da
                                                        monitoria<br><br></strong></label>
                                                <textarea class="form-control descritivo_feedback feedback"
                                                          name="avaliacao_desempenho" rows="5"></textarea>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-10 col-md-offset-1">
                                                <label class="control-label"><strong>Plano de desenvovimento e
                                                        melhorias</strong></label>
                                                <textarea name="plano_desenvolvimento_melhorias" rows="5"
                                                          class="form-control descritivo_feedback feedback"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_banco_horas" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Ajuste de Banco de Horas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_banco_horas" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id_usuario"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5"><strong>Colaborador(a):<br>Banco de horas na
                                        data atual:</strong></label>
                                <div class="col-md-6">
                                    <p id="form_banco_horas_dados" class="form-control-static"></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Banco de horas</label>
                                <div class="col-md-3">
                                    <input type="text" name="banco_horas" class="form-control text-center horas"
                                           placeholder="hhh:mm">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveBancoHoras"
                                onclick="saveBancoHoras();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_banco_horas_2" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Ajuste de Banco de Horas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_banco_horas_2" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id_usuario"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5"><strong>Colaborador(a):<br>Banco de horas na
                                        data atual:</strong></label>
                                <div class="col-md-6">
                                    <p id="form_banco_horas_2_dados" class="form-control-static"></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Banco de horas</label>
                                <div class="col-md-3">
                                    <input type="text" name="banco_horas_2" class="form-control text-center horas"
                                           placeholder="hhh:mm">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveBancoHoras2"
                                onclick="saveBancoHoras2();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_desconto_folha" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Ajuste de desconto de folha</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_desconto_folha" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5"><strong>Colaborador(a):<br>Desconto de folha na
                                        data atual:</strong></label>
                                <div class="col-md-6">
                                    <p id="form_desconto_folha_dados" class="form-control-static"></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Desconto de folha</label>
                                <div class="col-md-3">
                                    <input type="text" name="desconto_folha" class="form-control text-center horas"
                                           placeholder="hhh:mm">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveDescontoFolha"
                                onclick="saveDescontoFolha();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_posto" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar posto</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_posto" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Departamento</label>
                                <div class="col-md-8">
                                    <select name="id_depto" class="form-control posto_estrutura"
                                            onchange="filtrarPostoEstrutura(this)">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Área</label>
                                <div class="col-md-8">
                                    <select name="id_area" class="form-control posto_estrutura"
                                            onchange="filtrarPostoEstrutura(this)">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Setor</label>
                                <div class="col-md-8">
                                    <select name="id_setor" class="form-control posto_estrutura"
                                            onchange="filtrarPostoEstrutura(this)">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Colaborador(a)</label>
                                <div class="col-md-8">
                                    <select name="id_usuario" class="form-control posto_estrutura"
                                            onchange="filtrarAlocadoPosto();">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Supervisor(a)</label>
                                <div class="col-md-8">
                                    <select name="id_supervisor" class="form-control posto_estrutura">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Função</label>
                                <div class="col-md-8">
                                    <select name="id_funcao" class="form-control posto_estrutura">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">CLT/MEI</label>
                                <div class="col-md-2">
                                    <select name="categoria" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="CLT">CLT</option>
                                        <option value="MEI">MEI</option>
                                    </select>
                                </div>
                                <label class="control-label col-md-1">Matrícula</label>
                                <div class="col-md-5">
                                    <input type="text" name="matricula" class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Endereço IP 1</label>
                                <div class="col-md-3">
                                    <input type="text" name="endereco_ip1" class="form-control" value="">
                                </div>
                                <label class="control-label col-md-2">Endereço IP 2</label>
                                <div class="col-md-3">
                                    <input type="text" name="endereco_ip2" class="form-control" value="">
                                </div>
                            </div>
                            <hr>
                            <h5>Colaborador MEI</h5>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Valor hora colaborador</label>
                                <div class="col-md-3" style="width: 200px;">
                                    <div class="input-group">
                                        <span class="input-group-addon" id="basic-addon1">R$</span>
                                        <input name="valor_hora_mei" type="text" class="form-control valor mei"
                                               aria-describedby="basic-addon1">
                                    </div>
                                    <span class="help-block"></span>
                                </div>
                                <label class="control-label col-md-2">Qtde. horas/mês</label>
                                <div class="col-md-2" style="width: 120px;">
                                    <input name="qtde_horas_mei" type="text"
                                           class="form-control text-center hora_mes mei"
                                           placeholder="hhh:mm">
                                    <span class="help-block"></span>
                                </div>
                                <!--<label class="control-label col-md-2">Qtde. horas/dia</label>
								<div class="col-md-2" style="width: 120px;">
									<input name="qtde_horas_dia_mei" type="text"
										   class="form-control text-center hora mei"
										   placeholder="hhh:mm">
									<span class="help-block"></span>
								</div>-->
                            </div>
                            <hr>
                            <h5>Colaborador CLT</h5>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Valor remuneração mensal</label>
                                <div class="col-md-3" style="width: 200px;">
                                    <div class="input-group">
                                        <span class="input-group-addon" id="basic-addon1">R$</span>
                                        <input name="valor_mes_clt" type="text" class="form-control valor clt"
                                               aria-describedby="basic-addon1">
                                    </div>
                                    <span class="help-block"></span>
                                </div>
                                <label class="control-label col-md-2">Qtde. horas/mês</label>
                                <div class="col-md-2" style="width: 120px;">
                                    <input name="qtde_meses_clt" type="text"
                                           class="form-control text-center hora_mes clt"
                                           placeholder="hh:mm">
                                    <span class="help-block"></span>
                                </div>
                                <!--<label class="control-label col-md-2">Qtde. horas/dia</label>
								<div class="col-md-2" style="width: 120px;">
									<input name="qtde_horas_dia_clt" type="text"
										   class="form-control text-center hora clt"
										   placeholder="hh:mm">
									<span class="help-block"></span>
								</div>-->
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Dias de trabalho da semana</label>
                                <div class="col-md-7">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[1]" value="1"> Domingo
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[2]" value="2"> Segunda-feira
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[3]" value="3"> Terça-feira
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[4]" value="4"> Quarta-feira
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[5]" value="5"> Quinta-feira
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[6]" value="6"> Sexta-feira
                                    </label>
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="dia_semana[7]" value="7"> Sábado
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Qtde. horas/dia</label>
                                <div class="col-md-2">
                                    <input name="horas_dia" type="text" value="" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-3">Qtde. minutos descanso/dia</label>
                                <div class="col-md-2">
                                    <input name="minutos_descanso_dia" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Horário entrada</label>
                                <div class="col-md-2">
                                    <input name="horario_entrada" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-3">Horário saída intervalo</label>
                                <div class="col-md-2">
                                    <input name="horario_intervalo" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Horário entrada intervalo</label>
                                <div class="col-md-2">
                                    <input name="horario_retorno" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-3">Horário saída</label>
                                <div class="col-md-2">
                                    <input name="horario_saida" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                            </div>
                            <!--<hr>
							<div class="row form-group">
								<label class="control-label col-md-3">Final semana</label>
								<div class="col-md-7">
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[1]" value="1"> Domingo
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[2]" value="2"> Segunda-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[3]" value="3"> Terça-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[4]" value="4"> Quarta-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[5]" value="5"> Quinta-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[6]" value="6"> Sexta-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_1[7]" value="7"> Sábado
									</label>
								</div>
							</div>
							<div class="row form-group">
								<label class="control-label col-md-3">Qtde. horas/dia</label>
								<div class="col-md-2">
									<input name="horas_dia_extra_1" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
								<label class="control-label col-md-3">Qtde. minutos descanso/dia</label>
								<div class="col-md-2">
									<input name="minutos_descanso_dia_extra_1" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
							</div>
							<div class="row form-group">
								<label class="control-label col-md-3">Horário entrada</label>
								<div class="col-md-2">
									<input name="horario_entrada_extra_1" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
								<label class="control-label col-md-3">Horário saída intervalo</label>
								<div class="col-md-2">
									<input name="horario_intervalo_extra_1" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
							</div>
							<div class="row form-group">
								<label class="control-label col-md-3">Horário entrada intervalo</label>
								<div class="col-md-2">
									<input name="horario_retorno_extra_1" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
								<label class="control-label col-md-3">Horário saída</label>
								<div class="col-md-2">
									<input name="horario_saida_extra_1" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
							</div>
							<hr>
							<div class="row form-group">
								<label class="control-label col-md-3">Final semana 2</label>
								<div class="col-md-7">
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[1]" value="1"> Domingo
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[2]" value="2"> Segunda-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[3]" value="3"> Terça-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[4]" value="4"> Quarta-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[5]" value="5"> Quinta-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[6]" value="6"> Sexta-feira
									</label>
									<label class="checkbox-inline">
										<input type="checkbox" name="dia_semana_extra_2[7]" value="7"> Sábado
									</label>
								</div>
							</div>
							<div class="row form-group">
								<label class="control-label col-md-3">Qtde. horas/dia</label>
								<div class="col-md-2">
									<input name="horas_dia_extra_2" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
								<label class="control-label col-md-3">Qtde. minutos descanso/dia</label>
								<div class="col-md-2">
									<input name="minutos_descanso_dia_extra_2" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
							</div>
							<div class="row form-group">
								<label class="control-label col-md-3">Horário entrada</label>
								<div class="col-md-2">
									<input name="horario_entrada_extra_2" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
								<label class="control-label col-md-3">Horário saída intervalo</label>
								<div class="col-md-2">
									<input name="horario_intervalo_extra_2" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
							</div>
							<div class="row form-group">
								<label class="control-label col-md-3">Horário entrada intervalo</label>
								<div class="col-md-2">
									<input name="horario_retorno_extra_2" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
								<label class="control-label col-md-3">Horário saída</label>
								<div class="col-md-2">
									<input name="horario_saida_extra_2" type="text" value=""
										   class="form-control text-center hora" placeholder="hh:mm">
								</div>
							</div>-->
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSavePosto" onclick="savePosto();">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_alocados" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Alocar novo(s) colaborador(es)</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_alocados" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id_alocacao"/>
                            <div class="row form-group">
                                <div class="col-md-12">
                                    <?= form_multiselect('id_usuario[]', [], [], 'id="alocados" class="demo1" size="8"'); ?>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveAlocados"
                                onclick="saveNovoAlocado();"> Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_feedback" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Gerenciar feedbacks do colaborador</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_feedback" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id_usuario" value="">
                            <div class="row form-group">
                                <label class="control-label col-md-3"><strong>Colaborador(a)
                                        orientado(a):</strong></label>
                                <div class="col-md-4">
                                    <p class="form-control-static" id="feedback_nome_usuario"></p>
                                </div>
                                <div class="col-md-5 text-right">
                                    <button type="button" class="btn btn-info" id="btnImprimirFeedback"
                                            onclick="imprimirFeedback();"><i class="fa fa-print"></i> Imprimir
                                    </button>
                                    <button type="button" class="btn btn-success" id="btnSaveFeedback"
                                            onclick="saveFeedback();"> Salvar
                                    </button>
                                    <button type="button" class="btn btn-danger" id="btnLimparFeedback"
                                            onclick="excluirFeedback();"> Excluir
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <div class="col-sm-8 col-sm-offset-3">
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo" id="feedback_novo" value="0" checked>
                                        Novo feedback
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="tipo" id="feedback_existente" value="1">
                                        Ver/editar feedbacks existentes
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group feedback_novo">
                                <label class="control-label col-md-3">Colaborador(a) orientador(a)</label>
                                <div class="col-md-5">
                                    <input type="text" name="nome_usuario_orientador" class="form-control">
                                </div>
                                <label class="control-label col-md-1">Data</label>
                                <div class="col-md-2">
                                    <input type="text" name="data" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group feedback_existente" style="display: none;">
                                <label class="control-label col-md-3">Colaborador(a) orientador(a)</label>
                                <div class="col-md-8">
                                    <select name="id" class="form-control" onchange="selecionarFeedback(this);">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Feedback repassado + Plano de ações de
                                    melhoria</label>
                                <div class="col-md-8">
									<textarea name="descricao" class="form-control descritivo_feedback"
                                              rows="5"></textarea>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Resultado do feedback/Plano de
                                    ações</label>
                                <div class="col-md-8">
									<textarea name="resultado" class="form-control descritivo_feedback"
                                              rows="5"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_feedback_mensal" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Relatório de Feedback</h3>
                    </div>
                    <div class="modal-body form">
                        <div>
                            <ul class="nav nav-tabs" role="tablist">
                                <li role="presentation" class="active"><a href="#feedback_folha_assinaturas"
                                                                          aria-controls="home" role="tab"
                                                                          data-toggle="tab">Folha de assinaturas</a>
                                </li>
                                <li role="presentation"><a href="#feedback_coleta_assinatura" aria-controls="profile"
                                                           role="tab" data-toggle="tab">Folha coleta assinaturas</a>
                                </li>
                            </ul>
                            <div class="tab-content">
                                <div role="tabpanel" class="tab-pane active" id="feedback_folha_assinaturas">
                                    <hr style="margin-top: 0px;">
                                    <div id="relatorio_feedback_mensal" class="row">

                                    </div>
                                </div>
                                <div role="tabpanel" class="tab-pane" id="feedback_coleta_assinatura">
                                    <form action="#" id="form_feedback_mensal" class="form-horizontal">
                                        <div class="form-body">
                                            <div class="row form-group">
                                                <label class="control-label col-sm-4">Arquivo de
                                                    assinatura (<span id="mes_ano_arquivo_feedback"></span>)</label>
                                                <div class="col-sm-6 controls">
                                                    <div class="fileinput fileinput-new input-group"
                                                         data-provides="fileinput">
                                                        <div class="form-control" data-trigger="fileinput">
                                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                            <span class="fileinput-filename"></span>
                                                        </div>
                                                        <div class="input-group-addon btn btn-default btn-file">
                                                            <span class="fileinput-new">Selecionar arquivo</span>
                                                            <span class="fileinput-exists">Alterar</span>
                                                            <input type="file" name="nome_arquivo" accept=".pdf"/>
                                                        </div>
                                                        <a href="#"
                                                           class="input-group-addon btn btn-default fileinput-exists"
                                                           data-dismiss="fileinput">Remover</a>
                                                    </div>
                                                    <i class="help-block">Somente arquivos .pdf</i>
                                                </div>
                                                <div class="col-sm-2">
                                                    <button type="button" class="btn btn-success">
                                                        <i class="fa fa-upload"></i> Importar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_apontamento_web" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Apontamentos Web</h3>
                    </div>
                    <div class="modal-body form">
                        <form id="form_apontamento_web" class="form" autocomplete="off">
                            <div class="form-body">
                                <div class="form-inline" style="padding: 7px 0;">
                                    <div class="form-group">
                                        <label>Colaborador(a)</label>
                                        <select name="colaborador" class="form-control input-sm"
                                                onchange="table_apontamento_web.ajax.reload();" style="width:250px;">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control input-sm"
                                                onchange="reloadTable(table_apontamento_web.ajax.reload();">
                                            <option value="1" selected="selected">Ativo</option>
                                            <option value="2">Inativo</option>
                                            <option value="3">Em experiência</option>
                                            <option value="4">Em desligamento</option>
                                            <option value="5">Desligado</option>
                                            <option value="6">Afastado (maternidade)</option>
                                            <option value="7">Afastado (aposentadoria/invalidez)</option>
                                            <option value="8">Afastado (doença)</option>
                                            <option value="9">Afastado (acidente)</option>
                                            <option value="10">Desistiu da vaga</option>
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-info" id="pdfRelatorioFrequencia"
                                            disabled onclick="imprimirRelatorioFrequencia();"><i
                                                class="glyphicon glyphicon-print"></i> Imprimir
                                    </button>
                                </div>
                                <div class="form-inline" style="padding: 7px 0;">
                                    <div class="form-group">
                                        <label>Data início</label>
                                        <input name="data_inicio" class="form-control input-sm text-center data"
                                               placeholder="dd/mm/aaaa" onchange="table_apontamento_web.ajax.reload();"
                                               autocomplete="off" style="width:100px;">
                                    </div>
                                    <div class="form-group">
                                        <label>Data término</label>
                                        <input name="data_termino" class="form-control input-sm text-center data"
                                               placeholder="dd/mm/aaaa" onchange="table_apontamento_web.ajax.reload();"
                                               autocomplete="off" style="width:100px;">
                                    </div>
                                    <div class="form-group">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="apontamento_web_dia_atual"
                                                   onchange="preencherDiaApontamentoWeb(this);" value="1"> Dia atual
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="apontamento_web_mes_atual"
                                                   onchange="preencherMesApontamentoWeb(this);" value="1"> Mês atual
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="apontamento_web_coordenadas"
                                                   onchange="toggleVis(4)"> Mostrar latitude/longitude
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form id="form_apontamento_web_edit" class="form-inline"
                              style="display: none; border: 1px solid #d9534f; border-radius: 4px;">
                            <div class="form-group" style="padding: 0 20px;">
                                <h4 class="text-danger">Preencha os campos</h4>
                            </div>
                            <div class="form-body">
                                <div class="row">
                                    <input type="hidden" name="id" value="">
                                    <label class="col col-sm-1 text-right control-label">Justificativa</label>
                                    <div class="col-sm-2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="aceite_justificativa" value="A"> Aceita
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="aceite_justificativa" value="N"> Não aceita
                                            </label>
                                        </div>
                                    </div>
                                    <label class="col col-sm-2 text-right control-label">Observações</label>
                                    <div class="col-sm-5">
									<textarea name="observacoes_aceite" class="form-control" rows="3"
                                              style="width:100%;"></textarea>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" class="btn btn-sm btn-success" id="btnSaveApontamentoWeb"
                                                onclick="saveApontamentoWeb();">Salvar
                                        </button>
                                        <button type="button" class="btn btn-sm btn-default"
                                                id="btnFecharApontamentoWeb"
                                                onclick="closeApontamentoWeb();">Fechar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <table id="table_apontamento_web" class="table table-hover table-condensed table-bordered"
                               style="width: 100%; border-spacing: 0;">
                            <thead>
                            <tr>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Colaborador(a)
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Data
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Hora
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Tipo evento
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Latitude
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Longitude
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Gap Ent./Saí.
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Banco horas
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Desc. folha
                                </th>
                                <th colspan="5" class="warning text-center">
                                    Tratamento
                                </th>
                                <!--                                <th rowspan="2" class="warning text-center">-->
                                <!--                                    Ação-->
                                <!--                                </th>-->
                            </tr>
                            <tr>
                                <th class="warning">Justificativa</th>
                                <th class="warning">Status</th>
                                <th class="warning">Data/hora</th>
                                <th class="warning">Responsável</th>
                                <th class="warning">Observações</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_apontamento_web_2" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Apontamentos Web</h3>
                    </div>
                    <div class="modal-body form">
                        <form id="form_apontamento_web_2" class="form" autocomplete="off">
                            <div class="form-body">
                                <div class="form-inline" style="padding: 7px 0;">
                                    <div class="form-group">
                                        <label>Colaborador(a)</label>
                                        <select name="colaborador" class="form-control input-sm"
                                                onchange="table_apontamento_web_2.ajax.reload(null, false);"
                                                style="width:250px;">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label>Status</label>
                                        <select name="status" class="form-control input-sm"
                                                onchange="table_apontamento_web_2.ajax.reload(null, false);">
                                            <option value="100" selected="selected">Ativo/Em experiência</option>
                                            <option value="1">Ativo</option>
                                            <option value="2">Inativo</option>
                                            <option value="3">Em experiência</option>
                                            <option value="4">Em desligamento</option>
                                            <option value="5">Desligado</option>
                                            <option value="6">Afastado (maternidade)</option>
                                            <option value="7">Afastado (aposentadoria/invalidez)</option>
                                            <option value="8">Afastado (doença)</option>
                                            <option value="9">Afastado (acidente)</option>
                                            <option value="10">Desistiu da vaga</option>
                                        </select>
                                    </div>
                                    <button type="button" class="btn btn-sm btn-info" id="pdfRelatorioFrequencia2"
                                            disabled onclick="imprimirRelatorioFrequencia2();"><i
                                                class="glyphicon glyphicon-print"></i> Imprimir
                                    </button>
                                </div>
                                <div class="form-inline" style="padding: 7px 0;">
                                    <div class="form-group">
                                        <label>Data início</label>
                                        <input name="data_inicio" class="form-control input-sm text-center data"
                                               placeholder="dd/mm/aaaa"
                                               onchange="table_apontamento_web_2.ajax.reload(null, false);"
                                               autocomplete="off" style="width:100px;">
                                    </div>
                                    <div class="form-group">
                                        <label>Data término</label>
                                        <input name="data_termino" class="form-control input-sm text-center data"
                                               placeholder="dd/mm/aaaa"
                                               onchange="table_apontamento_web_2.ajax.reload(null, false);"
                                               autocomplete="off" style="width:100px;">
                                    </div>
                                    <div class="form-group">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="apontamento_web_2_dia_atual"
                                                   onchange="preencherDiaApontamentoWeb2(this);" value="1"> Dia
                                            atual
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="apontamento_web_2_mes_atual"
                                                   onchange="preencherMesApontamentoWeb2(this);" value="1"> Mês
                                            atual
                                        </label>
                                        <!--<label class="checkbox-inline">
											<input type="checkbox" id="apontamento_web_2_coordenadas"
												   onchange="toggleVis2(7)"> Mostrar latitude/longitude
										</label>-->
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form id="form_apontamento_web_2_edit" class="form-inline"
                              style="display: none; border: 1px solid #d9534f; border-radius: 4px;">
                            <div class="form-group" style="padding: 0 20px;">
                                <h4 class="text-danger">Preencha os campos</h4>
                            </div>
                            <div class="form-body">
                                <div class="row">
                                    <input type="hidden" name="id" value="">
                                    <label class="col col-sm-1 text-right control-label">Justificativa</label>
                                    <div class="col-sm-2">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="aceite_justificativa" value="A"> Aceita
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="aceite_justificativa" value="N"> Não aceita
                                            </label>
                                        </div>
                                    </div>
                                    <label class="col col-sm-2 text-right control-label">Observações</label>
                                    <div class="col-sm-5">
									<textarea name="observacoes_aceite" class="form-control" rows="3"
                                              style="width:100%;"></textarea>
                                    </div>
                                    <div class="col-sm-2">
                                        <button type="button" class="btn btn-sm btn-success" id="btnSaveApontamentoWeb2"
                                                onclick="saveApontamentoWeb2();">Salvar
                                        </button>
                                        <button type="button" class="btn btn-sm btn-default"
                                                id="btnFecharApontamentoWeb2"
                                                onclick="closeApontamentoWeb2();">Fechar
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <form id="form_apontamento_web_edit_3" class="form-horizontal"
                              style="display: none; border: 1px solid #d9534f; border-radius: 4px;">
                            <input type="hidden" name="id" value="">
                            <div class="form-body">
                                <div class="row">
                                    <label class="col col-sm-4">
                                        <h4 class="text-danger">Preencha os campos</h4>
                                    </label>
                                    <label class="col col-sm-3 text-right control-label">Qtde. horas trabalho</label>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control text-center hora_completa"
                                               name="total_horas">
                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <button type="button" class="btn btn-success" id="btnSaveApontamentoWeb3"
                                                onclick="saveApontamentoWeb3();">Salvar
                                        </button>
                                        <button type="button" class="btn btn-default"
                                                id="btnFecharApontamentoWeb3" onclick="closeApontamentoWeb3();">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <label class="col col-sm-2 text-right control-label">Data/hora entrada</label>
                                    <div class="col-sm-2" style="padding-right: 0;">
                                        <input type="text" class="form-control text-center data" name="data_entrada"
                                               placeholder="dd/mm/aaaa" onchange="setTotalHorasApontamentoWeb();">
                                    </div>
                                    <div class="col-sm-2" style="padding-left: 5px;">
                                        <input type="text" class="form-control text-center hora_completa"
                                               name="hora_entrada" placeholder="hh:mm:ss"
                                               onchange="setTotalHorasApontamentoWeb();">
                                    </div>

                                    <label class="col col-sm-2 text-right control-label">Data/hora saída</label>
                                    <div class="col-sm-2" style="padding-right: 0;">
                                        <input type="text" class="form-control text-center data" name="data_saida"
                                               placeholder="dd/mm/aaaa" onchange="setTotalHorasApontamentoWeb();">
                                    </div>
                                    <div class="col-sm-2" style="padding-left: 5px;">
                                        <input type="text" class="form-control text-center hora_completa"
                                               name="hora_saida" placeholder="hh:mm:ss"
                                               onchange="setTotalHorasApontamentoWeb();">
                                    </div>
                                </div>
                                <div class="row">
                                    <br>
                                    <label class="col col-sm-2 text-right control-label">Gap entrada/saída</label>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control text-center hora_completa"
                                               name="saldo_horas_2" placeholder="hh:mm:ss">
                                    </div>
                                    <label class="col col-sm-2 text-right control-label">Banco de horas</label>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control text-center hora_completa"
                                               name="banco_horas" placeholder="hh:mm:ss">
                                    </div>
                                    <label class="col col-sm-2 text-right control-label">Desconto em folha</label>
                                    <div class="col-sm-2">
                                        <input type="text" class="form-control text-center hora_completa"
                                               name="descontos_folha" placeholder="hh:mm:ss">
                                    </div>
                                </div>
                            </div>
                        </form>
                        <table id="table_apontamento_web_2" class="table table-hover table-condensed table-bordered"
                               style="width: 100%; border-spacing: 0;">
                            <thead>
                            <tr>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Colaborador(a)
                                </th>
                                <th colspan="3" class="warning text-center">
                                    Entrada
                                </th>
                                <th colspan="3" class="warning text-center">
                                    Saída
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Latitude
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Longitude
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Qtde. horas trabalho
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Gap Ent./Saí.
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Banco horas
                                </th>
                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Desc. folha
                                </th>
                                <th colspan="5" class="warning text-center">
                                    Tratamento
                                </th>

                                <th rowspan="2" class="warning" style="vertical-align: middle;">
                                    Ações
                                </th>
                            </tr>
                            <tr>
                                <th class="warning">Dia/mês</th>
                                <th class="warning">Hora</th>
                                <th class="warning">Tipo evento</th>
                                <th class="warning">Dia/mês</th>
                                <th class="warning">Hora</th>
                                <th class="warning">Tipo evento</th>
                                <th class="warning">Justificativa</th>
                                <th class="warning">Status</th>
                                <th class="warning">Data/hora</th>
                                <th class="warning">Responsável</th>
                                <th class="warning">Observações</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_pagamento_prestador" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Planilha de pagamento de prestador de serviço</h3>
                    </div>
                    <div class="modal-body form">
                        <br>
                        <div class="row" style="margin: 0 2px;">
                            <div class="col-sm-12">
                                <form action="#" id="form_pagamento_prestador" class="form-horizontal">
                                    <input type="hidden" value="" name="id"/>
                                    <input type="hidden" value="" name="id_usuario_aprovador_pagto"/>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">N&ordm; nota fiscal</label>
                                        <div class="col-md-2">
                                            <input name="nota_fiscal_pagto" type="text" value=""
                                                   class="form-control">
                                        </div>
                                        <label class="control-label col-md-1">Status</label>
                                        <div class="col-md-4">
                                            <select name="status_pagto" class="form-control">
                                                <option value="">Validar valor</option>
                                                <option value="1">Eu concordo com o valor a ser pago</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3 text-right">
                                            <button type="button" id="btnSavePagamentoPrestador"
                                                    onclick="savePagamentoPrestador()" class="btn btn-success">Salvar
                                            </button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Data emissão</label>
                                        <div class="col-md-2">
                                            <input name="data_emissao_pagto" type="text" value=""
                                                   class="form-control text-center data" placeholder="dd/mm/aaaa">
                                        </div>
                                        <label class="control-label col-md-1 text-nowrap">Cód. alfa</label>
                                        <div class="col-md-3">
                                            <input name="codigo_alfa_pagto" type="text" value=""
                                                   class="form-control">
                                        </div>
                                        <div class="col-md-4 text-right">
                                            <button type="button" id="btnRecalcularPagamentoPrestador"
                                                    onclick="recalcularPagamentoPrestador()"
                                                    class="btn btn-info">Recalcular dados
                                            </button>
                                            <?php if ($this->session->userdata('tipo') != 'funcionario' or in_array($this->session->userdata('nivel'), [1, 4, 7, 8, 9, 10, 16, 18])): ?>
                                                <button type="button" id="btnAprovarPagamentoPrestador"
                                                        onclick="aprovarPagamentoPrestador()" class="btn btn-success">
                                                    Aprovar pagto.
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Justificativa</label>
                                        <div class="col-md-9">
                                            <input name="justificativa_pagto" type="text" value=""
                                                   class="form-control">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2 text-nowrap">Data liberação pagto.</label>
                                        <div class="col-md-2">
                                            <input name="data_liberacao_pagto" type="text" value=""
                                                   class="form-control text-center data">
                                        </div>
                                        <label class="control-label col-md-2 text-nowrap">Nome do aprovador</label>
                                        <div class="col-md-5">
                                            <input name="nome_aprovador_pagto" type="text" value=""
                                                   class="form-control" readonly>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2 text-nowrap">Data emissão nota</label>
                                        <div class="col-md-2">
                                            <input name="data_emissao_nota" type="text" value=""
                                                   class="form-control text-center data">
                                        </div>
                                        <label class="control-label col-md-2 text-nowrap">Data aprovação pagto.</label>
                                        <div class="col-md-3">
                                            <input name="data_aprovacao_pagto" type="text" value=""
                                                   class="form-control text-center data" readonly>
                                        </div>
                                    </div>
                                    <hr style="margin-top: 0px;">
                                    <div id="planilha_pagamento_prestador" class="row">

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_pagamento_prestadores" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Planilha de pagamento de prestadores de serviços</h3>
                    </div>
                    <div class="modal-body form">
                        <br>
                        <div class="row" style="margin: 0 2px;">
                            <div class="col-sm-12">
                                <form action="#" id="form_pagamento_prestadores" class="form-horizontal">
                                    <input type="hidden" value="" name="id"/>
                                    <input type="hidden" value="" name="id_usuario_aprovador_pagto"/>
                                    <input type="hidden" value="" name="recalculado"/>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2 text-nowrap">Nome do aprovador</label>
                                        <div class="col-md-5">
                                            <input name="nome_aprovador_pagto" type="text" value=""
                                                   class="form-control" readonly>
                                        </div>
                                        <label class="control-label col-md-2 text-nowrap">Data aprovação pagto.</label>
                                        <div class="col-md-3">
                                            <input name="data_aprovacao_pagto" type="text" value=""
                                                   class="form-control text-center data" readonly>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-12 text-right">
                                            <button type="button" id="btnSavePagamentoPrestador"
                                                    onclick="savePagamentoPrestadores()" class="btn btn-success">
                                                Salvar
                                            </button>
                                            <button type="button" id="btnRecalcularPagamentoPrestador"
                                                    onclick="recalcularPagamentoPrestadores()"
                                                    class="btn btn-info">Recalcular dados
                                            </button>
                                            <button type="button" id="btnAprovarPagamentoPrestador"
                                                    onclick="aprovarPagamentoPrestadores()" class="btn btn-success">
                                                Aprovar pagto.
                                            </button>
                                            <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                            </button>
                                        </div>
                                    </div>
                                    <hr style="margin-top: 0px;">
                                    <div id="planilha_pagamento_prestadores" class="row">

                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_legenda" role="dialog">
            <div class="modal-dialog" style="width: 74%">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Legenda de eventos</h3>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-xs-6">
                                <table>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #000; background-color: #fff200; padding: 4px; font-weight: bold;">
                                            FO
                                        </td>
                                        <td style="color: #000; background-color: #fff; padding: 4px; font-weight: bold; padding-left: 8px;">
                                            Folga
                                        </td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #000; background-color: #fff; padding: 4px; font-weight: bold;">
                                            HE
                                        </td>
                                        <td style="padding-left: 8px;"> Horário especial</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #000; background-color: #fff; padding: 4px; font-weight: bold;">
                                            FR
                                        </td>
                                        <td style="padding-left: 8px;"> Férias</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #d9534f; padding: 4px; font-weight: bold;">
                                            DL
                                        </td>
                                        <td style="padding-left: 8px;"> Desligamento</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #5cb85c; padding: 4px; font-weight: bold;">
                                            HF
                                        </td>
                                        <td style="padding-left: 8px;"> Horário fracionado</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #5cb85c; padding: 4px; font-weight: bold;">
                                            FJ
                                        </td>
                                        <td style="padding-left: 8px;"> Falta com atestado (abono)</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #d9534f; padding: 4px; font-weight: bold;">
                                            FN
                                        </td>
                                        <td style="padding-left: 8px;"> Falta sem atestado (desconto em pagamento)</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #d9534f; padding: 4px; font-weight: bold;">
                                            FC
                                        </td>
                                        <td style="padding-left: 8px;"> Falta a compensar (- banco horas)</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #5cb85c; padding: 4px; font-weight: bold;">
                                            FA
                                        </td>
                                        <td style="padding-left: 8px;"> Falta abonada</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #d9534f; padding: 4px; font-weight: bold;">
                                            AJ
                                        </td>
                                        <td style="padding-left: 8px;"> Atraso com atestado (abono)
                                        </td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #d9534f; padding: 4px; font-weight: bold;">
                                            AS
                                        </td>
                                        <td style="padding: 5px 8px 5px;"> Atraso sem atestado (desconto em pagamento)
                                        </td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #337ab7; padding: 4px; font-weight: bold;">
                                            AC
                                        </td>
                                        <td style="padding-left: 8px;"> Atraso/saída antecipada a compensar
                                        </td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #5cb85c; padding: 4px; font-weight: bold;">
                                            SJ
                                        </td>
                                        <td style="padding-left: 8px;"> Saída antecipada com atestado (abono)
                                        </td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #d9534f; padding: 4px; font-weight: bold;">
                                            SN
                                        </td>
                                        <td style="padding-left: 8px;"> Saída antecipada sem atestado (desconto em
                                            pagamento)
                                        </td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #5cb85c; padding: 4px; font-weight: bold;">
                                            EA
                                        </td>
                                        <td style="padding: 5px;"> Entrada antecipada (+ banco horas)</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="color: #fff; background-color: #5cb85c; padding: 4px; font-weight: bold;">
                                            SP
                                        </td>
                                        <td style="padding: 5px;"> Saída pós-horário (+ banco horas)</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="padding: 4px; color: #fff; background-color: #337ab7; font-weight: bold;">
                                            EX
                                        </td>
                                        <td style="padding-left: 8px;"> Hora extra</td>
                                    </tr>
                                    <tr style="border: 2px solid #fff;">
                                        <td class="text-center"
                                            style="padding: 4px; color: #fff; background-color: #337ab7; font-weight: bold;">
                                            BH
                                        </td>
                                        <td style="padding-left: 8px;"> Compensação banco de horas</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-xs-6">
                                <p style="text-indent: 17px;">
                                    Os documentos aceitos como atestados são:
                                </p>
                                <ul>
                                    <li>Atestado médico;</li>
                                    <li>Atestado odontológico;</li>
                                    <li>Notificação judicial;</li>
                                    <li>Notificação de órgãos oficiais;</li>
                                </ul>
                                <p style="text-indent: 17px;">
                                    Os atestados dos profissionais da área da saúde devem ser nominais ao
                                    colaborador, devendo condicionalmente conter assinatura e carimbo do
                                    profissional responsável.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Operacional ICOM';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url('assets/js/jquery.fileDownload-master/src/Scripts/jquery.fileDownload.js'); ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/adapters/jquery.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.maskMoney.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment-with-locales.min.js'); ?>"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>

<script>

    let table, table_totalizacao, table_avaliacao_performance, table_avaliacao_performance_2, table_apontamento_web,
        table_apontamento_web_2;
    let busca, save_method, demo1;
    let edicaoEvento = true;
    let form_avaliado_2_descricao;
    let form_avaliado_2_avaliacao_desempenho;
    let form_avaliado_2_plano_desenvolvimento_melhorias;
    let chartJsonDataCp, chartJsonMediaDataCp;
    let chartJsonDataMq, chartJsonMediaDataMq;
    let chartJsonDataDq1, chartJsonMediaDataDq1;
    let chartJsonDataDq2, chartJsonMediaDataDq2;
    let chartJsonDataDq3, chartJsonMediaDataDq3;
    let chartJsonDesempenhoGlobal, chartJsonMediaDesempenhoGlobal;

    function zerarPeso() {
        $.ajax({
            'url': '<?= site_url('icom/dimensoes_avaliacao/buscar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#zerar_peso').prop('disabled', true);
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#tab_avaliacoes2 input[name="' + key + '"]').val(String(value === null ? '' : value).replace('.', ','));
                });
                $('#tab_avaliacoes2 select, #tab_avaliacoes2 fieldset.form_avaliado_3_iq input').val('');
                $('#desempenho_cp, #desempenho_mq, #desempenho_dq, #desempenho_global').val('0,00');
                $('#desempenho_cp_valor, #desempenho_mq_valor, #desempenho_dq_valor').val('0,00');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#zerar_peso').prop('disabled', false);
            }
        });
    }

    //$('#tab_avaliacoes2 .form_avaliado_3_cp select, #tab_avaliacoes2 .form_avaliado_3_mq select, #tab_avaliacoes2 .form_avaliado_3_dq select').on('change', function () {
    //    setTimeout(consolidarPesos(), 2000);
    //    $.ajax({
    //        'url': '<?php //= site_url('icom/apontamento_desempenho/ajax_save') ?>//',
    //        'type': 'POST',
    //        'data': $('#form_avaliado_2').serialize(),
    //        'dataType': 'json',
    //        'beforeSend': function () {
    //            $('#btnSaveAvaliado2').text('Salvando...').attr('disabled', true);
    //        },
    //        'success': function (json) {
    //            if (json.status) {
    //                reloadTable();
    //                if (json.feedbacks) {
    //                    $('#form_avaliado_2 [name="id_feedback"]').html($(json.feedbacks).html());
    //                    $('#feedback_existente2').prop('checked', true);
    //                }
    //            } else if (json.erro) {
    //                alert(json.erro);
    //            }
    //        },
    //        'error': function (jqXHR, textStatus, errorThrown) {
    //            alert('Error adding / update data');
    //        },
    //        'complete': function () {
    //            $('#btnSaveAvaliado2').text('Salvar').attr('disabled', false);
    //        }
    //    });
    //});


    function consolidarPesos() {
        let cp1 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_comportamental_1"]').val().replace(',', '.'));
        let cp2 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_comportamental_2"]').val().replace(',', '.'));
        let cp3 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_comportamental_3"]').val().replace(',', '.'));
        let cp4 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_comportamental_4"]').val().replace(',', '.'));
        let cp5 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_comportamental_5"]').val().replace(',', '.'));
        let cp6 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_comportamental_6"]').val().replace(',', '.'));

        let somaPesosCp = 0;
        if (!$('#tab_avaliacoes2 select[name="comportamental_1"]').hasClass('hidden_select')) {
            somaPesosCp += cp1;
        }
        if (!$('#tab_avaliacoes2 select[name="comportamental_2"]').hasClass('hidden_select')) {
            somaPesosCp += cp2;
        }
        if (!$('#tab_avaliacoes2 select[name="comportamental_3"]').hasClass('hidden_select')) {
            somaPesosCp += cp3;
        }
        if (!$('#tab_avaliacoes2 select[name="comportamental_4"]').hasClass('hidden_select')) {
            somaPesosCp += cp4;
        }
        if (!$('#tab_avaliacoes2 select[name="comportamental_5"]').hasClass('hidden_select')) {
            somaPesosCp += cp5;
        }
        if (!$('#tab_avaliacoes2 select[name="comportamental_6"]').hasClass('hidden_select')) {
            somaPesosCp += cp6;
        }

        let indexCp1 = $('#tab_avaliacoes2 select[name="comportamental_1"] option:selected')[0];
        if (indexCp1 === undefined) {
            indexCp1 = $('#tab_avaliacoes2 select[name="comportamental_1"] option:eq(0)')[0];
        }
        let indexCp2 = $('#tab_avaliacoes2 select[name="comportamental_2"] option:selected')[0];
        if (indexCp2 === undefined) {
            indexCp2 = $('#tab_avaliacoes2 select[name="comportamental_2"] option:eq(0)')[0];
        }
        let indexCp3 = $('#tab_avaliacoes2 select[name="comportamental_3"] option:selected')[0];
        if (indexCp3 === undefined) {
            indexCp3 = $('#tab_avaliacoes2 select[name="comportamental_3"] option:eq(0)')[0];
        }
        let indexCp4 = $('#tab_avaliacoes2 select[name="comportamental_4"] option:selected')[0];
        if (indexCp4 === undefined) {
            indexCp4 = $('#tab_avaliacoes2 select[name="comportamental_4"] option:eq(0)')[0];
        }
        let indexCp5 = $('#tab_avaliacoes2 select[name="comportamental_5"] option:selected')[0];
        if (indexCp5 === undefined) {
            indexCp5 = $('#tab_avaliacoes2 select[name="comportamental_5"] option:eq(0)')[0];
        }
        let indexCp6 = $('#tab_avaliacoes2 select[name="comportamental_6"] option:selected')[0];
        if (indexCp6 === undefined) {
            indexCp6 = $('#tab_avaliacoes2 select[name="comportamental_6"] option:eq(0)')[0];
        }

        let pesosCp = [];
        let valoresCp = [];
        let somaCpNaoSeAplica = 0;
        if (indexCp1.text === 'Não se aplica') {
            somaCpNaoSeAplica += cp1;
        } else if (indexCp1.value !== '') {
            pesosCp.push(cp1);
            valoresCp.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="comportamental_1"]').val()));
        }
        if (indexCp2.text === 'Não se aplica') {
            somaCpNaoSeAplica += cp2;
        } else if (indexCp2.value !== '') {
            pesosCp.push(cp2);
            valoresCp.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="comportamental_2"]').val()));
        }
        if (indexCp3.text === 'Não se aplica') {
            somaCpNaoSeAplica += cp3;
        } else if (indexCp3.value !== '') {
            pesosCp.push(cp3);
            valoresCp.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="comportamental_3"]').val()));
        }
        if (indexCp4.text === 'Não se aplica') {
            somaCpNaoSeAplica += cp4;
        } else if (indexCp4.value !== '') {
            pesosCp.push(cp4);
            valoresCp.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="comportamental_4"]').val()));
        }
        if (indexCp5.text === 'Não se aplica') {
            somaCpNaoSeAplica += cp5;
        } else if (indexCp5.value !== '') {
            pesosCp.push(cp5);
            valoresCp.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="comportamental_5"]').val()));
        }
        if (indexCp6.text === 'Não se aplica') {
            somaCpNaoSeAplica += cp6;
        } else if (indexCp6.value !== '') {
            pesosCp.push(cp6);
            valoresCp.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="comportamental_6"]').val()));
        }

        let pesoCpNaoSeAplica = 0;
        if (pesosCp.length > 0) {
            pesoCpNaoSeAplica = somaCpNaoSeAplica / pesosCp.length;
        }
        pesosCp = pesosCp.map((num, index) => num * valoresCp[index] + pesoCpNaoSeAplica * valoresCp[index]);
        let pesoCp = pesosCp.reduce((a, b) => a + b, 0);
        if (isNaN(pesoCp)) {
            pesoCp = 0;
        }


        let mq1 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_1"]').val().replace(',', '.'));
        let mq2 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_2"]').val().replace(',', '.'));
        let mq3 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_3"]').val().replace(',', '.'));
        let mq4 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_4"]').val().replace(',', '.'));
        let mq5 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_5"]').val().replace(',', '.'));
        let mq6 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_6"]').val().replace(',', '.'));
        let mq7 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_7"]').val().replace(',', '.'));
        let mq8 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_8"]').val().replace(',', '.'));
        let mq9 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_9"]').val().replace(',', '.'));
        let mq10 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_10"]').val().replace(',', '.'));
        let mq11 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_11"]').val().replace(',', '.'));
        let mq12 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_12"]').val().replace(',', '.'));
        let mq13 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_13"]').val().replace(',', '.'));
        let mq14 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_14"]').val().replace(',', '.'));
        let mq15 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_qualidade_15"]').val().replace(',', '.'));

        let somaPesosMq = 0;
        if (!$('#tab_avaliacoes2 select[name="qualidade_1"]').hasClass('hidden_select')) {
            somaPesosMq += mq1;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_2"]').hasClass('hidden_select')) {
            somaPesosMq += mq2;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_3"]').hasClass('hidden_select')) {
            somaPesosMq += mq3;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_4"]').hasClass('hidden_select')) {
            somaPesosMq += mq4;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_5"]').hasClass('hidden_select')) {
            somaPesosMq += mq5;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_6"]').hasClass('hidden_select')) {
            somaPesosMq += mq6;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_7"]').hasClass('hidden_select')) {
            somaPesosMq += mq7;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_8"]').hasClass('hidden_select')) {
            somaPesosMq += mq8;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_9"]').hasClass('hidden_select')) {
            somaPesosMq += mq9;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_10"]').hasClass('hidden_select')) {
            somaPesosMq += mq10;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_11"]').hasClass('hidden_select')) {
            somaPesosMq += mq11;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_12"]').hasClass('hidden_select')) {
            somaPesosMq += mq12;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_13"]').hasClass('hidden_select')) {
            somaPesosMq += mq13;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_14"]').hasClass('hidden_select')) {
            somaPesosMq += mq14;
        }
        if (!$('#tab_avaliacoes2 select[name="qualidade_15"]').hasClass('hidden_select')) {
            somaPesosMq += mq15;
        }

        mq1 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_1"]').val());
        mq2 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_2"]').val());
        mq3 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_3"]').val());
        mq4 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_4"]').val());
        mq5 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_5"]').val());
        mq6 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_6"]').val());
        mq7 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_7"]').val());
        mq8 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_8"]').val());
        mq9 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_9"]').val());
        mq10 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_10"]').val());
        mq11 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_11"]').val());
        mq12 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_12"]').val());
        mq13 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_13"]').val());
        mq14 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_14"]').val());
        mq15 *= parseFloat(0 + $('#tab_avaliacoes2 select[name="qualidade_15"]').val());

        let pesoMq = (mq1 + mq2 + mq3 + mq4 + mq5 + mq6 + mq7 + mq8 + mq9 + mq10 + mq11 + mq12 + mq13 + mq14 + mq15);
        if (isNaN(pesoMq)) {
            pesoMq = 0;
        }

        let dq1 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_1"]').val().replace(',', '.'));
        let dq2 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_2"]').val().replace(',', '.'));
        let dq3 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_3"]').val().replace(',', '.'));
        let dq4 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_4"]').val().replace(',', '.'));
        let dq5 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_5"]').val().replace(',', '.'));
        let dq6 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_6"]').val().replace(',', '.'));
        let dq7 = parseFloat(0 + $('#tab_avaliacoes2 input[name="peso_infraestrutura_7"]').val().replace(',', '.'));

        let somaPesosDq = 0;
        if (!$('#tab_avaliacoes2 select[name="infraestrutura_1"]').hasClass('hidden_select')) {
            somaPesosDq += dq1;
        }
        if (!$('#tab_avaliacoes2 select[name="infraestrutura_2"]').hasClass('hidden_select')) {
            somaPesosDq += dq2;
        }
        if (!$('#tab_avaliacoes2 select[name="infraestrutura_3"]').hasClass('hidden_select')) {
            somaPesosDq += dq3;
        }
        if (!$('#tab_avaliacoes2 select[name="infraestrutura_4"]').hasClass('hidden_select')) {
            somaPesosDq += dq4;
        }
        if (!$('#tab_avaliacoes2 select[name="infraestrutura_5"]').hasClass('hidden_select')) {
            somaPesosDq += dq5;
        }
        if (!$('#tab_avaliacoes2 select[name="infraestrutura_6"]').hasClass('hidden_select')) {
            somaPesosDq += dq6;
        }
        // if (!$('#tab_avaliacoes2 select[name="infraestrutura_7"]').hasClass('hidden_select')) {
        //     somaPesosDq += dq7;
        // }

        let indexDq1 = $('#tab_avaliacoes2 select[name="infraestrutura_1"] option:selected')[0];
        if (indexDq1 === undefined) {
            indexDq1 = $('#tab_avaliacoes2 select[name="infraestrutura_1"] option:eq(0)')[0];
        }
        let indexDq2 = $('#tab_avaliacoes2 select[name="infraestrutura_2"] option:selected')[0];
        if (indexDq2 === undefined) {
            indexDq2 = $('#tab_avaliacoes2 select[name="infraestrutura_2"] option:eq(0)')[0];
        }
        let indexDq3 = $('#tab_avaliacoes2 select[name="infraestrutura_3"] option:selected')[0];
        if (indexDq3 === undefined) {
            indexDq3 = $('#tab_avaliacoes2 select[name="infraestrutura_3"] option:eq(0)')[0];
        }
        let indexDq4 = $('#tab_avaliacoes2 select[name="infraestrutura_4"] option:selected')[0];
        if (indexDq4 === undefined) {
            indexDq4 = $('#tab_avaliacoes2 select[name="infraestrutura_4"] option:eq(0)')[0];
        }
        let indexDq5 = $('#tab_avaliacoes2 select[name="infraestrutura_5"] option:selected')[0];
        if (indexDq5 === undefined) {
            indexDq5 = $('#tab_avaliacoes2 select[name="infraestrutura_5"] option:eq(0)')[0];
        }
        let indexDq6 = $('#tab_avaliacoes2 select[name="infraestrutura_6"] option:selected')[0];
        if (indexDq6 === undefined) {
            indexDq6 = $('#tab_avaliacoes2 select[name="infraestrutura_6"] option:eq(0)')[0];
        }
        let indexDq7 = $('#tab_avaliacoes2 select[name="infraestrutura_7"] option:selected')[0];
        if (indexDq7 === undefined) {
            indexDq7 = $('#tab_avaliacoes2 select[name="infraestrutura_7"] option:eq(0)')[0];
        }

        let pesosDq = [];
        let valoresDq = [];
        let somaDqNaoSeAplica = 0;
        if (indexDq1.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq1;
        } else if (indexDq1.value !== '') {
            pesosDq.push(dq1);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_1"]').val()));
        }
        if (indexDq2.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq2;
        } else if (indexDq2.value !== '') {
            pesosDq.push(dq2);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_2"]').val()));
        }
        if (indexDq3.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq3;
        } else if (indexDq3.value !== '') {
            pesosDq.push(dq3);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_3"]').val()));
        }
        if (indexDq4.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq4;
        } else if (indexDq4.value !== '') {
            pesosDq.push(dq4);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_4"]').val()));
        }
        if (indexDq5.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq5;
        } else if (indexDq5.value !== '') {
            pesosDq.push(dq5);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_5"]').val()));
        }
        if (indexDq6.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq6;
        } else if (indexDq6.value !== '') {
            pesosDq.push(dq6);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_6"]').val()));
        }
        if (indexDq7.text === 'Não se aplica') {
            somaDqNaoSeAplica += dq7;
        } else if (indexDq7.value !== '') {
            pesosDq.push(dq7);
            valoresDq.push(parseFloat(0 + $('#tab_avaliacoes2 select[name="infraestrutura_7"]').val()));
        }

        let pesoDqNaoSeAplica = 0;
        if (pesosDq.length > 0) {
            pesoDqNaoSeAplica = somaDqNaoSeAplica / pesosDq.length;
        }
        pesosDq = pesosDq.map((num, index) => num * valoresDq[index] + pesoDqNaoSeAplica * valoresDq[index]);
        let pesoDq = pesosDq.reduce((a, b) => a + b, 0);
        if (isNaN(pesoDq)) {
            pesoDq = 0;
        }

        $('#desempenho_cp').val((100 / Math.max(1, somaPesosCp) * pesoCp).toFixed(3).replace('.', ','));
        $('#desempenho_mq').val((100 / Math.max(1, somaPesosMq) * pesoMq).toFixed(3).replace('.', ','));
        $('#desempenho_dq').val((100 / Math.max(1, somaPesosDq) * pesoDq).toFixed(3).replace('.', ','));
        $('#desempenho_cp_valor').val(pesoCp.toFixed(3).replace('.', ','));
        $('#desempenho_mq_valor').val(pesoMq.toFixed(3).replace('.', ','));
        $('#desempenho_dq_valor').val(pesoDq.toFixed(3).replace('.', ','));
        $('#desempenho_global').val((pesoCp + pesoMq + pesoDq).toFixed(3).replace('.', ','));
    }

    $('.form_avaliado_3_cp .evento_critico').on('change', function () {
        $('.form_avaliado_3_cp select, .form_avaliado_3_cp input.form-control').prop('disabled', $('.form_avaliado_3_cp .evento_critico:checked').length > 0);
    })

    $('.form_avaliado_3_mq .evento_critico').on('change', function () {
        $('.form_avaliado_3_mq select, .form_avaliado_3_mq input.form-control').prop('disabled', $('.form_avaliado_3_mq .evento_critico:checked').length > 0);
    })

    $('.data').mask('00/00/0000');
    $('.hora').mask('00:00');
    $('.hora_completa').mask('00:00:00');
    $('.banco_horas').mask('Z00:00', {
        'translation': {
            'Z': {
                'pattern': /[\-\+]/, 'optional': true
            }
        }
    });
    $('.hora_mes').mask('#00:00', {'reverse': true});
    $('.horas2').mask('Z###00:00', {
        'reverse': true,
        'translation': {
            ':': {
                'pattern': /:-/, 'optional': true
            },
            '0': {
                'pattern': /[0-9]-/, 'optional': true
            },
            '#': {
                'pattern': /[0-9]-/, 'optional': true
            },
            'Z': {
                'pattern': /-/, 'optional': true
            }
        }
    });
    $('.valor').mask('##.###.##0,00', {'reverse': true});
    $('.numero').mask('00000000000');
    $('.percentual').mask('##0,00', {'reverse': true});

    $('.descritivo_feedback').ckeditor({
        'height': '150',
        'toolbarGroups': [{
            'name': 'basicstyles',
            'groups': ['basicstyles']
        },
            {
                'name': 'links',
                'groups': ['links']
            },
            {
                'name': 'paragraph',
                'groups': ['list']
            },
            // {
            // 	'name': 'insert',
            // 	'groups': ['insert']
            // },
            {
                'name': 'styles',
                'groups': ['styles']
            },
            {
                'name': 'about',
                'groups': ['about']
            }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
        'removeButtons': 'Strike,Subscript,Superscript,NewPage,Preview,Save,Anchor,Styles,Specialchar,Flash,PageBreak,Slideshow'
    });

    $('.descritivo_feedback_2').ckeditor({
        'height': '400',
        'toolbarGroups': [{
            'name': 'basicstyles',
            'groups': ['basicstyles']
        },
            {
                'name': 'links',
                'groups': ['links']
            },
            {
                'name': 'paragraph',
                'groups': ['list']
            },
            // {
            // 	'name': 'insert',
            // 	'groups': ['insert']
            // },
            {
                'name': 'styles',
                'groups': ['styles']
            },
            {
                'name': 'about',
                'groups': ['about']
            }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
        'removeButtons': 'Strike,Subscript,Superscript,NewPage,Preview,Save,Anchor,Styles,Specialchar,Flash,PageBreak,Slideshow'
    });

    $('.nav a[href="#tab_evolucao_cp"]').on('shown.bs.tab', function () {
        if ($('#linechart_evolucao').html() === '') {
            drawChartEvolucaoCp(chartJsonDataCp, chartJsonMediaDataCp);
        }
        drawChartEvolucaoDq4(chartJsonDesempenhoGlobal, chartJsonMediaDesempenhoGlobal);
    })

    $('.nav a[href="#tab_evolucao_mq"]').on('shown.bs.tab', function () {
        drawChartEvolucaoMq(chartJsonDataMq, chartJsonMediaDataMq);
    })

    $('.nav a[href="#tab_evolucao_dq"]').on('shown.bs.tab', function () {
        drawChartEvolucaoDq1(chartJsonDataDq1, chartJsonMediaDataDq1);
        drawChartEvolucaoDq2(chartJsonDataDq2, chartJsonMediaDataDq2);
        drawChartEvolucaoDq3(chartJsonDataDq3, chartJsonMediaDataDq3);

    })

    $(document).ready(function () {
        google.charts.load('current', {'packages': ['controls'], 'language': 'pt-br'});
        google.charts.setOnLoadCallback(drawChartEvolucaoCp);
        google.charts.setOnLoadCallback(drawChartEvolucaoMq);
        google.charts.setOnLoadCallback(drawChartEvolucaoDq1);
        google.charts.setOnLoadCallback(drawChartEvolucaoDq2);
        google.charts.setOnLoadCallback(drawChartEvolucaoDq3);
        google.charts.setOnLoadCallback(drawChartEvolucaoDq4);

        busca = $('#busca').serialize();
        var language = "<?= base_url('assets/datatables/lang_pt-br.json'); ?>";


        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [1, 'asc'],
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': language
            },
            'ajax': {
                'url': '<?= site_url('icom/apontamento_eventos/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.supervisor = $('#supervisor').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#mes_ano').html(json.calendar.mes_ano[0].toUpperCase() + json.calendar.mes_ano.slice(1));

                    const dt1 = new Date();
                    const dt2 = new Date();
                    dt2.setFullYear(json.calendar.ano, (json.calendar.mes - 1));

                    let semana = 1;
                    const colunasUsuario = 5;
                    for (let i = 1; i <= 31; i++) {
                        if (i > 28) {
                            if (i > json.calendar.qtde_dias) {
                                table.column(i + colunasUsuario).visible(false, false);
                                continue;
                            } else {
                                table.column(i + colunasUsuario).visible(true, false);
                            }
                        }
                        const coluna = $(table.columns(i + colunasUsuario).header());
                        coluna.removeClass('text-danger').css('background-color', '');
                        coluna.attr({
                            'data-dia': json.calendar.ano + '-' + json.calendar.mes + '-' + coluna.text(),
                            'data-mes_ano': json.calendar.semana[semana] + ', ' + coluna.text() + '/' + json.calendar.mes + '/' + json.calendar.ano,
                            'title': json.calendar.semana[semana] + ', ' + coluna.text() + ' de ' + json.calendar.mes_ano.replace(' ', ' de ')
                        });
                        if (json.calendar.semana[semana] === 'Sábado' || json.calendar.semana[semana] === 'Domingo') {
                            coluna.addClass('text-danger').css('background-color', '#dbdbdb');
                        }
                        if ((dt1.getTime() === dt2.getTime()) && dt1.getDate() === i) {
                            coluna.css('background-color', '#0f0');
                        }
                        if (i % 7 === 0) {
                            semana = 1;
                        } else {
                            semana++;
                        }
                        if (json.data.length > 0) {
                            coluna.css('cursor', 'pointer').on('click', function () {
                                $('#data_evento').html(this.dataset.mes_ano);
                                $('#form_eventos [name="data"]').val(this.dataset.dia);
                                $('#modal_eventos').modal('show');
                            });
                        }
                    }
                    if (json.data.length > 0) {
                        $('#dias').html('<strong>Dias</strong> (clique em um dia do mês para replicar/limpar feriados ou emendas de feriados)');
                    } else {
                        $('#dias').html('<strong>Dias</strong>');
                    }
                    if (json.draw === 1) {
                        $("#legenda").html('<button type="button" title="Mostrar legenda de eventos" data-toggle="modal" data-target="#modal_legenda" style="margin: 15px 10px 0;" class="btn btn-default btn-sm">' +
                            '<i class="glyphicon glyphicon-exclamation-sign"></i> <span class="hidden-xs"> Mostrar legenda de eventos</span>' +
                            '</button>');
                    }
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('evento').css({
                            'cursor': 'normal',
                            'vertical-align': 'middle'
                        }).on('click', function () {
                            // editAlocado(rowData[37]);
                        });
                        $(td).html(rowData[col]);
                        // $(td).html('<a>' + rowData[col] + '</a>');
                    },
                    'width': '100%',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'visible': false,
                    'targets': [2]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [3]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        const banco_horas_2 = rowData[col] !== null ? parseFloat(rowData[col].replace(':', '.')) : 0;
                        if (banco_horas_2 > 5) {
                            $(td).css({'color': '#fff', 'background-color': '#28a745'});
                        } else if (banco_horas_2 > 0) {
                            $(td).css({'background-color': '#d4edda'});
                        } else if (banco_horas_2 < (-5)) {
                            $(td).css({'color': '#fff', 'background-color': '#dc3545'});
                        } else if (banco_horas_2 < 0) {
                            $(td).css({'background-color': '#f8d7da'});
                        }
                        $(td).addClass('evento').css({
                            'cursor': 'pointer',
                            'vertical-align': 'middle'
                        }).on('click', function () {
                            editBancoHoras2(rowData[37]);
                        });
                        if (banco_horas_2 < (-5) || banco_horas_2 > 5) {
                            $(td).html(rowData[col]);
                        } else {
                            $(td).html('<a>' + rowData[col] + '</a>');
                        }
                    },
                    'className': 'text-center text-nowrap',
                    'visible': false,
                    'targets': [4]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        const desconto_folha = rowData[col] !== null ? parseFloat(rowData[col].replace(':', '.')) : 0;
                        if (desconto_folha > 5) {
                            $(td).css({'color': '#fff', 'background-color': '#28a745'});
                        } else if (desconto_folha > 0) {
                            $(td).css({'background-color': '#d4edda'});
                        } else if (desconto_folha < (-5)) {
                            $(td).css({'color': '#fff', 'background-color': '#dc3545'});
                        } else if (desconto_folha < 0) {
                            $(td).css({'background-color': '#f8d7da'});
                        }
                        $(td).addClass('evento').css({
                            'cursor': 'pointer',
                            'vertical-align': 'middle'
                        }).on('click', function () {
                            editDescontoFolha(rowData[37]);
                        });
                        if (desconto_folha < (-5) || desconto_folha > 5) {
                            $(td).html(rowData[col]);
                        } else {
                            $(td).html('<a>' + rowData[col] + '</a>');
                        }
                    },
                    'className': 'text-center text-nowrap',
                    'visible': false,
                    'targets': [5]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col]) {
                            if (rowData[col].tipo_evento === 'DL' || rowData[col].tipo_evento === 'FN' || rowData[col].tipo_evento === 'FC' || rowData[col].tipo_evento === 'FA' || rowData[col].tipo_evento === 'SN' || rowData[col].tipo_evento === 'AS') {
                                $(td).css({'color': '#fff', 'background-color': '#d43f3a'});
                            } else if (rowData[col].tipo_evento === 'EX' || rowData[col].tipo_evento === 'BH' || rowData[col].tipo_evento === 'AC') {
                                $(td).css({'color': '#fff', 'background-color': '#337ab7'});
                            } else if (rowData[col].tipo_evento === 'FO' || rowData[col].tipo_evento === 'HE' || rowData[col].tipo_evento === 'FR') {
                                $(td).css({'color': '#000', 'background-color': '#fff'});
                            } else if (rowData[col].tipo_evento === 'HF' && rowData[col].horario_entrada === null && rowData[col].horario_saida === null && rowData[col].horario_entrada_2 === null && rowData[col].horario_saida_2 === null) {
                                // $(td).css({'background-color': '#f8d7da'});
                                $(td).css({'color': '#000', 'background-color': '#fff'});
                            } else if (rowData[col].tipo_evento !== 'PN') {
                                $(td).css({'color': '#fff', 'background-color': '#47a447'});
                            }
                        } else if ($(table.column(col).header()).hasClass('text-danger')) {
                            $(td).css('background-color', '#e9e9e9');
                        } else if (rowData[col].length === 0 && moment().isAfter(table.column(col).header().dataset.dia)) {
                            $(td).css('background-color', '#f8d7da');
                        }

                        $(td).popover({
                            'container': 'body',
                            'placement': 'auto bottom',
                            'trigger': 'hover',
                            'content': function () {
                                if (rowData[col].length === 0) {
                                    return '<span style="color: #aaa;">' + table.column(col).header().title + '<br>Vazio</span>';
                                } else {
                                    return table.column(col).header().title + '<br><strong>Eventos cadastrados:</strong> ' + rowData[col].tipo_evento +
                                        (rowData[col].horario_entrada !== null ? '<br><strong>Horário entrada M:</strong> ' + rowData[col].horario_entrada + 'h' : '') +
                                        (rowData[col].horario_saida !== null ? '<br><strong>Horário saída M:</strong> ' + rowData[col].horario_saida + 'h' : '') +
                                        (rowData[col].horario_entrada_2 !== null ? '<br><strong>Horário entrada T:</strong> ' + rowData[col].horario_entrada_2 + 'h' : '') +
                                        (rowData[col].horario_saida_2 !== null ? '<br><strong>Horário saída T:</strong> ' + rowData[col].horario_saida_2 + 'h' : '') +
                                        (rowData[col].horario_entrada_3 !== null ? '<br><strong>Horário entrada N:</strong> ' + rowData[col].horario_entrada_3 + 'h' : '') +
                                        (rowData[col].horario_saida_3 !== null ? '<br><strong>Horário saída N:</strong> ' + rowData[col].horario_saida_3 + 'h' : '');
                                }
                            },
                            'html': true
                        });
                        $(td).addClass('evento').css({
                            'cursor': 'pointer',
                            'vertical-align': 'middle'
                        }).on('click', function () {
                            $(td).popover('hide');
                            editEvento(rowData[37], col - 5);
                        });
                        $(td).html(rowData[col].tipo_evento === 'PN' ? '' : rowData[col].tipo_evento);
                    },
                    'className': 'text-center',
                    // 'visible': false,
                    'orderable': false,
                    'searchable': false,
                    'targets': 'date-width'
                }
            ]
        });

        table_totalizacao = $('#table_totalizacao').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [0, 'asc'],
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': language
            },
            'ajax': {
                'url': '<?= site_url('icom/apontamento_totalizacao/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.id_usuario = $('#colaborador').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#colaborador').html($(json.colaboradores).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css({'cursor': 'pointer', 'font-weight': 'bold'}).on('click', function () {
                            editPagamentoPrestador(rowData[9]);
                        });
                        $(td).html('<a>' + rowData[col] + '</a>');
                        if (rowData[10] === '1') {
                            $(td).css({'background-color': '#28a745'}).find('a').css({'color': '#fff'});
                        }
                    },
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [3, 7]
                },
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8]
                }
            ],
            'preDrawCallback': function () {
                $('#pdfTotalizacao').prop('disabled', ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' || $('#busca [name="id_setor"]').val() === ''));
            }
        });

        /*table_avaliacao_performance = $('#table_avaliacao_performance').DataTable({
            'dom': "<'row'<'col-sm-4'l><'#legenda_av.col-sm-4'><'col-sm-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'order': [0, 'asc'],
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': language
            },
            'ajax': {
                'url': '<?php //echo site_url('icom/apontamento_desempenho_old/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.supervisor = $('#supervisor_av').val();
                    d.status = $('#status_av [name="status_av"]:checked').val()
                    return d;
                },
                'dataSrc': function (json) {
                    if (json.draw === 1) {
                        $("#legenda_av").html('<strong><span>AV</strong> - Avaliação de performace</span><br><span><strong>FB</strong> - Feedback do colaborador</span><br><span><strong>MO</strong> - Monitoria de qualidade</span>');
                    }

                    var col_ini = 2;
                    for (i = 0; i <= 12; i++) {
                        $(table_avaliacao_performance.context[0].aoHeader[2][i + col_ini].cell).html(json.abaixo_media[i]);
                        $(table_avaliacao_performance.context[0].aoHeader[3][i + col_ini].cell).html(json.acima_media[i]);
                        $(table_avaliacao_performance.column(i + col_ini).header()).html(json.media[i]);
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    /!*'createdCell': function (td, cellData, rowData, row, col) {
						$(td).css({
							'cursor': 'pointer'
						}).on('click', function () {
							editFeedback(rowData[14]);
						});
						$(td).html('<a>' + rowData[col] + '</a>');
					},*!/
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [1]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).css({
                                'color': rowData[col] < table_avaliacao_performance.context[0].json.media_real[col - 1] ? '#d9534f' : '#5cb85c'
                            }).html('<strong>' + (rowData[col]).toLocaleString('pt-BR', {
                                'minimumFractionDigits': 2,
                                'maximumFractionDigits': 2
                            }) + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'targets': [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14]
                }
            ],
            'preDrawCallback': function () {
                $('#pdfAvaliacaoPerformance').prop('disabled', ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' || $('#busca [name="id_setor"]').val() === ''));
            }
        });*/

        table_avaliacao_performance_2 = $('#table_avaliacao_performance_2').DataTable({
            'dom': "<'row'<'col-sm-4'l><'#legenda_av2.col-sm-4'><'col-sm-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'order': [0, 'asc'],
            'iDisplayLength': -1,
            'lengthChange': false,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': language
            },
            'ajax': {
                'url': '<?= site_url('icom/apontamento_desempenho/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.supervisor = $('#supervisor_av2').val();
                    d.status = $('#status_av2 [name="status_av"]:checked').val()
                    return d;
                },
                'dataSrc': function (json) {
                    let col_ini = 2;
                    const col_length = table_avaliacao_performance_2.context[0].aoColumns.length - col_ini - 1;
                    for (let i = 0; i <= col_length; i++) {
                        $(table_avaliacao_performance_2.context[0].aoHeader[2][i + col_ini].cell).html(json.igual_abaixo_media[i]);
                        $(table_avaliacao_performance_2.context[0].aoHeader[3][i + col_ini].cell).html(json.acima_media[i]);
                        $(table_avaliacao_performance_2.column(i + col_ini).header()).html(json.media[i]);
                    }
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center text-nowrap',
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'targets': [1]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            let grau = table_avaliacao_performance_2.context[0].json.quantitativo[col - 2];
                            const tipo = table_avaliacao_performance_2.context[0].json.quantitativo_tipos[col - 2];
                            let media = table_avaliacao_performance_2.context[0].json.media[col - 2];
                            let valueRowData;
                            // if (is_numeric(media)) {
                            // media = parseFloat(media.replace(',', '.').replace('%', ''));
                            // }
                            //let media = 0;
                            if (tipo === 'Data/hora') {
                                valueRowData = moment.duration(rowData[col]).asSeconds() * grau;
                                media = moment.duration(media).asSeconds() * grau;
                            } else if (tipo === 'Numérico' || tipo === 'Porcentagem') {
                                media = parseFloat('0' + media.replace(',', '.').replace('%', '')) * grau;
                                valueRowData = parseFloat('0' + rowData[col].replace(',', '.').replace('%', '')) * grau;
                            } else {
                                grau = 0;
                            }
                            $(td).css({
                                'color': grau === 0 ? '' : valueRowData < media ? '#d9534f' : (valueRowData > media ? '#5cb85c' : '')
                            }).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12]
                },
            ],
            'preDrawCallback': function () {
                $('#pdfAvaliacaoPerformance2').prop('disabled', ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' || $('#busca [name="id_setor"]').val() === ''));
            }
        });

        /*table_avaliacao_performance_2 = $('#table_avaliacao_performance_2').DataTable({
            'dom': "<'row'<'col-sm-4'l><'#legenda_av2.col-sm-4'><'col-sm-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'order': [0, 'asc'],
            'iDisplayLength': -1,
            'lengthChange': false,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': language
            },
            'ajax': {
                'url': '<?php //site_url('icom/apontamento_desempenho/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.supervisor = $('#supervisor_av2').val();
                    d.status = $('#status_av2 [name="status_av"]:checked').val()
                    return d;
                },
                'dataSrc': function (json) {
                    // if (json.draw === 1) {
                    //     $("#legenda_av2").html('<strong><span>AV</strong> - Avaliação de performace</span><br><span><strong>FB</strong> - Feedback do colaborador</span><br><span><strong>MQ</strong> - Monitoria de qualidade</span>');
                    // }

                    let col_ini = 2;
                    for (i = 0; i <= 21; i++) {
                        $(table_avaliacao_performance_2.context[0].aoHeader[2][i + col_ini].cell).html(json.abaixo_media[i]);
                        $(table_avaliacao_performance_2.context[0].aoHeader[3][i + col_ini].cell).html(json.acima_media[i]);
                        $(table_avaliacao_performance_2.column(i + col_ini).header()).html(json.media[i]);
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    /!*'createdCell': function (td, cellData, rowData, row, col) {
						$(td).css({
							'cursor': 'pointer'
						}).on('click', function () {
							editFeedback(rowData[14]);
						});
						$(td).html('<a>' + rowData[col] + '</a>');
					},*!/
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'visible': false,
                    'targets': [4, 5, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 18, 19, 20, 21, 22, 23, 24]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'visible': false,
                    'targets': [1]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).css({
                                'color': rowData[col] < table_avaliacao_performance_2.context[0].json.media_real[col - 2] ? '#d9534f' : '#5cb85c'
                            }).html('<strong>' + (rowData[col]).toLocaleString('pt-BR', {
                                'minimumFractionDigits': 2,
                                'maximumFractionDigits': 2
                            }) + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'targets': [2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 21, 22, 23]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).css({
                                'color': rowData[col] < table_avaliacao_performance_2.context[0].json.media_real[col - 1] ? '#d9534f' : '#5cb85c'
                            }).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'targets': [19, 20, 23, 24]
                }
            ],
            'preDrawCallback': function () {
                $('#pdfAvaliacaoPerformance2').prop('disabled', ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' || $('#busca [name="id_setor"]').val() === ''));
            }
        });*/

        /*table_apontamento_web = $('#table_apontamento_web').DataTable({
            'processing': true,
            'serverSide': true,
            'scrollX': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
            'order': [[0, 'asc']],
            'language': {
                'url': '<?php //echo base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?php //echo site_url('icom/apontamento_web_old/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.depto = $('#busca [name="id_depto"]').val();
                    d.area = $('#busca [name="id_area"]').val();
                    d.setor = $('#busca [name="id_setor"]').val();
                    d.status = $('#form_apontamento_web [name="status"]').val();
                    d.mes = $('#busca [name="mes"]').val();
                    d.ano = $('#busca [name="ano"]').val();
                    d.data_inicio = $('#form_apontamento_web [name="data_inicio"]').val();
                    d.data_termino = $('#form_apontamento_web [name="data_termino"]').val();
                    d.colaborador = $('#form_apontamento_web [name="colaborador"]').val();

                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_apontamento_web [name="colaborador"]').html($(json.colaboradores).html());
                    $('#pdfRelatorioFrequencia').prop('disabled', $('#form_apontamento_web [name="colaborador"]').val().length === 0);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [1, 2, 3, 4, 5, 6, 7, 9, 10]
                },
                {
                    'width': '15%',
                    'targets': [0, 10]
                },
                {
                    'width': '20%',
                    'targets': [7, 12]
                },
                {
                    'width': '30%',
                    'targets': [13]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[16] !== null && rowData[col].length > 0 && rowData[11] !== null) {
                            $(td).css('background-color', '#ff0');
                        }
                        $(td).css('cursor', 'pointer')
                            .html('<a>' + rowData[col] + '</a>')
                            .on('click', function () {
                                editApontamentoWeb(rowData[15]);
                            });
                    },
                    'targets': [9]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] === 'Manual') {
                            $(td).css('background-color', '#ff0');
                        }
                        $(td).css('cursor', 'pointer')
                            .html('<a>' + rowData[col] + '</a>')
                            .on('click', function () {
                                editApontamentoWeb(rowData[15]);
                            });
                    },
                    'className': 'text-center',
                    'targets': [10]
                }
            ]
        });*/

        table_apontamento_web_2 = $('#table_apontamento_web_2').DataTable({
            'processing': true,
            'serverSide': true,
            'scrollX': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500], [5, 10, 25, 50, 100, 500]],
            'order': [[0, 'asc']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('icom/apontamento_web/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.depto = $('#busca [name="id_depto"]').val();
                    d.area = $('#busca [name="id_area"]').val();
                    d.setor = $('#busca [name="id_setor"]').val();
                    d.status = $('#form_apontamento_web_2 [name="status"]').val();
                    d.mes = $('#busca [name="mes"]').val();
                    d.ano = $('#busca [name="ano"]').val();
                    d.data_inicio = $('#form_apontamento_web_2 [name="data_inicio"]').val();
                    d.data_termino = $('#form_apontamento_web_2 [name="data_termino"]').val();
                    d.colaborador = $('#form_apontamento_web_2 [name="colaborador"]').val();

                    return d;
                },
                'dataSrc': function (json) {
                    $('#form_apontamento_web_2 [name="colaborador"]').html($(json.colaboradores).html());
                    $('#pdfRelatorioFrequencia2').prop('disabled', $('#form_apontamento_web_2 [name="colaborador"]').val().length === 0);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8, 10, 11, 12, 13, 14]
                },
                {
                    'visible': false,
                    'targets': [7, 8, 13, 14, 15, 16, 17]
                },
                {
                    'width': '15%',
                    'targets': [0, 14]
                },
                {
                    'width': '20%',
                    'targets': [11, 16]
                },
                {
                    'width': '30%',
                    'targets': [17]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (col === 9) {
                            if (moment(rowData[col], 'HH:mm').hours() > 8 || isNaN(moment(rowData[col], 'HH:mm').hours())) {
                                $(td).css('background-color', '#ff0');
                            }
                        }
                        $(td).css('cursor', 'pointer')
                            .html('<a>' + rowData[col] + '</a>')
                            .on('click', function () {
                                editApontamentoWeb3(rowData[19]);
                            });
                        if (col === 9) {
                            if (moment(rowData[col], 'HH:mm').hours() > 8 || isNaN(moment(rowData[col], 'HH:mm').hours())) {
                                $(td).css('background-color', '#ff0');
                            }
                        } else if (col === 10 && rowData[col] !== null) {
                            if (parseFloat(rowData[col].replace(':', '.').replace('-', '')) > 10) {
                                $(td).css('background-color', '#ff0');
                            }
                        }
                        if (rowData[col] === null) {
                            $(td).html('');
                        }
                    },
                    'className': 'text-center',
                    'targets': [1, 2, 4, 5, 9, 10, 12]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (col === 9) {
                            if (moment(rowData[col], 'HH:mm').hours() > 8 || isNaN(moment(rowData[col], 'HH:mm').hours())) {
                                $(td).css('background-color', '#ff0');
                            }
                        }
                        $(td).css('cursor', 'pointer')
                            .html('<a>' + rowData[col] + '</a>')
                            .on('click', function () {
                                refreshBancoHoras(rowData[19]);
                            });
                        if (col === 9) {
                            if (moment(rowData[col], 'HH:mm').hours() > 8 || isNaN(moment(rowData[col], 'HH:mm').hours())) {
                                $(td).css('background-color', '#ff0');
                            }
                        }
                        if (rowData[col] === null) {
                            $(td).html('');
                        }
                    },
                    'className': 'text-center',
                    'targets': [11]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[20] !== null && rowData[col].length > 0 && rowData[15] !== null) {
                            $(td).css('background-color', '#ff0');
                        }
                        $(td).css('cursor', 'pointer')
                            .html('<a>' + rowData[col] + '</a>')
                            .on('click', function () {
                                editApontamentoWeb2(rowData[19]);
                            });
                    },
                    'targets': [13]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] === 'Manual') {
                            $(td).css('background-color', '#ff0');
                        }
                        $(td).css('cursor', 'pointer')
                            .html('<a>' + rowData[col] + '</a>')
                            .on('click', function () {
                                editApontamentoWeb2(rowData[19]);
                            });
                    },
                    'className': 'text-center',
                    'targets': [14]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [18]
                }
            ]
        });

        demo1 = $('.demo1').bootstrapDualListbox({
            'nonSelectedListLabel': 'Colaboradores disponíveis',
            'selectedListLabel': 'Colaboradores selecionados',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

    });

    $('#form [name="tipo_evento"], #horario_fracionado').on('change', function () {
        var evento = $('#form [name="tipo_evento"]:checked').val();
        if ($('#horario_fracionado').is(':checked')) {
            $('#campos_horario_fracionado').show();
            $('#form .horario_especial, #form .horario_especial_2, #form .horario_especial_3').css({
                'color': '#fff',
                'background-color': '#47a447'
            }).prop('disabled', false);
        } else {
            $('#form .horario_especial, #form .horario_especial_2, #form .horario_especial_3').css({
                'color': '',
                'background-color': ''
            }).prop('disabled', false);
            $('#campos_horario_fracionado').hide();
        }

        let days = moment($('#form [name="data"]').val()).add(1, 'd');

        if (days.date() > 1) {
            if (evento === 'DL') {
                for (i = days.format('D'); i <= days.daysInMonth(); i++) {
                    $('#dias_folga input:checkbox[value="' + ('00' + i).slice(-2) + '"]').attr('checked', true);
                    $('#dias_folga .btn:has(input:checkbox[value="' + ('00' + i).slice(-2) + '"])').addClass('active');
                }
            } else if (evento !== 'FO' || evento !== 'FR' || evento !== 'HE' || evento !== 'HF') {
                for (i = days.format('D'); i <= days.daysInMonth(); i++) {
                    $('#dias_folga input:checkbox[value="' + ('00' + i).slice(-2) + '"]').attr('checked', false);
                    $('#dias_folga .btn:has(input:checkbox[value="' + ('00' + i).slice(-2) + '"])').removeClass('active');
                }
            }
        }

        if (evento == 'BH') {
            $('#form [name="saldo_banco_horas"]').css({'background-color': '#5cb85c', 'color': '#fff',});
        } else {
            $('#form [name="saldo_banco_horas"]').css({'background-color': '#fff', 'color': '#555',});
        }
        $('#form [name="credito_folha"]').prop('readonly', evento !== 'EX');
    });

    $('#form [name="tipo_evento_2"]').on('change', function () {
        var evento = $('#form [name="tipo_evento_2"]:checked').val();
        if (evento == 'BH') {
            $('#form [name="saldo_banco_horas_2"]').css({'background-color': '#5cb85c', 'color': '#fff',});
        } else {
            $('#form [name="saldo_banco_horas_2"]').css({'background-color': '#fff', 'color': '#555',});
        }
        $('#form [name="credito_folha_2"]').prop('readonly', evento !== 'EX');
    });

    $('#form_feedback [name="tipo"]').on('change', function () {
        var tipo_feedback = $('#form_feedback [name="tipo"]:checked').val();
        CKEDITOR.instances.resultado.readOnly = true;
        $('#form_feedback')[0].reset();
        $('#btnImprimirFeedback, #btnLimparFeedback').hide();
        $('#form_feedback [name="tipo"][value="' + tipo_feedback + '"]').prop('checked', true);
        $('#form_feedback [name="resultado"]').val('');
        if (tipo_feedback === '0') {
            $('#form_feedback .feedback_novo').show();
            $('#form_feedback .feedback_existente').hide();
            $('#form_feedback [name="nome_usuario_orientador"]').val('<?= $this->session->userdata('nome'); ?>');
            $('#form_feedback [name="data"]').val(moment().format('DD/MM/YYYY'));
            $('#form_feedback [name="descricao"]').val('<p><u><strong>Feedback</strong></u><br></p><p><br></p><p><u><strong>Plano de Ações</strong></u><br></p><p><u><strong></strong></u><strong></strong><br></p>');
        } else if (tipo_feedback === '1') {
            $('#form_feedback .feedback_novo').hide();
            $('#form_feedback .feedback_existente').show();
            $('#form_feedback [name="descricao"]').val('');
        }
    });

    $('#form_avaliado [name="tipo_feedback"]').on('change', function () {
        let tipo_feedback_avaliado = $('#form_avaliado [name="tipo_feedback"]:checked').val();
        // $('#form_avaliado .feedback').val('');
        $('#form_avaliado')[0].reset();
        if (tipo_feedback_avaliado === '0') {
            $('#form_avaliado .feedback_novo').show();
            $('#form_avaliado .feedback_existente').hide();
        } else if (tipo_feedback_avaliado === '1') {
            $('#form_avaliado .feedback_novo').hide();
            $('#form_avaliado .feedback_existente').show();
        }
    });

    $('#form_avaliado_2 [name="tipo_feedback"]').on('change', function () {
        let tipo_feedback_avaliado = $('#form_avaliado_2 [name="tipo_feedback"]:checked').val();
        let dados = $('#form_avaliado_2_dados').html();
        $('#form_avaliado_2_label').html('<strong>Colaborador(a):<br>Mês/Ano:</strong>');
        $('#form_avaliado_2_dados').html(dados);
        if (tipo_feedback_avaliado === '0') {
            // $('#form_avaliado_2_label').html('<strong>Colaborador(a):<br>Mês/Ano:</strong>');
            // $('#form_avaliado_2_dados').html(dados.slice(0, dados.indexOf('<br>')) + moment().locale('pt-br').format('MMMM/YYYY'));
            // $('#form_avaliado_2_dados').html(dados + '<br>' + moment().locale('pt-br').format('MMMM/YYYY'));
            $('#btnSaveAvaliado2').prop('disabled', false);
            $('#desempenho_cp, #desempenho_mq, #desempenho_dq, #desempenho_global').val('');
            $('#desempenho_cp_valor, #desempenho_mq_valor, #desempenho_dq_valor').val('');
            let texto = '';
            // let texto = '<strong><u>PARECER/OBSERVAÇÕES REALIZADAS DURANTE AS AVALIAÇÕES</u></strong><br><br>' +
            //     '<strong>a) Comprometimento</strong><br><br><br>' +
            //     '<strong>b) Pontualidade</strong><br><br><br>' +
            //     '<strong>c) Simpatia</strong><br><br><br>' +
            //     '<strong>d) Script</strong><br><br><br>' +
            //     '<strong>e) Empatia</strong><br><br><br>' +
            //     '<strong>f) Postura</strong><br><br><br>' +
            //     '<strong>g) Ferramenta</strong><br><br><br>' +
            //     '<strong>h) Tradutório</strong><br><br><br>' +
            //     '<strong>i) Linguístico</strong><br><br><br>' +
            //     '<strong>j) Neutralidade</strong><br><br><br>' +
            //     '<strong>l) Discrição</strong><br><br><br>' +
            //     '<strong>m) Fidelidade</strong><br><br><br>' +
            //     '<strong>n) TMO</strong><br><br><br>' +
            //     '<strong>o) Qtde. atendidas</strong><br><br><br>' +
            //     '<strong>p) Qtde. recusadas</strong><br><br><br>' +
            //     '<strong>q) Taxa de ocupação</strong><br><br><br>' +
            //     '<strong>q) Taxa de absenteísmo</strong><br><br><br>' +
            //     '<strong>r) Qtde. reclamações</strong><br><br>';

            form_avaliado_2_descricao = $('#form_avaliado_2 [name="descricao"]').val();
            form_avaliado_2_avaliacao_desempenho = $('#form_avaliado_2 [name="avaliacao_desempenho"]').val();
            form_avaliado_2_plano_desenvolvimento_melhorias = $('#form_avaliado_2 [name="plano_desenvolvimento_melhorias"]').val();
            $('#form_avaliado_2 select').val('');
            // $('#form_avaliado_2 select, #form_avaliado_2 input[type="text"]').val('');
            $('#form_avaliado_2 .feedback_novo').show();
            $('#form_avaliado_2 .feedback_existente').hide();
            $('#form_avaliado_2 [name="descricao"], #form_avaliado_2 [name="descricao_2"], #form_avaliado_2 [name="feedback"], #form_avaliado_2 [name="avaliacao_desempenho"], #form_avaliado_2 [name="plano_desenvolvimento_melhorias"]').val(texto);
        } else if (tipo_feedback_avaliado === '1') {
            // $('#form_avaliado_2_dados').html(dados.slice(0, dados.indexOf('<br>')) + moment().locale('pt-br').format('MMMM/YYYY'));
            // let dados = $('#form_avaliado_2_dados').html();
            // $('#form_avaliado_2_dados').html(dados.slice(0, dados.indexOf('<br>')));
            $('#btnSaveAvaliado2').prop('disabled', $('#form_avaliado_2 [name="id_feedback"]').val().length === 0);
            $('#form_avaliado_2 .feedback_novo').hide();
            $('#form_avaliado_2 .feedback_existente').show();
            $('#form_avaliado_2 [name="descricao"], #form_avaliado_2 [name="descricao_2"]').val(form_avaliado_2_descricao);
            $('#form_avaliado_2 [name="avaliacao_desempenho"]').val(form_avaliado_2_avaliacao_desempenho);
            $('#form_avaliado_2 [name="plano_desenvolvimento_melhorias"]').val(form_avaliado_2_plano_desenvolvimento_melhorias);
        }
    });

    /*$('#form_avaliado_2 [name="descricao"]').on('change', function () {
        form_avaliado_2_descricao = this.value;
        $('#form_avaliado_2 [name="descricao_2"]').val(this.value);
    });


    $('#form_avaliado_2 [name="descricao_2"]').on('change', function () {
        form_avaliado_2_descricao = this.value;
        $('#form_avaliado_2 [name="descricao"]').val(this.value);
    });*/

    $('#form_posto [name="categoria"]').on('change', function () {
        $('#form_posto .clt, #form_posto .mei').prop('disabled', true);
        if (this.value === 'MEI') {
            $('#form_posto .mei').prop('disabled', false);
            $('#form_posto .clt').val('');
        } else if (this.value === 'CLT') {
            $('#form_posto .clt').prop('disabled', false);
            $('#form_posto .mei').val('');
        }
    });

    $('#limpar').on('click', function () {
        $.each(busca.split('&'), function (index, elem) {
            var vals = elem.split('=');
            if (vals[0] === 'mes' || vals[0] === 'ano') {
                $("[name='" + vals[0] + "']").val(vals[1]);
            } else {
                $("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
            }
        });

        filtrarAlocacao();
    });

    $('#dias_folga .btn').on('click', function () {
        if ($(this).hasClass('disabled')) {
            return false;
        }
        var dia = moment($('#form [name="data"]').val()).format('DD');
        if (dia == this.firstElementChild.value && $(this).hasClass('active')) {
            var evento = $('#form [name="tipo_evento"]').val();
            if (evento !== 'FR') {
                return false;
            }
        }
    })

    $('#dias_folga_2 .btn').on('click', function () {
        if ($(this).hasClass('disabled')) {
            return false;
        }
    })


    function toggleVis(e) {
        let column = table_apontamento_web.column(e);
        let column2 = table_apontamento_web.column(e + 1);
        // column.visible(!column.visible());
        column.visible($('#apontamento_web_coordenadas').is(':checked'));
        // column2.visible(!column2.visible());
        column2.visible($('#apontamento_web_coordenadas').is(':checked'));
    }


    function toggleVis2(e) {
        let column = table_apontamento_web_2.column(e);
        let column2 = table_apontamento_web_2.column(e + 1);
        // column.visible(!column.visible());
        column.visible($('#apontamento_web_2_coordenadas').is(':checked'));
        // column2.visible(!column2.visible());
        column2.visible($('#apontamento_web_2_coordenadas').is(':checked'));
    }


    function toggleVis3() {
        let input_cp = $('#avaliacao_performance_cp').is(':checked');
        let input_mq = $('#avaliacao_performance_mq').is(':checked');
        let input_dq = $('#avaliacao_performance_dq').is(':checked');
        $('#avaliacao_performance_cp, #avaliacao_performance_mo, #avaliacao_performance_dq').prop('disabled', true);
        for (cp = 4; cp <= 5; cp++) {
            table_avaliacao_performance_2.column(cp).visible(input_cp)
        }
        for (mq = 7; mq <= 16; mq++) {
            table_avaliacao_performance_2.column(mq).visible(input_mq)
        }
        for (dq = 18; dq <= 23; dq++) {
            table_avaliacao_performance_2.column(dq).visible(input_dq)
        }
        $('#avaliacao_performance_cp, #avaliacao_performance_mo, #avaliacao_performance_dq').prop('disabled', false);
    }


    function drawChartEvolucaoCp(jsonData1 = [], jsonData2 = []) {
        let data = {
            'columns': [
                'Comprometimento',
                'Pontualidade'
            ],
            'title1': 'Avaliação CP - Comportamental do(a) colaborador(a)',
            'title2': 'Avaliação CP - Comportamental da média mensal',
            'prefix': '_cp',
            'scale': 5,
        };
        drawChartEvolucao(data, jsonData1, jsonData2);
    }


    function drawChartEvolucaoMq(jsonData1 = [], jsonData2 = []) {
        let data = {
            'columns': [
                'Infra',
                'Script inicial',
                'Script intermediário',
                'Script final',
                'Cordialidade',
                'Omissão',
                'Divergência',
                'Acréscimo',
                'Neutralidade',
                'Uso do sistema linguístico da libras',
                'Uso do sistema linguístico do português',
            ],
            'title1': 'QL - Monitoria de Qualidade do(a) colaborador(a)',
            'title2': 'QL - Monitoria de Qualidade da média mensal',
            'prefix': '_mq',
            'scale': 5,
        };
        drawChartEvolucao(data, jsonData1, jsonData2);
    }


    function drawChartEvolucaoDq1(jsonData1 = [], jsonData2 = []) {
        let scale = 0;
        jsonData1.forEach(function (r) {
            r.forEach(function (v) {
                if (v > scale) {
                    scale = v;
                }
            });
        });
        jsonData2.forEach(function (r) {
            r.forEach(function (v) {
                if (v > scale) {
                    scale = v;
                }
            });
        });
        let data = {
            'columns': [
                'TMO'
            ],
            'title1': 'DQ - Desempenho Quantitativo do(a) colaborador(a)',
            'title2': 'DQ - Desempenho Quantitativo da média mensal',
            'prefix': '_dq1',
            'scale': scale,
        };
        drawChartEvolucao(data, jsonData1, jsonData2);
    }


    function drawChartEvolucaoDq2(jsonData1 = [], jsonData2 = []) {
        let scale = 0;
        jsonData1.forEach(function (r) {
            r.forEach(function (v) {
                if (v > scale) {
                    scale = v;
                }
            });
        });
        jsonData2.forEach(function (r) {
            r.forEach(function (v) {
                if (v > scale) {
                    scale = v;
                }
            });
        });
        let data = {
            'columns': [
                'Qtde. atendidas',
                'Qtde. recusadas',
                'Qtde. reclamações'
            ],
            'title1': 'DQ - Desempenho Quantitativo do(a) colaborador(a)',
            'title2': 'DQ - Desempenho Quantitativo da média mensal',
            'prefix': '_dq2',
            'scale': scale,
        };
        drawChartEvolucao(data, jsonData1, jsonData2);
    }


    function drawChartEvolucaoDq3(jsonData1 = [], jsonData2 = []) {
        let data = {
            'columns': [
                'Taxa de ocupação',
                'Taxa de absenteísmo'
            ],
            'title1': 'DQ - Desempenho Quantitativo do(a) colaborador(a)',
            'title2': 'DQ - Desempenho Quantitativo da média mensal',
            'prefix': '_dq3',
            'scale': 100,
        };
        drawChartEvolucao(data, jsonData1, jsonData2);
    }

    function drawChartEvolucaoDq4(jsonData1 = [], jsonData2 = []) {
        let data = {
            'columns': [
                'Desempenho global',
            ],
            'title1': 'DQ - Desempenho Global do(a) colaborador(a)',
            // 'title2': 'DQ - Desempenho Global da média mensal',
            'prefix': '_global',
            'scale': 120,
        };
        drawChartEvolucao(data, jsonData1, jsonData2);
    }


    function drawChartEvolucao(data, jsonData1 = [], jsonData2 = []) {
        let data1 = new google.visualization.DataTable();
        let data2 = new google.visualization.DataTable();
        data1.addColumn('string', 'Mês/ano');
        data2.addColumn('string', 'Mês/ano');
        let columns = data.columns;
        columns.forEach(function (v) {
            data1.addColumn('number', v);
            data2.addColumn('number', v);
        });
        data1.addRows(jsonData1);
        data2.addRows(jsonData2);

        let columnsTable1 = new google.visualization.DataTable();
        columnsTable1.addColumn('number', 'colIndex');
        columnsTable1.addColumn('string', 'colLabel');
        let initState1 = {'selectedValues': []};
        for (let i = 1; i < data1.getNumberOfColumns(); i++) {
            columnsTable1.addRow([i, data1.getColumnLabel(i)]);
            initState1.selectedValues.push(data1.getColumnLabel(i));
        }

        let columnsTable2 = new google.visualization.DataTable();
        columnsTable2.addColumn('number', 'colIndex');
        columnsTable2.addColumn('string', 'colLabel');
        let initState2 = {'selectedValues': []};
        for (let i = 1; i < data2.getNumberOfColumns(); i++) {
            columnsTable2.addRow([i, data2.getColumnLabel(i)]);
            initState2.selectedValues.push(data2.getColumnLabel(i));
        }

        let chart1 = new google.visualization.ChartWrapper({
            chartType: 'LineChart',
            containerId: 'chart_div' + data.prefix,
            dataTable: data1,
            options: {
                title: data.title1,
                width: '100%',
                height: 330,
                chartArea: {
                    // left: 15,
                    width: '70%',
                    height: 'auto',
                },
                vAxis: {
                    viewWindow: {
                        min: 0,
                        max: data.scale
                    }
                }
            }
        });

        let chart2 = new google.visualization.ChartWrapper({
            chartType: 'LineChart',
            containerId: 'chart_media_div' + data.prefix,
            dataTable: data2,
            options: {
                title: data.title2,
                width: '100%',
                height: 330,
                chartArea: {
                    // left: 15,
                    width: '70%',
                    height: 'auto',
                },
                vAxis: {
                    viewWindow: {
                        min: 0,
                        max: data.scale
                    }
                }
            }
        });

        let columnFilter = new google.visualization.ControlWrapper({
            controlType: 'CategoryFilter',
            containerId: 'colFilter_div' + data.prefix,
            dataTable: columnsTable1,
            options: {
                filterColumnLabel: 'colLabel',
                ui: {
                    caption: 'Mostrar mais itens...',
                    label: '',
                    allowTyping: false,
                    allowMultiple: true,
                    allowNone: false,
                    selectedValuesLayout: 'below'
                }
            },
            'state': {'selectedValues': columns}
        });

        function setChartView() {
            let state = columnFilter.getState();
            let row1;
            let row2;
            let view1 = {'columns': [0]};
            let view2 = {'columns': [0]};
            for (let i = 0; i < state.selectedValues.length; i++) {
                row1 = columnsTable1.getFilteredRows([{column: 1, value: state.selectedValues[i]}])[0];
                row2 = columnsTable2.getFilteredRows([{column: 1, value: state.selectedValues[i]}])[0];
                view1.columns.push(columnsTable1.getValue(row1, 0));
                view2.columns.push(columnsTable2.getValue(row2, 0));
            }
            view1.columns.sort(function (a, b) {
                return (a - b);
            });
            view2.columns.sort(function (a, b) {
                return (a - b);
            });
            chart1.setView(view1);
            chart2.setView(view2);
            chart1.draw();
            chart2.draw();
        }

        google.visualization.events.addListener(columnFilter, 'statechange', setChartView);

        setChartView();
        columnFilter.draw();
    }


    function editApontamentoWeb(id_apontamento_web) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_web_old/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id_apontamento_web},
            'beforeSend': function () {
                $('#busca [name="id_depto"]').prop('disabled', true);
                $('#busca [name="id_area"]').prop('disabled', true);
                $('#busca [name="id_setor"]').prop('disabled', true);
            },
            'success': function (json) {
                $("#modal_apontamento_web").animate({'scrollTop': 0});
                $('#form_apontamento_web_edit [name="id"]').val(json.id);
                $('#form_apontamento_web_edit [name="aceite_justificativa"][value="' + json.aceite_justificativa + '"]').prop('checked', json.aceite_justificativa !== null);
                $('#form_apontamento_web_edit [name="observacoes_aceite"]').val(json.observacoes_aceite);
                $('#form_apontamento_web_edit').show();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editApontamentoWeb3(id_apontamento_web) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_web/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id_apontamento_web},
            'beforeSend': function () {
                $('#busca [name="id_depto"]').prop('disabled', true);
                $('#busca [name="id_area"]').prop('disabled', true);
                $('#busca [name="id_setor"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#modal_apontamento_web_2').animate({'scrollTop': $('#form_apontamento_web_edit_3').offset().top}, 500);
                $('#form_apontamento_web_edit_3 [name="id"]').val(json.id);
                $('#form_apontamento_web_edit_3 [name="data_entrada"]').val(json.data_entrada);
                $('#form_apontamento_web_edit_3 [name="hora_entrada"]').val(json.hora_entrada);
                $('#form_apontamento_web_edit_3 [name="data_saida"]').val(json.data_saida);
                $('#form_apontamento_web_edit_3 [name="hora_saida"]').val(json.hora_saida);
                $('#form_apontamento_web_edit_3 [name="total_horas"]').val(json.total_horas);
                $('#form_apontamento_web_edit_3 [name="saldo_horas_2"]').val(json.saldo_horas_2);
                $('#form_apontamento_web_edit_3 [name="banco_horas"]').val(json.banco_horas);
                $('#form_apontamento_web_edit_3 [name="descontos_folha"]').val(json.descontos_folha);
                $('#form_apontamento_web_edit_3').show();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function deleteApontamentoWeb3(id_apontamento_web) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_web/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id_apontamento_web},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_apontamento_web_2.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }
    }


    function preencherDiaApontamentoWeb(elem) {
        if (elem.checked) {
            $('#apontamento_web_mes_atual').prop('checked', false);
            var data = moment().year($('#busca [name="ano"]').val()).month($('#busca [name="mes"]').val() - 1).format('DD/MM/YYYY')
            $('#form_apontamento_web [name="data_inicio"]').val(data);
            $('#form_apontamento_web [name="data_termino"]').val(data);
        }
        table_apontamento_web.ajax.reload(null, false);
    }


    function preencherMesApontamentoWeb(elem) {
        if (elem.checked) {
            $('#apontamento_web_dia_atual').prop('checked', false);
            var data = moment().year($('#busca [name="ano"]').val()).month($('#busca [name="mes"]').val() - 1);
            $('#form_apontamento_web [name="data_inicio"]').val(data.startOf('month').format('DD/MM/YYYY'));
            $('#form_apontamento_web [name="data_termino"]').val(data.endOf('month').format('DD/MM/YYYY'));
        }
        table_apontamento_web.ajax.reload(null, false);
    }


    function saveApontamentoWeb() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_web_old/ajax_save') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_apontamento_web_edit').serialize(),
            'beforeSend': function () {
                $('#btnSaveApontamentoWeb').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                closeApontamentoWeb();
                table_apontamento_web.ajax.reload(null, false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnSaveApontamentoWeb').text('Salvar').prop('disabled', false);
            }
        });
    }


    function closeApontamentoWeb() {
        $('#form_apontamento_web_edit')[0].reset();
        $('#form_apontamento_web_edit').hide();
    }


    function setTotalHorasApontamentoWeb() {
        let data_entrada = moment($('#form_apontamento_web_edit_3 [name="data_entrada"]').val(), 'DD/MM/YYYY');
        let hora_entrada = moment($('#form_apontamento_web_edit_3 [name="hora_entrada"]').val(), 'HH:mm:ss');
        let data_saida = moment($('#form_apontamento_web_edit_3 [name="data_saida"]').val(), 'DD/MM/YYYY');
        let hora_saida = moment($('#form_apontamento_web_edit_3 [name="hora_saida"]').val(), 'HH:mm:ss');

        data_entrada = data_entrada.set({
            hour: hora_entrada.get('hour'),
            minute: hora_entrada.get('minute'),
            second: hora_entrada.get('second'),
            millisecond: 0,
        });
        data_saida = data_saida.set({
            hour: hora_saida.get('hour'),
            minute: hora_saida.get('minute'),
            second: hora_saida.get('second'),
            millisecond: 0,
        });

        let total_horas = moment.duration(data_saida.diff(data_entrada));

        if (total_horas.isValid()) {
            let signal = total_horas.asHours() < 0 ? '-' : '';
            let timestamp = new Array();
            timestamp.push(signal + (parseInt(total_horas.asHours())).toString().replace('-', '').padStart(2, '0'));
            timestamp.push(total_horas.minutes().toString().replace('-', '').padStart(2, '0'));
            timestamp.push(total_horas.seconds().toString().replace('-', '').padStart(2, '0'));

            $('#form_apontamento_web_edit_3 [name="total_horas"]').val(timestamp.join(':'));
        }
    }


    function saveApontamentoWeb3() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_web/ajax_save') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_apontamento_web_edit_3').serialize(),
            'beforeSend': function () {
                $('#btnSaveApontamentoWeb3').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                closeApontamentoWeb3();
                table_apontamento_web_2.ajax.reload(null, false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnSaveApontamentoWeb3').text('Salvar').prop('disabled', false);
            }
        });
    }


    function refreshBancoHoras(id) {
        if (confirm('Deseja atualizar o banco de horas?')) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_web/refresh_banco_horas') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    closeApontamentoWeb3();
                    table_apontamento_web_2.ajax.reload(null, false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }
    }


    function closeApontamentoWeb3() {
        $('#form_apontamento_web_edit_3')[0].reset();
        $('#form_apontamento_web_edit_3').hide();
    }


    function editApontamentoWeb2(id_apontamento_web_2) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_web/ajax_edit_old') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id_apontamento_web_2},
            'beforeSend': function () {
                $('#busca [name="id_depto"]').prop('disabled', true);
                $('#busca [name="id_area"]').prop('disabled', true);
                $('#busca [name="id_setor"]').prop('disabled', true);
            },
            'success': function (json) {
                $("#modal_apontamento_web_2").animate({'scrollTop': 0});
                $('#form_apontamento_web_2_edit [name="id"]').val(json.id);
                $('#form_apontamento_web_2_edit [name="aceite_justificativa"][value="' + json.aceite_justificativa + '"]').prop('checked', json.aceite_justificativa !== null);
                $('#form_apontamento_web_2_edit [name="observacoes_aceite"]').val(json.observacoes_aceite);
                $('#form_apontamento_web_2_edit').show();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function preencherDiaApontamentoWeb2(elem) {
        if (elem.checked) {
            $('#apontamento_web_mes_2_atual').prop('checked', false);
            var data = moment().year($('#busca [name="ano"]').val()).month($('#busca [name="mes"]').val() - 1).format('DD/MM/YYYY')
            $('#form_apontamento_web_2 [name="data_inicio"]').val(data);
            $('#form_apontamento_web_2 [name="data_termino"]').val(data);
        }
        table_apontamento_web_2.ajax.reload(null, false);
    }


    function preencherMesApontamentoWeb2(elem) {
        if (elem.checked) {
            $('#apontamento_web_2_dia_atual').prop('checked', false);
            var data = moment().year($('#busca [name="ano"]').val()).month($('#busca [name="mes"]').val() - 1);
            $('#form_apontamento_web_2 [name="data_inicio"]').val(data.startOf('month').format('DD/MM/YYYY'));
            $('#form_apontamento_web_2 [name="data_termino"]').val(data.endOf('month').format('DD/MM/YYYY'));
        }
        table_apontamento_web_2.ajax.reload(null, false);
    }


    function saveApontamentoWeb2() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_web/ajax_save_old') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_apontamento_web_2_edit').serialize(),
            'beforeSend': function () {
                $('#btnSaveApontamentoWeb2').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                closeApontamentoWeb2();
                table_apontamento_web_2.ajax.reload(null, false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnSaveApontamentoWeb2').text('Salvar').prop('disabled', false);
            }
        });
    }


    function closeApontamentoWeb2() {
        $('#form_apontamento_web_2_edit')[0].reset();
        $('#form_apontamento_web_2_edit').hide();
    }


    function filtrarAlocacao() {
        let form = $('#busca').serialize();
        $.ajax({
            'url': '<?= site_url('icom/apontamento/filtrar_alocacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': form,
            'beforeSend': function () {
                $('#busca [name="id_depto"], #busca [name="id_area"], #busca [name="id_setor"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#busca [name="id_area"]').html($(json.areas).html());
                $('#busca [name="id_setor"]').html($(json.setores).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#busca [name="id_depto"], #busca [name="id_area"], #busca [name="id_setor"]').prop('disabled', false);
            }
        });
    }


    function filtrarPostoEstrutura() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/montar_estrutura_posto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_posto .posto_estrutura').serialize(),
            'beforeSend': function () {
                $('.posto_estrutura').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_posto [name="id_area"]').html($(json.areas).html());
                $('#form_posto [name="id_setor"]').html($(json.setores).html());
                $('#form_posto [name="id_supervisor"]').html($(json.supervisores).html());
                $('#form_posto [name="id_usuario"]').html($(json.usuarios).html());
                $('#form_posto [name="id_funcao"]').html($(json.funcoes).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('.posto_estrutura').prop('disabled', false);
            }
        });
    }


    function filtrarAlocadoPosto() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/editar_colaborador_alocado_posto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_posto .posto_estrutura, #form_posto [name="id_supervisor"], #busca [name="mes"], #busca [name="ano"]').serialize(),
            'beforeSend': function () {
                $('.posto_estrutura').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_posto [name="id"]').val('');
                $('#form_posto [name="id_funcao"]').val('');
                $('#form_posto [name="valor_hora_mei"]').val('');
                $('#form_posto [name="valor_mes_clt"]').val('');
                $('#form_posto [name="qtde_horas_mei"]').val('');
                $('#form_posto [name="qtde_meses_clt"]').val('');
                $('#form_posto [name="horario_entrada"]').val('');
                $('#form_posto [name="horario_intervalo"]').val('');
                $('#form_posto [name="horario_retorno"]').val('');
                $('#form_posto [name="horario_saida"]').val('');
                $('#form_posto [name="horas_dia"]').val('');
                $('#form_posto [name="minutos_descanso_dia"]').val('');
                // $.each(json, function (key, value) {
                // 	$('#form_posto [name="' + key + '"]').val(value);
                // });
                $.each(json, function (key, value) {
                    if (key !== 'dia_semana' || key !== 'dia_semana_extra_1' || key !== 'dia_semana_extra_2') {
                        $('#form_posto [name="' + key + '"]').val(value);
                    }
                });
                if (json.funcao) {
                    $('#form_posto [name="id_funcao"]').html($(json.funcao).html());
                }
                if (json.tipo_vinculo) {
                    $('#form_posto [name="categoria"]').html($(json.tipo_vinculo).html());
                }
                $('#form_posto [name="matricula"]').prop('readonly', true);
                $.each(json.dia_semana, function (key, value) {
                    $('#form_posto [name="dia_semana[' + value + ']"][value="' + value + '"]').prop('checked', true);
                });
                $.each(json.dia_semana_extra_1, function (key, value) {
                    $('#form_posto [name="dia_semana_extra_1[' + value + ']"][value="' + value + '"]').prop('checked', true);
                });
                $.each(json.dia_semana_extra_2, function (key, value) {
                    $('#form_posto [name="dia_semana_extra_2[' + value + ']"][value="' + value + '"]').prop('checked', true);
                });

                $('#form_posto [name="categoria"]').trigger('change');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('.posto_estrutura').prop('disabled', false);
            }
        });
    }


    function mesAnterior() {
        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();

        var dt = moment({
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        });

        dt.subtract(1, 'month');

        $('#busca [name="mes"]').val(moment(dt).format('MM'));
        $('#busca [name="ano"]').val(dt.year());

        busca = $('#busca').serialize();
        reloadTable(true);
        $('#mes_anterior, #mes_seguinte').prop('disabled', false);
    }


    function mesSeguinte() {
        if ($('#mes_seguinte').hasClass('disabled')) {
            return false;
        }

        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();

        var dt = moment({
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        });

        dt.add(1, 'month');

        $('#busca [name="mes"]').val(moment(dt).format('MM'));
        $('#busca [name="ano"]').val(dt.year());

        busca = $('#busca').serialize();
        reloadTable(true);
        $('#mes_anterior, #mes_seguinte').prop('disabled', false);
    }


    function filtrar() {
        var data_busca = {
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        };
        var data_proximo_mes = moment(data_busca).add(1, 'month');

        busca = $('#busca').serialize();
        reloadTable();
        if (moment(data_proximo_mes).isBefore(data_busca)) {
            $('[name="mes"]').val(moment(data_proximo_mes).format('MM'));
            $('[name="ano"]').val(data_proximo_mes.year());
        }
        $('#alerta_depto').text($('#busca [name="id_depto"] option:selected').html());
        $('#alerta_area').text($('#busca [name="id_area"] option:selected').html());
        $('#alerta_setor').text($('#busca [name="id_setor"] option:selected').html());
    }


    function alocacaoFiltrada() {
        return busca.split('&').every(function (e) {
            return e.indexOf('=') < (e.length - 1);
        });
    }


    function iniciarMes() {
        if (alocacaoFiltrada() === false) {
            alert('Para iniciar o mês, ajuste os filtros de Departamento, Área e Setor.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('icom/apontamento/alocar_novo_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca,
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Mês alocado com sucesso.');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function limparMes() {
        if (alocacaoFiltrada() === false) {
            alert('Para limpar o mês, ajuste os filtros de Departamento, Área e Setor.');
            return false;
        }

        senha_exclusao = prompt('Deseja limpar o mês? \n\nDigite a senha para continuar');

        if (senha_exclusao !== null) {
            if (senha_exclusao.length === 0) {
                alert('A senha é obrigatória.');
                return false;
            }
            $.ajax({
                'url': '<?= site_url('icom/apontamento/desalocar_mes') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': busca + '&senha_exclusao=' + senha_exclusao,
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        alert('Mês desalocado com sucesso.');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }
    }


    function prepararEventosFaltas() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/preparar_faltas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_eventos_faltas [name="id_alocacao"]').val(json.id_alocacao);
                $('#form_eventos_faltas [name="dia"]').html($(json.dias).html());

                $('#modal_eventos_faltas').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAlocado(id_alocado) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/editar_alocado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'beforeSend': function () {
                $('#form_avaliado')[0].reset();
                $('#form_avaliado [name="tipo_feedback"][value="0"]').prop('checked', true).trigger('change');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_avaliado [name="id_feedback"]').html($(json.feedbacks).html());

                $.each(json, function (key, value) {
                    if ($('#form_avaliado [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_avaliado [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else if (key !== 'feedbacks') {
                        $('#form_avaliado [name="' + key + '"]').val(value);
                    }
                });

                $('#form_avaliado_dados').html(json.dados);


                $('#modal_avaliado').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAvaliacaoPerformance(id_alocado) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho_old/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'beforeSend': function () {
                $('#form_avaliado')[0].reset();
                $('#form_avaliado [name="tipo_feedback"][value="0"]').prop('checked', true).trigger('change');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_avaliado [name="id_feedback"]').html($(json.feedbacks).html());

                $.each(json, function (key, value) {
                    if ($('#form_avaliado [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_avaliado [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else if (key !== 'feedbacks') {
                        $('#form_avaliado [name="' + key + '"]').val(value);
                    }
                });

                $('#form_avaliado_dados').html(json.dados);


                $('#modal_avaliado').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAvaliacaoPerformance2(id_alocado, index) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho/ajax_edit/') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'beforeSend': function () {
                $('#form_avaliado_2')[0].reset();
                $('#carrega_feedback_2, #delete_feedback_2, #imprime_feedback_2').prop('disabled', true);
                $('#form_avaliado_2 [name="tipo_feedback"][value="0"]').prop('checked', true);
                $('#form_avaliado_2_cp, #form_avaliado_2_mq, #form_avaliado_2_dq').prop('checked', false);
                $('.form_avaliado_2_cp, .form_avaliado_2_mq, .form_avaliado_2_dq').hide();
                form_avaliado_2_descricao = null;
                form_avaliado_2_avaliacao_desempenho = null;
                form_avaliado_2_plano_desenvolvimento_melhorias = null;
                chartJsonDataCp = null;
                chartJsonMediaDataCp = null;
                chartJsonDataMq = null;
                chartJsonMediaDataMq = null;
                chartJsonDataDq1 = null;
                chartJsonMediaDataDq1 = null;
                chartJsonDataDq2 = null;
                chartJsonMediaDataDq2 = null;
                chartJsonDataDq3 = null;
                chartJsonMediaDataDq3 = null;
                chartJsonDesempenhoGlobal = null;
                chartJsonMediaDesempenhoGlobal = null;
                // $('#linechart_evolucao').html('');
                $('.nav a[href="#tab_avaliacoes2"]').tab('show');
                $('#form_avaliado_3_cp, #form_avaliado_3_mq, #form_avaliado_3_dq, #form_avaliado_3_iq').trigger('change');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    if ($('#form_avaliado_2 [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_avaliado_2 [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        // } else if (key !== 'feedbacks') {
                        // $('#form_avaliado_2 [name="' + key + '"]').val(value);
                    }
                });

                // $('#delete_feedback_2').prop('disabled', json.tipo_feedback !== 1);

                $('#form_avaliado_2 [name="id"]').val(json.id);
                $('#form_avaliado_2 [name="id_alocacao"]').val(json.id_alocacao);
                $('#form_avaliado_2 [name="id_usuario"]').val(json.id_usuario);
                $('#form_avaliado_2 [name="data_feedback"]').val(json.data_feedback);
                $('#form_avaliado_2 [name="id_feedback"]').html($(json.feedbacks).html());

                $('#form_avaliado_2_cp, #form_avaliado_2_mq, #form_avaliado_2_dq').prop('checked', true);
                $('.form_avaliado_2_cp, .form_avaliado_2_mq, .form_avaliado_2_dq').show();

                $('#feedback_novo2').trigger('change');
                $('#form_avaliado_2_label').html('<strong>Colaborador(a):<br>Mês/Ano:</strong>');
                const mesAno = moment().locale('pt-br').set({
                    'year': json.ano,
                    'month': json.mes - 1
                }).format('MMMM/YYYY');
                $('#form_avaliado_2_dados').html(json.dados + '<br>' + mesAno);
                $('#form_avaliado_2_mes_ano').val(mesAno);

                form_avaliado_2_descricao = json.descricao;
                form_avaliado_2_avaliacao_desempenho = json.avaliacao_desempenho;
                form_avaliado_2_plano_desenvolvimento_melhorias = json.plano_desenvolvimento_melhorias;
                chartJsonDataCp = json.chart_cp;
                chartJsonMediaDataCp = json.chart_media_cp;
                chartJsonDataMq = json.chart_mq;
                chartJsonMediaDataMq = json.chart_media_mq;
                chartJsonDataDq1 = json.chart_dq1;
                chartJsonMediaDataDq1 = json.chart_media_dq1;
                chartJsonDataDq2 = json.chart_dq2;
                chartJsonMediaDataDq2 = json.chart_media_dq2;
                chartJsonDataDq3 = json.chart_dq3;
                chartJsonMediaDataDq3 = json.chart_media_dq3;
                chartJsonDesempenhoGlobal = json.chart_desempenho_global;
                chartJsonMediaDesempenhoGlobal = json.chart_media_desempenho_global;

                $.each(json.titulo_cp, function (key, value) {
                    const elem = $('.form_avaliado_3_cp [name="' + key + '"]').parent('div');
                    elem.find('label').html(value);
                    elem.prop('title', json.popup_cp[key]);
                    $('.form_avaliado_3_cp input[name="peso_' + key + '"]').parent('div').prop('title', 'Peso (' + value + ')');
                });

                $.each(json.dropdown_cp, function (key, value) {
                    $('.form_avaliado_3_cp select[name="' + key + '"]').html($(value).html());
                    if (value === null) {
                        $('.form_avaliado_3_cp select[name="' + key + '"]').addClass('hidden_select').hide();
                    } else {
                        $('.form_avaliado_3_cp select[name="' + key + '"]').removeClass('hidden_select').show();
                    }
                });

                $.each(json.titulo_mq, function (key, value) {
                    const elem = $('.form_avaliado_3_mq [name="' + key + '"]').parent('div');
                    elem.find('label').html(value);
                    elem.prop('title', json.popup_mq[key]);
                    $('.form_avaliado_3_mq input[name="peso_' + key + '"]').parent('div').prop('title', 'Peso (' + value + ')');
                });

                $.each(json.dropdown_mq, function (key, value) {
                    $('.form_avaliado_3_mq select[name="' + key + '"]').html($(value).html());
                    if (value === null) {
                        $('.form_avaliado_3_mq select[name="' + key + '"]').hide();
                    } else {
                        $('.form_avaliado_3_mq select[name="' + key + '"]').show();
                    }
                });

                $.each(json.titulo_dq, function (key, value) {
                    const elem = $('.form_avaliado_3_dq [name="' + key + '"]').parent('div');
                    elem.find('label').html(value);
                    elem.prop('title', json.popup_dq[key]);
                    $('.form_avaliado_3_dq input[name="peso_' + key + '"]').parent('div').prop('title', 'Peso (' + value + ')');
                });

                $.each(json.dropdown_dq, function (key, value) {
                    $('.form_avaliado_3_dq select[name="' + key + '"]').html($(value).html());
                    if (value === null) {
                        $('.form_avaliado_3_dq select[name="' + key + '"]').hide();
                    } else {
                        $('.form_avaliado_3_dq select[name="' + key + '"]').show();
                    }
                });

                $.each(json.titulo_iq, function (key, value) {
                    const elem = $('.form_avaliado_3_iq [name="' + key + '"]').parent('div');
                    elem.find('label').html(value);
                    elem.prop('title', value);
                    $('.form_avaliado_3_iq input[name="peso_' + key + '"]').parent('div').prop('title', 'Peso (' + value + ')');
                    if (value === null) {
                        $('.form_avaliado_3_iq input[name="' + key + '"]').hide();
                    } else {
                        $('.form_avaliado_3_iq input[name="' + key + '"]').show();
                    }
                });

                $.each(json.pesos, function (key, value) {
                    $('#tab_avaliacoes2 input[name="' + key + '"]').val(String(value === null ? '' : value).replace('.', ','));
                });

                $('#modal_avaliado_2').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }

    $('#modal_avaliado_2').on('shown.bs.modal', function () {
        alert('Por favor digite um nome para a nova avaliação ou selecione uma avaliação já realizada para edição!');
    });


    function visualizarTiposPerformance(index) {
        if ($('#form_avaliado_2_' + index).is(':checked')) {
            $('.form_avaliado_2_' + index).show();
        } else {
            $('.form_avaliado_2_' + index).hide();
        }
    }

    function visualizarTiposPerformance2(index) {
        if ($('#form_avaliado_3_' + index).is(':checked')) {
            $('.form_avaliado_3_' + index).show();
        } else {
            $('.form_avaliado_3_' + index).hide();
        }
    }


    function editPagamentoPrestador(id_alocado) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/editar_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': id_alocado,
                'recalcular': 0
            },
            'beforeSend': function () {
                $('#form_pagamento_prestador')[0].reset();
                // $('#form_pagamento_prestador [name="tipo_feedback"][value="0"]').prop('checked', true).trigger('change');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form_pagamento_prestador [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_pagamento_prestador [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form_pagamento_prestador [name="' + key + '"]').val(value);
                    }
                });

                // $('#form_avaliado_dados').html(json.dados);
                // $('#form_pagamento_prestador [name="id_feedback"]').html($(json.id_feedback).html());
                $('#planilha_pagamento_prestador').html(json.planilha);
                $('#modal_pagamento_prestador').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editPagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/editar_pagamento_prestadores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'beforeSend': function () {
                $('#form_pagamento_prestadores')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form_pagamento_prestadores [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_pagamento_prestadores [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form_pagamento_prestadores [name="' + key + '"]').val(value);
                    }
                });

                $('#planilha_pagamento_prestadores').html(json.planilha);
                $('#modal_pagamento_prestadores').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editBancoHoras(id_alocado) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/editar_banco_horas_old') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'beforeSend': function () {
                $('#form_banco_horas')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form_banco_horas [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_banco_horas [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form_banco_horas [name="' + key + '"]').val(value);
                    }
                });

                $('#form_banco_horas_dados').html(json.dados);

                $('#modal_banco_horas').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editBancoHoras2(id_alocado) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/editar_banco_horas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'beforeSend': function () {
                $('#form_banco_horas_2')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form_banco_horas_2 [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_banco_horas_2 [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form_banco_horas_2 [name="' + key + '"]').val(value);
                    }
                });

                $('#form_banco_horas_2_dados').html(json.dados);

                $('#modal_banco_horas_2').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editDescontoFolha(id_alocado) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/editar_desconto_folha') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'beforeSend': function () {
                $('#form_desconto_folha')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form_desconto_folha [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_desconto_folha [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form_desconto_folha [name="' + key + '"]').val(value);
                    }
                });

                $('#form_desconto_folha_dados').html(json.dados);

                $('#modal_desconto_folha').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editEvento(id_alocado, dia) {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'data': moment({
                    'year': $('#busca [name="ano"]').val(),
                    'month': $('#busca [name="mes"]').val() - 1,
                    'day': dia
                }).format('YYYY-MM-DD')
            },
            'beforeSend': function () {
                $('#form')[0].reset();
                $('#dias_folga input:checkbox, #dias_folga_2 input:checkbox').attr('checked', false);
                $('#dias_folga .btn, #dias_folga_2 .btn').removeClass('active disabled');
                $('#dias_folga input:checkbox, #dias_folga_2 input:checkbox').prop('disabled', false);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form [name="' + key + '"]').prop('type') === 'radio' || $('#form [name="' + key + '"]').prop('type') === 'checkbox') {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form [name="' + key + '"]').val(value);
                    }
                });

                var data = moment(json.data).locale('pt-br');
                var dia = data.format('DD');
                $('#nome_mes_atual').html(data.format('MMMM'));
                var total_dias = (data.endOf('month').format('DD')) - 1;
                data.add(1, 'months');
                $('#nome_mes_seguinte').html(data.format('MMMM'));
                var total_dias_2 = (data.endOf('month').format('DD')) - 1;
                $('#dias_folga input:checkbox[value="' + dia + '"]').attr('checked', true);
                $('#dias_folga .btn:has(input:checkbox[value="' + dia + '"])').addClass('active');
                $('#dias_folga .btn:gt(' + total_dias + '), #dias_folga_2 .btn:gt(' + total_dias_2 + ')').addClass('disabled');
                $('#dias_folga input:checkbox:gt(' + total_dias + '), #dias_folga_2 input:checkbox:gt(' + total_dias_2 + ')').prop('disabled', true);

                if (json.id) {
                    save_method = 'update';
                    $('#modal_form .modal-title').text('Editar evento operacional');
                    $('#btnLimparEvento').show();
                } else {
                    save_method = 'add';
                    $('#modal_form .modal-title').text('Adicionar evento operacional');
                    $('#btnLimparEvento').hide();
                }

                $('#form [name="tipo_evento"]').trigger('change');
                $('#colaborador_data').html(json.colaborador_data);

                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editPosto() {
        $('#form_posto')[0].reset();
        $('#form_posto [name="id"]').val('')

        $.ajax({
            'url': '<?= site_url('icom/apontamento/editar_posto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca + '&id_supervisor=' + $('#form_posto [name="id_supervisor"]').val(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if (key !== 'dia_semana' || key !== 'dia_semana_extra_1' || key !== 'dia_semana_extra_2') {
                        $('#form_posto [name="' + key + '"]').val(value);
                    }
                });
                $.each(json.dia_semana, function (key, value) {
                    $('#form_posto [name="dia_semana"][' + value + ']').prop('checked', true);
                });
                $.each(json.dia_semana_extra_1, function (key, value) {
                    $('#form_posto [name="dia_semana_extra_1"][' + value + ']').prop('checked', true);
                });
                $.each(json.dia_semana_extra_2, function (key, value) {
                    $('#form_posto [name="dia_semana_extra_2"][' + value + ']').prop('checked', true);
                });

                $('#form_posto [name="id_depto"]').html($(json.deptos).html());
                $('#form_posto [name="id_area"]').html($(json.areas).html());
                $('#form_posto [name="id_setor"]').html($(json.setores).html());
                $('#form_posto [name="id_supervisor"]').html($(json.supervisores).html());
                $('#form_posto [name="id_usuario"]').html($(json.usuarios).html());
                $('#form_posto [name="id_funcao"]').html($(json.funcoes).html());


                $('#form_posto [name="categoria"]').html('<option value="">selecione...</option>' +
                    '<option value="CLT">CLT</option>' +
                    '<option value="MEI">MEI</option>').trigger('change');
                $('#form_posto [name="matricula"]').prop('readonly', false);
                $('#modal_posto').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function prepararNovoAlocado() {
        if ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' ||
            $('#busca [name="id_setor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para alocar um novo cloadorador, ajuste os filtros de Departamento, Área, Setor, Mês e Ano.');
            return false;
        }

        $('#form_alocados')[0].reset();

        $.ajax({
            'url': '<?= site_url('icom/apontamento/preparar_novo_alocado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca,
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_alocados [name="id_alocacao"]').val(json.id_alocacao);
                $('#alocados').html($(json.id_usuario).html());

                demo1.bootstrapDualListbox('refresh', true);

                $('#modal_alocados').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveEventosFaltas() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/salvar_faltas') ?>',
            'type': 'POST',
            'data': $('#form_eventos_faltas').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEventosFaltas').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_eventos_faltas').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveEventosFaltas').text('Salvar').attr('disabled', false);
            }
        });
    }


    function savePagamentoPrestador() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/salvar_pagamento_prestador') ?>',
            'type': 'POST',
            'data': $('#form_pagamento_prestador').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePagamentoPrestador').text('Salvando...');
                $('#btnSavePagamentoPrestador, #btnRecalcularPagamentoPrestador, #btnAprovarPagamentoPrestador').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_pagamento_prestador').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePagamentoPrestador').text('Salvar');
                $('#btnSavePagamentoPrestador, #btnRecalcularPagamentoPrestador, #btnAprovarPagamentoPrestador').prop('disabled', false);
            }
        });
    }


    function recalcularPagamentoPrestador() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/editar_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_pagamento_prestador [name="id"]').val(),
                'recalcular': 1
            },
            'beforeSend': function () {
                $('#btnRecalcularPagamentoPrestador').text('Recuperando dados...');
                $('#btnSavePagamentoPrestador, #btnRecalcularPagamentoPrestador, #btnAprovarPagamentoPrestador').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_pagamento_prestador')[0].reset();
                $.each(json, function (key, value) {
                    if ($('#form_pagamento_prestador [name="' + key + '"]').prop('type') === 'radio') {
                        $('#form_pagamento_prestador [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                    } else {
                        $('#form_pagamento_prestador [name="' + key + '"]').val(value);
                    }
                });

                $('#planilha_pagamento_prestador').html(json.planilha);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnRecalcularPagamentoPrestador').text('Recuperar dados');
                $('#btnSavePagamentoPrestador, #btnRecalcularPagamentoPrestador, #btnAprovarPagamentoPrestador').prop('disabled', false);
            }
        });
    }


    function aprovarPagamentoPrestador() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/aprovar_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_pagamento_prestador [name="id"]').val()
            },
            'beforeSend': function () {
                $('#btnAprovarPagamentoPrestador').text('Aprovando pagto....');
                $('#btnSavePagamentoPrestador, #btnRecalcularPagamentoPrestador, #btnAprovarPagamentoPrestador').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_pagamento_prestador [name="' + key + '"]').val(value);
                    });
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnAprovarPagamentoPrestador').text('Aprovar pagto.');
                $('#btnSavePagamentoPrestador, #btnRecalcularPagamentoPrestador, #btnAprovarPagamentoPrestador').prop('disabled', false);
            }
        });
    }


    function savePagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/salvar_pagamento_prestadores') ?>',
            'type': 'POST',
            'data': $('#form_pagamento_prestadores').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePagamentoPrestadores').text('Salvando...');
                $('#btnSavePagamentoPrestadores, #btnRecalcularPagamentoPrestadores, #btnAprovarPagamentoPrestadores').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_pagamento_prestadores').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePagamentoPrestadores').text('Salvar');
                $('#btnSavePagamentoPrestadores, #btnRecalcularPagamentoPrestadores, #btnAprovarPagamentoPrestadores').prop('disabled', false);
            }
        });
    }


    function recalcularPagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/editar_pagamento_prestadores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_pagamento_prestadores [name="id"]').val(),
                'recalcular': 1
            },
            'beforeSend': function () {
                $('#btnRecalcularPagamentoPrestadores').text('Recuperando dados...');
                $('#btnSavePagamentoPrestadores, #btnRecalcularPagamentoPrestadores, #btnAprovarPagamentoPrestadores').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_pagamento_prestadores')[0].reset();
                $.each(json, function (key, value) {
                    $('#form_pagamento_prestadores [name="' + key + '"]').val(value);
                });

                $('#planilha_pagamento_prestadores').html(json.planilha);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnRecalcularPagamentoPrestadores').text('Recuperar dados');
                $('#btnSavePagamentoPrestadores, #btnRecalcularPagamentoPrestadores, #btnAprovarPagamentoPrestadores').prop('disabled', false);
            }
        });
    }


    function aprovarPagamentoPrestadores() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_totalizacao/aprovar_pagamento_prestadores') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_pagamento_prestadores [name="id"]').val()
            },
            'beforeSend': function () {
                $('#btnAprovarPagamentoPrestadores').text('Aprovando pagto....');
                $('#btnSavePagamentoPrestadores, #btnRecalcularPagamentoPrestadores, #btnAprovarPagamentoPrestadores').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_pagamento_prestadores [name="' + key + '"]').val(value);
                    });
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnAprovarPagamentoPrestadores').text('Aprovar pagto.');
                $('#btnSavePagamentoPrestadores, #btnRecalcularPagamentoPrestadores, #btnAprovarPagamentoPrestadores').prop('disabled', false);
            }
        });
    }


    function saveAlocado() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/atualizar_alocado') ?>',
            'type': 'POST',
            'data': $('#form_avaliado').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAvaliado').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_avaliado').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAvaliado').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveAvaliacaoPerformance() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho_old/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_avaliado').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAvaliado').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_avaliado').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAvaliado').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveAvaliacaoPerformance2() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_avaliado_2').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAvaliado2').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_avaliado_2').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAvaliado2').text('Salvar').attr('disabled', false);
            }
        });
    }


    function carregarFeedback2() {
        let id_feedback = $('#form_avaliado_2 [name="id_feedback"]').val();
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho/ajax_edit_feedback') ?>',
            'type': 'POST',
            'data': {'id_feedback': id_feedback},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_avaliado_2 [name="id_feedback"]').attr('disabled', true);
            },
            'success': function (json) {
                if (json !== null) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $.each(json, function (key, value) {
                            if ($('#form_avaliado_2 [name="' + key + '"]').prop('type') === 'radio') {
                                $('#form_avaliado_2 [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                            } else if (key !== 'feedbacks') {
                                $('#form_avaliado_2 [name="' + key + '"]').val(value);
                            }
                        });

                        // $('#delete_feedback_2').prop('disabled', json.tipo_feedback !== 1);

                        // $('#form_avaliado_2 [name="id_feedback"]').html($(json.feedbacks).html());

                        // $('#form_avaliado_2_cp, #form_avaliado_2_mq, #form_avaliado_2_dq').prop('checked', true);
                        // $('.form_avaliado_2_cp, .form_avaliado_2_mq, .form_avaliado_2_dq').show();

                        // $('#form_avaliado_2_label').html('<strong>Colaborador(a):</strong>');
                        // $('#form_avaliado_2_dados').html(json.dados);

                        // $('#feedback_novo2').trigger('change');

                        // form_avaliado_2_descricao = json.descricao;
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#form_avaliado_2 [name="id_feedback"]').attr('disabled', false);
            }
        });
    }


    function deletarFeedback2() {
        if (confirm('Deseja remover o avaliador selecionado?')) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_desempenho/excluir_feedback') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form_avaliado_2 [name="id_feedback"]').val()
                },
                'beforeSend': function () {
                    $('#delete_feedback_2').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                        return false;
                    }

                    $('#form_avaliado_2')[0].reset();
                    $('#delete_feedback_2').prop('disabled', false);
                    // $('#delete_feedback_2').prop('disabled', json.tipo_feedback !== 1);

                    $('#form_avaliado_2 [name="tipo_feedback"]').trigger('change');
                    $('#form_avaliado_2 [name="id_feedback"]').html($(json.feedbacks).html());
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                    $('#delete_feedback_2').prop('disabled', false);
                }
            });
        }
    }


    function imprimirFeedback2() {
        if ($('#form_avaliado_2 [name="id_feedback"]').val().length > 0) {
            window.open('<?= site_url('icom/apontamento_desempenho/imprimir_feedback'); ?>/q?id=' + $('#form_avaliado_2 [name="id_feedback"]').val() + '&mes_ano=' + $('#form_avaliado_2_mes_ano').val(), '_blank');
        }
    }


    function saveBancoHoras() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/salvar_banco_horas_old') ?>',
            'type': 'POST',
            'data': $('#form_banco_horas').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveBancoHoras').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_banco_horas').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveBancoHoras').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveBancoHoras2() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/salvar_banco_horas') ?>',
            'type': 'POST',
            'data': $('#form_banco_horas_2').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveBancoHoras2').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_banco_horas_2').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveBancoHoras2').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveDescontoFolha() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/salvar_desconto_folha') ?>',
            'type': 'POST',
            'data': $('#form_desconto_folha').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveDescontoFolha').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_desconto_folha').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveDescontoFolha').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveEvento() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_eventos/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEvento, #btnSaveEvento2, #btnSaveEvento3').text('Salvando...');
                $('#btnSaveEvento, #btnLimparEvento, #btnSaveEvento2, #btnLimparEvento2, #btnSaveEvento3, #btnLimparEvento3').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    // alert(json.alert);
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
                $('#btnSaveEvento, #btnSaveEvento2, #btnSaveEvento3').text('Salvar');
                $('#btnSaveEvento, #btnLimparEvento, #btnSaveEvento2, #btnLimparEvento2, #btnSaveEvento3, #btnLimparEvento3').attr('disabled', false);
            }
        });
    }


    function savePosto() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/salvar_posto') ?>',
            'type': 'POST',
            'data': $('#form_posto').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSavePosto').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSavePosto').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveNovoAlocado() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/inserir_alocado') ?>',
            'type': 'POST',
            'data': $('#form_alocados').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAlocados').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_alocados').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAlocados').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteEvento(turno_evento = '', horario = '') {
        var msg_confirm = 'Deseja limpar o evento?';
        if (horario === 'E') {
            msg_confirm = 'Deseja limpar a entrada do evento?';
        } else if (turno_evento === 'S') {
            horario = 'Deseja limpar a saída do evento?';
        }
        if (confirm(msg_confirm)) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_eventos/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form [name="id"]').val(),
                    'turno_evento': turno_evento,
                    'horario': horario
                },
                'beforeSend': function () {
                    // $('#btnLimparEvento').text('Excluindo...');
                    $('#btnLimparEvento, #btnSaveEvento').attr('disabled', true);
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
                    alert('Error deleting data');
                },
                'complete': function () {
                    // $('#btnLimparEvento').text('Excluir');
                    $('#btnLimparEvento, #btnSaveEvento').attr('disabled', false);
                }
            });
        }
    }


    function deleteAlocado(id) {
        if (confirm('Deseja desalocado o(a) colaborador(a)?')) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_eventos/excluir_alocado') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'beforeSend': function () {
                    $('#table tr td button.danger').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                },
                'complete': function () {
                    $('#table tr td button.danger').attr('disabled', false);
                }
            });
        }
    }


    function reloadTable(reset = false) {
        edicaoEvento = false;
        $('#mes_ano').append('&ensp;(Processando - Aguarde...)');
        var count = 0;
        var stmt = function () {
            count = count + 1;
            if (count === 3) {
                edicaoEvento = true;
            }
        };
        table.ajax.reload(stmt, reset);
        table_totalizacao.ajax.reload(stmt, reset);
        // table_avaliacao_performance.ajax.reload(stmt, reset);
        table_avaliacao_performance_2.ajax.reload(stmt, reset);
        // table_apontamento_web.ajax.reload(stmt, reset);
        // table_totalizacao.ajax.reload(stmt, reset);
        // table_colaboradores.ajax.reload(stmt, reset);
    }


    function imprimirTotalizacao() {
        if ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' ||
            $('#busca [name="id_setor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Área, Setor, Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("id_depto=" + $('#busca [name="id_depto"]').val());
        q.push("id_area=" + $('#busca [name="id_area"]').val());
        q.push("id_setor=" + $('#busca [name="id_setor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());

        window.open('<?= site_url('icom/apontamento_totalizacao/pdf'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirAvaliacaoPerformance() {
        if ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' ||
            $('#busca [name="id_setor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Área, Setor, Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("id_depto=" + $('#busca [name="id_depto"]').val());
        q.push("id_area=" + $('#busca [name="id_area"]').val());
        q.push("id_setor=" + $('#busca [name="id_setor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());

        window.open('<?= site_url('icom/apontamento_desempenho_old/pdf_avaliacao_performance'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirAvaliacaoPerformance2() {
        if ($('#busca [name="id_depto"]').val() === '' || $('#busca [name="id_area"]').val() === '' ||
            $('#busca [name="id_setor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Área, Setor, Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("id_depto=" + $('#busca [name="id_depto"]').val());
        q.push("id_area=" + $('#busca [name="id_area"]').val());
        q.push("id_setor=" + $('#busca [name="id_setor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());

        window.open('<?= site_url('icom/apontamento_desempenho/pdf_avaliacao_performance'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirAvaliacaoPerformance2Feedback(campo = '') {
        let q = [];
        q.push("id=" + $('#form_avaliado_2 [name="id"]').val());
        q.push("id_feedback=" + $('#form_avaliado_2 [name="id_feedback"]').val());
        q.push("campo=" + campo);

        window.open('<?= site_url('icom/apontamento_desempenho/pdf_avaliacao_performance_feedback'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirFeedback() {
        window.open('<?= site_url('icom/apontamento_desempenho_old/pdf_avaliado_feedback'); ?>/q?id=' + $('#form_feedback [name="id"]').val(), '_blank');
    }


    function salvarMediaMensal() {
        if (confirm('Deseja salvar a média de desempenho do mês atual?')) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_desempenho/ajax_save_media_mensal') ?>',
                'type': 'POST',
                'data': $('#busca').serialize(),
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnSaveMediaMensal').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.status) {
                        alert('Média mensal salva com sucesso.');
                    } else if (json.erro) {
                        alert(json.erro);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error adding/update data');
                },
                'complete': function () {
                    $('#btnSaveMediaMensal').attr('disabled', false);
                }
            });
        }
    }


    function editFeedback(id_alocado) {
        $('#form_feedback [name="tipo"][value="0"]').prop('checked', true).trigger('change');
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho_old/ajax_edit_feedback') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_alocado': id_alocado},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $.each(json, function (key, value) {
                    $('#form_feedback [name="' + key + '"]').val(value);
                });

                $('#feedback_nome_usuario').html(json.nome_usuario_orientado);
                $('#form_feedback [name="id"]').html($(json.id_feedback).html());

                $('#modal_feedback').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function selecionarFeedback(elem) {
        var id = elem.value;

        if (id.length === 0) {
            $('#form_feedback [name="descricao"], #form_feedback [name="resultado"]').val('');
            $('#btnImprimirFeedback, #btnLimparFeedback').hide();
            CKEDITOR.instances.resultado.readOnly = true;
        } else {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_eventos/selecionar_feedback') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'beforeSend': function () {
                    $('#btnImprimirFeedback, #btnSaveFeedback, #btnLimparFeedback').attr('disabled', true);
                    $('#form_feedback [name="id"], #form_feedback [name="tipo"]').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                        return false;
                    }
                    if (json.resultado === null) {
                        json.resultado = '<p><u><strong>Resultado/ações de melhorias</strong></u><br></p><p><br></p>';
                    }
                    $('#form_avaliado_2_label').html('<strong>Colaborador(a):</strong>');
                    $('#form_avaliado_2_dados').html(json.dados);
                    $.each(json, function (key, value) {
                        $('#form_feedback [name="' + key + '"]').val(value);
                    });
                    $('#btnImprimirFeedback, #btnLimparFeedback').show();
                    CKEDITOR.instances.resultado.readOnly = false;
                },
                'complete': function () {
                    $('#btnImprimirFeedback, #btnSaveFeedback, #btnLimparFeedback').attr('disabled', false);
                    $('#form_feedback [name="id"], #form_feedback [name="tipo"]').attr('disabled', false);
                }
            });
        }
    }


    function selecionarFeedbackAvaliado(elem) {
        var id = elem.value;

        if (id.length === 0) {
            // $('#form_avaliado .feedback').val('');
            CKEDITOR.instances.resultado.readOnly = true;
        } else {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_desempenho_old/selecionar_feedback') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                        return false;
                    }
                    $('#form_avaliado [name="descricao"]').val(json.descricao);
                    CKEDITOR.instances.resultado.readOnly = false;
                }
            });
        }
    }


    function selecionarFeedbackAvaliado2(elem) {
        const id = elem.value;

        if (id.length === 0) {
            // $('#form_avaliado_2 .feedback').val('');
            $('#carrega_feedback_2, #delete_feedback_2, #imprime_feedback_2, #btnSaveAvaliado2').prop('disabled', true);
            $('#form_avaliado_2 #tab_avaliacoes2 input:not([type="checkbox"]), #form_avaliado_2 #tab_avaliacoes2 select').val('');
            CKEDITOR.instances.resultado.readOnly = true;
        } else {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_desempenho/selecionar_feedback') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                        return false;
                    }
                    $.each(json.alocado, function (key, value) {
                        $('#form_avaliado_2 [name="' + key + '"]').val(value);
                    });
                    $('#form_avaliado_2 [name="descricao"], #form_avaliado_2 [name="descricao_2"]').val(json.descricao);
                    $('#carrega_feedback_2, #delete_feedback_2, #imprime_feedback_2, #btnSaveAvaliado2').prop('disabled', id.length === 0);
                    CKEDITOR.instances.resultado.readOnly = false;
                }
            });
        }
    }


    function saveFeedback() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento_desempenho_old/ajax_save_feedback') ?>',
            'type': 'POST',
            'data': $('#form_feedback').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveFeedback').text('Salvando...');
                $('#btnImprimirFeedback, #btnSaveFeedback, #btnLimparFeedback').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_feedback').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding/update data');
            },
            'complete': function () {
                $('#btnSaveFeedback').text('Salvar');
                $('#btnImprimirFeedback, #btnSaveFeedback, #btnLimparFeedback').attr('disabled', false);
            }
        });
    }


    function excluirFeedback() {
        if (confirm('Deseja excluir o feedback?')) {
            $.ajax({
                'url': '<?= site_url('icom/apontamento_desempenho_old/ajax_delete_feedback') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form_feedback [name="id"]').val()
                },
                'beforeSend': function () {
                    $('#btnLimparFeedback').text('Excluindo...');
                    $('#btnImprimirFeedback, #btnSaveFeedback, #btnLimparFeedback').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_feedback').modal('hide');
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                },
                'complete': function () {
                    $('#btnLimparFeedback').text('Excluir');
                    $('#btnImprimirFeedback, #btnSaveFeedback, #btnLimparFeedback').attr('disabled', false);
                }
            });
        }
    }


    function relatorioFeedbackMensal() {
        $.ajax({
            'url': '<?= site_url('icom/apontamento/relatorio_feedback_mensal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'busca': busca
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#relatorio_feedback_mensal').html(json.folha);
                $('#mes_ano_arquivo_feedback').html(json.mes_ano);

                $('#modal_feedback_mensal').modal('show');
            }
        });
    }


    function visualizarApontamentoWeb() {
        $('#apontamento_web_dia_atual').prop('checked', true);
        $('#apontamento_web_mes_atual').prop('checked', false);
        $('#apontamento_web_coordenadas').prop('checked', false).trigger('change');
        $('#form_apontamento_web [name="data_inicio"], #form_apontamento_web [name="data_termino"]').val(moment().year($('#busca [name="ano"]').val()).month($('#busca [name="mes"]').val() - 1).format('DD/MM/YYYY'));
        table_apontamento_web.ajax.reload();
        $('#modal_apontamento_web').modal('show');
    }


    function imprimirRelatorioFrequencia() {
        let q = [];
        q.push("id_usuario=" + $('#form_apontamento_web [name="colaborador"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("data_inicio=" + $('#form_apontamento_web [name="data_inicio"]').val());
        q.push("data_termino=" + $('#form_apontamento_web [name="data_termino"]').val());
        q.push("status=" + $('#form_apontamento_web [name="status"]').val());

        window.open('<?= site_url('icom/apontamento_web_old/imprimir'); ?>/q?' + q.join('&'), '_blank');
    }


    function visualizarApontamentoWeb2() {
        $('#apontamento_web_2_dia_atual').prop('checked', true);
        $('#apontamento_web_2_mes_atual').prop('checked', false);
        $('#apontamento_web_2_coordenadas').prop('checked', false).trigger('change');
        $('#form_apontamento_web_2 [name="data_inicio"], #form_apontamento_web_2 [name="data_termino"]').val(moment().year($('#busca [name="ano"]').val()).month($('#busca [name="mes"]').val() - 1).format('DD/MM/YYYY'));
        table_apontamento_web_2.ajax.reload();
        $('#modal_apontamento_web_2').modal('show');
    }


    function imprimirRelatorioFrequencia2() {
        let q = [];
        q.push("id_usuario=" + $('#form_apontamento_web_2 [name="colaborador"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("data_inicio=" + $('#form_apontamento_web_2 [name="data_inicio"]').val());
        q.push("data_termino=" + $('#form_apontamento_web_2 [name="data_termino"]').val());
        q.push("status=" + $('#form_apontamento_web_2 [name="status"]').val());

        window.open('<?= site_url('icom/apontamento_web/imprimir'); ?>/q?' + q.join('&'), '_blank');
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
