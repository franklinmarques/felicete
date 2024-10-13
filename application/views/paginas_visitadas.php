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

    .table > tbody > tr > td.colaborador-success,
    .table > tbody > tr > td.date-width-success {
        color: #fff;
        background-color: #5cb85c !important;
    }

    .table > tbody > tr > td.colaborador-success:hover,
    .table > tbody > tr > td.date-width-success:hover {
        background-color: #47a447 !important;
    }

    .table > tbody > tr > td.colaborador-primary,
    .table > tbody > tr > td.date-width-primary {
        color: #fff;
        background-color: #027EEA !important;
    }

    .table > tbody > tr > td.colaborador-primary:hover,
    .table > tbody > tr > td.date-width-primary:hover {
        background-color: #007EEB;
    }

    .table > tbody > tr > td.colaborador-disabled,
    .table > tbody > tr > td.date-width-disabled {
        color: #fff;
        background-color: #5C679A !important;
    }

    .table > tbody > tr > td.colaborador-disabled:hover,
    .table > tbody > tr > td.date-width-disabled:hover {
        background-color: #576192;
    }

    .table > tbody > tr > td.date-width-warning {
        /*color: #fff;*/
        background-color: #f0ad4e !important;
    }

    .table > tbody > tr > td.date-width-warning:hover {
        background-color: #ed9c28 !important;
    }

    .table > tbody > tr > td.date-width-danger {
        color: #fff;
        background-color: #d9534f !important;
    }

    .table > tbody > tr > td.date-width-danger:hover {
        background-color: #d2322d !important;
    }

    .table > tbody > tr > td.date-width-disabled {
        color: #fff;
        background-color: #8866bb !important;
    }

    .table > tbody > tr > td.date-width-disabled:hover {
        background-color: #7253b0 !important;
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
                    <li class="active">Páginas visitadas</li>
                </ol>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label class="control-label">Usuário</label>
                                        <?= form_dropdown('id_usuario', $usuarios, '', 'onchange="reloadTable()" class="form-control input-sm"') ?>
                                    </div>
                                    <div class="col-md-5">
                                        <label class="control-label">Departamento</label>
                                        <?= form_dropdown('id_depto', $deptos, '', 'onchange="reloadTable()" class="form-control input-sm"') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-2">
                                        <label class="control-label">Data início</label>
                                        <input type="text" name="data_inicio" id="data_inicio"
                                               class="form-control input-sm text-center date"
                                               placeholder="dd/mm/aaaa" onchange="reloadTable();">
                                    </div>
                                    <div class="col-md-2">
                                        <label class="control-label">Data término</label>
                                        <input type="text" name="data_termino" id="data_termino"
                                               class="form-control input-sm text-center date"
                                               placeholder="dd/mm/aaaa" onchange="reloadTable();">
                                    </div>
                                    <div class="col-md-1">
                                        <label>&nbsp;</label><br>
                                        <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">
                                            Limpar
                                        </button>
                                    </div>
                                    <div class="col-md-7 text-right">
                                        <?php if (in_array($this->session->userdata('tipo'), ['administrador', 'empresa'])): ?>
                                            <label>&nbsp;</label><br>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                    onclick="limparTudo();">
                                                <i class="glyphicon glyphicon-trash"></i> Excluir todos
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="table" class="table table-striped table-bordered table-condensed" style="width: 100%;">
                        <thead>
                        <tr>
                            <th class="text-center" colspan="3">Usuários</th>
                            <th class="text-center" colspan="2">Páginas</th>
                            <th class="text-center" rowspan="2">Ação</th>
                        </tr>
                        <tr>
                            <th>Cód.</th>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>URL</th>
                            <th nowrap>Data/hora acesso</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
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
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Páginas visitadas';
    });
</script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    let table;

    $('#data_inicio, #data_termino').mask('00/00/0000');

    $(document).ready(function () {

        table = $('#table').DataTable({
            'info': false,
            'processing': true,
            'serverSide': true,
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000, 1500, 2000, -1], [5, 10, 25, 50, 100, 500, 1000, 1500, 2000, 'Todos']],
            'order': [[4, 'desc']], //Initial no order.
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('paginas_visitadas/ajax_list') ?>',
                'type': 'POST',
                data: function (d) {
                    d.busca = $('#busca').serialize();
                    return d;
                }
            },
            "columnDefs": [
                {
                    'width': '50%',
                    'targets': [1, 3]
                },
                {
                    'orderable': false,
                    'searchable': false,
                    'targets': [2]
                },
                {
                    'className': 'text-center',
                    'targets': [4]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ]
        });

    });


    $('#limpa_filtro').on('click', function () {
        $('#busca select, #data_inicio, #data_termino').val('');
        reloadTable();
    });


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function deleteAcesso(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('paginas_visitadas/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });

        }
    }


    function limparTudo() {
        if (confirm('Esta operação vai excluir todas as páginas visitadas do usuário selecionado dentro do período especificado.\nPara excluir todos os registros deixar em branco os campos usuário e de datas de inicio e termino!\n\nDeseja continuar?')) {
            $.ajax({
                'url': '<?= site_url('paginas_visitadas/limpar_tudo') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': $('#busca').serialize(),
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        reloadTable();
                    }
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });

        }
    }

</script>

<?php require_once 'end_html.php'; ?>
