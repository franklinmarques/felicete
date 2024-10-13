<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_lucratividade extends MY_Controller
{
    public function index()
    {
        $this->load->model('analise_lucratividade_produto_model', 'AnaliseLucratividadeProdutoModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'categorias' => ['' => 'selecione...'] + $this->AnaliseLucratividadeProdutoModel::CATEGORIAS,
            'niveis' => ['' => 'selecione...'] + $this->AnaliseLucratividadeProdutoModel::NIVEIS_POR_EXTENSO,
        ];

        $this->load->view('analises_lucratividade', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseLucratividadeModel->getTable());

        $config = [
            'search' => ['nome', 'descricao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                '<button class="btn btn-sm btn-info" onclick="editAnaliseLucratividade(\'' . $row->id . '\')" title="Editar análise IFE"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseLucratividade(\'' . $row->id . '\')" title="Excluir análise IFE"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarProdutos(\'' . $row->id . '\')" title="Mercados/clientes">Mercados/clientes</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarMapaMercados(\'' . $row->id . '\')" title="Mapa mercados/clientes">Mapa mercados/clientes</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarMapaClientes(\'' . $row->id . '\')" title="Mapa mercados/clientes ($)">Mapa mercados/clientes ($)</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_produtos()
    {
        $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');
        $this->load->model('analise_lucratividade_produto_model', 'AnaliseLucratividadeProdutoModel');

        $query = $this->db
            ->select('b.nome AS analise, b.data, a.nome, a.categoria, a.nivel, a.id')
            ->join($this->AnaliseLucratividadeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseLucratividadeProdutoModel->getTable() . ' a');

        $config = [
            'search' => ['analise', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $categorias = $this->AnaliseLucratividadeProdutoModel::CATEGORIAS;
        $niveis = $this->AnaliseLucratividadeProdutoModel::NIVEIS;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->analise,
                dateFormat($row->data),
                $row->nome,
                $categorias[$row->categoria] ?? null,
                $niveis[$row->nivel] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editProdutos(\'' . $row->id . '\')" title="Editar produto"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProduto(\'' . $row->id . '\')" title="Excluir produto"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $produtos = $this->AnaliseLucratividadeProdutoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseLucratividadeProdutoModel->getTable() . ' a')
            ->join($this->AnaliseLucratividadeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $output->id_produtos = form_multiselect('', array_column($produtos ?? [], 'nome', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');
        $data = $this->AnaliseLucratividadeModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_produtos(): bool
    {
        $this->load->model('analise_lucratividade_produto_model', 'AnaliseLucratividadeProdutoModel');
        $data = $this->AnaliseLucratividadeProdutoModel->findOrFail($this->input->post('id'));
        $data->potencial_valor = priceFormat($data->potencial_valor);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_mapa_mercados()
    {
        $this->load->model('analise_lucratividade_ambiente_model', 'AnaliseLucratividadeAmbienteModel');

        $ambientes = $this->AnaliseLucratividadeAmbienteModel
            ->select('ponto_fraco_forte, status, peso, impacto, resultado')
            ->where('id_analise', $this->input->post('id_analise'))
            ->group_by(['status', 'ponto_fraco_forte'])
            ->order_by('status', 'desc')
            ->order_by('ponto_fraco_forte', 'asc')
            ->findAll();

        $pontosFortes = [];
        $pontosFracos = [];
        $resultadosPontosFortes = 0;
        $resultadosPontosFracos = 0;

        foreach ($ambientes as $ambiente) {
            if ($ambiente->status) {
                $pontosFortes[] = $ambiente;
                $resultadosPontosFortes += $ambiente->resultado;
            } else {
                $pontosFracos[] = $ambiente;
                $resultadosPontosFracos += $ambiente->resultado;
            }
        }

        $totalPontosFortes = str_replace('.', ',', $resultadosPontosFortes);
        $totalPontosFracos = str_replace('.', ',', $resultadosPontosFracos);
        $total = str_replace('.', ',', $resultadosPontosFortes - $resultadosPontosFracos);

        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $this->table->add_row([
            ['data' => '<strong>Pontos fortes</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($pontosFortes) {
            foreach ($pontosFortes as $pontoForte) {
                $this->table->add_row(
                    $pontoForte->ponto_fraco_forte,
                    $pontoForte->peso,
                    $pontoForte->impacto,
                    str_replace('.', ',', (float)$pontoForte->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhum ponto forte encontrado.', 'colspan' => 4, 'class' => 'text-center']);
        }

        $this->table->add_row(
            ['data' => '<strong>Resultado dos pontos fortes</strong>', 'colspan' => 3, 'class' => 'text-right'],
            "<strong>$totalPontosFortes</strong>",
        );

        $this->table->add_row([
            ['data' => '<strong>Pontos fracos</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($pontosFracos) {
            foreach ($pontosFracos as $pontoFraco) {
                $this->table->add_row(
                    $pontoFraco->ponto_fraco_forte,
                    $pontoFraco->peso,
                    $pontoFraco->impacto,
                    str_replace('.', ',', (float)$pontoFraco->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhum ponto fraco encontrado.', 'colspan' => 4, 'class' => 'text-center']);
        }

        $this->table->add_row(
            ['data' => '<strong>Resultado dos pontos fracos</strong>', 'colspan' => 3, 'class' => 'text-right'],
            "<strong>$totalPontosFracos</strong>",
        );

        $this->table->add_row(
            ['data' => '<h5><strong>Resultado geral</strong></h5>', 'colspan' => 3, 'class' => 'text-right active'],
            ['data' => "<h5><strong>$total</strong></h5>", 'class' => 'active'],
        );

        $table = $this->table->generate();

        echo json_encode(['table' => $table]);
    }

    //--------------------------------------------------------------------

    public function visualizar_mapa_clientes()
    {
        $this->load->model('analise_lucratividade_ambiente_model', 'AnaliseLucratividadeAmbienteModel');

        $ambientes = $this->AnaliseLucratividadeAmbienteModel
            ->select('ponto_fraco_forte, status, peso, impacto, resultado')
            ->where('id_analise', $this->input->post('id_analise'))
            ->group_by(['status', 'ponto_fraco_forte'])
            ->order_by('status', 'desc')
            ->order_by('ponto_fraco_forte', 'asc')
            ->findAll();

        $pontosFortes = [];
        $pontosFracos = [];
        $resultadosPontosFortes = 0;
        $resultadosPontosFracos = 0;

        foreach ($ambientes as $ambiente) {
            if ($ambiente->status) {
                $pontosFortes[] = $ambiente;
                $resultadosPontosFortes += $ambiente->resultado;
            } else {
                $pontosFracos[] = $ambiente;
                $resultadosPontosFracos += $ambiente->resultado;
            }
        }

        $totalPontosFortes = str_replace('.', ',', $resultadosPontosFortes);
        $totalPontosFracos = str_replace('.', ',', $resultadosPontosFracos);
        $total = str_replace('.', ',', $resultadosPontosFortes - $resultadosPontosFracos);

        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $this->table->add_row([
            ['data' => '<strong>Pontos fortes</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($pontosFortes) {
            foreach ($pontosFortes as $pontoForte) {
                $this->table->add_row(
                    $pontoForte->ponto_fraco_forte,
                    $pontoForte->peso,
                    $pontoForte->impacto,
                    str_replace('.', ',', (float)$pontoForte->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhum ponto forte encontrado.', 'colspan' => 4, 'class' => 'text-center']);
        }

        $this->table->add_row(
            ['data' => '<strong>Resultado dos pontos fortes</strong>', 'colspan' => 3, 'class' => 'text-right'],
            "<strong>$totalPontosFortes</strong>",
        );

        $this->table->add_row([
            ['data' => '<strong>Pontos fracos</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($pontosFracos) {
            foreach ($pontosFracos as $pontoFraco) {
                $this->table->add_row(
                    $pontoFraco->ponto_fraco_forte,
                    $pontoFraco->peso,
                    $pontoFraco->impacto,
                    str_replace('.', ',', (float)$pontoFraco->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhum ponto fraco encontrado.', 'colspan' => 4, 'class' => 'text-center']);
        }

        $this->table->add_row(
            ['data' => '<strong>Resultado dos pontos fracos</strong>', 'colspan' => 3, 'class' => 'text-right'],
            "<strong>$totalPontosFracos</strong>",
        );

        $this->table->add_row(
            ['data' => '<h5><strong>Resultado geral</strong></h5>', 'colspan' => 3, 'class' => 'text-right active'],
            ['data' => "<h5><strong>$total</strong></h5>", 'class' => 'active'],
        );

        $table = $this->table->generate();

        echo json_encode(['table' => $table]);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');
        echo $this->AnaliseLucratividadeModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');
        echo $this->AnaliseLucratividadeModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseLucratividade', $this->input->post());

        $this->AnaliseLucratividadeModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseLucratividadeModel->setValidationLabel('data', 'Data');
        $this->AnaliseLucratividadeModel->setValidationLabel('descricao', 'Descrição');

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
        $this->load->model('analise_lucratividade_produto_model', 'AnaliseLucratividadeProdutoModel');
        if (strlen($post['nome']) > 0) {
            $oldData = $this->AnaliseLucratividadeProdutoModel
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
            $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');
            $newData = $this->db
                ->select('c.id, a.nome')
                ->join($this->AnaliseLucratividadeModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseLucratividadeProdutoModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_produtos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseLucratividadeProdutoModel->getTable() . ' a')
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
            $collection[] = $this->entities->create('AnaliseLucratividadeProduto', $post);
        }

        if (empty($collection)) {
            exit(json_encode(['erro' => 'Nenhum mercado/cliente fornecido.']));
        }

        if ($post['id']) {
            $collection[0]->id = $post['id'];
        }

        $this->AnaliseLucratividadeProdutoModel->setValidationLabel('nome', 'Nome Mercado/Cliente');
        $this->AnaliseLucratividadeProdutoModel->setValidationLabel('categoria', 'Categoria');
        $this->AnaliseLucratividadeProdutoModel->setValidationLabel('nivel', 'Nível');
        $this->AnaliseLucratividadeProdutoModel->setValidationLabel('potencial_valor', 'Potencial do Mercado/Cliente');

        foreach ($collection as $data) {
            $this->AnaliseLucratividadeProdutoModel->saveOrFail($data);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_lucratividade_model', 'AnaliseLucratividadeModel');
        echo $this->AnaliseLucratividadeModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_produtos()
    {
        $idProdutos = $this->input->post('id_produtos');
        if (empty($idProdutos)) {
            exit(json_encode(['erro' => 'Nenhum mercado/cliente fornecido para exclusão.']));
        }

        $this->load->model('analise_lucratividade_produto_model', 'AnaliseLucratividadeProdutoModel');

        echo $this->AnaliseLucratividadeProdutoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('id', $idProdutos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_produto()
    {
        $this->load->model('analise_lucratividade_produto_model', 'AnaliseLucratividadeProdutoModel');
        echo $this->AnaliseLucratividadeProdutoModel->deleteOrFail($this->input->post('id'));
    }
}
