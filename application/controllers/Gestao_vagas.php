<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Gestao_vagas extends MY_Controller
{
    public function index()
    {
        $data['cargos'] = $this->getCargos();
        $data['funcoes'] = $this->getFuncoes();

        $estados = $this->db
            ->order_by('estado', 'asc')
            ->get('estados')
            ->result();

        $data['estados'] = ['' => 'selecione...'] + array_column($estados, 'estado', 'uf');

        $escolaridade = $this->db
            ->get('escolaridades')
            ->result();

        $data['escolaridades'] = ['' => 'selecione...'] + array_column($escolaridade, 'nome', 'id');

        $requisicoesPessoal = $this->db
            ->select('id')
            ->get('requisicoes_pessoal')
            ->result();

        $data['requisicoesPessoal'] = ['' => 'selecione...'] + array_column($requisicoesPessoal, 'id', 'id');

        $this->load->model('gestao_vaga_model', 'GestaoVagaModel');
        $data['tipos_vinculo'] = ['' => 'selecione...'] + $this->GestaoVagaModel::TIPOS_VINCULO;

        $this->load->view('gestao_de_vagas', $data);
    }

    //--------------------------------------------------------------------

    private function getCargos(): array
    {
        $cargos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_cargos')
            ->result();

        return ['' => 'selecione...'] + array_column($cargos, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    private function getFuncoes(?int $idCargo = null): array
    {
        $funcoes = $this->db
            ->select('a.*', false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo')
            ->where('b.id', $idCargo)
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->get('empresa_funcoes a')
            ->result();

        return ['' => 'selecione...'] + array_column($funcoes, 'nome', 'id');
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $query = $this->db
            ->select('a.codigo, a.id_requisicao_pessoal')
            ->select("(CASE WHEN a.status = 1 THEN 'Aberta' WHEN a.status = 0 THEN 'Fechada' END) AS status", false)
            ->select(["a.data_abertura, IFNULL(CONCAT(b.nome, '/', c.nome), a.cargo_funcao_alternativo) AS cargo_funcao"], false)
            ->select('a.quantidade, a.cidade_vaga, a.bairro_vaga, b.nome AS cargo, c.nome AS funcao')
            ->select(["DATE_FORMAT(a.data_abertura, '%d/%m/%Y') AS data_abertura_de"], false)
            ->join('empresa_cargos b', 'b.id = a.id_cargo', 'left')
            ->join('empresa_funcoes c', 'c.id = a.id_funcao AND c.id_cargo = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('gestao_vagas a');

        $config = [
            'search' => ['codigo', 'cidade_vaga', 'bairro_vaga', 'cargo', 'funcao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->codigo,
                $row->id_requisicao_pessoal,
                $row->status,
                $row->data_abertura_de,
                $row->cargo_funcao,
                $row->quantidade,
                $row->cidade_vaga,
                $row->bairro_vaga,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editVaga(\'' . $row->codigo . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteVaga(\'' . $row->codigo . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_nova()
    {
        $data = $this->db
            ->select(['IFNULL(MAX(codigo) + 1, 1) AS codigo'], false)
            ->get('gestao_vagas')
            ->row();

        $data->cargos = form_dropdown('', $this->getCargos(), '');
        $data->funcoes = form_dropdown('', $this->getFuncoes(), '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $codigo = $this->input->post('codigo');

        $row = $this->db
            ->get_where('gestao_vagas', ['codigo' => $codigo])
            ->row();

        if (empty($row)) {
            exit(json_encode(['erro' => 'Vaga não encontrada.']));
        }

        if ($row->remuneracao) {
            $row->remuneracao = str_replace('.', ',', $row->remuneracao);
        }

        $data['data'] = $row;
        $data['input']['cargos'] = form_dropdown('', $this->getCargos(), $row->id_cargo);
        $data['input']['funcoes'] = form_dropdown('', $this->getFuncoes($row->id_cargo), $row->id_funcao);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function atualizar_funcoes()
    {
        $idCargo = $this->input->post('id_cargo');
        $data['funcoes'] = form_dropdown('', $this->getFuncoes($idCargo), '');

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = $this->input->post();

        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['data_abertura'] = date('Y-m-d');
        $data['remuneracao'] = str_replace(['.', ','], ['', '.'], $data['remuneracao']);

        $status = $this->db->insert('gestao_vagas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = $this->input->post();
        $data['remuneracao'] = str_replace(['.', ','], ['', '.'], $data['remuneracao']);
        $codigo = $data['codigo'];
        unset($data['codigo']);

        $status = $this->db->update('gestao_vagas', $data, ['codigo' => $codigo]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $codigo = $this->input->post('codigo');

        $status = $this->db->delete('gestao_vagas', ['codigo' => $codigo]);

        echo json_encode(['status' => $status !== false]);
    }
}
