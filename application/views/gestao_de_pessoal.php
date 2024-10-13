<?php require_once 'header.php'; ?>

<style>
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

    #table_turnover,
    #table_afastamentos {
        border: 2px solid #ddd;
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
                        <i class="fa fa-pencil-square-o"></i> Relatários de Gestão - Gestão de Pessoal
                    </header>
                    <div class="panel-body">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="well well-sm">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <label class="control-label">Departamento</label>
                                            <?= form_dropdown('id_depto', $deptos, '', 'class="form-control filtro input-sm" onchange="atualizar_filtro(this);" autocomplete="off"'); ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="control-label">Cargo/função</label>
                                            <?= form_dropdown('id_funcao', $cargosFuncoes, '', 'id="id_funcao" class="form-control filtro input-sm" autocomplete="off"'); ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-2">
                                            <label class="control-label">Mês</label>
                                            <select name="mes" id="mes" class="form-control filtro">
                                                <option value="01">Janeiro</option>
                                                <option value="02">Fevereiro</option>
                                                <option value="03">Março</option>
                                                <option value="04">Abril</option>
                                                <option value="05">Maio</option>
                                                <option value="06">Junho</option>
                                                <option value="07">Julho</option>
                                                <option value="08">Agosto</option>
                                                <option value="09">Setembro</option>
                                                <option value="10">Outubro</option>
                                                <option value="11">Novembro</option>
                                                <option value="12">Dezembro</option>
                                            </select>
                                        </div>
                                        <div class="col-md-1">
                                            <label class="control-label">Ano</label>
                                            <input type="text" name="ano" id="ano" value="<?= date('Y'); ?>"
                                                   class="form-control input-sm text-center filtro"
                                                   autocomplete="off"
                                                   placeholder="aaaa">
                                        </div>
                                        <div class="col-md-9 text-right">
                                            <label>&nbsp;</label><br>
                                            <div class="btn-group" role="group" aria-label="...">
                                                <button type="button" id="pesquisar" class="btn btn-sm btn-default"
                                                        onclick="reloadTable();">
                                                    <i class="glyphicon glyphicon-search"></i> Pesquisar
                                                </button>
                                                <a href="<?= site_url('gestao_de_pessoal/relatorio'); ?>"
                                                   target="_blank" id="pdf" class="btn btn-sm btn-info">
                                                    <i class="glyphicon glyphicon-print"></i> Imprimir
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <ul class="nav nav-tabs" role="tablist" style="font-size: small; font-weight: bolder;">
                            <li role="presentation" class="active">
                                <a href="#quadro_colaboradores" aria-controls="quadro_colaboradores" role="tab"
                                   data-toggle="tab">Quadro</a>
                            </li>
                            <li role="presentation">
                                <a href="#requisicoes_pessoal" aria-controls="requisicoes_pessoal" role="tab"
                                   data-toggle="tab">Requisições de Pessoal</a>
                            </li>
                            <li role="presentation">
                                <a href="#turnover" aria-controls="turnover" role="tab"
                                   data-toggle="tab">Turnover</a>
                            </li>
                            <li role="presentation">
                                <a href="#afastamentos" aria-controls="afastamentos" role="tab" data-toggle="tab">Afastamentos</a>
                            </li>
                            <!--<li role="presentation">
                                <a href="#faltas_atrasos" aria-controls="faltas_atrasos" role="tab"
                                   data-toggle="tab">Faltas e atrasos</a>
                            </li>-->
                            <li role="presentation">
                                <a href="#periodo_experiencia" aria-controls="periodo_experiencia" role="tab"
                                   data-toggle="tab">Período
                                    Experiência</a>
                            </li>
                            <li role="presentation">
                                <a href="#exames_periodicos" aria-controls="exames_periodocos" role="tab"
                                   data-toggle="tab">Exames Periódicos</a>
                            </li>
                            <li role="presentation">
                                <a href="#treinamentos" aria-controls="treinamentos" role="tab" data-toggle="tab">Treinamentos</a>
                            </li>
                            <li role="presentation">
                                <a href="#admissoes" aria-controls="admissoes" role="tab"
                                   data-toggle="tab">Admissões</a>
                            </li>
                            <li role="presentation">
                                <a href="#demissoes_desligamentos" aria-controls="demissoes_desligamentos"
                                   role="tab" data-toggle="tab">Dem./desligamentos</a>
                            </li>
                        </ul>

                        <!-- Css -->
                        <link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>"
                              rel="stylesheet">

                        <!-- Js -->
                        <script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
                        <script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
                        <script
                                src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
                        <script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

                        <div class="tab-content">
                            <div role="tabpanel" class="tab-pane active" id="quadro_colaboradores">
                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Quadro de
                                                Colaboradores</strong>
                                        </h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <!--<button type="button" class="btn btn-default"
                                                onclick="lerEstruturaAtual()"><i
                                                    class="glyphicon glyphicon-refresh"></i> Ler estrutura + quadro
                                        </button>-->
                                        <button type="button" id="ler_quadro" class="btn btn-info"
                                                onclick="lerQuadroAtual()">Ler
                                            quadro
                                        </button>
                                        <button type="button" id="salvar_estrutura" class="btn btn-success"
                                                onclick="salvarEstruturas()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_estrutura" class="btn btn-danger"
                                                onclick="limparEstruturas()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_quadro_colaboradores" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Departamento (unidade de negócios)</th>
                                        <th class="text-center meses_quadro_colaboradores">Jan</th>
                                        <th class="text-center meses_quadro_colaboradores">Fev</th>
                                        <th class="text-center meses_quadro_colaboradores">Mar</th>
                                        <th class="text-center meses_quadro_colaboradores">Abr</th>
                                        <th class="text-center meses_quadro_colaboradores">Mai</th>
                                        <th class="text-center meses_quadro_colaboradores">Jun</th>
                                        <th class="text-center meses_quadro_colaboradores">Jul</th>
                                        <th class="text-center meses_quadro_colaboradores">Ago</th>
                                        <th class="text-center meses_quadro_colaboradores">Set</th>
                                        <th class="text-center meses_quadro_colaboradores">Out</th>
                                        <th class="text-center meses_quadro_colaboradores">Nov</th>
                                        <th class="text-center meses_quadro_colaboradores">Dez</th>
                                        <th>Média anual</th>
                                    </tr>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                        <th class="text-center total_quadro_colaboradores"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                                <!-- Bootstrap modal -->
                                <div class="modal fade" id="modal_quadro_colaboradores" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span aria-hidden="true">&times;</span>
                                                </button>
                                                <h3 class="modal-title">Editar total colaboradores</h3>
                                            </div>
                                            <div class="modal-body form">
                                                <form action="#" id="form_quadro_colaboradores"
                                                      class="form-horizontal"
                                                      autocomplete="off">
                                                    <input type="hidden" value="" name="id"/>
                                                    <input type="hidden" value="" name="id_depto"/>
                                                    <input type="hidden" value="" name="mes"/>
                                                    <input type="hidden" value="" name="ano"/>
                                                    <div class="form-body">
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-4"
                                                                   style="margin-top: -13px;">Indicador:</label>
                                                            <div class="col-md-7" style="margin-top: -13px;">
                                                                <label class="sr-only"></label>
                                                                <p class="form-control-static">
                                                                    <span id="quadro_colaboradores_indicador"></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-4"
                                                                   style="margin-top: -13px;">Mês/ano:
                                                            </label>
                                                            <div class="col-md-7" style="margin-top: -13px;">
                                                                <label class="sr-only"></label>
                                                                <p class="form-control-static">
                                                                    <span id="quadro_colaboradores_mes_ano"></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-4">Qtd
                                                                colaboradores:</label>
                                                            <div class="col-md-4">
                                                                <input name="total_colaboradores"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="btnSaveQuadroColaboradores"
                                                        onclick="saveQuadroColaboradores()"
                                                        class="btn btn-success">Salvar
                                                </button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div><!-- /.modal-content -->
                                    </div><!-- /.modal-dialog -->
                                </div><!-- /.modal -->
                                <!-- End Bootstrap modal -->

                            </div>
                            <div role="tabpanel" class="tab-pane" id="requisicoes_pessoal">
                                <br>
                                <div class="row">
                                    <div class="col-sm-6">
                                        <h4 style="color: #111343;"><strong>Consolidado de Requisições de
                                                Pessoal</strong>
                                        </h4>
                                    </div>
                                    <div class="col-sm-4 text-right">
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" id="transferencia_rp"> Visualizar transferência
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-1">
                                        <button type="button" class="btn btn-default" onclick="lerRequisicoes()">
                                            <i class="glyphicon glyphicon-refresh"></i> Recarregar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_requisicoes_pessoal" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th rowspan="3" style="vertical-align: middle;">Mês</th>
                                        <th colspan="8" class="text-center">Vagas abertas</th>
                                        <th colspan="8" class="text-center">Vagas fechadas</th>
                                        <th colspan="2" rowspan="2" class="text-center">Vagas canceladas</th>
                                        <th colspan="3" class="text-center">Carga trabalho</th>
                                        <th colspan="3" class="text-center">Candidatos contratados</th>

                                    </tr>
                                    <tr class="active">
                                        <th colspan="2" class="text-center">Substituição</th>
                                        <th colspan="2" class="text-center">Transferência</th>
                                        <th colspan="2" class="text-center">Aumento quadro</th>
                                        <th colspan="2" class="text-center">Temporário</th>
                                        <th colspan="2" class="text-center">Substituição</th>
                                        <th colspan="2" class="text-center">Transferência</th>
                                        <th colspan="2" class="text-center">Aumento quadro</th>
                                        <th colspan="2" class="text-center">Temporário</th>
                                        <th rowspan="2" class="text-center">Contatados</th>
                                        <th rowspan="2" class="text-center">Entrev. RH</th>
                                        <th rowspan="2" class="text-center">Entrev. Req</th>
                                        <th rowspan="2" class="text-center">Substituição</th>
                                        <th rowspan="2" class="text-center">Aumento quadro</th>
                                        <th rowspan="2" class="text-center">Total</th>
                                    </tr>
                                    <tr class="active">
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                        <th class="text-center">RPs</th>
                                        <th class="text-center">Vagas</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                    <tfoot>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                        <th class="text-center"></th>
                                    </tr>
                                    </tfoot>
                                </table>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="turnover">
                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Movimentação de
                                                Pessoal</strong>
                                        </h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" class="btn btn-default" onclick="lerTurnover()">
                                            <i class="glyphicon glyphicon-refresh"></i> Recarregar
                                        </button>
                                        <button type="button" id="ler_turnover" class="btn btn-info"
                                                onclick="lerTurnoverAtual()">Ler
                                            dados
                                        </button>
                                        <button type="button" id="salvar_turnover" class="btn btn-success"
                                                onclick="salvarTurnover();"> Salvar
                                        </button>

                                        <button type="button" id="limpar_turnover" class="btn btn-danger"
                                                onclick="limparTurnover()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_turnover" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Indicadores</th>
                                        <th class="meses_turnover">Jan</th>
                                        <th class="meses_turnover">Fev</th>
                                        <th class="meses_turnover">Mar</th>
                                        <th class="meses_turnover">Abr</th>
                                        <th class="meses_turnover">Mai</th>
                                        <th class="meses_turnover">Jun</th>
                                        <th class="meses_turnover">Jul</th>
                                        <th class="meses_turnover">Ago</th>
                                        <th class="meses_turnover">Set</th>
                                        <th class="meses_turnover">Out</th>
                                        <th class="meses_turnover">Nov</th>
                                        <th class="meses_turnover">Dez</th>
                                        <th>Média anual</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                                <!-- Bootstrap modal -->
                                <div class="modal fade" id="modal_turnover" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span aria-hidden="true">&times;</span>
                                                </button>
                                                <h3 class="modal-title">Cadastro quantidades</h3>
                                            </div>
                                            <div class="modal-body form">
                                                <form action="#" id="form_turnover" class="form-horizontal"
                                                      autocomplete="off">
                                                    <input type="hidden" value="" name="id"/>
                                                    <input type="hidden" value="" name="mes"/>
                                                    <input type="hidden" value="" name="ano"/>
                                                    <div class="form-body">
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-7">Qtd colaboradores
                                                                ativos</label>
                                                            <div class="col-md-3">
                                                                <input name="total_colaboradores_ativos"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-7">Qtd colaboradores
                                                                admitidos</label>
                                                            <div class="col-md-3">
                                                                <input name="total_colaboradores_admitidos"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-7">Qtd colaboradores
                                                                demitidos</label>
                                                            <div class="col-md-3">
                                                                <input name="total_colaboradores_demitidos"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-7">Qtd colaboradores
                                                                desligados</label>
                                                            <div class="col-md-3">
                                                                <input name="total_colaboradores_desligados"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-7">Qtd demissões +
                                                                desligamentos < 6 meses</label>
                                                            <div class="col-md-3">
                                                                <input name="total_demissoes_desligamentos"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" id="btnSaveTurnover" onclick="saveTurnover()"
                                                        class="btn btn-success">Salvar
                                                </button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div><!-- /.modal-content -->
                                    </div><!-- /.modal-dialog -->
                                </div><!-- /.modal -->
                                <!-- End Bootstrap modal -->

                            </div>
                            <div role="tabpanel" class="tab-pane" id="afastamentos">
                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado do Quadro de
                                                Afastados</strong>
                                        </h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" class="btn btn-default" onclick="lerAfastamentos()">
                                            <i class="glyphicon glyphicon-refresh"></i> Recarregar
                                        </button>
                                        <button type="button" id="ler_afastamentos" class="btn btn-info"
                                                onclick="lerAfastamentosAtual();">Ler
                                            dados
                                        </button>
                                        <button type="button" id="salvar_afastamentos" class="btn btn-success"
                                                onclick="salvarAfastamentos();"> Salvar
                                        </button>

                                        <button type="button" id="limpar_afastamentos" class="btn btn-danger"
                                                onclick="limparAfastamentos()"> Limpar
                                        </button>
                                    </div>
                                </div>
                                <table id="table_afastamentos" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Indicadores</th>
                                        <th class="meses_afastamentos">Jan</th>
                                        <th class="meses_afastamentos">Fev</th>
                                        <th class="meses_afastamentos">Mar</th>
                                        <th class="meses_afastamentos">Abr</th>
                                        <th class="meses_afastamentos">Mai</th>
                                        <th class="meses_afastamentos">Jun</th>
                                        <th class="meses_afastamentos">Jul</th>
                                        <th class="meses_afastamentos">Ago</th>
                                        <th class="meses_afastamentos">Set</th>
                                        <th class="meses_afastamentos">Out</th>
                                        <th class="meses_afastamentos">Nov</th>
                                        <th class="meses_afastamentos">Dez</th>
                                        <th>Média anual</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                                <!-- Bootstrap modal -->
                                <div class="modal fade" id="modal_afastamentos" role="dialog">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close"><span aria-hidden="true">&times;</span>
                                                </button>
                                                <h3 class="modal-title">Cadastro quantidades</h3>
                                            </div>
                                            <div class="modal-body form">
                                                <form action="#" id="form_afastamentos" class="form-horizontal"
                                                      autocomplete="off">
                                                    <input type="hidden" value="" name="id"/>
                                                    <input type="hidden" value="" name="mes"/>
                                                    <input type="hidden" value="" name="ano"/>
                                                    <div class="form-body">
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-5"
                                                                   style="margin-top: -13px;">Mês/ano:
                                                            </label>
                                                            <div class="col-md-6" style="margin-top: -13px;">
                                                                <label class="sr-only"></label>
                                                                <p class="form-control-static">
                                                                    <span id="afastamentos_mes_ano"></span>
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-5">Qtd colaboradores
                                                                ativos:</label>
                                                            <div class="col-md-3">
                                                                <input name="total_colaboradores_ativos"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0" disabled>
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-5">Qtd
                                                                acidentes:</label>
                                                            <div class="col-md-3">
                                                                <input name="total_acidentes"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-5">Qtd
                                                                maternidade:</label>
                                                            <div class="col-md-3">
                                                                <input name="total_maternidade"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-5">Qtd
                                                                aposentadoria:</label>
                                                            <div class="col-md-3">
                                                                <input name="total_aposentadoria"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                        <div class="row form-group">
                                                            <label class="control-label col-md-5">Qtd
                                                                doença:</label>
                                                            <div class="col-md-3">
                                                                <input name="total_doenca"
                                                                       class="form-control" type="number" value=""
                                                                       step="0" min="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" onclick="importarAfastamentos()"
                                                        class="btn btn-info">Ler status atual
                                                </button>
                                                <button type="button" id="btnSaveAfastamentos"
                                                        onclick="saveAfastamentos()"
                                                        class="btn btn-success">Salvar
                                                </button>
                                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                                    Cancelar
                                                </button>
                                            </div>
                                        </div><!-- /.modal-content -->
                                    </div><!-- /.modal-dialog -->
                                </div><!-- /.modal -->
                                <!-- End Bootstrap modal -->

                            </div>
                            <div role="tabpanel" class="tab-pane" id="faltas_atrasos">
                                <br>
                                <div class="row">
                                    <div class="col-md-4">
                                        <h4 style="color: #111343;"><strong>Consolidado de Faltas e Atrasos</strong>
                                        </h4>
                                    </div>
                                    <div class="col-md-8 text-right">
                                        <button type="button" class="btn btn-default"
                                                onclick="lerFaltasAtrasos()"><i
                                                    class="glyphicon glyphicon-refresh"></i> Recarregar
                                        </button>
                                        <button type="button" id="ler_faltas_atrasos" class="btn btn-info"
                                                onclick="lerFaltasAtrasosAtual()">Ler
                                            faltas/atrasos
                                        </button>
                                        <button type="button" id="salvar_faltas_atrasos" class="btn btn-success"
                                                onclick="salvar_faltas_atrasos()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_faltas_atrasos" class="btn btn-danger"
                                                onclick="limpar_faltas_atrasos()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_faltas_atrasos" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th rowspan="2" class="text-center">Departamento (unidade de negócios)</th>
                                        <th colspan="2" class="text-center">Jan</th>
                                        <th colspan="2" class="text-center">Fev</th>
                                        <th colspan="2" class="text-center">Mar</th>
                                        <th colspan="2" class="text-center">Abr</th>
                                        <th colspan="2" class="text-center">Mai</th>
                                        <th colspan="2" class="text-center">Jun</th>
                                        <th colspan="2" class="text-center">Jul</th>
                                        <th colspan="2" class="text-center">Ago</th>
                                        <th colspan="2" class="text-center">Set</th>
                                        <th colspan="2" class="text-center">Out</th>
                                        <th colspan="2" class="text-center">Nov</th>
                                        <th colspan="2" class="text-center">Dez</th>
                                        <th colspan="2" class="text-center">Média anual</th>
                                    </tr>
                                    <tr class="active">
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th class="meses_faltas">F</th>
                                        <th class="meses_atrasos">A</th>
                                        <th>F</th>
                                        <th>A</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="periodo_experiencia">

                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Período de
                                                Experiência</strong></h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" id="ler_experiencia" class="btn btn-info"
                                                onclick="lerExperienciaAtual()">Ler dados
                                        </button>
                                        <button type="button" id="salvar_experiencia" class="btn btn-success"
                                                onclick="salvarExperiencia()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_experiencia" class="btn btn-danger"
                                                onclick="limparExperiencia()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_periodo_experiencia" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Departamento (unidade de negócios)</th>
                                        <th class="text-center meses_periodo_experiencia">Jan</th>
                                        <th class="text-center meses_periodo_experiencia">Fev</th>
                                        <th class="text-center meses_periodo_experiencia">Mar</th>
                                        <th class="text-center meses_periodo_experiencia">Abr</th>
                                        <th class="text-center meses_periodo_experiencia">Mai</th>
                                        <th class="text-center meses_periodo_experiencia">Jun</th>
                                        <th class="text-center meses_periodo_experiencia">Jul</th>
                                        <th class="text-center meses_periodo_experiencia">Ago</th>
                                        <th class="text-center meses_periodo_experiencia">Set</th>
                                        <th class="text-center meses_periodo_experiencia">Out</th>
                                        <th class="text-center meses_periodo_experiencia">Nov</th>
                                        <th class="text-center meses_periodo_experiencia">Dez</th>
                                        <th>Total</th>
                                    </tr>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                        <th class="text-center total_periodo_experiencia"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="exames_periodicos">

                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Exame Periódico</strong>
                                        </h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" id="ler_exame_periodico" class="btn btn-info"
                                                onclick="lerExamePeriodicoAtual()">Ler dados
                                        </button>
                                        <button type="button" id="salvar_exame_periodico" class="btn btn-success"
                                                onclick="salvarExamePeriodico()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_exame_periodico" class="btn btn-danger"
                                                onclick="limparExamePeriodico()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_exame_periodico" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Departamento (unidade de negócios)</th>
                                        <th class="text-center meses_exame_periodico">Jan</th>
                                        <th class="text-center meses_exame_periodico">Fev</th>
                                        <th class="text-center meses_exame_periodico">Mar</th>
                                        <th class="text-center meses_exame_periodico">Abr</th>
                                        <th class="text-center meses_exame_periodico">Mai</th>
                                        <th class="text-center meses_exame_periodico">Jun</th>
                                        <th class="text-center meses_exame_periodico">Jul</th>
                                        <th class="text-center meses_exame_periodico">Ago</th>
                                        <th class="text-center meses_exame_periodico">Set</th>
                                        <th class="text-center meses_exame_periodico">Out</th>
                                        <th class="text-center meses_exame_periodico">Nov</th>
                                        <th class="text-center meses_exame_periodico">Dez</th>
                                        <th>Total</th>
                                    </tr>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                        <th class="text-center total_exame_periodico"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                            </div>
                            <div role="tabpanel" class="tab-pane" id="treinamentos">

                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Quadro de
                                                Treinamentos</strong></h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" id="ler_treinamentos" class="btn btn-info"
                                                onclick="lerTreinamentosAtual()">Ler dados
                                        </button>
                                        <button type="button" id="salvar_treinamentos" class="btn btn-success"
                                                onclick="salvarTreinamentos()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_treinamentos" class="btn btn-danger"
                                                onclick="limparTreinamentos()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_treinamentos" class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Departamento (unidade de negócios)</th>
                                        <th class="text-center meses_treinamentos">Jan</th>
                                        <th class="text-center meses_treinamentos">Fev</th>
                                        <th class="text-center meses_treinamentos">Mar</th>
                                        <th class="text-center meses_treinamentos">Abr</th>
                                        <th class="text-center meses_treinamentos">Mai</th>
                                        <th class="text-center meses_treinamentos">Jun</th>
                                        <th class="text-center meses_treinamentos">Jul</th>
                                        <th class="text-center meses_treinamentos">Ago</th>
                                        <th class="text-center meses_treinamentos">Set</th>
                                        <th class="text-center meses_treinamentos">Out</th>
                                        <th class="text-center meses_treinamentos">Nov</th>
                                        <th class="text-center meses_treinamentos">Dez</th>
                                        <th>Total</th>
                                    </tr>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                        <th class="text-center total_treinamentos"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                            </div>

                            <div role="tabpanel" class="tab-pane" id="admissoes">

                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Entrevistas de
                                                Admissões</strong></h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" id="ler_admissoes" class="btn btn-info"
                                                onclick="lerAdmissoesAtual()">Ler dados
                                        </button>
                                        <button type="button" id="salvar_admissoes" class="btn btn-success"
                                                onclick="salvarAdmissoes()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_admissoes" class="btn btn-danger"
                                                onclick="limparAdmissoes()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_admissoes" class="table table-bordered table-condensed" cellspacing="0"
                                       width="100%">
                                    <thead>
                                    <tr class="active">
                                        <th>Departamento (unidade de negócios)</th>
                                        <th class="text-center meses_admissoes">Jan</th>
                                        <th class="text-center meses_admissoes">Fev</th>
                                        <th class="text-center meses_admissoes">Mar</th>
                                        <th class="text-center meses_admissoes">Abr</th>
                                        <th class="text-center meses_admissoes">Mai</th>
                                        <th class="text-center meses_admissoes">Jun</th>
                                        <th class="text-center meses_admissoes">Jul</th>
                                        <th class="text-center meses_admissoes">Ago</th>
                                        <th class="text-center meses_admissoes">Set</th>
                                        <th class="text-center meses_admissoes">Out</th>
                                        <th class="text-center meses_admissoes">Nov</th>
                                        <th class="text-center meses_admissoes">Dez</th>
                                        <th>Total</th>
                                    </tr>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                        <th class="text-center total_admissoes"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

                            </div>

                            <div role="tabpanel" class="tab-pane" id="demissoes_desligamentos">

                                <br>
                                <div class="row">
                                    <div class="col-md-5">
                                        <h4 style="color: #111343;"><strong>Consolidado de Entrevistas de
                                                Demissões</strong></h4>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <button type="button" id="ler_demissoes" class="btn btn-info"
                                                onclick="lerDemissoesAtual()">Ler dados
                                        </button>
                                        <button type="button" id="salvar_demissoes" class="btn btn-success"
                                                onclick="salvarDemissoes()"> Salvar
                                        </button>
                                        <button type="button" id="limpar_demissoes" class="btn btn-danger"
                                                onclick="limparDemissoes()"> Limpar
                                        </button>
                                    </div>
                                </div>

                                <table id="table_demissoes_desligamentos"
                                       class="table table-bordered table-condensed"
                                       style="width: 100%; border-spacing: 0;">
                                    <thead>
                                    <tr class="active">
                                        <th>Departamento (unidade de negócios)</th>
                                        <th class="text-center meses_demissoes">Jan</th>
                                        <th class="text-center meses_demissoes">Fev</th>
                                        <th class="text-center meses_demissoes">Mar</th>
                                        <th class="text-center meses_demissoes">Abr</th>
                                        <th class="text-center meses_demissoes">Mai</th>
                                        <th class="text-center meses_demissoes">Jun</th>
                                        <th class="text-center meses_demissoes">Jul</th>
                                        <th class="text-center meses_demissoes">Ago</th>
                                        <th class="text-center meses_demissoes">Set</th>
                                        <th class="text-center meses_demissoes">Out</th>
                                        <th class="text-center meses_demissoes">Nov</th>
                                        <th class="text-center meses_demissoes">Dez</th>
                                        <th>Total</th>
                                    </tr>
                                    <tr class="active">
                                        <th>Total</th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                        <th class="text-center total_demissoes"></th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>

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

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Relatários de Gestão - Gestão de Pessoal';
    });
