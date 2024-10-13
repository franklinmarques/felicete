<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_icom_news extends MY_Controller
{
    public function ajax_list()
    {
        $mes = $this->input->post('mes');

        $qb = $this->db
            ->select('data, mes, descricao, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($mes)) {
            $qb->where('mes', $mes);
        }
        $sql = $qb->get_compiled_select('icom_sp_news');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $meses = [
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

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $meses[$row->mes] ?? null,
                $row->descricao,
                '<button type="button" class="btn btn-info btn-sm" onclick="editIcomNew(\'' . $row->id . '\')" title="Editar New"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteIcomNew(\'' . $row->id . '\')" title="Excluir New"><i class="glyphicon glyphicon-trash"></i></button>
				 <button type="button" class="btn btn-info btn-sm" onclick="visualizarIcomNew(\'' . $row->id . '\')" title="Visualizar pdf">Visualizar</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_news_model', 'IcomSpNewsModel');

        $data = $this->IcomSpNewsModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpNewsModel->errors()]));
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

        $data = $this->entities->create('IcomSpNews', $this->input->post());

        $this->load->model('icom_sp_news_model', 'IcomSpNewsModel');

        $this->IcomSpNewsModel->setValidationLabel('data', 'Data');
        $this->IcomSpNewsModel->setValidationLabel('mes', 'Mês');
        $this->IcomSpNewsModel->setValidationLabel('ano', 'Ano');
        $this->IcomSpNewsModel->setValidationLabel('descricao', 'Descrição');
        $this->IcomSpNewsModel->setValidationLabel('arquivo', 'Arquivo');

        $this->IcomSpNewsModel->save($data) or exit(json_encode(['erro' => $this->IcomSpNewsModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_news_model', 'IcomSpNewsModel');

        $this->IcomSpNewsModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpNewsModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $this->load->model('icom_sp_news_model', 'IcomSpNewsModel');

        $data = $this->IcomSpNewsModel
            ->select('descricao, arquivo')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpNewsModel->errors()]));
        }

        echo json_encode($data);
    }
}
