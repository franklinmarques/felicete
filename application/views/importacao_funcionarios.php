<?php require_once 'header.php'; ?>

<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <section class="panel">
                    <header class="panel-heading">
                        <i class="fa fa-plus"></i> Importar funcionários
                    </header>
                    <div class="panel-body">
                        <?= form_open_multipart('importacao_funcionarios/importar', 'data-aviso="alert" class="form-horizontal ajax-upload"') ?>
                        <div class="form-group">
                            <label class="col-sm-3 col-lg-2 control-label">Arquivo (*.csv)</label>
                            <div class="col-sm-7 col-lg-7 controls">
                                <div class="fileinput fileinput-new input-group" data-provides="fileinput">
                                    <div class="form-control" data-trigger="fileinput">
                                        <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                        <span class="fileinput-filename"></span>
                                    </div>
                                    <span class="input-group-addon btn btn-default btn-file">
                                        <span class="fileinput-new">Selecionar arquivo</span>
                                        <span class="fileinput-exists">Alterar</span>
                                        <input type="file" name="arquivo" accept=".csv"/>
                                    </span>
                                    <a href="#" class="input-group-addon btn btn-default fileinput-exists"
                                       data-dismiss="fileinput">Remover</a>
                                </div>
                            </div>
                            <button type="submit" name="submit" class="btn btn-success">
                                <i class="fa fa-upload"></i> Importar
                            </button>
                            <a href="<?= base_url('importacao_funcionarios/baixar_modelo_importacao') ?>"
                               target="_blank"
                               class="btn btn-info">
                                <i class="fa fa-download"></i> Baixar modelo
                            </a>
                        </div>
                        <?= form_close() ?>
                    </div>
                </section>
            </div>
        </div>

        <div>
            <!-- Nav tabs -->
            <ul class="nav nav-tabs" role="tablist">
                <li role="presentation" class="active"><a href="#instrucoes" aria-controls="instrucoes" role="tab"
                                                          data-toggle="tab"><strong>Instruções</strong></a></li>
                <li role="presentation"><a href="#localidades" aria-controls="localidades" role="tab" data-toggle="tab"><strong>Cod.
                            estados/cidades</strong></a>
                </li>
                <li role="presentation"><a href="#estruturas" aria-controls="estruturas" role="tab"
                                           data-toggle="tab"><strong>Cod. estruturas organizacionais</strong></a></li>
                <li role="presentation"><a href="#cargos_funcoes" aria-controls="cargos_funcoes" role="tab"
                                           data-toggle="tab"><strong>Cod. cargos/funções</strong></a></li>
            </ul>

            <br>

            <!-- Tab panes -->
            <div class="tab-content">
                <div role="tabpanel" class="tab-pane active" id="instrucoes">

                    <div class="row">
                        <div class="col-md-5">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <i class="fa fa-comment-o"></i> Instruções para geração e importação do arquivo
                                </div>
                                <div class="panel-body">
                                    <p> 1. Abra o aplicativo do excel e delete as planilhas (abas) extras, deixando
                                        somente uma planilha ativa.</p>
                                    <p> 2. Identifique a primeira linha conforme o exemplo ao lado: funcionário(a),
                                        e-mail, data de admissão...</p>
                                    <p> 3. Preencha as colunas correspondentes com os dados dos funcionários conforme o
                                        exemplo ao lado.</p>
                                    <p> 4. Salve o arquivo com .csv (separado por (,) vírgulas).</p>
                                    <p> 5. Clique no botão escolher arquivo e selecione o arquivo desejado, em seguida
                                        clique no botão importar.</p>
                                    <p> 6. A plataforma importará os dados e apresentará uma mensagem de sucesso de
                                        importação.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <section class="panel panel-default">
                                <header class="panel-heading">
                                    <i class="fa fa-file-excel-o"></i> Exemplo de arquivo
                                </header>
                                <div class="panel-body">
                                    <section id="unseen">
                                        <div class='table-responsive'>
                                            <table class="table table-bordered table-striped table-condensed"
                                                   style='margin-bottom: 0px'>
                                                <thead>
                                                <tr>
                                                    <th>Funcionário</th>
                                                    <th nowrap>Data de nascimento</th>
                                                    <th>Sexo</th>
                                                    <th nowrap>Cód. cargo</th>
                                                    <th nowrap>Cód. função</th>
                                                    <th>RG</th>
                                                    <th>CPF</th>
                                                    <th>CNPJ</th>
                                                    <th>PIS</th>
                                                    <th>CEP</th>
                                                    <th>Endereço</th>
                                                    <th>Número</th>
                                                    <th>Bairro</th>
                                                    <th nowrap>Cód. cidade</th>
                                                    <th nowrap>Cód. estado</th>
                                                    <th nowrap>Telefone <span style="color: red;">**</span></th>
                                                    <th>E-mail</th>
                                                    <th>Senha</th>
                                                    <th>E-mail anterior</th>
                                                    <th>Contrato</th>
                                                    <th nowrap>Centro de custo</th>
                                                    <th nowrap>Tipo de vínculo</th>
                                                    <th nowrap>Cód. departamento</th>
                                                    <th nowrap>Cód. área/cliente</th>
                                                    <th nowrap>Cód. setor/unidade</th>
                                                    <th nowrap>Nome da mãe</th>
                                                    <th nowrap>Nome do pai</th>
                                                    <th>Município</th>
                                                    <th>Local de trabalho</th>
                                                    <th>Matrícula</th>
                                                    <th nowrap>Nível de acesso</th>
                                                    <th nowrap>Data de admissão</th>
                                                    <th>Status</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                <tr>
                                                    <td>nomefuncionario1</td>
                                                    <td class='text-center'>DD/MM/AAAA</td>
                                                    <td>M/F</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>funcionario1@suaempresa.com.br</td>
                                                    <td>senha1</td>
                                                    <td>funcionario1_old@suaempresa.com.br</td>
                                                    <td></td>
                                                    <td></td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                    <td>Produção</td>
                                                    <td>Estoque</td>
                                                    <td>1</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                    <td class='text-center'>DD/MM/AAAA</td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                </tr>
                                                <tr>
                                                    <td>nomefuncionario2</td>
                                                    <td class='text-center'>DD/MM/AAAA</td>
                                                    <td>M/F</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>funcionario2@suaempresa.com.br</td>
                                                    <td>senha2</td>
                                                    <td>funcionario2_old@suaempresa.com.br</td>
                                                    <td></td>
                                                    <td></td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                    <td>Comercial</td>
                                                    <td nowrap>Vendas internas</td>
                                                    <td>2</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                    <td class='text-center'>DD/MM/AAAA</td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                </tr>
                                                <tr>
                                                    <td>nomefuncionario3</td>
                                                    <td class='text-center'>DD/MM/AAAA</td>
                                                    <td>M/F</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td>funcionario3@suaempresa.com.br</td>
                                                    <td>senha3</td>
                                                    <td>funcionario3_old@suaempresa.com.br</td>
                                                    <td></td>
                                                    <td></td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                    <td>Administrativo</td>
                                                    <td>Finanças</td>
                                                    <td>3</td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <td></td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                    <td class='text-center'>DD/MM/AAAA</td>
                                                    <th style="color: red;" nowrap> * OPÇÕES ABAIXO</th>
                                                </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <br>
                                        <div class='row'>
                                            <div class="col col-sm-6">
                                                <p style="color: red; font-weight: bold;"> * Níveis de acesso:</p>
                                                <ul style="color: red; font-weight: bold;">
                                                    <?php foreach ($niveisAcesso as $nivelAcesso) {
                                                        echo "<li>{$nivelAcesso}</li>";
                                                    } ?>
                                                </ul>
                                            </div>
                                            <div class="col col-sm-6">
                                                <p style="color: red; font-weight: bold;"> * Status:</p>
                                                <ul style="color: red; font-weight: bold;">
                                                    <li>Ativo</li>
                                                    <li>Em experiência</li>
                                                </ul>
                                                <br>
                                                <p style="color: red; font-weight: bold;"> * Tipos de vínculo:</p>
                                                <ul style="color: red; font-weight: bold;">
                                                    <?php foreach ($tiposVinculo as $tipoVinculo) {
                                                        echo "<li>{$tipoVinculo}</li>";
                                                    } ?>
                                                </ul>
                                                <br>
                                                <p style="color: red; font-weight: bold;"> ** Quando houver mais de um
                                                    telefone por
                                                    registro, é aconselhável separá-los por barra invertida (/).</p>
                                            </div>
                                        </div>
                                    </section>
                                </div>
                            </section>
                        </div>
                    </div>

                </div>
                <div role="tabpanel" class="tab-pane" id="localidades">

                    <div class="row form-group">
                        <div class="col col-md-4">
                            <label class="control-label">Filtrar por estado</label>
                            <?= form_dropdown('', $estados, $codUf, 'id="cod_uf" class="form-control input-sm" onchange="table_localidades.ajax.reload(null, false);"') ?>
                        </div>
                    </div>

                    <table id="table_localidades" class="table table-condensed table-bordered" style="width: 100%;">
                        <thead>
                        <tr class="active">
                            <th nowrap>Cód. municipal</th>
                            <th>Nome da cidade</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
                <div role="tabpanel" class="tab-pane" id="estruturas">

                    <div class="row form-group">
                        <div class="col col-md-4">
                            <label class="control-label">Filtrar por departamento</label>
                            <?= form_dropdown('', $departamentos, '', 'id="id_depto" class="form-control input-sm" onchange="table_estruturas.ajax.reload(null, false);"') ?>
                        </div>
                        <div class="col col-md-4">
                            <label class="control-label">Filtrar por área</label>
                            <select id="id_area" class="form-control input-sm"
                                    onchange="table_estruturas.ajax.reload(null, false);">
                                <option value="">Todos</option>
                            </select>
                        </div>
                    </div>

                    <table id="table_estruturas" class="table table-condensed table-bordered" style="width: 100%;">
                        <thead>
                        <tr class="active">
                            <th colspan="2" class="text-center">Departamentos</th>
                            <th colspan="2" class="text-center">Áreas</th>
                            <th colspan="2" class="text-center">Setores</th>
                        </tr>
                        <tr class="active">
                            <th>Código</th>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Nome</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
                <div role="tabpanel" class="tab-pane" id="cargos_funcoes">

                    <div class="row form-group">
                        <div class="col col-md-4">
                            <label class="control-label">Filtrar por cargo</label>
                            <?= form_dropdown('', $cargos, '', 'id="id_cargo" class="form-control input-sm" onchange="table_cargos_funcoes.ajax.reload(null, false);"') ?>
                        </div>
                    </div>

                    <table id="table_cargos_funcoes" class="table table-condensed table-bordered" style="width: 100%;">
                        <thead>
                        <tr class="active">
                            <th colspan="2" class="text-center">Cargos</th>
                            <th colspan="2" class="text-center">Funções</th>
                        </tr>
                        <tr class="active">
                            <th>Código</th>
                            <th>Nome</th>
                            <th>Código</th>
                            <th>Nome</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>

                </div>
            </div>

        </div>

        <!-- page end-->

    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Importar Funcionários';
    });