</script>

<script>

    let save_method;
    let table_quadro_colaboradores, table_requisicoes_pessoal, table_turnover, table_afastamentos,
        table_faltas_atrasos, table_periodo_experiencia, table_exame_periodico, table_treinamentos,
        table_admissoes, table_demissoes_desligamentos;

    let quadro_atual = false;
    let turnover_atual = false;
    let afastamentos_atual = false;
    let falta_atraso_atual = false;
    let experiencia_atual = false;
    let exame_periodico_atual = false;
    let treinamentos_atual = false;
    let admissoes_atual = false;
    let demissoes_atual = false;

    $('#ano').mask('0000');

    $(document).ready(function () {

        table_quadro_colaboradores = $('#table_quadro_colaboradores').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'info': false,
            'paging': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_colaboradores') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.quadro_atual = quadro_atual === true ? 1 : 0;
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_quadro_colaboradores.columns(index + 1).header(2)).html(value).removeClass('info text-info success text-success');
                    });
                    var coluna = $(table_quadro_colaboradores.columns(parseInt($('#mes').val())).header(2));
                    if (quadro_atual) {
                        coluna.addClass('info text-info');
                    } else {
                        coluna.addClass('success text-success');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === col) {
                            if (quadro_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': 'total_quadro_colaboradores'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_requisicoes_pessoal = $('#table_requisicoes_pessoal').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'info': false,
            'paging': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_requisicoes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_requisicoes_pessoal.columns(index).footer()).html(value);
                    });

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'width': '8%',
                    'targets': [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 16, 16, 17, 18, 19, 20, 21, 22, 23, 24]
                }
            ]
        });

        table_turnover = $('#table_turnover').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'info': false,
            'paging': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_turnover') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.turnover_atual = turnover_atual === true ? 1 : 0;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if ([1, 2, 3, 4, 5, 6].indexOf(row) >= 0) {
                            $(td).addClass('active');
                        }
                    },
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        // if ([0, 6, 7, 8, 9].indexOf(row) >= 0) {
                        //     $(td).addClass('success text-success').css({
                        //         'cursor': 'pointer',
                        //         'vertical-align': 'middle'
                        //     }).on('click', function () {
                        //         editTurnover(col, table_turnover.context[0].json.ano);
                        //     });
                        // }
                        if (parseInt($('#mes').val()) === col) {
                            if (turnover_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if ([1, 2, 3, 4, 5, 6].indexOf(row) >= 0) {
                            $(td).addClass('active');
                        }
                        if (rowData[col] !== null) {
                            if ([1, 2, 3, 4, 5, 6].indexOf(row) >= 0) {
                                $(td).html('<strong>' + rowData[col] + '%</strong>');
                            } else {
                                $(td).html('<strong>' + rowData[col] + '</strong>');
                            }
                        }
                    },
                    'className': 'text-center',
                    'targets': 'meses_turnover'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if ([1, 2, 3, 4, 5, 6].indexOf(row) >= 0) {
                            $(td).addClass('active');
                        }
                        if (rowData[col] !== null) {
                            if ([1, 2, 3, 4, 5].indexOf(row) >= 0) {
                                $(td).html('<strong>' + rowData[col] + '%</strong>');
                            } else {
                                $(td).html('<strong>' + rowData[col] + '</strong>');
                            }
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_afastamentos = $('#table_afastamentos').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'info': false,
            'paging': true,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_afastamentos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.afastamentos_atual = afastamentos_atual === true ? 1 : 0;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if ([1, 2, 3, 4, 5].indexOf(row) >= 0) {
                            $(td).addClass('active');
                        }
                    },
                    'className': 'text-nowrap',
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        // if ([7, 8, 9, 10].indexOf(row) >= 0) {
                        //     $(td).addClass('success text-success').css({
                        //         'cursor': 'pointer',
                        //         'vertical-align': 'middle'
                        //     }).on('click', function () {
                        //         editAfastamentos(col, table_afastamentos.context[0].json.ano);
                        //     });
                        // }
                        if ([1, 2, 3, 4, 5].indexOf(row) >= 0) {
                            $(td).addClass('active');
                        }
                        if (parseInt($('#mes').val()) === col) {
                            if (afastamentos_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            if ([1, 2, 3, 4, 5].indexOf(row) >= 0) {
                                $(td).html('<strong>' + rowData[col] + '%</strong>');
                            } else {
                                $(td).html('<strong>' + rowData[col] + '</strong>');
                            }
                        }
                    },
                    'className': 'text-center',
                    'targets': 'meses_afastamentos'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if ([1, 2, 3, 4, 5].indexOf(row) >= 0) {
                            $(td).addClass('active');
                        }
                        if (rowData[col] !== null) {
                            if ([1, 2, 3, 4, 5].indexOf(row) >= 0) {
                                $(td).html('<strong>' + rowData[col] + '%</strong>');
                            } else {
                                $(td).html('<strong>' + rowData[col] + '</strong>');
                            }
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_faltas_atrasos = $('#table_faltas_atrasos').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_faltas_atrasos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.falta_atraso_atual = falta_atraso_atual === true ? 1 : 0;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === ((col + 1) / 2)) {
                            $(td).addClass('success text-success');
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'targets': 'meses_faltas'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === (col / 2)) {
                            $(td).addClass('success text-success');
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'targets': 'meses_atrasos'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'orderable': false,
                    'targets': [-1, -2]
                }
            ]
        });

        table_periodo_experiencia = $('#table_periodo_experiencia').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_periodo_experiencia') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.experiencia_atual = experiencia_atual === true ? 1 : 0;
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_periodo_experiencia.columns(index + 1).header(2)).html(value).removeClass('info text-info success text-success');
                    });
                    var coluna = $(table_periodo_experiencia.columns(parseInt($('#mes').val())).header(2));
                    if (experiencia_atual) {
                        coluna.addClass('info text-info');
                    } else {
                        coluna.addClass('success text-success');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === col) {
                            if (experiencia_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': 'total_periodo_experiencia'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_exame_periodico = $('#table_exame_periodico').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_exame_periodico') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.exame_periodico_atual = exame_periodico_atual === true ? 1 : 0;
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_exame_periodico.columns(index + 1).header(2)).html(value).removeClass('info text-info success text-success');
                    });
                    var coluna = $(table_exame_periodico.columns(parseInt($('#mes').val())).header(2));
                    if (exame_periodico_atual) {
                        coluna.addClass('info text-info');
                    } else {
                        coluna.addClass('success text-success');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === col) {
                            if (exame_periodico_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': 'total_exame_periodico'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_treinamentos = $('#table_treinamentos').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_treinamentos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.treinamentos_atual = treinamentos_atual === true ? 1 : 0;
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_treinamentos.columns(index + 1).header(2)).html(value).removeClass('info text-info success text-success');
                    });
                    var coluna = $(table_treinamentos.columns(parseInt($('#mes').val())).header(2));
                    if (treinamentos_atual) {
                        coluna.addClass('info text-info');
                    } else {
                        coluna.addClass('success text-success');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === col) {
                            if (treinamentos_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': 'total_treinamentos'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_admissoes = $('#table_admissoes').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_admissoes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.admissoes_atual = admissoes_atual === true ? 1 : 0;
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_admissoes.columns(index + 1).header(2)).html(value).removeClass('info text-info success text-success');
                    });
                    var coluna = $(table_admissoes.columns(parseInt($('#mes').val())).header(2));
                    if (admissoes_atual) {
                        coluna.addClass('info text-info');
                    } else {
                        coluna.addClass('success text-success');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === col) {
                            if (admissoes_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': 'total_admissoes'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        table_demissoes_desligamentos = $('#table_demissoes_desligamentos').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': -1,
            'searching': false,
            'ordering': false,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('gestao_de_pessoal/ajax_list_demissoes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('.filtro').serialize();
                    d.demissoes_atual = demissoes_atual === true ? 1 : 0;
                    return d;
                },
                'dataSrc': function (json) {
                    $.each(json.total, function (index, value) {
                        $(table_demissoes_desligamentos.columns(index + 1).header(2)).html(value).removeClass('info text-info success text-success');
                    });
                    var coluna = $(table_demissoes_desligamentos.columns(parseInt($('#mes').val())).header(2));
                    if (demissoes_atual) {
                        coluna.addClass('info text-info');
                    } else {
                        coluna.addClass('success text-success');
                    }

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (parseInt($('#mes').val()) === col) {
                            if (demissoes_atual) {
                                $(td).addClass('info text-info');
                            } else {
                                $(td).addClass('success text-success');
                            }
                        }
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': 'total_demissoes'
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[col] !== null) {
                            $(td).html('<strong>' + rowData[col] + '</strong>');
                        }
                    },
                    'className': 'text-center',
                    'targets': [-1]
                }
            ]
        });

        $('#transferencia_rp').trigger('change');

        setPdfAtributes();
    });

    // -------------------------------------------------------------------------

    // Ajusta a largura das colunas dos tabelas do tipo DataTables em uma aba
    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });

    $('#transferencia_rp').on('change', function () {
        var column1 = table_requisicoes_pessoal.column(3);
        var column2 = table_requisicoes_pessoal.column(4);
        var column3 = table_requisicoes_pessoal.column(11);
        var column4 = table_requisicoes_pessoal.column(12);

        column1.visible(!column1.visible());
        column2.visible(!column2.visible());
        column3.visible(!column3.visible());
        column4.visible(!column4.visible());
    });

    $('#mes').on('change', function () {
        $('#ler_quadro').prop('disabled', this.value.length === 0);
        $('#ler_turnover').prop('disabled', this.value.length === 0);
        $('#ler_afastamentos').prop('disabled', this.value.length === 0);
        $('#ler_faltas_atrasos').prop('disabled', this.value.length === 0);
        $('#ler_experiencia').prop('disabled', this.value.length === 0);
        $('#ler_exame_periodico').prop('disabled', this.value.length === 0);
        $('#ler_treinamentos').prop('disabled', this.value.length === 0);
        $('#ler_admissoes').prop('disabled', this.value.length === 0);
        $('#ler_demissoes').prop('disabled', this.value.length === 0);
        lerEstruturaAtual();
        lerTurnover();
        lerAfastamentos();
        lerFaltasAtrasos();
        lerExperiencia();
        lerExamePeriodico();
        lerTreinamentos();
        lerAdmissoes();
        lerDemissoes();
    });

    // -------------------------------------------------------------------------

    function reloadTable() {
        lerEstruturaAtual();
        lerRequisicoes();
        lerFaltasAtrasos();
        lerTurnover();
        lerAfastamentos();
        lerExperiencia();
        lerExamePeriodico();
        lerTreinamentos();
        lerAdmissoes();
        lerDemissoes();
        setPdfAtributes();
    }


    function lerRequisicoes() {
        table_requisicoes_pessoal.ajax.reload(null, false);
    }


    function lerEstruturaAtual() {
        quadro_atual = false;
        $('#salvar_estrutura').prop('disabled', true);
        table_quadro_colaboradores.ajax.reload(null, false);
    }


    function lerQuadroAtual() {
        quadro_atual = true;
        $('#salvar_estrutura').prop('disabled', false);
        table_quadro_colaboradores.ajax.reload(null, false);
    }


    function lerFaltasAtrasos() {
        falta_atraso_atual = false;
        $('#salvar_faltas_atrasos').prop('disabled', true);
        table_faltas_atrasos.ajax.reload(null, false);
    }


    function lerFaltasAtrasosAtual() {
        falta_atraso_atual = true;
        $('#salvar_faltas_atrasos').prop('disabled', false);
        table_faltas_atrasos.ajax.reload(null, false);
    }


    function lerTurnover() {
        turnover_atual = false;
        $('#salvar_turnover').prop('disabled', true);
        table_turnover.ajax.reload(null, false);
    }


    function lerTurnoverAtual() {
        turnover_atual = true;
        $('#salvar_turnover').prop('disabled', false);
        table_turnover.ajax.reload(null, false);
    }


    function lerAfastamentos() {
        afastamentos_atual = false;
        $('#salvar_afastamentos').prop('disabled', true);
        table_afastamentos.ajax.reload(null, false);
    }


    function lerAfastamentosAtual() {
        afastamentos_atual = true;
        $('#salvar_afastamentos').prop('disabled', false);
        table_afastamentos.ajax.reload(null, false);
    }


    function lerExperiencia() {
        experiencia_atual = false;
        $('#salvar_experiencia').prop('disabled', true);
        table_periodo_experiencia.ajax.reload(null, false);
    }


    function lerExperienciaAtual() {
        experiencia_atual = true;
        $('#salvar_experiencia').prop('disabled', false);
        table_periodo_experiencia.ajax.reload(null, false);
    }


    function lerExamePeriodico() {
        exame_periodico_atual = false;
        $('#salvar_exame_periodico').prop('disabled', true);
        table_exame_periodico.ajax.reload(null, false);
    }


    function lerExamePeriodicoAtual() {
        exame_periodico_atual = true;
        $('#salvar_exame_periodico').prop('disabled', false);
        table_exame_periodico.ajax.reload(null, false);
    }


    function lerTreinamentos() {
        treinamentos_atual = false;
        $('#salvar_treinamentos').prop('disabled', true);
        table_treinamentos.ajax.reload(null, false);
    }


    function lerTreinamentosAtual() {
        treinamentos_atual = true;
        $('#salvar_treinamentos').prop('disabled', false);
        table_treinamentos.ajax.reload(null, false);
    }


    function lerAdmissoes() {
        admissoes_atual = false;
        $('#salvar_admissoes').prop('disabled', true);
        table_admissoes.ajax.reload(null, false);
    }


    function lerAdmissoesAtual() {
        admissoes_atual = true;
        $('#salvar_admissoes').prop('disabled', false);
        table_admissoes.ajax.reload(null, false);
    }


    function lerDemissoes() {
        demissoes_atual = false;
        $('#salvar_demissoes').prop('disabled', true);
        table_demissoes_desligamentos.ajax.reload(null, false);
    }


    function lerDemissoesAtual() {
        demissoes_atual = true;
        $('#salvar_demissoes').prop('disabled', false);
        table_demissoes_desligamentos.ajax.reload(null, false);
    }


    function editQuadroColaboradores(id_depto, mes, ano) {
        $('#form_quadro_colaboradores')[0].reset();
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/ajax_edit_estruturas') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_depto': id_depto,
                'mes': mes,
                'ano': ano
            },
            'success': function (json) {
                $('#quadro_colaboradores_indicador').text(json.depto);
                $('#quadro_colaboradores_mes_ano').text(('0' + mes).slice(-2) + '/' + ano);

                $.each(json, function (key, value) {
                    $('#form_quadro_colaboradores [name="' + key + '"]').val(value);
                });

                save_method = (json.id !== null ? 'update' : 'add');
                $('#modal_quadro_colaboradores').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editTurnover(mes, ano) {
        $('#form_turnover')[0].reset();
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/ajax_edit') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mes': mes,
                'ano': ano
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#form_turnover [name="' + key + '"]').val(value);
                });
                $('#modal_turnover').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editAfastamentos(mes, ano) {
        $('#form_afastamentos')[0].reset();
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/ajax_edit') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mes': mes,
                'ano': ano
            },
            'success': function (json) {
                $('#afastamentos_mes_ano').text(('0' + mes).slice(-2) + '/' + ano);
                $.each(json, function (key, value) {
                    $('#form_afastamentos [name="' + key + '"]').val(value);
                });
                $('#modal_afastamentos').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function importarAfastamentos() {
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/ajax_importar_afastamentos') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mes': $('#form_afastamentos [name="mes"]').val(),
                'ano': $('#form_afastamentos [name="ano"]').val()
            },
            'success': function (json) {
                $.each(json, function (key, value) {
                    $('#form_afastamentos [name="' + key + '"]').val(value);
                });
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function salvarEstruturas() {
        $('#salvar_estrutura').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': '<?= site_url('gestao_de_pessoal/salvar_estruturas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_estrutura').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_estrutura').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarTurnover() {
        $('#salvar_turnover').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_turnover') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_turnover').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_turnover').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarAfastamentos() {
        $('#salvar_afastamentos').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_afastamentos') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_afastamentos').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_afastamentos').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarExperiencia() {
        $('#salvar_experiencia').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_periodo_experiencia') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_experiencia').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_experiencia').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarExamePeriodico() {
        $('#salvar_exame_periodico').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_exame_periodico') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_exame_periodico').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_exame_periodico').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarTreinamentos() {
        $('#salvar_treinamentos').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_treinamentos') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_treinamentos').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_treinamentos').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarAdmissoes() {
        $('#salvar_admissoes').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_admissoes') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_admissoes').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_admissoes').text('Salvar').prop('disabled', false);
            }
        });
    }


    function salvarDemissoes() {
        $('#salvar_demissoes').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/salvar_demissoes') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#salvar_demissoes').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#salvar_demissoes').text('Salvar').prop('disabled', false);
            }
        });
    }


    function saveQuadroColaboradores() {
        $('#btnSaveQuadroColaboradores').text('Salvando...').prop('disabled', true);

        let url = '<?= site_url('gestao_de_pessoal/ajax_add_estruturas') ?>';
        if (save_method === 'update') {
            url = '<?= site_url('gestao_de_pessoal/ajax_save_estruturas') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_quadro_colaboradores').serialize(),
            'success': function (json) {
                if (json.status) {
                    $('#modal_quadro_colaboradores').modal('hide');
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#btnSaveQuadroColaboradores').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#btnSaveQuadroColaboradores').text('Salvar').prop('disabled', false);
            }
        });
    }


    function saveTurnover() {
        $('#btnSaveTurnover').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/ajax_save') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_turnover').serialize(),
            'success': function (json) {
                if (json.status) {
                    $('#modal_turnover').modal('hide');
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#btnSaveTurnover').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#btnSaveTurnover').text('Salvar').prop('disabled', false);
            }
        });
    }


    function saveAfastamentos() {
        $('#btnSaveAfastamentos').text('Salvando...').prop('disabled', true);
        $.ajax({
            'url': "<?= site_url('gestao_de_pessoal/ajax_save') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_afastamentos').serialize(),
            'success': function (json) {
                if (json.status) {
                    $('#modal_afastamentos').modal('hide');
                    reloadTable();
                } else {
                    alert('Error get data from ajax');
                }
                $('#btnSaveAfastamentos').text('Salvar').prop('disabled', false);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
                $('#btnSaveAfastamentos').text('Salvar').prop('disabled', false);
            }
        });
    }


    function limparEstruturas() {
        if (confirm('Deseja limpar o Quadro de Colaboradores no mês em destaque?')) {
            $('#limpar_estrutura').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_estruturas') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_estrutura').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_estrutura').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparTurnover() {
        if (confirm('Deseja limpar a Movimentação de Pessoal no mês em destaque?')) {
            $('#limpar_turnover').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_turnover') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_turnover').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_turnover').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparAfastamentos() {
        if (confirm('Deseja limpar o Quadro de Afastados no mês em destaque?')) {
            $('#limpar_afastamentos').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_afastamentos') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_afastamentos').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_afastamentos').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparExperiencia() {
        if (confirm('Deseja limpar o Quadro de Período de Experiência no mês em destaque?')) {
            $('#limpar_experiencia').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_periodo_experiencia') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_experiencia').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_experiencia').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparExamePeriodico() {
        if (confirm('Deseja limpar o Quadro de Exame Periódico no mês em destaque?')) {
            $('#limpar_exame_periodico').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_exame_periodico') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_exame_periodico').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_exame_periodico').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparTreinamentos() {
        if (confirm('Deseja limpar o Quadro de Treinamentos no mês em destaque?')) {
            $('#limpar_treinamentos').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_treinamentos') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_treinamentos').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_treinamentos').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparAdmissoes() {
        if (confirm('Deseja limpar o Quadro de Admissões no mês em destaque?')) {
            $('#limpar_admissoes').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_admissoes') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_admissoes').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_admissoes').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function limparDemissoes() {
        if (confirm('Deseja limpar o Quadro de Demissões no mês em destaque?')) {
            $('#limpar_demissoes').text('Limpando...').prop('disabled', true);

            $.ajax({
                'url': '<?= site_url('gestao_de_pessoal/limpar_demissoes') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('.filtro').serialize(),
                'success': function (json) {
                    if (json.status) {
                        reloadTable();
                    } else {
                        alert('Error get data from ajax');
                    }
                    $('#limpar_demissoes').text('Limpar').prop('disabled', false);
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error get data from ajax');
                    $('#limpar_demissoes').text('Limpar').prop('disabled', false);
                }
            });
        }
    }


    function setPdfAtributes() {
        let search = '';
        let q = [];

        $('.filtro').each(function (i, v) {
            if (v.value.length > 0) {
                q[i] = v.name + "=" + v.value;
            }
        });

        q = q.filter(function (v) {
            return v.length > 0;
        });
        if (q.length > 0) {
            search = '/q?' + q.join('&');
        }

        $('#pdf').prop('href', "<?= site_url('gestao_de_pessoal/relatorio/'); ?>" + search);
    }

</script>

<?php require_once 'end_html.php'; ?>
