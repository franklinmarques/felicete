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
    <link rel="stylesheet" href="<?= base_url('assets/bs3/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-reset.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/font-awesome/css/font-awesome.css') ?>"/>

    <!-- Custom styles for this template -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/style-responsive.css') ?>"/>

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
    <div style="width: 100%; max-width: 400px; margin: 0 auto;">
        <div align="center">
            <img src="<?= base_url('imagens/usuarios/CPS-ANGEL.jpg') ?>"
                 style="width: auto; max-height: 100px; margin-bottom: 3%;">
            <h4 style="color: #111343; text-shadow: 1px 1px 1px rgba(255,255,255,0.5);">
                <strong>Sistema de Controle de Medições</strong></h4>
        </div>
    </div>
    <div class="login-wrapper">
        <!-- BEGIN alert -->
        <div id="alert" style="margin: 10px auto;"></div>
        <!-- END alert -->
        <!-- BEGIN Login Form -->
        <?= form_open('login/autenticacao_json', 'data-aviso="alert" id="form-login" class="ajax-simple" autocomplete="off"') ?>
        <input type="hidden" name="geolocalizacao" value="">
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4> Entre na sua conta</h4>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                        <input type="text" name="email" placeholder="E-mail" class="form-control" autofocus=""/>
                    </div>
                </div>
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                        <input type="password" name="senha" placeholder="Senha" class="form-control"
                               autocomplete="new-password"/>
                    </div>
                </div>
                <div class="form-group">
                    <div class="controls">
                        <button type="submit" id="btnLogin" class="btn btn-primary form-control">Entrar</button>
                    </div>
                </div>
                <!-- END Login Form -->
                <hr style="margin-top: 10px; margin-bottom: 10px;"/>
                <p class="clearfix">
                    <a href="#" class="goto-forgot pull-left" style="color: #111343;">Esqueceu a senha?</a>
                </p>
            </div>
        </div>
        <?= form_close() ?>

        <!-- BEGIN Forgot Password Form -->
        <?= form_open('login/recuperar_senha', 'data-aviso="alert" id="form-forgot" class="ajax-simple" style="display:none"') ?>
        <div class="panel panel-info">
            <div class="panel-heading">
                <h4>Recupere sua senha</h4>
            </div>
            <div class="panel-body">
                <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
                        <input type="text" name="email" placeholder="E-mail" class="form-control"/>
                    </div>
                </div>
                <div class="form-group">
                    <div class="controls">
                        <button type="submit" class="btn btn-primary form-control">Recuperar</button>
                    </div>
                </div>
                <hr>
                <p class="clearfix">
                    <a href="#" class="goto-login pull-left" style="color: #111343;"><i
                                class="fa fa-long-arrow-left"></i> Voltar</a>
                </p>
            </div>
        </div>
        <?= form_close() ?>

        <!-- END Main Content -->

    </div>

</div>
<footer class="footer">
    <?php if ($visualizacao_rodape): ?>
        <p style="text-align: center; color: rgb(21,24,96); text-shadow: -1px -1px 0 rgba(255,255,255,0.51);">Copyright
            &copy;
            2020 RhSuite - Automação de RH<br>
            <a href="mailto:contato@rhsuite.com.br" style="color: #151860;">contato@rhsuite.com.br</a>
            <!--| <a
                    href="mailto:contato@multirh.com.br" style="color: #151860;">contato@multirh.com.br</a>-->
        </p>
    <?php endif; ?>
</footer>

<!-- Placed js at the end of the document so the pages load faster -->

<!--Core js-->
<script src="<?= base_url('assets/js/ajax/ajax.simple.js') ?>"></script>

<script>
    const tmpcookie = new Date();
    chkcookie = (tmpcookie.getTime() + '');
    document.cookie = "chkcookie=" + chkcookie + "; path=/";

    if (document.cookie.indexOf(chkcookie, 0) < 0) {
        $('#cookie').show();
    } else {
        $('#cookie').hide();
    }

    function goToForm(form) {
        $('#alert').slideUp(400, function () {
            $('#alert').html('').hide();
            $('.login-wrapper > form:visible').fadeOut(500, function () {
                $('#form-' + form).fadeIn(500);
            });
        });
    }

    $(function () {
        $('.goto-login').click(function () {
            goToForm('login');
        });
        $('.goto-forgot').click(function () {
            goToForm('forgot');
        });
        $('.goto-register').click(function () {
            goToForm('register');
        });
    });

</script>

</body>
</html>