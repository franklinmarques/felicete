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
                                <img src="<?= base_url($foto) ?>" align="left"
                                     style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                <p class="text-left">
                                    <img src="<?= base_url($foto_descricao) ?>" align="left"
                                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                </p>
                            </div>
                        </div>
                    </th>
                </tr>
                <tr>
                    <th colspan="2">
                        <?php if ($is_pdf == false): ?>
                            <h2 class="text-center"><strong>RELATÓRIO DE DEMISSÕES</strong></h2>
                        <?php else: ?>
                            <h3 class="text-center"><strong>RELATÓRIO DE DEMISSÕES</strong></h3>
                        <?php endif; ?>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr style='border-top: 5px solid #ddd;'>
                    <td>
                        <div class="row">
                            <div class="col-md-4">
                                <label class="control-label">Departamento</label>
                                <?= form_dropdown('depto', $deptos, '', 'id="depto" class="form-control input-sm filtro" onchange="filtrar();"'); ?>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label">Área</label>
                                <?= form_dropdown('area', ['' => 'Todas'], '', 'id="area" class="form-control input-sm filtro" onchange="filtrar();"'); ?>
                            </div>
                            <div class="col-md-4">
                                <label class="control-label">Setor</label>
                                <?= form_dropdown('setor', ['' => 'Todos'], '', 'id="setor" class="form-control input-sm filtro" onchange="filtrar();"'); ?>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-2">
                                <label class="control-label">Data inicial</label>
                                <input name="data_inicial" type="text" id="data_inicial" placeholder="dd/mm/aaaa"
                                       class="form-control filtro input-sm text-center data filtro" autocomplete="off">
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">Data final</label>
                                <input name="data_final" type="text" id="data_final" placeholder="dd/mm/aaaa"
                                       class="form-control filtro input-sm text-center data filtro" autocomplete="off">
                            </div>
                            <div class="col-md-3">
                                <label class="control-label">Tipo de demissão</label>
                                <select name="tipo_demissao" id="tipo_demissao" class="form-control input-sm filtro"
                                        autocomplete="off">
                                    <option value="">Todas</option>
                                    <option value="1">Demissões sem justa causa</option>
                                    <option value="2">Demissões por justa causa</option>
                                    <option value="3">Pedidos de demissão</option>
                                    <option value="4">Términos de contrato</option>
                                    <option value="5">Rescisões antecipadas por empregado</option>
                                    <option value="6">Rescisões antecipadas por empregador</option>
                                    <option value="7">Desistências de vagas</option>
                                    <option value="8">Rescisão estagiário</option>
                                    <option value="9">Rescisão por acordo</option>
                                    <option value="10">Distrato temporário</option>
                                    <option value="11">Distrato</option>
                                    <option value="12">Falecimento</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="control-label">Tipo de vínculo</label>
                                <select name="tipo_vinculo" id="tipo_vinculo" class="form-control input-sm filtro"
                                        autocomplete="off">
                                    <option value="">Todos</option>
                                    <option value="1">CLT</option>
                                    <option value="2">MEI</option>
                                    <option value="7">MEI - Esporádico</option>
                                    <option value="3">PJ</option>
                                    <option value="4">Autônomo</option>
                                    <option value="5">ME</option>
                                    <option value="6">LTDA</option>
                                    <option value="8">Teste</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>&nbsp;</label><br>
                                <button type="button" id="pesquisar" class="btn btn-sm btn-default"><i
                                            class="glyphicon glyphicon-search"></i>
                                </button>
                                <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">Limpar
                                </button>
                                <?php if ($is_pdf == false): ?>
                                    <a id="pdf" class="btn btn-sm btn-info" style="float:right;"
                                       href="<?= site_url('usuario_demissoes/pdf'); ?>" title="Imprimir"><i
                                                class="fa fa-print"></i> Imprimir</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                </tr>
                </tbody>
            </table>

            <!--<div class="table-responsive">-->
            <table id="table" class="demissao table table-bordered table-condensed"
                   style="width: 100%; border-spacing: 0;">
                <thead>
                <tr>
                    <th>Funcionário</th>
                    <th>Matrícula</th>
                    <th>Depto/área/setor</th>
                    <th class="text-center">Data demissão</th>
                    <th>Tipo de demissão</th>
                    <th class="text-center">Ação</th>
                </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
            <!--</div>-->
        </div>
    </section>
</section>

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>" rel="stylesheet">

<!-- Js -->
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let table;

    $('.data').mask('00/00/0000');

    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Relatório de Demissões';

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, -1], [5, 10, 25, 50, 100, 500, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'oLanguage': {
                'sSearch': 'Pesquisar nome/matrícula'
            },
            'ajax': {
                'url': '<?= site_url('usuario_demissoes/ajax_relatorio') ?>',
                'type': 'POST',
                'timeout': 9000,
                'data': function (d) {
                    d.depto = $('#depto').val();
                    d.area = $('#area').val();
                    d.setor = $('#setor').val();
                    d.data_inicial = $('#data_inicial').val();
                    d.data_final = $('#data_final').val();
                    d.tipo_demissao = $('#tipo_demissao').val();
                    d.tipo_vinculo = $('#tipo_vinculo').val();

                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '30%',
                    'targets': [0, 4]
                },
                {
                    'width': '40%',
                    'targets': [2]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [3]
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

    $('.filtro').on('change', function () {
        reloadTable();
    });

    $('#pesquisar').on('click', function () {
        reloadTable();
    });

    $('#limpa_filtro').on('click', function () {
        $(".filtro").val('');
        reloadTable();
    });


    function filtrar() {
        const data = $('.filtro').serialize();
        $.ajax({
            'url': '<?= site_url('usuario_demissoes/filtrar') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'beforeSend': function () {
                $('.filtro, #pesquisar, #limpar_filtro,#pdf').prop('disabled', true);
            },
            'success': function (json) {
                $('#area').html($(json.areas).html());
                $('#setor').html($(json.setores).html());
                $('#funcao').html($(json.funcoes).html());
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            },
            'complete': function () {
                $('.filtro, #pesquisar, #limpar_filtro,#pdf').prop('disabled', false);
            }
        });
    }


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
        $('#pdf').prop('href', '<?= site_url('usuario_demissoes/pdf'); ?>' + search);
    }

</script>

<?php require_once 'end_html.php'; ?>
