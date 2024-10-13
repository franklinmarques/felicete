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
                        <i class="fa fa-pencil-square-o"></i> Gerenciar colaborador CLT
                        - <?= $row->nome; ?>
                    </header>
                    <div class="panel-body">

                        <ul class="nav nav-tabs" role="tablist" style="font-size: small; font-weight: bolder;">
                            <li role="presentation" class="active">
                                <a href="#dados" aria-controls="dados" role="tab" data-toggle="tab">Cadastro</a>
                            </li>
                            <li role="presentation">
                                <a href="#horarios" aria-controls="horarios" role="tab" data-toggle="tab">Escala
                                    Trabalho</a>
                            </li>
                            <li role="presentation">
                                <a href="#integracao" aria-controls="integracao" role="tab" data-toggle="tab">Prog.
                                    Integração</a>
                            </li>
                            <li role="presentation">
                                <a href="#exp_periodo" aria-controls="exp_periodo" role="tab" data-toggle="tab">Per.
                                    Experiência</a>
                            </li>
                            <li role="presentation">
                                <a href="#exames_periodicos" aria-controls="exames_periodocos" role="tab"
                                   data-toggle="tab">Exam. Periódicos</a>
                            </li>
                            <li role="presentation">
                                <a href="#treinamentos" aria-controls="treinamentos" role="tab" data-toggle="tab">Treinamentos</a>
                            </li>
                            <li role="presentation">
                                <a href="#afastamentos" aria-controls="afastamentos" role="tab" data-toggle="tab">Afastamentos</a>
                            </li>
                            <li role="presentation">
                                <a href="#exp_desempenho" aria-controls="exp_desempenho" role="tab"
                                   data-toggle="tab">Avaliações</a>
                            </li>
                            <li role="presentation">
                                <a href="#faltas_atrasos" aria-controls="faltas_atrasos" role="tab"
                                   data-toggle="tab">Faltas/Atrasos</a>
                            </li>
                            <li role="presentation">
                                <a href="#pdis" aria-controls="pdis" role="tab" data-toggle="tab">PDIs</a>
                            </li>
                            <li role="presentation">
                                <a href="#documentos" aria-controls="documentos" role="tab"
                                   data-toggle="tab">Documentos</a>
                            </li>
                        </ul>

                        <!-- Css -->
                        <link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>"
                              rel="stylesheet">

                        <!-- Js -->
                        <script
                                src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
                        <script
                                src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
                        <script
                                src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
                        <script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="dados">

                                <?= form_open_multipart('funcionario/alterar/' . $row->id, 'id="form" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="row">
                                    <br>
                                    <label class="col-xs-2 control-label">Trocar funcionário</label>
                                    <div class="col-xs-7">
                                        <div class="input-group" id="trocar_funcionario_nome">
                                            <?= form_dropdown('', $funcionarios, $row->id, 'id="busca_nome" class="combobox form-control"'); ?>
                                            <span class="input-group-btn">
                                                    <button class="btn btn-primary" type="button"
                                                            onclick="trocarColaborador(<?= $row->id; ?>)">
                                                        <i class="glyphicon glyphicon-pencil"></i>
                                                    </button>
                                                </span>
                                        </div>
                                        <div class="input-group" id="trocar_funcionario_matricula"
                                             style="display: none;">
                                            <?= form_dropdown('', $matriculas, $row->id, 'id="busca_matricula" class="combobox form-control"'); ?>
                                            <span class="input-group-btn">
                                                    <button class="btn btn-primary" type="button"
                                                            onclick="trocarColaborador(<?= $row->id; ?>)">
                                                        <i class="glyphicon glyphicon-pencil"></i>
                                                    </button>
                                                </span>
                                        </div>
                                        <span class="" id="help_busca"></span>
                                    </div>
                                    <div class="col-xs-3 text-right">
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i>
                                            Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-xs-7 col-xs-offset-2">
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo_colaborador" value="nome" checked="">
                                            Por nome
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="tipo_colaborador" value="matricula"> Por
                                            matrícula
                                        </label>
                                    </div>
                                </div>
                                <br>
                                <h4>DADOS PESSOAIS</h4>
                                <hr style="margin-top: 5px; border-top-color: #333333;">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome<span
                                                        class="text-danger">*</span></label>
                                            <div class="col-xs-9 controls">
                                                <!--                                                    --><?php //echo form_dropdown('funcionario', $funcionarios, $row->nome, 'id="funcionario" class="combobox form-control"'); ?>
                                                <input name="funcionario" value="<?= $row->nome; ?>" type="text"
                                                       class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Data nascimento</label>
                                            <div class="col-xs-4 controls">
                                                <input type="text" name="data_nascimento" placeholder="dd/mm/aaaa"
                                                       value="<?= $row->data_nascimento ?>"
                                                       class="form-control text-center date"/>
                                            </div>
                                            <label class="col-xs-1 control-label">Sexo</label>
                                            <div class="col-xs-4 controls">
                                                <?= form_dropdown('sexo', $sexo, $row->sexo, 'class="form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome da mãe</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="nome_mae" placeholder="Nome da mãe"
                                                       value="<?= $row->nome_mae ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome do pai</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="nome_pai" placeholder="Nome do pai"
                                                       value="<?= $row->nome_pai ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">RG</label>
                                            <div class="col-xs-9 controls">
                                                <input id="rg" type="text" name="rg" placeholder="RG"
                                                       value="<?= $row->rg; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">CPF</label>
                                            <div class="col-xs-9 controls">
                                                <input id="cpf" type="text" name="cpf" placeholder="CPF"
                                                       value="<?= $row->cpf; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">CNPJ</label>
                                            <div class="col-xs-9 controls">
                                                <input id="cnpj" type="text" name="cnpj"
                                                       placeholder="CNPJ"
                                                    <?= $row->tipo_vinculo === '1' ? ' disabled=""' : ''; ?>
                                                       value="<?= $row->cnpj; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">PIS</label>
                                            <div class="col-xs-9 controls">
                                                <input id="pis" type="text" name="pis"
                                                       placeholder="PIS" value="<?= $row->pis; ?>"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Cabeçalho relatório</label>
                                            <div class="col-xs-9 controls">
                                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                                    <div class="fileinput-new thumbnail"
                                                         style="width: auto; height: 150px;">
                                                        <?php
                                                        $logo_descricao = "http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem";
                                                        $nome_foto_descricao = 'Sem imagem';
                                                        if ($row->foto_descricao) {
                                                            $logo_descricao = base_url('imagens/usuarios/' . $row->foto_descricao);
                                                            $nome_foto_descricao = $row->foto_descricao;
                                                        }
                                                        ?>
                                                        <img src="<?= $logo_descricao; ?>"
                                                             alt="<?= $nome_foto_descricao; ?>">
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
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i> Remover</a>
                                                        <br>
                                                        <span class="help-inline"><i> Dimensão máxima permitida (em pixels): 1800x160</i></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">E-mail<span
                                                        class="text-danger">*</span></label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="email" placeholder="E-mail"
                                                       value="<?= $row->email; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Obs:</label>
                                            <div class="col-xs-9 controls">
                                                (Caso não queira alterar a senha, deixe os campos abaixo em branco)
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">E-mail anterior</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="email_anterior" placeholder="E-mail anterior"
                                                       value="<?= $row->email_anterior; ?>"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Senha</label>
                                            <div class="col-xs-9 controls">
                                                <input type="password" name="senha" placeholder="Senha" value=""
                                                       class="form-control" autocomplete="new-password"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Confirmar Senha</label>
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
                                                        <?php
                                                        $assinatura_digital = "http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem";
                                                        $nome_assinatura_digital = 'Sem imagem';
                                                        if ($row->assinatura_digital) {
                                                            $assinatura_digital = base_url('imagens/usuarios/' . $row->assinatura_digital);
                                                            $nome_assinatura_digital = $row->nome;
                                                        }
                                                        ?>
                                                        <img src="<?= $assinatura_digital; ?>"
                                                             alt="<?= $nome_assinatura_digital; ?>">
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
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i> Remover</a>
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
                                                        <?php
                                                        $logo = "http://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem";
                                                        $nome_foto = '';
                                                        if ($row->foto) {
                                                            $logo = base_url('imagens/usuarios/' . $row->foto);
                                                            $nome_foto = $row->foto;
                                                        }
                                                        ?>
                                                        <img src="<?= $logo; ?>"
                                                             alt="<?= $nome_foto; ?>">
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
                                                           data-dismiss="fileinput"><i class="fa fa-trash"></i> Remover</a>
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
                                                   value="<?= $row->cep ?>" class="form-control"/>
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
                                        <input type="text" name="telefone" placeholder="Telefone(s)"
                                               value="<?= $row->telefone; ?>" class="form-control tags"
                                               data-role="tagsinput"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">Endereço</label>
                                    <div class="col-sm-8 controls">
                                        <input type="text" name="endereco" value="<?= $row->endereco; ?>"
                                               placeholder="Endereço residencial (rua, avenida...)"
                                               class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Número</label>
                                    <div class="col-sm-2 controls">
                                        <input type="text" name="numero" value="<?= $row->numero ?>"
                                               class="form-control inteiro"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">Compl.</label>
                                    <div class="col-sm-5 controls">
                                        <input type="text" name="complemento" placeholder="Complemento"
                                               value="<?= $row->complemento ?>"
                                               class="form-control"/>
                                    </div>
                                    <label class="col-sm-1 control-label">Bairro</label>
                                    <div class="col-sm-5 controls">
                                        <input type="text" name="bairro" placeholder="Bairro"
                                               value="<?= $row->bairro ?>"
                                               class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-1 control-label">Estado</label>
                                    <div class="col-sm-2 controls">
                                        <?= form_dropdown('id_estado', $estados, $row->id_estado, 'class="form-control" onchange="consultarCidades();"'); ?>
                                    </div>
                                    <label class="col-sm-1 control-label">Cidade</label>
                                    <div class="col-sm-5 controls">
                                        <?= form_dropdown('id_cidade', $cidades, $row->id_cidade, 'class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Município trabalho</label>
                                    <div class="col-sm-7 controls">
                                        <input type="text" name="municipio" placeholder="Nome do município de trabalho"
                                               value="<?= $row->municipio ?>" class="form-control"/>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="col-sm-2 control-label">Local de trabalho</label>
                                    <div class="col-sm-7 controls">
                                        <input type="text" name="local_trabalho" placeholder="Local de trabalho"
                                               value="<?= $row->local_trabalho ?>" class="form-control"/>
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
                                                       value="<?= $row->matricula; ?>" class="form-control"/>
                                            </div>
                                            <label class="col-xs-2 control-label">Cód. PJ</label>
                                            <div class="col-xs-4 controls">
                                                <input name="codigo_pj" type="text" placeholder="Código PJ"
                                                       value="<?= $row->codigo_pj; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Status</label>
                                            <div class="col-xs-6 controls">
                                                <?= form_dropdown('status', $status, $row->status, 'class="form-control"'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Tipo vínculo</label>
                                            <div class="col-xs-4 controls">
                                                <?= form_dropdown('tipo_vinculo', $tipo_vinculo, $row->tipo_vinculo, 'class="form-control" style="background-color: #ec971f"'); ?>
                                            </div>
                                            <div class="col-xs-5 controls">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" name="possui_apontamento_horas"
                                                               value="1"
                                                            <?= $possui_apontamento_horas ? 'checked' : ''; ?>>
                                                        Apontamento de horas
                                                    </label>
                                                </div>
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" name="faz_somente_apontamento"
                                                               value="1"
                                                            <?= $faz_somente_apontamento ? 'checked' : ''; ?>>
                                                        Faz apenas apontamento
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Cargo</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('cargo', $cargo, $row->id_cargo1, 'class="form-control cargo_funcao"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Função</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('funcao', $funcao, $row->id_funcao1, 'class="form-control cargo_funcao"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Contrato</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('contrato', $contrato, $row->contrato, 'class="combobox form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Centro de custo</label>
                                            <div class="col-xs-6 controls">
                                                <?= form_dropdown('centro_custo', $centro_custo, $row->centro_custo, 'class="combobox form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome do cartão VT</label>
                                            <div class="col-xs-9 controls">
                                                <input type="text" name="nome_cartao"
                                                       placeholder="Nome do cartão Vale Transporte"
                                                       value="<?= $row->nome_cartao; ?>"
                                                       class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Valor Vale Transporte</label>

                                            <div class="col-xs-5 controls">
                                                <input type="text" name="valor_vt" placeholder="Valor VT"
                                                       value="<?= $row->valor_vt; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Endereço IP 1</label>
                                            <div class="col-xs-9 controls">
                                                <input name="endereco_ip1" type="text" placeholder="Endereço IP 1"
                                                       value="<?= $row->endereco_ip1; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Endereço IP 2</label>
                                            <div class="col-xs-9 controls">
                                                <input name="endereco_ip2" type="text" placeholder="Endereço IP 2"
                                                       value="<?= $row->endereco_ip2; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label text-nowrap">Geolocalização 1</label>
                                            <div class="col-xs-9 controls">
                                                <div class="input-group">
                                                    <input type="text" name="geolocalizacao_1" class="form-control"
                                                           placeholder="Latitude, longitude"
                                                           value="<?= $row->geolocalizacao_1 ?>">
                                                    <span class="input-group-btn">
        												<button class="btn btn-info" id="btn_geolocalizacao_1"
                                                                onclick="obterGeolocalizacao('1')"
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
                                                           placeholder="Latitude, longitude"
                                                           value="<?= $row->geolocalizacao_2 ?>">
                                                    <span class="input-group-btn">
        												<button class="btn btn-info" id="btn_geolocalizacao_2"
                                                                onclick="obterGeolocalizacao('2')"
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
                                                              class="form-control"><?= $row->observacoes_historico; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Página inicial</label>
                                            <div class="col-xs-12 col-sm-9 controls">
                                                <div class="input-group">
                                                    <span class="input-group-addon hidden-xs"
                                                          id="pagina_inicial_addon"><?= base_url() ?></span>
                                                    <input type="text" class="form-control" name="pagina_inicial"
                                                           value="<?= $row->pagina_inicial; ?>"
                                                           placeholder="Ex.: home"
                                                           aria-describedby="pagina_inicial_addon">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="col-xs-9 col-xs-offset-3 controls">
                                                <div class="checkbox">
                                                    <label>
                                                        <input type="checkbox" name="recolher_menu"
                                                               value="1" <?= $row->recolher_menu ? 'checked' : ''; ?>>
                                                        Recolher menu ao iniciar
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">

                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Departamento</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('depto', $depto, $row->id_depto1, 'class="form-control estrutura"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Área/cliente</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('area', $area, $row->id_area1, 'class="form-control estrutura"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Setor/unidade</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('setor', $setor, $row->id_setor1, 'class="form-control estrutura"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Razão social</label>
                                            <div class="col-xs-9 controls">
                                                <input name="razao_social" type="text" placeholder="Razão social"
                                                       value="<?= $row->razao_social; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nome fantasia</label>
                                            <div class="col-xs-9 controls">
                                                <input name="nome_fantasia" type="text" placeholder="Nome fantasia"
                                                       value="<?= $row->nome_fantasia; ?>" class="form-control"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Nível de acesso</label>
                                            <div class="col-xs-6 controls">
                                                <?= form_dropdown('nivel_acesso', $nivel_acesso, $row->nivel_acesso, 'class="form-control"'); ?>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Data de cadastro</label>
                                            <div class="col-xs-4 controls">
                                                <input type="text" name="data_cadastro" id="data_cadastro"
                                                       placeholder="dd/mm/aaaa"
                                                       value="<?= $row->data_cadastro; ?>"
                                                       class="form-control text-center date"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Data de admissão</label>
                                            <div class="col-xs-4 controls">
                                                <input type="text" name="data_admissao" id="data_admissao"
                                                       placeholder="dd/mm/aaaa"
                                                       value="<?= $row->data_admissao; ?>"
                                                       class="form-control text-center date"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Data de demissão</label>
                                            <div class="col-xs-4 controls">
                                                <input name="data_demissao" type="text" placeholder="dd/mm/aaaa"
                                                       value="<?= $row->data_demissao; ?>"
                                                       class="form-control text-center date"/>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Tipo de demissão</label>
                                            <div class="col-xs-9 controls">
                                                <?= form_dropdown('tipo_demissao', $tipo_demissao, $row->tipo_demissao, 'class="form-control"'); ?>

                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Observações sobre a
                                                demissão</label>
                                            <div class="col-xs-9 controls">
                                                    <textarea name="observacoes_demissao"
                                                              class="form-control"><?= $row->observacoes_demissao; ?></textarea>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-xs-3 control-label">Banco horas</label>
                                            <div class="col-xs-3 controls">
                                                <input name="banco_horas_icom" class="form-control text-center horas"
                                                       value="<?= $row->banco_horas_icom; ?>" placeholder="hh:mm">
                                            </div>
                                            <label class="col-xs-3 control-label">Banco horas 2</label>
                                            <div class="col-xs-3 controls">
                                                <input name="banco_horas_icom_2" class="form-control text-center horas"
                                                       value="<?= $row->banco_horas_icom_2; ?>" placeholder="hh:mm">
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
                                                   value="<?= $row->nome_banco; ?>"
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Agência</label>
                                        <div class="col-xs-4 controls">
                                            <input type="text" name="agencia_bancaria"
                                                   placeholder="Agência bancária"
                                                   value="<?= $row->agencia_bancaria; ?>"
                                                   class="form-control"/>
                                        </div>
                                        <label class="col-xs-1 control-label">Conta</label>
                                        <div class="col-xs-4 controls">
                                            <input type="text" name="conta_bancaria"
                                                   placeholder="Conta bancária"
                                                   value="<?= $row->conta_bancaria; ?>"
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Operação conta</label>
                                        <div class="col-xs-9 controls">
                                            <input type="text" name="operacao_conta_bancaria"
                                                   placeholder="Operação conta bancária"
                                                   value="<?= $row->operacao_conta_bancaria; ?>"
                                                   class="form-control"/>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="col-xs-2 control-label">Pessoa conta</label>
                                        <div class="col-xs-2 controls">
                                            <?= form_dropdown('pessoa_conta_bancaria', $pessoa_conta_bancaria, $row->pessoa_conta_bancaria, 'class="form-control"'); ?>
                                        </div>
                                        <label class="col-xs-1 control-label">Tipo conta</label>
                                        <div class="col-xs-2 controls">
                                            <?= form_dropdown('tipo_conta_bancaria', $tipo_conta_bancaria, $row->tipo_conta_bancaria, 'class="form-control"'); ?>
                                        </div>
                                        <label class="col-xs-1 control-label">Chave PIX</label>
                                        <div class="col-xs-3 controls">
                                            <input name="chave_pix" class="form-control" value="<?= $row->chave_pix ?>">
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
                                                        class="fa fa-save"></i> Salvar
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
                                                <!--<li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="10"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Lista
                                                    de pendências | To Do
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="11"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Scheduler
                                                    - Atividades
                                                </li>-->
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
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="12"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Estrutura
                                                    Organizacional
                                                </li>
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[JOBD][]" value="131"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Job
                                                    Descriptor
                                                </li>
                                                <!--<li>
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
                                                </li>-->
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
                                                    Requisições Pessoal
                                                </li>
                                                <!--<li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="16"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gestão
                                                    Frequências/Eventos
                                                </li>-->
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
                                                <!--<li>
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
                                                </li>-->
                                                <!--<li>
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
                                                </li>-->
                                                <li>
                                                    <input type="checkbox" name="hash_acesso[APP][]" value="22"> <i
                                                            class="glyphicon glyphicon-file text-info"></i>&ensp;Gerenciar
                                                    Ordens de Serviço
                                                </li>
                                                <!--<li>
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
                                                <br>-->
                                                <!--<li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional PAPD (Programa de Apoio a Pessoa com Deficiência -
                                                    Barueri)
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="501">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gerenciar pacientes
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="502">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão Atividades/Deficiências
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[PAPD][]"
                                                                   value="503">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Relatório Totalização Mensal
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
                                                            Gerenciar Atendimentos
                                                        </li>
                                                    </ul>
                                                </li>-->
                                                <!--<li>
                                                    <input type="checkbox">
                                                    <i class="glyphicon glyphicon-folder-open jstree-warning"></i>&ensp;Gestão
                                                    Operacional ST (Serviços Terceirizados)
                                                    <ul>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ST][]"
                                                                   value="401">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Gestão de Contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[ST][]"
                                                                   value="402">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Totalização Mensal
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
                                                            Apontamentos Diários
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
                                                            Gestão de Contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[CD][]"
                                                                   value="602">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Totalização Mensal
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
                                                            Apontamentos Diários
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
                                                            Gestão de Contratos
                                                        </li>
                                                        <li>
                                                            <input type="checkbox" name="hash_acesso[EI][]"
                                                                   value="702">
                                                            <i class="glyphicon glyphicon-file text-info"></i>
                                                            Totalização Mensal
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
                                                            Apontamentos Diários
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
                                                </li>-->
                                            </ul>
                                        </fieldset>
                                    <?php endif; ?>
                                </div>
                                <?= form_close(); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="horarios">

                                <?= form_open('funcionario/salvar_horarios_trabalho/' . $row->id, 'id="form_horarios" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>

                                <div class="row">
                                    <br>
                                    <div class="col-xs-2">
                                        <h4>Turnos</h4>
                                    </div>
                                    <div class="col-xs-4">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="turno_manha" name="turno[1]"
                                                   value="1" <?= $horarioTrabalho['1']->turno == '1' ? 'checked' : '' ?>>
                                            Manhã
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="turno_tarde" name="turno[2]"
                                                   value="2" <?= $horarioTrabalho['2']->turno == '2' ? 'checked' : '' ?>>
                                            Tarde
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" id="turno_noite" name="turno[3]"
                                                   value="3" <?= $horarioTrabalho['3']->turno == '3' ? 'checked' : '' ?>>
                                            Noite
                                        </label>
                                    </div>
                                    <div class="col-xs-6 text-right">
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i> Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                        <br>
                                        <br>
                                    </div>
                                </div>
                                <h4>Manhã</h4>
                                <div id="campos_turno_manha">
                                    <input type="hidden" name="id[1]" value="<?= $horarioTrabalho['1']->id ?>">
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Dias de trabalho da semana 1</label>
                                        <div class="col-md-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="domingo[1]"
                                                       value="1" <?= $horarioTrabalho['1']->domingo == '1' ? 'checked' : '' ?>>
                                                Domingo
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="segunda_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->segunda_feira == '1' ? 'checked' : '' ?>>
                                                Segunda-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="terca_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->terca_feira == '1' ? 'checked' : '' ?>>
                                                Terça-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quarta_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->quarta_feira == '1' ? 'checked' : '' ?>>
                                                Quarta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quinta_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->quinta_feira == '1' ? 'checked' : '' ?>>
                                                Quinta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sexta_feira[1]"
                                                       value="1" <?= $horarioTrabalho['1']->sexta_feira == '1' ? 'checked' : '' ?>>
                                                Sexta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sabado[1]"
                                                       value="1" <?= $horarioTrabalho['1']->sabado == '1' ? 'checked' : '' ?>>
                                                Sábado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Qtde. horas/dia 1</label>
                                        <div class="col-md-2">
                                            <input name="horas_dia[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horas_dia) ?>"
                                                   class="form-control text-center hora"
                                                   placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Qtde. minutos descanso/dia 1</label>
                                        <div class="col-md-2">
                                            <input name="minutos_descanso_dia[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->minutos_descanso_dia) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_entrada[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_entrada) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída intervalo 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_intervalo[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_intervalo) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada intervalo 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_retorno[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_retorno) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída 1</label>
                                        <div class="col-md-2">
                                            <input name="horario_saida[1]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['1']->horario_saida) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4 col-md-offset-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="sem_intervalo_1" name="sem_intervalo[1]"
                                                       value="1" <?= $horarioTrabalho['1']->sem_intervalo == '1' ? 'checked' : '' ?>>
                                                Sem intervalo
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <h4>Tarde</h4>
                                <div id="campos_turno_tarde">
                                    <input type="hidden" name="id[2]" value="<?= $horarioTrabalho['2']->id ?>">
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Dias de trabalho da semana 2</label>
                                        <div class="col-md-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="domingo[2]"
                                                       value="1" <?= $horarioTrabalho['2']->domingo == '1' ? 'checked' : '' ?>>
                                                Domingo
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="segunda_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->segunda_feira == '1' ? 'checked' : '' ?>>
                                                Segunda-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="terca_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->terca_feira == '1' ? 'checked' : '' ?>>
                                                Terça-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quarta_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->quarta_feira == '1' ? 'checked' : '' ?>>
                                                Quarta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quinta_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->quinta_feira == '1' ? 'checked' : '' ?>>
                                                Quinta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sexta_feira[2]"
                                                       value="1" <?= $horarioTrabalho['2']->sexta_feira == '1' ? 'checked' : '' ?>>
                                                Sexta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sabado[2]"
                                                       value="1" <?= $horarioTrabalho['2']->sabado == '1' ? 'checked' : '' ?>>
                                                Sábado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Qtde. horas/dia 2</label>
                                        <div class="col-md-2">
                                            <input name="horas_dia[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horas_dia) ?>"
                                                   class="form-control text-center hora"
                                                   placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Qtde. minutos descanso/dia 2</label>
                                        <div class="col-md-2">
                                            <input name="minutos_descanso_dia[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->minutos_descanso_dia) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_entrada[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_entrada) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída intervalo 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_intervalo[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_intervalo) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada intervalo 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_retorno[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_retorno) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída 2</label>
                                        <div class="col-md-2">
                                            <input name="horario_saida[2]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['2']->horario_saida) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4 col-md-offset-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="sem_intervalo_2" name="sem_intervalo[2]"
                                                       value="1" <?= $horarioTrabalho['2']->sem_intervalo == '1' ? 'checked' : '' ?>>
                                                Sem intervalo
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <h4>Noite</h4>
                                <div id="campos_turno_noite">
                                    <input type="hidden" name="id[3]" value="<?= $horarioTrabalho['3']->id ?>">
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Dias de trabalho da semana 3</label>
                                        <div class="col-md-9">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="domingo[3]"
                                                       value="1" <?= $horarioTrabalho['3']->domingo == '1' ? 'checked' : '' ?>>
                                                Domingo
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="segunda_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->segunda_feira == '1' ? 'checked' : '' ?>>
                                                Segunda-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="terca_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->terca_feira == '1' ? 'checked' : '' ?>>
                                                Terça-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quarta_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->quarta_feira == '1' ? 'checked' : '' ?>>
                                                Quarta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="quinta_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->quinta_feira == '1' ? 'checked' : '' ?>>
                                                Quinta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sexta_feira[3]"
                                                       value="1" <?= $horarioTrabalho['3']->sexta_feira == '1' ? 'checked' : '' ?>>
                                                Sexta-feira
                                            </label>
                                            <label class="checkbox-inline">
                                                <input type="checkbox" name="sabado[3]"
                                                       value="1" <?= $horarioTrabalho['3']->sabado == '1' ? 'checked' : '' ?>>
                                                Sábado
                                            </label>
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Qtde. horas/dia 3</label>
                                        <div class="col-md-2">
                                            <input name="horas_dia[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horas_dia) ?>"
                                                   class="form-control text-center hora"
                                                   placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Qtde. minutos descanso/dia 3</label>
                                        <div class="col-md-2">
                                            <input name="minutos_descanso_dia[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->minutos_descanso_dia) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_entrada[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_entrada) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída intervalo 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_intervalo[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_intervalo) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-3">Horário entrada intervalo 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_retorno[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_retorno) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                        <label class="control-label col-md-3">Horário saída 3</label>
                                        <div class="col-md-2">
                                            <input name="horario_saida[3]" type="text"
                                                   value="<?= timeSimpleFormat($horarioTrabalho['3']->horario_saida) ?>"
                                                   class="form-control text-center hora" placeholder="hh:mm">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-4 col-md-offset-3">
                                            <label class="checkbox-inline">
                                                <input type="checkbox" id="sem_intervalo_3" name="sem_intervalo[3]"
                                                       value="1" <?= $horarioTrabalho['3']->sem_intervalo == '1' ? 'checked' : '' ?>>
                                                Sem intervalo
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="row form-group">
                                    <div class="col-xs-10 col-xs-offset-2">
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i> Salvar
                                        </button>
                                    </div>
                                </div>
                                <?= form_close(); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="integracao">

                                <?= form_open('funcionario/salvar_integracao/' . $row->id, 'id="form_integracao" data-aviso="alert" class="form-horizontal ajax-upload" autocomplete="off"'); ?>
                                <div class="row">
                                    <div class="col-xs-12 text-right">
                                        <br>
                                        <button type="submit" name="submit" class="btn btn-success"><i
                                                    class="fa fa-save"></i>
                                            Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                        <br>
                                        <br>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-2 control-label">Data de início</label>
                                            <div class="col-xs-2 controls">
                                                <input type="text" name="data_inicio" placeholder="dd/mm/aaaa"
                                                       value="<?= $integracao->data_inicio; ?>"
                                                       class="data form-control text-center date"/>
                                            </div>
                                            <label class="col-xs-2 control-label">Data de término</label>
                                            <div class="col-xs-2 controls">
                                                <input type="text" name="data_termino" placeholder="dd/mm/aaaa"
                                                       value="<?= $integracao->data_termino; ?>"
                                                       class="data form-control text-center date"/>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-2 control-label">Atividades desenvolvidas</label>
                                            <div class="col-xs-10 controls">
                                                    <textarea name="atividades_desenvolvidas" rows="4"
                                                              class="form-control"><?= $integracao->atividades_desenvolvidas; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-2 control-label">Realizadores do programa</label>
                                            <div class="col-xs-10 controls">
                                                    <textarea name="realizadores" maxlength="256"
                                                              class="form-control"><?= $integracao->realizadores; ?></textarea>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label class="col-xs-2 control-label">Observações</label>
                                            <div class="col-xs-10 controls">
                                                    <textarea name="observacoes" rows="4"
                                                              class="form-control"><?= $integracao->observacoes; ?></textarea>
                                            </div>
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
                                                        class="fa fa-save"></i> Salvar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?= form_close(); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="exp_periodo">

                                <?php $this->load->view('funcionario_periodo1', $data_avaliado1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="exames_periodicos">

                                <?php $this->load->view('funcionario_exame1', $data_exame1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="treinamentos">

                                <?php $this->load->view('funcionario_treinamento1', $data_avaliado1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="afastamentos">

                                <?php $this->load->view('funcionario_afastamento1', $data_afastamento1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="exp_desempenho">

                                <?php $this->load->view('funcionario_desempenho1', $data_avaliado1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="faltas_atrasos">

                                <?php $this->load->view('funcionario_faltas_atrasos1', $data_avaliado1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="pdis">

                                <?php $this->load->view('funcionario_pdi1', $data_pdi1); ?>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="documentos">

                                <?php $this->load->view('funcionario_documentos1', $data_documentos1); ?>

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
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-combobox/css/bootstrap-combobox.css") ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css") ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css") ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar colaborador CLT - <?= $row->nome ?>';
    });
</script>

<script src="<?= base_url("assets/js/bootstrap-combobox/js/bootstrap-combobox.js") ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js") ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js") ?>"></script>
<!--    <script src="--><?php //echo base_url('assets/JQuery-Mask/jquery.mask.js') ?><!--"></script>-->

<script>

    let table;

    $('.tags').tagsInput({width: 'auto', defaultText: 'Telefone', placeholderColor: '#999', delimiter: '/'});
    $('.date').mask('00/00/0000');
    $('.hora').mask('###00:00', {reverse: true});
    // $('#rg').mask('##00.000.000-0', {reverse: true});
    $('#cpf').mask('000.000.000-00', {reverse: true});
    $('#cnpj').mask('00.000.000/0000-00', {reverse: true});
    $('#pis').mask('00.000.000.000', {reverse: true});
    $('#cep').mask('00000-000');
    $('.inteiro').mask('00000000000');

    $(document).ready(function () {

        $('.combobox').combobox();

        var hash_acesso = <?= $row->hash_acesso ?>;
        if (hash_acesso !== null) {
            $.each(hash_acesso, function (i, item) {
                $.each(item, function (a, value) {
                    $('input[name="hash_acesso[' + i + '][]"][value="' + value + '"]').trigger('click');
                });
            });
        }

        $('input[name="tipo_colaborador"]').on('change', function () {
            if (this.value === 'nome') {
                $('#trocar_funcionario_nome').show();
                $('#trocar_funcionario_matricula').hide();
            } else if (this.value === 'matricula') {
                $('#trocar_funcionario_matricula').show();
                $('#trocar_funcionario_nome').hide();
            }
        });

        $('#turno_manha, #turno_tarde, #turno_noite').trigger('change');
    });

    // Ajusta a largura das colunas dos tabelas do tipo DataTables em uma aba
    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });

    $('#busca_nome').on('change', function () {
        $('#busca_matricula').val(this.value).combobox('refresh');
    });

    $('#busca_matricula').on('change', function () {
        $('#busca_nome').val(this.value).combobox('refresh');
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
            // $('#pis').prop('disabled', false);
        } else {
            $('#cnpj').prop('disabled', false);
            // $('#cpf, #pis').prop('disabled', true);
            // $('#pis').prop('disabled', true);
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

    $('#turno_manha').on('change', function () {
        if ($('#turno_manha').is(':checked')) {
            $('#campos_turno_manha input').prop('disabled', false);
            // $('#campos_turno_manha ').show();
        } else {
            $('#campos_turno_manha input').prop('disabled', true);
            // $('#campos_turno_manha').hide();
        }
    });

    $('#turno_tarde').on('change', function () {
        if ($('#turno_tarde').is(':checked')) {
            $('#campos_turno_tarde input').prop('disabled', false);
            // $('#campos_turno_tarde ').show();
        } else {
            $('#campos_turno_tarde input').prop('disabled', true);
            // $('#campos_turno_tarde').hide();
        }
    });

    $('#turno_noite').on('change', function () {
        if ($('#turno_noite').is(':checked')) {
            $('#campos_turno_noite input').prop('disabled', false);
            // $('#campos_turno_noite ').show();
        } else {
            $('#campos_turno_noite input').prop('disabled', true);
            // $('#campos_turno_noite').hide();
        }
    });


    function trocarColaborador(id_atual) {
        $('#help_busca').html('').removeClass('text-danger');
        $.ajax({
            url: "<?= site_url('funcionario/verificar') ?>",
            type: "POST",
            data: {
                busca_nome: $('#busca_nome').val(),
                busca_matricula: $('#busca_matricula').val()
            },
            dataType: "json",
            success: function (json) {
                if (json.id === null) {
                    $('#help_busca').addClass('text-danger').html('Selecione um dos colaboradores pré-definidos na lista acima.');
                } else if (json.id !== id_atual.toString()) {
                    location.href = '<?= site_url('funcionario/editar'); ?>/' + json.id;
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.statusText === 'OK') {
                    alert(jqXHR.responseText);
                } else {
                    alert('Erro ao verificar colaborador');
                }
            }
        });
    }


    function obterGeolocalizacao(index) {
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
