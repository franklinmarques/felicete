<?php require_once 'header.php'; ?>

<style>
    div.dataTables_wrapper div.dataTables_processing {
        position: absolute;
        top: 50%;
        left: 50%;
        width: 200px;
        font-weight: bold;
        margin-left: -100px;
        margin-top: -26px;
        text-align: center;
        padding: 1em 0;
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
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <div style="color: #000;">
            <table class="table table-condensed pdi">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="3">
                        <div class="row">
                            <div class="col-sm-12">
                                <img src="<?= base_url('imagens/usuarios/' . $foto) ?>" align="left"
                                     style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                <p class="text-left">
                                    <img src="<?= base_url('imagens/usuarios/' . $foto_descricao) ?>" align="left"
                                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                </p>
                            </div>
                        </div>
                    </th>
                </tr>
                <tr>
                    <th colspan="2">
                        <?php if ($is_pdf == false): ?>
                            <h2 class="text-center"><strong>RELATÓRIO DE DOCUMENTOS</strong></h2>
                        <?php else: ?>
                            <h3 class="text-center"><strong>RELATÓRIO DE DOCUMENTOS</strong></h3>
                        <?php endif; ?>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr style='border-top: 5px solid #ddd;'>
                    <td>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label">Tipos</label>
                                <?= form_dropdown('tipos', $tipos, '', 'id="tipo" class="form-control input-sm filtro" onchange="reloadTable();" autocomplete="off"') ?>
                            </div>
                            <div class="col-md-8">
                                <label>&nbsp;</label><br>
                                <button type="button" id="pesquisar" class="btn btn-sm btn-default"><i
                                            class="glyphicon glyphicon-refresh"></i> Atualizar
                                </button>
                                <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">Limpar
                                </button>
                                <?php if ($is_pdf == false): ?>
                                    <a id="pdf" class="btn btn-sm btn-info" style="float:right;" target="_blank"
                                       href="<?= site_url('usuario_documentos/pdf'); ?>" title="Imprimir"><i
                                                class="fa fa-print"></i> Imprimir</a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label">Departamento</label>
                                <?= form_dropdown('depto', $deptos, '', 'id="depto" class="form-control input-sm filtro" onchange="reloadTable();" autocomplete="off"') ?>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label">Área</label>
                                <?= form_dropdown('area', ['' => 'Todas'], '', 'id="area" class="form-control input-sm filtro" onchange="reloadTable();" autocomplete="off"') ?>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label">Setor</label>
                                <?= form_dropdown('setor', ['' => 'Todos'], '', 'id="setor" class="form-control input-sm filtro" onchange="reloadTable();" autocomplete="off"') ?>
                            </div>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>

            <table id="table" class="table table-striped table-condensed" style="width: 100%;">
                <thead>
                <tr>
                    <th>Funcionário</th>
                    <th>Tipo</th>
                    <th>Documento</th>
                    <th>Observações</th>
                    <th class="text-center">Ações</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
            </table>

        </div>

        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <h3 class="modal-title">Formulario de Documento do Colaborador</h3>
                    </div>
                    <div class="modal-body form">
                        <form action="#" id="form" class="form-horizontal ajax-upload"
                              enctype="multipart/form-data"
                              autocomplete="off">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="control-label">Tipo</label>
                                        <select name="id_tipo" class="form-control">
                                            <option value="">selecione...</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="control-label">Descrição</label>
                                        <input name="descricao" placeholder="Descrição" class="form-control"
                                               type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="control-label text-nowrap">Arquivo (.jpeg, .jpg, .png ou
                                            .pdf)</label>
                                        <div id="arquivo" class="fileinput input-group"
                                             data-provides="fileinput">
                                            <div class="form-control" data-trigger="fileinput">
                                                <i class="glyphicon glyphicon-file fileinput-exists"></i>
                                                <span class="fileinput-filename"></span>
                                            </div>
                                            <div class="input-group-addon btn btn-default btn-file" name="">
                                                <span class="fileinput-new">Selecionar arquivo</span>
                                                <span class="fileinput-exists">Alterar</span>
                                                <input type="file" accept=".jpeg,.jpg,.png,.pdf" name="arquivo"/>
                                            </div>
                                            <a href="#" data-dismiss="fileinput"
                                               class="input-group-addon btn btn-default fileinput-exists">Limpar</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-12">
                                        <label class="control-label">Observações</label>
                                        <textarea name="observacoes" class="form-control" rows="2"></textarea>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="saveDocumento()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal_form_visualizacao" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="btn btn-default" style="float:right;" data-dismiss="modal">Fechar
                        </button>
                        <h3 class="modal-title">Visualização de Documento do Colaborador</h3>
                    </div>
                    <div class="modal-body form">
                        <iframe id="documento_visualizacao" src=""
                                style="width:100%; height:calc(100vh - 80px); margin:0; border: 0;"></iframe>
                    </div>
                </div>
            </div>
        </div>

    </section>
</section>

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css') ?>" rel="stylesheet">

<!-- Js -->
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.fileDownload-master/src/Scripts/jquery.fileDownload.js') ?>"></script>

<script>

    let table;

    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Relatório de Documentos';

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('usuario_documentos/ajax_list') ?>',
                'type': 'POST',
                'timeout': 9000,
                'data': function (d) {
                    d.tipo = $('#tipo').val();
                    d.depto = $('#depto').val();
                    d.area = $('#area').val();
                    d.setor = $('#setor').val();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#area').html($(json.areas).html());
                    $('#setor').html($(json.setores).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '25%',
                    'targets': [0, 1, 2, 3]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'rowsGroup': [0, -1],
            'preDrawCallback': function () {
                $('#pdf').addClass('disabled');
            },
            'drawCallback': function () {
                setPdfAtributes();
                $('#pdf').removeClass('disabled');
            }
        });
    });

    $('#pesquisar').on('click', function () {
        reloadTable();
    });

    $('#limpa_filtro').on('click', function () {
        $(".filtro").val('');
        reloadTable();
    });


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function setPdfAtributes() {
        let search = '';
        let q = [];

        $('.filtro').each(function (i, v) {
            if (v.value.length > 0 && (v.value !== 'Todos' || v.value !== 'Todas')) {
                q[i] = v.name + "=" + v.value;
            }
        });
        if (table.order().length > 0) {
            $(table.order()).each(function (i, value) {
                q[q.length] = 'order[' + i + '][column]=' + value[0];
                q[q.length] = '&order[' + i + '][dir]=' + value[1];
            });
        }
        if (table.search().length > 0) {
            q[q.length] = 'search[value]=' + table.search();
        }

        q = q.filter(function (v) {
            return v.length > 0;
        });
        if (q.length > 0) {
            search = '/q?' + q.join('&');
        }
        $('#pdf').prop('href', '<?= site_url('usuario_documentos/pdf') ?>' + search);
    }


    function editDocumento(id) {
        $.ajax({
            'url': '<?= site_url('usuario_documentos/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id': id
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#form [name="id"]').val(json.id);
                    $('#form [name="id_tipo"]').html($(json.tipos).html());
                    $('#form [name="descricao"]').val(json.descricao);
                    $('#form [name="observacoes"]').val(json.observacoes);
                    $('#form .help-inline').html('<i class="fa fa-file"></i> Arquivo atual: ' + json.arquivo);

                    if (json.arquivo) {
                        $('#arquivo').removeClass('fileinput-new').addClass('fileinput-exists')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val(json.arquivo);
                        $('#arquivo .fileinput-filename').html(json.arquivo);
                    } else {
                        $('#arquivo').removeClass('fileinput-exists').addClass('fileinput-new')
                            .fileinput({'name': 'arquivo'}).find('[type="hidden"]').val('');
                        $('#arquivo .fileinput-filename').html('');
                    }

                    $('#modal_form').modal('show');
                    $('#main-content .modal-title').text('Editar documento');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function saveDocumento() {
        $.ajax({
            'url': '<?= site_url('usuario_documentos/ajax_save') ?>',
            'type': 'POST',
            'data': new FormData($('#form')[0]),
            'dataType': 'json',
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.retorno === 0) {
                    alert(json.aviso);
                } else if (json.retorno === 1) {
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


    function deleteDocumento(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('usuario_documentos/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function visualizarDocumento(id) {
        $.ajax({
            'url': '<?= site_url('usuario_documentos/visualizar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#main-content .modal-title').text('Visualizar Documento');
                $('#documento_visualizacao').attr('src', json.url_arquivo);
                $('#modal_form_visualizacao').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error deleting data');
            }
        });
    }


    function downloadDocumento(id) {
        $.fileDownload('<?= site_url('usuario_documentos/download') ?>', {
            httpMethod: "POST",
            data: {id: id}
        });
    }

</script>

<?php require_once 'end_html.php'; ?>
