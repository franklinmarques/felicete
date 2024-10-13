<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_itens extends MY_Controller
{
    public function ajax_list_revezamentos()
    {
        echo $this->ajaxList('revezamento');
    }

    //--------------------------------------------------------------------

    public function ajax_list_escalas()
    {
        echo $this->ajaxList('escala');
    }

    //--------------------------------------------------------------------

    public function ajax_list_pausas()
    {
        echo $this->ajaxList('pausa');
    }

    //--------------------------------------------------------------------

    public function ajax_list_manuais()
    {
        echo $this->ajaxList('manual');
    }

    //--------------------------------------------------------------------

    public function ajax_list_escalonamentos()
    {
        echo $this->ajaxList('escalonamento');
    }

    //--------------------------------------------------------------------

    private function ajaxList(string $tipo = '')
    {
        $mes = $this->input->post('mes');
        $privado = $this->input->post('privado');

        $qb = $this->db
            ->select('data, versao, mes, descricao, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('tipo', $tipo);
        if (!empty($mes)) {
            $qb->where('mes', $mes);
        }
        if (strlen($privado) > 0) {
            $qb->where('privado', $privado);
        }
        $sql = $qb->get_compiled_select('icom_sp_itens');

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
                $row->versao,
                $meses[$row->mes] ?? null,
                $row->descricao,
                '<button type="button" class="btn btn-info btn-sm" onclick="editItem(\'' . $row->id . '\')" title="Editar item de ' . $tipo . '"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteItem(\'' . $row->id . '\')" title="Excluir item de ' . $tipo . '"><i class="glyphicon glyphicon-trash"></i></button>
				 <button type="button" class="btn btn-info btn-sm" onclick="visualizarItem(\'' . $row->id . '\')" title="Visualizar pdf">Visualizar</button>',
            ];
        }

        $output->data = $data;

        return json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');

        $data = $this->IcomSpItemModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpItemModel->errors()]));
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

        $data = $this->entities->create('IcomSpItem', $this->input->post());

        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');

        $this->IcomSpItemModel->setValidationLabel('data', 'Data');
        $this->IcomSpItemModel->setValidationLabel('tipo', 'Tipo');
        $this->IcomSpItemModel->setValidationLabel('versao', 'Versão');
        $this->IcomSpItemModel->setValidationLabel('mes', 'Mês');
        $this->IcomSpItemModel->setValidationLabel('ano', 'Ano');
        $this->IcomSpItemModel->setValidationLabel('descricao', 'Descrição');
        $this->IcomSpItemModel->setValidationLabel('arquivo', 'Arquivo');

        $this->IcomSpItemModel->save($data) or exit(json_encode(['erro' => $this->IcomSpItemModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');

        $this->IcomSpItemModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpItemModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function visualizar()
    {
        $this->load->model('icom_sp_item_model', 'IcomSpItemModel');

        $data = $this->IcomSpItemModel
            ->select('descricao, arquivo')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpItemModel->errors()]));
        }

        echo json_encode($data);
    }
}
