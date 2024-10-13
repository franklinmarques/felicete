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

    #table_periodo > thead > tr > th {
        padding-right: 5px;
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
                    <li class="active">Portal ICOM OP</li>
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
                                        href="#emergenciais" aria-controls="emergenciais" role="tab"
                                        data-toggle="tab">Telefones emergência</a></li>
                            <li role="presentation" style="font-size: 13px; font-weight: bolder"><a
                                        href="#utilitarios" aria-controls="utilitarios" role="tab"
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
                                <div class="row">
                                    <div class="col col-sm-3">
                                        <div class="form-group" style="padding: 15px;">
                                            <label class="control-label">Categoria</label>
                                            <select id="id_categoria" name="categoria" class="form-control input-sm"
                                                    onchange="table_comunicados.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group" style="padding: 15px;">
                                            <label class="control-label">Subcategoria</label>
                                            <select id="id_subcategoria" name="subcategoria"
                                                    class="form-control input-sm"
                                                    onchange="table_comunicados.ajax.reload(null, false);">
                                                <option value="">Todas</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col col-sm-3">
                                        <div class="form-group" style="padding: 15px;">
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
                                            <select id="palavra_chave" name="palavra_chave"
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
                                                <th colspan="3" class="text-center">Comunicado</th>
                                            </tr>
                                            <tr>
                                                <th>Data</th>
                                                <th>Título</th>
                                                <th>Conteúdo</th>
                                                <th>Ação</th>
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
                                    <div class="col col-sm-12">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addContato();"><i class="fa fa-plus"></i>
                                            Adicionar contato
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_contatos" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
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
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="ligacoes">
                                <br>
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-12">
                                        <button type="button" class="btn btn-sm btn-info"
                                                onclick="addLigacao();"><i class="fa fa-plus"></i>
                                            Adicionar ligação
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
                                                <th>Empresa</th>
                                                <th>Data</th>
                                                <th>Título</th>
                                                <th>Pergunta</th>
                                                <th>Resposta</th>
                                                <th>Ação</th>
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
                                                <th>Ação</th>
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
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_revezamentos_mes" class="form-control input-sm""'); ?>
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
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_escalas_mes" class="form-control input-sm"'); ?>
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
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_pausas_mes" class="form-control input-sm"'); ?>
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
                                                <th>Conteúdo lembrete</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="emergenciais">
                                <div class="row" style="margin: 0 2px;">
                                    <div class="col col-sm-3">
                                        <label class="control-label">Estado</label>
                                        <select id="emergencial_estado" name="estado"
                                                class="form-control input-sm"
                                                onchange="table_emergenciais.ajax.reload(null, false);">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="col col-sm-4">
                                        <label class="control-label">Município</label>
                                        <select id="emergencial_municipio" name="cidade"
                                                class="form-control input-sm"
                                                onchange="table_emergenciais.ajax.reload(null, false);">
                                            <option value="">Todos</option>
                                        </select>
                                    </div>
                                    <div class="col col-sm-4">
                                        <label class="control-label">Localidade</label>
                                        <select id="emergencial_localidade" name="cidade"
                                                class="form-control input-sm"
                                                onchange="table_emergenciais.ajax.reload(null, false);">
                                            <option value="">Todas</option>
                                        </select>
                                    </div>
                                </div>
                                <br>

                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_emergenciais"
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
                                                <th>Ação</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="utilitarios">
                                <div class="row" style="margin: 0 2px;">
                                    <br>
                                    <div class="col-xs-4">
                                        <div class="row">
                                            <div class="col col-sm-4">
                                                <div class="form-group">
                                                    <label class="control-label">Estado</label>
                                                    <select id="utilitario_estado" name="estado"
                                                            class="form-control input-sm"
                                                            onchange="table_utilitarios_categorias.ajax.reload(null, false);">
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
                                                    <select id="utilitario_cidade" name="cidade"
                                                            class="form-control input-sm"
                                                            onchange="table_utilitarios_categorias.ajax.reload(null, false);">
                                                        <option value="">Todas</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Categoria</label>
                                                    <select id="utilitario_categoria" name="categoria"
                                                            class="form-control input-sm"
                                                            onchange="table_utilitarios_categorias.ajax.reload(null, false);">
                                                        <option value="">Todas</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Empresa/Organização</label>
                                                    <select id="utilitario_cliente" name="cliente"
                                                            class="form-control input-sm"
                                                            onchange="table_utilitarios_categorias.ajax.reload(null, false);">
                                                        <option value="">Todas</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col col-sm-3">
                                                <div class="form-group">
                                                    <label class="control-label">Serviço</label>
                                                    <select id="utilitario_servico" name="servico"
                                                            class="form-control input-sm"
                                                            onchange="table_utilitarios_categorias.ajax.reload(null, false);">
                                                        <option value="">Todos</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_utilitarios_categorias"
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
                                    <div class="col col-sm-3">
                                        <div class="form-group">
                                            <label class="control-label">Empresa</label>
                                            <select id="id_script_cliente" name="cliente"
                                                    class="form-control input-sm"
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
                                                <th colspan="4" class="text-center">Script</th>
                                            </tr>
                                            <tr>
                                                <th>Data</th>
                                                <th>Título</th>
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
                                    <div class="col col-sm-2">
                                        <div class="form-group">
                                            <label class="control-label">Mês</label>
                                            <?= form_dropdown('', ['' => 'Todos'] + $meses, '', 'id="item_escalonamentos_mes" class="form-control input-sm"'); ?>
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
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_operadoras"
                                               class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Operadora/cliente</th>
                                                <th>Link de acesso</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="ead">
                                <div class="row">
                                    <div class="col col-sm-12">
                                        <table id="table_ead" class="table table-striped table-bordered" cellspacing="0"
                                               width="100%">
                                            <thead>
                                            <tr>
                                                <th>Título</th>
                                                <th>Descrição</th>
                                                <th>Ação</th>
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
            <div class="modal-dialog modal-lg">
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
                                    <label class="control-label col-md-1">Data</label>
                                    <div class="col-md-2">
                                        <input name="data" placeholder="dd/mm/aaaa"
                                               class="form-control text-center date"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-1">Título</label>
                                    <div class="col-md-5">
                                        <input name="titulo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="ativo" value="1"> Mostrar mensagem
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-1">Pergunta</label>
                                    <div class="col-md-10">
                                        <textarea name="pergunta" class="form-control" rows="3"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-1">Resposta</label>
                                    <div class="col-md-10">
                                        <?php if (in_array($this->session->userdata('tipo'), ['administrador', 'empresa']) or in_array($this->session->userdata('nivel'), [1, 7, 8, 9, 10, 18])): ?>
                                            <textarea name="resposta" class="form-control" rows="3"></textarea>
                                        <?php else: ?>
                                            <textarea name="resposta" class="form-control" rows="3" readonly></textarea>
                                        <?php endif; ?>
                                        <span class="help-block"></span>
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
        <div class="modal fade" id="modal_comunicado_video" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto; width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de comunicado</h3>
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
        <div class="modal fade" id="modal_emergencial" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de serviço de emergência</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_emergencial" class="form-horizontal">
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
                                        <?= form_dropdown('id_estado', $estados2, '', 'class="form-control" onchange="selecionarCidadesEmergencial();"'); ?>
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
                        <button type="button" id="btnSaveEmergencial" onclick="saveEmergencial();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_utilitario_categoria" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de categoria de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_utilitario_categoria" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-10">
                                        <input name="nome" placeholder="Digite o nome da categoria"
                                               class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveUtilitarioCategoria" onclick="saveUtilitarioCategoria();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_utilitario_servico" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de serviço de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_utilitario_servico" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="" name="id_cliente"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Empresa</label>
                                    <div class="col-md-9">
                                        <p id="utilitario_nome_cliente" class="form-control-static"></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Digite o nome do servico"
                                               class="form-control"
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
                        <button type="button" id="btnSaveUtilitarioServico" onclick="saveUtilitarioServico();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_utilitario_cliente" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de cliente de utilitários</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_utilitario_cliente" class="form-horizontal">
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
                        <button type="button" id="btnSaveUtilitarioCliente" onclick="saveUtilitarioCliente();"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_script_video" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto; width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Vídeo de script</h3>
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
        <div class="modal fade" id="modal_script_pdf" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto; width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Pdf de script</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="550">
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_item_pdf" role="dialog">
            <div class="modal-dialog" style="margin: 1px auto;width: 80%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de item pdf</h3>
                    </div>
                    <div class="modal-body">
                        <embed data="" type="application/pdf" width="100%" height="550">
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
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css"); ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Portal ICOM Operações';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js"); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/js/moment.js'); ?>"></script>

