<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="ThemeBucket">
    <link rel="shortcut icon" href="<?= base_url('assets/images/favicon.ico') ?>">
    <title>Rhsuite - Vagas</title>
    <!--Core CSS -->
    <link href="<?= base_url('assets/bs3/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap-reset.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/font-awesome/css/font-awesome.css') ?>" rel="stylesheet">
    <!-- Custom styles for this template -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/style-responsive.css') ?>" rel="stylesheet"/>
    <link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-combobox/css/bootstrap-combobox.css") ?>">
    <link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css") ?>">
    <link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css") ?>"/>
    <!-- Just for debugging purposes. Don't actually copy this line! -->
    <!--[if lt IE 9]>
    <script src="js/ie8/ie8-responsive-file-warning.js"></script><![endif]-->
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->

    <?php if ($url_empresa): ?>
        <link rel="stylesheet"
              href="<?php echo base_url('assets/css/custom_' . $url_empresa . '.css'); ?>"/>
    <?php endif; ?>
    <style>

        body {
            background-image: url('<?= base_url($imagem_fundo ? 'imagens/usuarios/' . $imagem_fundo : 'assets/images/fdmrh3.jpg') ?>');
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center center;
            background-attachment: fixed;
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

        .btn-danger {
            color: #fff;
            background-color: #d9534f;
            border-color: #d43f3a;
        }

        .btn-default: {
            background-color: #fff !important;
            border-color: #ccc !important
            color: #333 !important;
        }

        label.control-label {
            font-weight: bold;
        }

        ul.nav-pills li {
            margin: 0 5px;

        }

        ul.nav-pills.visible-xs li a {
            cursor: default;
            border: 1px solid #ccc;
            border-radius: 20px;
            font-size: 15px;
            font-weight: bold;
            padding: 4px 10px;
        }

        ul.nav-pills.hidden-xs li a {
            cursor: default;
            border: 1px solid #ccc;
            border-radius: 20px;
            font-size: 14px;
            font-weight: normal;
        }

        ul.nav-pills li.active a {
            border-color: #2e6da4;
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
            border-radius: 20px !important;
        }

        #tab_escolaridade li.active a {
            color: #2e6da4;
            font-weight: bold;
        }

    </style>
</head>

<body>

<div id="cookie" class="text-danger text-center" style="background-color: #ffe; display: none;">
    Este site usa Cookies! Habilite o uso de cookies em seu navegador para o correto funcionamento do site.
</div>


