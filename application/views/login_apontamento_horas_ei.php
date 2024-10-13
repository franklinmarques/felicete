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
                background-image: url(<?= base_url('imagens/usuarios/' . $imagem_fundo) ?>);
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
            background: url(<?= base_url('imagens/usuarios/' . $imagem_fundo); ?>) no-repeat;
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
        <?= form_open('login_apontamento_horas/registrar_ei', 'data-aviso="alert" id="form_apontamento_hora" class="ajax-simple" autocomplete="off"'); ?>
        <input type="hidden" name="token" value="<?= $token; ?>">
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
                <!--<div class="row form-group">
					<label class="col-sm-2 control-label">Usuário:<br>Escola:<br>Aluno(s):</label>
					<div class="col-sm-10">
						<p class="form-control-static"><? /*= $nome; */ ?><br>
							<span id="nome_escola"><? /*= $escola; */ ?></span><br>
							<span id="nome_aluno"><? /*= $alunos; */ ?></span>
						</p>
					</div>
				</div>-->
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <div class="radio">
                                <label>
                                    <input type="radio" name="turno_evento"
                                           value="E" <?= $turno_evento === 'E' ? 'checked' : ''; ?>> Início atividades
                                </label>
                            </div>
                            <div class="radio">
                                <label>
                                    <input type="radio" name="turno_evento"
                                           value="S" <?= $turno_evento === 'S' ? 'checked' : ''; ?>> Término atividades
                                </label>
                            </div>
                            <div class="radio">
                                <label class="text-nowrap">
                                    <input type="radio" name="turno_evento"
                                           value="F" <?= $turno_evento === 'F' ? 'checked' : ''; ?>>
                                    Feriado/emenda/recesso/evento unidade
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <label>Período</label>
                        <select name="numero_turno" class="form-control">
                            <option value="">...</option>
                            <option value="1">Manhã</option>
                            <option value="2">Tarde</option>
                            <option value="3">Noite</option>
                        </select>
                    </div>
                    <div class="col-sm-2">
                        <label>Livro</label>
                        <br>
                        <button type="button" style="font-size: 10px;" onclick="abrirLivroAta();"
                                class="btn btn-primary btn-xs btn-block">ATA
                        </button>
                    </div>
                </div>
                <div class="row" id="tipo_evento_especial"
                     style="display:<?= $turno_evento === 'F' ? 'block' : 'none'; ?>;">
                    <div class="col-sm-7">
                        <label>Tipo de evento especial</label>
                        <select name="tipo_evento_especial" class="form-control">
                            <option value="FE">Feriado</option>
                            <option value="EM">Emenda de feriado</option>
                            <option value="RE">Recesso</option>
                            <option value="EE">Evento extra</option>
                            <option value="HE">Horas de estudo</option>
                            <option value="SL">Sábado letivo</option>
                        </select>
                    </div>
                    <div class="col-sm-5" id="qtde_horas" style="display: none;">
                        <label>Qtde. horas</label>
                        <input type="text" name="qtde_horas" class="form-control text-center time" placeholder="hh:mm">
                    </div>
                </div>
                <div class="row" id="horarios_evento_extra" style="display: none;">
                    <div class="col-sm-5">
                        <label>Horário entrada</label>
                        <input type="text" name="horario_entrada" class="form-control text-center time"
                               placeholder="hh:mm">
                    </div>
                    <div class="col-sm-5">
                        <label>Horário saída</label>
                        <input type="text" name="horario_saida" class="form-control text-center time"
                               placeholder="hh:mm">
                    </div>
                </div>
                <div class="row" id="observacoes" style="display: none;">
                    <div class="col-sm-12">
                        <label>Observações</label>
                        <textarea name="observacoes" class="form-control unchanged"
                                  rows="3"><?= $observacoes ?></textarea>
                    </div>
                </div>
                <br>
                <hr style="margin-bottom: 5px; border-top: 2px inset #111343;">
                <div class="form-group">
                    <label class="checkbox-inline">
                        <input type="checkbox" name="modo_cadastramento" value="M"> Apontamento manual
                    </label>
                </div>
                <div class="row manual" style="display: none;">
                    <div class="col-sm-7">
                        <label class="control-label">Data</label>
                        <input type="text" name="data" placeholder="dd/mm/aaaa" class="form-control text-center date">
                    </div>
                    <div class="col-sm-5" id="hora_evento">
                        <label class="control-label">Hora</label>
                        <input type="text" name="hora" placeholder="hh:mm" class="form-control text-center time">
                    </div>
                </div>
                <br>
                <div class="form-group manual" id="justificativa" style="display: none;">
                    <label class="control-label">Justificativa</label>
                    <textarea name="justificativa" class="form-control unchanged"
                              rows="3"></textarea>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <a href="<?= site_url($login); ?>" class="btn btn-primary  btn-block"><i
                                    class="fa fa-long-arrow-left"></i> Voltar ao portal</a>
                    </div>
                    <div class="col-sm-6">
                        <button type="button" onclick="confirmarApontamentoHora();" class="btn btn-primary btn-block">
                            Apontar evento
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?= form_close(); ?>

        <!--        <div id="mapa"></div>-->

        <a class="btn btn-primary form-control" style="box-shadow: 1px 2px 4px rgba(0, 0, 0, .15);"
           href="<?= site_url('vagas'); ?>">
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


    <div id="modal_livro_ata" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span
                                aria-hidden="true">&times;</span></button>
                    <h3 class="modal-title">Livro ATA</h3>
                </div>
                <div class="modal-body">
                    <?= form_open('login_apontamento_horas/registrar_ei', 'data-aviso="alert" id="form_livro_ata" class="ajax-simple form-horizontal" autocomplete="off"'); ?>
                    <input type="hidden" name="token" value="<?= $token; ?>">
                    <input type="hidden" name="incluir_livro_ata" value="1">
                    <input type="hidden" name="incluir_apontamento" value="">
                    <input type="hidden" name="turno_evento" value="">
                    <input type="hidden" name="hora" value="">
                    <input type="hidden" name="automatico" value="">
                    <input type="hidden" name="observacoes" value="">
                    <input type="hidden" name="justificativa" value="">
                    <div class="form-group">
                        <label class="col-sm-1 control-label"><strong>Dia</strong></label>
                        <div class="col-sm-1">
                            <input type="text" name="dia" class="form-control filtro text-center dia" placeholder="dd"
                                   onchange="preencherLivroAta();">
                        </div>
                        <label class="col-sm-1 control-label"><strong>Mês</strong></label>
                        <div class="col-sm-2">
                            <?= form_dropdown('mes', $meses, date('m'), 'class="form-control filtro" onchange="preencherLivroAta();"') ?>
                        </div>
                        <label class="col-sm-1 control-label"><strong>Ano</strong></label>
                        <div class="col-sm-2">
                            <input type="text" name="ano" class="form-control filtro text-center ano" placeholder="aaaa"
                                   onchange="preencherLivroAta();">
                        </div>
                        <label class="col col-sm-1 control-label"><strong>Período</strong></label>
                        <div class="col col-sm-2">
                            <select name="periodo" class="form-control filtro">
                                <option value="">...</option>
                                <option value="1">Manhã</option>
                                <option value="2">Tarde</option>
                                <option value="3">Noite</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <!--<label class="col col-sm-3 control-label"><strong>Período relatório: dia início - dia término
                                (Ex.: 01 a 07)</strong></label>
                        <div class="col col-sm-8">
                            <input type="text" name="periodo_relatorio" class="form-control">
                        </div>-->
                        <label class="col col-sm-3 control-label"><strong>Início período ATA</strong></label>
                        <div class="col col-sm-2">
                            <input type="text" name="data_inicio_periodo" class="form-control text-center date"
                                   placeholder="dd/mm/aaaa">
                        </div>
                        <label class="col col-sm-3 control-label"><strong>Término período ATA</strong></label>
                        <div class="col col-sm-2">
                            <input type="text" name="data_termino_periodo" class="form-control text-center date"
                                   placeholder="dd/mm/aaaa">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col col-sm-3 control-label"><strong>Profissional</strong></label>
                        <div class="col col-sm-8">
                            <input type="text" name="profissional" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Aluno(s)</strong></label>
                        <div class="col-sm-8">
                            <input type="text" name="alunos" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Curso</strong></label>
                        <div class="col-sm-8">
                            <input type="text" name="curso" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Módulo</strong></label>
                        <div class="col-sm-8">
                            <input type="text" name="modulo" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Escola</strong></label>
                        <div class="col-sm-8">
                            <input type="text" name="escola" class="form-control">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Atividades realizadas</strong></label>
                        <div class="col-sm-8">
                            <textarea name="atividades_realizadas" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Dificuldades encontradas</strong></label>
                        <div class="col-sm-8">
                            <textarea name="dificuldades_encontradas" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-3 control-label"><strong>Sugestões para as
                                dificuldades/observações</strong></label>
                        <div class="col-sm-8">
                            <textarea name="sugestoes_observacoes" class="form-control"></textarea>
                        </div>
                    </div>
                    <?= form_close(); ?>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="salvarLivroAta();" class="btn btn-success">Salvar</button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->


    <div id="modal_apontamento_horas_pendente" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Você possui um apontamento de horas pendente</h3>
                </div>
                <div class="modal-body">
                    <div class="row form-group">
                        <label class="col-sm-4 control-label"><strong>Colaborador(a):</strong></label>
                        <div class="col-sm-8">
                            <p id="modal_apontamento_horas_pendente_usuario" class="form-control-static text-danger"
                               style="font-weight: bold;"></p>
                        </div>
                    </div>
                    <div class="row form-group">
                        <label class="col-sm-4 control-label">
                            <strong>Data e hora do evento de <span
                                        id="modal_apontamento_horas_pendente_turno"></span>:</strong>
                        </label>
                        <div class="col-sm-8">
                            <p id="modal_apontamento_horas_pendente_data_hora"
                               class="form-control-static text-danger" style="font-weight: bold;"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-warning" data-dismiss="modal"
                            onclick="apontarEventoPendente();">Efetuar <span
                                id="modal_apontamento_horas_pendente_btn"></span> manualmente
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->


    <div id="modal_confirm_apontamento_horas" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Deseja confirmar o apontamento de horas?</h3>
                </div>
                <div class="modal-body">
                    <div class="row form-group">
                        <label class="col-sm-4 control-label"><strong>Colaborador(a):</strong></label>
                        <div class="col-sm-8">
                            <p id="modal_confirm_apontamento_horas_usuario" class="form-control-static text-danger"
                               style="font-weight: bold;"></p>
                        </div>
                    </div>
                    <div class="row form-group">
                        <label class="col-sm-4 control-label">
                            <strong><span id="modal_confirm_apontamento_horas_turno"></span> das atividades:</strong>
                        </label>
                        <div class="col-sm-8">
                            <p id="modal_confirm_apontamento_horas_data_hora"
                               class="form-control-static text-danger" style="font-weight: bold;"></p>
                        </div>
                    </div>
                    <div class="row form-group">
                        <label class="col-sm-4 control-label">
                            <strong>Tipo de apontamento:</strong>
                        </label>
                        <div class="col-sm-8">
                            <p id="modal_confirm_apontamento_horas_tipo_evento"
                               class="form-control-static text-danger" style="font-weight: bold;"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="salvarApontamentoHora();" class="btn btn-success">Confirmar
                    </button>
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->


    <div id="modal_apontamento_horas" class="modal fade" data-backdrop="static" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Evento registrado com sucesso</h3>
                </div>
                <div class="modal-body">
                    <div class="row form-group">
                        <label class="col-sm-4 control-label"><strong>Colaborador(a):</strong></label>
                        <div class="col-sm-8">
                            <p id="modal_apontamento_horas_usuario" class="form-control-static"></p>
                        </div>
                    </div>
                    <div class="row form-group">
                        <label class="col-sm-4 control-label">
                            <strong><span id="modal_apontamento_horas_turno"></span> das atividades:</strong>
                        </label>
                        <div class="col-sm-8">
                            <p id="modal_apontamento_horas_data_hora" class="form-control-static"></p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <div id="modal_pilulas_conhecimento" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" style="float:right;" class="btn btn-default" data-dismiss="modal">Fechar
                    </button>
                    <h4 class="modal-title text-primary">
                        <strong>Programa de Formação Continuada - Pílulas de Conhecimento</strong>
                    </h4>
                </div>
                <div class="modal-body">
                    <form class="form-horizontal">
                        <div class="form-group">
                            <label for="area_conhecimento" class="col-sm-3 text-primary control-label"><strong>Área
                                    de conhecimento</strong></label>
                            <div class="col-sm-4">
                                <?= form_dropdown('area_conhecimento', $area_conhecimento, '', 'id="area_conhecimento" class="form-control" autocomplete="off"'); ?>
                            </div>
                            <label for="tema" class="col-sm-1 text-primary control-label"><strong>Tema</strong></label>
                            <div class="col-sm-4">
                                <?= form_dropdown('tema', $tema, '', 'id="tema" class="form-control" autocomplete="off"'); ?>
                            </div>
                        </div>

                        <div class="row form-group">
                            <div class="col-xs-12">
                                <div id="conteudo" class="embed-responsive embed-responsive-16by9"></div>
                            </div>
                        </div>
                    </form>
                    <div class="form-group">
                    </div>
                </div>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

