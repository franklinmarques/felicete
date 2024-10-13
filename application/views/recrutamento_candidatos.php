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

    .dataTables_filter input {
        width: 300px !important;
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
                    <li class="active">Gerenciamento de candidatos</li>
                </ol>
                <a class="btn btn-primary" href="<?= site_url('recrutamento_candidatos/novo') ?>"><i
                            class="glyphicon glyphicon-plus"></i> Adicionar candidato</a>
                <br/>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <div class="row">
                                <div class="col-md-1">
                                    <label class="control-label">Estado</label>
                                    <?= form_dropdown('estado', $estado, '', 'id="estado" class="form-control filtro input-sm" autocomplete="off"'); ?>
                                </div>
                                <div class="col-md-3">
                                    <label class="control-label">Cidade</label>
                                    <?= form_multiselect('cidade', $cidade, [], 'id="cidade" class="form-control filtro input-sm" autocomplete="off"'); ?>
                                </div>
                                <div class="col-md-3">
                                    <label class="control-label">Bairro</label>
                                    <?= form_multiselect('bairro', $bairro, [], 'id="bairro" class="form-control filtro input-sm" autocomplete="off"'); ?>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Deficiência</label>
                                    <?= form_multiselect('deficiencia', $deficiencia, [], 'id="deficiencia" class="form-control filtro input-sm" autocomplete="off"'); ?>
                                </div>
                                <div class="col-md-3">
                                    <label class="control-label">Escolaridade</label>
                                    <?= form_multiselect('escolaridade', $escolaridade, [], 'id="escolaridade" class="form-control filtro input-sm" autocomplete="off"'); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-2">
                                    <label class="control-label">Sexo</label>
                                    <select name="sexo" id="sexo" class="form-control filtro input-sm"
                                            autocomplete="off">
                                        <option value="">Todos</option>
                                        <option value="M">Masculino</option>
                                        <option value="F">Feminino</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Idade mínima</label>
                                    <input type="text" name="idade_minima" id="idade_minima"
                                           class="form-control filtro idade input-sm" autocomplete="off">
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Idade máxima</label>
                                    <input type="text" name="idade_maxima" id="idade_maxima"
                                           class="form-control filtro idade input-sm" autocomplete="off">
                                </div>
                                <div class="col-md-2">
                                    <label class="control-label">Qtde. anos</label>
                                    <input type="text" name="qtde_anos" id="qtde_anos"
                                           class="form-control filtro idade input-sm" autocomplete="off">
                                </div>
                                <div class="col-md-2">
                                    <label>&nbsp;</label><br>
                                    <div class="btn-group" role="group" aria-label="...">
                                        <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">
                                            Limpar filtros
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="control-label">Período de análise (anos)</label>
                                    <input type="text" name="periodo_analise" id="periodo_analise"
                                           class="form-control filtro idade input-sm" autocomplete="off">
                                </div>
                                <!--<div class="col-md-4">
                                    <label class="control-label">Corpo e-mail</label>
                                    <textarea rows="1" name="corpo_email" id="corpo_email"
                                              class="form-control filtro idade input-sm"
                                              autocomplete="off"></textarea>
                                </div>-->
                                <div class="col-md-5">
                                    <br>
                                    <button type="button" onclick="abrirNotificacaoAtualizacaoDados()" class="btn btn-sm btn-success">
                                        E-mail atualização dados/consentimento
                                    </button>
                                    <button type="button" id="btn_exclusao_dados" onclick="limparBancoCandidatos()" class="btn btn-sm btn-danger">
                                        Limpeza banco
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <table id="table" class="table table-striped table-condensed"
                       style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Data inscrição</th>
                        <th>Candidato(a)</th>
                        <th>Consentimento</th>
                        <th>Deficiência</th>
                        <th>Escolaridade</th>
                        <th>Ações</th>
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
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Formulario de inscrição</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome processo seletivo</label>
                                    <div class="col-md-9">
                                        <input name="nome" placeholder="Nome do processo seletivo"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome requisitante externo</label>
                                    <div class="col-md-9">
                                        <input name="requisitante" placeholder="Nome do requisitante externo"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Data de início</label>
                                    <div class="col-md-3">
                                        <input name="data_inicio" id="data_inicio" placeholder="dd/mm/aaaa"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Data de término</label>
                                    <div class="col-md-3">
                                        <input name="data_termino" id="data_termino" placeholder="dd/mm/aaaa"
                                               class="form-control" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Status do processo seletivo</label>
                                    <div class="col-md-3">
                                        <select name="status" class="form-control">
                                            <option value="">selecione ...</option>
                                            <option value="N">Não iniciado</option>
                                            <option value="A">Ativo</option>
                                            <option value="C">Cancelado</option>
                                            <option value="F">Fechado</option>

                                        </select>
                                    </div>
                                    <label class="control-label col-md-2">Tipo de vaga</label>
                                    <div class="col-md-3">
                                        <select name="tipo_vaga" class="form-control">
                                            <option value="">selecione ...</option>
                                            <option value="N">Interna</option>
                                            <option value="A">Externa</option>
                                        </select>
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
        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_historico" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn btn-default" data-dismiss="modal" style="float:right;">
                            Fechar
                        </button>
                        <h3 class="modal-title">Histórico de Processos</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="table-responsive">
                            <table id="table_historico" class="table table-striped table-bordered" cellspacing="0"
                                   width="100%">
                                <thead>
                                <tr>
                                    <th rowspan="2">RP</th>
                                    <th rowspan="2">Cargo</th>
                                    <th rowspan="2">Função</th>
                                    <th colspan="2" class="text-center">Seleção</th>
                                    <th colspan="2" class="text-center">Requisitante</th>
                                    <th class="text-center">Antecedentes criminais</th>
                                    <th class="text-center">Restrições financeiras</th>
                                    <th rowspan="2">Observações</th>
                                </tr>
                                <tr>
                                    <th class="text-center">Data</th>
                                    <th class="text-center">Resultado</th>
                                    <th class="text-center">Data</th>
                                    <th class="text-center">Resultado</th>
                                    <th class="text-center">Resultado</th>
                                    <th class="text-center">Resultado</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

         <!-- Bootstrap modal -->
         <div class="modal fade" id="modal_email_atualizacao_dados" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Email para atualizacao de dados</h3>
                    </div>
                    <div class="modal-body form">
                        <div class="form-group">
                            <label for="#email_atualizacao_dados" class="control-label">Mensagem</label>
                            <textarea id="email_atualizacao_dados" class="form-control" rows="18"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btn_atualizacao_dados" onclick="notificarAtualizacaoDados()" class="btn btn-success">
                            Enviar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

    </section>
</section>

<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>"
      rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gestão de processos seletivos';
    });</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<!-- <script src="<?php // base_url('assets/js/ckeditor/ckeditor.js'); ?>"></script> -->
