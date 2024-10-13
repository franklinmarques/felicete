<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    .nav > li > a {
        padding: 10px;
    }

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

    #mes_ano {
        text-transform: capitalize;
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

    @media only screen and (max-width: 767px) {
        #main-content .modal-dialog {
            width: 100%;
            margin-left: 0;
            margin-right: 0;
            padding-left: 10px;
            padding-right: 10px;
        }
    }

</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <!--<ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Gestão Operacional EI</li>
                    <?php /*$this->load->view('modal_processos', ['url' => 'ei/apontamento']); */ ?>
                </ol>-->

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= ucfirst($mes) . ' ' . date('Y') ?></span>
                        <div style="float:right; margin-top: -0.5%;">
                            <button id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
                                    onclick="mesAnterior()">
                                <i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
                            </button>
                            <button title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
                                    onclick="mesSeguinte()">
                                <span class="hidden-xs hidden-sm">Mês seguinte</span> <i
                                        class="glyphicon glyphicon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist">
                            <li role="presentation" style="font-size: 13px; font-weight: bolder" class="active"><a
                                        href="#frequencias" aria-controls="frequencias" role="tab"
                                        data-toggle="tab">Medição</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#livro_ata" aria-controls="livro_ata" role="tab"
                                        data-toggle="tab">ATAs</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#notas_fiscais" aria-controls="notas_fiscais" role="tab"
                                        data-toggle="tab">Notas</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#manual" aria-controls="manual" role="tab"
                                        data-toggle="tab">Manual</a></li>
                        </ul>

                        <div class="tab-content" style="border: 1px solid #ddd; border-top-width: 0;">

                            <div role="tabpane" class="tab-pane active" id="frequencias">
                                <br>
                                <form id="filtro_frequencias" autocomplete="off">
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-3">
                                            <button type="button" class="btn btn-info btn-sm"
                                                    onclick="addApontamentoHoras();"
                                                    title="Apontar evento de entrada/saída">
                                                <i class="fa fa-plus"></i> Apontar evento
                                            </button>
                                            <a class="btn btn-default btn-sm" data-toggle="collapse" href="#legenda"
                                               aria-expanded="false" aria-controls="legenda">
                                                <strong>LEGENDA</strong>
                                            </a>
                                        </div>
                                        <label class="col col-sm-1" style="font-size:14px;">Clientes</label>
                                        <div class="col col-sm-3">
                                            <select name="diretoria" class="form-control input-sm"
                                                    onchange="table_frequencias.ajax.reload();">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                        <label class="col col-sm-1" style="font-size:14px;">Escolas</label>
                                        <div class="col col-sm-3">
                                            <select name="escola" class="form-control input-sm"
                                                    onchange="table_frequencias.ajax.reload();">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                        <!--<div class="col col-sm-2">
                                            <label>Data</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_atual" placeholder="dd/mm/aaaa">
                                        </div>-->
                                        <!--<div class="col col-sm-2 text-right">
                                            <br>
                                            <button type="button" class="btn btn-primary btn-sm"
                                                    onclick="imprimirUsuarioFrequencias();" disabled><i
                                                        class="glyphicon glyphicon-list-alt"></i> Relatório
                                            </button>
                                        </div>
                                        <div class="col col-sm-2 text-right">
                                            <div class="checkbox text-nowrap">
                                                <label>
                                                    <input type="checkbox" id="cabecalho_usuario_frequencia_pdf"
                                                           checked>Imprimir cabeçalho
                                                </label>
                                            </div>
                                            <div class="checkbox text-nowrap">
                                                <label>
                                                    <input type="checkbox" id="horarios_reais_frequencia_pdf">Usar
                                                    horários reais
                                                </label>
                                            </div>
                                        </div>-->
                                    </div>
                                    <div class="row" style="margin: 0 2px;">
                                        <!--<div class="col col-sm-3">
                                            <button id="email_medicao" type="button" class="btn btn-warning btn-sm"
                                                    onclick="enviarEmailMedicao();"
                                                    title="Enviar medição para aprovação">
                                                <i class="glyphicon glyphicon-envelope"></i> Enviar medição para
                                                aprovação
                                            </button>
                                        </div>-->
                                        <!--<div class="col col-sm-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="toggle-vis" value="1" checked> Mostrar
                                                entradas/saídas programadas
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="toggle-vis" value="2" checked> Mostrar
                                                entradas/saídas reais
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" class="toggle-vis" value="3"> Mostrar diferencial
                                                de horas
                                            </label>
                                        </div>-->
                                    </div>
                                    <br>
                                    <div class="row" style="margin: 0 10px;">
                                        <div id="legenda" class="col col-sm-12 collapse">
                                            <br>
                                            <p>FR - Feriado | EF - Emenda de Feriado | RE -
                                                Recesso | EE - Evento Extra | HE - Horas de Estudo | SL - Sábado Letivo
                                                | SB - Sábado | DG - Domingo</p>
                                        </div>
                                    </div>
                                </form>
                                <div class="table-responsive">
                                    <table id="table_frequencias"
                                           class="table table-hover table-condensed table-bordered" cellspacing="0"
                                           width="100%" style="border-radius: 0 !important;">
                                        <thead>
                                        <tr>
                                            <th rowspan="3">Dia</th>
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
                                            <th>Prog.</th>
                                            <th>Real</th>
                                            <th>Dif.</th>
                                            <th>Prog.</th>
                                            <th>Real</th>
                                            <th>Dif.</th>
                                            <th>Prog.</th>
                                            <th>Real</th>
                                            <th>Dif.</th>
                                            <th>Prog.</th>
                                            <th>Real</th>
                                            <th>Dif.</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div role="tabpane" class="tab-pane" id="livro_ata">
                                <br>
                                <form id="filtro_livro_ata" autocomplete="off">
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-6">
                                            <label style="font-size:14px;">Cliente</label>
                                            <select name="diretoria" class="form-control input-sm"
                                                    onchange="table_livro_ata.ajax.reload();">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                        <div class="col col-sm-6">
                                            <label style="font-size:14px;">Escola</label>
                                            <select name="escola" class="form-control input-sm"
                                                    onchange="table_livro_ata.ajax.reload();">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-2">
                                            <label>Data início *</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_inicio" placeholder="dd/mm/aaaa"
                                                   value="<?= $data_inicio ?>"
                                                   onchange="table_livro_ata.ajax.reload();">
                                        </div>
                                        <div class="col col-sm-2">
                                            <label>Data término *</label>
                                            <input type="text" class="form-control text-center input-sm data"
                                                   name="data_termino" placeholder="dd/mm/aaaa"
                                                   value="<?= $data_termino ?>"
                                                   onchange="table_livro_ata.ajax.reload();">
                                        </div>
                                        <div class="col col-sm-2 col-sm-offset-1">
                                            <label>Período *</label>
                                            <?= form_dropdown('periodo', $periodos, '', 'class="form-control input-sm"') ?>
                                        </div>
                                        <div class="col col-sm-1" style="padding-left: 0;">
                                            <label>&nbsp;</label>
                                            <button type="button" class="btn btn-sm btn-info"
                                                    onclick="addLivroAta();">
                                                <i class="fa fa-plus"></i> Cadastrar nova ATA
                                            </button>
                                        </div>
                                    </div>
                                    <div class="row" style="margin: 0 2px;">
                                        <div class="col col-sm-12">
                                            <br>
                                            <h5 style="color: #f00;"><strong>Obs.: É obrigatório o preenchimento de uma
                                                    ata por aluno a cada semana. A ata deve ser preenchida entre a
                                                    sexta-feira e segunda-feira da semana seguinte, devendo comtemplar
                                                    informações dos dias da semana anterior.</strong>
                                            </h5>
                                        </div>
                                    </div>
                                </form>
                                <div class="table-responsive">
                                    <table id="table_livro_ata"
                                           class="table table-hover table-condensed table-bordered" cellspacing="0"
                                           width="100%" style="border-radius: 0 !important;">
                                        <thead>
                                        <tr>
                                            <th>Data</th>
                                            <th>Início período</th>
                                            <th>Término período</th>
                                            <th>Aluno(s)</th>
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
                            </div>

                            <div role="tabpane" class="tab-pane" id="notas_fiscais">
                                <br>
                                <div class="row">
                                    <div class="col col-sm-2" style="margin-left: 10px;">
                                        <a class="btn btn-default" data-toggle="collapse" href="#instrucoes"
                                           aria-expanded="false" aria-controls="instrucoes">
                                            Ver instruções
                                        </a>
                                    </div>
                                </div>
                                <div id="instrucoes" class="row collapse">
                                    <div class="col col-xs-12 col-md-4" style="margin-left: 10px; margin-right: 10px;">
                                        <div class="text-primary">
                                            <h4 style="font-weight: 600;">Utilize o botão azul do
                                                lado direito da tela para:</h4>
                                            <p style="margin: 0; font-size: 14px;">
                                                <strong>a)</strong> Aceitar ou rejeitar o valor de sua nota;</p>
                                            <p style="margin: 0; font-size: 14px;">
                                                <strong>b)</strong> Informar alguns dados de sua nota;
                                            </p>
                                            <p style="margin: 0; font-size: 14px;">
                                                <strong>c)</strong> Enviar a sua nota à ANGEL.
                                            </p>
                                        </div>
                                        <br>
                                        <div class="text-success">
                                            <h4 style="font-weight: 600;">Utilize o botão verde
                                                abaixo para:</h4>
                                            <p style="margin: 0; font-size: 14px;">
                                                <strong>a)</strong> Enviar uma nota fiscal carta de correção;</p>
                                            <p style="margin: 0; font-size: 14px;">
                                                <strong>b)</strong> Enviar uma segunda ou terceira nota;</p>
                                            <p style="margin: 0; font-size: 14px;">
                                                <strong>Obs.:</strong> Máximo duas notas complementares.
                                            </p>
                                        </div>
                                    </div>
                                    <div class="col col-xs-12 col-md-7 text-primary"
                                         style="margin-left: 10px; margin-right: 10px;">
                                        <h4 style="font-weight: 600;">Dados da ANGEL (TOMADOR):</h4>
                                        <p style="margin: 0; font-size: 14px;">
                                            <strong>Associação Amigos Metroviários dos Excepcionais – Ame<br>
                                                Endereço: Rua Serra de Botucatu, 1197 - Tatuapé, São Paulo - SP,
                                                03317-001<br>
                                                CNPJ da ANGEL: 64.917.818/0001-56</strong></p>
                                        <br>
                                        <h4 style="font-weight: 600;">IMPORTANTE - INFORMAÇÕES QUE
                                            DEVEM CONSTAR NA DESCRIÇÃO DA NOTA FISCAL:</h4>
                                        <p style="margin: 0; font-size: 14px;">
                                            <strong>Serviços prestados referentes ao mês de</strong> Mês/Ano
                                        </p>
                                        <p style="margin: 0; font-size: 14px;">
                                            <strong>Dados Bancários</strong>
                                        </p>
                                        <p style="margin: 0; font-size: 14px;">
                                            <strong>Banco:</strong> Nome do seu banco
                                            &emsp;
                                            <strong>Agência:</strong> Número da sua agência
                                            &emsp;
                                            <strong>Conta corrente:</strong> Número da sua conta
                                        </p>
                                        <p style="margin: 0; font-size: 14px;">
                                            <strong>Tipo de conta:</strong> Tipo da sua conta (Jurídico ou Pessoa
                                            Física)
                                        </p>
                                        <p style="margin: 0; font-size: 14px;">
                                            <strong>CPF:</strong> número do seu CPF
                                            &emsp;
                                            <strong>Centro de Custos: 507010001</strong>
                                        </p>

                                    </div>
                                </div>
                                <hr>
                                <div class="col col-sm-12">
                                    <button class="btn btn-success btn-sm" onclick="addNotaFiscal();"><i
                                                class="fa fa-plus"></i> Nota fiscal complementar
                                    </button>
                                </div>
                                <table id="table_notas_fiscais"
                                       class="table table-hover table-condensed table-bordered"
                                       style=" width: 100%; border-radius: 0 !important;">
                                    <thead>
                                    <tr>
                                        <th>Mês</th>
                                        <th>Valor a receber (R$)</th>
                                        <th>N&ordm; nota</th>
                                        <th nowrap>Data emissão</th>
                                        <th>Código de Verificação/Validação</th>
                                        <th>Status</th>
                                        <th>Ação</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpane" class="tab-pane" id="manual">
                                <br>
                                <h5>&emsp;Em manutenção.</h5>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <div id="modal_apontamento_horas" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title">Apontamento de horas </h4>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_apontamento_horas" class="form-horizontal">
                            <input type="hidden" name="mes" value="">
                            <input type="hidden" name="semestre" value="">
                            <input type="hidden" name="ano" value="">
                            <!--<div class="row form-group">
                                <label class="control-label col col-sm-3">Mês/ano</label>
                                <div class="col col-xs-4 col-sm-2 col-xs-offset-1">
                                    <p id="apontamento_horas_mes_ano" class="form-control-static"></p>
                                </div>
                            </div>-->
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Dia</label>
                                <div class="col-sm-2">
                                    <select name="dia" class="form-control">
                                        <option value="">...</option>
                                    </select>
                                </div>
                                <div id="apontamento_horas_hora_evento">
                                    <label class="control-label col col-sm-2">Hora *</label>
                                    <div class="col-sm-3" id="hora_evento">
                                        <input type="text" name="hora" placeholder="hh:mm"
                                               class="form-control text-center hora">
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Tipo de evento</label>
                                <div class="col col-sm-5">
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
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Período</label>
                                <div class="col col-sm-3">
                                    <select name="periodo" class="form-control">
                                        <option value="1">Manhã</option>
                                        <option value="2">Tarde</option>
                                        <option value="3">Noite</option>
                                    </select>
                                </div>
                                <div id="apontamento_horas_qtde_horas">
                                    <label class="control-label col col-sm-2 text-nowrap">Qtde. horas</label>
                                    <div class="col-sm-3" id="qtde_horas">
                                        <input type="text" name="qtde_horas" class="form-control text-center hora"
                                               placeholder="hh:mm">
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Cliente</label>
                                <div class="col col-sm-8">
                                    <select name="id_diretoria" class="form-control" onchange="filtrarEscola();">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Escola</label>
                                <div class="col col-sm-8">
                                    <select name="id_escola" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row form-group" id="apontamento_horas_evento_extra">
                                <label class="control-label col col-sm-3 text-nowrap">Entrada (EE/HE/SL)</label>
                                <div class="col col-sm-3">
                                    <input type="text" name="horario_entrada" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <label class="control-label col col-sm-2 text-nowrap">Saída (EE/HE/SL)</label>
                                <div class="col col-sm-3">
                                    <input type="text" name="horario_saida" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-3">Justificativa</label>
                                <div class="col col-sm-8">
                                    <textarea name="justificativa" class="form-control unchanged" rows="2"></textarea>
                                </div>
                            </div>
                            <div class="row form-group" id="apontamento_horas_observacoes">
                                <label class="control-label col col-sm-3">Observações</label>
                                <div class="col col-sm-8">
                                    <textarea name="observacoes" class="form-control unchanged" rows="2"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveApontamentoHoras"
                                onclick="saveApontamentoHoras();">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
                        <h3 class="modal-title">Editar medição</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_medicao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><strong>Colaborador(a):</strong></label>
                                <div class="col-sm-5">
                                    <p class="form-control-static"></p>
                                </div>
                                <label class="col-sm-1 control-label">Data</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_evento" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><h4>Manhã</h4></label>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada programada</label>
                                    <input type="text" name="horario_entrada_1" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada real</label>
                                    <input type="text" name="horario_entrada_real_1"
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Status entrada</label>
                                    <?= form_dropdown('status_entrada_1', $status_medicao, '', 'class="form-control"') ?>
                                </div>
                                <div class="col-sm-4 text-right">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-danger btnLimparPeriodoMedicao"
                                            id="btnLimparPeriodoMedicao1" onclick="limparPeriodoMedicao(1);">
                                        Limpar período
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-2 col-sm-offset-2">
                                    <label class="control-label">Saída programada</label>
                                    <input type="text" name="horario_saida_1" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída real</label>
                                    <input type="text" name="horario_saida_real_1" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Status saída</label>
                                    <?= form_dropdown('status_saida_1', $status_medicao, '', 'class="form-control"') ?>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><h4>Tarde</h4></label>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada programada</label>
                                    <input type="text" name="horario_entrada_2" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada real</label>
                                    <input type="text" name="horario_entrada_real_2"
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Status entrada</label>
                                    <?= form_dropdown('status_entrada_2', $status_medicao, '', 'class="form-control"') ?>
                                </div>
                                <div class="col-sm-4 text-right">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-danger btnLimparPeriodoMedicao"
                                            id="btnLimparPeriodoMedicao2" onclick="limparPeriodoMedicao(2);">
                                        Limpar período
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-2 col-sm-offset-2">
                                    <label class="control-label">Saída programada</label>
                                    <input type="text" name="horario_saida_2" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída real</label>
                                    <input type="text" name="horario_saida_real_2" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Status saída</label>
                                    <?= form_dropdown('status_saida_2', $status_medicao, '', 'class="form-control"') ?>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <label class="col-sm-2 control-label"><h4>Noite</h4></label>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada programada</label>
                                    <input type="text" name="horario_entrada_3" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Entrada real</label>
                                    <input type="text" name="horario_entrada_real_3"
                                           class="form-control text-center hora" placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Status entrada</label>
                                    <?= form_dropdown('status_entrada_3', $status_medicao, '', 'class="form-control"') ?>
                                </div>
                                <div class="col-sm-4 text-right">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-danger btnLimparPeriodoMedicao"
                                            id="btnLimparPeriodoMedicao3" onclick="limparPeriodoMedicao(3);">
                                        Limpar período
                                    </button>
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-sm-2 col-sm-offset-2">
                                    <label class="control-label">Saída programada</label>
                                    <input type="text" name="horario_saida_3" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Saída real</label>
                                    <input type="text" name="horario_saida_real_3" class="form-control text-center hora"
                                           placeholder="hh:mm">
                                </div>
                                <div class="col-sm-2">
                                    <label class="control-label">Status saída</label>
                                    <?= form_dropdown('status_saida_3', $status_medicao, '', 'class="form-control"') ?>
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
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <div id="modal_delete_medicao" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-sm" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Excluir medição</h3>
                    </div>
                    <div class="modal-body">
                        <form action="#" id="form_delete_medicao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label class="control-label"><strong>Colaborador(a):</strong></label>
                                    <p id="nome_delete_medicao" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <label class="control-label"><strong>Data:</strong></label>
                                    <p id="data_evento_delete_medicao" class="form-control-static"></p>
                                </div>
                            </div>
                            <hr style="margin: 0 10px;">
                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <label class="control-label">Selecione período a excluir</label>
                                    <select name="periodo_exclusao" class="form-control">
                                        <option value="">Todos</option>
                                        <option value="1">Manhã</option>
                                        <option value="2">Tarde</option>
                                        <option value="3">Noite</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row form-group">
                                <div class="col-sm-12">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" name="manter_apontamento" value="1"> Manter
                                            apontamento de frequência
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" onclick="deleteMedicao();">Excluir
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <div id="modal_livro_ata" class="modal fade" tabindex="-1" role="dialog">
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
                                    <input type="text" name="data" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa" onchange="preencherLivroAta();" readonly>
                                </div>
                                <label class="col col-sm-1 control-label"><strong>Período</strong></label>
                                <div class="col col-sm-2">
                                    <select name="periodo" class="form-control filtro"
                                            onchange="preencherLivroAta();">
                                        <option value="">selecione...</option>
                                        <option value="1">Manhã</option>
                                        <option value="2">Tarde</option>
                                        <option value="3">Noite</option>
                                    </select>
                                </div>
                            </div>
                            <hr>
                            <div class="form-group">
                                <label class="col col-sm-3 control-label"><strong>Início período ATA *</strong></label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_inicio_periodo" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                                <label class="col col-sm-3 control-label"><strong>Término período ATA *</strong></label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_termino_periodo" class="form-control text-center data"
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
                                <label class="col-sm-3 control-label"><strong>Cliente</strong></label>
                                <div class="col-sm-8">
                                    <select name="id_diretoria" class="form-control">
                                        <option name="">selecione...</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Escola</strong></label>
                                <div class="col-sm-8">
                                    <input type="text" name="escola" class="form-control">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 control-label"><strong>Atividades realizadas *</strong></label>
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
                        <button type="button" onclick="saveLivroAta();" id="btnSaveLivroATA" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <div id="modal_nota_fiscal" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar nota fiscal</h3>
                    </div>
                    <div class="modal-body">
                        <div class="row text-primary">
                            <div class="col-sm-10 col-sm-offset-1">
                                <h4 style="text-indent: -6rem; font-weight: 600;">Instruções:</h4>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 1 -</strong> Verificar se você concorda com o valor a ser pago. Caso
                                    afirmativo mude o campo "Status" para "Eu concordo..." e siga para o passo 2. Caso
                                    não concorde mude o "Satus" para não concordo e entre em contato com sua
                                    supervisora;</p>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 2 -</strong> Emita nota fiscal com o valor informado;</p>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 3 -</strong> Preencha os campos Nº Nota, Data Emissão, Código de
                                    verificação com dados extraidos da nota fiscal;</p>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 4 -</strong> Utilizar o campo "Selecionar arquivo" para selecionar o
                                    arquivo da nota fiscal a ser enviada a ANGEL;</p>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 5 -</strong> Uma vez preenchido todos os campos e selecionado o
                                    arquivo da nota, acione o botão "Salvar'.
                                </p>
                            </div>
                        </div>
                        <hr>
                        <form action="#" id="form_nota_fiscal" class="form-horizontal">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="id_mes" value="">
                            <input type="hidden" name="id_alocacao" value="">
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">N&ordm; nota fiscal</label>
                                <div class="col col-sm-5">
                                    <input type="text" name="numero_nota_fiscal" class="form-control">
                                </div>
                                <label class="control-label col col-sm-2">Data emissão da nota fiscal</label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_emissao" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">Código de Verificação/Validação</label>
                                <div class="col col-sm-4">
                                    <input type="text" name="codigo_alfa" class="form-control">
                                </div>
                                <label class="control-label col col-sm-1">Status</label>
                                <div class="col col-sm-4">
                                    <select name="status" class="form-control">
                                        <option value="">Validar valor</option>
                                        <option value="1">Eu concordo com o valor a ser pago</option>
                                        <option value="2">Eu não concordo com o valor a ser pago</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">Arquivo nota fiscal</label>
                                <div class="col col-sm-9">
                                    <div id="arquivo_nota_fiscal" class="fileinput input-group"
                                         data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput">
                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                            <span class="fileinput-filename"></span>
                                        </div>
                                        <div class="input-group-addon btn btn-default btn-file">
                                            <span class="fileinput-new">Selecionar arquivo</span>
                                            <span class="fileinput-exists">Alterar</span>
                                            <input type="file" name="arquivo_nota_fiscal" accept=".pdf"/>
                                        </div>
                                        <a href="#" data-dismiss="fileinput"
                                           class="input-group-addon btn btn-default fileinput-exists">Remover</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">Mês competência</label>
                                <div class="col col-sm-2">
                                    <select name="mes_competencia" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <label class="control-label col col-sm-2">Data/hora atual</label>
                                <div class="col col-sm-3">
                                    <input type="text" name="data_criacao" class="form-control text-center data_hora"
                                           placeholder="dd/mm/aaaa hh:mm">
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="brnSaveNotaFiscal"
                                onclick="saveNotaFiscal();">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <div id="modal_nota_fiscal_complementar" class="modal fade" tabindex="-1" role="dialog">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar nota fiscal complementar</h3>
                    </div>
                    <div class="modal-body">
                        <div class="row text-primary">
                            <div class="col-sm-10 col-sm-offset-1">
                                <h4 style="text-indent: -6rem; font-weight: 600;">Instruções:</h4>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 1 -</strong> Preencha os campos Nº Nota, Data Emissão, Código de
                                    verificação com dados extraidos da nota fiscal;</p>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 2 -</strong> Utilizar o campo "Selecionar arquivo" para selecionar o
                                    arquivo da nota fiscal a ser enviada a ANGEL;</p>
                                <p style="margin: 0; text-indent: -6rem; font-size: 14px;">
                                    <strong>Passo 3 -</strong> Uma vez preenchido todos os campos e selecionado o
                                    arquivo da nota, acione o botão "Salvar'.
                                </p>
                            </div>
                        </div>
                        <hr>
                        <form action="#" id="form_nota_fiscal_complementar" class="form-horizontal">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="id_mes" value="">
                            <input type="hidden" name="id_alocacao" value="">
                            <input type="hidden" name="indice_complementar" value="">
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">N&ordm; nota fiscal complementar</label>
                                <div class="col col-sm-5">
                                    <input type="text" name="numero_nota_fiscal" class="form-control">
                                </div>
                                <label class="control-label col col-sm-2">Data emissão da nota fiscal</label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_emissao" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa">
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">Código de Verificação/Validação</label>
                                <div class="col col-sm-4">
                                    <input type="text" name="codigo_alfa" class="form-control">
                                </div>
                                <label class="control-label col col-sm-1">Status</label>
                                <div class="col col-sm-4">
                                    <select name="status" class="form-control">
                                        <option value="3">Carta de correção</option>
                                        <option value="4">Nota complementar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">Arquivo nota fiscal</label>
                                <div class="col col-sm-9">
                                    <div id="arquivo_nota_fiscal_complementar" class="fileinput input-group"
                                         data-provides="fileinput">
                                        <div class="form-control" data-trigger="fileinput">
                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                            <span class="fileinput-filename"></span>
                                        </div>
                                        <div class="input-group-addon btn btn-default btn-file">
                                            <span class="fileinput-new">Selecionar arquivo</span>
                                            <span class="fileinput-exists">Alterar</span>
                                            <input type="file" name="arquivo_nota_fiscal" accept=".pdf"/>
                                        </div>
                                        <a href="#" data-dismiss="fileinput"
                                           class="input-group-addon btn btn-default fileinput-exists">Remover</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row form-group">
                                <label class="control-label col col-sm-2">Mês competência</label>
                                <div class="col col-sm-2">
                                    <select name="mes_competencia" class="form-control">
                                        <option value="">selecione...</option>
                                    </select>
                                </div>
                                <!--<label class="control-label col col-sm-1">Valor a receber</label>
                                <div class="col col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" class="form-control valor" name="valor_total">
                                    </div>
                                </div>-->
                                <label class="control-label col col-sm-1">Data atual</label>
                                <div class="col col-sm-2">
                                    <input type="text" name="data_criacao" class="form-control text-center data"
                                           placeholder="dd/mm/aaaa" readonly>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="btnSaveNotaFiscalComplementar"
                                onclick="saveNotaFiscalComplementar();">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css"); ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Operacional EI';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js"); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.fixedColumns.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.rowGroup.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment-with-locales.min.js'); ?>"></script>

