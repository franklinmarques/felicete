<?php require_once 'header.php'; ?>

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
<!--main content start-->
<section id="main-content">
    <section class="wrapper">
        <div style="color: #000;">
            <table class="table table-condensed recrutamento">
                <thead>
                <tr style='border-top: 5px solid #ddd;'>
                    <th colspan="3">
                        <div class="row">
                            <div class="col-sm-12">
                                <img src="<?= base_url($foto) ?>" align="left"
                                     style="height: auto; width: auto; max-height: 92px; max-width: 254px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                <p class="text-left">
                                    <img src="<?= base_url($foto_descricao) ?>" align="left"
                                         style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                                </p>
                                <?php if ($is_pdf == false) : ?>
                                    <div class="text-right">
                                        <button class="btn btn-default" onclick="history.back()"><i
                                                    class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                        </button>
                                        <a class="btn btn-info" target="_blank"
                                           href="<?= base_url('recrutamento_presencial_cargos/pdf_selecao/') . $this->uri->rsegment(3) ?>"><i
                                                    class="fa fa-print"></i> Imprimir
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr style='border-top: 5px solid #ddd;'>
                    <td colspan="3">
                        <h2 class="text-center" style="margin-top: 10px;">RELATÓRIO DO PROCESSO SELETIVO</h2>
                    </td>
                </tr>
                </tbody>
            </table>

            <table class="table table-condensed">
                <thead>
                <tr>
                    <th><h4 class="text-primary"><strong>Dados da requisição n&ordm;: <?= $requisicao ?>
                            </strong></h4></th>
                    <th><strong>Tempo para data limite (dias): <span
                                    class="<?= $dias_restantes < 0 ? 'text-danger' : ($dias_restantes > 0 ? 'text-success' : ''); ?>"><?= $dias_restantes ?></span></strong>
                    </th>
                    <th><strong>Número de
                            vagas/contratados: <?= $numero_vagas . '/' . $numero_contratados ?></strong>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td><strong>Data de abertura:</strong> <?= $data_abertura ?></td>
                    <td colspan="2"><strong>Requisitante:</strong> <?= $nome_requisitante ?>
                    </td>
                </tr>
                <tr>
                    <td><strong>Previsão de início:</strong> <?= $previsao_inicio ?></td>
                    <td colspan="2"><strong>Cargo/função:</strong> <?= $cargo_funcao ?></td>
                </tr>
                <tr>
                    <td><strong>Data de aprovação:</strong> <?= $data_aprovacao ?></td>
                    <td><strong>Tempo de aprovação (dias): <span
                                    class="<?= $tempo_aprovacao < 0 ? 'text-danger' : ($tempo_aprovacao > 0 ? 'text-success' : ''); ?>"><?= $tempo_aprovacao ?></span></strong>
                    </td>
                    <td><strong>Aprovado(a) por:</strong> <?= $aprovado_por ?></td>
                </tr>
                <tr>
                    <td><strong>SPA:</strong> <?= $spa ?></td>
                    <td colspan="2"><strong>Local de trabalho:</strong> <?= $local_trabalho ?></td>
                </tr>
                </tbody>
            </table>

            <br>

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
    </section>
</section>
<!--main content end-->

<!-- Js -->
<script>

    $(document).ready(function () {
        document.title = 'CORPORATE RH - LMS - Relatório do Processo Seletivo - <?= $requisicao ?>';
    });

</script>

<?php
require_once 'end_js.php';
require_once 'end_html.php';
?>
