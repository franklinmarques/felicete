<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Dimensao extends MY_Controller
{
    public function index(string $tipo = null)
    {
        $sql = "SELECT a.id as id_cargo, 
                       CONCAT_WS('/', a.cargo, a.funcao) as nome_cargo, 
                       b.id as cargo_competencia, 
                       b.nome as nome_competencia
		FROM cargos_competencias b
		INNER JOIN cargos a ON a.id = b.id_cargo 
		WHERE b.id = {$this->uri->rsegment(3, 0)}";
        $competencia = $this->db->query($sql)->row();

        $variaveis['options_cargos'] = [
            'id_cargo' => $competencia->id_cargo,
            'nome_cargo' => $competencia->nome_cargo,
            'cargo_competencia' => $competencia->cargo_competencia,
            'nome_competencia' => $competencia->nome_competencia,
            'tipo' => $tipo,
        ];

        $qb = $this->db
            ->select('a.id, a.nome')
            ->join('competencias_modelos b', 'b.id = a.id_modelo');
        if ($tipo) {
            $qb->where('b.tipo', $tipo);
        }
        $variaveis['sugestoes'] = $qb
            ->get('competencias_dimensoes a')
            ->result();

        $this->load->view('competencias/dimensao', $variaveis);
    }

    //--------------------------------------------------------------------

    public function tecnica()
    {
        $this->index('T');
    }

    //--------------------------------------------------------------------

    public function comportamental()
    {
        $this->index('C');
    }

    //--------------------------------------------------------------------

    public function ajax_list($id)
    {
        $sql = "SELECT a.nome, 
                       a.peso, 
                       a.nivel, 
                       a.atitude, 
                       round((((CAST(a.peso AS DECIMAL) / 100) * a.nivel) * (a.atitude / 100)), 3) AS indice ,
                       a.id
                FROM cargos_dimensoes a 
                WHERE a.cargo_competencia = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                str_replace('.', ',', round($row->peso, 3)),
                intval($row->nivel),
                intval($row->atitude),
                str_replace('.', ',', round($row->indice, 3)),
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editDimensao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteDimensao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $id = $this->input->post('id');
        $data = $this->db->get_where('cargos_dimensoes', ['id' => $id])->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        $row = $this->db
            ->select('id')
            ->where('nome', $data['nome'])
            ->get_where('competencias_dimensoes')
            ->row();

        if ($row) {
            $data['id_dimensao'] = $row->id;
        } else {
            $data['id_dimensao'] = null;
        }
        $this->db->insert('cargos_dimensoes', $data);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();

        $row = $this->db
            ->select('id')
            ->where('nome', $data['nome'])
            ->get_where('competencias_dimensoes')
            ->row();

        if ($row) {
            $data['id_dimensao'] = $row->id;
        } else {
            $data['id_dimensao'] = null;
        }
        $this->db->update('cargos_dimensoes', $data, ['id' => $data['id']]);

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->db->delete('cargos_dimensoes', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => true]);
    }
}
