<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    #table_processing,
    #table_funcionarios_processing,
    #table_cuidadores_processing,
    #table_controle_materiais_processing,
    #table_colaboradores_processing {
        position: fixed;
        font-weight: bold;
        left: 56%;
        color: #c9302c;
        font-size: 16px;
    }

    #mes_ano {
        text-transform: capitalize;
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

    .date-width {
        padding-right: 3px !important;
        padding-left: 3px !important;
        text-align: center;
        vertical-align: middle !important;
        white-space: normal;
    }

    .evento, .desconto_mes, .total_horas_mes {
        border-radius: 1px;
        border-width: 2px !important;
        border-style: outset solid solid outset !important;
    }

    .DTFC_RightWrapper {
        display: none;
    }

    .table_apontamento > tbody > tr > td {
        background-color: #fff;
    }

    .table_apontamento > tbody > tr > td:hover {
        background-color: #e8e8e8;
    }

    .table_apontamento > tbody > tr > td.colaborador-success,
    .table_apontamento > tbody > tr > td.date-width-success {
        color: #fff;
        background-color: #5cb85c !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-success:hover,
    .table_apontamento > tbody > tr > td.date-width-success:hover {
        background-color: #47a447 !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-primary,
    .table_apontamento > tbody > tr > td.date-width-primary {
        color: #fff;
        background-color: #337ab7 !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-primary:hover,
    .table_apontamento > tbody > tr > td.date-width-primary:hover {
        background-color: #23527c;
    }

    .table_apontamento > tbody > tr > td.colaborador-info,
    .table_apontamento > tbody > tr > td.date-width-info {
        color: #fff;
        background-color: #5bc0de !important;
    }

    .table_apontamento > tbody > tr > td.colaborador-info:hover,
    .table_apontamento > tbody > tr > td.date-width-info:hover {
        background-color: #23527c;
    }

    .table_apontamento > tbody > tr > td.date-width-warning {
        /*color: #fff;*/
        background-color: #f0ad4e !important;
    }

    .table_apontamento > tbody > tr > td.date-width-warning:hover {
        background-color: #ed9c28 !important;
    }

    .table_apontamento > tbody > tr > td.date-width-danger {
        color: #fff;
        background-color: #d9534f !important;
    }

    .table_apontamento > tbody > tr > td.date-width-danger:hover {
        background-color: #d2322d !important;
    }

    #insumos .table tr td:first-child, insumos .table tr td:last-child {
        width: 50%;
    }


</style>
<!--main content start-->
<section id="main-content" class="merge-left">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Validação de medição</li>
                </ol>

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= ucfirst($nomeMes) . ' ' . date('Y') . $nomeSemestre ?></span>
                        <div style="float:right; margin-top: -0.5%;">
                            <button id="mes_anterior" title="Mês anterior" class="btn btn-info btn-sm"
                                    onclick="mesAnterior()">
                                <i class="glyphicon glyphicon-arrow-left"></i> <span class="hidden-xs hidden-sm">Mês anterior</span>
                            </button>
                            <button title="Mês seguinte" id="mes_seguinte" class="btn btn-info btn-sm"
                                    onclick="mesSeguinte()">
                                <span class="hidden-xs hidden-sm">Mês seguinte</span> <i
                                        class="glyphicon glyphicon-arrow-right"></i>
                            </button>
                        </div>
                    </div>
                    <div class="panel-body">

                        <form action="#" id="form" class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="mes_referencia" value="">
                            <input type="hidden" name="possui_arquivo_medicao" value="">

                            <div class="row">
                                <div class="col col-sm-6">
                                    <label>Cliente</label>
                                    <?= form_dropdown('', $diretorias, '', 'id="diretorias" class="form-control" onchange="atualizarFiltro();"') ?>
                                </div>
                                <div class="col col-sm-6">
                                    <label>Escola</label>
                                    <?= form_dropdown('', $escolas, '', 'id="escolas" class="form-control" onchange="atualizarFiltro();"') ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col col-sm-6">
                                    <label>Colaborador(a)</label>
                                    <?= form_dropdown('id_alocado', ['' => 'selecione...'], '', 'id="colaboradores" class="form-control" onchange="atualizarFiltro();"') ?>
                                </div>
                                <div class="col col-sm-6">
                                    <label>Nome validador</label>
                                    <input type="text" name="nome_aprovador_escola" class="form-control" value="">
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col col-sm-3">
                                    <div class="row">
                                        <div class="col col-sm-12">
                                            <label>Status medição</label>
                                            <?= form_dropdown('status_aprovacao_escola', $statusAprovacao, '', 'class="form-control"') ?>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col col-sm-12">
                                            <label>Data/horário validação</label>
                                            <input type="text" name="data_hora_aprovacao_escola"
                                                   class="form-control text-center datetime"
                                                   placeholder="dd/mm/aaaa hh:mm" value="">
                                        </div>
                                    </div>
                                </div>
                                <div class="col col-sm-5">
                                    <label>Observações para ajustes na medição (quando houver)</label>
                                    <textarea name="observacoes_escola" class="form-control" rows="3"></textarea>
                                </div>
                                <div class="col col-sm-4">
                                    <!--<div class="row">
                                        <div class="col col-sm-12">
                                            <label>Opções de assinatura de medição</label>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="tipo_arquivo" value="P"
                                                           onchange="selecionarTipoArquivo(this);" checked>
                                                    Imprimir, assinar, carregar medição assinada
                                                </label>
                                            </div>
                                            <div class="radio">
                                                <label>
                                                    <input type="radio" name="tipo_arquivo" value="I"
                                                           onchange="selecionarTipoArquivo(this);"> Carregar
                                                    assinatura
                                                </label>
                                            </div>
                                        </div>
                                    </div>-->
                                    <div class="row">
                                        <div class="col col-sm-12 text-right">
                                            <br>
                                            <button type="button" class="btn btn-success" id="btnSave" disabled
                                                    onclick="salvarStatusAprovacao()">
                                                Salvar medição
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </form>

                        <br>

                        <div class="row">
                            <div class="col col-sm-12 text-right">
                                <button type="button" class="btn btn-info btn-sm" id="btnImprimirMedicaoAssinatura"
                                        onclick="imprimirMedicaoParaAssinatura();" disabled>1 - Imprimir medição para
                                    assinatura
                                </button>
                                <button type="button" class="btn btn-info btn-sm" id="btnModalArquivoMedicao"
                                        onclick="editArquivoMedicao();" disabled>2 - Carregar medição assinada
                                </button>
                                <button type="button" class="btn btn-info btn-sm"
                                        id="btnModalVisualizacaoArquivoMedicao"
                                        onclick="visualizarArquivoMedicao();" disabled>3 - Visualizar medição assinada
                                </button>
                                <button type="button" class="btn btn-danger btn-sm" id="btnLimparArquivos"
                                        onclick="limparArquivos();" disabled><i
                                            class="fa fa-times"></i> Limpar arquivo
                                </button>
                            </div>
                        </div>

                        <hr>

                        <p id="relatorio"></p>

                    </div>
                </div>
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_visualizacao_arquivo_medicao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="modal-title"></h3>
                        <button type="button" class="btn btn-default" style="float: right;" data-dismiss="modal">
                            Fechar
                        </button>
                    </div>
                    <div class="modal-body form">
                        <div class='embed-responsive' style='padding-bottom:150%'>
                            <object id="visualizacao_arquivo_medicao" data="" type="application/pdf" width="100%"
                                    height="auto"></object>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_arquivo_medicao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Carregar medição assinada</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form enctype="multipart/form-data" action="#" id="form_arquivo_medicao" class="form-horizontal"
                              autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Arquivo .pdf</label>
                                    <div class="col-md-9">
                                        <div id="arquivo_medicao" class="fileinput fileinput-new input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" name="arquivo_medicao" accept=".pdf"/>
                                            </div>
                                            <a href="#" class="input-group-addon btn btn-default fileinput-exists"
                                               data-dismiss="fileinput">Remover</a>
                                        </div>
                                        <span id="nome_arquivo_medicao" class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveArquivoMedicao" onclick="saveArquivoMedicao()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_assinatura_digital" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Carregar assinatura para aprovação de medição</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form enctype="multipart/form-data" action="#" id="form_assinatura_digital"
                              class="form-horizontal" autocomplete="off">
                            <input type="hidden" name="id" value="">
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Imagem</label>
                                    <div class="col-md-9">
                                        <div id="assinatura_digital" class="fileinput fileinput-new input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" name="assinatura_digital" accept="image/*"/>
                                            </div>
                                            <a href="#" class="input-group-addon btn btn-default fileinput-exists"
                                               data-dismiss="fileinput">Remover</a>
                                        </div>
                                        <span id="nome_assinatura_digital" class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAssinaturaDigital" onclick="saveAssinaturaDigital()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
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
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css") ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css") ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão Operacional EI';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js") ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.fixedColumns.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/extensions/dataTables.rowGroup.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js") ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>
<script src="<?= base_url('assets/js/moment-with-locales.min.js') ?>"></script>

<script>

    var tabs = 3;
    var tabs_max = 3;

    var data_mes_atual = moment('<?= $mes ?>', 'MM').locale('pt-br');
    var semestre = (data_mes_atual.month() + 1) > 6 ? 2 : 1;

    $('.datetime').mask('00/00/0000 00:00');

    $('#form [name="status_aprovacao_escola"]').on('change', function () {
        let status = this.value;
        if ((['2', '3', '4']).includes(status)) {
            if (status === '4') {
                $('#form [name="nome_aprovador_escola"]').val('<?= $this->session->userdata('nome') ?>');
                $('#form [name="data_hora_aprovacao_escola"]').val(moment().format('DD/MM/YYYY HH:mm'));
            }
            atualizarFiltro(true);
        } else {
            $('#relatorio').html('');
        }
    });


    function mesAnterior() {
        $('#mes_ano').append('&ensp;(Processando - Aguarde...)');
        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();
        if (data_mes_atual.month() === 6 && semestre === 2) {
            semestre = 1;
        } else {
            data_mes_atual.subtract(1, 'month');
        }
        let nomeSemestre = ''
        if (data_mes_atual.month() === 6) {
            nomeSemestre = ' - ' + semestre + '&ordm; semestre';
        }
        $('#mes_ano').html(data_mes_atual.format('MMMM/YYYY') + nomeSemestre);
        $('#mes_anterior, #mes_seguinte').prop('disabled', false);
        atualizarFiltro();
    }


    function mesSeguinte() {
        if ($('#mes_seguinte').hasClass('disabled')) {
            return false;
        }
        $('#mes_ano').append('&ensp;(Processando - Aguarde...)');
        $('#mes_anterior, #mes_seguinte').prop('disabled', true).hover();
        if (data_mes_atual.month() === 6 && semestre === 1) {
            semestre = 2;
        } else {
            data_mes_atual.add(1, 'month');
        }
        let nomeSemestre = ''
        if (data_mes_atual.month() === 6) {
            nomeSemestre = ' - ' + semestre + '&ordm; semestre';
        }
        $('#mes_ano').html(data_mes_atual.format('MMMM/YYYY') + nomeSemestre);
        $('#mes_anterior, #mes_seguinte').prop('disabled', false);
        atualizarFiltro();
    }


    function selecionarTipoArquivo(elem) {
        // if (elem.value === 'I') {
        //     $('#btnModalVisualizacaoArquivoMedicao, #btnModalArquivoMedicao').hide();
        //     $('#btnModalAssinaturaDigital').show().prop('disabled', $('#form [name="id"]').val().length === 0);
        // } else {
        //     $('#btnModalAssinaturaDigital').hide();
        // $('#btnModalVisualizacaoArquivoMedicao').show().prop('disabled', $('#form [name="possui_arquivo_medicao"]').val() === 'false');
        // $('#btnModalArquivoMedicao').show().prop('disabled', $('#form [name="id"]').val().length === 0);
        // }
    }


    function atualizarFiltro(status = false) {
        let diretoria = $('#diretorias').val();
        let escola = $('#escolas').val();
        let colaboradores = $('#colaboradores').val();
        let data = {
            'id_alocado': colaboradores,
            'id_diretoria': diretoria,
            'id_escola': escola,
            'mes': data_mes_atual.month() + 1,
            'semestre': semestre,
            'ano': data_mes_atual.year()
        };
        if (status) {
            data.status_aprovacao_escola = $('#form [name="status_aprovacao_escola"]').val();
        }
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'beforeSend': function () {
                $('#form')[0].reset();
                $('#diretorias').val(diretoria);
                $('#escolas').val(escola);
                $('#colaboradores').val(colaboradores);
                $('#form [type="hidden"]').val('');
                $('#form [name="mes_referencia"]').val(data_mes_atual.format('MM'));
                $('#colaboradores, #diretorias, #escolas, #form [name="status_aprovacao_escola"]').prop('disabled', true);
            },
            'success': function (json) {
                $('#escolas').html($(json.escolas).html());
                $('#colaboradores').html($(json.alocados).html());
                $.each(json.aprovacao, function (key, value) {
                    if ($('#form [name="' + key + '"]').is(':radio') === false) {
                        $('#form [name="' + key + '"]').val(value);
                    } else {
                        $('#form [name="' + key + '"][value="' + value + '"]').prop('checked', true);
                    }
                });
                if (json.possui_arquivo_medicao === true) {
                    $('#relatorio').html('<div class="embed-responsive" style="padding-bottom:150%">' +
                        '<object data="' + json.arquivo_medicao + '" type="application/pdf" width="100%" height="auto"></object>' +
                        '</div>');
                } else if (json.medicao_liberada_mes === null) {
                    $('#relatorio').html('<h4 class="text-danger"><strong>Medição bloqueada para este mês</strong></h4>');
                } else {
                    $('#relatorio').html(json.relatorio);
                }
                $('#form [name="possui_arquivo_medicao"]').val(json.possui_arquivo_medicao);
                $('#form [name="tipo_arquivo"]:checked').trigger('change');
                $('#btnSave').prop('disabled', $('#form [name="id"]').val().length === 0);
                $('#btnImprimirMedicaoAssinatura, #btnModalArquivoMedicao, #btnModalVisualizacaoArquivoMedicao').prop('disabled', json.medicao_liberada_mes === null && json.possui_arquivo_medicao === false);
                $('#btnLimparArquivos').prop('disabled', json.possui_arquivos === false);
            },
            'complete': function (json) {
                $('#colaboradores, #diretorias, #escolas, #form [name="status_aprovacao_escola"]').prop('disabled', false);
            }
        });
    }


    function salvarStatusAprovacao() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/salvar_status_aprovacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form').serialize(),
            'beforeSend': function () {
                $('#btnSave, #btnModalVisualizacaoArquivoMedicao, #btnModalArquivoMedicao, #btnModalAssinaturaDigital, #btnLimparArquivos').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.msg) {
                    alert(json.msg)
                }
            },
            'complete': function () {
                $('#btnSave, #btnModalVisualizacaoArquivoMedicao,#btnModalArquivoMedicao, #btnModalAssinaturaDigital, #btnLimparArquivos').prop('disabled', false);
                $('#form [name="tipo_arquivo"]:checked').trigger('change');
            }
        });
    }


    function visualizarArquivoMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/visualizar_arquivo_medicao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': $('#form [name="id"]').val()},
            'beforeSend': function () {
                $('#form_arquivo_medicao')[0].reset();
                $('#form_arquivo_medicao [name="id"]').val('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_arquivo_medicao [name="id"]').val(json.id);
                $('#visualizacao_arquivo_medicao').prop('data', json.arquivo_medicao);
                $('#modal_visualizacao_arquivo_medicao .modal-title').html(json.nome_arquivo_medicao);
                $('#modal_visualizacao_arquivo_medicao').modal('show');
            }
        });
    }


    function editArquivoMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/editar_arquivo_medicao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': $('#form [name="id"]').val()},
            'beforeSend': function () {
                $('#form_arquivo_medicao')[0].reset();
                $('#form_arquivo_medicao [name="id"]').val('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }
                $('#form_arquivo_medicao [name="id"]').val(json.id);
                if (json.arquivo_medicao) {
                    $('#arquivo_medicao').removeClass('fileinput-new').addClass('fileinput-exists')
                        .fileinput({'name': 'arquivo_medicao'}).find('[type="hidden"]').val(json.arquivo_medicao);
                    $('#arquivo_medicao .fileinput-filename').html(json.arquivo_medicao);
                } else {
                    $('#arquivo_medicao').removeClass('fileinput-exists').addClass('fileinput-new')
                        .fileinput({'name': 'arquivo_medicao'}).find('[type="hidden"]').val('');
                    $('#arquivo_medicao .fileinput-filename').html('');
                }
                $('#modal_arquivo_medicao').modal('show');
            }
        });
    }


    function editAssinaturaDigital() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/editar_assinatura_digital') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': $('#form [name="id"]').val()},
            'beforeSend': function () {
                $('#form_assinatura_digital')[0].reset();
            },
            'success': function (json) {
                $('#form_assinatura_digital [name="id"]').val(json.id);
                if (json.assinatura_digital) {
                    $('#assinatura_digital').removeClass('fileinput-new').addClass('fileinput-exists')
                        .fileinput({'name': 'assinatura_digital'}).find('[type="hidden"]').val(json.assinatura_digital);
                    $('#assinatura_digital .fileinput-filename').html(json.assinatura_digital);
                } else {
                    $('#assinatura_digital').removeClass('fileinput-exists').addClass('fileinput-new')
                        .fileinput({'name': 'assinatura_digital'}).find('[type="hidden"]').val('');
                    $('#assinatura_digital .fileinput-filename').html('');
                }
                $('#modal_assinatura_digital').modal('show');
            }
        });
    }


    function saveArquivoMedicao() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/upload_arquivo_medicao') ?>',
            'type': 'POST',
            'data': new FormData($('#form_arquivo_medicao')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveArquivoMedicao').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form [name="possui_arquivo_medicao"]').val('true');
                    $('#form [name="tipo_arquivo"]:checked').trigger('change');
                    $('#modal_arquivo_medicao').modal('hide');
                }
            },
            'complete': function () {
                $('btnSaveArquivoMedicao').text('Salvar').prop('disabled', false);
                $('#form [name="tipo_arquivo"]:checked').trigger('change');
            }
        });
    }


    function saveAssinaturaDigital() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/upload_assinatura_digital') ?>',
            'type': 'POST',
            'data': new FormData($('#form_assinatura_digital')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSaveAssinaturaDigital').text('Salvando...').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#relatorio').html(json.relatorio);
                    $('#modal_assinatura_digital').modal('hide');
                }
            },
            'complete': function () {
                $('btnSaveAssinaturaDigital').text('Salvar').prop('disabled', false);
                $('#form [name="tipo_arquivo"]:checked').trigger('change');
            }
        });
    }


    function limparArquivos() {
        if (confirm('Deseja limpar os arquivos de medição assinada e assinatura digital?')) {
            $.ajax({
                'url': '<?= site_url('ei/gestao_medicoes/limpar_arquivos') ?>',
                'type': 'POST',
                'data': {'id': $('#form [name="id"]').val()},
                'dataType': 'json',
                'beforeSend': function () {
                    $('#btnSave, #btnModalVisualizacaoArquivoMedicao, #btnModalArquivoMedicao, #btnModalAssinaturaDigital, #btnLimparArquivos').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else if (json.msg) {
                        alert(json.msg);
                    }
                },
                'complete': function () {
                    $('#btnSave, #btnModalVisualizacaoArquivoMedicao, #btnModalArquivoMedicao, #btnModalAssinaturaDigital, #btnLimparArquivos').prop('disabled', false);
                    $('#form [name="tipo_arquivo"]:checked').trigger('change');
                }
            });
        }
    }


    function imprimirMedicaoParaAssinatura() {
        let id_usuario = $('#colaboradores').val();
        let id_escola = $('#escolas').val();

        $.ajax({
            'url': '<?= site_url('ei/gestao_medicoes/imprimir') ?>',
            'type': 'POST',
            'data': {
                'id_alocado': id_usuario,
                'id_escola': id_escola,
                'mes': data_mes_atual.month() + 1,
                'semestre': semestre,
                'ano': data_mes_atual.year()
            },
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave, #btnModalVisualizacaoArquivoMedicao, #btnModalArquivoMedicao, #btnModalAssinaturaDigital, #btnLimparArquivos').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    let q = (json.query_string).split('&');
                    q.push('total_dias=' + json.total_dias);
                    q.push('total_horas=' + json.total_horas);
                    q.push('cabecalho=' + json.cabecalho);

                    window.open('<?= site_url('ei/relatorios/pdf_usuario_frequencias') . '/q?'; ?>' + q.join('&'), '_blank');
                }
            },
            'complete': function () {
                $('#btnSave, #btnModalVisualizacaoArquivoMedicao, #btnModalArquivoMedicao, #btnModalAssinaturaDigital, #btnLimparArquivos').prop('disabled', false);
                $('#form [name="tipo_arquivo"]:checked').trigger('change');
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
