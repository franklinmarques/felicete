<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CORPORATE RH - LMS - EI - Mapa Completo Escolas X Alunos <?= $nomeOS; ?></title>
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

    <!--HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries-->
    <!--WARNING: Respond.js doesn't work if you view the page via file://-->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <script src="<?= base_url("assets/js/jquery.js"); ?>"></script>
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
            <?php if ($isPdf == false or $imprimirCabecalho): ?>
                <tr>
                    <td style="width: 100%; display: inline-block;">
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto) ?>" align="left"
                             style="height: auto; width: auto; max-height: 60px; max-width:94px; vertical-align: middle; padding: 0 10px 5px 0;">
                        <img src="<?= base_url('imagens/usuarios/' . $empresa->foto_descricao) ?>" align="left"
                             style="height: auto; width: auto; max-height: 92px; max-width: 508px; vertical-align: middle; padding: 0 10px 5px 5px;">
                    </td>
                    <td class="text-right">
                        <?php if ($isPdf == false): ?>
                            <div>
                                <a id="pdf1" class="btn btn-info"
                                   href="<?= site_url('ei/relatorios/pdf_mapa_completo_escolas_x_alunos/q?' . $query); ?>"
                                   title="Relatório Completo Mapa Escolas X Alunos" target="_blank"><i
                                            class="glyphicon glyphicon-print"></i> Exportar PDF</a>
                                <a id="pdf2" class="btn btn-info"
                                   href="<?= site_url('ei/relatorios/xlsx_mapa_completo_escolas_x_alunos/q?' . $query); ?>"
                                   title="Relatório Completo Mapa Escolas X Alunos" target="_blank"><i
                                            class="glyphicon glyphicon-file"></i> Exportar planilha</a>
                            </div>
                            <label class="checkbox-inline">
                                <input type="checkbox" id="incluir_cabecalho" value="1" checked> Incluir cabeçalho
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" id="incluir_totais" value="1" checked> Incluir totais
                            </label>
                            <label class="checkbox-inline">
                                <input type="checkbox" id="incluir_lista_profissionais" value="1" checked> Incluir lista
                                de profissionais
                            </label>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endif; ?>
            <tr style='border-top: 5px solid #ddd;'>
                <th colspan="2" style="padding-bottom: 8px; text-align: center;">
                    <h2 class="text-center" style="font-weight: bold;">MAPA COMPLETO ESCOLAS X ALUNOS</h2>
                </th>
            </tr>
            </thead>
        </table>
        <?php if ($isPdf == false or $imprimirFuncoes): ?>
            <table class="table">
                <thead>
                <tr>
                    <td class="text-center"><h5>Total de escolas: <?= $totalEscolas; ?></h5></td>
                    <td class="text-center"><h5>Total de profissionais: <?= $totalProfissionais; ?></h5></td>
                    <td class="text-center"><h5>Total de alunos: <?= $totalAlunos; ?></h5></td>
                </tr>
                </thead>
            </table>
        <?php endif; ?>
    </htmlpageheader>
    <sethtmlpageheader name="myHeader" value="on" show-this-page="1"></sethtmlpageheader>

    <?php if ($isPdf == false or $imprimirFuncoes): ?>
        <table class="table">
            <thead>
            <?php foreach ($qtdeProfissionais as $nomeFuncao => $data): ?>
                <tr>
                    <td>
                        <?= (strlen($nomeFuncao) > 0 ? $nomeFuncao : '[Função não definida]') . ': ' . $data['total_profissionais']; ?></span>
                    </td>
                    <td>
                        <?= $data['horas_semanais'] ?? 0; ?> horas semanais</span>
                    </td>
                </tr>
            <?php endforeach; ?>
            </thead>
        </table>
    <?php endif; ?>

    <div>
        <table id="ordens_servico" class="table table-bordered table-condensed">
            <thead>
            <tr class="active">
                <th>Cód. unidade</th>
                <th>Aluno</th>
                <th>Deficiência</th>
                <th>Curso</th>
                <th>Horário</th>
                <th>Profissional</th>
                <th>Dia/mês início/término</th>
                <th>Módulo</th>
                <th>Valor hora (R$)</th>
                <th>Horas semanais</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($rows)): ?>
                <tr>
                    <td colspan="10" class="text-center text-muted">Nenhum registro encontrado</td>
                </tr>
            <?php else: ?>
                <?php $funcao = null; ?>
                <?php foreach ($rows as $k => $row): ?>
                    <?php if ($row->funcao !== $funcao): ?>
                        <tr>
                            <td colspan="10" class="text-center"><h3><strong><?= $row->funcao; ?></strong></h3></td>
                        </tr>
                        <?php $funcao = $row->funcao; ?>
                    <?php endif; ?>
                    <tr>
                        <td><?= $row->escola; ?></td>
                        <td><?= $row->aluno; ?></td>
                        <td><?= $row->hipotese_diagnostica; ?></td>
                        <td><?= $row->curso; ?></td>
                        <td class="text-nowrap"><?= $row->horario; ?></td>
                        <td><?= implode(' - ', array_filter([$row->profissional, $row->funcao])); ?></td>
                        <td class="text-center"><?= implode(' - ', array_filter([$row->data_inicio, $row->data_termino])); ?></td>
                        <td class="text-center"><?= $row->modulo; ?></td>
                        <td class="text-center"><?= $row->valor_hora; ?></td>
                        <td class="text-center"><?= $row->horas_mensais_custo; ?></td>
                    </tr>
                    <?php if ($row->funcao !== $proximaFuncao[$k] and false): ?>
                        <tr>
                            <td colspan="8"><strong>Total:</strong></td>
                            <td class="text-center"><strong><?= $total[$row->funcao]->horas_semestre; ?></strong></td>
                            <td class="text-center">
                                <strong><?= $total[$row->funcao]->faturamento_semestral_projetado; ?></strong></td>
                        </tr>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>
        <?php if ($isPdf == false or $imprimirProfissionais): ?>
            <br>
            <br>
            <table class="table table-bordered table-condensed">
                <thead>
                <tr class="active">
                    <th class="text-center">Escolas</th>
                    <th class="text-center">Profissionais</th>
                    <th class="text-center">Alunos</th>
                </tr>
                </thead>
                <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="3" class="text-center text-muted">Nenhum registro encontrado</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lista as $i => $item): ?>
                        <tr>
                            <td><?= ($i + 1) . ' - ' . $item['escola']; ?></td>
                            <td><?= ($i + 1) . ' - ' . $item['profissional']; ?></td>
                            <td><?= ($i + 1) . ' - ' . $item['aluno']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

