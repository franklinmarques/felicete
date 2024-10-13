<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_efe extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];
        $this->load->view('analises_efe', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_efe_model', 'AnaliseEfeModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseEfeModel->getTable());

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
                '<button class="btn btn-sm btn-info" onclick="editAnaliseEfe(\'' . $row->id . '\')" title="Editar análise EFE"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseEfe(\'' . $row->id . '\')" title="Excluir análise EFE"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addAmbienteExterno(\'' . $row->id . '\')" title="Riscos/Oportunidades">Riscos/Oportunidades</button>
                 <button class="btn btn-sm btn-info" onclick="editPesoImpacto(\'' . $row->id . '\')" title="Peso/impacto">Peso/impacto</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarConsolidacao(\'' . $row->id . '\')" title="Consolidação EFE">Consolidação EFE</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_ambiente_externo()
    {
        $this->load->model('analise_efe_model', 'AnaliseEfeModel');
        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');

        $query = $this->db
            ->select('b.nome, b.data, a.status, a.risco_oportunidade, a.id')
            ->join($this->AnaliseEfeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->where('a.status', $this->input->post('status'))
            ->get($this->AnaliseEfeAmbienteModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'risco_oportunidade'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $status = $this->AnaliseEfeAmbienteModel::STATUS;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $status[$row->status] ?? null,
                $row->risco_oportunidade,
                '<button class="btn btn-sm btn-info" onclick="editAmbienteExterno(\'' . $row->id . '\')" title="Editar ambiente externo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAmbienteExterno(\'' . $row->id . '\')" title="Excluir ambiente externo"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $ambientesExternos = $this->AnaliseEfeAmbienteModel
            ->select('a.id, a.risco_oportunidade')
            ->from($this->AnaliseEfeAmbienteModel->getTable() . ' a')
            ->join($this->AnaliseEfeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', $this->input->post('status'))
            ->group_by('a.risco_oportunidade')
            ->order_by('a.risco_oportunidade', 'asc')
            ->findAll();

        $output->id_ambientes_externos = form_multiselect('', array_column($ambientesExternos ?? [], 'risco_oportunidade', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_efe_model', 'AnaliseEfeModel');
        $data = $this->AnaliseEfeModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_ambiente_externo(): bool
    {
        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');
        $data = $this->AnaliseEfeAmbienteModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_peso_impacto(): bool
    {
        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');
        $oportunidades = $this->AnaliseEfeAmbienteModel
            ->select('id, risco_oportunidade, peso, impacto, probabilidade_ocorrencia')
            ->where('id_analise', $this->input->post('id_analise'))
            ->where('status', 1)
            ->group_by('risco_oportunidade')
            ->order_by('risco_oportunidade', 'asc')
            ->findAll();

        $riscos = $this->AnaliseEfeAmbienteModel
            ->select('id, risco_oportunidade, peso, impacto, probabilidade_ocorrencia')
            ->where('id_analise', $this->input->post('id_analise'))
            ->where('status', 0)
            ->group_by('risco_oportunidade')
            ->order_by('risco_oportunidade', 'asc')
            ->findAll();

        $data = [
            'oportunidades' => [],
            'riscos' => [],
        ];

        foreach ($oportunidades as $oportunidade) {
            $data['oportunidades'][] = [
                $oportunidade->risco_oportunidade,
                '<div class="input-group">' . form_input("peso[$oportunidade->id]", $oportunidade->peso, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
                form_dropdown("impacto[$oportunidade->id]", ['--', 1, 2, 3, 4, 5], $oportunidade->impacto, 'class="form-control"'),
                '<div class="input-group">' . form_input("probabilidade_ocorrencia[$oportunidade->id]", $oportunidade->probabilidade_ocorrencia, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
            ];
        }

        foreach ($riscos as $risco) {
            $data['riscos'][] = [
                $risco->risco_oportunidade,
                '<div class="input-group">' . form_input("peso[$risco->id]", $risco->peso, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
                form_dropdown("impacto[$risco->id]", ['--', 1, 2, 3, 4, 5], $risco->impacto, 'class="form-control"'),
                '<div class="input-group">' . form_input("probabilidade_ocorrencia[$risco->id]", $risco->probabilidade_ocorrencia, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
            ];
        }

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_consolidacao()
    {
        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');
        $ambientes = $this->AnaliseEfeAmbienteModel
            ->select('risco_oportunidade, status, peso, impacto, probabilidade_ocorrencia, resultado')
            ->where('id_analise', $this->input->post('id_analise'))
            ->group_by(['status', 'risco_oportunidade'])
            ->order_by('status', 'desc')
            ->order_by('risco_oportunidade', 'asc')
            ->findAll();

        $oportunidades = [];
        $riscos = [];
        $resultadosOportunidades = 0;
        $resultadosRiscos = 0;

        foreach ($ambientes as $ambiente) {
            if ($ambiente->status) {
                $oportunidades[] = $ambiente;
                $resultadosOportunidades += $ambiente->resultado;
            } else {
                $riscos[] = $ambiente;
                $resultadosRiscos += $ambiente->resultado;
            }
        }

        $totalOportunidades = str_replace('.', ',', $resultadosOportunidades);
        $totalRiscos = str_replace('.', ',', $resultadosRiscos);
        $total = str_replace('.', ',', $resultadosOportunidades - $resultadosRiscos);

        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $this->table->add_row([
            ['data' => '<strong>Oportunidades</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Probabilidade de ocorrência</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($oportunidades) {
            foreach ($oportunidades as $oportunidade) {
                $this->table->add_row(
                    $oportunidade->risco_oportunidade,
                    $oportunidade->peso,
                    $oportunidade->impacto,
                    $oportunidade->probabilidade_ocorrencia,
                    str_replace('.', ',', (float)$oportunidade->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhuma oportunidade encontrada.', 'colspan' => 5, 'class' => 'text-center']);
        }

        $this->table->add_row(
            ['data' => '<strong>Resultado das oportunidades</strong>', 'colspan' => 4, 'class' => 'text-right'],
            "<strong>$totalOportunidades</strong>",
        );

        $this->table->add_row([
            ['data' => '<strong>Riscos</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Probabilidade de ocorrência</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($riscos) {
            foreach ($riscos as $risco) {
                $this->table->add_row(
                    $risco->risco_oportunidade,
                    $risco->peso,
                    $risco->impacto,
                    $risco->probabilidade_ocorrencia,
                    str_replace('.', ',', (float)$risco->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhum risco encontrado.', 'colspan' => 5, 'class' => 'text-center']);
        }

        $this->table->add_row(
            ['data' => '<strong>Resultado dos riscos</strong>', 'colspan' => 4, 'class' => 'text-right'],
            "<strong>$totalRiscos</strong>",
        );

        $this->table->add_row(
            ['data' => '<h5><strong>Resultado geral</strong></h5>', 'colspan' => 4, 'class' => 'text-right active'],
            ['data' => "<h5><strong>$total</strong></h5>", 'class' => 'active'],
        );

        $table = $this->table->generate();

        echo json_encode(['table' => $table]);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_efe_model', 'AnaliseEfeModel');
        echo $this->AnaliseEfeModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_efe_model', 'AnaliseEfeModel');
        echo $this->AnaliseEfeModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');
        $data = $this->entities->create('AnaliseEfe', $this->input->post());
        $this->AnaliseEfeModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseEfeModel->setValidationLabel('data', 'Data');
        $this->AnaliseEfeModel->setValidationLabel('descricao', 'Descrição');
        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_save_ambiente_externo()
    {
        $post = $this->input->post();
        if (!empty($post['id_ambientes_externos']) == false) {
            $post['id_ambientes_externos'] = [];
        }
        $ambientesExternos = [];
        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');
        if (strlen($post['risco_oportunidade']) > 0) {
            $oldData = $this->AnaliseEfeAmbienteModel
                ->where('id', $post['id'])
                ->where('risco_oportunidade !=', $post['risco_oportunidade'])
                ->first();

            if ($oldData and in_array($post['id'], $post['id_ambientes_externos'])) {
                $ambientesExternos[] = $post['risco_oportunidade'];
                unset($post['id_ambientes_externos'][$post['id']]);
            } else {
                $ambientesExternos[$post['id']] = $post['risco_oportunidade'];
            }
        }
        if (!empty($post['id_ambientes_externos'])) {
            $this->load->model('analise_efe_model', 'AnaliseEfeModel');
            $newData = $this->db
                ->select('c.id, a.risco_oportunidade')
                ->join($this->AnaliseEfeModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseEfeAmbienteModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_ambientes_externos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseEfeAmbienteModel->getTable() . ' a')
                ->result_array();

            foreach ($newData as $newRow) {
                $ambientesExternos[$newRow['id']] = $newRow['risco_oportunidade'];
            }
        }
        unset($post['id_ambientes_externos']);
        unset($post['id']);
        $collection = [];
        $this->load->library('entities');
        foreach ($ambientesExternos as $id => $riscoOportunidade) {
            $post['id'] = $id;
            $post['risco_oportunidade'] = $riscoOportunidade;
            $collection[] = $this->entities->create('AnaliseEfeAmbiente', $post);
        }

        if (empty($collection)) {
            exit(json_encode(['erro' => 'Nenhum risco/oportunidade fornecido.']));
        }

        $this->AnaliseEfeAmbienteModel->setValidationLabel('status', 'Risco/Oportunidade');
        $this->AnaliseEfeAmbienteModel->setValidationLabel('risco_oportunidade', 'Risco/Oportunidade A Ser Analisado');

        foreach ($collection as $data) {
            $this->AnaliseEfeAmbienteModel->saveOrFail($data);
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_peso_impacto(): bool
    {
        $pesos = $this->input->post('peso');
        if (empty($pesos)) {
            exit(json_encode(['erro' => 'Nenhum ambiente externo cadastrado.']));
        }
        $impactos = $this->input->post('impacto');
        $probabilidadesOcorrencia = $this->input->post('probabilidade_ocorrencia');

        $this->load->library('entities');

        $collection = [];
        foreach ($pesos as $id => $peso) {
            $post = [
                'id' => $id,
                'peso' => $peso,
                'impacto' => $impactos[$id],
                'probabilidade_ocorrencia' => $probabilidadesOcorrencia[$id],
                'resultado' => null,
            ];
            if (strlen($peso) > 0 and strlen($impactos[$id]) > 0 and strlen($probabilidadesOcorrencia[$id]) > 0) {
                $post['resultado'] = round(($peso * $impactos[$id]) / 100 * max($probabilidadesOcorrencia[$id], 1), 2);
            }

            $collection[] = $this->entities->create('AnaliseEfeAmbiente', $post);
        }

        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');

        $this->AnaliseEfeAmbienteModel->setValidationLabel('peso', 'Peso');
        $this->AnaliseEfeAmbienteModel->setValidationLabel('impacto', 'Impacto');
        $this->AnaliseEfeAmbienteModel->setValidationLabel('probabilidade_ocorrencia', 'Probabilidade de Ocorrência');

        foreach ($collection as $data) {
            $this->AnaliseEfeAmbienteModel->updateOrFail($data->id, $data);
        }
        return $this->respondUpdated();
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_efe_model', 'AnaliseEfeModel');
        echo $this->AnaliseEfeModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambientes_externos()
    {
        $idAmbientesExternos = $this->input->post('id_ambientes_externos');
        if (empty($idAmbientesExternos)) {
            exit(json_encode(['erro' => 'Nenhum risco/oportunidade fornecido para exclusão.']));
        }

        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');

        echo $this->AnaliseEfeAmbienteModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('risco_oportunidade', $idAmbientesExternos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambiente_externo()
    {
        $this->load->model('analise_efe_ambiente_model', 'AnaliseEfeAmbienteModel');
        echo $this->AnaliseEfeAmbienteModel->deleteOrFail($this->input->post('id'));
    }
}
