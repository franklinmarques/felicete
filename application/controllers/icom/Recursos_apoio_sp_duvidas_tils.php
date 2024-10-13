<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_duvidas_tils extends MY_Controller
{
    public function ajax_list()
    {
        $pergunta = $this->input->post('pergunta');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('data, titulo, pergunta, resposta, palavras_chave, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($pergunta)) {
            $qb->where('pergunta', $pergunta);
        }
        if (!empty($palavraChave)) {
            $qb->like('palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_duvidas_tils');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $row->pergunta,
                $row->resposta,
                $row->palavras_chave,
                '<button type="button" class="btn btn-info btn-sm" onclick="editDuvidaTil(\'' . $row->id . '\')" title="Editar duvida TIL"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteDuvidaTil(\'' . $row->id . '\')" title="Excluir duvida TIL"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('titulo', 'asc')
            ->get('icom_sp_lembretes')
            ->result_array();

        $perguntas = ['' => 'Todos'] + array_column($rows, 'pergunta', 'pergunta');
        $output->perguntas = form_dropdown('', $perguntas, $pergunta);

        $rows = $this->db
            ->select('palavras_chave')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('palavras_chave IS NOT NULL')
            ->order_by('palavras_chave', 'asc')
            ->get('icom_sp_lembretes')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_duvida_til_model', 'IcomSpDuvidaTilModel');

        $data = $this->IcomSpDuvidaTilModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpDuvidaTilModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpDuvidaTil', $this->input->post());

        $this->load->model('icom_sp_duvida_til_model', 'IcomSpDuvidaTilModel');

        $this->IcomSpDuvidaTilModel->setValidationLabel('data', 'Data');
        $this->IcomSpDuvidaTilModel->setValidationLabel('titulo', 'Título');
        $this->IcomSpDuvidaTilModel->setValidationLabel('pergunta', 'Pergunta');
        $this->IcomSpDuvidaTilModel->setValidationLabel('resposta', 'Resposta');
        $this->IcomSpDuvidaTilModel->setValidationLabel('palavras_chave', 'Palavras-Chave');

        $this->IcomSpDuvidaTilModel->save($data) or exit(json_encode(['erro' => $this->IcomSpDuvidaTilModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_duvida_til_model', 'IcomSpDuvidaTilModel');

        $this->IcomSpDuvidaTilModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpDuvidaTilModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
