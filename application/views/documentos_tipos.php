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
                        <i class="fa fa-search"></i> Gerenciar tipo de documento
                    </header>
                    <div class="panel-body">
                        <table id="table" class="table table-striped table-condensed" style="width:100%;">
                            <thead>
                            <tr>
                                <th>Categoria</th>
                                <th>Descrição</th>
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
        document.title = 'CORPORATE RH - LMS - Gerenciar tipos de documento';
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
                'url': '<?= site_url('tipos_documentos/gettipo') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '14%',
                    'searchable': false,
                    'targets': [0]
                },
                {
                    'width': '86%',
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


    function deleteTipoDocumento(id) {
        if (confirm('Tem certeza que deseja excluir esse curso da empresa?')) {
            $.ajax({
                'url': '<?= site_url('tipos_documentos/excluir/') ?>',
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
