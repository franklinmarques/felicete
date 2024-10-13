<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_sites_busca extends MY_Controller
{
    public function ajax_list()
    {
        $sql = $this->db
            ->select('nome, link_acesso, observacoes, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get_compiled_select('icom_sp_sites_busca');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<a href="' . $row->link_acesso . '" target="_blank">' . $row->link_acesso . '</a>',
                $row->observacoes,
                '<button type="button" class="btn btn-info btn-sm" onclick="editSiteBusca(\'' . $row->id . '\')" title="Editar site de busca"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteSiteBusca(\'' . $row->id . '\')" title="Excluir site de busca"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_site_busca_model', 'IcomSpSiteBuscaModel');

        $data = $this->IcomSpSiteBuscaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpSiteBuscaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpSiteBusca', $this->input->post());

        $this->load->model('icom_sp_site_busca_model', 'IcomSpSiteBuscaModel');

        $this->IcomSpSiteBuscaModel->setValidationLabel('nome', 'Site de Busca');
        $this->IcomSpSiteBuscaModel->setValidationLabel('link_acesso', 'Link de Acesso');
        $this->IcomSpSiteBuscaModel->setValidationLabel('observacoes', 'Observações');

        $this->IcomSpSiteBuscaModel->save($data) or exit(json_encode(['erro' => $this->IcomSpSiteBuscaModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_site_busca_model', 'IcomSpSiteBuscaModel');

        $this->IcomSpSiteBuscaModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpSiteBuscaModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
