<?php require_once 'header.php'; ?>

<style>
    .jstree-defaulto {
        color: #31708f;
    }

    .jstree-warning {
        color: #f0ad4e;
    }
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <section class="panel">
                    <header class="panel-heading">
                        <i class="fa fa-plus-square"></i> Cadastrar Empresa
                    </header>
                    <div class="panel-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div id="alert"></div>
                                <?= form_open('home/novaempresa_json', 'data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="box">
                                    <div class="box-title">
                                        <h3></h3>
                                    </div>
                                    <div class="box-content">
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Empresa</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <input type="text" name="empresa" placeholder="Empresa" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">E-mail</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <input type="text" name="email" placeholder="E-mail" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Senha</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <input type="password" name="senha" placeholder="Senha" value=""
                                                       class="form-control" autocomplete="new-password"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Confirmar Senha</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <input type="password" name="confirmarsenha"
                                                       autocomplete="new-password"
                                                       placeholder="Confirmar Senha" value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Situação</label>
                                            <div class="col-sm-3 col-lg-2 controls">
                                                <select name="status" class="form-control input-sm">
                                                    <option value="1">Ativo</option>
                                                    <option value="0">Bloqueado</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Qtde. máxima
                                                colaboradores</label>
                                            <div class="col-sm-3 col-lg-2 controls">
                                                <input type="number" name="max_colaboradores"
                                                       placeholder="Sem limite" value="" min="1"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Logo</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                             alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <span class="btn btn-white btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="logo" class="default"
                                                                   accept="image/*"/>
                                                        </span>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                    </div>
                                                </div>
                                                <span class="help-inline"><i>Dimensão máxima permitida (em pixels): 220x160</i></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Foto descritiva</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                             alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <span class="btn btn-white btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="logo_descricao" class="default"
                                                                   accept="image/*"/>
                                                        </span>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                    </div>
                                                </div>
                                                <span class="help-inline"><i>Dimensão máxima permitida (em pixels): 1800x160</i></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Tela Inicial</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                             alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <span class="btn btn-white btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="tela-inicial" class="default"
                                                                   accept="image/*"/>
                                                        </span>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Imagem de fundo</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                             alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <span class="btn btn-white btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="imagem_fundo" class="default"
                                                                   accept="image/png,image/jpeg,image/jpg"/>
                                                        </span>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label"></label>
                                            <div class="col col-lg-9">
                                                <label class="checkbox-inline">
                                                    <input type="checkbox" id="imagem_fundo_padrao"
                                                           name="imagem_fundo_padrao" value="1" autocomplete="off">
                                                    Usar imagem de
                                                    fundo padrão
                                                </label>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 col-lg-2 control-label">Assinatura
                                                Digital</label>
                                            <div class="col-sm-9 col-lg-10 controls">
                                                <!--<input type="file" name="assinatura-digital" class="form-control"  accept="image/*"/>-->
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                             alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <span class="btn btn-white btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="assinatura-digital" class="default"
                                                                   accept="image/*"/>
                                                        </span>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label">URL</label>
                                        <div class="col-sm-9 col-lg-10 controls">
                                            <input type="text" name="url" placeholder="URL" value=""
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label"></label>
                                        <div class="col-sm-9 col-lg-10 controls">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="visualizacao_pilula_conhecimento"
                                                       name="visualizacao_pilula_conhecimento" value="1"> Mostrar
                                                Pílulas de Conhecimento na tela inicial
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-3 col-lg-2 control-label"></label>
                                        <div class="col-sm-9 col-lg-10 controls">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="visualizacao_rodape"
                                                       name="visualizacao_rodape" value="1"> Mostrar rodapé na página de
                                                login
                                            </label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2">
                                            <button type="submit" name="submit" class="btn btn-primary"><i
                                                        class="fa fa-save"></i> Cadastrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($this->session->userdata('empresa') === '78'): ?>
                                    <fieldset>
                                        <legend>
                                            <small>Sistema de gerenciamento de acesso à funcionalidades da
                                                Plataforma
                                            </small>
                                        </legend>
                                        <ul id="tree">
                                            <li>
                                                <input type="checkbox">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;&ensp;Lista
                                                de Pendências
                                                <ul>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[PAPD][]"
                                                               value="501">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Gerenciar
                                                        pacientes
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[PAPD][]"
                                                               value="502">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Gestão
                                                        Atividades/Deficiências
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[PAPD][]"
                                                               value="503">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Relatório
                                                        Totalização Mensal
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[PAPD][]"
                                                               value="510">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Gerenciar
                                                        Atendimentos
                                                    </li>
                                                </ul>
                                            </li>
                                            <li>
                                                <input type="checkbox">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;&ensp;Gestão
                                                Operacional ST
                                                <ul>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ST][]" value="401">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Gestão de
                                                        Contratos
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ST][]" value="402">
                                                        <i class="glyphicon glyphicon-file text-info"></i>
                                                        Totalização Mensal
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ST][]" value="403">
                                                        <i class="glyphicon glyphicon-file text-info"></i>
                                                        Relatórios
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ST][]" value="410">
                                                        <i class="glyphicon glyphicon-file text-info"></i>
                                                        Apontamentos Diários
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </fieldset>
                                <?php endif; ?>
                                <div class="row">
                                    <fieldset>
                                        <legend>
                                            <small>Sistema de gerenciamento de acesso à funcionalidades da Plataforma
                                            </small>
                                        </legend>
                                        <ul id="tree">
                                            <li>
                                                <input type="checkbox" name="hash_acesso[PD]" value="11">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Lista de Pendências | To Do
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[SA]" value="23">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Scheduler - Atividades
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[EO]" value="24">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Estrutura Organizacional
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[JD]" value="13">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Job Descriptor
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[GP]" value="12">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Pessoas
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[PS]" value="14">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão Processos Seletivos
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[FE]" value="16">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão Frequências/Eventos
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[PC]" value="15">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Programas de Capacitação
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[DO]" value="16">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Documentos
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[AS]" value="17">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Ferramentas de Assessment
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[DE]" value="18">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Desempenho
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[PE]" value="19">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Pesquisas
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[OS]" value="20">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Ordens de Serviço
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[GC]" value="26">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão Comercial
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[FA]" value="21">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Facilities
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[OR]" value="22">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Compras
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[DM]" value="27">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Processos de Dimensionamento
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[RG]" value="25">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Relatórios de Gestão
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[PJ]" value="24">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de PJ
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[PL]" value="22">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão da Plataforma
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[IM]" value="30">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;
                                                Gestão de Implantações
                                            </li>
                                            <li>
                                                <input type="checkbox" name="hash_acesso[ES]">
                                                <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                Estratégica
                                                <ul>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="101">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Internal
                                                        Factor
                                                        Evaluation (IFE)
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="102">
                                                        <i class="glyphicon glyphicon-file text-info"></i> External
                                                        Factor
                                                        Evaluation (EFE)
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="103">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Análise SWOT
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="104">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Chave de
                                                        Sucesso
                                                        - Critical Factor Evaluation (CFE)
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="105">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Análise da
                                                        concorrência - Multicritérios
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="106">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Mapa de
                                                        Percepção
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="107">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz ADL -
                                                        Analise da posição competitiva das empresas
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="108">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz de
                                                        Lucratividade X Produtos X Clientes
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="109">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz GE -
                                                        Atratividade Indústria X Força Negócio
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="110">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Análise da
                                                        estrutura das indústrias
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="111">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Análise das
                                                        forças competitivas de uma indústria
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="112">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Análise da
                                                        elasticidade de demanda
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="113">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Análise do
                                                        ponto
                                                        de equilíbrio
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="114">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz de
                                                        tomada
                                                        de decisão
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="115">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz de
                                                        Maturidade Digital das empresas
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="116">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz BCG
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="117">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Matriz do
                                                        Ciclo
                                                        de Vida do Portifólio
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="118">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Estrutura das
                                                        Indústrias
                                                    </li>
                                                    <li>
                                                        <input type="checkbox" name="hash_acesso[ES][]" value="119">
                                                        <i class="glyphicon glyphicon-file text-info"></i> Mapa de
                                                        Grupos
                                                    </li>
                                                </ul>
                                            </li>
                                        </ul>
                                    </fieldset>
                                </div>
                                <?= form_close(); ?>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
        <!-- page end-->
    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css') ?>">
