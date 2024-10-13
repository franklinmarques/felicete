<?php require_once 'header.php'; ?>
<style>
    .jstree-defaulto {
        color: #31708f;
    }

    .jstree-warning {
        color: #f0ad4e;
    }

    .nav > li > a {
        position: relative;
        display: block;
        padding: 10px 8px;
    }

    .btn-primary {
        background-color: #337ab7 !important;
        border-color: #2e6da4 !important;
        color: #fff;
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
                        <i class="fa fa-user-plus"></i> Cadastrar novo colaborador CLT
                    </header>
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist" style="font-size: small; font-weight: bolder;">
                            <li role="presentation" class="active">
                                <a href="#dados" aria-controls="dados" role="tab" data-toggle="tab">Cadastro</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Escala Trabalho</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Prog.
                                    Integração</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Per. Experiência</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Exam. Periódicos</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Treinamentos</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Afastamentos</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Avaliações</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Faltas/Atrasos</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">PDIs</a>
                            </li>
                            <li role="presentation" class="disabled">
                                <a href="#">Documentos</a>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="dados">

                                <?= form_open_multipart('funcionario/cadastrar', 'id="form" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="row">
                                    <br>
                                    <label class="col-xs-3 control-label">Total de colaboradores</label>
                                    <div class="col-xs-7">
                                        <label class="visible-xs"></label>
                                        <?php if ($qtde_max_colaboradores === 'sem limite' or $qtde_colaboradores < $qtde_max_colaboradores): ?>
                                        <p class="bg-info text-info" style="padding: 5px;">
                                            <?php else: ?>
                                        <p class="bg-danger text-danger" style="padding: 5px;">
                                            <?php endif; ?>
                                            <small>Já cadastrados: <strong><?= $qtde_colaboradores; ?></strong>
                                            </small>
                                            <br>
                                            <small>Permitidos para esta licença:
                                                <strong><?= $qtde_max_colaboradores; ?></strong></small>
                                        </p>
                                        <br>
                                    </div>
                                    <div class="col-xs-2 text-right">
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i>
                                            Cadastrar
                                        </button>
                                    </div>
                                </div>
                                <h4>DADOS PESSOAIS</h4>
                                <hr style="margin-top: 5px; border-top-color: #333333;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome <span
                                                        class="text-danger">*</span></label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('funcionario', $funcionarios, '', 'class="combobox form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Data nascimento</label>
                                            <div class="col-xs-4 controls">
                                                <input type="text" name="data_nascimento" placeholder="dd/mm/aaaa"
                                                       value="00/00/0000" class="form-control text-center date"/>
                                            </div>
                                            <label class="col-xs-1 control-label">Sexo</label>
                                            <div class="col-xs-4 controls">
                                                <?= form_dropdown('sexo', $sexo, '', 'class="form-control"') ?>
                                                <!--<select name="sexo" class="form-control">
                                                    <option value="">selecione...</option>
                                                    <option value="M">Masculino</option>
                                                    <option value="F">Feminino</option>
                                                </select>-->
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome da mãe</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="nome_mae" placeholder="Nome da mãe"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome do pai</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="nome_pai" placeholder="Nome do pai"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">RG</label>
                                            <div class="col-xs-9 controls">
                                                <input id="rg" type="text" name="rg" placeholder="RG" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">CPF</label>
                                            <div class="col-xs-9 controls">
                                                <input id="cpf" type="text" name="cpf" placeholder="CPF" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">CNPJ</label>
                                            <div class="col-xs-9 controls">
                                                <input id="cnpj" type="text" name="cnpj" placeholder="CNPJ" value=""
                                                       class="form-control" disabled=""/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">PIS</label>
                                            <div class="col-xs-9 controls">
                                                <input id="pis" type="text" name="pis" placeholder="PIS" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Cabeçalho relatório</label>
                                            <div class="col-xs-9 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img
                                                                src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                                alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <div class="btn btn-default btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="foto_descricao" class="default"
                                                                   accept="image/*"/>
                                                        </div>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                        <br>
                                                        <span class="help-inline"><i>Dimensão máxima permitida (em pixels): 1800x160</i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">E-mail <span
                                                        class="text-danger">*</span></label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="email" placeholder="E-mail" value=""
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Senha <span
                                                        class="text-danger">*</span></label>
                                            <div class="col-xs-9 controls">
                                                <input type="password" name="senha" placeholder="Senha" value=""
                                                       class="form-control" autocomplete="new-password"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Confirmar Senha <span
                                                        class="text-danger">*</span></label>
                                            <div class="col-xs-9 controls">
                                                <input type="password" name="confirmarsenha"
                                                       placeholder="Confirmar Senha" value=""
                                                       class="form-control" autocomplete="new-password"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Assinatura digital</label>
                                            <div class="col-xs-9 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img
                                                                src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                                alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <div class="btn btn-default btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="assinatura_digital" class="default"
                                                                   accept="image/*"/>
                                                        </div>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Logo</label>
                                            <div class="col-xs-9 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <img
                                                                src="http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                                                alt=""/>
                                                    </div>
                                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                                         style="width: auto; height: 150px;"></div>
                                                    <div>
                                                        <div class="btn btn-default btn-file">
                                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar Imagem</span>
                                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                            <input type="file" name="foto" class="default"
                                                                   accept="image/*"/>
                                                        </div>
                                                        <a href="#" class="btn btn-danger fileinput-exists"
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i>
                                                            Remover</a>
                                                        <br>
                                                        <span class="help-inline"><i>Dimensão máxima permitida (em pixels): 220x160</i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <h4>LOCALIZAÇÃO</h4>
                                <hr style="margin-top: 5px; border-top-color: #333333;">
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">CEP</label>
                                    <div class="col-sm-4">
                                        <div class="input-group">
                                            <input type="text" name="cep" id="cep" placeholder="CEP residencial"
                                                   value="" class="form-control"/>
                                            <span class="input-group-btn">
                                            <button class="btn btn-info" id="btnConsultarCep" type="button"
                                                    onclick="consultarCep();">
                                                <i class="glyphicon glyphicon-search"></i> Consultar CEP
                                            </button>
                                        </span>
                                        </div>
                                    </div>
                                    <label class="col-sm-1 control-label">Telefone(s)</label>
                                    <div class="col-sm-6 controls">
                                        <input type="text" name="telefone" placeholder="Telefone(s)" value=""
                                               class="form-control tags" data-role="tagsinput"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">Endereço</label>
                                    <div class="col-sm-8 controls">
                                        <input type="text" name="endereco"
                                               placeholder="Endereço residencial (rua, avenida...)" value=""
                                               class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Número</label>
                                    <div class="col-sm-2 controls">
                                        <input type="text" name="numero" value="" class="form-control inteiro"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">Compl.</label>
                                    <div class="col-sm-5 controls">
                                        <input type="text" name="complemento" placeholder="Complemento" value=""
                                               class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Bairro</label>
                                    <div class="col-sm-5 controls">
                                        <input type="text" name="bairro" placeholder="Bairro" value=""
                                               class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">Estado</label>
                                    <div class="col-sm-2 controls">
                                        <?= form_dropdown('id_estado', $estados, '', 'class="form-control" onchange="consultarCidades();"'); ?>
                                    </div>
                                    <label class="col-sm-1 control-label">Cidade</label>
                                    <div class="col-sm-5 controls">
                                        <select name="id_cidade" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Município trabalho</label>
                                    <div class="col-sm-7 controls">
                                        <input type="text" name="municipio" placeholder="Nome do município de trabalho"
                                               value="" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Local de trabalho</label>
                                    <div class="col-sm-7 controls">
                                        <input type="text" name="local_trabalho" placeholder="Local de trabalho"
                                               value="" class="form-control"/>
                                    </div>
                                </div>
                                <br>
                                <h4>DADOS CADASTRAIS</h4>
                                <hr style="margin-top: 5px; border-top-color: #333333;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Matrícula</label>
                                            <div class="col-xs-3 controls">
                                                <input name="matricula" type="text" placeholder="Matrícula"
                                                       value="" class="form-control"/>
                                            </div>
                                            <label class="col-xs-2 control-label">Cód. PJ</label>
                                            <div class="col-xs-4 controls">
                                                <input name="codigo_pj" type="text" placeholder="Código PJ"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Status</label>
                                            <div class="col-xs-6 controls">
                                                <?= form_dropdown('status', $status, USUARIO_ATIVO, 'class="form-control"') ?>
                                                <!--<select name="status" class="form-control">
                                                    <option value="1">Ativo</option>
                                                    <option value="12">Ativar</option>
                                                    <option value="3">Em experiência</option>
                                                    <option value="4">Em desligamento</option>
                                                    <option value="5">Desligado</option>
                                                    <option value="6">Afastado (maternidade)</option>
                                                    <option value="7">Afastado (aposentadoria)</option>
                                                    <option value="8">Afastado (auxílio doença - INSS)</option>
                                                    <option value="11">Afastado (auxílio doença - atestado)</option>
                                                    <option value="9">Afastado (acidente)</option>
                                                    <option value="10">Desistiu da vaga</option>
                                                    <option value="13">Distrato temporário</option>
                                                    <option value="14">Distrato</option>
                                                </select>-->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Tipo vínculo</label>
                                            <div class="col-xs-4 controls">
                                                <?= form_dropdown('tipo_vinculo', $tipo_vinculo, 1, 'class="form-control" style="background-color: #ec971f"') ?>
                                                <!--<select name="tipo_vinculo" class="form-control"
                                                        style="background-color: #ec971f">
                                                    <option value="1">CLT</option>
                                                    <option value="2">MEI</option>
                                                    <option value="7">MEI - Esporádico</option>
                                                    <option value="3">PJ</option>
                                                    <option value="4">Autônomo</option>
                                                    <option value="5">ME</option>
                                                    <option value="6">LTDA</option>
                                                    <option value="8">Teste</option>
                                                </select>-->
                                            </div>
                                            <div class="col-xs-5 controls">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" name="possui_apontamento_horas"
                                                               value="1">
                                                        Apontamento de horas
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" name="faz_somente_apontamento" value="1">
                                                        Faz apenas apontamento
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Cargo</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('cargo', $cargo, '', 'class="form-control cargo_funcao"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Função</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('funcao', $funcao, '', 'class="form-control cargo_funcao"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Contrato</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('contrato', $contrato, '', 'class="combobox form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Centro de custo</label>
                                            <div class="col-xs-6 controls">
                                                <?= form_dropdown('centro_custo', $centro_custo, '', 'class="combobox form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome do cartão VT</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="nome_cartao"
                                                       placeholder="Nome do cartão Vale Transporte"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Endereço IP 1</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="endereco_ip1" placeholder="Endereço IP 1"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Endereço IP 2</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="endereco_ip2" placeholder="Endereço IP 2"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label text-nowrap">Geolocalização 1</label>
                                            <div class="col-xs-9 controls">
                                                <div class="input-group">
                                                    <input type="text" name="geolocalizacao_1" class="form-control"
                                                           placeholder="Latitude, longitude">
                                                    <span class="input-group-btn">
        												<button class="btn btn-info" id="btn_geolocalizacao_1"
                                                                onclick="obter_geolocalizacao('1')"
                                                                type="button">Obter posição atual</button>
      												</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label text-nowrap">Geolocalização 2</label>
                                            <div class="col-xs-9 controls">
                                                <div class="input-group">
                                                    <input type="text" name="geolocalizacao_2" class="form-control"
                                                           placeholder="Latitude, longitude">
                                                    <span class="input-group-btn">
        												<button class="btn btn-info" id="btn_geolocalizacao_2"
                                                                onclick="obter_geolocalizacao('2')"
                                                                type="button">Obter posição atual</button>
      												</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Observações gerais
                                                (histórico)</label>
                                            <div class="col-xs-9 controls">
                                                    <textarea name="observacoes_historico"
                                                              class="form-control"></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Departamento</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('depto', $depto, '', 'class="form-control estrutura"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Área/cliente</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('area', $area, '', 'class="form-control estrutura"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Setor/unidade</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('setor', $setor, '', 'class="form-control estrutura"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Razão social</label>
                                            <div class="col-xs-9 controls">
                                                <input name="razao_social" type="text" placeholder="Razão social"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome fantasia</label>
                                            <div class="col-xs-9 controls">
                                                <input name="nome_fantasia" type="text" placeholder="Nome fantasia"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nível de acesso</label>
                                            <div class="col-xs-6 controls">
                                                <?= form_dropdown('nivel_acesso', $nivel_acesso, NIVEL_ACESSO_COLABORADOR_CLT, 'class="form-control"') ?>
                                                <!--<select name="nivel_acesso" class="form-control">
                                                    <option value="1">Administrador</option>
                                                    <option value="22">Autônomo</option>
                                                    <option value="5">Cliente</option>
                                                    <option value="4" selected>Colaborador CLT</option>
                                                    <option value="21">Colaborador LTDA</option>
                                                    <option value="20">Colaborador ME</option>
                                                    <option value="16">Colaborador MEI</option>
                                                    <option value="14">Colaborador PJ</option>
                                                    <option value="9">Coordenador</option>
                                                    <option value="13">Cuidador Comunitário</option>
                                                    <option value="18">Diretor</option>
                                                    <option value="11">Encarregado</option>
                                                    <option value="8">Gerente</option>
                                                    <option value="3">Gestor</option>
                                                    <option value="12">Líder</option>
                                                    <option value="2">Multiplicador</option>
                                                    <option value="7">Presidente</option>
                                                    <option value="15">Representante</option>
                                                    <option value="6">Selecionador</option>
                                                    <option value="10">Supervisor</option>
                                                    <option value="19">Supervisor requisitante</option>
                                                    <option value="17">Vistoriador</option>
                                                    <option value="23">Fornecedor</option>
                                                </select>-->
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Data de admissão</label>
                                            <div class="col-xs-4 controls">
                                                <input type="text" name="data_admissao" id="data_admissao"
                                                       placeholder="dd/mm/aaaa" value="00/00/0000"
                                                       class="form-control text-center date"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Valor Vale Transporte</label>

                                            <div class="col-xs-5 controls">
                                                <input type="text" name="valor_vt" placeholder="Valor VT"
                                                       value="" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Banco horas</label>
                                            <div class="col-xs-3 controls">
                                                <input name="banco_horas_icom" class="form-control text-center horas"
                                                       value="" placeholder="hh:mm">
                                            </div>
                                            <label class="col-xs-3 control-label">Banco horas 2</label>
                                            <div class="col-xs-3 controls">
                                                <input name="banco_horas_icom_2" class="form-control text-center horas"
                                                       value="" placeholder="hh:mm">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Página inicial</label>
                                            <div class="col-xs-12 col-sm-9 controls">
                                                <div class="input-group">
                                                    <span class="input-group-addon hidden-xs"
                                                          id="pagina_inicial_addon"><?= base_url() ?></span>
                                                    <input type="text" class="form-control" name="pagina_inicial"
                                                           placeholder="Ex.: home"
                                                           aria-describedby="pagina_inicial_addon">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-xs-9 col-xs-offset-3 controls">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" name="recolher_menu" value="1"> Recolher
                                                        menu ao iniciar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                                <h4>DADOS BANCÁRIOS</h4>
                                <hr style="margin-top: 5px; border-top-color: #333333;">
                                <div class="row">
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Nome banco</label>
                                        <div class="col-xs-9 controls">
                                            <input type="text" name="nome_banco" placeholder="Nome do banco"
                                                   value="" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Agência</label>
                                        <div class="col-xs-4 controls">
                                            <input type="text" name="agencia_bancaria"
                                                   placeholder="Agência bancária"
                                                   value="" class="form-control"/>
                                        </div>
                                        <label class="col-xs-1 control-label">Conta</label>
                                        <div class="col-xs-4 controls">
                                            <input type="text" name="conta_bancaria"
                                                   placeholder="Conta bancária"
                                                   value="" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Operação conta</label>
                                        <div class="col-xs-9 controls">
                                            <input type="text" name="operacao_conta_bancaria"
                                                   placeholder="Operação conta bancária"
                                                   value="" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Pessoa conta</label>
                                        <div class="col-xs-2 controls">
                                            <?= form_dropdown('pessoa_conta_bancaria', $pessoa_conta_bancaria, '', 'class="form-control"') ?>
                                            <!--<select name="pessoa_conta_bancaria" class="form-control">
                                                <option value="">selecione...</option>
                                                <option value="F">Pessoa física</option>
                                                <option value="J">Pessoa jurídica</option>
                                            </select>-->
                                        </div>
                                        <label class="col-xs-1 control-label">Tipo conta</label>
                                        <div class="col-xs-2 controls">
                                            <?= form_dropdown('tipo_conta_bancaria', $tipo_conta_bancaria, '', 'class="form-control"') ?>
                                            <!--<select name="tipo_conta_bancaria" class="form-control">
                                                <option value="">selecione...</option>
                                                <option value="C">Corrente</option>
                                                <option value="P">Poupança</option>
                                            </select>-->
                                        </div>
                                        <label class="col-xs-1 control-label">Chave PIX</label>
                                        <div class="col-xs-3 controls">
                                            <input name="chave_pix" class="form-control">
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div id="box-progresso" style="display: none;">
                                        <div class="form-group">
                                            <label class="col-xs-2 control-label">&nbsp;</label>
                                            <div class="col-xs-10 controls">
                                                <div id="progresso" class="progress progress-mini pbar">
                                                    <div
                                                            class="progress-bar progress-bar-success ui-progressbar-value"
                                                            style="width:0%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <div class="col-xs-10 col-xs-offset-2">
                                            <button type="submit" name="submit" class="btn btn-success"><i
                                                        class="fa fa-save"></i> Cadastrar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <?php if ($this->session->userdata('empresa') === '78' or 1): ?>
                                        <fieldset>
                                            <legend>
                                                <small>Sistema de gerenciamento de acesso à funcionalidades da
                                                    Plataforma
                                                </small>
                                            </legend>
                                            <ul id="tree">
                                                <li>
                                                    <input type="checkbox"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão Administrativa
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[GFE][]"
                                                                   value="131">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Eventos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[GFE][]"
                                                                   value="132">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Produtos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[GFE][]"
                                                                   value="133">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Pacientes
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="10"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Lista
                                                    de pendências | To Do
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="11"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Scheduler
                                                    - Atividades
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="12"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Estrutura
                                                    Organizacional
                                                </li>
                                                <li>
                                                    <input type="checkbox"> <i
                                                            class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Job
                                                    Descriptor
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[JOBD][]"
                                                                   value="131">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Descritivos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[JOBD][]"
                                                                   value="132">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Página de Respondentes
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão de
                                                    Pessoas
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="100">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Adicionar Colaborador (CLT/PJ)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="101">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Colaboradores (CLT/PJ)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="102">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Importar Colaboradores (CLT)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="103">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório de Exames Periódicos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="104">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório de Afastamentos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="105">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório de Admissões
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="106">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório de Demissões
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="107">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Lista de Aniversariantes
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="108">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Alocação Treinamentos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="109">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Status Avaliações Experiência
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="110">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Status Avaliações Periódicas
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FNC][]"
                                                                   value="111">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            PDI - Planos de Desenvolvimento Individuais
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    Processos Seletivos
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="100">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Modelos de Testes Online
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="101">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            E-mails - De Apoio
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="102">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Banco de Candidatos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="103">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Vagas Publicadas
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="104">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Visualizar Vagas Publicadas
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="105">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Fontes/Aprovadores
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="106">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório de Gestão
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="107">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Texto E-mail Apoio
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[SEL][]"
                                                                   value="108">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Processos Seletivos
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[RP][]" value="1"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gerenciar
                                                    Requisições
                                                    Pessoal
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="16"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    Frequências/Eventos
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="17"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Programas
                                                    de Capacitação
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="18"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    de Documentos
                                                </li>
                                                <!--<li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="19"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Ferramentas
                                                    de Assessment
                                                </li>-->
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Ferramentas
                                                    de Assessment
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="190">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Modelos de Pesquisa/Assessment
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="191">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Personalidade - Eneagrama
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="192">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Personalidade - Jung
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="193">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Personalidade - Estilos LIFO
                                                        </li>
                                                        <hr style="margin: 5px; border: 1px solid #d6d6d6;">
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="194">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Personalidade - LIFO (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="195">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Personalidade - Jung (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="196">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Personalidade - Eneagrama (Usuário)
                                                        </li>
                                                        <!--<li>
                                                            <input type="checkbox" name="hash_acesso[ASS][]"
                                                                   value="197">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Potencial - NineBox (Usuário)
                                                        </li>-->
                                                    </ul>
                                                </li>
                                                <!--<li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="20"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    de Desempenho
                                                </li>-->
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão de
                                                    Desempenho
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="180">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Mapeamento de competências
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="181">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliações por competências
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="182">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Modelos de avaliações
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="183">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliações período experiência
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="184">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliações periódicas desempenho
                                                        </li>
                                                        <hr style="margin: 5px; border: 1px solid #d6d6d6;">
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="200">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliação período experiência (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="201">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Status avaliações experiência (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="202">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliações periódicas (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="203">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliações de desempenho (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="204">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Status avaliações periódicas (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[DES][]"
                                                                   value="205">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Avaliações por competencias (Usuário)
                                                        </li>
                                                    </ul>
                                                </li>
                                                <!--<li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="21"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    de Pesquisas
                                                </li>-->
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão de
                                                    Pesquisas
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PES][]"
                                                                   value="210">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Pesquisa de Clima Organizacional
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PES][]"
                                                                   value="211">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Pesquisa de Perfil Profissional
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PES][]"
                                                                   value="212">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Modelos de Pesquisa/Assessment
                                                        </li>
                                                        <hr style="margin: 5px; border: 1px solid #d6d6d6;">
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PES][]"
                                                                   value="213">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Clima Organizacional (Usuário)
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PES][]"
                                                                   value="214">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Perfil Profissional - Pessoal (Usuário)
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão de
                                                    Facilities
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="820">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Item de vistoria/manutenção
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="821">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Cadastro estrutural
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="822">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Modelos de vistorias/manutenções
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="823">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar vistorias
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="824">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar manutenções
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="825">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Contas mensais de facilities
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[FAC][]"
                                                                   value="826">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar fornecedores
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão de
                                                    Compras
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ORC][]"
                                                                   value="850">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar fornecedores
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ORC][]"
                                                                   value="851">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar orçamentos/entregas
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ORC][]"
                                                                   value="852">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Requisições compras/orçamentos
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="22"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gerenciar
                                                    Ordens de Serviço
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    Comercial
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[COM][]"
                                                                   value="809">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar produtos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[COM][]"
                                                                   value="810">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar clientes
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[COM][]"
                                                                   value="811">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar propostas
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[COM][]"
                                                                   value="812">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[COM][]"
                                                                   value="813">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Modelos de propostas
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[COM][]"
                                                                   value="814">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Portal ICOM
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="24"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    de PJs
                                                </li>
                                                <br>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional PAPD (Programa de Apoio a Pessoa com Deficiência -
                                                    Barueri)
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="501">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar
                                                            pacientes
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="502">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão
                                                            Atividades/Deficiências
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="503">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório
                                                            Totalização
                                                            Mensal
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="504">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Requisição de Pessoal
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="510">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar
                                                            Atendimentos
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional ST (Serviços Terceirizados)
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ST][]"
                                                                   value="401">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão de
                                                            Contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ST][]"
                                                                   value="402">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Totalização
                                                            Mensal
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ST][]"
                                                                   value="403">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatórios
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ST][]"
                                                                   value="410">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Apontamentos
                                                            Diários
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional CD (Cuidadores)
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[CD][]"
                                                                   value="601">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão de
                                                            Contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[CD][]"
                                                                   value="602">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Totalização
                                                            Mensal
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[CD][]"
                                                                   value="603">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatórios
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[CD][]"
                                                                   value="610">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Apontamentos
                                                            Diários
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional EI (Educação Inclusiva)
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[EI][]"
                                                                   value="701">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão de
                                                            Contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[EI][]"
                                                                   value="702">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Totalização
                                                            Mensal
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[EI][]"
                                                                   value="703">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatórios
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[EI][]"
                                                                   value="710">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Apontamentos
                                                            Diários
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional Libras
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[LIBRAS][]"
                                                                   value="801">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão de Eventos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[LIBRAS][]"
                                                                   value="802">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Produtos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[LIBRAS][]"
                                                                   value="803">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Clientes
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[LIBRAS][]"
                                                                   value="804">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Requisição de Pessoal
                                                        </li>
                                                    </ul>
                                                </li>
                                                <li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional ICOM
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="805">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar Apontamentos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="806">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Requisição de Pessoal
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="807">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Recursos de Apoio SP
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="808">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Recursos de Apoio OP
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="809">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Configuração de Pesos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="810">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Configuração de Parâmetros Comportamentais
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="811">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Configuração de Parâmetros Qualificativos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ICOM][]"
                                                                   value="812">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Configuração de Parâmetros Quantitativos
                                                        </li>
                                                    </ul>
                                                </li>
                                            </ul>
                                        </fieldset>
                                    <?php endif; ?>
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
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-combobox/css/bootstrap-combobox.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css"); ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Cadastrar  novo colaborador CLT';
    });
