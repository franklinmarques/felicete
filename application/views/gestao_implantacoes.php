<?php require_once 'header.php'; ?>

<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Gestão de Implantações</li>
                </ol>
                <button class="btn btn-info" onclick="addImplantacao()">
                    <i class="glyphicon glyphicon-plus"></i> Nova implantação
                </button>
                <button class="btn btn-primary" onclick="relatorioConsolidado();">
                    <i class="fa fa-print"></i> Relatório consolidado
                </button>
                <br/>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <div class="row">
                                <div class="col-md-4">
                                    <label class="control-label">Filtrar por status</label>
                                    <select id="status" class="form-control filtro input-sm"
                                            autocomplete="off">
                                        <option value="">Todas</option>
                                        <option value="A">Ativas</option>
                                        <option value="S">Suspensas</option>
                                        <option value="C">Canceladas</option>
                                        <option value="G">Aguardando aprovação</option>
                                        <option value="F">Fechadas</option>
                                        <option value="P">Fechadas parcialmente</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="control-label">Filtrar por estágio</label>
                                    <select id="estagio" class="form-control filtro input-sm"
                                            autocomplete="off">
                                        <option value="">Todos</option>
                                        <option value="1">1 - Reunião de alinhamento</option>
                                        <option value="2">2 - Elaboração e assinatura contrato</option>
                                        <option value="3">3 - Definição de responsáveis</option>
                                        <option value="4">4 - Apresentação do projeto (kick off)</option>
                                        <option value="5">5 - Desenho do ciclo de vida da informação</option>
                                        <option value="6">6 - Mapeamento ciclo dados</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="control-label">Filtrar por empresa</label>
                                    <select id="empresa" class="form-control filtro input-sm"
                                            autocomplete="off">
                                        <option value="">Todas</option>
                                        <option value="1">Empresa 1</option>
                                        <option value="2">Empresa 2</option>
                                        <option value="3">Empresa 3</option>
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
                        </div>
                    </div>
                </div>
                <table id="table" class="table table-striped" style="width: 100%;">
                    <thead>
                    <tr>
                        <th nowrap="">N&ordm; impl.</th>
                        <th>Data abertura</th>
                        <th>Data encerramento</th>
                        <th>Estágio</th>
                        <th>Status</th>
                        <th nowrap="">% Execução</th>
                        <th>Empresa/implantação</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar requisição de pessoal</h3>
                    </div>
                    <div class="modal-body form">
                        <h3 class="text-danger"><strong>Campos marcados com "*" são obrigatórios</strong></h3>
                        <form action="#" id="form" class="form-horizontal">
                            <!--                                <input type="hidden" value="" name="id"/>-->
                            <input type="hidden" name="numero" value="">
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-7">
                                        <div class="row form-group">
                                            <label class="control-label col-md-3">N&ordm; da requisição</label>
                                            <div class="col-md-3">
                                                <input name="id" class="form-control text-right" type="text"
                                                       readonly="">
                                            </div>
                                            <label class="control-label col-md-1 text-danger text-nowrap"
                                                   style="padding-left: 5px;"><strong>Perfil
                                                    *</strong></label>
                                            <div class="col-md-5">
                                                <select name="requisicao_confidencial" class="form-control">
                                                    <option value="">selecione...</option>
                                                    <option value="0">Não confidencial</option>
                                                    <option value="1">Confidencial</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-sm-5 text-right">
                                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">
                                            Salvar
                                        </button>
                                        <button type="button" class="btn btn-default" data-dismiss="modal">
                                            Cancelar
                                        </button>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Selecionador(a)</label>
                                    <div class="col-md-6">
                                        <input name="selecionador" class="form-control" type="text"
                                               placeholder="Nome do(a) selecionador(a)">
                                    </div>
                                    <label class="control-label col-md-1">SPA</label>
                                    <div class="col-md-2">
                                        <input name="spa" class="form-control" type="number" size="6">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Tipo de vaga <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <select name="tipo_vaga" class="form-control">
                                            <option value="I">Interna</option>
                                            <option value="E">Externa</option>
                                        </select>
                                    </div>
                                    <label class="control-label col-md-2">Data abertura RP <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <input name="data_abertura" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data gestao_pessoas" type="text">
                                    </div>
                                    <div class="col-md-3">
                                        <div class="checkbox">
                                            <label>
                                                <input name="vagas_deficiente" value="1" type="checkbox"> Vagas para
                                                deficientes
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Pendências na RP</label>
                                    <div class="col-md-6">
                                            <textarea name="descricao_pendencias" rows="5" style="color:#d9534f;"
                                                      class="form-control gestao_pessoas"></textarea>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="control-label text-nowrap">Data início processo
                                            seletivo</label>
                                        <input name="data_processo_seletivo" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data gestao_pessoas" type="text">
                                        <br>
                                        <button id="informar_pendencia" type="button" class="btn btn-warning"
                                                onclick="informar_pendencia_requisicao();">Informar requisitante sobre
                                            pendência
                                        </button>
                                    </div>
                                </div>
                                <?php if ($tipo != 'funcionario' or $aprovadores): ?>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Status <span
                                                    class="text-danger">*</span></label>
                                        <div class="col-md-4">
                                            <select name="status" class="form-control">
                                                <option value="A">Ativa</option>
                                                <option value="S">Suspensa</option>
                                                <option value="C">Cancelada</option>
                                                <option value="G">Aguardando aprovação</option>
                                                <option value="F">Fechada</option>
                                                <option value="P">Fechada parcialmente</option>
                                                <option value="R">Pendências na RP</option>
                                            </select>
                                        </div>
                                        <label class="control-label col-md-1" style="padding-right: 6px;">Estágio
                                            <span class="text-danger">*</span></label>
                                        <div class="col-md-4">
                                            <select name="estagio" class="form-control">
                                                <option value="1">01/10 - Alinhando perfil</option>
                                                <option value="2">02/10 - Divulgando vagas</option>
                                                <option value="3">03/10 - Triando currículos</option>
                                                <option value="4">04/10 - Convocando candidatos</option>
                                                <option value="5">05/10 - Entrevistando candidatos</option>
                                                <option value="6">06/10 - Elaborando pareceres</option>
                                                <option value="7">07/10 - Aguardando gestor</option>
                                                <option value="8">08/10 - Entrevista solicitante</option>
                                                <option value="9">09/10 - Exame adissional</option>
                                                <option value="10">10/10 - Entrega documentos</option>
                                                <option value="11">Faturamento</option>
                                                <option value="12">Processo finalizado</option>
                                            </select>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <?php if ($id_depto === '7' or $depto === 'Gestão de Pessoas' or $tipo === 'empresa'): ?>
                                    <div class="row form-group gestao_pessoas">
                                        <label class="control-label col-md-2 text-nowrap">Data fechamento RP</label>
                                        <div class="col-md-2">
                                            <input name="data_fechamento" placeholder="dd/mm/aaaa"
                                                   class="form-control text-center data gestao_pessoas" type="text">
                                        </div>
                                        <label class="control-label col-md-3">Data solicitação exame médico</label>
                                        <div class="col-md-2">
                                            <input name="data_solicitacao_exame"
                                                   class="form-control text-center data gestao_pessoas"
                                                   type="text" placeholder="dd/mm/aaaa">
                                        </div>
                                        <label class="control-label col-md-1">Dias ativos</label>
                                        <div class="col-md-2">
                                            <input name="dias_ativos" id="dias_ativos" class="form-control numero"
                                                   type="text">
                                        </div>
                                    </div>
                                    <div class="row form-group gestao_pessoas">
                                        <label class="control-label col-md-2">Data suspensão RP</label>
                                        <div class="col-md-2">
                                            <input name="data_suspensao" placeholder="dd/mm/aaaa"
                                                   class="form-control text-center data gestao_pessoas" type="text">
                                        </div>
                                        <label class="control-label col-md-3">Data cancelamento RP</label>
                                        <div class="col-md-2">
                                            <input name="data_cancelamento"
                                                   class="form-control text-center data gestao_pessoas"
                                                   type="text" placeholder="dd/mm/aaaa">
                                        </div>
                                    </div>
                                <?php endif; ?>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Departamento <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_depto', $deptos, "$id_depto", 'id="depto" class="form-control estrutura"') ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Área <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_area', $areas, '', 'id="area" class="form-control estrutura"') ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Setor <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_setor', $setores, '', 'id="setor" class="form-control estrutura"') ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Requisitante <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9 requisitante" id="externo">
                                        <?= form_dropdown('requisitante_externo', $requisitantes, '', 'class="form-control"') ?>
                                    </div>
                                    <div class="col-md-9 requisitante" id="interno">
                                        <?= form_dropdown('requisitante_interno', $requisitantes, '', 'class="form-control"') ?>
                                    </div>
                                </div>
                                <hr>
                                <h5><strong>Dados do contrato e centro de custo</strong></h5>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">N&ordm; contrato</label>
                                    <div class="col-md-3">
                                        <input name="numero_contrato" placeholder="Número do contrato"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-3">Regime contratação <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <select name="regime_contratacao" class="form-control">
                                            <option value="1">CLT</option>
                                            <option value="2">MEI</option>
                                            <option value="3">PJ</option>
                                            <option value="4">Autônomo</option>
                                            <option value="5">ME</option>
                                            <option value="6">LTDA</option>
                                            <option value="7">MEI - Esporádico</option>
                                            <option value="8">Temporário</option>
                                            <option value="9">Estágio</option>
                                            <option value="10">Outros</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Centro de custo <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <input name="centro_custo" placeholder="Centro de custo"
                                               class="form-control" type="text">
                                        <span class="text-primary">Nome/número</span>
                                    </div>
                                </div>
                                <hr>
                                <h5><strong>Dados da vaga</strong></h5>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cargo</label>
                                    <div class="col-md-9 cargo" id="cargo_externo">
                                        <input name="cargo_externo" class="form-control" type="text"
                                               placeholder="Digite o nome do cargo (externo)">
                                    </div>
                                    <div class="col-md-9 cargo" id="cargo_interno">
                                        <?= form_dropdown('id_cargo', $cargos, '', 'class="form-control"') ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Função</label>
                                    <div class="col-md-9 funcao" id="funcao_externa">
                                        <input name="funcao_externa" class="form-control" type="text"
                                               placeholder="Digite o nome da função (externa)">
                                    </div>
                                    <div class="col-md-9 funcao" id="funcao_interna">
                                        <?= form_dropdown('id_funcao', $funcoes, '', 'class="form-control"') ?>
                                    </div>
                                </div>
                                <div class="row form-group cargo_funcao_alternativo">
                                    <label class="control-label col-md-2">Cargo/Função</label>
                                    <div class="col-md-9 funcao">
                                        <input name="cargo_funcao_alternativo" class="form-control" type="text"
                                               placeholder="Digite o nome do cargo/função não cadastrado">
                                        <p class="text-danger"><strong>Utilize o campo acima caso a requisição se
                                                tratar de um novo Cargo/Função não cadastrado.</strong></p>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Quantidade de vagas <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <input name="numero_vagas" class="form-control" type="number" min="0"
                                               step="1">
                                    </div>
                                    <label class="control-label col-md-3">Justificativa da contratação <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <select name="justificativa_contratacao" class="form-control">
                                            <option value="">selecione...</option>
                                            <option value="S">Substituição</option>
                                            <option value="T">Transferência</option>
                                            <option value="A">Aumento de quadro</option>
                                            <option value="P">Temporário</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Colaborador(a) a ser substituído(a)<span
                                                class="text-danger" id="substituto"> *</span></label>
                                    <div class="col-md-9">
                                            <textarea name="colaborador_substituto" class="form-control"
                                                      rows="1"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Selecione responsável pela aprovação <span
                                                class="text-danger" id="aprovado_por"
                                                style="display:none;">*</span></label>
                                    <div class="col-md-9">
                                        <select name="aprovado_por" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data de aprovação</label>
                                    <div class="col-md-2">
                                        <input name="data_aprovacao" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data" type="text" readonly>
                                    </div>
                                    <?php if ($aprovadores): ?>
                                        <div class="col-md-2">
                                            <button type="button" id="btnAprovarContratacao"
                                                    onclick="aprovar_contratacao()"
                                                    class="btn btn-success" disabled="">Aprovar contratação
                                            </button>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-3 col-md-offset-2">
                                        <div class="checkbox">
                                            <label>
                                                <input name="possui_indicacao" value="1" type="checkbox"
                                                       id="possui_indicacao"> A vaga possui indicação?
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-9 col-md-offset-2">
                                        <label class="text-danger"><strong>Indicações para preenchimento de vagas
                                                devem ser realizadas com bastante critério e consciência;
                                                preferencialmente quando os indicados são conhecidos e apresentam
                                                real potencial para desempenhar a função exigida pela vaga.<br>
                                                No campo "Responsável pela indicação" preencha os seguintes dados:
                                                Nome da pessoa responsável pela indicação, Empresa, Cargo, Telefone
                                                de contato.</strong></label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Colaboradores indicados<span
                                                class="text-danger label_indicacao"> *</span></label>
                                    <div class="col-md-9">
                                            <textarea name="colaboradores_indicados"
                                                      class="form-control possui_indicacao" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Responsável pela indicação<span
                                                class="text-danger label_indicacao"> *</span></label>
                                    <div class="col-md-9">
                                            <textarea name="indicador_responsavel" class="form-control possui_indicacao"
                                                      rows="2" maxlength="255"></textarea>
                                    </div>
                                </div>

                                <div id="dados_cuidadores" style="display: none;">
                                    <hr>
                                    <h5><strong>Candidatos departamento Cuidadores - dados complementares</strong>
                                    </h5>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Nome do pai<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-9">
                                            <input name="nome_pai" class="form-control" type="text"
                                                   placeholder="Nome do pai">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Nome da mãe<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-9">
                                            <input name="nome_mae" class="form-control" type="text"
                                                   placeholder="Nome da mãe">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2">Data nascimento<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-2">
                                            <input name="data_nascimento" class="form-control text-center data"
                                                   type="text" placeholder="dd/mm/aaaa">
                                        </div>
                                        <label class="control-label col-md-1">RG<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-2">
                                            <input name="rg" class="form-control rg" type="text">
                                        </div>
                                        <label class="control-label col-md-2">Data emissão RG<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-2">
                                            <input name="rg_data_emissao" class="form-control text-center data"
                                                   type="text" placeholder="dd/mm/aaaa">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <label class="control-label col-md-2 text-nowrap">Órgão emissor RG<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-2">
                                            <input name="rg_orgao_emissor" class="form-control" type="text">
                                        </div>
                                        <label class="control-label col-md-1">CPF<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-2" style="width: 160px;">
                                            <input name="cpf" class="form-control cpf" type="text">
                                        </div>
                                        <label class="control-label col-md-1">PIS<span
                                                    class="text-danger"> *</span></label>
                                        <div class="col-md-2" style="width: 160px;">
                                            <input name="pis" class="form-control pis" type="text">
                                        </div>
                                    </div>
                                    <div class="row form-group">
                                        <div class="col-md-10 col-md-offset-1">
                                            <label><strong>Para situações com dois ou mais colaboradores, cadastre
                                                    os dados de um colaboraor nos campos acima e utilize o campo
                                                    abaixo para cadastrar os dados dos demais
                                                    colaboradores.</strong></label>
                                            <textarea name="departamento_informacoes"
                                                      class="form-control" rows="18"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <div class="row">
                                    <div class="col-sm-3">
                                        <h5><strong>Benefícios</strong></h5>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="vale_transporte" value="1"
                                                       class="beneficio"> Vale transporte
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="vale_alimentacao" value="1"
                                                       class="beneficio"> Vale alimentação
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="vale_refeicao" value="1"
                                                       class="beneficio"> Vale refeição
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="cesta_basica" value="1"
                                                       class="beneficio"> Cesta básica
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="assistencia_medica" value="1"
                                                       class="beneficio"> Assistência médica
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="plano_odontologico" value="1"
                                                       class="beneficio"> Plano odontológico
                                            </label>
                                        </div>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" name="participacao_resultados" value="1"
                                                       class="beneficio"> Ajuda de custo
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-8">
                                        <h5><strong>Valor dos benefícios (opcional)</strong></h5>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="row" style="margin-bottom: 15px;">
                                                    <label class="control-label col-md-3">Vale transporte</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-vt">R$</span>
                                                            <input name="valor_vale_transporte" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-vt">
                                                        </div>
                                                    </div>
                                                    <label class="control-label col-md-3">Assistência médica</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-am">R$</span>
                                                            <input name="valor_assistencia_medica" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-am">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-bottom: 15px;">
                                                    <label class="control-label col-md-3">Vale alimentação</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-va">R$</span>
                                                            <input name="valor_vale_alimentacao" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-va">
                                                        </div>
                                                    </div>
                                                    <label class="control-label col-md-3">Plano odontológico</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-po">R$</span>
                                                            <input name="valor_plano_odontologico" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-po">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-bottom: 15px;">
                                                    <label class="control-label col-md-3">Vale refeição</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-vr">R$</span>
                                                            <input name="valor_vale_refeicao" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-vr">
                                                        </div>
                                                    </div>
                                                    <label class="control-label col-md-3">Ajuda de custo</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-ac">R$</span>
                                                            <input name="valor_participacao_resultados" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-ac">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row" style="margin-bottom: 15px;">
                                                    <label class="control-label col-md-3">Cesta básica</label>
                                                    <div class="col-lg-3">
                                                        <div class="input-group">
                                                            <span class="input-group-addon"
                                                                  id="basic-addon-cb">R$</span>
                                                            <input name="valor_cesta_basica" type="text"
                                                                   class="form-control valor_beneficio"
                                                                   aria-describedby="basic-addon-cb">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <hr>

                                <div class="row form-group">
                                    <label class="control-label col-md-2">Local de trabalho <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="local_trabalho" class="form-control" type="text">
                                        <span
                                                class="text-primary">Ex.: DE-Suzano / 009/2014 ou EMTU - 015/2011</span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Município<span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                        <input name="municipio" class="form-control" type="text"
                                               placeholder="Digite o nome do município">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Horário de trabalho (dias da semana e
                                        horários) <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-9">
                                            <textarea name="horario_trabalho" class="form-control"
                                                      cols="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Previsão início <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2">
                                        <input name="previsao_inicio" placeholder="dd/mm/aaaa"
                                               class="form-control text-center data"
                                               type="text">
                                    </div>
                                    <label class="control-label col-md-3">Remuneração mensal <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-3">
                                        <div class="input-group">
                                            <span class="input-group-addon" id="basic-addon1">R$</span>
                                            <input name="remuneracao_mensal" class="form-control text-right valor"
                                                   type="text">
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Exames necessários</label>
                                    <div class="col-md-5">
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="exame_clinico" value="1"> Clínico
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="audiometria" value="1"> Audiometria
                                        </label>
                                        <label class="checkbox-inline">
                                            <input type="checkbox" name="laudo_cotas" value="1"> Laudo de cotas
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Outros exames</label>
                                    <div class="col-md-9">
                                        <input name="exame_outros" class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Perfil geral<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                            <textarea name="perfil_geral" class="form-control"
                                                      cols="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Competências técnicas necessárias<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                            <textarea name="competencias_tecnicas" class="form-control"
                                                      cols="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Competências comportamentais
                                        necessárias<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-8">
                                            <textarea name="competencias_comportamentais" class="form-control"
                                                      cols="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Atividades e Responsabilidades associadas
                                        ao cargo-função <span class="text-danger">*</span></label>
                                    <div class="col-md-8">
                                            <textarea name="atividades_associadas" class="form-control"
                                                      cols="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Observações</label>
                                    <div class="col-md-8">
                                        <textarea name="observacoes" class="form-control" cols="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Para uso exclusivo do(a)
                                        selecionador(a)</label>
                                    <div class="col-md-8">
                                            <textarea name="observacoes_selecionador" class="form-control"
                                                      cols="2" <?= $nivel == 6 ? '' : 'disabled' ?>></textarea>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_status" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Observações gerais sobre o processo seletivo</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_status" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <div class="row form-group">
                                <label class="col-sm-4 control-label">Número da requisição:</label>
                                <div class="col-md-7">
                                    <p id="id_requisicao_status" class="form-control-static"></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row form-group">
                                <div class="col-md-10 col-md-offset-1">
                                    <label>Observações</label>
                                    <textarea name="observacoes_gerais" class="form-control" rows="5"></textarea>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveStatus" onclick="saveStatus();" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

    </section>
