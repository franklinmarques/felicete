<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_adl extends MY_Controller
{
    public function index()
    {
        $this->load->library('table');

        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
            'heading_row_start' => '<tr class="active">',
        ]);

        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        $this->load->model('analise_adl_maturidade_model', 'AnaliseAdlMaturidadeModel');

        $posicoes = $this->AnaliseAdlProdutoModel::POSICOES;
        $grausMaturidade = $this->AnaliseAdlMaturidadeModel::GRAUS;

        $this->table->set_heading([''] + $grausMaturidade);

        $posicoesMaturidade = $this->AnaliseAdlMaturidadeModel::POSICOES;
        $niveisMaturidade = $this->AnaliseAdlMaturidadeModel::NIVEIS;
        $niveis = [
            -1 => 'danger text-danger',
            0 => 'warning text-warning',
            1 => 'success text-success',
        ];

        foreach ($posicoesMaturidade as $k => $posicaoMaturidade) {
            $row = [
                ['data' => '<strong>' . $posicoes[$k] . '</strong>', 'class' => 'text-right active']
            ];
            foreach ($grausMaturidade as $i => $grauMaturidade) {
                $row[] = ['data' => $posicaoMaturidade[$i], 'class' => 'text-left ' . $niveis[$niveisMaturidade[$k][$i]]];
            }

            $this->table->add_row($row);
        }

        $legenda = $this->table->generate();

        $this->load->model('analise_adl_model', 'AnaliseAdlModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipos_analise' => ['' => 'selecione...'] + $this->AnaliseAdlModel::TIPOS,
            'posicoes_produto' => ['' => 'selecione...'] + $this->AnaliseAdlProdutoModel::POSICOES,
            'graus_maturidade' => ['' => 'selecione...'] + $this->AnaliseAdlMaturidadeModel::GRAUS,
            'table_matriz_adl_legenda' => $legenda,
        ];

        $this->load->view('analises_adl', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');

        $query = $this->db
            ->select('nome, data, tipo, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseAdlModel->getTable());

        $config = [
            'search' => ['nome', 'descricao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $tiposAnalise = $this->AnaliseAdlModel::TIPOS;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $tiposAnalise[$row->tipo] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editAnaliseAdl(\'' . $row->id . '\')" title="Editar análise ADL"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseAdl(\'' . $row->id . '\')" title="Excluir análise ADL"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarProdutos(\'' . $row->id . '\')" title="Produtos/Unidades Negócios">Produtos/Unidades Negócios</button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarMaturidades(\'' . $row->id . '\')" title="Maturidade indústria/Segmento">Maturidade indústria/Segmento</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarMatriz(\'' . $row->id . '\')" title="Matriz ADL">Matriz ADL</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_produtos()
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');

        $query = $this->db
            ->select('b.nome AS analise, b.data, a.nome, a.posicao, a.id')
            ->join($this->AnaliseAdlModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseAdlProdutoModel->getTable() . ' a');

        $config = [
            'search' => ['analise', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $posicoes = $this->AnaliseAdlProdutoModel::POSICOES;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->analise,
                dateFormat($row->data),
                $row->nome,
                $posicoes[$row->posicao] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editProduto(\'' . $row->id . '\')" title="Editar produto/UEN"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProduto(\'' . $row->id . '\')" title="Excluir produto/UEN"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $produtos = $this->AnaliseAdlProdutoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseAdlProdutoModel->getTable() . ' a')
            ->join($this->AnaliseAdlModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $output->id_produtos = form_multiselect('', array_column($produtos ?? [], 'nome', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_maturidades()
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        $this->load->model('analise_adl_maturidade_model', 'AnaliseAdlMaturidadeModel');

        $query = $this->db
            ->select('c.nome AS analise, b.nome AS produto, a.grau_maturidade, a.id')
            ->join($this->AnaliseAdlProdutoModel->getTable() . ' b', 'b.id = a.id_produto')
            ->join($this->AnaliseAdlModel->getTable() . ' c', 'c.id = b.id_analise')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseAdlMaturidadeModel->getTable() . ' a');

        $config = [
            'search' => ['analise'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $grausMaturidade = $this->AnaliseAdlMaturidadeModel::GRAUS;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->analise,
                $row->produto,
                $grausMaturidade[$row->grau_maturidade] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editMaturidade(\'' . $row->id . '\')" title="Editar maturidde"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteMaturidade(\'' . $row->id . '\')" title="Excluir maturidde"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $produtos = $this->AnaliseAdlProdutoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseAdlProdutoModel->getTable() . ' a')
            ->join($this->AnaliseAdlModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $produtos = ['' => 'selecione...'] + array_column($produtos ?? [], 'nome', 'id');

        $output->produtos = form_dropdown('', $produtos);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        $data = $this->AnaliseAdlModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_produto(): bool
    {
        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        $data = $this->AnaliseAdlProdutoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_maturidade(): bool
    {
        $this->load->model('analise_adl_maturidade_model', 'AnaliseAdlMaturidadeModel');
        $data = $this->AnaliseAdlMaturidadeModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_matriz()
    {
        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        $this->load->model('analise_adl_maturidade_model', 'AnaliseAdlMaturidadeModel');

        $posicoes = $this->AnaliseAdlProdutoModel::POSICOES;
        $grausMaturidade = $this->AnaliseAdlMaturidadeModel::GRAUS;
        $posicoesMaturidade = $this->AnaliseAdlMaturidadeModel::POSICOES;

        $maturidades = $this->AnaliseAdlMaturidadeModel
            ->select('a.*, b.nome, b.posicao', false)
            ->from($this->AnaliseAdlMaturidadeModel->getTable() . ' a')
            ->join($this->AnaliseAdlProdutoModel->getTable() . ' b', 'b.id = a.id_produto')
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->findAll();

        $arrMaturidades = [];

        foreach ($maturidades as $maturidade) {
            $arrMaturidades[$maturidade->posicao][$maturidade->grau_maturidade] = [
                $maturidade->nome,
                ['v' => (int)$maturidade->posicao, 'f' => $posicoes[$maturidade->posicao] ?? ''],
                ['v' => (int)$maturidade->grau_maturidade, 'f' => $grausMaturidade[$maturidade->grau_maturidade] ?? ''],
                $maturidade->nome,
            ];
        }

        $data = [];

        foreach ($posicoesMaturidade as $k => $posicaoMaturidade) {
            foreach ($grausMaturidade as $i => $grauMaturidade) {
                if (isset($arrMaturidades[$k][$i])) {
                    $data[] = $arrMaturidades[$k][$i];
                }
            }
        }

        echo json_encode(['table' => ['columns' => [''] + $grausMaturidade, 'data' => $data]]);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        echo $this->AnaliseAdlModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        echo $this->AnaliseAdlModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');
        $data = $this->entities->create('AnaliseAdl', $this->input->post());
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        $this->AnaliseAdlModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseAdlModel->setValidationLabel('data', 'Data');
        $this->AnaliseAdlModel->setValidationLabel('tipo', 'Tipo');
        $this->AnaliseAdlModel->setValidationLabel('descricao', 'Descrição');
        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_save_produtos()
    {
        $post = $this->input->post();
        if (!empty($post['id_produtos']) == false) {
            $post['id_produtos'] = [];
        }
        $produtos = [];
        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        if (strlen($post['nome']) > 0) {
            $oldData = $this->AnaliseAdlProdutoModel
                ->where('id', $post['id'])
                ->where('nome !=', $post['nome'])
                ->first();

            if ($oldData and in_array($post['id'], $post['id_produtos'])) {
                $produtos[] = $post['nome'];
                unset($post['id_produtos'][$post['id']]);
            } else {
                $produtos[$post['id']] = $post['nome'];
            }
        }
        if (!empty($post['id_produtos'])) {
            $this->load->model('analise_adl_model', 'AnaliseAdlModel');
            $newData = $this->db
                ->select('c.id, a.nome')
                ->join($this->AnaliseAdlModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseAdlProdutoModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_produtos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseAdlProdutoModel->getTable() . ' a')
                ->result_array();

            foreach ($newData as $newRow) {
                $produtos[$newRow['id']] = $newRow['nome'];
            }
        }
        unset($post['id_produtos']);
        unset($post['id']);
        $collection = [];
        $this->load->library('entities');
        foreach ($produtos as $id => $produto) {
            $post['id'] = $id;
            $post['nome'] = $produto;
            $collection[] = $this->entities->create('AnaliseAdlProduto', $post);
        }

        if (empty($collection)) {
            return $this->fail('Nenhum produto fornecido.');
        }

        if ($post['id']) {
            $collection[0]->id = $post['id'];
        }

        $this->AnaliseAdlProdutoModel->setValidationLabel('nome', 'Nome do Produto');
        $this->AnaliseAdlProdutoModel->setValidationLabel('posicao', 'Posição do Produto');

        foreach ($collection as $data) {
            $this->AnaliseAdlProdutoModel->saveOrFail($data);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_maturidade()
    {
        $this->load->library('entities');
        $data = $this->entities->create('AnaliseAdlMaturidade', $this->input->post());

        $this->load->model('analise_adl_maturidade_model', 'AnaliseAdlMaturidadeModel');

        unset($data->id_analise);
        $this->AnaliseAdlMaturidadeModel->setValidationLabel('grau_maturidade', 'Grau de Maturidade');

        echo $this->AnaliseAdlMaturidadeModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_adl_model', 'AnaliseAdlModel');
        echo $this->AnaliseAdlModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_produtos()
    {
        $idProdutos = $this->input->post('id_produtos');
        if (empty($idProdutos)) {
            return $this->fail('Nenhum produto fornecido para exclusão.');
        }

        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        echo $this->AnaliseAdlProdutoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('nome', $idProdutos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_produto()
    {
        $this->load->model('analise_adl_produto_model', 'AnaliseAdlProdutoModel');
        echo $this->AnaliseAdlProdutoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_maturidade()
    {
        $this->load->model('analise_adl_maturidade_model', 'AnaliseAdlMaturidadeModel');
        echo $this->AnaliseAdlMaturidadeModel->deleteOrFail($this->input->post('id'));
    }
}
