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
</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">

        <!-- page start-->
        <div class="row">
            <div class="col-md-12">
                <div id="alert"></div>
                <ol class="breadcrumb" style="margin-bottom: 5px; background-color: #eee;">
                    <li class="active">Pesos das Dimensões de Parâmetros Quantitativos</li>
                </ol>
                <form action="<?= site_url('icom/parametros_quantitativos/salvar/') ?>" method="post" data-aviso="alert"
                      class="form-horizontal ajax-upload" autocomplete="off">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <br>
                            <button class="btn btn-success">Salvar</button>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <?php foreach ($rows as $row): $k = $row->posicao; ?>
                            <input type="hidden" name="id[<?= $k ?>]" value="<?= $row->id ?>">
                            <div class="col-xs-12 col-md-2">
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <h4 class="text-primary"><strong>Parâmetro <?= $k ?></strong></h4>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Título</label>
                                        <input type="text" class="form-control titulo" name="titulo[<?= $k ?>]"
                                               value="<?= $row->titulo ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Tipo</label>
                                        <?= form_dropdown("tipo[$k]", $tipos, $row->tipo, 'class="form-control" onchange="setGrau(' . $k . ')"') ?>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Grau</label>
                                        <?= form_dropdown("grau[$k]", $graus, $row->grau, 'class="form-control"' . ($row->tipo == 'Texto' ? ' disabled' : '')) ?>
                                    </div>
                                </div>
                                <!--<div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Range 0</label>
                                        <input type="text" class="form-control range" name="range_0[<?php /*= $k */ ?>]"
                                               value="<?php /*= $row->range_0 */ ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Fator 0</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center fator"
                                                   aria-describedby="fator_0_<?php /*= $k */ ?>_addon" name="fator_0[<?php /*= $k */ ?>]"
                                                   value="<?php /*= $row->fator_0 */ ?>">
                                            <span class="input-group-addon" id="fator_0_<?php /*= $k */ ?>_addon">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Range 1</label>
                                        <input type="text" class="form-control range" name="range_1[<?php /*= $k */ ?>]"
                                               value="<?php /*= $row->range_1 */ ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Fator 1</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center fator"
                                                   aria-describedby="fator_1_<?php /*= $k */ ?>_addon" name="fator_1[<?php /*= $k */ ?>]"
                                                   value="<?php /*= $row->fator_1 */ ?>">
                                            <span class="input-group-addon" id="fator_1_<?php /*= $k */ ?>_addon">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Range 2</label>
                                        <input type="text" class="form-control range" name="range_2[<?php /*= $k */ ?>]"
                                               value="<?php /*= $row->range_2 */ ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Fator 2</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center fator"
                                                   aria-describedby="fator_2_<?php /*= $k */ ?>_addon" name="fator_2[<?php /*= $k */ ?>]"
                                                   value="<?php /*= $row->fator_2 */ ?>">
                                            <span class="input-group-addon" id="fator_2_<?php /*= $k */ ?>_addon">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Range 3</label>
                                        <input type="text" class="form-control range" name="range_3[<?php /*= $k */ ?>]"
                                               value="<?php /*= $row->range_3 */ ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Fator 3</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center fator"
                                                   aria-describedby="fator_3_<?php /*= $k */ ?>_addon" name="fator_3[<?php /*= $k */ ?>]"
                                                   value="<?php /*= $row->fator_3 */ ?>">
                                            <span class="input-group-addon" id="fator_3_<?php /*= $k */ ?>_addon">%</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Range 4</label>
                                        <input type="text" class="form-control range" name="range_4[<?php /*= $k */ ?>]"
                                               value="<?php /*= $row->range_4 */ ?>">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col col-xs-12">
                                        <label class="control-label text-nowrap">Fator 4</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center fator"
                                                   aria-describedby="fator_4_<?php /*= $k */ ?>_addon" name="fator_4[<?php /*= $k */ ?>]"
                                                   value="<?php /*= $row->fator_4 */ ?>">
                                            <span class="input-group-addon" id="fator_4_<?php /*= $k */ ?>_addon">%</span>
                                        </div>
                                    </div>
                                </div>-->
                            </div>
                        <?php endforeach; ?>
                    </div>
                </form>
            </div>
            <!-- page end-->

    </section>
</section>
<!--main content end-->

<?php require_once APPPATH . 'views/end_js.php'; ?>

<!-- Js -->
<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - ICOM: Pesos das Dimensões de Parâmetros Quantitativos';
    });
</script>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    // $('.fator').mask('##0,00', {reverse: true});

    function setGrau(index) {
        const tipo = $('[name="tipo[' + index + ']"]').val();
        const grau = $('[name="grau[' + index + ']"]');
        if (tipo === 'Texto') {
            grau.val('0').prop('disabled', true);
        } else {
            grau.prop('disabled', false);
        }
    }

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
