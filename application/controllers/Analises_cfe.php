<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_cfe extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];
        $this->load->view('analises_cfe', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_cfe_model', 'AnaliseCfeModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseCfeModel->getTable());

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
                '<button class="btn btn-sm btn-info" onclick="editAnaliseCfe(\'' . $row->id . '\')" title="Editar análise CFE"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseCfe(\'' . $row->id . '\')" title="Excluir análise CFE"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addFatorChave(\'' . $row->id . '\')" title="Fatores chave">Fatores chave</button>
                 <button class="btn btn-sm btn-info" onclick="editPesoImpacto(\'' . $row->id . '\')" title="Peso/impacto">Peso/impacto</button>
                 <button class="btn btn-sm btn-info" onclick="visualizarConsolidacao(\'' . $row->id . '\')" title="Consolidação CFE">Consolidação CFE</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_fator_chave()
    {
        $this->load->model('analise_cfe_model', 'AnaliseCfeModel');
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');

        $query = $this->db
            ->select('b.nome, b.data, a.fator_chave, a.id')
            ->join($this->AnaliseCfeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->get($this->AnaliseCfeFatorChaveSucessoModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'fator_chave'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                dateFormat($row->data),
                $row->fator_chave,
                '<button class="btn btn-sm btn-info" onclick="editFatorChave(\'' . $row->id . '\')" title="Editar fator_chave"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteFatorChave(\'' . $row->id . '\')" title="Excluir fator_chave"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $fatoresChave = $this->AnaliseCfeFatorChaveSucessoModel
            ->select('a.id, a.fator_chave')
            ->from($this->AnaliseCfeFatorChaveSucessoModel->getTable() . ' a')
            ->join($this->AnaliseCfeModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('a.fator_chave')
            ->order_by('a.fator_chave', 'asc')
            ->findAll();

        $output->id_fatores_chave = form_multiselect('', array_column($fatoresChave ?? [], 'fator_chave', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(): bool
    {
        $this->load->model('analise_cfe_model', 'AnaliseCfeModel');
        $data = $this->AnaliseCfeModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_fator_chave(): bool
    {
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');
        $data = $this->AnaliseCfeFatorChaveSucessoModel
            ->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_peso_impacto(): bool
    {
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');
        $fatoresChave = $this->AnaliseCfeFatorChaveSucessoModel
            ->select('id, fator_chave, peso, impacto')
            ->where('id_analise', $this->input->post('id_analise'))
            ->group_by('fator_chave')
            ->order_by('fator_chave', 'asc')
            ->findAll();

        $data = ['fatores_chave' => []];

        foreach ($fatoresChave as $fatorChave) {
            $data['fatores_chave'][] = [
                $fatorChave->fator_chave,
                '<div class="input-group">' . form_input("peso[$fatorChave->id]", $fatorChave->peso, 'class="form-control numero" style="width: 50px;"') . '<span class="input-group-addon">%</span></div>',
                form_dropdown("impacto[$fatorChave->id]", ['--', 1, 2, 3, 4, 5], $fatorChave->impacto, 'class="form-control"'),
            ];
        }

        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function visualizar_consolidacao()
    {
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');
        $fatoresChave = $this->AnaliseCfeFatorChaveSucessoModel
            ->select('fator_chave, peso, impacto, resultado')
            ->where('id_analise', $this->input->post('id_analise'))
            ->group_by('fator_chave')
            ->order_by('fator_chave', 'asc')
            ->findAll();

        $resultadoFatorChave = 0;

        foreach ($fatoresChave as $fatorChave) {
            $resultadoFatorChave += $fatorChave->resultado;
        }

        $total = str_replace('.', ',', $resultadoFatorChave);

        $this->load->library('table');
        $this->table->set_template([
            'table_open' => '<table class="table table-bordered table-condensed" style="width: 100%; margin-bottom: 0;">',
        ]);

        $this->table->add_row([
            ['data' => '<strong>Fatores chave</strong>', 'class' => 'active'],
            ['data' => '<strong>Peso</strong>', 'class' => 'active'],
            ['data' => '<strong>Impacto</strong>', 'class' => 'active'],
            ['data' => '<strong>Resultado</strong>', 'class' => 'active'],
        ]);

        if ($fatoresChave) {
            foreach ($fatoresChave as $fatorChave) {
                $this->table->add_row(
                    $fatorChave->fator_chave,
                    $fatorChave->peso,
                    $fatorChave->impacto,
                    str_replace('.', ',', (float)$fatorChave->resultado)
                );
            }
        } else {
            $this->table->add_row(['data' => 'Nenhum fator chave encontrado.', 'colspan' => 4, 'class' => 'text-center']);
        }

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
        $this->load->model('analise_cfe_model', 'AnaliseCfeModel');
        echo $this->AnaliseCfeModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_cfe_model', 'AnaliseCfeModel');
        echo $this->AnaliseCfeModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');
        $data = $this->entities->create('AnaliseCfe', $this->input->post());
        $this->AnaliseCfeModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseCfeModel->setValidationLabel('data', 'Data');
        $this->AnaliseCfeModel->setValidationLabel('descricao', 'Descrição');
        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_save_fator_chave()
    {
        $post = $this->input->post();
        if (!empty($post['id_fatores_chave']) == false) {
            $post['id_fatores_chave'] = [];
        }
        $fatoresChave = [];
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');
        if (strlen($post['fator_chave']) > 0) {
            $oldData = $this->AnaliseCfeFatorChaveSucessoModel
                ->where('id', $post['id'])
                ->where('fator_chave !=', $post['fator_chave'])
                ->first();

            if ($oldData and in_array($post['id'], $post['id_fatores_chave'])) {
                $fatoresChave[] = $post['fator_chave'];
                unset($post['id_fatores_chave'][$post['id']]);
            } else {
                $fatoresChave[$post['id']] = $post['fator_chave'];
            }
        }
        if (!empty($post['id_fatores_chave'])) {
            $this->load->model('analise_cfe_model', 'AnaliseCfeModel');
            $newData = $this->db
                ->select('c.id, a.fator_chave')
                ->join($this->AnaliseCfeModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseCfeFatorChaveSucessoModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_fatores_chave'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseCfeFatorChaveSucessoModel->getTable() . ' a')
                ->result_array();

            foreach ($newData as $newRow) {
                $fatoresChave[$newRow['id']] = $newRow['fator_chave'];
            }
        }
        unset($post['id_fatores_chave']);
        unset($post['id']);
        $collection = [];
        $this->load->library('entities');
        foreach ($fatoresChave as $id => $pontoFracoForte) {
            $post['id'] = $id;
            $post['fator_chave'] = $pontoFracoForte;
            $collection[] = $this->entities->create('AnaliseCfeFatorChaveSucesso', $post);
        }

        if (empty($collection)) {
            return $this->fail('Nenhum fator chave fornecido.');
        }

        if ($post['id']) {
            $collection[0]->id = $post['id'];
        }

        $this->AnaliseCfeFatorChaveSucessoModel->setValidationLabel('fator_chave', 'Fator Chave A Ser Analisado');

        foreach ($collection as $data) {
            $this->AnaliseCfeFatorChaveSucessoModel->saveOrFail($data);
        }
        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_peso_impacto()
    {
        $pesos = $this->input->post('peso');
        if (empty($pesos)) {
            return $this->fail('Nenhum fator chave cadastrado.');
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
            $collection[] = $this->entities->create('AnaliseCfeFatorChaveSucesso', $post);
        }

        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');

        $this->AnaliseCfeFatorChaveSucessoModel->setValidationLabel('peso', 'Peso');
        $this->AnaliseCfeFatorChaveSucessoModel->setValidationLabel('impacto', 'Impacto');

        foreach ($collection as $data) {
            $this->AnaliseCfeFatorChaveSucessoModel->updateOrFail($data->id, $data);
        }
        return $this->respondUpdated();
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_cfe_model', 'AnaliseCfeModel');
        echo $this->AnaliseCfeModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_fatores_chaves()
    {
        $idFatoresChave = $this->input->post('id_fatores_chave');
        if (empty($idFatoresChave)) {
            return $this->fail('Nenhum fator chave fornecido para exclusão.');
        }
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');
        echo $this->AnaliseCfeFatorChaveSucessoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('fator_chave', $idFatoresChave)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_fator_chave()
    {
        $this->load->model('analise_cfe_fator_chave_sucesso_model', 'AnaliseCfeFatorChaveSucessoModel');
        echo $this->AnaliseCfeFatorChaveSucessoModel->deleteOrFail($this->input->post('id'));
    }
}
