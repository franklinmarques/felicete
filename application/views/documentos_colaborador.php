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
                        <i class="fa fa-search"></i> Gerenciar documentos - Colaborador
                        <?php if ($this->session->userdata('tipo') == 'empresa'): ?>
                            <a class="btn btn-success btn-sm"
                               href="<?= site_url('documentos/colaborador/novo/' . $this->uri->rsegment(4)) ?>"
                               style="float:right;border-radius: 20px !important; margin-top: -0.5%;"><i
                                        class="fa fa-plus"></i> Adicionar</a>
                        <?php endif; ?>
                    </header>
                    <div class="panel-body">
                        <table id="table" class="table table-striped table-condensed" style="width:100%;">
                            <thead>
                            <tr>
                                <th>Descrição</th>
                                <th class="hidden-xs hidden-sm">Tipo</th>
                                <th><?= ($this->agent->is_mobile() ? 'Ação' : 'Ações') ?></th>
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

<!-- Modal -->
<div class='modal fade' id='modalVisualizar' tabindex='-1' role='dialog' aria-labelledby='myModalLabel'
     aria-hidden='true'>
    <div class='modal-dialog' style="width: 90%;">
        <div class='modal-content'>
            <div class='modal-header'>
                <h4 class='modal-title' style='text-align: center !important; font-weight: bolder;'>
                    Documento - Visualização
                </h4>
            </div>
            <div class='modal-body' style="line-height: normal;" id="conteudoDocumento">
            </div>
            <div class='modal-footer' style="margin-top: 0;">
                <button type='button' class='btn btn-default' data-dismiss="modal" id='fechaModal'>
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once 'end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar documentos - Colaborador';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.fileDownload-master/src/Scripts/jquery.fileDownload.js') ?>"></script>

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
                'url': '<?= site_url('documentos/getDocumentoOrganizacao') ?>',
                'type': 'POST'
            },
            'columnDefs': [
                {
                    'width': '60%',
                    'targets': [0]
                },
                {
                    'width': '40%',
                    'className': 'hidden-xs hidden-sm',
                    'searchable': false,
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


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function excluiArquivo(id) {
        if (confirm('Deseja realmente excluir esse arquivo?')) {
            $.ajax({
                'url': '<?= site_url('documentos/excluir'); ?>',
                'type': 'POST',
                'data': {'id': id},
                'success': function (json) {
                    if (json.erro) {
                        alert(json.erro);
                    } else {
                        reloadTable();
                    }
                }
            });
        }
    }


    function visualizaDocumento(id) {
        $.ajax({
            'type': 'GET',
            'url': '<?= site_url('documentos/visualizar'); ?>/' + id,
            'data': '',
            'dataType': 'json',
            'success': function (json) {
                $('#conteudoDocumento').html(json);
                $('#modalVisualizar').modal('show');
            }
        });
    }


    function baixarDocumento(id) {
        $.fileDownload('<?= site_url('documentos/download') ?>/', {
//            'preparingMessageHtml': 'Preparando o arquivo solicitado, aguarde...',
//            'failMessageHtml': 'Erro ao baixar o arquivo, tente novamente.',
            'httpMethod': 'POST',
            'data': {'id': id}
        });
    }

</script>

<?php require_once 'end_html.php'; ?>
