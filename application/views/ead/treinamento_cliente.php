<?php require_once APPPATH . 'views/header.php'; ?>

<!--main content start-->
<section id="main-content" class="merge-left">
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
                                    <select class="form-control input-sm" name="categoria" onchange="reloadTable();">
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

                        <div class="row">
                            <div class="col-xs-12">
                                <div class="form-group">
                                    <label class="form-label">Botões de navegação:</label>
                                    <?php if ($this->agent->is_mobile()): ?>
                                        <p>
                                            <button class="btn btn-primary btn-xs" type="button"><i
                                                        class="glyphicons glyphicons-volume_up"></i></button>
                                            <small> Ativar audio</small>&emsp;
                                            <button class="btn btn-default btn-xs" type="button"><i
                                                        class="fa fa-times"></i></button>
                                            <small> Fechar janela</small>&emsp;
                                            <button class="btn btn-primary btn-xs" type="button">
                                                <i class="glyphicons glyphicons-fullscreen"></i></button>
                                            <small> Tela Cheia</small>
                                        </p>
                                        <p>
                                            <button class="btn btn-primary btn-xs" type="button">A-</button>
                                            <button class="btn btn-primary btn-xs" type="button">A+</button>
                                            <small> Aumentar/Diminuir letras</small>
                                        </p>
                                        <p>
                                            <button class="btn btn-primary btn-xs" type="button">
                                                <i class="glyphicon glyphicon-arrow-left"></i></button>
                                            <button class="btn btn-primary btn-xs" type="button">
                                                <i class="glyphicon glyphicon-arrow-right"></i></button>
                                            <small> Pág. anterior/seguinte</small>&emsp;
                                            <button class="btn btn-success btn-xs" type="button"><i
                                                        class="fa fa-check"></i></button>
                                            <small> Finalizar aula</small>
                                        </p>
                                        <p>
                                            <button class="btn btn-warning btn-xs" type="button"><i
                                                        class="fa fa-book"></i></button>
                                            <small> Acessar</small>
                                            <button class="btn btn-info btn-xs" type="button"><i
                                                        class="glyphicon glyphicon-align-center"></i></button>
                                            <small> Andamento</small>
                                            <button class="btn btn-success btn-xs" type="button"
                                                    onclick="alert('Imprima o certificados acessando a plataforma via um computador desktop.');">
                                                <i class="fa fa-print"></i></button>
                                            <small> Certificado</small>
                                        </p>
                                    <?php else: ?>
                                        <p>
                                            <button class="btn btn-primary btn-xs" type="button"><i
                                                        class="glyphicons glyphicons-volume_up"></i></button>
                                            <small> Ativar audio</small>&emsp;
                                            <button class="btn btn-primary btn-xs" type="button">A-</button>
                                            <button class="btn btn-primary btn-xs" type="button">A+</button>
                                            <small> Aumentar/Diminuir letras</small>&emsp;
                                            <button class="btn btn-primary btn-xs" type="button">
                                                <i class="glyphicon glyphicon-arrow-left"></i> Anterior
                                            </button>
                                            <button class="btn btn-primary btn-xs" type="button">
                                                Próximo <i class="glyphicon glyphicon-arrow-right"></i></button>
                                            <small> Página anterior/seguinte</small>
                                            <button class="btn btn-success btn-xs" type="button"><i
                                                        class="fa fa-check"></i> Finalizar aula
                                            </button>
                                            <small> Finalizar aula (necessário para apontar andamento)
                                            </small>&emsp;
                                            <button class="btn btn-primary btn-xs" type="button">
                                                <i class="glyphicons glyphicons-fullscreen"></i></button>
                                            <small> Ativar Tela Cheia</small>
                                        </p>
                                    <?php endif; ?>
                                    <hr>
                                </div>
                            </div>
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
                    </div>
                </section>
            </div>
        </div>
        <!-- page end-->

    </section>
</section>

