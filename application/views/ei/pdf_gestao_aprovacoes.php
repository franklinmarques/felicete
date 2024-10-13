<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - EI - Mapa Escolas X Alunos <?= $nomeOS; ?></title>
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
    </style>
</head>
<body style="color: #000;">
<div class="container-fluid">

    <htmlpageheader name="myHeader">
        <table id="table" class="table table-condensed">
            <thead>
            <tr>
                <td>
                    <?php if ($this->session->userdata('logomarca') == 'CPS-ANGEL.jpg'): ?>
                        <img src="<?= base_url('imagens/usuarios/CPS-ANGEL.jpg') ?>"
                             style="height: auto; width: 200px; max-height: 60px; max-width:220px; vertical-align: middle; padding: 0 10px 5px 0;">
                    <?php else: ?>
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>"
                             style="height: auto; width: 200px; max-height: 60px; max-width:220px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>"
                             style="height: auto; width: 200px; max-height: 60px; max-width:220px; vertical-align: middle; padding: 0 10px 5px 0;">
                    <?php endif; ?>
                </td>
                <hr>
            </tr>
            <tr style='border-top: 5px solid #ddd;'>
                <th style="padding-bottom: 8px; text-align: center;">
                    <h2 class="text-center" style="font-weight: bold;">RELATÓRIO DE LIBERAÇÃO PARA FATURAMENTO</h2>
                </th>
            </tr>
            </thead>
        </table>

    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <table class="table table-condensed">
        <thead>
        <?php if ($this->session->userdata('nivel') == NIVEL_ACESSO_CLIENTE_NIVEL_0): ?>
            <tr>
                <th colspan="3">
                    <p>Dentro das prerrogativas de minha função, eu abaixo identificado(a), com bas na
                        validação dos serviços prestados e validados pelos diretores de unidades e
                        supervisão do Centro Paula Souza, autorizo o faturamento do valor devido ao
                        prestador de serviços conforme segue:</p>
                    <hr>
                </th>
            </tr>
        <?php endif; ?>
        <tr>
            <td><h5><strong>Aprovador:</strong> <?= $cliente; ?></h5></td>
            <td><h5><strong>Cargo:</strong> <?= $cargo; ?></h5></td>
            <td><h5><strong>Depto.:</strong> <?= $depto; ?></h5></td>
        </tr>
        <tr>
            <td><h5><strong>Data liberação:</strong> <?= $dataLiberacao; ?></h5></td>
            <td colspan="2"><h5><strong>Mês referência:</strong> <?= $mesReferencia; ?></h5></td>
        </tr>
        <!--<tr>
            <td class="text-center">
                <img src="<? /*= $assinatura */ ?>" style="width: 60px; height: auto;">
                <br>
                ________________________<br>Assinatura aprovador
            </td>
            <td class="text-center">
                <span><? /*= $dataLiberacao */ ?></span>
                <br>
                ________________________<br>Data liberação
            </td>
            <td class="text-center">
                <span><? /*= $mesReferencia */ ?></span>
                <br>
                ________________________<br>Mês referência
            </td>
        </tr>-->
        </thead>
    </table>

    <h2 class="text-center" style="font-weight: bold;">MATRIZ DE APROVAÇÕES DAS UNIDADES</h2>

    <div>
        <table id="table_medicoes" class="table table-bordered table-condensed" style="width:100%;">
            <thead>
            <tr>
                <th rowspan="2">Unidade ensino</th>
                <th rowspan="2">Aluno(s)</th>
                <th rowspan="2">Curso</th>
                <th rowspan="2">Profissionais</th>
                <th rowspan="2">Função</th>
                <th colspan="3" class="text-center">Aprovação diretores</th>
                <!--                <th colspan="2" nowrap="">Qtde. aprovada</th>-->
                <th colspan="3" class="text-center">Aprovação CPS</th>
            </tr>
            <tr>
                <th>Status aprovação (unidade)</th>
                <th>Data/horário aprovação (unidade)</th>
                <th>Nome aprovador (unidade)</th>
                <!--                <th>Dias</th>-->
                <!--                <th>Horas</th>-->
                <th>Status aprovação (CPS)</th>
                <th>Data/horário aprovação (CPS)</th>
                <th>Nome aprovador (CPS)</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="13" class="text-center text-muted">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php foreach ($rows as $k => $row): ?>
                    <tr>
                        <td><?= implode(' - ', [$row->codigo, $row->escola]); ?></td>
                        <td><?= $row->alunos; ?></td>
                        <td><?= $row->curso; ?></td>
                        <td><?= $row->cuidador; ?></td>
                        <td><?= $row->funcao; ?></td>
                        <td><?= $status[$row->status_aprovacao_escola] ?? null; ?></td>
                        <td><?= datetimeFormat($row->data_hora_aprovacao_escola, true); ?></td>
                        <td><?= $row->nome_aprovador_escola; ?></td>
                        <!--                        <td>--><? //= $row->total_dias; ?><!--</td>-->
                        <!--                        <td>--><? //= secToTime($row->total_segundos, false); ?><!--</td>-->
                        <td><?= $statusAprovacao[$row->status_aprovacao_cps] ?? null; ?></td>
                        <td><?= datetimeFormat($row->data_hora_aprovacao_cps, true); ?></td>
                        <td><?= $row->nome_aprovador_cps; ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>

    </div>

</div>

</body>
</html>