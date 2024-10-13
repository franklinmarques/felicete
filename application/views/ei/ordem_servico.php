<?php require_once APPPATH . 'views/header.php'; ?>

<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li><a href="<?= site_url('ei/apontamento') ?>">Apontamentos diários</a></li>
                    <li class="active">Gerenciar Ordens de Serviço</li>
                </ol>
                <button class="btn btn-info" onclick="addOs()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar O.S.
                </button>
                <button class="btn btn-info" onclick="copiarOs()"><i class="glyphicon glyphicon-duplicate"></i>
                    Copiar O.S. semestre anterior
                </button>
                <a id="pdf" class="btn btn-primary" href="<?= site_url('ei/relatorios/pdf_mapa_escolas_x_alunos'); ?>"
                   title="Relatório Mapa Escolas X Alunos" target="_blank"><i class="glyphicon glyphicon-print"></i>
                    Mapa Escolas X Alunos</a>
                <a id="pdf2" class="btn btn-primary"
                   href="<?= site_url('ei/relatorios/mapa_completo_escolas_x_alunos'); ?>"
                   title="Relatório Completo Mapa Escolas X Alunos" target="_blank">
                    Mapa Completo Escolas X Alunos</a>
                <button class="btn btn-default" onclick="history.back()"><i
                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                </button>
                <br/>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label class="control-label">Área/cliente</label>
                                        <?= form_dropdown('diretoria', $diretorias, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="control-label">Contrato</label>
                                        <?= form_dropdown('contrato', $contratos, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <label>&nbsp;</label><br>
                                        <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">
                                            Limpar
                                        </button>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-4">
                                        <label class="control-label">Município</label>
                                        <?= form_dropdown('municipio', $municipios, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label">Escolas</label>
                                        <?= form_dropdown('escola', $escolas, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="control-label">Ano/semestre</label>
                                        <?= form_dropdown('ano_semestre', $anoSemestres, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="control-label">Ordem serviço</label>
                                        <?= form_dropdown('ordem_servico', $ordensServico, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <table id="table" class="table table-striped" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Contrato</th>
                        <th>Ordem serviço</th>
                        <th>Ano / semestre</th>
                        <th>Ações para O.S.</th>
                        <th>Unidade de ensino</th>
                        <th>Ações para unidade de ensino</th>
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
                        <h3 class="modal-title">Adicionar Ordem de Serviço</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Área/cliente</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('', $id_diretoria, '', 'id="diretoria" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Contrato<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_contrato', $id_contrato, '', 'id="contrato" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Ordem de Serviço<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-6">
                                        <input name="nome" placeholder="Nome da Ordem de Serviço"
                                               class="form-control" type="text" maxlength="30">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Número de empenho</label>
                                    <div class="col-md-9">
                                        <input name="numero_empenho" placeholder="Número de empenho"
                                               class="form-control" type="text" maxlength="255">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Ano</label>
                                    <div class="col-md-2">
                                        <input name="ano" class="form-control text-center ano" placeholder="aaaa"
                                               type="text">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre" value="1" checked> 1&ordm; semestre
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre" value="2"> 2&ordm; semestre
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="modal_copia_os" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Copiar Ordens de Serviço</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_copia_os" class="form-horizontal">
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Copiar do ano</label>
                                    <div class="col-md-2">
                                        <input name="ano_anterior" class="form-control text-center ano"
                                               placeholder="aaaa" type="text" onchange="selecionarOs();">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre_anterior" value="1"
                                                   onchange="selecionarOs();"> 1&ordm; semestre
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre_anterior" value="2"
                                                   onchange="selecionarOs();"> 2&ordm; semestre
                                        </label>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id[]', array(), array(), 'id="ordens_servico" class="demo2" size="8"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Nome da nova O.S. <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-4">
                                        <input name="nome" class="form-control" type="text"
                                               placeholder="Digite o nme da nova O.S.">
                                    </div>
                                    <label class="control-label col-md-1 text-nowrap">Contrato <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-5">
                                        <?= form_dropdown('id_contrato', $id_contrato, '', 'id="contrato" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Número de empenho</label>
                                    <div class="col-md-4">
                                        <input name="numero_empenho" placeholder="Número de empenho"
                                               class="form-control" type="text" maxlength="255">
                                    </div>
                                    <label class="control-label col-md-1">Ano <span
                                                class="text-danger">*</span></label>
                                    <div class="col-md-2" style="width: 12%;">
                                        <input name="ano" class="form-control text-center ano" placeholder="aaaa"
                                               type="text">
                                    </div>
                                    <div class="col-md-3 text-nowrap">
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre" value="1"> 1&ordm; semestre
                                        </label>
                                        <label class="radio-inline">
                                            <input type="radio" name="semestre" value="2"> 2&ordm; semestre
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveCopiaOS" onclick="saveCopiaOs()" class="btn btn-success">
                            Criar cópia(s)
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="modal_escolas" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Gerenciar unidades de ensino</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_escolas" class="form-horizontal">
                            <input type="hidden" value="" name="id_ordem_servico"/>
                            <div class="form-body">
                                <div class="row" style="font-size: 14px;">
                                    <label class="control-label col-md-3"><strong>Área/cliente:</strong></label>
                                    <div class="col-md-8" style="font-weight: bold;">
                                        <p class="form-control-static diretoria"></p>
                                        <!--                                            --><?php //echo form_dropdown('', $id_diretoria, '', 'id="diretoria_escolas" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row" style="font-size: 14px;">
                                    <label class="control-label col-md-3"><strong>Contrato:</strong></label>
                                    <div class="col-md-8" style="font-weight: bold;">
                                        <p class="form-control-static contrato"></p>
                                    </div>
                                </div>
                                <div class="row" style="font-size: 14px;">
                                    <label class="control-label col-md-3"><strong>Ordem de Serviço:</strong></label>
                                    <div class="col-md-6" style="font-weight: bold;">
                                        <p class="form-control-static ordem_servico"></p>
                                    </div>
                                </div>
                                <div class="row" style="font-size: 14px;">
                                    <label class="control-label col-md-3"><strong>Importação escolas:</strong></label>
                                    <div class="col-md-8">
                                        <div id="arquivo" class="fileinput fileinput-new input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" name="arquivo" accept=".csv"/>
                                            </div>
                                            <a href="#"
                                               class="input-group-addon btn btn-default fileinput-exists"
                                               data-dismiss="fileinput">Remover</a>
                                        </div>
                                        <i class="help-block">Somente arquivos .csv</i>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-8 col-md-offset-3">
                                        <button class="btn btn-success" type="button" id="btnImportarEscolas"
                                                onclick="importarEscolas();">Importar escolas
                                        </button>
                                        <button class="btn btn-success" type="button" id="btnImportarAlunos"
                                                onclick="importarAlunos();">Importar alunos
                                        </button>
                                        <button class="btn btn-success" type="button" id="btnImportarProfissionais"
                                                onclick="importarProfissionais();">Importar cuidadores
                                        </button>
                                    </div>
                                </div>
                                <!--<br>
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Escolas não
                                            cadastradas:</strong></label>
                                    <div class="col-md-7">
                                        <textarea name="escolas_nao_cadastradas" class="form-control" rows="2"
                                                  readonly></textarea>
                                    </div>
                                    <div class="col-md-1">
                                        <button class="btn btn-sm btn-default" type="button"
                                                onclick="limparEscolasNaoCadastradas();">Limpar
                                        </button>
                                    </div>
                                </div>-->
                                <hr>
                                <div class="row form-group">
                                    <div class="col-md-6">
                                        <label class="control-label">Filtrar escolas disponíveis por
                                            município</label>
                                        <?= form_dropdown('', $municipios, '', 'id="municipio" class="form-control"'); ?>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="control-label">Visualizar escolas selecionadas por
                                            município</label>
                                        <?= form_dropdown('', $municipios, '', 'id="municipio2" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-md-12">
                                        <?= form_multiselect('id_escola[]', $id_escola, array(), 'id="escola" class="demo1" size="8"'); ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEscolas" onclick="saveEscolas()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="modal_escola" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar unidade de ensino</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form_escola" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body" style="padding: 0 20px 20px;">
                                <div class="row">
                                    <label class="control-label col-md-3"><strong>Unidade de
                                            ensino:<br>Área/cliente:<br>Contrato atual:<br>Ordem serviço atual:<br>Ano/semestre
                                            da O.S. atual:</strong></label>
                                    <div class="col-md-8">
                                        <p id="texto_escola" class="form-control-static"></p>
                                    </div>
                                </div>
                                <hr>
                                <div class="row form-group">
                                    <label class="control-label col-md-2"><strong>Contrato</strong></label>
                                    <div class="col-md-7">
                                        <select name="contrato" class="form-control" onchange="montarDadosEscola();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2"><strong>Ano/semestre</strong></label>
                                    <div class="col-md-2">
                                        <select name="ano_semestre" class="form-control"
                                                onchange="montarDadosEscola();">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2"><strong>Ordem serviço</strong></label>
                                    <div class="col-md-9">
                                        <select name="id_ordem_servico" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveEscola" onclick="saveEscola()"
                                class="btn btn-success">Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>


    </section>
</section>

<?php require_once APPPATH . 'views/end_js.php'; ?>

<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Ordens de Serviço';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>
    let save_method;
    let table, demo1, demo2;

    $('.ano').mask('0000');

    $(document).ready(function () {
        table = $('#table').DataTable({
            'dom': "<'row'<'col-sm-4'l><'#total_escolas.col-sm-2'><'#total_alunos.col-sm-2'><'col-sm-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row'<'col-sm-5'i><'col-sm-7'p>>",
            'processing': true,
            'serverSide': true,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'iDisplayLength': -1,
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('ei/ordem_servico/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#total_escolas').html('<br>Total de escolas: ' + json.total_escolas);
                    $('#total_alunos').html('<br>Total de alunos: ' + json.total_alunos);

                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '20%',
                    'targets': [0, 1]
                },
                {
                    'width': '60%',
                    'targets': [4]
                },
                {
                    'className': 'text-center',
                    'targets': [2]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [-1, -3],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [0, 1, 2, 3]
        });


        demo1 = $('.demo1').bootstrapDualListbox({
            'nonSelectedListLabel': 'Escolas disponíveis',
            'selectedListLabel': 'Escolas selecionadas',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

        demo2 = $('.demo2').bootstrapDualListbox({
            'nonSelectedListLabel': 'Ordens de Serviço cadastradas',
            'selectedListLabel': 'Ordens de Serviço a serem copiadas',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 128,
            'infoText': false
        });

        setPdfAtributes();
    });

    $('#diretoria').on('change', function () {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/atualizar_contratos') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_diretoria': this.value,
                'id_contrato': $('#contrato').val()
            },
            'success': function (json) {
                $('#contrato').html($(json.contrato).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });

    $('#limpa_filtro').on('click', function () {
        let busca = unescape($('#busca').serialize());
        $.each(busca.split('&'), function (index, elem) {
            let vals = elem.split('=');
            $("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
        });
        atualizarFiltro();
    });

    $('#municipio').on('change', function () {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/atualizar_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_ordem_servico': $('#form_escolas [name="id_ordem_servico"]').val(),
                'municipio': $('#municipio').val(),
                'escolas': $('#escola').val()
            },
            'beforeSend': function () {
                $('.bootstrap-duallistbox-container').find('*').prop('disabled', true);
                $('#btnSaveEscolas').prop('disabled', true);
                $('#municipio2').val();
            },
            'success': function (json) {
                $('#escola').html($(json.escola).html());
                demo1.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('.bootstrap-duallistbox-container').find('*').prop('disabled', false);
                $('#btnSaveEscolas').prop('disabled', false);
            }
        });
    });

    $('#municipio2').on('change', function () {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/filtrar_escolas_selecionadas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_ordem_servico': $('#form_escolas [name="id_ordem_servico"]').val(),
                'municipio': $('#municipio2').val(),
                'escolas': $('#escola').val()
            },
            'beforeSend': function () {
                $('.bootstrap-duallistbox-container').find('*').prop('disabled', true);
                $('#btnSaveEscolas').prop('disabled', true);
            },
            'success': function (json) {
                $('.demo1 option:selected').hide();
                $.each(json.escolas, function (key, value) {
                    $('.demo1 option:selected[value="' + value + '"]').show();
                });
                demo1.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('.bootstrap-duallistbox-container').find('*').prop('disabled', false);
                $('#btnSaveEscolas').prop('disabled', false);
            }
        });
    });


    function atualizarFiltro() {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                $('#busca [name="contrato"]').html($(json.contrato).html());
                $('#busca [name="ano_semestre"]').html($(json.ano_semestre).html());
                $('#busca [name="ordem_servico"]').html($(json.ordem_servico).html());
                $('#busca [name="municipio"]').html($(json.municipio).html());
                $('#busca [name="escola"]').html($(json.escola).html());
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addOs() {
        save_method = 'add';
        $('#form')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('.modal-title').text('Adicionar Ordem de Serviço');
        $('#diretoria, #contrato').val('').prop('disabled', false);
        $('#copiar_os').show();
        $('#diretoria').trigger('change');
        $('#modal_form').modal('show');
        $('.combo_nivel1').hide();
    }


    function addAluno() {
        save_method = 'add';
        $('#form_aluno')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#diretoria, #contrato').val('');
        $('#diretoria').trigger('change');

        $('#modal_aluno').modal('show');
        $('.combo_nivel1').hide();
    }


    function addHorario() {
        save_method = 'add';
        $('#form_horario')[0].reset();
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#diretoria, #contrato').val('');
        $('#diretoria').trigger('change');
        $('#modal_horario').modal('show');
        $('.combo_nivel1').hide();
    }


    function editOs(id) {
        save_method = 'update';
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('.combo_nivel1').hide();

        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form [name="id"]').val(json.id);
                $('#form [name="nome"]').val(json.nome);
                $('#form [name="numero_empenho"]').val(json.numero_empenho);
                $('#form [name="ano"]').val(json.ano);
                $('#form [name="semestre"][value="' + json.semestre + '"]').prop('checked', true);
                $('#diretoria').val(json.diretoria).prop('disabled', true);
                $('#contrato').html($(json.contrato).html()).prop('disabled', true);
                $('#copiar_os').hide();

                $('.modal-title').text('Editar Ordem de Serviço');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function limparEscolasNaoCadastradas() {
        $('#form_escolas [name="escolas_nao_cadastradas"]').val('');
    }


    function importarEscolas() {
        var data = new FormData($('#form_escolas')[0]);
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/importar_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnImportarEscolas').text('Importando escolas...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.status) {
                    alert('Escolas importadas com sucesso!');
                    $('#modal_escolas').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                $('#alert_form').html('<div class="alert alert-warning">Erro ao importar escolas</div>').hide().fadeIn('slow');
            },
            'complete': function () {
                $('#btnImportarEscolas').text('Importar escolas').attr('disabled', false);
            }
        });
    }


    function importarAlunos() {
        var data = new FormData($('#form_escolas')[0]);
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/importar_alunos') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnImportarAlunos').text('Importando alunos...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.status) {
                    // alert(json.msg);
                    alert('Alunos importados com sucesso!');
                    $('#modal_escolas').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                $('#alert_form').html('<div class="alert alert-warning">Erro ao importar alunos</div>').hide().fadeIn('slow');
            },
            'complete': function () {
                $('#btnImportarAlunos').text('Importar alunos').attr('disabled', false);
            }
        });
    }


    function importarProfissionais() {
        var data = new FormData($('#form_escolas')[0]);
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/importar_profissionais') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnImportarProfissionais').text('Importando cuidadores...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.status) {
                    // alert(json.msg);
                    alert('Cuidadores importados com sucesso!');
                    $('#modal_escolas').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                $('#alert_form').html('<div class="alert alert-warning">Erro ao importar cuidadores</div>').hide().fadeIn('slow');
            },
            'complete': function () {
                $('#btnImportarProfissionais').text('Importar cuidadores').attr('disabled', false);
            }
        });
    }


    function copiarOs() {
        $('#form_copia_os')[0].reset();
        selecionarOs();
        $('#modal_copia_os').modal('show');
    }


    function selecionarOs() {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/copiar_os') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'ano': $('#form_copia_os [name="ano_anterior"]').val(),
                'semestre': $('#form_copia_os [name="semestre_anterior"]:checked').val(),
                'id': $('#ordens_servico').val()
            },
            'beforeSend': function () {
                $('.bootstrap-duallistbox-container').find('*').prop('disabled', true);
                $('#btnSaveCopiaOS').prop('disabled', true);
            },
            'success': function (json) {
                $('#ordens_servico').html($(json.ordens_servico).html());
                demo2.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('.bootstrap-duallistbox-container').find('*').prop('disabled', false);
                $('#btnSaveCopiaOS').prop('disabled', false);
            }
        });
    }


    function gerenciarEscolas(id) {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/gerenciar_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'beforeSend': function () {
                $('#form_escolas')[0].reset();
                $('.form-group').removeClass('has-error');
                $('.help-block').empty();
                $('.combo_nivel1').hide();
                $('#arquivo').removeClass('fileinput-exists').addClass('fileinput-new')
                    .fileinput({'name': ''}).find('[type="hidden"]').val('');
            },
            'success': function (json) {
                $('.diretoria').text(json.diretoria);
                $('.contrato').text(json.contrato);
                $('.ordem_servico').text(json.nome);
                $('.ano_semestre').text(json.ano_semestre);
                $('#form_escolas [name="id_ordem_servico"]').val(json.id);
                $('#form_escolas [name="escolas_nao_cadastradas"]').val(json.escolas_nao_cadastradas);
                $('#municipio').html($(json.municipio).html());
                $('#escola').html($(json.escola).html());
                demo1.bootstrapDualListbox('refresh', true);

                $('#modal_escolas').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function editEscola(id) {
        $('.form-group').removeClass('has-error');
        $('#form_escola [name="contrato"], #form_escola [name="ano_semestre"], #form_escola [name="id_ordem_servico"]').prop('disabled', false);
        $('.help-block').empty();
        $('.combo_nivel1').hide();

        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/editar_escola') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#texto_escola').html(json.texto_escola);
                $('#form_escola [name="id"]').val(id);
                $('#form_escola [name="contrato"]').html($(json.contratos).html());
                $('#form_escola [name="ano_semestre"]').html($(json.ano_semestre).html());
                $('#form_escola [name="id_ordem_servico"]').html($(json.ordens_servico).html());

                $('#modal_escola').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function montarDadosEscola() {
        var id_contrato = $('#form_escola [name="contrato"]').val();
        var ano_semestre = $('#form_escola [name="ano_semestre"]').val();
        var id_ordem_servico = $('#form_escola [name="id_ordem_servico"]').val();

        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/montar_dados_escola') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_contrato': id_contrato,
                'ano_semestre': ano_semestre,
                'id_ordem_servico': id_ordem_servico
            },
            'beforeSend': function () {
                $('#form_escola [name="contrato"], #form_escola [name="ano_semestre"], #form_escola [name="id_ordem_servico"]').prop('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form_escola [name="ano_semestre"]').html($(json.ano_semestre).html());
                    $('#form_escola [name="id_ordem_servico"]').html($(json.ordens_servico).html());
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#form_escola [name="contrato"], #form_escola [name="ano_semestre"], #form_escola [name="id_ordem_servico"]').prop('disabled', false);
            }
        });
    }


    function save() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/ordem_servico/ajax_add') ?>';
        } else {
            url = '<?= site_url('ei/ordem_servico/ajax_update') ?>';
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
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                if (textStatus) {
                    alert(jqXHR.responseText);
                } else {
                    alert('Error adding / update data');
                }
            },
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveCopiaOs() {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/salvar_copia_os') ?>',
            'type': 'POST',
            'data': $('#form_copia_os').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveCopiaOS').text('Criando cópia(s)...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_copia_os').modal('hide');
                    atualizarFiltro();
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                if (textStatus) {
                    alert(jqXHR.responseText);
                } else {
                    alert('Error adding / update data');
                }
            },
            'complete': function () {
                $('#btnSaveCopiaOS').text('Criar cópia(s)').attr('disabled', false);
            }
        });
    }


    function saveEscolas() {
        $('.demo1 option:selected').show();
        demo1.bootstrapDualListbox('refresh', true);

        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/ajax_add_escola') ?>',
            'type': 'POST',
            'data': $('#form_escolas').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEscolas').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_escolas').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                if (textStatus) {
                    alert(jqXHR.responseText);
                } else {
                    alert('Error adding / update data');
                }
            },
            'complete': function () {
                $('#btnSaveEscolas').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveEscola() {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/salvar_escola') ?>',
            'type': 'POST',
            'data': $('#form_escola').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveEscola').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_escola').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                if (textStatus) {
                    alert(jqXHR.responseText);
                } else {
                    alert('Error adding / update data');
                }
            },
            'complete': function () {
                $('#btnSaveEscola').text('Salvar').attr('disabled', false);
            }
        });
    }


    function saveProfissional() {
        $.ajax({
            'url': '<?= site_url('ei/ordem_servico/ajax_add_profissional') ?>',
            'type': 'POST',
            'data': $('#form_profissional').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveProfissional').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_profissional').modal('hide');
                    reloadTable();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                if (textStatus) {
                    alert(jqXHR.responseText);
                } else {
                    alert('Error adding / update data');
                }
            },
            'complete': function () {
                $('#btnSaveProfissional').text('Salvar').attr('disabled', false);
            }
        });
    }


    function deleteOs(id, recursao = false) {
        if (recursao) {
            var senha_exclusao = prompt('Deseja remover a ordem de serviço? \nUma vez removida, a ordem de serviço não poderá ser recuperada!\n\nSenha inválida! Digite novamente a senha para realizar a exclusão da OS');
        } else {
            var senha_exclusao = prompt('Deseja remover a ordem de serviço? \nUma vez removida, a ordem de serviço não poderá ser recuperada!\n\nDigite a senha para realizar a exclusão da OS');
        }
        if (senha_exclusao !== null) {
            $.ajax({
                'url': '<?= site_url('ei/ordem_servico/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {
                    'id': id,
                    'senha_exclusao': senha_exclusao
                },
                'success': function (json) {
                    if (json.acesso_negado) {
                        deleteOs(id, true);
                    } else {
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }


    function deleteCurso(id) {
        if (confirm('Deseja remover o curso?')) {
            $.ajax({
                'url': '<?= site_url('ei/ordem_servico/ajax_delete_curso') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });

        }
    }


    function reloadTable() {
        table.ajax.reload(null, false);
        setPdfAtributes();
    }


    function alunos(id_escola) {
        var logado = <?= $this->session->userdata('logado') ? 'true' : 'false'; ?>;
        if (logado) {
            window.open("<?= site_url('ei/ordem_servico_alunos/gerenciar'); ?>/" + id_escola, 'Profissionais', 'STATUS=NO, TOOLBAR=NO, LOCATION=NO, DIRECTORIES=NO, RESISABLE=NO, SCROLLBARS=YES, TOP=100, LEFT=250, WIDTH=1010, HEIGHT=500');
        } else {
            window.open("<?= site_url('home/sair'); ?>");
        }
    }


    function profissionais(id_escola) {
        var logado = <?= $this->session->userdata('logado') ? 'true' : 'false'; ?>;
        if (logado) {
            window.open("<?= site_url('ei/ordem_servico_profissionais/gerenciar'); ?>/" + id_escola, 'Alunos', 'STATUS=NO, TOOLBAR=NO, LOCATION=NO, DIRECTORIES=NO, RESISABLE=NO, SCROLLBARS=YES, TOP=80, LEFT=180, WIDTH=1130, HEIGHT=560');
        } else {
            window.open("<?= site_url('home/sair'); ?>");
        }
    }


    function setPdfAtributes() {
        let search = '';
        let q = new Array();

        $('#busca select').each(function (i, v) {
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

        $('#pdf').prop('href', "<?= site_url('ei/relatorios/pdf_mapa_escolas_x_alunos'); ?>" + search);
        $('#pdf2').prop('href', "<?= site_url('ei/relatorios/mapa_completo_escolas_x_alunos'); ?>" + search);
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
