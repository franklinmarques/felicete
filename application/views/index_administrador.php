<?php require_once 'header.php'; ?>

<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div id="alert"></div>
        <section class="panel">
            <header class="panel-heading">
                <?php $this->load->view('modal_processos', ['url' => 'home']); ?>
                <i class="fa fa-home"></i> Início
            </header>
            <div class="panel-body">

                <!-- <ul class="nav nav-tabs">
                    <li role="presentation" class="active"><a aria-controls="agenda-calendario" role="tab" data-toggle="tab" href="#agenda-calendario"><strong>Agenda de Avaliações</strong></a></li>
                    <li role="presentation"><a aria-controls="manutencao" role="tab" data-toggle="tab" href="#manutencao"><strong>Lista de Atividades</strong></a></li>
                    <li role="presentation"><a aria-controls="manutencao" role="tab" data-toggle="tab" href="#manutencao"><strong>Gestão de Reuniões</strong></a></li>
                    <li role="presentation"><a aria-controls="manutencao" role="tab" data-toggle="tab" href="#manutencao"><strong>Minha Agenda</strong></a></li>
                </ul> -->

                <div id="eventCalendarDefault"></div>
                <div class="row">
                    <div class="col-md-4">
                        <div class="profile-nav alt">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- page end-->

        <!-- Modal -->
        <div class='modal fade' id='modalInserir' tabindex='-1' role='dialog' aria-labelledby='myModalLabel'
             aria-hidden='true'>
            <div class='modal-dialog modal-lg'>
                <div class='modal-content'>
                    <div class='modal-header'>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                    aria-hidden="true">&times;</span></button>
                        <h4 class="modal-title" id='myModalLabel' style="font-weight: normal;">Inserir evento</h4>
                    </div>
                    <div class='modal-body'>
                        <?= form_open('agenda/inserir', 'id="form" data-aviso="alert" class="form-horizontal ajax-upload"') ?>
                        <div id="alert"></div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Data/hora</label>

                            <div class="col-md-3">
                                <div class="input-group date form_datetime-component">
                                    <input type="text" class="form-control text-center" readonly=""
                                           value="<?= date('d/m/Y   H:i') ?>" size="16" name="date_to">
                                    <span class="input-group-btn">
                                        <button type="button" class="btn btn-primary date-set"><i
                                                    class="fa fa-calendar"></i></button>
                                    </span>
                                </div>
                            </div>

                            <label class="col-sm-1 control-label">Título</label>
                            <div class="col-lg-5 controls">
                                <input type="text" name="title" placeholder="Título" value=""
                                       class="form-control"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Descrição</label>

                            <div class="col-lg-9 controls">
                                <textarea name="description" class="form-control" rows="1"></textarea>
                            </div>
                        </div>
                        <!--<div class="form-group">
                            <label class="col-sm-2 control-label">Link</label>

                            <div class="col-lg-9 controls">
                                <input type="text" name="link" placeholder="Link" value=""
                                       class="form-control"/>
                            </div>
                        </div>-->
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Departamento</label>
                            <div class="col-lg-9 controls">
                                <?= form_dropdown('depto', $deptos, '', 'id="depto" class="form-control filtro"') ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Área</label>
                            <div class="col-lg-9 controls">
                                <?= form_dropdown('area', $areas, '', 'id="area" class="form-control filtro"') ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-2 control-label">Compromisso agendado para</label>
                            <div class="col-lg-9 controls">
                                <?= form_dropdown('id_usuario_referenciado', $usuarios, '', 'id="id_usuario_referenciado" class="form-control"') ?>
                            </div>
                        </div>
                        <?= form_close() ?>
                    </div>
                    <div class='modal-footer'>
                        <button id="btnSave" type="button" name="button" class="btn btn-success"
                                onclick="salvarEvento();">
                            Cadastrar
                        </button>
                        <button type='button' class='btn btn-default' data-dismiss='modal' id='fechaModal'>Cancelar
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- page end-->
    </section>
</section>
<!--main content end-->

<!-- Grid CSS File (only needed for demo page) -->
<!--    <link href="--><?php //echo base_url('assets/js/eventCalendar/css/paragridma.css') ?><!--" rel="stylesheet" >-->

<!-- Core CSS File. The CSS code needed to make eventCalendar works -->
<link href="<?= base_url('assets/js/eventCalendar/css/eventCalendar.css') ?>" rel="stylesheet">

<!-- Theme CSS file: it makes eventCalendar nicer -->
<link href="<?= base_url('assets/js/eventCalendar/css/eventCalendar_theme_responsive.css') ?>" rel="stylesheet">
<link href="<?= base_url('assets/js/bootstrap-datetimepicker/css/datetimepicker.css') ?>" rel="stylesheet">

<!--clock init-->
<script src="<?= base_url('assets/js/css3clock/js/css3clock.js') ?>"></script>

