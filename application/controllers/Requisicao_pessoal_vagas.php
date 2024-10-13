<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Requisicao_pessoal_vagas extends MY_Controller
{
    public function index()
    {
        $this->load->view('requisicao_pessoal_vagas');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        parse_str($this->input->post('busca'), $busca);

        $qb = $this->db
            ->select(["CONCAT(c.nome, '/', d.nome) AS cargo_funcao, COUNT(IF(a.status IN ('A', 'G', 'P'), 1, NULL)) AS qtde_vagas"], false)
            ->select(['IFNULL(e.nome, a.requisitante_interno) AS requisitante'], false)
            ->select('a.data_abertura, a.previsao_inicio, COUNT(b.id) AS total_aprovados', false)
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->select(["DATE_FORMAT(a.previsao_inicio, '%d/%m/%Y') AS previsao_inicio_de"], false)
            ->join('requisicoes_pessoal_candidatos b', 'b.id_requisicao = a.id AND b.aprovado = 1', 'left')
            ->join('empresa_cargos c', 'c.id = a.id_cargo', 'left')
            ->join('empresa_funcoes d', 'd.id = a.id_funcao', 'left')
            ->join('usuarios e', 'e.id = a.requisitante_interno', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($busca['status']) {
            $qb->where('a.status', $busca['status']);
        }
        if ($busca['data_inicio']) {
            $qb->where("DATE_FORMAT(a.data_abertura, '%d/%m/%Y') =", $busca['data_inicio']);
        }
        if ($busca['data_termino']) {
            $qb->where("DATE_FORMAT(a.data_fechamento, '%d/%m/%Y') =", $busca['data_termino']);
        }
        $query = $qb
            ->group_by('a.requisitante_interno')
            ->get('requisicoes_pessoal a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->cargo_funcao,
                $row->qtde_vagas,
                $row->requisitante,
                $row->data_abertura_de,
                $row->previsao_inicio_de,
                $row->total_aprovados,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }
}
