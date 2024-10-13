<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Relatório Consolidado de Requisição de Pessoal</title>
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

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
            <table class="table table-condensed" style="width: 100%;">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="2">
                        <h4 class="text-center" style="margin-top: 10px; text-align: center;">RELATÓRIO CONSOLIDADO DE
                            REQUISIÇÃO DE PESSOAL</h4>
                    </th>
                </tr>
                </thead>
            </table>

            <table class="table table-condensed">
                <tbody>
                <tr>
                    <td><strong>Data de início:</strong> <?= $data_inicio ?></td>
                </tr>
                <tr>
                    <td><strong>Data de término:</strong> <?= $data_termino ?></td>
                </tr>
                <tr>
                    <td><strong>Status:</strong> <?= $status ?></td>
                </tr>
                <tr>
                    <td><strong>Total de requisições:</strong> <?= $total_requisicoes ?></td>
                </tr>
                <tr>
                    <td><strong>Total de vagas:</strong> <?= $total_vagas ?></td>
                </tr>
                </tbody>
            </table>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <hr>

    <table class="table table-condensed">
        <tbody>
        <tr>
            <td><strong>Qtde. candidatos trabalhados: </strong><?= $qtdeCandidatosTrabalhados ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos entrevistados pelo RH: </strong><?= $qtdeCandidatosEntrevistadosRh ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos aprovados pelo RH: </strong><?= $qtdeCandidatosAprovadosRh ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos entrevistados pelo
                    requisitante: </strong><?= $qtdeCandidatosEntrevistadosRequisitante ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos aprovados pelo
                    requisitante: </strong><?= $qtdeCandidatosAprovadosRequisitante ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos com antecedentes
                    criminais: </strong><?= $qtdeCandidatosAntecedentesCriminais ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos com restrições
                    financeiras: </strong><?= $qtdeCandidatosRestricoesFinanceiras ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos aptos no exame médico: </strong><?= $qtdeCandidatosAptosExameMedico ?>
            </td>
        </tr>
        <tr>
            <td><strong>Qtde. candidatos contratados: </strong><?= $qtdeCandidatosContratados ?>
            </td>
        </tr>
        </tbody>
    </table>

</div>
</body>
</html>