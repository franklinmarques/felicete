<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="ThemeBucket">
    <link rel="shortcut icon" href="<?= base_url("assets/images/favicon.ico") ?>">

    <title>Felicete App</title>

    <!--Core CSS -->
    <link href="<?= base_url('assets/bs3/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/bootstrap-reset.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/font-awesome/css/font-awesome.css') ?>" rel="stylesheet"/>

    <!-- Custom styles for this template -->
    <link href="<?= base_url('assets/css/style.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/style-responsive.css') ?>" rel="stylesheet"/>

    <!--Core js-->
    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <script src="<?= base_url('assets/bs3/js/bootstrap.min.js') ?>"></script>
    <!-- Just for debugging purposes. Don't actually copy this line! -->
    <!--[if lt IE 9]>
    <script src="<?= base_url('assets/js/ie8-responsive-file-warning.js') ?>"></script>
    <![endif]-->
    <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->

    <?php if (!empty($imagem_fundo)): ?>
        <style>
            .login-page {
                background-image: url(<?= '../imagens/usuarios/' . $imagem_fundo ?>);
            }
        </style>
    <?php endif; ?>

    <?php if ($logoempresa): ?>
        <link rel="stylesheet"
              href="<?php echo base_url('assets/css/custom_' . $logoempresa . '.css'); ?>"/>
    <?php endif; ?>

    <style>
        .background-video {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            width: auto;
            height: auto;
            z-index: -1000;
            background: url(<?= '../imagens/usuarios/' . $imagem_fundo ?>) no-repeat;
            background-size: cover;
        }

        .form-control-static {
            padding-top: 0;
        }

        .login-page form button {
            margin-top: 0;
            margin-bottom: 10px;
        }

        .login-page form input[type="text"], .login-page form input[type="textarea"], .login-page form .btn {
            padding: 9px 6px !important;
            height: auto !important;
            font-size: 14px;
        }
    </style>
</head>

<body class="login-page">

<video autoplay loop poster="<?= base_url('imagens/usuarios/' . $imagem_fundo) ?>" class="background-video">
    <source src="<?= base_url('videos/usuarios/' . $video_fundo) ?>" type="video/mp4">
</video>

<div id="cookie" class="text-danger text-center" style="background-color: #ffe; display: none;">
    Este site usa Cookies! Habilite o uso de cookies em seu navegador para o correto funcionamento do site.
</div>
<div class="container">
    <?php
    if ($logoempresa) {
        $logo = base_url('imagens/usuarios/' . $logo);
        $hr = '<hr style="margin-top:10px; margin-bottom:10px;"/>';
    } else {
        $logo = base_url('assets/img/logorhsuite3.png');
        $cabecalho = '';
        $hr = '';
    }
    ?>
    <div style="width: 100%; max-width: 400px; margin: 0 auto;">
        <div align="center">
            <img src="<?= $logo; ?>" style="width: auto; max-height: 100px; margin-bottom: 3%;">
            <h4 style="color: #111343; text-shadow: 1px 1px 1px rgba(255,255,255,0.5);">
                <strong><?= $cabecalho; ?></strong></h4>
        </div>
    </div>
    <div class="login-wrapper">
        <!-- BEGIN alert -->
        <div id="alert" style="margin: 10px auto;"></div>
        <!-- END alert -->
        <!-- BEGIN Login Form -->
        <?= form_open('login/cadastrar_senha_geolocalizacao', 'data-aviso="alert" id="form_senha_geolocalizacao" class="ajax-simple" autocomplete="off"'); ?>
        <input type="hidden" name="token" value="<?= $token; ?>">
        <input type="hidden" name="id_empresa" value="<?= $id_empresa; ?>">
        <input type="hidden" name="email" value="<?= $email; ?>">
        <input type="hidden" name="usuario" value="<?= $nome; ?>">
        <input type="hidden" name="latitude" value="<?= $latitude; ?>">
        <input type="hidden" name="longitude" value="<?= $longitude; ?>">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4>Apontamento de horas</h4>
            </div>
            <div class="panel-body">
                <div class="row form-group">
                    <label class="col-sm-2 control-label">Usuário:</label>
                    <div class="col-sm-10">
                        <p class="form-control-static"><?= $nome; ?></p>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-sm-12 text-center">
                        <h3 style="margin-top: 5px;">Digite senha para cadastrar geolocalização</h3>
                    </div>
                </div>
                <br>
                <div class="row form-group form-horizontal">
                    <label class="col-sm-3 control-label">Senha:</label>
                    <div class="col-sm-6">
                        <input type="password" name="senha" value="" class="form-control input-sm" maxlength="5">
                    </div>
                </div>
                <br>
                <br>
                <div class="row">
                    <div class="col-sm-6">
                        <a href="<?= site_url($login); ?>" class="btn btn-primary  btn-block"><i
                                    class="fa fa-long-arrow-left"></i> Voltar ao portal</a>
                    </div>
                    <div class="col-sm-6">
                        <button type="submit" class="btn btn-primary btn-block">Entrar</button>
                    </div>
                </div>
            </div>
        </div>
        <?= form_close(); ?>

        <a class="btn btn-primary form-control" style="box-shadow: 1px 2px 4px rgba(0, 0, 0, .15);" href="vagas">
            Consultar vagas | Cadastrar currículo
        </a>
        <br>
        <?php if ($visualizacao_pilula_conhecimento): ?>
            <button type="button" class="btn btn-primary form-control"
                    style="margin-top: 3px; box-shadow: 1px 2px 4px rgba(0, 0, 0, .15);"
                    data-toggle="modal" data-target="#modal_pilulas_conhecimento">
                Pílulas de Conhecimento
            </button>
        <?php endif; ?>

    </div>