<!-- <script src="<?php // base_url('assets/js/ckeditor/adapters/jquery.js'); ?>"></script> -->

<script>

    let save_method; //for save method string
    let table, tabe_historico;
    let id_candidato;
    const texto_notificacao = <?= json_encode([$mensagem_notificacao]) ?>;

    $('.idade').mask('000');

    // $('#email_atualizacao_dados').ckeditor({
    //     'height': '200',
    //     'toolbarGroups': [{
    //         'name': 'basicstyles',
    //         'groups': ['basicstyles']
    //         },
    //         {
    //             'name': 'links',
    //             'groups': ['links']
    //         },
    //         {
    //             'name': 'paragraph',
    //             'groups': ['list']
    //         },
    //         {
    //             'name': 'styles',
    //             'groups': ['styles']
    //         }
    //     ],
    //     // Remove the redundant buttons from toolbar groups defined above.
    //     'removeButtons': 'Underline,Strike,Subscript,Superscript,NewPage,Preview,Save,Anchor,Styles,Specialchar,Flash,PageBreak,Slideshow'
    // });

    $(document).ready(function () {

        //datatables
        table = $('#table').DataTable({
            'processing': true, //Feature control the processing indicator.
            'serverSide': true, //Feature control DataTables' server-side processing mode.s
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000, -1], [5, 10, 25, 50, 100, 500, 1000, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>',
                'searchPlaceholder': 'Nome, e-mail, cidade, bairro, profissão'
            },
            'ajax': {
                'url': '<?= site_url('recrutamento_candidatos/ajax_list/' . $id_empresa) ?>',
                'type': 'POST',
                'data': function (d) {
                    d.estado = $('#estado').val();
                    d.cidade = $('#cidade').val();
                    d.bairro = $('#bairro').val();
                    d.deficiencia = $('#deficiencia').val();
                    d.escolaridade = $('#escolaridade').val();
                    d.sexo = $('#sexo').val();
                    d.idade_minima = $('#idade_minima').val();
                    d.idade_maxima = $('#idade_maxima').val();

                    return d;
                },
                'dataSrc': function (json) {

                    $('#estado').html($(json.filtros.estado).html());
                    $('#cidade').html($(json.filtros.cidade).html());
                    $('#bairro').html($(json.filtros.bairro).html());
                    $('#deficiencia').html($(json.filtros.deficiencia).html());
                    $('#escolaridade').html($(json.filtros.escolaridade).html());

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'targets': [0]
                },
                {
                    'width': '50%',
                    'targets': [1]
                },
                {
                    'width': '25%',
                    'targets': [3, 4]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1], //last column
                    'orderable': false, //set not orderable
                    'searchable': false //set not orderable
                }
            ]
        });

        table_historico = $('#table_historico').DataTable({
            'info': false,
            'lengthChange': false,
            'searching': false,
            'paging': false,
            'processing': true,
            'serverSide': true,
            'order': [['1', 'asc']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('recrutamento_candidatos/ajax_list_processos') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_candidato = id_candidato;
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '18%',
                    'targets': [1, 2, 7, 8, 9]
                },
                {
                    'className': 'text-center',
                    'targets': [0, 3, 4, 5, 6, 7, 8]
                }
            ]
        });

    });

    $('.filtro').on('change', function () {
        reloadTable();
    });

    $('#limpa_filtro').on('click', function () {
        $('.filtro').val('');
        reloadTable();
    });


    function addCandidato() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('#form input[type="hidden"]:not([name="id_avaliado"])').val(''); // reset hidden input form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form').modal('show'); // show bootstrap modal
        $('#modal_form .modal-title').text('Adicionar candidato'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function editCandidato(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('#form input[type="hidden"]:not([name="id_avaliado"])').val(''); // reset hidden input form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            'url': '<?= site_url('recrutamento_candidatos/ajax_edit') ?>/' + id,
            'type': 'POST',
            'dataType': 'json',
            'success': function (json) {
                $('[name="id"]').val(json.id);
                $('[name="nome"]').val(json.nome);
                $('[name="requisitante"]').val(json.requisitante);
                $('[name="data_inicio"]').val(json.data_inicio);
                $('[name="data_termino"]').val(json.data_termino);
                $('[name="status"]').val(json.status);
                $('[name="tipo_vaga"]').val(json.tipo_vaga);

                $('#modal_form').modal('show');
                $('#modal_form .modal-title').text('Editar candidato'); // Set title to Bootstrap modal title
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false); //reload datatable ajax
    }


    function save() {
        $('#btnSave').text('Salvando...').attr('disabled', true); //set button disable
        let url;
        if (save_method === 'add') {
            url = '<?= site_url('recrutamento_candidatos/ajax_add') ?>';
        } else {
            url = '<?= site_url('recrutamento_candidatos/ajax_update') ?>';
        }

        // ajax adding data to database
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $('#modal_form').modal('hide');
                    reloadTable();
                }

                $('#btnSave').text('Salvar').attr('disabled', false); //set button enable
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSave').text('Salvar').attr('disabled', false); //set button enable
            }
        });
    }


    function deleteCandidato(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                'url': '<?= site_url('recrutamento_candidatos/ajax_delete') ?>/' + id,
                'type': 'POST',
                'dataType': 'json',
                'success': function (json) {
                    //if success reload ajax table
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function visualizarProcessos(id) {
        id_candidato = id;
        table_historico.ajax.reload(null, false);
        $('#modal_historico').modal('show');
    }


    function abrirNotificacaoAtualizacaoDados() {
        $('#email_atualizacao_dados').val(texto_notificacao);
        // CKEDITOR.instances.email_atualizacao_dados.setData(texto_notificacao);
        $('#modal_email_atualizacao_dados').modal('show');
    }


    function notificarAtualizacaoDados() {
        $.ajax({
            'url': '<?= site_url('recrutamento_candidatos/notificarAtualizacaoDados') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'mensagem': $('#email_atualizacao_dados').val(),
                'qtde_anos': $('#qtde_anos').val()
            },
            'beforeSend': function() {
                $('#btn_atualizacao_dados').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro)
                } else {
                    $('#btn_atualizacao_dados').prop('disabled', false);
                    $('#modal_email_atualizacao_dados').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao notificar candidatos');
            },
            'complete': function() {
                $('#btn_atualizacao_dados').prop('disabled', false);
            }
        });
    }


    function limparBancoCandidatos() {
        if (confirm('Deseja limpar o banco?')) {
            $.ajax({
                'url': '<?= site_url('recrutamento_candidatos/limparBancoCandidatos') ?>',
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function() {
                    $('#btn_exclusao_dados').prop('disabled', true);
                },
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro)
                    } else {
                        alert('Limpeza realizada com sucesso!');
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Erro ao limpar banco');
                },
                'complete': function() {
                    $('#btn_exclusao_dados').prop('disabled', false);
                }
            });
        }
    }

</script>

<?php require_once 'end_html.php'; ?>
