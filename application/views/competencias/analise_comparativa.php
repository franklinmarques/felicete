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
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <?php if ($is_pdf == false): ?>
            <div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #f5f5f5;">
                    <li class="active">Relatório de Análise Comparativa: <?= $avaliacao->nome ?></li>
                </ol>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <div class="row">
                                <div class="col-md-3">
                                    <label class="control-label">Filtrar por departamento</label>
                                    <?= form_dropdown('depto', $depto, '', 'class="form-control filtro input-sm"'); ?>
                                </div>
                                <div class="col-md-3">
                                    <label class="control-label">Filtrar por área</label>
                                    <?= form_dropdown('area', $area, '', 'class="form-control filtro input-sm"'); ?>
                                </div>
                                <div class="col-md-3">
                                    <label class="control-label">Filtrar por setor</label>
                                    <?= form_dropdown('setor', $setor, '', 'class="form-control filtro input-sm"'); ?>
                                </div>
                                <div class="col-md-3">
                                    <label>&nbsp;</label><br>
                                    <div class="btn-group" role="group" aria-label="...">
                                        <button type="submit" id="limpa_filtro" class="btn btn-sm btn-default">Limpar
                                            filtros
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col col-xs-12">
                        <p class="text-right">
                            <button type="button" id="gerar_comparativo" onclick="gerarComparativo()"
                                    class="btn btn-primary">Gerar comparativo
                            </button>
                            <a class="btn btn-default" onclick="history.back()"><i
                                        class="glyphicon glyphicon-circle-arrow-left"></i> Voltar</a>
                        </p>
                    </div>
                </div>
                <div class="form-body" style="padding: 0 20px 20px;">
                    <form action="#" id="form">
                        <input type="hidden" value="<?= $avaliacao->id ?>" name="id_avaliacao"/>
                        <div class="row form-group">
                            <?= form_multiselect('avaliados[]', $avaliadores, [], 'size="10" id="avaliados" class="demo2"') ?>
                        </div>
                    </form>
                </div>

            </div>
        <?php endif; ?>

        <table>
            <tr>
                <td>
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                </td>
                <td style="vertical-align: top;">
                    <p>
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </td>
            </tr>
        </table>
        <table class="table table-condensed avaliacao">
            <thead>
            <tr>
                <th colspan="3">
                    <?php if ($is_pdf == false): ?>
                        <h2 class="text-center">AVALIAÇÃO DE DESEMPENHO POR COMPETÊNCIAS</h2>
                        <h3 class="text-center">COMPARATIVO ENTRE COLABORADORES AVALIADOS</h3>
                    <?php else: ?>
                        <h3 class="text-center">AVALIAÇÃO DE DESEMPENHO POR COMPETÊNCIAS</h3>
                        <h4 class="text-center">COMPARATIVO ENTRE COLABORADORES AVALIADOS</h4>
                    <?php endif; ?>
                </th>
            </tr>
            </thead>
            <tbody>
            <tr style='border-top: 5px solid #ddd;'>
                <?php if ($is_pdf == false): ?>
                    <td>
                        <h5><strong>Avaliação: </strong><?= $avaliacao->nome ?></h5>
                        <h5><strong>Data atual: </strong><?= $data_atual ?></h5>
                    </td>
                    <td>
                        <h5><strong>Data início: </strong><?= $avaliacao->data_inicio ?></h5>
                        <h5><strong>Data término: </strong><?= $avaliacao->data_termino ?></h5>
                    </td>
                <?php else: ?>
                    <td>
                        <h6><strong>Avaliação: </strong><?= $avaliacao->nome ?></h6>
                        <h6><strong>Data atual: </strong><?= $data_atual ?></h6>
                    </td>
                    <td>
                        <h6><strong>Data início: </strong><?= $avaliacao->data_inicio ?></h6>
                        <h6><strong>Data término: </strong><?= $avaliacao->data_termino ?></h6>
                    </td>
                <?php endif; ?>
                <td class="text-right">
                    <?php if ($is_pdf == false): ?>
                        <a id="pdf" class="btn btn-sm btn-danger"
                           href="<?= site_url('competencias/relatorios/pdf_analise_comparativa/' . $this->uri->rsegment(3)); ?>"
                           title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i> Exportar PDF</a>
                    <?php endif; ?>
                </td>
            </tr>
            </tbody>
        </table>
        <div id="barchart_values"></div>
        <hr>
        <img id="buu" src="">
        <object>
            <div id='png'></div>
        </object>

        <?php foreach ($cargos as $competencias): ?>
            <?php foreach ($competencias as $competencia): ?>
                <section class="panel panel-default">
                    <div class="panel-heading no-border"
                         style="color: #333 !important; background-color: #f5f5f5 !important;">
                        <strong><?= $competencia->nome ?></strong></div>
                    <div class="panel-body" style="padding: 10px 15px;">

                        <?php foreach ($competencia->dimensao as $k => $dimensao): ?>
                            <table id="table_<?= $dimensao->id ?>" class="competencias table table-condensed">
                                <thead>
                                <tr class='success text-success'
                                    style="border-top: 1px solid #ddd; border-bottom: 1px solid #ddd;">
                                    <td colspan="7"><strong><?= $dimensao->nome ?></strong></td>
                                </tr>
                                <tr style="border-top: 1px solid #ddd; border-bottom: 1px solid #ddd;">
                                    <th class='text-left'>Colaborador</th>
                                    <th class='text-center'>Nível (<?= $dimensao->nivel ?>)</th>
                                    <th class='text-center'>Gap (%)</th>
                                    <th class='text-center'>Atitude (<?= $dimensao->atitude ?>)</th>
                                    <th class='text-center'>Gap (%)</th>
                                    <th class='text-center'>IDc (<?= $dimensao->IDc ?>)</th>
                                    <th class='text-center'>Gap (%)</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php if ($is_pdf): ?>
                                    <?php foreach ($dimensao->colaboradores as $colaborador): ?>
                                        <tr class='text-right'>
                                            <td class='text-left'><?= $colaborador->nome ?></td>
                                            <?php switch (true): case $colaborador->nivel === null: ?>
                                                <td class="text-muted">0</td>
                                                <td class="text-muted">0</td>
                                                <?php break; ?>
                                            <?php case $colaborador->nivel > $dimensao->nivel: ?>
                                                <td class="text-success"><strong><?= $colaborador->nivel ?></strong>
                                                </td>
                                                <td class="text-success"><strong><?= $colaborador->gapNivel ?></strong>
                                                </td>
                                                <?php break; ?>
                                            <?php case $colaborador->nivel < $dimensao->nivel: ?>
                                                <td class="text-danger"><strong><?= $colaborador->nivel ?></strong></td>
                                                <td class="text-danger"><strong><?= $colaborador->gapNivel ?></strong>
                                                </td>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <td><?= $colaborador->nivel ?></td>
                                                <td><?= $colaborador->gapNivel ?></td>
                                            <?php endswitch ?>

                                            <?php switch (true): case $colaborador->atitude === null: ?>
                                                <td class="text-muted">0</td>
                                                <td class="text-muted">0</td>
                                                <?php break; ?>
                                            <?php case $colaborador->atitude > $dimensao->atitude: ?>
                                                <td class="text-success"><strong><?= $colaborador->atitude ?></strong>
                                                </td>
                                                <td class="text-success">
                                                    <strong><?= $colaborador->gapAtitude ?></strong></td>
                                                <?php break; ?>
                                            <?php case $colaborador->atitude < $dimensao->atitude: ?>
                                                <td class="text-danger"><strong><?= $colaborador->atitude ?></strong>
                                                </td>
                                                <td class="text-danger"><strong><?= $colaborador->gapAtitude ?></strong>
                                                </td>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <td><?= $colaborador->atitude ?></td>
                                                <td><?= $colaborador->gapAtitude ?></td>
                                            <?php endswitch ?>

                                            <?php switch (true): case $colaborador->IDc === null: ?>
                                                <td class="text-muted">0</td>
                                                <td class="text-muted">0</td>
                                                <?php break; ?>
                                            <?php case $colaborador->IDc > $dimensao->IDc: ?>
                                                <td class="text-success"><strong><?= $colaborador->IDc ?></strong></td>
                                                <td class="text-success"><strong><?= $colaborador->gapIDc ?></strong>
                                                </td>
                                                <?php break; ?>
                                            <?php case $colaborador->IDc < $dimensao->IDc: ?>
                                                <td class="text-danger"><strong><?= $colaborador->IDc ?></strong></td>
                                                <td class="text-danger"><strong><?= $colaborador->gapIDc ?></strong>
                                                </td>
                                                <?php break; ?>
                                            <?php default: ?>
                                                <td><?= $colaborador->IDc ?></td>
                                                <td><?= $colaborador->gapIDc ?></td>
                                            <?php endswitch ?>

                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        <?php endforeach; ?>
                    </div>
                </section>
                <!--</div>-->
            <?php endforeach; ?>
        <?php endforeach; ?>

        <!-- page end-->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css'); ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Relatório de Análise Comparativa: ' + '<?= $avaliacao->nome ?>';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js'); ?>"></script>
