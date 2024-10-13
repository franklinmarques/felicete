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

    .nav-tabs > li.active > a,
    .nav-tabs > li.active > a:hover,
    .nav-tabs > li.active > a:focus {
        color: #d43f3a;
    }

    .nav > li > a {
        position: relative;
        display: block;
        padding: 10px 8px;
    }

    .text-nowrap {
        white-space: nowrap;
    }

    #form_contato label,
    #form_contato input,
    #form_contato select,
    #form_contato textarea {
        font-size: 16px;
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
                    <li class="active">Portal ICOM SP</li>
                </ol>
                <br>

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= $meses[date('m')] . ' ' . date('Y') ?></span>
                        <div style="float:right; margin-top: -0.5%;">
                            <button id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
                                    onclick="mes_anterior()">
                                <i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
                            </button>
                            <!--<div class="btn-group">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Opções do mês <span class="caret"></span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li><a href="javascript:void(0)" onclick="relatorio_feedback_mensal();"><i
                                                    class="glyphicon glyphicon-list text-info"></i>
                                            Relatório de Feedback</a></li>
                                </ul>
                            </div>-->
                            <button title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
                                    onclick="mes_seguinte()">
                                <span class="hidden-xs hidden-sm">Mês seguinte</span> <i
                                        class="glyphicon glyphicon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-body">

                        <ul class="nav nav-tabs nav-justified" role="tablist">
                            <li role="presentation" style="font-size: 13px; font-weight: bolder" class="active"><a
                                        href="#comunicados" aria-controls="comunicados" role="tab"
                                        data-toggle="tab">Comunicados</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#contatos" aria-controls="contatos" role="tab"
                                        data-toggle="tab">Empresas atendidas</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#ligacoes" aria-controls="ligacoes" role="tab"
                                        data-toggle="tab">Ligações SAC</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#duvidas_tils" aria-controls="duvidas_tils" role="tab"
                                        data-toggle="tab">Dúvidas TILs</a></li>
                            <!--<li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#faqs" aria-controls="faqs" role="tab"
                                        data-toggle="tab">Perguntas CIL (FAQs)</a></li>-->
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#icom_news" aria-controls="icom_news" role="tab"
                                        data-toggle="tab">ICOM News</a></li>
                            <!--<li role="presentation" style="font-size: 13px; font-weight: bolder"><a
										href="#itens_revezamentos" aria-controls="itens_revezamentos" role="tab"
										data-toggle="tab">Revezamento</a></li>-->
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#itens_escalas" aria-controls="itens_escalas" role="tab"
                                        data-toggle="tab">Escalas</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#itens_pausas" aria-controls="itens_pausas" role="tab"
                                        data-toggle="tab">Pausas</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#lembretes" aria-controls="lembretes" role="tab"
                                        data-toggle="tab">Lembretes</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#telefones_emergenciais" aria-controls="telefones_emergenciais" role="tab"
                                        data-toggle="tab">Telefones emergência</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#telefones_uteis" aria-controls="telefones_uteis" role="tab"
                                        data-toggle="tab">Telefones úteis</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#sites_busca" aria-controls="sites_busca" role="tab"
                                        data-toggle="tab">Sites de busca</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#itens_escalonamentos" aria-controls="itens_escalonamentos" role="tab"
                                        data-toggle="tab">Escalonamento</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#scripts" aria-controls="scripts" role="tab"
                                        data-toggle="tab">Scripts</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#itens_manuais" aria-controls="itens_manuais" role="tab"
                                        data-toggle="tab">Manuais</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#operadoras" aria-controls="operadoras" role="tab"
                                        data-toggle="tab">Link operadoras</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#ead" aria-controls="ead" role="tab"
                                        data-toggle="tab">EAD</a></li>
                        </ul>

                        <div class="tab-content" style="border: 1px solid #ddd; border-top-width: 0;">
                            <div role="tabpanel" class="tab-pane active" id="comunicados">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-12">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addComunicadoCategoria();"><i class="fa fa-plus"></i>
                                            Adicionar categoria
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Categoria</label>
                                            <select id="id_categoria" name="categoria" class="form-control input-sm"
                                                    onchange="table_comunicados.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Subcategoria</label>
                                            <select id="id_subcategoria" name="subcategoria"
                                                    class="form-control input-sm"
                                                    onchange="table_comunicados.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Título</label>
                                            <select id="titulo" name="titulo_categoria"
                                                    class="form-control input-sm"
                                                    onchange="table_comunicados.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Palavra-chave</label>
                                            <select id="comunicado_palavra_chave" name="palavra_chave"
                                                    class="form-control input-sm"
                                                    onchange="table_comunicados.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_comunicados" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">Categoria</th>
                                                <th colspan="2" class="text-center">Subcategoria</th>
                                                <th colspan="5" class="text-center">Comunicado</th>
                                            </tr>
                                            <tr>
                                                <th>Nome</th>
                                                <th>Ações</th>
                                                <th>Nome</th>
                                                <th>Ações</th>
                                                <th>N&ordm;</th>
                                                <th>Data</th>
                                                <th>Título</th>
                                                <th>Conteúdo</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="contatos">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-6">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addContato();"><i class="fa fa-plus"></i>
                                            Adicionar contato
                                        </button>
                                    </div>
                                    <div class="col col-sm-6 text-right">
                                        <a class="btn btn-sm btn-info" target="_blank"
                                           href="<?= site_url('icom/recursos_apoio_sp_contatos/exportar_todos') ?>"><i
                                                    class="fa fa-download"></i> Exportar para Excel</a>
                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="truncateContatos();"><i class="fa fa-trash"></i>
                                            Limpar tudo
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <table id="table_contatos" class="table table-striped table-bordered" cellspacing="0"
                                       width="100%">
                                    <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Responsável</th>
                                        <th>E-mail</th>
                                        <th>Empresa</th>
                                        <th>Telefone</th>
                                        <th>Motivo da ligação</th>
                                        <th>Comercial</th>
                                        <th>Interesse?</th>
                                        <th>Ações</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="ligacoes">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-6">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addLigacao();"><i class="fa fa-plus"></i>
                                            Adicionar ligação
                                        </button>
                                    </div>
                                    <div class="col col-sm-6 text-right">
                                        <a class="btn btn-sm btn-info" target="_blank"
                                           href="<?= site_url('icom/recursos_apoio_sp_ligacoes_sac/exportar_todas') ?>"><i
                                                    class="fa fa-download"></i> Exportar para Excel</a>
                                        <button type="button" class="btn btn-sm btn-danger"
                                                onclick="truncateLigacoes();"><i class="fa fa-trash"></i>
                                            Limpar tudo
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_ligacoes" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Empresa</th>
                                                <th>N&ordm; protocolo</th>
                                                <th>Telefone</th>
                                                <th>Atendimento</th>
                                                <th>Tipo de serviço/Motivo ligação</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="duvidas_tils">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-2">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addDuvidaTil();"><i class="fa fa-plus"></i>
                                            Adicionar dúvida
                                        </button>
                                    </div>
                                    <div class="col col-sm-4">
                                        <div class="form-group">
                                            <label class="control-label">Dúvida</label>
                                            <select id="duvida_til_duvida" name="duvida"
                                                    class="form-control input-sm"
                                                    onchange="table_duvidas_tils.ajax.reload(null, false);">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-4">
                                        <div class="form-group">
                                            <label class="control-label">Palavra-chave</label>
                                            <select id="duvida_til_palavra_chave" name="palavra_chave"
                                                    class="form-control input-sm"
                                                    onchange="table_duvidas_tils.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_duvidas_tils" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Dúvida</th>
                                                <th>Resposta</th>
                                                <th>Palavras-chave</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="faqs">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-2">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addFaqCliente();"><i class="fa fa-plus"></i>
                                            Adicionar Empresa
                                        </button>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Empresa</label>
                                            <select id="faq_cliente" name="cliente"
                                                    class="form-control input-sm"
                                                    onchange="table_faqs.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Título</label>
                                            <select id="faq_titulo" name="titulo"
                                                    class="form-control input-sm"
                                                    onchange="table_faqs.ajax.reload(null, false);">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Palavra-chave</label>
                                            <select id="faq_palavra_chave" name="palavra_chave"
                                                    class="form-control input-sm"
                                                    onchange="table_faqs.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_faqs" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">Empresa</th>
                                                <th colspan="5" class="text-center">FAQ</th>
                                            </tr>
                                            <tr>
                                                <th>Nome</th>
                                                <th>Ações</th>
                                                <th>Data</th>
                                                <th>Titulo</th>
                                                <th>Pergunta</th>
                                                <th>Resposta</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="icom_news">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addIcomNew();"><i class="fa fa-plus"></i>
                                            Adicionar New
                                        </button>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="icom_news_mes" class="form-control input-sm" onchange="table_icom_news.ajax.reload(null, false);"'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_icom_news" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Mês</th>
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

                            <div role="tabpanel" class="tab-pane" id="itens_revezamentos">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addItem('revezamento');"><i class="fa fa-plus"></i>
                                            Adicionar item de revezamento
                                        </button>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_revezamentos_mes" class="form-control input-sm"'); ?>
                                        </div>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Visualizar</label>
                                            <select id="item_revezamentos_privados" class="form-control input-sm">
                                                <option value="">Todos</option>
                                                <option value="0">Habilitados</option>
                                                <option value="1">Desabilitados</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_itens_revezamentos" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Versão</th>
                                                <th>Mês</th>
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

                            <div role="tabpanel" class="tab-pane" id="itens_escalas">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addItem('escala');"><i class="fa fa-plus"></i>
                                            Adicionar item de escala
                                        </button>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_escalas_mes" class="form-control input-sm"'); ?>
                                        </div>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Visualizar</label>
                                            <select id="item_escalas_privados" class="form-control input-sm">
                                                <option value="">Todos</option>
                                                <option value="0">Habilitados</option>
                                                <option value="1">Desabilitados</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_itens_escalas" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Versão</th>
                                                <th>Mês</th>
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

                            <div role="tabpanel" class="tab-pane" id="itens_pausas">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addItem('pausa');"><i class="fa fa-plus"></i>
                                            Adicionar item de pausa
                                        </button>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_pausas_mes" class="form-control input-sm"'); ?>
                                        </div>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Visualizar</label>
                                            <select id="item_pausas_privados" class="form-control input-sm">
                                                <option value="">Todos</option>
                                                <option value="0">Habilitados</option>
                                                <option value="1">Desabilitados</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_itens_pausas" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Versão</th>
                                                <th>Mês</th>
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

                            <div role="tabpanel" class="tab-pane" id="lembretes">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-2">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addLembrete();"><i class="fa fa-plus"></i>
                                            Adicionar lembrete
                                        </button>
                                    </div>
                                    <div class="col col-sm-4">
                                        <div class="form-group">
                                            <label class="control-label">Lembrete</label>
                                            <select id="lembrete_titulo" name="titulo"
                                                    class="form-control input-sm"
                                                    onchange="table_lembretes.ajax.reload(null, false);">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-4">
                                        <div class="form-group">
                                            <label class="control-label">Palavra-chave</label>
                                            <select id="lembrete_palavra_chave" name="palavra_chave"
                                                    class="form-control input-sm"
                                                    onchange="table_lembretes.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_lembretes" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Título</th>
                                                <th>Conteúdo texto</th>
                                                <th>Conteúdo imagem</th>
                                                <th>Palavra-chave</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="telefones_emergenciais">
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-2">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addTelefoneEmergencial();"><i
                                                    class="fa fa-plus"></i>
                                            Serviço
                                        </button>
                                    </div>
                                    <div class="col col-sm-3">
                                        <label class="control-label">Estado</label>
                                        <select id="emergencial_estado" name="estado"
                                                class="form-control input-sm"
                                                onchange="table_telefones_emergenciais.ajax.reload(null, false);">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="col col-sm-3">
                                        <label class="control-label">Município</label>
                                        <select id="emergencial_municipio" name="cidade"
                                                class="form-control input-sm"
                                                onchange="table_telefones_emergenciais.ajax.reload(null, false);">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="col col-sm-3">
                                        <label class="control-label">Localidade</label>
                                        <select id="emergencial_localidade" name="cidade"
                                                class="form-control input-sm"
                                                onchange="table_telefones_emergenciais.ajax.reload(null, false);">
                                            <option value="">Todas</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_telefones_emergenciais"
                                               class="table table-striped table-bordered"
                                               cellspacing="0"
                                               width="100%">
                                            <thead>
                                            <tr>
                                                <th class="text-nowrap">Serviço de emergência</th>
                                                <th>CN</th>
                                                <th>Prestadora</th>
                                                <th class="text-nowrap">Código tridígito</th>
                                                <th class="text-nowrap">Telefone 1</th>
                                                <th class="text-nowrap">Tel. alterativo 1</th>
                                                <th class="text-nowrap">Tel. alterativo 2</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="telefones_uteis">
                                <div class="row" style="margin: 0 2px;">
                                    <br>
                                    <div class="col-xs-4">
                                        <div class="row">
                                            <div class="col col-sm-4">
                                                <br>
                                                <button type="button" class="btn btn-sm btn-info"
                                                        onclick="addTelefoneUtilCategoria();"><i
                                                            class="fa fa-plus"></i>
                                                    Categoria
                                                </button>
                                            </div>
                                            <div class="col col-sm-4">
                                                <br>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" id="telefones_uteis_categorias_acoes"
                                                           onchange="toggleVis(1)" autocomplete="off"> Mostrar ações
                                                </label>
                                            </div>
                                            <div class="col col-sm-4">
                                                <div class="form-group">
                                                    <label class="control-label">Estado</label>
                                                    <select id="telefone_util_estado" name="estado"
                                                            class="form-control input-sm"
                                                            onchange="table_telefones_uteis_categorias.ajax.reload(null, false);">
                                                        <option value="">Todos</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="col-xs-8">

                                        <div class="row">
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Cidade</label>
                                                    <select id="telefone_util_cidade" name="cidade"
                                                            class="form-control input-sm"
                                                            onchange="table_telefones_uteis_categorias.ajax.reload(null, false);">
                                                        <option value="">Todas</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Categoria</label>
                                                    <select id="telefone_util_categoria" name="categoria"
                                                            class="form-control input-sm"
                                                            onchange="table_telefones_uteis_categorias.ajax.reload(null, false);">
                                                        <option value="">Todas</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Empresa/Organização</label>
                                                    <select id="telefone_util_cliente" name="cliente"
                                                            class="form-control input-sm"
                                                            onchange="table_telefones_uteis_categorias.ajax.reload(null, false);">
                                                        <option value="">Todas</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Serviço</label>
                                                    <select id="telefone_util_servico" name="servico"
                                                            class="form-control input-sm"
                                                            onchange="table_telefones_uteis_categorias.ajax.reload(null, false);">
                                                        <option value="">Todos</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_telefones_uteis_categorias"
                                               class="table table-striped table-bordered"
                                               cellspacing="0"
                                               width="100%">
                                            <thead>
                                            <tr>
                                                <th>Categorias</th>
                                                <th>Ações</th>
                                                <th>Empresas</th>
                                                <th>Ações</th>
                                                <th>Serviços</th>
                                                <th class="text-nowrap">Telefone 1</th>
                                                <th class="text-nowrap">Telefone 2</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="sites_busca">
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-4">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addSiteBusca();"><i
                                                    class="fa fa-plus"></i>
                                            Site de busca
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_sites_busca"
                                               class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Site de busca</th>
                                                <th>Link de acesso</th>
                                                <th>Observações</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="scripts">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-12">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addScriptCliente();"><i class="fa fa-plus"></i>
                                            Adicionar empresa
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Empresa</label>
                                            <select id="id_script_cliente" name="cliente" class="form-control input-sm"
                                                    onchange="table_scripts.ajax.reload(null, false);">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Tipo</label>
                                            <select id="id_script_tipo" name="tipo"
                                                    class="form-control input-sm"
                                                    onchange="table_scripts.ajax.reload(null, false);">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Script</label>
                                            <select id="script" name="script"
                                                    class="form-control input-sm"
                                                    onchange="table_scripts.ajax.reload(null, false);">
                                                <option value="">Todos</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Palavra-chave</label>
                                            <select id="script_palavra_chave" name="palavra_chave"
                                                    class="form-control input-sm"
                                                    onchange="table_scripts.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_scripts" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th colspan="2" class="text-center">Empresa</th>
                                                <th colspan="2" class="text-center">Tipo</th>
                                                <th colspan="4" class="text-center">Script</th>
                                            </tr>
                                            <tr>
                                                <th>Nome</th>
                                                <th>Ações</th>
                                                <th>Nome</th>
                                                <th>Ações</th>
                                                <th>Data</th>
                                                <th>Título</th>
                                                <th>Conteúdo</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="itens_manuais">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addItem('manual');"><i class="fa fa-plus"></i>
                                            Adicionar item de manual
                                        </button>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_manuais_mes" class="form-control input-sm"'); ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_itens_manuais" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Versão</th>
                                                <th>Mês</th>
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

                            <div role="tabpanel" class="tab-pane" id="itens_escalonamentos">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <br>
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addItem('escalonamento');"><i class="fa fa-plus"></i>
                                            Adicionar item de escalonamento
                                        </button>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_escalonamentos_mes" class="form-control input-sm"'); ?>
                                        </div>
                                    </div>
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Visualizar</label>
                                            <select id="item_escalonamentos_privados" class="form-control input-sm">
                                                <option value="">Todos</option>
                                                <option value="0">Habilitados</option>
                                                <option value="1">Desabilitados</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_itens_escalonamentos"
                                               class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Data</th>
                                                <th>Versão</th>
                                                <th>Mês</th>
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

                            <div role="tabpanel" class="tab-pane" id="totalizacao">

                            </div>

                            <div role="tabpanel" class="tab-pane" id="operadoras">
                                <div class="col col-sm-2">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-info"
                                            onclick="addOperadora();"><i class="fa fa-plus"></i>
                                        Adicionar operadora
                                    </button>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_operadoras"
                                               class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Operadora/cliente</th>
                                                <th>Link de acesso</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="ead">
                                <div class="col col-sm-2">
                                    <br>
                                    <button type="button" class="btn btn-sm btn-info"
                                            onclick="addEad();"><i class="fa fa-plus"></i>
                                        Adicionar treinamento
                                    </button>
                                </div>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_ead"
                                               class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Título</th>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_comunicado_categoria" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de categoria de comunicado</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_comunicado_categoria" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome da categoria" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveComunicadoCategoria" onclick="saveComunicadoCategoria()"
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
        <div class="modal fade" id="modal_comunicado_subcategoria" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de subcategoria de comunicado</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_comunicado_subcategoria" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_categoria"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome da subcategoria"
                                               class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveComunicadoSubcategoria"
                                onclick="saveComunicadoSubcategoria()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_comunicado" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de comunicado</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_comunicado" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_subcategoria"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Número</label>
                                    <div class="col-md-5">
                                        <input name="numero" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="ativo" value="1"> Mostrar mensagem
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Título</label>
                                    <div class="col-md-9">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Tipo</label>
                                    <div class="col-md-9">
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo" id="tipo_1" value="1"> Texto
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo" id="tipo_2" value="2"> Vídeo
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo" id="tipo_3" value="3"> Texto + vídeo
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Conteúdo</label>
                                    <div class="col-md-9">
                                        <textarea name="conteudo" class="form-control" rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Arquivo/vídeo</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_comunicado" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="buu">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="video/*" name="arquivo"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Palavras-chave</label>
                                    <div class="col-md-9">
                                        <input type="text" name="palavras_chave" value="" class="form-control tags"
                                               data-role="tagsinput"/>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveComunicado" onclick="saveComunicado()"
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
        <div class="modal fade" id="modal_contato" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de contato</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_contato" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-2">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Responsável</label>
                                    <div class="col-md-6">
                                        <input name="nome_responsavel" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Empresa</label>
                                    <div class="col-md-9">
                                        <input name="nome_empresa" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Telefone</label>
                                    <div class="col-md-4">
                                        <input name="telefone" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">E-mail</label>
                                    <div class="col-md-4">
                                        <input name="email" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Motivo ligação</label>
                                    <div class="col-md-9">
                                        <textarea name="motivo_ligacao" class="form-control" rows="3"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Agente comercial</label>
                                    <div class="col-md-6">
                                        <input name="agente_comercial" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Possui interesse</label>
                                    <div class="col-md-1">
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="possui_interesse" value="1">
                                                Sim
                                            </label>
                                        </div>
                                        <div class="radio">
                                            <label>
                                                <input type="radio" name="possui_interesse" value="0">
                                                Não
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveContato" onclick="saveContato();" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" id="btnSaveContatoContinuar" onclick="saveContato(true);"
                                class="btn btn-success">Salvar e continuar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_duvida_til" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de dúvidas TILs</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_duvida_til" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="ativo" value="1"> Mostrar mensagem
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Título</label>
                                    <div class="col-md-9">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Pergunta</label>
                                    <div class="col-md-9">
                                        <textarea name="pergunta" class="form-control" rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Resposta</label>
                                    <div class="col-md-9">
                                        <textarea name="resposta" class="form-control" rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Palavras-chave</label>
                                    <div class="col-md-9">
                                        <input type="text" name="palavras_chave" value="" class="form-control tags"
                                               data-role="tagsinput"/>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDuvidaTil" onclick="saveDuvidaTil();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ligacao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de ligacoes</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_ligacao" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Empresa</label>
                                    <div class="col-md-9">
                                        <input name="nome_empresa" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-2">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Exibir item</label>
                                    <div class="col-md-2">
                                        <label class="radio-inline">
                                            <input type="radio" name="privado" value="0"> Sim
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="privado" value="1"> Não
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Protocolo</label>
                                    <div class="col-md-4">
                                        <input name="protocolo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Telefone</label>
                                    <div class="col-md-4">
                                        <input name="telefone" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Atendimento</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('atendimento', $atendimentos, '', 'class="form-control"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Tipo de serviço</label>
                                    <div class="col-md-9">
                                        <textarea name="tipo_servico" class="form-control" rows="3"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveLigacao" onclick="saveLigacao();" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" id="btnSaveLigacaoContinuar" onclick="saveLigacao(true);"
                                class="btn btn-success">Salvar e continuar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_faq_cliente" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de empresa de faq</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_faq_cliente" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome do cliente" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveFaqCliente" onclick="saveFaqCliente()"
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
        <div class="modal fade" id="modal_faq" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de FAQ</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_faq" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_cliente"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="ativo" value="1"> Mostrar mensagem
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Título</label>
                                    <div class="col-md-9">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Formato</label>
                                    <div class="col-md-9">
                                        <label class="radio-inline">
                                            <input type="radio" name="formato" id="faq_formato_1" value="1"> Texto
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="formato" id="faq_formato_2" value="2"> Vídeo
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="formato" id="faq_formato_3" value="3"> Texto +
                                            vídeo
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Pergunta</label>
                                    <div class="col-md-9">
                                        <textarea name="pergunta" class="form-control" rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Resposta (texto)</label>
                                    <div class="col-md-9">
                                        <textarea name="resposta" class="form-control" rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Arquivo/vídeo</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_video_faq" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="video/*" name="arquivo_video"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Palavras-chave</label>
                                    <div class="col-md-9">
                                        <input type="text" name="palavras_chave" value="" class="form-control tags"
                                               data-role="tagsinput"/>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveFaq" onclick="saveFaq()"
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
        <div class="modal fade" id="modal_faq_video" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto; width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de FAQ</h3>
                    </div>
                    <div class="modal-body">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="" allowfullscreen width="100%"
                                    height="550"></iframe>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_icom_news" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de New</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_icom_news" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Habilitar</label>
                                    <div class="col-md-3">
                                        <label class="radio-inline">
                                            <input type="radio" name="privado" value="0"> Sim
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="privado" value="1"> Não
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Mês</label>
                                    <div class="col-md-4">
                                        <?= form_dropdown('mes', ['' => 'selecione...'] + $meses, '', 'class="form-control"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Ano</label>
                                    <div class="col-md-2">
                                        <input name="ano" class="form-control text-center ano" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Descrição</label>
                                    <div class="col-md-9">
                                        <textarea name="descricao" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Arquivo/pdf</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_icom_news" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="buu">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="application/pdf" name="arquivo"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveIcomNews" onclick="saveIcomNew();" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_icom_news_pdf" role="dialog">
            <div class="modal-dialog" style="width: 70%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de new pdf</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="500">
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_lembrete" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de lembretes</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_lembrete" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-2">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="ativo" value="1"> Mostrar mensagem
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Título</label>
                                    <div class="col-md-9">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Formato</label>
                                    <div class="col-md-9">
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo" id="tipo_1" value="1"> Texto
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo" id="tipo_2" value="2"> Texto + vídeo
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Conteúdo texto</label>
                                    <div class="col-md-9">
										<textarea name="conteudo_texto" class="form-control conteudo_texto"
                                                  rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Arquivo/vídeo</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_video_lembrete" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="video/*" name="arquivo_video"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Palavras-chave</label>
                                    <div class="col-md-9">
                                        <input type="text" name="palavras_chave" value="" class="form-control tags"
                                               data-role="tagsinput"/>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveLembrete" onclick="saveLembrete();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_telefone_emergencial" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de serviço de emergência</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_telefone_emergencial" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Serviço de emergência</label>
                                    <div class="col-md-9">
                                        <input name="nome_servico" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Estado</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_estado', $estados2, '', 'class="form-control" onchange="selecionarCidadesTelefoneEmergencial();"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Município</label>
                                    <div class="col-md-9">
                                        <select name="id_municipio" class="form-control">
                                            <option value="">Todas</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Localidade</label>
                                    <div class="col-md-9">
                                        <input name="localidade" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">CN</label>
                                    <div class="col-md-2">
                                        <input name="codigo_numerico" class="form-control emergencial_cn" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-3">Código tridígito</label>
                                    <div class="col-md-2">
                                        <input name="codigo_tridigito" class="form-control emergencial_tridigito"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Prestadora</label>
                                    <div class="col-md-9">
                                        <input name="nome_prestadora" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3 text-nowrap">Número telefone 1</label>
                                    <div class="col-md-9">
                                        <input name="telefone_1" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Número alternativo 1</label>
                                    <div class="col-md-9">
                                        <input name="telefone_alternativo_1" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Número alternativo 2</label>
                                    <div class="col-md-9">
                                        <input name="telefone_alternativo_2" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveTelefoneEmergencial" onclick="saveTelefoneEmergencial();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_telefone_util_categoria" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de categoria de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_telefone_util_categoria" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome da categoria" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveTelefoneUtilCategoria"
                                onclick="saveTelefoneUtilCategoria();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_telefone_util_servico" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de serviço de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_telefone_util_servico" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_cliente"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Empresa</label>
                                    <div class="col-md-9">
                                        <p id="telefone_util_nome_cliente" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Digite o nome do servico" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Telefone 1</label>
                                    <div class="col-md-9">
                                        <input name="telefone_1" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Telefone 2</label>
                                    <div class="col-md-9">
                                        <input name="telefone_2" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Site</label>
                                    <div class="col-md-9">
                                        <input name="url" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Observações</label>
                                    <div class="col-md-9">
                                        <textarea name="observacoes" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Campo extra</label>
                                    <div class="col-md-9">
                                        <input name="campo_extra" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveTelefoneUtilServico" onclick="saveTelefoneUtilServico();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_telefone_util_cliente" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de cliente de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_telefone_util_cliente" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome da empresa/organização"
                                               class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Categoria</label>
                                    <div class="col-md-10">
                                        <select name="id_categoria" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Estado</label>
                                    <div class="col-md-10">
                                        <?= form_dropdown('id_estado', $estados2, '', 'class="form-control" onchange="selecionarCidades2();"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cidade</label>
                                    <div class="col-md-10">
                                        <select name="id_cidade" class="form-control">
                                            <option value="">Todas</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveTelefoneUtilCliente" onclick="saveTelefoneUtilCliente();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_telefone_util" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de serviço do cliente de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_telefone_util" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_cliente"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Empresa/organização</label>
                                    <div class="col-md-8">
                                        <p id="telefone_util_nome_cliente2" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Serviço</label>
                                    <div class="col-md-10">
                                        <select name="id_servico" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="descricao" placeholder="Digite a descrição/valor do serviço"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Observações</label>
                                    <div class="col-md-10">
                                        <textarea name="observacoes" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveTelefoneUtil" onclick="saveTelefoneUtil();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_site_busca" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de site de busca</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_site_busca" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Site de busca</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Link de acesso</label>
                                    <div class="col-md-9">
                                        <input name="link_acesso" class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Observações</label>
                                    <div class="col-md-9">
                                        <textarea name="observacoes" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveSiteBusca" onclick="saveSiteBusca();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_item" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de itens</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_item" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <input type="hidden" value="" name="tipo"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">Habilitar</label>
                                    <div class="col-md-3">
                                        <label class="radio-inline">
                                            <input type="radio" name="privado" value="0"> Sim
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="privado" value="1"> Não
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Versão</label>
                                    <div class="col-md-9">
                                        <input name="versao" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Mês</label>
                                    <div class="col-md-4">
                                        <?= form_dropdown('mes', ['' => 'selecione...'] + $meses, '', 'class="form-control"'); ?>
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Ano</label>
                                    <div class="col-md-2">
                                        <input name="ano" class="form-control text-center ano" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Descrição</label>
                                    <div class="col-md-9">
                                        <textarea name="descricao" class="form-control" rows="5"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Arquivo/pdf</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_pdf" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="buu">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="application/pdf" name="arquivo"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveItem" onclick="saveItem();" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_item_pdf" role="dialog">
            <div class="modal-dialog" style="width: 70%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de item pdf</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="500">
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->


        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_script_cliente" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de empresa de script</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_script_cliente" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome do cliente" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveScriptCliente" onclick="saveScriptCliente()"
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
        <div class="modal fade" id="modal_script_tipo" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de tipo de script</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_script_tipo" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_cliente"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome do tipo"
                                               class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveScriptTipo" onclick="saveScriptTipo()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_script" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de script</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_script" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_tipo"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data</label>
                                    <div class="col-md-3">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="ativo" value="1"> Mostrar mensagem
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Título</label>
                                    <div class="col-md-9">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Formato</label>
                                    <div class="col-md-9">
                                        <label class="radio-inline">
                                            <input type="radio" name="formato" id="formato_1" value="1"> Texto
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="formato" id="formato_2" value="2"> Vídeo
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="formato" id="formato_3" value="3"> Texto + vídeo
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Conteúdo</label>
                                    <div class="col-md-9">
                                        <textarea name="conteudo" class="form-control" rows="10"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Arquivo/vídeo</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_video_script" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="video/*" name="arquivo_video"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Arquivo/pdf</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_pdf_script" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file"
                                                 name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="application/pdf" name="arquivo_pdf"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Palavras-chave</label>
                                    <div class="col-md-9">
                                        <input type="text" name="palavras_chave" value="" class="form-control tags"
                                               data-role="tagsinput"/>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveScript" onclick="saveScript()"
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
        <div class="modal fade" id="modal_operadora" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de operadora</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_operadora" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Operadora/cliente</label>
                                    <div class="col-md-9">
                                        <input name="nome_operadora" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Link de acesso</label>
                                    <div class="col-md-9">
                                        <input name="link_acesso" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveOperadora" onclick="saveOperadora()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ead" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de treinamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_ead" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Título</label>
                                    <div class="col-md-9">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Descrição</label>
                                    <div class="col-md-9">
                                        <textarea name="descricao" class="form-control" rows="3"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Tipo arquivo</label>
                                    <div class="col-md-9">
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo_arquivo" id="tipo_arquivo_pdf" value="P"
                                                   checked> PDF
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo_arquivo" id="tipo_arquivo_video" value="V">
                                            Vídeo
                                        </label>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Arquivo (*.pdf)</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_ead_pdf" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file" name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept=".pdf" name="arquivo_pdf"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Arquivo (*.mp4)</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_ead_video" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-preview fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file" name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept="video/mp4" name="arquivo_video"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                        <div class="help-block">O nome do arquivo não deve conter acentos ou caracteres
                                            especiais.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEad" onclick="saveEad()" class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ead_visualizacao_pdf" role="dialog">
            <div class="modal-dialog modal-lg" style="margin-top: 10px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Visualização de treinamento</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="550">
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_ead_visualizacao_video" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto; width: 60%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Visualização de treinamento</h3>
                    </div>
                    <div class="modal-body">
                        <div class="embed-responsive embed-responsive-16by9">
                            <iframe class="embed-responsive-item" src="" allowfullscreen width="100%"
                                    height="400"></iframe>
                        </div>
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
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css"); ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Portal ICOM Supervisão';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/ckeditor.js'); ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/adapters/jquery.js'); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js"); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

    let table_comunicados, table_contatos, table_ligacoes, table_faqs, table_icom_news, table_telefones_emergenciais,
        table_telefones_uteis_categorias,
        table_telefones_uteis_clientes, table_sites_busca, table_script, table_operadoras, table_duvidas_tils,
        table_lembretes, table_ead;
    let table_itens_revezamentos, table_itens_escalas, table_itens_pausas, table_itens_manuais,
        table_itens_escalonamentos;

    $('.date').mask('00/00/0000');
    $('.ano').mask('0000');
    $('.ddd, .emergencial_tridigito').mask('000');
    $('.emergencial_cn').mask('00');

    $('.tags').tagsInput({'width': 'auto', 'defaultText': ''});

    $('.conteudo_texto').ckeditor({
        'height': '600',
        'filebrowserBrowseUrl': '<?= base_url('browser/browse.php'); ?>',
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
            {
                'name': 'styles',
                'groups': ['styles']
            },
            {
                'name': 'document',
                'groups': ['mode']
            },
            {
                'name': 'insert',
                'groups': ['insert']
            }
        ],
        // Remove the redundant buttons from toolbar groups defined above.
        'removeButtons': 'Underline,Strike,Subscript,Superscript,NewPage,Preview,Save,Anchor,Styles,Specialchar,Flash,PageBreak,Slideshow'
    });

    $(document).ready(function () {

        table_comunicados = $('#table_comunicados').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_categoria = $('#id_categoria').val();
                    d.id_subcategoria = $('#id_subcategoria').val();
                    d.titulo = $('#titulo').val();
                    d.palavra_chave = $('#palavra_chave').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#id_categoria').html($(json.categorias).html());
                    $('#id_subcategoria').html($(json.subcategorias).html());
                    $('#titulo').html($(json.titulos).html());
                    $('#palavra_chave').html($(json.palavras_chave).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css('word-break', 'break-word');
                    },
                    'width': '25%',
                    'targets': [0, 2, 6, 7]
                },
                {
                    'className': 'text-center',
                    'targets': [5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1, 1, 3],
                    'orderable': false
                }
            ],
            'rowsGroup': [1, 0, 3, 2, -1]
        });

        table_contatos = $('#table_contatos').DataTable({
            "dom": "fltpi",
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'oLanguage': {
                'sSearch': 'Pesquisar por empresa'
            },
            // 'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_contatos/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [0, 7]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        $(td).css('word-break', 'break-word');
                    },
                    'width': '20%',
                    'targets': [1, 2, 3, 4, 5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_ligacoes = $('#table_ligacoes').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_ligacoes_sac/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '15%',
                    'targets': [1, 2]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [2, 3]
                },
                {
                    'width': '40%',
                    'targets': [5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_duvidas_tils = $('#table_duvidas_tils').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_duvidas_tils/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.pergunta = $('#duvida_til_duvida').val();
                    d.palavra_chave = $('#duvida_til_palavra_chave').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#duvida_til_duvida').html($(json.perguntas).html());
                    $('#duvida_til_palavra_chave').html($(json.palavras_chave).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [1, 2, 3]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_faqs = $('#table_faqs').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_cliente = $('#faq_cliente').val();
                    d.titulo = $('#faq_titulo').val();
                    d.palavra_chave = $('#faq_palavra_chave').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#faq_cliente').html($(json.clientes).html());
                    $('#faq_titulo').html($(json.titulos).html());
                    $('#faq_palavra_chave').html($(json.palavras_chave).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '30%',
                    'targets': [1, 2]
                },
                {
                    'width': '40%',
                    'targets': [3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [1, -1]
                }
            ],
            'rowsGroup': [1, 3, 2]
        });

        table_icom_news = $('#table_icom_news').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_icom_news/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.mes = $('#icom_news_mes').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'targets': [2]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_lembretes = $('#table_lembretes').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': 100,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_lembretes/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.titulo = $('#lembrete_titulo').val();
                    d.palavra_chave = $('#lembrete_palavra_chave').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#lembrete_titulo').html($(json.titulos).html());
                    $('#lembrete_palavra_chave').html($(json.palavras_chave).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '25%',
                    'targets': [1, 2, 3, 4]
                },
                {
                    'width': 'text-center',
                    'targets': [0]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [-1]
                }
            ]
        });

        table_telefones_emergenciais = $('#table_telefones_emergenciais').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': 100,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_estado = $('#emergencial_estado').val();
                    d.id_municipio = $('#emergencial_municipio').val();
                    d.localidade = $('#emergencial_localidade').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#emergencial_estado').html($(json.estados).html());
                    $('#emergencial_municipio').html($(json.municipios).html());
                    $('#emergencial_localidade').html($(json.localidades).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'width': 'text-center',
                    'targets': [1, 3, 4, 5, 6]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [1, 3, -1]
                }
            ]
        });

        table_telefones_uteis_categorias = $('#table_telefones_uteis_categorias').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_estado = $('#telefone_util_estado').val();
                    d.id_cidade = $('#telefone_util_cidade').val();
                    d.id_categoria = $('#telefone_util_categoria').val();
                    d.id_cliente = $('#telefone_util_cliente').val();
                    d.id_servico = $('#telefone_util_servico').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#telefone_util_estado').html($(json.estados).html());
                    $('#telefone_util_cidade').html($(json.cidades).html());
                    $('#telefone_util_categoria').html($(json.categorias).html());
                    $('#telefone_util_cliente').html($(json.clientes).html());
                    $('#telefone_util_servico').html($(json.servicos).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '20%',
                    'targets': [0, 2, 4, 5, 6]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [1, 3, -1]
                }
            ],
            'rowsGroup': [1, 0, 3, 2, -1]
        });

        table_sites_busca = $('#table_sites_busca').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_sites_busca/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '33%',
                    'targets': [0, 1, 2]
                },
                {
                    'className': 'text-center text-nowrap',
                    'searchable': false,
                    'orderable': false,
                    'targets': [-1]
                }
            ]
        });

        table_itens_revezamentos = $('#table_itens_revezamentos').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_list_revezamentos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.mes = $('#item_revezamentos_mes').val();
                    d.privado = $('#item_revezamentos_privados').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '70%',
                    'targets': [3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_itens_escalas = $('#table_itens_escalas').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_list_escalas') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.mes = $('#item_escalas_mes').val();
                    d.privado = $('#item_escalas_privados').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '70%',
                    'targets': [3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_itens_pausas = $('#table_itens_pausas').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_list_pausas') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.mes = $('#item_pausas_mes').val();
                    d.privado = $('#item_pausas_privados').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '70%',
                    'targets': [3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_itens_manuais = $('#table_itens_manuais').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_list_manuais') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.mes = $('#item_manuais_mes').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '70%',
                    'targets': [3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_itens_escalonamentos = $('#table_itens_escalonamentos').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_list_escalonamentos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.mes = $('#item_escalonamentos_mes').val();
                    d.privado = $('#item_escalonamentos_privados').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [1]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '70%',
                    'targets': [3]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

        table_scripts = $('#table_scripts').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_cliente = $('#id_script_cliente').val();
                    d.id_tipo = $('#id_script_tipo').val();
                    d.titulo = $('#script_tipo').val();
                    d.palavra_chave = $('#script_palavra_chave').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#id_script_cliente').html($(json.clientes).html());
                    $('#id_script_tipo').html($(json.tipos).html());
                    $('#script').html($(json.titulos).html());
                    $('#script_palavra_chave').html($(json.palavras_chave).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '25%',
                    'targets': [0, 2, 5, 6]
                },
                {
                    'className': 'text-center',
                    'targets': [5]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1, 1, 3],
                    'orderable': false
                }
            ],
            'rowsGroup': [1, 0, 3, 2, -1]
        });

        table_operadoras = $('#table_operadoras').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_operadoras/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });

        table_ead = $('#table_ead').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_sp_ead/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });

        toggleVis(1);

    });
    // Ajusta a largura das colunas dos tabelas do tipo DataTables em uma aba
    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });

    $('#tipo_arquivo_pdf').on('click', function () {
        $('#arquivo_ead_pdf input').removeAttr('disabled');
        $('#arquivo_ead_video input').attr('disabled');
    });

    $('#tipo_arquivo_video').on('click', function () {
        $('#arquivo_ead_pdf input').attr('disabled');
        $('#arquivo_ead_video input').removeAttr('disabled');
    });

    $('#item_revezamentos_mes, #item_revezamentos_privados').on('change', function () {
        table_itens_revezamentos.ajax.reload(null, false);
    });

    $('#item_escalas_mes, #item_escalas_privados').on('change', function () {
        table_itens_escalas.ajax.reload(null, false);
    });

    $('#item_pausas_mes, #item_pausas_privados').on('change', function () {
        table_itens_pausas.ajax.reload(null, false);
    });

    $('#item_manuais_mes').on('change', function () {
        table_itens_manuais.ajax.reload(null, false);
    });

    $('#item_escalonamentos_mes, #item_escalonamentos_privados').on('change', function () {
        table_itens_escalonamentos.ajax.reload(null, false);
    });


    function toggleVis(e) {
        var column = table_telefones_uteis_categorias.column(e);
        var column2 = table_telefones_uteis_categorias.column(e + 2);
        column.visible($('#telefones_uteis_categorias_acoes').is(':checked'));
        column2.visible($('#telefones_uteis_categorias_acoes').is(':checked'));
    }


    function ocultarComunicado(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/desabilitar') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_comunicados.ajax.reload(null, false);
                }
            }
        });
    }


    function mostrarComunicado(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/habilitar') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_comunicados.ajax.reload(null, false);
                }
            }
        });
    }


    function addComunicadoCategoria() {
        $('#form_comunicado_categoria')[0].reset();
        $('#form_comunicado_categoria [name="id"]').val('');
        $('#modal_comunicado_categoria .modal-title').text('Adicionar categoria de comunicado');
        $('#modal_comunicado_categoria').modal('show');
        $('#modal_comunicado_categoria .combo_nivel1').hide();
    }


    function editComunicadoCategoria(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_edit_categoria') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_comunicado_categoria .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_comunicado_categoria [name="' + key + '"]').val(value);
                    });
                    $('#modal_comunicado_categoria .modal-title').text('Editar categoria de comunicado');
                    $('#modal_comunicado_categoria').modal('show');
                }
            }
        });
    }


    function saveComunicadoCategoria() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_save_categoria') ?>',
            'type': 'POST',
            'data': $('#form_comunicado_categoria').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveComunicadoCategoria').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_comunicado_categoria').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveComunicadoCategoria').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteComunicadoCategoria(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_delete_categoria') ?>',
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


    function addComunicadoSubcategoria(id_categoria) {
        $('#form_comunicado_subcategoria')[0].reset();
        $('#form_comunicado_subcategoria [name="id"]').val('');
        $('#form_comunicado_subcategoria [name="id_categoria"]').val(id_categoria);
        $('#modal_comunicado_subcategoria').modal('show');
        $('#modal_comunicado_subcategoria .modal-title').text('Adicionar subcategoria de comunicado');
        $('#modal_comunicado_subcategoria .combo_nivel1').hide();
    }


    function editComunicadoSubcategoria(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_edit_subcategoria') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_comunicado_subcategoria .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_comunicado_subcategoria [name="' + key + '"]').val(value);
                    });
                    $('#modal_comunicado_subcategoria .modal-title').text('Editar subcategoria de comunicado');
                    $('#modal_comunicado_subcategoria').modal('show');
                }
            }
        });
    }


    function saveComunicadoSubcategoria() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_save_subcategoria') ?>',
            'type': 'POST',
            'data': $('#form_comunicado_subcategoria').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveComunicadoSubcategoria').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_comunicado_subcategoria').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveComunicadoSubcategoria').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteComunicadoSubcategoria(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_delete_subcategoria') ?>',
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


    function addComunicado(id_subcategoria) {
        $('#form_comunicado')[0].reset();
        $('#form_comunicado [name="id"]').val('');
        $('#form_comunicado [name="id_subcategoria"]').val(id_subcategoria);
        $('#form_comunicado [name="ativo"]').prop('checked', true);
        $('#arquivo_comunicado').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#modal_comunicado').modal('show');
        $('#modal_comunicado .modal-title').text('Adicionar comunicado');
        $('#modal_comunicado .combo_nivel1').hide();
    }


    function editComunicado(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_comunicado .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_comunicado [name="' + key + '"]').prop('type') === 'checkbox') {
                            $('#form_comunicado [name="' + key + '"]').prop('checked', value !== null);
                        } else if ($('#form_comunicado [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_comunicado [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else if ($('#form_comunicado [name="' + key + '"]').is(':file') === false) {
                            $('#form_comunicado [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo) {
                        $('#arquivo_comunicado').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val(json.arquivo);
                        $('#arquivo_comunicado .fileinput-preview').html(json.arquivo);
                    } else {
                        $('#arquivo_comunicado').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
                        $('#arquivo_comunicado .fileinput-preview').html('');
                    }

                    if (json.palavras_chave) {
                        $('#form_comunicado .tags').importTags(json.palavras_chave);
                    }

                    $('#modal_comunicado .modal-title').text('Editar comunicado');
                    $('#modal_comunicado').modal('show');
                }
            }
        });
    }


    function saveComunicado() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form_comunicado')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveComunicado').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_comunicado').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveComunicado').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteComunicado(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/ajax_delete') ?>',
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


    function addContato() {
        $('#form_contato')[0].reset();
        $('#form_contato [name="id"]').val('');
        $('#form_contato [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#btnSaveContato').text('Salvar e encerrar');
        $('#btnSaveContatoContinuar').show();
        $('#modal_contato').modal('show');
        $('#modal_contato .modal-title').text('Adicionar contato');
        $('#modal_contato .combo_nivel1').hide();
    }


    function editContato(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_contatos/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_contato .combo_nivel1, #btnSaveContatoContinuar').hide();
                $('#btnSaveContato').text('Salvar');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_contato [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_contato [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_contato [name="' + key + '"]').val(value);
                        }
                    });

                    $('#modal_contato .modal-title').text('Editar contato');
                    $('#modal_contato').modal('show');
                }
            }
        });
    }


    function saveContato(continuar = false) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_contatos/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_contato').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveContato, #btnSaveContatoContinuar').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    if (continuar) {
                        alert('Contato cadastrado com sucesso!');
                        $('#form_contato [name="id"]').val('');
                    } else {
                        $('#modal_contato').modal('hide');
                    }
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveContato').text('Salvar').attr('disabled', false);
                $('#btnSaveContatoContinuar').text('Salvar e continuar').attr('disabled', false);
            }
        });
    }


    function deleteContato(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_contatos/ajax_delete') ?>',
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


    function truncateContatos() {
        if (confirm('Deseja remover todos?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_contatos/remover_todos') ?>',
                'type': 'POST',
                'dataType': 'json',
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


    function addLigacao() {
        $('#form_ligacao')[0].reset();
        $('#form_ligacao [name="id"]').val('');
        $('#form_ligacao [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#btnSaveLigacao').text('Salvar e encerrar');
        $('#btnSaveLigacaoContinuar').show();
        $('#modal_ligacao').modal('show');
        $('#modal_ligacao .modal-title').text('Adicionar ligação');
        $('#modal_ligacao .combo_nivel1').hide();
    }


    function editLigacao(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_ligacoes_sac/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_ligacao .combo_nivel1, #btnSaveLigacaoContinuar').hide();
                $('#btnSaveLigacao').text('Salvar');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_ligacao [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_ligacao [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_ligacao [name="' + key + '"]').val(value);
                        }
                    });

                    $('#modal_ligacao .modal-title').text('Editar ligação');
                    $('#modal_ligacao').modal('show');
                }
            }
        });
    }


    function saveLigacao(continuar = false) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_ligacoes_sac/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_ligacao').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveLigacao, #btnSaveLigacaoContinuar').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    if (continuar) {
                        alert('Ligação cadastrada com sucesso!');
                        $('#form_ligacao [name="id"]').val('');
                    } else {
                        $('#modal_ligacao').modal('hide');
                    }
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveLigacao').text('Salvar').attr('disabled', false);
                $('#btnSaveLigacaoContinuar').text('Salvar e continuar').attr('disabled', false);
            }
        });
    }


    function deleteLigacao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_ligacoes_sac/ajax_delete') ?>',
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


    function truncateLigacoes() {
        if (confirm('Deseja remover todas?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_ligacoes_sac/remover_todas') ?>',
                'type': 'POST',
                'dataType': 'json',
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


    function addDuvidaTil() {
        $('#form_duvida_til')[0].reset();
        $('#form_duvida_til [name="id"]').val('');
        $('#form_duvida_til [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#form_duvida_til .tags').importTags('');
        $('#modal_duvida_til').modal('show');
        $('#modal_duvida_til .modal-title').text('Adicionar Dúvida TIL');
        $('#modal_duvida_til .combo_nivel1').hide();
    }


    function editDuvidaTil(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_duvidas_tils/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_duvida_til .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_duvida_til [name="' + key + '"]').prop('type') === 'checkbox') {
                            $('#form_duvida_til [name="' + key + '"]').prop('checked', value !== null);
                        } else if ($('#form_duvida_til [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_duvida_til [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else {
                            $('#form_duvida_til [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.palavras_chave) {
                        $('#formduvida_til .tags').importTags(json.palavras_chave);
                    }

                    $('#modal_duvida_til .modal-title').text('Editar duvida_til');
                    $('#modal_duvida_til').modal('show');
                }
            }
        });
    }


    function saveDuvidaTil() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_duvidas_tils/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_duvida_til').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveDuvidaTil').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_duvida_til').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveDuvidaTil').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteDuvidaTil(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_duvidas_tils/ajax_delete') ?>',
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


    function ocultarFaq(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/desabilitar') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_faqs.ajax.reload(null, false);
                }
            }
        });
    }


    function mostrarFaq(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/habilitar') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_faqs.ajax.reload(null, false);
                }
            }
        });
    }


    function addFaqCliente() {
        $('#form_faq_cliente')[0].reset();
        $('#form_faq_cliente [name="id"]').val('');
        $('#modal_faq_cliente .modal-title').text('Adicionar empresa de FAQ');
        $('#modal_faq_cliente').modal('show');
        $('#modal_faq_cliente .combo_nivel1').hide();
    }


    function editFaqCliente(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_edit_cliente') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_faq_cliente .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_faq_cliente [name="' + key + '"]').val(value);
                    });
                    $('#modal_faq_cliente .modal-title').text('Editar empresa de FAQ');
                    $('#modal_faq_cliente').modal('show');
                }
            }
        });
    }


    function saveFaqCliente() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_save_cliente') ?>',
            'type': 'POST',
            'data': $('#form_faq_cliente').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveFaqCliente').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_faq_cliente').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveFaqCliente').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteFaqCliente(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_delete_cliente') ?>',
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


    function visualizarFaqVideo(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ver_video') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_faq_video .modal-title').text(json.titulo);
                    $('#modal_faq_video .modal-body iframe').prop('src', '<?= base_url('arquivos/icom/videos/'); ?>' + json.arquivo_video);
                    $('#modal_faq_video').modal('show');
                }
            }
        });
    }


    function addFaq(id_cliente) {
        $('#form_faq')[0].reset();
        $('#form_faq [name="id"]').val('');
        $('#form_faq [name="id_cliente"]').val(id_cliente);
        $('#form_faq [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#form_faq [name="ativo"]').prop('checked', true);
        $('#arquivo_video_faq').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#form_faq .tags').importTags('');
        $('#modal_faq').modal('show');
        $('#modal_faq .modal-title').text('Adicionar FAQ');
        $('#modal_faq .combo_nivel1').hide();
    }


    function editFaq(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_faq .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_faq [name="' + key + '"]').prop('type') === 'radio' || $('#form_faq [name="' + key + '"]').prop('type') === 'checkbox') {
                            $('#form_faq [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else if ($('#form_faq [name="' + key + '"]').is(':file') === false) {
                            $('#form_faq [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo_video) {
                        $('#arquivo_video_faq').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val(json.arquivo_video);
                        $('#arquivo_video_faq .fileinput-preview').html(json.arquivo_video);
                    } else {
                        $('#arquivo_video_faq').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val('');
                        $('#arquivo_video_faq .fileinput-preview').html('');
                    }

                    if (json.palavras_chave) {
                        $('#form_faq .tags').importTags(json.palavras_chave);
                    }

                    $('#modal_faq .modal-title').text('Editar FAQ');
                    $('#modal_faq').modal('show');
                }
            }
        });
    }


    function saveFaq() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form_faq')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveFaq').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_faq').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveFaq').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteFaq(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_faqs/ajax_delete') ?>',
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


    function addIcomNew() {
        $('#form_icom_news')[0].reset();
        $('#form_icom_news [name="id"]').val('');
        $('#arquivo_icom_news').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#modal_icom_news .combo_nivel1').hide();
        $('#form_icom_news [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#modal_icom_news .modal-title').text('Adicionar New');
        $('#modal_icom_news').modal('show');
    }


    function editIcomNew(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_icom_news/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_icom_news .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_icom_news [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_icom_news [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else if ($('#form_icom_news [name="' + key + '"]').is(':file') === false) {
                            $('#form_icom_news [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo) {
                        $('#arquivo_icom_news').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val(json.arquivo);
                        $('#arquivo_icom_news .fileinput-preview').html(json.arquivo);
                    } else {
                        $('#arquivo_icom_news').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
                        $('#arquivo_icom_news .fileinput-preview').html('');
                    }

                    $('#modal_icom_news .modal-title').text('Editar New');
                    $('#modal_icom_news').modal('show');
                }
            }
        });
    }


    function visualizarIcomNew(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_icom_news/visualizar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#modal_icom_news_pdf .modal-body').html('<embed data="" type="application/pdf" width="100%" height="500">');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_icom_news_pdf .modal-title').text(json.descricao);
                    $('#modal_icom_news_pdf .modal-body embed').prop('src', '<?= base_url('arquivos/icom/pdf/'); ?>' + json.arquivo + '#page=1');
                    $('#modal_icom_news_pdf').modal('show');
                }
            }
        });
    }


    function saveIcomNew() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_icom_news/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form_icom_news')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveIcomNews').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_icom_news').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveIcomNews').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteIcomNew(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_icom_news/ajax_delete') ?>',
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


    function addLembrete() {
        $('#form_lembrete')[0].reset();
        $('#form_lembrete [name="id"]').val('');
        $('#form_lembrete [name="conteudo_texto"]').val('');
        $('#form_lembrete [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#arquivo_video_lembrete').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#form_lembrete .tags').importTags('');
        $('#modal_lembrete').modal('show');
        $('#modal_lembrete .modal-title').text('Adicionar Lembrete');
        $('#modal_lembrete .combo_nivel1').hide();
    }


    function editLembrete(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_lembretes/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_lembrete .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_lembrete [name="' + key + '"]').prop('type') === 'checkbox') {
                            $('#form_lembrete [name="' + key + '"]').prop('checked', value !== null);
                        } else if ($('#form_lembrete [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_lembrete [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else if ($('#form_lembrete [name="' + key + '"]').is(':file') === false) {
                            $('#form_lembrete [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo_video) {
                        $('#arquivo_video_lembrete').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val(json.arquivo_video);
                        $('#arquivo_video_lembrete .fileinput-preview').html(json.arquivo_video);
                    } else {
                        $('#arquivo_video_lembrete').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val('');
                        $('#arquivo_video_lembrete .fileinput-preview').html('');
                    }

                    if (json.palavras_chave) {
                        $('#form_lebrete .tags').importTags(json.palavras_chave);
                    }

                    $('#modal_lembrete .modal-title').text('Editar lembrete');
                    $('#modal_lembrete').modal('show');
                }
            }
        });
    }


    function saveLembrete() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_lembretes/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_lembrete').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveLembrete').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_lembrete').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveLembrete').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteLembrete(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_lembretes/ajax_delete') ?>',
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


    function addTelefoneEmergencial() {
        $('#form_telefone_emergencial')[0].reset();
        $('#form_telefone_emergencial [name="id"]').val('');
        $('#form_telefone_emergencial [name="id_cidade"]').html('<option value="">Todas</option>');
        $('#modal_telefone_emergencial').modal('show');
        $('#modal_telefone_emergencial .modal-title').text('Adicionar serviço de emergência');
        $('#modal_telefone_emergencial .combo_nivel1').hide();
    }


    function editTelefoneEmergencial(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_telefone_emergencial .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_telefone_emergencial [name="' + key + '"]').val(value);
                    });

                    $('#form_telefone_emergencial [name="id_municipio"]').html($(json.municipios).html());

                    $('#modal_telefone_emergencial .modal-title').text('Editar serviço de emergência');
                    $('#modal_telefone_emergencial').modal('show');
                }
            }
        });
    }


    function selecionarCidadesTelefoneEmergencial() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/selecionar_cidades') ?>',
            'type': 'POST',
            'data': {'id_estado': $('#form_telefone_emergencial [name="id_estado"]').val()},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_telefone_emergencial [name="id_municipio"]').html($(json.cidades).html());
                }
            }
        });
    }


    function saveTelefoneEmergencial() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_telefone_emergencial').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveTelefoneEmergencial').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_telefone_emergencial').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveTelefoneEmergencial').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteTelefoneEmergencial(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/ajax_delete') ?>',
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


    function addTelefoneUtilCategoria() {
        $('#form_telefone_util_categoria')[0].reset();
        $('#form_telefone_util_categoria [name="id"]').val('');
        $('#form_telefone_util_categoria [name="id_cidade"]').html('<option value="">Todas</option>');
        $('#modal_telefone_util_categoria').modal('show');
        $('#modal_telefone_util_categoria .modal-title').text('Adicionar Categoria');
        $('#modal_telefone_util_categoria .combo_nivel1').hide();
    }


    function editTelefoneUtilCategoria(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_edit_categoria') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_telefone_util_categoria .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_telefone_util_categoria [name="' + key + '"]').val(value);
                    });

                    $('#modal_telefone_util_categoria .modal-title').text('Editar Categoria');
                    $('#modal_telefone_util_categoria').modal('show');
                }
            }
        });
    }


    function selecionarCidades1() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/selecionar_cidades_opcionais') ?>',
            'type': 'POST',
            'data': {'id_estado': $('#form_telefone_util_categoria [name="id_estado"]').val()},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_telefone_util_categoria [name="id_cidade"]').html($(json.cidades).html());
                }
            }
        });
    }


    function selecionarCidades2() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/selecionar_cidades_opcionais') ?>',
            'type': 'POST',
            'data': {'id_estado': $('#form_telefone_util_cliente [name="id_estado"]').val()},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_telefone_util_cliente [name="id_cidade"]').html($(json.cidades).html());
                }
            }
        });
    }


    function saveTelefoneUtilCategoria() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_save_categoria') ?>',
            'type': 'POST',
            'data': $('#form_telefone_util_categoria').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveTelefoneUtilCategoria').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_telefone_util_categoria').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveTelefoneUtilCategoria').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteTelefoneUtilCategoria(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_delete_categoria') ?>',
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


    function addTelefoneUtilServico(id_cliente) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_new_servico') ?>',
            'type': 'POST',
            'data': {'id_cliente': id_cliente},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_telefone_util_servico')[0].reset();
                $('#form_telefone_util_servico [name="id"]').val('');
                $('#modal_telefone_util_servico .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_telefone_util_servico [name="id_cliente"]').val(id_cliente);
                    $('#telefone_util_nome_cliente').html(json.nome_cliente);

                    $('#modal_telefone_util_servico .modal-title').text('Adicionar Serviço');
                    $('#modal_telefone_util_servico').modal('show');
                }
            }
        });
    }


    function editTelefoneUtilServico(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_edit_servico') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_telefone_util_servico .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_telefone_util_servico [name="' + key + '"]').val(value);
                    });

                    $('#telefone_util_nome_categoria').html(json.nome_categoria);

                    $('#modal_telefone_util_servico .modal-title').text('Editar Serviço');
                    $('#modal_telefone_util_servico').modal('show');
                }
            }
        });
    }


    function saveTelefoneUtilServico() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_save_servico') ?>',
            'type': 'POST',
            'data': $('#form_telefone_util_servico').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveTelefoneUtilServico').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_telefone_util_servico').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveTelefoneUtilServico').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteTelefoneUtilServico(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_delete_servico') ?>',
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


    function addTelefoneUtilCliente(id_categoria) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_new_cliente') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_categoria': id_categoria},
            'beforeSend': function () {
                $('#form_telefone_util_cliente')[0].reset();
                $('#form_telefone_util_cliente [name="id"]').val('');
                $('#form_telefone_util_cliente [name="id_cidade"]').html('<option value="">Todas</option>');
                $('#modal_telefone_util_cliente .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_telefone_util_cliente [name="id_categoria"]').html($(json.categorias).html());

                    $('#modal_telefone_util_cliente .modal-title').text('Adicionar empresa/organização');
                    $('#modal_telefone_util_cliente').modal('show');
                }
            }
        });
    }


    function editTelefoneUtilCliente(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_edit_cliente') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_telefone_util_cliente .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_telefone_util_cliente [name="' + key + '"]').val(value);
                    });

                    $('#form_telefone_util_cliente [name="id_categoria"]').html($(json.categorias).html());
                    $('#form_telefone_util_cliente [name="id_cidade"]').html($(json.cidades).html());

                    $('#modal_telefone_util_cliente .modal-title').text('Editar empresa/organização');
                    $('#modal_telefone_util_cliente').modal('show');
                }
            }
        });
    }


    function saveTelefoneUtilCliente() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_save_cliente') ?>',
            'type': 'POST',
            'data': $('#form_telefone_util_cliente').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveTelefoneUtilCliente').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_telefone_util_cliente').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveTelefoneUtilCliente').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteTelefoneUtilCliente(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_delete_cliente') ?>',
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


    function addTelefoneUtil(id_cliente) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_new') ?>',
            'type': 'POST',
            'data': {'id_cliente': id_cliente},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form_telefone_util')[0].reset();
                $('#form_telefone_util [name="id"]').val('');
                $('#modal_telefone_util .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#telefone_util_nome_cliente').html(json.nome_cliente);
                    $('#form_telefone_util [name="id_servico"]').html($(json.servicos).html());

                    $('#form_telefone_util [name="id_cliente"]').val(id_cliente);
                    $('#modal_telefone_util .modal-title').text('Adicionar serviço de empresa/organização');
                    $('#modal_telefone_util').modal('show');
                }
            }
        });
    }


    function editTelefoneUtil(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_telefone_util .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_telefone_util [name="' + key + '"]').val(value);
                    });

                    $('#telefone_util_nome_cliente').html(json.nome_cliente);
                    $('#form_telefone_util [name="id_servico"]').html($(json.servicos).html());

                    $('#modal_telefone_util .modal-title').text('Editar serviço de empresa/organização');
                    $('#modal_telefone_util').modal('show');
                }
            }
        });
    }


    function saveTelefoneUtil() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_telefone_util').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveTelefoneUtil').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_telefone_util').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveTelefoneUtil').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteTelefoneUtil(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_telefones_uteis/ajax_delete') ?>',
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


    function addSiteBusca() {
        $('#form_site_busca')[0].reset();
        $('#form_site_busca [name="id"]').val('');
        $('#modal_site_busca .combo_nivel1').hide();
        $('#modal_site_busca .modal-title').text('Adicionar site de busca');
        $('#modal_site_busca').modal('show');
    }


    function editSiteBusca(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_sites_busca/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_site_busca .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_site_busca [name="' + key + '"]').val(value);
                    });

                    $('#modal_site_busca .modal-title').text('Editar site de busca');
                    $('#modal_site_busca').modal('show');
                }
            }
        });
    }


    function saveSiteBusca() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_sites_busca/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_site_busca').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveSiteBusca').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_site_busca').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveSiteBusca').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteSiteBusca(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_sites_busca/ajax_delete') ?>',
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


    function addItem(tipo) {
        $('#form_item')[0].reset();
        $('#form_item [name="id"], #form_item [name="tipo"]').val('');
        $('#arquivo_pdf').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#modal_item .combo_nivel1').hide();
        $('#form_item [name="data"]').val(moment().format('DD/MM/YYYY'));
        $('#form_item [name="tipo"]').val(tipo);
        $('#modal_item .modal-title').text('Adicionar item de ' + tipo);
        $('#modal_item').modal('show');
    }


    function editItem(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_item .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_item [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_item [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else if ($('#form_item [name="' + key + '"]').is(':file') === false) {
                            $('#form_item [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo) {
                        $('#arquivo_pdf').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val(json.arquivo);
                        $('#arquivo_pdf .fileinput-preview').html(json.arquivo);
                    } else {
                        $('#arquivo_pdf').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
                        $('#arquivo_pdf .fileinput-preview').html('');
                    }

                    $('#modal_item .modal-title').text('Editar item de ' + json.tipo);
                    $('#modal_item').modal('show');
                }
            }
        });
    }


    function visualizarItem(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_itens/visualizar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#modal_item_pdf .modal-body').html('<embed data="" type="application/pdf" width="100%" height="500">');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_item_pdf .modal-title').text(json.descricao);
                    $('#modal_item_pdf .modal-body embed').prop('src', '<?= base_url('arquivos/icom/pdf/'); ?>' + json.arquivo + '#page=1');
                    $('#modal_item_pdf').modal('show');
                }
            }
        });
    }


    function saveItem() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form_item')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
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
            'complete': function () {
                $('#btnSaveItem').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteItem(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_delete') ?>',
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


    function ocultarScript(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/desabilitar') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_scripts.ajax.reload(null, false);
                }
            }
        });
    }


    function mostrarScript(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/habilitar') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    table_scripts.ajax.reload(null, false);
                }
            }
        });
    }


    function addScriptCliente() {
        $('#form_script_cliente')[0].reset();
        $('#form_script_cliente [name="id"]').val('');
        $('#modal_script_cliente .modal-title').text('Adicionar cliente de script');
        $('#modal_script_cliente').modal('show');
        $('#modal_script_cliente .combo_nivel1').hide();
    }


    function editScriptCliente(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_edit_cliente') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_script_cliente .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_script_cliente [name="' + key + '"]').val(value);
                    });
                    $('#modal_script_cliente .modal-title').text('Editar cliente de script');
                    $('#modal_script_cliente').modal('show');
                }
            }
        });
    }


    function saveScriptCliente() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_save_cliente') ?>',
            'type': 'POST',
            'data': $('#form_script_cliente').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveScriptCliente').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_script_cliente').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveScriptCliente').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteScriptCliente(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_delete_cliente') ?>',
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


    function addScriptTipo(id_cliente) {
        $('#form_script_tipo')[0].reset();
        $('#form_script_tipo [name="id"]').val('');
        $('#form_script_tipo [name="id_cliente"]').val(id_cliente);
        $('#modal_script_tipo').modal('show');
        $('#modal_script_tipo .modal-title').text('Adicionar tipo de script');
        $('#modal_script_tipo .combo_nivel1').hide();
    }


    function editScriptTipo(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_edit_tipo') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_script_tipo .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_script_tipo [name="' + key + '"]').val(value);
                    });
                    $('#modal_script_tipo .modal-title').text('Editar tipo de script');
                    $('#modal_script_tipo').modal('show');
                }
            }
        });
    }


    function saveScriptTipo() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_save_tipo') ?>',
            'type': 'POST',
            'data': $('#form_script_tipo').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveScriptTipo').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_script_tipo').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveScriptTipo').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteScriptTipo(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_delete_tipo') ?>',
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


    function addScript(id_tipo) {
        $('#form_script')[0].reset();
        $('#form_script [name="id"]').val('');
        $('#form_script [name="id_tipo"]').val(id_tipo);
        $('#form_script [name="ativo"]').prop('checked', true);
        $('#arquivo_video_script, #arquivo_pdf_script').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#form_script .tags').importTags('');
        $('#modal_script').modal('show');
        $('#modal_script .modal-title').text('Adicionar script');
        $('#modal_script .combo_nivel1').hide();
    }


    function editScript(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_script .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_script [name="' + key + '"]').prop('type') === 'checkbox') {
                            $('#form_script [name="' + key + '"]').prop('checked', value !== null);
                        } else if ($('#form_script [name="' + key + '"]').prop('type') === 'radio') {
                            $('#form_script [name="' + key + '"][value="' + value + '"]').prop('checked', value !== null);
                        } else if ($('#form_script [name="' + key + '"]').is(':file') === false) {
                            $('#form_script [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo_video) {
                        $('#arquivo_video_script').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val(json.arquivo_video);
                        $('#arquivo_video_script .fileinput-preview').html(json.arquivo_video);
                    } else {
                        $('#arquivo_video_script').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val('');
                        $('#arquivo_video_script .fileinput-preview').html('');
                    }

                    if (json.arquivo_pdf) {
                        $('#arquivo_pdf_script').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo_pdf'}).find('[type="hidden"]').val(json.arquivo_pdf);
                        $('#arquivo_pdf_script .fileinput-preview').html(json.arquivo_pdf);
                    } else {
                        $('#arquivo_pdf_script').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo_pdf'}).find('[type="hidden"]').val('');
                        $('#arquivo_pdf_script .fileinput-preview').html('');
                    }

                    if (json.palavras_chave) {
                        $('#form_script .tags').importTags(json.palavras_chave);
                    }

                    $('#modal_script .modal-title').text('Editar script');
                    $('#modal_script').modal('show');
                }
            }
        });
    }


    function saveScript() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form_script')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveScript').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_script').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveScript').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteScript(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_delete') ?>',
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


    function addOperadora() {
        $('#form_operadora')[0].reset();
        $('#form_operadora [name="id"]').val('');
        $('#modal_operadora').modal('show');
        $('#modal_operadora .modal-title').text('Adicionar operadora');
        $('#modal_operadora .combo_nivel1').hide();
    }


    function editOperadora(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_operadoras/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_operadora .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_operadora [name="' + key + '"]').val(value);
                    });

                    $('#modal_operadora .modal-title').text('Editar operadora');
                    $('#modal_operadora').modal('show');
                }
            }
        });
    }


    function saveOperadora() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_operadoras/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_operadora').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveOperadora').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_operadora').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveOperadora').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteOperadora(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_operadoras/ajax_delete') ?>',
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


    function addEad() {
        $('#form_ead')[0].reset();
        $('#form_ead [name="id"]').val('');
        $('#arquivo_ead_pdf').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#arquivo_ead_video').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('#modal_ead').modal('show');
        $('#modal_ead .modal-title').text('Adicionar treinamento');
        $('#modal_ead .combo_nivel1').hide();
    }


    function editEad(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_ead/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_ead .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        if ($('#form_ead [name="' + key + '"]').prop('type') === 'checkbox') {
                            $('#form_ead [name="' + key + '"]').prop('checked', value !== null);
                        } else if ($('#form_ead [name="' + key + '"]').is(':file') === false) {
                            $('#form_ead [name="' + key + '"]').val(value);
                        }
                    });

                    if (json.arquivo_pdf) {
                        $('#arquivo_ead_pdf').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo_pdf'}).find('[type="hidden"]').val(json.arquivo_pdf);
                        $('#arquivo_ead_pdf .fileinput-preview').html(json.arquivo_pdf);
                    } else {
                        $('#arquivo_ead_pdf').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo_pdf'}).find('[type="hidden"]').val('');
                        $('#arquivo_ead_pdf .fileinput-preview').html('');
                    }

                    if (json.arquivo_video) {
                        $('#arquivo_ead_video').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val(json.arquivo_video);
                        $('#arquivo_ead_video .fileinput-preview').html(json.arquivo_video);
                    } else {
                        $('#arquivo_ead_video').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo_video'}).find('[type="hidden"]').val('');
                        $('#arquivo_ead_video .fileinput-preview').html('');
                    }

                    $('#modal_ead .modal-title').text('Editar treinamento');
                    $('#modal_ead').modal('show');
                }
            }
        });
    }


    function visualizarEadPdf(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_ead/visualizar_pdf') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_ead_visualizacao_pdf .modal-title').text(json.titulo);
                    $('#modal_ead_visualizacao_pdf .modal-body embed').prop('src', '<?= base_url('arquivos/icom/pdf/'); ?>' + json.arquivo_pdf + '#page=1');
                    $('#modal_ead_visualizacao_pdf').modal('show');
                }
            }
        });
    }


    function visualizarEadVideo(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_ead/visualizar_video') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_ead_visualizacao_video .modal-title').text(json.titulo);
                    $('#modal_ead_visualizacao_video .modal-body iframe').prop('src', '<?= base_url('arquivos/icom/videos/'); ?>' + json.arquivo_video);
                    $('#modal_ead_visualizacao_video').modal('show');
                }
            }
        });
    }


    function saveEad() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_ead/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form_ead')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveEad').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_ead').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveEad').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteEad(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('icom/recursos_apoio_sp_ead/ajax_delete') ?>',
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


    function reloadTable() {
        table_comunicados.ajax.reload(null, false);
        table_contatos.ajax.reload(null, false);
        table_duvidas_tils.ajax.reload(null, false);
        table_ligacoes.ajax.reload(null, false);
        table_faqs.ajax.reload(null, false);
        table_icom_news.ajax.reload(null, false);
        table_lembretes.ajax.reload(null, false);
        table_telefones_emergenciais.ajax.reload(null, false);
        table_telefones_uteis_categorias.ajax.reload(null, false);
        table_sites_busca.ajax.reload(null, false);
        table_itens_revezamentos.ajax.reload(null, false);
        table_itens_escalas.ajax.reload(null, false);
        table_itens_pausas.ajax.reload(null, false);
        table_scripts.ajax.reload(null, false);
        table_itens_manuais.ajax.reload(null, false);
        table_itens_escalonamentos.ajax.reload(null, false);
        table_operadoras.ajax.reload(null, false);
        table_ead.ajax.reload(null, false);
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
