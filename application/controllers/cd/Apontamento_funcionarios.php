<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Apontamento_funcionarios extends MY_Controller
{
    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $alocados = $this->db
            ->select('IFNULL(a.municipio, b.municipio) AS municipio, a.escola', false)
            ->select("(CASE a.turno WHEN 'M' THEN 1 WHEN 'T' THEN 2 WHEN 'N' THEN 3 ELSE 0 END) AS num_turno", false)
            ->select("CASE a.remanejado WHEN 0 THEN 'A contratar' WHEN 1 THEN 'Remanejado' WHEN 2 THEN 'Alocar cuidador' ELSE a.cuidador END AS cuidador", false)
            ->select('a.id, a.id_vinculado AS id_cuidador, a.remanejado, a.turno', false)
            ->join('cd_alocacoes b', 'b.id = a.id_alocacao')
            ->join('cd_diretorias c', 'c.nome = b.diretoria')
            ->join('usuarios d', 'd.nome = b.supervisor')
            ->join('usuarios e', 'e.nome = a.cuidador', 'left')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.depto', $busca['depto'])
            ->where('c.id', $busca['diretoria'])
            ->where('d.id', $busca['supervisor'])
            ->where('YEAR(b.data)', $busca['ano'])
            ->where('MONTH(b.data)', $busca['mes'])
            ->group_by(['a.escola', 'a.turno', 'a.cuidador', 'a.id'])
            ->order_by('a.cuidador', 'asc')
            ->get('cd_alocados a');

        $this->load->library('dataTables');
        $output = $this->datatables->generate($alocados);

        $this->load->library('Calendar');
        $diasSemana = $this->calendar->get_day_names('long');
        $semana = [];
        for ($i = 1; $i <= 7; $i++) {
            $semana[$i] = $diasSemana[date('w', mktime(0, 0, 0, $busca['mes'], $i, $busca['ano']))];
        }

        $output->calendar = [
            'mes' => $busca['mes'],
            'ano' => $busca['ano'],
            'mes_ano' => $this->calendar->get_month_name($busca['mes']) . ' ' . $busca['ano'],
            'qtde_dias' => date('t', mktime(0, 0, 0, $busca['mes'], 1, $busca['ano'])),
            'semana' => $semana,
        ];

        $eventos = $this->db
            ->select(['a.id, a.id_cuidador_sub, a.qtde_dias'], false)
            ->select(["DATE_FORMAT(a.apontamento_asc, '%H:%i') AS apontamento_asc"], false)
            ->select(["DATE_FORMAT(a.apontamento_desc, '%H:%i') AS apontamento_desc"], false)
            ->select('a.saldo, a.observacoes, a.status, b.nome')
            ->select(["a.id_alocado, DATE_FORMAT(a.data, '%d') AS dia"], false)
            ->join('usuarios b', 'b.id = a.id_cuidador_sub', 'left')
            ->where("(a.status = 'FE' OR a.data <= NOW())", null, false)
            ->where_in('a.id_alocado', $alocados->result() ? array_column($alocados->result(), 'id') : [0])
            ->get('cd_apontamentos a')
            ->result();

        $apontamento = [];

        foreach ($eventos as $evento) {
            $apontamento[$evento->id_alocado][intval($evento->dia)] = [
                $evento->id . '',
                $evento->id_cuidador_sub . '',
                $evento->qtde_dias . '',
                $evento->apontamento_asc . '',
                $evento->apontamento_desc . '',
                $evento->saldo . '',
                $evento->observacoes . '',
                $evento->status . '',
                $evento->nome . '',
            ];
        }

        $data = [];

        $diaSolicitado = strtotime($busca['ano'] . '-' . $busca['mes'] . '-' . date('t'));

        $diaLimite = $diaSolicitado < strtotime(date('Y-m-t')) ? date('t', strtotime($diaSolicitado)) : date('t');

        foreach ($output->data as $row) {
            $rowData = [
                $row->id,
                $row->municipio,
                $row->escola,
                $row->cuidador,
                $row->id_cuidador,
                $row->turno,
            ];

            for ($i = 1; $i <= 31; $i++) {
                if ($i > $diaLimite) {
                    $rowData[] = null;
                    continue;
                }
                $rowData[] = $apontamento[$row->id][$i] ?? [''];
            }

            $data[] = $rowData;
        }

        $output->data = $data;

        echo json_encode($output);
    }
}