<script src="https://www.gstatic.com/charts/loader.js"></script>

<script>

    let demo2;
    let avaliados;
    let tables = {};

    <?php foreach ($cargos as $competencias): ?>
    <?php foreach ($competencias as $competencia): ?>
    <?php foreach ($competencia->dimensao as $k => $dimensao): ?>
    tables[<?= $dimensao->id ?>] = $('#table_' + '<?= $dimensao->id ?>').DataTable({
        'info': false,
        'processing': true,
        'serverSide': false,
        'searching': false,
        'lengthChange': false,
        'paging': false,
        'ordering': false,
        'paginate': false,
        'language': {
            'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
        },
        'columnDefs': [
            {
                'width': '100%',
                'targets': [0]
            },
            {
                'className': 'text-center text-nowrap',
                'targets': [1, 2, 3, 4, 5, 6]
            },
            {
                'render': function (data, type, row) {
                    if (data === null) {
                        data = '<span class="text-muted">0</span>';
                    } else if (row[1] > <?= $dimensao->nivel ?>) {
                        data = '<strong class="text-success">' + data + '</strong>';
                    } else if (row[1] < <?= $dimensao->nivel ?>) {
                        data = '<strong class="text-danger">' + data + '</strong>';
                    }
                    return data;
                },
                'targets': [1, 2]
            },
            {
                'render': function (data, type, row) {
                    if (data === null) {
                        data = '<span class="text-muted">0</span>';
                    } else if (row[3] > <?= $dimensao->atitude ?>) {
                        data = '<strong class="text-success">' + data + '</strong>';
                    } else if (row[3] < <?= $dimensao->atitude ?>) {
                        data = '<strong class="text-danger">' + data + '</strong>';
                    }
                    return data;
                },
                'targets': [3, 4]
            },
            {
                'render': function (data, type, row) {
                    if (data === null) {
                        data = '<span class="text-muted">0</span>';
                    } else if (row[5] > <?= $dimensao->IDc ?>) {
                        data = '<strong class="text-success">' + data + '</strong>';
                    } else if (row[5] < <?= $dimensao->IDc ?>) {
                        data = '<strong class="text-danger">' + data + '</strong>';
                    }
                    return data;
                },
                'targets': [5, 6]
            }
        ]
    });
    <?php endforeach; ?>
    <?php endforeach; ?>
    <?php endforeach; ?>

    demo2 = $('#avaliados').bootstrapDualListbox({
        'nonSelectedListLabel': 'Colaboradores habilitados',
        'selectedListLabel': 'Colaboradores pesquisados',
        'moveOnSelect': false,
        'helperSelectNamePostfix': false,
        'selectorMinimalHeight': 182,
        'filterPlaceHolder': 'Filtrar',
        'infoText': false
    });

    $('#avaliados').on('change', function () {
        avaliados = $(this).val();
    });

    $('.filtro').on('change', function () {
        filtraColaboradores();
    });

    $('#limpa_filtro').on('click', function () {
        $('.filtro').val('');
        filtraColaboradores();
    });


    function filtraColaboradores() {
        $.ajax({
            'url': '<?= site_url('competencias/avaliados/ajax_avaliados/' . $avaliacao->id) ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('.filtro').serialize(),
            'success': function (json) {
                $('#avaliados').html(json).val(avaliados);
                demo2.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function gerarComparativo() {
        let form = $('#form').serialize();

        if (form.split('&').length < 2) {
            alert('Selecione ao menos um colaborador');
            $.each(tables, function (i) {
                tables[i].clear().draw();
            });
            $('html, body').animate({'scrollTop': 600}, 'swing');
            $('#gerar_comparativo').attr('disabled', false).text('Gerar comparativo');
            return false;
        }

        $.ajax({
            'url': '<?= site_url('competencias/relatorios/ajax_analise_comparativa') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': form,
            'beforeSend': function () {
                $('#gerar_comparativo').text('Gerando comparativo...').attr('disabled', true);
            },
            'success': function (json) {
                $('html, body').animate({'scrollTop': 600}, 'swing');
                if (json.length > 0) {
                    $(data).each(function (i, v) {
                        tables[v.id].clear().rows.add(v.dados).draw();
                    });
                } else {
                    $.each(tables, function (i) {
                        tables[i].clear().draw();
                    });
                }

                let search = '';
                let q = [];
                $(form.split('&')).each(function (i, v) {
                    if (i > 0) {
                        q[i] = v;
                    }
                });
                if (q.length > 0) {
                    search = '/q?' + q.join('&');
                }

                $('#pdf').prop('href', "<?= site_url('competencias/relatorios/pdf_analise_comparativa/' . $this->uri->rsegment(3)); ?>" + search);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('#gerar_comparativo').text('Gerar comparativo').attr('disabled', false);
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
