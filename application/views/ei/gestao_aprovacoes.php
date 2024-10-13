<?php require_once APPPATH . 'views/header.php'; ?>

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

    #mes_ano {
        text-transform: capitalize;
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
                    <li class="active">Gestão de Aprovação de Medições - Projeto Educação Inclusiva</li>
                </ol>

                <div class="panel panel-default">
                    <!-- Default panel contents -->
                    <div class="panel-heading">
                        <span id="mes_ano"><?= ucfirst($mes) . ' ' . date('Y') . $nomeSemestre ?></span>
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
                        <h3 class="text-center"><strong>RELATÓRIO DE LIBERAÇÃO PARA FATURAMENTO</strong></h3>
                        <?php if ($this->session->userdata('nivel') == NIVEL_ACESSO_CLIENTE_NIVEL_0): ?>
                            <p><strong>Dentro das prerrogativas de minha função, eu abaixo identificado(a), com base na
                                    validação dos serviços prestados e validados pelos diretores de unidades e
                                    supervisão do Centro Paula Souza, autorizo o faturamento do valor devido ao
                                    prestador de serviços conforme segue:</strong></p>
                            <br>
                            <div class="row">
                                <div class="col col-sm-4">Aprovador: <?= $cliente ?></div>
                                <div class="col col-sm-4">Cargo: <?= $cargo ?></div>
                                <div class="col col-sm-4">Depto.: <?= $depto ?></div>
                            </div>
                            <div class="row">
                                <div class="col col-sm-4">Data liberação: <?= $dataLiberacao ?></div>
                                <div class="col col-sm-8">Mês referência: <?= $mesReferencia ?></div>
                            </div>
                            <br>
                            <div class="row">
                                <!--<div class="col col-sm-3 text-center">
                                    <span id="assinatura_aprovador">
                                        <img src="<? /*= $assinatura ? base_url('arquivos/ei/assinatura_digital/' . $assinatura) : '' */ ?>"
                                             style="width: 60px; height: auto;">
                                    </span>
                                    <br>
                                    ________________________<br>Assinatura aprovador
                                </div>
                                <div class="col col-sm-3 text-center">
                                    <span id="data_liberacao"><? /*= $dataLiberacao */ ?></span>
                                    <br>________________________<br>Data liberação
                                </div>
                                <div class="col col-sm-3 text-center">
                                    <span id="mes_referencia"><? /*= $mesReferencia */ ?></span>
                                    <br>________________________<br>Mês referência
                                </div>-->
                                <div class="col col-sm-12 text-right">
                                    <button class="btn btn-info" data-toggle="modal" data-target="#modal_aprovacoes">
                                        Aprovar faturamento
                                    </button>
                                </div>
                            </div>
                        <?php endif; ?>
                        <hr>
                        <div class="row">
                            <div class="col col-sm-4">
                                <label>Cliente</label>
                                <?= form_dropdown('', $diretorias, '', 'id="diretorias" class="form-control input-sm" onchange="reloadTable();"') ?>
                            </div>
                            <div class="col col-sm-4">
                                <label>Escola</label>
                                <?= form_dropdown('', $escolas, '', 'id="escolas" class="form-control input-sm" onchange="reloadTable();"') ?>
                            </div>
                            <div class="col col-sm-4">
                                <label>Colaborador(a)</label>
                                <?= form_dropdown('', ['' => 'Todos'], '', 'id="colaboradores" class="form-control input-sm" onchange="reloadTable();"') ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col col-sm-12 text-right">
                                <br>
                                <?php if (in_array($this->session->userdata('nivel'), [NIVEL_ACESSO_CLIENTE_NIVEL_0, NIVEL_ACESSO_CLIENTE_NIVEL_1])): ?>
                                    <button type="button" class="btn btn-success btn-sm" id="btnSaveGrupoAprovacoes"
                                            onclick="saveGrupoAprovacoes();">Aprovar medições
                                    </button>
                                <?php endif; ?>
                                <button type="button" class="btn btn-info btn-sm" onclick="imprimirMedicoes();"><i
                                            class="glyphicon glyphicon-print"></i> Imprimir
                                </button>
                            </div>
                        </div>
                        <br>
                        <table id="table" class="table table-bordered table-condensed" style="width:100%;">
                            <thead>
                            <tr>
                                <th rowspan="2">Unidade ensino</th>
                                <th rowspan="2">Aluno(s)</th>
                                <th rowspan="2">Curso</th>
                                <th rowspan="2">Profissionais</th>
                                <th rowspan="2">Função</th>
                                <th colspan="3" class="text-center">Aprovação diretores</th>
                                <th colspan="2" nowrap="">Qtde. aprovada</th>
                                <th rowspan="2">Ações</th>
                                <th colspan="3" class="text-center">Aprovação CPS</th>
                            </tr>
                            <tr>
                                <th>Status aprovação (unidade)</th>
                                <th>Data/horário aprovação (unidade)</th>
                                <th>Nome aprovador (unidade)</th>
                                <th>Dias</th>
                                <th>Horas</th>
                                <th>Status aprovação (CPS)</th>
                                <th>Data/horário aprovação (CPS)</th>
                                <th>Nome aprovador (CPS)</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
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
                        <h3 class="modal-title">Editar aprovação</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" name="id" value="">
                            <input type="hidden" name="data_hora_aprovacao_escola" value="">
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Status aprovação</label>
                                    <div class="col-md-5">
                                        <select name="status_aprovacao_cps" class="form-control"
                                                onchange="selecionarDataHoraAprovacao()">
                                            <option value="1" selected>Validar aprovação</option>
                                            <option value="2">Aprovação validada</option>
                                        </select>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-3">Data/horário</label>
                                    <div class="col-md-5">
                                        <input name="data_hora_aprovacao_cps"
                                               class="form-control text-center datetime"
                                               type="text">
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
        <!-- End Bootstrap modal -->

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
        <div class="modal fade" id="modal_aprovacoes" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Aprovações de faturamento</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_aprovacoes" class="form-horizontal">
                            <input type="hidden" name="ano_referencia" value="">
                            <input type="hidden" name="semestre_referencia" value="">
                            <input type="hidden" name="cliente_aprovacao" value="<?= $cliente ?>">
                            <input type="hidden" name="depto_aprovacao" value="<?= $depto ?>">
                            <input type="hidden" name="cargo_aprovacao" value="<?= $cargo ?>">
                            <input type="hidden" name="arquivo_assinatura_aprovacao"
                                   value="<?= $assinaturaCoordenador ?>">
                            <div class="row form-group">
                                <label class="control-label col-md-4">Mês referência</label>
                                <div class="col-md-4">
                                    <?= form_dropdown('mes_referencia', $meses, $mes, 'class="form-control"') ?>
                                    <span class="help-block"></span>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveAprovacoes" onclick="saveAprovacoes()"
                                class="btn btn-success">Aprovar faturamento
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_relatorio" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header text-right">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                        <!--<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Relatório de medição</h3>-->
                    </div>
                    <div class="modal-body">
                        <div id="relatorio" style="width: 100%;"></div>
                    </div>
                    <!--<div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                    </div>-->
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

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar detalhes de eventos';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>
<script src="<?= base_url('assets/js/moment-with-locales.min.js') ?>"></script>

