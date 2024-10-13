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

    /*    .wizard > .steps > ul > li {
            width: 33% !important;
        }*/

    .wizard > .steps a, .wizard > .steps a:hover, .wizard > .steps a:active {
        background: #eee !important;
    }

    .wizard > .steps .current a, .wizard > .steps .current a:hover, .wizard > .steps .current a:active {
        background: #111343 !important;
        color: #fff;
        cursor: default;
    }

    .wizard > .steps .done a, .wizard > .steps .done a:hover, .wizard > .steps .done a:active {
        background: #758fb0 !important;
        color: #fff;
    }
</style>

<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-sm-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li><a href="<?= site_url('ei/apontamento') ?>">Apontamentos diários</a></li>
                    <li class="active">Gerenciar Cursos/Disciplinas</li>
                </ol>
                <section class="panel">
                    <div class="panel-body">
                        <div id="wizard">
                            <h6>Cursos</h6>
                            <section style="padding: 0; border-top: 1px solid #ddd; height: auto;">
                                <br>
                                <button id="novo_curso" class="btn btn-info" onclick="addCurso()"><i
                                            class="glyphicon glyphicon-plus"></i> Novo curso
                                </button>
                                <a id="pdf_curso" class="btn btn-sm btn-info" style="float:right;"
                                   href="<?= site_url('ei/cursos_disciplinas/pdf_curso'); ?>"
                                   title="Imprimir cursos" target="_blank"><i class="fa fa-print"></i> Imprimir</a>
                                <br>
                                <div class="table-responsive">
                                    <table id="table_curso" class="table table-striped table-condensed"
                                           style="width: 100%; border-spacing: 0;">
                                        <thead>
                                        <tr>
                                            <th>Área/cliente</th>
                                            <th>Curso</th>
                                            <th>Unidades de ensino</th>
                                            <th>Ações</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        </tbody>
                                    </table>
                                </div>
                            </section>

                            <h6>Disciplinas</h6>
                            <section style="padding: 0; border-top: 1px solid #ddd;">
                                <br>
                                <button id="nova_disciplina" class="btn btn-info" onclick="addDisciplina()"><i
                                            class="glyphicon glyphicon-plus"></i> Nova disciplina
                                </button>
                                <br>
                                <div class="table-responsive">
                                    <table id="table_disciplina" class="table table-striped table-condensed"
                                           style="width: 100%; border-spacing: 0;">
                                        <thead>
                                        <tr>
                                            <th>Curso</th>
                                            <th>Disciplina</th>
                                            <th>Semestre</th>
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
                </section>
            </div>
        </div>

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_curso" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar curso</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_curso" class="form-horizontal">
                            <input type="hidden" value="<?= $id_empresa; ?>" name="id_empresa"/>
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-6">
                                        <input name="nome" class="form-control" type="text" maxlength="255"
                                               autofocus>
                                        <span class="help-block"></span>
                                    </div>
                                    <label class="control-label col-md-2">Qtde. semestres</label>
                                    <div class="col-md-1">
                                        <input name="qtde_semestres" class="form-control semestres" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Cliente</label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_diretoria', array('' => 'selecione...') + $clientes, '', 'id="id_diretoria" class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <div class="col-sm-12">
                                        <?= form_multiselect('id_escola[]', array(), array(), 'id="id_escola" class="demo2" size="8"'); ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveCurso" onclick="saveCurso()" class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_disciplina" role="dialog">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Adicionar disciplina</h3>
                    </div>
                    <div class="modal-body form">
                        <div id="alert"></div>
                        <form action="#" id="form_disciplina" class="form-horizontal">
                            <input type="hidden" value="" name="id_curso"/>
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome</label>
                                    <div class="col-md-9">
                                        <input name="nome" class="form-control" type="text" maxlength="255"
                                               autofocus>
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-4">Semestre da disciplina</label>
                                    <div class="col-md-2">
                                        <input name="qtde_semestres" class="form-control semestres" type="text">
                                        <span class="help-block"></span>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSaveDisciplina" onclick="saveDisciplina()"
                                class="btn btn-success">
                            Salvar
                        </button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->

        <!-- End Bootstrap modal -->

        <!-- page end-->
    </section>
</section>
<!--main content end-->

