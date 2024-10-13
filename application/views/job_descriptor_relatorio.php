<?php require_once 'header.php'; ?>

<style>
    /*    .modal, .modal-backdrop {
            overflow: auto;
            height: 100%;
        }
        #main-content .modal, .modal-backdrop {
            position: absolute;
        }
        #main-content .modal-backdrop {
            z-index: 1001;
        }
        .wrapper {
            overflow: auto;
            position:relative;
            height: 90%;
            min-height: 600px;
        }
        #main-content {
            height: 100%;
        }*/
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <div style="color: #000;">
            <table class="table table-condensed pdi">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="4">
                        <div class="row">
                            <div class="col-sm-12">
                                <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                                     style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                <p class="text-left">
                                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>"
                                         align="left"
                                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                </p>
                                <?php if ($this->session->userdata('tipo') == 'empresa'): ?>
                                    <div style="float:right">
                                        <a class="btn btn-sm btn-info"
                                           href="<?= site_url('job_descriptor_relatorio/pdf/' . $this->uri->rsegment(3)); ?>"
                                           title="Exportar PDF" target="_blank"><i
                                                    class="glyphicon glyphicon-download-alt"></i>
                                            Exportar
                                            PDF</a>
                                        <button class="btn btn-sm btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                    </div>
                                <?php else: ?>
                                    <div style="float:right">
                                        <a class="btn btn-sm btn-info"
                                           href="<?= site_url('job_descriptor_relatorio/pdf_individual/' . $this->uri->rsegment(3)); ?>"
                                           title="Exportar PDF" target="_blank"><i
                                                    class="glyphicon glyphicon-download-alt"></i>
                                            Exportar
                                            PDF</a>
                                        <button class="btn btn-sm btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </th>
                </tr>
                <tr>
                    <th colspan="4" class="text-center">
                        <?php if ($is_pdf == false): ?>
                            <h2 class="text-center">DESCRITIVO DE CARGO-FUNÇÃO</h2>
                        <?php else: ?>
                            <h3 class="text-center">DESCRITIVO DE CARGO-FUNÇÃO</h3>
                        <?php endif; ?>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr style='border-top: 5px solid #ddd;'>
                    <td>
                        <div class="form-inline">
                            <?php if (is_array($usuarios)): ?>
                                <label class="control-label">Respondente(s)</label>
                                <?= form_dropdown('id_usuario', $usuarios, isset($usuarios['Agrupados']['consolidado']) ? 'consolidado' : '', 'class="form-control input-sm" autocomplete="off"'); ?>
                            <?php else: ?>
                                <strong>Respondente: </strong><?= $usuarios; ?>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td colspan="3">
                        <div class="row">
                            <?php if ($this->session->userdata('tipo') == 'empresa'): ?>
                                <div class="col-sm-12 text-right">
                                    <button type="button" class="btn btn-sm btn-success" id="btnCriarConsolidado"
                                            onclick="criarConsolidado();"
                                        <?= $id_consolidado ? 'style="display: none"' : '' ?>>
                                        <i class="glyphicon glyphicon-plus"></i> Criar consolidado para edição
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success" id="btnRestaurarConsolidado"
                                            onclick="restaurarConsolidado();"
                                        <?= $id_consolidado ? '' : 'style="display: none"' ?>>
                                        <i class="glyphicon glyphicon-pencil"></i> Restaurar consolidado
                                    </button>
                                    <button type="button" class="btn btn-sm btn-info" id="btnEditarConsolidado"
                                            onclick="editarConsolidado();" style="display: none;">
                                        <i class="glyphicon glyphicon-pencil"></i> Editar consolidado
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success" id="btnSalvarConsolidado"
                                            onclick="salvarConsolidado(true);" style="display: none;">
                                        <i class="glyphicon glyphicon-floppy-disk"></i> Salvar e continuar
                                    </button>
                                    <button type="button" class="btn btn-sm btn-success" id="btnSalvarConsolidado2"
                                            onclick="salvarConsolidado();" style="display: none;">
                                        <i class="glyphicon glyphicon-floppy-disk"></i> Salvar e sair
                                    </button>
                                    <button type="button" class="btn btn-sm btn-default" id="btnCancelarConsolidado"
                                            onclick="cancelarConsolidado();" style="display: none">Cancelar
                                    </button>
                                    <button type="button" class="btn btn-sm btn-danger" id="btnLimparConsolidado"
                                            onclick="limparConsolidado();"
                                        <?= $id_consolidado ? '' : 'style="display: none"' ?>>
                                        <i class="glyphicon glyphicon-trash"></i> Limpar consolidado
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="col-sm-12 text-right">
                                    <?php if (empty($jobDescriptor->versao_homologada)): ?>
                                        <button type="button" class="btn btn-sm btn-info" id="btnEditarConsolidado"
                                                onclick="editarIndividual();"
                                            <?= $id_consolidado ? '' : 'style="display: none"' ?>>
                                            <i class="glyphicon glyphicon-pencil"></i> Editar descritivo
                                        </button>
                                        <button type="button" class="btn btn-sm btn-success" id="btnSalvarConsolidado"
                                                onclick="salvarIndividual();" style="display: none;">
                                            <i class="glyphicon glyphicon-floppy-disk"></i> Salvar descritivo
                                        </button>
                                        <button type="button" class="btn btn-sm btn-default" id="btnCancelarConsolidado"
                                                onclick="cancelarConsolidado();" style="display: none">Cancelar
                                        </button>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                </tbody>
                <tr style='border-top: 5px solid #ddd;'>
                    <td><strong>Cargo:</strong> <?= $jobDescriptor->cargo ?></td>
                    <td><strong>Função:</strong> <?= $jobDescriptor->funcao ?></td>
                    <td><strong>CBO:</strong> <?= $jobDescriptor->cbo ?></td>
                    <td><strong>Versão:</strong> <?= $jobDescriptor->versao ?></td>
                </tr>
            </table>

            <br/>
            <div>
                <form action="#" id="form" class="form-horizontal" autocomplete="off">
                    <input type="hidden" name="id_descritor" value="<?= $this->uri->rsegment(3, null); ?>">
                    <?php foreach ($estruturas as $estrutura => $titulo): ?>
                        <table id="<?= $estrutura; ?>" class="table table-striped table-bordered"
                               style="width: 100%; border-radius: 0 !important;">
                            <thead>
                            <tr class="success">
                                <th style="width: 100%; font-size: 16px; font-weight: bold;"><?= $titulo; ?></th>
                                <th nowrap>
                                    <button type="button" class="btn btn-xs btn-success btnSalvarConsolidado"
                                            onclick="salvarConsolidado(true);" style="display: none;">
                                        <i class="glyphicon glyphicon-floppy-disk"></i> Salvar e continuar
                                    </button>
                                    <button type="button" class="btn btn-xs btn-success btnSalvarConsolidado2"
                                            onclick="salvarConsolidado();" style="display: none;">
                                        <i class="glyphicon glyphicon-floppy-disk"></i> Salvar e sair
                                    </button>
                                </th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr>
                                <td colspan="2" class="modo_individual" style="display: block;">
                                    <?php if (isset($respondentes[$estrutura])): ?>
                                        <?php foreach ($respondentes[$estrutura] as $id_usuario => $descritivo): ?>
                                            <div class="respondente_individual respondente_<?= $id_usuario; ?>">
                                                <?php if (strlen($descritivo) > 0): ?>
                                                    <p><?= nl2br($descritivo); ?></p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    <div class="respondente_consolidado consolidado_<?= $estrutura; ?>"
                                         style="<?= 'display: ' . (empty($jobDescriptor->versao_homologada) ? 'none' : 'block'); ?>">
                                        <p><?= nl2br($consolidado[$estrutura]); ?></p>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="2" class="modo_consolidado" style="display: none;">
                                    <textarea name="<?= $estrutura; ?>" rows="10"
                                              class="form-control"><?= nl2br($consolidado[$estrutura]); ?></textarea>
                                </td>
                            </tr>
                            </tbody>
                        </table>
                    <?php endforeach; ?>
                </form>
            </div>

        </div>
    </section>
