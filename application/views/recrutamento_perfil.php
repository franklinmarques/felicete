<?php require_once 'header.php'; ?>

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

    .text-nowrap {
        white-space: nowrap;
    }

    ul.nav-pills li {
        margin: 0 5px;
    }

    ul.nav-pills li a {
        border: 1px solid #ccc;
        font-size: 12px;
        font-weight: bold;
        border-radius: 20px;
    }

    ul.nav-tabs li.active a,
    ul.nav-pills li.active a {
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
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->

        <div class="row">
            <div class="col-md-12">

                <div class="row">
                    <div class="col col-sm-12">
                        <img src="<?= base_url('assets/images/recrusel.jpg') ?>" width="100%" height="auto">
                    </div>
                </div>

                <div id="alert" style="margin-top: 20px;"></div>

                <div class="page-header text-primary" style="margin: 20px 0 20px;">
                    <div class="row">
                        <div class="col col-sm-5">
                            <h3><strong>Cadastro do candidato</strong></h3>
                            <h4><strong>Utilize os botões para acessar</strong></h4>
                        </div>
                        <div class="col col-sm-7 form-inline">
                            <?php if (in_array($this->session->userdata('tipo'), ['candidato', 'candidato_externo'])): ?>
                                <br>
                                <div class="row">
                                    <div class="col col-sm-4 text-right">
                                        <button class="btn btn-danger" onclick="deletePerfil();">Excluir meu cadastro
                                        </button>
                                    </div>
                                    <div class="col col-sm-8" style="padding-left: 0;">
                                        <span class="text-danger"><strong>Esta opção removerá todos os seus dados de 
                                            cadastro deste banco de oportunidades de emprego e trabalho de acordo com 
                                            as exigências da LGPD.</strong></span>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div id="modal_delete_perfil" backdrop="static" class="modal fade bs-example-modal-sm" tabindex="-1"
                     role="dialog" aria-labelledby="mySmallModalLabel">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-body">
                                Caro candidato, Seus dados pessoais foram excluídos da plataforma. Você será
                                redirecionado para
                                a página inicial. Caso deseje participar de nossos processos seletivos, você deverá se
                                cadastrar
                                novamente!
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default"
                                        onclick="location.href = '<?= site_url('candidato/cadastro/excluir') ?>'">
                                    Continuar
                                </button>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="row">
                    <div class="col-xs-12">
                        <ul class="nav nav-pills visible-xs" role="tablist">
                            <li role="presentation" class="active">
                                <a href="#dados_cadastrais" aria-controls="dados_cadastrais" role="tab"
                                   data-toggle="tab">Dados</a>
                            </li>
                            <?php if (empty($id)): ?>
                                <li role="presentation" class="disabled">
                                    <a href="#">Formação</a>
                                </li>
                                <li role="presentation" class="disabled">
                                    <a href="#">Histórico</a>
                                </li>
                            <?php else: ?>
                                <li role="presentation">
                                    <a href="#formacao" aria-controls="formacao" role="tab"
                                       data-toggle="tab">Formação</a>
                                </li>
                                <li role="presentation">
                                    <a href="#historico_profissional" aria-controls="historico_profissional" role="tab"
                                       data-toggle="tab">Histórico</a>
                                </li>
                                <li role="presentation">
                                    <a href="#objetivos_profissionais" aria-controls="objetivos_profissionais"
                                       role="tab"
                                       data-toggle="tab">Objetivos</a>
                                </li>
                                <li role="presentation">
                                    <a href="#documento" aria-controls="documento" role="tab"
                                       data-toggle="pill">Docs</a>
                                </li>
                                <!-- <li role="presentation">
                                    <a href="#curriculo" aria-controls="curriculo" role="tab"
                                    data-toggle="tab">Currículo</a>
                                </li> -->
                            <?php endif; ?>
                        </ul>
                        <ul class="nav nav-pills hidden-xs" role="tablist">
                            <li role="presentation" class="active">
                                <a href="#dados_cadastrais" aria-controls="dados_cadastrais" role="tab"
                                   data-toggle="tab">Dados
                                    pessoais</a>
                            </li>
                            <?php if (empty($id)): ?>
                                <li role="presentation" class="disabled">
                                    <a href="#">Formação</a>
                                </li>
                                <li role="presentation" class="disabled">
                                    <a href="#">Histórico profissional</a>
                                </li>
                            <?php else: ?>
                                <li role="presentation">
                                    <a href="#formacao" aria-controls="formacao" role="tab"
                                       data-toggle="tab">Formação</a>
                                </li>
                                <li role="presentation">
                                    <a href="#historico_profissional" aria-controls="historico_profissional" role="tab"
                                       data-toggle="tab">Histórico profissional</a>
                                </li>
                                <li role="presentation">
                                    <a href="#objetivos_profissionais" aria-controls="objetivos_profissionais"
                                       role="tab"
                                       data-toggle="tab">Objetivos profissionais</a>
                                </li>
                                <li role="presentation" style="margin: 0 5px;">
                                    <a href="#documento" aria-controls="documento" role="tab"
                                       data-toggle="pill">Documentos</a>
                                </li>
                                <!-- <li role="presentation">
                                    <a href="#curriculo" aria-controls="curriculo" role="tab"
                                    data-toggle="tab">Currículo</a>
                                </li> -->
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>

                <hr/>

                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="dados_cadastrais">
                        <div class="row">
                            <div class="col col-md-12">
                                <?= form_open_multipart($url, 'id="form" data-aviso="alert" class="form-horizontal ajax-upload autocomplete="off"'); ?>
                                <input type="hidden" name="id" value="<?= $id ?>"/>
                                <input type="hidden" name="previous_url" value="<?= $previous_url ?>"/>
                                <fieldset>
                                    <legend class="text-primary"><strong>Campos obrigatórios</strong></legend>
                                    <div class="form-group last">
                                        <label class="col-sm-2 control-label">Foto</label>
                                        <div class="col-lg-5 controls">
                                            <div class="fileinput fileinput-new" data-provides="fileinput">
                                                <div class="fileinput-new thumbnail"
                                                     style="width: auto; height: 150px; max-width: 150px; max-height: 150px">
                                                    <?php if (empty($foto)): ?>
                                                        <img src="<?= base_url('imagens/usuarios/Sem+imagem.png') ?>"
                                                             alt="Sem imagem"/>
                                                    <?php else: ?>
                                                        <img src="<?= base_url('imagens/usuarios/' . $foto) ?>"
                                                             alt="<?= $foto ?>"/>
                                                    <?php endif; ?>
                                                </div>
                                                <div class="fileinput-preview fileinput-exists thumbnail"
                                                     style="width: auto; height: 150px; max-width: 150px; max-height: 150px"></div>
                                                <div>
                                                    <div class="btn btn-default btn-file">
                                                        <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar imagem</span>
                                                        <span class="fileinput-exists"><i class="fa fa-undo"></i> Alterar</span>
                                                        <input type="file" name="foto" class="default"
                                                               accept="image/*"/>
                                                    </div>
                                                    <a href="#" class="btn btn-default fileinput-exists"
                                                       data-dismiss="fileinput"><i class="fa fa-trash"></i> Remover</a>
                                                </div>
                                                <span class="help-block">Formato: gif, jpg ou png</span>
                                            </div>
                                        </div>
                                        <div class="col-sm-5 text-right">
                                            <button id="btnSave" type="button" class="btn btn-success"><i
                                                        class="fa fa-save"></i>
                                                &nbsp;Salvar
                                            </button>
                                            <?php if ($this->session->userdata('logado') == false): ?>
                                                <button id="btnSaveAndExit" type="button" class="btn btn-success"><i
                                                            class="fa fa-save"></i>
                                                    &nbsp;Salvar e voltar
                                                </button>
                                            <?php endif; ?>
                                            <!-- <button type="button" class="btn btn-default" onclick="history.back()"><i
                                                        class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                            </button> -->
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label
                                                class="col-sm-2 control-label"><?= $this->session->userdata('tipo') === 'candidato' ? 'Nome' : 'Nome candidato' ?></label>
                                        <div class="col-lg-7 controls">
                                            <input type="text" name="nome"
                                                   placeholder="<?= $this->session->userdata('tipo') === 'candidato' ? 'Nome completo' : 'Nome do candidato' ?>"
                                                   value="<?= $nome ?>" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Data nascimento</label>
                                        <div class="col-sm-2">
                                            <input type="text" name="data_nascimento" placeholder="dd/mm/aaaa"
                                                   value="<?= $data_nascimento; ?>"
                                                   class="form-control text-center date"/>
                                        </div>
                                        <label class="col-sm-1 control-label">Sexo</label>
                                        <div class="col-sm-2">
                                            <?= form_dropdown('sexo', $sexos, $sexo, 'class="form-control"'); ?>
                                        </div>
                                        <label class="col-sm-1 control-label text-nowrap">Estado civil</label>
                                        <div class="col-sm-3">
                                            <?= form_dropdown('estado_civil', $estados_civis, $estado_civil, 'class="form-control"'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Telefone</label>
                                        <div class="col-lg-4 controls">
                                            <input type="text" name="telefone" placeholder="Telefone"
                                                   value="<?= $telefone ?>"
                                                   class="form-control"/>
                                        </div>
                                        <label class="col-sm-1 control-label">E-mail</label>
                                        <div class="col-lg-4 controls">
                                            <input type="email" name="email" placeholder="E-mail"
                                                   value="<?= $email ?>"
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Senha</label>
                                        <div class="col-lg-4 controls">
                                            <input type="password" name="senha" placeholder="Senha" value=""
                                                   max="32"
                                                   class="form-control" autocomplete="new-password"/>
                                        </div>
                                        <label class="col-sm-1 control-label">Confirmar senha</label>
                                        <div class="col-lg-4 controls">
                                            <input type="password" name="confirmarsenha"
                                                   placeholder="Confirmar senha"
                                                   value=""
                                                   max="32" class="form-control" autocomplete="new-password"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Data/hora inscrição</label>
                                        <div class="col-lg-3 controls">
                                            <input type="text" name="data_inscricao" placeholder="dd/mm/aaaa hh:mm"
                                                   value="<?= $data_inscricao ?>"
                                                   class="form-control text-center datetime"/>
                                        </div>
                                        <label class="col-sm-3 control-label">Data/hora atualização</label>
                                        <div class="col-lg-3 controls">
                                            <input type="text" name="data_edicao" placeholder="dd/mm/aaaa hh:mm"
                                                   value="<?= $data_edicao ?>"
                                                   class="form-control text-center datetime"/>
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
                                                   value="<?= $nome_mae ?>" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Nome do pai</label>
                                        <div class="col-lg-7 controls">
                                            <input type="text" name="nome_pai"
                                                   placeholder="Nome do pai do(a) candidato(a)"
                                                   value="<?= $nome_pai ?>" class="form-control"/>
                                        </div>
                                    </div>
                                    <?php if ($this->session->userdata('tipo') !== 'candidato') : ?>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Status</label>
                                            <div class="col-sm-3 col-lg-2 controls">
                                                <select name="status" class="form-control">
                                                    <option value="A">Ativo</option>
                                                    <option value="E">Excluído</option>
                                                </select>
                                            </div>
                                            <label class="col-sm-2 control-label">Nível de acesso</label>
                                            <div class="col-sm-3 col-lg-2 controls">
                                                <select name="nivel_acesso" class="form-control">
                                                    <option value="C">Candidato</option>
                                                </select>
                                            </div>
                                            <label class="col-sm-1 control-label">RG</label>
                                            <div class="col-lg-2 controls">
                                                <input type="text" name="rg" id="rg" placeholder="RG" value="<?= $rg ?>"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Órgão emissor RG</label>
                                        <div class="col-lg-2 controls">
                                            <input type="text" name="rg_orgao_emissor" id="rg_orgao_emissor"
                                                   placeholder="Órgão emisssor" value="<?= $rg_orgao_emissor ?>"
                                                   class="form-control"/>
                                        </div>
                                        <label class="col-sm-2 control-label">Data emissão RG</label>
                                        <div class="col-lg-2 controls">
                                            <input type="text" name="rg_data_emissao" id="rg_data_emissao"
                                                   placeholder="dd/mm/aaaa" value="<?= $rg_data_emissao ?>"
                                                   class="form-control text-center date"/>
                                        </div>
                                        <label class="col-sm-1 control-label">CPF</label>
                                        <div class="col-lg-2 controls">
                                            <input type="text" name="cpf" id="cpf" placeholder="CPF"
                                                   value="<?= $cpf ?>"
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">PIS</label>
                                        <div class="col-lg-2 controls">
                                            <input type="text" name="pis" id="pis" placeholder="PIS"
                                                   value="<?= $pis ?>"
                                                   class="form-control"/>
                                        </div>
                                        <label class="col-sm-1 control-label">CEP</label>
                                        <div class="col-lg-4">
                                            <div class="input-group">
                                                <input type="text" name="cep" id="cep" placeholder="CEP"
                                                       value="<?= $cep ?>"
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
                                                   value="<?= $logradouro ?>" class="form-control"/>
                                        </div>
                                        <label class="col-sm-1 control-label">Número</label>
                                        <div class="col-lg-2 controls">
                                            <input type="number" name="numero" value="<?= $numero ?>"
                                                   class="form-control text-right"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Complemento</label>
                                        <div class="col-lg-4 controls">
                                            <input type="text" name="complemento" id="complemento"
                                                   placeholder="Complemento"
                                                   value="<?= $complemento ?>" class="form-control"/>
                                        </div>
                                        <label class="col-sm-1 control-label">Bairro</label>
                                        <div class="col-lg-4 controls">
                                            <input type="text" name="bairro" id="bairro" placeholder="Bairro"
                                                   value="<?= $bairro ?>" class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Estado</label>
                                        <div class="col-sm-2 controls">
                                            <?= form_dropdown('estado', $estados, $estado, 'id="estado" class="form-control filtro"'); ?>
                                        </div>
                                        <label class="col-sm-1 control-label">Cidade </label>
                                        <div class="col-lg-6 controls">
                                            <?= form_dropdown('cidade', $cidades, $cidade, 'id="cidade" class="form-control filtro"'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Escolaridade</label>
                                        <div class="col-sm-4 col-lg-3 controls">
                                            <?= form_dropdown('escolaridade', $escolaridades, $escolaridade, 'id="escolaridade" class="form-control"'); ?>
                                        </div>
                                        <label class="col-sm-1 control-label">Deficiência</label>
                                        <div class="col-sm-4 col-lg-3 controls">
                                            <?= form_dropdown('deficiencia', $deficiencias, $deficiencia, 'id="deficiencia" class="form-control"'); ?>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-sm-2 control-label">Fonte contratação</label>
                                        <div class="col-sm-5 col-lg-4 controls">
                                            <?= form_dropdown('fonte_contratacao', $fontesContratacao, $fonte_contratacao, 'class="form-control"'); ?>
                                        </div>
                                    </div>
                                </fieldset>
                                <fieldset>
                                    <legend class="text-primary"><strong>Profissões</strong></legend>
                                    <div class="row">
                                        <div class="form-group">
                                            <label class="col-sm-3 control-label">Profissão/cargo/função 1</label>
                                            <div class="col-sm-6">
                                                <input type="text" name="profissao_cargo_funcao_1"
                                                       placeholder="Profissão/cargo/função 1"
                                                       value="<?= $profissao_cargo_funcao_1; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-3 control-label">Profissão/cargo/função 2</label>
                                            <div class="col-sm-6">
                                                <input type="text" name="profissao_cargo_funcao_2"
                                                       placeholder="Profissão/cargo/função 2"
                                                       value="<?= $profissao_cargo_funcao_2; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <?= form_close(); ?>
                            </div>
                        </div>
                    </div>

                    <div role="tabpanel" class="tab-pane" id="formacao">
                        <?= form_open('recrutamento_candidatos/ajax_update_formacao', 'data-aviso="alert" class="form-horizontal ajax-upload autocomplete="off"'); ?>
                        <input type="hidden" name="id_usuario" value="<?= $id ?>"/>
                        <input type="hidden" name="previous_url" value="<?= $previous_url ?>"/>
                        <div class="row">
                            <div class="col-sm-6">
                                <i class="text-primary"><strong>*</strong> O nível cujo nome da instituição estiver em
                                    branco será removido do cadastro.</i>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="submit" name="submit" class="btn btn-success"><i
                                            class="fa fa-save"></i>
                                    &nbsp;Salvar
                                </button>
                                <!-- <button type="button" class="btn btn-default" onclick="history.back()"><i
                                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                </button> -->
                            </div>
                        </div>
                        <hr>
                        <div class="form-group last">
                            <label class="col-sm-3 control-label">Nível de escolaridade mais elevado</label>
                            <div class="col-lg-4 controls">
                                <?= form_dropdown('escolaridade', $escolaridades, $escolaridade, 'class="form-control"'); ?>
                            </div>
                            <div class="col-sm-6">
                                <i class="text-danger"><strong>*</strong> Níveis superiores ao valor deste campo não
                                    serão considerados.</i>
                            </div>
                        </div>
                        <br>
                        <fieldset>
                            <legend class="text-primary"><strong>Ensino Fundamental</strong></legend>
                            <input type="hidden" name="id[0]" value="<?= $formacao[0]->id; ?>">
                            <input type="hidden" name="id_escolaridade[0]"
                                   value="<?= $formacao[0]->id_escolaridade; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[0]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[0]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[0]" placeholder="aaaa"
                                           value="<?= $formacao[0]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                                <div class="col-sm-2 controls">
                                    <div class="checkbox">
                                        <label>
                                            <input name="concluido[0]" type="checkbox"
                                                   value="1" <?= $formacao[0]->concluido ? 'checked' : ''; ?>>Completo
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-primary"><strong>Ensino Médio</strong></legend>
                            <input type="hidden" name="id[1]" value="<?= $formacao[1]->id; ?>">
                            <input type="hidden" name="id_escolaridade[1]"
                                   value="<?= $formacao[1]->id_escolaridade; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 1</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[1]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[1]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-1 control-label">Tipo</label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[1]"
                                           value="N" <?= $formacao[1]->tipo == 'N' ? 'checked' : ''; ?>> Normal
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[1]"
                                           value="T" <?= $formacao[1]->tipo == 'T' ? 'checked' : ''; ?>> Técnico
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[1]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[1]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[1]" placeholder="aaaa"
                                           value="<?= $formacao[1]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[2]" value="<?= $formacao[2]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 2</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[2]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[2]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-1 control-label">Tipo</label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[2]"
                                           value="N" <?= $formacao[2]->tipo == 'N' ? 'checked' : ''; ?>> Normal
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[2]"
                                           value="T" <?= $formacao[2]->tipo == 'T' ? 'checked' : ''; ?>> Técnico
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[2]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[2]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[2]" placeholder="aaaa"
                                           value="<?= $formacao[2]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[3]" value="<?= $formacao[3]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 1</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[3]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[3]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-1 control-label">Tipo</label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[3]"
                                           value="N" <?= $formacao[3]->tipo == 'N' ? 'checked' : ''; ?>> Normal
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[3]"
                                           value="T"<?= $formacao[3]->tipo == 'T' ? ' checked' : ''; ?>> Técnico
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[3]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[3]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[3]" placeholder="aaaa"
                                           value="<?= $formacao[3]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-primary"><strong>Graduação</strong></legend>
                            <input type="hidden" name="id[4]" value="<?= $formacao[4]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 1</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[4]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[4]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-1 control-label">Tipo</label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[4]"
                                           value="B"<?= $formacao[4]->tipo == 'B' ? ' checked' : ''; ?>> Bacharel
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[4]"
                                           value="T"<?= $formacao[4]->tipo == 'T' ? ' checked' : ''; ?>> Tecnólogo
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[4]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[4]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[4]" placeholder="aaaa"
                                           value="<?= $formacao[4]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[5]" value="<?= $formacao[5]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 2</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[5]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[5]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-1 control-label">Tipo</label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[5]"
                                           value="B"<?= $formacao[5]->tipo == 'B' ? ' checked' : ''; ?>> Bacharel
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[5]"
                                           value="T"<?= $formacao[5]->tipo == 'T' ? ' checked' : ''; ?>> Tecnólogo
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[5]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[5]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[5]" placeholder="aaaa"
                                           value="<?= $formacao[5]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[6]" value="<?= $formacao[6]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 3</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[6]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[6]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-1 control-label">Tipo</label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[6]"
                                           value="B"<?= $formacao[6]->tipo == 'B' ? ' checked' : ''; ?>> Bacharel
                                </label>
                                <label class="radio-inline">
                                    <input type="radio" name="tipo[6]"
                                           value="T"<?= $formacao[6]->tipo == 'T' ? ' checked' : ''; ?>> Tecnólogo
                                </label>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[6]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[6]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[6]" placeholder="aaaa"
                                           value="<?= $formacao[6]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-primary"><strong>Pós-Graduação</strong></legend>
                            <input type="hidden" name="id[7]" value="<?= $formacao[7]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 1</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[7]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[7]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[7]" placeholder="aaaa"
                                           value="<?= $formacao[7]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[7]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[7]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[8]" value="<?= $formacao[7]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 2</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[8]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[8]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[8]" placeholder="aaaa"
                                           value="<?= $formacao[8]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[8]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[8]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[9]" value="<?= $formacao[9]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 3</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[9]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[9]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[9]" placeholder="aaaa"
                                           value="<?= $formacao[9]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[9]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[9]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-primary"><strong>Mestrado</strong></legend>
                            <input type="hidden" name="id[10]" value="<?= $formacao[10]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 1</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[10]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[10]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[10]" placeholder="aaaa"
                                           value="<?= $formacao[10]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[10]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[10]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[11]" value="<?= $formacao[11]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 2</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[11]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[11]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[11]" placeholder="aaaa"
                                           value="<?= $formacao[11]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[11]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[11]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[12]" value="<?= $formacao[12]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Curso 3</label>
                                <div class="col-sm-4 controls">
                                    <input type="text" name="curso[12]" placeholder="Nome do curso de formação"
                                           value="<?= $formacao[12]->curso; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 control-label">Ano de conclusão</label>
                                <div class="col-sm-2 controls">
                                    <input type="number" name="ano_conclusao[12]" placeholder="aaaa"
                                           value="<?= $formacao[12]->ano_conclusao; ?>"
                                           class="form-control text-right" size="4" min="0"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Instituição<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-4">
                                    <input type="text" name="instituicao[12]"
                                           placeholder="Nome da instituição de ensino"
                                           value="<?= $formacao[12]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                        </fieldset>

                        <?= form_close(); ?>
                    </div>

                    <div role="tabpanel" class="tab-pane" id="historico_profissional">
                        <?= form_open('recrutamento_candidatos/ajax_update_historico', 'data-aviso="alert" class="form-horizontal ajax-upload autocomplete="off"'); ?>
                        <input type="hidden" name="id_usuario" value="<?= $id ?>"/>
                        <input type="hidden" name="previous_url" value="<?= $previous_url ?>"/>
                        <div class="row">
                            <div class="col-sm-6">
                                <i class="text-primary"><strong>*</strong> O grupo cujo nome da empresa estiver em
                                    branco será removido do cadastro.</i>
                            </div>
                            <div class="col-sm-6 text-right">
                                <button type="submit" name="submit" class="btn btn-success"><i
                                            class="fa fa-save"></i>
                                    &nbsp;Salvar
                                </button>
                                <!-- <button type="button" class="btn btn-default" onclick="history.back()"><i
                                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                </button> -->
                            </div>
                        </div>
                        <fieldset>
                            <legend class="text-primary"><strong>Experiência profissional</strong></legend>
                            <input type="hidden" name="id[0]" value="<?= $historicoProfissional[0]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 1<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[0]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[0]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[0]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[0]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[0]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[0]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[0]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[0]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[0]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[0]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[0]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[0]->cargo_saida; ?>"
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
                                               value="<?= $historicoProfissional[0]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[0]"
                                               value="<?= $historicoProfissional[0]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[0]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[0]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[0]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[0]->realizacoes; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[1]" value="<?= $historicoProfissional[1]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 2<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[1]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[1]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[1]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[1]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[1]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[1]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[1]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[1]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[1]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[1]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[1]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[1]->cargo_saida; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Salário de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_entrada[1]"
                                               value="<?= $historicoProfissional[1]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[1]"
                                               value="<?= $historicoProfissional[1]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[1]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[1]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[1]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[1]->realizacoes; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[2]" value="<?= $historicoProfissional[2]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 3<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[2]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[2]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[2]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[2]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[2]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[2]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[2]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[2]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[2]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[2]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[2]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[2]->cargo_saida; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Salário de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_entrada[2]"
                                               value="<?= $historicoProfissional[2]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[2]"
                                               value="<?= $historicoProfissional[2]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[2]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[2]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[2]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[2]->realizacoes; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[3]" value="<?= $historicoProfissional[3]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 4<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[3]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[3]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[3]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[3]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[3]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[3]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[3]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[3]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[3]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[3]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[3]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[3]->cargo_saida; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Salário de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_entrada[3]"
                                               value="<?= $historicoProfissional[3]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[3]"
                                               value="<?= $historicoProfissional[3]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[3]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[3]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[3]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[3]->realizacoes; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[4]" value="<?= $historicoProfissional[4]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 5<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[4]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[4]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[4]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[4]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[4]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[4]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[4]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[4]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[4]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[4]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[4]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[4]->cargo_saida; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Salário de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_entrada[4]"
                                               value="<?= $historicoProfissional[4]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[4]"
                                               value="<?= $historicoProfissional[4]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[4]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[4]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[4]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[4]->realizacoes; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[5]" value="<?= $historicoProfissional[5]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 6<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[5]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[5]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[5]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[5]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[5]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[5]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[5]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[5]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[5]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[5]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[5]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[5]->cargo_saida; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Salário de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_entrada[5]"
                                               value="<?= $historicoProfissional[5]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[5]"
                                               value="<?= $historicoProfissional[5]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[5]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[5]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[5]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[5]->realizacoes; ?></textarea>
                                </div>
                            </div>
                            <hr>
                            <input type="hidden" name="id[6]" value="<?= $historicoProfissional[6]->id; ?>">
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Empresa 7<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="instituicao[6]" placeholder="Nome da empresa"
                                           value="<?= $historicoProfissional[6]->instituicao; ?>"
                                           class="form-control"/>
                                </div>
                                <div class="col-sm-2 text-right">
                                    <?php if ($historicoProfissional[6]->id): ?>
                                        <button type="button" class="btn btn-danger btn-sm"
                                                onclick="deleteHistoricoProfissional(<?= $historicoProfissional[6]->id; ?>)">
                                            <i class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php else: ?>
                                        <button type="button" class="btn btn-danger btn-sm" disabled><i
                                                    class="fa fa-times"></i> Apagar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Data de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_entrada[6]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[6]->data_entrada; ?>"
                                           class="form-control text-center date"/>
                                </div>
                                <label class="col-sm-2 control-label">Data de saída</label>
                                <div class="col-sm-2">
                                    <input type="text" name="data_saida[6]" placeholder="dd/mm/aaaa"
                                           value="<?= $historicoProfissional[6]->data_saida; ?>"
                                           class="form-control text-center date"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_entrada[6]"
                                           placeholder="Nome do cargo de entrada"
                                           value="<?= $historicoProfissional[6]->cargo_entrada; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Cargo de saída</label>
                                <div class="col-sm-8">
                                    <input type="text" name="cargo_saida[6]" placeholder="Nome do cargo de saída"
                                           value="<?= $historicoProfissional[6]->cargo_saida; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Salário de entrada<span
                                            class="text-primary"> *</span></label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_entrada[6]"
                                               value="<?= $historicoProfissional[6]->salario_entrada; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                                <label class="col-sm-2 control-label">Salário de saída</label>
                                <div class="col-sm-2">
                                    <div class="input-group">
                                        <span class="input-group-addon">R$</span>
                                        <input type="text" name="salario_saida[6]"
                                               value="<?= $historicoProfissional[6]->salario_saida; ?>"
                                               class="form-control text-right valor"/>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Razão da saída</label>
                                <div class="col-sm-9">
                                        <textarea name="motivo_saida[6]" class="form-control" rows="1"
                                                  maxlength="255"><?= $historicoProfissional[6]->motivo_saida; ?></textarea>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Realizações</label>
                                <div class="col-sm-9">
                                        <textarea name="realizacoes[6]" class="form-control"
                                                  rows="3"><?= $historicoProfissional[6]->realizacoes; ?></textarea>
                                </div>
                            </div>
                        </fieldset>

                        <?= form_close(); ?>
                    </div>

                    <div role="tabpanel" class="tab-pane" id="objetivos_profissionais">
                        <?= form_open('recrutamento_candidatos/ajax_update_objetivos/' . $id, 'id="form_objetivos_profissionais" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                        <div class="row">
                            <div class="col-xs-12 col-sm-6">
                            </div>
                            <div class="col-xs-12 col-sm-6 text-right visible-xs">
                                <button type="submit" class="btn btn-success btnSave"
                                        id="objetivos_profissionais_btn">
                                    <i class="fa fa-save"></i> Salvar objetivos
                                </button>
                            </div>
                            <div class="col-xs-12 col-sm-6 text-right hidden-xs">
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

                    <div role="tabpanel" class="tab-pane" id="curriculo">
                        <h5 class="text-primary">Para anexar seu currículo digital (*.pdf), selecione o
                            mesmo e acione o botão "Importar".</h5>
                        <?= form_open_multipart('recrutamento_candidatos/ajax_update_curriculo', 'data-aviso="alert" class="form-horizontal ajax-upload autocomplete="off"'); ?>
                        <input type="hidden" name="id" value="<?= $id ?>"/>
                        <input type="hidden" name="previous_url" value="<?= $previous_url ?>"/>
                        <div class="row form-group">
                            <label class="col-sm-3 col-lg-2 control-label">Arquivo .pdf</label>
                            <div class="col-sm-7 col-lg-7 controls">
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput">
                                        <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                        <span class="fileinput-filename"></span>
                                    </div>
                                    <div class="input-group-addon btn btn-default btn-file">
                                        <span class="fileinput-new">Selecionar arquivo</span>
                                        <span class="fileinput-exists">Alterar</span>
                                        <input type="file" name="arquivo_curriculo" accept=".pdf">
                                    </div>
                                    <a href="#" class="input-group-addon btn btn-default fileinput-exists"
                                       data-dismiss="fileinput">Remover</a>
                                </div>
                                <?php if ($arquivo_curriculo): ?>
                                    <span class="help-block"><?= $arquivo_curriculo; ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="col-sm-2 col-lg-3 text-right">
                                <button type="submit" name="submit" class="btn btn-success">
                                    <i class="fa fa-upload"></i> Importar
                                </button>
                                <!-- <button type="button" class="btn btn-default" onclick="history.back()"><i
                                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                </button> -->
                            </div>
                        </div>
                        <?= form_close(); ?>
                        <?php if ($arquivo_curriculo): ?>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12">
                                    <iframe id="arquivo_curriculo"
                                            src="https://docs.google.com/gview?embedded=true&url=<?= base_url('arquivos/curriculos/' . convert_accented_characters($arquivo_curriculo)) ?>"
                                            width="100%" height="450px" style="border-width: 0;" loading="eager"
                                            allowfullscreen></iframe>
                                </div>
                            </div>
                        <?php endif; ?>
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
                                            <input class="id" type="hidden" name="id_usuario" value="<?= $id ?>">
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
                                                <label class="col-sm-2 control-label titulo">Arquivo .pdf<span
                                                            class="text-primary"> *</span></label>
                                                <div class="col-sm-9 controls">
                                                    <div id="arquivo_documento" style="margin-bottom: 0;"
                                                         class="fileinput fileinput-new input-group"
                                                         data-provides="fileinput">
                                                        <div class="form-control" data-trigger="fileinput">
                                                            <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                            <span class="fileinput-preview fileinput-filename"></span>
                                                        </div>
                                                        <div class="input-group-addon btn btn-default btn-file">
                                                            <span class="fileinput-new">Selecionar arquivo</span>
                                                            <span class="fileinput-exists">Alterar</span>
                                                            <input type="file" name="arquivo" accept="application/pdf"/>
                                                        </div>
                                                        <a href="#"
                                                           class="input-group-addon btn btn-default fileinput-exists"
                                                           data-dismiss="fileinput">Limpar</a>
                                                    </div>
                                                    <span class="text-danger"
                                                          style="font-size: large; font-weight: bold;">Somente arquivos .pdf | O nome do arquivo não pode conter acentuação ou sinais especiais (á,é,í,ó,ú,à,è,ì,ò,ù,!,@,#,$,%,¨,&,*,-,_,+,= ....)</span>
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
                                                width="100%" height="480px" frameborder="0"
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
                </div>

            </div>
        </div>

        <!-- page end-->

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->

<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css") ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - <?= $titulo ?>';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js") ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    $('#cpf').mask('000.000.000-00', {reverse: true});
    $('#rg').mask('00.000.000-0', {reverse: true});
    $('#pis').mask('00.000.000.000', {reverse: true});
    $('#cep').mask('00000-000');
    $('.date').mask('00/00/0000');
    $('.datetime').mask('00/00/0000 00:00');
    $('.valor').mask('##.###.##0,00', {reverse: true});

    let table_documentos;

    $(document).ready(function () {
        $('#arquivo_curriculo').prop('src', 'https://docs.google.com/gview?embedded=true&url=<?= base_url('arquivos/curriculos/' . convert_accented_characters($arquivo_curriculo)) ?>');

        table_documentos = $('#table_documentos').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'searching': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('candidato/cadastro/ajax_list_documentos/' . $id) ?>',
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
    });


    function reloadTable() {
        table_documentos.ajax.reload(null, false);
    }


    $('#consultar_cep').on('click', function () {
        const cep = $('#cep').val();
        if (cep.length > 0) {
            $.ajax({
                url: "<?= site_url('recrutamento_candidatos/consultar_cep') ?>/",
                type: "POST",
                dataType: "json",
                data: {
                    cep: cep
                },
                beforeSend: function () {
                    $('#consultar_cep').html('<i class="glyphicon glyphicon-search"></i> Consultando...').prop('disabled', true);
                },
                success: function (json) {
                    if (json.erro === undefined) {
                        $('#logradouro').val(json.logradouro);
                        $('#complemento').val(json.complemento);
                        $('#bairro').val(json.bairro);
                        $('#estado').val(json.estado);
                        $('#numero').val(json.numero);
                        $('#cidade').html(json.cidade);
                    } else {
                        alert("CEP não encontrado.");
                        $('.filtro').val();
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                },
                complete: function () {
                    $('#consultar_cep').html('<i class="glyphicon glyphicon-search"></i> Consultar CEP').prop('disabled', false);
                }
            });
        }
    });


    $('#estado').on('change', function () {
        $.ajax({
            url: "<?= site_url('recrutamento_candidatos/ajax_cidades') ?>/",
            type: "POST",
            dataType: "JSON",
            data: {
                estado: $(this).val()
            },
            success: function (data) {
                $('#cidade').html(data.cidades);
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });


    $('#btnSave').on('click', function () {
        $('#form [name="previous_url"]').val('<?= $previous_url ?>');
        $('#form').submit();
    });


    $('#btnSaveAndExit').on('click', function () {
        $('#form [name="previous_url"]').val('<?= $previous_url ?>');
        $('#form').submit();
    });


    function deleteFormacao(id) {
        if (confirm('Deseja apagar o item da formação?')) {
            $.ajax({
                url: '<?= site_url('recrutamento_candidatos/ajax_delete_formacao') ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    previous_url: '<?= $previous_url ?>'
                },
                success: function (json) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    if (parseInt(json.retorno)) {
                        $('#alert').html('<div class="alert alert-success">' + json.aviso + '</div>').hide().fadeIn('slow', function () {
                            if (parseInt(json.redireciona))
                                top.location.href = json.pagina;
                        });
                    } else {
                        $('#alert').html('<div class="alert alert-danger">' + json.aviso + '</div>').hide().fadeIn('slow');
                        $("#box-progresso").fadeOut('slow');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }
    }


    function deleteHistoricoProfissional(id) {
        if (confirm('Deseja apagar o item do histórico profissional?')) {
            $.ajax({
                url: '<?= site_url('recrutamento_candidatos/ajax_delete_historico_profissional') ?>',
                type: 'POST',
                dataType: 'json',
                data: {
                    id: id,
                    previous_url: '<?= $previous_url ?>'
                },
                success: function (json) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    if (parseInt(json.retorno)) {
                        $('#alert').html('<div class="alert alert-success">' + json.aviso + '</div>').hide().fadeIn('slow', function () {
                            if (parseInt(json.redireciona))
                                top.location.href = json.pagina;
                        });
                    } else {
                        $('#alert').html('<div class="alert alert-danger">' + json.aviso + '</div>').hide().fadeIn('slow');
                        $("#box-progresso").fadeOut('slow');
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                }
            });
        }
    }


    function addDocumento() {
        save_method = 'add';
        $('#form_documento')[0].reset();
        $('#form_documento [name="id"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#arquivo_documento').removeClass('fileinput-exists').addClass('fileinput-new')
            .fileinput({'name': ''}).find('[type="hidden"]').val('');
        $('.modal-title').text('Adicionar documento');
        $('#modal_documento').modal('show');
        $('.combo_nivel1').hide();
    }


    function editDocumento(id) {
        save_method = 'update';
        $('#form_documento')[0].reset();
        $('#form_documento [name="id"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('candidato/cadastro/editar_documento') ?>',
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
            'url': '<?= site_url('candidato/cadastro/salvar_documento') ?>',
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
                'url': '<?= site_url('candidato/cadastro/excluir_documento') ?>',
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


    function deletePerfil() {
        if (confirm('Tem certeza de que quer excluir seu cadastro?')) {
            $('#modal_delete_perfil').modal('show');
        }
    }

</script>

<?php require_once 'end_html.php'; ?>
