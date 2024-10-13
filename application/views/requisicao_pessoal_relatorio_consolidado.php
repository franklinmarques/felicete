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
            <table class="table table-condensed consolidado">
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
                                <div class="text-right">
                                    <button class="btn btn-default" onclick="history.back()"><i
                                                class="glyphicon glyphicon-circle-arrow-left"></i> Voltar
                                    </button>
                                    <a class="btn btn-info" target="_blank"
                                       href="<?= base_url('requisicao_pessoal_consolidados/pdf/') . '?' . $query_string ?>"><i
                                                class="fa fa-print"></i> Imprimir
                                    </a>
                                </div>
                            </div>
                        </div>
                    </th>
                </tr>
                </thead>
                <tbody>
                <tr style='border-top: 5px solid #ddd;'>
                    <td colspan="3">
                        <h2 class="text-center" style="margin-top: 10px;">RELATÓRIO CONSOLIDADO DE REQUISIÇÃO DE
                            PESSOAL</h2>
                    </td>
                </tr>
                </tbody>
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
        document.title = 'CORPORATE RH - LMS - Relatório Consolidado de Requisição de Pessoal';
    });

</script>

<?php
require_once 'end_js.php';
require_once 'end_html.php';
?>
