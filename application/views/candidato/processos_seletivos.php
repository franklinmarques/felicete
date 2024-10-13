<?php require_once APPPATH . 'views/header.php'; ?>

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

<?php require_once APPPATH . 'views/end_js.php'; ?>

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
                'url': '<?= site_url('candidato/processos_seletivos/ajax_list') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [2, 4, 7]
                },
                {
                    'width': '34%',
                    'targets': [3]
                },
                {
                    'width': '33%',
                    'targets': [5, 6]
                },
                {
                    'className': 'text-center text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [1]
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
                'url': '<?= site_url('candidato/processos_seletivos/ajax_list_documentos') ?>',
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
                'url': '<?= site_url('candidato/processos_seletivos/ajax_list_testes') ?>',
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
            'url': '<?= site_url('candidato/processos_seletivos/ajax_cidades') ?>',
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
            'url': '<?= site_url('candidato/processos_seletivos/candidatar') ?>',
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
            'url': '<?= site_url('candidato/processos_seletivos/descandidatar') ?>',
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
            'url': '<?= site_url('candidato/processos_seletivos/editar_documento') ?>',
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
            'url': '<?= site_url('candidato/processos_seletivos/salvar_documento') ?>',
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
                'url': '<?= site_url('candidato/processos_seletivos/excluir_documento') ?>',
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

<?php require_once APPPATH . 'views/end_html.php'; ?>
