<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - Requisição de Compras</title>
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
</head>
<style>
    table tr td:first-child {
        white-space: nowrap;
    }
</style>
<body style="color: #000;">
<div class="container-fluid">
    <table class="table table-condensed">
        <tr>
            <td>
                <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                     style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
            </td>
            <td style="vertical-align: top;">
                <p>
                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                </p>
            </td>
        </tr>
    </table>
    <table class="table table-condensed">
        <thead>
        <tr>
            <th colspan="2">
                <?php if ($is_pdf == false): ?>
                    <h2 style="text-align: center !important;">REQUISIÇÃO DE COMPRA</h2>
                <?php else: ?>
                    <h3 style="text-align: center !important;">REQUISIÇÃO DE COMPRA</h3>
                <?php endif; ?>
            </th>
        </tr>
        </thead>
        <tbody>
        <tr style='border-top: 5px solid #ddd;'>
            <td><strong>N&ordm; requisição:</strong> <?= $requisicao->id ?></td>
            <td><strong>Data da requisição:</strong> <?= $requisicao->data_abertura ?></td>
        </tr>
        <tr>
            <td><strong>Depto/área/setor:</strong> <?= $requisicao->estrutura ?></td>
            <td><strong>Requisitante:</strong> <?= $requisicao->requisitante ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>Itens requisitados (item +
                    qualidade):</strong><br><?= $requisicao->itens_solicitados ?></td>
        </tr>
        <tr>
            <td colspan="2"><strong>Justificativa/parecer
                    técnico:</strong><br><?= $requisicao->sugestao_fornecedor_preferencial ?></td>
        </tr>
        </tbody>
    </table>

    <br/>

    <table id="contrato" class="table table-striped table-bordered table-condensed">
        <thead>
        <tr>
            <th>Fornecedor</th>
            <th>Preço</th>
            <th>Desconto</th>
            <th>Frete</th>
            <th>IPI</th>
            <th>Condições pagto.</th>
            <th>Prazo entrega</th>
            <th>Validade orçamento</th>
            <th>Contato</th>
            <th>Fone</th>
        </tr>
        </thead>
        <tbody>
        <?php if (empty($orcamentos)): ?>
            <tr>
                <td colspan="10" class="text-center">Nenhum registro encontrado</td>
            </tr>
        <?php else: ?>
            <?php foreach ($orcamentos as $orcamento): ?>
                <tr>
                    <td><?= $orcamento->fornecedor ?></td>
                    <td class="text-center">R$ <?= number_format($orcamento->preco, 2, ',', '.') ?></td>
                    <td class="text-center"><?= str_replace('.', ',', floatval($orcamento->desconto)) ?>%</td>
                    <td class="text-center">R$ <?= number_format($orcamento->frete, 2, ',', '.') ?></td>
                    <td><?= $orcamento->ipi ?? null ?></td>
                    <td><?= $orcamento->codicoes_pagamento ?? null ?></td>
                    <td class="text-center"><?= dateFormat($orcamento->prazo_entrega) ?></td>
                    <td class="text-center"><?= dateFormat($orcamento->validade_proposta) ?></td>
                    <td><?= $orcamento->contato ?></td>
                    <td><?= $orcamento->telefone ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>

</div>
</body>
</html>
