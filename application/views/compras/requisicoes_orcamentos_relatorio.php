<?php require_once APPPATH . 'views/header.php'; ?>

<style>
    table tr td:first-child {
        white-space: nowrap;
    }

</style>
<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <div style="color: #000;">
            <table class="table table-condensed pdi">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th>
                        <div class="row">
                            <div class="col-sm-12">
                                <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                                     style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                <p class="text-left">
                                    <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>"
                                         align="left"
                                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                </p>
                            </div>
                        </div>
                    </th>
                    <td class="text-right">
                        <?php if ($is_pdf == false): ?>
                            <a id="pdf" class="btn btn-sm btn-info" target="_blank"
                               href="<?= site_url('compras/requisicoes_orcamentos/pdf/' . $this->uri->rsegment(3) . '/q?aprovados=1'); ?>"
                               title="Imprimir"><i class="fa fa-print"></i> Imprimir</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <tr>
                    <th colspan="2">
                        <?php if ($is_pdf == false): ?>
                            <h2 class="text-center">REQUISIÇÃO DE COMPRA</h2>
                        <?php else: ?>
                            <h3 class="text-center">REQUISIÇÃO DE COMPRA</h3>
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

            <table id="contrato" class="table table-striped table-condensed">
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
    </section>
</section>

<script>
    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - REQUISIÇÃO DE PESSOAL';
    });

    $('#mostrar_aprovados').on('change', function () {
        if ($(this).is(':checked')) {
            $('#candidatos_aprovados').show();
        } else {
            $('#candidatos_aprovados').hide();
        }
        setPdfAtributes();
    });

    function setPdfAtributes() {
        $('#pdf').prop('href', '<?= site_url('requisicao_pessoal/pdf/' . $this->uri->rsegment(3) . '/q?aprovados='); ?>' + ($('#mostrar_aprovados').is(':checked') ? 1 : 0));
    }
</script>

<?php
require_once APPPATH . 'views/end_js.php';
require_once APPPATH . 'views/end_html.php';
?>