</div>

<link href="<?= base_url('assets/datatables/css/dataTables.bootstrap.css') ?>" rel="stylesheet">

<script>

    $(document).ready(function () {
        $('#incluir_cabecalho').trigger('change');
    });

    $('#incluir_cabecalho, #incluir_totais, #incluir_lista_profissionais').on('change', function () {
        let pdf1 = 'pdf_mapa_completo_escolas_x_alunos';
        let pdf2 = 'xlsx_mapa_completo_escolas_x_alunos';
        let search = '<?= $query?>';
        let q = [];

        if (search.length > 0) {
            q.push(search);
        }
        if ($('#incluir_cabecalho').is(':checked')) {
            q.push('cabecalho=1');
        }
        if ($('#incluir_totais').is(':checked')) {
            q.push('funcoes=1');
        }
        if ($('#incluir_lista_profissionais').is(':checked')) {
            q.push('profissionais=1');
        }

        q = q.filter(function (v) {
            return v.length > 0;
        });
        if (q.length > 0) {
            search = '/q?' + q.join('&');
        }

        $('#pdf1').prop('href', "<?= site_url('ei/relatorios/pdf_mapa_completo_escolas_x_alunos'); ?>" + search);
        $('#pdf2').prop('href', "<?= site_url('ei/relatorios/xlsx_mapa_completo_escolas_x_alunos'); ?>" + search);
    });

</script>

</body>
</html>