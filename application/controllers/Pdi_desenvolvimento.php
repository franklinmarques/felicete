<?php

defined('BASEPATH') or exit('No direct script access allowed');

class PDI_desenvolvimento extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_usuario' => $this->uri->rsegment(3),
            'id_pdi' => $this->uri->rsegment(4, 0),
        ];

        $this->load->view('pdi_desenvolvimento', $data);
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $row = $this->db
            ->get_where('usuarios', ['id' => $this->uri->rsegment(3)])
            ->row();

        $data = [
            'id_usuario' => $row->id,
            'nome_usuario' => $row->nome,
            'funcao_usuario' => $row->funcao,
            'id_pdi' => $this->uri->rsegment(4, 0),
        ];

        $this->load->view('pdi_desenvolvimento', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idPdi = $this->input->post('id_pdi');

        $sql = $this->db
            ->select('competencia, descricao, expectativa, resultado')
            ->select('data_inicio, data_termino, status, id')
            ->where('id_pdi', $idPdi)
            ->get_compiled_select('pdi_desenvolvimento');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $status = [
            'A' => 'Atrasado',
            'E' => 'Em andamento',
            'F' => 'Finalizado',
            'C' => 'Cancelado',
        ];

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->competencia,
                $row->descricao,
                $row->expectativa,
                $row->resultado,
                dateFormat($row->data_inicio),
                dateFormat($row->data_termino),
                $status[$row->status] ?? 'Não iniciado',
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPdi(\'' . $row->id . '\')"><i class="fa fa-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePdi(\'' . $row->id . '\')"><i class="fa fa-trash"></i></button>',
                $row->status,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->get_where('pdi_desenvolvimento', ['id' => $id])
            ->row();

        $dataFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_inicio)));
        $data->data_inicio = $dataFormatada;

        $dataFimFormatada = date('d/m/Y', strtotime(str_replace('-', '/', $data->data_termino)));
        $data->data_termino = $dataFimFormatada;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();
        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $pdi = $this->db
            ->select('data_inicio, data_termino')
            ->get_where('pdi', ['id' => $data['id_pdi']])
            ->row();

        if ($data['data_inicio'] < $pdi->data_inicio) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de início deve ser igual ou maior que a data de início do PDI']));
        }
        if ($data['data_termino'] > $pdi->data_termino) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de término deve ser igual ou menor que a data de término do PDI']));
        }

        $status = (bool)$this->db->insert('pdi_desenvolvimento', $data);

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $data['data_inicio'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_inicio'])));
        $data['data_termino'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_termino'])));

        $pdi = $this->db
            ->select('data_inicio, data_termino')
            ->get_where('pdi', ['id' => $data['id_pdi']])
            ->row();

        if ($data['data_inicio'] < $pdi->data_inicio) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de início deve ser igual ou maior do que a data de início do PDI']));
        }
        if ($data['data_termino'] > $pdi->data_termino) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A data de término deve ser igual ou menor do que a data de término do PDI']));
        }

        $status = (bool)$this->db->update('pdi_desenvolvimento', $data, ['id' => $data['id']]);

        echo json_encode(['status' => $status]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = (bool)$this->db->delete('pdi_desenvolvimento', ['id' => $id]);

        echo json_encode(['status' => $status]);
    }
}