</div>
<footer class="footer">
    <p style="text-align: center; color: rgb(21,24,96); text-shadow: -1px -1px 0 rgba(255,255,255,0.51);">Copyright
        &copy;
        PeopleNet In
        Education<br>
        <a href="mailto:contato@rhsuite.com.br" style="color: #151860;">contato@rhsuite.com.br</a>
        <!--| <a
                href="mailto:contato@multirh.com.br" style="color: #151860;">contato@multirh.com.br</a>-->
    </p>
</footer>

<!-- Placed js at the end of the document so the pages load faster -->

<!--Core js-->
<script src="<?= base_url("assets/js/ajax/ajax.simple.js") ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>
<script src="<?= base_url('assets/js/moment.js') ?>"></script>

<script>

    $(document).ready(function () {
        obterGeolocalizacao();
    });

    const tmpcookie = new Date();
    chkcookie = (tmpcookie.getTime() + '');
    document.cookie = "chkcookie=" + chkcookie + "; path=/";

    $('.date').mask('00/00/0000');
    $('.time').mask('00:00');

    if (document.cookie.indexOf(chkcookie, 0) < 0) {
        $('#cookie').show();
    } else {
        $('#cookie').hide();
    }

    $(document).ajaxComplete(function (event, jqXHR) {
        const retorno = jqXHR.responseJSON.retorno;
        if (retorno !== undefined && retorno === 1) {
            const data = jqXHR.responseJSON.data;
            const saida = jqXHR.responseJSON.saida;
            // alert(saida);
            $('#modal_apontamento_horas_usuario').html(data.usuario);
            $('#modal_apontamento_horas_turno').html(data.turno);
            $('#modal_apontamento_horas_data_hora').html(data.data_hora);
            $('#modal_apontamento_horas').modal('show');
        }
    });


    $('#modal_apontamento_horas').on('hide.bs.modal', function () {
        location.href = "<?= site_url($login); ?>";
    });


    $('#form_apontamento_hora [name="modo_cadastramento"]').on('change', function () {
        if (this.checked) {
            $('.manual').show();
        } else {
            $('.manual input, .manual textarea').val('');
            $('.manual').hide();
        }
    });


    $('#area_conhecimento').on('change', function () {
        const tema = $('#tema').val();
        $.ajax({
            'url': "<?= site_url('login/filtrar_temas') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'area_conhecimento': this.value,
                'tema': tema
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else {
                    $('#tema').html($(json.tema).html());

                    if ($('#tema').val() !== tema) {
                        $('#tema').trigger('change');
                    }
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao montar a estrutura');
            }
        });
    });


    $('#tema').on('change', function () {
        $.ajax({
            'url': "<?= site_url('login/mostrar_pilula_conhecimento') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'tema': this.value
            },
            'success': function (json) {
                if (json.erro) {
                    alert(json.erro);
                } else if (json.conteudo) {
                    $('#conteudo').html($(json.conteudo).html());
                } else {
                    $('#conteudo').html('');
                }
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao montar a estrutura');
            }
        });
    });


    function confirmarApontamentoHora() {
        let data_hora;
        const turno = $('#form_apontamento_hora [name="turno_evento"]:checked').val();
        if ($('#form_apontamento_hora [name="modo_cadastramento"]').is(':checked')) {
            data_hora = $('#form_apontamento_hora [name="data"]').val() + ' ' + $('#form_apontamento_hora [name="hora"]').val();
        } else {
            data_hora = moment().format('DD/MM/YYYY HH:mm');
        }
        $('#modal_confirm_apontamento_horas_usuario').html('<?= $nome; ?>');
        $('#modal_confirm_apontamento_horas_turno').html(turno === 'S' ? 'Término' : 'Início');
        $('#modal_confirm_apontamento_horas_data_hora').html(data_hora);
        $('#modal_confirm_apontamento_horas').modal('show');
    }


    function salvarApontamentoHora() {
        $('#modal_confirm_apontamento_horas').modal('hide');
        $('#form_apontamento_hora').submit();
    }


    function obterGeolocalizacao() {
        // if ($('#form_apontamento_hora [name="geolocalizacao"]').is(':checked') === false) {
        // 	$('#latitude, #longitude').html('');
        // 	return false;
        // }
        $('#latitude, #longitude').html('<span class="text-muted">Carregando...</span>');
        let showPosition;
        let showError;
        if (navigator.geolocation) {
            showPosition = function (position) {
                const value = position.coords.latitude + ', ' + position.coords.longitude;
                $('#form_apontamento_hora [name="geolocalizacao"]').val(value);
                $('#latitude').html('<span class="text-success">' + position.coords.latitude.toFixed(4) + '</span>');
                $('#longitude').html('<span class="text-success">' + position.coords.longitude.toFixed(4) + '</span>');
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
                $('#latitude, #longitude').html('<span class="text-danger">Não foi possível carregar.</span>');
            }
            navigator.geolocation.getCurrentPosition(showPosition, showError, {'enableHighAccuracy': true});
        } else {
            alert('A geolocalização não é suportada pelo navegador.');
            $('#latitude, #longitude').html('<span class="text-danger">Não foi possível carregar.</span>');
        }
    }

</script>

</body>
</html>