<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Analises_swot extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];
        $this->load->view('analises_swot', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');

        $query = $this->db
            ->select('nome, data, id')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get($this->AnaliseSwotModel->getTable());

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
                '<button class="btn btn-sm btn-info" onclick="editAnaliseSwot(\'' . $row->id . '\')" title="Editar análise SWOT"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAnaliseSwot(\'' . $row->id . '\')" title="Excluir análise SWOT"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addAmbienteExterno(\'' . $row->id . '\')" title="Oportunidades/riscos">Oportunidades/riscos</button>
                 <button class="btn btn-sm btn-info" onclick="addAmbienteInterno(\'' . $row->id . '\')" title="Pontos fracos/fortes">Pontos fracos/fortes</button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('consolidacoes_swot/gerenciar/' . $row->id) . '" target="_blank" title="Consolidação SWOT">Consolidação SWOT</a>
                 <a class="btn btn-sm btn-info" href="' . site_url('analises_swot/imprimir/' . $row->id) . '" target="_blank" title="Imprimir análise">Imprimir análise</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_ambiente_externo()
    {
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');
        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        $query = $this->db
            ->select('b.nome, b.data, a.status, a.risco_oportunidade, a.id')
            ->join($this->AnaliseSwotModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->where('a.status', $this->input->post('status'))
            ->get($this->AnaliseSwotAmbienteExternoModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'risco_oportunidade'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $status = $this->AnaliseSwotAmbienteExternoModel::STATUS;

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

        $ambientesExternos = $this->AnaliseSwotAmbienteExternoModel
            ->select('a.id, a.risco_oportunidade')
            ->from($this->AnaliseSwotAmbienteExternoModel->getTable() . ' a')
            ->join($this->AnaliseSwotModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.status', $this->input->post('status'))
            ->group_by('a.risco_oportunidade')
            ->order_by('a.risco_oportunidade', 'asc')
            ->findAll();

        $output->id_ambientes_externos = form_multiselect('', array_column($ambientesExternos ?? [], 'risco_oportunidade', 'id'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_ambiente_interno()
    {
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');
        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');

        $query = $this->db
            ->select('b.nome, b.data, a.status, a.ponto_fraco_forte, a.id')
            ->join($this->AnaliseSwotModel->getTable() . ' b', 'b.id = a.id_analise')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.id_analise', $this->input->post('id_analise'))
            ->where('a.status', $this->input->post('status'))
            ->get($this->AnaliseSwotAmbienteInternoModel->getTable() . ' a');

        $config = [
            'search' => ['nome', 'ponto_fraco_forte'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $status = $this->AnaliseSwotAmbienteInternoModel::STATUS;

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

        $ambientesInternos = $this->AnaliseSwotAmbienteInternoModel
            ->select('a.id, a.ponto_fraco_forte')
            ->from($this->AnaliseSwotAmbienteInternoModel->getTable() . ' a')
            ->join($this->AnaliseSwotModel->getTable() . ' b', 'b.id = a.id_analise')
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
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');
        $data = $this->AnaliseSwotModel->findOrFail($this->input->post('id'));
        $data->data = dateFormat($data->data);
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_ambiente_externo(): bool
    {
        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');
        $data = $this->AnaliseSwotAmbienteExternoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_ambiente_interno(): bool
    {
        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');
        $data = $this->AnaliseSwotAmbienteInternoModel->findOrFail($this->input->post('id'));
        return $this->respond($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');
        echo $this->AnaliseSwotModel->insertOrFail($this->setData());
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');
        echo $this->AnaliseSwotModel->updateOrFail($this->input->post('id'), $this->setData());
    }

    //--------------------------------------------------------------------

    private function setData()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseSwot', $this->input->post());

        $this->AnaliseSwotModel->setValidationLabel('nome', 'Nome');
        $this->AnaliseSwotModel->setValidationLabel('data', 'Data');
        $this->AnaliseSwotModel->setValidationLabel('descricao', 'Descrição');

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

        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        if (strlen($post['risco_oportunidade']) > 0) {
            $oldData = $this->AnaliseSwotAmbienteExternoModel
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
            $this->load->model('analise_swot_model', 'AnaliseSwotModel');

            $newData = $this->db
                ->select('c.id, a.risco_oportunidade')
                ->join($this->AnaliseSwotModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseSwotAmbienteExternoModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_ambientes_externos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseSwotAmbienteExternoModel->getTable() . ' a')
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
            $collection[] = $this->entities->create('AnaliseSwotAmbienteExterno', $post);
        }

        if (empty($collection)) {
            exit(json_encode(['erro' => 'Nenhum risco/oportunidade fornecido.']));
        }

        $this->AnaliseSwotAmbienteExternoModel->setValidationLabel('status', 'Risco/Oportunidade');
        $this->AnaliseSwotAmbienteExternoModel->setValidationLabel('avaliacao', 'Risco/Oportunidade A Ser Analisado');

        foreach ($collection as $data) {
            $this->AnaliseSwotAmbienteExternoModel->saveOrFail($data);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save_ambiente_interno()
    {
        $post = $this->input->post();
        if (!empty($post['id_ambientes_internos']) == false) {
            $post['id_ambientes_internos'] = [];
        }
        $ambientesInternos = [];

        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');

        if (strlen($post['ponto_fraco_forte']) > 0) {
            $oldData = $this->AnaliseSwotAmbienteInternoModel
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
            $this->load->model('analise_swot_model', 'AnaliseSwotModel');

            $newData = $this->db
                ->select('c.id, a.ponto_fraco_forte')
                ->join($this->AnaliseSwotModel->getTable() . ' b', 'b.id = a.id_analise')
                ->join($this->AnaliseSwotAmbienteInternoModel->getTable() . ' c', "c.id_analise = b.id AND b.id = '{$post['id_analise']}'", 'left')
                ->where_in('a.id', $post['id_ambientes_internos'] + [0])
                ->where('c.id', null)
                ->group_by('a.id')
                ->get($this->AnaliseSwotAmbienteInternoModel->getTable() . ' a')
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
            $collection[] = $this->entities->create('AnaliseSwotAmbienteInterno', $post);
        }

        if (empty($collection)) {
            exit(json_encode(['erro' => 'Nenhum ponto fraco/forte fornecido.']));
        }

        if ($post['id']) {
            $collection[0]->id = $post['id'];
        }

        $this->AnaliseSwotAmbienteInternoModel->setValidationLabel('status', 'Ponto Fraco/Forte');
        $this->AnaliseSwotAmbienteInternoModel->setValidationLabel('avaliacao', 'Ponto Fraco/Forte A Ser Analisado');

        foreach ($collection as $data) {
            $this->AnaliseSwotAmbienteInternoModel->saveOrFail($data);
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_swot_model', 'AnaliseSwotModel');
        echo $this->AnaliseSwotModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambientes_externos()
    {
        $idAmbientesExternos = $this->input->post('id_ambientes_externos');
        if (empty($idAmbientesExternos)) {
            exit(json_encode(['erro' => 'Nenhum risco/oportunidade fornecido para exclusão.']));
        }

        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        echo $this->AnaliseSwotAmbienteExternoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('risco_oportunidade', $idAmbientesExternos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambientes_internos()
    {
        $idAmbientesInternos = $this->input->post('id_ambientes_internos');
        if (empty($idAmbientesInternos)) {
            exit(json_encode(['erro' => 'Nenhum ponto fraco/forte fornecido para exclusão.']));
        }

        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');

        echo $this->AnaliseSwotAmbienteInternoModel
            ->where('id_analise', $this->input->post('id_analise'))
            ->where_in('ponto_fraco_forte', $idAmbientesInternos)
            ->deleteOrFail();
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambiente_externo()
    {
        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');
        echo $this->AnaliseSwotAmbienteExternoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambiente_interno()
    {
        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');
        echo $this->AnaliseSwotAmbienteInternoModel->deleteOrFail($this->input->post('id'));
    }

    //--------------------------------------------------------------------

    private function relatorio($id, $isPdf = false)
    {
        $data = $this->db
            ->select('foto, foto_descricao')
            ->where('id', $this->session->userdata('empresa'))
            ->get('usuarios')
            ->row_array();

        $this->load->model('analise_swot_model', 'AnaliseSwotModel');

        $data['row'] = $this->AnaliseSwotModel
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('id', $id)
            ->first();

        if (empty($data['row'])) {
            show_404();
        }

        $data['oportunidades'] = [];
        $data['riscos'] = [];

        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        $riscos = $this->AnaliseSwotAmbienteExternoModel
            ->where_in('id_analise', $id)
            ->where('status', 0)
            ->findAll();

        $oportunidades = $this->AnaliseSwotAmbienteExternoModel
            ->where_in('id_analise', $id)
            ->where('status', 1)
            ->findAll();

        foreach ($riscos as $risco) {
            $data['riscos'][$risco->id] = ['nome' => $risco->risco_oportunidade];
        }
        foreach ($oportunidades as $oportunidade) {
            $data['oportunidades'][$oportunidade->id] = ['nome' => $oportunidade->risco_oportunidade];
        }

        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');
        $this->load->model('analise_swot_consolidacao_model', 'AnaliseSwotConsolidacaoModel');
        $this->load->model('analise_swot_estrategia_model', 'AnaliseSwotEstrategiaModel');

        $consolidacoesRiscos = $this->AnaliseSwotConsolidacaoModel
            ->select('a.*, c.status, c.ponto_fraco_forte, d.estrategia', false)
            ->from($this->AnaliseSwotConsolidacaoModel->getTable() . ' a')
            ->join($this->AnaliseSwotAmbienteExternoModel->getTable() . ' b', 'b.id = a.id_ambiente_externo')
            ->join($this->AnaliseSwotAmbienteInternoModel->getTable() . ' c', 'c.id = a.id_ambiente_interno')
            ->join($this->AnaliseSwotEstrategiaModel->getTable() . ' d', 'd.id_consolidacao = a.id', 'left')
            ->where('a.id_analise', $id)
            ->where_in('a.id_ambiente_externo', array_column($riscos, 'id') + [0])
            ->group_by(['a.id', 'b.risco_oportunidade', 'c.ponto_fraco_forte', 'd.id', 'd.estrategia'])
            ->order_by('b.risco_oportunidade', 'asc')
            ->order_by('c.ponto_fraco_forte', 'asc')
            ->order_by('d.estrategia', 'asc')
            ->findAll();

        $consolidacoesOportunidades = $this->AnaliseSwotConsolidacaoModel
            ->select('a.*, c.status, c.ponto_fraco_forte, d.estrategia', false)
            ->from($this->AnaliseSwotConsolidacaoModel->getTable() . ' a')
            ->join($this->AnaliseSwotAmbienteExternoModel->getTable() . ' b', 'b.id = a.id_ambiente_externo')
            ->join($this->AnaliseSwotAmbienteInternoModel->getTable() . ' c', 'c.id = a.id_ambiente_interno')
            ->join($this->AnaliseSwotEstrategiaModel->getTable() . ' d', 'd.id_consolidacao = a.id', 'left')
            ->where('a.id_analise', $id)
            ->where_in('a.id_ambiente_externo', array_column($oportunidades, 'id') + [0])
            ->group_by(['a.id', 'b.risco_oportunidade', 'c.ponto_fraco_forte', 'd.id', 'd.estrategia'])
            ->order_by('b.risco_oportunidade', 'asc')
            ->order_by('c.ponto_fraco_forte', 'asc')
            ->order_by('d.estrategia', 'asc')
            ->findAll();

        foreach ($consolidacoesRiscos as $consolidacaoRisco) {
            $row = [
                'avaliacao' => $consolidacaoRisco->avaliacao,
                'estrategia' => $consolidacaoRisco->estrategia,
            ];
            if ($consolidacaoRisco->status) {
                $data['riscos'][$consolidacaoRisco->id_ambiente_externo]['pontos_fortes'][] = $row;
            } else {
                $data['riscos'][$consolidacaoRisco->id_ambiente_externo]['pontos_fracos'][] = $row;
            }
        }
        foreach ($consolidacoesOportunidades as $consolidacaoOportunidade) {
            $row = [
                'avaliacao' => $consolidacaoOportunidade->avaliacao,
                'estrategia' => $consolidacaoOportunidade->estrategia,
            ];
            if ($consolidacaoOportunidade->status) {
                $data['oportunidades'][$consolidacaoOportunidade->id_ambiente_externo]['pontos_fortes'][] = $row;
            } else {
                $data['oportunidades'][$consolidacaoOportunidade->id_ambiente_externo]['pontos_fracos'][] = $row;
            }
        }

        if ($isPdf) {
            return $this->load->view('analises_swot_pdf', $data, true);
        }

        $this->load->view('analises_swot_pdf', $data);
    }

    //--------------------------------------------------------------------

    public function imprimir($id = null)
    {
        $this->load->library('m_pdf');

        $stylesheet = '#analises thead tr th { font-size: 12px; padding: 5px; text-align: center; font-weight: normal; } ';
        $stylesheet .= '#analises thead tr, #medicao tbody tr { border-width: 5px; border-color: #ddd; } ';
        $stylesheet .= '#analises tbody td { font-size: 11px; padding: 5px; } ';
        $stylesheet .= '.table_oportunidades thead th, .table_riscos thead th { font-size: 12px; padding: 5px; background-color: #f5f5f5;} ';
        $stylesheet .= '.table_oportunidades tbody tr.active td, .table_riscos tbody tr.active td { font-size: 12px; background-color: #f5f5f5;} ';
        $stylesheet .= '.table_oportunidades tbody td, .table_riscos tbody td { font-size: 11px; padding: 5px; vertical-align: top; } ';

        $this->m_pdf->pdf->writeHTML($stylesheet, 1);
        $this->m_pdf->pdf->writeHTML($this->relatorio($id, true));

        $this->m_pdf->pdf->Output('Análise SWOT.pdf', 'D');
    }
}
