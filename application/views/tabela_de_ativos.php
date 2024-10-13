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

    /*@media only screen and (max-width: 767px) {

        #modal_form .modal-body {
            max-height: calc(100vh - 140px);
        }

        #camera video {
            width: 100%;
            max-height: calc(100vh - 180px);
        }

    }*/
    #camera video {
        width: 100%;
        height: auto;
        max-height: 50vh;
    }
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Tabela de Ativos</li>
                </ol>
                <div class="row">
                    <div class="col-sm-9 col-lg-10 controls">

                        <button class="btn btn-info" data-toggle="modal" data-target="#modal_form">
                            <i class="fa fa-camera"></i> Capturar por câmera
                        </button>


                        <h4 id="resultado"></h4>

                        <!--<div class="fileinput fileinput-new" data-provides="fileinput">
                            <div class="fileinput-preview img-thumbnail" data-trigger="fileinput"
                                 style="width: 50px; height: 30px;"></div>
                            <div>
                                <div class="btn btn-default btn-file">
                                    <span class="fileinput-new">Capturar por arquivo de imagem</span>
                                    <span class="fileinput-exists">Selecionar</span>
                                    <input type="file" name="...">
                                </div>
                                <a href="#" class="btn btn-outline-secondary fileinput-exists" data-dismiss="fileinput">Remover</a>
                            </div>
                        </div>-->
                    </div>
                </div>

                <hr/>
                <br/>
                <!--<table id="table" class="table table-striped table-condensed" style="width: 100%; border-spacing: 0;">
                    <thead>
                    <tr>
                        <th>Código</th>
                        <th>Nome do evento</th>
                        <th>Ações</th>
                    </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>-->
            </div>
        </div>
        <!-- page end-->

        <!-- Bootstrap modal -->
        <div class="modal fade" id="modal_form" role="dialog">
            <div class="modal-dialog modal-sm">
                <div class="modal-content">
                    <div class="modal-header text-center">
                        <h5 class="modal-title">Foque a câmera em um código de barras até que ele seja capturado</h5>
                    </div>
                    <div class="modal-body">
                        <div id="camera"></div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div><!-- /.modal -->
        <!-- End Bootstrap modal -->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Css -->
<link rel="stylesheet" href="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.css') ?>">
<link rel="stylesheet" href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>">

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Gerenciar detalhes de eventos';
    });
</script>
<script src="<?= base_url('assets/js/bootstrap-fileinput/bootstrap-fileinput.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/datatables/js/dataTables.bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/js/serratus-quaggaJS-862df88/dist/quagga.min.js') ?>"></script>