<script>

    let table_comunicados, table_contatos, table_ligacoes, table_faqs, table_icom_news, table_emergenciais,
        table_utilitarios_categorias,
        table_sites_busca, table_scripts, table_operadoras, table_duvidas_tils, table_lembretes, table_ead;
    let table_itens_revezamentos, table_itens_escalas, table_itens_pausas, table_itens_manuais,
        table_itens_escalonamentos;

    $('.date').mask('00/00/0000');
    $('.ddd').mask('000');

    $('.tags').tagsInput({'width': 'auto', 'defaultText': ''});

    $(document).ready(function () {

        table_comunicados = $('#table_comunicados').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'searching': false,
            'lengthChange': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_op/listar_comunicados') ?>',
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
                        $(td).css({'font-size': '16px', 'font-weight': 'bold'}).html(rowData[col]);
                    },
                    'targets': [1, 2]
                },
                {
                    'width': '100%',
                    'targets': [2]
                },
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [-1],
                    'orderable': false
                }
            ]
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
                    'width': '15%',
                    'targets': [2, 3, 4, 6]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [4]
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_faqs') ?>',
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
                    'targets': [1]
                },
                {
                    'width': '20%',
                    'targets': [0, 2]
                },
                {
                    'width': '30%',
                    'targets': [3, 4]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ],
            'rowsGroup': [0, 1]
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_icom_news') ?>',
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_lembretes') ?>',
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
                    'width': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'searchable': false,
                    'orderable': false,
                    'targets': [1]
                }
            ]
        });

        table_emergenciais = $('#table_emergenciais').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': 100,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_op/listar_emergenciais') ?>',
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

        table_utilitarios_categorias = $('#table_utilitarios_categorias').DataTable({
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
                    d.id_estado = $('#utilitario_estado').val();
                    d.id_cidade = $('#utilitario_cidade').val();
                    d.id_categoria = $('#utilitario_categoria').val();
                    d.id_cliente = $('#utilitario_cliente').val();
                    d.id_servico = $('#utilitario_servico').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#utilitario_estado').html($(json.estados).html());
                    $('#utilitario_cidade').html($(json.cidades).html());
                    $('#utilitario_categoria').html($(json.categorias).html());
                    $('#utilitario_cliente').html($(json.clientes).html());
                    $('#utilitario_servico').html($(json.servicos).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '20%',
                    'targets': [0, 1, 2, 5, 6]
                },
                {
                    'visible': false,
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_sites_busca') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '33%',
                    'targets': [0, 1, 2]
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_itens') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.tipo = 'revezamento';
                    d.mes = $('#item_revezamentos_mes').val();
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_itens') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.tipo = 'escala';
                    d.mes = $('#item_escalas_mes').val();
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_itens') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.tipo = 'pausa';
                    d.mes = $('#item_pausas_mes').val();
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
            'searching': false,
            'lengthChange': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_op/listar_scripts') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_cliente = $('#id_script_cliente').val();
                    d.id_tipo = $('#id_script_tipo').val();
                    d.titulo = $('#script').val();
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
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'targets': [1]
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_itens') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.tipo = 'manual';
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_itens') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.tipo = 'escalonamento';
                    d.mes = $('#item_escalonamentos_mes').val();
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


        table_operadoras = $('#table_operadoras').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'iDisplayLength': -1,
            'lengthChange': false,
            'searching': false,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'ajax': {
                'url': '<?= site_url('icom/recursos_apoio_op/listar_operadoras') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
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
                'url': '<?= site_url('icom/recursos_apoio_op/listar_ead') ?>',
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

    $('#item_revezamentos_mes').on('change', function () {
        table_itens_revezamentos.ajax.reload(null, false);
    });

    $('#item_escalas_mes').on('change', function () {
        table_itens_escalas.ajax.reload(null, false);
    });

    $('#item_pausas_mes').on('change', function () {
        table_itens_pausas.ajax.reload(null, false);
    });

    $('#item_manuais_mes').on('change', function () {
        table_itens_manuais.ajax.reload(null, false);
    });

    $('#item_escalonamentos_mes').on('change', function () {
        table_itens_escalonamentos.ajax.reload(null, false);
    });


    function toggleVis(e) {
        var column = table_utilitarios_categorias.column(e);
        var column2 = table_utilitarios_categorias.column(e + 2);
        column.visible($('#utilitarios_categorias_acoes').is(':checked'));
        column2.visible($('#utilitarios_categorias_acoes').is(':checked'));
    }


    function visualizarComunicadoVideo(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_comunicados/visualizar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_comunicado_video .modal-title').text(json.titulo);
                    $('#modal_comunicado_video .modal-body iframe').prop('src', '<?= base_url('arquivos/icom/videos/'); ?>' + json.arquivo);
                    $('#modal_comunicado_video').modal('show');
                }
            }
        });
    }


    function visualizarIcomNew(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_icom_news/ajax_edit') ?>',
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


    function visualizarScriptVideo(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_script_video .modal-title').text(json.titulo);
                    $('#modal_script_video .modal-body iframe').prop('src', '<?= base_url('arquivos/icom/videos/'); ?>' + json.arquivo_video);
                    $('#modal_script_video').modal('show');
                }
            }
        });
    }


    function visualizarScriptPdf(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_scripts/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_script_pdf .modal-body').html('<embed data="" type="application/pdf" width="100%" height="550">');
                    $('#modal_script_pdf .modal-body embed').prop('src', '<?= base_url('arquivos/icom/pdf/'); ?>' + json.arquivo_pdf + '#page=1');
                    $('#modal_script_pdf .modal-title').text(json.titulo);
                    $('#modal_script_pdf').modal('show');
                }
            }
        });
    }


    function visualizarItem(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_itens/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#modal_item_pdf .modal-body').html('<embed data="" type="application/pdf" width="100%" height="550">');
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
            },
            'complete': function () {
                $('#btnSaveContato').text('Salvar').attr('disabled', false);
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
            },
            'complete': function () {
                $('#btnSaveLigacao').text('Salvar').attr('disabled', false);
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
                $('#btnSaveLigacao, #btnSaveContatoContinuar').text('Salvando...').attr('disabled', true);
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
                $('#btnSaveContatoContinuar').text('Salvar e continuar').attr('disabled', false);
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


    function editEmergencial(id) {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/ajax_edit') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'beforeSend': function () {
                $('#modal_emergencial .combo_nivel1').hide();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form_emergencial [name="' + key + '"]').val(value);
                    });

                    $('#form_emergencial [name="id_municipio"]').html($(json.municipios).html());

                    $('#modal_emergencial .modal-title').text('Editar serviço de emergência');
                    $('#modal_emergencial').modal('show');
                }
            }
        });
    }


    
    function saveEmergencial() {
        $.ajax({
            'url': '<?= site_url('icom/recursos_apoio_sp_telefones_emergenciais/ajax_save') ?>',
            'type': 'POST',
            'data': $('#form_emergencial').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEmergencial').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_emergencial').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'complete': function () {
                $('#btnSaveEmergencial').text('Salvar').attr('disabled', false);
            }
        });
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

                    $('#modal_duvida_til .modal-title').text('Editar Dúvida TIL');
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


    function reloadTable() {
        table_comunicados.ajax.reload(null, false);
        table_contatos.ajax.reload(null, false);
        table_duvidas_tils.ajax.reload(null, false);
        table_ligacoes.ajax.reload(null, false);
        table_faqs.ajax.reload(null, false);
        table_icom_news.ajax.reload(null, false);
        table_lembretes.ajax.reload(null, false);
        table_emergenciais.ajax.reload(null, false);
        table_utilitarios_categorias.ajax.reload(null, false);
        table_sites_busca.ajax.reload(null, false);
        table_itens_revezamentos.ajax.reload(null, false);
        table_itens_escalas.ajax.reload(null, false);
        table_itens_pausas.ajax.reload(null, false);
        table_scripts.ajax.reload(null, false);
        table_itens_manuais.ajax.reload(null, false);
        table_itens_escalonamentos.ajax.reload(null, false);
        table_ead.ajax.reload(null, false);
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
