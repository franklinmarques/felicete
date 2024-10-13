<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Gestao_de_pessoal extends MY_Controller
{
    public function index()
    {
        $data = $this->getFiltros();
        $data['funcao'] = form_dropdown('', $data['cargosFuncoes'], '');

        $this->load->view('gestao_de_pessoal', $data);
    }

    //--------------------------------------------------------------------

    private function getFiltros(): array
    {
        $idDepto = $this->input->post('id_depto');

        $sql = "SELECT a.id_depto, b.nome AS depto, 
                       a.id_funcao, c.nome AS cargo, d.nome AS funcao
                FROM requisicoes_pessoal a
                LEFT JOIN empresa_departamentos b ON b.id = a.id_depto 
                LEFT JOIN empresa_cargos c ON c.id = a.id_cargo 
                LEFT JOIN empresa_funcoes d ON d.id = a.id_funcao AND d.id_cargo = c.id 
                WHERE a.id_empresa = '{$this->session->userdata('empresa')}'";

        $sqlDeptos = "SELECT s.id_depto, s.depto FROM ($sql) s ORDER BY s.depto ASC";

        $deptos = $this->db->query($sqlDeptos)->result();

        $sqlCargosFuncoes = "SELECT s.id_funcao, CONCAT_WS('/', s.cargo, s.funcao) AS cargo_funcao 
                             FROM ($sql) s 
                             WHERE (s.id_depto = '$idDepto' OR CHAR_LENGTH('$idDepto') = 0)
                             ORDER BY s.cargo ASC, s.funcao ASC";

        $cargosFuncoes = $this->db->query($sqlCargosFuncoes)->result();

        return [
            'deptos' => ['' => 'Todos'] + array_column($deptos, 'depto', 'id_depto'),
            'cargosFuncoes' => ['' => 'Todos'] + array_column($cargosFuncoes, 'cargo_funcao', 'id_funcao'),
        ];
    }

    //--------------------------------------------------------------------

    public function ajax_list_colaboradores(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $quadroAtual = $this->input->post('quadro_atual');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_colaboradores')
            ->join('gestao_pessoal_quadros b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalMes = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_colaboradores) {
                $totalMes[$estrutura->id][$estrutura->mes] = $estrutura->total_colaboradores;
            }
        }

        if ($quadroAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));

            $sql = "SELECT s.id, COUNT(s.id_usuario) AS total_colaboradores
                    FROM (SELECT a.id, b.id AS id_usuario
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON b.id_depto = a.id OR b.depto = a.nome
                          WHERE b.tipo = 'funcionario' AND b.status IN (1, 3, 6, 7, 8, 9) AND 
                                b.data_admissao <= '$dataLimite') s 
                    GROUP BY s.id";

            $quadros = $this->db->query($sql)->result();

            foreach ($quadros as $quadro) {
                $totalMes[$quadro->id][$busca['mes']] = $quadro->total_colaboradores;
            }
        }

        $data = [];
        $total = array_pad([], 12, null);
        foreach ($rows as $id => $nome) {
            $row = [
                $nome,
                $totalMes[$id]['01'] ?? null,
                $totalMes[$id]['02'] ?? null,
                $totalMes[$id]['03'] ?? null,
                $totalMes[$id]['04'] ?? null,
                $totalMes[$id]['05'] ?? null,
                $totalMes[$id]['06'] ?? null,
                $totalMes[$id]['07'] ?? null,
                $totalMes[$id]['08'] ?? null,
                $totalMes[$id]['09'] ?? null,
                $totalMes[$id]['10'] ?? null,
                $totalMes[$id]['11'] ?? null,
                $totalMes[$id]['12'] ?? null,
                isset($totalMes[$id]) ? round(array_sum($totalMes[$id]) / max(count(array_filter($totalMes[$id], function ($v) {
                        return strlen($v) > 0;
                    })), 1)) : null,
                $id,
            ];

            $data[] = $row;

            for ($i = 0; $i < 12; $i++) {
                if (strlen($row[$i + 1]) > 0) {
                    $total[$i] += $row[$i + 1];
                }
            }
        }

        $total[] = round(array_sum($total) / max(count(array_filter($total, function ($v) {
                return strlen($v) > 0;
            })), 1));

        if ($return) {
            return ['data' => $data, 'total' => $total];
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->total = $total;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_requisicoes(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $idDepto = $busca['depto'] ?? '';
        $idFuncao = $busca['funcao'] ?? '';

        $this->db->start_cache();

        $this->db->where('id_empresa', $this->session->userdata('empresa'));
        if ($idDepto) {
            $this->db->where('id_depto', $idDepto);
        }
        if ($idFuncao) {
            $this->db->where('id_depto', $idFuncao);
        }

        $this->db->stop_cache();

        $subquery = [];

        $tipos = ['S' => 'substituidas', 'T' => 'transferidas', 'A' => 'aumentadas', 'P' => 'temporarias'];

        foreach ($tipos as $k => $tipo) {
            $this->db->select('MONTH(data_abertura) AS mes, MONTHNAME(data_abertura) AS nome_mes', false);
            foreach ($tipos as $subtipo) {
                if ($tipo === $subtipo) {
                    $this->db->select("COUNT(data_abertura) AS abertura_$subtipo", false);
                    $this->db->select("SUM(CASE WHEN data_abertura IS NOT NULL THEN numero_vagas END) AS abertura_vagas_$subtipo", false);
                } else {
                    $this->db->select("NULL AS abertura_$subtipo, NULL AS abertura_vagas_$subtipo", false);
                }
                $this->db->select("NULL AS fechamento_$subtipo, NULL AS fechamento_vagas_$subtipo", false);
            }
            $subquery[] = $this->db
                ->select('NULL AS cancelamento, NULL AS cancelamento_vagas', false)
                ->select('NULL AS contatados, NULL AS entr_rh, NULL AS entr_rp', false)
                ->select('NULL AS substituidos, NULL AS aumentados, NULL AS admitidos', false)
                ->where('YEAR(data_abertura)', $ano)
                ->where('data_abertura <= NOW()')
                ->where('justificativa_contratacao', $k)
                ->group_by('MONTH(data_abertura)')
                ->get_compiled_select('requisicoes_pessoal');
        }

        foreach ($tipos as $k => $tipo) {
            $this->db->select('MONTH(data_fechamento) AS mes, MONTHNAME(data_fechamento) AS nome_mes', false);
            foreach ($tipos as $subtipo) {
                $this->db->select("NULL AS abertura_$subtipo, NULL AS abertura_vagas_$subtipo", false);
                if ($tipo === $subtipo) {
                    $this->db->select("COUNT(data_fechamento) AS fechamento_$subtipo", false);
                    $this->db->select("SUM(CASE WHEN data_fechamento IS NOT NULL THEN numero_vagas END) AS fechamento_vagas_$subtipo", false);
                } else {
                    $this->db->select("NULL AS fechamento_$subtipo, NULL AS fechamento_vagas_$subtipo", false);
                }
            }
            $subquery[] = $this->db
                ->select('NULL AS cancelamento, NULL AS cancelamento_vagas', false)
                ->select('NULL AS contatados, NULL AS entr_rh, NULL AS entr_rp', false)
                ->select('NULL AS substituidos, NULL AS aumentados, NULL AS admitidos', false)
                ->where('YEAR(data_fechamento)', $ano)
                ->where('data_fechamento <= NOW()')
                ->where('justificativa_contratacao', $k)
                ->group_by('MONTH(data_fechamento)')
                ->get_compiled_select('requisicoes_pessoal');
        }

        $subquery[] = $this->db
            ->select('MONTH(data_cancelamento) AS mes, MONTHNAME(data_cancelamento) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('COUNT(data_cancelamento) AS cancelamento', false)
            ->select('SUM(CASE WHEN data_cancelamento IS NOT NULL THEN numero_vagas END) AS cancelamento_vagas', false)
            ->select('NULL AS contatados, NULL AS entr_rh, NULL AS entr_rp', false)
            ->select('NULL AS substituidos, NULL AS aumentados, NULL AS admitidos', false)
            ->where('YEAR(data_cancelamento)', $ano)
            ->where('data_cancelamento <= NOW()')
            ->group_by('MONTH(data_cancelamento)')
            ->get_compiled_select('requisicoes_pessoal');

        $subquery[] = $this->db
            ->select('MONTH(IFNULL(c.data_inscricao, rp.data_abertura)) AS mes', false)
            ->select('MONTHNAME(IFNULL(c.data_inscricao, rp.data_abertura)) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('NULL AS data_cancelamento, NULL AS cancelamento_vagas', false)
            ->select('COUNT(c.id) AS contatados', false)
            ->select('NULL AS entr_rh, NULL AS entr_rp, NULL AS substituidos, NULL AS aumentados, NULL AS admitidos', false)
            ->join('requisicoes_pessoal rp', 'rp.id = c.id_requisicao')
            ->where('YEAR(IFNULL(c.data_inscricao, rp.data_abertura)) >=', $ano)
            ->where('(c.data_inscricao <= NOW() AND rp.data_abertura <= NOW())')
            ->where("IFNULL(YEAR(c.data_inscricao), YEAR(rp.data_fechamento) <= '$ano' OR rp.data_fechamento IS NULL)")
            ->where("IFNULL(YEAR(c.data_inscricao), YEAR(rp.data_cancelamento) <= '$ano' OR rp.data_cancelamento IS NULL)")
            ->group_by('MONTH(IFNULL(c.data_inscricao, rp.data_abertura))')
            ->get_compiled_select('requisicoes_pessoal_candidatos c');

        $subquery[] = $this->db
            ->select('MONTH(c.data_selecao) AS mes, MONTHNAME(c.data_selecao) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('NULL AS data_cancelamento, NULL AS cancelamento_vagas', false)
            ->select('NULL AS contatados', false)
            ->select("COUNT(CASE c.resultado_selecao WHEN 'X' THEN c.id END) AS entr_rh", false)
            ->select('NULL AS entr_rp, NULL AS substituidos, NULL AS aumentados, NULL AS admitidos', false)
            ->join('requisicoes_pessoal rp', 'rp.id = c.id_requisicao')
            ->where('YEAR(c.data_selecao)', $ano)
            ->where('c.data_selecao <= NOW()')
            ->group_by(['YEAR(c.data_selecao)', 'MONTH(c.data_selecao)'])
            ->get_compiled_select('requisicoes_pessoal_candidatos c');

        $subquery[] = $this->db
            ->select('MONTH(c.data_requisitante) AS mes, MONTHNAME(c.data_requisitante) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('NULL AS data_cancelamento, NULL AS cancelamento_vagas', false)
            ->select('NULL AS contatados, NULL AS entr_rh', false)
            ->select("COUNT(CASE c.resultado_requisitante WHEN 'C' THEN c.id END) AS entr_rp", false)
            ->select('NULL AS substituidos, NULL AS aumentados, NULL AS admitidos', false)
            ->join('requisicoes_pessoal rp', 'rp.id = c.id_requisicao')
            ->where('YEAR(c.data_requisitante)', $ano)
            ->where('c.data_requisitante <= NOW()')
            ->group_by(['YEAR(c.data_requisitante)', 'MONTH(c.data_requisitante)'])
            ->get_compiled_select('requisicoes_pessoal_candidatos c');

        $subquery[] = $this->db
            ->select('MONTH(c.data_admissao) AS mes', false)
            ->select('MONTHNAME(c.data_admissao) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('NULL AS data_cancelamento, NULL AS cancelamento_vagas', false)
            ->select('NULL AS contatados, NULL AS entr_rh, NULL AS entr_rp', false)
            ->select('COUNT(CASE c.aprovado WHEN 1 THEN c.id END) AS substituidos', false)
            ->select('NULL AS aumentados, NULL AS admitidos', false)
            ->join('requisicoes_pessoal rp', 'rp.id = c.id_requisicao')
            ->where('YEAR(c.data_admissao)', $ano)
            ->where('c.data_admissao <= NOW()')
            ->where('rp.justificativa_contratacao', 'S')
            ->group_by(['YEAR(c.data_admissao)', 'MONTH(c.data_admissao)'])
            ->get_compiled_select('requisicoes_pessoal_candidatos c');

        $subquery[] = $this->db
            ->select('MONTH(c.data_admissao) AS mes', false)
            ->select('MONTHNAME(c.data_admissao) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('NULL AS data_cancelamento, NULL AS cancelamento_vagas', false)
            ->select('NULL AS contatados, NULL AS entr_rh, NULL AS entr_rp', false)
            ->select('NULL AS aumentados', false)
            ->select('COUNT(CASE c.aprovado WHEN 1 THEN c.id END) AS aumentados', false)
            ->select('NULL AS admitidos', false)
            ->join('requisicoes_pessoal rp', 'rp.id = c.id_requisicao')
            ->where('YEAR(c.data_admissao)', $ano)
            ->where('c.data_admissao <= NOW()')
            ->where('rp.justificativa_contratacao', 'A')
            ->group_by(['YEAR(c.data_admissao)', 'MONTH(c.data_admissao)'])
            ->get_compiled_select('requisicoes_pessoal_candidatos c');

        $subquery[] = $this->db
            ->select('MONTH(c.data_admissao) AS mes', false)
            ->select('MONTHNAME(c.data_admissao) AS nome_mes', false)
            ->select('NULL AS abertura_substituidos, NULL AS abertura_vagas_substituidas', false)
            ->select('NULL AS abertura_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS abertura_aumentados, NULL AS abertura_vagas_aumentadas', false)
            ->select('NULL AS abertura_temporarios, NULL AS abertura_vagas_temporarias', false)
            ->select('NULL AS fechamento_substituidos, NULL AS fechamento_vagas_substituidas', false)
            ->select('NULL AS fechamento_transferidos, NULL AS vagura_transferidas', false)
            ->select('NULL AS fechamento_aumentados, NULL AS fechamento_vagas_aumentadas', false)
            ->select('NULL AS fechamento_temporarios, NULL AS fechamento_vagas_temporarias', false)
            ->select('NULL AS data_cancelamento, NULL AS cancelamento_vagas', false)
            ->select('NULL AS contatados, NULL AS entr_rh, NULL AS entr_rp', false)
            ->select('NULL AS substituidos, NULL AS aumentados', false)
            ->select('COUNT(CASE c.aprovado WHEN 1 THEN c.id END) AS admitidos', false)
            ->join('requisicoes_pessoal rp', 'rp.id = c.id_requisicao')
            ->where('YEAR(c.data_admissao)', $ano)
            ->where('c.data_admissao <= NOW()')
            ->group_by(['YEAR(c.data_admissao)', 'MONTH(c.data_admissao)'])
            ->get_compiled_select('requisicoes_pessoal_candidatos c');

        $this->db->flush_cache();

        $subquery = implode(' UNION ', $subquery);

        $sql = "SELECT a.nome_mes, 
					   SUM(a.abertura_substituidas) AS abertura_substituidas, 
					   SUM(a.abertura_vagas_substituidas) AS abertura_vagas_substituidas, 
					   SUM(a.abertura_transferidas) AS abertura_transferidas, 
					   SUM(a.abertura_vagas_transferidas) AS abertura_vagas_transferidas, 
					   SUM(a.abertura_aumentadas) AS abertura_aumentadas, 
					   SUM(a.abertura_vagas_aumentadas) AS abertura_vagas_aumentadas, 
					   SUM(a.abertura_temporarias) AS abertura_temporarias, 
					   SUM(a.abertura_vagas_temporarias) AS abertura_vagas_temporarias,
					   SUM(a.fechamento_substituidas) AS fechamento_substituidas, 
					   SUM(a.fechamento_vagas_substituidas) AS fechamento_vagas_substituidas, 
					   SUM(a.fechamento_transferidas) AS fechamento_transferidas, 
					   SUM(a.fechamento_vagas_transferidas) AS fechamento_vagas_transferidas, 
					   SUM(a.fechamento_aumentadas) AS fechamento_aumentadas, 
					   SUM(a.fechamento_vagas_aumentadas) AS fechamento_vagas_aumentadas, 
					   SUM(a.fechamento_temporarias) AS fechamento_temporarias, 
					   SUM(a.fechamento_vagas_temporarias) AS fechamento_vagas_temporarias,
					   SUM(a.cancelamento) AS cancelamento, 
					   SUM(a.cancelamento_vagas) AS cancelamento_vagas,
					   SUM(a.contatados) AS contatados,
					   SUM(a.entr_rh) AS entr_rh,
					   SUM(a.entr_rp) AS entr_rp,
					   SUM(a.substituidos) AS substituidos,
					   SUM(a.aumentados) AS aumentados,
					   SUM(a.admitidos) AS admitidos,
					   a.mes
			    FROM ($subquery) a";

        $total = $this->db->query($sql)->row_array();

        $sql .= ' GROUP BY a.mes 
                  ORDER BY a.mes ASC';

        $this->load->library('dataTables');

        $this->db->query("SET lc_time_names = 'pt_BR'");

        $output = $this->datatables->query($sql);

        $total['nome_mes'] = 'Total';
        unset($total['mes']);
        $output->total = array_values($total);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                ucfirst($row->nome_mes),

                $row->abertura_substituidas,
                $row->abertura_vagas_substituidas,
                $row->abertura_transferidas,
                $row->abertura_vagas_transferidas,
                $row->abertura_aumentadas,
                $row->abertura_vagas_aumentadas,
                $row->abertura_temporarias,
                $row->abertura_vagas_temporarias,

                $row->fechamento_substituidas,
                $row->fechamento_vagas_substituidas,
                $row->fechamento_transferidas,
                $row->fechamento_vagas_transferidas,
                $row->fechamento_aumentadas,
                $row->fechamento_vagas_aumentadas,
                $row->fechamento_temporarias,
                $row->fechamento_vagas_temporarias,

                $row->cancelamento,
                $row->cancelamento_vagas,
                $row->contatados,
                $row->entr_rh,
                $row->entr_rp,
                $row->substituidos,
                $row->aumentados,
                $row->admitidos,
            ];
        }

        if ($return) {
            return ['data' => $data, 'total' => $output->total];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_turnover(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $turnoverAtual = $this->input->post('turnover_atual');

        $query = $this->db
            ->select(['mes, (total_colaboradores_admitidos + total_colaboradores_demitidos + total_colaboradores_desligados) * 100 / total_colaboradores_ativos AS turnover_geral'], false)
            ->select('total_colaboradores_admitidos * 100 / total_colaboradores_ativos AS turnover_colaboradores_admitidos', false)
            ->select('total_colaboradores_demitidos * 100 / total_colaboradores_ativos AS turnover_colaboradores_demitidos', false)
            ->select('total_colaboradores_justa_causa * 100 / total_colaboradores_ativos AS turnover_colaboradores_justa_causa', false)
            ->select('total_colaboradores_desligados * 100 / total_colaboradores_ativos AS turnover_colaboradores_desligados', false)
            ->select('total_temporarios_em_6_meses * 100 / total_colaboradores_ativos AS turnover_demissoes_desligamentos', false)
            ->select('total_colaboradores_ativos', false)
            ->select('total_colaboradores_admitidos', false)
            ->select('total_colaboradores_demitidos', false)
            ->select('total_colaboradores_justa_causa', false)
            ->select('total_colaboradores_desligados', false)
            ->select('total_temporarios_em_6_meses', false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('ano', $ano)
            ->get('gestao_pessoal_indicadores');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        if ($turnoverAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataTemporario = date('Y-m-t', strtotime('+6 month', mktime(0, 0, 0, intval($busca['mes']), 1, $ano)));

            $sql = "SELECT '{$busca['mes']}' AS mes, 
                           s.total_colaboradores_ativos,
                           (s.total_colaboradores_admitidos + s.total_demissoes) * 100 / s.total_colaboradores_ativos AS turnover_geral,
                           s.total_colaboradores_admitidos * 100 / s.total_colaboradores_ativos AS turnover_colaboradores_admitidos,
                           s.total_colaboradores_demitidos * 100 / s.total_colaboradores_ativos AS turnover_colaboradores_demitidos,
                           s.total_colaboradores_justa_causa * 100 / s.total_colaboradores_ativos AS turnover_colaboradores_justa_causa,
                           s.total_colaboradores_desligados * 100 / s.total_colaboradores_ativos AS turnover_colaboradores_desligados,
                           s.total_temporarios_em_6_meses * 100 / s.total_colaboradores_ativos AS turnover_demissoes_desligamentos,
                           s.total_colaboradores_admitidos,
                           s.total_colaboradores_demitidos,
                           s.total_colaboradores_justa_causa,
                           s.total_colaboradores_desligados,
                           s.total_temporarios_em_6_meses
                    FROM (SELECT COUNT(CASE WHEN a.status IN (1, 3, 6, 7, 8, 9) THEN a.id END) AS total_colaboradores_ativos,
                                 COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '{$busca['mes']}'  AND a.tipo_demissao IS NOT NULL THEN 1 END) AS total_demissoes,
                                 COUNT(CASE WHEN YEAR(a.data_admissao) = '$ano' AND MONTH(a.data_admissao) = '{$busca['mes']}' THEN 1 END) AS total_colaboradores_admitidos,
                                 COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '{$busca['mes']}' AND a.tipo_demissao IN (1, 4, 6, 8, 9) THEN 1 END) AS total_colaboradores_demitidos,
                                 COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '{$busca['mes']}' AND a.tipo_demissao = 2 THEN 1 END) AS total_colaboradores_justa_causa,
                                 COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '{$busca['mes']}' AND a.tipo_demissao IN (3, 5, 7)  THEN 1 END) AS total_colaboradores_desligados,
                                 COUNT(CASE WHEN YEAR(a.data_admissao) = '$ano' AND MONTH(a.data_admissao) = '{$busca['mes']}' AND a.status = 5 AND a.data_demissao <= '$dataTemporario' THEN 1 END) AS total_temporarios_em_6_meses
                    FROM usuarios a
                    INNER JOIN empresa_departamentos b ON b.id = a.id_depto OR b.nome = a.depto
                    WHERE a.id_empresa = '{$this->session->userdata('empresa')}' AND
                          a.tipo = 'funcionario' AND
                      	  a.data_admissao <= '$dataLimite') s";

            $turnovers = $this->db->query($sql)->row();

            $mesesSalvos = array_column($output->data, 'mes');
            if (in_array($busca['mes'], $mesesSalvos)) {
                $output->data[array_search($busca['mes'], $mesesSalvos)] = $turnovers;
            } else {
                $output->data[] = $turnovers;
            }
        }

        $coluna = [
            'Qtd Colaboradores Ativos',
            'Turnover Geral Mês (Admissões+Desligamentos+Demissões)',
            'Turnover de Admissão',
            'Turnover Demissões (sem justa causa)',
            'Turnover Demissões (por justa causa)',
            'Turnover Desligamentos',
            'Turnover  Demissões+Desligamentos < 6 meses',
            'Qtd Colaboradores Admitidos',
            'Qtd Colaboradores Demitidos (sem justa causa)',
            'Qtd Colaboradores Demitidos (por justa causa)',
            'Qtd Colaboradores Desligados',
            'Qtd Demissões+Desligamentos < 6 meses',
        ];

        $meses = [];
        foreach ($output->data as $row) {
            $meses[0][$row->mes] = $row->total_colaboradores_ativos;
            $meses[1][$row->mes] = $row->turnover_geral;
            $meses[2][$row->mes] = $row->turnover_colaboradores_admitidos;
            $meses[3][$row->mes] = $row->turnover_colaboradores_demitidos;
            $meses[4][$row->mes] = $row->turnover_colaboradores_justa_causa;
            $meses[5][$row->mes] = $row->turnover_colaboradores_desligados;
            $meses[6][$row->mes] = $row->turnover_demissoes_desligamentos;
            $meses[7][$row->mes] = $row->total_colaboradores_admitidos;
            $meses[8][$row->mes] = $row->total_colaboradores_demitidos;
            $meses[9][$row->mes] = $row->total_colaboradores_justa_causa;
            $meses[10][$row->mes] = $row->total_colaboradores_desligados;
            $meses[11][$row->mes] = $row->total_temporarios_em_6_meses;
        }

        $data = [];
        for ($i = 0; $i < count($meses); $i++) {
            if (empty($output->data)) {
                break;
            }
            $data[] = [
                $coluna[$i],
                isset($meses[$i]['01']) ? str_replace('.', ',', round($meses[$i]['01'], 2)) : null,
                isset($meses[$i]['02']) ? str_replace('.', ',', round($meses[$i]['02'], 2)) : null,
                isset($meses[$i]['03']) ? str_replace('.', ',', round($meses[$i]['03'], 2)) : null,
                isset($meses[$i]['04']) ? str_replace('.', ',', round($meses[$i]['04'], 2)) : null,
                isset($meses[$i]['05']) ? str_replace('.', ',', round($meses[$i]['05'], 2)) : null,
                isset($meses[$i]['06']) ? str_replace('.', ',', round($meses[$i]['06'], 2)) : null,
                isset($meses[$i]['07']) ? str_replace('.', ',', round($meses[$i]['07'], 2)) : null,
                isset($meses[$i]['08']) ? str_replace('.', ',', round($meses[$i]['08'], 2)) : null,
                isset($meses[$i]['09']) ? str_replace('.', ',', round($meses[$i]['09'], 2)) : null,
                isset($meses[$i]['10']) ? str_replace('.', ',', round($meses[$i]['10'], 2)) : null,
                isset($meses[$i]['11']) ? str_replace('.', ',', round($meses[$i]['11'], 2)) : null,
                isset($meses[$i]['12']) ? str_replace('.', ',', round($meses[$i]['12'], 2)) : null,
                str_replace('.', ',', round(array_sum($meses[$i]) / max(count(array_filter($meses[$i], function ($v) {
                        return strlen($v) > 0;
                    })), 1), in_array($i, [1, 2, 3, 4, 5]) ? 2 : 0)),
            ];
        }

        if ($return) {
            return $data;
        }

        $output->recordsTotal = count($meses);
        $output->recordsFiltered = count($meses);
        $output->ano = $ano;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_afastamentos(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $afastamentosAtual = $this->input->post('afastamentos_atual');

        $query = $this->db
            ->select('mes, total_colaboradores_ativos')
            ->select('(total_acidentes + total_maternidade + total_aposentadoria + total_doenca) * 100 / total_colaboradores_ativos AS turnover_afastados', false)
            ->select('total_acidentes * 100 / total_colaboradores_ativos AS turnover_acidentes', false)
            ->select('total_maternidade * 100 / total_colaboradores_ativos AS turnover_maternidade', false)
            ->select('total_aposentadoria * 100 / total_colaboradores_ativos AS turnover_aposentadoria', false)
            ->select('total_doenca * 100 / total_colaboradores_ativos AS turnover_doenca', false)
            ->select(['(total_acidentes + total_maternidade + total_aposentadoria + total_doenca) AS total_afastados'], false)
            ->select('total_acidentes, total_maternidade, total_aposentadoria, total_doenca')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('ano', $ano)
            ->get_compiled_select('gestao_pessoal_indicadores');

        $this->load->library('dataTables');

        $output = $this->datatables->query($query);

        if ($afastamentosAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $sql = "SELECT '{$busca['mes']}' AS mes, 
                           s.total_colaboradores_ativos,
                           s.total_afastados * 100 / s.total_colaboradores_ativos AS turnover_afastados, 
                           s.total_acidentes * 100 / s.total_colaboradores_ativos AS turnover_acidentes, 
                           s.total_maternidade * 100 / s.total_colaboradores_ativos AS turnover_maternidade, 
                           s.total_aposentadoria * 100 / s.total_colaboradores_ativos AS turnover_aposentadoria, 
                           s.total_doenca * 100 / s.total_colaboradores_ativos AS turnover_doenca,
                           s.total_afastados, 
                           s.total_acidentes, 
                           s.total_maternidade, 
                           s.total_aposentadoria, 
                           s.total_doenca
                    FROM (SELECT COUNT(DISTINCT(a.id_usuario)) AS total_afastados,
                                 COUNT(CASE a.motivo_afastamento WHEN 1 THEN 1 END) AS total_doenca,
                                 COUNT(CASE a.motivo_afastamento WHEN 2 THEN 1 END) AS total_maternidade,
                                 COUNT(CASE a.motivo_afastamento WHEN 3 THEN 1 END) AS total_acidentes,
                                 COUNT(CASE a.motivo_afastamento WHEN 4 THEN 1 END) AS total_aposentadoria,
                                 (SELECT COUNT(b.id) 
                                  FROM usuarios b
                                  INNER JOIN empresa_departamentos c ON c.id = b.id_depto OR c.nome = b.depto
                                  WHERE b.id_empresa = a.id_empresa AND 
                                        b.tipo = 'funcionario' AND 
                                        b.data_admissao <= '$dataLimite' AND
                                        b.status IN (1, 3, 6, 7, 8, 9)) AS total_colaboradores_ativos
                          FROM usuarios_afastamentos a
                          WHERE a.id_empresa = 78 AND 
                                a.data_afastamento <= '$dataLimite' AND
                                (a.data_retorno > '$dataInicial' OR a.data_retorno IS NULL)) s";

            $afastamentos = $this->db->query($sql)->row();

            $mesesSalvos = array_column($output->data, 'mes');
            if (in_array($busca['mes'], $mesesSalvos)) {
                $output->data[array_search($busca['mes'], $mesesSalvos)] = $afastamentos;
            } else {
                $output->data[] = $afastamentos;
            }
        }

        $coluna = [
            'Qtd Colaboradores Ativos',
            'Total de afastados (%)',
            'Acidentes (%)',
            'Maternidade (%)',
            'Aposentadoria (%)',
            'Doença (%)',
            'Total de afastados',
            'Acidentes',
            'Maternidade',
            'Aposentadoria',
            'Doença',
        ];

        $meses = [];
        foreach ($output->data as $row) {
            $meses[0][$row->mes] = $row->total_colaboradores_ativos;
            $meses[1][$row->mes] = $row->turnover_afastados;
            $meses[2][$row->mes] = $row->turnover_acidentes;
            $meses[3][$row->mes] = $row->turnover_maternidade;
            $meses[4][$row->mes] = $row->turnover_aposentadoria;
            $meses[5][$row->mes] = $row->turnover_doenca;
            $meses[6][$row->mes] = $row->total_afastados;
            $meses[7][$row->mes] = $row->total_acidentes;
            $meses[8][$row->mes] = $row->total_maternidade;
            $meses[9][$row->mes] = $row->total_aposentadoria;
            $meses[10][$row->mes] = $row->total_doenca;
        }

        $data = [];
        for ($i = 0; $i < 11; $i++) {
            if (empty($output->data)) {
                break;
            }
            $data[] = [
                $coluna[$i],
                isset($meses[$i]['01']) ? str_replace('.', ',', round($meses[$i]['01'], 2)) : null,
                isset($meses[$i]['02']) ? str_replace('.', ',', round($meses[$i]['02'], 2)) : null,
                isset($meses[$i]['03']) ? str_replace('.', ',', round($meses[$i]['03'], 2)) : null,
                isset($meses[$i]['04']) ? str_replace('.', ',', round($meses[$i]['04'], 2)) : null,
                isset($meses[$i]['05']) ? str_replace('.', ',', round($meses[$i]['05'], 2)) : null,
                isset($meses[$i]['06']) ? str_replace('.', ',', round($meses[$i]['06'], 2)) : null,
                isset($meses[$i]['07']) ? str_replace('.', ',', round($meses[$i]['07'], 2)) : null,
                isset($meses[$i]['08']) ? str_replace('.', ',', round($meses[$i]['08'], 2)) : null,
                isset($meses[$i]['09']) ? str_replace('.', ',', round($meses[$i]['09'], 2)) : null,
                isset($meses[$i]['10']) ? str_replace('.', ',', round($meses[$i]['10'], 2)) : null,
                isset($meses[$i]['11']) ? str_replace('.', ',', round($meses[$i]['11'], 2)) : null,
                isset($meses[$i]['12']) ? str_replace('.', ',', round($meses[$i]['12'], 2)) : null,
                str_replace('.', ',', round(array_sum($meses[$i]) / max(count(array_filter($meses[$i], function ($v) {
                        return strlen($v) > 0;
                    })), 1), in_array($i, [1, 2, 3, 4, 5]) ? 2 : 0)),
            ];
        }

        if ($return) {
            return $data;
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = count($data);
        $output->ano = $ano;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_faltas_atrasos(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $quadroAtual = $this->input->post('quadro_atual');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_faltas, b.total_atrasos')
            ->join('requisicoes_pessoal_faltas_atrasos b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalFaltas = [];
        $totalAtrasos = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_faltas) {
                $totalFaltas[$estrutura->id][$estrutura->mes] = $estrutura->total_faltas;
            }
            if ($estrutura->total_atrasos) {
                $totalAtrasos[$estrutura->id][$estrutura->mes] = $estrutura->total_atrasos;
            }
        }

        if ($quadroAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']) - 1, 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']) - 1, 1, $ano));

            $sql = "SELECT s.id, 
                           COUNT(s.id_usuario) AS total_faltas, 
                           COUNT(s.id_usuario) AS total_atrasos
                    FROM (SELECT a.id, b.id AS id_usuario
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                          WHERE b.tipo = 'funcionario' AND b.status IN (1, 6, 7, 8, 9) AND 
                                b.data_cadastro <= '$dataLimite'
                          UNION
                          SELECT a.id, c.id_usuario
                          FROM empresa_departamentos a
                          INNER JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                          INNER JOIN usuarios_afastamentos c on c.id_usuario = b.id
                          WHERE c.data_afastamento <= '$dataLimite' AND 
                                (c.data_retorno >= '$dataInicial' OR c.data_retorno IS NULL)) s 
                    GROUP BY s.id";

            $quadros = $this->db->query($sql)->result();

            foreach ($quadros as $quadro) {
                $totalFaltas[$quadro->id][$busca['mes']] = $quadro->total_faltas;
                $totalAtrasos[$quadro->id][$busca['mes']] = $quadro->total_atrasos;
            }
        }

        $data = [];
        foreach ($rows as $id => $nome) {
            $data[] = [
                $nome,
                $totalFaltas[$id]['01'] ?? null,
                $totalAtrasos[$id]['01'] ?? null,
                $totalFaltas[$id]['02'] ?? null,
                $totalAtrasos[$id]['02'] ?? null,
                $totalFaltas[$id]['03'] ?? null,
                $totalAtrasos[$id]['03'] ?? null,
                $totalFaltas[$id]['04'] ?? null,
                $totalAtrasos[$id]['04'] ?? null,
                $totalFaltas[$id]['05'] ?? null,
                $totalAtrasos[$id]['05'] ?? null,
                $totalFaltas[$id]['06'] ?? null,
                $totalAtrasos[$id]['06'] ?? null,
                $totalFaltas[$id]['07'] ?? null,
                $totalAtrasos[$id]['07'] ?? null,
                $totalFaltas[$id]['08'] ?? null,
                $totalAtrasos[$id]['08'] ?? null,
                $totalFaltas[$id]['09'] ?? null,
                $totalAtrasos[$id]['09'] ?? null,
                $totalFaltas[$id]['10'] ?? null,
                $totalAtrasos[$id]['10'] ?? null,
                $totalFaltas[$id]['11'] ?? null,
                $totalAtrasos[$id]['11'] ?? null,
                $totalFaltas[$id]['12'] ?? null,
                $totalAtrasos[$id]['12'] ?? null,
                isset($totalFaltas[$id]) ? round(array_sum($totalFaltas[$id]) / max(count(array_filter($totalFaltas[$id])), 1)) : null,
                isset($totalAtrasos[$id]) ? round(array_sum($totalAtrasos[$id]) / max(count(array_filter($totalAtrasos[$id])), 1)) : null,
                $id,
            ];
        }

        if ($return) {
            return $data;
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_periodo_experiencia(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $experienciaAtual = $this->input->post('experiencia_atual');
        $empresa = $this->session->userdata('empresa');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_avaliados')
            ->join('gestao_pessoal_experiencias b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalMes = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_avaliados) {
                $totalMes[$estrutura->id][$estrutura->mes] = $estrutura->total_avaliados;
            }
        }

        if ($experienciaAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));

            $sql = "SELECT s.id, COUNT(DISTINCT s.id_avaliado) AS total_avaliados
                    FROM (SELECT a.id, c.id_avaliado
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome AND b.id_empresa = a.id_empresa
                          LEFT JOIN avaliacao_exp_avaliados c on c.id_avaliado = b.id
                          LEFT JOIN avaliacao_exp_modelos d on d.id = c.id_modelo
                          LEFT JOIN avaliacao_exp_avaliadores e on e.id_avaliado = c.id
                          WHERE b.id_empresa = '$empresa'
                                AND e.data_avaliacao BETWEEN '$dataInicial' AND '$dataLimite'
                                AND c.id_avaliacao IS NULL
                                AND d.tipo = 'P'
                          GROUP BY c.id) s 
                    GROUP BY s.id";

            $experiencias = $this->db->query($sql)->result();

            foreach ($experiencias as $experiencia) {
                $totalMes[$experiencia->id][$busca['mes']] = $experiencia->total_avaliados;
            }
        }

        $data = [];
        $total = array_pad([], 12, null);
        foreach ($rows as $id => $nome) {
            $row = [
                $nome,
                $totalMes[$id]['01'] ?? null,
                $totalMes[$id]['02'] ?? null,
                $totalMes[$id]['03'] ?? null,
                $totalMes[$id]['04'] ?? null,
                $totalMes[$id]['05'] ?? null,
                $totalMes[$id]['06'] ?? null,
                $totalMes[$id]['07'] ?? null,
                $totalMes[$id]['08'] ?? null,
                $totalMes[$id]['09'] ?? null,
                $totalMes[$id]['10'] ?? null,
                $totalMes[$id]['11'] ?? null,
                $totalMes[$id]['12'] ?? null,
                isset($totalMes[$id]) ? round(array_sum($totalMes[$id])) : null,
                $id,
            ];

            $data[] = $row;

            for ($i = 0; $i < 12; $i++) {
                if (strlen($row[$i + 1]) > 0) {
                    $total[$i] += $row[$i + 1];
                }
            }
        }

        if ($return) {
            return ['data' => $data, 'total' => $total];
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->total = $total;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_exame_periodico(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $examePeriodicoAtual = $this->input->post('exame_periodico_atual');
        $empresa = $this->session->userdata('empresa');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_colaboradores')
            ->join('gestao_pessoal_exames_periodicos b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalMes = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_colaboradores) {
                $totalMes[$estrutura->id][$estrutura->mes] = $estrutura->total_colaboradores;
            }
        }

        if ($examePeriodicoAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));

            $sql = "SELECT s.id, COUNT(s.id_usuario) AS total_colaboradores
                    FROM (SELECT a.id, c.id_usuario
                          FROM empresa_departamentos a
                          INNER JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                          INNER JOIN usuarios_exames_periodicos c on c.id_usuario = b.id
                          WHERE b.id_empresa = '$empresa' 
                                AND c.data_realizacao BETWEEN '$dataInicial' AND '$dataLimite' 
                                AND c.data_realizacao IS NOT NULL) s 
                    GROUP BY s.id";

            $examesPeriodicos = $this->db->query($sql)->result();

            foreach ($examesPeriodicos as $examePeriodico) {
                $totalMes[$examePeriodico->id][$busca['mes']] = $examePeriodico->total_colaboradores;
            }
        }

        $data = [];
        $total = array_pad([], 12, null);
        foreach ($rows as $id => $nome) {
            $row = [
                $nome,
                $totalMes[$id]['01'] ?? null,
                $totalMes[$id]['02'] ?? null,
                $totalMes[$id]['03'] ?? null,
                $totalMes[$id]['04'] ?? null,
                $totalMes[$id]['05'] ?? null,
                $totalMes[$id]['06'] ?? null,
                $totalMes[$id]['07'] ?? null,
                $totalMes[$id]['08'] ?? null,
                $totalMes[$id]['09'] ?? null,
                $totalMes[$id]['10'] ?? null,
                $totalMes[$id]['11'] ?? null,
                $totalMes[$id]['12'] ?? null,
                isset($totalMes[$id]) ? round(array_sum($totalMes[$id])) : null,
                $id,
            ];

            $data[] = $row;

            for ($i = 0; $i < 12; $i++) {
                if (strlen($row[$i + 1]) > 0) {
                    $total[$i] += $row[$i + 1];
                }
            }
        }

        if ($return) {
            return ['data' => $data, 'total' => $total];
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->total = $total;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_treinamentos(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $treinamentosAtual = $this->input->post('treinamentos_atual');
        $empresa = $this->session->userdata('empresa');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_colaboradores')
            ->join('gestao_pessoal_treinamentos b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalMes = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_colaboradores) {
                $totalMes[$estrutura->id][$estrutura->mes] = $estrutura->total_colaboradores;
            }
        }

        if ($treinamentosAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));

            $sql = "SELECT s.id, IF(COUNT(s.id_curso) > 0, COUNT(s.id_curso), NULL) AS total_colaboradores
                    FROM (SELECT a.id, c.id_curso
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON (b.id_depto = a.id OR b.depto = a.nome) AND b.tipo = 'funcionario'
                          LEFT JOIN ead_usuarios c ON c.id_usuario = b.id 
                          			AND c.data_cadastro BETWEEN '$dataInicial' AND '$dataLimite'
                          WHERE a.id_empresa = '$empresa'
                          GROUP BY a.id, c.id_curso) s 
                    GROUP BY s.id";

            $treinamentos = $this->db->query($sql)->result();

            foreach ($treinamentos as $treinamento) {
                $totalMes[$treinamento->id][$busca['mes']] = $treinamento->total_colaboradores;
            }
        }

        $data = [];
        $total = array_pad([], 12, null);
        foreach ($rows as $id => $nome) {
            $row = [
                $nome,
                $totalMes[$id]['01'] ?? null,
                $totalMes[$id]['02'] ?? null,
                $totalMes[$id]['03'] ?? null,
                $totalMes[$id]['04'] ?? null,
                $totalMes[$id]['05'] ?? null,
                $totalMes[$id]['06'] ?? null,
                $totalMes[$id]['07'] ?? null,
                $totalMes[$id]['08'] ?? null,
                $totalMes[$id]['09'] ?? null,
                $totalMes[$id]['10'] ?? null,
                $totalMes[$id]['11'] ?? null,
                $totalMes[$id]['12'] ?? null,
                isset($totalMes[$id]) ? round(array_sum($totalMes[$id])) : null,
                $id,
            ];

            $data[] = $row;

            for ($i = 0; $i < 12; $i++) {
                if (strlen($row[$i + 1]) > 0) {
                    $total[$i] += $row[$i + 1];
                }
            }
        }

        if ($return) {
            return ['data' => $data, 'total' => $total];
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->total = $total;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_admissoes(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $admissoesAtual = $this->input->post('admissoes_atual');
        $empresa = $this->session->userdata('empresa');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_colaboradores')
            ->join('gestao_pessoal_admissoes b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalMes = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_colaboradores) {
                $totalMes[$estrutura->id][$estrutura->mes] = $estrutura->total_colaboradores;
            }
        }

        if ($admissoesAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));

            $sql = "SELECT s.id, COUNT(s.id_usuario) AS total_colaboradores
                    FROM (SELECT a.id, b.id AS id_usuario
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                          WHERE b.id_empresa = '$empresa' AND 
                                b.tipo = 'funcionario' AND 
                                b.data_admissao IS NOT NULL AND
                                b.data_admissao BETWEEN '$dataInicial' AND '$dataLimite') s 
                    GROUP BY s.id";

            $admissoes = $this->db->query($sql)->result();

            foreach ($admissoes as $admissao) {
                $totalMes[$admissao->id][$busca['mes']] = $admissao->total_colaboradores;
            }
        }

        $data = [];
        $total = array_pad([], 12, null);
        foreach ($rows as $id => $nome) {
            $row = [
                $nome,
                $totalMes[$id]['01'] ?? null,
                $totalMes[$id]['02'] ?? null,
                $totalMes[$id]['03'] ?? null,
                $totalMes[$id]['04'] ?? null,
                $totalMes[$id]['05'] ?? null,
                $totalMes[$id]['06'] ?? null,
                $totalMes[$id]['07'] ?? null,
                $totalMes[$id]['08'] ?? null,
                $totalMes[$id]['09'] ?? null,
                $totalMes[$id]['10'] ?? null,
                $totalMes[$id]['11'] ?? null,
                $totalMes[$id]['12'] ?? null,
                isset($totalMes[$id]) ? round(array_sum($totalMes[$id])) : null,
                $id,
            ];

            $data[] = $row;

            for ($i = 0; $i < 12; $i++) {
                if (strlen($row[$i + 1]) > 0) {
                    $total[$i] += $row[$i + 1];
                }
            }
        }

        if ($return) {
            return ['data' => $data, 'total' => $total];
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->total = $total;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_demissoes(?bool $return = false)
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');
        $demissoesAtual = $this->input->post('demissoes_atual');
        $empresa = $this->session->userdata('empresa');

        $query = $this->db
            ->select('a.id, a.nome, b.mes, b.total_colaboradores')
            ->join('gestao_pessoal_demissoes b', "b.id_depto = a.id AND b.ano = '$ano'", 'left')
            ->where('a.id_empresa', $empresa)
            ->order_by('a.nome', 'asc')
            ->get('empresa_departamentos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $rows = [];
        $totalMes = [];
        foreach ($output->data as $estrutura) {
            $rows[$estrutura->id] = $estrutura->nome;
            if ($estrutura->total_colaboradores) {
                $totalMes[$estrutura->id][$estrutura->mes] = $estrutura->total_colaboradores;
            }
        }

        if ($demissoesAtual) {
            $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));
            $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($busca['mes']), 1, $ano));

            $sql = "SELECT s.id, COUNT(s.id_usuario) AS total_colaboradores
                    FROM (SELECT a.id, b.id AS id_usuario
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                          WHERE b.id_empresa = '$empresa' AND 
                                b.tipo = 'funcionario' AND b.status IN (4, 5) AND 
                                b.data_demissao IS NOT NULL AND
                                b.data_demissao BETWEEN '$dataInicial' AND '$dataLimite'
                          UNION
                          SELECT a.id, c.id_usuario
                          FROM empresa_departamentos a
                          LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                          LEFT JOIN usuarios_demissoes c on c.id_usuario = b.id
                          WHERE b.id_empresa = '$empresa' 
                                AND c.data_demissao IS NOT NULL
                                AND c.data_demissao BETWEEN '$dataInicial' AND '$dataLimite') s 
                    GROUP BY s.id";

            $demissoes = $this->db->query($sql)->result();

            foreach ($demissoes as $demissao) {
                $totalMes[$demissao->id][$busca['mes']] = $demissao->total_colaboradores;
            }
        }

        $data = [];
        $total = array_pad([], 12, null);
        foreach ($rows as $id => $nome) {
            $row = [
                $nome,
                $totalMes[$id]['01'] ?? null,
                $totalMes[$id]['02'] ?? null,
                $totalMes[$id]['03'] ?? null,
                $totalMes[$id]['04'] ?? null,
                $totalMes[$id]['05'] ?? null,
                $totalMes[$id]['06'] ?? null,
                $totalMes[$id]['07'] ?? null,
                $totalMes[$id]['08'] ?? null,
                $totalMes[$id]['09'] ?? null,
                $totalMes[$id]['10'] ?? null,
                $totalMes[$id]['11'] ?? null,
                $totalMes[$id]['12'] ?? null,
                isset($totalMes[$id]) ? round(array_sum($totalMes[$id])) : null,
                $id,
            ];

            $data[] = $row;

            for ($i = 0; $i < 12; $i++) {
                if (strlen($row[$i + 1]) > 0) {
                    $total[$i] += $row[$i + 1];
                }
            }
        }

        if ($return) {
            return ['data' => $data, 'total' => $total];
        }

        $output->recordsTotal = count($data);
        $output->recordsFiltered = $output->recordsTotal;
        $output->ano = $ano;
        $output->total = $total;
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $data = $this->db
            ->get_where('gestao_pessoal_indicadores', $where)
            ->row();

        if (empty($data)) {
            $data = $where;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_estruturas()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'id_depto' => $this->input->post('id_depto'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $data = $this->db
            ->get_where('gestao_pessoal_quadros', $where)
            ->row_array();

        if (empty($data)) {
            $data = $where;
            $data['id'] = null;
        }

        $depto = $this->db
            ->select('nome')
            ->where('id', $where['id_depto'])
            ->get('empresa_departamentos')
            ->row();

        $data['depto'] = $depto->nome;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_importar_afastamentos()
    {
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');
        $dataAfastamento = date('Y-m-t', strtotime("$ano-$mes-01"));
        $dataRetorno = date('Y-m-d', strtotime("$ano-$mes-01"));

        $data = $this->db
            ->select(['SUM(IF(motivo_afastamento = 3, 1, 0)) AS total_acidentes'], false)
            ->select(['SUM(IF(motivo_afastamento = 2, 1, 0)) AS total_maternidade'], false)
            ->select(['SUM(IF(motivo_afastamento = 4, 1, 0)) AS total_aposentadoria'], false)
            ->select(['SUM(IF(motivo_afastamento = 1, 1, 0)) AS total_doenca'], false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('data_afastamento <=', $dataAfastamento)
            ->where("(data_retorno > '$dataRetorno' OR data_retorno IS NULL)", null, false)
            ->get('usuarios_afastamentos')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $data = $this->input->post();
        $id = $data['id'];
        unset($data['id']);
        if (empty($data['id_empresa'])) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }

        if ($id) {
            $status = $this->db->update('gestao_pessoal_indicadores', $data, ['id' => $id]);
        } else {
            $status = $this->db->insert('gestao_pessoal_indicadores', $data);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_estruturas()
    {
        $data = $this->input->post();
        if (!empty($data['id_empresa']) == false) {
            $data['id_empresa'] = $this->session->userdata('empresa');
        }

        $status = $this->db->insert('gestao_pessoal_quadros', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_estruturas()
    {
        $data = $this->input->post();
        $id = $data['id'];

        if (strlen(trim($data['total_colaboradores'])) > 0) {
            unset($data['id']);
            if (!empty($data['id_empresa']) == false) {
                $data['id_empresa'] = $this->session->userdata('empresa');
            }

            $status = $this->db->update('gestao_pessoal_quadros', $data, ['id' => $id]);
        } else {
            $status = $this->db->delete('gestao_pessoal_quadros', ['id' => $id]);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_estruturas()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT s.id_depto, 
                       s.id_empresa,
                       COUNT(s.id_usuario) AS total_colaboradores,
                       '$mes' AS mes,
                       '$ano' AS ano
                FROM (SELECT a.id AS id_depto, 
                             a.id_empresa,
                             b.id AS id_usuario
                      FROM empresa_departamentos a
                      LEFT JOIN usuarios b ON (b.id_depto = a.id OR b.depto = a.nome)  AND 
                                b.tipo = 'funcionario' AND 
                                b.status IN (1, 3, 6, 7, 8, 9) AND 
                                b.data_admissao <= '$dataLimite'
                      WHERE a.id_empresa = '$empresa') s 
                GROUP BY s.id_depto";

        $rows = $this->db->query($sql)->result();

        $data = [];
        foreach ($rows as $row) {
            $data[$row->id_depto] = $row;
        }

        $estruturas = $this->db
            ->select('a.id AS id_depto, b.id')
            ->join('gestao_pessoal_quadros b', "b.id_depto = a.id AND b.ano = '$ano' AND b.mes = '$mes'", 'left')
            ->where('a.id_empresa', $empresa)
            ->get('empresa_departamentos a')
            ->result();

        $this->db->trans_start();

        foreach ($estruturas as $estrutura) {
            if ($estrutura->id) {
                $this->db->update('gestao_pessoal_quadros', $data[$estrutura->id_depto], ['id' => $estrutura->id]);
            } else {
                $this->db->insert('gestao_pessoal_quadros', $data[$estrutura->id_depto]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_estruturas()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $status = $this->db->delete('gestao_pessoal_quadros', $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_turnover()
    {
        $turnover = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('mes', $this->input->post('mes'))
            ->where('ano', $this->input->post('ano'))
            ->get('gestao_pessoal_indicadores')
            ->row_array();

        $id = $turnover['id'];
        $data = [
            'id' => $turnover['id'],
            'id_empresa' => $turnover['id_empresa'],
            'mes' => $turnover['mes'],
            'ano' => $turnover['ano'],
            'total_colaboradores_admitidos' => null,
            'total_colaboradores_demitidos' => null,
            'total_colaboradores_justa_causa' => null,
            'total_colaboradores_desligados' => null,
            'total_temporarios_em_6_meses' => null,
        ];

        $turnover = array_filter(array_diff_key($turnover, $data));

        if ($turnover) {
            $status = $this->db->update('gestao_pessoal_indicadores', $data, ['id' => $id]);
        } else {
            $status = $this->db->delete('gestao_pessoal_indicadores', ['id' => $id]);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_afastamentos()
    {
        $afastamentos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('mes', $this->input->post('mes'))
            ->where('ano', $this->input->post('ano'))
            ->get('gestao_pessoal_indicadores')
            ->row_array();

        $id = $afastamentos['id'];
        $data = [
            'id' => $afastamentos['id'],
            'id_empresa' => $afastamentos['id_empresa'],
            'mes' => $afastamentos['mes'],
            'ano' => $afastamentos['ano'],
            'total_afastados' => null,
            'total_acidentes' => null,
            'total_maternidade' => null,
            'total_aposentadoria' => null,
            'total_doenca' => null,
        ];

        $afastamentos = array_filter(array_diff_key($afastamentos, $data));

        if ($afastamentos) {
            $status = $this->db->update('gestao_pessoal_indicadores', $data, ['id' => $id]);
        } else {
            $status = $this->db->delete('gestao_pessoal_indicadores', ['id' => $id]);
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_periodo_experiencia()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $status = $this->db->delete('gestao_pessoal_experiencias', $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_exame_periodico()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $status = $this->db->delete('gestao_pessoal_exames_periodicos', $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_treinamentos()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $status = $this->db->delete('gestao_pessoal_treinamentos', $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_admissoes()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $status = $this->db->delete('gestao_pessoal_admissoes', $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function limpar_demissoes()
    {
        $where = [
            'id_empresa' => $this->session->userdata('empresa'),
            'mes' => $this->input->post('mes'),
            'ano' => $this->input->post('ano'),
        ];

        $status = $this->db->delete('gestao_pessoal_demissoes', $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_turnover()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataTemporario = date('Y-m-t', strtotime('+6 month', mktime(0, 0, 0, intval($mes), 1, $ano)));

        $sql = "SELECT '$mes' AS mes, 
                       '$ano' AS ano,
                       a.id_empresa AS id_empresa,
                       COUNT(CASE WHEN a.status IN (1, 3, 6, 7, 8, 9) THEN a.id END) AS total_colaboradores_ativos,
                       COUNT(CASE WHEN YEAR(a.data_admissao) = '$ano' AND MONTH(a.data_admissao) = '$mes' THEN 1 END) AS total_colaboradores_admitidos,
                       COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '$mes' AND a.tipo_demissao IN (1, 4, 6, 8, 9) THEN 1 END) AS total_colaboradores_demitidos,
                       COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '$mes' AND a.tipo_demissao = 2 THEN 1 END) AS total_colaboradores_justa_causa,
                       COUNT(CASE WHEN YEAR(a.data_demissao) = '$ano' AND MONTH(a.data_demissao) = '$mes' AND a.tipo_demissao IN (3, 5, 7)  THEN 1 END) AS total_colaboradores_desligados,
                       COUNT(CASE WHEN YEAR(a.data_admissao) = '$ano' AND MONTH(a.data_admissao) = '$mes' AND a.status = 5 AND  a.data_demissao <= '$dataTemporario' THEN 1 END) AS total_temporarios_em_6_meses
                FROM usuarios a
                INNER JOIN empresa_departamentos b ON b.id = a.id_depto OR b.nome = a.depto
                WHERE a.id_empresa = '$empresa' AND
                      a.tipo = 'funcionario' AND
                      a.data_admissao <= '$dataLimite'";

        $data = $this->db->query($sql)->row();

        $where = [
            'id_empresa' => $empresa,
            'ano' => $ano,
            'mes' => $mes,
        ];

        $afastamento = $this->db
            ->where($where)
            ->get('gestao_pessoal_indicadores')
            ->num_rows();

        $this->db->trans_start();

        if ($afastamento) {
            $this->db->update('gestao_pessoal_indicadores', $data, $where);
        } else {
            $this->db->insert('gestao_pessoal_indicadores', $data);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_afastamentos()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT '$mes' AS mes, 
                       '$ano' AS ano,
                       a.id_empresa,
                       COUNT(CASE a.motivo_afastamento WHEN 1 THEN 1 END) AS total_doenca,
                       COUNT(CASE a.motivo_afastamento WHEN 2 THEN 1 END) AS total_maternidade,
                       COUNT(CASE a.motivo_afastamento WHEN 3 THEN 1 END) AS total_acidentes,
                       COUNT(CASE a.motivo_afastamento WHEN 4 THEN 1 END) AS total_aposentadoria,
                       (SELECT COUNT(b.id) 
                        FROM usuarios b
                        INNER JOIN empresa_departamentos c ON c.id = b.id_depto OR c.nome = b.depto
                        WHERE b.id_empresa = a.id_empresa AND 
                              b.tipo = 'funcionario' AND 
                              b.data_admissao <= '$dataLimite' AND
                              b.status IN (1, 3, 6, 7, 8, 9)) AS total_colaboradores_ativos
                FROM usuarios_afastamentos a
                WHERE a.id_empresa = '$empresa' AND 
                      a.data_afastamento <= '$dataLimite' AND
                      (a.data_retorno > '$dataInicial' OR a.data_retorno IS NULL)";

        $data = $this->db->query($sql)->row();

        $where = [
            'id_empresa' => $empresa,
            'ano' => $ano,
            'mes' => $mes,
        ];

        $afastamento = $this->db
            ->where($where)
            ->get('gestao_pessoal_indicadores')
            ->num_rows();

        $this->db->trans_start();

        if ($afastamento) {
            $this->db->update('gestao_pessoal_indicadores', $data, $where);
        } else {
            $this->db->insert('gestao_pessoal_indicadores', $data);
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_periodo_experiencia()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT s.id_depto, 
                       s.id_empresa,
                       COUNT(DISTINCT s.id_avaliado) AS total_avaliados,
                       '$mes' AS mes,
                       '$ano' AS ano
                FROM (SELECT a.id AS id_depto, a.id_empresa, c.id_avaliado
                      FROM empresa_departamentos a
                      LEFT JOIN usuarios b ON (b.id_depto = a.id OR b.depto = a.nome) 
                                AND b.id_empresa = a.id_empresa
                      LEFT JOIN avaliacao_exp_avaliados c on c.id_avaliado = b.id
                      LEFT JOIN avaliacao_exp_modelos d on d.id = c.id_modelo
                      LEFT JOIN avaliacao_exp_avaliadores e on e.id_avaliado = c.id
                      WHERE b.id_empresa = '$empresa'
                            AND e.data_avaliacao BETWEEN '$dataInicial' AND '$dataLimite'
                            AND c.id_avaliacao IS NULL
                            AND d.tipo = 'P'
                      GROUP BY c.id) s 
                GROUP BY s.id_depto";

        $rows = $this->db->query($sql)->result();

        $data = [];
        foreach ($rows as $row) {
            $data[$row->id_depto] = $row;
        }

        $experiencias = $this->db
            ->select('a.id AS id_depto, b.id')
            ->join('gestao_pessoal_experiencias b', "b.id_depto = a.id AND b.ano = '$ano' AND b.mes = '$mes'", 'left')
            ->where('a.id_empresa', $empresa)
            ->get('empresa_departamentos a')
            ->result();

        $this->db->trans_start();

        foreach ($experiencias as $experiencia) {
            if (isset($data[$experiencia->id_depto])) {
                if ($experiencia->id) {
                    $this->db->update('gestao_pessoal_experiencias', $data[$experiencia->id_depto], ['id' => $experiencia->id]);
                } else {
                    $this->db->insert('gestao_pessoal_experiencias', $data[$experiencia->id_depto]);
                }
            } else {
                $this->db->delete('gestao_pessoal_experiencias', ['id' => $experiencia->id]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_exame_periodico()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT s.id_depto, 
                       s.id_empresa,
                       COUNT(s.id_usuario) AS total_colaboradores,
                       '$mes' AS mes,
                       '$ano' AS ano
                FROM (SELECT a.id AS id_depto, a.id_empresa, c.id_usuario
                      FROM empresa_departamentos a
                      INNER JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                      INNER JOIN usuarios_exames_periodicos c on c.id_usuario = b.id
                      WHERE b.id_empresa = '$empresa' 
                            AND c.data_realizacao BETWEEN '$dataInicial' AND '$dataLimite' 
                            AND c.data_realizacao IS NOT NULL) s 
                GROUP BY s.id_depto";

        $rows = $this->db->query($sql)->result();

        $data = [];
        foreach ($rows as $row) {
            $data[$row->id_depto] = $row;
        }

        $examesPeriodicos = $this->db
            ->select('a.id AS id_depto, b.id')
            ->join('gestao_pessoal_exames_periodicos b', "b.id_depto = a.id AND b.ano = '$ano' AND b.mes = '$mes'", 'left')
            ->where('a.id_empresa', $empresa)
            ->get('empresa_departamentos a')
            ->result();

        $this->db->trans_start();

        foreach ($examesPeriodicos as $examePeriodico) {
            if (isset($data[$examePeriodico->id_depto])) {
                if ($examePeriodico->id) {
                    $this->db->update('gestao_pessoal_exames_periodicos', $data[$examePeriodico->id_depto], ['id' => $examePeriodico->id]);
                } else {
                    $this->db->insert('gestao_pessoal_exames_periodicos', $data[$examePeriodico->id_depto]);
                }
            } else {
                $this->db->delete('gestao_pessoal_exames_periodicos', ['id' => $examePeriodico->id]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_treinamentos()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT s.id_depto, 
                       s.id_empresa,
					   COUNT(s.id_curso) AS total_colaboradores,
                       '$mes' AS mes,
                       '$ano' AS ano
                FROM (SELECT a.id AS id_depto, a.id_empresa, c.id_curso
                      FROM empresa_departamentos a
                      LEFT JOIN usuarios b ON (b.id_depto = a.id OR b.depto = a.nome) AND b.tipo = 'funcionario'
                      LEFT JOIN ead_usuarios c ON c.id_usuario = b.id 
                          	    AND c.data_cadastro BETWEEN '$dataInicial' AND '$dataLimite'
                      WHERE a.id_empresa = '$empresa'
                      GROUP BY a.id, c.id_curso) s 
                GROUP BY s.id_depto";

        $rows = $this->db->query($sql)->result();

        $data = [];
        foreach ($rows as $row) {
            $data[$row->id_depto] = $row;
        }

        $treinamentos = $this->db
            ->select('a.id AS id_depto, b.id')
            ->join('gestao_pessoal_treinamentos b', "b.id_depto = a.id AND b.ano = '$ano' AND b.mes = '$mes'", 'left')
            ->where('a.id_empresa', $empresa)
            ->get('empresa_departamentos a')
            ->result();

        $this->db->trans_start();

        foreach ($treinamentos as $treinamento) {
            if (isset($data[$treinamento->id_depto])) {
                if ($treinamento->id) {
                    $this->db->update('gestao_pessoal_treinamentos', $data[$treinamento->id_depto], ['id' => $treinamento->id]);
                } else {
                    $this->db->insert('gestao_pessoal_treinamentos', $data[$treinamento->id_depto]);
                }
            } else {
                $this->db->delete('gestao_pessoal_treinamentos', ['id' => $treinamento->id]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_admissoes()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT s.id_depto, 
                       s.id_empresa,
                       COUNT(s.id_usuario) AS total_colaboradores,
                       '$mes' AS mes,
                       '$ano' AS ano
                FROM (SELECT a.id AS id_depto, a.id_empresa, b.id AS id_usuario
                      FROM empresa_departamentos a
                      LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                      WHERE b.id_empresa = '$empresa' AND 
                            b.tipo = 'funcionario' AND 
                            b.data_admissao BETWEEN '$dataInicial' AND '$dataLimite') s 
                GROUP BY s.id_depto";

        $rows = $this->db->query($sql)->result();

        $data = [];
        foreach ($rows as $row) {
            $data[$row->id_depto] = $row;
        }

        $admissoes = $this->db
            ->select('a.id AS id_depto, b.id')
            ->join('gestao_pessoal_admissoes b', "b.id_depto = a.id AND b.ano = '$ano' AND b.mes = '$mes'", 'left')
            ->where('a.id_empresa', $empresa)
            ->get('empresa_departamentos a')
            ->result();

        $this->db->trans_start();

        foreach ($admissoes as $admissao) {
            if (isset($data[$admissao->id_depto])) {
                if ($admissao->id) {
                    $this->db->update('gestao_pessoal_admissoes', $data[$admissao->id_depto], ['id' => $admissao->id]);
                } else {
                    $this->db->insert('gestao_pessoal_admissoes', $data[$admissao->id_depto]);
                }
            } else {
                $this->db->delete('gestao_pessoal_admissoes', ['id' => $admissao->id]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_demissoes()
    {
        $empresa = $this->session->userdata('empresa');
        $mes = $this->input->post('mes');
        $ano = $this->input->post('ano');

        $dataLimite = date('Y-m-t', mktime(0, 0, 0, intval($mes), 1, $ano));
        $dataInicial = date('Y-m-d', mktime(0, 0, 0, intval($mes), 1, $ano));

        $sql = "SELECT s.id_depto, 
                       s.id_empresa,
                       COUNT(s.id_usuario) AS total_colaboradores,
                       '$mes' AS mes,
                       '$ano' AS ano
                FROM (SELECT a.id AS id_depto, a.id_empresa, b.id AS id_usuario
                      FROM empresa_departamentos a
                      LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                      WHERE b.id_empresa = '$empresa' AND 
                            b.tipo = 'funcionario' AND b.status IN (4, 5) AND
                            b.data_demissao BETWEEN '$dataInicial' AND '$dataLimite'
                      UNION
                      SELECT a.id AS id_depto, a.id_empresa, c.id_usuario
                      FROM empresa_departamentos a
                      LEFT JOIN usuarios b ON b.id_depto = a.id or b.depto = a.nome
                      LEFT JOIN usuarios_demissoes c on c.id_usuario = b.id
                      WHERE b.id_empresa = '$empresa' 
                            AND c.data_demissao BETWEEN '$dataInicial' AND '$dataLimite') s 
                GROUP BY s.id_depto";

        $rows = $this->db->query($sql)->result();

        $data = [];
        foreach ($rows as $row) {
            $data[$row->id_depto] = $row;
        }

        $demissoes = $this->db
            ->select('a.id AS id_depto, b.id')
            ->join('gestao_pessoal_demissoes b', "b.id_depto = a.id AND b.ano = '$ano' AND b.mes = '$mes'", 'left')
            ->where('a.id_empresa', $empresa)
            ->get('empresa_departamentos a')
            ->result();

        $this->db->trans_start();

        foreach ($demissoes as $demissao) {
            if (isset($data[$demissao->id_depto])) {
                if ($demissao->id) {
                    $this->db->update('gestao_pessoal_demissoes', $data[$demissao->id_depto], ['id' => $demissao->id]);
                } else {
                    $this->db->insert('gestao_pessoal_demissoes', $data[$demissao->id_depto]);
                }
            } else {
                $this->db->delete('gestao_pessoal_demissoes', ['id' => $demissao->id]);
            }
        }

        $this->db->trans_complete();

        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function relatorio()
    {
        $this->ajax_relatorio();
    }

    //--------------------------------------------------------------------

    public function ajax_relatorio($pdf = false)
    {
        $data['foto'] = 'imagens/usuarios/' . $this->session->userdata('foto');
        $data['foto_descricao'] = 'imagens/usuarios/' . $this->session->userdata('foto_descricao');

        $_POST['busca'] = http_build_query($this->input->get());
        $_POST['length'] = -1;
        $_POST['draw'] = 0;

        $data['quadroColaboradores'] = $this->ajax_list_colaboradores(true);
        $data['requisicoesPessoal'] = $this->ajax_list_requisicoes(true);
        $data['turnover'] = $this->ajax_list_turnover(true);
        $data['afastamentos'] = $this->ajax_list_afastamentos(true);
        $data['faltasAtrasos'] = $this->ajax_list_faltas_atrasos(true);
        $data['periodoExperiencia'] = $this->ajax_list_periodo_experiencia(true);
        $data['examePeriodico'] = $this->ajax_list_exame_periodico(true);
        $data['treinamentos'] = $this->ajax_list_treinamentos(true);
        $data['admissoes'] = $this->ajax_list_admissoes(true);
        $data['demissoes'] = $this->ajax_list_demissoes(true);

        $data['ano'] = $this->input->get('ano');
        $data['is_pdf'] = $pdf;

        if ($pdf) {
            return $this->load->view('gestao_de_pessoal_relatorio', $data, true);
        }

        $this->load->view('gestao_de_pessoal_relatorio', $data);
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= '#table tbody tr td { font-weight: bold; text-align: center; } ';
        $stylesheet .= '.table_gestao { border: 1px solid #444; margin-bottom: 0px; } ';
        $stylesheet .= '.table_gestao thead th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';
        $stylesheet .= '.table_gestao tbody td { font-size: 10px; padding: 4px; vertical-align: top; border: 1px solid #444; } ';
        $stylesheet .= '.table_gestao tfoot th { font-size: 12px; padding: 4px; background-color: #f5f5f5; border: 1px solid #444; } ';

        $this->m_pdf->pdf->setTopMargin(38);
        $this->m_pdf->pdf->AddPage('L');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->ajax_relatorio(true));

        $ano = $this->input->get('ano');

        $this->m_pdf->pdf->Output("Consolidado de Gestão de Pessoas - $ano.pdf", 'D');
    }
}