<script>

    var table_frequencias, table_livro_ata, table_notas_fiscais;
    var tabs = 3;
    var tabs_max = 3;

    var data_mes_atual = moment().locale('pt-br');
    var semestre = data_mes_atual.month() > 6 ? 2 : 1;

    $('.tags').tagsInput({
        'width': 'auto',
        'defaultText': 'Telefone',
        'placeholderColor': '#999',
        'delimiter': '/'
    });
    $('.data').mask('00/00/0000');
    $('.data_hora').mask('00/00/0000 00:00');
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
            var status = $('#form [name="status"]:checked').val();
            var mask = '00:00';
            if (status.indexOf(['FA', 'PV', 'AT', 'SA', 'AN', 'EE', 'HE', 'SL']) >= 0) {
                var mask = '-00:00';
            }
            $('.desconto').mask(mask, options);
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

        table_frequencias = $('#table_frequencias').DataTable({
            'info': false,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 100,
            'lengthChange': false,
            'ajax': {
                'url': '<?= site_url('ei/medicao_livro_ata/ajax_list_medicao') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.mes = data_mes_atual.format('MM');
                    d.semestre = semestre;
                    d.ano = data_mes_atual.format('YYYY');
                    d.filtro = $('#filtro_frequencias').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#filtro_frequencias [name="diretoria"]').html($(json.diretorias).html());
                    $('#filtro_frequencias [name="escola"]').html($(json.escolas).html());
                    $('#form_apontamento_horas [name="dia"]').html($(json.dias).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18]
                },
                {
                    'width': '33%',
                    'targets': [19, 20, 21]
                },
                {
                    'visible': false,
                    'targets': [1, 3, 4, 6, 7, 9, 10, 12, 13, 15, 16, 18]
                },
                {
                    'orderable': false,
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16, 17, 18]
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
                    'targets': [3, 6, 9, 12, 15, 18]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [-1]
                }
            ],
            'drawCallback': function () {
                atualizarMesAno();
            }
        });

        table_livro_ata = $('#table_livro_ata').DataTable({
            'info': false,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 100,
            'lengthChange': false,
            'ajax': {
                'url': '<?= site_url('ei/medicao_livro_ata/ajax_list_livro_ata') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.mes = data_mes_atual.format('MM');
                    d.semestre = semestre;
                    d.ano = data_mes_atual.format('YYYY');
                    d.filtro = $('#filtro_livro_ata').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#filtro_livro_ata [name="diretoria"]').html($(json.diretorias).html());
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
                    'targets': [3, 4, 5, 6, 7, 8]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [-1]
                }
            ],
            'drawCallback': function () {
                atualizarMesAno();
            }
        });

        table_notas_fiscais = $('#table_notas_fiscais').DataTable({
            'info': false,
            'searching': false,
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 100,
            'lengthChange': false,
            'ajax': {
                'url': '<?= site_url('ei/medicao_livro_ata/ajax_list_notas_fiscais') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.mes = data_mes_atual.format('MM');
                    d.semestre = semestre;
                    d.ano = data_mes_atual.format('YYYY');
                    return d;
                }
                // 'dataSrc': function (json) {
                // $('#filtro_notas_fiscais [name="escola"]').html($(json.escolas).html());
                // return json.data;
                // }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'searchable': false,
                    'targets': [3]
                },
                {
                    'width': '25%',
                    'targets': [1, 2, 4, 5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ],
            'drawCallback': function () {
                atualizarMesAno();
            }
        });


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

        $('input.toggle-sub').on('change', function (e) {
            ocultar_substitutos($(this).val());
        });

        atualizarSemestre();
    });

    $('.iniciar_os').on('change', function () {
        $('.iniciar_os').prop('checked', false);
        $(this).prop('checked', true);
        $('#form_os [name="ordem_servico"]').prop('disabled', this.value === '1');
        $('#form_os .bootstrap-duallistbox-container').find('*').prop('disabled', this.value === '1');
    });

    $('#form [name="status"]').on('change', function () {
        $('.desconto').prop('disabled', this.value === 'PV' || this.value === 'FE' || this.value === 'EM' || this.value === 'RE');
        corrigirDesconto(this);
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
            'url': '<?= site_url('ei/apontamento/atualizar_substituto') ?>',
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

    $('#id_visita').on('change', function () {
        editVisita(this.value);
    });

    $('#modal_unidade_visitada input').on('change', function () {
        relatorioUnidadeVisitada();
    });

    $('#form_apontamento_horas [name="tipo_evento"]').on('change', function () {
        if ((['E', 'S', 'FE', 'EM', 'RE']).includes(this.value)) {
            $('#apontamento_horas_qtde_horas').hide();
            $('#apontamento_horas_evento_extra').hide();
            $('#apontamento_horas_observacoes').hide();
            if ((['FE', 'EM', 'RE']).includes(this.value)) {
                $('#apontamento_horas_hora_evento').hide();
            } else {
                $('#apontamento_horas_hora_evento').show();
            }
        } else {
            if (this.value === 'EE' || this.value === 'HE' || this.value === 'SL') {
                $('#apontamento_horas_hora_evento').hide();
                $('#apontamento_horas_observacoes').hide();
            } else {
                $('#apontamento_horas_hora_evento').hide();
                $('#apontamento_horas_observacoes').show();
            }
            $('#apontamento_horas_qtde_horas').show();
            $('#apontamento_horas_evento_extra').show();
        }
        // $('#form_apontamento_horas [name="qtde_horas"]').prop('disabled', this.value === 'E' || this.value === 'S');
        // $('#form_apontamento_horas [name="observacoes"]').prop('disabled', this.value !== 'S');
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
        var mes = $('#busca [name="mes"]').val();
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
        if (data_mes_atual.month() === 6 && semestre === 2) {
            semestre = 1;
        } else {
            data_mes_atual.subtract(1, 'month');
            semestre = data_mes_atual.month() > 6 ? 2 : 1;
        }
        setPeriodoLivroAta();
        reloadTable(true);
    }


    function mesSeguinte() {
        if ($('#mes_seguinte').hasClass('disabled')) {
            return false;
        }
        if (data_mes_atual.month() === 6 && semestre === 1) {
            semestre = 2;
        } else {
            data_mes_atual.add(1, 'month');
            semestre = data_mes_atual.month() > 6 ? 2 : 1;
        }
        setPeriodoLivroAta();
        reloadTable(true);
    }


    function setPeriodoLivroAta() {
        let ano = data_mes_atual.year();
        let mes = data_mes_atual.month();
        let periodo = moment().year(ano).month(mes).date(1);
        $('#filtro_livro_ata [name="data_inicio"]').val(periodo.format('DD/MM/YYYY'));
        periodo.add(1, 'month');
        periodo.subtract(1, 'day');
        $('#filtro_livro_ata [name="data_termino"]').val(periodo.format('DD/MM/YYYY'));
    }


    function filtrar() {
        var data_busca = {
            'year': $('#busca [name="ano"]').val(),
            'month': $('#busca [name="mes"]').val() - 1,
            'day': 1
        };
        var data_proximo_mes = moment(data_busca).add(1, 'month');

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
                $('#form_os_individual [name="ordem_servico"]').html($(json.ordem_servico).html());
                $('#form_os_individual [name="escola"]').html($(json.escola).html());
                $('#form_os_individual [name="aluno"]').html($(json.aluno).html());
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
                $('#form_os_individual [name="ordem_servico"]').html($(json.ordem_servico).html());
                $('#form_os_individual [name="escola"]').html($(json.escola).html());
                $('#form_os_individual [name="aluno"]').html($(json.aluno).html());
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
                    $('#form_os_individual [name="escola"]').html($(json.escola).html());
                    $('#form_os_individual [name="aluno"]').html($(json.aluno).html());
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
                    $('#form_os_individual [name="aluno"]').html($(json.aluno).html());
                }
            },
            'complete': function () {
                $('#form_os_individual select').prop('disabled', false);
            }
        });
    }


    function prepararExclusaoOs() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para limpar os semestre, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento/preparar_os_individual') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_edit_cuidador') ?>',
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

                $('#modal_cuidador').modal('show');
            }
        });
    }


    function editDisciplinaAluno(id_matriculado) {
        $('#form_disciplina_aluno')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_disciplina_aluno') ?>',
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


    function filtrarEscola() {
        let id_diretoria = $('#form_apontamento_horas [name="id_diretoria"]').val();
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/filtrar_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mes': $('#form_apontamento_horas [name="mes"]').val(),
                'ano': $('#form_apontamento_horas [name="ano"]').val(),
                'id_diretoria': id_diretoria
            },
            'beforeSend': function () {
                $('#form_apontamento_horas [name="id_diretoria"], #form_apontamento_horas [name="id_escola"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#form_apontamento_horas [name="id_escola"]').html($(json.escolas).html());
            },
            'complete': function () {
                $('#form_apontamento_horas [name="id_diretoria"], #form_apontamento_horas [name="id_escola"]').prop('disabled', false);
            }
        });
    }


    function filtrarCuidador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_filtrar_cuidador') ?>',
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


    function editEvento(id, date, periodo) {
        $('#form')[0].reset();
        $('#form [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id,
                'data': date,
                'periodo': periodo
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

                $('#modal_form').modal('show');
            }
        });
    }


    function editQtdeHoras(id_horario, mes, substituto = null) {
        $('#form_qtde_horas')[0].reset();
        $('#form_qtde_horas [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_qtde_horas') ?>',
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


    function editFaturamento(id_horario, mes, substituto) {
        $('#form_faturamento')[0].reset();
        $('#form_faturamento [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_faturamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes,
                'substituto': substituto
            },
            'success': function (json) {
                $('#form_faturamento [name="id"]').val(json.id);
                $('#form_faturamento [name="semestre"]').val(json.semestre);
                $('#form_faturamento [name="mes"]').val(json.mes);
                $('#form_faturamento [name="substituto"]').val(substituto);
                $('#form_faturamento [name="desconto"]').val(json.desconto);
                $('#form_faturamento [name="endosso"]').val(json.endosso);
                $('#form_faturamento [name="endosso_original"]').val(json.endosso_original);

                $('#modal_faturamento').modal('show');
            }
        });
    }


    function editDataRealTotalizacao(id_alocado, periodo, fechamento) {
        $('#form_data_real_totalizacao')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_data_real_totalizacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'periodo': periodo
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_data_real_totalizacao [name="semestre"]').val(json.semestre);
                    $('#form_data_real_totalizacao [name="id_alocado"]').val(id_alocado);
                    $('#form_data_real_totalizacao [name="periodo"]').val(periodo);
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


    function editDesalocacao(id_alocado, periodo) {
        $('#form_delete_alocados')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_desalocacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'periodo': periodo
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_delete_alocados [name="id_alocado"]').val(id_alocado);
                    $('#form_delete_alocados [name="periodo"]').val(periodo);
                    $('#desalocar_escola').text(json.escola);
                    if (json.alunos === null) {
                        $('#form_delete_alocados [name="tipo"][value="2"]').prop('disabled', true);
                        $('#desalocar_alunos').text('nenhum').parents('.radio').addClass('disabled');
                    } else {
                        $('#form_delete_alocados [name="tipo"][value="2"]').prop('disabled', false);
                        $('#desalocar_alunos').text(json.alunos + ' (' + json.periodo + ')').parents('.radio').removeClass('disabled');
                    }

                    $('#modal_delete_alocados').modal('show');
                }
            }
        });
    }


    function deleteAlocados() {
        if (confirm('Deseja desalocar o item selecionado?')) {
            $.ajax({
                'url': '<?= site_url('ei/apontamento/ajax_delete_alocados') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_edit_carga_horaria') ?>',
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
            url = '<?= site_url('ei/apontamento/ajax_add_carga_horaria') ?>';
        } else {
            url = '<?= site_url('ei/apontamento/ajax_update_carga_horaria') ?>';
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
                'url': '<?= site_url('ei/apontamento/ajax_delete_carga_horaria') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_edit_horario') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_edit_substituto') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_horario': id_horario,
                'mes': mes
            },
            'success': function (json) {
                $('#nome_sub').html(json.cuidador);
                $('#municipio_sub').html(json.municipio);
                $('#escola_sub').html(json.escola);
                $('#mes_ano_sub').html(json.mes_ano);
                $('#horario_semana_sub').html(json.horario_semana);

                $('#form_substituto [name="id"]').val(json.id);
                $('#form_substituto [name="mes"]').val(mes);
                $('#municipio_sub1').html($(json.municipio_sub1).html());
                $('#form_substituto [name="id_cuidador_sub1"]').html($(json.id_cuidador_sub1).html());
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


    function editTotalizacao(id_alocado, mes, periodo, substituto) {
        $('#form_totalizacao')[0].reset();
        $('#form_totalizacao [name="id"], #form [name="id_aloacao"]').val('');

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_totalizacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_alocado': id_alocado,
                'mes': mes,
                'periodo': periodo,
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
                $('#form_totalizacao [name="data_aprovacao"]').val(json.data_aprovacao);
                $('#form_totalizacao [name="data_impressao"]').val(json.data_impressao);
                $('#form_totalizacao [name="observacoes"]').val(json.observacoes);

                $('#planilha_faturamento').html(json.planilha_faturamento);

                $('#modal_totalizacao').modal('show');
            }
        });
    }


    function planilhaFaturamentoConsolidado() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/faturamento_consolidado') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_edit_ajuste_mensal') ?>',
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
        $('#form_pagamento_prestador [name="id"], #form [name="id_aloacao"]').val('');
        $('#btnSavePagamentoPrestador, #btnRecuperarPagamentoPrestador').prop('disabled', false);

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_pagamento_prestador') ?>',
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
                $('#form_pagamento_prestador [name="id_horario"]').val(id_horario);
                $('#form_pagamento_prestador [name="substituto"]').val(substituto);
                $('#form_pagamento_prestador [name="numero_nota_fiscal"]').val(json.numero_nota_fiscal);
                $('#form_pagamento_prestador [name="pagamento_proporcional"]').prop('checked', json.pagamento_proporcional > 0);
                $('#form_pagamento_prestador [name="data_liberacao_pagamento"]').val(json.data_liberacao_pagto);
                $('#form_pagamento_prestador [name="valor_extra_1"]').val(json.valor_extra_1);
                $('#form_pagamento_prestador [name="valor_extra_2"]').val(json.valor_extra_2);
                $('#form_pagamento_prestador [name="justificativa_1"]').val(json.justificativa_1);
                $('#form_pagamento_prestador [name="justificativa_2"]').val(json.justificativa_2);
                // $('#form_pagamento_prestador [name="horas_mensais_custo"]').val(json.horas_mensais_custo);
                $('#form_pagamento_prestador [name="data_inicio_contrato"]').val(json.data_inicio_contrato).trigger('change');
                $('#form_pagamento_prestador [name="data_termino_contrato"]').val(json.data_termino_contrato).trigger('change');
                // $('#horas_mensais_custo').text(json.horas_mensais_completa);
                // $('#form_pagamento_prestador [name="horas_mensais_custo"]').data('valor_total_custo', json.valor_total);

                $('#planilha_pagamento_prestador').html(json.planilha_pagamento_prestador);

                $('#modal_pagamento_prestador').modal('show');
            }
        });
    }


    function editControleMateriais(id_matriculado, col) {
        var date = table_controle_materiais.column(col).header().dataset.dia
        if (id_matriculado === undefined) {
            id_matriculado = '';
        }
        $('#form_controle_materiais')[0].reset();

        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_controle_materiais') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_visitas') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_unidade_visitada') ?>',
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

        $('#pdf_unidade_visitada').prop('href', "<?= site_url('ei/relatorios/pdf_unidade_visitada'); ?>" + search);
    }


    function editVisita(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_edit_visita') ?>',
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
            'url': '<?= site_url('ei/apontamento/atualizar_filtros_visitas') ?>',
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
            'url': '<?= site_url('ei/apontamento/adicionar_os_ndividual') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_eventos') ?>',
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


    function saveCuidador() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_save_cuidador') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_disciplina_aluno') ?>',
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
                'url': '<?= site_url('ei/apontamento/ajax_delete_eventos') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_qtde_horas') ?>',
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


    function saveFaturamento() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_save_faturamento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_faturamento').serialize(),
            'beforeSend': function () {
                $('#btnSaveFaturamento').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_faturamento').modal('hide');
                reloadTable();
            },
            'complete': function () {
                $('#btnSaveFaturamento').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveDataRealTotalizacao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_save_data_real_totalizacao') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_faturamento_consolidado') ?>',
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
            'url': '<?= site_url('ei/apontamento/faturamento_consolidado') ?>',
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
            'url': '<?= site_url('ei/apontamento/recuperar_faturamento_consolidado') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&supervisor_filtrado=' + id_supervisor,
            'beforeSend': function () {
                $('#btnRecuperarFaturamentoConsolidado').text('Recuperando e validando base...').attr('disabled', true);
                $('#form_faturamento_consolidado [name="id_supervisor"]').attr('disabled', true);
            },
            'success': function (json) {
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
            'url': '<?= site_url('ei/apontamento/ajax_save_horario') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_substituto') ?>',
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


    function saveTotalizacao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_save_totalizacao') ?>',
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


    function recuperarTotalizacao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_recuperar_totalizacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_totalizacao [name="id"]').val(),
                'id_alocado': $('#form_totalizacao [name="temp_id_alocado"]').val(),
                'mes': $('#form_totalizacao [name="mes"]').val(),
                'periodo': $('#form_totalizacao [name="temp_periodo"]').val(),
                'substituto': $('#form_totalizacao [name="substituto"]').val()
            },
            'beforeSend': function () {
                $('#btnRecuperarTotalizacao').text('Recuperando e validando base...').attr('disabled', true);
            },
            'success': function (json) {
                $('#form_totalizacao [name="data_aprovacao"]').val(json.data_aprovacao);
                $('#form_totalizacao [name="observacoes"]').val(json.observacoes);
                $('#planilha_faturamento').html(json.planilha_faturamento);
            },
            'complete': function () {
                $('#btnRecuperarTotalizacao').text('Recuperar e validar base').attr('disabled', false);
            }
        });
    }


    function saveAjusteMensal() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_save_ajuste_mensal') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_pagamento_prestador') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_recuperar_pagamento_prestador') ?>',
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
            },
            'complete': function () {
                $('#btnRecuperarPagamentoPrestador').text('Recuperar e validar base').attr('disabled', false);
                $('#btnUsoHorasFaturadas').text('Usar horas de faturamento').attr('disabled', false);
            }
        });
    }


    function recuperarHorasFaturadas() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/ajax_recuperar_pagamento_prestador') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_controle_materiais') ?>',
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
            url = '<?= site_url('ei/apontamento/ajaxAddVisita') ?>';
        } else {
            url = '<?= site_url('ei/apontamento/ajaxUpdateVisita') ?>';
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
                'url': '<?= site_url('ei/apontamento/ajaxDeleteVisita') ?>',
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
                'url': '<?= site_url('ei/apontamento/ajaxDeleteControleMateriais') ?>',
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
                'url': '<?= site_url('ei/apontamento/ajaxDeleteVisita') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajaxDelete') ?>',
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


    function fecharMes(id_alocado = '', periodo = '') {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para fechar o mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        if (id_alocado === '' && periodo === '') {
            if (!confirm('Deseja fechar o mês para todos os colaboradores?')) {
                return false;
            }
        }
        $.ajax({
            'url': '<?= site_url('ei/apontamento/fecharMes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo,
            'success': function (json) {
                reloadTable();
            }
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
            'url': '<?= site_url('ei/apontamento/fecharSemestre') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo,
            'success': function (json) {
                reloadTable();
            }
        });
    }


    function totalizarMes(id_alocado = '', periodo = '') {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' || $('#busca [name="supervisor"]').val() === '') {
            alert('Para totalizar o mês, ajuste os filtros de Departamento, Cliente e Supervisor.');
            return false;
        }
        if (id_alocado === '' && periodo === '') {
            if (!confirm('Deseja totalizar o mês para todos os colaboradores?')) {
                return false;
            }
        }
        $.ajax({
            'url': '<?= site_url('ei/apontamento/totalizarMes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize() + '&id_alocado=' + id_alocado + '&periodo=' + periodo,
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                }
                reloadTable();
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
                'url': '<?= site_url('ei/apontamento/recalcularIngresso') ?>',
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
                'url': '<?= site_url('ei/apontamento/recalcularRecesso') ?>',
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

        window.open('<?= site_url('ei/relatorios/pdf_mapa_carregamento'); ?>/q?' + $('#busca').serialize(), '_blank');
    }


    function medicao() {
        if ($('#busca [name="mes"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Mês e Ano.');
            return false;
        }

        var q = new Array();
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


    function imprimirMapaVisitacaoMacro() {
        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());

        window.open('<?= site_url('ei/relatorios/pdf_mapa_visitacao_macro'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirMapaVisitacaoTabular() {
        var q = new Array();
        q.push("depto=" + $('#busca [name="depto"]').val());
        q.push("diretoria=" + $('#busca [name="diretoria"]').val());
        q.push("supervisor=" + $('#busca [name="supervisor"]').val());
        q.push("mes=" + $('#busca [name="mes"]').val());
        q.push("ano=" + $('#busca [name="ano"]').val());
        q.push("semestre=" + $('#busca [name="semestre"]:checked').val());

        window.open('<?= site_url('ei/relatorios/pdf_mapa_visitacao_tabular'); ?>/q?' + q.join('&'), '_blank');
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

        window.open('<?= site_url('ei/relatorios/pdf_banco_horas'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirUsuarioFrequencias() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        var q = new Array();
        q.push("depto=" + depto);
        q.push("diretoria=" + diretoria);
        q.push("supervisor=" + supervisor);
        q.push("mes=" + data_mes_atual.format('MM'));
        q.push("ano=" + data_mes_atual.format('YYYY'));
        q.push("semestre=" + semestre);
        q.push("profissional=" + '<?= $this->session->userdata('id') ?>');
        q.push("escola=" + $('#filtro_frequencias [name="escola"]').val());
        q.push("data_atual=" + $('#filtro_frequencias [name="data_atual"]').val());
        if ($('#cabecalho_usuario_frequencia_pdf').is(':checked')) {
            q.push('cabecalho=1');
        }
        if ($('#horarios_reais_frequencia_pdf').is(':checked')) {
            q.push('horarios_reais=1');
        }

        window.open('<?= site_url('ei/relatorios/usuarios_frequencias'); ?>/q?' + q.join('&'), '_blank');
    }


    function imprimirUsuarioFrequencias2() {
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
        q.push("profissional=" + $('#filtro_frequencias [name="profissional"]').val());
        q.push("escola=" + $('#filtro_frequencias [name="escola"]').val());
        q.push("data_inicio=" + $('#filtro_frequencias [name="data_inicio"]').val());
        q.push("data_termino=" + $('#filtro_frequencias [name="data_termino"]').val());
        if ($('#cabecalho_usuario_frequencia_pdf').is(':checked')) {
            q.push('cabecalho=1');
        }

        window.open('<?= site_url('ei/relatorios/pdf_usuario_frequencias'); ?>/q?' + q.join('&'), '_blank');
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

        window.open('<?= site_url('ei/relatorios/pdf_livro_ata'); ?>/q?' + q.join('&'), '_blank');
    }


    function reloadTable(reset = false) {
        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();
        $('#mes_ano').append('&ensp;(Processando - Aguarde...)');
        table_frequencias.ajax.reload(null, reset);
        table_livro_ata.ajax.reload(null, reset);
        table_notas_fiscais.ajax.reload(null, reset);
    }


    function atualizarMesAno() {
        tabs = tabs - 1;
        if (tabs === 0) {
            $('#mes_ano').html(data_mes_atual.format('MMMM') + ' ' + data_mes_atual.format('YYYY'));
            tabs = tabs_max;
            $('#mes_anterior, #mes_seguinte').prop('disabled', false);
        }
    }


    function iniciarMapaVisitacao2() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento/iniciarMapaVisitacao2') ?>',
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
            'url': '<?= site_url('ei/apontamento/limparMapaVisitacao2') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_edit_frequencia') ?>',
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
            'url': '<?= site_url('ei/apontamento/ajax_save_frequencia') ?>',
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


    function addNotaFiscal() {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/ajax_new_nota_fiscal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mes': data_mes_atual.format('MM'),
                'semestre': semestre,
                'ano': data_mes_atual.format('YYYY')
            },
            'beforeSend': function () {
                $('#form_nota_fiscal_complementar')[0].reset();
                $('#form_nota_fiscal_complementar [name="id"], #form_nota_fiscal_complementar [name="mes"]').val('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_nota_fiscal_complementar [name="id_mes"]').val(json.id_mes);
                $('#form_nota_fiscal_complementar [name="id"]').val(json.id);
                $('#form_nota_fiscal_complementar [name="id_alocacao"]').val(json.id_alocacao);
                $('#form_nota_fiscal_complementar [name="indice_complementar"]').val(json.indice_complementar);
                $('#form_nota_fiscal_complementar [name="data_criacao"]').val(data_mes_atual.format('DD/MM/YYYY hh:mm'));

                $('#arquivo_nota_fiscal_complementar').removeClass('fileinput-exists').addClass('fileinput-new')
                    .fileinput({'name': 'arquivo_nota_fiscal'}).find('[type="hidden"]').val('');
                $('#arquivo_nota_fiscal_complementar .fileinput-filename').html('');

                $('#form_nota_fiscal_complementar [name="mes_competencia"]').html($(json.meses_competencia).html());

                $('#modal_nota_fiscal_complementar').modal('show');
            }
        });
    }


    function editNotaFiscal(id, mes) {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/ajax_edit_nota_fiscal') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': id,
                'mes': mes,
            },
            'beforeSend': function () {
                $('#form_nota_fiscal')[0].reset();
                $('#form_nota_fiscal [name="id"], #form_nota_fiscal [name="mes"]').val('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form_nota_fiscal input[name="' + key + '"]').prop('type') !== 'file') {
                        $('#form_nota_fiscal [name="' + key + '"]').val(value);
                    }
                });

                if (json.arquivo_nota_fiscal) {
                    $('#arquivo_nota_fiscal').removeClass('fileinput-new').addClass('fileinput-exists')
                        .fileinput({'name': 'arquivo_nota_fiscal'}).find('[type="hidden"]').val(json.arquivo_nota_fiscal);
                    $('#arquivo_nota_fiscal .fileinput-filename').html(json.arquivo_nota_fiscal);
                } else {
                    $('#arquivo_nota_fiscal').removeClass('fileinput-exists').addClass('fileinput-new')
                        .fileinput({'name': 'arquivo_nota_fiscal'}).find('[type="hidden"]').val('');
                    $('#arquivo_nota_fiscal .fileinput-filename').html('');
                }

                $('#form_nota_fiscal [name="mes_competencia"]').html($(json.meses_competencia).html());

                $('#modal_nota_fiscal').modal('show');
            }
        });
    }


    function saveNotaFiscal() {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/ajax_update_nota_fiscal'); ?>',
            'type': 'POST',
            'data': new FormData($('#form_nota_fiscal')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveNotaFiscal').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_nota_fiscal').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveNotaFiscal').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveNotaFiscalComplementar() {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/ajax_add_nota_fiscal_complementar'); ?>',
            'type': 'POST',
            'data': new FormData($('#form_nota_fiscal_complementar')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveNotaFiscalComplementar').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_nota_fiscal_complementar').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveNotaFiscalComplementar').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteNotaFiscal(id, id_mes) {
        if (confirm('Deseja remover a nota fiscal?')) {
            $.ajax({
                'url': '<?= site_url('ei/medicao_livro_ata/remover_nota_fiscal') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': id,
                    'id_mes': id_mes,
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_notas_fiscais.ajax.reload(null, reset);
                    }
                }
            });
        }
    }


    function enviarEmailMedicao() {
        if ($('#busca [name="depto"]').val() === '' || $('#busca [name="diretoria"]').val() === '' ||
            $('#busca [name="supervisor"]').val() === '' || $('#busca [name="ano"]').val() === '') {
            alert('Para gerar o relatório, ajuste os filtros de Departamento, Diretoria, Supervisor, Mês e Ano.');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('ei/apontamento/emailMedicao') ?>',
            'type': 'GET',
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


    function addApontamentoHoras() {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/novo_apontamento_horas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'ano': data_mes_atual.format('YYYY'),
                'semestre': semestre
            },
            'beforeSend': function () {
                $('#form_apontamento_horas')[0].reset();
                $('#form_apontamento_horas input[type="hidden"]').val('');
                $('#form_apontamento_horas [name="tipo_evento"]').trigger('change');
                $('#form_apontamento_horas [name="mes"]').val(data_mes_atual.format('MM'));
                $('#form_apontamento_horas [name="semestre"]').val(semestre);
                $('#form_apontamento_horas [name="ano"]').val(data_mes_atual.format('YYYY'));
                $('#modal_apontamento_horas .modal-title').html('Apontamento ' + data_mes_atual.format('MMMM') + '/' + data_mes_atual.format('YYYY'));
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                $('.combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_apontamento_horas [name="id_diretoria"]').html(json.diretorias);
                    $('#form_apontamento_horas [name="id_escola"]').html(json.escolas);
                    $('#modal_apontamento_horas').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error preparing new data');
            }
        });
    }


    function saveApontamentoHoras() {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/add_apontamento_horas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_apontamento_horas').serialize(),
            'beforeSend': function () {
                $('#btnSaveApontamentoHoras').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_apontamento_horas').modal('hide');
                    reloadTable();
                }
            },
            'complete': function () {
                $('#btnSaveApontamentoHoras').text('Salvar').attr('disabled', false);
            }
        });
    }


    function editMedicao(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_medicao [name="' + key + '"]').val(value);
                        // $('#form_apontamento_horas [name="' + key + '"]').val(value);
                    });
                    $('#form_medicao .form-control-static').html(json.nome);
                    $('#modal_medicao').modal('show');
                    // $('#form_apontamento_horas .form-control-static').html(json.nome);
                    // $('#modal_apontamento_horas').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function limparPeriodoMedicao(periodo) {
        if (([1, 2, 3]).includes(periodo) == false) {
            alert('Erro na exclusão do período do evento.');
            return false;
        }
        if (confirm('Deseja limpar o período?')) {
            $.ajax({
                'url': '<?= site_url('ei/medicao_livro_ata/remove_apontamento_horas') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': $('#form_medicao [name="id"]').val(),
                    'periodo_exclusao': periodo
                },
                'beforeSend': function () {
                    $('#btnLimparPeriodoMedicao' + periodo).text('Limpando período...').attr('disabled', true);
                    $('#btnSaveMedicao, .btnLimparPeriodoMedicao').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table_frequencias.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                },
                'complete': function () {
                    $('#btnLimparPeriodoMedicao' + periodo).text('Limpar período');
                    $('#btnSaveMedicao, .btnLimparPeriodoMedicao').attr('disabled', false);
                }
            });
        }
    }


    function saveMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_medicoes/ajax_save') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_medicao').serialize(),
            'beforeSend': function () {
                $('#btnSaveMedicao').text('Salvando...');
                $('#btnSaveMedicao, .btnLimparPeriodoMedicao').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_medicao').modal('hide');
                    table_frequencias.ajax.reload(null, false);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            },
            'complete': function () {
                $('#btnSaveMedicao').text('Salvar');
                $('#btnSaveMedicao, .btnLimparPeriodoMedicao').attr('disabled', false);
            }
        });
    }


    function prepararExclusaoMedicao(id) {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/preparar_exclusao_apontamento_horas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_delete_medicao')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_delete_medicao [name="id"]').val(id);
                    $('#nome_delete_medicao').html(json.nome);
                    $('#data_evento_delete_medicao').html(json.data_evento);
                    $('#modal_delete_medicao').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function deleteMedicao() {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/medicao_livro_ata/remove_apontamento_horas') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#form_delete_medicao').serialize(),
                'beforeSend': function () {
                    $('#btnDeleteMedicao').text('Excluindo...').attr('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        $('#modal_delete_medicao').modal('hide');
                        table_frequencias.ajax.reload(null, false);
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                },
                'complete': function () {
                    $('#btnDeleteMedicao').text('Excluir').attr('disabled', false);
                }
            });
        }
    }


    function addLivroAta() {
        if ($('#filtro_livro_ata [name="periodo"]').val() === '') {
            alert('Por favor selecione um período para adicionar o registro da ata.');
            return false;
        }
        $('#form_livro_ata')[0].reset();
        $('#form_livro_ata input[type="hidden"]').val('');
        $('#form_livro_ata [name="data"]').val(data_mes_atual.format('DD/MM/YYYY'));
        $('#form_livro_ata [name="periodo"]').val($('#filtro_livro_ata [name="periodo"]').val());
        preencherLivroAta();
        $('#form_livro_ata .form-group').removeClass('has-error');
        $('#form_livro_ata .help-block').empty();
        $('#form_livro_ata .combo_nivel1').hide();
        $('#modal_livro_ata .modal-title').html('Adicionar evento de Livro ATA');
        $('#modal_livro_ata').modal('show');
    }


    function editLivroAta(id) {
        $.ajax({
            'url': '<?= site_url('ei/apontamento_livro_ata/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {id: id},
            'beforeSend': function () {
                $('#form_livro_ata [name="data"], #form_livro_ata [name="periodo"]').prop('disabled', true);
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#form_livro_ata [name="' + key + '"]').val(value);
                });
                $('#modal_livro_ata .modal-title').html('Editar evento de Livro ATA');
                $('#modal_livro_ata').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function preencherLivroAta() {
        let diretoria = $('#livro_ata [name="diretoria"]').val();
        let escola = $('#livro_ata [name="escola"]').val();
        let data_inicio = $('#form_livro_ata [name="data_inicio"]').val();
        let data_termino = $('#form_livro_ata [name="data_termino"]').val();
        let data_evento = $('#form_livro_ata [name="data"]').val();
        let periodo_evento = $('#form_livro_ata [name="periodo"]').val();

        $.ajax({
            'url': "<?= site_url('ei/medicao_livro_ata/ajax_preencher_livro_ata') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'diretoria': diretoria,
                'escola': escola,
                'data_inicio_periodo': data_inicio,
                'data_termino_periodo': data_termino,
                'data_evento': data_evento,
                'periodo': periodo_evento,
                'ano': data_mes_atual.format('YYYY'),
                'semestre': semestre
            },
            'beforeSend': function () {
                $('#form_livro_ata [name="data"], #form_livro_ata [name="periodo"]').prop('disabled', true);
                $('#form_livro_ata [name="data"]').val(moment().format('DD/MM/YYYY'));
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_livro_ata [name="periodo_relatorio"]').val(json.periodo_relatorio);
                    $('#form_livro_ata [name="profissional"]').val(json.profissional);
                    $('#form_livro_ata [name="alunos"]').val(json.alunos);
                    $('#form_livro_ata [name="curso"]').val(json.curso);
                    $('#form_livro_ata [name="modulo"]').val(json.modulo);
                    $('#form_livro_ata [name="id_diretoria"]').html(json.diretorias);
                    $('#form_livro_ata [name="escola"]').val(json.escola);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao abrir o livro ata');
            },
            'complete': function () {
                $('#form_livro_ata [name="data"], #form_livro_ata [name="periodo"]').prop('disabled', false);
            }
        });
    }


    function saveLivroAta() {
        $.ajax({
            'url': '<?= site_url('ei/medicao_livro_ata/salvar_livro_ata') ?>',
            'type': 'POST',
            'data': $('#form_livro_ata').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveLivroAta').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_livro_ata').modal('hide');
                    table_livro_ata.ajax.reload(null, false);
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

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