<script>

    let save_method; //for save method string
    let table;
    let codeCollector = [];

    Quagga.init({
        inputStream: {
            name: "Live",
            type: "LiveStream",
            target: document.querySelector('#camera')    // Or '#yourElement' (optional)
        },
        // area: { // defines rectangle of the detection/localization area
        //     top: "50%",    // top offset
        //     right: "20%",  // right offset
        //     left: "20%",   // left offset
        //     bottom: "00%"  // bottom offset
        // },
        numOfWorkers: navigator.hardwareConcurrency,
        locate: false,
        decoder: {
            readers: [
                'code_128_reader',
                'ean_reader'
                // 'ean_8_reader',
                // 'code_39_reader',
                // 'code_39_vin_reader',
                // 'codabar_reader',
                // 'upc_reader',
                // 'upc_e_reader',
                // 'i2of5_reader',
                // '2of5_reader',
                // 'code_93_reader'
            ]
        }
    }, function (err) {
        if (err) {
            console.log(err);
            return
        }
        console.log("Initialization finished. Ready to start");
        Quagga.start();
    });

    Quagga.onProcessed(result => {
        const drawingCanvas = Quagga.canvas.dom.overlay;
        drawingCanvas.style.display = 'none';
    });

    Quagga.onDetected(function (data) {
        // if (codeCollector.includes(data.codeResult.code) == false) {
        //     codeCollector.push(data.codeResult.code);
        // }
        $('#resultado').html('Código: ' + data.codeResult.code + '<br>Formato: ' + data.codeResult.format + '<br><br>');
        $('#modal_form').modal('hide');
        Quagga.stop();
        console.log(Quagga);
    });

    $(document).ready(function () {

        //datatables
        /*table = $('#table').DataTable({
            "processing": true, //Feature control the processing indicator.
            "serverSide": true, //Feature control DataTables' server-side processing mode.
            "order": [], //Initial no order.
            "language": {
                "url": "<?php //echo base_url('assets/datatables/lang_pt-br.json'); ?>"
            },
            // Load data for the table's content from an Ajax source
            "ajax": {
                "url": "<?php //echo site_url('st/detalhes_eventos/ajax_list') ?>",
                "type": "POST"
            },

            //Set column definition initialisation properties.
            "columnDefs": [
                {
                    'width': '100%',
                    'targets': [1]
                },
                {
                    'className': "text-nowrap",
                    "targets": [-1], //last column
                    "orderable": false, //set not orderable
                    "searchable": false //set not orderable
                }
            ]
        });*/

    });


    function addEvento() {
        save_method = 'add';
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string
        $('#modal_form').modal('show'); // show bootstrap modal
        $('.modal-title').text('Adicionar evento de apontamento'); // Set Title to Bootstrap modal title
        $('.combo_nivel1').hide();
    }


    function editEvento(id) {
        save_method = 'update';
        $('#form')[0].reset(); // reset form on modals
        $('.form-group').removeClass('has-error'); // clear error class
        $('.help-block').empty(); // clear error string

        //Ajax Load data from ajax
        $.ajax({
            url: "<?= site_url('st/detalhes_eventos/ajax_edit') ?>",
            type: "POST",
            dataType: "JSON",
            data: {id: id},
            success: function (data) {
                $('[name="id"]').val(data.id);
                $('[name="id_empresa"]').val(data.id_empresa);
                $('[name="codigo"]').val(data.codigo);
                $('[name="nome"]').val(data.nome);
                $('[name="tipo"]').val(data.tipo);

                $('#modal_form').modal('show');
                $('.modal-title').text('Editar evento de apontamento'); // Set title to Bootstrap modal title

            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error get data from ajax');
            }
        });

    }


    function reloadTable() {
        table.ajax.reload(null, false); //reload datatable ajax 
    }


    function save() {
        $('#btnSave').text('Salvando...'); //change button text
        $('#btnSave').attr('disabled', true); //set button disable 
        let url;

        if (save_method === 'add') {
            url = "<?= site_url('st/detalhes_eventos/ajax_add') ?>";
        } else {
            url = "<?= site_url('st/detalhes_eventos/ajax_update') ?>";
        }

        // ajax adding data to database
        $.ajax({
            url: url,
            type: "POST",
            data: $('#form').serialize(),
            dataType: "JSON",
            success: function (data) {
                if (data.status) //if success close modal and reload ajax table
                {
                    $('#modal_form').modal('hide');
                    reloadTable();
                }

                $('#btnSave').text('Salvar'); //change button text
                $('#btnSave').attr('disabled', false); //set button enable 
            },
            error: function (jqXHR, textStatus, errorThrown) {
                alert('Error adding / update data');
                $('#btnSave').text('Salvar'); //change button text
                $('#btnSave').attr('disabled', false); //set button enable 
            }
        });
    }


    function deleteEvento(id) {
        if (confirm('Deseja remover?')) {
            // ajax delete data to database
            $.ajax({
                url: "<?= site_url('st/detalhes_eventos/ajax_delete') ?>",
                type: "POST",
                dataType: "JSON",
                data: {id: id},
                success: function (data) {
                    //if success reload ajax table
                    $('#modal_form').modal('hide');
                    reloadTable();
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    $('#alert').html('<div class="alert alert-danger">Erro, tente novamente!</div>').hide().fadeIn('slow');
//                    alert('Error deleting data');
                }
            });
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