<!-- Date input -->
<script src="<?= base_url('assets/js/bootstrap-datetimepicker/js/bootstrap-datetimepicker.js') ?>"></script>
<script src="<?= base_url('assets/js/eventCalendar/js/moment.js') ?>"></script>
<script src="<?= base_url('assets/js/eventCalendar/js/jquery.eventCalendar.js') ?>"></script>
<script>

    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Home';

        $("#eventCalendarDefault").eventCalendar({
            eventsjson: '<?= base_url('agenda/ver_agenda') ?>',
            startWeekOnMonday: false,
            openEventInNewWindow: true,
            showDescription: true,
            monthNames: ["Janeiro", "Fevereiro", "Março", "Abril", "Maio", "Junho",
                "Julho", "Agosto", "Setembro", "Outubro", "Novembro", "Dezembro"],
            dayNames: ['Domingo', 'Segunda-Feira', 'Terça-Feira', 'Quarta-Feira',
                'Quinta-Feira', 'Sexta-Feira', 'Sábado'],
            dayNamesShort: ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sab'],
            txt_noEvents: "Não há eventos para este período",
            txt_SpecificEvents_prev: "",
            txt_SpecificEvents_after: " - Eventos:",
            txt_next: "Próximo",
            txt_prev: "Anterior",
            txt_NextEvents: "VEJA ABAIXO SUAS ATIVIDADES PROGRAMADAS PARA SEREM EXECUTADAS!",
            txt_GoToEventUrl: "Ir ao evento",
            txt_NumAbbrevTh: "",
            txt_NumAbbrevSt: "",
            txt_NumAbbrevNd: "",
            txt_NumAbbrevRd: "",
            txt_loading: "Carregando...",
            jsonDateFormat: 'human'// link to events json
        });

        //datetime picker start


        $(".form_datetime-component").datetimepicker({
            format: "dd/mm/yyyy   hh:ii",
            minuteStep: 1,
            autoclose: true,
            todayBtn: true,
            language: 'pt',
            pickerPosition: "bottom-left"
        });

        //datetime picker end
    });


    $('#modalInserir').on('shown.bs.modal', function () {
        let date_to = $('#form [name="date_to"]').val();
        $('#form')[0].reset();
        $('#form [name="date_to"]').val(date_to);
        atualizarFiltro();
    });

    $('#modalInserir').on('hide.bs.modal', function () {
        if ($('#alert').html().length > 0) {
            $('#alert').html('');
        }
    });

    $('#form .filtro').on('change', function () {
        atualizarFiltro();
    });


    function insereEvento() {
        $('#modalInserir').modal('show');
    }


    function atualizarFiltro() {
        let depto = $('#depto').val();
        let area = $('#area').val();
        let id_usuario_referenciado = $('#id_usuario_referenciado').val();

        $.ajax({
            'url': '<?= site_url('agenda/atualizar_filtro') ?>',
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('select.filtro, #id_usuario_referenciado').prop('disabled', true);
            },
            'data': {
                'depto': depto,
                'area': area,
                'id_usuario_referenciado': id_usuario_referenciado
            },
            'success': function (json) {
                $('#area').html($(json.areas).html());
                $('#id_usuario_referenciado').html($(json.usuarios).html());
            },
            'complete': function () {
                $('select.filtro, #id_usuario_referenciado').prop('disabled', false);
            }
        });
    }


    function salvarEvento() {
        $.ajax({
            'url': '<?= site_url('agenda/inserir') ?>',
            'data': $('#form').serialize(),
            'type': 'POST',
            'dataType': 'json',
            'beforeSend': function () {
                $('#btnSave').text('Salvando...').attr('disabled', true);
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#modalInserir').modal('hide');
                    window.location.reload();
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


    function finalizaEvento(id) {
        if (confirm('Tem certeza que deseja finalizar esse evento?')) {
            const aviso = '#alert-function';

            $.ajax({
                'url': '<?= base_url('agenda/finalizar') ?>',
                'data': {'id': id},
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function () {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $(aviso).html('<div class="alert alert-info">Carregando...</div>').hide().fadeIn('slow');
                },
                'error': function () {
                    $(aviso).html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                },
                'success': function (data) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    if (parseInt(data['retorno'])) {
                        window.location.reload();
                        /*$(aviso).html('<div class="alert alert-success">' + data['aviso'] + '</div>').hide().fadeIn('slow', function () {
                            window.location.reload();
                        });*/
                    } else {
                        $(aviso).html('<div class="alert alert-danger">' + data['aviso'] + '</div>').hide().fadeIn('slow');
                    }
                }
            });
        }
    }


    function deletaEvento(id) {
        if (confirm('Tem certeza que deseja excluir esse evento?')) {
            const aviso = '#alert-function';

            $.ajax({
                'url': '<?= base_url('agenda/excluir') ?>',
                'data': {'id': id},
                'type': 'POST',
                'dataType': 'json',
                'beforeSend': function () {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    $(aviso).html('<div class="alert alert-info">Carregando...</div>').hide().fadeIn('slow');
                },
                'error': function () {
                    $(aviso).html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
                },
                'success': function (data) {
                    $('html, body').animate({scrollTop: 0}, 1500);
                    if (parseInt(data['retorno'])) {
                        window.location.reload();
                        /*$(aviso).html('<div class="alert alert-success">' + data['aviso'] + '</div>').hide().fadeIn('slow', function () {
                            window.location.reload();
                        });*/
                    } else {
                        $(aviso).html('<div class="alert alert-danger">' + data['aviso'] + '</div>').hide().fadeIn('slow');
                    }
                }
            });
        }
    }

</script>

<?php
require_once 'end_js.php';
require_once 'end_html.php';
?>
