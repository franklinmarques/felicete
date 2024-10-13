<?php require_once 'header.php'; ?>

<style>

    .btn-primary {
        background-color: #337ab7 !important;
        border-color: #2e6da4 !important;
        color: #fff;
    }

    label.control-label {
        font-weight: bold;
    }

    #tab_escolaridade li a {
        font-weight: bold;
    }

    ul.nav-pills li a {
        border: 1px solid #ccc;
        font-size: 12px;
        font-weight: bold;
        border-radius: 20px;
    }

    ul.nav-tabs li.active a,
    ul.nav-pills li.active a
    {
        border-color: #2e6da4;
        font-weight: bold;
    }

    ul.nav-pills.visible-xs li {
        margin: 0 2px !important;
    }

    ul.nav-pills.visible-xs li a {
        font-size: 11px;
        padding: 7px 6px;
    }

    #modal_vaga .modal-content {
        max-width: 94vw;
    }

    ul.nav-pills li.disable a {
        color: #777;
        text-decoration: none;
        background-color: transparent;
        cursor: not-allowed;
    }

    ul.nav-pills li.disable.active a {
        background-color: #78a6ce;
        border: 1px solid #77a5cd;
        color: #fdfdfd;
        border-radius: 4px;
    }

</style>

<?php //echo $this->session->userdata('id'); ?>

