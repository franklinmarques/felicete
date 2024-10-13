<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_ge extends MY_Controller
{
    public function index()
    {
        $this->load->library('table');

        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
            'heading_row_start' => '<tr class="active">',
        ]);

        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');
        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');

        $niveisPrioridade = $this->AnaliseGeAtratividadeModel::NIVEIS_PRIORIDADE;
        $niveisForca = $this->AnaliseGeForcaNegocioModel::NIVEIS_FORCA;

        $padroes = $this->AnaliseGeModel::PADROES;
        $padroesNiveis = $this->AnaliseGeModel::PADROES_NIVEIS;
        $niveis = [
            1 => 'info text-info',
            2 => 'success text-success',
            3 => 'warning text-warning',
        ];

        $this->table->add_row([
            [
                'data' => '<strong>Atratividade de<br>longo prazo</strong>',
                'class' => 'active',
                'rowspan' => 2,
            ],
            [
                'data' => '<strong>Vigor/posição competitiva do negócio</strong>',
                'class' => 'text-center active',
                'colspan' => count($niveisForca),
            ],
        ]);

        $rowNiveisForca = [];
        foreach ($niveisForca as $nivelForca) {
            $rowNiveisForca[] = ['data' => '<strong>' . $nivelForca . '</strong>', 'class' => 'text-center active'];
        }
        $this->table->add_row($rowNiveisForca);

        foreach ($padroes as $k => $padrao) {
            $row = [
                ['data' => '<strong>' . $niveisPrioridade[$k] . '</strong>', 'class' => 'text-right active']
            ];
            foreach ($niveisForca as $i => $nivelForca) {
                $row[] = ['data' => str_replace(';', ';<br>', $padrao[$i]), 'class' => 'text-left ' . $niveis[$padroesNiveis[$k][$i]]];
            }
            $this->table->add_row($row);
        }

        $legenda = $this->table->generate();

        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipos_analise' => ['' => 'selecione...'] + $this->AnaliseGeModel::TIPOS,
            'posicoes_produto' => ['' => 'selecione...'] + $this->AnaliseGeProdutoModel::POSICOES,
            'padroes_atratividade' => ['' => 'Nenhum'] + array_column($this->AnaliseGeAtratividadeModel::PADROES, 'nome', 'indice_padrao'),
            'padroes_forca_negocio' => ['' => 'Nenhum'] + array_column($this->AnaliseGeForcaNegocioModel::PADROES, 'nome', 'indice_padrao'),
            'classificacoes_atratividade' => ['' => '--'] + $this->AnaliseGeAtratividadeModel::CLASSIFICACOES,
            'classificacoes_forca_negocio' => ['' => '--'] + $this->AnaliseGeForcaNegocioModel::CLASSIFICACOES,
            'table_analise_ge_legenda' => $legenda,
        ];

        $this->load->view('analises_ge', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');

        $query = $this->db
            ->select('nome, data, tipo, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseGeModel->getTable());

        $config = [
            'search' => ['nome', 'descricao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $tiposAnalise = $this->AnaliseGeModel::TIPOS;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $tiposAnalise[$row->tipo] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editAnaliseGe(\'' . $row->id . '\')" title="Editar análise GE"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseGe(\'' . $row->id . '\')" title="Excluir análise GE"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarProdutos(\'' . $row->id . '\')" title="Produtos/Unidades Negócios">Produtos/Unidades Negócios</button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarAtratividades(\'' . $row->id . '\')" title="Índice de atratividade">Índice de atratividade</button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarForcaNegocios(\'' . $row->id . '\')" title="Força do negócio">Força do negócio</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarAnaliseGe(\'' . $row->id . '\')" title="Análise GE">Análise GE</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_produtos()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');

        $query = $this->db
            ->select('b.nome AS analise, b.data, a.nome, a.posicao, a.id')
            ->join($this->AnaliseGeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseGeProdutoModel->getTable() . ' a');

        $config = [
            'search' => ['analise', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $posicoes = $this->AnaliseGeProdutoModel::POSICOES;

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

        $produtos = $this->AnaliseGeProdutoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseGeProdutoModel->getTable() . ' a')
            ->join($this->AnaliseGeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $output->id_produtos = form_multiselect('', array_column($produtos ?? [], 'nome', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_atratividades()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');
        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');

        $query = $this->db
            ->select('a.nome, b.nome AS produto, a.peso, a.classificacao, a.indice_relativo, a.id')
            ->join($this->AnaliseGeProdutoModel->getTable() . ' b', 'b.id = a.id_produto')
            ->join($this->AnaliseGeModel->getTable() . ' c', 'c.id = b.id_analise')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseGeAtratividadeModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'produto'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->produto,
                $row->peso,
                $row->classificacao,
                numberFormat($row->indice_relativo),
                '<button class="btn btn-sm btn-info" onclick="editAtratividade(\'' . $row->id . '\')" title="Editar maturidde"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAtratividade(\'' . $row->id . '\')" title="Excluir maturidde"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $produtos = $this->AnaliseGeProdutoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseGeProdutoModel->getTable() . ' a')
            ->join($this->AnaliseGeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $produtos = ['' => 'selecione...'] + array_column($produtos ?? [], 'nome', 'id');

        $output->produtos = form_dropdown('', $produtos);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_forca_negocios()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');
        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');

        $query = $this->db
            ->select('a.nome, b.nome AS produto, a.peso, a.classificacao, a.indice_relativo, a.id')
            ->join($this->AnaliseGeProdutoModel->getTable() . ' b', 'b.id = a.id_produto')
            ->join($this->AnaliseGeModel->getTable() . ' c', 'c.id = b.id_analise')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseGeForcaNegocioModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'produto'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->produto,
                $row->peso,
                $row->classificacao,
                numberFormat($row->indice_relativo),
                '<button class="btn btn-sm btn-info" onclick="editForcaNegocio(\'' . $row->id . '\')" title="Editar força de negócio"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteForcaNegocio(\'' . $row->id . '\')" title="Excluir força de negócio"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $produtos = $this->AnaliseGeProdutoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseGeProdutoModel->getTable() . ' a')
            ->join($this->AnaliseGeModel->getTable() . ' b', 'b.id = a.id_analise')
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
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        $data = $this->AnaliseGeModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_produto(): bool
    {
        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');
        $data = $this->AnaliseGeProdutoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_atratividade(): bool
    {
        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');
        $data = $this->AnaliseGeAtratividadeModel->findOrFail($this->input->post('id'));
        $data->indice_relativo = numberFormat($data->indice_relativo);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_padrao_atratividade(): bool
    {
        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');
        $padroes = $this->AnaliseGeAtratividadeModel::PADROES;
        $data = [];
        foreach ($padroes as $padrao) {
            if ($padrao['indice_padrao'] == $this->input->post('indice_padrao')) {
                $data = $padrao;
                break;
            }
        }

        if (empty($data)) {
            exit(json_encode(['erro' => 'Padrão não encontrado.']));
        }

        unset($data['indice_padrao']);

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_forca_negocio(): bool
    {
        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');

        $data = $this->AnaliseGeForcaNegocioModel->findOrFail($this->input->post('id'));
        $data->indice_relativo = numberFormat($data->indice_relativo);

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_padrao_forca_negocio(): bool
    {
        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');

        $padroes = $this->AnaliseGeForcaNegocioModel::PADROES;
        $data = [];
        foreach ($padroes as $padrao) {
            if ($padrao['indice_padrao'] == $this->input->post('indice_padrao')) {
                $data = $padrao;
                break;
            }
        }

        if (empty($data)) {
            exit(json_encode(['erro' => 'Padrão não encontrado.']));
        }

        unset($data['indice_padrao']);

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_analise_ge()
    {
        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');
        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');
        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');

        $niveisPrioridade = $this->AnaliseGeAtratividadeModel::NIVEIS_PRIORIDADE;
        $niveisForca = $this->AnaliseGeForcaNegocioModel::NIVEIS_FORCA;

        $atratividades = $this->AnaliseGeAtratividadeModel
            ->select('a.id, a.nome, a.indice_relativo, b.id AS id_produto, b.nome AS produto')
            ->from($this->AnaliseGeAtratividadeModel->getTable() . ' a')
            ->join($this->AnaliseGeProdutoModel->getTable() . ' b', 'b.id = a.id_produto')
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->group_by('a.id')
            ->findAll();

        $forcaNegocios = $this->AnaliseGeForcaNegocioModel
            ->select('a.id, a.nome, a.indice_relativo, b.id AS id_produto, b.nome AS produto')
            ->from($this->AnaliseGeForcaNegocioModel->getTable() . ' a')
            ->join($this->AnaliseGeProdutoModel->getTable() . ' b', 'b.id = a.id_produto')
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->group_by('a.id')
            ->findAll();

        $qtdeMaximaAtratividades = count($this->AnaliseGeAtratividadeModel::CLASSIFICACOES);
        $qtdeMaximaNiveisForca = count($this->AnaliseGeForcaNegocioModel::CLASSIFICACOES);
        $qtdeAtratividades = count($niveisPrioridade);
        $qtdeNiveisForca = count($niveisForca);

        $data = [];

        foreach ($atratividades as $atratividade) {
            foreach ($forcaNegocios as $forcaNegocio) {
                if ($atratividade->id_produto === $forcaNegocio->id_produto) {
                    $indiceRelativoPrioridade = ceil((float)$atratividade->indice_relativo / $qtdeMaximaAtratividades * $qtdeAtratividades);
                    $indiceRelativoForca = ceil((float)$forcaNegocio->indice_relativo / $qtdeMaximaNiveisForca * $qtdeNiveisForca);
                    $data[] = [
                        $forcaNegocio->produto,
                        ['v' => (float)$atratividade->indice_relativo, 'f' => $niveisPrioridade[$indiceRelativoPrioridade] ?? ''],
                        ['v' => (float)$forcaNegocio->indice_relativo, 'f' => $niveisForca[$indiceRelativoForca] ?? ''],
                        $atratividade->nome . '/' . $forcaNegocio->nome,
                    ];
                }
            }
        }

        echo json_encode(['table' => ['data' => $data]]);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        echo $this->AnaliseGeModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        echo $this->AnaliseGeModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseGe', $this->input->post());

        $this->AnaliseGeModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseGeModel->setValidationLabel('data', 'Data');
        $this->AnaliseGeModel->setValidationLabel('tipo', 'Tipo');
        $this->AnaliseGeModel->setValidationLabel('descricao', 'Descrição');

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

        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');
        if (strlen($post['nome']) > 0) {
            $oldData = $this->AnaliseGeProdutoModel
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
            $this->load->model('analise_ge_model', 'AnaliseGeModel');
            $newData = $this->db
                ->select('c.id, a.nome')
                ->join($this->AnaliseGeModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseGeProdutoModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_produtos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseGeProdutoModel->getTable() . ' a')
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
            $collection[] = $this->entities->create('AnaliseGeProduto', $post);
        }

        if (empty($collection)) {
            exit(json_encode(['erro' => 'Nenhum produto fornecido.']));
        }

        if ($post['id']) {
            $collection[0]->id = $post['id'];
        }

        $this->AnaliseGeProdutoModel->setValidationLabel('nome', 'Nome do Produto');
        $this->AnaliseGeProdutoModel->setValidationLabel('posicao', 'Posição do Produto');

        foreach ($collection as $data) {
            $this->AnaliseGeProdutoModel->saveOrFail($data);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_atratividade()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseGeAtratividade', $this->input->post());
        unset($data->id_analise);

        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');

        $this->AnaliseGeAtratividadeModel->setValidationLabel('indice_padrao', 'Atributos Sugestão');
        $this->AnaliseGeAtratividadeModel->setValidationLabel('nome', 'Nome Atributo Para Análise');
        $this->AnaliseGeAtratividadeModel->setValidationLabel('id_produto', 'Produto');
        $this->AnaliseGeAtratividadeModel->setValidationLabel('peso', 'Peso');
        $this->AnaliseGeAtratividadeModel->setValidationLabel('classificacao', 'Classificação');

        echo $this->AnaliseGeAtratividadeModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_forca_negocio()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseGeForcaNegocio', $this->input->post());
        unset($data->id_analise);

        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');

        $this->AnaliseGeForcaNegocioModel->setValidationLabel('indice_padrao', 'Atributos Sugestão');
        $this->AnaliseGeForcaNegocioModel->setValidationLabel('nome', 'Nome Atributo Para Análise');
        $this->AnaliseGeForcaNegocioModel->setValidationLabel('id_produto', 'Produto');
        $this->AnaliseGeForcaNegocioModel->setValidationLabel('peso', 'Peso');
        $this->AnaliseGeForcaNegocioModel->setValidationLabel('classificacao', 'Classificação');

        echo $this->AnaliseGeForcaNegocioModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_ge_model', 'AnaliseGeModel');
        echo $this->AnaliseGeModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_produtos()
    {
        $idProdutos = $this->input->post('id_produtos');
        if (empty($idProdutos)) {
            exit(json_encode(['erro' => 'Nenhum produto fornecido para exclusão.']));
        }

        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');

        echo $this->AnaliseGeProdutoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('nome', $idProdutos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_produto()
    {
        $this->load->model('analise_ge_produto_model', 'AnaliseGeProdutoModel');
        echo $this->AnaliseGeProdutoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_atratividade()
    {
        $this->load->model('analise_ge_atratividade_model', 'AnaliseGeAtratividadeModel');
        echo $this->AnaliseGeAtratividadeModel->deleteOrfail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_forca_negocio()
    {
        $this->load->model('analise_ge_forca_negocio_model', 'AnaliseGeForcaNegocioModel');
        echo $this->AnaliseGeForcaNegocioModel->deleteOrFail($this->input->post('id'));
    }
}
