<?php require_once 'header.php'; ?>

<style>
    #table_processing,
    #table_ame_processing,
    #table_google_processing,
    #table_interessados_processing {
        position: fixed;
        font-weight: bold;
        left: 56%;
        /*color: #c9302c;*/
        font-size: 16px;
    }

    div.dataTables_wrapper div.dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 200px;
        font-weight: bold;
        margin-left: -100px;
        margin-top: -26px;
        text-align: center;
        padding: 1em 0;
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
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <?php if ($nome_requisicao): ?>
                        <li><a href="<?= site_url('gestao_implntacoes') ?>">Gestão de implantações</a></li>
                        <li class="active"><?= $nome_requisicao ?></li>
                    <?php else: ?>
                        <li class="active">Processos de implantação</li>
                    <?php endif; ?>
                </ol>
                <div class="row">
                    <div class="col-md-6">
                        <button class="btn btn-default" onclick="history.back()"><i
                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                        </button>
                    </div>
                    <div class="col-md-6 text-right">
                        <button class="btn btn-primary" onclick="relatorioProcessoImplantacao();">Relatório processo
                            implantação
                        </button>
                    </div>
                </div>
                <br/>
                <table class="table table-condensed">
                    <thead>
                    <tr>
                        <th colspan="4"><h4 class="text-primary"><strong>Dados da implantação</strong></h4></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td colspan="2"><strong>Empresa/Implantação:</strong> Empresa 1
                        <td><strong>Coordenador Técnico:</strong> Lucas</td>
                        <td><strong>Coordenador Jurídico:</strong> Natasha</td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Coordenador LGPD:</strong> Exército/São Pulo - Márcia Alves de Oliveira
                        <td><strong>Telefone:</strong></td>
                        <td><strong>E-mail:</strong></td>
                    </tr>
                    <tr>
                        <td colspan="2"><strong>Coordenador Security Assessment:</strong> Auxiliar
                            Administrativo/Auxiliar Administrativo
                        </td>
                        <td><strong>Telefone:</strong></td>
                        <td><strong>E-mail:</strong></td>
                    </tr>
                    <tr>
                        <td><strong>Data assinatura contrato:</strong> 14/07/2021</td>
                        <td><strong>Data início do projeto:</strong> 20/07/2021</td>
                        <td><strong>Data término do projeto:</strong></td>
                        <td><strong>Tempo do projeto: <span
                                        class="<?= $tempo_aprovacao < 0 ? 'text-danger' : ($tempo_aprovacao > 0 ? 'text-success' : '') ?>"></span></strong>
                        </td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-3">
                <label class="control-label">Filtrar por status</label>
                <select id="status" class="form-control filtro input-sm"
                        autocomplete="off">
                    <option value="">Todos</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="control-label">Filtrar por estágio</label>
                <select id="estagio" class="form-control filtro input-sm"
                        autocomplete="off">
                    <option value="">Todos</option>
                </select>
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

        <br>

        <table id="table" class="table table-striped table-condensed" style="width: 100%;">
            <thead>
            <tr>
                <th>Etapa</th>
                <th>Início</th>
                <th>Término</th>
                <th nowrap="">% Execução</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
            </thead>
            <tbody>
            </tbody>
        </table>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de cargo/função</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <input type="hidden" value="<?= $requisicao ?>" name="id_recrutamento"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome do cargo/função</label>
                                    <div class="col-md-9">
                                        <input name="cargo" id="cargo" placeholder="Nome do cargo/função"
                                               class="form-control" type="text">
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

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_candidato" role="dialog">
            <div class="modal-dialog modal-lg" style="width: 98%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn btn-default" data-dismiss="modal" style="float:right;">
                            Fechar
                        </button>
                        <h4><strong>Selecione abaixo a origem dos candidatos para o processo de triagem</strong>
                        </h4>
                    </div>
                    <div class="modal-body form">
                        <ul class="nav nav-tabs" role="tablist"
                            style="font-size: small; font-weight: bolder;">
                            <li role="presentation" class="active">
                                <a href="#novo_candidato" aria-controls="novo_candidato" role="tab"
                                   data-toggle="tab">Novo candidato</a>
                            </li>
                            <li role="presentation">
                                <a href="#banco_novo" aria-controls="banco_novo" role="tab"
                                   data-toggle="tab">Banco Candidatos Cadastrados</a>
                            </li>
                            <li role="presentation">
                                <a href="#banco_google" aria-controls="banco_google" role="tab"
                                   data-toggle="tab">Lista de candidatos potenciais</a>
                            </li>
                            <li role="presentation">
                                <a href="#banco_interessados" aria-controls="banco_interessados" role="tab"
                                   data-toggle="tab">Lista de interessados na vaga</a>
                            </li>
                        </ul>
                        <br>
                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="novo_candidato">
                                <form action="#" id="form_novo_candidato" class="form-horizontal"
                                      autocomplete="off">
                                    <input type="hidden" value="<?= $requisicao ?>" name="id_requisicao"/>
                                    <div class="row">
                                        <div class="col-sm-12 text-right">
                                            <button type="button" id="btnSaveNovoCandidato"
                                                    onclick="salvarNovoCandidato()"
                                                    class="btn btn-success">Salvar e incluir
                                            </button>
                                        </div>
                                    </div>
                                    <div class="form-body" style="padding-top: 0px;">
                                        <div class="row form-group">
                                            <div class="col-md-9">
                                                <label class="control-label">Novo candidato a ser incluso no
                                                    processo seletivo<span class="text-danger"> *</span></label>
                                                <input type="text" name="nome"
                                                       placeholder="Nome completo do novo candidato"
                                                       value="" class="form-control"/>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="control-label">CPF</label>
                                                <input type="text" name="cpf" value="" class="form-control cpf"/>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-6">
                                                <label class="control-label">E-mail</label>
                                                <input type="text" name="email" autocomplete="off"
                                                       placeholder="E-mail do novo candidato"
                                                       value="" class="form-control"/>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="control-label">Senha</label>
                                                <input type="text" name="senha" autocomplete="new-password"
                                                       placeholder="Senha do novo candidato" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-3">
                                                <label class="control-label">Estado</label>
                                                <?= form_dropdown('estado', $estados, 35, 'id="estado1" class="form-control"') ?>
                                            </div>
                                            <div class="col-md-9">
                                                <label class="control-label">Cidade</label>
                                                <?= form_dropdown('cidade', $cidades, '', 'id="cidade1" class="form-control"') ?>
                                            </div>
                                        </div>
                                        <div class="row form-group">
                                            <div class="col-md-4">
                                                <label class="control-label">Telefone<span
                                                            class="text-danger"> *</span></label>
                                                <input type="text" name="telefone"
                                                       placeholder="Telefone do novo candidato"
                                                       value="" class="form-control"/>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="control-label">Deficiência<span
                                                            class="text-danger"> *</span></label>
                                                <select name="deficiencia" class="form-control">
                                                    <option value="">selecione...</option>
                                                    <option value="0">Sem deficiência</option>
                                                    <option value="7">Amputado (membro inferior)</option>
                                                    <option value="8">Amputado (membro superior)</option>
                                                    <option value="10">Auditiva (oralizado)</option>
                                                    <option value="2">Auditiva (surdo)</option>
                                                    <option value="17">Auditiva (unilateral)</option>
                                                    <option value="11">Cadeirante</option>
                                                    <option value="1">Física</option>
                                                    <option value="4">Intelectual</option>
                                                    <option value="5">Múltipla</option>
                                                    <option value="12">Não enquadra na lei</option>
                                                    <option value="13">Nanismo</option>
                                                    <option value="3">Visual (cego)</option>
                                                    <option value="14">Visual (monocular e subnormal)
                                                    </option>
                                                    <option value="15">Visual (monocular)</option>
                                                    <option value="16">Visual (subnormal)</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="control-label">Selecione origem do
                                                    candidato<span class="text-danger"> *</span></label>
                                                <select id="fonte_contratacao" name="fonte_contratacao"
                                                        class="form-control">
                                                    <option value="">selecione...</option>
                                                    <option value="BNE">BNE</option>
                                                    <option value="PAT">PAT</option>
                                                    <option value="Catho">Catho</option>
                                                    <option value="Curriculum">Curriculum</option>
                                                    <option value="Deficiente Online">Deficiente Online
                                                    </option>
                                                    <option value="Elancers">Elancers</option>
                                                    <option value="Email">Email</option>
                                                    <option value="Empregos">Empregos</option>
                                                    <option value="Facebook">Facebook</option>
                                                    <option value="Ihunter">Ihunter</option>
                                                    <option value="Indeed">Indeed</option>
                                                    <option value="Indicação">Indicação</option>
                                                    <option value="Infojobs">Infojobs</option>
                                                    <option value="Jornal">Jornal</option>
                                                    <option value="Linkedin">Linkedin</option>
                                                    <option value="Manager">Manager</option>
                                                    <option value="Outros">Outros</option>
                                                    <option value="PADEF/CAT">PADEF/CAT</option>
                                                    <option value="Selur">Selur</option>
                                                    <option value="SPA">SPA</option>
                                                    <option value="Trampos">Trampos</option>
                                                    <option value="Vagas">Vagas</option>
                                                    <option value="-1">outros...</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane" id="banco_novo">
                                <form action="#" id="form_banco_novo" class="form-horizontal">
                                    <div class="form-body" style="padding-top: 0px;">
                                        <input type="hidden" value="" name="id"/>
                                        <input type="hidden" value="<?= $requisicao ?>" name="id_requisicao"/>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel-group m-bot20" id="accordion">
                                                    <div class="well well-sm">
                                                        <div class="">
                                                            <a class="accordion-toggle" data-toggle="collapse"
                                                               data-parent="#accordion" href="#collapseOne"
                                                               style="height: 1px;">
                                                                    <span style="padding-left: 40%; font-weight: bold;"><i
                                                                                class="glyphicon glyphicon-search"></i>&ensp;Para realizar pesquisa avançada clique aqui</span>
                                                            </a>
                                                        </div>
                                                        <div id="collapseOne" class="panel-collapse collapse">
                                                            <div class="panel-body">
                                                                <div class="row">
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Estado</label>
                                                                        <?= form_dropdown('estado', [], '', 'id="estado" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Cidade</label>
                                                                        <?= form_multiselect('cidade', [], [], 'id="cidade" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Bairro</label>
                                                                        <?= form_multiselect('bairro', [], [], 'id="bairro" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button" id="limpa_filtro"
                                                                                class="btn btn-default">
                                                                            Limpar
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-md-1 text-right">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button" id="btnSaveBancoNovo"
                                                                                onclick="table_ame.ajax.reload(null, false);"
                                                                                class="btn btn-info">Pesquisar
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Deficiência</label>
                                                                        <?= form_multiselect('deficiencia', [], [], 'id="deficiencia" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Escolaridade</label>
                                                                        <?= form_multiselect('escolaridade', $escolaridade, [], 'id="escolaridade" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Cargo/função
                                                                            processos passados</label>
                                                                        <select id="cargo_funcao"
                                                                                name="cargo_funcao"
                                                                                class="form-control filtro input-sm"
                                                                                multiple>
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="C">Contratado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Sexo</label>
                                                                        <select id="sexo" name="sexo"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="M">Masculino</option>
                                                                            <option value="F">Feminino</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Idade
                                                                            mínima</label>
                                                                        <input type="text" id="idade_minima"
                                                                               name="idade_minima"
                                                                               class="form-control filtro idade input-sm">
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Idade
                                                                            máxima</label>
                                                                        <input type="text" id="idade_maxima"
                                                                               name="idade_maxima"
                                                                               class="form-control filtro idade input-sm">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="control-label">Resultado
                                                                            entrevista seleção</label>
                                                                        <select id="resultado_selecao"
                                                                                name="resultado_selecao"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="X">Aprovado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="control-label">Resultado
                                                                            entrevista cliente</label>
                                                                        <select id="resultado_representante"
                                                                                name="reultado_representante"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="C">Contratado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="table-responsive">
                                            <div class="form-inline">
                                                <label class="control-label">Ocultar as colunas abaixo:
                                                    &nbsp;</label>
                                                <!--                                                    <label class="checkbox-inline">-->
                                                <!--                                                        <input type="checkbox" class="toggle-vis" value="1"-->
                                                <!--                                                               autocomplete="off"> Cliente-->
                                                <!--                                                    </label>-->
                                                <!--                                                    <label class="checkbox-inline">-->
                                                <!--                                                        <input type="checkbox" class="toggle-vis" value="1"-->
                                                <!--                                                               autocomplete="off"> Cargo-->
                                                <!--                                                    </label>-->
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="3"
                                                           autocomplete="off"> Data contratação
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="4"
                                                           autocomplete="off"> Cidade
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="5"
                                                           autocomplete="off"> Deficiência
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="6"
                                                           autocomplete="off"> Telefone
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="7"
                                                           autocomplete="off"> Fonte
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="8"
                                                           autocomplete="off"> Status
                                                </label>
                                                <!--                                                    <label class="checkbox-inline">-->
                                                <!--                                                        <input type="checkbox" class="toggle-vis" value="10"-->
                                                <!--                                                               autocomplete="off"> Data entrevista RH-->
                                                <!--                                                    </label>-->
                                                <!--                                                    <label class="checkbox-inline">-->
                                                <!--                                                        <input type="checkbox" class="toggle-vis" value="12"-->
                                                <!--                                                               autocomplete="off"> Data entrevista cliente-->
                                                <!--                                                    </label>-->
                                                <!--                                                    <label class="checkbox-inline">-->
                                                <!--                                                        <input type="checkbox" class="toggle-vis" value="14"-->
                                                <!--                                                               autocomplete="off"> Observações-->
                                                <!--                                                    </label>-->
                                            </div>
                                            <hr style="margin-top: 10px; margin-bottom: 0px;">
                                            <table id="table_ame" class="table table-striped table-condensed"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th>Ação</th>
                                                    <!--                                                        <th>Cliente</th>-->
                                                    <!--                                                        <th>Cargo</th>-->
                                                    <th class="text-center">
                                                        <button type="button" class="btn btn-success"
                                                                id="btnSaveBancoNovoGrupo"
                                                                onclick="salvarBancoNovoGrupo();">
                                                            <i class="glyphicon glyphicon-plus"></i>
                                                        </button>
                                                    </th>
                                                    <th>Data contratação</th>
                                                    <th>Cidade</th>
                                                    <th>Nome do candidato</th>
                                                    <th>Deficiência</th>
                                                    <th>Telefone</th>
                                                    <th>Fonte</th>
                                                    <!--                                                        <th>Data entrevista RH</th>-->
                                                    <!--                                                        <th>Resultado entrevista RH</th>-->
                                                    <!--                                                        <th>Data entrevista cliente</th>-->
                                                    <!--                                                        <th>Resultado entrevista cliente</th>-->
                                                    <!--                                                        <th>Observações</th>-->
                                                </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!--                                            <div class="row form-group">-->
                                        <!--                                                <div class="col-md-12">-->
                                        <!--                                                    --><?php //echo form_multiselect('id_usuario[]', [], [], 'id="id_usuario" class="form-control demo1"') ?>
                                        <!--                                                </div>-->
                                        <!--                                            </div>-->
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane" id="banco_google">
                                <form action="#" id="form_banco_google" class="form-horizontal">
                                    <div class="form-body" style="padding-top: 0px;">
                                        <input type="hidden" value="<?= $requisicao ?>" name="id_requisicao"/>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel-group m-bot20" id="accordion2">
                                                    <div class="well well-sm">
                                                        <div class="">
                                                            <a class="accordion-toggle" data-toggle="collapse"
                                                               data-parent="#accordion2" href="#collapseTwo"
                                                               style="height: 1px;">
                                                                    <span style="padding-left: 40%; font-weight: bold;"><i
                                                                                class="glyphicon glyphicon-search"></i>&ensp;Para realizar pesquisa avançada clique aqui</span>
                                                            </a>
                                                        </div>
                                                        <div id="collapseTwo" class="panel-collapse collapse">
                                                            <div class="panel-body">
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <label class="control-label">Cliente</label>
                                                                        <?= form_dropdown('cliente', [], '', 'id="cliente_google" class="form-control filtro_google input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="control-label">Cidade</label>
                                                                        <?= form_dropdown('cidade', [], '', 'id="cidade_google" class="form-control filtro_google input-sm"') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <label class="control-label">Cargo/função
                                                                            processos
                                                                            passados</label>
                                                                        <select name="cargo"
                                                                                id="cargo_funcao_google"
                                                                                class="form-control filtro_google input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="C">Contratado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-4">
                                                                        <label class="control-label">Deficiência</label>
                                                                        <?= form_dropdown('deficiencia', [], '', 'id="deficiencia_google" class="form-control filtro_google input-sm"') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Idade
                                                                            mínima</label>
                                                                        <input type="text" id="idade_minima_google"
                                                                               name="idade_minima"
                                                                               class="form-control filtro idade input-sm">
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Idade
                                                                            máxima</label>
                                                                        <input type="text" id="idade_maxima_google"
                                                                               name="idade_maxima"
                                                                               class="form-control filtro idade input-sm">
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="control-label">Resultado
                                                                            entrevista seleção</label>
                                                                        <select name="resultado_entrevista_rh"
                                                                                id="resultado_selecao_google"
                                                                                class="form-control filtro_google input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="X">Aprovado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-3">
                                                                        <label class="control-label">Resultado
                                                                            entrevista cliente</label>
                                                                        <select name="resultado_entrevista_cliente"
                                                                                id="resultado_representante_google"
                                                                                class="form-control filtro_google input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="C">Contratado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button"
                                                                                id="limpa_filtro_google"
                                                                                class="btn btn-default">Limpar
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-md-3 text-right">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button"
                                                                                id="btnSaveBancoGoogle"
                                                                                onclick="table_google.ajax.reload(null, false);"
                                                                                class="btn btn-info">Pesquisar
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="table-responsive">
                                            <div class="form-inline">
                                                <label class="control-label">Ocultar as colunas abaixo:
                                                    &nbsp;</label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="1"
                                                           autocomplete="off"> Cliente
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="2"
                                                           autocomplete="off"> Cargo
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="3"
                                                           autocomplete="off"> Cidade
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="5"
                                                           autocomplete="off"> Deficiência
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="6"
                                                           autocomplete="off"> Telefone
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="7"
                                                           autocomplete="off"> E-mail
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="8"
                                                           autocomplete="off"> Fonte
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="9"
                                                           autocomplete="off"> Status
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="10"
                                                           autocomplete="off"> Data entrevista RH
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="12"
                                                           autocomplete="off"> Data entrevista cliente
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="14"
                                                           autocomplete="off"> Observações
                                                </label>
                                            </div>
                                            <hr style="margin-top: 10px; margin-bottom: 0px;">
                                            <table id="table_google" class="table table-striped table-condensed"
                                                   style="width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th>Ação</th>
                                                    <th>Cliente</th>
                                                    <th>Cargo</th>
                                                    <th>Cidade</th>
                                                    <th>Nome do candidato</th>
                                                    <th>Deficiência</th>
                                                    <th>Telefone</th>
                                                    <th>E-mail</th>
                                                    <th>Fonte</th>
                                                    <th>Status</th>
                                                    <th>Data entrevista RH</th>
                                                    <th>Resultado entrevista RH</th>
                                                    <th>Data entrevista cliente</th>
                                                    <th>Resultado entrevista cliente</th>
                                                    <th>Observações</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </form>
                            </div>
                            <div role="tabpanel" class="tab-pane" id="banco_interessados">
                                <form action="#" id="form_banco_interessados" class="form-horizontal">
                                    <div class="form-body" style="padding-top: 0px;">
                                        <input type="hidden" value="" name="id"/>
                                        <input type="hidden" value="<?= $requisicao ?>" name="id_requisicao"/>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="panel-group m-bot20" id="accordion">
                                                    <div class="well well-sm">
                                                        <div class="">
                                                            <a class="accordion-toggle" data-toggle="collapse"
                                                               data-parent="#accordion" href="#collapseThree"
                                                               style="height: 1px;">
                                                                    <span style="padding-left: 40%; font-weight: bold;"><i
                                                                                class="glyphicon glyphicon-search"></i>&ensp;Para realizar pesquisa avançada clique aqui</span>
                                                            </a>
                                                        </div>
                                                        <div id="collapseThree" class="panel-collapse collapse">
                                                            <div class="panel-body">
                                                                <div class="row">
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Estado</label>
                                                                        <?= form_dropdown('estado', [], '', 'id="estado" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <label class="control-label">Cidade</label>
                                                                        <?= form_dropdown('cidade', [], '', 'id="cidade" class="form-control filtro input-sm"'); ?>
                                                                    </div>
                                                                    <div class="col-md-1">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button"
                                                                                id="limpa_filtro_interessados"
                                                                                class="btn btn-default">
                                                                            Limpar
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-md-3 text-right">
                                                                        <label>&nbsp;</label><br>
                                                                        <button type="button"
                                                                                id="btnSaveBancoInteressados"
                                                                                onclick="table_interessados.ajax.reload(null, false);"
                                                                                class="btn btn-info">Pesquisar
                                                                        </button>
                                                                    </div>
                                                                    <div class="col-md-7">
                                                                        <label class="control-label">Bairro</label>
                                                                        <?= form_dropdown('bairro', [], '', 'id="bairro" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <label class="control-label">Deficiência</label>
                                                                        <?= form_dropdown('deficiencia', [], '', 'id="deficiencia" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-5">
                                                                        <label class="control-label">Escolaridade</label>
                                                                        <?= form_dropdown('escolaridade', $escolaridade, '', 'id="escolaridade" class="form-control filtro input-sm"') ?>
                                                                    </div>
                                                                    <div class="col-md-2">
                                                                        <label class="control-label">Sexo</label>
                                                                        <select id="sexo" name="sexo"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="M">Masculino</option>
                                                                            <option value="F">Feminino</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <label class="control-label">Cargo/função
                                                                            processos
                                                                            passados</label>
                                                                        <select id="cargo_funcao"
                                                                                name="cargo_funcao"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="C">Contratado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-md-5">
                                                                        <label class="control-label">Resultado
                                                                            entrevista
                                                                            seleção</label>
                                                                        <select id="resultado_selecao"
                                                                                name="resultado_selecao"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="X">Aprovado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-md-5">
                                                                        <label class="control-label">Resultado
                                                                            entrevista
                                                                            cliente</label>
                                                                        <select id="resultado_representante"
                                                                                name="reultado_representante"
                                                                                class="form-control filtro input-sm">
                                                                            <option value="">Todos</option>
                                                                            <option value="A">Selecionado</option>
                                                                            <option value="C">Contratado</option>
                                                                            <option value="S">Stand by</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <br>
                                        <div class="table-responsive">
                                            <div class="form-inline">
                                                <label class="control-label">Ocultar as colunas abaixo:
                                                    &nbsp;</label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="1"
                                                           autocomplete="off"> Cliente
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="2"
                                                           autocomplete="off"> Cargo
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="3"
                                                           autocomplete="off"> Cidade
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="5"
                                                           autocomplete="off"> Deficiência
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="6"
                                                           autocomplete="off"> Telefone
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="7"
                                                           autocomplete="off"> E-mail
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="8"
                                                           autocomplete="off"> Fonte
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="9"
                                                           autocomplete="off"> Status
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="10"
                                                           autocomplete="off"> Data entrevista RH
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="12"
                                                           autocomplete="off"> Data entrevista cliente
                                                </label>
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" class="toggle-vis" value="14"
                                                           autocomplete="off"> Observações
                                                </label>
                                            </div>
                                            <hr style="margin-top: 10px; margin-bottom: 0px;">
                                            <table id="table_interessados"
                                                   class="table table-striped table-condensed" style="width: 100%;">
                                                <thead>
                                                <tr>
                                                    <th>Ação</th>
                                                    <th>Cliente</th>
                                                    <th>Cargo</th>
                                                    <th>Cidade</th>
                                                    <th>Nome do candidato</th>
                                                    <th>Deficiência</th>
                                                    <th>Telefone</th>
                                                    <th>E-mail</th>
                                                    <th>Fonte</th>
                                                    <th>Status</th>
                                                    <th>Data entrevista RH</th>
                                                    <th>Resultado entrevista RH</th>
                                                    <th>Data entrevista cliente</th>
                                                    <th>Resultado entrevista cliente</th>
                                                    <th>Observações</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Avaliações por período de experiência - ';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>

<script>

    let save_method;
    let table;
    let demo1;
    let candidato;

    $(document).ready(function () {
        $('.data').mask('00/00/0000');
        $('.idade').mask('000');
        $('.hora').mask('00:00');
        $('.valor').mask('##0,0', {'reverse': true});
        $('.cpf').mask('000.000.000-00');
        //datatables

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'searching': false,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_implantacoes/ajax_list_processos') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 2, 3]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            if (rowData[col] <= 10) {
                                $(td).css('background-color', '#f00');
                            } else if (rowData[col] <= 25) {
                                $(td).css('background-color', '#ff0');
                            }
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'targets': [3]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

        demo1 = $('.demo1').bootstrapDualListbox({
            'nonSelectedListLabel': 'Candidatos disponíveis no banco de candidatos',
            'selectedListLabel': 'Candidatos requisitados ao processo seletivo <span class="text-danger">*</span>',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

        $('#ocultar_colunas input.toggle-vis').on('change', function (e) {
            const value = parseInt($(this).val());
            var column = table.column(value);
            column.visible(!column.visible());
            if (value === 13) {
                var column = table.column(value + 1);
                var column2 = table.column(value + 2);
                var column3 = table.column(value + 3);
                var column4 = table.column(value + 4);
                var column5 = table.column(value + 5);
                var column6 = table.column(value + 6);
                column.visible(!column.visible());
                column2.visible(!column2.visible());
                column3.visible(!column3.visible());
                column4.visible(!column4.visible());
                column5.visible(!column5.visible());
                column6.visible(!column6.visible());
            } else if (value === 22 || value === 24) {
                var column = table.column(value + 1);
                column.visible(!column.visible());
            }
        });

        $('#banco_novo input.toggle-vis').on('change', function (e) {
            var column = table_ame.column($(this).val());
            column.visible(!column.visible());
        });

        $('#banco_google input.toggle-vis').on('change', function (e) {
            var column = table_google.column($(this).val());
            column.visible(!column.visible());
        });

        $('#banco_interessados input.toggle-vis').on('change', function (e) {
            var column = table_interessados.column($(this).val());
            column.visible(!column.visible());
        });
    });

    $('#id_usuario').on('change', function () {
        candidato = $(this).val();
    });

    $('.filtro').on('change', function () {
        filtraCandidatosBanco();
    });

    $('.filtro_google').on('change', function () {
        filtraCandidatosGoogle();
    });

    $('#limpa_filtro').on('click', function () {
        $('.filtro').val('');
        filtraCandidatosBanco();
    });

    $('#limpa_filtro_google').on('click', function () {
        $('.filtro_google').val('');
        filtraCandidatosGoogle();
    });

    $('#estado1').on('change', function () {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/filtrar_cidades') ?>',
            'type': 'POST',
            'dataType': 'json',
            'async': true,
            'data': {'cod_uf': this.value},
            'beforeSend': function () {
                $('#estado1, #cidade1').prop('disabled', true);
            },
            'success': function (json) {
                $('#cidade1').html($(json.cidades).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#estado1, #cidade1').prop('disabled', false);
            }
        });
    });


    function filtraCandidatosBanco() {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_candidatos') ?>',
            'type': 'POST',
            'dataType': 'json',
            'async': true,
            'data': {
                'id_requisicao': $('[name="id_requisicao"]').val(),
                'estado': $('#estado').val(),
                'cidade': $('#cidade').val(),
                'cliente': null,
                'bairro': $('#bairro').val(),
                'deficiencia': $('#deficiencia').val(),
                'escolaridade': $('#escolaridade').val(),
                'sexo': $('#sexo').val(),
                'cargo_funcao': $('#cargo_funcao').val(),
                'resultado_selecao': $('#resultado_selecao').val(),
                'resultado_representante': $('#resultado_representante').val()
            },
            'success': function (json) {
                $('#estado').html($(json.estados).html());
                $('#cidade').html($(json.cidades).html());
                $('#bairro').html($(json.bairros).html());
                $('#deficiencia').html($(json.deficiencias).html());
                $('#fonte_contratacao').html($(json.fonte_contratacao).html());
                $('#escolaridade').html($(json.escolaridade).html());
                $('#cargo_funcao').html($(json.cargo_funcao).html());
                $('#id_usuario').html($(json.candidatos).html());
                demo1.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function filtraCandidatosGoogle() {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_bancos') ?>',
            'type': 'POST',
            'dataType': 'json',
            'async': true,
            'data': {
                'id_requisicao': $('[name="id_requisicao"]').val(),
                'cidade': $('#cidade_google').val(),
                'cliente': $('#cliente_google').val(),
                'cargo': $('#cargo_funcao_google').val(),
                'deficiencia': $('#deficiencia_google').val(),
                'resultado_entrevista_rh': $('#resultado_selecao_google').val(),
                'resultado_entrevista_cliente': $('#resultado_representante_google').val(),
            },
            'success': function (json) {
                $('#cliente_google').html($(json.clientes).html());
                $('#cidade_google').html($(json.cidades).html());
                $('#deficiencia_google').html($(json.deficiencias).html());
                $('#cargo_funcao_google').html($(json.cargos).html());
                $('#resultado_selecao_google').html($(json.resultados_rh).html());
                $('#resultado_representante_google').html($(json.resultados_cli).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addCargo() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('#form input[type="hidden"]:not([name="id_recrutamento"])').val(''); // reset hidden input form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form').modal('show'); // show bootstrap modal
        $('#modal_form .modal-title').text('Adicionar cargo/função'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function addCandidato(id) {
        $('#form_novo_candidato, #form_banco_novo, #form_banco_santander, #form_banco_google')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('[name="id_requisicao"]').val(id);
        $('#limpa_filtro').trigger('click');
        filtraCandidatosBanco();
        $('#limpa_filtro_google').trigger('click');
        table_google.ajax.reload(null, false);
        $('#form_novo_candidato input[name="email"]').val('').css('background-color', '#ffffff');
        $('#form_novo_candidato input[name="senha"]').val('').css('background-color', '#ffffff');
        $('#modal_candidato').modal('show'); // show bootstrap modal
        $('.combo_nivel1').hide();
    }


    /*function editObservacoes(nome_candidato, id_candidato, observacoes, desempenho_perfil) {
        $('#form_observacoes .nome_candidato').html(nome_candidato);
        $('#form_observacoes [name="id"]').val(id_candidato);
        $('#form_observacoes [name="observacoes"]').val(observacoes);
        if (desempenho_perfil) {
            $('#form_observacoes [name="desempenho_perfil"][value="' + desempenho_perfil + '"]').prop('checked', true);
        } else {
            $('#form_observacoes [name="desempenho_perfil"]').prop('checked', false);
        }
        $('#modal_observacoes').modal('show');
    }*/


    function editObservacoes(id) {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_edit_observacoes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_observacoes')[0].reset();
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_observacoes .nome_candidato').html(json.nome_candidato);
                    $.each(json, function (key, value) {
                        if ($('#form_observacoes [name="' + key + '"]').is(':radio')) {
                            $('#form_observacoes [name="' + key + '"][value="' + value + '"]').prop('checked', true);
                        } else {
                            $('#form_observacoes [name="' + key + '"]').val(value);
                        }
                    });
                    $('#modal_observacoes').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editCargo(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('#form input[type="hidden"]:not([name="id_recrutamento"])').val(''); // reset hidden input form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        //Ajax Load data from ajax
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_edit') ?>/' + id,
            'type': 'GET',
            'dataType': 'json',
            'success': function (data) {
                $('[name="id"]').val(data.id);
                $('[name="id_recrutamento"]').val(data.id_recrutamento);
                $('[name="cargo"]').val(data.cargo);
                $('#modal_form').modal('show');
                $('#modal_form .modal-title').text('Editar cargo/função'); // Set title to Bootstrap modal title
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false); //reload datatable ajax
        table_ame.ajax.reload(null, false);
        table_google.ajax.reload(null, false);
        table_interessados.ajax.reload(null, false);
    }


    function save() {
        $('#btnSave').text('Salvando...'); //change button text
        $('#btnSave').attr('disabled', true); //set button disable
        let url;
        if (save_method === 'add') {
            url = "<?= site_url('recrutamento_presencial_cargos/ajax_add') ?>";
        } else {
            url = "<?= site_url('recrutamento_presencial_cargos/ajax_update') ?>";
        }
        // ajax adding data to database
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_form').modal('hide');
                    reloadTable();
                }
                $('#btnSave').text('Salvar'); //change button text
                $('#btnSave').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSave').text('Salvar'); //change button text
                $('#btnSave').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarNovoCandidato() {
        $('#btnSaveNovoCandidato').text('Salvando...').attr('disabled', true);
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_add_candidato_novo') ?>',
            'type': 'POST',
            'data': $('#form_novo_candidato').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_candidato').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveNovoCandidato').text('Salvar e incluir').attr('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveNovoCandidato').text('Salvar e incluir').attr('disabled', false);
            }
        });
    }


    function salvarBancoNovo(id) {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_add_candidato') ?>',
            'type': 'POST',
            'data': {
                'id': id,
                'id_requisicao': $('#form_banco_novo [name="id_requisicao"]').val()
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    alert('Candidato(a) incluído(a) com sucesso.');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                // $('#btnSaveBancoNovo').text('Salvar').attr('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                // $('#btnSaveBancoNovo').text('Salvar').attr('disabled', false);
            }
        });
    }


    function salvarBancoNovoGrupo() {
        if ($('.id_banco:checked').length === 0) {
            alert('Nenhum candidato selecionado.');
            return false;
        }
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_add_grupo_candidatos') ?>',
            'type': 'POST',
            'data': {
                'id': $('.id_banco').serialize(),
                'id_requisicao': $('#form_banco_novo [name="id_requisicao"]').val()
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveBancoNovoGrupo').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    alert('Candidatos(a) selecionados(as) incluídos(as) com sucesso.');
                    $('.id_banco').prop('checked', false);
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveBancoNovoGrupo').attr('disabled', false);
            }
        });
    }


    function salvarBancoGoogle(id) {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_add_banco') ?>',
            'type': 'POST',
            'data': {
                'id': id,
                'id_requisicao': $('#form_banco_google [name="id_requisicao"]').val()
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveStatus').text('Salvar'); //change button text
                $('#btnSaveStatus').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveStatus').text('Salvar'); //change button text
                $('#btnSaveStatus').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarInteressado(id) {
        $('#btnSaveBancoInteressados').text('Salvando...').attr('disabled', true); //set button disable
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_add_interessado') ?>',
            'type': 'POST',
            'data': {
                'id': id
            },
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveBancoInteressados').text('Salvar'); //change button text
                $('#btnSaveBancoInteressados').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveBancoInteressados').text('Salvar'); //change button text
                $('#btnSaveBancoInteressados').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarObservacoes() {
        $('#btnSaveObservacoes').text('Salvando...'); //change button text
        $('#btnSaveObservacoes').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_observacoes').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_observacoes').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveObservacoes').text('Salvar'); //change button text
                $('#btnSaveObservacoes').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveObservacoes').text('Salvar'); //change button text
                $('#btnSaveObservacoes').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarStatus() {
        $('#btnSaveStatus').text('Salvando...'); //change button text
        $('#btnSaveStatus').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_status').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_status').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveStatus').text('Salvar'); //change button text
                $('#btnSaveStatus').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveStatus').text('Salvar'); //change button text
                $('#btnSaveStatus').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarSelecao() {
        $('#btnSaveSelecao').text('Salvando...'); //change button text
        $('#btnSaveSelecao').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_selecao').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_selecao').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveSelecao').text('Salvar'); //change button text
                $('#btnSaveSelecao').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveSelecao').text('Salvar'); //change button text
                $('#btnSaveSelecao').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarRequisitante() {
        $('#btnSaveRequisitante').text('Salvando...'); //change button text
        $('#btnSaveRequisitante').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_requisitante').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_requisitante').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveRequisitante').text('Salvar'); //change button text
                $('#btnSaveRequisitante').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveRequisitante').text('Salvar'); //change button text
                $('#btnSaveRequisitante').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarAntecedentes() {
        $('#btnSaveAntecedentes').text('Salvando...'); //change button text
        $('#btnSaveAntecedentes').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_antecedentes').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_antecedentes').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveAntecedentes').text('Salvar'); //change button text
                $('#btnSaveAntecedentes').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveAntecedentes').text('Salvar'); //change button text
                $('#btnSaveAntecedentes').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarRestricoes() {
        $('#btnSaveRestricoes').text('Salvando...'); //change button text
        $('#btnSaveRestricoes').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_restricoes').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_restricoes').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveRestricoes').text('Salvar'); //change button text
                $('#btnSaveRestricoes').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveRestricoes').text('Salvar'); //change button text
                $('#btnSaveRestricoes').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarExameAdmissional() {
        $('#btnSaveExameAdmissional').text('Salvando...'); //change button text
        $('#btnSaveExameAdmissional').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_exame_admissional').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_exame_admissional').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveExameAdmissional').text('Salvar'); //change button text
                $('#btnSaveExameAdmissional').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveExameAdmissional').text('Salvar'); //change button text
                $('#btnSaveExameAdmissional').attr('disabled', false); //set button enable
            }
        });
    }


    function salvarAdmissao() {
        $('#btnSaveAdmissao').text('Salvando...'); //change button text
        $('#btnSaveAdmissao').attr('disabled', true); //set button disable
        // ajax adding data to database
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/ajax_update_candidato') ?>',
            'type': 'POST',
            'data': $('#form_admissao').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_admissao').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
                $('#btnSaveAdmissao').text('Salvar'); //change button text
                $('#btnSaveAdmissao').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSaveAdmissao').text('Salvar'); //change button text
                $('#btnSaveAdmissao').attr('disabled', false); //set button enable
            }
        });
    }


    function deleteCargo(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                'url': '<?= site_url('recrutamento_presencial_cargos/ajax_delete') ?>/' + id,
                'type': 'POST',
                'dataType': 'json',
                'success': function (data) {
                    //if success reload ajax table
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function deleteCandidato(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                'url': '<?= site_url('recrutamento_presencial_cargos/ajax_delete_candidato') ?>/' + id,
                'type': 'POST',
                'dataType': 'json',
                'success': function (data) {
                    //if success reload ajax table
                    $('#modal_candidato').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function forcarAprovacaoCandidato(id_candidato) {
        if (confirm('Candidato não apto pelo exame médico e/ou com antecedentes criminais.\nDeseja contratar assim mesmo?')) {
            aprovarCandidato(id_candidato);
        }
    }


    function aprovarCandidato(id_candidato) {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/aprovar_candidato') ?>/' + id_candidato,
            'type': 'POST',
            'dataType': 'json',
            'success': function () {
                alert('Candidato(a) contratado(a)');
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function desaprovarCandidato(id_candidato) {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/desaprovar_candidato') ?>/' + id_candidato,
            'type': 'POST',
            'dataType': 'json',
            'success': function () {
                alert('Candidato(a) não-contratado(a)');
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function documentos(id_candidato) {
        const logado = <?= $this->session->userdata('logado') ? 'true' : 'false' ?>;
        if (logado) {
            window.open("<?= site_url('requisicao_pessoal_documentos/candidato') ?>/" + id_candidato, 'Alunos', 'STATUS=NO, TOOLBAR=NO, LOCATION=NO, DIRECTORIES=NO, RESISABLE=NO, SCROLLBARS=YES, TOP=80, LEFT=210, WIDTH=1050, HEIGHT=560');
        } else {
            window.open("<?= site_url('home/sair') ?>");
        }
    }


    function detalhesCandidato(id) {
        const logado = <?= $this->session->userdata('logado') ? 'true' : 'false' ?>;
        if (logado) {
            window.open("<?= site_url('recrutamento_candidatos/visualizar_perfil') ?>/" + id, 'Candidato', 'TITLEBAR=NO,LOCATION=NO,STATUS=NO, TOOLBAR=NO, LOCATION=NO, DIRECTORIES=NO, RESISABLE=NO, SCROLLBARS=YES, TOP=80, LEFT=180, WIDTH=1130, HEIGHT=560');
        } else {
            window.open("<?= site_url('home/sair') ?>");
        }
    }


    function historicoCandidato(id) {
        const logado = <?= $this->session->userdata('logado') ? 'true' : 'false' ?>;
        if (logado) {
            window.open("<?= site_url('recrutamento_candidatos/visualizar_historico') ?>/" + id, 'Candidato', 'TITLEBAR=NO,LOCATION=NO,STATUS=NO, TOOLBAR=NO, LOCATION=NO, DIRECTORIES=NO, RESISABLE=NO, SCROLLBARS=YES, TOP=80, LEFT=180, WIDTH=1130, HEIGHT=560');
        } else {
            window.open("<?= site_url('home/sair') ?>");
        }
    }


    function recuperarDadosRequisicao() {
        const tipo = $('#form_email [name="tipo"]').val();
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/recuperar_dados_requisicao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': $('#form_email [name="tipo"]').val()
            },
            'beforeSend': function () {
                $('#form_email [name="tipo"]').prop('disabled', true);
                $('.email_selecao, .email_requisitante, .email_exame_admissional, .email_resultado, .email_contratacao').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_email [name="mensagem"]').val(json.mensagem);
                    switch (tipo) {
                        case '1':
                            $('.email_selecao').prop('disabled', false);
                            break;
                        case '2':
                            $('.email_requisitante').prop('disabled', false);
                            break;
                        case '3':
                            $('.email_exame_admissional').prop('disabled', false);
                            break;
                        case '4':
                            $('.email_resultado').prop('disabled', false);
                            break;
                        case '5':
                            $('.email_contratacao').prop('disabled', false);
                            break;
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error sending e-mail');
            },
            'complete': function () {
                $('#form_email [name="tipo"]').prop('disabled', false);
            }
        });
    }


    function enviarEmail(id_candidato = null) {
        $.ajax({
            'url': '<?= site_url('recrutamento_presencial_cargos/enviar_email') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_requisicao': '<?= $requisicao ?>',
                'tipo': $('#form_email [name="tipo"]').val(),
                'mensagem': $('#form_email [name="mensagem"]').val(),
                'id_candidato': id_candidato
            },
            'beforeSend': function () {
                $('#btnEnviarEmail').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.status) {
                    alert('E-mail enviado com sucesso.');
                    $('#form_email')[0].reset()
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error sending e-mail');
            },
            'complete': function () {
                $('#btnEnviarEmail').prop('disabled', false);
            }
        });
    }


    function visualizarProcesso(id) {
        id_candidato = id;
        table_historico.ajax.reload(null, false);
        $('#modal_historico').modal('show');
    }


    function relatorioProcessoImplantacao() {

    }

</script>

<?php require_once 'end_html.php'; ?>