<div class="modal fade" id="modal_form" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                            aria-hidden="true">&times;</span></button>
                <h3 class="modal-title">Editar meu perfil</h3>
            </div>
            <div class="modal-body form">
                <div id="alert_form"></div>
                <form action="#" id="form" class="form-horizontal" enctype="multipart/form-data"
                      accept-charset="utf-8">
                    <input type="hidden" value="" name="id"/>
                    <input type="hidden" value="<?= $id_empresa ?>" name="id_empresa"/>
                    <div class="form-body">
                        <div class="row form-group">
                            <label class="control-label col-md-2">Cliente <span class="text-danger">*</span></label>
                            <div class="col-md-7">
                                <input name="cliente" placeholder="Nome do cliente" class="form-control"
                                       type="text">
                                <span class="help-block"></span>
                            </div>
                            <div class="col-md-3 text-right hidden-xs hidden-sm">
                                <button type="button" class="btn btn-success" id="btnSave" onclick="save()">
                                    Salvar
                                </button>
                                <button type="button" class="btn btn-default" data-dismiss="modal">
                                    Cancelar
                                </button>
                            </div>
                        </div>
                        <div class="row form-group">
                            <label class="control-label col-md-2">Usuário <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input name="nome" placeholder="Nome do usuário" class="form-control"
                                       type="text">
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="row form-group">
                            <label class="control-label col-md-2">E-mail <span class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input name="email" placeholder="E-mail do usuário" class="form-control"
                                       type="text">
                                <span class="help-block"></span>
                            </div>
                        </div>
                        <div class="row form-group" id="senha">
                            <label class="control-label col-md-2">Senha <span
                                        class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input name="senha" class="form-control" type="password"
                                       placeholder="Senha do usuário" autocomplete="new-password">
                                <span class="help-block senha"></span>
                            </div>
                        </div>
                        <div class="row form-group" id="confirmar_senha">
                            <label class="control-label col-md-2">Confirmar senha <span
                                        class="text-danger">*</span></label>
                            <div class="col-md-9">
                                <input name="confirmar_senha" class="form-control" type="password"
                                       placeholder="Confirmar a senha do usuário" autocomplete="new-password">
                                <span class="help-block senha"></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label col-md-2">Foto</label>
                            <div class="col-md-10 controls">
                                <div class="fileinput fileinput-new" data-provides="fileinput">
                                    <div class="fileinput-new thumbnail"
                                         style="width: auto; height: 150px;">
                                        <img src="https://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem"
                                             alt="Sem imagem">
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                         style="width: auto; height: 150px;"></div>
                                    <div>
                                        <span class="btn btn-white btn-file">
                                            <span class="fileinput-new btn btn-default"><i
                                                        class="fa fa-plus text-info"></i> Selecionar Imagem</span>
                                            <span class="fileinput-exists btn btn-default"><i
                                                        class="fa fa-undo text-info"></i> Alterar</span>
                                            <input type="file" name="foto" class="default" accept="image/*"/>
                                            <span class="help-block"></span>
                                        </span>
                                        <a href="#" class="btn btn-default fileinput-exists"
                                           data-dismiss="fileinput"><i class="fa fa-trash text-danger"></i>
                                            Remover</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" id="btnSave2" onclick="save()">Salvar</button>
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
            </div>
        </div>
    </div>
</div>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css'); ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Meus Treinamentos';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js'); ?>"></script>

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
                'url': '<?= site_url('ead/treinamento_cliente/ajax_list') ?>',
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


    function editPerfil() {
        $('#form')[0].reset();
        $('#form .form-group').removeClass('has-error');
        $('#form span.help-block').html('');

        $.ajax({
            'url': '<?= site_url('ead/clientes/editar_perfil') ?>',
            'type': 'POST',
            'dataType': 'json',
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                    return false;
                }

                $.each(json, function (key, value) {
                    if ($('#form input[name="' + key + '"]').prop('type') !== 'file') {
                        $('#form input[name="' + key + '"]').val(value);
                    }
                });

                if (json.foto) {
                    $('.fileinput-new img').prop({
                        'src': '<?= base_url('imagens/usuarios'); ?>/' + json.foto,
                        'alt': json.foto
                    });
                } else {
                    $('.fileinput-new img').prop({
                        'src': 'https://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem',
                        'alt': 'Sem imagem'
                    });
                }

                $('#alert_form').html('');
                $('#senha label span, #confirmar_senha label span').removeClass('text-danger');
                $('#senha label span, #confirmar_senha label span').addClass('text-primary');
                $('#form .senha').html('<small><i>Obs.: deixe em branco para conservar a senha atual</i></small>');
                // $('#form .senha').html('<small><i>Obs.: caso não queira alterar a senha, deixar este campo em branco</i></small>');
                $('#modal_form').modal('show');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao excluir o cliente/usuário');
            }
        });
    }


    function save() {
        $('#form .form-group').removeClass('has-error');
        $('#form span.help-block').html('');

        let form = $('#form')[0];
        let data = new FormData(form);

        $.ajax({
            'url': '<?= site_url('ead/clientes/salvar_perfil') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': data,
            'enctype': 'multipart/form-data',
            'processData': false,
            'contentType': false,
            'cache': false,
            'beforeSend': function () {
                $('#btnSave, #btnSave2').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');

                    $('#alert').html('<div class="alert alert-success">' + json.aviso + '</div>').hide().fadeIn('slow', function () {
                        top.location.href = json.pagina;
                    });
                } else {
                    $('#modal_form').animate({scrollTop: 0});
                    if (json.msg) {
                        $.each(json.msg, function (key, value) {
                            $('#form input[name="' + key + '"]').parents('div.form-group').addClass('has-error');
                            $('#form input[name="' + key + '"] + span.help-block').html(value);
                        });
                    }
                    if (json.erro) {
                        $('#alert_form').html('<div class="alert alert-danger">' + json.erro + '</div>').hide().fadeIn('slow');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                $('#alert_form').html('<div class="alert alert-warning">Erro ao salvar cliente/usuário</div>').hide().fadeIn('slow');
            },
            'complete': function () {
                $('#btnSave, #btnSave2').text('Salvar').attr('disabled', false);
            }
        });
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