<!-- Js -->
<script>

    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Cadastrar Empresa';
    });

    $('#tree input[type="checkbox"]').change(function (e) {

        let checked = $(this).prop("checked"),
            container = $(this).parent(),
            siblings = container.siblings();

        container.find('input[type="checkbox"]').prop({
            indeterminate: false,
            checked: checked
        });

        function checkSiblings(el) {

            let parent = el.parent().parent(),
                all = true;

            el.siblings().each(function () {
                return all = ($(this).children('input[type="checkbox"]').prop("checked") === checked);
            });

            if (all && checked) {

                parent.children('input[type="checkbox"]').prop({
                    indeterminate: false,
                    checked: checked
                });

                checkSiblings(parent);

            } else if (all && !checked) {

                parent.children('input[type="checkbox"]').prop("checked", checked);
                parent.children('input[type="checkbox"]').prop("indeterminate", (parent.find('input[type="checkbox"]:checked').length > 0));
                checkSiblings(parent);

            } else {

                el.parents("li").children('input[type="checkbox"]').prop({
                    indeterminate: true,
                    checked: false
                });

            }

        }

        checkSiblings(container);
    });

    $('#imagem_fundo_padrao').on('change', function () {
        $('[name="imagem_fundo"]').prop('disabled', $(this).is(':checked'));
    });

</script>

<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>

<?php require_once 'end_html.php'; ?>