<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <!--<ul class="nav nav-tabs nav-tabs-justified" role="tablist"
                    style="font-size: 14px; font-weight: bolder;">
                    <li role="presentation" class="active">
                        <a href="#ver_vagas" aria-controls="ver_vagas" role="tab" data-toggle="tab"
                           style="padding:10px 7px;">Vagas</a>
                    </li>
                    <li role="presentation">
                        <a href="#meu_cadastro" aria-controls="meu_cadastro" role="tab" data-toggle="tab"
                           style="padding:10px 7px;">Cadastro</a>
                    </li>
                    <li role="presentation">
                        <a href="#meus_testes" aria-controls="meu_testes" role="tab" data-toggle="tab"
                           style="padding:10px 7px;">Processos seletivos</a>
                    </li>
                    <li role="presentation">
                        <a href="#desconectar" aria-controls="desconectar" role="tab" data-toggle="tab"
                           style="padding:10px 7px;">Sair</a>
                    </li>
                </ul>-->

                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="ver_vagas">

                        <div class="row">
                            <div class="col col-sm-12">
                                <img src="<?= base_url('assets/images/recrusel.jpg') ?>" width="100%" height="auto"/>
                            </div>
                        </div>

                        <div class="page-header text-primary">
                            <h3><strong>Painel de vagas</strong></h3>
                        </div>

                        <table id="table" class="table table-striped table-bordered"
                               style="width: 100%; border-spacing: 0;">
                            <thead>
                            <tr>
                                <th>Cód.</th>
                                <th>Função</th>
                                <th>Ações</th>
                                <th>Abertura</th>
                                <th>Qtde.</th>
                                <th>Cidade</th>
                                <th>Remuneração (R$)</th>
                                <th>Tipo vínculo</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="meu_cadastro">

                        <div class="row">
                            <div class="col col-sm-12">
                                <img src="<?= base_url('assets/images/recrusel.jpg') ?>" width="100%" height="auto"/>
                            </div>
                        </div>

                        <div class="page-header text-primary">
                            <h3><strong>Cadastro do Candidato</strong></h3>
                            <h4><strong>Utilize os botões abaixo para acessar</strong></h4>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <ul class="nav nav-pills visible-xs" role="tablist">
                                    <li role="presentation" class="active" style="margin: 0 5px;">
                                        <a href="#dados_cadastrais" aria-controls="dados_cadastrais" role="tab"
                                           data-toggle="pill">Cadastro</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#formacao" aria-controls="formacao" role="tab" data-toggle="pill">Formação</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#historico_profissional" aria-controls="historico_profissional"
                                           role="tab"
                                           data-toggle="pill">Histórico</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#objetivos_profissionais" aria-controls="objetivos_profissionais"
                                           role="tab"
                                           data-toggle="pill">Histórico</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#documento" aria-controls="documento" role="tab" data-toggle="pill">Docs</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#videos_apresentacao" aria-controls="videos_apresentacao" role="tab"
                                           data-toggle="pill">Vídeos</a>
                                    </li>
                                </ul>
                                <ul class="nav nav-pills hidden-xs" role="tablist">
                                    <li role="presentation" class="active" style="margin: 0 5px;">
                                        <a href="#dados_cadastrais" aria-controls="dados_cadastrais" role="tab"
                                           data-toggle="pill">Dados pessoais</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#formacao" aria-controls="formacao" role="tab" data-toggle="pill">Formação</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#historico_profissional" aria-controls="historico_profissional"
                                           role="tab"
                                           data-toggle="pill">Histórico profissional</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#objetivos_profissionais" aria-controls="objetivos_profissionais"
                                           role="tab" data-toggle="pill">Objetivos profissionais</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#documento" aria-controls="documento" role="tab" data-toggle="pill">Documentos</a>
                                    </li>
                                    <li role="presentation" style="margin: 0 5px;">
                                        <a href="#videos_apresentacao" aria-controls="videos_apresentacao" role="tab"
                                           data-toggle="pill">Vídeos de apresentação</a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <hr>

                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="dados_cadastrais">
                                <div class="row">
                                    <div class="col col-md-12">
                                        <?= form_open_multipart('candidato_vagas/salvar_dados_cadastrais', 'id="form_candidato" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Campos obrigatórios</strong></legend>
                                            <div class="form-group visible-xs">
                                                <div class="col-sm-3 text-right">
                                                    <button type="submit" class="btn btn-success btnSave"
                                                            id="dados_cadastrais_btn2">
                                                        <i class="fa fa-save"></i> Salvar dados cadastrais
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="form-group last">
                                                <label class="col-sm-2 control-label">Foto</label>
                                                <div class="col-sm-7 controls">
                                                    <div class="fileinput fileinput-new"
                                                         data-provides="fileinput">
                                                        <div class="fileinput-new thumbnail"
                                                             style="width: auto; height: 150px;">
                                                            <?php if (empty($candidato->foto)): ?>
                                                                <img src="<?= base_url('imagens/usuarios/Sem+imagem.png') ?>"
                                                                     alt="Sem imagem"/>
                                                            <?php else: ?>
                                                                <img src="<?= base_url('imagens/usuarios/' . $candidato->foto) ?>"
                                                                     alt="<?= $candidato->foto ?>"/>
                                                            <?php endif; ?>
                                                        </div>
                                                        <div class="fileinput-preview fileinput-exists thumbnail"
                                                             style="width: auto; height: 150px;"></div>
                                                        <div>
                                        <span class="btn btn-default btn-file">
                                            <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar imagem</span>
                                            <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                            <input type="file" name="foto" class="default" accept="image/*"/>
                                        </span>
                                                            <a href="#"
                                                               class="btn btn-default fileinput-exists"
                                                               data-dismiss="fileinput"><i
                                                                        class="fa fa-trash"></i> Remover</a>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3 text-right hidden-xs">
                                                    <button type="submit" class="btn btn-success btnSave"
                                                            id="dados_cadastrais_btn">
                                                        <i class="fa fa-save"></i> Salvar dados cadastrais
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Nome candidato</label>
                                                <div class="col-lg-7 controls">
                                                    <input type="text" name="nome"
                                                           placeholder="Nome do candidato"
                                                           value="<?= $candidato->nome; ?>"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Data
                                                    nascimento</label>
                                                <div class="col-sm-2">
                                                    <input type="text" name="data_nascimento"
                                                           placeholder="dd/mm/aaaa"
                                                           value="<?= $candidato->data_nascimento_de; ?>"
                                                           class="form-control text-center date"/>
                                                </div>
                                                <label class="col-sm-1 control-label">Sexo</label>
                                                <div class="col-sm-2">
                                                    <?= form_dropdown('sexo', $sexos, $candidato->sexo, 'class="form-control"'); ?>
                                                </div>
                                                <label class="col-sm-1 control-label text-nowrap">Estado
                                                    civil</label>
                                                <div class="col-sm-3">
                                                    <?= form_dropdown('estado_civil', $estados_civis, $candidato->estado_civil, 'class="form-control"'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Telefone</label>
                                                <div class="col-lg-4 controls">
                                                    <input type="text" name="telefone"
                                                           placeholder="Telefone"
                                                           value="<?= $candidato->telefone; ?>"
                                                           class="form-control"/>
                                                </div>
                                                <label class="col-sm-1 control-label">E-mail</label>
                                                <div class="col-lg-4 controls">
                                                    <input type="email" name="email" placeholder="E-mail"
                                                           value="<?= $candidato->email; ?>"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Senha</label>
                                                <div class="col-lg-4 controls">
                                                    <input type="password" name="senha" placeholder="Nova senha"
                                                           value=""
                                                           max="32"
                                                           class="form-control" autocomplete="new-password"/>
                                                </div>
                                                <label class="col-sm-1 control-label">Confirmar
                                                    senha</label>
                                                <div class="col-lg-4 controls">
                                                    <input type="password" name="confirmar_senha"
                                                           placeholder="Confirmar senha"
                                                           value="" max="32" class="form-control"
                                                           autocomplete="new-password"/>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Campos complementares</strong></legend>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Nome da mãe</label>
                                                <div class="col-lg-7 controls">
                                                    <input type="text" name="nome_mae"
                                                           placeholder="Nome da mãe do(a) candidato(a)"
                                                           value="<?= $candidato->nome_mae; ?>"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Nome do pai</label>
                                                <div class="col-lg-7 controls">
                                                    <input type="text" name="nome_pai"
                                                           placeholder="Nome do pai do(a) candidato(a)"
                                                           value="<?= $candidato->nome_pai; ?>"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Nível de
                                                    acesso</label>
                                                <div class="col-sm-3 col-lg-2 controls">
                                                    <select name="nivel_acesso" class="form-control">
                                                        <option value="E">Candidato</option>
                                                    </select>
                                                </div>
                                                <label class="col-sm-1 control-label">CPF</label>
                                                <div class="col-lg-2 controls">
                                                    <input type="text" name="cpf" id="cpf" placeholder="CPF"
                                                           value="<?= $candidato->cpf; ?>"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">RG</label>
                                                <div class="col-lg-2 controls">
                                                    <input type="text" name="rg" id="rg" placeholder="RG"
                                                           value="<?= $candidato->rg; ?>"
                                                           class="form-control"/>
                                                </div>
                                                <label class="col-sm-1 control-label">PIS</label>
                                                <div class="col-lg-2 controls">
                                                    <input type="text" name="pis" id="pis" placeholder="PIS"
                                                           value="<?= $candidato->pis; ?>"
                                                           class="form-control"/>
                                                </div>
                                                <label class="col-sm-1 control-label">CEP</label>
                                                <div class="col-lg-3">
                                                    <div class="input-group">
                                                        <input type="text" name="cep" id="cep"
                                                               placeholder="CEP"
                                                               value="<?= $candidato->cep; ?>"
                                                               class="form-control"/>
                                                        <span class="input-group-btn">
                                            <button class="btn btn-info" id="consultar_cep" type="button"><i
                                                        class="glyphicon glyphicon-search"></i> Consultar CEP</button>
                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Logradouro</label>
                                                <div class="col-lg-6 controls">
                                                    <input type="text" name="logradouro" id="logradouro"
                                                           placeholder="Logradouro"
                                                           value="<?= $candidato->logradouro; ?>"
                                                           class="form-control"/>
                                                </div>
                                                <label class="col-sm-1 control-label">Número</label>
                                                <div class="col-lg-2 controls">
                                                    <input type="number" name="numero"
                                                           value="<?= $candidato->numero; ?>"
                                                           class="form-control text-right"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Complemento</label>
                                                <div class="col-lg-4 controls">
                                                    <input type="text" name="complemento" id="complemento"
                                                           placeholder="Complemento"
                                                           value="<?= $candidato->complemento; ?>"
                                                           class="form-control"/>
                                                </div>
                                                <label class="col-sm-1 control-label">Bairro</label>
                                                <div class="col-lg-4 controls">
                                                    <input type="text" name="bairro" id="bairro"
                                                           placeholder="Bairro"
                                                           value="<?= $candidato->bairro; ?>"
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Estado</label>
                                                <div class="col-sm-2 controls">
                                                    <?= form_dropdown('estado', $estados, $candidato->estado, 'id="estado" class="form-control filtro"'); ?>
                                                </div>
                                                <label class="col-sm-1 control-label">Cidade </label>
                                                <div class="col-lg-6 controls">
                                                    <?= form_dropdown('cidade', $cidades, $candidato->cidade, 'id="cidade" class="form-control filtro"'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <!--<label class="col-sm-2 control-label">Escolaridade</label>
                                                <div class="col-sm-4 col-lg-3 controls">
                                                    <?php /*echo form_dropdown('escolaridade', $escolaridades, $candidato->escolaridade, 'id="escolaridade" class="form-control"'); */ ?>
                                                </div>-->
                                                <label class="col-sm-1 control-label">Deficiência</label>
                                                <div class="col-sm-4 col-lg-3 controls">
                                                    <?= form_dropdown('deficiencia', $deficiencias, $candidato->deficiencia, 'id="deficiencia" class="form-control"'); ?>
                                                </div>
                                                <label class="col-sm-2 control-label">Fonte
                                                    contratação</label>
                                                <div class="col-sm-5 col-lg-4 controls">
                                                    <?= form_dropdown('fonte_contratacao', $fontesContratacao, $candidato->fonte_contratacao, 'class="form-control"'); ?>
                                                </div>
                                            </div>
                                        </fieldset>
                                        <?= form_close(); ?>
                                    </div>
                                </div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="formacao">
                                <?= form_open('candidato_vagas/salvar_formacoes', 'id="form_formacao" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="form-group visible-xs">
                                    <div class="col-sm-6 text-right">
                                        <button type="submit" class="btn btn-success btnSave" id="formacao_btn2">
                                            <i class="fa fa-save"></i> Salvar formação
                                        </button>
                                    </div>
                                </div>
                                <div class="form-group last">
                                    <label class="col-sm-2 control-label">Nível de escolaridade</label>
                                    <div class="col-lg-4 controls">
                                        <select id="escolaridade" name="escolaridade" class="form-control">
                                            <option value="" <?= empty($candidato->escolaridade) ? 'selected' : '' ?>>
                                                selecione...
                                            </option>
                                            <option value="1" <?= in_array($candidato->escolaridade, [1, 2, 14]) ? 'selected' : '' ?>>
                                                Ensino Fundamental
                                            </option>
                                            <option value="2" <?= in_array($candidato->escolaridade, [3, 4, 15]) ? 'selected' : '' ?>>
                                                Ensino Médio
                                            </option>
                                            <option value="3" <?= in_array($candidato->escolaridade, [11, 12, 13]) ? 'selected' : '' ?>>
                                                Ensino Médio Técnico/Profissionalizante
                                            </option>
                                            <option value="4" <?= in_array($candidato->escolaridade, [5, 6, 16]) ? 'selected' : '' ?>>
                                                Ensino Superior
                                            </option>
                                            <option value="5" <?= in_array($candidato->escolaridade, [7, 8, 17]) ? 'selected' : '' ?>>
                                                Pós-Graduação
                                            </option>
                                            <option value="6" <?= in_array($candidato->escolaridade, [9, 10, 18]) ? 'selected' : '' ?>>
                                                Mestrado
                                            </option>
                                        </select>
                                    </div>
                                    <div class="col-sm-6 text-right hidden-xs">
                                        <button type="submit" class="btn btn-success btnSave" id="formacao_btn">
                                            <i class="fa fa-save"></i> Salvar formação
                                        </button>
                                    </div>
                                </div>
                                <br>
                                <ul id="tab_escolaridade" class="nav nav-tabs">
                                    <li role="presentation" class="active">
                                        <a href="#ensino_fundamental" aria-controls="ensino_fundamental" role="tab"
                                           data-toggle="tab">Ensino Fundamental</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#ensino_medio" aria-controls="ensino_medio" role="tab"
                                           data-toggle="tab">Ensino Médio</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#ensino_tecnico" aria-controls="ensino_tecnico" role="tab"
                                           data-toggle="tab">Ensino Médio técnico/profissionalizante</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#ensino_superior" aria-controls="ensino_superior" role="tab"
                                           data-toggle="tab">Graduação</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#pos_graduacao" aria-controls="pos_graduacao" role="tab"
                                           data-toggle="tab">Pós-Graduação</a>
                                    </li>
                                    <li role="presentation">
                                        <a href="#mestrado" aria-controls="mestrado" role="pill" data-toggle="pill">Mestrado</a>
                                    </li>
                                </ul>
                                <br>

                                <div class="tab-content">
                                    <div role="tabpanel" class="tab-pane active" id="ensino_fundamental">
                                        <br>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Ensino Fundamental</strong></legend>
                                            <?php foreach ($formacoes['1'] as $k => $formacao): ?>
                                                <input type="hidden" name="id_1[<?= $k ?>]"
                                                       value="<?= $formacao->id ?>">
                                                <input type="hidden" name="id_escolaridade_1[<?= $k ?>]" value="1">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Instituição</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" name="instituicao_1[<?= $k ?>]"
                                                               placeholder="Nome da instituição de ensino"
                                                               value="<?= $formacao->instituicao ?>"
                                                               class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                    <div class="col-sm-1 controls">
                                                        <input type="text" name="ano_conclusao_1[<?= $k ?>]"
                                                               placeholder="aaaa"
                                                               value="<?= $formacao->ano_conclusao ?>"
                                                               class="form-control text-center ano"/>
                                                    </div>
                                                    <div class="col-lg-3 controls">
                                                        <label class="radio-inline">
                                                            <input type="radio" name="status_1[<?= $k ?>]"
                                                                   value="2" <?= $formacao->status == '2' ? 'checked' : '' ?>>
                                                            Completo
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="status_1[<?= $k ?>]"
                                                                   value="0" <?= $formacao->status == '0' ? 'checked' : '' ?>>
                                                            Incompleto
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="status_1[<?= $k ?>]"
                                                                   value="1" <?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                            Cursando
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </fieldset>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="ensino_medio">
                                        <br>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Ensino Médio</strong></legend>
                                            <?php foreach ($formacoes['2'] as $k => $formacao): ?>
                                                <input type="hidden" name="id_2[<?= $k ?>]"
                                                       value="<?= $formacao->id ?>">
                                                <input type="hidden" name="id_escolaridade_2[<?= $k ?>]" value="2">
                                                <input type="hidden" name="tipo_2[<?= $k ?>]" value="N">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Instituição</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" name="instituicao_2[<?= $k ?>]"
                                                               placeholder="Nome da instituição de ensino"
                                                               value="<?= $formacao->instituicao ?>"
                                                               class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                    <div class="col-sm-1 controls">
                                                        <input type="text" name="ano_conclusao_2[<?= $k ?>]"
                                                               placeholder="aaaa"
                                                               value="<?= $formacao->ano_conclusao ?>"
                                                               class="form-control text-center ano"/>
                                                    </div>
                                                    <div class="col-lg-3 controls">
                                                        <label class="radio-inline">
                                                            <input type="radio" name="status_2[<?= $k ?>]"
                                                                   value="2"<?= $formacao->status == '2' ? 'checked' : '' ?>>
                                                            Completo
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="status_2[<?= $k ?>]"
                                                                   value="0"<?= $formacao->status == '0' ? 'checked' : '' ?>>
                                                            Incompleto
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="status_2[<?= $k ?>]"
                                                                   value="1"<?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                            Cursando
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </fieldset>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="ensino_tecnico">
                                        <br>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Ensino Médio
                                                    Técnico/Profissionalizante</strong></legend>
                                            <?php foreach ($formacoes['3'] as $k => $formacao): ?>
                                                <div class="ensino_tecnico">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 text-right titulo"><h4>
                                                                Curso <?= $k + 1 ?></h4>
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <button type="button" class="btn btn-info"
                                                                    onclick="addNovoEnsinoTecnico(this);">
                                                                <i class="glyphicon glyphicon-plus"></i> Adicionar novo
                                                                ensino técnico/profissionalizante
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-warning remover_ensino_tecnico"
                                                                    onclick="removerEnsinoTecnico(this);"
                                                                <?= $k == 0 ? ' style="display: none;"' : '' ?>>
                                                                Remover
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="id_3[<?= $k ?>]"
                                                           value="<?= $formacao->id ?>">
                                                    <input type="hidden" name="id_escolaridade_3[<?= $k ?>]" value="3">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Instituição</label>
                                                        <div class="col-sm-4">
                                                            <input type="text" name="instituicao_3[<?= $k ?>]"
                                                                   placeholder="Nome da instituição de ensino"
                                                                   value="<?= $formacao->instituicao ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                        <div class="col-sm-1 controls">
                                                            <input type="text" name="ano_conclusao_3[<?= $k ?>]"
                                                                   placeholder="aaaa"
                                                                   value="<?= $formacao->ano_conclusao ?>"
                                                                   class="form-control text-center ano"/>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Nome curso</label>
                                                        <div class="col-sm-4 controls">
                                                            <input type="text" name="curso_3[<?= $k ?>]"
                                                                   placeholder="Nome do curso de formação"
                                                                   value="<?= $formacao->curso ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <div class="col-lg-3 controls">
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_3[<?= $k ?>]"
                                                                       value="2" <?= $formacao->status == '2' ? 'checked' : '' ?>>
                                                                Completo
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_3[<?= $k ?>]"
                                                                       value="0" <?= $formacao->status == '0' ? 'checked' : '' ?>>
                                                                Incompleto
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_3[<?= $k ?>]"
                                                                       value="1" <?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                                Cursando
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                </div>
                                            <?php endforeach; ?>
                                        </fieldset>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="ensino_superior">
                                        <br>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Graduação</strong></legend>
                                            <?php foreach ($formacoes['4'] as $k => $formacao): ?>
                                                <div class="graduacao">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 text-right titulo"><h4>
                                                                Curso <?= $k + 1 ?></h4>
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <button type="button" class="btn btn-info"
                                                                    onclick="addNovaGraduacao(this);">
                                                                <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                                graduação
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-warning remover_graduacao"
                                                                    onclick="removerGraduacao(this);"
                                                                <?= $k == 0 ? ' style="display: none;"' : '' ?>>
                                                                Remover
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="id_4[<?= $k ?>]"
                                                           value="<?= $formacao->id ?>">
                                                    <input type="hidden" name="id_escolaridade_4[<?= $k ?>]" value="4">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Instituição</label>
                                                        <div class="col-sm-4">
                                                            <input type="text" name="instituicao_4[<?= $k ?>]"
                                                                   placeholder="Nome da instituição de ensino"
                                                                   value="<?= $formacao->instituicao ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                        <div class="col-sm-1 controls">
                                                            <input type="text" name="ano_conclusao_4[<?= $k ?>]"
                                                                   placeholder="aaaa"
                                                                   value="<?= $formacao->ano_conclusao ?>"
                                                                   class="form-control text-center ano"/>
                                                        </div>
                                                        <label class="col-sm-1 control-label">Tipo</label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="tipo_4[<?= $k ?>]"
                                                                   value="B" <?= $formacao->tipo == 'B' ? 'checked' : '' ?>>
                                                            Bacharel
                                                        </label>
                                                        <label class="radio-inline">
                                                            <input type="radio" name="tipo_4[<?= $k ?>]"
                                                                   value="T" <?= $formacao->tipo == 'T' ? 'checked' : '' ?>>
                                                            Tecnólogo
                                                        </label>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Nome curso</label>
                                                        <div class="col-sm-4 controls">
                                                            <input type="text" name="curso_4[<?= $k ?>]"
                                                                   placeholder="Nome do curso de formação"
                                                                   value="<?= $formacao->curso ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <div class="col-lg-3 controls">
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_4[<?= $k ?>]"
                                                                       value="2" <?= $formacao->status == '2' ? 'checked' : '' ?>>
                                                                Completo
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_4[<?= $k ?>]"
                                                                       value="0" <?= $formacao->status == '0' ? 'checked' : '' ?>>
                                                                Incompleto
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_4[<?= $k ?>]"
                                                                       value="1" <?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                                Cursando
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <hr>
                                                </div>
                                            <?php endforeach; ?>
                                        </fieldset>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="pos_graduacao">
                                        <br>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Pós-Graduação</strong></legend>
                                            <?php foreach ($formacoes['5'] as $k => $formacao): ?>
                                                <div class="pos_graduacao">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 text-right titulo"><h4>
                                                                Curso <?= $k + 1 ?></h4>
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <button type="button" class="btn btn-info"
                                                                    onclick="addNovaPosGraduacao(this);">
                                                                <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                                pós-graduação
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-warning remover_pos_graduacao"
                                                                    onclick="removerPosGraduacao(this);"
                                                                <?= $k == 0 ? ' style="display: none;"' : '' ?>>
                                                                Remover
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="id_5[<?= $k ?>]"
                                                           value="<?= $formacao->id ?>">
                                                    <input type="hidden" name="id_escolaridade_5[<?= $k ?>]" value="5">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Instituição</label>
                                                        <div class="col-sm-4">
                                                            <input type="text" name="instituicao_5[<?= $k ?>]"
                                                                   placeholder="Nome da instituição de ensino"
                                                                   value="<?= $formacao->instituicao ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                        <div class="col-sm-1 controls">
                                                            <input type="text" name="ano_conclusao_5[<?= $k ?>]"
                                                                   placeholder="aaaa"
                                                                   value="<?= $formacao->ano_conclusao ?>"
                                                                   class="form-control text-center ano"/>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Nome curso</label>
                                                        <div class="col-sm-4 controls">
                                                            <input type="text" name="curso_5[<?= $k ?>]"
                                                                   placeholder="Nome do curso de formação"
                                                                   value="<?= $formacao->curso ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <div class="col-lg-3 controls">
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_5[<?= $k ?>]"
                                                                       value="2" <?= $formacao->status == '2' ? 'checked' : '' ?>>
                                                                Completo
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_5[<?= $k ?>]"
                                                                       value="0" <?= $formacao->status == '0' ? 'checked' : '' ?>>
                                                                Incompleto
                                                            </label>
                                                            <label class="radio-inline">
                                                                <input type="radio" name="status_5[<?= $k ?>]"
                                                                       value="1" <?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                                Cursando
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <br>
                                                </div>
                                            <?php endforeach; ?>
                                        </fieldset>
                                    </div>
                                    <div role="tabpanel" class="tab-pane" id="mestrado">
                                        <br>
                                        <fieldset>
                                            <legend class="text-primary"><strong>Mestrado</strong></legend>
                                            <?php foreach ($formacoes['6'] as $k => $formacao): ?>
                                                <div class="mestrado">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 text-right titulo"><h4>
                                                                Curso <?= $k + 1 ?></h4>
                                                        </label>
                                                        <div class="col-sm-9">
                                                            <button type="button" class="btn btn-info"
                                                                    onclick="addNovoMestrado(this);">
                                                                <i class="glyphicon glyphicon-plus"></i> Adicionar novo
                                                                mestrado
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-warning remover_mestrado"
                                                                    onclick="removerMestrado(this);"
                                                                <?= $k == 0 ? ' style="display: none;"' : '' ?>>
                                                                Remover
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <input type="hidden" name="id_6[<?= $k ?>]"
                                                           value="<?= $formacao->id ?>">
                                                    <input type="hidden" name="id_escolaridade_6[<?= $k ?>]" value="6">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Instituição</label>
                                                        <div class="col-sm-4">
                                                            <input type="text" name="instituicao_6[<?= $k ?>]"
                                                                   placeholder="Nome da instituição de ensino"
                                                                   value="<?= $formacao->instituicao ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                        <div class="col-sm-1 controls">
                                                            <input type="text" name="ano_conclusao_6[<?= $k ?>]"
                                                                   placeholder="aaaa"
                                                                   value="<?= $formacao->ano_conclusao ?>"
                                                                   class="form-control text-center ano"/>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label">Nome curso</label>
                                                        <div class="col-sm-4 controls">
                                                            <input type="text" name="curso_6[<?= $k ?>]"
                                                                   placeholder="Nome do curso de formação"
                                                                   value="<?= $formacao->curso ?>"
                                                                   class="form-control"/>
                                                        </div>
                                                        <div class="form-group">
                                                            <div class="col-lg-3 controls">
                                                                <label class="radio-inline">
                                                                    <input type="radio" name="status_6[<?= $k ?>]"
                                                                           value="2" <?= $formacao->status == '3' ? 'checked' : '' ?>>
                                                                    Completo
                                                                </label>
                                                                <label class="radio-inline">
                                                                    <input type="radio" name="status_6[<?= $k ?>]"
                                                                           value="0" <?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                                    Incompleto
                                                                </label>
                                                                <label class="radio-inline">
                                                                    <input type="radio" name="status_6[<?= $k ?>]"
                                                                           value="1" <?= $formacao->status == '1' ? 'checked' : '' ?>>
                                                                    Cursando
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <br>
                                                </div>
                                            <?php endforeach; ?>
                                        </fieldset>
                                    </div>
                                </div>

                                <?= form_close(); ?>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="historico_profissional">
                                <?= form_open('candidato_vagas/salvar_historico_profissional', 'id="form_historico_profissional" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <br>
                                        <br>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 text-right">
                                        <button type="submit" class="btn btn-success btnSave"
                                                id="historico_profissional_btn">
                                            <i class="fa fa-save"></i> Salvar histórico profissional
                                        </button>
                                    </div>
                                </div>
                                <fieldset>
                                    <legend class="text-primary"><strong>Experiência profissional <span
                                                    style="font-size: small;">(Mais recentes primeiro)</span></strong>
                                    </legend>
                                    <?php if (count($historicosProfissionais) > 0): ?>
                                        <?php foreach ($historicosProfissionais as $k => $historicoProfissional): ?>
                                            <div class="empresa">
                                                <input type="hidden" name="id[<?= $k ?>]"
                                                       value="<?= $historicoProfissional->id; ?>">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label titulo">Empresa <?= $k + 1 ?>
                                                        <span
                                                                class="text-primary"> *</span></label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="instituicao[<?= $k ?>]"
                                                               placeholder="Nome da empresa"
                                                               value="<?= $historicoProfissional->instituicao; ?>"
                                                               class="form-control"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Data de entrada<span
                                                                class="text-primary"> *</span></label>
                                                    <div class="col-sm-2">
                                                        <input type="text" name="data_entrada[<?= $k ?>]"
                                                               placeholder="dd/mm/aaaa"
                                                               value="<?= $historicoProfissional->data_entrada; ?>"
                                                               class="form-control text-center date"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Data de saída</label>
                                                    <div class="col-sm-2">
                                                        <input type="text" name="data_saida[<?= $k ?>]"
                                                               placeholder="dd/mm/aaaa"
                                                               value="<?= $historicoProfissional->data_saida; ?>"
                                                               class="form-control text-center date"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Cargo de entrada<span
                                                                class="text-primary"> *</span></label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="cargo_entrada[<?= $k ?>]"
                                                               placeholder="Nome do cargo de entrada"
                                                               value="<?= $historicoProfissional->cargo_entrada; ?>"
                                                               class="form-control"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Cargo de saída</label>
                                                    <div class="col-sm-9">
                                                        <input type="text" name="cargo_saida[<?= $k ?>]"
                                                               placeholder="Nome do cargo de saída"
                                                               value="<?= $historicoProfissional->cargo_saida; ?>"
                                                               class="form-control"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Salário de entrada<span
                                                                class="text-primary"> *</span></label>
                                                    <div class="col-sm-2">
                                                        <div class="input-group">
                                                            <span class="input-group-addon">R$</span>
                                                            <input type="text" name="salario_entrada[<?= $k ?>]"
                                                                   value="<?= $historicoProfissional->salario_entrada; ?>"
                                                                   class="form-control text-right valor"/>
                                                        </div>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Salário de saída</label>
                                                    <div class="col-sm-2">
                                                        <div class="input-group">
                                                            <span class="input-group-addon">R$</span>
                                                            <input type="text" name="salario_saida[<?= $k ?>]"
                                                                   value="<?= $historicoProfissional->salario_saida; ?>"
                                                                   class="form-control text-right valor"/>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Razão da saída</label>
                                                    <div class="col-sm-9">
													<textarea name="motivo_saida[<?= $k ?>]" class="form-control"
                                                              rows="1"
                                                              maxlength="255"><?= $historicoProfissional->motivo_saida; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Realizações</label>
                                                    <div class="col-sm-9">
                                                    <textarea name="realizacoes[<?= $k ?>]" class="form-control"
                                                              rows="3"><?= $historicoProfissional->realizacoes; ?></textarea>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-sm-7 col-sm-offset-2">
                                                        <button type="button" class="btn btn-info"
                                                                onclick="addNovaEmpresa(this);">
                                                            <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                            empresa
                                                        </button>
                                                        <button type="button" class="btn btn-warning remover_empresa"
                                                                onclick="removerEmpresa(this);"<?= $k == 0 ? ' style="display: none;"' : '' ?>>
                                                            Remover
                                                        </button>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <div class="empresa nova_empresa" style="display:none;">
                                            <input type="hidden" name="id[0]"
                                                   value="">
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label titulo">Empresa 1
                                                    <span
                                                            class="text-primary"> *</span></label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="instituicao[0]"
                                                           placeholder="Nome da empresa"
                                                           value=""
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Data de entrada<span
                                                            class="text-primary"> *</span></label>
                                                <div class="col-sm-2">
                                                    <input type="text" name="data_entrada[0]"
                                                           placeholder="dd/mm/aaaa"
                                                           value=""
                                                           class="form-control text-center date"/>
                                                </div>
                                                <label class="col-sm-2 control-label">Data de saída</label>
                                                <div class="col-sm-2">
                                                    <input type="text" name="data_saida[0]"
                                                           placeholder="dd/mm/aaaa"
                                                           value=""
                                                           class="form-control text-center date"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                                            class="text-primary"> *</span></label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="cargo_entrada[0]"
                                                           placeholder="Nome do cargo de entrada"
                                                           value=""
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                                <div class="col-sm-9">
                                                    <input type="text" name="cargo_saida[0]"
                                                           placeholder="Nome do cargo de saída"
                                                           value=""
                                                           class="form-control"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Salário de entrada<span
                                                            class="text-primary"> *</span></label>
                                                <div class="col-sm-2">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">R$</span>
                                                        <input type="text" name="salario_entrada[0]"
                                                               value=""
                                                               class="form-control text-right valor"/>
                                                    </div>
                                                </div>
                                                <label class="col-sm-2 control-label">Salário de saída</label>
                                                <div class="col-sm-2">
                                                    <div class="input-group">
                                                        <span class="input-group-addon">R$</span>
                                                        <input type="text" name="salario_saida[0]"
                                                               value=""
                                                               class="form-control text-right valor"/>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Razão da saída</label>
                                                <div class="col-sm-9">
													<textarea name="motivo_saida[0]" class="form-control"
                                                              rows="1"
                                                              maxlength="255"></textarea>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label class="col-sm-2 control-label">Realizações</label>
                                                <div class="col-sm-9">
                                                    <textarea name="realizacoes[0]" class="form-control"
                                                              rows="3"></textarea>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-sm-7 col-sm-offset-2">
                                                    <button type="button" class="btn btn-info"
                                                            onclick="addNovaEmpresa(this);">
                                                        <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                        empresa
                                                    </button>
                                                    <button type="button" class="btn btn-warning remover_empresa"
                                                            onclick="removerEmpresa(this);" style="display: none;">
                                                        Remover
                                                    </button>
                                                </div>
                                            </div>
                                            <hr>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-7 col-sm-offset-2">
                                                <button id="btn_nova_empresa" type="button" class="btn btn-info"
                                                        onclick="addNovaEmpresa();">
                                                    <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                    empresa
                                                </button>
                                                <button type="button" class="btn btn-warning remover_empresa"
                                                        onclick="removerEmpresa(this);"<?= $k == 0 ? ' style="display: none;"' : '' ?>>
                                                    Remover
                                                </button>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </fieldset>

                                <?= form_close(); ?>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="objetivos_profissionais">
                                <?= form_open('candidato_vagas/salvar_objetivos_profissionais', 'id="form_historico_profissional" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-6">
                                        <br>
                                        <br>
                                    </div>
                                    <div class="col-xs-12 col-sm-6 text-right">
                                        <button type="submit" class="btn btn-success btnSave"
                                                id="objetivos_profissionais_btn">
                                            <i class="fa fa-save"></i> Salvar objetivos profissionais
                                        </button>
                                    </div>
                                </div>
                                <fieldset>
                                    <legend class="text-primary"><strong>Objetivos profissionais</strong>
                                    </legend>
                                    <input type="hidden" name="id" value="<?= $objetivosProfissionais->id ?>">
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Objetivos <span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-sm-9">
                                            <textarea name="objetivos" rows="3"
                                                      class="form-control"><?= $objetivosProfissionais->objetivos ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Áreas de interesse <span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-sm-9">
                                            <textarea name="areas_interesse" rows="3"
                                                      class="form-control"><?= $objetivosProfissionais->areas_interesse ?></textarea>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Pretensão salarial</label>
                                        <div class="col-sm-3">
                                            <div class="input-group">
                                                <span class="input-group-addon">R$</span>
                                                <input type="text" name="pretensao_salarial"
                                                       value="<?= $objetivosProfissionais->pretensao_salarial ?>"
                                                       class="form-control text-right valor"/>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>

                                <?= form_close(); ?>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="documento">
                                <div class="row">
                                    <div class="col col-md-12">
                                        <button class="btn btn-info" onclick="addDocumento();"><i
                                                    class="glyphicon glyphicon-plus"></i>
                                            Adicionar documento
                                        </button>
                                        <table id="table_documentos" class="table table-striped table-bordered"
                                               style="width: 100%; border-spacing: 0;">
                                            <thead>
                                            <tr>
                                                <th>Nome/tipo</th>
                                                <th>Arquivo</th>
                                                <th>Ações</th>
                                            </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>

                                    </div>
                                </div>

                                <!-- Bootstrap modal -->
                                <div class="modal fade" id="modal_documento" role="dialog">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span
                                                            aria-hidden="true">&times;</span></button>
                                                <h3 class="modal-title">Adicionar documento</h3>
                                            </div>
                                            <div class="modal-body">
                                                <form method="POST" enctype="multipart/form-data" id="form_documento"
                                                      data-aviso="alert" class="form-horizontal" autocomplete="off">
                                                    <input class="id" type="hidden" name="id" value="">
                                                    <div class="form-group">
                                                        <label class="col-sm-2 control-label titulo">Nome/tipo<span
                                                                    class="text-primary"> *</span></label>
                                                        <div class="col-sm-9">
                                                            <input type="text" name="tipo"
                                                                   placeholder="Nome/tipo documento" value=""
                                                                   class="form-control"/>
                                                            <span class="help-block">Ex.: currículo, laudo médico, etc.</span>
                                                        </div>
                                                    </div>
                                                    <div class="form-group last">
                                                        <label class="col-sm-2 control-label titulo">Arquivo.pdf<span
                                                                    class="text-primary"> *</span></label>
                                                        <div class="col-sm-9 controls">
                                                            <div id="arquivo_documento"
                                                                 class="fileinput fileinput-new input-group"
                                                                 data-provides="fileinput">
                                                                <div class="form-control" data-trigger="fileinput">
                                                                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                                    <span class="fileinput-preview fileinput-filename"></span>
                                                                </div>
                                                                <div class="input-group-addon btn btn-default btn-file">
                                                                    <span class="fileinput-new">Selecionar arquivo</span>
                                                                    <span class="fileinput-exists">Alterar</span>
                                                                    <input type="file" name="arquivo" accept=".pdf"/>
                                                                </div>
                                                                <a href="#"
                                                                   class="input-group-addon btn btn-default fileinput-exists"
                                                                   data-dismiss="fileinput">Limpar</a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-success" id="btnSaveDocumento"
                                                        onclick="saveDocumento();">
                                                    Salvar
                                                </button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div><!-- /.modal-content -->
                                    </div><!-- /.modal-dialog -->
                                </div><!-- /.modal -->
                                <!-- End Bootstrap modal -->

                                <!-- Bootstrap modal -->
                                <div class="modal fade" id="modal_visualizacao_documento" role="dialog">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-body">
                                                <iframe src="https://docs.google.com/gview?embedded=true&url=<?= base_url('arquivos/curriculos/' . convert_accented_characters($candidato->arquivo_curriculo)); ?>"
                                                        width="100%" height="550px" frameborder="0"
                                                        allowfullscreen></iframe>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                                    Fechar
                                                </button>
                                            </div>
                                        </div><!-- /.modal-content -->
                                    </div><!-- /.modal-dialog -->
                                </div><!-- /.modal -->
                                <!-- End Bootstrap modal -->

                                <div></div>
                            </div>

                            <div role="tabpanel" class="tab-pane" id="videos_apresentacao">
                                <div class="row">
                                    <div class="col col-md-12">
                                        <!--<h5 class="text-primary">Para anexar seu currículo digital (*.pdf), selecione o
                                            mesmo e acione o botão "Importar".</h5>-->
                                        <!--                                        --><?php //echo form_open_multipart('', 'id="form_documento" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                        <form method="POST" enctype="multipart/form-data" id="form_videos_apresentacao"
                                              data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off">

                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div role="tabpanel" class="tab-pane" id="meus_testes">

                        <div class="row">
                            <div class="col col-sm-12">
                                <img src="<?= base_url('assets/images/recrusel.jpg') ?>" width="100%" height="auto"/>
                            </div>
                        </div>

                        <div class="page-header text-primary">
                            <h3><strong>Meus processos seletivos</strong></h3>
                        </div>

                        <table id="table_testes" class="table table-striped table-bordered" cellspacing="0"
                               width="100%">
                            <thead>
                            <tr>
                                <th>Ações</th>
                                <th nowrap>Código vaga</th>
                                <!--                                <th nowrap>N&ordm; requisição</th>-->
                                <th>Data abertura</th>
                                <th>Função</th>
                                <th>Testes online do processo seletivo</th>
                                <th>Ação</th>
                                <!--                                <th>Data término</th>-->
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                    <div role="tabpanel" class="tab-pane" id="desconectar">

                        <div class="row">
                            <div class="col col-sm-12">
                                <img src="<?= base_url('assets/images/recrusel.jpg') ?>" width="100%" height="auto"/>
                            </div>
                        </div>
                        <div class="page-header text-primary">
                            <h3><strong>Para sair, clique abaixo</strong></h3>
                        </div>
                        <div class="row">
                            <div class="col-xs-12">
                                <a class="btn btn-primary" href="<?= site_url('home/sair'); ?>"><i
                                            class="fa fa-power-off"></i> Desconectar</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de evento de apontamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Código evento</label>
                                    <div class="col-md-5">
                                        <input name="codigo" class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Nome evento</label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Digite o nome do evento" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="save()" class="btn btn-primary">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_vaga" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn btn-default" data-dismiss="modal" style="float:right;">Fechar
                        </button>
                        <h3 class="modal-title">Detalhes da vaga</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" class="form-horizontal">
                            <div class="row">
                                <label class="control-label col-md-3">Código da vaga</label>
                                <div class="col-md-1">
                                    <p id="codigo" class="form-control-static"></p>
                                </div>
                                <label class="control-label col-md-2">Cargo/Função</label>
                                <div class="col-md-5">
                                    <p id="cargo_funcao" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="control-label col-md-3">Perfil profissional desejado</label>
                                <div class="col-md-8">
                                    <p id="perfil_profissional_desejado" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="control-label col-md-3">Data de abertura</label>
                                <div class="col-md-1">
                                    <p id="data_abertura" class="form-control-static"></p>
                                </div>
                                <label class="control-label col-md-3">Quantidade de vagas</label>
                                <div class="col-md-1">
                                    <p id="quantidade" class="form-control-static"></p>
                                </div>
                                <label class="control-label col-md-2">Tipo de vínculo</label>
                                <div class="col-md-1">
                                    <p id="tipo_vinculo" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="control-label col-md-3">Cidade da vaga</label>
                                <div class="col-md-3">
                                    <p id="cidade_vaga" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="control-label col-md-3">Remuneração (R$)</label>
                                <div class="col-md-8">
                                    <p id="remuneracao" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="control-label col-md-3">Benefícios</label>
                                <div class="col-md-8">
                                    <p id="beneficios" class="form-control-static"></p>
                                </div>
                            </div>
                            <div class="row">
                                <label class="control-label col-md-3">Horário de trabalho</label>
                                <div class="col-md-8">
                                    <p id="horario_trabalho" class="form-control-static"></p>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade center" id="modal_teste" role="dialog">
            <div class="modal-dialog" style="max-width: 95%;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Atenção</h3>
                    </div>
                    <div class="modal-body">
                        <p id="em_execucao" class="text-danger" style="text-indent: 20px;">
                            ESTE TESTE JÁ ESTÁ EM EXECUÇÃO!
                        </p>
                        <p style="font-size: 15px; text-indent: 20px;">
                            O tempo estimado para este teste é <span id="tempo_duracao"></span>.
                            Você terá apenas <strong>1 (uma) tentativa</strong> para a realização do mesmo.
                            Após concluí-lo, não será possível acessá-lo novamente.
                        </p>
                        <br>
                        <!--<p style="text-indent: 20px;">
                            Em caso de problemas, entre em contato com o administrador da plataforma.
                        </p>-->
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id_teste"/>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                        <button type="button" id="btnIniciar_Teste" onclick="iniciarTeste()"
                                class="btn btn-success"><i class="glyphicon glyphicon-pencil"></i> Iniciar teste
                        </button>
                        <button type="button" id="btnContinuar_Teste" onclick="iniciarTeste()"
                                class="btn btn-success"><i class="glyphicon glyphicon-pencil"></i> Continuar teste
                        </button>

                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/js/jquery-tags-input/jquery.tagsinput.css') ?>" rel="stylesheet">
<!--script for this page-->

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery-tags-input/jquery.tagsinput.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let table, table_documentos, table_testes;
    const is_mobile = <?= $this->agent->is_mobile() ? 'true' : 'false'; ?>;

    $('.tags').tagsInput({width: 'auto', defaultText: 'Telefone', placeholderColor: '#999', delimiter: '/'});
    $('.date').mask('00/00/0000');
    $('.ano').mask('0000');
    $('.valor').mask('##.###.##0,00', {reverse: true});
    $('#rg').mask('00.000.000-0', {reverse: true});
    $('#cpf').mask('000.000.000-00', {reverse: true});
    $('#cnpj').mask('00.000.000/0000-00', {reverse: true});
    $('#pis').mask('00.000.000.000', {reverse: true});

    // $('.documentacao_arquivo').on('reset.bs.fileinput', function (elem) {
    // 	console.log($(elem.target).find('.btn-file').html());
    // 	$(elem.target).find('.btn-file input[type="hidden"]').val($(elem).parents('.documentacao_id').val());
    // });

    $(document).ready(function () {


        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'searching': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('candidato_vagas/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'orderable': false,
                    'searchable': false,
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [3, 4, 7]
                },
                {
                    'width': '34%',
                    'targets': [1]
                },
                {
                    'width': '33%',
                    'targets': [5, 6]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [2]
                }
            ]
        });


        table_documentos = $('#table_documentos').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'searching': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('candidato_vagas/ajax_list_documentos') ?>',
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


        table_testes = $('#table_testes').DataTable({
            'info': false,
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'searching': false,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('candidato_vagas/ajax_list_testes') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'targets': [0, -1]
                },
                {
                    'className': 'text-center',
                    'targets': [0, 1, 2]
                },
                {
                    'width': '50%',
                    'targets': [3, 4]
                }
            ]
        });

    });

    // Ajusta a largura das colunas dos tabelas do tipo DataTables em uma aba
    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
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

    $('#consultar_cep').on('click', function () {
        const cep = $('#cep').val();
        if (cep.length > 0) {
            $.ajax({
                'url': '<?= site_url('vagas/consultar_cep') ?>',
                'type': 'GET',
                'dataType': 'json',
                'data': {
                    'cep': cep
                },
                'beforeSend': function () {
                    $('#consultar_cep').html('<i class="glyphicon glyphicon-search"></i> Consultando...');
                },
                'success': function (json) {
                    if (json.erro === undefined) {
                        $('#logradouro').val(json.logradouro);
                        $('#complemento').val(json.complemento);
                        $('#bairro').val(json.bairro);
                        $('#estado').val(json.estado);
                        $('#numero').val(json.numero);
                        $('#cidade').html(json.cidade);
                        window.opener.location.reload();
                    } else {
                        alert('CEP não encontrado.');
                        $('.filtro').val();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            }).done(function () {
                $('#consultar_cep').html('<i class="glyphicon glyphicon-search"></i> Consultar CEP');
            });
        }
    });

    $('#estado').on('change', function () {
        $.ajax({
            'url': '<?= site_url('candidato_vagas/ajax_cidades') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'estado': $(this).val()
            },
            'beforeSend': function (jqXHR, settings) {
                $('#cidade').prop('disabled', true);
            },
            'success': function (data, textStatus, jqXHR) {
                $('#cidade').html(data.cidades);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function (jqXHR, textStatus) {
                $('#cidade').prop('disabled', false);
            }
        });
    });

    $('#escolaridade').on('change', function () {
        let index = parseInt(this.value) - 1;
        const sem_escolaridade = isNaN(index);

        $('#tab_escolaridade li').removeClass('active, disabled');
        $('#ensino_fundamental input').prop('disabled', sem_escolaridade);
        if (sem_escolaridade) {
            index = 0;
        }
        $('#tab_escolaridade li:gt(' + index + ')').addClass('disabled');
        if (sem_escolaridade === false) {
            $('#tab_escolaridade li:eq(' + index + ')').parent('li').addClass('active');
        }

        $('#tab_escolaridade li').eq(index).find('a').tab('show');
    });

    $('#tab_escolaridade li a').click(function () {
        if ($(this).parent().hasClass('disabled')) {
            return false;
        }
    });


    function reloadTable() {
        table.ajax.reload(null, false);
        table_documentos.ajax.reload(null, false);
        table_testes.ajax.reload(null, false);
    }


    function visualizarVaga(codigo) {
        $.ajax({
            'url': '<?= site_url('vagas/visualizar_detalhes') ?>',
            'type': 'GET',
            'dataType': 'json',
            'data': {'codigo': codigo},
            'success': function (json) {

                $.each(json, function (key, value) {
                    $('#' + key).html(value);
                });

                $('#modal_vaga').modal('show');

            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function candidatar(codigo_vaga) {
        $.ajax({
            'url': '<?= site_url('candidato_vagas/candidatar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'codigo_vaga': codigo_vaga},
            'success': function () {
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function descandidatar(id_candidatura) {
        $.ajax({
            'url': '<?= site_url('candidato_vagas/descandidatar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id_candidatura': id_candidatura},
            'success': function () {
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addNovoEnsinoTecnico(event) {
        let id = $(event).parents('.ensino_tecnico').index();
        let ensino_tecnico = $(event).parents('.ensino_tecnico').html();

        $('<div class="ensino_tecnico">' + ensino_tecnico + '</div>').insertAfter('.ensino_tecnico:eq(' + (id - 1) + ')');
        $('.ensino_tecnico:eq(' + id + ')').find('input, textarea').val('');
        $('.ensino_tecnico:eq(' + id + ')').find('input:radio').removeAttr('checked');
        calcularEnsinosTecnicos();
        $('.ensino_tecnico:eq(' + id + ') input.date').mask('00/00/0000');
        $('.ensino_tecnico:eq(' + id + ') input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_ensino_tecnico:eq(' + id + ')').show();

        $('html, body').animate({
            scrollTop: $('.remover_ensino_tecnico:eq(' + id + ')').offset().top
        }, 550);
    }


    function removerEnsinoTecnico(event = null) {
        let id = $(event).parents('.ensino_tecnico').index() - 1;
        if (event) {
            $(event).parents('.ensino_tecnico').remove();
        } else {
            $('.ensino_tecnico:not(:first)').remove();
        }
        calcularEnsinosTecnicos();
        $('html, body').animate({
            scrollTop: $('.remover_ensino_tecnico:eq(' + id + ')').offset().top
        }, 550);
    }


    function calcularEnsinosTecnicos() {
        $('.ensino_tecnico').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
            $(elem).html($(elem).html().replace(/\[\d\]"/g, '[' + i + ']"'));
        });
    }


    function addNovaGraduacao(event) {
        let id = $(event).parents('.graduacao').index();
        let graduacao = $(event).parents('.graduacao').html();

        $('<div class="graduacao">' + graduacao + '</div>').insertAfter('.graduacao:eq(' + (id - 1) + ')');
        $('.graduacao:eq(' + id + ')').find('input, textarea').val('');
        $('.graduacao:eq(' + id + ')').find('input:radio').removeAttr('checked');
        calcularGraduacoes();
        $('.graduacao:eq(' + id + ') input.date').mask('00/00/0000');
        $('.graduacao:eq(' + id + ') input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_graduacao:eq(' + id + ')').show();
        $('html, body').animate({
            scrollTop: $('.remover_graduacao:eq(' + id + ')').offset().top
        }, 550);
    }


    function removerGraduacao(event = null) {
        let id = $(event).parents('.graduacao').index() - 1;
        if (event) {
            $(event).parents('.graduacao').remove();
        } else {
            $('.graduacao:not(:first)').remove();
        }
        calcularGraduacoes();
        $('html, body').animate({
            scrollTop: $('.remover_graduacao:eq(' + id + ')').offset().top
        }, 550);
    }


    function calcularGraduacoes() {
        $('.graduacao').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
            $(elem).html($(elem).html().replace(/\[\d\]"/g, '[' + i + ']"'));
        });
    }


    function addNovaPosGraduacao(event) {
        let id = $(event).parents('.pos_graduacao').index();
        let pos_graduacao = $(event).parents('.pos_graduacao').html();
        console.log(pos_graduacao);

        $('<div class="pos_graduacao">' + pos_graduacao + '</div>').insertAfter('.pos_graduacao:eq(' + (id - 1) + ')');
        $('.pos_graduacao:eq(' + id + ')').find('input, textarea').val('');
        $('.pos_graduacao:eq(' + id + ')').find('input:radio').prop('checked', false);
        calcularPosGraduacoes();
        $('.pos_graduacao:eq(' + id + ') input.date').mask('00/00/0000');
        $('.pos_graduacao:eq(' + id + ') input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_pos_graduacao:eq(' + id + ')').show();
        $('html, body').animate({
            scrollTop: $('.remover_pos_graduacao:eq(' + id + ')').offset().top
        }, 550);
    }


    function removerPosGraduacao(event = null) {
        let id = $(event).parents('.pos_graduacao').index() - 1;
        if (event) {
            $(event).parents('.pos_graduacao').remove();
        } else {
            $('.pos_graduacao:not(:first)').remove();
        }
        calcularPosGraduacoes();
        $('html, body').animate({
            scrollTop: $('.remover_pos_graduacao:eq(' + id + ')').offset().top
        }, 550);
    }


    function calcularPosGraduacoes() {
        $('.pos_graduacao').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
            $(elem).html($(elem).html().replace(/\[\d\]"/g, '[' + i + ']"'));
        });
    }


    function addNovoMestrado(event) {
        let id = $(event).parents('.mestrado').index();
        let mestrado = $(event).parents('.mestrado').html();

        $('<div class="mestrado">' + mestrado + '</div>').insertAfter('.mestrado:eq(' + (id - 1) + ')');
        $('.mestrado:eq(' + id + ')').find('input, textarea').val('');
        $('.mestrado:eq(' + id + ')').find('input:radio').removeAttr('checked');
        calcularMestrados();
        $('.mestrado:eq(' + id + ') input.date').mask('00/00/0000');
        $('.mestrado:eq(' + id + ') input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_mestrado:eq(' + id + ')').show();
        $('html, body').animate({
            scrollTop: $('.remover_mestrado:eq(' + id + ')').offset().top
        }, 550);
    }


    function removerMestrado(event = null) {
        let id = $(event).parents('.mestrado').index() - 1;
        if (event) {
            $(event).parents('.mestrado').remove();
        } else {
            $('.mestrado:not(:first)').remove();
        }
        calcularMestrados();
        $('html, body').animate({
            scrollTop: $('.remover_mestrado:eq(' + id + ')').offset().top
        }, 550);
    }


    function calcularMestrados() {
        $('.mestrado').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
            $(elem).html($(elem).html().replace(/\[\d\]"/g, '[' + i + ']"'));
        });
    }


    function addNovaEmpresa(event = null) {
        if (event === null) {
            let empresa = $('.empresa:first').html();
            let id = $('.empresa:first').index();
            $('#btn_nova_empresa').hide();
            $('.nova_empresa').show();

        } else {
            let empresa = $(event).parents('.empresa').html();
            let id = $(event).parents('.empresa').index();

            $('<div class="empresa">' + empresa + '</div>').insertAfter($('.empresa:eq(' + (id - 1) + ')'));
            $('.empresa:eq(' + id + ')').find('input, textarea').val('');
            calcularEmpresas();
            $('#form_historico_profissional .empresa:eq(' + id + ') input.date').mask('00/00/0000');
            $('#form_historico_profissional .empresa:eq(' + id + ') input.valor').mask('#.###.##0,00', {reverse: true});
            $('#form_historico_profissional .remover_empresa:eq(' + id + ')').show();
            $('html, body').animate({
                scrollTop: $('#form_historico_profissional .empresa:eq(' + id + ')').offset().top
            }, 550);
        }
    }


    function removerEmpresa(event = null) {
        const id = $(event).parents('.empresa').index() - 1;
        if (event) {
            $(event).parents('.empresa').remove();
        } else {
            $('#form_historico_profissional .empresa:not(:first)').remove();
        }
        calcularEmpresas();
        $('html, body').animate({
            scrollTop: $('#form_historico_profissional .empresa:eq(' + id + ')').offset().top
        }, 550);
    }


    function calcularEmpresas() {
        $('.empresa').each(function (i, elem) {
            $(elem).find('label.titulo').html('Empresa ' + (i + 1) + '<span class="text-primary"> *</span>');
        });
    }


    function addDocumento() {
        save_method = 'add';
        $('#form_documento')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#arquivo_documento').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('.modal-title').text('Adicionar evento de apontamento');
        $('#modal_documento').modal('show');
        $('.combo_nivel1').hide();
    }


    function editDocumento(id) {
        save_method = 'update';
        $('#form_documento')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('candidato_vagas/editar_documento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('#form_documento input[name="' + key + '"]').prop('type') !== 'file') {
                        $('#form_documento input[name="' + key + '"]').val(value);
                    }
                });

                if (json.arquivo) {
                    $('#arquivo_documento').removeClass('fileinput-new').addClass('fileinput-exists')
                        .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val(json.arquivo);
                    $('#arquivo_documento .fileinput-preview').html(json.arquivo);
                } else {
                    $('#arquivo_documento').removeClass('fileinput-exists').addClass('fileinput-new')
                        .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
                    $('#arquivo_documento .fileinput-preview').html('');
                }

                $('#modal_documento .modal-title').text('Editar documento');
                $('#modal_documento').modal('show');

            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

    }


    function visualizarDocumento(filename) {
        $('#modal_visualizacao_documento iframe').prop('src', 'https://docs.google.com/gview?embedded=true&url=<?= base_url('arquivos/curriculos'); ?>/' + filename);
        $('#modal_visualizacao_documento').modal('show');
    }


    function saveDocumento() {
        const data = new FormData($('#form_documento')[0]);

        $.ajax({
            'url': '<?= site_url('candidato_vagas/salvar_documento') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveDocumento').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro)
                } else {
                    $('#modal_documento').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveDocumento').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteDocumento(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('candidato_vagas/excluir_documento') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Erro ao excluir o documento');
                }
            });
        }
    }


    function verificarTeste(id) {
        $.ajax({
            url: "<?= site_url('recrutamento_presencial_testes/verificar_teste') ?>/" + id,
            type: "POST",
            dataType: "JSON",
            success: function (json) {
                id_teste = id;
                modeloTeste = json.tipo;
                switch (json.tipo) {
                    case 'M':
                        modeloTeste = 'matematica';
                        break;
                    case 'R':
                        modeloTeste = 'raciocinio_logico';
                        break;
                    case 'P':
                        modeloTeste = 'portugues';
                        break;
                    case 'L':
                        modeloTeste = 'lideranca';
                        break;
                    case 'C':
                        modeloTeste = 'perfil_personalidade';
                        break;
                    case 'D':
                        modeloTeste = 'digitacao';
                        break;
                    case 'I':
                        modeloTeste = 'interpretacao';
                        break;
                    case 'E':
                        modeloTeste = 'entrevista';
                }
                if (json.data_acesso === null) {
                    $('#em_execucao, #btnContinuar_Teste').hide();
                    $('#btnIniciar_Teste').show();
                } else {
                    $('#em_execucao, #btnContinuar_Teste').show();
                    $('#btnIniciar_Teste').hide();
                }
                if (json.tempo_duracao.length > 0) {
                    $('#tempo_duracao').html('de <strong>' + json.tempo_duracao + ' minutos</strong>');
                } else {
                    $('#tempo_duracao').html('até o dia <strong>' + json.data_termino + '</strong>');
                }

                $('#modal_teste').modal('show');
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error getting data');
            }
        });
    }


    function iniciarTeste() {
        setTimeout(function () {
            $('#modal_teste').modal('hide');
            table.ajax.reload(null, false);
        }, 1);

        //window.open("<?php //echo site_url('candidatoTestes'); ?>///" + modeloTeste + '/' + id_teste, '_blank');
        window.open("<?= site_url('recrutamento_presencial_testes'); ?>/" + modeloTeste + '/' + id_teste, '_blank');
    }

</script>

<?php require_once 'end_html.php'; ?>