<!-- Css -->
<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/css/jquery.steps.css?1') ?>" rel="stylesheet">
<link href="<?= base_url('assets/bootstrap-duallistbox/bootstrap-duallistbox.css') ?>" rel="stylesheet">

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'RhSuite - Corporate RH Tools: Gerenciar Cursos/Disciplinas';
    });

</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/bootstrap-duallistbox/jquery.bootstrap-duallistbox.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery-steps/jquery.steps.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/plugins/dataTables.rowsGroup.js'); ?>"></script>

<script>
    var save_method;
    var table_curso, table_disciplina;
    var demo2;
    var id_curso = '';

    var steps = $('#wizard').steps({
        'headerTag': 'h6',
        'bodyTag': 'section',
//        'transitionEffect': 'slideLeft',
        'transitionEffect': 0,
        'autoFocus': true,
        'enableFinishButton': false,
        'enablePagination': false,
        'enableAllSteps': true,
        'titleTemplate': '#title#',
        'startIndex': <?= $indice; ?>
    });

    $('.semestres').mask('00');

    $(document).ready(function () {

        //datatables
        table_curso = $('#table_curso').DataTable({
            'processing': true, //Feature control the processing indicator.
            'serverSide': true, //Feature control DataTables' server-side processing mode.
            'order': [], //Initial no order.
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            // Load data for the table's content from an Ajax source
            'ajax': {
                'url': '<?= site_url('ei/cursos_disciplinas/ajax_cursos') ?>',
                'type': 'POST'
            },
            //Set column definition initialisation properties.
            'columnDefs': [
                {
                    'width': '33%',
                    'targets': [0, 2]
                },
                {
                    'width': '34%',
                    'targets': [1]
                },
                {
                    'mRender': function (data) {
                        if (data === null) {
                            data = '<span class="text-muted">Nenhuma unidade vinculada</span>';
                        }
                        return data;
                    },
                    'targets': [2]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1], //last column
                    'orderable': false, //set not orderable
                    'searchable': false //set not orderable
                }
            ],
            'rowsGroup': [0, -1, 1, 2],
            'drawCallback': function () {
                setPdfCursoAtributes();
            }
        });

        table_disciplina = $('#table_disciplina').DataTable({
            'processing': true, //Feature control the processing indicator.
            'serverSide': true, //Feature control DataTables' server-side processing mode.
            'order': [], //Initial no order.
            'iDisplayLength': -1,
            'lengthMenu': [[5, 10, 25, 50, 100, -1], [5, 10, 25, 50, 100, 'Todos']],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            // Load data for the table's content from an Ajax source
            'ajax': {
                'url': '<?= site_url('ei/cursos_disciplinas/ajax_disciplinas') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.id_curso = id_curso;
                    return d;
                }
            },
            //Set column definition initialisation properties.
            'columnDefs': [
                {
                    'width': '50%',
                    'targets': [0, 1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1], //last column
                    'orderable': false, //set not orderable
                    'searchable': false //set not orderable
                }
            ],
            'drawCallback': function () {
                if (id_curso.length === 0) {
                    $('#nova_disciplina').addClass('btn-warning').removeClass('btn-info');
                } else {
                    $('#nova_disciplina').addClass('btn-info').removeClass('btn-warning');
                }
            }
        });

        demo2 = $('.demo2').bootstrapDualListbox({
            'nonSelectedListLabel': 'Unidades de ensino disponíveis',
            'selectedListLabel': 'Unidades de ensino selecionadas',
            'preserveSelectionOnMove': 'moved',
            'moveOnSelect': false,
            'filterPlaceHolder': 'Filtrar',
            'helperSelectNamePostfix': false,
            'selectorMinimalHeight': 132,
            'infoText': false
        });

    });

    $('#modal_disciplina').on('shown.bs.modal', function () {
        $(this).find('[autofocus]').focus().select();
    });

    $('#id_diretoria').on('change', function () {
        var id = this.value;
        $.ajax({
            'url': '<?= site_url('ei/cursos_disciplinas/atualizar_escolas') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#id_escola').html($(json.escolas).html());
                demo2.bootstrapDualListbox('refresh', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    });

    function addCurso() {
        save_method = 'add';
        $('#form_curso')[0].reset(); // reset form on modals
        $('#form_curso [name="id"]').val('');
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_curso').modal('show'); // show bootstrap modal
        $('#form_curso [name="nome"]').focus();
        $('.modal-title').text('Adicionar novo curso'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }

    function addDisciplina() {
        if (id_curso.length === 0) {
            alert('Selecione o curso onde será adicionada a nova disciplina.');
            return false;
        }
        save_method = 'add';
        $('#form_disciplina')[0].reset(); // reset form on modals
        $('#form_disciplina [name="id"]').val('');
        $('#form_disciplina [name="id_curso"]').val(id_curso);
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_disciplina').modal('show'); // show bootstrap modal
        $('#form_disciplina [name="nome"]').focus();
        $('.modal-title').text('Adicionar nova disciplina'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }

    function editCurso(id) {
        save_method = 'update';
        $('#form_curso')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            'url': '<?= site_url('ei/cursos_disciplinas/ajax_edit_curso') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form_curso [name="id"]').val(json.id);
                $('#form_curso [name="id_empresa"]').val(json.id_empresa);
                $('#form_curso [name="nome"]').val(json.nome);
                $('#form_curso [name="qtde_semestres"]').val(json.qtde_semestres);

                $('#id_diretoria').val(json.id_diretoria);
                $('#id_escola').html($(json.escolas).html());
                demo2.bootstrapDualListbox('refresh', true);

                $('#modal_curso').modal('show');
                $('.modal-title').text('Editar curso - ' + json.nome); // Set title to Bootstrap modal title
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }

    function editDisciplina(id) {
        save_method = 'update';
        $('#form_disciplina')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            'url': '<?= site_url('ei/cursos_disciplinas/ajax_edit_disciplina') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {'id': id},
            'success': function (json) {
                $('#form_disciplina [name="id"]').val(json.id);
                $('#form_disciplina [name="id_curso"]').val(json.id_curso);
                $('#form_disciplina [name="nome"]').val(json.nome);
                $('#form_disciplina [name="qtde_semestres"]').val(json.qtde_semestres);

                $('#modal_disciplina').modal('show');
                $('.modal-title').text('Editar disciplina - ' + json.nome); // Set title to Bootstrap modal title
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }

    function saveCurso() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/cursos_disciplinas/ajax_add_curso') ?>';
        } else {
            url = '<?= site_url('ei/cursos_disciplinas/ajax_update_curso') ?>';
        }

        // ajax adding data to database
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_curso').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveCurso').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_curso').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveCurso').text('Salvar').attr('disabled', false);
            }
        });
    }

    function saveDisciplina() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/cursos_disciplinas/ajax_add_disciplina') ?>';
        } else {
            url = '<?= site_url('ei/cursos_disciplinas/ajax_update_disciplina') ?>';
        }

        // ajax adding data to database
        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form_disciplina').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSaveDisciplina').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_disciplina').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSaveDisciplina').text('Salvar').attr('disabled', false);
            }
        });
    }

    function deleteCurso(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/cursos_disciplinas/ajax_delete_curso') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    $('#modal_curso').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }

    function deleteDisciplina(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/cursos_disciplinas/ajax_delete_disciplina') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    $('#modal_disciplina').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                    alert('Error deleting data');
                }
            });
        }
    }

    function reloadTable() {
        table_curso.ajax.reload(null, false);
        table_disciplina.ajax.reload(null, false);
    }

    function nextDisciplina(id) {
        id_curso = id;
        //steps.next(id);
        $('#wizard-t-1').trigger('click');
        reloadTable();
    }

    function setPdfCursoAtributes() {
        var search = '';
        var q = new Array();

        if (table_curso.order().length > 0) {
            $.each(table_curso.order(), function (key, value) {
                if (value[0] < 3) {
                    q[q.length] = 'order[' + key + '][0]=' + (value[0] + 1) + '&order[' + key + '][1]=' + value[1];
                }
            });
        }
        if (table_curso.search().length > 0) {
            q[q.length] = 'search=' + table_curso.search();
        }

        q = q.filter(function (v) {
            return v.length > 0;
        });
        if (q.length > 0) {
            search = '/q?' + q.join('&');
        }

        $('#pdf_curso').prop('href', "<?= site_url('ei/cursos_disciplinas/pdf_curso'); ?>" + search);
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
