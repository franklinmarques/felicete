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
                        <i class="fa fa-table"></i> Treinamentos Disponíveis
                    </header>
                    <div class="panel-body">
                        <form class="form-horizontal" id="busca-solicitar-cursos" autocomplete="off">
                            <div class="form-group">
                                <div class="col-sm-2 col-lg-3">
                                    <label class="control-label">Filtrar por categoria</label>
                                    <select class="form-control input-sm" name="categoria" onchange="reloadTable();">
                                        <option value="" selected="">Todas</option>
                                        <?php foreach ($categorias as $curso) : ?>
                                            <option value="<?= $curso->categoria ?>"><?= $curso->categoria ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-sm-3 col-lg-4">
                                    <label class="control-label">Filtrar por área de conhecimento</label>
                                    <select class="form-control input-sm" name="area_conhecimento"
                                            onchange="reloadTable();">
                                        <option value="" selected="">Todas</option>
                                        <?php foreach ($areas_conhecimento as $area_conhecimento) : ?>
                                            <option value="<?= $area_conhecimento->area_conhecimento ?>"><?= $area_conhecimento->area_conhecimento ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <table id="table" class="table table-striped table-condensed" style="width:100%;">
                            <thead>
                            <tr>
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

<div class='modal fade' id='myModal' tabindex='-1' role='dialog' aria-labelledby='myModalLabel' aria-hidden='true'>
    <div class='modal-dialog' style="width: 80%; line-height: 70%;">
        <div class='modal-content'>
            <div class='modal-header'>
                <h4 class='modal-title' id='myModalLabel' style='text-align: center !important;'>
                    Ficha do Treinamento
                </h4>
            </div>
            <div class='modal-body' id="getDetalhes" style="line-height: normal;">
            </div>
            <div class='modal-footer' style="margin-top: 0;">
                <button type='button' class='btn btn-default' data-dismiss='modal' id='fechaModal'>
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Treinamentos Disponíveis';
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
                'url': '<?= site_url('ead/cursos/ajax_disponiveis') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca-solicitar-cursos').serialize();
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '100%',
                    'targets': [0]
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


    /*$('#busca-solicitar-cursos').submit(function () {
        ajax_post($(this).attr('action'), $(this).serialize(), $('#' + $(this).data('html')));
        return false;
    }).submit();*/


    function detalhesCursos(id) {
        if (id > 0) {
            $.ajax({
                'url': '<?= site_url('ead/cursos/detalhes') ?>/' + id,
                'dataType': 'json',
                'success': function (json) {
                    $('#getDetalhes').html(json);
                    $('#myModal').modal('show');
                }
            });
        }
    }


    function solicitaCursos(id) {
        if (confirm('Tem certeza que deseja solicitar esse curso para o administrador?')) {
            let aviso = $('#alert-solicitar');

            $.ajax({
                'url': '<?= site_url('ead/cursos/solicitar') ?>',
                'type': 'POST',
                'dataType': 'json',
                'timeout': 9000,
                'data': {
                    'id': id
                },
                'beforeSend': function () {
                    $('html, body').animate({'scrollTop': 0}, 1500);
                    aviso.html('<div class="alert alert-info">Carregando...</div>').hide().fadeIn('slow');
                },
                'error': function () {
                    aviso.html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                },
                'success': function (json) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    if (parseInt(json['retorno'])) {
                        aviso.html('<div class="alert alert-success">' + json['aviso'] + '</div>').hide().fadeIn('slow', function () {
                            if (parseInt(json['redireciona'])) {
                                window.location = json['pagina'];
                            }
                        });
                    } else {
                        aviso.html('<div class="alert alert-danger">' + json['aviso'] + '</div>').hide().fadeIn('slow');
                        //aviso.html('<div class="alert alert-success" style="text-align:center"><h5><i class="fa fa-check" aria-hidden="true"></i> ' + data['aviso'] + '</h5></div>').hide().fadeIn('slow');
                    }
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
