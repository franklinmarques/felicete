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

    .form-horizontal .control-label {
        text-align: left;
    }

    .form-horizontal {
        padding-top: 1rem;
        padding-bottom: 1rem;
    }

    fieldset div.row {
        /*display: flex;*/
        align-items: flex-end !important;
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
                    <li class="active">Pesos das Dimensões de Avaliação</li>
                </ol>
                <form action="<?= site_url('icom/dimensoes_avaliacao/salvar/') ?>" method="post" data-aviso="alert"
                      class="form-horizontal ajax-upload" autocomplete="off">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <button class="btn btn-success">Salvar</button>
                        </div>
                    </div>
                    <fieldset>
                        <legend><h4 class="text-primary"><strong>Comportamental (peso)</strong></h4></legend>
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <?php if (strlen($titulo->{'peso_comportamental_' . $i} ?? '')): ?>
                                <div class="row form-horizontal">
                                    <label for="peso_comportamental_<?= $i ?>"
                                           class="col-sm-3 text-right"><?= $titulo->{'peso_comportamental_' . $i} ?></label>
                                    <div class="col-sm-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center percentual"
                                                   aria-describedby="peso_comportamental_<?= $i ?>_addon"
                                                   name="peso_comportamental_<?= $i ?>"
                                                   id="peso_comportamental_<?= $i ?>"
                                                   value="<?= ${'peso_comportamental_' . $i} ?>">
                                            <span class="input-group-addon"
                                                  id="peso_comportamental_<?= $i ?>_addon">%</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <textarea name="descricao_comportamental_<?= $i ?>" class="form-control"
                                                  placeholder="Descrição"
                                                  rows="1"><?= $titulo->{'descricao_comportamental_' . $i} ?></textarea>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </fieldset>
                    <fieldset>
                        <legend><h4 class="text-primary"><strong>Qualidade (peso)</strong></h4></legend>
                        <?php for ($i = 1; $i <= 15; $i++): ?>
                            <?php if (strlen($titulo->{'peso_qualidade_' . $i} ?? '')): ?>
                                <div class="row form-horizontal">
                                    <label for="peso_qualidade_<?= $i ?>"
                                           class="col-sm-3 text-right"><?= $titulo->{'peso_qualidade_' . $i} ?></label>
                                    <div class="col-sm-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center percentual"
                                                   aria-describedby="peso_qualidade_<?= $i ?>_addon"
                                                   name="peso_qualidade_<?= $i ?>" id="peso_qualidade_<?= $i ?>"
                                                   value="<?= ${'peso_qualidade_' . $i} ?>">
                                            <span class="input-group-addon" id="peso_qualidade_<?= $i ?>_addon">%</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <textarea name="descricao_qualidade_<?= $i ?>" class="form-control"
                                                  placeholder="Descrição"
                                                  rows="1"><?= $titulo->{'descricao_qualidade_' . $i} ?></textarea>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </fieldset>
                    <fieldset>
                        <legend><h4 class="text-primary"><strong>Infraestrutura (peso)</strong></h4></legend>
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <?php if (strlen($titulo->{'peso_infraestrutura_' . $i} ?? '')): ?>
                                <div class="row form-horizontal">
                                    <label for="peso_infraestrutura_<?= $i ?>"
                                           class="col-sm-3 text-right"><?= $titulo->{'peso_infraestrutura_' . $i} ?></label>
                                    <div class="col-sm-2">
                                        <div class="input-group">
                                            <input type="text" class="form-control text-center percentual"
                                                   aria-describedby="peso_infraestrutura_<?= $i ?>_addon"
                                                   name="peso_infraestrutura_<?= $i ?>"
                                                   id="peso_infraestrutura_<?= $i ?>"
                                                   value="<?= ${'peso_infraestrutura_' . $i} ?>">
                                            <span class="input-group-addon"
                                                  id="peso_infraestrutura_<?= $i ?>_addon">%</span>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <textarea name="descricao_infraestrutura_<?= $i ?>" class="form-control"
                                                  placeholder="Descrição"
                                                  rows="1"><?= $titulo->{'descricao_infraestrutura_' . $i} ?></textarea>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </fieldset>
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
        document.title = 'CORPORATE RH - LMS - Gestão Comercial: Pesos das Dimensões de Avaliação';
    });
</script>

<script src="<?= base_url('assets/JQuery-Mask/jquery.mask.js'); ?>"></script>

<script>

    // $('.percentual').mask('##0,00', {reverse: true});

</script>

<?php require_once APPPATH . 'views/end_html.php'; ?>