</div>
<footer class="footer">
    <p style="text-align: center; color: rgb(21,24,96); text-shadow: -1px -1px 0 rgba(255,255,255,0.51);">Copyright
        &copy; 2020 RhSuite - Automação de RH<br>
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
<!--<script async defer
		src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDH2QF9SdeILcFQB5XWHdYe3evjZ6OxJuk&callback=initMap"
		type="text/javascript"></script>-->
<!--<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDH2QF9SdeILcFQB5XWHdYe3evjZ6OxJuk&callback=initMap"></script>-->

<script>

    const tmpcookie = new Date();
    chkcookie = (tmpcookie.getTime() + '');
    document.cookie = "chkcookie=" + chkcookie + "; path=/";

    if (document.cookie.indexOf(chkcookie, 0) < 0) {
        $('#cookie').show();
    } else {
        $('#cookie').hide();
    }

    $('.date').mask('00/00/0000');
    $('.dia').mask('00');
    $('.ano').mask('0000');
    $('.time').mask('00:00');

    let apontamento_horas_pendente_evento;

    $(document).ready(function () {
        obterGeolocalizacao();
    });

    $(document).ajaxComplete(function (event, jqXHR, settings) {
        if (settings.url === '<?= site_url('login_apontamento_horas/validar') ?>') {
            let json = jqXHR.responseJSON;
            if (json.retorno === 'EI') {
                // setFormAta(true);
                // let data = $('#form_apontamento_hora [name="data"]').val();
                // if (data) {
                //     data = moment(data, 'DD/MM/YYYY');
                // } else {
                //     data = moment();
                // }
                /*if ($('#form_livro_ata [name="turno_evento"]').val() === 'S' && data.weekday() === 5) {
                    $('#modal_livro_ata').modal('show');
                } else {
                }*/
                $('#form_apontamento_hora').submit();
            } else if (json.retorno === 'ICOM') {
                let turno = $('#form_apontamento_hora [name="turno_evento"]:checked').val();
                let data_hora = moment().format('DD/MM/YYYY HH:mm');
                if ($('#form_apontamento_hora [name="modo_cadastramento"]').is(':checked')) {
                    data_hora = $('#form_apontamento_hora [name="data"]').val() + ' ' + $('#form_apontamento_hora [name="hora"]').val();
                }
                if ($('#form_apontamento_hora [name="tipo_horario_especial"][value="HF"]').is(':checked')) {
                    if ($('#form_apontamento_hora [name="numero_turno"]').val()) {
                        turno = '(' + $('#form_apontamento_hora [name="numero_turno"]').val() + '&ordm; turno)';
                    } else {
                        turno = '(turno não definido)';
                    }
                }

                if (json.data !== undefined) {
                    apontamento_horas_pendente_evento = json.evento;
                    if (json.evento === 'E') {
                        $('#modal_apontamento_horas_pendente .modal-title').html('Você esqueceu de fazer a entrada');
                        $('#modal_apontamento_horas_pendente_turno').html('saída');
                        $('#modal_apontamento_horas_pendente_btn').html('entrada');
                    } else {
                        $('#modal_apontamento_horas_pendente .modal-title').html('Você esqueceu de fazer a saída');
                        $('#modal_apontamento_horas_pendente_turno').html('entrada');
                        $('#modal_apontamento_horas_pendente_btn').html('saída');
                    }
                    $('#modal_apontamento_horas_pendente_usuario').html('<?= $nome; ?>');
                    $('#modal_apontamento_horas_pendente_data_hora').html(json.data + ' às ' + json.hora);
                    $('#modal_apontamento_horas_pendente').modal('show');
                } else {
                    $('#modal_confirm_apontamento_horas_usuario').html('<?= $nome; ?>');
                    $('#modal_confirm_apontamento_horas_turno').html(turno === 'S' ? 'Término' : 'Início');
                    $('#modal_confirm_apontamento_horas_data_hora').html(data_hora);
                    $('#modal_confirm_apontamento_horas_tipo_evento').html($('#form_apontamento_hora [name="tipo_horario_especial"]:checked').parent().text() + turno);
                    $('#modal_confirm_apontamento_horas').modal('show');
                }
            } else {
                alert(json.aviso);
            }

        } else if (settings.url === '<?= site_url('login_apontamento_horas/recuperar_dia_selecionado') ?>') {
            // $('#form_apontamento_hora [name="observacoes"]').val(jqXHR.responseJSON.observacoes);
            // $('#form_apontamento_hora [name="justificativa"]').val(jqXHR.responseJSON.justificativa);
        } else if (settings.url === '<?= site_url('login_apontamento_horas/preencher_livro_ata') ?>') {
            // $('#nome_escola').html(jqXHR.responseJSON.escola);
            // $('#nome_alunos').html(jqXHR.responseJSON.alunos);
            $('#form_livro_ata [name="periodo_relatorio"]').val(jqXHR.responseJSON.periodo_relatorio);
            $('#form_livro_ata [name="profissional"]').val(jqXHR.responseJSON.profissional);
            $('#form_livro_ata [name="alunos"]').val(jqXHR.responseJSON.alunos);
            $('#form_livro_ata [name="curso"]').val(jqXHR.responseJSON.curso);
            $('#form_livro_ata [name="modulo"]').val(jqXHR.responseJSON.modulo);
            $('#form_livro_ata [name="escola"]').val(jqXHR.responseJSON.escola);
            // $('#form_livro_ata [name="atividades_realizadas"]').val(jqXHR.responseJSON.atividades_realizadas);
            // $('#form_livro_ata [name="dificuldades_encontradas"]').val(jqXHR.responseJSON.dificuldades_encontradas);
            // $('#form_livro_ata [name="sugestoes_observacoes"]').val(jqXHR.responseJSON.sugestoes_observacoes);
        } else {
            let retorno = jqXHR.responseJSON.retorno;
            if (retorno !== undefined && retorno === 1) {
                if (data.livro_ata) {
                    location.href = "<?= site_url($login); ?>";
                    return false;
                }
                let data = jqXHR.responseJSON.data;
                let saida = jqXHR.responseJSON.saida;
                if (saida !== null) {
                    // alert(saida);
                }
                $('#modal_apontamento_horas_usuario').html(data.usuario);
                $('#modal_apontamento_horas_turno').html(data.turno);
                $('#modal_apontamento_horas_data_hora').html(data.data_hora);
                // if (data.livro_ata) {
                //     $('#modal_apontamento_horas .modal-title').html('ATA registrada com sucesso');
                // }
                $('#modal_apontamento_horas').modal('show');
            }
        }
    });

    // qtde horas - evento extra
    // fe em re - observacao
    // ejustificativa - feriado

    $('#form_apontamento_hora [name="turno_evento"]').on('change', function () {
        let manual = $('#form_apontamento_hora [name="modo_cadastramento"]').is(':checked');
        if (this.value === 'S') {
            $('#hora_evento').show();
            $('#tipo_evento_especial, #observacoes, #horarios_evento_extra').hide();
            if (manual) {
                $('#justificativa').show();
            } else {
                $('#justificativa').hide();
            }
        } else if (this.value === 'F') {
            $('#tipo_evento_especial').show();
            $('#hora_evento, #horarios_evento_extra').hide();
            $('#tipo_evento_especial [name="tipo_evento_especial"]').trigger('change');
            if ((['EE', 'HE', 'SL']).includes($('#tipo_evento_especial [name="tipo_evento_especial"]').val())) {
                $('#horarios_evento_extra').show();
            } else {
                $('#horarios_evento_extra').hide();
            }
        } else {
            $('#hora_evento').show();
            $('#observacoes, #tipo_evento_especial, #justificativa, #horarios_evento_extra').hide();
            if (manual) {
                $('#justificativa').show();
            } else {
                $('#justificativa').hide();
            }
        }
    });


    $('#tipo_evento_especial [name="tipo_evento_especial"]').on('change', function () {
        if (this.value === 'EE' || this.value === 'HE' || this.value === 'SL') {
            $('#qtde_horas, #horarios_evento_extra').show();
            $('#observaoces').hide();
        } else {
            $('#observaoces').show();
            $('#qtde_horas, #horarios_evento_extra').hide();
        }
    });


    $('#form_livro_ata .filtro').on('change', function () {
        preencherLivroAta();
    });


    $('#form_apontamento_hora [name="data"]').on('change', function () {
        let data_evento = moment(this.value, 'DD/MM/YYYY');
        if (data_evento.isValid() === false) {
            return false;
        }

        $.ajax({
            'url': "<?= site_url('login_apontamento_horas/recuperar_dia_selecionado') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_usuario': '<?= $id ?>',
                'data_evento': data_evento.format('YYYY-MM-DD'),
                'periodo': $('#form_apontamento_hora [name="numero_turno"]').val(),
            },
            'beforeSend': function () {
                $('#form_apontamento_hora [name="observacoes"], #form_apontamento_hora [name="justificativa"]').prop('disabled', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao confirmar o apontamento de horas');
            },
            'complete': function () {
                $('#form_apontamento_hora [name="observacoes"], #form_apontamento_hora [name="justificativa"]').prop('disabled', false);
            }
        });
    });


    $('#modal_livro_ata').on('shown.bs.modal', function () {
        setFormAta();
    });


    $('#form_apontamento_hora [name="tipo_horario_especial"]').on('change', function () {
        $('#form_apontamento_hora [name="numero_turno"]').prop('disabled', this.value !== 'HF');
    });


    $('#modal_apontamento_horas').on('hide.bs.modal', function () {
        location.href = "<?= site_url($login); ?>";
    });


    $('#form_apontamento_hora [name="modo_cadastramento"]').on('change', function () {
        if (this.checked) {
            $('.manual').show();
            $('#tipo_evento_especial [name="tipo_evento_especial"]').trigger('change');
        } else {
            $('.manual input, .manual textarea').val('');
            $('.manual').hide();
        }
    });


    $('#area_conhecimento').on('change', function () {
        let tema = $('#tema').val();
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


    function abrirLivroAta() {
        if ($('#form_apontamento_hora [name="numero_turno"]').val() == '') {
            alert('Por favor selecione um período para registro da ata.');
            return false;
        }
        $('#form_livro_ata [name="periodo"]').val($('#form_apontamento_hora [name="numero_turno"]').val());
        preencherLivroAta();
        $('#modal_livro_ata').modal('show');
    }


    function preencherLivroAta() {
        let data_evento = moment().set({
            'year': parseInt($('#form_livro_ata [name="ano"]').val()),
            'month': parseInt($('#form_livro_ata [name="mes"]').val()) - 1,
            'date': parseInt($('#form_livro_ata [name="dia"]').val()),
        });

        $.ajax({
            'url': "<?= site_url('login_apontamento_horas/preencher_livro_ata') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': {
                'id_usuario': '<?= $id ?>',
                'data_evento': data_evento.isValid() ? data_evento.format('YYYY-MM-DD') : null,
                'periodo': $('#form_livro_ata [name="periodo"]').val(),
            },
            'beforeSend': function () {
                $('#btn_livro_ata').prop('disabled', true);
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao abrir o livro ata');
            },
            'complete': function () {
                $('#btn_livro_ata').prop('disabled', false);
            }
        });
    }


    function setFormAta(incluir_apontamento = false) {
        $('#form_livro_ata [name="turno_evento"]').val($('#form_apontamento_hora [name="turno_evento"]:checked').val());
        let data = $('#form_apontamento_hora [name="data"]').val();
        if (data) {
            data = moment(data, 'DD/MM/YYYY');
        } else {
            data = moment();
        }
        $('#form_livro_ata [name="incluir_apontamento"]').val(incluir_apontamento ? '1' : '');
        $('#form_livro_ata [name="dia"]').val(data.format('DD'));
        $('#form_livro_ata [name="mes"]').val(data.format('MM'));
        $('#form_livro_ata [name="ano"]').val(data.format('YYYY'));
        $('#form_livro_ata [name="profissional"]').val('<?= $nome; ?>');
        $('#form_livro_ata [name="periodo"]').val($('#form_apontamento_hora [name="numero_turno"]').val());
        $('#form_livro_ata [name="automatico"]').val($('#form_apontamento_hora [name="modo_cadastramento"]').val() !== 'M' ? '1' : '');
        // $('#form_livro_ata [name="observacoes"]').val($('#form_apontamento_hora [name="observacoes"]').val());
        $('#form_livro_ata [name="justificativa"]').val($('#form_apontamento_hora [name="justificativa"]').val());

        let hora = $('#form_apontamento_hora [name="hora"]').val();
        if (hora.length === 0) {
            hora = moment().format('HH:mm');
        }
        $('#form_livro_ata [name="hora"]').val(hora);
    }


    function confirmarApontamentoHora() {
        $.ajax({
            'url': "<?= site_url('login_apontamento_horas/validar') ?>",
            'type': 'POST',
            'dataType': 'json',
            'data': $('#form_apontamento_hora').serialize(),
            'beforeSend': function () {
                $('#form_apontamento_hora [name="hora"], #form_apontamento_hora [name="data"]').css('background-color', '#fff');
            },
            'error': function (jqXHR, textStatus, errorThrown) {
                alert('Erro ao confirmar o apontamento de horas');
            }
        });
    }


    function apontarEventoPendente() {
        $('#form_apontamento_hora [name="turno_evento"][value="' + apontamento_horas_pendente_evento + '"]').prop('checked', true);
        $('#form_apontamento_hora [name="modo_cadastramento"]').prop('checked', true);
        $('#form_apontamento_hora [name="hora"], #form_apontamento_hora [name="data"]').val('').css('background-color', '#ff0');
    }


    function salvarApontamentoHora() {
        $('#modal_confirm_apontamento_horas').modal('hide');
        $('#form_apontamento_hora').submit();
    }


    function salvarLivroAta() {
        $('#form_livro_ata').submit();
        $('#modal_livro_ata').modal('hide');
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
                exibirPosicaoMapa(position);
                let value = position.coords.latitude + ', ' + position.coords.longitude;
                console.log(value);
                $('#form_apontamento_hora [name="geolocalizacao"]').val(value);
                $('#latitude').html('<span class="text-success">' + position.coords.latitude.toFixed(4) + '</span>');
                $('#longitude').html('<span class="text-success">' + position.coords.longitude.toFixed(4) + '</span>');
            }
            showError = function (error) {
                switch (error.code) {
                    case error.PERMISSION_DENIED:
                        // alert('Permissão negada.');
                        break;
                    case error.POSITION_UNAVAILABLE:
                        // alert('Posição indisponível.');
                        break;
                    case error.TIMEOUT:
                        // alert('A requisição expirou.');
                        break;
                    case error.UNKNOWN_ERROR:
                        // alert('Ocorreu um erro desconhecido.');
                        break;
                }
                $('#latitude, #longitude').html('<span class="text-danger">Não foi possível carregar.</span>');
            }
            navigator.geolocation.getCurrentPosition(showPosition, showError, {'enableHighAccuracy': true});
        } else {
            // alert('A geolocalização não é suportada pelo navegador.');
            $('#latitude, #longitude').html('<span class="text-danger">Não foi possível carregar.</span>');
        }
    }

    // Função simples para exibir as coordenadas do usuário em um mapa do Google.
    function exibirPosicaoMapa(position) {
        let latitudeLongitudeFormatado = position.coords.latitude + "," + position.coords.longitude;

        let img_url = "https://maps.googleapis.com/maps/api/staticmap?center=" + latitudeLongitudeFormatado + "&zoom=14&size=400x300&sensor=false&key=AIzaSyDH2QF9SdeILcFQB5XWHdYe3evjZ6OxJuk";

        // document.getElementById("mapa").innerHTML = '<img src="' + img_url + '">';
    }

</script>

</body>
</html>