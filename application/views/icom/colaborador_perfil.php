<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    .jstree-defaulto {
        color: #31708f;
    }

    .jstree-warning {
        color: #f0ad4e;
    }
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <section class="panel">
                    <header class="panel-heading">
                        <i class="fa fa-pencil-square-o"></i> ICOM - Edição Rápida de Funcionário
                        - <?= $row->nome; ?>
                    </header>
                    <div class="panel-body">
                        <?= form_open('icom/colaboradores/salvar/' . $row->id, 'data-aviso="alert" class="form-horizontal ajax-upload"'); ?>
                        <div class="text-right">
                            <button type="button" class="btn btn-default" onclick="history.back()"><i
                                        class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                            </button>
                        </div>
                        <div class="form-group">
                            <label class="col-sm-3 col-lg-2 control-label">Logo</label>
                            <div class="col-sm-9 col-lg-10 controls">
                                <div class="fileinput fileinput-new" data-provides="fileinput">

                                    <div class="fileinput-new thumbnail" style="width: auto; height: 150px;">
                                        <?php
                                        $nome_foto = $row->foto;
                                        $logo = base_url('imagens/usuarios/' . $nome_foto);

                                        if (!$logo) {
                                            $nome_foto = 'Sem imagem';
                                            $logo = "https://www.placehold.it/200x150/EFEFEF/AAAAAA&amp;text=Sem+imagem";
                                        }
                                        ?>
                                        <img src="<?= $logo; ?>" alt="<?= $row->nome; ?>">
                                    </div>
                                    <div class="fileinput-preview fileinput-exists thumbnail"
                                         style="width: auto; height: 150px;"></div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Área</label>
                                <div class="col-sm-9 col-lg-10 controls">
                                    <?= form_dropdown('area', $area, $row->area, 'class="combobox form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Setor</label>
                                <div class="col-sm-9 col-lg-10 controls">
                                    <?= form_dropdown('setor', $setor, $row->setor, 'class="combobox form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Contrato</label>
                                <div class="col-sm-9 col-lg-10 controls">
                                    <?= form_dropdown('contrato', $contrato, $row->contrato, 'class="combobox form-control"'); ?>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Data de admissão</label>
                                <div class="col-sm-3 col-lg-2 controls">
                                    <input type="text" name="data_admissao" id="data_admissao"
                                           placeholder="dd/mm/aaaa" value="<?= $row->data_admissao; ?>"
                                           class="form-control text-center"/>
                                </div>
                                <label class="col-sm-3 col-lg-2 control-label">Data de demissão</label>
                                <div class="col-sm-3 col-lg-2 controls">
                                    <input type="text" name="data_demissao" id="data_demissao"
                                           placeholder="dd/mm/aaaa" value="<?= $row->data_demissao; ?>"
                                           class="form-control text-center"/>
                                </div>
                                <label class="col-sm-2 col-lg-1 control-label">Status</label>
                                <div class="col-sm-3 col-lg-3 controls">
                                    <?= form_dropdown('status', $status, $row->status, 'class="form-control"'); ?>
                                </div>
                            </div>
                            <!--<div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Saldo dos apontamentos
                                    realizados</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <input name="saldo_apontamentos" id="saldo_apontamentos"
                                           class="hora form-control text-center"
                                           value="<? /*= $row->saldo_apontamentos */ ?>" placeholder="hhh:mm"
                                           autocomplete="off"
                                           type="text">
                                </div>
                            </div>-->
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Nome banco</label>
                                <div class="col-sm-5 col-lg-4 controls">
                                    <input type="text" name="nome_banco" placeholder="Nome do banco"
                                           value="<?= $row->nome_banco; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-2 col-lg-1 control-label">Agência</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <input type="text" name="agencia_bancaria"
                                           placeholder="Agência bancária"
                                           value="<?= $row->agencia_bancaria; ?>"
                                           class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Conta</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <input type="text" name="conta_bancaria"
                                           placeholder="Conta bancária"
                                           value="<?= $row->conta_bancaria; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-3 col-lg-2 control-label">Banco de horas</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <input name="banco_horas_icom" id="banco_horas_icom"
                                           class="hora form-control text-center"
                                           value="<?= $row->banco_horas_icom ?>" placeholder="hhh:mm"
                                           autocomplete="off"
                                           type="text">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Tipo conta</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <?= form_dropdown('tipo_conta_bancaria', $tipo_conta_bancaria, $row->tipo_conta_bancaria, 'class="form-control"'); ?>
                                </div>
                                <label class="col-sm-3 col-lg-2 control-label">E-mail<span
                                            class="text-danger">*</span></label>
                                <div class="col-sm-5 col-lg-4 controls">
                                    <input type="text" name="email" placeholder="E-mail"
                                           value="<?= $row->email; ?>" class="form-control"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Operação conta</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <input type="text" name="operacao_conta_bancaria"
                                           placeholder="Operação conta bancária"
                                           value="<?= $row->operacao_conta_bancaria; ?>"
                                           class="form-control"/>
                                </div>
                                <label class="col-sm-3 col-lg-2 control-label">Senha</label>
                                <div class="col-sm-5 col-lg-4 controls">
                                    <input type="password" name="senha" placeholder="Senha" value=""
                                           class="form-control" autocomplete="new-password"/>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-3 col-lg-2 control-label">Pessoa conta</label>
                                <div class="col-sm-4 col-lg-3 controls">
                                    <?= form_dropdown('pessoa_conta_bancaria', $pessoa_conta_bancaria, $row->pessoa_conta_bancaria, 'class="form-control"'); ?>
                                </div>
                                <label class="col-sm-3 col-lg-2 control-label">Confirmar Senha</label>
                                <div class="col-sm-5 col-lg-4 controls">
                                    <input type="password" name="confirmar_senha"
                                           placeholder="Confirmar Senha" value=""
                                           class="form-control" autocomplete="new-password"/>
                                </div>
                            </div>
                            <div id="box-progresso" style="display: none;">
                                <div class="form-group">
                                    <label class="col-sm-3 col-lg-2 control-label">&nbsp;</label>
                                    <div class="col-sm-9 col-lg-10 controls">
                                        <div id="progresso" class="progress progress-mini pbar">
                                            <div class="progress-bar progress-bar-success ui-progressbar-value"
                                                 style="width:0%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2">
                                    <button type="submit" name="submit" class="btn btn-success"><i
                                                class="fa fa-save"></i> Salvar
                                    </button>
                                </div>
                            </div>
                            <?= form_close(); ?>
                        </div>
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
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-combobox/css/bootstrap-combobox.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.css"); ?>">
<link rel="stylesheet" href="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.css"); ?>"/>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Editar Funcionário - <?= $row->nome; ?>';
    });
