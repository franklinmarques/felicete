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
            <tr style='border-top: 5px solid #ddd;'>
                <th style="padding-bottom: 8px; text-align: center;">
                    <h2 class="text-center" style="font-weight: bold;">ARQUIVO DE MEDIÇÃO</h2>
                </th>
            </tr>
            </thead>
        </table>

    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>


    <?php if ($arquivoMedicao): ?>
        <div class='embed-responsive' style='padding-bottom:150%'>
            <object id="visualizacao_arquivo_medicao" data="<?= $arquivoMedicao ?>" type="application/pdf" width="100%"
                    height="auto"></object>
        </div>
    <?php else: ?>
        <h4>Nenhum arquivo encontrado.</h4>
    <?php endif; ?>

</div>

</body>
</html>