</script>

<script src="<?= base_url("assets/js/bootstrap-combobox/js/bootstrap-combobox.js"); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js"); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let table;

    $('.tags').tagsInput({width: 'auto', defaultText: 'Telefone', placeholderColor: '#999', delimiter: '/'});
    $('.date').mask('00/00/0000');
    $('.hora').mask('###00:00', {reverse: true});
    // $('#rg').mask('00.000.000-0', {reverse: true});
    $('#cpf').mask('000.000.000-00', {reverse: true});
    $('#cnpj').mask('00.000.000/0000-00', {reverse: true});
    $('#pis').mask('00.000.000.000', {reverse: true});
    $('#cep').mask('00000-000');
    $('.inteiro').mask('00000000000');

    $(document).ready(function () {
        $('.combobox').combobox();
    });


    $('select[name="nivel_acesso"]').on('change', function () {
        if (['2', '4', '5', '6', '12', '14', '15', '16', '17'].indexOf(this.value) > 0) {
            $('#tree input[type="checkbox"]').prop('checked', false).trigger('change');
        }
    });


    $('#tree input[type="checkbox"]').change(function (e) {

        var checked = $(this).prop("checked"),
            container = $(this).parent(),
            siblings = container.siblings();

        container.find('input[type="checkbox"]').prop({
            indeterminate: false,
            checked: checked
        });

        function checkSiblings(el) {

            var parent = el.parent().parent(),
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


    $('.estrutura').on('change', function () {
        $.ajax({
            url: '<?= site_url('funcionario/atualizar_estrutura') ?>',
            type: 'POST',
            dataType: 'JSON',
            data: {
                depto: $('#form [name="depto"]').val(),
                area: $('#form [name="area"]').val(),
                setor: $('#form [name="setor"]').val()
            },
            success: function (json) {
                $('#form [name="area"]').html($(json.area).html());
                $('#form [name="setor"]').html($(json.setor).html());
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });


    $('.cargo_funcao').on('change', function () {
        $.ajax({
            url: '<?= site_url('funcionario/atualizar_cargo_funcao') ?>',
            type: 'POST',
            dataType: 'JSON',
            data: {
                cargo: $('#form [name="cargo"]').val(),
                funcao: $('#form [name="funcao"]').val()
            },
            success: function (json) {
                $('#form [name="funcao"]').html($(json.funcao).html());
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });


    $('[name="tipo_vinculo"]').on('change', function () {
        if (this.value === '1') {
            $('#cnpj').prop('disabled', true);
            // $('#cpf, #pis').prop('disabled', false);
            $('#pis').prop('disabled', false);
        } else {
            $('#cnpj').prop('disabled', false);
            // $('#cpf, #pis').prop('disabled', true);
            $('#pis').prop('disabled', true);
        }
    });


    /*$('[name="status"]').on('change', function () {
        var email = $('[name="email"]').val();
        if (this.value === '5') {
            if (email.length > 0) {
                $('[name="email"]').val('d' + email);
            }
        } else {
            $('[name="email"]').val(email.replace(/^d/g, ''));
        }
    });*/


    function obterGeolocalizacao(ndex) {
        if (index === '1') {
            $('#btn_geolocalizacao_1').text('Obtendo a posição...');
        } else if (index === '2') {
            $('#btn_geolocalizacao_2').text('Obtendo a posição... ');
        } else {
            return false;
        }
        $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').prop('disabled', true);
        if (navigator.geolocation) {
            showPosition = function (position) {
                $('#form [name="geolocalizacao_' + index + '"]').val(position.coords.latitude.toFixed(4) + ', ' + position.coords.longitude.toFixed(4));
                $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').text('Obter posição atual').prop('disabled', false);
            }
            showError = function (error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        alert('Permissão negada.');
                        break;
                    case error.POSITION_UNAVAILABLE:
                        alert('Posição indisponível.');
                        break;
                    case error.TIMEOUT:
                        alert('A requisição expirou.');
                        break;
                    case error.UNKNOWN_ERROR:
                        alert('Ocorreu um erro desconhecido.');
                        break;
                }
                $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').text('Obter posição atual').prop('disabled', false);
            }
            navigator.geolocation.getCurrentPosition(showPosition, showError, {'enableHighAccuracy': true});
        } else {
            alert('A geolocalização não é suportada pelo navegador.');
            $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').text('Obter posição atual').prop('disabled', false);
        }
    }


    function consultarCidades() {
        let id_estado = $('#form [name="id_estado"]').val();
        $.ajax({
            'url': '<?= site_url('funcionario/filtrar_cidades') ?>',
            'type': 'POST',
            'data': {'id_estado': id_estado},
            'dataType': 'json',
            'beforeSend': function () {
                $('#form [name="id_estado"], #form [name="id_cidade"]').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form [name="id_cidade"]').html($(json.cidades).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#form [name="id_estado"], #form [name="id_cidade"]').attr('disabled', false);
            }
        });
    }


    function consultarCep() {
        let cep = $('#cep').val();
        if (cep.length === 0) {
            alert('O campo CEP está vazio.');
            return false
        }
        $.ajax({
            'url': '<?= site_url('funcionario/consultar_cep') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'cep': cep},
            'beforeSend': function () {
                $('#btnConsultarCep').html('<i class="glyphicon glyphicon-search"></i> Consultando...');
                $('#form [name="id_estado"], #form [name="id_cidade"]').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert('CEP não encontrado.');
                } else {
                    $('#form [name="endereco"]').val(json.endereco);
                    $('#form [name="numero"]').val(json.numero);
                    $('#form [name="complemento"]').val(json.complemento);
                    $('#form [name="bairro"]').val(json.bairro);
                    $('#form [name="id_estado"]').val(json.id_estado);
                    $('#form [name="id_cidade"]').html($(json.cidades).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#btnConsultarCep').html('<i class="glyphicon glyphicon-search"></i> Consultar CEP');
                $('#form [name="id_estado"], #form [name="id_cidade"]').attr('disabled', false);
            }
        });
    }

</script>

<?php require_once 'end_html.php'; ?>
