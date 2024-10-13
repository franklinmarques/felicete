<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_multicriterios extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];
        $this->load->view('analises_multicriterios', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseMulticriterioModel->getTable());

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
                '<button class="btn btn-sm btn-info" onclick="editAnaliseMulticriterio(\'' . $row->id . '\')" title="Editar análise multicritério"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseMulticriterio(\'' . $row->id . '\')" title="Excluir análise multicritério"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarDimensoes(\'' . $row->id . '\')" title="Dimensões">Dimensões</button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarCriterios(\'' . $row->id . '\')" title="Critérios">Critérios</button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarConcorrentes(\'' . $row->id . '\')" title="Concorrentes">Concorrentes</button>
                 <button class="btn btn-sm btn-info" onclick="editPesoDesempenho(\'' . $row->id . '\')" title="Peso/desempenho">Peso/desempenho</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarConsolidacao(\'' . $row->id . '\')" title="Consolidação">Consolidação</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_dimensoes()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        $this->load->model('analise_multicriterio_dimensao_model', 'AnaliseMulticriterioDimensaoModel');

        $query = $this->db
            ->select('b.nome AS analise, b.data, a.nome, a.id')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseMulticriterioDimensaoModel->getTable() . ' a');

        $config = [
            'search' => ['analise', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->analise,
                dateFormat($row->data),
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editDimensao(\'' . $row->id . '\')" title="Editar dimensão"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteDimensao(\'' . $row->id . '\')" title="Excluir dimensão"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $dimensoes = $this->AnaliseMulticriterioDimensaoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseMulticriterioDimensaoModel->getTable() . ' a')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $output->id_dimensoes = form_multiselect('', array_column($dimensoes ?? [], 'nome', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_criterios()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        $this->load->model('analise_multicriterio_dimensao_model', 'AnaliseMulticriterioDimensaoModel');
        $this->load->model('analise_multicriterio_criterio_model', 'AnaliseMulticriterioCriterioModel');

        $query = $this->db
            ->select('c.nome AS analise, b.nome AS dimensao, a.nome, a.id')
            ->join($this->AnaliseMulticriterioDimensaoModel->getTable() . ' b', 'b.id = a.id_dimensao')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' c', 'c.id = b.id_analise')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseMulticriterioCriterioModel->getTable() . ' a');

        $config = [
            'search' => ['analise', 'dimensao', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->analise,
                $row->dimensao,
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editCriterio(\'' . $row->id . '\')" title="Editar critério"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCriterio(\'' . $row->id . '\')" title="Excluir critério"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $dimensoes = $this->AnaliseMulticriterioDimensaoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseMulticriterioDimensaoModel->getTable() . ' a')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $dimensoes = ['' => 'selecione...'] + array_column($dimensoes ?? [], 'nome', 'id');
        $output->id_dimensoes = form_dropdown('', $dimensoes);

        $criterios = $this->AnaliseMulticriterioDimensaoModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseMulticriterioCriterioModel->getTable() . ' a')
            ->join($this->AnaliseMulticriterioDimensaoModel->getTable() . ' b', 'b.id = a.id_dimensao')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' c', 'c.id = b.id_analise')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $output->id_criterios = form_multiselect('', array_column($criterios ?? [], 'nome', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_concorrentes()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        $this->load->model('analise_multicriterio_concorrente_model', 'AnaliseMulticriterioConcorrenteModel');

        $query = $this->db
            ->select('b.nome AS analise, a.nome, a.id')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseMulticriterioConcorrenteModel->getTable() . ' a');

        $config = [
            'search' => ['analise', 'nome'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->analise,
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editConcorrente(\'' . $row->id . '\')" title="Editar concorrente"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteConcorrente(\'' . $row->id . '\')" title="Excluir concorrente"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $concorrentes = $this->AnaliseMulticriterioConcorrenteModel
            ->select('a.id, a.nome')
            ->from($this->AnaliseMulticriterioConcorrenteModel->getTable() . ' a')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.nome')
            ->order_by('a.nome', 'asc')
            ->findAll();

        $output->id_concorrentes = form_multiselect('', array_column($concorrentes ?? [], 'nome', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        $data = $this->AnaliseMulticriterioModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_dimensao(): bool
    {
        $this->load->model('analise_multicriterio_dimensao_model', 'AnaliseMulticriterioDimensaoModel');
        $data = $this->AnaliseMulticriterioDimensaoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_criterio(): bool
    {
        $this->load->model('analise_multicriterio_criterio_model', 'AnaliseMulticriterioCriterioModel');
        $data = $this->AnaliseMulticriterioCriterioModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_concorrente(): bool
    {
        $this->load->model('analise_multicriterio_concorrente_model', 'AnaliseMulticriterioConcorrenteModel');
        $data = $this->AnaliseMulticriterioConcorrenteModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_peso_desempenho()
    {
        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $thead1 = [
            ['data' => '<strong>Fatores em análise</strong>', 'colspan' => '2', 'class' => 'active text-center'],
        ];
        $thead2 = [
            ['data' => '<strong>Critérios</strong>', 'class' => 'active', 'style' => 'width: 100%;'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
        ];

        $rows = $this->montarConcorrencias($this->input->post('id_analise'));

        $pesoDesempenho = [];
        $dimensaoAtual = null;

        foreach ($rows['criterios'] as $i => $row) {
            $rowData = [
                ['data' => $row->nome],
                ['data' => '<div class="input-group">' . form_input("peso[$row->id_dimensao][$row->id]", $row->peso, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>'],
            ];
            foreach ($row->concorrencias as $k => $concorrencia) {
                if ($i == 0) {
                    $thead2[] = ['data' => '<strong>Concorrente' . ($k + 1) . '</strong>', 'class' => 'active'];
                }
                $rowData[] = ['data' => form_hidden("id[$row->id][$concorrencia->id_concorrente]", $concorrencia->id) . form_dropdown("desempenho[$row->id][$concorrencia->id_concorrente]", ['--', 1, 2, 3, 4, 5, 6, 7, 8, 9, 10], $concorrencia->desempenho, 'class="form-control"')];
            }
            if ($i == 0) {
                $thead1[] = ['data' => '<strong>Desempenhos</strong>', 'colspan' => count($thead2), 'class' => 'active text-center'];
            }
            if ($dimensaoAtual != $row->dimensao) {
                $pesoDesempenho[] = [
                    ['data' => '<h4 style="margin-top: 5px;margin-bottom: 5px;"><strong>' . $row->dimensao . '</strong></h4>', 'colspan' => count($rowData), 'class' => 'active'],
                ];
                $pesoDesempenho[] = $thead2;
            }
            $dimensaoAtual = $row->dimensao;
            $pesoDesempenho[] = $rowData;
        }

        $this->table->add_row($thead1);

        foreach ($pesoDesempenho as $row) {
            $this->table->add_row($row);
        }

        $table = $this->table->generate();

        echo json_encode(['table' => $table]);
    }

    //--------------------------------------------------------------------

    public function visualizar_consolidacao()
    {
        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $thead1 = [
            ['data' => '<strong>Fatores em análise</strong>', 'colspan' => '2', 'class' => 'active text-center'],
        ];
        $thead2 = [
            ['data' => '<strong>Critério</strong>', 'class' => 'active', 'style' => 'width: 100%;'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
        ];

        $rows = $this->montarConcorrencias($this->input->post('id_analise'));

        $pesoDesempenho = [];
        $dimensaoAtual = null;
        $dimensoes = $rows['dimensoes'];
        $qtdeDimensoes = 0;
        $totalProdutos = $rows['produtos'];
        $totalGeral = $rows['concorrentes'];
        $totalPeso = 0;

        foreach ($rows['criterios'] as $i => $row) {
            $qtdeDimensoes += 1;
            $rowData = [
                ['data' => $row->nome],
                ['data' => $row->peso, 'class' => 'text-center'],
            ];
            $totalPeso += $row->peso;
            foreach ($row->concorrencias as $k => $concorrencia) {
                if ($i == 0) {
                    $thead1[] = ['data' => '<strong>Concorrente' . ($k + 1) . '</strong>', 'colspan' => 2, 'class' => 'active text-center'];
                    $thead2[] = ['data' => '<strong>Desempenho</strong>', 'class' => 'active text-center'];
                    $thead2[] = ['data' => '<strong>Resultado</strong>', 'class' => 'active text-center'];
                }
                $rowData[] = ['data' => $concorrencia->desempenho, 'class' => 'text-center'];
                $rowData[] = ['data' => str_replace('.', ',', $concorrencia->resultado), 'class' => 'text-center'];
                $totalProdutos[$row->id_dimensao][$concorrencia->id_concorrente] += $concorrencia->resultado;
                $totalGeral[$concorrencia->id_concorrente] += $concorrencia->resultado;
            }
            if ($dimensaoAtual != $row->dimensao) {
                $pesoDesempenho[] = [
                    ['data' => '<h4 style="margin-top: 5px;margin-bottom: 5px;"><strong>' . $row->dimensao . '</strong></h4>', 'colspan' => count($rowData), 'class' => 'active'],
                ];
                $pesoDesempenho[] = $thead2;
            }

            $dimensaoAtual = $row->dimensao;
            $pesoDesempenho[] = $rowData;

            if ($dimensoes[$row->id_dimensao] == $qtdeDimensoes) {
                $rowTotalProdutos = [
                    ['data' => '<strong>Total produtos</strong>', 'class' => 'active text-center'],
                    ['data' => '<strong>' . $totalPeso . '</strong>', 'class' => 'active text-center'],
                ];
                foreach ($totalProdutos[$row->id_dimensao] as $totalProduto) {
                    $rowTotalProdutos[] = ['data' => '', 'class' => 'active'];
                    $rowTotalProdutos[] = ['data' => '<strong>' . number_format($totalProduto, 2, ',', '.') . '</strong>', 'class' => 'active text-center'];
                }

                $pesoDesempenho[] = $rowTotalProdutos;
                $totalPeso = 0;
                $qtdeDimensoes = 0;
            }
        }

        $this->table->add_row($thead1);

        foreach ($pesoDesempenho as $row) {
            $this->table->add_row($row);
        }

        $rowTotalGeral = [['data' => '<h4 style="margin-top: 5px;margin-bottom: 5px;"><strong>Total geral</strong></h4>', 'colspan' => 2, 'class' => 'active']];
        foreach ($totalGeral as $total) {
            $rowTotalGeral[] = ['data' => '<h4 style="margin-top: 5px;margin-bottom: 5px;"><strong>' . number_format($total, 2, ',', '.') . '</strong></h4>', 'colspan' => 2, 'class' => 'active text-right'];
        }

        $this->table->add_row($rowTotalGeral);

        $table = $this->table->generate();

        echo json_encode(['table' => $table]);
    }

    //--------------------------------------------------------------------

    private function montarConcorrencias($idAnalise): array
    {
        $this->load->model('analise_multicriterio_dimensao_model', 'AnaliseMulticriterioDimensaoModel');
        $this->load->model('analise_multicriterio_criterio_model', 'AnaliseMulticriterioCriterioModel');

        $criterios = $this->AnaliseMulticriterioCriterioModel
            ->select('a.id, a.id_dimensao, b.nome AS dimensao, a.nome, a.peso', false)
            ->from($this->AnaliseMulticriterioCriterioModel->getTable() . ' a')
            ->join($this->AnaliseMulticriterioDimensaoModel->getTable() . ' b', 'b.id = a.id_dimensao')
            ->where('b.id_analise', $idAnalise)
            ->group_by('a.id')
            ->findAll();

        $this->load->model('analise_multicriterio_concorrente_model', 'AnaliseMulticriterioConcorrenteModel');

        $concorrentes = $this->AnaliseMulticriterioConcorrenteModel
            ->where('id_analise', $idAnalise)
            ->order_by('nome', 'asc')
            ->findAll();

        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        $this->load->model('analise_multicriterio_concorrencia_model', 'AnaliseMulticriterioConcorrenciaModel');

        $concorrencias = $this->AnaliseMulticriterioCriterioModel
            ->select('e.id, a.id AS id_criterio, d.id AS id_concorrente, e.desempenho, e.resultado')
            ->from($this->AnaliseMulticriterioCriterioModel->getTable() . ' a')
            ->join($this->AnaliseMulticriterioDimensaoModel->getTable() . ' b', 'b.id = a.id_dimensao')
            ->join($this->AnaliseMulticriterioModel->getTable() . ' c', 'c.id = b.id_analise')
            ->join($this->AnaliseMulticriterioConcorrenteModel->getTable() . ' d', 'd.id_analise = c.id')
            ->join($this->AnaliseMulticriterioConcorrenciaModel->getTable() . ' e', 'e.id_criterio = a.id AND e.id_concorrente = d.id', 'left')
            ->where('c.id', $idAnalise)
            ->group_by(['e.id', 'a.id', 'd.id'])
            ->findAll();

        $dataConcorrencias = [];
        foreach ($concorrencias as $concorrencia) {
            $dataConcorrencias[$concorrencia->id_criterio][$concorrencia->id_concorrente] = $concorrencia;
        }

        $dimensoes = array_column($criterios ?? [], 'id_dimensao');
        $dimensoes = array_combine($dimensoes, array_pad([], count($dimensoes), 0));
        $produtos = $dimensoes;

        $rowConcorrentes = array_combine(array_column($concorrentes ?? [], 'id'), array_pad([], count($concorrentes), 0));
        foreach ($produtos as &$produto) {
            $produto = $rowConcorrentes;
        }

        foreach ($criterios as $criterio) {
            $rowConcorrencias = [];
            foreach ($concorrentes as $concorrente) {
                $row = new stdClass();
                $row->id = $dataConcorrencias[$criterio->id][$concorrente->id]->id ?? null;
                $row->id_concorrente = $dataConcorrencias[$criterio->id][$concorrente->id]->id_concorrente ?? $concorrente->id;
                $row->desempenho = $dataConcorrencias[$criterio->id][$concorrente->id]->desempenho ?? null;
                $row->resultado = $dataConcorrencias[$criterio->id][$concorrente->id]->resultado ?? null;
                $rowConcorrencias[] = $row;
            }
            $criterio->concorrencias = $rowConcorrencias;
            $dimensoes[$criterio->id_dimensao] += 1;
        }

        return [
            'criterios' => $criterios,
            'concorrentes' => $rowConcorrentes,
            'dimensoes' => $dimensoes,
            'produtos' => $produtos,
        ];
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        echo $this->AnaliseMulticriterioModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        echo $this->AnaliseMulticriterioModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseMulticriterio', $this->input->post());

        $this->AnaliseMulticriterioModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseMulticriterioModel->setValidationLabel('data', 'Data');
        $this->AnaliseMulticriterioModel->setValidationLabel('descricao', 'Descrição');

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_save_dimensao()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseMulticriterioDimensao', $this->input->post());

        $this->load->model('analise_multicriterio_dimensao_model', 'AnaliseMulticriterioDimensaoModel');

        $this->AnaliseMulticriterioDimensaoModel->setValidationLabel('nome', 'Nome Critério');
        $this->AnaliseMulticriterioDimensaoModel->setValidationLabel('descricao', 'Descrição');

        echo $this->AnaliseMulticriterioDimensaoModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_criterio()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseMulticriterioCriterio', $this->input->post());

        $this->load->model('analise_multicriterio_criterio_model', 'AnaliseMulticriterioCriterioModel');

        $this->AnaliseMulticriterioCriterioModel->setValidationLabel('nome', 'Nome Critério');
        $this->AnaliseMulticriterioCriterioModel->setValidationLabel('id_dimensao', 'Dimensão');
        $this->AnaliseMulticriterioCriterioModel->setValidationLabel('descricao', 'Descrição');

        echo $this->AnaliseMulticriterioCriterioModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_peso_desempenho()
    {
        $pesosDimensoes = $this->input->post('peso');
        if (empty($pesosDimensoes)) {
            exit(json_encode(['erro' => 'Nenhum critério cadastrado.']));
        }

        $dimensoesOrdem = array_combine(array_keys($pesosDimensoes), range(1, count($pesosDimensoes)));

        $this->load->model('analise_multicriterio_criterio_model', 'AnaliseMulticriterioCriterioModel');

        $this->db->trans_start();

        foreach ($pesosDimensoes as $idDimensao => $pesos) {
            if (array_sum($pesos) > 100) {
                exit(json_encode(['erro' => "A soma dos pesos na Dimensão $dimensoesOrdem[$idDimensao] não pode ser acima de 100."]));
            }
            foreach ($pesos as $id => $peso) {
                $this->AnaliseMulticriterioCriterioModel->update($id, ['peso' => $peso ?: null]);
            }
        }

        $criterios = $this->AnaliseMulticriterioCriterioModel->findAll();
        $pesosCriterios = array_column($criterios, 'peso', 'id');

        $desempenhosCriterios = $this->input->post('desempenho');
        $idConcorrencia = $this->input->post('id');

        $this->load->model('analise_multicriterio_concorrencia_model', 'AnaliseMulticriterioConcorrenciaModel');

        foreach ($desempenhosCriterios as $idCriterio => $concorrentes) {
            foreach ($concorrentes as $idConcorrente => $desempenho) {
                $data = [
                    'id' => $idConcorrencia[$idCriterio][$idConcorrente] ?? null,
                    'id_criterio' => $idCriterio,
                    'id_concorrente' => $idConcorrente,
                    'desempenho' => $desempenho ?: null,
                ];
                if ($data['desempenho'] and $pesosCriterios[$idCriterio]) {
                    $data['resultado'] = ($data['desempenho'] * $pesosCriterios[$idCriterio]) / 100;
                    $this->AnaliseMulticriterioConcorrenciaModel->save($data);
                } elseif ($data['id']) {
                    $this->AnaliseMulticriterioConcorrenciaModel->delete($data['id']);
                }
            }
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_concorrente()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseMulticriterioConcorrente', $this->input->post());

        $this->load->model('analise_multicriterio_concorrente_model', 'AnaliseMulticriterioConcorrenteModel');

        $this->AnaliseMulticriterioConcorrenteModel->setValidationLabel('nome', 'Nome Concorrente');

        echo $this->AnaliseMulticriterioConcorrenteModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_multicriterio_model', 'AnaliseMulticriterioModel');
        echo $this->AnaliseMulticriterioModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_dimensao()
    {
        $this->load->model('analise_multicriterio_dimensao_model', 'AnaliseMulticriterioDimensaoModel');
        echo $this->AnaliseMulticriterioDimensaoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_criterio()
    {
        $this->load->model('analise_multicriterio_criterio_model', 'AnaliseMulticriterioCriterioModel');
        echo $this->AnaliseMulticriterioCriterioModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_concorrente()
    {
        $this->load->model('analise_multicriterio_concorrente_model', 'AnaliseMulticriterioConcorrenteModel');
        echo $this->AnaliseMulticriterioConcorrenteModel->deleteOrFail($this->input->post('id'));
    }
}
