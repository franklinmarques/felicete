<?php require_once APPPATH . 'views/header.php'; ?>

<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li><a href="<?= site_url('ei/apontamento') ?>">Apontamentos diários</a></li>
                    <li class="active">Gerenciar Unidades de Ensino</li>
                </ol>
                <button class="btn btn-info" onclick="addEscola()"><i class="glyphicon glyphicon-plus"></i>
                    Adicionar unidade de ensino
                </button>
                <button class="btn btn-default" onclick="history.back()"><i
                            class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                </button>
                <a id="pdf" class="btn btn-sm btn-info" style="float:right;"
                   href="<?= site_url('ei/escolas/pdf/'); ?>" target="_blank"
                   title="Imprimir escolas"><i class="fa fa-print"></i> Imprimir</a>
                <br/>
                <br/>
                <div class="row">
                    <div class="col-md-12">
                        <div class="well well-sm">
                            <form action="#" id="busca" class="form-horizontal" autocomplete="off">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label class="control-label">Departamento</label>
                                        <?= form_dropdown('busca[depto]', $depto, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Cliente</label>
                                        <?= form_dropdown('busca[diretoria]', $diretoria, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Município</label>
                                        <?= form_dropdown('busca[municipio]', $municipio, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Supervisor(a)</label>
                                        <?= form_dropdown('busca[supervisor]', $supervisor, '', 'onchange="atualizarFiltro()" class="form-control input-sm filtro"'); ?>
                                    </div>
                                    <div class="col-md-2">
                                        <label>&nbsp;</label><br>
                                        <div class="btn-group" role="group" aria-label="...">
                                            <button type="button" id="limpa_filtro" class="btn btn-sm btn-default">
                                                Limpar
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <table id="table" class="table table-striped" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Área/cliente</th>
                        <th>Município</th>
                        <th>Código</th>
                        <th>Unidade de ensino</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h3 class="modal-title">Editar unidade escolar</h3>
                    </div>
                    <div class="modal-body form">
                        <i class="text-danger">* Campos obrigatórios</i>
                        <form action="#" id="form" class="form-horizontal">
                            <input type="hidden" value="" name="id"/>
                            <div class="form-body">
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome unidade ensino<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-6">
                                        <input name="nome" placeholder="Nome da unidade escolar"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-1">Código</label>
                                    <div class="col-md-2">
                                        <input name="codigo" class="form-control codigo" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome diretor</label>
                                    <div class="col-md-4">
                                        <input name="nome_diretor" placeholder="Nome do diretor" class="form-control"
                                               type="text">
                                    </div>
                                    <label class="control-label col-md-2">E-mail diretor</label>
                                    <div class="col-md-4">
                                        <input name="email_diretor" placeholder="E-mail do diretor" class="form-control"
                                               type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Nome coordenador</label>
                                    <div class="col-md-4">
                                        <input name="nome_coordenador" placeholder="Nome do coordenador"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2">E-mail coordenador</label>
                                    <div class="col-md-4">
                                        <input name="email_coordenador" placeholder="E-mail do coordenador"
                                               class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2 text-nowrap">Nome administrativo</label>
                                    <div class="col-md-4">
                                        <input name="nome_administrativo" placeholder="Nome do administrativo"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2 text-nowrap">E-mail administrativo</label>
                                    <div class="col-md-4">
                                        <input name="email_administrativo" placeholder="E-mail do administrativo"
                                               class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Unidade apoio 1</label>
                                    <div class="col-md-6">
                                        <input name="unidade_apoio_1" placeholder="Nome da unidade de apoio 1"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2">Código apoio 1</label>
                                    <div class="col-md-2">
                                        <input name="codigo_apoio_1" class="form-control codigo" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Unidade apoio 2</label>
                                    <div class="col-md-6">
                                        <input name="unidade_apoio_2" placeholder="Nome da unidade de apoio 2"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2">Código apoio 2</label>
                                    <div class="col-md-2">
                                        <input name="codigo_apoio_2" class="form-control codigo" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Unidade apoio 3</label>
                                    <div class="col-md-6">
                                        <input name="unidade_apoio_3" placeholder="Nome da unidade de apoio 3"
                                               class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-2">Código apoio 3</label>
                                    <div class="col-md-2">
                                        <input name="codigo_apoio_3" class="form-control codigo" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Endereço</label>
                                    <div class="col-md-9">
                                        <input name="endereco" placeholder="Endereço" class="form-control"
                                               type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Número</label>
                                    <div class="col-md-2">
                                        <input name="numero" class="form-control" type="number" min="0">
                                    </div>
                                    <label class="control-label col-md-1">Compl.</label>
                                    <div class="col-md-6">
                                        <input name="complemento" placeholder="Complemento" class="form-control"
                                               type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Bairro</label>
                                    <div class="col-md-9">
                                        <input name="bairro" placeholder="Bairro" class="form-control" type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Município<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-7">
                                        <input name="municipio" placeholder="Município" class="form-control"
                                               type="text">
                                    </div>
                                    <label class="control-label col-md-1">U.F.<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-2">
                                        <?= form_dropdown('id_estado', $estados, '', 'class="form-control"'); ?>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Telefone</label>
                                    <div class="col-md-3">
                                        <input name="telefone" placeholder="Telefone" class="form-control"
                                               type="text">
                                    </div>
                                    <label class="control-label col-md-3">Telefone contato</label>
                                    <div class="col-md-3">
                                        <input name="telefone_contato" placeholder="Tel. contato"
                                               class="form-control"
                                               type="text">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">CEP</label>
                                    <div class="col-md-2">
                                        <input name="cep" placeholder="CEP" class="form-control" type="text">
                                    </div>
                                    <label class="control-label col-md-1">E-mail</label>
                                    <div class="col-md-6">
                                        <input name="email" placeholder="E-mail" class="form-control" type="text"
                                               size="100">
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Geolocalizacao 1</label>
                                    <div class="col-md-5">
                                        <div class="input-group">
                                            <input type="text" name="geolocalizacao_1" class="form-control"
                                                   placeholder="Latitude, longitude">
                                            <span class="input-group-btn">
													<button class="btn btn-info" id="btn_geolocalizacao_1"
                                                            onclick="obterGeolocalizacao('1')" type="button">Obter posição atual</button>
												</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Geolocalizacao 2</label>
                                    <div class="col-md-5">
                                        <div class="input-group">
                                            <input type="text" name="geolocalizacao_2" class="form-control"
                                                   placeholder="Latitude, longitude">
                                            <span class="input-group-btn">
													<button class="btn btn-info" id="btn_geolocalizacao_2"
                                                            onclick="obterGeolocalizacao('2')" type="button">Obter posição atual</button>
												</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Pessoas de contato</label>
                                    <div class="col-md-9">
                                        <textarea name="pessoas_contato" class="form-control" rows="2"></textarea>
                                    </div>
                                </div>
                                <div class="row form-group">
                                    <label class="control-label col-md-2">Área/cliente<span
                                                class="text-danger"> *</span></label>
                                    <div class="col-md-9">
                                        <?= form_dropdown('id_diretoria', $id_diretoria, '', 'class="form-control"'); ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="btnSave" onclick="save()" class="btn btn-success">Salvar</button>
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div>
            </div>
        </div>

    </section>
</section>

<?php require_once APPPATH . 'views/end_js.php'; ?>

<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar Unidades de Ensino';
    });
</script>

<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    var save_method;
    var table;

    $(document).ready(function () {

        $('.codigo').mask('0000');
        $('[name="cep"]').mask('00000-000');

        table = $('#table').DataTable({
            'processing': true,
            'serverSide': true,
            'order': [[1, 'asc']],
            'iDisplayLength': 500,
            'lengthMenu': [[5, 10, 25, 50, 100, 500, 1000], [5, 10, 25, 50, 100, 500, 1000]],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json'); ?>'
            },
            'ajax': {
                'url': '<?= site_url('ei/escolas/ajax_list') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca').serialize();
                    d.id_diretoria = '<?= $this->uri->rsegment(3, '') ?>';
                    return d;
                }
            },
            'columnDefs': [
                {
                    'width': '40%',
                    'targets': [0, 3]
                },
                {
                    'width': '20%',
                    'targets': [1]
                },
                {
                    'className': 'text-nowrap',
                    'targets': [-1],
                    'orderable': false,
                    'searchable': false
                }
            ],
            'drawCallback': function () {
                setPdfAtributes();
            }
        });

        atualizarFiltro();
    });

    $('#limpa_filtro').on('click', function () {
        var busca = unescape($('#busca').serialize());
        $.each(busca.split('&'), function (index, elem) {
            var vals = elem.split('=');
            $("[name='" + vals[0] + "']").val($("[name='" + vals[0] + "'] option:first").val());
        });
        atualizarFiltro();
    });


    function atualizarFiltro() {
        $.ajax({
            'url': '<?= site_url('ei/escolas/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': $('#busca').serialize(),
            'success': function (json) {
                $('[name="busca[diretoria]"]').html($(json.diretoria).html());
                $('[name="busca[municipio]"]').html($(json.municipio).html());
                $('[name="busca[supervisor]"]').html($(json.supervisor).html());
                reloadTable();
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function addEscola() {
        save_method = 'add';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('[name="tipo"] option').prop('disabled', false);
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();
        $('#modal_form').modal('show');
        $('.modal-title').text('Adicionar unidade de ensino');
        $('.combo_nivel1').hide();
    }


    function editEscola(id) {
        save_method = 'update';
        $('#form')[0].reset();
        $('#form input[type="hidden"]').val('');
        $('.form-group').removeClass('has-error');
        $('.help-block').empty();

        $.ajax({
            'url': '<?= site_url('ei/escolas/ajax_edit') ?>',
            'type': 'POST',
            'dataType': 'json',
            'data': {id: id},
            'success': function (json) {
                $.each(json, function (key, value) {
                    if ($('[name="' + key + '"]').is(':checkbox') === false) {
                        $('[name="' + key + '"]').val(value);
                    } else {
                        $('[name="' + key + '"]').prop('checked', value === '1');
                    }
                    45
                });

                $('.modal-title').text('Editar unidade de ensino - ' + json.nome);
                $('#modal_form').modal('show');

            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }


    function reloadTable() {
        table.ajax.reload(null, false);
    }


    function save() {
        var url;
        if (save_method === 'add') {
            url = '<?= site_url('ei/escolas/ajax_add') ?>';
        } else {
            url = '<?= site_url('ei/escolas/ajax_update') ?>';
        }

        $.ajax({
            'url': url,
            'type': 'POST',
            'data': $('#form').serialize(),
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.status) {
                    $('#modal_form').modal('hide');
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            },
            'complete': function () {
                $('#btnSave').text('Salvar').attr('disabled', false);
            }
        });
    }


    function exportarGeolocalizacao(id) {
        $.ajax({
            'url': '<?= site_url('ei/escolas/exportar_geolocalizacao') ?>',
            'type': 'POST',
            'data': {'id': id},
            'dataType': 'json',
            'success': function (json) {
                if (json.status) {
                    reloadTable();
                } else if (json.erro) {
                    alert(json.erro);
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
            }
        });
    }


    function deleteEscola(id) {
        if (confirm('Deseja remover?')) {
            $.ajax({
                'url': '<?= site_url('ei/escolas/ajax_delete') ?>',
                'type': 'POST',
                'dataType': 'json',
                'data': {'id': id},
                'success': function (json) {
                    //if success reload ajax table
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                'error': function (jqXHR, textStatus, errorThrown) {
                    alert('Error deleting data');
                }
            });
        }
    }


    function obterGeolocalizacao(index) {
        if (index === '1') {
            $('#btn_geolocalizacao_1').text('Obtendo a posição...');
        } else if (index === '2') {
            $('#btn_geolocalizacao_2').text('Obtendo a posição... ');
        } else {
            return false;
        }
        $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').prop('disabled', true);
        if (navigator.geolocation) {
            showPosition = function (position) {
                $('#form [name="geolocalizacao_' + index + '"]').val(position.coords.latitude.toFixed(4) + ', ' + position.coords.longitude.toFixed(4));
                $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').text('Obter posição atual').prop('disabled', false);
            }
            showError = function (error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        alert('Permissão negada.');
                        break;
                    case error.POSITION_UNAVAILABLE:
                        alert('Posição indisponível.');
                        break;
                    case error.TIMEOUT:
                        alert('A requisição expirou.');
                        break;
                    case error.UNKNOWN_ERROR:
                        alert('Ocorreu um erro desconhecido.');
                        break;
                }
                $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').text('Obter posição atual').prop('disabled', false);
            }
            navigator.geolocation.getCurrentPosition(showPosition, showError, {'enableHighAccuracy': true});
        } else {
            alert('A geolocalização não é suportada pelo navegador.');
            $('#btn_geolocalizacao_1, #btn_geolocalizacao_2').text('Obter posição atual').prop('disabled', false);
        }
    }


    function setPdfAtributes() {
        var search = '';
        var q = new Array();

        $('.filtro').each(function (i, v) {
            if (v.value.length > 0 && (v.value !== 'Todos' || v.value !== 'Todas')) {
                q[i] = v.name + "=" + v.value;
            }
        });
        if (table.order().length > 0) {
            $.each(table.order(), function (key, value) {
                if (value[0] < 4) {
                    q[q.length] = 'order[' + key + '][0]=' + (value[0] + 1) + '&order[' + key + '][1]=' + value[1];
                }
            });
        }
        if (table.search().length > 0) {
            q[q.length] = 'search=' + table.search();
        }

        q = q.filter(function (v) {
            return v.length > 0;
        });
        if (q.length > 0) {
            search = '/q?' + q.join('&');
        }

        $('#pdf').prop('href', "<?= site_url('ei/escolas/pdf/'); ?>" + search);
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