</section>

<script>

    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - DESCRITIVO DE CARGO-FUNÇÃO';
    });

</script>

<?php require_once 'end_js.php'; ?>

<script src="<?= base_url('assets/js/ckeditor/ckeditor.js') ?>"></script>
<script src="<?= base_url('assets/js/ckeditor/adapters/jquery.js') ?>"></script>

<script>

    let id_consolidado = '<?= $id_consolidado ?>';

    $(document).ready(function () {
        $('[name="id_usuario"]').trigger('change');
    });

    $('[name="id_usuario"]').on('change', function () {
        if (this.value.length === 0) {
            $('.respondente_individual').show();
            $('.respondente_consolidado').hide();
            if (id_consolidado.length > 0) {
                $('#btnRestaurarConsolidado').show();
                $('#btnCriarConsolidado, #btnEditarConsolidado').hide();
            } else {
                $('#btnCriarConsolidado').show();
                $('#btnRestaurarConsolidado, #btnLimparConsolidado').hide();
            }
        } else if (this.value === 'consolidado') {
            $('.respondente_individual').hide();
            $('.respondente_consolidado').show();
            $('#btnRestaurarConsolidado').hide();
            if (id_consolidado.length > 0) {
                $('#btnEditarConsolidado').show();
                $('#btnCriarConsolidado').hide();
            } else {
                $('#btnCriarConsolidado').show();
                $('#btnEditarConsolidado').hide();
            }
        } else {
            $('.respondente_individual, .respondente_consolidado').hide();
            $('.respondente_' + this.value).show();
        }
    });

    $("#form textarea").ckeditor({
        'height': '100',
        'fontSize_defaultLabel': '14',
        'toolbar': [
            ['Source', 'Bold', 'Italic', 'Underline', '-', 'Undo', 'Redo', '-',
                'Outdent', 'Indent', 'NumberedList', 'BulletedList', '-',
                'JustifyLeft', 'JustifyCenter', 'JustifyRight', 'JustifyBlock', '-',
                'Link', 'Smiley', 'TextColor', 'BGColor', '-', 'Font', 'FontSize'
            ]
        ],
        'removePlugins': 'elementspath'
    });


    function criarConsolidado() {
        $.ajax({
            'url': '<?= site_url('job_descriptor_respondentes/ajax_add_consolidado') ?>',
            'type': "POST",
            'data': {
                'id_descritor': '<?= $this->uri->rsegment(3, 0); ?>'
            },
            'dataType': "json",
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $.each(json.retorno, function (key, value) {
                        $('#form .consolidado_' + key).html('<p>' + value + '</p>');
                        $('#form .modo_consolidado [name="' + key + '"]').val(value);
                    });

                    id_consolidado = '<?= $this->uri->rsegment(3, 0); ?>';

                    $('[name="id_usuario"]').val('consolidado').trigger('change');
                    $('#btnEditarConsolidado, #btnLimparConsolidado').show();
                    $('#btnCriarConsolidado, #btnRestaurarConsolidado, #btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado').hide();
                    $('.btnSalvarConsolidado, .btnSalvarConsolidado2').hide();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function restaurarConsolidado() {
        $.ajax({
            'url': '<?= site_url('job_descriptor_respondentes/ajax_update_consolidado') ?>',
            'type': "POST",
            'data': {
                'id_descritor': '<?= $this->uri->rsegment(3, 0); ?>'
            },
            'dataType': "json",
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $.each(json.retorno, function (key, value) {
                        $('#form .consolidado_' + key).html('<p>' + value + '</p>');
                        $('#form .modo_consolidado [name="' + key + '"]').val(value);
                    });

                    $('#btnEditarConsolidado, #btnLimparConsolidado').show();
                    $('#btnCriarConsolidado, btnRestaurarConsolidado, #btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado').hide();
                    $('.btnSalvarConsolidado, .btnSalvarConsolidado2').hide();
                    $('[name="id_usuario"]').val('consolidado').trigger('change');
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function editarIndividual() {
        $.ajax({
            'url': '<?= site_url('job_descriptor_relatorio/editar_individual') ?>',
            'type': "POST",
            'data': {
                'id_descritor': '<?= $this->uri->rsegment(3, 0); ?>'
            },
            'dataType': "json",
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form [name="' + key + '"]').val(value);
                    });
                    $('#btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado, .modo_consolidado').show();
                    $('#btnCriarConsolidado, btnRestaurarConsolidado, #btnEditarConsolidado, #btnLimparConsolidado, .modo_individual').hide();
                    $('.btnSalvarConsolidado, .btnSalvarConsolidado2').show();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function editarConsolidado() {
        $.ajax({
            'url': '<?= site_url('job_descriptor_respondentes/ajax_edit_consolidado') ?>',
            'type': "POST",
            'data': {
                'id_descritor': '<?= $this->uri->rsegment(3, 0); ?>'
            },
            'dataType': "json",
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $.each(json, function (key, value) {
                        $('#form [name="' + key + '"]').val(value);
                    });
                    $('#btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado, .modo_consolidado').show();
                    $('#btnCriarConsolidado, btnRestaurarConsolidado, #btnEditarConsolidado, #btnLimparConsolidado, .modo_individual').hide();
                    $('.btnSalvarConsolidado, .btnSalvarConsolidado2').show();
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function salvarIndividual() {
        $.ajax({
            'url': '<?= site_url('job_descriptor_relatorio/salvar_individual') ?>',
            'type': "POST",
            'data': $('#form').serialize(),
            'dataType': "json",
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $.each($('#form').serializeArray(), function (i, elem) {
                        $('table#' + elem.name + ' tbody tr td.modo_individual p').html(elem.value);
                    });
                    $('#btnEditarConsolidado, #btnLimparConsolidado, .modo_individual').show();
                    $('#btnCriarConsolidado, btnRestaurarConsolidado, #btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado, .modo_consolidado').hide();
                    $('.btnSalvarConsolidado, .btnSalvarConsolidado2').hide();

                    // $.each('.respondente_consolidado');
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function salvarConsolidado(continuar_edicao = false) {
        $.ajax({
            'url': '<?= site_url('job_descriptor_respondentes/ajax_update_consolidado') ?>',
            'type': "POST",
            'data': $('#form').serialize(),
            'dataType': "json",
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    $.each($('#form').serializeArray(), function (i, elem) {
                        $('table#' + elem.name + ' tbody tr td.modo_individual div.respondente_consolidado').html(elem.value);
                    });

                    if (continuar_edicao) {
                        editarConsolidado();
                    } else {
                        $('#btnEditarConsolidado, #btnLimparConsolidado, .modo_individual').show();
                        $('#btnCriarConsolidado, btnRestaurarConsolidado, #btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado, .modo_consolidado').hide();
                        $('.btnSalvarConsolidado, .btnSalvarConsolidado2').hide();
                    }
                    // $.each('.respondente_consolidado');
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function cancelarConsolidado() {
        $('#btnEditarConsolidado, #btnLimparConsolidado, .modo_individual').show();
        $('#btnCriarConsolidado, btnRestaurarConsolidado, #btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado, .modo_consolidado').hide();
        $('.btnSalvarConsolidado, .btnSalvarConsolidado2').hide();
    }


    function limparConsolidado() {
        $.ajax({
            'url': '<?= site_url('job_descriptor_respondentes/ajax_delete_consolidado') ?>',
            'type': "POST",
            'data': {
                'id_descritor': '<?= $this->uri->rsegment(3, 0); ?>'
            },
            'dataType': "json",
            'success': function (json) {
                if (json.status) //if success close modal and reload ajax table
                {
                    id_consolidado = '';

                    $('#btnEditarConsolidado, #btnSalvarConsolidado, #btnSalvarConsolidado2, #btnCancelarConsolidado, #btnLimparConsolidado, .modo_consolidado').hide();
                    $('.btnSalvarConsolidado, .btnSalvarConsolidado2').hide();
                    $('#btnCriarConsolidado, btnRestaurarConsolidado, .modo_individual').show();
                    $('.respondente_consolidado p').html('');
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }

</script>

<?php require_once 'end_html.php'; ?>
