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
                        <i class="fa fa-graduation-cap"></i> Treinamentos - <?= $row->nome; ?>
                        <a class="btn btn-success btn-sm"
                           style="float:right;border-radius: 20px !important; margin-top: -0.5%;"
                           href="<?= site_url('home/novocursoempresa/' . $this->uri->rsegment(3)); ?>"><i
                                    class="fa fa-plus"></i> Adicionar</a>
                    </header>
                    <div class="panel-body">
                        <table id="table" class="table table-striped table-condensed" style="width:100%;">
                            <thead>
                            <tr>
                                <th>Público</th>
                                <th>Treinamento</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
        <!-- page end-->
    </section>
</section>
<!--main content end-->

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'LMS - Gerenciar Treinamentos da Empresa - <?= $row->nome ?>';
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
                'url': '<?= site_url('home/getcursosempresa') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_empresa = '<?= $this->uri->rsegment(3) ?>';
                    return d;
                }
            },
            'columnDefs': [
                {
                    'className': 'text-center',
                    'orderable': false,
                    'searchable': false,
                    'targets': [0]
                },
                {
                    'width': '100%',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ]
        });

    });


    function deleteCursoEmpresa(id) {
        if (confirm('Tem certeza que deseja excluir esse curso da empresa?')) {
            $.ajax({
                'url': '<?= site_url('home/excluircursosempresa/') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function () {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        table.ajax.reload(null, false);
                    }
                },
                'error': function () {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                }
            });
        }
    }

</script>

<?php require_once 'end_html.php'; ?>
