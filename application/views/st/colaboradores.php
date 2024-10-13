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
                        <i class="fa fa-search"></i> Gerenciar funcionário
                    </header>
                    <div class="col-sm-5">
                        <br>
                        <button class="btn btn-default" onclick="history.back()"><i
                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                        </button>
                    </div>
                    <div class="panel-body">
                        <form class="form-horizontal" id="busca-funcionarios" autocomplete="off">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-sm-6 col-sm-offset-2 controls">
                                        <p><label class="control-label"></label></p>
                                        <input type="text" name="busca" placeholder="Buscar..."
                                               class="form-control input-sm"/>
                                    </div>
                                    <div class="col-sm-2">
                                        <p><label></label></p>
                                        <div class="btn-group" role="group" aria-label="...">
                                            <button type="submit" class="btn btn-sm btn-primary"><i
                                                        class="glyphicon glyphicon-search"></i></button>
                                            <button type="reset" class="btn btn-sm btn-default">Limpar filtros</button>
                                        </div>
                                    </div>
                                    <div class="col-sm-2">
                                        <p><label></label></p>
                                        <a id="pdf" class="btn btn-sm btn-info"
                                           href="<?= site_url('st/colaboradores/pdf/') ?>"
                                           title="Exportar PDF"><i class="glyphicon glyphicon-download-alt"></i>
                                            Exportar PDF</a>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-md-3 col-lg-2">
                                        <label class="control-label">Filtrar status PDI</label>
                                        <select name="pdi" class="form-control input-sm filtro">
                                            <option value="">Todos</option>
                                            <option value="N">Não iniciados</option>
                                            <option value="A">Atrasados</option>
                                            <option value="E">Em andamento</option>
                                            <option value="C">Completos</option>
                                            <option value="X">Cancelados</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 col-lg-2">
                                        <label class="control-label">Filtrar status vínculo</label>
                                        <select name="status" class="form-control input-sm filtro">
                                            <option value="">Todos</option>
                                            <option value="1">Ativos</option>
                                            <option value="2">Inativos</option>
                                            <option value="3">Em experiência</option>
                                            <option value="4">Em desligamento</option>
                                            <option value="5">Desligados</option>
                                            <option value="6">Afastados (maternidade)</option>
                                            <option value="7">Afastados (aposentadoria)</option>
                                            <option value="8">Afastados (doença)</option>
                                            <option value="9">Afastados (acidente)</option>
                                            <option value="10">Desistiram da vaga</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label">Filtrar por departamento</label>
                                        <?= form_dropdown('depto', $depto, $depto_atual, 'class="form-control input-sm filtro"') ?>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="control-label">Filtrar por área</label>
                                        <?= form_dropdown('area', $area, $area_atual, 'class="form-control input-sm filtro"') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Filtrar por setor</label>
                                        <?= form_dropdown('setor', $setor, $setor_atual, 'class="form-control input-sm filtro"') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Filtrar por cargo</label>
                                        <?= form_dropdown('cargo', $cargo, '', 'class="form-control input-sm filtro"') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Filtrar por função</label>
                                        <?= form_dropdown('funcao', $funcao, '', 'class="form-control input-sm filtro"') ?>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="control-label">Filtrar por contrato</label>
                                        <?= form_dropdown('contrato', $contrato, '', 'class="form-control input-sm filtro"') ?>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <hr>
                        <table id="table" class="table table-striped table-condensed table-hover" style="width: 100%;">
                            <thead>
                            <tr>
                                <th>Funcionário(a)</th>
                                <th>Depto/área/setor</th>
                                <th>Cargo/função</th>
                                <th>Ações</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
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
        document.title = 'CORPORATE RH - LMS - Gerenciar funcionários - Serviços Terceirizados';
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
            'searching': false,
            'lengthChange': false,
            'iDisplayLength': 20,
            'order': [],
            'language': {
                'url': '<?= base_url('assets/datatables/lang_pt-br.json') ?>'
            },
            'ajax': {
                'url': '<?= site_url('st/colaboradores/get_colaboradores') ?>',
                'type': 'POST',
                'data': function (d) {
                    d.busca = $('#busca-funcionarios').serialize();
                    return d;
                },
                'dataSrc': function (json) {
                    $('#busca-funcionarios [name="area"]').html($(json.areas).html());
                    $('#busca-funcionarios [name="setor"]').html($(json.setores).html());
                    $('#busca-funcionarios [name="cargo"]').html($(json.cargos).html());
                    $('#busca-funcionarios [name="funcao"]').html($(json.funcoes).html());
                    return json.data;
                }
            },
            'columnDefs': [
                {
                    'width': '33%',
                    'targets': [0, 1, 2]
                },
                {
                    'className': 'text-nowrap',
                    'orderable': false,
                    'searchable': false,
                    'targets': [-1]
                }
            ],
            'drawCallback': function () {
                setPdfAtributes();
            }
        });

    });

    /*$('#busca-funcionarios [name="busca"]').on('keyup change', function () {
        table.search(this.value).draw();
    });*/

    $('select.filtro').on('change', function () {
        table.search($('#busca-funcionarios [name="busca"]').val());
        table.ajax.reload(null, false);
    });

    $('#busca-funcionarios button[type="reset"]').on('click', function () {
        setTimeout(function () {
            table.search($('#busca-funcionarios [name="busca"]').val());
            table.ajax.reload(null, false);
        });
    });

    $('#busca-funcionarios').submit(function (e) {
        e.preventDefault();
        table.search($('#busca-funcionarios [name="busca"]').val());
        table.ajax.reload(null, false);
    });

    /*$('select.filtro').on('change', function () {
        $('#busca-funcionarios').submit();
    });

    $('#busca-funcionarios button[type="reset"]').on('click', function () {
        setTimeout(function () {
            $('#busca-funcionarios').submit();
        });
    });

    $('#busca-funcionarios').submit(function () {
        ajax_post($(this).attr('action'), $(this).serialize(), $('#' + $(this).data('html')));
        atualizarFiltro(this);
        setPdfAtributes();
        return false;
    }).submit();



    function atualizarFiltro(el) {
        $.ajax({
            url: "<?php // echo site_url('home/atualizar_filtro/') ?>",
            type: "POST",
            dataType: "JSON",
            data: $(el).serialize(),
            success: function (data) {
                $('[name="area"]').html($(data.area).html());
                $('[name="setor"]').html($(data.setor).html());
                $('[name="cargo"]').html($(data.cargo).html());
                $('[name="funcao"]').html($(data.funcao).html());
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });
    }*/


    function setPdfAtributes() {
        let search = '';
        let q = [];

        $('.filtro').each(function (i, v) {
            if (v.value.length > 0) {
                q[i] = v.name + "=" + v.value;
            }
        });

        q = q.filter(function (v) {
            return v.length > 0;
        });
        if (q.length > 0) {
            search = '/q?' + q.join('&');
        }

        $('#pdf').prop('href', "<?= site_url('st/colaboradores/pdf/') ?>" + search);
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
