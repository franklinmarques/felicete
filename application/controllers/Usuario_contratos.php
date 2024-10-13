<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usuario_contratos extends MY_Controller
{
    public function ajax_list()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select('a.id, a.contrato, a.data_assinatura')
            ->select(["DATE_FORMAT(a.data_assinatura, '%d/%m/%Y') AS data_assinatura_de"], false)
            ->join('usuarios b', 'b.id = a.id_usuario');
        if ($this->session->userdata('tipo') == 'empresa') {
            $qb->where('b.id_empresa', $this->session->userdata('empresa'));
            if ($post['id_usuario']) {
                $qb->where('a.id_usuario', $post['id_usuario']);
            }
        } else {
            $qb->where('a.id_usuario', $this->session->userdata('id'));
        }
        $query = $qb->get('usuarios_contratos a');

        $config = ['search' => ['contrato']];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->contrato,
                $row->data_assinatura_de,
                '<button class="btn btn-sm btn-info" onclick="editContrato(\'' . $row->id . '\')" title="Editar contrato"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteContrato(\'' . $row->id . '\')" title="Excluir contrato"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('usuario_contrato_model', 'UsuarioContratoModel');

        $data = $this->UsuarioContratoModel->findOne($this->input->get_post('id'));

        if (empty($data)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Contrato não encontrado']));
        }

        if ($data->data_assinatura) {
            $data->data_assinatura = date('d/m/Y', strtotime($data->data_assinatura));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioContrato', $this->input->post());

        $this->load->model('usuario_contrato_model', 'UsuarioContratoModel');

        $this->UsuarioContratoModel->insert($data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioContratoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->library('entities');

        $data = $this->entities->create('UsuarioContrato', $this->input->post());

        $this->load->model('usuario_contrato_model', 'UsuarioContratoModel');

        $this->UsuarioContratoModel->update($data->id, $data) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioContratoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('usuario_contrato_model', 'UsuarioContratoModel');

        $this->UsuarioContratoModel->delete($this->input->post('id')) or exit(json_encode(['retorno' => 0, 'aviso' => $this->UsuarioContratoModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