</script>

<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>

<script>

    let table_localidades, table_estruturas, table_cargos_funcoes;

    $(document).ready(function () {
        let url_language = '<?= base_url('assets/datatables/lang_pt-br.json'); ?>';

        table_localidades = $('#table_localidades').DataTable({
            'processing': true,
            'serverSide': true,
            'info': false,
            'lengthChange': false,
            'searching': false,
            'paging': false,
            'iDisplayLength': -1,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('importacao_funcionarios/ajax_list_localidades') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.cod_uf = $('#cod_uf').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-right',
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'targets': [1]
                }
            ]
        });

        table_estruturas = $('#table_estruturas').DataTable({
            'processing': true,
            'serverSide': true,
            'info': false,
            'lengthChange': false,
            'searching': false,
            'paging': false,
            'iDisplayLength': -1,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('importacao_funcionarios/ajax_list_estruturas') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_depto = $('#id_depto').val();
                    d.id_area = $('#id_area').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#id_area').html($(json.areas).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-right',
                    'targets': [0, 2, 4]
                },
                {
                    'width': '33%',
                    'targets': [1, 3, 5]
                }
            ],
            'rowsGroup': [0, 1, 2, 3, 4, 5]
        });

        table_cargos_funcoes = $('#table_cargos_funcoes').DataTable({
            'processing': true,
            'serverSide': true,
            'info': false,
            'lengthChange': false,
            'searching': false,
            'paging': false,
            'iDisplayLength': -1,
            'language': {
                'url': url_language
            },
            'ajax': {
                'url': '<?= site_url('importacao_funcionarios/ajax_list_cargos_funcoes') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_cargo = $('#id_cargo').val();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-right',
                    'targets': [0, 2]
                },
                {
                    'width': '50%',
                    'targets': [1, 3]
                }
            ],
            'rowsGroup': [0, 1, 2, 3]
        });

    });

    $(document).on('shown.bs.tab', function () {
        $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
    });

</script>

<?php require_once 'end_html.php'; ?>
