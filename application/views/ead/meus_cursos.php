<?php require_once APPPATH . 'views/header.php'; ?>

<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <section class="panel">
                    <header class="panel-heading">
                        <i class="fa fa-table"></i> Meus Treinamentos
                    </header>
                    <div class="panel-body">
                        <form class="form-horizontal" id="busca-meus-cursos" autocomplete="off">
                            <div class="form-group">
                                <div class="col-sm-2 col-lg-3">
                                    <label class="control-label">Filtrar por categoria</label>
                                    <select class="form-control input-sm" name="categoria"
                                            onchange="reloadTable();">
                                        <option value="" selected="">Todas</option>
                                        <?php foreach ($categorias->result() as $curso): ?>
                                            <option value="<?= $curso->categoria ?>"><?= $curso->categoria ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-3 col-lg-4">
                                    <label class="control-label">Filtrar por área de conhecimento</label>
                                    <select class="form-control input-sm" name="area_conhecimento"
                                            onchange="reloadTable();">
                                        <option value="" selected="">Todas</option>
                                        <?php foreach ($areas_conhecimento->result() as $area_conhecimento): ?>
                                            <option value="<?= $area_conhecimento->area_conhecimento ?>"><?= $area_conhecimento->area_conhecimento ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <?php if (in_array($this->session->userdata('tipo'), ['funcionario', 'selecionador'])): ?>
                            <div class="form-group hidden-md hidden-lg">
                                <label class="form-label">Legenda:</label>
                                <br>
                                <button class="btn btn-warning btn-xs" type="button"><i class="fa fa-book"></i>
                                </button>
                                <small> Acessar</small>
                                <button class="btn btn-info btn-xs" type="button"><i
                                            class="glyphicon glyphicon-align-center"></i></button>
                                <small> Andamento</small>
                                <button class="btn btn-success btn-xs" type="button"
                                        onclick="alert('Imprima o certificados acessando a plataforma via um computador desktop.');">
                                    <i class="fa fa-print"></i></button>
                                <small> Certificado</small>
                                <hr>
                            </div>
                            <table id="table" class="table table-striped table-condensed" style="width:100%;">
                                <thead>
                                <tr>
                                    <th>Treinamento</th>
                                    <th class="hidden-xs hidden-sm">Data início</th>
                                    <th class="hidden-xs hidden-sm">Data término</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        <?php elseif ($this->session->userdata('tipo') == 'empresa'): ?>
                            <div class="form-group hidden-md hidden-lg">
                                <label class="form-label">Legenda:</label>
                                <br>
                                <button class="btn btn-info btn-xs" type="button"><i
                                            class="glyphicon glyphicon-align-center"></i></button>
                                <small> Andamento</small>
                                <button class="btn btn-success btn-xs" type="button"
                                        onclick="alert('Imprima o certificados acessando a plataforma via um computador desktop.');">
                                    <i class="fa fa-print"></i></button>
                                <small> Certificado</small>
                                <hr>
                            </div>
                            <table id="table" class="table table-striped table-condensed" style="width:100%;">
                                <thead>
                                <tr>
                                    <th>Treinamento</th>
                                    <th class="hidden-xs hidden-sm">Data de início</th>
                                    <th class="hidden-xs hidden-sm">Data de término</th>
                                    <th class="hidden-xs hidden-sm">Avaliação final</th>
                                    <th>Ações</th>
                                </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        </div>
        <!-- page end-->
    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Meus Treinamentos';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>

<script>

    let table;

    $(document).ready(function () {

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('ead/treinamento/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca-meus-cursos').serialize();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
                },
                {
                    'className': 'text-center text-nowrap',
                    'targets': [1, 2]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1],
                }
            ]
        });

    });


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    /*$('#busca-meus-cursos').submit(function () {
        ajax_post($(this).attr('action'), $(this).serialize(), $('#' + $(this).data('html')));
        return false;
    }).submit();*/


    function ajaxDelete(id) {
        if (confirm('Tem certeza que deseja excluir esse curso do funcionário?')) {
            // ajax delete data to database
            $.ajax({
                'url': '<?= site_url('ead/cursos_funcionario/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'timeout': 9000,
                'data': {
                    'id': id
                },
                'success': function (json) {
                    //if success reload ajax table
                    location.reload();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Erro ao excluir treinamento');
                }
            });

        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
