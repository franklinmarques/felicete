<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Geolocalizacao extends MY_Controller
{
    public function index()
    {
        $this->load->model('estado_model', 'EstadoModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'estados' => $this->EstadoModel->findColumn('estado', 'cod_uf', 'selecione...'),
        ];

        $this->load->view('geolocalizacao', $data);
    }

    //--------------------------------------------------------------------------

    public function listar()
    {
        $this->load->model('geolocalizacao_model', 'GeolocalizacaoModel');

        $query = $this->db
            ->select('local, email, usuario, senha, latitude, longitude')
            ->select("(CASE ativo WHEN 1 THEN 'Ativo' ELSE 'Inativo' END) AS ativo, id", false)
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->GeolocalizacaoModel->getTable());

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->local,
                $row->email,
                $row->usuario,
                $row->senha,
                $row->latitude,
                $row->longitude,
                $row->ativo,
                '<button class="btn btn-sm btn-info" onclick="editLocal(\'' . $row->id . '\')" title="Editar local"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteLocal(\'' . $row->id . '\')" title="Excluir local"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------------

    public function editar()
    {
        $this->load->model('geolocalizacao_model', 'GeolocalizacaoModel');

        $data = $this->GeolocalizacaoModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->GeolocalizacaoModel->errors()]));
        }

        $this->load->model('municipio_model', 'MunicipioModel');

        $rows = $this->MunicipioModel
            ->where('cod_uf', $data->id_estado)
            ->order_by('municipio', 'asc')
            ->findAll();

        $cidades = ['' => 'selecione...'] + array_column($rows, 'municipio', 'cod_mun');
        $data->cidades = form_dropdown('', $cidades, $data->id_cidade);
        unset($data->id_cidade);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------------

    public function montar_cidades()
    {
        $this->load->model('municipio_model', 'MunicipioModel');

        $rows = $this->MunicipioModel
            ->where('cod_uf', $this->input->post('id_estado'))
            ->order_by('municipio', 'asc')
            ->findAll();

        $cidades = ['' => 'selecione...'] + array_column($rows, 'municipio', 'cod_mun');
        $data = form_dropdown('', $cidades, '');

        echo json_encode(['cidades' => $data]);
    }

    //--------------------------------------------------------------------------

    public function salvar()
    {
        $this->load->library('entities');

        $data = $this->entities->create('Geolocalizacao', $this->input->post());

        $this->load->model('geolocalizacao_model', 'GeolocalizacaoModel');

        $this->GeolocalizacaoModel->setValidationLabels([
            'local' => 'Local',
            'usuario' => 'Usuario',
            'email' => 'E-mail',
            'endereco' => 'Endereço',
            'numero' => 'Número',
            'bairro' => 'Bairro',
            'id_estado' => 'Estado',
            'id_cidade' => 'Cidade',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'ativo' => 'Ativo',
            'senha' => 'Senha',
        ]);

        $this->GeolocalizacaoModel->save($data) or exit(json_encode(['erro' => $this->GeolocalizacaoModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------------

    public function excluir()
    {
        $this->load->model('geolocalizacao_model', 'GeolocalizacaoModel');

        $this->GeolocalizacaoModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->GeolocalizacaoModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
