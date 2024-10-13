<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Fornecedores_prestadores extends MY_Controller
{
    public function index()
    {
        $this->load->model('facility_fornecedor_prestador_model', 'FacilityFornecedorPrestadorModel');
        $vinculos = ['' => 'selecione...'] + $this->FacilityFornecedorPrestadorModel::VINCULOS;
        $data = [
            'idEmpresa' => $this->session->userdata('empresa'),
            'status' => ['' => 'Todos'] + $this->FacilityFornecedorPrestadorModel::STATUS,
            'tipos' => ['' => 'Todos'] + $this->FacilityFornecedorPrestadorModel::TIPOS,
            'subtipos' => $this->getSubtipos(),
            'vinculos' => $vinculos,
        ];
        $this->load->view('facilities/fornecedores_prestadores', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $post = $this->input->post();

        $qb = $this->db
            ->select('nome, tipo, id_subtipo, vinculo, pessoa_contato, telefone, email, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (strlen($post['tipo'])) {
            $qb->where('tipo', $post['tipo']);
        }
        if (strlen($post['subtipo'])) {
            $qb->where('id_subtipo', $post['subtipo']);
        }
        if (strlen($post['status'])) {
            $qb->where('status', $post['status']);
        }
        $sql = $qb
            ->get_compiled_select('facilities_fornecedores_prestadores');

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $this->load->model('facility_fornecedor_prestador_model', 'FacilityFornecedorPrestadorModel');

        $data = [];
        $tipos = ['' => 'Todos'] + $this->FacilityFornecedorPrestadorModel::TIPOS;
        $tipos[''] = 'Todos';

        $qb = $this->db->select('a.id, a.nome')
            ->join('facilities_fornecedores_prestadores b', 'b.id_subtipo = a.id');
        if (strlen($post['tipo'])) {
            $qb->where('b.tipo', $post['tipo']);
        }
        if (strlen($post['status'])) {
            $qb->where('b.status', $post['status']);
        }
        $subtipos = $qb
            ->group_by('a.id')
            ->order_by('a.nome', 'asc')
            ->get('facilities_subtipos_fornecedores a')
            ->result_array();

        $subtipos = ['' => 'Todos'] + array_column($subtipos, 'nome', 'id');

        $vinculos = $this->FacilityFornecedorPrestadorModel::VINCULOS;

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $tipos[$row->tipo] ?? null,
                $subtipos[$row->id_subtipo] ?? null,
                $vinculos[$row->vinculo] ?? null,
                $row->pessoa_contato,
                $row->telefone,
                $row->email,
                '<button class="btn btn-sm btn-info" onclick="editFornecedorPrestador(\'' . $row->id . '\')" title="Editar fornecedor(a)/prestador(a)"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteFornecedorPrestador(\'' . $row->id . '\')" title="Excluir fornecedor(a)/prestador(a)"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->subtipo = form_dropdown('busca_subtipo', $subtipos, $post['subtipo'], 'class="form-control input-sm" aria-controls="table" style="width: 250px;"  onchange="reloadTable()"');
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    private function getSubtipos(): array
    {
        $subtipos = $this->db
            ->order_by('IF(id = 0, nome, NULL) ASC')
            ->order_by('IF(id > 0, nome, NULL) ASC')
            ->get('facilities_subtipos_fornecedores')
            ->result_array();

        return ['' => 'selecione...'] + array_column($subtipos, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('facility_fornecedor_prestador_model', 'FacilityFornecedorPrestadorModel');
        $data = $this->FacilityFornecedorPrestadorModel->findOne($this->input->post('id'));
        if (empty($data)) {
            exit(json_encode(['erro' => $this->FacilityFornecedorPrestadorModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');
        $data = $this->entities->create('FacilityFornecedorPrestador', $this->input->post());

        $this->load->model('facility_fornecedor_prestador_model', 'FacilityFornecedorPrestadorModel');

        $this->FacilityFornecedorPrestadorModel->setValidationLabel('nome', 'Nome');
        $this->FacilityFornecedorPrestadorModel->setValidationLabel('tipo', 'Tipo');
        $this->FacilityFornecedorPrestadorModel->setValidationLabel('id_subtipo', 'Subtipo');
        $this->FacilityFornecedorPrestadorModel->setValidationLabel('vinculo', 'Vínculo');
        $this->FacilityFornecedorPrestadorModel->setValidationLabel('pessoa_contato', 'Contato');
        $this->FacilityFornecedorPrestadorModel->setValidationLabel('telefone', 'Telefone');
        $this->FacilityFornecedorPrestadorModel->setValidationLabel('email', 'E-mail');

        $this->FacilityFornecedorPrestadorModel->save($data) or exit(json_encode(['erro' => $this->FacilityFornecedorPrestadorModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('facility_fornecedor_prestador_model', 'FacilityFornecedorPrestadorModel');
        $this->FacilityFornecedorPrestadorModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->FacilityFornecedorPrestadorModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
