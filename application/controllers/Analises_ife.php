<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_ife extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];
        $this->load->view('analises_ife', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_ife_model', 'AnaliseIfeModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseIfeModel->getTable());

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
                '<button class="btn btn-sm btn-info" onclick="editAnaliseIfe(\'' . $row->id . '\')" title="Editar análise IFE"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseIfe(\'' . $row->id . '\')" title="Excluir análise IFE"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addAmbienteInterno(\'' . $row->id . '\')" title="Pontos fracos/fortes">Pontos fracos/fortes</button>
                 <button class="btn btn-sm btn-info" onclick="editPesoImpacto(\'' . $row->id . '\')" title="Peso/impacto">Peso/impacto</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarConsolidacao(\'' . $row->id . '\')" title="Consolidação IFE">Consolidação IFE</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_ambiente_interno()
    {
        $this->load->model('analise_ife_model', 'AnaliseIfeModel');
        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');

        $query = $this->db
            ->select('b.nome, b.data, a.status, a.ponto_fraco_forte, a.id')
            ->join($this->AnaliseIfeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->where('a.status', $this->input->post('status'))
            ->get($this->AnaliseIfeAmbienteModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'ponto_fraco_forte'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $status = $this->AnaliseIfeAmbienteModel::STATUS;

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $status[$row->status] ?? null,
                $row->ponto_fraco_forte,
                '<button class="btn btn-sm btn-info" onclick="editAmbienteInterno(\'' . $row->id . '\')" title="Editar ambiente interno"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAmbienteInterno(\'' . $row->id . '\')" title="Excluir ambiente interno"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $ambientesInternos = $this->AnaliseIfeAmbienteModel
            ->select('a.id, a.ponto_fraco_forte')
            ->from($this->AnaliseIfeAmbienteModel->getTable() . ' a')
            ->join($this->AnaliseIfeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', $this->input->post('status'))
            ->group_by('a.ponto_fraco_forte')
            ->order_by('a.ponto_fraco_forte', 'asc')
            ->findAll();

        $output->id_ambientes_internos = form_multiselect('', array_column($ambientesInternos ?? [], 'ponto_fraco_forte', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_ife_model', 'AnaliseIfeModel');
        $data = $this->AnaliseIfeModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_ambiente_interno(): bool
    {
        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');
        $data = $this->AnaliseIfeAmbienteModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_peso_impacto(): bool
    {
        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');
        $pontosFortes = $this->AnaliseIfeAmbienteModel
            ->select('id, ponto_fraco_forte, peso, impacto')
            ->where('id_analise', $this->input->post('id_analise'))
            ->where('status', 1)
            ->group_by('ponto_fraco_forte')
            ->order_by('ponto_fraco_forte', 'asc')
            ->findAll();

        $pontosFracos = $this->AnaliseIfeAmbienteModel
            ->select('id, ponto_fraco_forte, peso, impacto')
            ->where('id_analise', $this->input->post('id_analise'))
            ->where('status', 0)
            ->group_by('ponto_fraco_forte')
            ->order_by('ponto_fraco_forte', 'asc')
            ->findAll();

        $data = [
            'pontos_fortes' => [],
            'pontos_fracos' => [],
        ];

        foreach ($pontosFortes as $pontosForte) {
            $data['pontos_fortes'][] = [
                $pontosForte->ponto_fraco_forte,
                '<div class="input-group">' . form_input("peso[$pontosForte->id]", $pontosForte->peso, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
                form_dropdown("impacto[$pontosForte->id]", ['--', 1, 2, 3, 4, 5], $pontosForte->impacto, 'class="form-control"'),
            ];
        }

        foreach ($pontosFracos as $pontosFraco) {
            $data['pontos_fracos'][] = [
                $pontosFraco->ponto_fraco_forte,
                '<div class="input-group">' . form_input("peso[$pontosFraco->id]", $pontosFraco->peso, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
                form_dropdown("impacto[$pontosFraco->id]", ['--', 1, 2, 3, 4, 5], $pontosFraco->impacto, 'class="form-control"'),
            ];
        }

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_consolidacao()
    {
        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');

        $ambientes = $this->AnaliseIfeAmbienteModel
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
        $this->load->model('analise_ife_model', 'AnaliseIfeModel');
        echo $this->AnaliseIfeModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_ife_model', 'AnaliseIfeModel');
        echo $this->AnaliseIfeModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseIfe', $this->input->post());

        $this->AnaliseIfeModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseIfeModel->setValidationLabel('data', 'Data');
        $this->AnaliseIfeModel->setValidationLabel('descricao', 'Descrição');

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_save_ambiente_interno()
    {
        $post = $this->input->post();
        if (!empty($post['id_ambientes_internos']) == false) {
            $post['id_ambientes_internos'] = [];
        }
        $ambientesInternos = [];
        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');
        if (strlen($post['ponto_fraco_forte']) > 0) {
            $oldData = $this->AnaliseIfeAmbienteModel
                ->where('id', $post['id'])
                ->where('ponto_fraco_forte !=', $post['ponto_fraco_forte'])
                ->first();

            if ($oldData and in_array($post['id'], $post['id_ambientes_internos'])) {
                $ambientesInternos[] = $post['ponto_fraco_forte'];
                unset($post['id_ambientes_internos'][$post['id']]);
            } else {
                $ambientesInternos[$post['id']] = $post['ponto_fraco_forte'];
            }
        }
        if (!empty($post['id_ambientes_internos'])) {
            $this->load->model('analise_ife_model', 'AnaliseIfeModel');
            $newData = $this->db
                ->select('c.id, a.ponto_fraco_forte')
                ->join($this->AnaliseIfeModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseIfeAmbienteModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_ambientes_internos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseIfeAmbienteModel->getTable() . ' a')
                ->result_array();

            foreach ($newData as $newRow) {
                $ambientesInternos[$newRow['id']] = $newRow['ponto_fraco_forte'];
            }
        }
        unset($post['id_ambientes_internos']);
        unset($post['id']);
        $collection = [];
        $this->load->library('entities');
        foreach ($ambientesInternos as $id => $pontoFracoForte) {
            $post['id'] = $id;
            $post['ponto_fraco_forte'] = $pontoFracoForte;
            $collection[] = $this->entities->create('AnaliseIfeAmbiente', $post);
        }

        if (empty($collection)) {
            exit(json_encode(['erro' => 'Nenhum ponto fraco/forte fornecido.']));
        }

        if ($post['id']) {
            $collection[0]->id = $post['id'];
        }

        $this->AnaliseIfeAmbienteModel->setValidationLabel('status', 'Ponto Fraco/Forte');
        $this->AnaliseIfeAmbienteModel->setValidationLabel('ponto_fraco_forte', 'Ponto Fraco/Forte A Ser Analisado');

        foreach ($collection as $data) {
            $this->AnaliseIfeAmbienteModel->saveOrFail($data);
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_peso_impacto(): bool
    {
        $pesos = $this->input->post('peso');
        if (empty($pesos)) {
            exit(json_encode(['erro' => 'Nenhum ambiente interno cadastrado.']));
        }
        $impactos = $this->input->post('impacto');

        $this->load->library('entities');

        $collection = [];
        foreach ($pesos as $id => $peso) {
            $post = [
                'id' => $id,
                'peso' => $peso,
                'impacto' => $impactos[$id],
                'resultado' => null,
            ];
            if (strlen($peso) > 0 and strlen($impactos[$id]) > 0) {
                $post['resultado'] = $peso * $impactos[$id];
            }
            $collection[] = $this->entities->create('AnaliseIfeAmbiente', $post);
        }

        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');

        $this->AnaliseIfeAmbienteModel->setValidationLabel('peso', 'Peso');
        $this->AnaliseIfeAmbienteModel->setValidationLabel('impacto', 'Impacto');

        foreach ($collection as $data) {
            $this->AnaliseIfeAmbienteModel->updateOrFail($data->id, $data);
        }
        return $this->respondUpdated();
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_ife_model', 'AnaliseIfeModel');
        echo $this->AnaliseIfeModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambientes_internos()
    {
        $idAmbientesInternos = $this->input->post('id_ambientes_internos');
        if (empty($idAmbientesInternos)) {
            exit(json_encode(['erro' => 'Nenhum ponto fraco/forte fornecido para exclusão.']));
        }

        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');

        echo $this->AnaliseIfeAmbienteModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('ponto_fraco_forte', $idAmbientesInternos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambiente_interno()
    {
        $this->load->model('analise_ife_ambiente_model', 'AnaliseIfeAmbienteModel');
        echo $this->AnaliseIfeAmbienteModel->deleteOrFail($this->input->post('id'));
    }
}
