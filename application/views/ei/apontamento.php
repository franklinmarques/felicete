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

    #dias_folga .btn {
        padding: 7px 6px;
    }

    #dias_folga .btn-default.active {
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    #dias_folga .btn-default.active:hover {
        color: #fff;
        background-color: #0069d9;
        border-color: #0062cc;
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

    .nav-tabs.nav-justified > li {
        display: table-cell;
        vertical-align: bottom;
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
                    <li class="active">Apontamentos Diários</li>
                    <?php $this->load->view('modal_processos', ['url' => 'ei/apontamento']); ?>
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
                                <li><a href="colaboradores"><i
                                                class="glyphicon glyphicon-list-alt text-primary"></i>
                                        Colaboradores</a></li>
                                <?php if (in_array($this->session->userdata('nivel'), array(0, 4, 7, 8, 9))): ?>
                                    <li><a href="diretorias"><i
                                                    class="glyphicon glyphicon-list-alt text-primary"></i>
                                            Clientes/Diretorias</a></li>
                                <?php endif; ?>
                                <li><a href="escolas"><i class="glyphicon glyphicon-list-alt text-primary"></i>
                                        Unidades de ensino</a></li>
                                <?php if (in_array($this->session->userdata('nivel'), array(0, 4, 7, 8, 9, 10))): ?>
                                    <li><a href="supervisores"><i
                                                    class="glyphicon glyphicon-list-alt text-primary"></i>
                                            Vincular supervisores</a></li>
                                <?php endif; ?>
                                <li><a href="cursos_disciplinas"><i
                                                class="glyphicon glyphicon-list-alt text-primary"></i>
                                        Cursos/Disciplinas</a></li>
                                <li><a href="alunos"><i class="glyphicon glyphicon-list-alt text-primary"></i>
                                        Gerenciar alunos</a></li>
                                <?php if (in_array($this->session->userdata('nivel'), array(0, 4, 7, 8, 9, 10))): ?>
                                    <li><a href="insumos"><i
                                                    class="glyphicon glyphicon-list-alt text-primary"></i>
                                            Gerenciar insumos</a></li>
                                <?php endif; ?>
                                <li><a href="ordem_servico"><i
                                                class="glyphicon glyphicon-list-alt text-primary"></i> Ordens de
                                        Serviço</a></li>
                                <li role="separator" class="divider"></li>
                                <li><a href="javascript:;" onclick="prepararOs();"><i
                                                class="glyphicon glyphicon-plus text-info"></i> Iniciar
                                        semestre</a></li>
                                <li><a href="javascript:;" onclick="prepararOsIndividual();"><i
                                                class="glyphicon glyphicon-plus text-info"></i> O.S.
                                        individual</a></li>
                                <li><a href="javascript:;" onclick="prepararExclusaoSemestre();"><i
                                                class="glyphicon glyphicon-minus text-danger"></i> Limpar
                                        semestre</a>
                                </li>
                                <!--<li><a href="eventos"><i class="glyphicon glyphicon-list-alt text-primary"></i>
                                            Relatório de eventos</a></li>
                                    <li role="separator" class="divider"></li>
                                    <li><a href="javascript:;" onclick="iniciarMapaVisitacao2();"><i
                                                    class="glyphicon glyphicon-plus text-info"></i> Iniciar
                                            Mapa de Atividades 2</a></li>
                                    <li><a href="javascript:;" onclick="limparMapaVisitacao2();"><i
                                                    class="glyphicon glyphicon-minus text-danger"></i> Limpar
                                            Mapa de Atividades 2</a></li>-->
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 right">
                        <p class="bg-info text-info" style="padding: 5px;">
                            <button style="float: right; margin: 12px 8px 0;" title="Pesquisa avançada"
                                    class="btn btn-info btn-sm" data-toggle="modal" data-target="#modal_filtro">
                                <i class="glyphicon glyphicon-filter"></i> <span class="hidden-xs">Filtrar</span>
                            </button>
                            <span>
                                <small>&emsp;<strong>Departamento:</strong> <span
                                            id="alerta_depto"><?= empty($depto_atual) ? 'Todos' : $depto_atual ?></span></small><br>
                                <small>&emsp;<strong>Cliente:</strong> <span
                                            id="alerta_diretoria"><?= empty($diretoria_atual) ? 'Todos' : $diretoria_atual ?></span></small><br>
                                <small>&emsp;<strong>Supervisor:</strong> <span
                                            id="alerta_supervisor"><?= empty($supervisor_atual) ? 'Todos' : $supervisor_atual ?></span></small><br>
                                <small>&emsp;<strong>Semestre:</strong> <span
                                            id="alerta_semestre"><?= (date('n') > 7 ? 2 : 1) . '&ordm;' ?></span></small>
                            </span>
                        </p>
                    </div>
                </div>

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= ucfirst($mes) . ' ' . date('Y') ?></span>
                        <div style="float:right; margin-top: -0.5%;">
                            <button id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
                                    onclick="mesAnterior()">
                                <i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
                            </button>
                            <div class="btn-group">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opções do mês <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li><a href="javascript:void(0)" onclick="mapaCarregamentoDeOS();"><i
                                                    class="glyphicon glyphicon-list text-info"></i>
                                            Rel. Mapa de Carregamento de O.S.</a></li>
                                    <li><a href="javascript:void(0)" onclick="medicao();"><i
                                                    class="glyphicon glyphicon-list text-info"></i> Relatório de
                                            Medição Mensal</a></li>
                                    <li><a href="javascript:void(0)" onclick="medicoesConsolidadas();"><i
                                                    class="glyphicon glyphicon-list text-info"></i> Relatório de
                                            Medições Consolidadas</a></li>
                                    <li><a href="javascript:void(0)" onclick="pagamentoPrestadores();"><i
                                                    class="glyphicon glyphicon-list text-info"></i> Relatório
                                            consolidado de Pagamento</a></li>
                                    <li><a href="javascript:void(0)" onclick="faturamentoConsolidado();"><i
                                                    class="glyphicon glyphicon-list text-info"></i> Relatório
                                            consolidado de Faturamento</a></li>
                                    <li><a href="javascript:void(0)" onclick="faturamentoConsolidadoCPS();"><i
                                                    class="glyphicon glyphicon-list text-info"></i> Relatório de
                                            Faturamento CPS</a></li>
                                    <li><a href="javascript:void(0)" onclick="opcoesMes();"><i
                                                    class="glyphicon glyphicon-list text-info"></i> Mais opções do
                                            mês</a></li>
                                </ul>
                            </div>
                            <button title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
                                    onclick="mesSeguinte()">
                                <span class="hidden-xs hidden-sm">Mês seguinte</span> <i
                                        class="glyphicon glyphicon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-body">

                        <ul class="nav nav-tabs nav-justified" role="tablist">
                            <li role="presentation" style="font-size: 13px; font-weight: bolder" class="active"><a
                                        href="#apontamento" aria-controls="apontamento" role="tab"
                                        data-toggle="tab">Apontamento Frequência</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#faturamento" aria-controls="faturamento" role="tab"
                                        data-toggle="tab">Faturamento + Pagamento</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#controle_materiais" aria-controls="controle_materiais" role="tab"
                                        data-toggle="tab">Controle de Materiais</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#visitas" aria-controls="visitas" role="tab"
                                        data-toggle="tab">Mapa de Atividades</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#dias_letivos" aria-controls="dias_letivos" role="tab"
                                        data-toggle="tab">Dias letivos</a></li>
                            <!--<li role="presentation" style="font-size: 13px; font-weight: bolder"><a
										href="#banco_horas" aria-controls="banco_horas" role="tab"
										data-toggle="tab">Banco de Horas</a></li>-->
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#frequencias" aria-controls="frequencias" role="tab"
                                        data-toggle="tab">Medições</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#aprovacoes" aria-controls="aprovacoes" role="tab" data-toggle="tab">Aprovações</a>
                            </li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#livro_ata" aria-controls="livro_ata" role="tab"
                                        data-toggle="tab">Livro ATA</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#notas_fiscais" aria-controls="notas_fiscais" role="tab"
                                        data-toggle="tab">Notas Fiscais</a></li>
                        </ul>

                        <div class="tab-content" style="border: 1px solid #ddd; border-top-width: 0;">
                            <div role="tabpanel" class="tab-pane active" id="apontamento">
                                <br>
                                <div class="row" style="margin: 1px;">
                                    <label class="col-sm-1 control-label">Função</label>
                                    <div class="col-sm-4">
                                        <select id="eventos_funcoes" class="form-control input-sm"
                                                onchange="table.ajax.reload(null, false);">
                                            <option value="">Todas</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-7 text-right">
                                        <!--<button class="btn btn-warning btn-sm btnNotificarColaboradoresSemEventoAtual"
                                                onclick="notificar_colaboradores_sem_evento_atual(1);"
                                                title="Notificar colaboradores sem evento hoje no período da manhã">
                                            M-E/S
                                        </button>
                                        <button class="btn btn-warning btn-sm btnNotificarColaboradoresSemEventoAtual"
                                                onclick="notificar_colaboradores_sem_evento_atual(2);"
                                                title="Notificar colaboradores sem evento hoje no período da tarde">
                                            T-E/S
                                        </button>
                                        <button class="btn btn-warning btn-sm btnNotificarColaboradoresSemEventoAtual"
                                                onclick="notificar_colaboradores_sem_evento_atual(3);"
                                                title="Notificar colaboradores sem evento hoje no período da noite">
                                            N-E/S
                                        </button>-->
                                        <!--<button class="btn btn-info btn-sm" onclick="prepararRecupeacaoMedicao();">
                                            &emsp;-->
                                        </button>
                                        <button class="btn btn-danger btn-sm"
                                                onclick="prepararExclusaoEventosMes();">
                                            Limpar eventos do mês
                                        </button>
                                        <button class="btn btn-success btn-sm" onclick="saveFrequenciasFimSemana();">
                                            Salvar frequências de fim de semana
                                        </button>
                                        <!--<button type="button" class="btn btn-sm btn-info"
                                                onclick="prepararEventosFaltas();"><i
                                                    class="glyphicon glyphicon-plus"></i> Verificar faltas
                                        </button>-->
                                    </div>
                                </div>
                                <table id="table"
                                       class="table table-hover table-striped table_apontamento table-condensed table-bordered"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">ID</th>
                                        <th rowspan="2" class="warning">Município/escola</th>
                                        <th rowspan="2" class="warning total_funcionarios"
                                            style="vertical-align: middle;">
                                            Funcionário(a)
                                        </th>
                                        <th rowspan="2" class="warning total_alunos" nowrap
                                            style="vertical-align: middle; padding-left: 4px; padding-right: 4px;">
                                            Aluno(s) - Horário início
                                        </th>
                                        <td colspan="31" class="date-width" id="dias"><strong>Dias</strong>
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
                            <div role="tabpanel" class="tab-pane" id="faturamento">
                                <br>
                                <div class="row">
                                    <div class="col-sm-8"><br>&emsp;
                                        <button type="button" class="btn btn-sm btn-success"
                                                id="btnFecharMes" onclick="fecharMes();">1 - Fechar mês
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success" disabled
                                                id="btnTotalizarMes" onclick="totalizarMes();">2 - Totalizar mês
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success" disabled id="btnSalvarMes"
                                                onclick="salvarMes();">3 - Recuperar/validar/salvar mês
                                        </button>
                                        <button type="button" class="btn btn-sm btn-info" id="btnRelatorioFaturamento"
                                                onclick="planilhaFaturamentoConsolidado();">4 - Faturamento
                                            consolidado
                                        </button>
                                    </div>
                                    <div class="col-sm-4">
                                        <label class="control-label text-right">Função</label>
                                        <select id="faturamento_funcoes" class="form-control input-sm"
                                                onchange="table_faturamento.ajax.reload(null, false);">
                                            <option value="">Todas</option>
                                        </select>
                                    </div>
                                    <!--<div class=" col-sm-5 text-right">
                                        <button type="button" class="btn btn-sm btn-success"
                                                id="btnRecalcularIngresso" onclick="recalcularIngresso();">
                                            Recalcular datas início reais
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success"
                                                id="btnRecalcularRecesso" onclick="recalcularRecesso();">
                                            Recalcular datas término reais
                                        </button>
                                    </div>-->
                                </div>
                                <table id="table_faturamento"
                                       class="table table-hover table_apontamento table-condensed table-bordered"
                                       cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">Município/funcionário(a)</th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Dia semana
                                        </th>
                                        <th rowspan="2" class="warning text-center" style="vertical-align: middle;">
                                            Entrada
                                            - saída
                                        </th>
                                        <th rowspan="2" class="warning text-center" style="vertical-align: middle;">
                                            Qtde.
                                            horas
                                        </th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">
                                            Profissional
                                        </th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Função
                                        </th>
                                        <th colspan="7" class="text-center">Profissional principal</th>
                                        <th colspan="7" class="text-center">Profissional substituto(a) do semestre</th>
                                        <th colspan="7" class="text-center">Profissional substituto(a) 2</th>
                                    </tr>
                                    <tr>
                                        <th>Qtde. dias</th>
                                        <th>Desc. Fatur.</th>
                                        <th>Qtde. horas</th>
                                        <th>Total horas</th>
                                        <th>Desc. faltas</th>
                                        <th>Desc. horas</th>
                                        <th>Pgto. Pserv.</th>

                                        <th>Qtde. dias</th>
                                        <th>Desc. Fatur.</th>
                                        <th>Qtde. horas</th>
                                        <th>Total horas</th>
                                        <th>Desc. faltas</th>
                                        <th>Desc. horas</th>
                                        <th>Pgto. Pserv.</th>

                                        <th>Qtde. dias</th>
                                        <th>Desc. Fatur.</th>
                                        <th>Qtde. horas</th>
                                        <th>Total horas</th>
                                        <th>Desc. faltas</th>
                                        <th>Desc. horas</th>
                                        <th>Pgto. Pserv.</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="controle_materiais">
                                <table id="table_controle_materiais"
                                       class="table table-hover table_apontamento table-condensed table-bordered"
                                       cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">Município</th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Aluno(a)
                                        </th>
                                        <th colspan="31" class="date-width">Dias</th>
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

                            <div role="tabpane" class="tab-pane" id="visitas">
                                <table id="table_visitas"
                                       class="table table-hover table-condensed table-bordered" cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="warning">Município</th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">Unidade</th>
                                        <th colspan="7" class="text-center">Mapa de Atividades do semestre</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center nome_mes1"><?= $semestre[0]; ?></th>
                                        <th class="text-center nome_mes2"><?= $semestre[1]; ?></th>
                                        <th class="text-center nome_mes3"><?= $semestre[2]; ?></th>
                                        <th class="text-center nome_mes4"><?= $semestre[3]; ?></th>
                                        <th class="text-center nome_mes5"><?= $semestre[4]; ?></th>
                                        <th class="text-center nome_mes6"><?= $semestre[5]; ?></th>
                                        <th class="text-center nome_mes7"><?= $semestre[6]; ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpane" class="tab-pane" id="dias_letivos">
                                <table id="table_dias_letivos"
                                       class="table table-hover table-condensed table-bordered" cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2" class="warning">Município</th>
                                        <th rowspan="2" class="warning" style="vertical-align: middle;">
                                            Funcionário(a)
                                        </th>
                                        <th colspan="7" class="text-center">Total de dias letivos por mês</th>
                                        <th rowspan="2" class="warning text-center" style="vertical-align: middle;">
                                            Total dias
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-center nome_mes1"><?= $semestre[0]; ?></th>
                                        <th class="text-center nome_mes2"><?= $semestre[1]; ?></th>
                                        <th class="text-center nome_mes3"><?= $semestre[2]; ?></th>
                                        <th class="text-center nome_mes4"><?= $semestre[3]; ?></th>
                                        <th class="text-center nome_mes5"><?= $semestre[4]; ?></th>
                                        <th class="text-center nome_mes6"><?= $semestre[5]; ?></th>
                                        <th class="text-center nome_mes7"><?= $semestre[6]; ?></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpane" class="tab-pane" id="banco_horas">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col-sm-3">
                                        <button type="button" class="btn btn-sm btn-info"
                                                id="btnAddCargaHoraria" onclick="addBancoHora();"><i
                                                    class="glyphicon glyphicon-plus"></i> Cadastrar carga horária
                                        </button>
                                    </div>
                                    <div class="col-sm-6 form-inline">
                                        <div class="form-group">
                                            <label style="font-size:14px;">Saldo acumulado na data
                                                de <?= date('d/m/Y'); ?></label>
                                            <input type="text" class="form-control text-center input-sm hora"
                                                   id="saldo_acumulado" placeholder="hh:mm"
                                                   style="width: 120px; font-weight: bold;"
                                                   readonly>
                                        </div>
                                        &emsp;
                                        <div class="form-group">
                                            <label>Saldo total do mês</label>
                                            <input type="text" class="form-control text-center input-sm hora"
                                                   id="saldo_mes" placeholder="hh:mm" style="width: 70px;" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <button type="button" class="btn btn-sm btn-info" id="pdfBancoHoras"
                                                onclick="imprimirBancoHoras();"><i
                                                    class="glyphicon glyphicon-print"></i> Imprimir relatório do mês
                                        </button>
                                    </div>
                                </div>
                                <table id="table_banco_horas"
                                       class="table table-hover table-condensed table-bordered" cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Entrada</th>
                                        <th>Saída</th>
                                        <th>Entrada</th>
                                        <th>Saída</th>
                                        <th>Total</th>
                                        <th>Saldo</th>
                                        <th>Observações</th>
                                        <th>Ações</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpane" class="tab-pane" id="frequencias">
                                <br>
                                <form id="filtro_frequencias" autocomplete="off">
                                    <h5 style="padding-left: 15px; font-weight: bold; color: #111343;">NOVOS
                                        APONTAMENTOS</h5>
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-4">
                                            <label style="font-size:14px;">Colaborador(a)</label>
                                            <select name="profissional" class="form-control input-sm"
                                                    onchange="table_frequencias.ajax.reload();">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-4">
                                            <label style="font-size:14px;">Escola</label>
                                            <select name="escola" class="form-control input-sm"
                                                    onchange="table_frequencias.ajax.reload();">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Data</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_atual" placeholder="dd/mm/aaaa">
                                        </div>
                                        <div class="col col-sm-2">
                                            <br>
                                            <!--<button class="btn btn-info btn-sm"
                                                    onclick="prepararRecupeacaoMedicao();">&emsp;
                                            </button>-->
                                            <button type="button" class="btn btn-info btn-sm" onclick="addMedicao();">
                                                <i class="glyphicon glyphicon-plus"></i> Medição
                                            </button>
                                        </div>
                                        <!--<div class="col col-sm-2">
                                            <label>Data término</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_termino" placeholder="dd/mm/aaaa"
                                                   onchange="table_frequencias.ajax.reload();">
                                        </div>-->
                                    </div>
                                    <hr style="border: 2px solid #111343;">
                                    <h5 style="padding-left: 15px; font-weight: bold; color: #111343;">FECHAMENTO DE
                                        MEDIÇÕES</h5>
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-8">
                                            <div class="row">
                                                <div class="col col-sm-4">
                                                    <label>Status</label>
                                                    <select name="status" class="form-control input-sm"
                                                            onchange="habilitarStatusAprovacao()">
                                                        <option value="">selecione..</option>
                                                        <option value="1">Fechando medição</option>
                                                        <option value="2">Validar medição</option>
                                                        <option value="3">Ajustar medição</option>
                                                        <option value="4">Medição validada</option>
                                                    </select>
                                                </div>
                                                <div class="col col-sm-8 text-right">
                                                    <br>
                                                    <button id="btn_salvar_status" type="button"
                                                            class="btn btn-success btn-sm"
                                                            onclick="salvarStatusAprovacao();" disabled
                                                            title="Salvar sattus da aprovação"> Salvar status da
                                                        aprovação
                                                    </button>
                                                    <button id="email_medicao" type="button"
                                                            class="btn btn-warning btn-sm"
                                                            onclick="enviarEmailMedicao();" disabled
                                                            title="Enviar medição para aprovação">
                                                        <i class="glyphicon glyphicon-envelope"></i> Enviar medição para
                                                        aprovação
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col col-sm-12">
                                                    <label>Observações da unidade - ajustes na medição</label>
                                                    <textarea name="observacoes" class="form-control"
                                                              rows="3"></textarea>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col col-sm-4 text-right">
                                            <div class="row">
                                                <br>
                                                <div class="col-col-sm-12 text-center">
                                                    <button type="button" class="btn btn-primary btn-sm"
                                                            onclick="imprimirUsuarioFrequencias();"><i
                                                                class="glyphicon glyphicon-list-alt"></i> Relatório
                                                    </button>
                                                    <button id="btnImprimirArquivoMedicao" type="button"
                                                            class="btn btn-primary btn-sm"
                                                            onclick="imprimirMedicaoValidada();"><i
                                                                class="glyphicon glyphicon-list-alt"></i> Imprimir
                                                        medição validada
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <br>
                                                <div class="col-sm-6">
                                                    <label class="control-label">Período</label>
                                                    <select name="periodo" class="form-control"
                                                            onchange="table_frequencias.ajax.reload();">
                                                        <option value="">Todos</option>
                                                        <option value="1">Manhã</option>
                                                        <option value="2">Tarde</option>
                                                        <option value="3">Noite</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-6 text-right">
                                                    <div class="checkbox text-nowrap">
                                                        <label>
                                                            <input type="checkbox" id="cabecalho_usuario_frequencia_pdf"
                                                                   checked>
                                                            Imprimir cabeçalho
                                                        </label>
                                                    </div>
                                                    <div class="checkbox text-nowrap">
                                                        <label>
                                                            <input type="checkbox" id="horarios_reais_frequencia_pdf"
                                                                   checked>
                                                            Usar horários reais
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <hr style="border: 2px solid #111343;">
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-12">
                                            <p><strong>LEGENDA:</strong> FR - Feriado | EF - Emenda de Feriado | RE
                                                - Recesso | EE - Evento Extra | HE - Horas de Estudo | SL - Sábado
                                                Letivo | SB - Sábado | DG - Domingo</p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col col-sm-12 text-center">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="toggle-vis" value="2" checked> Mostrar
                                                entradas/saídas programadas
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="toggle-vis" value="3"> Mostrar
                                                entradas/saídas reais
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="toggle-vis" value="4"> Mostrar
                                                diferencial
                                                de horas
                                            </label>
                                        </div>
                                    </div>
                                </form>
                                <table id="table_frequencias"
                                       class="table table-hover table-condensed table-bordered" cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th rowspan="3">Nome colaborador(a)</th>
                                        <th rowspan="3">Data</th>
                                        <th colspan="6" class="text-center">Manhã</th>
                                        <th colspan="6" class="text-center">Tarde</th>
                                        <th colspan="6" class="text-center">Noite</th>
                                        <th rowspan="3">Observações</th>
                                        <th rowspan="3">Justificativa</th>
                                        <th rowspan="3">Avaliação justificativa</th>
                                        <th rowspan="3">Ações</th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" class="text-center">Entrada</th>
                                        <th colspan="3" class="text-center">Saída</th>
                                        <th colspan="3" class="text-center">Entrada</th>
                                        <th colspan="3" class="text-center">Saída</th>
                                        <th colspan="3" class="text-center">Entrada</th>
                                        <th colspan="3" class="text-center">Saída</th>
                                    </tr>
                                    <tr>
                                        <th>Prog.</th>
                                        <th>Real</th>
                                        <th>Dif.</th>
                                        <th>Prog.</th>
                                        <th>Real</th>
                                        <th>Dif.</th>
                                        <!--<th>Qtde. horas</th>-->
                                        <th>Prog.</th>
                                        <th>Real</th>
                                        <th>Dif.</th>
                                        <th>Prog.</th>
                                        <th>Real</th>
                                        <th>Dif.</th>
                                        <!--<th>Qtde. horas</th>-->
                                        <th>Prog.</th>
                                        <th>Real</th>
                                        <th>Dif.</th>
                                        <th>Prog.</th>
                                        <th>Real</th>
                                        <th>Dif.</th>
                                        <!--<th>Qtde. horas</th>-->
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="aprovacoes">
                                <div class="row">
                                    <br>
                                    <label class="col-sm-2 control-label text-right">Colaborador(a)</label>
                                    <div class="col-sm-6">
                                        <select id="aprovacoes_colaboradores" class="form-control input-sm"
                                                onchange="table_aprovacoes.ajax.reload(null, false);">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="col-sm-3 text-right">
                                        <button type="button" class="btn btn-info btn-sm"
                                                onclick="imprimirMedicoes();"><i
                                                    class="glyphicon glyphicon-print"></i> Imprimir
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <br>
                                    <label class="col-sm-2 control-label text-right">Escola</label>
                                    <div class="col-sm-6">
                                        <select id="aprovacoes_escolas" class="form-control input-sm"
                                                onchange="table_aprovacoes.ajax.reload(null, false);">
                                            <option value="">Todas</option>
                                        </select>
                                    </div>
                                </div>
                                <table id="table_aprovacoes"
                                       class="table table-hover table_apontamento table-condensed table-bordered"
                                       style="width: 100%; border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th rowspan="2">Unidade ensino</th>
                                        <th rowspan="2">Aluno(s)</th>
                                        <th rowspan="2">Curso</th>
                                        <th rowspan="2">Profissionais</th>
                                        <th rowspan="2">Função</th>
                                        <th colspan="3" class="text-center">Aprovação diretores</th>
                                        <th colspan="2" nowrap="">Qtde. aprovada</th>
                                        <th rowspan="2">Ações</th>
                                        <th colspan="3" class="text-center">Aprovação CPS</th>
                                    </tr>
                                    <tr>
                                        <th>Status aprovação (unidade)</th>
                                        <th>Data/horário aprovação (unidade)</th>
                                        <th>Nome aprovador (unidade)</th>
                                        <th>Dias</th>
                                        <th>Horas</th>
                                        <th>Status aprovação (CPS)</th>
                                        <th>Data/horário aprovação (CPS)</th>
                                        <th>Nome aprovador (CPS)</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpane" class="tab-pane" id="livro_ata">
                                <br>
                                <form id="filtro_livro_ata" autocomplete="off">
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-4">
                                            <label style="font-size:14px;">Colaborador(a)</label>
                                            <select name="profissional" class="form-control input-sm"
                                                    onchange="table_livro_ata.ajax.reload();">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-4">
                                            <label style="font-size:14px;">Escola</label>
                                            <select name="escola" class="form-control input-sm"
                                                    onchange="table_livro_ata.ajax.reload();">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Início período</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_inicio" placeholder="dd/mm/aaaa"
                                                   onchange="table_livro_ata.ajax.reload();">
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Término período</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_termino" placeholder="dd/mm/aaaa"
                                                   onchange="table_livro_ata.ajax.reload();">
                                        </div>
                                        <div class="col col-sm-2 text-right">
                                            <br>
                                            <button type="button" class="btn btn-info btn-sm"
                                                    onclick="imprimirLivroAta();"><i
                                                        class="glyphicon glyphicon-print"></i> Imprimir
                                            </button>
                                        </div>
                                    </div>
                                </form>
                                <table id="table_livro_ata"
                                       class="table table-hover table-condensed table-bordered" cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Início período</th>
                                        <th>Término período</th>
                                        <th>Aluno(s)</th>
                                        <th>Período</th>
                                        <th>Curso</th>
                                        <th>Módulo</th>
                                        <th>Escola</th>
                                        <th>Atividades</th>
                                        <th>Dificuldades</th>
                                        <th>Observações</th>
                                        <th>Ações</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpane" class="tab-pane" id="notas_fiscais">
                                <br>
                                <form id="filtro_notas_fiscais" autocomplete="off">
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-5">
                                            <label style="font-size:14px;">Colaborador(a)</label>
                                            <select name="profissional" class="form-control input-sm"
                                                    onchange="table_notas_fiscais.ajax.reload();">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-2">
                                            <label style="font-size:14px;">Ano</label>
                                            <input name="ano" type="text" class="form-control input-sm ano"
                                                   onchange="table_notas_fiscais.ajax.reload();"
                                                   value="<?= date('Y') ?>">
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Mês</label>
                                            <?= form_dropdown('mes', $meses, date('m'), 'class="form-control input-sm" onchange="table_notas_fiscais.ajax.reload();"') ?>
                                        </div>
                                        <div class="col-md-2" id="semestre_notas_fiscais">
                                            <label class="control-label">Semestre</label>
                                            <div>
                                                <label class="radio-inline">
                                                    <?= form_radio('semestre', '1', date('n') <= 7, 'id="semestre_nota_fiscal1" onchange="table_notas_fiscais.ajax.reload();"' . (date('n') > 7 ? ' disabled=""' : '')); ?>
                                                    1&ordm;
                                                </label>
                                                <label class="radio-inline">
                                                    <?= form_radio('semestre', '2', date('n') > 7, 'id="semestre_nota_fiscal2" onchange="table_notas_fiscais.ajax.reload();"' . (date('n') < 7 ? ' disabled=""' : '')); ?>
                                                    2&ordm;
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <table id="table_notas_fiscais"
                                       class="table table-hover table-condensed table-bordered" cellspacing="0"
                                       width="100%" style="border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th>Nota</th>
                                        <th>Data emissão</th>
                                        <th>N&ordm;&nbsp;nota fiscal</th>
                                        <th>Data/hora criação</th>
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
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="control-label">Filtrar por departamento</label>
                                    <?= form_dropdown('depto', $depto, $depto_atual, 'onchange="atualizarFiltro()" class="form-control input-sm"'); ?>
                                </div>
                                <div class="col-md-6">
                                    <label class="control-label">Filtrar por cliente</label>
                                    <?= form_dropdown('diretoria', $diretoria, $diretoria_atual, 'onchange="atualizarFiltro();" class="form-control input-sm"'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <label class="control-label">Filtrar por supervisor</label>
                                    <?= form_dropdown('supervisor', $supervisor, $supervisor_atual, 'class="form-control input-sm"'); ?>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Mês</label>
                                    <?= form_dropdown('mes', $meses, date('m'), 'class="form-control input-sm" onchange="atualizarSemestre();"'); ?>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Ano</label>
                                    <input name="ano" type="number" value="<?= date('Y') ?>" size="4"
                                           class="form-control input-sm" placeholder="aaaa">
                                </div>
                                <div class="col-md-2" id="busca_semestre">
                                    <label class="control-label">Semestre</label>
                                    <div>
                                        <label class="radio-inline">
                                            <?= form_radio('semestre', '1', date('n') <= 7, 'id="semestre1"'); ?>
                                            1&ordm;
                                        </label>
                                        <label class="radio-inline">
                                            <?= form_radio('semestre', '2', date('n') > 7, 'id="semestre2"'); ?>
                                            2&ordm;
                                        </label>
                                    </div>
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
        <div class="modal fade" id="modal_os" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Iniciar semestre</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_os" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="depto" value="">
                            <input type="hidden" name="diretoria" value="">
                            <input type="hidden" name="supervisor" value="">
                            <input type="hidden" name="ano" value="">
                            <input type="hidden" name="semestre" value="">
                            <input type="hidden" name="mes" value="">
                            <div class="row form-group">
                                <div class="col-md-11 col-md-offset-1">
                                    <label class="radio-inline">
                                        <input type="radio" name="possui_mapa_visitacao" value="1" checked>
                                        Iniciar Apontamentos + Mapa de Atividades
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="possui_mapa_visitacao" value="0"> Iniciar
                                        somente Apontamentos
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-md-10 col-md-offset-1"
                                     style="border: 2px solid #ccc; padding-top:14px; margin-bottom:12px;">
                                    <div class="row form-group">
                                        <div class="col-md-5">
                                            <label class="radio-inline">
                                                <input type="radio" class="iniciar_os" value="1" checked> Iniciar
                                                todas as O. S.
                                            </label>
                                            <label class="radio-inline">
                                                <input type="radio" class="iniciar_os" value="2"> Iniciar por escola
                                            </label>
                                        </div>
                                        <label class="control-label col-md-3">Ordem de serviço</label>
                                        <div class="col-md-4">
                                            <?= form_dropdown('ordem_servico', ['' => 'selecione...'], '', 'class="form-control" onchange="filtrarOsEscolas();"'); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-12">
                                    <?= form_multiselect('escolas[]', [], [], 'id="os_escolas" class="demo1" size="8"'); ?>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveOS" onclick="iniciarSemestre()" class="btn btn-success"
                                data-dismiss="modal">Alocar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_os_individual" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Alocar Ordem de Serviço Individual</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_os_individual" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="depto" value="">
                            <input type="hidden" name="diretoria" value="">
                            <input type="hidden" name="supervisor" value="">
                            <input type="hidden" name="ano" value="">
                            <input type="hidden" name="ano_os" value="">
                            <input type="hidden" name="semestre" value="">
                            <input type="hidden" name="semestre_os" value="">
                            <div class="row form-group">
                                <div class="col-md-8 col-md-offset-3">
                                    <label class="radio-inline">
                                        <input type="radio" name="semestre_anterior" id="semestre_anterior_0" value="0"
                                               onchange="montarOsSemestreAnterior()" checked>
                                        Semestre atual
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="semestre_anterior" id="semestre_anterior_1" value="1"
                                               onchange="montarOsSemestreAnterior(1)">
                                        Semestre anterior
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Ordem de serviço</label>
                                <div class="col-md-8">
                                    <?= form_dropdown('ordem_servico', array('' => 'selecione...'), '', 'class="form-control" onchange="prepararOsEscolaIndividual(this);"'); ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Escola</label>
                                <div class="col-md-8">
                                    <?= form_dropdown('escola', ['' => 'selecione...'], '', 'class="form-control" onchange="prepararOsAlunoIndividual(this);"'); ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Aluno</label>
                                <div class="col-md-8">
                                    <?= form_dropdown('aluno', ['' => 'selecione...'], '', 'class="form-control" onchange="prepararOsDiaSemanaIndividual(this);"'); ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Dia da semana</label>
                                <div class="col-md-3">
                                    <?= form_dropdown('dia_semana', ['' => 'Todos'], '', 'class="form-control" onchange="prepararOsPeriodoIndividual(this)"'); ?>
                                </div>
                                <label class="control-label col-md-2">Período</label>
                                <div class="col-md-3">
                                    <?= form_dropdown('periodo', ['' => 'Todos'], '', 'class="form-control"'); ?>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveOSIndividual" onclick="salvarOsIndividual()"
                                class="btn btn-success"
                                data-dismiss="modal">Alocar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_os_exclusao" role="dialog">
            <div class="modal-dialog" style="width:340px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Limpar semestre</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_os_exclusao" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="depto" value="">
                            <input type="hidden" name="diretoria" value="">
                            <input type="hidden" name="supervisor" value="">
                            <input type="hidden" name="ano" value="">
                            <input type="hidden" name="semestre" value="">
                            <div class="row form-group">
                                <div class="col-md-12">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="possui_mapa_visitacao" value="0" checked>
                                            Limpar
                                            somente Apontamentos
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="possui_mapa_visitacao" value="1" checked>
                                            Limpar Apontamentos + Mapa de Atividades
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnLimparOS" onclick="limparSemestre()" class="btn btn-danger"
                                data-dismiss="modal">Limpar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
                            <input type="hidden" value="" name="mes"/>
                            <div class="row form-group">
                                <div class="col-xs-10 col-xs-offset-2 controls">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="dias_uteis" value="1"
                                                   onchange="marcarEventosFaltasDiasUteis(this);"> Todos os dias
                                            úteis do mês
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-4">Dia</label>
                                <div class="col-md-4">
                                    <select name="dia" class="form-control">
                                        <option value="">...</option>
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
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar evento de apontamento</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_alocado"/>
                            <input type="hidden" value="" name="data"/>
                            <input type="hidden" value="" name="periodo"/>
                            <div class="row form-group" style="margin-bottom: 0px;">
                                <label class="control-label col-md-2"
                                       style="margin-top: -13px; font-weight: bolder;">Ordem de
                                    serviço:<br>Município:<br>Escola:<br>Data:</label>
                                <div class="col-md-6" style="margin-top: -13px;">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="ordem_servico"></span><br>
                                        <span id="municipio"></span><br>
                                        <span id="escola"></span><br>
                                        <span id="data"></span>
                                    </p>
                                </div>
                                <div class="col-md-4 text-right">
                                    <button type="button" id="btnSave" onclick="save()" class="btn btn-success">
                                        Salvar
                                    </button>
                                    <button type="button" id="btnApagar" onclick="apagar()" class="btn btn-danger">
                                        Excluir
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                    <br>
                                    <label class="checkbox-inline" style="margin-top: 10px;">
                                        <input type="checkbox" name="nao_salvar_medicao" value="1"> Não salvar medição
                                    </label>
                                </div>
                            </div>
                            <hr style="margin-top: 0px;">
                            <div class="row">
                                <div class="col-sm-3">
                                    <h4>Dias alvo do evento</h4>
                                </div>
                                <div class="col-sm-9">
                                    <label class="checkbox-inline">
                                        <input type="checkbox" name="horarios_padrao" value="1"
                                               onchange="definirHorariosPadrao();"> Definir horários de entrada e
                                        saída padrão nos dias alvo
                                    </label>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label class="control-label">Mês atual</label>&emsp;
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
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Tipo de evento</label>
                                <div class="col col-md-8">
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="FA"> Falta
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="PV"> Posto vago
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="AT"> Atraso
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="SA"> Saída antecipada
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="FE"> Feriado
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="EM"> Emenda feriado
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="RE"> Recesso
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="AF"> Aluno ausente
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="EE"> Evento Extra
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="HE"> Horas de Estudo
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="SL"> Sábado Letivo
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="PN"> Presença normal
                                    </label>
                                    <label class="radio-inline evento_final_semana">
                                        <input type="radio" name="status" value="SB"> Sábado
                                    </label>
                                    <label class="radio-inline evento_final_semana">
                                        <input type="radio" name="status" value="DG"> Domingo
                                    </label>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Funcionário(a) principal</label>
                                <div class="col-md-6">
                                    <select name="id_usuario" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <label class="control-label col-md-2">Desconto/acréscimo</label>
                                <div class="col-md-2" style="width: 14%;">
                                    <input name="desconto" class="form-control desconto text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Funcionário(a) Subst. 1</label>
                                <div class="col-md-6">
                                    <select name="id_alocado_sub1" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <label class="control-label col-md-2">Desconto/acréscimo</label>
                                <div class="col-md-2" style="width: 14%;">
                                    <input name="desconto_sub1" class="form-control desconto text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Funcionário(a) Subst. 2</label>
                                <div class="col-md-6">
                                    <select name="id_alocado_sub2" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <label class="control-label col-md-2">Desconto/acréscimo</label>
                                <div class="col-md-2" style="width: 14%;">
                                    <input name="desconto_sub2" class="form-control desconto text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-2"><strong>Horário Manhã</strong></label>
                                <label class="control-label col-md-1">Entrada</label>
                                <div class="col-md-2">
                                    <input name="horario_entrada_1"
                                           class="form-control desconto horario_padrao text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1" style="width:50px;">Saída</label>
                                <div class="col-md-2">
                                    <input name="horario_saida_1"
                                           class="form-control desconto horario_padrao text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1" style="width:100px;">Funcionário(a)</label>
                                <div class="col-md-2">
                                    <select name="substituto_horario_1" class="form-control">
                                        <option value="">Principal</option>
                                        <option value="1">Substituto 1</option>
                                        <option value="2">Substituto 2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2"><strong>Horário Tarde</strong></label>
                                <label class="control-label col-md-1">Entrada</label>
                                <div class="col-md-2">
                                    <input name="horario_entrada_2"
                                           class="form-control desconto horario_padrao text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1" style="width:50px;">Saída</label>
                                <div class="col-md-2">
                                    <input name="horario_saida_2"
                                           class="form-control desconto horario_padrao text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1" style="width:100px;">Funcionário(a)</label>
                                <div class="col-md-2">
                                    <select name="substituto_horario_2" class="form-control">
                                        <option value="">Principal</option>
                                        <option value="1">Substituto 1</option>
                                        <option value="2">Substituto 2</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2"><strong>Horário Noite</strong></label>
                                <label class="control-label col-md-1">Entrada</label>
                                <div class="col-md-2">
                                    <input name="horario_entrada_3"
                                           class="form-control desconto horario_padrao text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1" style="width:50px;">Saída</label>
                                <div class="col-md-2">
                                    <input name="horario_saida_3"
                                           class="form-control desconto horario_padrao text-center"
                                           type="text" value="" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1" style="width:100px;">Funcionário(a)</label>
                                <div class="col-md-2">
                                    <select name="substituto_horario_3" class="form-control">
                                        <option value="">Principal</option>
                                        <option value="1">Substituto 1</option>
                                        <option value="2">Substituto 2</option>
                                    </select>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Observações</label>
                                <div class="col-md-8">
                                    <textarea name="observacoes" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Ocorrências
                                    cuidador(a)/aluno(s)</label>
                                <div class="col-md-8">
                                                    <textarea name="ocorrencia_cuidador_aluno" class="form-control"
                                                              rows="2"></textarea>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Ocorrências professor(es)</label>
                                <div class="col-md-8">
                                                    <textarea name="ocorrencia_professor" class="form-control"
                                                              rows="2"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_eventos" role="dialog">
            <div class="modal-dialog modal-sm" style="width: 320px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Edição de eventos</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_eventos" class="form-horizontal">
                            <input type="hidden" value="" name="data"/>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Data</label>
                                <div class="col-md-9">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="data_evento"></span>
                                    </p>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Status</label>
                                <div class="col-sm-9">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="status" value="FE" checked>
                                            Feriado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="status" value="EM">
                                            Emenda de feriado
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="status" value="RE">
                                            Recesso
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEventos" onclick="saveEventos()"
                                class="btn btn-success">Replicar
                        </button>
                        <button type="button" id="btnDeleteEventos" onclick="deleteEventos()"
                                class="btn btn-danger">Limpar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_cuidador" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar funcionário(a) alocado(a)</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_cuidador" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" id="form_cuidador_telefone"/>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Funcionário(a)</label>
                                <div class="col-md-8">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="cuidador_antigo"></span>
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Cargo/função</label>
                                <div class="col-sm-8">
                                    <select id="cuidador_funcao" class="form-control"
                                            onchange="filtrarCuidador()">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Município</label>
                                <div class="col-sm-8">
                                    <select id="cuidador_municipio" class="form-control"
                                            onchange="filtrarCuidador()">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Mudar para <span
                                            class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <select name="id_cuidador" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <hr style="border: 2px solid #777;">
                            <h4>Notificar faltas</h4>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Notificar falta</label>
                                <div class="col-sm-8">
                                    <button id="btnNotificarCuidadorWhatsApp" class="btn btn-warning btn-sm"
                                            type="button" onclick="notificarCuidadorWhatsapp();">
                                        <i class="fa fa-whatsapp"></i> Notificar
                                    </button>
                                    <button id="btnNotificarCuidador" class="btn btn-warning btn-sm"
                                            type="button" onclick="notificarCuidador();">
                                        <i class="fa fa-envelope"></i> Notificar
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Mensagem da notificação</label>
                                <div class="col-sm-8">
                                    <textarea id="form_cuidador_mensagem_notificacao" class="form-control" rows="3"
                                              maxlength="255">Teste</textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveCuidador" onclick="saveCuidador()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_disciplina_aluno" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastro de notas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_disciplina_aluno" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Aluno(a):<br>Módulo:</label>
                                <div class="col-md-8">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="dados_disciplina_aluno"></span>
                                    </p>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-3">Disciplina</label>
                                <div class="col-sm-8">
                                    <select name="id_disciplina" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-5">Média final do semestre</label>
                                <div class="col-sm-3">
                                    <input name="media_semestral" type="text" class="form-control nota">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDisciplinaAluno" onclick="saveDisciplinaAluno()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_qtde_horas" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar ajuste mensal</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_qtde_horas" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="semestre"/>
                            <input type="hidden" value="" name="substituto"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5">Qtde. horas</label>
                                <div class="col-md-4">
                                    <input name="total_horas_mes" type="text" value=""
                                           class="form-control hora_descontada">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveQtdeHoras" onclick="saveQtdeHoras()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_qtde_dias" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar quantidade de dias</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_qtde_dias" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="semestre"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="substituto"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5">Qtde. dias</label>
                                <div class="col-md-3">
                                    <input name="total_semanas" type="text" value=""
                                           class="form-control text-right dia">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveQtdeDias" onclick="saveQtdeDias()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_desconto_mensal" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar desconto mensal</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_desconto_mensal" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="semestre"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="substituto"/>
                            <input type="hidden" value="" name="endosso_original"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5">Desconto mensal</label>
                                <div class="col-md-3">
                                    <input name="endosso" type="text" value="" class="form-control text-right">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-5">Desconto mensal (original)</label>
                                <div class="col-md-3">
                                    <input name="desconto" type="text" value="" class="form-control text-right">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDescontoMensal" onclick="saveDescontoMensal()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_horario" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar horário de entrada/saída</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_horario" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="semestre"/>
                            <input type="hidden" value="" name="mes"/>
                            <div class="row form-group">
                                <label class="control-label col-md-4"
                                       style="margin-top: -13px; font-weight: bolder;">Cuidador(a):<br>Município:<br>Escola:<br>Mês/ano:<br>Dia
                                    semana/horário:</label>
                                <div class="col-md-8" style="margin-top: -13px;">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="nome_horario"></span><br>
                                        <span id="municipio_horario"></span><br>
                                        <span id="escola_horario"></span><br>
                                        <span id="mes_ano_horario"></span><br>
                                        <span id="horario_semana_horario"></span>
                                    </p>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-4">Novo horário</label>
                                <div class="col-md-5">
                                    <div class="input-group input-large">
                                        <input type="text" class="form-control text-center hora"
                                               name="horario_inicio" placeholder="hh:mm">
                                        <span class="input-group-addon">às</span>
                                        <input type="text" class="form-control text-center hora"
                                               name="horario_termino" placeholder="hh:mm">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveHorario" onclick="saveHorario()"
                                class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_substituto" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastro de colaborador substituto</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_substituto" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="semestre"/>
                            <div class="row form-group">
                                <label class="control-label col-md-3"
                                       style="margin-top: -13px; font-weight: bolder;">Cuidador(a) original:<br>Município:<br>Escola:<br>Mês/ano:<br>Dia
                                    semana/horário:</label>
                                <div class="col-md-6" style="margin-top: -13px;">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="nome_sub"></span><br>
                                        <span id="municipio_sub"></span><br>
                                        <span id="escola_sub"></span><br>
                                        <span id="mes_ano_sub"></span><br>
                                        <span id="horario_semana_sub"></span>
                                    </p>
                                </div>
                                <div class="col-md-3 text-right">
                                    <button type="button" id="btnSaveSubstituto" onclick="saveSubstituto()"
                                            class="btn btn-success">Salvar
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <fieldset>
                                <legend>
                                    <small>Profissional substituto</small>
                                </legend>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Filtrar município</label>
                                    <div class="col-md-5">
                                        <select id="municipio_sub1" class="form-control">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cargo</label>
                                    <div class="col-md-4">
                                        <select name="cargo_sub1" class="form-control"
                                                onchange="atualizarFuncaoSubstituto();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                    <label class="control-label col-md-1">Função</label>
                                    <div class="col-md-4">
                                        <select name="funcao_sub1" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Profissional</label>
                                    <div class="col-md-4">
                                        <select name="id_cuidador_sub1" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                    <label class="control-label col-md-2" style="width: 12%;">Data
                                        início</label>
                                    <div class="col-md-2">
                                        <input name="data_substituicao1" type="text" value=""
                                               class="form-control text-center data" placeholder="dd/mm/aaaa">
                                    </div>
                                    <div class="col-md-1 text-right">
                                        <button type="button" id="btnSaveSubstituto"
                                                onclick="limparSubstituto(1)"
                                                class="btn btn-danger">Excluir
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                            <!--<fieldset>
                                    <legend>
                                        <small>Profissional substituto 2</small>
                                    </legend>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Filtrar município</label>
                                        <div class="col-md-4">
                                            <select id="municipio_sub2" class="form-control">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                        <label class="control-label col-md-1">Tipo</label>
                                        <div class="col-md-4">
                                            <select name="funcao_sub2" class="form-control">
                                                <option value="">selecione...</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Profissional</label>
                                        <div class="col-md-4">
                                            <select name="id_cuidador_sub2" class="form-control">
                                                <option value="">selecione...</option>
                                            </select>
                                        </div>
                                        <label class="control-label col-md-2" style="width: 12%;">Data início</label>
                                        <div class="col-md-2">
                                            <input name="data_substituicao2" type="text" value=""
                                                   class="form-control text-center data" placeholder="dd/mm/aaaa">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" id="btnSaveSubstituto" onclick="limparSubstituto(2)"
                                                    class="btn btn-danger">Limpar substituto
                                            </button>
                                        </div>
                                    </div>
                                </fieldset>-->
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_cargo_funcao" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar cargo/função</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_cargo_funcao" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="semestre"/>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Cargo</label>
                                <div class="col-md-9">
                                    <select name="cargo" class="form-control"
                                            onchange="atualizarCargoFuncaoHorario();">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Função</label>
                                <div class="col-md-9">
                                    <select name="funcao" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-9 col-md-offset-2">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="todo_periodo" value="1"> Mudar para todo o
                                            período
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveCargoFuncao" onclick="saveCargoFuncaoHorario()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_totalizacao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Planilha de Faturamento</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_totalizacao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_alocacao"/>
                            <input type="hidden" value="" name="id_escola"/>
                            <input type="hidden" value="" name="cargo"/>
                            <input type="hidden" value="" name="funcao"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="substituto"/>
                            <input type="hidden" value="" name="temp_id_alocado"/>
                            <input type="hidden" value="" name="temp_periodo"/>
                            <input type="hidden" value="" name="observacoes"/>
                            <div class="row">
                                <div class="col-md-5">
                                    <div class="row form-group">
                                        <label class="control-label col-md-7">Data de aprovação</label>
                                        <div class="col-md-5">
                                            <input name="data_aprovacao" type="text" value=""
                                                   class="form-control text-center data"
                                                   placeholder="dd/mm/aaaa">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-7">Envio solicitação
                                            faturamento</label>
                                        <div class="col-md-5">
                                            <input name="data_envio_solicitacao" type="text" value=""
                                                   class="form-control text-center data"
                                                   placeholder="dd/mm/aaaa">
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-7 text-right">
                                    <button type="button" id="btnSaveTotalizacao" onclick="saveFaturamento()"
                                            class="btn btn-success">Salvar
                                    </button>
                                    <button type="button" id="btnRecuperarTotalizacao"
                                            onclick="recuperarFaturamento()"
                                            class="btn btn-info">Recuperar e validar base
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                    <div class="text-right">
                                        <br>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="preservar_edicao" value="1"
                                                       onchange="preservarEdicaoTotalizacao()"> Proteger
                                                contra recuperação/validação geral do mês
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <hr style="margin-top: 0px;">
                            <div id="planilha_faturamento" class="row">

                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_faturamento_consolidado" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Planilha de faturamento consolidado</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_faturamento_consolidado" class="form-horizontal">
                            <div class="row form-group">
                                <label class="control-label col-md-1">Supervisor</label>
                                <div class="col-md-5">
                                    <?= form_dropdown('id_supervisor', $supervisor, '', 'class="form-control input-sm" onchange="filtrarFaturamentoConsolidado(this)"'); ?>
                                </div>
                                <div class="col-md-6 text-right">
                                    <button type="button" id="btnSaveFaturamentoConsolidado"
                                            onclick="saveFaturamentoConsolidado()"
                                            class="btn btn-success">Salvar
                                    </button>
                                    <button type="button" id="btnRecuperarFaturamentoConsolidado"
                                            onclick="recuperarFaturamentoConsolidado()"
                                            class="btn btn-info">Recuperar e validar base
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <hr style="margin-top: 0px;">
                            <div id="planilha_faturamento_consolidado" class="row">

                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_data_real_totalizacao" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Cadastrar data</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_data_real_totalizacao" class="form-horizontal">
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="semestre"/>
                            <input type="hidden" value="" name="id_alocado"/>
                            <input type="hidden" value="" name="periodo"/>
                            <input type="hidden" value="" name="cargo"/>
                            <input type="hidden" value="" name="funcao"/>
                            <input type="hidden" value="" name="id_alunos"/>
                            <input type="hidden" value="" name="fechamento"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5" id="data_real_totalizacao">Data
                                    projetada</label>
                                <div class="col-md-3">
                                    <input name="data_real_totalizacao" type="text"
                                           class="form-control text-center data">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDataRealTotalizacao"
                                onclick="saveDataRealTotalizacao()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_delete_alocados" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Desalocar tipo de dados</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_delete_alocados" class="form-horizontal">
                            <input type="hidden" value="" name="id_alocado"/>
                            <input type="hidden" value="" name="periodo"/>
                            <input type="hidden" value="" name="cargo"/>
                            <input type="hidden" value="" name="funcao"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="semestre"/>
                            <div class="row form-group">
                                <div class="col-md-10 col-md-offset-1">
                                    <p style="margin: 0;"><strong>Período:</strong> <span
                                                id="desalocar_periodo"></span>
                                    </p>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-10 col-md-offset-1">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo" value="1"> <strong>Escola:</strong>
                                            <span id="desalocar_escola"></span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-2 col-sm-offset-1">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo" value="2">
                                            <strong>Aluno(s):</strong>
                                            <span id="desalocar_alunos"></span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-sm-8">
                                    <select name="id_aluno" class="form-control">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-3"><strong>Dia semana:</strong></label>
                                <div class="col-sm-4">
                                    <select name="dia_semana" class="form-control">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnDeleteAlocados" onclick="deleteAlocados()"
                                class="btn btn-danger">Desalocar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ajuste_mensal" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar ajuste mensal</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_ajuste_mensal" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="substituto"/>
                            <div class="row form-group">
                                <label class="control-label col-md-5">Ajuste mensal</label>
                                <div class="col-md-4">
                                    <input name="horas_descontadas" type="text" value=""
                                           class="form-control hora_descontada">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAjusteMensal" onclick="saveAjusteMensal()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
                        <h3 class="modal-title">Planilha de pagamento de Prestador de Serviços</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_pagamento_prestador" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="mes"/>
                            <input type="hidden" value="" name="semestre"/>
                            <input type="hidden" value="" name="id_horario"/>
                            <input type="hidden" value="" name="substituto"/>
                            <div class="row form-group">
                                <label class="control-label col-md-2">N&ordm; nota fiscal</label>
                                <div class="col-md-2">
                                    <input name="numero_nota_fiscal" type="text" value=""
                                           class="form-control">
                                </div>
                                <label class="control-label col-md-1">Status</label>
                                <div class="col-md-4">
                                    <select name="status" class="form-control">
                                        <option value="">Validar valor</option>
                                        <option value="1">Eu concordo com o valor a ser pago</option>
                                        <option value="2">Não concordo com o valor a ser pago</option>
                                    </select>
                                </div>
                                <!--                                <div class="col-md-2 text-nowrap">-->
                                <!--<div class="checkbox">
                                    <label>
                                        <input type="checkbox" name="pagamento_proporcional" value="1">
                                        Pagamento proporcional
                                    </label>
                            </div>-->
                                <!--                                </div>-->
                                <div class="col-md-3 text-right">
                                    <button type="button" id="btnSavePagamentoPrestador"
                                            onclick="savePagamentoPrestador()"
                                            class="btn btn-success">Salvar
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Data emissão</label>
                                <div class="col-md-2">
                                    <input name="data_emissao" type="text" value=""
                                           class="form-control text-center data" placeholder="dd/mm/aaaa">
                                </div>
                                <label class="control-label col-md-1 text-nowrap">Cód. alfa</label>
                                <div class="col-md-3">
                                    <input name="codigo_alfa" type="text" value=""
                                           class="form-control">
                                </div>
                                <div class="col-md-4 text-right">
                                    <button type="button" id="btnRecuperarPagamentoPrestador"
                                            onclick="recuperarPagamentoPrestador()"
                                            class="btn btn-info">Recuperar e validar base
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-12 text-right">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="preservar_edicao" value="1"
                                                   onchange="preservarEdicaoPagamentoPrestador()"> Proteger
                                            contra recuperação/validação geral do mês
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <hr>
                            <!--<div class="row form-group">
                                <div class="col-md-12">
                                    <button class="btn btn-info btn-sm" type="button" data-toggle="collapse"
                                            data-target="#notas_complementares" aria-expanded="false"
                                            aria-controls="notas_complementares">
                                        <i class="fa fa-pencil"></i> Notas complementares
                                    </button>
                                </div>
                            </div>-->
                            <!--<div class="collapse" id="notas_complementares">-->
                            <fieldset>
                                <legend>Notas complementares</legend>
                                <div class="row form-group">
                                    <input type="hidden" name="id_complementar_1" value="">
                                    <label class="control-label col-md-2">N&ordm; nota fiscal</label>
                                    <div class="col-md-2">
                                        <input name="numero_nota_fiscal_complementar_1" type="text" value=""
                                               class="form-control complementar_1">
                                    </div>
                                    <label class="control-label col-md-1 text-nowrap">Data emissão</label>
                                    <div class="col-md-2">
                                        <input name="data_emissao_complementar_1" type="text" value=""
                                               class="form-control text-center data complementar_1"
                                               placeholder="dd/mm/aaaa">
                                    </div>
                                    <label class="control-label col-md-1 text-nowrap">Cód. alfa</label>
                                    <div class="col-md-2">
                                        <input name="codigo_alfa_complementar_1" type="text" value=""
                                               class="form-control complementar_1">
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="remover_complementar_1" value="1"
                                                   onchange="toggleComplementar();"> Remover ao salvar
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <input type="hidden" name="id_complementar_2" value="">
                                    <label class="control-label col-md-2">N&ordm; nota fiscal</label>
                                    <div class="col-md-2">
                                        <input name="numero_nota_fiscal_complementar_2" type="text" value=""
                                               class="form-control complementar_2">
                                    </div>
                                    <label class="control-label col-md-1 text-nowrap">Data emissão</label>
                                    <div class="col-md-2">
                                        <input name="data_emissao_complementar_2" type="text" value=""
                                               class="form-control text-center data complementar_2"
                                               placeholder="dd/mm/aaaa">
                                    </div>
                                    <label class="control-label col-md-1 text-nowrap">Cód. alfa</label>
                                    <div class="col-md-2">
                                        <input name="codigo_alfa_complementar_2" type="text" value=""
                                               class="form-control complementar_2">
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="remover_complementar_2" value="1"
                                                   onchange="toggleComplementar();"> Remover ao salvar
                                        </label>
                                    </div>
                                </div>
                            </fieldset>
                            <!--                            </div>-->
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Valor extra</label>
                                <div class="col-md-2">
                                    <input name="valor_extra_1" type="text" value=""
                                           class="form-control text-right valor">
                                </div>
                                <label class="control-label col-md-1">Justificativa</label>
                                <div class="col-md-5">
                                    <input name="justificativa_1" type="text" value=""
                                           class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Valor extra</label>
                                <div class="col-md-2">
                                    <input name="valor_extra_2" type="text" value=""
                                           class="form-control text-right valor">
                                </div>
                                <label class="control-label col-md-1">Justificativa</label>
                                <div class="col-md-5">
                                    <input name="justificativa_2" type="text" value=""
                                           class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2 text-nowrap">Data início</label>
                                <div class="col-md-2">
                                    <input name="data_inicio_contrato" type="text" value=""
                                           class="form-control text-center data" readonly="">
                                </div>
                                <label class="control-label col-md-3">Data de liberação de pagamento</label>
                                <div class="col-md-2">
                                    <input name="data_liberacao_pagamento" type="text" value=""
                                           class="form-control text-center data">
                                </div>
                                <!--<div class="col-md-2">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="horas_mensais_custo" data-total_horas=""
                                                       data-valor_total_custo="" data-valor_total=""
                                                       onclick="calcularHorasFaturadas(this);"> Utilizar horas
                                                mensais
                                            </label>
                                        </div>
                                        Horas mensais: <span id="horas_mensais_custo"></span>
                                    </div>-->
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2 text-nowrap">Data término</label>
                                <div class="col-md-2">
                                    <input name="data_termino_contrato" type="text" value=""
                                           class="form-control text-center data" readonly="">
                                </div>
                                <label class="control-label col-md-3">Data solicitação emissão nota</label>
                                <div class="col-md-2">
                                    <input name="data_solicitacao_nota" type="text" value=""
                                           class="form-control text-center data">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2 text-nowrap">Qtde. faltas parte 1</label>
                                <div class="col-md-2">
                                    <input name="falta_anterior" type="text" value=""
                                           class="form-control text-center hora_descontada">
                                </div>
                                <label class="control-label col-md-3">Qtde. faltas parte 2</label>
                                <div class="col-md-2">
                                    <input name="falta_atual" type="text" value=""
                                           class="form-control text-center hora_descontada">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2 text-nowrap">Qtde. atrasos parte 1</label>
                                <div class="col-md-2">
                                    <input name="desconto_anterior" type="text" value=""
                                           class="form-control text-center hora_descontada">
                                </div>
                                <label class="control-label col-md-3">Qtde. atrasos parte 2</label>
                                <div class="col-md-2">
                                    <input name="desconto_atual" type="text" value=""
                                           class="form-control text-center hora_descontada">
                                </div>
                            </div>
                            <hr style="margin-top: 0px;">
                            <div id="planilha_pagamento_prestador" class="row">

                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal" id="modal_legenda" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Legenda de eventos</h3>
                    </div>
                    <div class="modal-body">
                        <table>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; color: #000; background-color: #f0ad4e;">FA
                                </td>
                                <td style="padding-left: 8px;"> Falta</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; color: #000; background-color: #f0ad4e;">PV
                                </td>
                                <td style="padding-left: 8px;"> Posto vago</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; background-color: #ff0;">
                                    AT
                                </td>
                                <td style="padding-left: 8px;"> Atraso</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; background-color: #ff0;">
                                    SA
                                </td>
                                <td style="padding-left: 8px;"> Saída antecipada</td>
                            </tr>
                            <td class="text-center"
                                style="padding: 4px; color: #fff; background-color: #337ab7;">FE
                            </td>
                            <td style="padding-left: 8px;"> Feriado escola</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; color: #fff; background-color: #337ab7;">EM
                                </td>
                                <td style="padding-left: 8px;"> Emenda de feriado</td>
                            </tr>
                            <td class="text-center"
                                style="padding: 4px; color: #fff; background-color: #337ab7;">RE
                            </td>
                            <td style="padding-left: 8px;"> Recesso</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    AF
                                </td>
                                <td style="padding-left: 8px;"> Aluno ausente</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    EE
                                </td>
                                <td style="padding-left: 8px;"> Evento Extra</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    HE
                                </td>
                                <td style="padding-left: 8px;"> Horas de Estudo</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    SL
                                </td>
                                <td style="padding-left: 8px;"> Sábado Letivo</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    PN
                                </td>
                                <td style="padding-left: 8px;"> Presença Normal</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    SB
                                </td>
                                <td style="padding-left: 8px;"> Sábado</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    DG
                                </td>
                                <td style="padding-left: 8px;"> Domingo</td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal" id="modal_legenda2" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Legenda de atributos</h3>
                    </div>
                    <div class="modal-body">
                        <table>
                            <tr style="border: 2px solid #fff;">
                                <td style="padding: 4px; background-color: #f2dede;">&emsp;</td>
                                <td style="padding-left: 8px;"> Nenhum cuidador ou aluno no turno</td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal" id="modal_legenda3" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Legenda de eventos</h3>
                    </div>
                    <div class="modal-body">
                        <table>
                            <tr style="border: 2px solid #fff;">
                                <td class="text-center"
                                    style="padding: 4px; box-shadow: inset 0 0 0 1px; -moz-box-shadow: 0 0 0 1px; -webkit-box-shadow: inset 0 0 0 1px;">
                                    AF
                                </td>
                                <td style="padding-left: 8px;"> Aluno faltou</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td style="padding: 4px; background-color: #5cb85c;">&emsp;</td>
                                <td style="padding-left: 8px;"> Insumo(s) utilizado(s)</td>
                            </tr>
                            <tr style="border: 2px solid #fff;">
                                <td style="padding: 4px; background-color: #f2dede;">&emsp;</td>
                                <td style="padding-left: 8px;"> Nenhum aluno no turno</td>
                            </tr>
                        </table>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_controle_materiais" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar evento de alunos</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_controle_materiais" class="form-horizontal"
                              autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_matriculado"/>
                            <!--<input type="hidden" value="" name="escola"/>
                                <input type="hidden" value="" name="turno"/>
                                <input type="hidden" value="" name="supervisor"/>
                                <input type="hidden" value="" name="id_aluno"/>-->
                            <input type="hidden" value="" name="data"/>
                            <div class="row">
                                <label class="control-label col-md-4"
                                       style="font-weight: bold; margin-top: -13px;">Aluno(a):<br>Escola:<br>Município:<br>Ordem
                                    de Serviço:<br>Data:</label>
                                <div class="col-md-7" style="margin-top: -13px;">
                                    <label class="sr-only"></label>
                                    <p class="form-control-static">
                                        <span id="nome_aluno"></span><br>
                                        <span id="escola_aluno"></span><br>
                                        <span id="municipio_aluno"></span><br>
                                        <span id="os_aluno"></span><br>
                                        <span id="data_aluno"></span><br>
                                    </p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="" checked> Aluno presente
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="AF"> Aluno faltou
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status" value="AI"> Aluno inativo
                                    </label>
                                </div>
                            </div>
                            <br>
                            <div class="panel panel-default">
                                <div class="panel-heading">Quantidade de insumos utilizados</div>
                                <div class="panel-body" id="insumos"
                                     style="max-height: 200px; overflow-y: auto;">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveControleMateriais" onclick="saveControleMateriais()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" id="btnApagarControleMateriais"
                                onclick="deleteControleMateriais()"
                                class="btn btn-danger">Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_visitas" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Relatório de visitas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_visitas" class="form-horizontal">
                            <input type="hidden" value="" name="id_mapa_unidade"/>
                            <input type="hidden" value="" id="visita_mes"/>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Lista de atividades</label>
                                <div class="col-md-6">
                                    <select name="id" class="form-control" id="id_visita">
                                        <option value="">-- Nova atividade --</option>
                                    </select>
                                </div>
                                <div class="col-sm-4 text-right text-nowrap">
                                    <button type="button" class="btn btn-success" id="btnSaveVisitas"
                                            onclick="saveVisita();">
                                        Salvar
                                    </button>
                                    <button type="button" class="btn btn-danger" id="btnLimparVisitas"
                                            onclick="limparVisita();">
                                        Excluir
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Tipo de atividade</label>
                                <div class="col-md-3">
                                    <select name="tipo_atividade" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="escola">Visita escola</option>
                                        <option value="cliente">Visita cliente</option>
                                        <option value="presencial">Reunião presencial</option>
                                        <option value="online">Reunião online</option>
                                        <option value="administrativa">Atividade administrativa</option>
                                        <option value="outra">Outras</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Data da atividade <span
                                            class="text-danger">*</span></label>
                                <div class="col-md-2">
                                    <input name="data_visita" type="text" value=""
                                           class="form-control text-center data" placeholder="dd/mm/aaaa">
                                </div>
                                <label class="control-label col-md-3">Data da atividade anterior</label>
                                <div class="col-md-2">
                                    <input name="data_visita_anterior" type="text" value=""
                                           class="form-control text-center data" placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Supervisor realizador</label>
                                <div class="col-md-4">
                                    <?= form_dropdown('id_supervisor_visitante', $supervisorVisitante, $supervisor_atual, 'class="form-control"') ?>
                                </div>
                                <label class="control-label col-md-1">Cliente</label>
                                <div class="col-md-4">
                                    <?= form_dropdown('cliente', ['' => 'selecione...'], '', 'onchange="atualizarFiltrosVisitas()" class="form-control"'); ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Município</label>
                                <div class="col-md-4">
                                    <?= form_dropdown('municipio', ['' => 'selecione...'], '', 'onchange="atualizarFiltrosVisitas()" class="form-control"'); ?>
                                </div>
                                <label class="control-label col-md-1">Unidade</label>
                                <div class="col-md-4">
                                    <?= form_dropdown('unidade_visitada', ['' => 'selecione...'], '', 'onchange="atualizarFiltrosVisitas()" class="form-control"'); ?>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Prestadores de serviços tratados</label>
                                <div class="col-md-9">
                                    <input name="prestadores_servicos_tratados" type="text" value=""
                                           class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Coordenador responsável</label>
                                <div class="col-md-9">
                                    <input name="coordenador_responsavel" type="text" value=""
                                           class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Motivos da atividade - Ítens
                                    tratados</label>
                                <div class="col-md-4">
                                    <select name="motivo_visita" class="form-control">
                                        <option value="">selecione...</option>
                                        <option value="1">Visita realizada</option>
                                        <option value="2">Visita programada</option>
                                        <option value="3">Solicitação da unidade</option>
                                        <option value="4">Solicitação de materiais</option>
                                        <option value="5">Processo seletivo</option>
                                        <option value="6">Ocorrência com aluno</option>
                                        <option value="7">Ocorrência com funcionário</option>
                                        <option value="8">Ocorrência na escola</option>
                                        <option value="9">Atividades administrativas</option>
                                    </select>
                                </div>
                                <label class="control-label col-md-3">Gastos com materiais pelo funcionário
                                    (R$)</label>
                                <div class="col-md-2">
                                    <input type="text" name="gastos_materiais" class="form-control valor">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Sumário da atividade (horário de início e
                                    término
                                    / atividades desenvolvidas)</label>
                                <div class="col-md-9">
                                    <textarea name="sumario_visita" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Observações gerais da atividade</label>
                                <div class="col-md-9">
                                    <textarea name="observacoes" class="form-control" rows="3"></textarea>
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
                        <h3 class="modal-title">Cadastro de banco de horas</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_banco_horas" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_supervisao"/>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Dia</label>
                                <div class="col-md-5">
                                    <label>
                                        <select name="dia" class="form-control">
                                            <option value="01">01</option>
                                            <option value="02">02</option>
                                            <option value="03">03</option>
                                            <option value="04">04</option>
                                            <option value="05">05</option>
                                            <option value="06">06</option>
                                            <option value="07">07</option>
                                            <option value="08">08</option>
                                            <option value="09">09</option>
                                            <option value="10">10</option>
                                            <option value="11">11</option>
                                            <option value="12">12</option>
                                            <option value="13">13</option>
                                            <option value="14">14</option>
                                            <option value="15">15</option>
                                            <option value="16">16</option>
                                            <option value="17">17</option>
                                            <option value="18">18</option>
                                            <option value="19">19</option>
                                            <option value="20">20</option>
                                            <option value="21">21</option>
                                            <option value="22">22</option>
                                            <option value="23">23</option>
                                            <option value="24">24</option>
                                            <option value="25">25</option>
                                            <option value="26">26</option>
                                            <option value="27">27</option>
                                            <option value="28">28</option>
                                            <option value="29">29</option>
                                            <option value="30">30</option>
                                            <option value="31">31</option>
                                        </select>
                                    </label>
                                    <span id="banco_horas_mes_ano" class="help-inline">de Junho de 2019</span>
                                </div>
                                <div class="col-sm-5 text-right text-nowrap">
                                    <button type="button" class="btn btn-success" id="btnSaveVisitas"
                                            onclick="saveBancoHora();">
                                        Salvar
                                    </button>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Entrada</label>
                                <div class="col-md-3">
                                    <input name="horario_entrada" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1">Saída</label>
                                <div class="col-md-3">
                                    <input name="horario_saida" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Entrada</label>
                                <div class="col-md-3">
                                    <input name="horario_entrada_1" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <label class="control-label col-md-1">Saída</label>
                                <div class="col-md-3">
                                    <input name="horario_saida_1" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Saldo</label>
                                <div class="col-md-3">
                                    <input name="saldo_dia" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm" readonly>
                                </div>
                                <label class="control-label col-md-3 text-nowrap">Carga horária padrão</label>
                                <div class="col-md-3">
                                    <input name="carga_horaria" type="text" value=""
                                           class="form-control text-center hora" placeholder="hh:mm" readonly>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col-md-2">Observações</label>
                                <div class="col-md-9">
                                    <textarea name="observacoes" class="form-control" rows="3"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_medicao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulário de medição</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_medicao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><strong>Colaborador(a):</strong></label>
                                <div class="col-sm-5">
                                    <select name="id_usuario" class="form-control"
                                            onchange="filtrarMedicaoEscolas();">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <label class="col-sm-1 control-label">Data</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_evento" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><strong>Escola:</strong></label>
                                <div class="col-sm-5">
                                    <select name="id_escola" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <!--<label class="col-sm-1 control-label">Status</label>
                                <div class="col-sm-2">
                                    <select name="tipo_evento" class="form-control">
                                        <option value="E">Início das atividades</option>
                                        <option value="S">Término das atividades</option>
                                        <option value="FE">Feriado</option>
                                        <option value="EM">Emenda de feriado</option>
                                        <option value="RE">Recesso</option>
                                        <option value="EE">Evento extra</option>
                                        <option value="HE">Horas de Estudo</option>
                                        <option value="SL">Sábado Letivo</option>
                                    </select>
                                </div>-->
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><h4>Manhã</h4></label>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada programada</label>
                                    <input type="text" name="horario_entrada_1"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada real</label>
                                    <input type="text" name="horario_entrada_real_1"
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída programada</label>
                                    <input type="text" name="horario_saida_1"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída real</label>
                                    <input type="text" name="horario_saida_real_1"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><h4>Tarde</h4></label>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada programada</label>
                                    <input type="text" name="horario_entrada_2"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada real</label>
                                    <input type="text" name="horario_entrada_real_2"
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída programada</label>
                                    <input type="text" name="horario_saida_2"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída real</label>
                                    <input type="text" name="horario_saida_real_2"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><h4>Noite</h4></label>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada programada</label>
                                    <input type="text" name="horario_entrada_3"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada real</label>
                                    <input type="text" name="horario_entrada_real_3"
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída programada</label>
                                    <input type="text" name="horario_saida_3"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída real</label>
                                    <input type="text" name="horario_saida_real_3"
                                           class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label">Observações</label>
                                <div class="col-sm-8">
                                    <textarea name="observacoes" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label">Justificativa</label>
                                <div class="col-sm-8">
                                    <textarea name="justificativa" class="form-control" rows="2"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveMedicao" class="btn btn-success"
                                onclick="saveMedicao()">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_exclusao_medicao" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title">Exclusão de medição</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_exclusao_medicao" class="form-horizontal" autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="manter_apontamento" value="1"> Manter evento de
                                            apontamento
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnDeleteMedicao" class="btn btn-danger"
                                onclick="confirmarExclusaoMedicao()">Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_avaliacao_justificativa" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Avaliar justificativa</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_avaliacao_justificativa" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <label class="control-label">Digite a sua avaliação da justificativa</label>
                                    <textarea name="avaliacao_justificativa" class="form-control" rows="3"
                                              maxlength="255"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAvaliacaoJustificativa" class="btn btn-success"
                                onclick="saveAvaliacaoJustificativa()">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_opcoes_mes" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar opções do mês</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_opcoes_mes" class="form-horizontal">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="mes" value="">
                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <div class="checkbox">
                                        <label>
                                            <input name="congelar_mes" type="checkbox"> Congelar mês
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input name="pagamento_fracionado" type="checkbox"> Pagamento
                                            fracionado
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input name="medicao_liberada" type="checkbox"> Medição liberada para
                                            validação
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <label class="control-label">Dia de corte do mês (pagamento)</label>
                                    <input name="dia_fechamento" type="text" class="form-control" maxlength="2">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveOpcoesMes" class="btn btn-success"
                                onclick="salvarOpcoesMes()">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <div id="modal_livro_ata" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar evento de Livro ATA</h3>
                    </div>
                    <div class="modal-body">
                        <form id="form_livro_ata" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><strong>Data evento</strong></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data" class="form-control text-center date"
                                           placeholder="dd/mm/aaaa">
                                </div>
                                <label class="col col-sm-1 control-label"><strong>Período</strong></label>
                                <div class="col col-sm-2">
                                    <select name="periodo" class="form-control filtro">
                                        <option value="">selecione...</option>
                                        <option value="1">Manhã</option>
                                        <option value="2">Tarde</option>
                                        <option value="3">Noite</option>
                                    </select>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Início período
                                        ATA</strong></label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_inicio_periodo"
                                           class="form-control text-center date"
                                           placeholder="dd/mm/aaaa">
                                </div>
                                <label class="col col-sm-3 control-label"><strong>Término período
                                        ATA</strong></label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_termino_periodo"
                                           class="form-control text-center date"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Profissional</strong></label>
                                <div class="col col-sm-8">
                                    <input type="text" name="profissional" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Aluno(s)</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="alunos" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Curso</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="curso" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Módulo</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="modulo" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Escola</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="escola" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Atividades
                                        realizadas</strong></label>
                                <div class="col-sm-8">
                                    <textarea name="atividades_realizadas" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Dificuldades encontradas</strong></label>
                                <div class="col-sm-8">
                                    <textarea name="dificuldades_encontradas" class="form-control"></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Sugestões para as
                                        dificuldades/observações</strong></label>
                                <div class="col-sm-8">
                                    <textarea name="sugestoes_observacoes" class="form-control"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="saveLivroAta();" id="btnSaveLivroATA"
                                class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_nota_fiscal" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto;width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar nome do arquivo de nota fiscal</h3>
                    </div>
                    <div class="modal-body">
                        <form id="form_nota_fiscal" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="id_mes" value="">
                            <input type="hidden" name="nome" value="">
                            <input type="hidden" name="cnpj" value="">
                            <input type="hidden" id="nome_nota_fiscal" value="">
                            <input type="hidden" id="mascara_nota_fiscal" value="">
                            <div class="form-group">
                                <div class="col-sm-9 col-sm-offset-2">
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_nome_nota_fiscal" value="1"
                                                   onchange="renomearNotaFiscal(this);"> Usar máscara padrão
                                            para
                                            notas fiscais de EI (EI-AnoMês-Colaborador-CNPJ.pdf)
                                        </label>
                                    </div>
                                    <div class="radio">
                                        <label>
                                            <input type="radio" name="tipo_nome_nota_fiscal" value="2"
                                                   onchange="renomearNotaFiscal(this);" checked> Usar nome
                                            original do
                                            arquivo
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label"><strong>Nome arquivo</strong></label>
                                <div class="col-sm-9">
                                    <input type="text" name="arquivo_nota_fiscal" class="form-control">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2"><strong>Mês
                                        competência</strong></label>
                                <div class="col col-sm-3">
                                    <select name="mes_competencia" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="saveNotaFiscal();" id="btnSaveNotaFiscal"
                                class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_nota_fiscal_pdf" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto;width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <strong><h4 class="modal-title">Formulario de nota fiscal pdf</h4></strong>
                        <form id="form_nota_fiscal_pdf" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="id_mes" value="">
                            <select name="validacao" class="form-control"
                                    onchange="saveValidacaoNotaFiscal();">
                                <option value="">Não validado</option>
                                <option value="1">Validado</option>
                            </select>
                        </form>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="550">
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->


        <!--
                <div id="modal_teste_pagamento_prestador" class="modal fade" tabindex="-1" role="dialog">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                        aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title">Dados escritos no banco</h4>
                            </div>
                            <div class="modal-body">
                                <div id="teste_pagamento_prestador" style="word-wrap: break-spaces;" width="100%"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                    </div>
                </div>
        -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_recuperar_medicao" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <strong><h4 class="modal-title">Recuperação de medição</h4></strong>
                    </div>
                    <div class="modal-body">
                        <form id="form_recuperar_medicao" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="depto" value="">
                            <input type="hidden" name="diretoria" value="">
                            <input type="hidden" name="supervisor" value="">
                            <input type="hidden" name="ano" value="">
                            <input type="hidden" name="semestre" value="">
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Data início</strong></label>
                                <div class="col col-sm-3">
                                    <input type="text" name="data_inicio"
                                           class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Data término</strong></label>
                                <div class="col col-sm-3">
                                    <input type="text" name="data_termino"
                                           class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Colaboradores</strong></label>
                                <div class="col col-sm-8">
                                    <select name="id_cuidadores[]" class="form-control" multiple="multiple">
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="recuperarMedicao();" id="btnSaveRecuperarMedicao"
                                class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_exclusao_eventos_mes" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <strong><h3 class="modal-title">Limpar eventos do mês</h3></strong>
                    </div>
                    <div class="modal-body">
                        <form id="form_exclusao_eventos_mes" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="depto" value="">
                            <input type="hidden" name="diretoria" value="">
                            <input type="hidden" name="supervisor" value="">
                            <input type="hidden" name="mes" value="">
                            <input type="hidden" name="ano" value="">
                            <input type="hidden" name="semestre" value="">
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Escola</strong></label>
                                <div class="col col-sm-8">
                                    <select name="id_escola" class="form-control"
                                            onchange="filtrarExclusaoEventosMes();">
                                        <option value="">Todas</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Funcionário(a)</strong></label>
                                <div class="col col-sm-8">
                                    <select name="id_cuidador" class="form-control"
                                            onchange="filtrarExclusaoEventosMes();">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Período</strong></label>
                                <div class="col col-sm-3">
                                    <select name="periodo" class="form-control">
                                        <option value="">Todos</option>
                                    </select>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" onclick="limparEventosMes();" id="btnLimparEventosMes"
                                class="btn btn-danger">
                            Limpar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_visualizacao_arquivo_medicao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title"></h3>
                        <button type="button" class="btn btn-default" style="float: right;" data-dismiss="modal">
                            Fechar
                        </button>
                    </div>
                    <div class="modal-body form">
                        <div class='embed-responsive' style='padding-bottom:150%'>
                            <object id="visualizacao_arquivo_medicao" data="" type="application/pdf" width="100%"
                                    height="auto"></object>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_aprovacao_relatorio" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header text-right">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                    <div class="modal-body">
                        <div id="aprovacao_relatorio" style="width: 100%;"></div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_aprovacao" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar aprovação</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_aprovacao" class="form-horizontal">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="data_hora_aprovacao_escola" value="">
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Status aprovação</label>
                                    <div class="col-md-5">
                                        <select name="status_aprovacao_cps" class="form-control"
                                                onchange="selecionar_data_hora_aprovacao()">
                                            <option value="1" selected>Validar aprovação</option>
                                            <option value="2">Aprovação validada</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data/horário</label>
                                    <div class="col-md-5">
                                        <input name="data_hora_aprovacao_cps"
                                               class="form-control text-center datetime"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAprovacao" onclick="saveAprovacao()" class="btn btn-success">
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
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css") ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Operacional EI';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js") ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.fixedColumns.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.rowGroup.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>
<script src="<?= base_url('assets/js/moment-duration-format.js') ?>"></script>

<script>

    let table, table_faturamento, table_controle_materiais, table_visitas, table_dias_letivos,
        table_banco_horas, table_frequencias, table_aprovacoes, table_livro_ata, table_notas_fiscais;
    let busca, save_method, demo1;
    let edicaoEvento = true;

    $('.tags').tagsInput({
        'width': 'auto',
        'defaultText': 'Telefone',
        'placeholderColor': '#999',
        'delimiter': '/'
    });
    $('.data').mask('00/00/0000');
    $('.dia').mask('00');
    $('.ano').mask('0000');
    $('.hora').mask('00:00');
    $('.hora_descontada').mask('Z00:00', {
        'translation': {
            'Z': {
                'pattern': /[-|]/,
                'optional': true
            }
        }
    });
    $('.nota').mask('##0,00', {'reverse': true});
    $('.valor').mask('##.###.##0,00', {'reverse': true});
    $('.desconto').mask('00:00', {
        'onChange': function (desconto, e, field, options) {
            const status = $('#form [name="status"]:checked').val();
            let mask = '00:00';
            if (status.indexOf(['FA', 'PV', 'AT', 'SA', 'AN', 'EE', 'HE', 'SL']) >= 0) {
                mask = '-00:00';
            }
            $('.desconto').mask(mask, options);
        }
    });

    $('.iniciar_os').on('change', function () {
        $('.iniciar_os').prop('checked', false);
        $(this).prop('checked', true);
        $('#form_os [name="ordem_servico"]').prop('disabled', this.value === '1');
        $('#form_os .bootstrap-duallistbox-container').find('*').prop('disabled', this.value === '1');
    });

    $('#form [name="status"]').on('change', function () {
        let status = this.value;
        if ($('#form [name="horarios_padrao"]').is(':checked') == false) {
            $('.desconto').prop('disabled', ['PV', 'FE', 'EM', 'RE'].includes(status));
        }
        // $('#form [name="observacoes"]').prop('disabled', status !== 'EE' || status !== 'HE' || status !== 'SL');
        corrigirDesconto(this);

        let days = moment($('#form [name="data"]').val()).add(1, 'd');
        if (days.date() > 1) {
            if (status === 'DL') {
                for (i = days.format('D'); i <= days.daysInMonth(); i++) {
                    $('#dias_folga input:checkbox[value="' + ('00' + i).slice(-2) + '"]').attr('checked', true);
                    $('#dias_folga .btn:has(input:checkbox[value="' + ('00' + i).slice(-2) + '"])').addClass('active');
                }
            } else if (status !== 'FO' || status !== 'FR' || status !== 'HE' || status !== 'HF') {
                for (i = days.format('D'); i <= days.daysInMonth(); i++) {
                    $('#dias_folga input:checkbox[value="' + ('00' + i).slice(-2) + '"]').attr('checked', false);
                    $('#dias_folga .btn:has(input:checkbox[value="' + ('00' + i).slice(-2) + '"])').removeClass('active');
                }
            }
        }
    });

    demo1 = $('.demo1').bootstrapDualListbox({
        'nonSelectedListLabel': 'Escolas disponíveis',
        'selectedListLabel': 'Escolas selecionadas',
        'preserveSelectionOnMove': 'moved',
        'moveOnSelect': false,
        'filterPlaceHolder': 'Filtrar',
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 132,
        'infoText': false
    });

    $(document).ready(function () {
        busca = $('#busca').serialize();

        table = $('#table').DataTable({
            'dom': "<'row'<'col-sm-3'l><'#legenda.col-sm-5'><'col-sm-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000], [5, 10, 25, 50, 100, 500, 1000]],
            'orderFixed': [1, 'asc'],
            'rowGroup': {
                'className': 'active',
                'startRender': function (rows, group) {
                    return group;
                },
                'dataSrc': 1
            },
            'language': {
                'searchPlaceholder': 'Município/escola/cuidador'
            },
            'ajax': {
                'url': '<?= site_url('ei/apontamento_eventos/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.funcao = $('#eventos_funcoes').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#eventos_funcoes').html($(json.funcoes).html());
                    $('#mes_ano').html(json.calendar.mes_ano[0].toUpperCase() + json.calendar.mes_ano.slice(1));
                    // $('.total_funcionarios').text('Funcionário(a) [' + json.totalFuncionarios + ']');
                    // $('.total_alunos').text('Aluno(s) [' + json.totalAlunos + ']');

                    let dt1 = new Date();
                    let dt2 = new Date();
                    dt2.setFullYear(json.calendar.ano, (json.calendar.mes - 1));

                    var semana = 1;
                    var colunasUsuario = 3;
                    for (i = 1; i <= 31; i++) {
                        if (i > 28) {
                            if (i > json.calendar.qtde_dias) {
                                table.column(i + colunasUsuario).visible(false, false);
                                continue;
                            } else {
                                table.column(i + colunasUsuario).visible(true, false);
                            }
                        }
                        var coluna = $(table.columns(i + colunasUsuario).header());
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
                        $("#legenda").html('<button title="Mostrar legenda de eventos" data-toggle="modal" data-target="#modal_legenda" style="margin: 15px 10px 0;" class="btn btn-default btn-sm">' +
                            '<i class="glyphicon glyphicon-exclamation-sign"></i> <span class="hidden-xs"> Mostrar legenda de eventos</span>' +
                            '</button>');
                    }
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0, 1]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[37] === null) {
                            $(td).css('background-color', '#ff0');
                        }
                        $(td).css({
                            'cursor': 'pointer'
                        }).on('click', function () {
                            editCuidador(rowData[0]);
                        });
                    },
                    'width': '50%',
                    'targets': [2]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] === null) {
                            $(td).css('background-color', '#ff0');
                        } else {
                            $(td).css({
                                'cursor': 'pointer'
                            }).on('click', function () {
                                editDisciplinaAluno(rowData[36]);
                            });
                        }
                    },
                    'width': '50%',
                    'targets': [3]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        switch (rowData[col]['status']) {
                            case 'FA':
                            case 'PV':
                                $(td).css({'color': '#000', 'background-color': '#f0ad4e'});
                                break;
                            case 'AT':
                            case 'SA':
                                $(td).css({'color': '#000', 'background-color': '#ff0'});
                                break;
                            case 'FE':
                            case 'EM':
                            case 'RE':
                                $(td).css({'color': '#fff', 'background-color': '#337ab7'});
                                break;
                            case 'AF':
                            case 'EE':
                            case 'HE':
                            case 'SL':
                            case 'PN':
                            case 'SB':
                            case 'DG':
                                $(td).css({'color': '#000', 'background-color': '#fff'});
                                break;
                            default:
                                if (table.column(col).header().dataset.dia !== undefined) {
                                    if (parseInt((table.column(col).header().dataset.dia).replaceAll('-', '')) <= parseInt(moment().format('YYYYMMDD'))) {
                                        let evento_sem_entrada = rowData[col]['entrada'] === undefined || rowData[col]['entrada'] === null;
                                        let evento_sem_saida = rowData[col]['saida'] === undefined || rowData[col]['saida'] === null;
                                        if (evento_sem_entrada && evento_sem_saida) {
                                            $(td).css({'color': '#000', 'background-color': '#fcc0c0'});
                                        } else if (evento_sem_entrada && evento_sem_saida) {
                                            $(td).css({'color': '#000', 'background-color': '#fdfda9'});
                                        }
                                    } else {
                                        $(td).css({'color': '#000', 'background-color': '#fcc0c0'});
                                    }
                                } else {
                                    $(td).css({'color': '#000', 'background-color': '#fcc0c0'});
                                }
                        }
                        $(td).popover({
                            'container': 'body',
                            'placement': 'auto bottom',
                            'trigger': 'hover',
                            'content': function () {
                                if (rowData[col].length === 0) {
                                    return '<span style="color: #aaa;">Vazio</span>';
                                } else {
                                    let horario_entrada_evento = moment(rowData[col]['entrada']);
                                    if (horario_entrada_evento.isValid() && rowData[col]['entrada'] !== 1) {
                                        horario_entrada_evento = '<strong>Entrada:</strong> ' + horario_entrada_evento.format('HH:mm');
                                    } else {
                                        horario_entrada_evento = '';
                                    }
                                    let horario_saida_evento = moment(rowData[col]['saida']);
                                    if (horario_saida_evento.isValid() && rowData[col]['saida'] !== 1) {
                                        horario_saida_evento = ' <strong>Saída:</strong> ' + horario_saida_evento.format('HH:mm');
                                    } else {
                                        horario_saida_evento = '';
                                    }
                                    return '<strong>Status:</strong> ' + rowData[col]['tipo'] + '<br>' +
                                        horario_entrada_evento + horario_saida_evento +
                                        (rowData[col]['desconto'] ? '<br><strong>Desconto:</strong> ' + rowData[col]['desconto'] + ' h' : '');
                                }
                            },
                            'html': true
                        });
                        $(td).addClass('evento').css({
                            'cursor': 'pointer',
                            'vertical-align': 'middle'
                        }).on('click', function () {
                            $(td).popover('hide');
                            editEvento(rowData[0], table.column(col).header().dataset.dia, rowData[35], rowData[38]);
                        });
                        $(td).html(rowData[col]['status'] !== 'PN' ? rowData[col]['status'] : '');
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': 'date-width'
                }
            ],
            'rowsGroup': [1, 2, 3]
        });

        table_faturamento = $('#table_faturamento').DataTable({
            'dom': "<'row'<'col-sm-3'l><'col-sm-4'><'col-sm-5'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000, -1], [5, 10, 25, 50, 100, 500, 1000, 'Todos']],
            'ordering': false,
            'orderFixed': [1, 'asc'],
            'rowGroup': {
                'className': 'active',
                'startRender': function (rows, group) {
                    return group;
                },
                'dataSrc': 0
            },
            'language': {
                'searchPlaceholder': 'Município/escola/cuidador/aluno'
            },
            'ajax': {
                'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.funcao = $('#faturamento_funcoes').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#btnFecharMes, #btnTotalizarMes, #btnSalvarMes, #btnRelatorioFaturamento, .btnFecharMes, .btnTotalizarMes').prop('disabled', true);
                    $('#faturamento_funcoes').html($(json.funcoes).html());
                    switch (true) {
                        case json.totalizacaoMes:
                            $('#btnSalvarMes, #btnRelatorioFaturamento').prop('disabled', false);
                        case json.fechamentoMes:
                            $('#btnTotalizarMes, .btnTotalizarMes').prop('disabled', false);
                        case json.data.length > 0:
                            $('#btnFecharMes, .btnFecharMes').prop('disabled', false);
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0, 20, 21, 22, 23, 24, 25, 26]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editQtdeHoras(rowData[27], table_faturamento.context[0].json.mes, null); // id, desconto
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [3]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editQtdeDias(rowData[27], table_faturamento.context[0].json.mes, null); // id, desconto
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [6]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editQtdeDias(rowData[27], table_faturamento.context[0].json.mes, 1); // id, desconto sub 1
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [13]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editQtdeDias(rowData[27], table_faturamento.context[0].json.mes, 2); // id, desconto sub 2
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [20]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editDescontoMensal(rowData[27], table_faturamento.context[0].json.mes, null); // id, desconto
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [7]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editDescontoMensal(rowData[27], table_faturamento.context[0].json.mes, 1); // id, desconto sub 1
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [14]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).addClass('desconto_mes').css('cursor', 'pointer').on('click', function () {
                                editDescontoMensal(rowData[27], table_faturamento.context[0].json.mes, 2); // id, desconto sub 2
                            });
                        }
                    },
                    'className': 'text-center',
                    'targets': [21]
                },
                {
                    'className': 'text-center',
                    'targets': [3, 6, 8, 13, 15, 20, 21]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] === null || rowData[col] === '') {
                            $(td).css('background-color', '#ff0');
                        }
                        $(td).css('cursor', 'pointer').on('click', function () {
                            editHorario(rowData[27], table_faturamento.context[0].json.mes);
                        }).html('<a>' + cellData + '</a>');
                    },
                    'targets': [2]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if ((rowData[30] !== null && parseInt(rowData[32]) <= parseInt(table_faturamento.context[0].json.mes)) || (rowData[33] !== null && parseInt(rowData[35]) <= parseInt(table_faturamento.context[0].json.mes))) {
                            $(td).css({'background-color': '#ff0', 'color': '#000'});
                            // $(td).html(rowData[61] < ((col + 4) / 8) ? rowData[60] : rowData[col]);
                        } else {
                            // $(td).html(rowData[col]);
                        }
                        $(td).css('cursor', 'pointer').on('click', function () {
                            editSubstituto(rowData[27], table_faturamento.context[0].json.mes);
                        });

                    },
                    'orderable': true,
                    'targets': [4]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] === null || rowData[col] === '') {
                            $(td).css({'background-color': '#ff0', 'color': '#000'});
                        }
                        $(td).css('cursor', 'pointer').on('click', function () {
                            editCargoFuncaoHorario(rowData[27], table_faturamento.context[0].json.mes);
                        });
                    },
                    'orderable': true,
                    'targets': [5]
                },
                {
                    'className': 'text-center total_horas',
                    'targets': [10, 16, 22]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null) {
                            if (rowData[29] !== null) {
                                $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                            } else {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                            $(td).css('cursor', 'pointer').on('click', function () {
                                editFaturamento(rowData[28], table_faturamento.context[0].json.mes, rowData[37], rowData[36], rowData[38], null);
                            });
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center total_horas',
                    'targets': [9]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null) {
                            if (rowData[29] !== null) {
                                $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                            } else {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                            // $(td).css('cursor', 'pointer').on('click', function () {
                            //     editFaturamento(rowData[25], table_faturamento.context[0].json.mes, rowData[34], 1);
                            // });
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center total_horas',
                    'targets': [16]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null) {
                            if (rowData[29] !== null) {
                                $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                            } else {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                            // $(td).css('cursor', 'pointer').on('click', function () {
                            //     editFaturamento(rowData[25], table_faturamento.context[0].json.mes, rowData[34], 2);
                            // });
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center total_horas',
                    'targets': [24]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null) {
                            if (rowData[col] !== null) {
                                if (rowData[col].indexOf('-') === 0) {
                                    $(td).css({'background-color': '#f00', 'color': '#000'});
                                } else if (rowData[col].length > 0) {
                                    $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                }
                            } else if (rowData[col] === null && rowData[29] !== null) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                        }
                        $(td).html(rowData[col] !== null ? rowData[col] : '00:00');
                    },
                    'className': 'text-center total_horas',
                    'targets': [10]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null) {
                            if (rowData[col] !== null) {
                                if (rowData[col].indexOf('-') === 0) {
                                    $(td).css({'background-color': '#f00', 'color': '#000'});
                                } else if (rowData[col].length > 0) {
                                    $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                }
                            } else if (rowData[col] === null && rowData[29] !== null) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                            $(td).css('cursor', 'pointer').on('click', function () {
                                editAjusteMensal(rowData[28], table_faturamento.context[0].json.mes, rowData[37], 0);
                            });
                        }
                        $(td).html(rowData[col] !== null ? rowData[col] : '00:00');
                    },
                    'className': 'text-center total_horas',
                    'targets': [11]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null) {
                            if (rowData[col] !== null) {
                                if (rowData[col].indexOf('-') === 0) {
                                    $(td).css({'background-color': '#f00', 'color': '#000'});
                                } else if (rowData[col].length > 0) {
                                    $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                }
                            } else if (rowData[col] === null && rowData[29] !== null) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                        }
                        $(td).html(rowData[col] !== null ? rowData[col] : '00:00');
                    },
                    'className': 'text-center total_horas',
                    'targets': [17]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null) {
                            if (rowData[col] !== null) {
                                if (rowData[col].indexOf('-') === 0) {
                                    $(td).css({'background-color': '#f00', 'color': '#000'});
                                } else if (rowData[col].length > 0) {
                                    $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                }
                            } else if (rowData[col] === null && rowData[29] !== null) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                            $(td).css('cursor', 'pointer').on('click', function () {
                                editAjusteMensal(rowData[28], table_faturamento.context[0].json.mes, rowData[37], 1);
                            });
                        }
                        $(td).html(rowData[col] !== null ? rowData[col] : '00:00');
                    },
                    'className': 'text-center total_horas',
                    'targets': [18]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null) {
                            if (rowData[col] !== null) {
                                if (rowData[col].indexOf('-') === 0) {
                                    $(td).css({'background-color': '#f00', 'color': '#000'});
                                } else if (rowData[col].length > 0) {
                                    $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                }
                            } else if (rowData[col] === null && rowData[29] !== null) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                        }
                        $(td).html(rowData[col] !== null ? rowData[col] : '00:00');
                    },
                    'className': 'text-center total_horas',
                    'targets': [24]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null) {
                            if (rowData[col] !== null) {
                                if (rowData[col].indexOf('-') === 0) {
                                    $(td).css({'background-color': '#f00', 'color': '#000'});
                                } else if (rowData[col].length > 0) {
                                    $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                }
                            } else if (rowData[col] === null && rowData[29] !== null) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                            $(td).css('cursor', 'pointer').on('click', function () {
                                editAjusteMensal(rowData[28], table_faturamento.context[0].json.mes, rowData[37], 2);
                            });
                        }
                        $(td).html(rowData[col] !== null ? rowData[col] : '00:00');
                    },
                    'className': 'text-center total_horas',
                    'targets': [25]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null || rowData[9] !== null || rowData[11] !== null) {
                            if (rowData[col] !== null) {
                                $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                rowData[col] = 'Pago';
                            } else if (rowData[col] === null && (rowData[29] !== null || rowData[9] !== null || rowData[11] !== null)) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                                rowData[col] = 'Pagar';
                            }

                        } else if (!(rowData[9] !== null || rowData[11] !== null)) {
                            $(td).css({'background-color': '#ff0', 'color': '#000'});
                            rowData[col] = 'Pagar';
                        }
                        $(td).css('cursor', 'pointer').on('click', function () {
                            editPagamentoPrestador(rowData[27], table_faturamento.context[0].json.mes, null);
                        });
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center total_horas',
                    'targets': [12]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null && rowData[30] || rowData[16] !== null || rowData[18] !== null) {
                            if (rowData[col] !== null) {
                                $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                rowData[col] = 'Pago';
                            } else if (rowData[col] === null && (rowData[29] !== null || rowData[16] !== null || rowData[18] !== null)) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                                rowData[col] = 'Pagar';
                            }

                        } else if (rowData[16] !== null || rowData[18] !== null) {
                            $(td).css({'background-color': '#ff0', 'color': '#000'});
                            rowData[col] = 'Pagar';
                        }
                        $(td).css('cursor', 'pointer').on('click', function () {
                            editPagamentoPrestador(rowData[27], table_faturamento.context[0].json.mes, 1);
                        });
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center total_horas',
                    'targets': [19]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null || rowData[29] !== null && rowData[33] || rowData[23] !== null || rowData[25] !== null) {
                            if (rowData[col] !== null) {
                                $(td).css({'background-color': '#5cb85c', 'color': '#fff'});
                                rowData[col] = 'Pago';
                            } else if (rowData[col] === null && (rowData[29] !== null || rowData[23] !== null || rowData[25] !== null)) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                                rowData[col] = 'Pagar';
                            }

                        } else if (rowData[23] !== null || rowData[25] !== null) {
                            $(td).css({'background-color': '#ff0', 'color': '#000'});
                            rowData[col] = 'Pagar';
                        }
                        $(td).css('cursor', 'pointer').on('click', function () {
                            editPagamentoPrestador(rowData[27], table_faturamento.context[0].json.mes, 2);
                        });
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center total_horas',
                    'targets': [26]
                },
                {
                    'orderable': false,
                    'targets': [1]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [2]
                }
            ], 'rowsGroup': [0, '.total_horas']
        });

        table_controle_materiais = $('#table_controle_materiais').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000], [5, 10, 25, 50, 100, 500, 1000]],
            'orderFixed': [0, 'asc'],
            'rowGroup': {
                'className': 'active',
                'startRender': function (rows, group) {
                    return group;
                },
                'dataSrc': 0
            },
            'ajax': {
                'url': '<?= site_url('ei/apontamento_controle_materiais/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    return d;
                },
                'dataSrc': function (json) {
                    $('#mes_ano').html(json.calendar.mes_ano[0].toUpperCase() + json.calendar.mes_ano.slice(1));
                    var dt1 = new Date();
                    var dt2 = new Date();
                    dt2.setFullYear(json.calendar.ano, (json.calendar.mes - 1));

                    var semana = 1;
                    var colunasUsuario = 1;
                    for (i = 1; i <= 31; i++) {
                        if (i > 28) {
                            if (i > json.calendar.qtde_dias) {
                                table_controle_materiais.column(i + colunasUsuario).visible(false, false);
                                continue;
                            } else {
                                table_controle_materiais.column(i + colunasUsuario).visible(true, false);
                            }
                        }
                        var coluna = $(table_controle_materiais.columns(i + colunasUsuario).header());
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
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'targets': [1]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt(rowData[col]['insumos']) > 0) {
                            $(td).css({'color': '#fff', 'background-color': '#5cb85c'});
                        }
                        $(td).popover({
                            'container': 'body',
                            'placement': 'auto bottom',
                            'trigger': 'hover',
                            'content': function () {
                                if (rowData[col]['status'] === undefined) {
                                    return '<span style="color: #aaa;">Vazio</span>';
                                } else {
                                    return '<strong>Status:</strong> ' + rowData[col]['tipo'] + '<br>' +
                                        '<strong>Total de insumos:</strong> ' + rowData[col]['insumos'];
                                }
                            },
                            'html': true
                        });
                        $(td).addClass('evento').css({
                            'cursor': 'pointer',
                            'vertical-align': 'middle'
                        }).on('click', function () {
                            $(td).popover('hide');
                            editControleMateriais(rowData[33], col);
                        });
                        $(td).html(rowData[col]['status']);
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': 'date-width'
                }
            ]
        });

        table_visitas = $('#table_visitas').DataTable({
            'dom': "<'row'<'col-sm-4'l><'#pdf_visitas.col-sm-4'><'col-sm-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'rowGroup': {
                'className': 'active',
                'startRender': function (rows, group) {
                    return '<strong>Município: </strong>' + group;
                },
                'dataSrc': 0
            },
            'ajax': {
                'url': '<?= site_url('ei/apontamento_mapa_atividades/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    return d;
                },
                'dataSrc': function (json) {
                    $('#table_visitas .nome_mes1').text(json.semestre[0]).attr('data-mes', json.meses[0]);
                    $('#table_visitas .nome_mes2').text(json.semestre[1]).attr('data-mes', json.meses[1]);
                    $('#table_visitas .nome_mes3').text(json.semestre[2]).attr('data-mes', json.meses[2]);
                    $('#table_visitas .nome_mes4').text(json.semestre[3]).attr('data-mes', json.meses[3]);
                    $('#table_visitas .nome_mes5').text(json.semestre[4]).attr('data-mes', json.meses[4]);
                    $('#table_visitas .nome_mes6').text(json.semestre[5]).attr('data-mes', json.meses[5]);
                    $('#table_visitas .nome_mes7').text(json.semestre[6]).attr('data-mes', json.meses[6]);

                    if (table_visitas.context[0].json.semestre.length === 6) {
                        table_visitas.column(8).visible(false);
                    } else {
                        table_visitas.column(8).visible(true);
                    }

                    if (json.draw === 1) {
                        $("#pdf_visitas").html(
                            '<button title="Imprimir relatório macro" style="margin: 15px 10px 0;" class="btn btn-info btn-sm" onclick="imprimirMapaVisitacaoMacro();">' +
                            '<i class="fa fa-print"></i> <span class="hidden-xs"> Relatório macro</span>' +
                            '</button>' +
                            '<button title="Imprimir relatório tabular" style="margin: 15px 10px 0;" class="btn btn-info btn-sm" onclick="imprimirMapaVisitacaoTabular();">' +
                            '<i class="fa fa-print"></i> <span class="hidden-xs"> Relatório tabular</span>' +
                            '</button>');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css({
                            'cursor': 'pointer'
                            // }).on('click', function () {
                            //     unidadeVisitada(rowData[9]);
                        }).html('<a href="<?= site_url('ei/apontamento_mapa_atividades/unidade_visitada') ?>/q?id_mapa_unidade=' + rowData[9] + '" target="_blank">' + cellData + '</a>');
                    },
                    'width': '40%',
                    'targets': [1]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css({
                            'cursor': 'pointer'
                        });
                        $(td).addClass('total_horas_mes');
                        if (rowData[col] !== null) {
                            // if ((rowData[col + 8]) !== null && (rowData[col + 8]) !== '0') {
                            if (rowData[col + 22] === '1') {
                                $(td).css({
                                    'background-color': '#5cb85c',
                                    'color': '#fff'
                                }).html(moment(rowData[col + 15]).format('DD/MM/YYYY'));
                                // } else if (rowData[col + 22] > 0) {
                            } else if (rowData[col + 22] === '2') {
                                $(td).css({
                                    'background-color': '#c9302c',
                                    'color': '#fff'
                                }).html(moment(rowData[col + 15]).format('DD/MM/YYYY'));
                            } else {
                                $(td).css({
                                    'background-color': '#f0ad4e',
                                    'color': '#fff'
                                }).html(moment(rowData[col + 15]).format('DD/MM/YYYY'));
                            }
                        }
                        $(td).on('click', function () {
                            gerenciarVisitas(rowData[9], table_visitas.column(col).header().dataset.mes);
                        });
                    },
                    'width': '10%',
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': [2, 3, 4, 5, 6, 7, 8]
                }
            ]
        });

        table_dias_letivos = $('#table_dias_letivos').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'rowGroup': {
                'className': 'active',
                'startRender': function (rows, group) {
                    return '<strong>Município: </strong>' + group;
                },
                'dataSrc': 0
            },
            'ajax': {
                'url': '<?= site_url('ei/apontamento_dias_letivos/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    return d;
                },
                'dataSrc': function (json) {
                    $('#table_dias_letivos .nome_mes1').text(json.semestre[0]).attr('data-mes', json.meses[0]);
                    $('#table_dias_letivos .nome_mes2').text(json.semestre[1]).attr('data-mes', json.meses[1]);
                    $('#table_dias_letivos .nome_mes3').text(json.semestre[2]).attr('data-mes', json.meses[2]);
                    $('#table_dias_letivos .nome_mes4').text(json.semestre[3]).attr('data-mes', json.meses[3]);
                    $('#table_dias_letivos .nome_mes5').text(json.semestre[4]).attr('data-mes', json.meses[4]);
                    $('#table_dias_letivos .nome_mes6').text(json.semestre[5]).attr('data-mes', json.meses[5]);
                    $('#table_dias_letivos .nome_mes7').text(json.semestre[6]).attr('data-mes', json.meses[6]);

                    if (table_dias_letivos.context[0].json.semestre.length === 6) {
                        table_dias_letivos.column(8).visible(false);
                    } else {
                        table_dias_letivos.column(8).visible(true);
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [0]
                },
                {
                    'width': '40%',
                    'targets': [1]
                },
                {
                    'width': '10%',
                    'className': 'text-center',
                    'searchable': false,
                    'orderable': false,
                    'targets': [2, 3, 4, 5, 6, 7, 8, 9]
                }
            ]
        });

        table_banco_horas = $('#table_banco_horas').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'ajax': {
                'url': '<?= site_url('ei/apontamento_banco_horas/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    return d;
                },
                'dataSrc': function (json) {
                    $('#saldo_mes').val(json.saldo_mes);
                    $('#saldo_acumulado').val(json.saldo_acumulado);

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [0, 1, 2, 3, 4, 5, 6]
                },
                {
                    'width': '100%',
                    'targets': [7]
                },
                {
                    'className': 'text-center',
                    'searchable': false,
                    'orderable': false,
                    'targets': [-1]
                }
            ],
            'preDrawCallback': function () {
                $('#btnAddCargaHoraria, #pdfBancoHoras').prop('disabled', ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === ''));
            },
            'drawCallback': function (a) {
                $('#form_banco_horas [name="dia"]').html($(a.json.dias).html());
            }
        });

        table_frequencias = $('#table_frequencias').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 250,
            'lengthMenu': [[5, 10, 25, 50, 100, 250, 500, -1], [5, 10, 25, 50, 100, 250, 500, 'Todos']],
            'ajax': {
                'url': '<?= site_url('ei/apontamento_medicoes/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.filtro = $('#filtro_frequencias').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#filtro_frequencias [name="profissional"]').html($(json.colaboradores).html());
                    $('#filtro_frequencias [name="escola"]').html($(json.escolas).html());
                    $('#filtro_frequencias [name="status"]').html($(json.status_aprovacao).html());
                    $('#filtro_frequencias [name="observacoes"]').val(json.observacoes);
                    $('#btnImprimirArquivoMedicao').prop('disabled', json.possui_arquivo_medicao === false);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18, 19]
                },
                {
                    'width': '50%',
                    'targets': [0, 20]
                },
                {
                    'visible': false,
                    'targets': [3, 4, 6, 7, 9, 10, 12, 13, 15, 16, 18, 19]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            let hora_dif = parseFloat((rowData[col]).replace(':', '.'));
                            if (hora_dif < (-0.05)) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                        }
                    },
                    'targets': [4, 7, 10, 13, 16, 19]
                },
                /*{
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (!(['FT', 'PV', 'FR', 'EF', 'RE', 'EE', 'HE', 'SL', null].includes(rowData[col]) ||
                            ['FT', 'PV', 'FR', 'EF', 'RE', 'EE', 'HE', 'SL', null].includes(rowData[col - 1]))) {
                            let hora_entrada_prog = parseFloat((rowData[col - 1]).replace(':', '.'));
                            let hora_entrada_real = parseFloat((rowData[col]).replace(':', '.'));
                            let diferenca = hora_entrada_real >= hora_entrada_prog ? hora_entrada_real - hora_entrada_prog : hora_entrada_prog - hora_entrada_real;
                            if (diferenca <= (-0.2) || diferenca >= 0.1) {
                                $(td).css({'background-color': '#f00', 'color': '#fff'});
                            } else if (diferenca <= (-0.01) || diferenca >= 0.01) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                        }
                    },
                    'targets': [3, 9, 15]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (!(['FT', 'PV', 'FR', 'EF', 'RE', 'EE', 'HE', 'SL', null].includes(rowData[col]) ||
                            ['FT', 'PV', 'FR', 'EF', 'RE', 'EE', 'HE', 'SL', null].includes(rowData[col - 1]))) {
                            let hora_saida_prog = parseFloat((rowData[col - 1]).replace(':', '.'));
                            let hora_saida_real = parseFloat((rowData[col]).replace(':', '.'));
                            if (hora_saida_real - hora_saida_prog > 0.3) {
                                $(td).css({'background-color': '#f00', 'color': '#fff'});
                            } else if (hora_saida_real - hora_saida_prog > 0.1) {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            }
                        }
                    },
                    'targets': [6, 12, 18]
                },*/
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css('cursor', 'pointer')
                            .addClass('total_horas_mes')
                            .on('click', function () {
                                editAvaliacaoJustificativa(rowData[24]); // id
                            });
                    },
                    'targets': [22]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ],
            'drawCallback': function () {
                habilitarStatusAprovacao();
            }
        });

        table_aprovacoes = $('#table_aprovacoes').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000], [5, 10, 25, 50, 100, 500, 1000]],
            'ajax': {
                'url': '<?= site_url('ei/apontamento_aprovacoes/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.id_cuidador = $('#aprovacoes_colaboradores').val();
                    d.id_escola = $('#aprovacoes_escolas').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#aprovacoes_colaboradores').html($(json.colaboradores).html());
                    $('#aprovacoes_escolas').html($(json.escolas).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [4, 8, 9]
                },
                {
                    'width': '14%',
                    'targets': [0, 1, 2, 3, 4, 7, 10]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[14] !== null) {
                            $(td).css('cursor', 'pointer').on('click', function () {
                                carregar_escolas_medicao(rowData[16], rowData[17]);
                            });
                            if (rowData[14] === '2') {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            } else if (rowData[14] === '3') {
                                $(td).css({'background-color': '#f00', 'color': '#fff'});
                            } else if (rowData[14] === '4') {
                                $(td).css({'background-color': '#0f0', 'color': '#fff'});
                            }
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center',
                    'targets': [5, 6, 7, 8, 9]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[15] !== null) {
                            $(td).css({'background-color': '#0f0', 'color': '#000'});
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center',
                    'targets': [11, 12, 13]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [10],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        table_livro_ata = $('#table_livro_ata').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'ajax': {
                'url': '<?= site_url('ei/apontamento_livro_ata/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.filtro = $('#filtro_livro_ata').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#filtro_livro_ata [name="profissional"]').html($(json.colaboradores).html());
                    $('#filtro_livro_ata [name="escola"]').html($(json.escolas).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [0, 1, 2]
                },
                {
                    'width': '14%',
                    'targets': [2, 3, 5, 6, 7, 8, 9]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ],
            /*'preDrawCallback': function () {
				$('#btnAddCargaHoraria, #pdfBancoHoras').prop('disabled', ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === ''));
			},
			'drawCallback': function (a) {
				$('#form_banco_horas [name="dia"]').html($(a.json.dias).html());
			}*/
        });

        table_notas_fiscais = $('#table_notas_fiscais').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 50,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('ei/apontamento_notas_fiscais/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.busca = busca;
                    d.filtro = $('#filtro_notas_fiscais').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#filtro_notas_fiscais [name="profissional"]').html($(json.colaboradores).html());
                    if (parseInt($('#filtro_notas_fiscais [name="mes"]').val()) < 7) {
                        $('#semestre_nota_fiscal1').prop({'disabled': false, 'checked': true});
                        $('#semestre_nota_fiscal2').prop('disabled', true);
                    } else if (parseInt($('#filtro_notas_fiscais [name="mes"]').val()) > 7) {
                        $('#semestre_nota_fiscal1').prop('disabled', true);
                        $('#semestre_nota_fiscal2').prop({'disabled': false, 'checked': true});
                    } else {
                        $('#semestre_nota_fiscal1, #semestre_nota_fiscal2').prop('disabled', false);
                    }
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });


        $(document).on('shown.bs.tab', function () {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
        });


        function carregar_escolas_medicao(id_usuario, id_escola) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_aprovacoes/carregar_escolas_medicao') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'busca': $('#busca').serialize(),
                    'id_usuario': id_usuario,
                    'id_escola': id_escola
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#filtro_frequencias [name="profissional"]').html($(json.profissionais).html());
                        $('#filtro_frequencias [name="escola"]').html($(json.escolas).html());
                        $('ul.nav-tabs a[href="#frequencias"]').tab('show');
                        table_frequencias.ajax.reload(null, false);
                    }
                }
            });
        }


        /*$('input.toggle-vis').on('change', function (e) {
            ocultarMes($(this).val());
        });

        $('input.toggle-sub').on('change', function (e) {
            ocultar_substitutos($(this).val());
        });*/


        $('#filtro_frequencias input.toggle-vis').on('change', function (e) {
            let value = parseInt($(this).val());
            let column1 = table_frequencias.column(value);
            let column2 = table_frequencias.column(value + 3);
            let column3 = table_frequencias.column(value + 6);
            let column4 = table_frequencias.column(value + 9);
            let column5 = table_frequencias.column(value + 12);
            let column6 = table_frequencias.column(value + 15);
            column1.visible(!column1.visible());
            column2.visible(!column2.visible());
            column3.visible(!column3.visible());
            column4.visible(!column4.visible());
            column5.visible(!column5.visible());
            column6.visible(!column6.visible());
        });

        atualizarSemestre();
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

        atualizarFiltro();
    });

    $('#municipio_sub1').on('change', function () {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/atualizar_substituto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'municipio': this.value,
                'id_usuario': $('#form_substituto [name="id_cuidador_sub1"]').val()
            },
            'success': function (json) {
                $('#form_substituto [name="id_cuidador_sub1"]').html($(json.usuario).html());
            }
        });
    });

    $('#municipio_sub2').on('change', function () {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/atualizar_substituto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'municipio': this.value,
                'id_usuario': $('#form_substituto [name="id_cuidador_sub2"]').val()
            },
            'success': function (json) {
                $('#form_substituto [name="id_cuidador_sub2"]').html($(json.usuario).html());
            }
        });
    });

    $('#dias_folga .btn').on('click', function () {
        if ($(this).hasClass('disabled')) {
            return false;
        }
        var dia = moment($('#form [name="data"]').val()).format('DD');
        if (dia == this.firstElementChild.value && $(this).hasClass('active')) {
            var evento = $('#form [name="status"]').val();
            if (evento !== 'FR') {
                return false;
            }
        }
    });

    $('#form_pagamento_prestador [name="data_inicio_contrato"], #form_pagamento_prestador [name="data_termino_contrato"]').on('change', function () {
        var mes = $('#busca [name="mes"]').val();
        var mes_contrato = moment(this.value, 'DD/MM/YYY').format('MM');
        if (mes === mes_contrato) {
            $(this).css({'background-color': '#ff0', 'color': '#000'});
        } else {
            $(this).css({'background-color': '#fff', 'color': '#000'});
        }
    });

    $('#form_controle_materiais [name="status"]').on('change', function () {
        if ($(this).val().length > 0) {
            $('.qtde_insumos').prop('readonly', true).val(0);
        } else {
            $('.qtde_insumos').prop('readonly', false);
        }
    });

    $('#form_delete_alocados [name="tipo"]').on('change', function () {
        $('#form_delete_alocados [name="id_aluno"]').prop('disabled', this.value !== '2');
    });

    $('#id_visita').on('change', function () {
        editVisita(this.value);
    });

    $('#modal_unidade_visitada input').on('change', function () {
        relatorioUnidadeVisitada();
    });

    $('#form_nota_fiscal [name="mes_competencia"]').on('change', function () {
        let ano = $('#busca [name="ano"]').val();
        let mes = $('#form_nota_fiscal [name="mes_competencia"]').val();
        if (mes.length === 0) {
            mes = $('#form_nota_fiscal [name="id_mes"]').val();
        }
        let nome = $('#form_nota_fiscal [name="nome"]').val();
        let cnpj = $('#form_nota_fiscal [name="cnpj"]').val();
        $('#mascara_nota_fiscal').val('EI-' + ano + mes + '-' + nome + '-' + cnpj + '.pdf');
        $('#form_nota_fiscal [name="tipo_nome_nota_fiscal"]:checked').trigger('change');
    });


    function ocultarMes(value) {
        var col = parseInt(value);
        for (var i = 0; i < 20; i++) {
            var column = table_faturamento.column(col + i);
            column.visible(!column.visible());
        }
    }


    function corrigirDesconto(elem) {
        var status = elem.value;
        var desconto = $('#form [name="desconto"]').val();
        var desconto_sub1 = $('#form [name="desconto_sub1"]').val();
        var desconto_sub2 = $('#form [name="desconto_sub2"]').val();
        $('#form [name="desconto"]').val('');
        $('#form [name="desconto_sub1"]').val('');
        $('#form [name="desconto_sub2"]').val('');

        if ((status === 'FA' || status === 'PV' || status === 'AT' || status === 'SA' || status === 'AN') && desconto.length > 0) {
            if (moment.duration(desconto, 'HH:mm').asSeconds() > 0) {
                desconto = '-' + desconto;
            }
        } else {
            if (desconto.indexOf('-') === 0) {
                desconto = desconto.replace('-', '');
            }
        }
        if ((status === 'FA' || status === 'PV' || status === 'AT' || status === 'SA' || status === 'AN') && desconto_sub1.length > 0) {
            if (desconto_sub1.indexOf('-') === 0) {
                desconto_sub1 = desconto_sub1.replace('-', '');
            }
        } else {
            if (moment.duration(desconto_sub1, 'HH:mm').asSeconds() > 0) {
                desconto_sub1 = '-' + desconto_sub1;
            }
        }
        if ((status === 'FA' || status === 'PV' || status === 'AT' || status === 'SA' || status === 'AN') && desconto_sub2.length > 0) {
            if (desconto_sub2.indexOf('-') === 0) {
                desconto_sub2 = desconto_sub2.replace('-', '');
            }
        } else {
            if (moment.duration(desconto_sub2, 'HH:mm').asSeconds() > 0) {
                desconto_sub2 = '-' + desconto_sub2;
            }
        }
        $('#form [name="desconto"]').val(desconto);
        $('#form [name="desconto_sub1"]').val(desconto_sub1);
        $('#form [name="desconto_sub2"]').val(desconto_sub2);
        $('#form [name="replicar_feriado"]').prop('disabled', status !== 'FE' && status !== 'EM' && status !== 'RE');
    }


    function atualizarSemestre(semestre) {
        let mes = $('#busca [name="mes"]').val();
        mes = parseInt(mes);
        if (mes === 7) {
            $('#busca_semestre').show();
            if (semestre === 1) {
                $('#semestre1').prop('checked', true);
            } else if (semestre === (-1)) {
                $('#semestre2').prop('checked', true);
            }
        } else {
            if (mes < 7) {
                $('#semestre1').prop('checked', true);
            } else {
                $('#semestre2').prop('checked', true);
            }
            $('#busca_semestre').hide();
        }

        atualizarFiltroNotasFiscais();
    }


    function atualizarFiltroNotasFiscais() {
        $('#filtro_notas_fiscais [name="ano"]').val($('#busca [name="ano"]').val());
        $('#filtro_notas_fiscais [name="mes"]').val($('#busca [name="mes"]').val());
        $('#semestre_nota_fiscal1').prop({
            'disabled': $('#semestre1').prop('disabled'),
            'checked': $('#semestre1').prop('checked')
        });
        $('#semestre_nota_fiscal2').prop({
            'disabled': $('#semestre2').prop('disabled'),
            'checked': $('#semestre2').prop('checked')
        });
    }


    function habilitarStatusAprovacao() {
        let profissional = $('#filtro_frequencias [name="profissional"]').val();
        let escola = $('#filtro_frequencias [name="escola"]').val();
        let status = $('#filtro_frequencias [name="status"]').val();

        $('#btn_salvar_status, #email_medicao').prop('disabled', true);
        if (profissional.length > 0 && escola.length > 0 && status.length > 0) {
            $('#btn_salvar_status').prop('disabled', false);
            if (status === '2') {
                $('#email_medicao').prop('disabled', false);
            }
        }
    }


    function salvarStatusAprovacao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/salvar_status_aprovacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'busca': $('#busca').serialize(),
                'data_atual': $('#filtro_frequencias [name="data_atual"]').val(),
                'id_cuidador': $('#filtro_frequencias [name="profissional"]').val(),
                'id_escola': $('#filtro_frequencias [name="escola"]').val(),
                'status': $('#filtro_frequencias [name="status"]').val(),
                'observacoes': $('#filtro_frequencias [name="observacoes"]').val(),
            },
            'beforeSend': function () {
                $('#btn_salvar_status').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Status da aprovação salvo com sucesso.');
                }
                table_aprovacoes.ajax.reload(null, false);
            },
            'complete': function () {
                $('#btn_salvar_status').prop('disabled', false);
            }
        });
    }


    function atualizarFiltro() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'beforeSend': function () {
                $('#busca [name="depto"], #busca [name="diretoria"], #busca [name="supervisor"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#busca [name="diretoria"]').replaceWith(json.diretoria);
                $('#busca [name="supervisor"]').replaceWith(json.supervisor);
                $('#form_visitas [name="supervisor_visitante"]').replaceWith(json.supervisor_visitante);
            },
            'complete': function () {
                $('#busca [name="depto"], #busca [name="diretoria"], #busca [name="supervisor"]').prop('disabled', false);
            }
        });
    }


    function calcularHorasFaturadas(elem) {
        if ($(elem).is(':checked')) {
            $('[name="horas_mensais_custo"]').data({
                'total_horas': $('[name="total_horas_faturadas"]').val(),
                'valor_total': $('[name="valor_total"]').val()
            })
            $('[name="total_horas_faturadas"]').val(elem.value);
            $('[name="valor_total"]').val($(elem).data('valor_total_custo'));
            $('#periodo tbody tr td:last').text($(elem).data('valor_total_custo'));
        } else {
            $('[name="total_horas_faturadas"]').val($(elem).data('total_horas'));
            $('[name="valor_total"]').val($(elem).data('valor_total'));
            $('#periodo tbody tr td:last').text($(elem).data('valor_total'));
        }
    }


    function mesAnterior() {
        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();
        let dt = moment({
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        });

        $('#busca [name="ano"]').val(dt.year());

        if ($('#busca [name="mes"]').val() === '07' && $('#semestre2').is(':checked')) {
            $('#semestre1').prop('checked', true);
            $('#busca [name="mes"]').val(moment(dt).format('MM'));
            atualizarSemestre();
        } else {
            dt.subtract(1, 'month');
            $('#busca [name="mes"]').val(moment(dt).format('MM'));
            $('#busca [name="ano"]').val(moment(dt).format('YYYY'));
            atualizarSemestre(-1);
        }

        $('#alerta_semestre').html($('#busca [name="semestre"]:checked').val() + '&ordm;');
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


        $('#busca [name="ano"]').val(dt.year());

        if ($('#busca [name="mes"]').val() === '07' && $('#semestre1').is(':checked')) {
            $('#semestre2').prop('checked', true);
            $('#busca [name="mes"]').val(moment(dt).format('MM'));
            atualizarSemestre();
        } else {
            dt.add(1, 'month');
            $('#busca [name="mes"]').val(moment(dt).format('MM'));
            $('#busca [name="ano"]').val(moment(dt).format('YYYY'));
            atualizarSemestre(1);
        }

        $('#alerta_semestre').html($('#busca [name="semestre"]:checked').val() + '&ordm;');
        busca = $('#busca').serialize();
        reloadTable(true);
        $('#mes_anterior, #mes_seguinte').prop('disabled', false);
    }


    function filtrar() {
        let data_busca = {
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        };
        let data_proximo_mes = moment(data_busca).add(1, 'month');

        atualizarSemestre();
        busca = $('#busca').serialize();
        reloadTable();
        if (moment(data_proximo_mes).isBefore(data_busca)) {
            $('[name="mes"]').val(moment(data_proximo_mes).format('MM'));
            $('[name="ano"]').val(data_proximo_mes.year());
        }
        $('#alerta_depto').text($('#busca [name="depto"] option:selected').html());
        $('#alerta_diretoria').text($('#busca [name="diretoria"] option:selected').html());
        $('#alerta_supervisor').text($('#busca [name="supervisor"] option:selected').html());
        $('#alerta_semestre').html($('#busca [name="semestre"]:checked').val() + '&ordm;');
    }


    function habilitarMeses() {
        $('input.toggle-vis').prop({'disabled': false, 'checked': false});
    }


    function prepararOs() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para iniciar o semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento/preparar_os') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca,
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_os [name="depto"]').val($('#busca [name="depto"]').val());
                $('#form_os [name="diretoria"]').val($('#busca [name="diretoria"]').val());
                $('#form_os [name="supervisor"]').val($('#busca [name="supervisor"]').val());
                $('#form_os [name="ano"]').val($('#busca [name="ano"]').val());
                $('#form_os [name="semestre"]').val($('#busca [name="semestre"]:checked').val());
                $('#form_os [name="mes"]').val($('#busca [name="mes"]').val());

                $('#form_os [name="ordem_servico"]').html($(json.ordem_servico).html());
                $('#os_escolas').html($(json.escolas).html());
                demo1.bootstrapDualListbox('refresh', true);

                $('#form_os [name="possui_mapa_visitacao"][value="1"]').prop('checked', true);
                $('#form_os .iniciar_os[value="1"]').prop('checked', true).trigger('change');
                $('#modal_os').modal('show');
            }
        });
    }


    function filtrarOsEscolas() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/filtrar_os_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_os').serialize(),
            'success': function (json) {
                $('#os_escolas').html($(json.escolas).html());
                demo1.bootstrapDualListbox('refresh', true);
            }
        });
    }


    function iniciarSemestre() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/iniciar_semestre') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_os').serialize(),
            'beforeSend': function () {
                $('#btnSaveOS').text('Alocando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro !== undefined) {
                    alert(json.erro);
                } else {
                    $('#modal_os').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveOS').text('Alocar').attr('disabled', false);
            }
        });
    }


    function prepararOsIndividual() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para alocar OS individual, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento/montar_os_restantes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca,
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_os_individual [name="depto"]').val(json.depto);
                $('#form_os_individual [name="diretoria"]').val(json.diretoria);
                $('#form_os_individual [name="supervisor"]').val(json.supervisor);
                $('#form_os_individual [name="ano"]').val(json.ano);
                $('#form_os_individual [name="ano_os"]').val(json.ano_os);
                $('#form_os_individual [name="semestre"]').val(json.semestre);
                $('#form_os_individual [name="semestre_os"]').val(json.semestre_os);

                $('#form_os_individual [name="semestre_anterior"][value="0"]').prop('checked', true);
                $('#form_os_individual [name="ordem_servico"]').html($(json.ordens_servico).html());
                $('#form_os_individual [name="escola"]').html($(json.escolas).html());
                $('#form_os_individual [name="aluno"]').html($(json.alunos).html());
                $('#form_os_individual [name="dia_semana"]').html($(json.dias_semana).html());
                $('#form_os_individual [name="periodo"]').html($(json.periodos).html());
                $('#modal_os_individual').modal('show');
            }
        });
    }


    function montarOsSemestreAnterior(semestre_anterior = 0) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/montar_os_restantes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca + '&semestre_anterior=' + semestre_anterior,
            'beforeSend': function () {
                $('#form_os_individual select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_os_individual [name="depto"]').val(json.depto);
                $('#form_os_individual [name="diretoria"]').val(json.diretoria);
                $('#form_os_individual [name="supervisor"]').val(json.supervisor);
                $('#form_os_individual [name="ano"]').val(json.ano);
                $('#form_os_individual [name="ano_os"]').val(json.ano_os);
                $('#form_os_individual [name="semestre"]').val(json.semestre);
                $('#form_os_individual [name="semestre_os"]').val(json.semestre_os);

                $('#form_os_individual [name="semestre_anterior"][value="' + semestre_anterior + '"]').prop('checked', true);
                $('#form_os_individual [name="ordem_servico"]').html($(json.ordens_servico).html());
                $('#form_os_individual [name="escola"]').html($(json.escolas).html());
                $('#form_os_individual [name="aluno"]').html($(json.alunos).html());
                $('#form_os_individual [name="dia_semana"]').html($(json.dias_semana).html());
                $('#form_os_individual [name="periodo"]').html($(json.periodos).html());
            },
            'complete': function () {
                $('#form_os_individual select').prop('disabled', false);
            }
        });
    }


    function prepararOsEscolaIndividual(elem) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/montar_escolas_restantes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'ordem_servico': elem.value},
            'beforeSend': function () {
                $('#form_os_individual select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_os_individual [name="escola"]').html($(json.escolas).html());
                    $('#form_os_individual [name="aluno"]').html($(json.alunos).html());
                    $('#form_os_individual [name="dia_semana"]').html($(json.dias_semana).html());
                    $('#form_os_individual [name="periodo"]').html($(json.periodos).html());
                }
            },
            'complete': function () {
                $('#form_os_individual select').prop('disabled', false);
            }
        });
    }


    function prepararOsAlunoIndividual(elem) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/montar_alunos_restantes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'escola': elem.value},
            'beforeSend': function () {
                $('#form_os_individual select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_os_individual [name="aluno"]').html($(json.alunos).html());
                    $('#form_os_individual [name="dia_semana"]').html($(json.dias_semana).html());
                    $('#form_os_individual [name="periodo"]').html($(json.periodos).html());
                }
            },
            'complete': function () {
                $('#form_os_individual select').prop('disabled', false);
            }
        });
    }


    function prepararOsDiaSemanaIndividual(elem) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/montar_dias_semana_restantes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'aluno': elem.value},
            'beforeSend': function () {
                $('#form_os_individual select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_os_individual [name="dia_semana"]').html($(json.dias_semana).html());
                    $('#form_os_individual [name="periodo"]').html($(json.periodos).html());
                }
            },
            'complete': function () {
                $('#form_os_individual select').prop('disabled', false);
            }
        });
    }


    function prepararOsPeriodoIndividual(elem) {
        let aluno = $('#form_os_individual [name="aluno"]').val();
        $.ajax({
            'url': '<?= site_url('ei/apontamento/montar_periodos_restantes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'aluno': aluno,
                'dia_semana': elem.value
            },
            'beforeSend': function () {
                $('#form_os_individual select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_os_individual [name="periodo"]').html($(json.periodos).html());
                }
            },
            'complete': function () {
                $('#form_os_individual select').prop('disabled', false);
            }
        });
    }


    function prepararExclusaoSemestre() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para limpar os semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento/preparar_exclusao_semestre') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': busca,
            'success': function (json) {
                $('#form_os_exclusao [name="depto"]').val(json.depto);
                $('#form_os_exclusao [name="diretoria"]').val(json.diretoria);
                $('#form_os_exclusao [name="supervisor"]').val(json.supervisor);
                $('#form_os_exclusao [name="ano"]').val(json.ano);
                $('#form_os_exclusao [name="semestre"]').val(json.semestre);

                $('#form_os_exclusao [name="possui_mapa_visitacao"][value="0"]').prop('checked', true);
                $('#modal_os_exclusao').modal('show');
            }
        });
    }


    function limparSemestre() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para limpar o semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        if (confirm('Deseja limpar o semestre do mês corrente?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento/limpar_semestre') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#form_os_exclusao').serialize(),
                'beforeSend': function () {
                    $('#btnLimparOS').text('Limpando...').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.erro !== undefined) {
                        alert(json.erro);
                    } else {
                        $('#modal_os_exclusao').modal('hide');
                        reloadTable();
                    }
                },
                'complete': function () {
                    $('#btnLimparOS').text('Limpar').attr('disabled', false);
                }
            });
        }
    }


    function addBancoHora() {
        save_method = 'add';
        $('#form_banco_horas')[0].reset();
        $('#form_banco_horas input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#banco_horas_mes_ano').html('&nbsp;de ' + moment({
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        }).locale('pt-br').format('MMMM YYYY').replace(' ', ' de '));
        $('#form_banco_horas [name="carga_horaria"]').val(table_banco_horas.context[0].json.carga_horaria);
        $('#form_banco_horas [name="dia"]').val('<?= date('d'); ?>');
        $('#form_banco_horas [name="horario_entrada"]').val('08:00');
        $('#form_banco_horas [name="horario_saida"]').val('12:00');
        $('#form_banco_horas [name="horario_entrada_1"]').val('13:00');
        $('#form_banco_horas [name="horario_saida_1"]').val('17:00');
        $('#modal_banco_horas').modal('show');
        $('.modal-title').text('Cadastro de horas');
        $('.combo_nivel1').hide();
    }


    function editCuidador(id) {
        $('#form_cuidador')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_edit_cuidador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id
            },
            'success': function (json) {
                $('#form_cuidador [name="id"]').val(id);
                $('#cuidador_antigo').html(json.cuidador_antigo);
                $('#cuidador_funcao').html($(json.cargo_funcao).html());
                $('#cuidador_municipio').html($(json.municipio).html());
                $('#form_cuidador [name="id_cuidador"]').html($(json.id_cuidador).html());

                $('#form_cuidador_telefone').val(json.telefone);
                $('#form_cuidador_mensagem_notificacao').val(json.mensagem_notificacao);
                $('#btnNotificarCuidadorWhatsApp, #form_cuidador_mensagem_notificacao').prop('disabled', json.telefone === null);

                $('#modal_cuidador').modal('show');
            }
        });
    }


    function editDisciplinaAluno(id_matriculado) {
        $('#form_disciplina_aluno')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_edit_disciplina_aluno') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_matriculado': id_matriculado
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_disciplina_aluno [name="id"]').val(id_matriculado);
                $('#dados_disciplina_aluno').html(json.dados);
                $('#form_disciplina_aluno [name="id_disciplina"]').html($(json.disciplinas).html());
                $('#form_disciplina_aluno [name="media_semestral"]').val(json.media_semestral);

                $('#modal_disciplina_aluno').modal('show');
            }
        });
    }


    function filtrarCuidador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_filtrar_cuidador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_cuidador [name="id"]').val(),
                'cargo_funcao': $('#cuidador_funcao').val(),
                'municipio': $('#cuidador_municipio').val()
            },
            'success': function (json) {
                $('#form_cuidador [name="id_cuidador"]').html($(json.id_cuidador).html());
            }
        });
    }


    function editEvento(id, date, periodo, alunos) {
        $('#form')[0].reset();
        $('#form [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id,
                'data': date,
                'periodo': periodo,
                'alunos': alunos
            },
            'beforeSend': function () {
                $('#form')[0].reset();
                $('#dias_folga input:checkbox').attr('checked', false);
                $('#dias_folga .btn').removeClass('active disabled');
                $('#dias_folga input:checkbox').prop('disabled', false);
            },
            'success': function (json) {
                $('#ordem_servico').html(json.ordem_servico);
                $('#municipio').html(json.municipio);
                $('#escola').html(json.escola);
                $('#data').html(json.data);
                $('#form [name="id_usuario"]').html($(json.id_usuarios).html());
                $('#form [name="id_alocado_sub1"]').html($(json.id_alocado_sub1).html());
                $('#form [name="id_alocado_sub2"]').html($(json.id_alocado_sub2).html());
                if (json.id) {
                    $('#form [name="id"]').val(json.id);
                    $('#btnApagar').show();
                    $('#modal_form .modal-title').text('Editar evento de apontamento');
                } else {
                    $('#btnApagar').hide();
                    $('#modal_form .modal-title').text('Adicionar evento de apontamento');
                }

                $('#form [name="id_alocado"]').val(json.id_alocado);
                $('#form [name="data"]').val(date);
                $('#form [name="periodo"]').val(periodo);
                $('#form [name="desconto"]').val(json.desconto);
                $('#form [name="desconto_sub1"]').val(json.desconto_sub1);
                $('#form [name="desconto_sub2"]').val(json.desconto_sub2);
                $('#form [name="status"][value="' + json.status + '"]').prop('checked', true).trigger('change');
                $('#form [name="replicar_feriado"]').prop('disabled', json.status !== 'FE' && json.status !== 'EM' && json.status !== 'RE');
                // $('#form [name="observacoes"]').val(json.observacoes).prop('disabled', json.status !== 'EE' || json.status !== 'HE' || json.status !== 'SL');
                $('#form [name="observacoes"]').val(json.observacoes);
                $('#form [name="ocorrencia_cuidador_aluno"]').val(json.ocorrencia_cuidador_aluno);

                $('#form [name="horario_entrada_1"]').val(json.horario_entrada_1);
                $('#form [name="horario_saida_1"]').val(json.horario_saida_1);
                $('#form [name="substituto_horario_1"]').val(json.substituto_horario_1);

                $('#form [name="horario_entrada_2"]').val(json.horario_entrada_2);
                $('#form [name="horario_saida_2"]').val(json.horario_saida_2);
                $('#form [name="substituto_horario_2"]').val(json.substituto_horario_2);

                $('#form [name="horario_entrada_3"]').val(json.horario_entrada_3);
                $('#form [name="horario_saida_3"]').val(json.horario_saida_3);
                $('#form [name="substituto_horario_3"]').val(json.substituto_horario_3);

                let data = moment(date).locale('pt-br');
                let dia = data.format('DD');
                let semana = data.format('e');
                let total_dias = (data.endOf('month').format('DD')) - 1;
                if (semana === '0' || semana === '6') {
                    $('.evento_final_semana').show();
                } else {
                    $('.evento_final_semana').hide();
                }
                $('#dias_folga input:checkbox[value="' + dia + '"]').attr('checked', true);
                $('#dias_folga .btn:has(input:checkbox[value="' + dia + '"])').addClass('active');
                $('#dias_folga .btn:gt(' + total_dias + ')').addClass('disabled');
                $('#dias_folga input:checkbox:gt(' + total_dias + ')').prop('disabled', true);
                definirHorariosPadrao();

                $('#modal_form').modal('show');
            }
        });
    }


    function definirHorariosPadrao() {
        if (['PV', 'FE', 'EM', 'RE'].includes($('#form [name="status"]:checked').val()) == false) {
            $('#form input.horario_padrao').prop('disabled', $('#form [name="horarios_padrao"]').is(':checked'));
        }
    }


    function editQtdeHoras(id_horario, mes, substituto = null) {
        $('#form_qtde_horas')[0].reset();
        $('#form_qtde_horas [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_qtde_horas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'substituto': substituto
            },
            'success': function (json) {
                $('#form_qtde_horas [name="id"]').val(json.id);
                $('#form_qtde_horas [name="semestre"]').val(json.semestre);
                $('#form_qtde_horas [name="mes"]').val(json.mes);
                $('#form_qtde_horas [name="substituto"]').val(substituto);
                $('#form_qtde_horas [name="total_horas_mes"]').val(json.total_horas_mes);

                $('#modal_qtde_horas').modal('show');
            }
        });
    }


    function editQtdeDias(id_horario, mes, substituto) {
        $('#form_qtde_dias')[0].reset();
        $('#form_qtde_dias [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_qtde_dias') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'substituto': substituto
            },
            'success': function (json) {
                $('#form_qtde_dias [name="id"]').val(json.id);
                $('#form_qtde_dias [name="semestre"]').val(json.semestre);
                $('#form_qtde_dias [name="mes"]').val(json.mes);
                $('#form_qtde_dias [name="substituto"]').val(substituto);
                $('#form_qtde_dias [name="total_semanas"]').val(json.total_semanas);

                $('#modal_qtde_dias').modal('show');
            }
        });
    }


    function editDescontoMensal(id_horario, mes, substituto) {
        $('#form_desconto_mensal')[0].reset();
        $('#form_desconto_mensal [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_desconto_mensal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'substituto': substituto
            },
            'success': function (json) {
                $('#form_desconto_mensal [name="id"]').val(json.id);
                $('#form_desconto_mensal [name="semestre"]').val(json.semestre);
                $('#form_desconto_mensal [name="mes"]').val(json.mes);
                $('#form_desconto_mensal [name="substituto"]').val(substituto);
                $('#form_desconto_mensal [name="desconto"]').val(json.desconto);
                $('#form_desconto_mensal [name="endosso"]').val(json.endosso);
                $('#form_desconto_mensal [name="endosso_original"]').val(json.endosso_original);

                $('#modal_desconto_mensal').modal('show');
            }
        });
    }


    function editDataRealTotalizacao(idAlocado, periodo, cargo, funcao, idAlunos, fechamento) {
        $('#form_data_real_totalizacao')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_data_real') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': idAlocado,
                'periodo': periodo,
                'cargo': cargo,
                'funcao': funcao,
                'id_alunos': idAlunos,
                'mes': $('#busca [name="mes"]').val(),
                'semestre': $('#busca [name="semestre"]').val()
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_data_real_totalizacao [name="mes"]').val($('#busca [name="mes"]').val());
                    $('#form_data_real_totalizacao [name="semestre"]').val(json.semestre);
                    $('#form_data_real_totalizacao [name="id_alocado"]').val(idAlocado);
                    $('#form_data_real_totalizacao [name="periodo"]').val(periodo);
                    $('#form_data_real_totalizacao [name="cargo"]').val(cargo);
                    $('#form_data_real_totalizacao [name="funcao"]').val(funcao);
                    $('#form_data_real_totalizacao [name="id_alunos"]').val(idAlunos);
                    $('#form_data_real_totalizacao [name="fechamento"]').val(fechamento);

                    if (fechamento) {
                        $('#modal_data_real_totalizacao .modal-title').text('Editar data de término do semestre');
                        $('#data_real_totalizacao').html('Data de término real do semestre');
                        $('#form_data_real_totalizacao [name="data_real_totalizacao"]').val(json.data_termino_real);
                    } else {
                        $('#modal_data_real_totalizacao .modal-title').text('Editar data de início do semestre');
                        $('#data_real_totalizacao').html('Data de início real do semestre');
                        $('#form_data_real_totalizacao [name="data_real_totalizacao"]').val(json.data_inicio_real);
                    }

                    $('#modal_data_real_totalizacao').modal('show');
                }
            }
        });
    }


    function editDesalocacao(id_alocado, periodo, cargo, funcao) {
        $('#form_delete_alocados')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/preparar_desalocacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'periodo': periodo,
                'cargo': cargo,
                'funcao': funcao,
                'mes': $('#busca [name="mes"]').val(),
                'semestre': $('#busca [name="semestre"]').val()
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_delete_alocados [name="id_alocado"]').val(id_alocado);
                    $('#form_delete_alocados [name="periodo"]').val(periodo);
                    $('#form_delete_alocados [name="cargo"]').val(cargo);
                    $('#form_delete_alocados [name="funcao"]').val(funcao);
                    $('#form_delete_alocados [name="mes"]').val($('#busca [name="mes"]').val());
                    $('#form_delete_alocados [name="semestre"]').val($('#busca [name="semestre"]').val());
                    $('#desalocar_escola').text(json.escola);
                    $('#desalocar_periodo').text(json.nome_periodo);
                    $('#form_delete_alocados [name="id_aluno"]').html($(json.alunos).html()).prop('disabled', true);
                    $('#form_delete_alocados [name="dia_semana"]').html($(json.dias_semana).html());
                    if (json.alunos === null) {
                        // $('#form_delete_alocados [name="tipo"][value="2"]').prop('disabled', true);
                        // $('#desalocar_alunos').text('nenhum').parents('.radio').addClass('disabled');
                    } else {
                        // $('#form_delete_alocados [name="tipo"][value="2"]').prop('disabled', false);
                        // $('#desalocar_alunos').text(json.alunos + ' (' + json.periodo + ')').parents('.radio').removeClass('disabled');
                    }

                    $('#modal_delete_alocados').modal('show');
                }
            }
        });
    }


    function deleteAlocados() {
        if (confirm('Deseja desalocar o item selecionado?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_delete_alocados') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#form_delete_alocados').serialize(),
                'beforeSend': function () {
                    $('#btnDeleteAlocados').text('Excluindo...').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else if (json.status) {
                        $('#modal_delete_alocados').modal('hide');
                        reloadTable();
                    }
                },
                'complete': function () {
                    $('#btnDeleteAlocados').text('Excluir').attr('disabled', false);
                }
            });
        }
    }


    function editBancoHora(id) {
        save_method = 'update';
        $('#form_banco_horas')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_banco_horas/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    $('#form_banco_horas [name="' + key + '"]').val(value);
                });

                $('#banco_horas_mes_ano').html('&nbsp;de ' + moment(json.data).locale('pt-br').format('MMMM YYYY').replace(' ', ' de '));

                $('#modal_banco_horas').modal('show');
                $('.modal-title').text('Editar medição');
            }
        });
    }


    function saveBancoHora() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/apontamento_banco_horas/ajax_add') ?>';
        } else {
            url = '<?= site_url('ei/apontamento_banco_horas/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_banco_horas, #busca').serialize(),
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
            'complete': function () {
                $('#btnSaveBancoHoras').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteBancoHora(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_banco_horas/ajax_delete') ?>',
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


    function editHorario(id_horario, mes) {
        $('#form_horario')[0].reset();
        $('#form_horario [name="id"], #form_horario [name="mes"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_horario') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes
            },
            'success': function (json) {
                $('#nome_horario').html(json.cuidador);
                $('#municipio_horario').html(json.municipio);
                $('#escola_horario').html(json.escola);
                $('#mes_ano_horario').html(json.mes_ano);
                $('#horario_semana_horario').html(json.horario_semana);

                $('#form_horario [name="id"]').val(json.id);
                $('#form_horario [name="semestre"]').val(json.semestre);
                $('#form_horario [name="mes"]').val(mes);
                $('#form_horario [name="horario_inicio"]').val(json.horario_inicio);
                $('#form_horario [name="horario_termino"]').val(json.horario_termino);

                $('#modal_horario').modal('show');
            }
        });
    }


    function editSubstituto(id_horario, mes) {
        $('#form_substituto')[0].reset();
        $('#form_substituto [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_substituto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'semestre': $('#busca [name="semestre"]').val()
            },
            'success': function (json) {
                $('#nome_sub').html(json.cuidador);
                $('#municipio_sub').html(json.municipio);
                $('#escola_sub').html(json.escola);
                $('#mes_ano_sub').html(json.mes_ano);
                $('#horario_semana_sub').html(json.horario_semana);

                $('#form_substituto [name="id"]').val(json.id);
                $('#form_substituto [name="mes"]').val(mes);
                $('#form_substituto [name="semestre"]').val($('#busca [name="semestre"]').val());
                $('#municipio_sub1').html($(json.municipio_sub1).html());
                $('#form_substituto [name="id_cuidador_sub1"]').html($(json.id_cuidador_sub1).html());
                $('#form_substituto [name="cargo_sub1"]').html($(json.cargo_sub1).html());
                $('#form_substituto [name="funcao_sub1"]').html($(json.funcao_sub1).html());
                $('#form_substituto [name="data_substituicao1"]').val(json.data_substituicao1);

                $('#municipio_sub2').html($(json.municipio_sub1).html());
                $('#form_substituto [name="id_cuidador_sub2"]').html($(json.id_cuidador_sub2).html());
                $('#form_substituto [name="funcao_sub2"]').html($(json.funcao_sub2).html());
                $('#form_substituto [name="data_substituicao2"]').val(json.data_substituicao2);

                $('#modal_substituto').modal('show');
            }
        });
    }


    function atualizarFuncaoSubstituto() {
        let cargo = $('#form_substituto [name="cargo_sub1"]').val();
        let funcao = $('#form_substituto [name="funcao_sub1"]').val();
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/atualizar_funcao_substituto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'cargo': cargo,
                'funcao': funcao
            },
            'beforeSend': function () {
                $('#form_substituto [name="cargo_sub1"], #form_substituto [name="funcao_sub1"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_substituto [name="funcao_sub1"]').html($(json.funcao_sub1).html());
            },
            'complete': function () {
                $('#form_substituto [name="cargo_sub1"], #form_substituto [name="funcao_sub1"]').prop('disabled', false);
            },
        });
    }


    function editCargoFuncaoHorario(id_horario, mes) {
        $('#form_cargo_funcao')[0].reset();
        $('#form_cargo_funcao [name="id"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_cargo_funcao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'semestre': $('#busca [name="semestre"]').val()
            },
            'success': function (json) {
                $('#form_cargo_funcao [name="id"]').val(json.id);
                $('#form_cargo_funcao [name="mes"]').val(mes);
                $('#form_cargo_funcao [name="semestre"]').val(json.semestre);
                $('#form_cargo_funcao [name="cargo"]').html($(json.cargos).html());
                $('#form_cargo_funcao [name="funcao"]').html($(json.funcoes).html());

                $('#modal_cargo_funcao').modal('show');
            }
        });
    }


    function atualizarCargoFuncaoHorario() {
        let cargo = $('#form_cargo_funcao [name="cargo"]').val();
        let funcao = $('#form_cargo_funcao [name="funcao"]').val();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_filtrar_cargo_funcao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'cargo': cargo,
                'funcao': funcao
            },
            'beforeSend': function () {
                $('#form_cargo_funcao select').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_cargo_funcao [name="funcao"]').html($(json.funcoes).html());
            },
            'complete': function () {
                $('#form_cargo_funcao select').prop('disabled', false);
            },
        });
    }


    function saveCargoFuncaoHorario() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_cargo_funcao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_cargo_funcao').serialize(),
            'beforeSend': function () {
                $('#btnSaveCargoFuncao').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_cargo_funcao').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveCargoFuncao').text('Salvar').attr('disabled', false);
            }
        });
    }


    function editFaturamento(id_alocado, mes, periodo, cargo, funcao, substituto) {
        $('#form_totalizacao')[0].reset();
        $('#form_totalizacao [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_faturamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'mes': mes,
                'periodo': periodo,
                'cargo': cargo,
                'funcao': funcao,
                'substituto': substituto
            },
            'success': function (json) {
                $('#form_totalizacao').show();
                $('#nome_cuidador').html(json.cuidador);
                $('#nome_escola').html(json.escola);
                $('#nome_ordem_servico').html(json.ordem_servico);
                $('#nomes_alunos').html(json.alunos);
                $('#horarios').html(json.horarios);
                $('#totalizacao_tabela').html(json.totalizacao);
                $('#assinatura_aupervisor').html(json.supervisor);

                $('#form_totalizacao [name="id"]').val(json.id);
                $('#form_totalizacao [name="temp_id_alocado"]').val(id_alocado);
                $('#form_totalizacao [name="temp_periodo"]').val(periodo);
                $('#form_totalizacao [name="id_alocacao"]').val(json.id_alocacao);
                $('#form_totalizacao [name="id_escola"]').val(json.id_escola);
                $('#form_totalizacao [name="cargo"]').val(json.cargo);
                $('#form_totalizacao [name="funcao"]').val(json.funcao);
                $('#form_totalizacao [name="mes"]').val(json.mes);
                $('#form_totalizacao [name="substituto"]').val(substituto);
                $('#form_totalizacao [name="data_envio_solicitacao"]').val(json.data_envio_solicitacao);
                $('#form_totalizacao [name="data_aprovacao"]').val(json.data_aprovacao);
                $('#form_totalizacao [name="data_impressao"]').val(json.data_impressao);
                $('#form_totalizacao [name="observacoes"]').val(json.observacoes);

                $('#planilha_faturamento').html(json.planilha_faturamento);
                $('#form_totalizacao [name="preservar_edicao"]').prop('checked', json.preservar_edicao === '1').trigger('change');

                $('#modal_totalizacao').modal('show');
            }
        });
    }


    function preservarEdicaoTotalizacao() {
        $('#form_totalizacao #periodo_faturamento input, #btnRecuperarTotalizacao').prop('disabled', $('#form_totalizacao [name="preservar_edicao"]').is(':checked'));
    }


    function preservarEdicaoPagamentoPrestador() {
        $('#form_pagamento_prestador #periodo_pagamento_prestador input, #btnRecuperarPagamentoPrestador').prop('disabled', $('#form_pagamento_prestador [name="preservar_edicao"]').is(':checked'));
    }


    function planilhaFaturamentoConsolidado() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/faturamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                $('#form_faturamento_consolidado [name="id_supervisor"]').val('');
                $('#planilha_faturamento_consolidado').html(json.planilha_faturamento_consolidado);

                $('#modal_faturamento_consolidado').modal('show');
            }
        });
    }


    function editAjusteMensal(id_alocado, mes, periodo, substituto) {
        $('#form_ajuste_mensal')[0].reset();
        $('#form_ajuste_mensal [name="id"], #form_ajuste_mensal [name="mes"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_ajuste_mensal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'mes': mes,
                'periodo': periodo,
                'substituto': substituto,
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_ajuste_mensal [name="id"]').val(json.id);
                $('#form_ajuste_mensal [name="mes"]').val(json.mes);
                $('#form_ajuste_mensal [name="substituto"]').val(substituto);
                $('#form_ajuste_mensal [name="horas_descontadas"]').val(json.horas_descontadas);

                $('#modal_ajuste_mensal').modal('show');
            }
        });
    }


    function editPagamentoPrestador(id_horario, mes, substituto) {
        $('#form_pagamento_prestador')[0].reset();
        $('#form_pagamento_prestador [name="id"], #form [name="id_alocacao"]').val('');
        $('#btnSavePagamentoPrestador, #btnRecuperarPagamentoPrestador').prop('disabled', false);

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_edit_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'substituto': substituto
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_pagamento_prestador [name="id"]').val(json.id);
                $('#form_pagamento_prestador [name="mes"]').val(mes);
                $('#form_pagamento_prestador [name="semestre"]').val($('#busca [name="semestre"]').val());
                $('#form_pagamento_prestador [name="id_horario"]').val(id_horario);
                $('#form_pagamento_prestador [name="substituto"]').val(substituto);
                $('#form_pagamento_prestador [name="numero_nota_fiscal"]').val(json.numero_nota_fiscal);
                $('#form_pagamento_prestador [name="data_emissao"]').val(json.data_emissao);
                $('#form_pagamento_prestador [name="data_solicitacao_nota"]').val(json.data_solicitacao_nota);
                $('#form_pagamento_prestador [name="codigo_alfa"]').val(json.codigo_alfa);
                $('#form_pagamento_prestador [name="status"]').val(json.status);
                $('#form_pagamento_prestador [name="pagamento_proporcional"]').prop('checked', json.pagamento_proporcional > 0);
                $('#form_pagamento_prestador [name="data_liberacao_pagamento"]').val(json.data_liberacao_pagto);
                $('#form_pagamento_prestador [name="valor_extra_1"]').val(json.valor_extra_1);
                $('#form_pagamento_prestador [name="valor_extra_2"]').val(json.valor_extra_2);
                $('#form_pagamento_prestador [name="justificativa_1"]').val(json.justificativa_1);
                $('#form_pagamento_prestador [name="justificativa_2"]').val(json.justificativa_2);
                $('#form_pagamento_prestador [name="falta_anterior"]').val(json.falta_anterior);
                $('#form_pagamento_prestador [name="falta_atual"]').val(json.falta_atual);
                $('#form_pagamento_prestador [name="desconto_anterior"]').val(json.desconto_anterior);
                $('#form_pagamento_prestador [name="desconto_atual"]').val(json.desconto_atual);
                // $('#form_pagamento_prestador [name="horas_mensais_custo"]').val(json.horas_mensais_custo);
                $('#form_pagamento_prestador [name="data_inicio_contrato"]').val(json.data_inicio_contrato).trigger('change');
                $('#form_pagamento_prestador [name="data_termino_contrato"]').val(json.data_termino_contrato).trigger('change');
                // $('#horas_mensais_custo').text(json.horas_mensais_completa);
                // $('#form_pagamento_prestador [name="horas_mensais_custo"]').data('valor_total_custo', json.valor_total);

                // $('#notas_complementares').collapse('hide');

                $('#form_pagamento_prestador [name="id_complementar_1"]').val(json.id_complementar_1);
                $('#form_pagamento_prestador [name="numero_nota_fiscal_complementar_1"]').val(json.numero_nota_fiscal_complementar_1);
                $('#form_pagamento_prestador [name="data_emissao_complementar_1"]').val(json.data_emissao_complementar_1);
                $('#form_pagamento_prestador [name="codigo_alfa_complementar_1"]').val(json.codigo_alfa_complementar_1);

                $('#form_pagamento_prestador [name="id_complementar_2"]').val(json.id_complementar_2);
                $('#form_pagamento_prestador [name="numero_nota_fiscal_complementar_2"]').val(json.numero_nota_fiscal_complementar_2);
                $('#form_pagamento_prestador [name="data_emissao_complementar_2"]').val(json.data_emissao_complementar_2);
                $('#form_pagamento_prestador [name="codigo_alfa_complementar_2"]').val(json.codigo_alfa_complementar_2);

                $('#planilha_pagamento_prestador').html(json.planilha_pagamento_prestador);
                $('#form_pagamento_prestador [name="preservar_edicao"]').prop('checked', json.preservar_edicao === '1').trigger('change');

                toggleComplementar();

                $('#modal_pagamento_prestador').modal('show');
            }
        });
    }


    function toggleComplementar() {
        $('#form_pagamento_prestador .complementar_2').prop('disabled', $('#form_pagamento_prestador [name="remover_complementar_2"]').is(':checked'));
        $('#form_pagamento_prestador .complementar_1').prop('disabled', $('#form_pagamento_prestador [name="remover_complementar_1"]').is(':checked'));
    }


    function editControleMateriais(id_matriculado, col) {
        var date = table_controle_materiais.column(col).header().dataset.dia
        if (id_matriculado === undefined) {
            id_matriculado = '';
        }
        $('#form_controle_materiais')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_controle_materiais/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_matriculado': id_matriculado,
                'date': date
            },
            'success': function (json) {
                $('#municipio_aluno').html(json.municipio);
                $('#escola_aluno').html(json.escola);
                $('#os_aluno').html(json.ordem_servico);
                $('#nome_aluno').html(json.aluno);
                $('#data_aluno').html(table_controle_materiais.column(col).header().title);

                $('#insumos').html(json.qtde_insumos);
                $('#form_controle_materiais [name="id"]').val(json.id_frequencia);
                $('#form_controle_materiais [name="id_matriculado"]').val(id_matriculado);
                $('#form_controle_materiais [name="data"]').val(date);
                $('#form_controle_materiais [name="status"][value="' + json.status + '"]').prop('checked', json.status !== null).trigger('change');
                $('#btnApagarControleMateriais').attr('disabled', id_matriculado.length === 0);
                if (json.id_frequencia) {
                    $('#form_controle_materiais [name="id"]').val(json.id_frequencia);
                    $('#btnApagarControleMateriais').show();
                    $('#modal_controle_materiais .modal-title').text('Editar evento de aluno(a)');
                } else {
                    $('#btnApagarControleMateriais').hide();
                    $('#modal_controle_materiais .modal-title').text('Adicionar evento de aluno(a)');
                }
                $('#modal_controle_materiais').modal('show');
            }
        });
    }


    function gerenciarVisitas(id_mapa_unidade, id_mes) {
        $('#form_visitas')[0].reset();
        $('#form_visitas input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_mapa_atividades/ajax_atividades') ?>',
            'type': 'POST',
            'dataType': 'json',
            'async': false,
            'data': {
                'id_mapa_unidade': id_mapa_unidade,
                'id_mes': id_mes
            },
            'success': function (json) {
                $('#form_visitas [name="id"]').html($(json.id).html());
                $('#visita_mes').val(id_mes);
                $('#form_visitas [name="id_mapa_unidade"]').val(json.id_mapa_unidade);
                $('#form_visitas [name="tipo_atividade"]').val(json.tipo_atividade);
                $('#form_visitas [name="data_visita"]').val(json.data_visita);
                $('#form_visitas [name="data_visita_anterior"]').val(json.data_visita_anterior);
                $('#form_visitas [name="id_supervisor_visitante"]').html($(json.supervisor_visitante).html());
                $('#form_visitas [name="cliente"]').html($(json.cliente).html());
                $('#form_visitas [name="municipio"]').html($(json.municipio).html());
                $('#form_visitas [name="unidade_visitada"]').html($(json.unidade_visitada).html());
                $('#form_visitas [name="prestadores_servicos_tratados"]').val(json.prestadores_servicos_tratados);
                $('#form_visitas [name="coordenador_responsavel"]').val(json.coordenador_responsavel);
                $('#form_visitas [name="motivo_visita"]').val(json.motivo_visita);
                $('#form_visitas [name="gastos_materiais"]').val(json.gastos_materiais);
                $('#form_visitas [name="sumario_visita"]').val(json.sumario_visita);
                $('#form_visitas [name="observacoes"]').val(json.observacoes);

                if (json.id_selecionado) {
                    save_method = 'update';
                    $('#modal_visitas .modal-title').text('Editar relatório de atividades');
                    $('#btnLimparVisitas').show();
                } else {
                    save_method = 'add';
                    $('#modal_visitas .modal-title').text('Adicionar relatório de atividades');
                    $('#btnLimparVisitas').hide();
                }
                $('#modal_visitas').modal('show');
                $('.combo_nivel1').hide();
            }
        });
    }


    function unidadeVisitada(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_mapa_atividades/ajax_unidade_visitada') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_unidade_visitada [name="id_mapa_unidade"]').val(json.id);
                    $('#nome_unidade_visitada').text(json.escola);
                    $('#form_unidade_visitada [name="ano"]').val(json.ano);
                    relatorioUnidadeVisitada();
                    $('#modal_unidade_visitada').modal('show');
                }
            }
        });
    }


    function relatorioUnidadeVisitada() {
        var search = '/q?' + $('#form_unidade_visitada').serialize();

        $('#pdf_unidade_visitada').prop('href', "<?= site_url('ei/apontamento_mapa_atividades/pdf_unidade_visitada'); ?>" + search);
    }


    function editVisita(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_mapa_atividades/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'async': false,
            'data': {
                'id': id,
                'id_mes': $('#visita_mes').val(),
                'id_mapa_unidade': $('#form_visitas [name="id_mapa_unidade"]').val()
            },
            'success': function (json) {
                $('#form_visitas [name="tipo_atividade"]').val(json.tipo_atividade);
                $('#form_visitas [name="data_visita"]').val(json.data_visita);
                $('#form_visitas [name="data_visita_anterior"]').val(json.data_visita_anterior);
                $('#form_visitas [name="id_supervisor_visitante"]').html($(json.supervisor_visitante).html());
                $('#form_visitas [name="cliente"]').html($(json.cliente).html());
                $('#form_visitas [name="municipio"]').html($(json.municipio).html());
                $('#form_visitas [name="unidade_visitada"]').html($(json.unidade_visitada).html());
                $('#form_visitas [name="prestadores_servicos_tratados"]').val(json.prestadores_servicos_tratados);
                $('#form_visitas [name="coordenador_responsavel"]').val(json.coordenador_responsavel);
                $('#form_visitas [name="motivo_visita"]').val(json.motivo_visita);
                $('#form_visitas [name="gastos_materiais"]').val(json.gastos_materiais);
                $('#form_visitas [name="sumario_visita"]').val(json.sumario_visita);
                $('#form_visitas [name="observacoes"]').val(json.observacoes);

                if (json.id) {
                    save_method = 'update';
                    $('#modal_visitas .modal-title').text('Editar relatório de atividade');
                    $('#btnLimparVisitas').show();
                } else {
                    save_method = 'add';
                    $('#modal_visitas .modal-title').text('Adicionar relatório de atividade');
                    $('#btnLimparVisitas').hide();
                }
            }
        });
    }


    function atualizarFiltrosVisitas() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_mapa_atividades/atualizar_filtros') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_visitas [name="id"]').val(),
                'cliente': $('#form_visitas [name="cliente"]').val(),
                'municipio': $('#form_visitas [name="municipio"]').val(),
                'unidade_visitada': $('#form_visitas [name="unidade_visitada"]').val(),
                'mes': $('#busca [name="mes"]').val(),
                'ano': $('#busca [name="ano"]').val()
            },
            'success': function (json) {
                $('#form_visitas [name="cliente"]').html($(json.cliente).html());
                $('#form_visitas [name="municipio"]').html($(json.municipio).html());
                $('#form_visitas [name="unidade_visitada"]').html($(json.unidade_visitada).html());
                $('#form_visitas [name="prestadores_servicos_tratados"]').val(json.prestadores_servicos_tratados);
            }
        });
    }


    function salvarOsIndividual() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/adicionar_os_individual') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_os_individual').serialize(),
            'beforeSend': function () {
                $('#btnSaveOSIndividual').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.status) {
                    $('#modal_os_individual').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveOSIndividual').text('Salvar').attr('disabled', false);
            }
        });
    }


    function save() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_save') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form').serialize(),
            'beforeSend': function () {
                $('#btnSave').text('Salvando...');
                $('#btnSave, #btnApagar').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_form').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSave').text('Salvar');
                $('#btnSave, #btnApagar').attr('disabled', false);
            }
        });
    }


    function saveEventos() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/replicar_status_dia') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'busca': busca,
                'eventos': $('#form_eventos').serialize()
            },
            'beforeSend': function () {
                $('#btnSaveEventos').text('Replicando...');
                $('#btnSaveEventos, #btnDeleteEventos').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_eventos').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveEventos').text('Replicar');
                $('#btnSaveEventos, #btnDeleteEventos').attr('disabled', false);
            }
        });
    }


    function notificarCuidadorWhatsapp() {
        let phone = $('#form_cuidador_telefone').val();
        let text = $('#form_cuidador_mensagem_notificacao').val();
        window.open('https://api.whatsapp.com/send?phone=' + phone + '&text=' + text, '_blank');
    }


    function notificarCuidador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/notificar_cuidador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_cuidador [name="id"]').val(),
                'mes': $('#busca [name="mes"]').val(),
                'mensagem': $('#form_cuidador_mensagem_notificacao').val(),
            },
            'beforeSend': function () {
                $('#btnNotificarCuidador').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('E-mail enviado com sucesso!');
                    // window.open('https://api.whatsapp.com/send?phone=' + json.telefone + '&text=' + json.msg, '_blank');
                }
            },
            'complete': function () {
                $('#btnNotificarCuidador').prop('disabled', false);
            }
        });
    }


    function saveCuidador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_save_cuidador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_cuidador').serialize(),
            'beforeSend': function () {
                $('#btnSaveCuidador').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_cuidador').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveCuidador').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveDisciplinaAluno() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_save_disciplina_aluno') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_disciplina_aluno').serialize(),
            'beforeSend': function () {
                $('#btnSaveDisciplinaAluno').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_disciplina_aluno').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveDisciplinaAluno').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteEventos() {
        if (confirm('Deseja limpar os eventos desta data?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_eventos/limpar_status_dia') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'busca': busca,
                    'eventos': $('#form_eventos').serialize()
                },
                'beforeSend': function () {
                    $('#btnDeleteEventos').text('Limpando...');
                    $('#btnSaveEventos, #btnDeleteEventos').attr('disabled', true);
                },
                'success': function (json) {
                    $('#modal_eventos').modal('hide');
                    reloadTable();
                },
                'complete': function () {
                    $('#btnDeleteEventos').text('Limpar');
                    $('#btnSaveEventos, #btnDeleteEventos').attr('disabled', false);
                }
            });
        }
    }


    function saveQtdeHoras() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_qtde_horas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_qtde_horas').serialize(),
            'beforeSend': function () {
                $('#btnSaveQtdeHoras').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_qtde_horas').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveQtdeHoras').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveQtdeDias() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_qtde_dias') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_qtde_dias').serialize(),
            'beforeSend': function () {
                $('#btnSaveQtdeDias').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_qtde_dias').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveQtdeDias').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveDescontoMensal() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_desconto_mensal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_desconto_mensal').serialize(),
            'beforeSend': function () {
                $('#btnSaveDescontoMensal').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_desconto_mensal').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveDescontoMensal').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveDataRealTotalizacao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_data_real') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_data_real_totalizacao').serialize(),
            'beforeSend': function () {
                $('#btnSaveDataRealTotalizacao').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_data_real_totalizacao').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveDataRealTotalizacao').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveFaturamentoConsolidado() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_faturamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca, #form_faturamento_consolidado').serialize(),
            'beforeSend': function () {
                $('#btnSaveFaturamentoConsolidado').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_faturamento_consolidado').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveFaturamentoConsolidado').text('Salvar').attr('disabled', false);
            }
        });
    }


    function filtrarFaturamentoConsolidado(elem) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/faturamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&supervisor_filtrado=' + elem.value,
            'beforeSend': function () {
                $(elem).attr('disabled', true);
            },
            'success': function (json) {
                $('#planilha_faturamento_consolidado').html(json.planilha_faturamento_consolidado);
            },
            'complete': function () {
                $(elem).attr('disabled', false);
            }
        });
    }


    function recuperarFaturamentoConsolidado() {
        var id_supervisor = $('#form_faturamento_consolidado [name="id_supervisor"]').val();

        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/recuperar_faturamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&supervisor_filtrado=' + id_supervisor,
            'beforeSend': function () {
                $('#btnRecuperarFaturamentoConsolidado').text('Recuperando e validando base...').attr('disabled', true);
                $('#form_faturamento_consolidado [name="id_supervisor"]').attr('disabled', true);
            },
            'success': function (json) {
                // alert(json.teste);
                $('#planilha_faturamento_consolidado').html(json.planilha_faturamento_consolidado);
            },
            'complete': function () {
                $('#btnRecuperarFaturamentoConsolidado').text('Recuperar e validar base').attr('disabled', false);
                $('#form_faturamento_consolidado [name="id_supervisor"]').attr('disabled', false);
            }
        });
    }


    function saveHorario() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_horario') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_horario').serialize(),
            'beforeSend': function () {
                $('#btnSaveHorario').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_horario').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveHorario').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveSubstituto() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_substituto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_substituto').serialize(),
            'beforeSend': function () {
                $('#btnSaveSubstituto').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_substituto').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveSubstituto').text('Salvar').attr('disabled', false);
            }
        });
    }


    function limparSubstituto(elem) {
        if (elem !== 1 && elem !== 2) {
            return false;
        }

        if (confirm('Deseja excluir o(a) substituto(a)?')) {
            $('#form_substituto [name="id_cuidador_sub' + elem + '"]').val('');
            $('#form_substituto [name="funcao_sub' + elem + '"]').val('');
            $('#form_substituto [name="data_substituicao' + elem + '"]').val('');
            saveSubstituto();
        }
    }


    function saveFaturamento() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_faturamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_totalizacao').serialize(),
            'beforeSend': function () {
                $('#btnSaveTotalizacao').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_totalizacao').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveTotalizacao').text('Salvar').attr('disabled', false);
            }
        });
    }


    function recuperarFaturamento() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_recuperar_faturamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_totalizacao [name="id"]').val(),
                'id_alocado': $('#form_totalizacao [name="temp_id_alocado"]').val(),
                'mes': $('#form_totalizacao [name="mes"]').val(),
                'periodo': $('#form_totalizacao [name="temp_periodo"]').val(),
                'cargo': $('#form_totalizacao [name="cargo"]').val(),
                'funcao': $('#form_totalizacao [name="funcao"]').val(),
                'substituto': $('#form_totalizacao [name="substituto"]').val()
            },
            'beforeSend': function () {
                $('#btnRecuperarTotalizacao').text('Recuperando e validando base...').attr('disabled', true);
            },
            'success': function (json) {
                $('#form_totalizacao [name="data_envio_solicitacao"]').val(json.data_envio_solicitacao);
                $('#form_totalizacao [name="data_aprovacao"]').val(json.data_aprovacao);
                $('#form_totalizacao [name="observacoes"]').val(json.observacoes);
                $('#form_totalizacao [name="preservar_edicao"]').prop('checked', json.preservar_edicao === '1');
                $('#planilha_faturamento').html(json.planilha_faturamento);
            },
            'complete': function () {
                $('#btnRecuperarTotalizacao').text('Recuperar e validar base').attr('disabled', false);
            }
        });
    }


    function saveAjusteMensal() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_ajuste_mensal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_ajuste_mensal').serialize(),
            'beforeSend': function () {
                $('#btnSaveAjusteMensal').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_ajuste_mensal').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveAjusteMensal').text('Salvar').attr('disabled', false);
            }
        });
    }


    function savePagamentoPrestador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_save_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_pagamento_prestador').serialize(),
            'beforeSend': function () {
                $('#btnSavePagamentoPrestador').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_pagamento_prestador').modal('hide');
                reloadTable();
                /*if (json.status) {
					$('#teste_pagamento_prestador').html(json.status);
					$('#modal_teste_pagamento_prestador').modal('show');
				}*/
            },
            'complete': function () {
                $('#btnSavePagamentoPrestador').text('Salvar').attr('disabled', false);
            }
        });
    }


    function recuperarPagamentoPrestador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_recuperar_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': $('#form_pagamento_prestador [name="id_horario"]').val(),
                'mes': $('#form_pagamento_prestador [name="mes"]').val(),
                'substituto': $('#form_pagamento_prestador [name="substituto"]').val(),
                'uso_horas_faturadas': 0,
                'recuperar': 1
            },
            'beforeSend': function () {
                $('#btnRecuperarPagamentoPrestador').text('Recuperando e validando base...').attr('disabled', true);
                $('#btnUsoHorasFaturadas').text('Usando horas de faturamento...').attr('disabled', true);
            },
            'success': function (json) {
                $('#planilha_pagamento_prestador').html(json.planilha_pagamento_prestador);
                $('#form_pagamento_prestador [name="preservar_edicao"]').prop('checked', json.preservar_edicao === '1');
            },
            'complete': function () {
                $('#btnRecuperarPagamentoPrestador').text('Recuperar e validar base').attr('disabled', false);
                $('#btnUsoHorasFaturadas').text('Usar horas de faturamento').attr('disabled', false);
            }
        });
    }


    function recuperarHorasFaturadas() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/ajax_recuperar_pagamento_prestador') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': $('#form_pagamento_prestador [name="id_horario"]').val(),
                'mes': $('#form_pagamento_prestador [name="mes"]').val(),
                'substituto': $('#form_pagamento_prestador [name="substituto"]').val(),
                'uso_horas_faturadas': 1,
                'recuperar': 0
            },
            'beforeSend': function () {
                $('#btnRecuperarPagamentoPrestador').text('Recuperando e validando base...').attr('disabled', true);
                $('#btnUsoHorasFaturadas').text('Usando horas de faturamento...').attr('disabled', true);
            },
            'success': function (json) {
                $('#planilha_pagamento_prestador').html(json.planilha_pagamento_prestador);
            },
            'complete': function () {
                $('#btnRecuperarPagamentoPrestador').text('Recuperar e validar base').attr('disabled', false);
                $('#btnUsoHorasFaturadas').text('Usar horas de faturamento').attr('disabled', false);
            }
        });
    }


    function saveControleMateriais() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_controle_materiais/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_controle_materiais').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveControleMateriais').text('Salvando...');
                $('#btnSaveControleMateriais, #btnApagarControleMateriais').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_controle_materiais').modal('hide');
                    table_controle_materiais.ajax.reload(null, false);
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveControleMateriais').text('Salvar');
                $('#btnSaveControleMateriais, #btnApagarControleMateriais').attr('disabled', false);
            }
        });
    }


    function saveVisita() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/apontamento_mapa_atividades/ajax_add') ?>';
        } else {
            url = '<?= site_url('ei/apontamento_mapa_atividades/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_visitas').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveVisitas').text('Salvando...');
                $('#btnSaveVisitas, #btnLimparVisitas').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_visitas').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveVisitas').text('Salvar');
                $('#btnSaveVisitas, #btnLimparVisitas').attr('disabled', false);
            }
        });
    }


    function limparVisita() {
        if (confirm('Deseja limpar o evento?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_mapa_atividades/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form_visitas [name="id"]').val()
                },
                'success': function (json) {
                    $('#modal_visitas').modal('hide');
                    reloadTable();
                }
            });
        }
    }


    function deleteControleMateriais() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_controle_materiais/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form_controle_materiais [name="id"]').val()
                },
                'success': function (json) {
                    $('#modal_controle_materiais').modal('hide');
                    reloadTable();
                }
            });
        }
    }


    function deleteVisita(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento/ajax_delete_visita') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    $('#modal_visitas').modal('hide');
                    reloadTable();
                }
            });
        }
    }


    function apagar() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/ajax_delete') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form [name="id"]').val()
            },
            'beforeSend': function () {
                $('#btnApagar').text('Excluindo...');
                $('#btnSave, #btnApagar').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_form').modal('hide');
                $('#btnApagar').text('Excluir');
                $('#btnSave, #btnApagar').attr('disabled', false);
                reloadTable();
            },
            'complete': function () {
                $('#btnApagar').text('Excluir');
                $('#btnSave, #btnApagar').attr('disabled', false);
            }
        });
    }


    function fecharMes(id_alocado = '', periodo = '', cargo = '', funcao = '') {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para fechar o mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        if (id_alocado === '' && periodo === '') {
            if (!confirm('Deseja fechar o mês para todos os colaboradores?')) {
                return false;
            }
        }
        if (funcao === '') {
            funcao = $('#faturamento_funcoes').val();
        }
        let btnTotalizar = $('#btnTotalizarMes').is(':disabled');
        let btnSalvar = $('#btnSalvarMes').is(':disabled');
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/fechar_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo + '&cargo=' + cargo + '&funcao=' + funcao,
            'beforeSend': function () {
                $('#btnFecharMes').text('1 - Fechando...');
                $('#btnFecharMes, #btnTotalizarMes, #btnSalvarMes').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Mês fechado com sucesso.');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnFecharMes').text('1 - Fechar mês').prop('disabled', false);
                $('#btnTotalizarMes').prop('disabled', btnTotalizar);
                $('#btnSalvarMes').prop('disabled', btnSalvar);
            },
        });
    }


    function fecharSemestre(id_alocado = '', periodo = '') {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para recalcular qtde. dias letivos no semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        if (id_alocado === '' && periodo === '') {
            if (!confirm('Deseja fechar o semestre para todos os colaboradores?')) {
                return false;
            }
        }
        $.ajax({
            'url': '<?= site_url('ei/apontamento/fechar_semestre') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo,
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Semestre fechado com sucesso.');
                    reloadTable();
                }
            }
        });
    }


    function totalizarMes(id_alocado = '', periodo = '', cargo = '', funcao = '') {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para totalizar o mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        if (id_alocado === '' && periodo === '') {
            if (!confirm('Deseja totalizar o mês para todos os colaboradores?')) {
                return false;
            }
        }
        if (funcao === '') {
            funcao = $('#faturamento_funcoes').val();
        }
        let btnFechar = $('#btnFecharMes').is(':disabled');
        let btnSalvar = $('#btnSalvarMes').is(':disabled');
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/totalizar_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo + '&cargo=' + cargo + '&funcao=' + funcao,
            'beforeSend': function () {
                $('#btnTotalizarMes').text('2 - Totalizando...');
                $('#btnFecharMes, #btnTotalizarMes, #btnSalvarMes').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Mês totalizado com sucesso.');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnTotalizarMes').text('2 - Totalizar mês...').prop('disabled', false);
                $('#btnFecharMes').prop('disabled', btnFechar);
                $('#btnSalvarMes').prop('disabled', btnSalvar);
            }
        });
    }


    function salvarMes(id_alocado = '', periodo = '', cargo = '', funcao = '') {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para recuperar/validar/salvar o mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        if (id_alocado === '' && periodo === '') {
            if (!confirm('Deseja recuperar/validar/salvar o mês para todos os colaboradores?')) {
                return false;
            }
        }
        if (funcao === '') {
            funcao = $('#faturamento_funcoes').val();
        }
        let btnFechar = $('#btnFecharMes').is(':disabled');
        let btnTotalizar = $('#btnTotalizarMes').is(':disabled');
        $.ajax({
            'url': '<?= site_url('ei/apontamento_totalizacoes/salvar_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo + '&cargo=' + cargo + '&funcao=' + funcao,
            'beforeSend': function () {
                // $('#btnSalvarMes').text('3 - Recuperando/validando/salvando...');
                $('#btnFecharMes, #btnTotalizarMes, #btnSalvarMes').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Mês recuperado/validado/salvo com sucesso.');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSalvarMes').prop('disabled', false);
                $('#btnFecharMes').prop('disabled', btnFechar);
                $('#btnTotalizarMes').prop('disabled', btnTotalizar);
            }
        });
    }


    function recalcularIngresso() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para recalcular a data de início do semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        if (confirm('Tem certeza que deseja restaurar as datas de início reais deste semestre?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_totalizacoes/recalcular_ingresso') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#busca').serialize(),
                'beforeSend': function () {
                    $('#btnRecalcularIngresso').attr('disabled', true).text('Recalculando datas início reais...');
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_faturamento.ajax.reload(null, false);
                    }
                },
                'complete': function () {
                    $('#btnRecalcularIngresso').attr('disabled', false).text('Recalcular datas início reais');
                }
            });
        }
    }


    function recalcularRecesso() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para recalcular a data de término do semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        if (confirm('Tem certeza que deseja restaurar as datas de término reais deste semestre?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_totalizacoes/recalcular_recesso') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#busca').serialize(),
                'beforeSend': function () {
                    $('#btnRecalcularRecesso').attr('disabled', true).text('Recalculando datas término reais...');
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_faturamento.ajax.reload(null, false);
                    }
                },
                'complete': function () {
                    $('#btnRecalcularRecesso').attr('disabled', false).text('Recalcular datas término reais');
                }
            });
        }
    }


    function mapaCarregamentoDeOS() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        window.open('<?= site_url('ei/relatorios/pdf_mapa_carregamento_os'); ?>/q?' + $('#busca').serialize(), '_blank');
    }


    function medicao() {
        if ($('#busca [name="mes"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());

        window.open('<?= site_url('ei/relatorios/medicao'); ?>/q?' + q.join('&'), '_blank');
    }


    function medicoesConsolidadas() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento e Cliente.');
            return false;
        }

        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());

        window.open('<?= site_url('ei/relatorios/medicoes_consolidadas'); ?>/q?' + q.join('&'), '_blank');
    }


    function pagamentoPrestadores() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        window.open('<?= site_url('ei/relatorios/pagamento_prestadores'); ?>/q?' + $('#busca').serialize(), '_blank');
    }


    function faturamentoConsolidado() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        window.open('<?= site_url('ei/relatorios/faturamento_consolidado'); ?>/q?' + $('#busca').serialize(), '_blank');
    }


    function faturamentoConsolidadoCPS() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        window.open('<?= site_url('ei/relatorios/faturamento_consolidado_cps'); ?>/q?' + $('#busca').serialize(), '_blank');
    }


    function opcoesMes() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para editar as opções do mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento/editar_opcoes_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_opcoes_mes [name="' + key + '"]').is(':checkbox') === false) {
                            $('#form_opcoes_mes [name="' + key + '"]').val(value);
                        } else {
                            $('#form_opcoes_mes [name="' + key + '"]').prop('checked', value === '1');
                        }
                    });

                    $('#modal_opcoes_mes').modal('show');
                }
            }
        });
    }


    function salvarOpcoesMes() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/salvar_opcoes_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_opcoes_mes').serialize(),
            'beforeSend': function () {
                $('#btnSaveOpcoesMes').prop('disabled', true).text('Salvando...');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_opcoes_mes').modal('hide');
                }
            },
            'complete': function () {
                $('#btnSaveOpcoesMes').prop('disabled', false).text('Salvar');
            }
        });
    }


    function imprimirMapaVisitacaoMacro() {
        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());

        window.open('<?= site_url('ei/apontamento_mapa_atividades/pdf_visitacao_macro'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirMapaVisitacaoTabular() {
        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());

        window.open('<?= site_url('ei/apontamento_mapa_atividades/pdf_visitacao_tabular'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirBancoHoras() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());

        window.open('<?= site_url('ei/apontamento_banco_horas/pdf'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirUsuarioFrequencias() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        let q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());
        q.push("profissional=" + $('#filtro_frequencias [name="profissional"]').val());
        q.push("escola=" + $('#filtro_frequencias [name="escola"]').val());
        q.push("status=" + $('#filtro_frequencias [name="status"]').val());
        q.push("periodo=" + $('#filtro_frequencias [name="periodo"]').val());
        q.push("data_atual=" + $('#filtro_frequencias [name="data_atual"]').val());
        if ($('#cabecalho_usuario_frequencia_pdf').is(':checked')) {
            q.push('cabecalho=1');
        }
        if ($('#horarios_reais_frequencia_pdf').is(':checked')) {
            q.push('horarios_reais=1');
        }

        window.open('<?= site_url('ei/apontamento_medicoes/relatorio_servicos_prestados'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirMedicaoValidada() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        let q = [];

        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());
        q.push("profissional=" + $('#filtro_frequencias [name="profissional"]').val());
        q.push("escola=" + $('#filtro_frequencias [name="escola"]').val());

        window.open('<?= site_url('ei/apontamento_medicoes/imprimir_arquivo_medicao') ?>/q?' + q.join('&'), '_blank');
    }


    function enviarEmailMedicao() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/enviar_email_para_aprovacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'depto': $('#busca [name="depto"]').val(),
                'diretoria': $('#busca [name="diretoria"]').val(),
                'supervisor': $('#busca [name="supervisor"]').val(),
                'mes': $('#busca [name="mes"]').val(),
                'ano': $('#busca [name="ano"]').val(),
                'semestre': $('#busca [name="semestre"]:checked').val(),
                'profissional': $('#filtro_frequencias [name="profissional"]').val(),
                'escola': $('#filtro_frequencias [name="escola"]').val(),
                'data_inicio': $('#filtro_frequencias [name="data_inicio"]').val(),
                'data_termino': $('#filtro_frequencias [name="data_termino"]').val()
            },
            'beforeSend': function () {
                $('#email_medicao').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    alert('E-mail enviado com sucesso.');
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#email_medicao').attr('disabled', false);
            }
        });
    }


    function imprimirLivroAta() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());
        q.push("profissional=" + $('#filtro_livro_ata [name="profissional"]').val());
        q.push("escola=" + $('#filtro_livro_ata [name="escola"]').val());
        q.push("data_inicio=" + $('#filtro_livro_ata [name="data_inicio"]').val());
        q.push("data_termino=" + $('#filtro_livro_ata [name="data_termino"]').val());

        window.open('<?= site_url('ei/apontamento_livro_ata/pdf'); ?>/q?' + q.join('&'), '_blank');
    }


    function reloadTable(reset = false) {
        edicaoEvento = false;
        $('#mes_ano').append('&ensp;(Processando - Aguarde...)');
        let count = 0;
        let stmt = function (json) {
            count = count + 1;
            if (count === 5) {
                edicaoEvento = true;
            }
        };
        table.ajax.reload(stmt, reset);
        table_faturamento.ajax.reload(stmt, reset);
        table_controle_materiais.ajax.reload(stmt, reset);
        table_visitas.ajax.reload(stmt, reset);
        table_dias_letivos.ajax.reload(stmt, reset);
        table_banco_horas.ajax.reload(stmt, reset);
        table_frequencias.ajax.reload(stmt, reset);
        table_aprovacoes.ajax.reload(stmt, reset);
        table_livro_ata.ajax.reload(stmt, reset);
        table_notas_fiscais.ajax.reload(stmt, reset);
    }


    function iniciarMapaVisitacao2() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/iniciar_mapa_visitacao2') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_banco_horas2.ajax.reload(null, false);
                }
            }
        });
    }


    function limparMapaVisitacao2() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/limpar_mapa_visitacao2') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_banco_horas2.ajax.reload(null, false);
                }
            }
        });
    }


    function editAvaliacaoJustificativa(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_edit_avaliacao_justificativa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_avaliacao_justificativa')[0].reset();
                $('#form_avaliacao_justificativa .form-group').removeClass('has-error');
                $('#form_avaliacao_justificativa .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    $('#form_avaliacao_justificativa [name="' + key + '"]').val(value);
                });

                $('#modal_avaliacao_justificativa').modal('show');
            }
        });
    }


    function saveAvaliacaoJustificativa() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_save_avaliacao_justificativa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_avaliacao_justificativa').serialize(),
            'beforeSend': function () {
                $('#btnSaveAvaliacaoJustificativa').prop('disabled', true).text('Salvando...');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_avaliacao_justificativa').modal('hide');
                    table_frequencias.ajax.reload(null, false);
                }
            },
            'complete': function () {
                $('#btnSaveAvaliacaoJustificativa').prop('disabled', false).text('Salvar');
            }
        });
    }


    function editLivroAta(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_livro_ata/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {id: id},
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#form_livro_ata [name="' + key + '"]').val(value);
                });
                $('#modal_livro_ata').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveLivroAta() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_livro_ata/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_livro_ata').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveLivroAta').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_livro_ata').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveLivroAta').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteLivroAta(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_livro_ata/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    table_livro_ata.ajax.reload(null, false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function prepararEventosFaltas() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '' || $('#busca [name="mes"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para verificar faltas, ajuste os filtros de Departamento, Cliente e Supervisor, Mês e Ano.');
            return false;
        }

        let dt = moment({
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        });
        if (parseFloat(dt.format('YYYY.MM')) > parseFloat(moment().format('YYYY.MM'))) {
            alert('Mês/ano inválidos para verificação de faltas.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/preparar_faltas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_eventos_faltas [name="id_alocacao"]').val(json.id_alocacao);
                $('#form_eventos_faltas [name="mes"]').val(json.mes);
                $('#form_eventos_faltas [name="dias_uteis"]').prop('checked', false);
                $('#form_eventos_faltas [name="dia"]').html($(json.dias).html()).prop('disabled', false);

                $('#modal_eventos_faltas').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function marcarEventosFaltasDiasUteis(event) {
        $('#form_eventos_faltas [name="dia"]').prop('disabled', event.checked);
    }


    function saveEventosFaltas() {
        if (confirm('Você está prestes a criar eventos de faltas para todos os colaboradores.\nDeseja continuar?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_eventos/salvar_faltas') ?>',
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
    }


    function prepararExclusaoEventosMes() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para limpar os eventos do mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
        } else {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_eventos/preparar_exclusao_eventos_mes') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#busca').serialize(),
                'beforeSend': function () {
                    $('#form_exclusao_eventos_mes')[0].reset();
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_exclusao_eventos_mes [name="depto"]').val($('#busca [name="depto"]').val());
                        $('#form_exclusao_eventos_mes [name="diretoria"]').val($('#busca [name="diretoria"]').val());
                        $('#form_exclusao_eventos_mes [name="supervisor"]').val($('#busca [name="supervisor"]').val());
                        $('#form_exclusao_eventos_mes [name="mes"]').val($('#busca [name="mes"]').val());
                        $('#form_exclusao_eventos_mes [name="ano"]').val($('#busca [name="ano"]').val());
                        $('#form_exclusao_eventos_mes [name="semestre"]').val($('#busca [name="semestre"]').val());
                        $('#form_exclusao_eventos_mes [name="id_escola"]').html($(json.escolas).html());
                        $('#form_exclusao_eventos_mes [name="id_cuidador"], #form_exclusao_eventos_mes [name="periodo"]').html('<option value="">Todos</option>');
                        $('#modal_exclusao_eventos_mes').modal('show');
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error saving data');
                }
            });
        }
    }


    function filtrarExclusaoEventosMes() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/filtrar_exclusao_eventos_mes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_exclusao_eventos_mes').serialize(),
            'beforeSend': function () {
                $('#form_exclusao_eventos_mes select').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_exclusao_eventos_mes [name="id_cuidador"]').html($(json.cuidadores).html());
                    $('#form_exclusao_eventos_mes [name="periodo"]').html($(json.periodos).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error saving data');
            },
            'complete': function () {
                $('#form_exclusao_eventos_mes select').prop('disabled', false);
            }
        });
    }


    function limparEventosMes() {
        if (confirm('Você está prestes a limpar os eventos do mês para todos os colaboradores.\nDeseja continuar?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_eventos/limpar_mes') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#form_exclusao_eventos_mes').serialize(),
                'beforeSend': function () {
                    $('#btnLimparEventosMes').text('Limpando...').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        alert('Eventos excluídos com sucesso.');
                        table.ajax.reload(null, false);
                        table_frequencias.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error saving data');
                },
                'complete': function () {
                    $('#btnLimparEventosMes').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function saveFrequenciasFimSemana() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para salvar as frequências de fim de semana, ajuste os filtros de Departamento, Cliente e Supervisor.');
        } else {
            let dt = moment({
                'year': $('#busca [name="ano"]').val(),
                'month': $('#busca [name="mes"]').val() - 1,
                'day': 1
            });
            if (parseFloat(dt.format('YYYY.MM')) > parseFloat(moment().format('YYYY.MM'))) {
                alert('Mês/ano inválidos para criar eventos de finais de semana.');
            } else if (confirm('Você está prestes a criar eventos de finais de semana para todos os colaboradores.\nDeseja continuar?')) {
                $.ajax({
                    'url': '<?= site_url('ei/apontamento_eventos/save_frequencias_fim_semana') ?>',
                    'type': 'POST',
                    'dataType': 'json',
                    'data': $('#busca').serialize(),
                    'success': function (json) {
                        if (json.erro) {
                            alert(json.erro);
                        } else {
                            alert('Frequências salvas com sucesso.');
                            table.ajax.reload(null, false);
                            table_frequencias.ajax.reload(null, false);
                        }
                    },
                    'error': function (jqXHR, textStatus, errorThrown) {
                        alert('Error saving data');
                    }
                });
            }
        }
    }


    function addMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_new') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_usuario': $('#filtro_frequencias [name="profissional"]').val(),
                'id_escola': $('#filtro_frequencias [name="escola"]').val()
            },
            'beforeSend': function () {
                $('#form_medicao')[0].reset();
                $('#form_medicao [name="id"]').val('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_medicao [name="id_usuario"]').html($(json.usuarios).html());
                    $('#form_medicao [name="id_escola"]').html($(json.escolas).html());
                    $('#form_medicao [name="data_evento"]').val($('#filtro_frequencias [name="data_atual"]').val());
                    $('#modal_medicao .modal-title').text('Cadastrar medição');
                    $('#modal_medicao').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function editMedicao(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_medicao')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_medicao [name="id_usuario"]').html($(json.usuarios).html());
                    $('#form_medicao [name="id_escola"]').html($(json.escolas).html());
                    $.each(json, function (key, value) {
                        $('#form_medicao [name="' + key + '"]').val(value);
                    });
                    $('#modal_medicao .modal-title').text('Editar medição');
                    $('#modal_medicao').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function filtrarMedicaoEscolas() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/filtrar_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'busca': $('#busca').serialize(),
                'id_usuario': $('#form_medicao [name="id_usuario"]').val()
            },
            'beforeSend': function () {
                $('#form_medicao [name="id_usuario"], #form_medicao [name="id_escola"]').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_medicao [name="id_escola"]').html($(json.escolas).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            },
            'complete': function () {
                $('#form_medicao [name="id_usuario"], #form_medicao [name="id_escola"]').prop('disabled', false);
            }
        });
    }


    function saveMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_save') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_medicao').serialize(),
            'beforeSend': function () {
                $('#btnSaveMedicao').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_medicao').modal('hide');
                    table_frequencias.ajax.reload(null, false);
                    table.ajax.reload(null, false);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error saving data');
            },
            'complete': function () {
                $('#btnSaveMedicao').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteMedicao(id) {
        $('#form_exclusao_medicao')[0].reset();
        $('#form_exclusao_medicao [name="id"]').val(id);
        $('#modal_exclusao_medicao').modal('show');
    }


    function confirmarExclusaoMedicao() {
        if (confirm('Deseja remover a medição?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_medicoes/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#form_exclusao_medicao').serialize(),
                'beforeSend': function () {
                    $('#btnDeleteMedicao').text('Excluindo...').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_exclusao_medicao').modal('hide');
                        table.ajax.reload(null, false);
                        table_frequencias.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                },
                'complete': function () {
                    $('#btnDeleteMedicao').text('Excluir').prop('disabled', false);
                }
            });
        }
    }


    function editNotaFiscal(id, id_mes) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_notas_fiscais/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id, 'id_mes': id_mes},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if (key !== 'arquivo_nota_fiscal') {
                            $('#form_nota_fiscal [name="' + key + '"]').val(value);
                        }
                    });
                    $('#nome_nota_fiscal').val(json.arquivo_nota_fiscal);
                    $('#mascara_nota_fiscal, #form_nota_fiscal [name="arquivo_nota_fiscal"]').val(json.mascara_nota_fiscal);
                    $('#form_nota_fiscal [name="tipo_nome_nota_fiscal"][value="1"]').prop('checked', true);
                    $('#form_nota_fiscal [name="mes_competencia"]').html($(json.meses_competencia).html());
                    $('#modal_nota_fiscal').modal('show');
                }
            }
        });
    }


    function visualizarArquivoAprovacao(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_aprovacoes/visualizar_arquivo_aprovacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form_arquivo_medicao [name="id"]').val(json.id);

                let object = document.getElementById('visualizacao_arquivo_medicao');
                object.setAttribute('data', json.arquivo_medicao);
                let clone = object.cloneNode(true);
                let parent = object.parentNode;
                parent.removeChild(object);
                parent.appendChild(clone);

                $('#modal_visualizacao_arquivo_medicao .modal-title').html(json.nome_arquivo_medicao);
                $('#modal_visualizacao_arquivo_medicao').modal('show');
            }
        });
    }


    function visualizarMedicao(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_aprovacoes/visualizar_medicao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#aprovacoes_relatorio').html('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#aprovacoes_relatorio').html(json.relatorio);
                    $('#modal_aprovacoes_relatorio').modal('show');
                }
            }
        });
    }


    function editAprovacao(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_aprovacoes/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form_aprovacao')[0].reset();
                $('#form_aprovacao .form-group').removeClass('has-error');
                $('#form_aprovacao .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {

                }
                $.each(json, function (key, value) {
                    $('#form_aprovacao [name="' + key + '"]').val(value);
                });

                $('#modal_aprovacao .modal-title').text('Editar aprovação');
                $('#modal_aprovacao').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveAprovacao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_aprovacoes/ajax_update') ?>',
            'type': 'POST',
            'data': $('#form_aprovacao').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAprovacao').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_aprovacao').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAprovacao').text('Salvar').attr('disabled', false);
            }
        });
    }


    function imprimirMedicoes() {
        let q = [];
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]').val());
        q.push("id_escola=" + $('#aprovacoes_escolas').val());
        q.push("id_usuario=" + $('#aprovacoes_colaboradores').val());
        q.push("id_diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("search=" + table_aprovacoes.search());
        window.open('<?= site_url('ei/apontamento_aprovacoes/pdf') ?>/q?' + q.join('&'), '_blank');
    }


    function visualizarNotaFiscal(id, id_mes) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_notas_fiscais/visualizar_nota_fiscal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id, 'id_mes': id_mes},
            'beforeSend': function () {
                $('#modal_nota_fiscal_pdf .modal-body').html('<embed data="" type="application/pdf" width="100%" height="550">');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_nota_fiscal_pdf [name="id"]').val(id);
                    $('#form_nota_fiscal_pdf [name="id_mes"]').val(id_mes);
                    $('#form_nota_fiscal_pdf [name="validacao"]').val(json.validacao_nota_fiscal).attr('disabled', false);
                    $('#modal_nota_fiscal_pdf .modal-title').text(json.arquivo_nota_fiscal);
                    $('#modal_nota_fiscal_pdf .modal-body embed').prop('src', '<?= base_url('arquivos/ei/notas_fiscais'); ?>/' + json.arquivo_nota_fiscal + '#page=1');
                    $('#modal_nota_fiscal_pdf').modal('show');
                }
            }
        });
    }


    function renomearNotaFiscal(elem) {
        if (elem.value == '2') {
            $('#form_nota_fiscal [name="arquivo_nota_fiscal"]').val($('#nome_nota_fiscal').val());
        } else {
            $('#form_nota_fiscal [name="arquivo_nota_fiscal"]').val($('#mascara_nota_fiscal').val());
        }
    }


    function saveNotaFiscal() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_notas_fiscais/ajax_save') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_nota_fiscal').serialize(),
            'beforeSend': function () {
                $('#btnSaveNotaFiscal').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_nota_fiscal').modal('hide');
                    table_notas_fiscais.ajax.reload(null, false);
                }
            },
            'complete': function () {
                $('#btnSaveNotaFiscal').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveValidacaoNotaFiscal() {
        let data = $('#form_nota_fiscal_pdf').serialize();
        $.ajax({
            'url': '<?= site_url('ei/apontamento_notas_fiscais/ajax_save_validacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'beforeSend': function () {
                $('#form_nota_fiscal_pdf [name="validacao"]').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_notas_fiscais.ajax.reload(null, false);
                }
            },
            'complete': function () {
                $('#form_nota_fiscal_pdf [name="validacao"]').attr('disabled', false);
            }
        });
    }


    function excluirNotaFiscal(id, id_mes) {
        if (confirm('Deseja excluir?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_notas_fiscais/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id, 'id_mes': id_mes},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_notas_fiscais.ajax.reload(null, false);
                    }
                }
            });
        }
    }


    function prepararRecupeacaoMedicao() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para recuperar a medição, ajuste os filtros de Departamento, Cliente e Supervisor.');
        } else {
            $.ajax({
                'url': '<?= site_url('ei/apontamento_eventos/preparar_recupeacao_medicao') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#busca').serialize(),
                'beforeSend': function () {
                    $('#form_recuperar_medicao')[0].reset();
                    $('#form_recuperar_medicao [type="hidden"]').val('');
                    $('#form_recuperar_medicao [name="id_alocados[]"]').html('');
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#form_recuperar_medicao [name="depto"]').val($('#busca [name="depto"]').val());
                        $('#form_recuperar_medicao [name="diretoria"]').val($('#busca [name="diretoria"]').val());
                        $('#form_recuperar_medicao [name="supervisor"]').val($('#busca [name="supervisor"]').val());
                        $('#form_recuperar_medicao [name="ano"]').val($('#busca [name="ano"]').val());
                        $('#form_recuperar_medicao [name="semestre"]').val($('#busca [name="semestre"]').val());
                        $('#form_recuperar_medicao [name="id_cuidadores[]"]').html($(json.cuidadores).html());
                        $('#modal_recuperar_medicao').modal('show');
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error find data');
                }
            });
        }
    }


    function recuperarMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_eventos/recuperar_medicao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_recuperar_medicao').serialize(),
            'beforeSend': function () {
                $('#btnSaveRecuperarMedicao').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert(json.msg);
                    if (json.total > 0) {
                        table_frequencias.ajax.reload(null, false);
                    }
                }
            },
            'complete': function () {
                $('#btnSaveRecuperarMedicao').text('Salvar').attr('disabled', false);
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
