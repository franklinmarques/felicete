<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_percepcao extends MY_Controller
{
    public function index()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');

        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipos_analise' => ['' => 'selecione...'] + $this->AnalisePercepcaoModel::TIPOS_POR_EXTENSO,
        ];

        $this->load->view('analises_percepcao', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');

        $query = $this->db
            ->select('nome, data, tipo, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnalisePercepcaoModel->getTable());

        $config = [
            'search' => ['nome', 'descricao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $tiposAnalise = $this->AnalisePercepcaoModel::TIPOS;

        $data = [];

        foreach ($output->data as $row) {
            if ($row->tipo == 'G') {
                $btnGrupo = '<button class="btn btn-sm btn-info" onclick="gerenciarGrupos(\'' . $row->id . '\')" title="Grupos">Grupos</button>';
            } else {
                $btnGrupo = '<button class="btn btn-sm btn-info" disabled title="Grupos">Grupos</button>';
            }

            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $tiposAnalise[$row->tipo] ?? null,
                '<button class="btn btn-sm btn-info" onclick="editAnalisePercepcao(\'' . $row->id . '\')" title="Editar análise de percepção"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnalisePercepcao(\'' . $row->id . '\')" title="Excluir análise de percepção"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarAtributos(\'' . $row->id . '\')" title="Atributos">Atributos</button>
                 <button class="btn btn-sm btn-info" onclick="gerenciarConcorrentes(\'' . $row->id . '\')" title="Concorrentes">Concorrentes</button> ' .
                $btnGrupo .
                ' <button class="btn btn-sm btn-info" onclick="editPontuacoes(\'' . $row->id . '\')" title="Pontuação">Pontuação</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarMapaConsolidado(\'' . $row->id . '\')" title="Mapa consolidado">Mapa consolidado</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_atributos()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');

        $query = $this->db
            ->select('b.nome AS analise, b.data, a.nome, a.id')
            ->join($this->AnalisePercepcaoModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnalisePercepcaoAtributoModel->getTable() . ' a');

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
                '<button class="btn btn-sm btn-info" onclick="editAtributo(\'' . $row->id . '\')" title="Editar atributo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAtributo(\'' . $row->id . '\')" title="Excluir atributo"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $descritivosSuperiores = $this->AnalisePercepcaoAtributoModel::DESCRITIVOS_SUPERIORES;
        $descritivosSuperiores = ['' => 'selecione...'] + array_combine($descritivosSuperiores, $descritivosSuperiores);
        $output->descritivos_superiores = form_dropdown('', $descritivosSuperiores);

        $descritivosInferiores = $this->AnalisePercepcaoAtributoModel::DESCRITIVOS_INFERIORES;
        $descritivosInferiores = ['' => 'selecione...'] + array_combine($descritivosInferiores, $descritivosInferiores);
        $output->descritivos_inferiores = form_dropdown('', $descritivosInferiores);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_concorrentes()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');

        $query = $this->db
            ->select('b.nome AS analise, b.data, a.nome, a.id')
            ->join($this->AnalisePercepcaoModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnalisePercepcaoConcorrenteModel->getTable() . ' a');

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
                '<button class="btn btn-sm btn-info" onclick="editConcorrente(\'' . $row->id . '\')" title="Editar concorrente"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteConcorrente(\'' . $row->id . ')" title="Excluir concorrente"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_grupos()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        $this->load->model('analise_percepcao_grupo_model', 'AnalisePercepcaoGrupoModel');

        $query = $this->db
            ->select('b.nome AS analise, a.nome, a.id')
            ->join($this->AnalisePercepcaoModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnalisePercepcaoGrupoModel->getTable() . ' a');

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
                '<button class="btn btn-sm btn-info" onclick="editGrupo(\'' . $row->id . '\')" title="Editar grupo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteGrupo(\'' . $row->id . '\')" title="Excluir grupo"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');

        $concorrentes = $this->AnalisePercepcaoConcorrenteModel
            ->select('a.id, a.nome')
            ->from($this->AnalisePercepcaoConcorrenteModel->getTable() . ' a')
            ->join($this->AnalisePercepcaoModel->getTable() . ' b', 'b.id = a.id_analise')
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
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        $data = $this->AnalisePercepcaoModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_atributo(): bool
    {
        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');
        $data = $this->AnalisePercepcaoAtributoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_concorrente(): bool
    {
        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');
        $data = $this->AnalisePercepcaoConcorrenteModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_grupo(): bool
    {
        $this->load->model('analise_percepcao_grupo_model', 'AnalisePercepcaoGrupoModel');

        $data = $this->AnalisePercepcaoGrupoModel->findOrFail($this->input->post('id'));

        $this->load->model('analise_percepcao_grupo_concorrente_model', 'AnalisePercepcaoGrupoConcorrenteModel');

        $GruposConcorrentes = $this->AnalisePercepcaoGrupoConcorrenteModel
            ->select('id_concorrente')
            ->where('id_grupo', $data->id)
            ->findAll();

        $data->id_concorrentes = array_column($GruposConcorrentes, 'id_concorrente');

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_pontuacoes()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');

        $analise = $this->AnalisePercepcaoModel->findOne($this->input->post('id_analise'));
        if (empty($analise)) {
            exit(json_encode(['erro' => 'Análise não encontrada.']));
        }

        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');

        $atributos = $this->AnalisePercepcaoAtributoModel
            ->where('id_analise', $analise->id)
            ->order_by('nome', 'asc')
            ->findAll();

        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');
        $this->load->model('analise_percepcao_grupo_model', 'AnalisePercepcaoGrupoModel');

        if ($analise->tipo == 'G') {
            $grupos = $this->AnalisePercepcaoGrupoModel
                ->where('id_analise', $analise->id)
                ->findAll();
        } else {
            $grupos = $this->AnalisePercepcaoConcorrenteModel
                ->where('id_analise', $analise->id)
                ->findAll();
        }

        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $thead = [
            ['data' => '<strong>Atributos</strong>', 'class' => 'active text-center', 'style' => 'width: 100%;'],
        ];
        foreach ($grupos as $grupo) {
            $thead[] = ['data' => '<strong>' . $grupo->nome . '</strong>', 'class' => 'active text-center'];
        }

        $this->table->set_heading($thead);

        $dataPontuacoes = [];

        $this->load->model('analise_percepcao_pontuacao_model', 'AnalisePercepcaoPontuacaoModel');

        if ($analise->tipo == 'G') {
            $pontuacoes = $this->AnalisePercepcaoAtributoModel
                ->select('d.id, a.id AS id_atributo, c.id AS id_grupo, d.pontuacao')
                ->from($this->AnalisePercepcaoAtributoModel->getTable() . ' a')
                ->join($this->AnalisePercepcaoModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnalisePercepcaoGrupoModel->getTable() . ' c', 'c.id_analise = b.id')
                ->join($this->AnalisePercepcaoPontuacaoModel->getTable() . ' d', 'd.id_atributo = a.id AND d.id_grupo = c.id', 'left')
                ->where('b.id', $this->input->post('id_analise'))
                ->group_by(['d.id', 'a.id', 'c.id'])
                ->findAll();

            foreach ($pontuacoes as $pontuacao) {
                $dataPontuacoes[$pontuacao->id_atributo][$pontuacao->id_grupo] = $pontuacao;
            }
        } else {
            $pontuacoes = $this->AnalisePercepcaoAtributoModel
                ->select('d.id, a.id AS id_atributo, c.id AS id_concorrente, d.pontuacao')
                ->from($this->AnalisePercepcaoAtributoModel->getTable() . ' a')
                ->join($this->AnalisePercepcaoModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnalisePercepcaoConcorrenteModel->getTable() . ' c', 'c.id_analise = b.id')
                ->join($this->AnalisePercepcaoPontuacaoModel->getTable() . ' d', 'd.id_atributo = a.id AND d.id_concorrente = c.id', 'left')
                ->where('b.id', $this->input->post('id_analise'))
                ->group_by(['d.id', 'a.id', 'c.id'])
                ->findAll();

            foreach ($pontuacoes as $pontuacao) {
                $dataPontuacoes[$pontuacao->id_atributo][$pontuacao->id_concorrente] = $pontuacao;
            }
        }

        $campoPontuacoes = range(10, -10);
        $campoPontuacoes = ['' => '--'] + array_combine($campoPontuacoes, $campoPontuacoes);
        $campoIdGrupo = $analise->tipo == 'G' ? 'id_grupo' : 'id_concorrente';

        foreach ($atributos as $atributo) {
            $rowData = [
                ['data' => $atributo->nome],
            ];
            foreach ($grupos as $grupo) {
                $id = $dataPontuacoes[$atributo->id][$grupo->id]->id ?? null;
                $idGrupo = $dataPontuacoes[$atributo->id][$grupo->id]->{$campoIdGrupo} ?? $grupo->id;
                $valorPontuacao = $dataPontuacoes[$atributo->id][$grupo->id]->pontuacao ?? null;
                $rowData[] = ['data' => form_hidden("id[$atributo->id][$idGrupo]", $id) . form_dropdown("pontuacao[$atributo->id][$idGrupo]", $campoPontuacoes, $valorPontuacao, 'class="form-control" style="min-width: 66px;"')];
            }
            $this->table->add_row($rowData);
        }

        $table = $this->table->generate();

        echo json_encode(['table' => $table]);
    }

    //--------------------------------------------------------------------

    public function visualizar_mapa_consolidado(): ?string
    {
        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');

        $atributos = $this->AnalisePercepcaoAtributoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->order_by('nome', 'asc')
            ->findAll();

        $atributos = ['' => 'selecione...'] + array_column($atributos, 'nome', 'id');

        $data = ['atributos' => form_dropdown('', $atributos)];

        return $this->format($data);
    }

    //--------------------------------------------------------------------

    public function montar_mapa_consolidado()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');

        $analise = $this->AnalisePercepcaoModel->findOne($this->input->post('id_analise'));
        if (empty($analise)) {
            exit(json_encode(['erro' => 'Análise não encontrada.']));
        }

        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');
        $this->load->model('analise_percepcao_grupo_model', 'AnalisePercepcaoGrupoModel');
        $this->load->model('analise_percepcao_pontuacao_model', 'AnalisePercepcaoPontuacaoModel');

        if ($analise->tipo == 'G') {
            $rows = $this->AnalisePercepcaoGrupoModel
                ->from($this->AnalisePercepcaoGrupoModel->getTable() . ' a')
                ->select('a.id AS id_grupo')
                ->select('b.pontuacao AS pontuacao_x')
                ->select('c.pontuacao AS pontuacao_y')
                ->select('a.nome AS grupo')
                ->join($this->AnalisePercepcaoPontuacaoModel->getTable() . ' b', 'b.id_grupo = a.id')
                ->join($this->AnalisePercepcaoPontuacaoModel->getTable() . ' c', 'c.id_grupo = b.id_grupo')
                ->where('b.id_atributo', $this->input->post('x'))
                ->where('c.id_atributo', $this->input->post('y'))
                ->group_by('a.id')
                ->findAll();
        } else {
            $rows = $this->AnalisePercepcaoConcorrenteModel
                ->from($this->AnalisePercepcaoConcorrenteModel->getTable() . ' a')
                ->select('a.id AS id_grupo')
                ->select('b.pontuacao AS pontuacao_x')
                ->select('c.pontuacao AS pontuacao_y')
                ->select('a.nome AS grupo')
                ->join($this->AnalisePercepcaoPontuacaoModel->getTable() . ' b', 'b.id_concorrente = a.id')
                ->join($this->AnalisePercepcaoPontuacaoModel->getTable() . ' c', 'c.id_concorrente = b.id_concorrente')
                ->where('b.id_atributo', $this->input->post('x'))
                ->where('c.id_atributo', $this->input->post('y'))
                ->group_by('a.id')
                ->findAll();
        }

        $data = [];
        $alphabeticalId = range('A', 'Z');
        foreach ($rows as $k => $row) {
            if (isset($alphabeticalId[$k])) {
                $id = $alphabeticalId[$k];
            } else {
                $overId = $k - count($alphabeticalId);
                $id = $alphabeticalId[$k - $overId] . ($overId / count($alphabeticalId));
            }
            $data[] = [$id, (int)$row->pontuacao_x, (int)$row->pontuacao_y, $row->grupo];
        }

        echo json_encode(['data' => $data]);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        echo $this->AnalisePercepcaoModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        echo $this->AnalisePercepcaoModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnalisePercepcao', $this->input->post());

        $this->AnalisePercepcaoModel->setValidationLabel('nome', 'Nome');
        $this->AnalisePercepcaoModel->setValidationLabel('data', 'Data');
        $this->AnalisePercepcaoModel->setValidationLabel('descricao', 'Descrição');
        $this->AnalisePercepcaoModel->setValidationLabel('tipo', 'Tipo de Análise');

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_save_atributo()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnalisePercepcaoAtributo', $this->input->post());

        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');

        $this->AnalisePercepcaoAtributoModel->setValidationLabel('nome', 'Nome Atributo');
        $this->AnalisePercepcaoAtributoModel->setValidationLabel('descritivo_superior', 'Descritivo de Nível Superior');
        $this->AnalisePercepcaoAtributoModel->setValidationLabel('descritivo_inferior', 'Descritivo de Nível Inferior');

        echo $this->AnalisePercepcaoAtributoModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_concorrente()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnalisePercepcaoConcorrente', $this->input->post());

        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');

        $this->AnalisePercepcaoConcorrenteModel->setValidationLabel('nome', 'Nome Concorrente');

        echo $this->AnalisePercepcaoConcorrenteModel->saveOrFail($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_grupo()
    {
        $post = $this->input->post();
        $concorrentes = $post['id_concorrentes'] ?? [];
        unset($post['id_concorrentes']);

        $this->load->library('entities');
        $data = $this->entities->create('AnalisePercepcaoGrupo', $post);

        $this->load->model('analise_percepcao_grupo_model', 'AnalisePercepcaoGrupoModel');

        $this->AnalisePercepcaoGrupoModel->setValidationLabel('nome', 'Nome Grupo');

        $this->db->trans_start();

        $this->AnalisePercepcaoGrupoModel->saveOrFail($data);

        if (empty($data->id)) {
            $data->id = $this->AnalisePercepcaoGrupoModel->getInsertID();
        }

        $this->load->model('analise_percepcao_grupo_concorrente_model', 'AnalisePercepcaoGrupoConcorrenteModel');

        $grupoConcorrentes = $this->AnalisePercepcaoGrupoConcorrenteModel
            ->select('id_concorrente')
            ->where('id_grupo', $data->id)
            ->findAll();

        $grupoConcorrentes = array_column($grupoConcorrentes ?? [], 'id_concorrente');

        $concorrentesNaoExistentes = array_diff($grupoConcorrentes, $concorrentes);
        if ($concorrentesNaoExistentes) {
            $this->AnalisePercepcaoGrupoConcorrenteModel
                ->where('id_grupo', $data->id)
                ->where_in('id_concorrente', $concorrentesNaoExistentes)
                ->deleteOrFail();
        }

        $concorrentesNovos = array_diff($concorrentes, $grupoConcorrentes);
        foreach ($concorrentesNovos as $concorrenteNovo) {
            $data2 = [
                'id_grupo' => $data->id,
                'id_concorrente' => $concorrenteNovo,
            ];
            $this->AnalisePercepcaoGrupoConcorrenteModel->insertOrFail($data2);
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_pontuacoes()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');

        $analise = $this->AnalisePercepcaoModel->findOne($this->input->post('id_analise'));
        if (empty($analise)) {
            exit(json_encode(['erro' => 'Análise não encontrada.']));
        }

        $idPontuacoes = $this->input->post('id');
        $pontuacoesAtributos = $this->input->post('pontuacao');

        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');
        $this->load->model('analise_percepcao_pontuacao_model', 'AnalisePercepcaoPontuacaoModel');

        foreach ($pontuacoesAtributos as $idAtributo => $concorrentes) {
            $mediaPontuacao = null;
            foreach ($concorrentes as $idConcorrente => $pontuacao) {
                $id = $idPontuacoes[$idAtributo][$idConcorrente] ?? null;
                if (strlen($pontuacao) > 0) {
                    $data = [
                        'id' => $id,
                        'id_atributo' => $idAtributo,
                        'id_concorrente' => $analise->tipo == 'I' ? $idConcorrente : null,
                        'id_grupo' => $analise->tipo == 'G' ? $idConcorrente : null,
                        'pontuacao' => $pontuacao,
                    ];
                    $this->AnalisePercepcaoPontuacaoModel->save($data);
                    $mediaPontuacao += $pontuacao;
                } elseif ($id) {
                    $this->AnalisePercepcaoPontuacaoModel->delete($id);
                }
            }

            if (is_null($mediaPontuacao) == false) {
                $mediaPontuacao = round($mediaPontuacao / max(count($concorrentes), 1), 2);
            }
            $this->AnalisePercepcaoAtributoModel->update($idAtributo, ['media_pontuacao' => $mediaPontuacao]);
        }

        $this->db->trans_complete();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_percepcao_model', 'AnalisePercepcaoModel');
        echo $this->AnalisePercepcaoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_atributo()
    {
        $this->load->model('analise_percepcao_atributo_model', 'AnalisePercepcaoAtributoModel');
        echo $this->AnalisePercepcaoAtributoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_concorrente()
    {
        $this->load->model('analise_percepcao_concorrente_model', 'AnalisePercepcaoConcorrenteModel');
        echo $this->AnalisePercepcaoConcorrenteModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_grupo()
    {
        $this->load->model('analise_percepcao_grupo_model', 'AnalisePercepcaoGrupoModel');
        echo $this->AnalisePercepcaoGrupoModel->deleteOrFail($this->input->post('id'));
    }
}
