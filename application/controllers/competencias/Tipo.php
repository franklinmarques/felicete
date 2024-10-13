<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Tipo extends MY_Controller
{
    public function index(string $id = null, string $tipo = null)
    {
        $cargo = $this->db
            ->select("id AS id_cargo, CONCAT_WS('/', cargo, funcao) AS cargo_funcao", false)
            ->get_where('cargos', ['id' => $id])
            ->row_array();

        $variaveis['options_cargos'] = $cargo;
        $variaveis['id_cargo'] = $cargo['id_cargo'];
        $variaveis['tipo'] = $tipo;
        $variaveis['nome_tipo'] = $tipo === 'T' ? 'técnica' : ($tipo === 'C' ? 'comportamental' : '');
        $variaveis['ncf'] = $tipo === 'T' ? 'NCTf' : ($tipo === 'C' ? 'NCCf' : 'NCf');

        $qb = $this->db;
        if ($tipo) {
            $qb->where('tipo', $tipo);
        }
        $variaveis['competencias_sugestao'] = $qb
            ->get('competencias_modelos')
            ->result();

        $this->load->view('competencias/tipo', $variaveis);
    }

    //--------------------------------------------------------------------

    public function tecnica(string $id = null)
    {
        $this->index($id, 'T');
    }

    //--------------------------------------------------------------------

    public function comportamental(string $id = null)
    {
        $this->index($id, 'C');
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null, string $tipo = null)
    {
        $sql = "SELECT a.nome, 
                       a.tipo_competencia,
                       a.peso,                              
                       SUM(b.peso / 100 * b.atitude / 100 * b.nivel) AS rowdt,
                       SUM(b.peso / 100 * b.atitude / 100 * b.nivel) * a.peso / 100 AS rowdt2,
                       a.id
                FROM cargos_competencias a 
                LEFT JOIN cargos_dimensoes b ON 
                          b.cargo_competencia = a.id
                WHERE a.id_cargo = '$id'";
        if ($tipo) {
            $sql .= " AND a.tipo_competencia = '$tipo'";
        }
        $sql .= ' GROUP BY a.id';

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->tipo_competencia === 'T') {
                $url = 'competencias/dimensao/tecnica/' . $row->id;
                $tipoCompetencia = 'Técnica';
            } elseif ($row->tipo_competencia === 'C') {
                $url = 'competencias/dimensao/comportamental/' . $row->id;
                $tipoCompetencia = 'Comportamental';
            } else {
                $url = 'competencias/dimensao/index/' . $row->id;
                $tipoCompetencia = '';
            }
            $data[] = [
                $row->nome,
                $tipoCompetencia,
                str_replace('.', ',', round($row->peso, 3)),
                str_replace('.', ',', round($row->rowdt, 3)),
                str_replace('.', ',', round($row->rowdt2, 3)),
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editCompetencias(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteCompetencias(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url($url) . '" title="Comportamento/dimensão">Comportamentos/dimensão</a>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->get_where('cargos_competencias', ['id' => $this->input->post('id')])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        $row = $this->db
            ->select('id')
            ->where('nome', $data['nome'])
            ->get_where('competencias_modelos')
            ->row();

        if ($row) {
            $data['id_modelo'] = $row->id;
        } else {
            $data['id_modelo'] = null;
        }
        $this->db->insert('cargos_competencias', $data);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        $row = $this->db
            ->select('id')
            ->where('nome', $data['nome'])
            ->get_where('competencias_modelos')
            ->row();

        if ($row) {
            $data['id_modelo'] = $row->id;
        } else {
            $data['id_modelo'] = null;
        }
        $this->db->update('cargos_competencias', $data, ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->db->delete('cargos_competencias', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => true]);
    }
}