<div class="container" style="background-color: rgba(255, 255, 255, 0.81);">
    <?php
    if ($url_empresa) {
        $logo = base_url('imagens/usuarios/' . $logo);
        $hr = '<hr style="margin-top:10px; margin-bottom:10px;"/>';
    } else {
        $logo = base_url('assets/img/logorhsuite3.png');
        $cabecalho = '';
        $hr = '';
    }
    ?>
    <div style="width: 100%; max-width: 370px; margin: 0 auto;">
        <div align="center">
            <img src="<?= $logo; ?>" style="width: auto; max-height: 100px; margin-bottom: 3%;">
            <h4 style="color: #111343; text-shadow: 1px 2px 4px rgba(0, 0, 0, .15);">
                <strong><?= $cabecalho; ?></strong></h4>
        </div>
    </div>
    <div style="width: 100%; max-width: 70%; margin: 0 auto;">
        <div align="center">
            <h4>Bem-vindo ao cadastro de candidatos.</h4>
            <!--            <h5>Preencha seus dados e participe de nossos processos-->
            <!--                seletivos.</h5>-->
        </div>
    </div>
    <br>
    <div class="panel panel-default">
        <div class="panel-heading">
            <h3 class="panel-title">Cadastro de candidato</h3>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-xs-12">
                    <div id="alert"></div>

                    <ul class="nav nav-pills visible-xs" role="tablist"
                        style="font-weight: bolder;">
                        <li role="presentation" <?= $aba === 1 ? 'class="active"' : '' ?>>
                            <a href="#dados_cadastrais" aria-controls="dados_cadastrais" role="tab"
                               data-toggle="pill">1</a>
                        </li>
                        <li role="presentation" <?= $aba === 2 ? 'class="active"' : '' ?>>
                            <a href="#formacao" aria-controls="formacao" role="tab" data-toggle="pill">2</a>
                        </li>
                        <li role="presentation" <?= $aba === 3 ? 'class="active"' : '' ?>>
                            <a href="#historico_profissional" aria-controls="historico_profissional" role="tab"
                               data-toggle="pill">3</a>
                        </li>
                        <li role="presentation" <?= $aba === 4 ? 'class="active"' : '' ?>>
                            <a href="#objetivos_profissionais" aria-controls="objetivos_profissionais" role="tab"
                               data-toggle="pill">4</a>
                        </li>
                        <li role="presentation" <?= $aba === 5 ? 'class="active"' : '' ?>>
                            <a href="#documentacao" aria-controls="documentacao" role="tab" data-toggle="pill">5</a>
                        </li>
                    </ul>

                    <ul class="nav nav-pills hidden-xs" role="tablist" style="font-weight: bolder;">
                        <li role="presentation" <?= $aba === 1 ? 'class="active"' : '' ?>>
                            <a href="#dados_cadastrais" aria-controls="dados_cadastrais" role="tab" data-toggle="pill">1.
                                Dados cadastrais</a>
                        </li>
                        <li role="presentation" <?= $aba === 2 ? 'class="active"' : '' ?>>
                            <a href="#formacao" aria-controls="formacao" role="tab" data-toggle="pill">2. Formação</a>
                        </li>
                        <li role="presentation" <?= $aba === 3 ? 'class="active"' : '' ?>>
                            <a href="#historico_profissional" aria-controls="historico_profissional" role="tab"
                               data-toggle="pill">3. Histórico profissional</a>
                        </li>
                        <li role="presentation" <?= $aba === 4 ? 'class="active"' : '' ?>>
                            <a href="#objetivos_profissionais" aria-controls="objetivos_profissionais" role="tab"
                               data-toggle="pill">4. Objetivos profissionais</a>
                        </li>
                        <li role="presentation" <?= $aba === 5 ? 'class="active"' : '' ?>>
                            <a href="#documentacao" aria-controls="documentacao" role="tab" data-toggle="pill">5.
                                Documentação (CV, laudos, ...)</a>
                        </li>
                    </ul>

                    <hr>

                    <div class="tab-content">
                        <div role="tabpanel" class="tab-pane fade <?= $aba === 1 ? 'in active' : '' ?>"
                             id="dados_cadastrais">
                            <?= form_open_multipart('#', 'id="form_dados_cadastrais" class="form-horizontal autocomplete="off"') ?>
                            <input type="hidden" name="codigo" value="<?= $codigo; ?>">
                            <input type="hidden" name="id" value="<?= $row->id ?>">
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <a class="btn btn-success" href="<?= site_url($url_empresa . 'vagas') ?>">
                                        <i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </a>
                                    <button type="button" class="btn btn-success btnValidarDadosCadastrais"
                                            onclick="validarDadosCadastrais();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            <br>
                            <fieldset>
                                <legend>Campos obrigatórios</legend>
                                <div class="form-group last">
                                    <label class="col-sm-2 control-label">Foto</label>
                                    <div class="col-lg-3 controls">
                                        <div class="fileinput fileinput-<?= $row->foto ? 'exists' : 'new' ?>"
                                             data-provides="fileinput">
                                            <div class="fileinput-new thumbnail" style="width: auto; height: 150px;">
                                                <img src="<?= base_url('imagens/usuarios/Sem+imagem.png') ?>"
                                                     alt="Sem imagem"/>
                                            </div>
                                            <div class="fileinput-preview fileinput-exists thumbnail"
                                                 style="width: auto; height: 150px;">
                                                <?php if ($row->foto): ?>
                                                    <img src="<?= base_url('imagens/usuarios/' . $row->foto) ?>"
                                                         alt="<?= $row->foto ?>"/>
                                                <?php else: ?>
                                                    <img src="<?= base_url('imagens/usuarios/Sem+imagem.png') ?>"
                                                         alt="Sem imagem"/>
                                                <?php endif; ?>
                                            </div>
                                            <div>
                                                <div class="btn btn-default btn-file">
                                                    <span class="fileinput-new"><i class="fa fa-paper-clip"></i> Selecionar imagem</span>
                                                    <span class="fileinput-exists"><i
                                                                class="fa fa-undo"></i> Alterar</span>
                                                    <input type="file" name="foto" class="default"
                                                           accept="image/*"/>
                                                </div>
                                                <a href="#" class="btn btn-default fileinput-exists"
                                                   data-dismiss="fileinput"><i class="fa fa-trash"></i> Remover</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 controls">
                                        <label class="control-label">Digite primeiramente o número de seu CPF <span
                                                    class="text-danger">*</span></label>
                                        <input type="text" id="cpf" name="cpf" placeholder="CPF"
                                               value="<?= $row->cpf ?>" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Nome candidato <span
                                                class="text-danger">*</span></label>
                                    <div class="col-lg-7 controls">
                                        <input type="text" name="nome" placeholder="Nome do candidato"
                                               value="<?= $row->nome ?>" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Data nascimento <span
                                                class="text-danger">*</span></label>
                                    <div class="col-sm-2">
                                        <input type="text" name="data_nascimento" placeholder="dd/mm/aaaa"
                                               value="<?= $row->data_nascimento_f ?>"
                                               class="form-control text-center date"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Sexo <span
                                                class="text-danger">*</span></label>
                                    <div class="col-sm-2">
                                        <?= form_dropdown('sexo', $sexos, $row->sexo, 'class="form-control"') ?>
                                    </div>
                                    <label class="col-sm-1 control-label text-nowrap">Estado civil <span
                                                class="text-danger">*</span></label>
                                    <div class="col-sm-3">
                                        <?= form_dropdown('estado_civil', $estados_civis, $row->estado_civil, 'class="form-control"') ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Telefone <span
                                                class="text-danger">*</span></label>
                                    <div class="col-lg-4 controls">
                                        <input type="text" name="telefone" placeholder="Telefone"
                                               value="<?= $row->telefone ?>" class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">E-mail <span
                                                class="text-danger">*</span></label>
                                    <div class="col-lg-4 controls">
                                        <input type="email" name="email" placeholder="E-mail"
                                               value="<?= $row->email ?>" autocomplete="off"
                                               class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Senha <span
                                                class="text-danger"><?= $row->id ? '' : '*' ?></span></label>
                                    <div class="col-lg-4 controls">
                                        <input type="password" name="senha" placeholder="Senha" value=""
                                               max="32"
                                               class="form-control" autocomplete="new-password"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Confirmar senha <span
                                                class="text-danger"><?= $row->id ? '' : '*' ?></span></label>
                                    <div class="col-lg-4 controls">
                                        <input type="password" name="confirmar_senha"
                                               placeholder="Confirmar senha"
                                               value="" max="32" class="form-control" autocomplete="new-password"/>
                                    </div>
                                </div>
                            </fieldset>
                            <fieldset>
                                <legend>Campos complementares</legend>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Nome da mãe</label>
                                    <div class="col-lg-7 controls">
                                        <input type="text" name="nome_mae" readonly
                                               placeholder="Nome da mãe do(a) candidato(a)"
                                               value="<?= $row->nome_mae ?>" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Nome do pai</label>
                                    <div class="col-lg-7 controls">
                                        <input type="text" name="nome_pai" readonly
                                               placeholder="Nome do pai do(a) candidato(a)"
                                               value="<?= $row->nome_pai ?>" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Status</label>
                                    <div class="col-sm-4 col-lg-3 controls">
                                        <select name="status" class="form-control">
                                            <option value="A">Ativo</option>
                                        </select>
                                    </div>
                                    <label class="col-sm-2 control-label">Nível de acesso</label>
                                    <div class="col-sm-3 col-lg-2 controls">
                                        <select name="nivel_acesso" class="form-control">
                                            <option value="E">Candidato externo</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">RG</label>
                                    <div class="col-lg-2 controls">
                                        <input type="text" name="rg" id="rg" placeholder="RG" value="<?= $row->rg ?>"
                                               class="form-control" readonly/>
                                    </div>
                                    <label class="col-sm-1 control-label">PIS</label>
                                    <div class="col-lg-2 controls">
                                        <input type="text" name="pis" id="pis" placeholder="PIS"
                                               value="<?= $row->pis ?>" class="form-control" readonly/>
                                    </div>
                                    <label class="col-sm-1 control-label">CEP <span class="text-danger">*</span></label>
                                    <div class="col-lg-3">
                                        <div class="input-group">
                                            <input type="text" name="cep" id="cep" placeholder="CEP"
                                                   value="<?= $row->cep ?>" class="form-control"/>
                                            <span class="input-group-btn">
                                            <button class="btn btn-info" id="consultar_cep" type="button"><i
                                                        class="glyphicon glyphicon-search"></i> Consultar CEP
                                            </button>
                                        </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Logradouro <span class="text-danger">*</span></label>
                                    <div class="col-lg-6 controls">
                                        <input type="text" name="logradouro" id="logradouro"
                                               placeholder="Logradouro"
                                               value="<?= $row->logradouro ?>" class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Número <span
                                                class="text-danger">*</span></label>
                                    <div class="col-lg-2 controls">
                                        <input type="number" name="numero" value="<?= $row->numero ?>"
                                               class="form-control text-right"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Complemento</label>
                                    <div class="col-lg-4 controls">
                                        <input type="text" name="complemento" id="complemento"
                                               placeholder="Complemento"
                                               value="<?= $row->complemento ?>" class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Bairro <span
                                                class="text-danger">*</span></label>
                                    <div class="col-lg-4 controls">
                                        <input type="text" name="bairro" id="bairro" placeholder="Bairro"
                                               value="<?= $row->bairro ?>"
                                               class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Estado <span
                                                class="text-danger">*</span></label>
                                    <div class="col-sm-2 controls">
                                        <?= form_dropdown('estado', $estados, $row->estado, 'id="estado" class="form-control filtro" onchange="filtrarCidades();"') ?>
                                    </div>
                                    <label class="col-sm-1 control-label">Cidade <span
                                                class="text-danger">*</span></label>
                                    <div class="col-lg-6 controls">
                                        <?= form_dropdown('cidade', $cidades, $row->cidade, 'id="cidade" class="form-control filtro"') ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <!--<label class="col-sm-2 control-label">Escolaridade <span
                                                class="text-danger">*</span></label>
                                    <div class="col-sm-4 col-lg-4 controls">
                                        <?php /*echo form_dropdown('escolaridade', $escolaridades, $row->escolaridade, 'id="id_escolaridade" class="form-control"'); */ ?>
                                    </div>-->
                                    <label class="col-sm-2 control-label">Deficiência <span class="text-danger">*</span></label>
                                    <div class="col-sm-4 col-lg-3 controls">
                                        <?= form_dropdown('deficiencia', $deficiencias, $row->deficiencia, 'id="deficiencia" class="form-control"') ?>
                                    </div>
                                </div>
                                <!--<div class="form-group">
                                    <label class="col-sm-2 control-label">Fonte contratação</label>
                                    <div class="col-sm-5 col-lg-4 controls">
                                        <?php /*echo form_dropdown('fonte_contratacao', $fontesContratacao, $row->fonte_contratacao, 'class="form-control"'); */ ?>
                                    </div>
                                </div>-->
                            </fieldset>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <a class="btn btn-success" href="<?= site_url($url_empresa . 'vagas') ?>"><i
                                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </a>
                                    <button type="button" class="btn btn-success btnValidarDadosCadastrais"
                                            onclick="validarDadosCadastrais();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            <?= form_close() ?>
                        </div>

                        <div role="tabpanel" class="tab-pane fade <?= $aba === 2 ? 'in active' : '' ?>" id="formacao">
                            <?= form_open('#', 'id="form_formacao" class="form-horizontal autocomplete="off"') ?>
                            <input type="hidden" name="id_usuario" value="<?= $row->id ?>" class="id_usuario">
                            <div class="form-group last">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success" onclick="editDadosCadastrais();"><i
                                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnValidarFormacao"
                                            onclick="validarFormacao();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-2 control-label">Nível de escolaridade <span
                                            class="text-danger">*</span></label>
                                <div class="col-lg-4 controls">
                                    <?= form_dropdown('escolaridade', $escolaridades, $row->formacao->escolaridade, 'id="escolaridade" class="form-control"') ?>
                                </div>
                                <div class="col-lg-4 controls">
                                    <label class="radio-inline">
                                        <input type="radio" name="status_formacao"
                                               value="2" <?= $row->formacao->status == '2' ? 'checked' : '' ?>>
                                        Completo
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status_formacao"
                                               value="1" <?= $row->formacao->status == '1' ? 'checked' : '' ?>>
                                        Incompleto
                                    </label>
                                    <label class="radio-inline">
                                        <input type="radio" name="status_formacao"
                                               value="0" <?= $row->formacao->status == '0' ? 'checked' : '' ?>>
                                        Cursando
                                    </label>
                                </div>
                            </div>
                            <!--<p class="texte-danger"><strong>Preencha os diversos níveis de formação, do mais recente
                                    para o mais antigo</strong></p>-->
                            <p>Obs: Para deixar seu histórico pessoal mais completo, por gentileza preencha os dados de
                                formação escolar das abas anteriores.</p>
                            <br>


                            <ul id="tab_escolaridade" class="nav nav-tabs">
                                <li role="presentation" <?= $row->formacao->escolaridade == '1' or empty($row->formacao->escolaridade) ? 'class="active"' : '' ?>>
                                    <a href="#ensino_fundamental" aria-controls="ensino_fundamental" role="tab"
                                       data-toggle="tab">Ensino Fundamental</a>
                                </li>
                                <li role="presentation" <?= $row->formacao->escolaridade == '2' ? 'class="active"' : '' ?>>
                                    <a href="#ensino_medio" aria-controls="ensino_medio" role="tab" data-toggle="tab">Ensino
                                        Médio</a>
                                </li>
                                <li role="presentation" <?= $row->formacao->escolaridade == '3' ? 'class="active"' : '' ?>>
                                    <a href="#ensino_tecnico" aria-controls="ensino_tecnico" role="tab"
                                       data-toggle="tab">Ensino Médio técnico/profissionalizante</a>
                                </li>
                                <li role="presentation" <?= $row->formacao->escolaridade == '4' ? 'class="active"' : '' ?>>
                                    <a href="#ensino_superior" aria-controls="ensino_superior" role="tab"
                                       data-toggle="tab">Graduação</a>
                                </li>
                                <li role="presentation" <?= $row->formacao->escolaridade == '5' ? 'class="active"' : '' ?>>
                                    <a href="#pos_graduacao" aria-controls="pos_graduacao" role="tab" data-toggle="tab">Pós-Graduação</a>
                                </li>
                                <li role="presentation" <?= $row->formacao->escolaridade == '6' ? 'class="active"' : '' ?>>
                                    <a href="#mestrado" aria-controls="mestrado" role="pill"
                                       data-toggle="pill">Mestrado</a>
                                </li>
                            </ul>

                            <div class="tab-content">
                                <div role="tabpanel" id="ensino_fundamental"
                                     class="tab-pane <?= $row->formacao->escolaridade == '1' or empty($row->formacao->escolaridade) ? 'active' : '' ?>">
                                    <br>
                                    <fieldset>
                                        <legend>Ensino Fundamental</legend>
                                        <input type="hidden" name="id[]" value="<?= $row->ensino_fundamental->id ?>">
                                        <input type="hidden" name="id_escolaridade[]" value="1">
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Instituição</label>
                                            <div class="col-sm-4">
                                                <input type="text" name="instituicao[]"
                                                       placeholder="Nome da instituição de ensino"
                                                       value="<?= $row->ensino_fundamental->instituicao ?>"
                                                       class="form-control"/>
                                            </div>
                                            <label class="col-sm-2 control-label">Ano de conclusão</label>
                                            <div class="col-sm-2 controls">
                                                <input type="text" name="ano_conclusao[]" placeholder="aaaa"
                                                       value="<?= $row->ensino_fundamental->ano_conclusao ?>"
                                                       class="form-control text-center ano"/>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                                <div role="tabpanel" id="ensino_medio"
                                     class="tab-pane <?= $row->formacao->escolaridade == '2' ? 'active' : '' ?>">
                                    <br>
                                    <fieldset>
                                        <legend>Ensino Médio</legend>
                                        <input type="hidden" name="id[]" value="<?= $row->ensino_medio->id ?>">
                                        <input type="hidden" name="id_escolaridade[]" value="2">
                                        <input type="hidden" name="tipo[]" value="N">
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Instituição</label>
                                            <div class="col-sm-4">
                                                <input type="text" name="instituicao[]"
                                                       placeholder="Nome da instituição de ensino"
                                                       value="<?= $row->ensino_medio->instituicao ?>"
                                                       class="form-control"/>
                                            </div>
                                            <label class="col-sm-2 control-label">Ano de conclusão</label>
                                            <div class="col-sm-2 controls">
                                                <input type="text" name="ano_conclusao[]" placeholder="aaaa"
                                                       value="<?= $row->ensino_medio->ano_conclusao ?>"
                                                       class="form-control text-center ano"/>
                                            </div>
                                        </div>
                                    </fieldset>
                                </div>
                                <div role="tabpanel" id="ensino_tecnico"
                                     class="tab-pane <?= $row->formacao->escolaridade == '3' ? 'active' : '' ?>">
                                    <br>
                                    <fieldset>
                                        <legend>Ensino Médio</legend>
                                        <?php foreach ($row->ensinos_tecnicos as $k => $ensinoTecnico): ?>
                                            <div class="ensino_tecnico">
                                                <div class="form-group">
                                                    <label class="col-sm-2 text-right titulo"><h4>
                                                            Curso <?= $k + 1 ?></h4></label>
                                                    <div class="col-sm-9">
                                                        <button type="button" class="btn btn-info"
                                                                onclick="addNovoEnsinoTecnico();">
                                                            <i class="glyphicon glyphicon-plus"></i> Adicionar novo
                                                            ensino técnico/profissionalizante
                                                        </button>
                                                        <button type="button"
                                                                class="btn btn-warning remover_ensino_tecnico"
                                                                onclick="removerEnsinoTecnico(this);"
                                                                style="display: <?= $k > 0 ? 'inline' : 'none' ?>;">
                                                            Remover
                                                        </button>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id[]" value="<?= $ensinoTecnico->id ?>">
                                                <input type="hidden" name="id_escolaridade[]" value="3">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Instituição</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" name="instituicao[]"
                                                               placeholder="Nome da instituição de ensino"
                                                               value="<?= $ensinoTecnico->instituicao ?>"
                                                               class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                    <div class="col-sm-2 controls">
                                                        <input type="text" name="ano_conclusao[]" placeholder="aaaa"
                                                               value="<?= $ensinoTecnico->ano_conclusao ?>"
                                                               class="form-control text-center ano"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Nome curso</label>
                                                    <div class="col-sm-4 controls">
                                                        <input type="text" name="curso[]"
                                                               placeholder="Nome do curso de formação"
                                                               value="<?= $ensinoTecnico->curso ?>"
                                                               class="form-control"/>
                                                    </div>
                                                </div>
                                                <hr>
                                            </div>
                                        <?php endforeach; ?>
                                    </fieldset>
                                </div>
                                <div role="tabpanel" id="ensino_superior"
                                     class="tab-pane <?= $row->formacao->escolaridade == '4' ? 'active' : '' ?>">
                                    <br>
                                    <fieldset>
                                        <legend>Graduação</legend>
                                        <?php foreach ($row->graduacoes as $k => $graduacao): ?>
                                            <div class="graduacao">
                                                <div class="form-group">
                                                    <label class="col-sm-2 text-right titulo"><h4>
                                                            Curso <?= $k + 1 ?></h4></label>
                                                    <div class="col-sm-9">
                                                        <button type="button" class="btn btn-info"
                                                                onclick="addNovaGraduacao();">
                                                            <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                            graduação
                                                        </button>
                                                        <button type="button" class="btn btn-warning remover_graduacao"
                                                                onclick="removerGraduacao(this);"
                                                                style="display: <?= $k > 0 ? 'inline' : 'none' ?>;">
                                                            Remover
                                                        </button>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id[]" value="<?= $graduacao->id ?>">
                                                <input type="hidden" name="id_escolaridade[]" value="4">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Instituição</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" name="instituicao[]"
                                                               placeholder="Nome da instituição de ensino"
                                                               value="<?= $graduacao->instituicao ?>"
                                                               class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                    <div class="col-sm-2 controls">
                                                        <input type="text" name="ano_conclusao[]" placeholder="aaaa"
                                                               value="<?= $graduacao->ano_conclusao ?>"
                                                               class="form-control text-center ano"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Nome curso</label>
                                                    <div class="col-sm-4 controls">
                                                        <input type="text" name="curso[]"
                                                               placeholder="Nome do curso de formação"
                                                               value="<?= $graduacao->curso ?>" class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-1 control-label">Tipo</label>
                                                    <label class="radio-inline">
                                                        <input type="radio" name="tipo[]"
                                                               value="B" <?= $graduacao->tipo == 'B' ? 'checked' : '' ?>>
                                                        Bacharel
                                                    </label>
                                                    <label class="radio-inline">
                                                        <input type="radio" name="tipo[]"
                                                               value="T" <?= $graduacao->tipo == 'T' ? 'checked' : '' ?>>
                                                        Tecnólogo
                                                    </label>
                                                </div>
                                                <hr>
                                            </div>
                                        <?php endforeach; ?>
                                    </fieldset>
                                </div>
                                <div role="tabpanel" id="pos_graduacao"
                                     class="tab-pane <?= $row->formacao->escolaridade == '5' ? 'active' : '' ?>">
                                    <br>
                                    <fieldset>
                                        <legend>Pós-Graduação</legend>
                                        <?php foreach ($row->pos_graduacoes as $k => $posGraduacao): ?>
                                            <div class="pos_graduacao">
                                                <div class="form-group">
                                                    <label class="col-sm-2 text-right titulo"><h4>
                                                            Curso <?= $k + 1 ?></h4></label>
                                                    <div class="col-sm-9">
                                                        <button type="button" class="btn btn-info"
                                                                onclick="addNovaPosGraduacao();">
                                                            <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                            pós-graduação
                                                        </button>
                                                        <button type="button"
                                                                class="btn btn-warning remover_pos_graduacao"
                                                                onclick="removerPosGraduacao(this);"
                                                                style="display: <?= $k > 0 ? 'inline' : 'none' ?>;">
                                                            Remover
                                                        </button>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id[]" value="<?= $posGraduacao->id ?>">
                                                <input type="hidden" name="id_escolaridade[]" value="5">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Instituição</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" name="instituicao[]"
                                                               placeholder="Nome da instituição de ensino"
                                                               value="<?= $posGraduacao->instituicao ?>"
                                                               class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                    <div class="col-sm-2 controls">
                                                        <input type="text" name="ano_conclusao[]" placeholder="aaaa"
                                                               value="<?= $posGraduacao->ano_conclusao ?>"
                                                               class="form-control text-center ano"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Nome curso</label>
                                                    <div class="col-sm-4 controls">
                                                        <input type="text" name="curso[]"
                                                               placeholder="Nome do curso de formação"
                                                               value="<?= $posGraduacao->curso ?>"
                                                               class="form-control"/>
                                                    </div>
                                                </div>
                                                <br>
                                            </div>
                                        <?php endforeach; ?>
                                    </fieldset>
                                </div>
                                <div role="tabpanel" id="mestrado"
                                     class="tab-pane <?= $row->formacao->escolaridade == '6' ? 'active' : '' ?>">
                                    <br>
                                    <fieldset>
                                        <legend>Mestrado</legend>
                                        <?php foreach ($row->mestrados as $k => $mestrado): ?>
                                            <div class="mestrado">
                                                <div class="form-group">
                                                    <label class="col-sm-2 text-right titulo"><h4>
                                                            Curso <?= $k + 1 ?></h4></label>
                                                    <div class="col-sm-9">
                                                        <button type="button" class="btn btn-info"
                                                                onclick="addNovoMestrado();">
                                                            <i class="glyphicon glyphicon-plus"></i> Adicionar novo
                                                            mestrado
                                                        </button>
                                                        <button type="button" class="btn btn-warning remover_mestrado"
                                                                onclick="removerMestrado(this);"
                                                                style="display: <?= $k > 0 ? 'inline' : 'none' ?>;">
                                                            Remover
                                                        </button>
                                                    </div>
                                                </div>
                                                <input type="hidden" name="id[]" value="<?= $mestrado->id ?>">
                                                <input type="hidden" name="id_escolaridade[]" value="6">
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Instituição</label>
                                                    <div class="col-sm-4">
                                                        <input type="text" name="instituicao[]"
                                                               placeholder="Nome da instituição de ensino"
                                                               value="<?= $mestrado->instituicao ?>"
                                                               class="form-control"/>
                                                    </div>
                                                    <label class="col-sm-2 control-label">Ano de conclusão</label>
                                                    <div class="col-sm-2 controls">
                                                        <input type="text" name="ano_conclusao[]" placeholder="aaaa"
                                                               value="<?= $mestrado->ano_conclusao ?>"
                                                               class="form-control text-center ano"/>
                                                    </div>
                                                </div>
                                                <div class="form-group">
                                                    <label class="col-sm-2 control-label">Nome curso</label>
                                                    <div class="col-sm-4 controls">
                                                        <input type="text" name="curso[]"
                                                               placeholder="Nome do curso de formação"
                                                               value="<?= $mestrado->curso ?>" class="form-control"/>
                                                    </div>
                                                </div>
                                                <br>
                                            </div>
                                        <?php endforeach; ?>
                                    </fieldset>
                                </div>
                            </div>

                            <hr>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success" onclick="editDadosCadastrais();"><i
                                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnValidarFormacao"
                                            onclick="validarFormacao();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <?= form_close() ?>
                        </div>

                        <div role="tabpanel" class="tab-pane fade <?= $aba === 3 ? 'in active' : '' ?>"
                             id="historico_profissional">
                            <?= form_open('#', 'id="form_historico_profissional" class="form-horizontal autocomplete="off"') ?>
                            <input type="hidden" name="id_usuario" value="" class="id_usuario">
                            <div class="row">
                                <div class="col-sm-6">
                                    <i class="text-primary"><strong>*</strong> O grupo cujo nome da empresa estiver em
                                        branco será removido do cadastro.</i>
                                </div>
                                <div class="col-sm-6 text-right">
                                    <button type="button" class="btn btn-success" onclick="editFormacao();">
                                        <i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnValidarHistoricoProfissional"
                                            onclick="validarHistoricoProfissional();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                            <fieldset>
                                <legend>Experiência profissional</legend>
                                <?php foreach ($row->experiencias as $k => $experiencia): ?>
                                    <div class="empresa">
                                        <div class="form-group">
                                            <label class="col-sm-2 text-right titulo">
                                                <h4>Empresa <?= $k + 1 ?></h4>
                                            </label>
                                            <div class="col-sm-9">
                                                <button type="button" class="btn btn-info"
                                                        onclick="addNovaEmpresa();">
                                                    <i class="glyphicon glyphicon-plus"></i> Adicionar nova
                                                    empresa
                                                </button>
                                                <button type="button" class="btn btn-warning remover_empresa"
                                                        onclick="removerEmpresa(this);"
                                                        style="display: <?= $k > 0 ? 'inline' : 'none' ?>;">
                                                    Remover
                                                </button>
                                            </div>
                                        </div>
                                        <input type="hidden" name="id[]" value="<?= $experiencia->id ?>">
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Nome</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="instituicao[]" placeholder="Nome da empresa"
                                                       value="<?= $experiencia->instituicao ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Data de entrada</label>
                                            <div class="col-sm-2">
                                                <input type="text" name="data_entrada[]" placeholder="dd/mm/aaaa"
                                                       value="<?= $experiencia->data_entrada_f ?>"
                                                       class="form-control text-center date"/>
                                            </div>
                                            <label class="col-sm-2 control-label">Data de saída</label>
                                            <div class="col-sm-2">
                                                <input type="text" name="data_saida[]" placeholder="dd/mm/aaaa"
                                                       value="<?= $experiencia->data_saida_f ?>"
                                                       class="form-control text-center date"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Cargo de entrada</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="cargo_entrada[]"
                                                       placeholder="Nome do cargo de entrada"
                                                       value="<?= $experiencia->cargo_entrada ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Cargo de saída</label>
                                            <div class="col-sm-9">
                                                <input type="text" name="cargo_saida[]"
                                                       placeholder="Nome do cargo de saída"
                                                       value="<?= $experiencia->cargo_saida ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Salário de entrada</label>
                                            <div class="col-sm-2">
                                                <div class="input-group">
                                                    <span class="input-group-addon">R$</span>
                                                    <input type="text" name="salario_entrada[]" readonly
                                                           value="<?= $experiencia->salario_entrada_f ?>"
                                                           class="form-control text-right valor"/>
                                                </div>
                                            </div>
                                            <label class="col-sm-2 control-label">Salário de saída</label>
                                            <div class="col-sm-2">
                                                <div class="input-group">
                                                    <span class="input-group-addon">R$</span>
                                                    <input type="text" name="salario_saida[]" readonly
                                                           value="<?= $experiencia->salario_saida_f ?>"
                                                           class="form-control text-right valor"/>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Razão da saída</label>
                                            <div class="col-sm-9">
                                                <textarea name="motivo_saida[]" class="form-control" rows="1"
                                                          maxlength="255"
                                                          readonly><?= $experiencia->motivo_saida ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-sm-2 control-label">Realizações</label>
                                            <div class="col-sm-9">
                                                <textarea name="realizacoes[]" class="form-control"
                                                          rows="3"><?= $experiencia->realizacoes ?></textarea>
                                                <span class="help-block">
												<p> Ex.:
													 1) Implantei área de compras<br>
													&emsp;&emsp;2) Desenvolvi projeto de capacitação de novos colaboradores<br>
													&emsp;&emsp;3) Atuei como responsável pela área de telemarketing no período de 2015 a 2019<br>
													&emsp;&emsp;4) ...
												</p>
											</span>
                                            </div>
                                        </div>
                                        <hr>
                                    </div>
                                <?php endforeach; ?>
                                <div class="row">
                                    <div class="col-sm-7 col-sm-offset-2">
                                        <button type="button" class="btn btn-info" onclick="addNovaEmpresa();">
                                            <i class="glyphicon glyphicon-plus"></i> Adicionar nova empresa
                                        </button>
                                    </div>
                                </div>
                            </fieldset>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success" onclick="editFormacao();"><i
                                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnValidarHistoricoProfissional"
                                            onclick="validarHistoricoProfissional();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <?= form_close() ?>
                        </div>

                        <div role="tabpanel" class="tab-pane fade <?= $aba === 4 ? 'in active' : '' ?>"
                             id="objetivos_profissionais">
                            <?= form_open('#', 'id="form_objetivos_profissionais" class="form-horizontal autocomplete="off"') ?>
                            <input type="hidden" name="id_usuario" value="<?= $row->id ?>" class="id_usuario">
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success"
                                            onclick="editHistoricoProfissional();">
                                        <i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnValidarObjetivosProfissionais"
                                            onclick="validarObjetivosProfissionais();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <fieldset>
                                <legend>Objetivos Profissionias</legend>
                                <input type="hidden" name="id" value="<?= $row->id_objetivo ?>">
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Objetivos <span
                                                class="text-danger"> *</span></label>
                                    <div class="col-sm-9">
                                        <textarea name="objetivos" rows="3"
                                                  class="form-control"><?= $row->objetivos ?></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Áreas de interesse <span
                                                class="text-danger"> *</span></label>
                                    <div class="col-sm-9">
                                        <textarea name="areas_interesse" rows="3"
                                                  class="form-control"><?= $row->areas_interesse ?></textarea>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Pretensão salarial</label>
                                    <div class="col-sm-2">
                                        <div class="input-group">
                                            <span class="input-group-addon">R$</span>
                                            <input type="text" name="pretensao_salarial"
                                                   value="<?= $row->pretensao_salarial ?>"
                                                   class="form-control text-right valor"/>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success"
                                            onclick="editHistoricoProfissional();">
                                        <i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnValidarObjetivosProfissionais"
                                            onclick="validarObjetivosProfissionais();">Avançar <i
                                                class="glyphicon glyphicon-circle-arrow-right"></i>
                                    </button>
                                </div>
                            </div>

                            <?= form_close() ?>
                        </div>

                        <div role="tabpanel" class="tab-pane fade <?= $aba === 5 ? 'in active' : '' ?>"
                             id="documentacao">
                            <?= form_open('#', 'id="form_documentacao" enctype="multipart/form-data" class="form-horizontal autocomplete="off"') ?>
                            <input type="hidden" name="id_usuario" value="<?= $row->id ?>" class="id_usuario">
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success"
                                            onclick="editObjetivosProfissionais();">
                                        <i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnSave"
                                            onclick="save();"><i
                                                class="fa fa-save"></i> Concluir cadastro
                                    </button>
                                </div>
                            </div>

                            <fieldset>
                                <legend>Currículo do candidato (arquivo formato PDF)</legend>
                                <span class="text-danger"><strong>O nome do arquivo não pode conter caracteres especiais (Ex: *, %,-_,@,#,$ ou acentuação Exemplo á, à, é, ô, ã, õ ...) </strong></span>
                                <p><span class="text-info"><strong>Para incluir o seu currículo no cadastro, selecione o arquivo (arquivo.pdf) e acione
											o botão "Concluir cadastro".</strong></span></p>
                                <div class="documentacao">
                                    <input type="hidden" name="id" value="<?= $row->id_documentacao ?>">
                                    <!--<div class="form-group">
                                        <label class="col-sm-3 text-right tipo"><h4>Item 1</h4></label>
                                        <div class="col-sm-9">
                                            <button type="button" class="btn btn-info"
                                                    onclick="addNovaDocumentacao();">
                                                <i class="glyphicon glyphicon-plus"></i> Adicionar nova documentação
                                            </button>
                                            <button type="button" class="btn btn-warning remover_documentacao"
                                                    onclick="removerDocumentacao(this);" style="display: none;">Remover
                                            </button>
                                        </div>
                                    </div>-->
                                    <!--<div class="form-group">
                                        <label class="col-sm-3 control-label">Nome/tipo currículo</label>
                                        <div class="col-sm-9">
                                            <input type="text" name="tipo" placeholder="Nome/tipo documento"
                                                   value="<? /*= $row->tipo */ ?>" class="form-control"/>
                                        </div>
                                    </div>-->
                                    <div class="form-group">
                                        <label class="col-sm-3 control-label">Arquivo<span
                                                    class="text-primary"> *</span></label>
                                        <div class="col-sm-7 col-lg-7 controls">
                                            <div class="fileinput fileinput-<?= $row->arquivo ? 'exists' : 'new' ?> input-group"
                                                 data-provides="fileinput">
                                                <div class="form-control" data-trigger="fileinput">
                                                    <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                    <span class="fileinput-filename"><?= $row->arquivo ?></span>
                                                </div>
                                                <div class="input-group-addon btn btn-default btn-file">
                                                    <span class="fileinput-new">Selecionar arquivo</span>
                                                    <span class="fileinput-exists">Alterar</span>
                                                    <input type="file" name="arquivo" accept=".pdf">
                                                </div>
                                                <a href="#"
                                                   class="input-group-addon btn btn-default fileinput-exists"
                                                   data-dismiss="fileinput">Remover</a>
                                            </div>
                                            <span class="help-block"></span>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                            </fieldset>
                            <hr>
                            <div class="row">
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-success"
                                            onclick="editObjetivosProfissionais();">
                                        <i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <button type="button" class="btn btn-success btnSave"
                                            onclick="save();"><i
                                                class="fa fa-save"></i> Salvar arquivo e concluir cadastro
                                    </button>
                                </div>
                            </div>

                            <?= form_close() ?>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>

<div id="modal_cpf" class="modal" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn btn-default btn-sm" data-dismiss="modal" style="float:right;">Fechar
                </button>
                <h3 class="modal-title">Caro(a) candidato(a)</h3>
            </div>
            <div class="modal-body">
                <form id="form_recuperacao_senha" action="#" class="form-horizontal" autocomplete="off">
                    <input type="hidden" name="email" value="">
                    <p>Seu CPF já está cadastrado no nosso banco de dados.</p>
                    <p>E-mail do perfil cadastrado: <span id="alert_cpf"
                                                          style="font-size: 1.5rem; font-weight: bold;"></span></p>
                    <p>Se você não tem mais esse e-mail, entre em contato conosco (<a
                                href="mailto:<?= $email_solicitacao ?>"><?= $email_solicitacao ?></a>) solicitando
                        atualização de cadastro, você deve anexar em seu e-mail de solicitação o seu novo endereço de
                        e-mail, e uma cópia de seu currículo, seu número de CPF e RG.</p>
                    <br>
                    <p>Se o seu e-mail continua o mesmo, clique no botão abaixo para recuperar sua senha de acesso ao
                        portal de vagas ou acesse o Portal do Candidadto.</p>
                </form>
            </div>
            <div class="modal-footer">
                <button id="btnRecuperarSenha" type="button" class="btn btn-warning btn-sm"
                        onclick="recuperarSenha();">
                    Recuperar senha
                </button>
                <a type="button" class="btn btn-primary btn-sm" href="login">Entrar no portal</a>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal_verificar_termos_uso" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="padding: 10px 15px 0; border-width: 0">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul class="nav nav-tabs" role="tablist">
                    <li role="presentation" class="active">
                        <a href="#termo_0" aria-controls="termo_0" role="tab" data-toggle="tab">Aba 1</a>
                    </li>
                    <?php foreach ($documentos_termos as $documento_termo): ?>
                        <li role="presentation">
                            <a href="#termo_<?= $documento_termo['tipo'] ?>"
                               aria-controls="termo_<?= $documento_termo['tipo'] ?>" role="tab"
                               data-toggle="tab"><?= $documento_termo['nome'] ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="tab-content">
                    <div role="tabpanel" class="tab-pane active" id="termo_0">
                        <br>
                        <div style="height: 400px; overflow-y: scroll;">
                            <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                                ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation
                                ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in
                                reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur
                                sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id
                                est laborum.</p>
                        </div>
                    </div>
                    <?php foreach ($documentos_termos as $documento_termo): ?>
                        <div role="tabpanel" class="tab-pane"
                             id="termo_<?= $documento_termo['tipo'] ?>">
                            <br>
                            <object data="<?= $documento_termo['arquivo'] ?>" width="100%" height="400"
                                    type="application/pdf">
                                <embed src="<?= $documento_termo['arquivo'] ?>" type="application/pdf"/>
                            </object>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="modal-footer">
                <div style="max-width: 268px; margin: auto;">
                    <button id="btnTermosUso" type="button" class="btn btn-success btn-block"
                            onclick="cadastrarCandidato();">
                        Concordo com os termos e cookies
                    </button>
                    <button type="button" class="btn btn-default btn-block" data-dismiss="modal">Não concordo - Sair
                    </button>
                </div>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<div id="modal_apresentacao" class="modal fade" tabindex="-1" role="dialog" data-backdrop="static">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" style="color: #111343;">Prezado(a) candidato(a),</h3>
            </div>
            <div class="modal-body" style="font-size: 15px;">
                <p>Bem vindo à nossa plataforma de cadastro de candidatos!</p>
                <p>
                    O seu endereço de e-mail e senha são os dados que você precisa para acessar sua area de candidato na
                    plataforma.
                </p>
                <p>
                    <strong>
                        Na área de candidatos você pode atualizar seus dados cadastrais, se candidatar a vagas, realizar
                        testes seletivos online, alterar sua senha etc.</strong>
                </p>
                <p>
                    <strong>
                        Ao término do preenchimento dos dados da primeira aba você receberá um e-mail com os
                        seus dados de acesso.</strong>
                </p>
                <p>
                    Caso durante o preenchimento deste cadastro ocorra qualquer problema (queda de energia,
                    interferência na internet etc) você pode finalizar o preenchimento entrando na plataforma com seus
                    dados pessoais.
                </p>
                <p>Boa sorte</p>
            </div>
            <div class="modal-footer">
                <a href="<?= site_url($url_empresa . 'vagas') ?>" class="btn btn-success"
                ><i class="glyphicon glyphicon-circle-arrow-left"></i> Voltar</a>
                <button type="button" class="btn btn-success" data-dismiss="modal">Avançar <i
                            class="glyphicon glyphicon-circle-arrow-right"></i></button>
            </div>
        </div><!-- /.modal-content -->
    </div><!-- /.modal-dialog -->
</div><!-- /.modal -->

<!--main content end-->

<footer class="footer">
    <p style="text-align: center; color: #151860; text-shadow: 1px 2px 4px rgba(0, 0, 0, .15);">Copyright &copy;
        <?= date('Y') . ' ' . $nome . ' - ' . (strlen($cabecalho) > 0 ? $cabecalho : 'Automação de RH') ?><br>
        <a href="mailto:<?= $email ?>" style="color: #151860;"><?= $email ?></a>
        <!--| <a
                href="mailto:contato@multirh.com.br" style="color: #151860;">contato@multirh.com.br</a>-->
    </p>
</footer>

<!-- Placed js at the end of the document so the pages load faster -->
<!--Core js-->
<script src="<?= base_url('assets/js/jquery.js') ?>"></script>
<script src="<?= base_url('assets/bs3/js/bootstrap.min.js') ?>"></script>
<!--[if lte IE 8]>
<script language="javascript" type="text/javascript" src="js/flot-chart/excanvas.min.js"></script><![endif]-->
<!--common script init for all pages-->
<script src="<?= base_url('assets/js/ajax/ajax.simple.js') ?>"></script>
<script src="<?= base_url('assets/js/scripts.js') ?>"></script>
<!--script for this page-->

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script src="<?= base_url('assets/js/bootstrap-combobox/js/bootstrap-combobox.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery-tags-input/jquery.tagsinput.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let table;
    let dados_candidato, dados_formacao_educacional, dados_experiencia_profissional;

    $('.tags').tagsInput({'width': 'auto', 'defaultText': 'Telefone', 'placeholderColor': '#999', 'delimiter': '/'});
    $('.date').mask('00/00/0000');
    $('.ano').mask('0000');
    $('.valor').mask('##.###.##0,00', {'reverse': true});
    $('#rg').mask('00.000.000-0', {'reverse': true});
    $('#cpf').mask('000.000.000-00', {'reverse': true});
    $('#cnpj').mask('00.000.000/0000-00', {'reverse': true});
    $('#cep').mask('00000-000', {'reverse': true});
    $('#pis').mask('00.000.000.000', {'reverse': true});

    $(document).ready(function () {
        $('.combobox').combobox();
        $('#modal_apresentacao').modal('show');
    });


    $('#cpf').on('change', function () {
        $.ajax({
            'url': '<?= site_url('vagas/verificar_cpf') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'cpf': this.value},
            'success': function (json) {
                if (json.email) {
                    $('#alert_cpf').html(json.email);
                    $('#form_cpf [name="email"]').val(json.email);
                    $('#modal_cpf').modal('show');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });


    $('#modal_cpf').on('hide.bs.modal', function (e) {
        $('#cpf').val('');
    })


    $('ul.nav-pills li a').on('click', function () {
        return false;
    })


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
            'indeterminate': false,
            'checked': checked
        });

        function checkSiblings(el) {

            var parent = el.parent().parent(),
                all = true;

            el.siblings().each(function () {
                return all = ($(this).children('input[type="checkbox"]').prop("checked") === checked);
            });

            if (all && checked) {

                parent.children('input[type="checkbox"]').prop({
                    'indeterminate': false,
                    'checked': checked
                });

                checkSiblings(parent);

            } else if (all && !checked) {

                parent.children('input[type="checkbox"]').prop("checked", checked);
                parent.children('input[type="checkbox"]').prop("indeterminate", (parent.find('input[type="checkbox"]:checked').length > 0));
                checkSiblings(parent);

            } else {

                el.parents("li").children('input[type="checkbox"]').prop({
                    'indeterminate': true,
                    'checked': false
                });

            }

        }

        checkSiblings(container);
    });


    $('.estrutura').on('change', function () {
        $.ajax({
            'url': '<?= site_url('funcionario/atualizar_estrutura') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'depto': $('#form [name="depto"]').val(),
                'area': $('#form [name="area"]').val(),
                'setor': $('#form [name="setor"]').val()
            },
            'success': function (json) {
                $('#form [name="area"]').html($(json.area).html());
                $('#form [name="setor"]').html($(json.setor).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });


    $('.cargo_funcao').on('change', function () {
        $.ajax({
            'url': '<?= site_url('funcionario/atualizar_cargo_funcao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'cargo': $('#form [name="cargo"]').val(),
                'funcao': $('#form [name="funcao"]').val()
            },
            'success': function (json) {
                $('#form [name="funcao"]').html($(json.funcao).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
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


    $('[name="status"]').on('change', function () {
        const email = $('[name="email"]').val();
        if (this.value === '5') {
            if (email.length > 0) {
                $('[name="email"]').val('d' + email);
            }
        } else {
            $('[name="email"]').val(email.replace(/^d/g, ''));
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
                    } else {
                        alert('CEP não encontrado.');
                        $('.filtro').val();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                },
                'complete': function () {
                    $('#consultar_cep').html('<i class="glyphicon glyphicon-search"></i> Consultar CEP');
                }
            });
        }
    });


    $('#id_escolaridade').on('change', function () {
        let id_escolaridade = parseInt(this.value);
        let status_formacao = ''
        if (isNaN(id_escolaridade)) {
            $('#escolaridade').val('');
        } else {
            $('#escolaridade').val(Math.ceil(id_escolaridade / 3));
            if (id_escolaridade > 0) {
                status_formacao = (id_escolaridade % 3) - 1;
                if (status_formacao < 0) {
                    status_formacao = 2;
                }
            }
        }
        $('#status_formacao').val(status_formacao);
    });


    $('#escolaridade').on('change', function () {
        let index = parseInt(this.value) - 1;
        let sem_escolaridade = isNaN(index);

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


    function recuperarSenha() {
        $.ajax({
            'url': '<?= site_url('vagas/recuperar_senha_candidato') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_recuperacao_senha').serialize(),
            'beforeSend': function () {
                $('#btnRecuperarSenha').text('Enviando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    alert('E-mail enviado com sucesso.');
                    $('#modal_cpf').modal('hide');
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error send e-mail from ajax');
            },
            'complete': function () {
                $('#btnRecuperarSenha').text('Enviar').prop('disabled', false);
            }
        });
    }


    function editDadosCadastrais() {
        $('#alert').hide().fadeOut('slow').html('');
        $('html, body').animate({scrollTop: 0}, 1500);
        $('.nav-pills a[href="#dados_cadastrais"]').tab('show');
    }


    function editFormacao() {
        $('#alert').hide().fadeOut('slow').html('');
        $('html, body').animate({scrollTop: 0}, 1500);
        $('#escolaridade').trigger('change');
        $('.nav-pills a[href="#formacao"]').tab('show');
    }


    function editHistoricoProfissional() {
        $('#alert').hide().fadeOut('slow').html('');
        $('html, body').animate({scrollTop: 0}, 1500);
        $('.nav-pills a[href="#historico_profissional"]').tab('show');
    }


    function editObjetivosProfissionais() {
        $('#alert').hide().fadeOut('slow').html('');
        $('html, body').animate({scrollTop: 0}, 1500);
        $('.nav-pills a[href="#objetivos_profissionais"]').tab('show');
    }


    function editDocumentacao() {
        $('#alert').hide().fadeOut('slow').html('');
        $('html, body').animate({scrollTop: 0}, 1500);
        $('.nav-pills a[href="#documentacao"]').tab('show');
    }


    function filtrarCidades() {
        $.ajax({
            'url': '<?= site_url('vagas/filtrar_cidades') ?>',
            'type': 'POST',
            'data': {'estado': $('#estado').val()},
            'dataType': 'json',
            'beforeSend': function () {
                $('#estado, #cidade').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                } else {
                    $('#cidade').html($(json.cidades).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#estado, #cidade').attr('disabled', false);
            }
        });
    }


    function validarDadosCadastrais() {
        $.ajax({
            'url': '<?= site_url('vagas/validar_candidato') ?>',
            'type': 'POST',
            'data': new FormData($('#form_dados_cadastrais')[0]),
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'dataType': 'json',
            'beforeSend': function () {
                $('.btnValidarDadosCadastrais').html('Avançando... <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    // $('#modal_verificar_termos_uso').modal('show');
                    cadastrarCandidato();
                } else if (json.erro) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('.btnValidarDadosCadastrais').html('Avançar <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', false);
            }
        });
    }


    function cadastrarCandidato() {
        $.ajax({
            'url': '<?= site_url('vagas/cadastrar_candidato') ?>',
            'type': 'POST',
            'data': new FormData($('#form_dados_cadastrais')[0]),
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnTermosUso').prop('disabled', true);
                $('.btnValidarDadosCadastrais').html('Avançando... <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', true);
            },
            'success': function (json) {
                $('#modal_verificar_termos_uso').modal('hide');
                if (json.status) {
                    $('#form_dados_cadastrais [name="id"], .id_usuario').val(json.id_usuario);
                    editFormacao();
                } else if (json.erro) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnTermosUso').prop('disabled', false);
                $('.btnValidarDadosCadastrais').html('Avançar <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', false);
            }
        });
    }


    function addNovoEnsinoTecnico() {
        const ensino_tecnico = $('.ensino_tecnico:last').html();

        $('<div class="ensino_tecnico">' + ensino_tecnico + '</div>').insertAfter('.ensino_tecnico:last');
        calcularEnsinosTecnicos();
        $('.ensino_tecnico:last input.date').mask('00/00/0000');
        $('.ensino_tecnico:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_ensino_tecnico:last').show();
        $('html, body').animate({
            scrollTop: $('.remover_ensino_tecnico:last').offset().top
        }, 550);
    }


    function removerEnsinoTecnico(event = null) {
        if (event) {
            $(event).parents('.ensino_tecnico').remove();
        } else {
            $('.ensino_tecnico:not(:first)').remove();
        }
        calcularEnsinosTecnicos();
        $('html, body').animate({
            scrollTop: $('.remover_ensino_tecnico:last').offset().top
        }, 550);
    }


    function calcularEnsinosTecnicos() {
        $('.ensino_tecnico').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
        });
    }


    function addNovaGraduacao() {
        const graduacao = $('.graduacao:last').html();

        $('<div class="graduacao">' + graduacao + '</div>').insertAfter('.graduacao:last');
        calcularGraduacoes();
        $('.graduacao:last input.date').mask('00/00/0000');
        $('.graduacao:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.graduacao:last input').val('');
        $('.remover_graduacao:last').show();
        $('html, body').animate({
            scrollTop: $('.remover_graduacao:last').offset().top
        }, 550);
    }


    function removerGraduacao(event = null) {
        if (event) {
            $(event).parents('.graduacao').remove();
        } else {
            $('.graduacao:not(:first)').remove();
        }
        calcularGraduacoes();
        $('html, body').animate({
            scrollTop: $('.remover_graduacao:last').offset().top
        }, 550);
    }


    function calcularGraduacoes() {
        $('.graduacao').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
        });
    }


    function addNovaPosGraduacao() {
        const pos_graduacao = $('.pos_graduacao:last').html();

        $('<div class="pos_graduacao">' + pos_graduacao + '</div>').insertAfter('.pos_graduacao:last');
        calcularPosGraduacoes();
        $('.pos_graduacao:last input.date').mask('00/00/0000');
        $('.pos_graduacao:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_pos_graduacao:last').show();
        $('html, body').animate({
            scrollTop: $('.remover_pos_graduacao:last').offset().top
        }, 550);
    }


    function removerPosGraduacao(event = null) {
        if (event) {
            $(event).parents('.pos_graduacao').remove();
        } else {
            $('.pos_graduacao:not(:first)').remove();
        }
        calcularPosGraduacoes();
        $('html, body').animate({
            scrollTop: $('.remover_pos_graduacao:last').offset().top
        }, 550);
    }


    function calcularPosGraduacoes() {
        $('.pos_graduacao').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
        });
    }


    function addNovoMestrado() {
        const mestrado = $('.mestrado:last').html();

        $('<div class="mestrado">' + mestrado + '</div>').insertAfter('.mestrado:last');
        calcularMestrados();
        $('.mestrado:last input.date').mask('00/00/0000');
        $('.mestrado:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.remover_mestrado:last').show();
        $('html, body').animate({
            scrollTop: $('.remover_mestrado:last').offset().top
        }, 550);
    }


    function removerMestrado(event = null) {
        if (event) {
            $(event).parents('.mestrado').remove();
        } else {
            $('.mestrado:not(:first)').remove();
        }
        calcularMestrados();
        $('html, body').animate({
            scrollTop: $('.remover_mestrado:last').offset().top
        }, 550);
    }


    function calcularMestrados() {
        $('.mestrado').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Curso ' + (i + 1) + '</h4>');
        });
    }


    function validarFormacao() {
        $.ajax({
            'url': '<?= site_url('vagas/validar_formacao_candidato') ?>',
            'type': 'POST',
            'data': $('#form_formacao').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('.btnValidarFormacao').html('Avançando... <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    editHistoricoProfissional();
                } else if (json.erro) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('.btnValidarFormacao').html('Avançar <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', false);
            }
        });
    }


    function addNovaEmpresa() {
        const empresa = $('.empresa:last').html();

        $('<div class="empresa">' + empresa + '</div>').insertAfter('.empresa:last');
        calcularEmpresas();
        $('.empresa:last input.date').mask('00/00/0000');
        $('.empresa:last input.valor').mask('#.###.##0,00', {reverse: true});
        $('.empresa:last input, .empresa:last textarea').val('');
        $('.remover_empresa:last').show();
        $('html, body').animate({
            scrollTop: $('.remover_empresa:last').offset().top
        }, 550);
    }


    function removerEmpresa(event = null) {
        if (event) {
            $(event).parents('.empresa').remove();
        } else {
            $('.empresa:not(:first)').remove();
        }
        calcularEmpresas();
        $('html, body').animate({
            scrollTop: $('.remover_empresa:last').offset().top
        }, 550);
    }


    function calcularEmpresas() {
        $('.empresa').each(function (i, elem) {
            $(elem).find('label.titulo').html('<h4>Empresa ' + (i + 1) + '</h4>');
        });
    }


    function validarHistoricoProfissional() {
        $.ajax({
            'url': '<?= site_url('vagas/validar_historico_profissional') ?>',
            'type': 'POST',
            'data': $('#form_historico_profissional').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('.btnValidarHistoricoProfissional').html('Avançando... <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    editObjetivosProfissionais();
                } else if (json.erro) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('.btnValidarHistoricoProfissional').html('Avançar <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', false);
            }
        });
    }


    function validarObjetivosProfissionais() {
        $.ajax({
            'url': '<?= site_url('vagas/validar_objetivos_profissionais') ?>',
            'type': 'POST',
            'data': $('#form_objetivos_profissionais').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('.btnValidarObjetivosProfissionais').html('Avançando... <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#form_objetivos_profissionais [name="id"]').val(json.id);
                    editDocumentacao();
                } else if (json.erro) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('.btnValidarObjetivosProfissionais').html('Avançar <i class="glyphicon glyphicon-circle-arrow-right">').attr('disabled', false);
            }
        });
    }


    function addNovaDocumentacao() {
        const documentacao = $('.documentacao:last').html();

        $('<div class="documentacao">' + documentacao + '</div>').insertAfter('.documentacao:last');
        calcularDocumentacao();
        $('.documentacao:last .fileinput').removeClass('fileinput-exists').addClass('fileinput-new').fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
        $('.documentacao:last .fileinput').find('.fileinput-preview').html('');
        $('.documentacao:last input').val('');
        $('.remover_documentacao:last').show();
        $('html, body').animate({
            scrollTop: $('.remover_documentacao:last').offset().top
        }, 550);
    }


    function removerDocumentacao(event = null) {
        if (event) {
            $(event).parents('.documentacao').remove();
        } else {
            $('.documentacao:not(:first)').remove();
        }
        calcularDocumentacao();
        $('html, body').animate({
            scrollTop: $('.remover_documentacao:last').offset().top
        }, 550);
    }


    function calcularDocumentacao() {
        $('.documentacao').each(function (i, elem) {
            $(elem).find('label.tipo').html('<h4>Item ' + (i + 1) + '</h4>');
        });
    }


    function save() {
        // let formData = new FormData($('#form_dados_cadastrais')[0]);
        // let formacao = new FormData($('#form_formacao')[0]);
        // let experiencia = new FormData($('#form_historico_profissional')[0]);
        // let objetivos = new FormData($('#form_objetivos_profissionais')[0]);
        // let documentacao = new FormData($('#form_documentacao')[0]);

        /*for (let pair of formacao.entries()) {
            formData.append('_formacao_' + pair[0], pair[1]);
            // formData.append(pair1[0] + '[candidato]', pair1[1]);
        }

        for (let pair2 of experiencia.entries()) {
            formData.append('_historico_profissional_' + pair2[0], pair2[1]);
        }

        for (let pair3 of objetivos.entries()) {
            formData.append('_objetivos_' + pair3[0], pair3[1]);
        }

        for (let pair4 of documentacao.entries()) {
            formData.append('_documentacao_' + pair4[0], pair4[1]);
        }*/

        $.ajax({
            'url': '<?= site_url('vagas/salvar_candidato') ?>',
            'type': 'POST',
            'data': new FormData($('#form_documentacao')[0]),
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'dataType': 'json',
            'beforeSend': function () {
                $('.btnSave').html('<i class="fa fa-save"></i> Concluindo cadastro...').attr('disabled', true);
            },
            'success': function (json) {
                $('html, body').animate({scrollTop: 0}, 1500);
                if (json.status) {
                    $('#alert').html('<div class="alert alert-success">O seu cadastro no banco de candidatos foi realizado com sucesso.<br>Você será redirecionado para a página de login para poder entrar em sua área de candidato, onde poderá se candidatar às vagas disponíveis. É nesta área que você realizará testes seletivos online, quando estiver participando de processos seletivos.</div>').hide().fadeIn('slow', function () {
                        alert('O seu cadastro no banco de candidatos foi realizado com sucesso.\nVocê será redirecionado para a página de login para poder entrar em sua área de candidato, onde poderá se candidatar às vagas disponíveis. É nesta área que você realizará testes seletivos online, quando estiver participando de processos seletivos.');
                        if (window.location !== window.parent.location) {
                            window.open('<?= site_url('angel/login'); ?>', '_blank');
                        } else {
                            window.open('<?= site_url('login'); ?>', '_blank');
                        }
                        window.close();
                    });
                } else if (json.erro) {
                    $('#alert').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('.btnSave').html('<i class="fa fa-save"></i> Salvar arquivo e concluir cadastro').attr('disabled', false);
            }
        });
    }

</script>

</body>
</html>