</section>

<?php require_once 'end_js.php'; ?>

<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão de Implantações';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>

<script>

    let save_method;
    let table;
    const tipo_empresa = <?= $tipo == 'empresa' or $aprovadores ? 'true' : 'false' ?>;
    const nivel = <?= $nivel == 6 ? 'true' : 'false' ?>;
    let id_requisicao;

    $(document).ready(function () {

        $('.data').mask('00/00/0000');
        $('.rg').mask('#00.000.000-ZZ', {
            'reverse': true,
            'translation': {
                '#': {
                    'pattern': /[0-9]/, 'optional': true
                },
                'Z': {
                    'pattern': /[0-9A-Za-z]/, 'optional': true
                }
            }
        });
        $('.cpf').mask('000.000.000-00');
        $('.pis').mask('00.000.000.000');
        $('.numero').mask('00000000000');
        $('.valor').mask('##.###.##0,00', {reverse: true});
        $('.valor_beneficio').mask('##.##0,00', {reverse: true});


        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'order': [[0, 'desc']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_implantacoes/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.status = $('#status').val();
                    d.estagio = $('#estagio').val();
                    d.empresa = $('#empresa').val();

                    return d;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-right',
                    'targets': [0]
                },
                {
                    'className': 'text-center',
                    'targets': [1, 2, 5]
                },
                {
                    'searchable': false,
                    'targets': [1, 2, 3, 4]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            if (rowData[col] <= 50) {
                                $(td).css('background-color', '#ff0');
                            }
                        }
                    },
                    'targets': [5]
                },
                {
                    'width': '50%',
                    'targets': [3, 6]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false
                }
            ]
        });

    });

    $('[name="tipo_vaga"]').on('change', function () {
        if (this.value === 'I') {
            $('[name="requisitante_externo"], [name="cargo_externo"], [name="funcao_externa"]').val('');
            $('#externo, #cargo_externo, #funcao_externa').hide();
            $('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').show();
            // $('.estrutura, [name="justificativa_contratacao"]').prop('disabled', false);
        } else if (this.value === 'E') {
            $('[name="requisitante_interno"], [name="cargo_interno"], [name="funcao_interna"], [name="cargo_funcao_alternativo"]').val('');
            $('#interno, #cargo_interno, #funcao_interna, .cargo_funcao_alternativo').hide();
            $('#externo, #cargo_externo, #funcao_externa').show();
            // $('.estrutura, [name="justificativa_contratacao"]').val('').prop('disabled', true);
        }
    });

    $('#form [name="data_abertura"], #form [name="data_fechamento"], #form [name="data_cancelamento"]').on('change', function () {
        const data_abertura = moment($('[name="data_abertura"]').val(), 'DD/MM/YYYY');
        const data_fechamento = moment($('[name="data_fechamento"]').val(), 'DD/MM/YYYY');
        const data_cancelamento = moment($('[name="data_cancelamento"]').val(), 'DD/MM/YYYY');
        var data_final = data_cancelamento.isValid() ? data_cancelamento : data_fechamento;

        $('#dias_ativos').val(data_final.isValid() ? data_final.diff(data_abertura, 'days') : '');
    });

    $('[name="status"]').on('change', function () {
        switch (this.value) {
            case 'F':
                // $('[name="data_fechamento"]').val(moment().format('DD/MM/YYYY')).prop('readonly', false);
                break;
            case 'A':
                break;
            case 'S':
                break;
            case 'C':
                break;
            case 'R':
                break;
            default:
        }


        $('#form [name="data_processo_seletivo"]').prop('readonly', false);
        if (this.value === 'F') {
            if ('<?= $id_depto ?>' === '7' || '<?= $depto ?>' === 'Gestão de Pessoas' || '<?= $tipo ?>' === 'empresa') {
                if ($('[name="data_fechamento"]').val().length === 0) {
                    $('[name="data_fechamento"]').val(moment().format('DD/MM/YYYY'));
                }
            }
            $('#form input[name="data_fechamento"]').prop('readonly', false);
            $('[name="estagio"]').val('12');
            $('#form input[name="data_solicitacao_exame"]').prop('readonly', false);
        } else if (this.value === 'A') {
            // 'data_processo_seletivo'
            if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'true' : 'false' ?>) {
                // $('#form [name="data_processo_seletivo"]').prop('readonly', true);
            }
            $('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
            // $('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', true);
        } else if (this.value === 'S') {
            if ($('[name="data_suspensao"]').val().length === 0) {
                $('[name="data_suspensao"]').val(moment().format('DD/MM/YYYY'));
            }
            $('#form input[name="data_suspensao"]').prop({'disabled': false, 'readonly': false});
        } else if (this.value === 'C') {
            if ($('[name="data_cancelamento"]').val().length === 0) {
                $('[name="data_cancelamento"]').val(moment().format('DD/MM/YYYY'));
            }
            $('#form input[name="data_cancelamento"]').prop({'disabled': false, 'readonly': false});
        } else if (this.value === 'R') {
            if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'true' : 'false' ?>) {
                $('#informar_pendencia').prop('disabled', false);
            }
        } else {
            if (<?= ($id_depto === '7' or $depto === 'Gestão de Pessoas') ? 'true' : 'false' ?>) {
                // $('#form [name="data_processo_seletivo"]').prop('readonly', false);
                $('#informar_pendencia').prop('disabled', true);
            }
            $('#btnAprovarContratacao, #btnAprovarContratacao2').show().prop('disabled', this.value !== 'G');
            // $('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', false);
        }

        $('#form [name="data_abertura"]').trigger('change');
    });

    $('.estrutura').on('change', function () {
        atualizarEstrutura();
        if (this.id === 'depto') {
            if (this.value === '5' && $('#possui_indicacao').is(':checked')) { // Cuidadores e Possui indicação
                $('#dados_cuidadores').show();

            } else {
                // if (this.value === '7') {
                //     $('.gestao_pessoas').show();
                // } else {
                //     $('.gestao_pessoas').hide();
                // }
                $('#dados_cuidadores').hide();
                $('#dados_cuidadores input').val('');
            }
        }
    });

    $('[name="id_cargo"]').on('change', function () {
        atualizarFuncao();
    });

    $('[name="justificativa_contratacao"]').on('change', function () {
        if (this.value === 'S') {
            $('#substituto').show();
            $('#substituto').parent('label').css('font-weight', 'bold').addClass('text-danger');
            $('[name="colaborador_substituto"]').prop('disabled', false);
        } else {
            $('[name="colaborador_substituto"]').prop('disabled', true);
            $('#substituto').parent('label').css('font-weight', 'normal').removeClass('text-danger');
            $('#substituto').hide();
        }
        // if (save_method === 'add' && $('[name="status"]').val() === 'G') {
        //     $('[name="status"]').val('A');
        // }
        if (this.value === 'A') {
            $('#aprovado_por').show();
            $('#aprovado_por').parent('label').css('font-weight', 'bold').addClass('text-danger');
            ;
            $('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', false);
            $('[name="aprovado_por"]').prop('disabled', false);
            if (($('[name="aprovado_por"]').val() === '<?= $idUsuario ?>' || '<?= $idUsuario ?>' === '') && $('[name="data_aprovacao"]').val() === '') {
                $('#btnAprovarContratacao, #btnAprovarContratacao2').show().prop('disabled', false);
                $('[name="data_aprovacao"]').prop('disabled', false);
            } else {
                $('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
                $('[name="data_aprovacao"]').prop('disabled', true);
            }
            if (save_method === 'add') {
                $('[name="status"]').val('G');
            }
        } else {
            $('#aprovado_por').parent('label').css('font-weight', 'normal').removeClass('text-danger');
            $('#aprovado_por').hide();
            if (save_method === 'add') {
                $('[name="status"]').val('A');
            }
            $('[name="aprovado_por"], [name="data_aprovacao"]').prop('disabled', true);
            $('[name="aprovado_por"]').prop('disabled', true);
            $('#btnAprovarContratacao, #btnAprovarContratacao2').hide();
        }
    });

    $('#possui_indicacao').on('change', function () {
        if (this.checked) {
            $('.possui_indicacao').prop('disabled', false);
            $('.label_indicacao').show();

            if ($('#depto').val() === '5') { // Cuidadores e Possui indicação
                $('#dados_cuidadores').show();
            } else {
                $('#dados_cuidadores').hide();
                $('#dados_cuidadores input').val('');
            }
        } else {
            $('.possui_indicacao').prop('disabled', true);
            $('.label_indicacao').hide();

            $('#dados_cuidadores').hide();
            $('#dados_cuidadores input').val('');
        }
    });

    $('.beneficio').on('change', function () {
        habilitarValorBeneficio(this);
    });

    $('.filtro').on('change', function () {
        reloadTable();
    });

    $('#limpa_filtro').on('click', function () {
        $('.filtro').val('');
        reloadTable();
    });


    function habilitarValorBeneficio(elem) {
        $('#form [name="valor_' + elem.name + '"]').prop('disabled', elem.checked === false);
    }


    function addImplantacao() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $('[name="tipo_vaga"] option[value="E"]').hide();
        $('.combo_nivel1').hide();
        $('.modal-title').text('Adicionar gestão de implantação');
        $('#modal_form').modal('show');
    }


    function editImplantacao(id) {
        save_method = 'update';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $('[name="tipo_vaga"] option[value="E"]').show();

        $('.combo_nivel1').hide();
        $('.modal-title').text('Editar gestão de implantação');
        $('#modal_form').modal('show');
    }


    function editStatus(id) {
        $('#form_status')[0].reset();
        // $('#form_status [name="id"]').val(json.id);
        // $('#id_requisicao_status').text(json.id);
        // $('#form_status [name="observacoes_gerais"]').val(json.observacoes_gerais);

        $('#modal_status').modal('show');
        /*$.ajax({
            'url': '<?php // site_url('gestao_implantacoes/ajax_edit_status') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $('#form_status [name="id"]').val(json.id);
                $('#id_requisicao_status').text(json.id);
                $('#form_status [name="observacoes_gerais"]').val(json.observacoes_gerais);

                $('#modal_status').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });*/
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('gestao_implantacoes/ajax_add') ?>';
        } else {
            url = '<?= site_url('gestao_implantacoes/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');
                    atualizarMunicipio();
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveStatus() {
        $.ajax({
            'url': '<?= site_url('gestao_implantacoes/salvar_status') ?>',
            'type': 'POST',
            'data': $('#form_status').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveStatus').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_status').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveStatus').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteImplantacao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('gestao_implantacoes/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function relatorioConsolidado() {
        let q = [];

        q.push("status=" + $('#status').val());
        q.push("data_inicio=" + $('#data_inicio').val());
        q.push("data_termino=" + $('#data_termino').val());

        window.open('<?= site_url('gestao_implantacoes/relatorio_consolidado') ?>/q?' + q.join('&'), '_blank');
    }

</script>

<?php require_once 'end_html.php'; ?>
