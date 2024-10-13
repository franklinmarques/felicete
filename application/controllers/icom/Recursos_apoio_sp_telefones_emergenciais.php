<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_telefones_emergenciais extends MY_Controller
{
    public function ajax_list()
    {
        $idEstado = $this->input->post('id_estado');
        $idMunicipio = $this->input->post('id_municipio');
        $localidade = $this->input->post('localidade');

        $qb = $this->db
            ->select('nome_servico, codigo_numerico, nome_prestadora, codigo_tridigito')
            ->select('telefone_1, telefone_alternativo_1, telefone_alternativo_2, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($idEstado)) {
            $qb->where('id_estado', $idEstado);
        }
        if (!empty($idMunicipio)) {
            $qb->where('id_municipio', $idMunicipio);
        }
        if (!empty($localidade)) {
            $qb->where('localidade', $localidade);
        }
        $sql = $qb->get_compiled_select('icom_sp_telefones_emergenciais');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome_servico,
                $row->codigo_numerico,
                $row->nome_prestadora,
                $row->codigo_tridigito,
                $row->telefone_1,
                $row->telefone_alternativo_1,
                $row->telefone_alternativo_2,
                '<button type="button" class="btn btn-info btn-sm" onclick="editTelefoneEmergencial(\'' . $row->id . '\')" title="Editar serviço de emergência"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteTelefoneEmergencial(\'' . $row->id . '\')" title="Excluir serviço de emergência"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $rowEstados = $this->db
            ->select('b.cod_uf, b.estado')
            ->join('estados b', 'b.cod_uf = a.id_estado')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.id_estado')
            ->order_by('b.estado', 'asc')
            ->get('icom_sp_telefones_emergenciais a')
            ->result_array();

        $estados = array_column($rowEstados, 'estado', 'cod_uf');
        $output->estados = form_dropdown('', ['' => 'Todos'] + $estados, $idEstado);

        $rowMunicipios = $this->db
            ->select('b.cod_mun, b.municipio')
            ->join('municipios b', 'b.cod_mun = a.id_municipio')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_estado', $idEstado)
            ->group_by('a.id_municipio')
            ->order_by('b.municipio', 'asc')
            ->get('icom_sp_telefones_emergenciais a')
            ->result_array();

        $municipios = array_column($rowMunicipios, 'municipio', 'cod_mun');
        $output->municipios = form_dropdown('', ['' => 'Todos'] + $municipios, $idMunicipio);

        $qb = $this->db
            ->select('localidade')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id_estado', $idEstado);
        if ($idMunicipio) {
            $qb->where('id_municipio', $idMunicipio);
        }
        $rowLocalidades = $qb
            ->group_by('localidade')
            ->order_by('localidade', 'asc')
            ->get('icom_sp_telefones_emergenciais')
            ->result_array();

        $localidades = array_column($rowLocalidades, 'localidade', 'localidade');
        $output->localidades = form_dropdown('', ['' => 'Todas'] + $localidades, $localidade);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_telefone_emergencial_model', 'IcomSpTelefoneEmergencialModel');

        $data = $this->IcomSpTelefoneEmergencialModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpTelefoneEmergencialModel->errors()]));
        }

        $rowMunicipios = $this->db
            ->select('cod_mun, municipio')
            ->where('cod_uf', $data->id_estado)
            ->order_by('municipio', 'asc')
            ->get('municipios')
            ->result_array();

        $municipios = ['' => 'Todas'] + array_column($rowMunicipios, 'municipio', 'cod_mun');
        $data->municipios = form_dropdown('', $municipios, $data->id_municipio);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function selecionar_cidades()
    {
        $rowCidades = $this->db
            ->select('cod_mun, municipio')
            ->where('cod_uf', $this->input->post('id_estado'))
            ->get('municipios')
            ->result_array();

        $cidades = ['' => 'selecione...'] + array_column($rowCidades, 'municipio', 'cod_mun');
        $data['cidades'] = form_dropdown('', $cidades, '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpTelefoneEmergencial', $this->input->post());

        $this->load->model('icom_sp_telefone_emergencial_model', 'IcomSpTelefoneEmergencialModel');

        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('nome_servico', 'Serviço de emergência');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('id_estado', 'Estado');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('id_municipio', 'Município');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('localidade', 'Localidade');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('codigo_numerico', 'CN');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('nome_prestadora', 'Prestadora');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('codigo_tridigito', 'Código tridígito');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('telefone_1', 'Número telefone 1');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('telefone_alternativo_1', 'Número alternativo 1');
        $this->IcomSpTelefoneEmergencialModel->setValidationLabel('telefone_alternativo_2', 'Número alternativo 2');

        $this->IcomSpTelefoneEmergencialModel->save($data) or exit(json_encode(['erro' => $this->IcomSpTelefoneEmergencialModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_telefone_emergencial_model', 'IcomSpTelefoneEmergencialModel');

        $this->IcomSpTelefoneEmergencialModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpTelefoneEmergencialModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