</script>

<script src="<?= base_url("assets/js/bootstrap-combobox/js/bootstrap-combobox.js"); ?>"></script>
<script src="<?= base_url("assets/js/bootstrap-fileinput/bootstrap-fileinput.js"); ?>"></script>
<script src="<?= base_url("assets/js/jquery-tags-input/jquery.tagsinput.js"); ?>"></script>
<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js') ?>"></script>

<script>

    $('.tags').tagsInput({width: 'auto', defaultText: 'Telefone', placeholderColor: '#999', delimiter: '/'});
    $('#data_admissao, #data_demissao').mask('00/00/0000');
    $('.hora').mask('Z#00:00', {
        translation: {
            'Z': {pattern: /-/, optional: true},
            '#': {pattern: /\d/, optional: true}
        },
        reverse: true
    });

    $(document).ready(function () {
        $('.combobox').combobox();

        var hash_acesso = <?= $row->hash_acesso ?>;
        $.each(hash_acesso, function (i, item) {
            $.each(item, function (a, value) {
                $('input[name="hash_acesso[' + i + '][]"][value="' + value + '"]').trigger('click');
            });
        });
    });

    $('#tree input[type="checkbox"]').change(function (e) {

        var checked = $(this).prop("checked"),
            container = $(this).parent(),
            siblings = container.siblings();

        container.find('input[type="checkbox"]').prop({
            indeterminate: false,
            checked: checked
        });

        function checkSiblings(el) {

            var parent = el.parent().parent(),
                all = true;

            el.siblings().each(function () {
                return all = ($(this).children('input[type="checkbox"]').prop("checked") === checked);
            });

            if (all && checked) {

                parent.children('input[type="checkbox"]').prop({
                    indeterminate: false,
                    checked: checked
                });

                checkSiblings(parent);

            } else if (all && !checked) {

                parent.children('input[type="checkbox"]').prop("checked", checked);
                parent.children('input[type="checkbox"]').prop("indeterminate", (parent.find('input[type="checkbox"]:checked').length > 0));
                checkSiblings(parent);

            } else {

                el.parents("li").children('input[type="checkbox"]').prop({
                    indeterminate: true,
                    checked: false
                });

            }

        }

        checkSiblings(container);
    });

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
