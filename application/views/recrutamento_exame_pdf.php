<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - <?= $teste->titulo; ?></title>
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

    <!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
    <!--WARNING: Respond.js doesn't work if you view the page via file://-->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
        @page {
            margin: 40px 20px;
        }

        .text-nowrap {
            white-space: nowrap;
        }

        tr.group, tr.group:hover {
            background-color: #ddd !important;
        }

        ul {
            list-style-type: none;
        }
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">

    <htmlpageheader name="myHeader">
        <table id="table" class="table table-condensed" style="border-bottom: 2px solid #000;">
            <thead>
            <tr>
                <td style="width: auto;">
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                         style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                </td>
                <td style="width: 100%; vertical-align: top;">
                    <p>
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </p>
                </td>
            </tr>
            </thead>
        </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <div>
        <?php if ($teste->tipo === 'D' || $teste->tipo === 'I'): ?>
            <div class="row">
                <div class="col-sm-4">
                    <div class="panel panel-default" style="border: 1px solid #999">
                        <div class="panel-heading text-center"
                             style="background: #eee !important;">
                            <?php if ($teste->tipo === 'D'): ?>
                                <h3 class="panel-title" style="color: #333;">Escreva o texto abaixo na caixa ao
                                    lado</h3>
                            <?php elseif ($teste->tipo === 'I'): ?>
                                <h3 class="panel-title" style="color: #333;">Interprete o texto abaixo na caixa ao
                                    lado</h3>
                            <?php endif; ?>
                        </div>
                        <div class="panel-body">
                            <object id="panel-manual" type="image/png"
                                    data="<?= site_url('recrutamento_testes/texto_exemplo/' . $this->uri->rsegment(3)) ?>"
                                    width="100%" height="500px"></object>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="panel panel-default"
                         style="border-color: #999; border-radius: 1px; box-shadow: 0 1px 1px rgba(0, 0, 0, .01);">
                        <div class="panel-body">
                            <?php if ($teste->instrucoes): ?>
                                <?= $teste->instrucoes ?>
                            <?php else: ?>
                                <h3 class="text-center" style="font-weight: bold; color: darkblue;"><?= strtoupper($teste->nome) ?></h3>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php foreach ($perguntas as $k => $pergunta): ?>
                        <table class="table">
                            <tr>
                                <?php if ($teste->tipo === 'D'): ?>
                                    <td>Escreva neste espaço o texto proposto ao lado</td>
                                <?php elseif ($teste->tipo === 'I'): ?>
                                    <td>Escreva neste espaço o seu entendimento sobre o texto proposto</td>
                                <?php endif; ?>
                                <td></td>
                            </tr>
                        </table>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-sm-12">
                    <div class="panel panel-default"
                         style="border-radius: 1px; box-shadow: 0 1px 1px rgba(0, 0, 0, .01);">
                        <div class="panel-body">
                            <?php if ($teste->instrucoes): ?>
                                <?= $teste->instrucoes ?>
                            <?php else: ?>
                                <h3 class="text-center" style="font-weight: bold; color: darkblue;"><?= strtoupper($teste->nome) ?></h3>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($teste->tipo === 'E'): ?>
                        <?php foreach ($competencias as $competencia): ?>
                            <?php foreach ($competencia as $k => $pergunta): ?>
                                <table class="table">
                                    <tr>
                                        <th>
                                            <p>
                                                <strong><?= nl2br($pergunta->pergunta); ?></strong>
                                            </p>
                                        </th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <br>
                                            <br>
                                            <br>
                                            <br>
                                        </td>
                                    </tr>
                                </table>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <?php foreach ($perguntas as $k => $pergunta): ?>
                            <table class="table table-striped table-condensed">
                                <tr>
                                    <th>
                                        <p>
                                            <strong><?= nl2br($pergunta->pergunta); ?></strong>
                                        </p>
                                        <br>
                                        <br>
                                    </th>
                                </tr>
                                <tr>
                                    <td>
                                        <ul>
                                            <?= nl2br($pergunta->alternativas); ?>
                                        </ul>
                                        <br>
                                        <br>
                                    </td>
                                </tr>
                            </table>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

    </div>

</div>

</body>
</html>