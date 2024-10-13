<?php

defined('BASEPATH') or exit('No direct script access allowed');

require_once 'Views_st.php';

class Financas extends MY_Controller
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
        $data['setor'] = $this->input->get('setor');
        $data['cargo'] = $this->input->get('cargo');
        $data['funcao'] = $this->input->get('funcao');
        $data['mes'] = $this->input->get('mes');
        $data['ano'] = $this->input->get('ano');
        if (empty($data['mes']) and empty($data['ano'])) {
            $data['mes'] = $this->input->get('mes_final');
            $data['ano'] = $this->input->get('ano_final');
        }

        $qb = $this->db
            ->select('b.id, b.nome, a.depto, a.area, b.contrato, c.setor')
            ->select('e.nome AS nome_usuario, e.depto AS depto_usuario, e.telefone, e.email')
            ->join('st_contratos b', 'b.depto = a.depto AND b.area = a.area AND b.contrato = a.contrato')
            ->join('st_contratos_unidades c', 'c.id_contrato = b.id AND c.setor = a.setor')
            ->join('st_contratos_reajustes d', 'd.id_contrato = b.id AND d.data_reajuste <= a.data')
            ->join('usuarios e', 'e.id = b.id_usuario', 'left')
            ->where("DATE_FORMAT(a.data, '%Y-%m') =", $data['ano'] . '-' . $data['mes']);
        if (!empty($data['depto'])) {
            $qb->where('a.depto', $data['depto']);
        }
        if (!empty($data['area'])) {
            $qb->where('a.area', $data['area']);
        }
        if (!empty($data['setor'])) {
            $qb->where('a.setor', $data['setor']);
        }
        $data['contrato'] = $qb
            ->where('a.setor !=', 'EMTU- São Jose dos Campos')
            ->get('st_alocacoes a')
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

            $data['valor_projetado'] = 0;
            $data['valor_realizado'] = 0;
            $data['valor_glosa'] = 0;

            foreach ($data['rows'] as $row) {
                $data['valor_projetado'] += (float)str_replace(['.', ','], ['', '.'], $row->valor_projetado ?? 0);
                $data['valor_realizado'] += (float)str_replace(['.', ','], ['', '.'], $row->valor_realizado ?? 0);
                $data['valor_glosa'] += (float)str_replace(['.', ','], ['', '.'], $row->valor_glosa ?? 0);
            }

            $data['valor_projetado'] = number_format($data['valor_projetado'], 2, ',', '.');
            $data['valor_realizado'] = number_format($data['valor_realizado'], 2, ',', '.');
            $data['valor_glosa'] = number_format($data['valor_glosa'], 2, ',', '.');

            return $this->load->view('st/financas_pdf', $data, true);
        }

        $this->load->view('st/financas', $data);
    }

    //--------------------------------------------------------------------

    private function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $mesAnoInicial = date('Y-m-d', strtotime($busca['ano_inicial'] . '-' . $busca['mes_inicial'] . '-01'));
        $mesAnoFinal = date('Y-m-t', strtotime($busca['ano_final'] . '-' . $busca['mes_final'] . '-01'));

        $viewsSt = new Views_st();

        $sql = "SELECT t.mes_ano, 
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
                FROM (SELECT x.mes_ano,
                             x.mes_ano_completo,
                             x.data,
                             COUNT(s.id) AS usuarios,
                             a.qtde_alocados_ativos AS usuarios_ativos,
                             a.total_faltas AS total_faltas,
                             a.total_dias_cobertos AS qtde_dias_cobertos,
                             a.total_dias_descobertos AS total_dias,
                             a.valor_projetado,
                             a.valor_realizado,
                             
                             (SELECT COUNT(s1.id) 
                              FROM usuarios s1 
                              WHERE s1.depto = s.depto 
                                    AND s1.area = s.area 
                                    AND s1.setor = s.setor 
                                    AND s1.status = 1) AS usuarios_ativos2,
                             COUNT(CASE WHEN (s.id IS NOT NULL AND s.status = 1) THEN s.id ELSE NULL END) AS usuarios_ativos3,
                             COUNT(s.id_usuario_bck) AS usuarios_bck,
                             COUNT(s.id_usuario_sub) AS usuarios_sub,
                             
                             DAY(LAST_DAY(x.data)) - FLOOR((DAY(LAST_DAY(x.data)) + WEEKDAY(x.data)) / 7) - v.feriado AS dias_uteis,
                             s.qtde_alocados_potenciais,
                             IFNULL(SUM((s.horas_atraso * 60) + s.minutos_atraso), 0) AS total_minutos,
                             IFNULL(SUM(s.horas_atraso), 0) AS horas,
                             IFNULL(SUM(s.minutos_atraso), 0) AS minutos,
                             
                             SUM(s.qtde_dias) AS qtde_dias,
                             SUM(s.qtde_dias_cobertos) AS qtde_dias_cobertos0,
                            
                             IFNULL(SUM(s.qtde_faltas) + (SUM((s.horas_atraso * 60) + s.minutos_atraso) / 480), 0) AS total_dias0,
                             CASE s.setor WHEN 'São José dos Campos'     
                                  THEN IFNULL(SUM(s2.segundos_atraso) / 28800, 0) 
                                  ELSE IFNULL(SUM((s.horas_atraso * 60) + s.minutos_atraso) / 480, 0) END AS horas_atraso,
                             CASE s.setor WHEN 'São José dos Campos'     
                                  THEN SUM(IF(s2.dia_coberto = 1, 0, s2.qtde_dias)) 
                                  ELSE SUM(s.qtde_faltas) END AS qtde_faltas,
                             SUM(s.dias_ausentes) AS dias_ausentes,
                             IFNULL(SUM(s.posto_descoberto), 0) AS posto_descoberto,
                             
                             IFNULL(SUM(s.valor_posto), 0) AS valor_projetad,
                             IFNULL(SUM(s.valor_posto - (IFNULL(s.qtde_dias, 0) * s.valor_dia + IFNULL(s.segundos_atraso / 3600, 0) * s.valor_hora) + IFNULL(s.total_acrescido, 0)), 0) AS valor_realizad,

                             s.turnover_reposicao,
                             s.turnover_aumento_quadro,
                             s.turnover_desligamento_empresa,
                             s.turnover_desligamento_colaborador                                                       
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
                          (CASE WHEN CHAR_LENGTH('{$busca['setor']}') > 0 
                                THEN s.setor = '{$busca['setor']}' 
                                ELSE 1 END) AND
                          (CASE WHEN CHAR_LENGTH('{$busca['cargo']}') > 0 
                                THEN s.cargo = '{$busca['cargo']}' 
                                ELSE 1 END) AND
                          (CASE WHEN CHAR_LENGTH('{$busca['funcao']}') > 0 
                                THEN s.funcao = '{$busca['funcao']}' 
                                ELSE 1 END)
                LEFT JOIN st_alocacoes a ON a.id = s.id_alocacao AND a.setor != 'EMTU- São Jose dos Campos'
                LEFT JOIN (SELECT data, IF(SUM(status = 'FR') > 0, 1, 0) AS feriado 
                           FROM st_apontamentos 
                           GROUP BY YEAR(data), MONTH(data)) v ON 
                          DATE_FORMAT(v.data, '%Y-%m') = DATE_FORMAT(s.data, '%Y-%m')
                LEFT JOIN ($viewsSt->alocacaoConsolidada) s2 ON
                          s2.id = s.id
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
            $row->perda_receita = $reajusteProjetado > 0 ? ($reajusteProjetado - $reajusteRealizado) * 100 / $reajusteProjetado : 0;
            $row->receita_liquida = $reajusteProjetado > 0 ? $reajusteRealizado * 100 / $reajusteProjetado : 0;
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
                $financa->dias_uteis,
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
        $total = [
            'valor_projetado' => null,
            'valor_realizado' => null,
            'valor_glosa' => null,
        ];

        foreach ($list as $financa) {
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

            $total['valor_projetado'] += (float)str_replace(['.', ','], ['', '.'], $financa->valor_projetado ?? 0);
            $total['valor_realizado'] += (float)str_replace(['.', ','], ['', '.'], $financa->valor_realizado ?? 0);
            $total['valor_glosa'] += (float)str_replace(['.', ','], ['', '.'], $financa->valor_glosa ?? 0);
        }

        $total['valor_projetado'] = number_format($total['valor_projetado'], 2, ',', '.');
        $total['valor_realizado'] = number_format($total['valor_realizado'], 2, ',', '.');
        $total['valor_glosa'] = number_format($total['valor_glosa'], 2, ',', '.');

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($list),
            'recordsFiltered' => count($list),
            'chart' => $chart,
            'total' => $total,
            'data' => $data,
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

        $data = ['pacote' => uniqid()];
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