<script>

    let save_method;
    let table;

    let data_mes_atual = moment().locale('pt-br');
    let semestre = data_mes_atual.month() > 6 ? 2 : 1;

    $('.datetime').mask('00/00/0000 00:00');

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'lengthChange': false,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000], [5, 10, 25, 50, 100, 500, 1000]],
            'ajax': {
                'url': '<?= site_url('ei/gestao_aprovacoes/ajax_list') ?>',
                'type': 'POST',
                'timeout': 90000,
                'data': function (d) {
                    d.mes = data_mes_atual.month() + 1;
                    d.semestre = semestre;
                    d.ano = data_mes_atual.year();
                    d.id_cuidador = $('#colaboradores').val();
                    d.id_diretoria = $('#diretorias').val();
                    d.id_escola = $('#escolas').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#colaboradores').html($(json.colaboradores).html());
                    $('#diretorias').html($(json.diretorias).html());
                    $('#escolas').html($(json.escolas).html());
                    $('#form_aprovacoes [name="ano_referencia"]').val(data_mes_atual.year());
                    $('#form_aprovacoes [name="semestre_referencia"]').val(semestre);
                    $('#form_aprovacoes [name="mes_referencia"]').val(data_mes_atual.format('MM'));
                    $('#assinatura_aprovador').html(json.aprovacao.assinatura_aprovador);
                    $('#mes_referencia').html(json.aprovacao.mes_referencia);
                    $('#data_liberacao').html(json.aprovacao.data_liberacao);
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'visible': false,
                    'targets': [4]
                },
                {
                    'visible': <?= in_array($this->session->userdata('nivel'), [NIVEL_ACESSO_CLIENTE_NIVEL_0, NIVEL_ACESSO_CLIENTE_NIVEL_1]) ? 'false' : 'true' ?>,
                    'targets': [8, 9]
                },
                {
                    'width': '14%',
                    'targets': [0, 1, 2, 3, 4, 7, 13]
                },
                {
                    'className': 'text-center',
                    'targets': [6, 12]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[14] !== null) {
                            if (rowData[14] === '2') {
                                $(td).css({'background-color': '#ff0', 'color': '#000'});
                            } else if (rowData[14] === '3') {
                                $(td).css({'background-color': '#f00', 'color': '#fff'});
                            } else if (rowData[14] === '4') {
                                $(td).css({'background-color': '#0f0', 'color': '#000'});
                            }
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center',
                    'targets': [5, 6, 7, 8, 9]
                },
                {
                    'createdCell': function (td, cellData, rowData, row, col) {
                        if (rowData[15] !== null) {
                            $(td).css({'background-color': '#0f0', 'color': '#000'});
                        }
                        $(td).html(rowData[col]);
                    },
                    'className': 'text-center',
                    'targets': [11, 12, 13]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [10],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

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
        reloadTable();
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
        reloadTable();
    }


    function addAprovacao() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form .form-group').removeClass('has-error');
        $('#form .help-block').empty();
        $('#form .combo_nivel1').hide();
        $('#modal_form .modal-title').text('Adicionar aprovação');
        $('#modal_form').modal('show');
    }


    function editAprovacao(id) {
        $.ajax({
            'url': '<?= site_url('ei/gestao_aprovacoes/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                save_method = 'update';
                $('#form')[0].reset();
                $('#form .form-group').removeClass('has-error');
                $('#form .help-block').empty();
            },
            'success': function (json) {
                if (json.erro) {

                }
                $.each(json, function (key, value) {
                    $('#form [name="' + key + '"]').val(value);
                });

                $('#modal_form .modal-title').text('Editar aprovação');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function selecionarDataHoraAprovacao() {
        if ($('#form [name="status_aprovacao_cps"').val() === '2') {
            $('#form [name="data_hora_aprovacao_cps"').val($('#form [name="data_hora_aprovacao_escola"').val());
        }
    }


    function visualizarArquivoAprovacao(id) {
        $.ajax({
            'url': '<?= site_url('ei/gestao_aprovacoes/visualizar_arquivo_aprovacao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form_arquivo_medicao [name="id"]').val(json.id);
                $('#modal_visualizacao_arquivo_medicao .modal-title').html(json.nome_arquivo_medicao);

                let object = document.getElementById('visualizacao_arquivo_medicao');
                object.setAttribute('data', json.arquivo_medicao);
                let clone = object.cloneNode(true);
                let parent = object.parentNode;
                parent.removeChild(object);
                parent.appendChild(clone);

                $('#modal_visualizacao_arquivo_medicao').modal('show');
            }
        });
    }


    function visualizarMedicao(id) {
        $.ajax({
            'url': '<?= site_url('ei/gestao_aprovacoes/visualizar_medicao') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#relatorio').html('');
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#relatorio').html(json.relatorio);
                    $('#modal_relatorio').modal('show');
                }
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        let url = '<?= site_url('ei/gestao_aprovacoes/ajax_update') ?>';
        if (save_method === 'add') {
            url = '<?= site_url('ei/gestao_aprovacoes/ajax_add') ?>';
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
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_form').modal('hide');
                    reloadTable();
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


    function saveAprovacoes() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_aprovacoes/save_aprovacoes') ?>',
            'type': 'POST',
            'data': $('#form_aprovacoes').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveAprovacoes').text('Aprovando faturamento...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modal_aprovacoes').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveAprovacoes').text('Aprovar faturamento').attr('disabled', false);
            }
        });
    }


    function saveGrupoAprovacoes() {
        $.ajax({
            'url': '<?= site_url('ei/gestao_aprovacoes/save_grupo_aprovacoes') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_escola': $('#escolas').val(),
                'id_cuidador': $('#colaboradores').val(),
                'ano': data_mes_atual.format('YYYY'),
                'semestre': semestre,
                'mes_referencia': data_mes_atual.format('MM')
            },
            'beforeSend': function () {
                $('#btnSaveGrupoAprovacoes').text('Aprovando medições...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    alert('Medições aprovadas com sucesso!');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveGrupoAprovacoes').text('Aprovar medições').attr('disabled', false);
            }
        });
    }


    function deleteAprovacao(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/gestao_aprovacoes/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
//                    alert('Error deleting data');
                }
            });
        }
    }


    function imprimirMedicoes() {
        let q = [];
        q.push("mes=" + data_mes_atual.month());
        q.push("ano=" + data_mes_atual.year());
        q.push("semestre=" + semestre);
        q.push("id_diretoria=" + $('#diretorias').val());
        q.push("id_escola=" + $('#escolas').val());
        q.push("id_usuario=" + $('#colaboradores').val());
        q.push("search=" + table.search());
        window.open('<?= site_url('ei/gestao_aprovacoes/pdf_medicoes') ?>/q?' + q.join('&'), '_blank');
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
