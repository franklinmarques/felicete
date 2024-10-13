<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_consolidados extends MY_Controller
{
    public function index()
    {
        $data = $this->getFiltros();

        $this->load->view('requisicao_pessoal_consolidados', $data);
    }

    //--------------------------------------------------------------------

    public function atualizar_filtro()
    {
        $filtros = $this->getFiltros();

        $data['funcao'] = form_dropdown('', $filtros['cargosFuncoes'], '');

        echo json_encode($data);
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

        $sqlCargosFuncoes = "SELECT s.id_funcao, CONCAT_WS('/', s.cargo, s.funcao) AS cargo_funcao 
                             FROM ($sql) s 
                             WHERE (s.id_depto = '$idDepto' OR CHAR_LENGTH('$idDepto') = 0)
                             ORDER BY s.cargo ASC, s.funcao ASC";

        $deptos = $this->db->query($sqlDeptos)->result();

        $cargosFuncoes = $this->db->query($sqlCargosFuncoes)->result();

        return [
            'deptos' => ['' => 'Todos'] + array_column($deptos, 'depto', 'id_depto'),
            'cargosFuncoes' => ['' => 'Todos'] + array_column($cargosFuncoes, 'cargo_funcao', 'id_funcao'),
        ];
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);
        $ano = !empty($busca['ano']) ? $busca['ano'] : date('Y');

        $sql = "SELECT MONTHNAME(data_abertura) AS mes,
                       COUNT(data_abertura) AS aberto,
                       SUM(CASE WHEN data_abertura IS NOT NULL THEN numero_vagas END) AS vagas_aberto,
                       COUNT(data_fechamento) AS fechado,
                       SUM(CASE WHEN data_fechamento IS NOT NULL THEN numero_vagas END) AS vagas_fechado,
                       COUNT(data_suspensao) AS parcial,
                       SUM(CASE WHEN data_suspensao IS NOT NULL THEN numero_vagas END) AS vagas_parcial,
                       COUNT(data_cancelamento) AS suspenso
                FROM requisicoes_pessoal 
                WHERE id_empresa = '{$this->session->userdata('empresa')}' AND 
                      (id_depto = '{$busca['id_depto']}' OR CHAR_LENGTH('{$busca['id_depto']}') = 0) AND
                      (id_funcao = '{$busca['id_funcao']}' OR CHAR_LENGTH('{$busca['id_funcao']}') = 0) AND 
                      YEAR(data_abertura) = '$ano'";

        $total = $this->db->query($sql)->row_array();

        $sql .= ' GROUP BY MONTH(data_abertura) 
                 ORDER BY MONTH(data_abertura) ASC';

        $this->load->library('dataTables');

        $this->db->query("SET lc_time_names = 'pt_BR'");

        $output = $this->datatables->query($sql);

        unset($total['mes']);
        $output->total = array_values($total);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                ucfirst($row->mes),
                $row->aberto,
                $row->vagas_aberto,
                $row->fechado,
                $row->vagas_fechado,
                $row->parcial,
                $row->vagas_parcial,
                $row->suspenso,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function relatorio()
    {
        $this->load->view('requisicao_pessoal_relatorio_consolidado', $this->gerarRelatorio());
    }

    //--------------------------------------------------------------------

    private function gerarRelatorio(): array
    {
        $usuario = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row();

        $status = explode(',', $this->input->get('status'));
        $dataInicio = strToDate($this->input->get('data_inicio'));
        $dataTermino = strToDate($this->input->get('data_termino'));

        $qb = $this->db
            ->select(["DATE_FORMAT(MIN(data_abertura), '%d/%m/%Y') AS data_inicio"], false)
            ->select(["DATE_FORMAT(MAX(data_abertura), '%d/%m/%Y') AS data_termino"], false)
            ->select('SUM(numero_vagas) AS numero_vagas', false)
            ->select('COUNT(id) AS total_requisicoes', false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($status) {
            $qb->where_in('status', $status);
        }
        if ($dataTermino) {
            $qb->where('data_abertura <=', $dataTermino);
        }
        $requisicaoPessoal = $qb
            ->get('requisicoes_pessoal')
            ->row();

        $listaStatus = [
            'A,G,P,R' => 'Aguardando aprovação + Ativas + Fechadas parcialmente + Pendências na RP',
            'A' => 'Ativas',
            'S' => 'Suspensas',
            'C' => 'Canceladas',
            'G' => 'Aguardando aprovação',
            'F' => 'Fechadas',
            'P' => 'Fechadas parcialmente',
            'R' => 'Pendências na RP',
            'D' => 'Deletadas',
        ];

        $data = [
            'foto' => 'imagens/usuarios/' . $usuario->foto,
            'foto_descricao' => 'imagens/usuarios/' . $usuario->foto_descricao,
            'status' => $listaStatus[$this->input->get('status')] ?? 'Todos',
            'data_inicio' => dateFormat($dataInicio) ?: $requisicaoPessoal->data_inicio,
            'data_termino' => dateFormat($dataTermino) ?: $requisicaoPessoal->data_termino,
            'total_vagas' => $requisicaoPessoal->numero_vagas ?? 0,
            'total_requisicoes' => $requisicaoPessoal->total_requisicoes ?? 0,
            'query_string' => http_build_query($this->input->get()),
        ];

        $qb = $this->db
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where("(b.status != 'E' OR b.status IS NULL)", null, false);
        if ($status) {
            $qb->where_in('a.status', $status);
        }
        if ($dataInicio) {
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if ($dataInicio) {
            $qb->where('a.data_abertura >=', $dataInicio);
        }
        if ($dataTermino) {
            $qb->where('a.data_abertura <=', $dataTermino);
        }
        $subQuery = $qb->get_compiled_select('requisicoes_pessoal a');

        $data['qtdeCandidatosTrabalhados'] = $this->db
            ->query($subQuery)
            ->num_rows();

        $data['qtdeCandidatosEntrevistadosRh'] = $this->db
            ->query($subQuery . ' AND b.resultado_selecao IS NOT NULL')
            ->num_rows();

        $data['qtdeCandidatosAprovadosRh'] = $this->db
            ->query($subQuery . " AND b.resultado_selecao = 'X'")
            ->num_rows();

        $data['qtdeCandidatosEntrevistadosRequisitante'] = $this->db
            ->query($subQuery . ' AND b.resultado_requisitante IS NOT NULL')
            ->num_rows();

        $data['qtdeCandidatosAprovadosRequisitante'] = $this->db
            ->query($subQuery . " AND b.resultado_requisitante IN ('C', 'X')")
            ->num_rows();

        $data['qtdeCandidatosAntecedentesCriminais'] = $this->db
            ->query($subQuery . ' AND b.antecedentes_criminais = 1')
            ->num_rows();

        $data['qtdeCandidatosRestricoesFinanceiras'] = $this->db
            ->query($subQuery . ' AND b.restricoes_financeiras = 1')
            ->num_rows();

        $data['qtdeCandidatosAptosExameMedico'] = $this->db
            ->query($subQuery . ' AND b.resultado_exame_admissional = 1')
            ->num_rows();

        $data['qtdeCandidatosContratados'] = $this->db
            ->query($subQuery . ' AND b.aprovado = 1')
            ->num_rows();

        return $data;
    }

    //--------------------------------------------------------------------

    public function pdf()
    {
        $this->load->library('m_pdf');

        $stylesheet = '#table thead tr th { border-top: 4px solid #ddd; padding-top: 8px; } ';
        $stylesheet .= 'table.consolidado {  border: 1px solid #333; margin-bottom: 0px; } ';
        $stylesheet .= 'table.consolidado tbody tr td { font-size: 13px; padding: 4px; vertical-align: top; border: 1px solid #333;  } ';

        $this->m_pdf->pdf->setTopMargin(50);
        $this->m_pdf->pdf->AddPage('P');
        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->load->view('requisicao_pessoal_pdf_consolidado', $this->gerarRelatorio(), true));

        $nome = 'Relatório Consolidado de Requisições de Pessoal';

        $this->m_pdf->pdf->Output($nome . '.pdf', 'D');
    }
}
