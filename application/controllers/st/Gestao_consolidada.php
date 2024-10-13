<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once 'Views_st.php';

class Gestao_consolidada extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        setlocale(LC_ALL, 'pt_BR', 'pt_BR.utf-8', 'pt_BR.utf-8', 'portuguese');
        date_default_timezone_set('America/Sao_Paulo');
    }

    //--------------------------------------------------------------------

    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar($pdf = false)
    {
        $data['empresa'] = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $data['depto'] = $this->input->get('depto');
        $data['area'] = $this->input->get('area');
        $data['cargo'] = $this->input->get('cargo');
        $data['funcao'] = $this->input->get('funcao');
        $data['mes'] = $this->input->get('mes');
        $data['ano'] = $this->input->get('ano');

        $qb = $this->db
            ->select('a.id, a.nome, a.depto, a.area, a.contrato, c.setor')
            ->select('b.nome AS nome_usuario, b.depto AS depto_usuario, b.telefone, b.email')
            ->join('usuarios b', 'b.id = a.id_usuario', 'left')
            ->join('st_contratos_unidades c', 'c.id_contrato = a.id')
            ->join('st_contratos_reajustes d', 'd.id_contrato = a.id');
        if (!empty($data['depto'])) {
            $qb->where('a.depto', $data['depto']);
        }
        if (!empty($data['area'])) {
            $qb->where('a.area', $data['area']);
        }
        $data['contrato'] = $qb
            ->get('st_contratos a')
            ->row();

        $data['is_pdf'] = $pdf;
        $data['query_string'] = 'q?' . http_build_query($this->input->get());

        $data['meses'] = [
            '01' => 'Janeiro',
            '02' => 'Fevereiro',
            '03' => 'Março',
            '04' => 'Abril',
            '05' => 'Maio',
            '06' => 'Junho',
            '07' => 'Julho',
            '08' => 'Agosto',
            '09' => 'Setembro',
            '10' => 'Outubro',
            '11' => 'Novembro',
            '12' => 'Dezembro',
        ];

        if ($pdf) {
            $data['chart_valores'] = $this->input->post('chart_valores');
            $data['chart_vacancia'] = $this->input->post('chart_vacancia');
            $data['rows'] = $this->ajax_list();

            $valorProjetado = 0;
            $valorRealizado = 0;
            $valorGlosa = 0;

            foreach ($data['rows'] as $row) {
                $valorProjetado += str_replace(['.', ','], ['', '.'], $row->valor_projetado);
                $valorRealizado += str_replace(['.', ','], ['', '.'], $row->valor_realizado);
                $valorGlosa += str_replace(['.', ','], ['', '.'], $row->valor_glosa);
            }

            $data['valor_projetado'] = number_format($valorProjetado, 2, ',', '.');
            $data['valor_realizado'] = number_format($valorRealizado, 2, ',', '.');
            $data['valor_glosa'] = number_format($valorGlosa, 2, ',', '.');

            return $this->load->view('st/gestao_consolidada_pdf', $data, true);
        }

        $this->load->view('st/gestao_consolidada', $data);
    }

    //--------------------------------------------------------------------

    private function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $mesAnoInicial = date('Y-m-d', strtotime($busca['ano_inicial'] . '-' . $busca['mes_inicial'] . '-01'));
        $mesAnoFinal = date('Y-m-t', strtotime($busca['ano_final'] . '-' . $busca['mes_final'] . '-01'));

        $viewsSt = new Views_st();

        $sql = "SELECT t.setor,
                       t.mes_ano, 
                       t.mes_ano_completo,
                       t.usuarios,
                       t.usuarios_ativos, 
                       t.usuarios_bck,
                       t.usuarios_sub,

                       t.data,
                       t.dias_uteis,
                       t.qtde_alocados_potenciais,
                       t.total_minutos,
                       t.horas,
                       t.minutos,
                       
                       t.qtde_dias,
                       t.qtde_dias_cobertos,
                       t.total_dias,
                       t.horas_atraso,
                       t.qtde_faltas,
                       t.dias_ausentes,
                       t.posto_descoberto,
                       t.total_faltas,
                       (t.total_dias + t.qtde_dias_cobertos) AS total_faltas2,
                       ((t.total_dias + t.qtde_dias_cobertos) / (t.usuarios_ativos * t.dias_uteis)) * 100 AS porcentagem_faltas,
                       (t.total_dias / (t.usuarios_ativos * t.dias_uteis)) * 100 AS indice_vacancia,
                       t.valor_projetado AS valor_projetado,
                       t.valor_projetado_teste AS valor_projetado_teste,
                       t.valor_realizado AS valor_realizado,
                       FORMAT(t.valor_projetado - t.valor_realizado, 2, 'de_DE') AS valor_glosa,
                       ((t.valor_projetado - t.valor_realizado) * 100 / t.valor_projetado) AS perda_receita,
                       (t.valor_realizado * 100 / t.valor_projetado) AS receita_liquida,

                       t.turnover_reposicao,
                       t.turnover_aumento_quadro,
                       t.turnover_desligamento_empresa,
                       t.turnover_desligamento_colaborador,
                       (t.turnover_desligamento_empresa + t.turnover_desligamento_colaborador) * 100 / usuarios_ativos AS turnover_mensal,
                       t.turnover_desligamento_colaborador * 100 / usuarios_ativos AS turnover_evasao
                FROM (SELECT DISTINCT(s.setor) AS setor,
                             x.mes_ano,
                             x.mes_ano_completo,
                             x.data,
                             COUNT(s.id) AS usuarios,
                             (SELECT SUM(s1.qtde_alocados_ativos)
                              FROM st_alocacoes s1
                              WHERE s1.depto = '{$busca['depto']}' 
                                    AND s1.area = '{$busca['area']}'
                                    AND s1.setor != 'EMTU- São Jose dos Campos' 
                                    AND s1.data = x.data) AS usuarios_ativos,
                             (SELECT SUM(s1.total_faltas)
                              FROM st_alocacoes s1
                              WHERE s1.depto = '{$busca['depto']}' 
                                    AND s1.area = '{$busca['area']}' 
                                    AND s1.setor != 'EMTU- São Jose dos Campos'
                                    AND s1.data = x.data) AS total_faltas,
                             
                             (SELECT COUNT(DISTINCT(s1.id))
                              FROM usuarios s1
                              INNER JOIN st_alocados s2
                                         ON s2.id_usuario = s1.id
                              INNER JOIN st_alocacoes s3 
                                         ON s3.id = s2.id_alocacao 
                                         AND s3.depto = s1.depto 
                                         AND s3.area = s1.area 
                                         AND s3.setor = s1.setor 
                                         AND s3.setor != 'EMTU- São Jose dos Campos'
                              WHERE s1.tipo = 'funcionario'
                                    AND s1.depto = '{$busca['depto']}' 
                                    AND s1.area = '{$busca['area']}' 
                                    AND s1.status = 1 
                                    AND s3.data = x.data) AS usuarios_ativos1,
                             COUNT(CASE WHEN (s.id IS NOT NULL AND s.status = 1) THEN s.id ELSE NULL END) AS usuarios_ativos2,
                             COUNT(s.id_usuario_bck) AS usuarios_bck,
                             COUNT(s.id_usuario_sub) AS usuarios_sub,
                             
                             DAY(LAST_DAY(x.data)) - FLOOR((DAY(LAST_DAY(x.data)) + WEEKDAY(x.data)) / 7) - v.feriado AS dias_uteis,
                             (SELECT SUM(s1.qtde_alocados_potenciais)
                              FROM st_alocacoes s1
                              WHERE s1.depto = '{$busca['depto']}' 
                                    AND s1.area = '{$busca['area']}' 
                                    AND s1.setor != 'EMTU- São Jose dos Campos'
                                    AND s1.data = x.data) AS qtde_alocados_potenciais,
                             IFNULL(SUM((s.horas_atraso * 60) + s.minutos_atraso), 0) AS total_minutos,
                             IFNULL(SUM(s.horas_atraso), 0) AS horas,
                             IFNULL(SUM(s.minutos_atraso), 0) AS minutos,
                             
                             SUM(s.qtde_dias) AS qtde_dias,
                             SUM(s.qtde_dias_cobertos) AS qtde_dias_cobertos,
                            
                             SUM(s.qtde_faltas) + (SUM((s.horas_atraso * 60) + s.minutos_atraso) / 480) AS total_dias,
                             SUM((s.horas_atraso * 60) + s.minutos_atraso) / 480 AS horas_atraso,
                             SUM(s.qtde_faltas) AS qtde_faltas,
                             SUM(s.dias_ausentes) AS dias_ausentes,
                             IFNULL(SUM(s.posto_descoberto), 0) AS posto_descoberto,
                             
                             (SELECT SUM(p.valor_projetado) FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS valor_projetado,
                             (SELECT GROUP_CONCAT(CONCAT(p.setor, ' - ', p.valor_projetado) ORDER BY p.id SEPARATOR ' | ') AS valor_projetado FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS valor_projetado_teste,
                             (SELECT SUM(p.valor_realizado) FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS valor_realizado,
                             s.valor_projetado AS valor_projetado3,
                             SUM(s.valor_realizado) AS valor_realizado3,
                             IFNULL(SUM(s.valor_posto), 0) AS valor_projetado2,
                             IFNULL(SUM((s.valor_posto) - (IFNULL(s.qtde_dias, 0) * s.valor_dia + IFNULL(s.segundos_atraso / 3600, 0) * s.valor_hora) + IFNULL(s.total_acrescido, 0)), 0) AS valor_realizado2,
                             
                             (SELECT SUM(p.turnover_reposicao) FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS turnover_reposicao,
                             (SELECT SUM(p.turnover_aumento_quadro) FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS turnover_aumento_quadro,
                             (SELECT SUM(p.turnover_desligamento_empresa) FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS turnover_desligamento_empresa,
                             (SELECT SUM(p.turnover_desligamento_colaborador) FROM st_alocacoes p WHERE p.depto = s.depto AND p.area = s.area AND p.data = s.data AND p.setor != 'EMTU- São Jose dos Campos') AS turnover_desligamento_colaborador,
                             SUM(s.turnover_reposicao) AS turnover_reposicao3,
                             SUM(s.turnover_aumento_quadro) AS turnover_aumento_quadro3,
                             SUM(s.turnover_desligamento_empresa) AS turnover_desligamento_empresa3,
                             SUM(s.turnover_desligamento_colaborador) AS turnover_desligamento_colaborador3                                               
                FROM (
                      SELECT STR_TO_DATE(CONCAT_WS('/', '01', meses.mes, anos.ano), '%d/%m/%Y') AS data, 
                             DATE_FORMAT(STR_TO_DATE(CONCAT_WS('/', '01', meses.mes, anos.ano), '%d/%m/%Y'), '%b/%Y') AS mes_ano,
                             DATE_FORMAT(STR_TO_DATE(CONCAT_WS('/', '01', meses.mes, anos.ano), '%d/%m/%Y'), '%M/%Y') AS mes_ano_completo
                      FROM (SELECT a.n + b.n + c.n + d.n AS ano
                            FROM (SELECT 0 AS n UNION SELECT 1 AS n UNION SELECT 2 AS n UNION SELECT 3 AS n UNION SELECT 4 AS n UNION SELECT 5 AS n UNION SELECT 6 AS n UNION SELECT 7 AS n UNION SELECT 8 AS n UNION SELECT 9) d
                            CROSS JOIN (SELECT 0 AS n UNION SELECT 10 AS n UNION SELECT 20 AS n UNION SELECT 30 AS n UNION SELECT 40 AS n UNION SELECT 50 AS n UNION SELECT 60 AS n UNION SELECT 70 AS n UNION SELECT 80 AS n UNION SELECT 90) c
                            CROSS JOIN (SELECT 0 AS n UNION SELECT 100 AS n UNION SELECT 200 AS n UNION SELECT 300 AS n UNION SELECT 400 AS n UNION SELECT 500 AS n UNION SELECT 600 AS n UNION SELECT 700 AS n UNION SELECT 800 AS n UNION SELECT 900) b
                            CROSS JOIN (SELECT 1000 AS n UNION SELECT 2000 AS n UNION SELECT 3000 AS n UNION SELECT 4000 AS n UNION SELECT 5000 AS n UNION SELECT 6000 AS n UNION SELECT 7000 AS n UNION SELECT 8000 AS n UNION SELECT 9000 AS n) a) anos 
                      CROSS JOIN (SELECT m.n AS mes
                                  FROM (SELECT '01' AS n UNION SELECT '02' AS n UNION SELECT '03' AS n UNION SELECT '04' AS n UNION SELECT '05' AS n UNION SELECT '06' AS n UNION SELECT '07' AS n UNION SELECT '08' AS n UNION SELECT '09' UNION SELECT '10' AS n UNION SELECT '11' AS n UNION SELECT '12' AS n) m) meses 
                      ORDER BY ano ASC, mes ASC
                      ) x 
                LEFT JOIN ($viewsSt->alocacao2) s ON 
                          s.id_empresa = {$this->session->userdata('empresa')} AND 
                          DATE_FORMAT(s.data, '%Y-%m') = DATE_FORMAT(x.data, '%Y-%m') AND
                          (CASE WHEN CHAR_LENGTH('{$busca['depto']}') > 0 
                                THEN s.depto = '{$busca['depto']}' 
                                ELSE 1 END) AND
                          (CASE WHEN CHAR_LENGTH('{$busca['area']}') > 0 
                                THEN s.area = '{$busca['area']}' 
                                ELSE 1 END) AND
                          (CASE WHEN CHAR_LENGTH('{$busca['cargo']}') > 0 
                                THEN s.cargo = '{$busca['cargo']}' 
                                ELSE 1 END) AND
                          (CASE WHEN CHAR_LENGTH('{$busca['funcao']}') > 0 
                                THEN s.funcao = '{$busca['funcao']}' 
                                ELSE 1 END)
                LEFT JOIN (SELECT data, IF(SUM(status = 'FR') > 0, 1, 0) AS feriado 
                           FROM st_apontamentos 
                           GROUP BY YEAR(data), MONTH(data)) v ON 
                          DATE_FORMAT(v.data, '%Y-%m') = DATE_FORMAT(s.data, '%Y-%m')
                WHERE (x.data BETWEEN '$mesAnoInicial' and '$mesAnoFinal')
                GROUP BY x.data, s.data
                ORDER BY x.data) t";

        $this->db->query("SET lc_time_names = 'pt_BR'");
        $rows = $this->db->query($sql)->result();

        foreach ($rows as $row) {

            $reajusteProjetado = $row->valor_projetado;
            $reajusteRealizado = $row->valor_realizado;

            $row->valor_projetado = number_format($reajusteProjetado, 2, ',', '.');
            $row->valor_realizado = number_format($reajusteRealizado, 2, ',', '.');
            $row->valor_glosa = number_format($reajusteProjetado - $reajusteRealizado, 2, ',', '.');
            $row->perda_receita = ($reajusteProjetado - $reajusteRealizado) * 100 / max($reajusteProjetado, 1);
            $row->receita_liquida = $reajusteRealizado * 100 / max($reajusteProjetado, 1);
        }

        return $rows;
    }

    //--------------------------------------------------------------------

    public function ajax_colaboradores()
    {
        $list = $this->ajax_list();

        $data = [];
        foreach ($list as $financa) {
            $data[] = [
                $financa->mes_ano,
                $financa->usuarios,
                $financa->usuarios_bck,
                $financa->usuarios_sub,
            ];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($list),
            'recordsFiltered' => count($list),
            'data' => $data,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_tempo()
    {
        $list = $this->ajax_list();

        $data = [];
        foreach ($list as $financa) {
            $data[] = [
                $financa->mes_ano,
                $financa->total_minutos,
                $financa->horas,
                $financa->minutos,
            ];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($list),
            'recordsFiltered' => count($list),
            'data' => $data,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_faltas()
    {
        $list = $this->ajax_list();

        $data = [];
        $chart = ['vacancia' => []];
        foreach ($list as $financa) {
            $data[] = [
                $financa->mes_ano,
                $financa->qtde_alocados_potenciais,
                $financa->usuarios_ativos,
                str_replace('.', ',', round($financa->total_faltas, 2)),
                str_replace('.', ',', round($financa->qtde_dias_cobertos, 2)),
                str_replace('.', ',', round($financa->total_dias, 2)),
                str_replace('.', ',', round($financa->porcentagem_faltas, 2)),
                str_replace('.', ',', round($financa->indice_vacancia, 2)),
                str_replace('.', ',', round($financa->qtde_faltas, 2)),
                str_replace('.', ',', round($financa->horas_atraso, 2)),
            ];

            $chart['vacancia'][] = [
                [
                    'v' => $financa->mes_ano,
                    'f' => ucfirst($financa->mes_ano_completo),
                ],
                [
                    'v' => round($financa->porcentagem_faltas, 2),
                    'f' => str_replace('.', ',', round($financa->porcentagem_faltas, 2)) . '%',
                ],
                [
                    'v' => round($financa->indice_vacancia, 2),
                    'f' => str_replace('.', ',', round($financa->indice_vacancia, 2)) . '%',
                ],
            ];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($list),
            'recordsFiltered' => count($list),
            'chart' => $chart,
            'data' => $data,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_valores()
    {
        $list = $this->ajax_list();

        $data = [];
        $chart = ['valores' => []];

        $valorProjetado = 0;
        $valorRealizado = 0;
        $valorGlosa = 0;
        $teste = [];

        foreach ($list as $financa) {
            $teste[] = $financa->valor_projetado_teste;

            $data[] = [
                $financa->mes_ano,
                $financa->valor_projetado,
                $financa->valor_realizado,
                $financa->valor_glosa,
                str_replace('.', ',', round($financa->perda_receita, 4)),
                str_replace('.', ',', round($financa->receita_liquida, 4)),
            ];

            $chart['valores'][] = [
                [
                    'v' => $financa->mes_ano,
                    'f' => ucfirst($financa->mes_ano_completo),
                ],
                [
                    'v' => floatval(str_replace(['.', ','], ['', '.'], $financa->valor_projetado)),
                    'f' => 'R$ ' . $financa->valor_projetado,
                ],
                [
                    'v' => floatval(str_replace(['.', ','], ['', '.'], $financa->valor_realizado)),
                    'f' => 'R$ ' . $financa->valor_realizado,
                ],
            ];

            $valorProjetado += str_replace(['.', ','], ['', '.'], $financa->valor_projetado);
            $valorRealizado += str_replace(['.', ','], ['', '.'], $financa->valor_realizado);
            $valorGlosa += str_replace(['.', ','], ['', '.'], $financa->valor_glosa);
        }

        $valorProjetado = number_format($valorProjetado, 2, ',', '.');
        $valorRealizado = number_format($valorRealizado, 2, ',', '.');
        $valorGlosa = number_format($valorGlosa, 2, ',', '.');

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($list),
            'recordsFiltered' => count($list),
            'chart' => $chart,
            'data' => $data,
            'valor_projetado' => '[R$ ' . $valorProjetado . ']',
            'valor_realizado' => '[R$ ' . $valorRealizado . ']',
            'valor_glosa' => '[R$ ' . $valorGlosa . ']',
            'teste' => implode(chr(10), $teste),
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_turnover()
    {
        $list = $this->ajax_list();

        $data = [];
        foreach ($list as $financa) {
            $data[] = [
                $financa->turnover_reposicao,
                $financa->turnover_aumento_quadro,
                $financa->turnover_desligamento_empresa,
                $financa->turnover_desligamento_colaborador,
                str_replace('.', ',', round($financa->turnover_mensal, 2)),
                str_replace('.', ',', round($financa->turnover_evasao, 2)),
            ];
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($list),
            'recordsFiltered' => count($list),
            'data' => $data,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '.datatable { border: 1px solid #777; margin-bottom: 0px; } ';
        $stylesheet .= '.datatable thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #777; } ';
        $stylesheet .= '.datatable tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #777; } ';

        $stylesheet .= '#chart tr td { padding-top: 5px; padding-bottom: 5px; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->gerenciar(true));

        $data['pacote'] = uniqid();
        $this->m_pdf->pdf->Output('arquivos/temp/' . $data['pacote'] . '.pdf', 'F');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function download_pdf()
    {
        $pacote = $this->uri->rsegment(3, '');
        $this->load->helper('download');
        $data = file_get_contents("arquivos/temp/$pacote.pdf");
        unlink("arquivos/temp/$pacote.pdf");

        force_download('Relatório de Consolidação Financeira.pdf', $data);
    }
}
