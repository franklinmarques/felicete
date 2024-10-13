<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Avaliação de Personalidade</title>
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/bootstrap-datepicker/css/bootstrap-datepicker3.min.css') ?>"
          rel="stylesheet">

    <!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
    <!--WARNING: Respond.js doesn't work if you view the page via file://-->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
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

        tr.group, tr.group:hover {
            background-color: #ddd !important;
        }
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">
    <htmlpageheader name="myHeader">
        <div style="color: #000;">
            <table>
                <tr>
                    <td>
                        <img src="<?= base_url($foto) ?>" align="left"
                             style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                    </td>
                    <td style="vertical-align: top;">
                        <p>
                            <img src="<?= base_url($foto_descricao) ?>" align="left"
                                 style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                        </p>
                    </td>
                </tr>
            </table>
            <table class="table table-condensed recrutamento">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="2">
                        <h4 class="text-center" style="margin-top: 10px; text-align: center;">AVALIAÇÃO DE
                            PERSONALIDADE</h4>
                    </th>
                </tr>
                </thead>
                <tbody>
                </tr>
                <tr style='border-top: 5px solid #ddd;'>
                    <td style="width: 50%;" nowrap>
                        <h6><strong>Teste aplicado: </strong><?= $teste->modelo ?></h6>
                        <h6><strong>Data atual: </strong><?= date('d/m/Y') ?></h6>
                    </td>
                    <td style="width: 50%;" nowrap>
                        <h6><strong>Data início teste: </strong><?= $teste->data_inicio ?></h6>
                        <h6><strong>Data término teste: </strong><?= $teste->data_termino ?></h6>
                    </td>
                </tr>
                <tr style='border-top: 5px solid #ddd; border-bottom: 5px solid #ddd;'>
                    <td style="width: 50%;" nowrap>
                        <h6><strong>Profissional avaliado:</strong> <?= $teste->candidato ?></h6>
                    </td>
                    <td style="width: 50%;" nowrap>
                        <h6><strong>Cargo/função alvo:</strong> <?= $teste->cargo_funcao ?></h6>
                    </td>
                </tr>
                </tbody>
            </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <h4 style="text-align: center;">Traços de Personalidade Mapeados no Avaliado</h4>
    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped table-bordered laudo" style="width: 100%; border-radius: 0 !important;">
                <thead>
                <tr class="success">
                    <th colspan="2" class="text-center">
                        <h4><strong>LAUDO DA AVALIAÇÃO</strong></h4>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr class="active">
                    <?php if ($laudoPerfilPrimario->nome): ?>
                        <th colspan="2" tyle="vertical-align: middle;">Perfil - comportamentos majoritário - Estilo
                            "<?= $laudoPerfilPrimario->nome; ?>"
                            (<?= $laudoPerfilPrimario->tipo . ' - ' . $laudoPerfilPrimario->nota; ?>)
                        </th>
                    <?php else: ?>
                        <th colspan="2" tyle="vertical-align: middle;">Perfil - comportamentos majoritário</th>
                    <?php endif ?>
                </tr>
                <tr>
                    <?php if (strlen($laudoPerfilPrimario->estilo_personalidade_majoritario) > 0): ?>
                        <td colspan="2"><?= nl2br($laudoPerfilPrimario->estilo_personalidade_majoritario); ?></td>
                    <?php else: ?>
                        <td colspan="2"><span class="text-muted">Nenhum comportamento apresentado</span>
                        </td>
                    <?php endif; ?>
                </tr>
                <tr class="active">
                    <?php if ($laudoPerfilSecundario->nome): ?>
                        <th colspan="2" tyle="vertical-align: middle;">Perfil - comportamentos secundário - Estilo
                            "<?= $laudoPerfilSecundario->nome; ?>"
                            (<?= $laudoPerfilSecundario->tipo . ' - ' . $laudoPerfilSecundario->nota; ?>)
                        </th>
                    <?php else: ?>
                        <th colspan="2" tyle="vertical-align: middle;">Perfil - comportamentos secundário</th>
                    <?php endif ?>
                </tr>
                <tr>
                    <?php if (strlen($laudoPerfilSecundario->estilo_personalidade_secundario) > 0): ?>
                        <td colspan="2"><?= nl2br($laudoPerfilSecundario->estilo_personalidade_secundario); ?></td>
                    <?php else: ?>
                        <td colspan="2"><span class="text-muted">Nenhum comportamento apresentado</span>
                        </td>
                    <?php endif; ?>
                </tr>
                <tr class="active">
                    <th style="vertical-align: middle;">Posicionamentos possíveis percebidos/observávies em situações
                        normais
                    </th>
                    <th style="vertical-align: middle;">Posicionamentos possíveis percebidos/observávies em situações de
                        pressão/estresse
                    </th>
                </tr>
                <tr>
                    <?php if (strlen($laudoPerfilPrimario->comportamentos_normais) > 0): ?>
                        <td><?= nl2br($laudoPerfilPrimario->comportamentos_normais); ?></td>
                    <?php else: ?>
                        <td><span class="text-muted">Nenhum posicionamento apresentado</span></td>
                    <?php endif; ?>
                    <?php if (strlen($laudoPerfilPrimario->comportamentos_estresse) > 0): ?>
                        <td><?= nl2br($laudoPerfilPrimario->comportamentos_estresse); ?></td>
                    <?php else: ?>
                        <td><span class="text-muted">Nenhum posicionamento apresentado</span></td>
                    <?php endif; ?>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>
</div>
</body>
</html>