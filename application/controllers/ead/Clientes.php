<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Clientes extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $this->load->view('ead/clientes', $data);
    }

    //--------------------------------------------------------------------

    public function editar_perfil()
    {
        $data = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id', $this->session->userdata('id'))
            ->get('ead_clientes')
            ->row();

        unset($data->senha);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $clienteSelecionado = $this->input->post('cliente');

        $qb = $this->db
            ->select('nome, cliente, id')
            ->select("(CASE STATUS WHEN 1 THEN 'Ativo' WHEN 0 THEN 'Inativo' END) AS status", false)
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($clienteSelecionado) {
            $qb->where('cliente', $clienteSelecionado);
        }
        $query = $qb->get('ead_clientes');

        $config = [
            'search' => ['nome', 'cliente'],
            'order' => ['nome', 'cliente', 'status'],
        ];

        $this->load->library('dataTables', $config);
        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->cliente,
                $row->status,
                '<button class="btn btn-sm btn-info" onclick="editCliente(\'' . $row->id . '\')" title="Editar cliente"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCliente(\'' . $row->id . '\')" title="Excluir cliente"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('ead/clientes_treinamentos/gerenciar/' . $row->id) . '" title="Gerenciar treinamentos do cliente ">Treinamentos</a>',
            ];
        }

        $output->data = $data;

        $rowsClientes = $this->db
            ->distinct('cliente')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('cliente', 'asc')
            ->get('ead_clientes')
            ->result();

        $clientes = ['' => 'Todos'] + array_column($rowsClientes, 'cliente', 'cliente');

        $output->clientes = form_dropdown('busca_cliente', $clientes, $clienteSelecionado, 'class="form-control input-sm" aria-controls="table" onchange="reload_table();"');

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('ead_cliente_model', 'EadClienteModel');

        $data = $this->EadClienteModel
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => 'Cliente não encontrado ou excluído recentemente']));
        }

        unset($data->senha, $data->token);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->salvar();
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->salvar();
    }

    //--------------------------------------------------------------------

    public function salvar_perfil()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EadCliente', $this->input->post());

        $this->load->model('ead_cliente_model', 'EadClienteModel');

        if (strlen($data->senha) == 0 and strlen($data->confirmar_senha) == 0) {
            unset($data->senha);
        } else {
            $this->EadClienteModel->setValidationRule('confirmar_senha', 'required|matches[senha]');
        }

        $this->EadClienteModel->setValidationLabel('cliente', 'Cliente');
        $this->EadClienteModel->setValidationLabel('nome', 'Usuário');
        $this->EadClienteModel->setValidationLabel('email', 'E-mail');
        $this->EadClienteModel->setValidationLabel('senha', 'Senha');
        $this->EadClienteModel->setValidationLabel('confirmar_senha', 'Confirmar Senha');
        $this->EadClienteModel->setValidationLabel('foto', 'Foto');

        $this->EadClienteModel->validate($data) or exit(json_encode(['erro' => $this->EadClienteModel->errors()]));

        unset($data->confirmar_senha);

        $this->EadClienteModel->skipValidation();

        $this->EadClienteModel->save($data) or exit(json_encode(['erro' => $this->EadClienteModel->errors()]));

        echo json_encode([
            'status' => 1,
            'aviso' => 'Meu perfil foi editado com sucesso!',
            'pagina' => site_url('ead/treinamento_cliente'),
        ]);
    }

    //--------------------------------------------------------------------

    public function salvar()
    {
        $this->load->library('entities');

        $data = $this->entities->create('EadCliente', $this->input->post());

        $this->load->model('ead_cliente_model', 'EadClienteModel');

        if (strlen($data->senha) == 0 and strlen($data->confirmar_senha) == 0) {
            unset($data->senha);
        } else {
            $this->EadClienteModel->setValidationRule('confirmar_senha', 'required|matches[senha]');
        }

        $this->EadClienteModel->setValidationLabel('status', 'Status');
        $this->EadClienteModel->setValidationLabel('cliente', 'Cliente');
        $this->EadClienteModel->setValidationLabel('nome', 'Usuário');
        $this->EadClienteModel->setValidationLabel('email', 'E-mail');
        $this->EadClienteModel->setValidationLabel('senha', 'Senha');
        $this->EadClienteModel->setValidationLabel('confirmar_senha', 'Confirmar Senha');
        $this->EadClienteModel->setValidationLabel('foto', 'Foto');

        $this->EadClienteModel->validate($data) or exit(json_encode(['erro' => $this->EadClienteModel->errors()]));

        unset($data->confirmar_senha);

        $this->EadClienteModel->skipValidation();

        $this->EadClienteModel->save($data) or exit(json_encode(['erro' => $this->EadClienteModel->errors()]));

        $this->session->set_userdata('nome', $data->nome);
        $this->session->set_userdata('email', $data->email);
        if (isset($data->foto)) {
            $this->session->set_userdata('foto', $data->foto);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('ead_cliente_model', 'EadClienteModel');

        $this->EadClienteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->EadClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
