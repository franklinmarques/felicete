<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Consolidacoes_swot extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar($idAnalise = null)
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'idAnalise' => $idAnalise,
        ];

        $this->load->view('consolidacoes_swot', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $status = $this->input->post('status');

        $sql = "SELECT a.risco_oportunidade, a.id,
                       'Pontos fortes' AS status_ambiente_interno,
                       d.avaliacao, d.id AS id_consolidacao, 
                       e.estrategia, e.id AS id_estrategia, c.status
                FROM analise_swot_ambiente_externo a
                INNER JOIN analise_swot b ON b.id = a.id_analise
                LEFT JOIN analise_swot_ambiente_interno c ON c.id_analise = b.id AND c.status = 1
                LEFT JOIN analise_swot_consolidacoes d ON d.id_ambiente_externo = a.id AND d.id_ambiente_interno = c.id
                LEFT JOIN analise_swot_estrategias e ON e.id_consolidacao = d.id
                WHERE b.id_empresa = '{$this->session->userdata('empresa')}' AND 
                      a.id_analise = '{$this->input->post('id_analise')}' AND 
                      a.status = '$status'
                GROUP BY a.id, d.id, e.id
                UNION
                SELECT a.risco_oportunidade, a.id,
                       'Pontos fracos' AS status_ambiente_interno,
                       d.avaliacao, d.id AS id_consolidacao, 
                       e.estrategia, e.id AS id_estrategia, c.status
                FROM analise_swot_ambiente_externo a
                INNER JOIN analise_swot b ON b.id = a.id_analise
                LEFT JOIN analise_swot_ambiente_interno c ON c.id_analise = b.id AND c.status = 0
                LEFT JOIN analise_swot_consolidacoes d ON d.id_ambiente_externo = a.id AND d.id_ambiente_interno = c.id
                LEFT JOIN analise_swot_estrategias e ON e.id_consolidacao = d.id
                WHERE b.id_empresa = '{$this->session->userdata('empresa')}' AND 
                      a.id_analise = '{$this->input->post('id_analise')}' AND 
                      a.status = '$status'
                GROUP BY a.id, d.id, e.id
                ORDER BY status DESC,
                         risco_oportunidade ASC,
                         avaliacao ASC,
                         estrategia ASC";

        $config = [
            'search' => ['nome', 'descricao'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->query($sql);

        $deleteTipoStatus = $status ? 'deleteOportunidade' : 'deleteRisco';

        $data = [];

        foreach ($output->data as $row) {
            if ($row->status) {
                $btn = '<button class="btn btn-xs btn-danger" onclick="' . $deleteTipoStatus . '(\'' . $row->id . '\')" title="Excluir ambiente"><i class="glyphicon glyphicon-trash"></i></button>
                        <button class="btn btn-xs btn-info" onclick="addPontosFracosFortes(\'' . $row->id . '\')" title="Adicionar pontos fortes"><i class="glyphicon glyphicon-plus"></i> Pontos fortes</button>';
                if ($row->id_consolidacao) {
                    $btnPontoForte = '<button class="btn btn-xs btn-danger" onclick="deleteConsolidacao(\'' . $row->id_consolidacao . '\')" title="Excluir ponto forte"><i class="glyphicon glyphicon-trash"></i></button>
                                      <button class="btn btn-xs btn-info" onclick="addEstrategiaPontoForte(\'' . $row->id_consolidacao . '\')" title="Adicionar estratégia ponto forte">Estratégia</button>';
                } else {
                    $btnPontoForte = '<button class="btn btn-xs btn-danger" disabled title="Excluir ponto forte"><i class="glyphicon glyphicon-trash"></i></button>
                                      <button class="btn btn-xs btn-info" disabled title="Adicionar estratégia ponto forte">Estratégia</button>';
                }

                if ($row->id_estrategia) {
                    $btnEstrategiaPontoForte = '<button class="btn btn-xs btn-info" onclick="editEstrategiaPontoForte(\'' . $row->id_estrategia . '\')" title="Editar estratégia ponto forte"><i class="glyphicon glyphicon-pencil"></i></button>
                                                <button class="btn btn-xs btn-danger" onclick="deleteEstrategia(\'' . $row->id_estrategia . '\')" title="Excluir estratégia ponto forte"><i class="glyphicon glyphicon-trash"></i></button>';
                } else {
                    $btnEstrategiaPontoForte = '<button class="btn btn-xs btn-info" disabled title="Editar estratégia ponto forte"><i class="glyphicon glyphicon-pencil"></i></button>
                                                <button class="btn btn-xs btn-danger" disabled title="Excluir estratégia ponto forte"><i class="glyphicon glyphicon-trash"></i></button>';
                }
            } else {
                $btn = '<button class="btn btn-xs btn-danger" onclick="' . $deleteTipoStatus . '(\'' . $row->id . '\')" title="Excluir ambiente"><i class="glyphicon glyphicon-trash"></i></button>
                        <button class="btn btn-xs btn-info" onclick="addPontosFracosFortes(\'' . $row->id . '\')" title="Adicionar pontos fracos"><i class="glyphicon glyphicon-plus"></i> Pontos fracos</button>';
                if ($row->id_consolidacao) {
                    $btnPontoForte = '<button class="btn btn-xs btn-danger" onclick="deleteConsolidacao(\'' . $row->id_consolidacao . '\')" title="Excluir ponto fraco"><i class="glyphicon glyphicon-trash"></i></button>
                                      <button class="btn btn-xs btn-info" onclick="addEstrategiaPontoFraco(\'' . $row->id_consolidacao . '\')" title="Adicionar estratégia ponto fraco">Estratégia</button>';
                } else {
                    $btnPontoForte = '<button class="btn btn-xs btn-danger" disabled title="Excluir ponto fraco"><i class="glyphicon glyphicon-trash"></i></button>
                                      <button class="btn btn-xs btn-info" disabled title="Adicionar estratégia ponto fraco">Estratégia</button>';
                }

                if ($row->id_estrategia) {
                    $btnEstrategiaPontoForte = '<button class="btn btn-xs btn-info" onclick="editEstrategiaPontoFraco(\'' . $row->id_estrategia . '\')" title="Editar estratégia ponto fraco"><i class="glyphicon glyphicon-pencil"></i></button>
                                                <button class="btn btn-xs btn-danger" onclick="deleteEstrategia(\'' . $row->id_estrategia . '\')" title="Excluir estratégia ponto fraco"><i class="glyphicon glyphicon-trash"></i></button>';
                } else {
                    $btnEstrategiaPontoForte = '<button class="btn btn-xs btn-info" disabled title="Editar estratégia ponto fraco"><i class="glyphicon glyphicon-pencil"></i></button>
                                                <button class="btn btn-xs btn-danger" disabled title="Excluir estratégia ponto fraco"><i class="glyphicon glyphicon-trash"></i></button>';
                }
            }

            $data[] = [
                $row->status_ambiente_interno,
                $row->risco_oportunidade,
                $btn,
                $row->avaliacao,
                $btnPontoForte,
                $row->estrategia,
                $btnEstrategiaPontoForte,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_new()
    {
        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        $ambienteExterno = $this->AnaliseSwotAmbienteExternoModel
            ->findOne($this->input->post('id_ambiente_externo'));

        if (empty($ambienteExterno)) {
            exit(json_encode(['erro' => 'Registro não encontrado.']));
        }

        $this->load->model('analise_swot_consolidacao_model', 'AnaliseSwotConsolidacaoModel');
        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');

        $status = $this->AnaliseSwotAmbienteExternoModel::STATUS;
        $data = [
            'status' => $status[$ambienteExterno->status] ?? 'Risco',
            'risco_oportunidade' => $ambienteExterno->risco_oportunidade,
            'datatable' => $this->getListAmbientesInternos($ambienteExterno),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function getListAmbientesInternos($ambienteExterno): array
    {
        $consolidacao = $this->AnaliseSwotConsolidacaoModel
            ->where('id_ambiente_externo', $ambienteExterno->id)
            ->where('id_analise', $ambienteExterno->id_analise)
            ->findAll();

        $idAmbientesInternosExistentes = array_column($consolidacao, 'id_ambiente_interno');

        $pontosFortes = $this->AnaliseSwotAmbienteInternoModel
            ->select('ponto_fraco_forte, id')
            ->where('id_analise', $ambienteExterno->id_analise)
            ->where('status', 1)
            ->where_not_in('id', $idAmbientesInternosExistentes + [0])
            ->group_by('ponto_fraco_forte')
            ->order_by('ponto_fraco_forte', 'asc')
            ->findAll();

        $pontosFracos = $this->AnaliseSwotAmbienteInternoModel
            ->select('ponto_fraco_forte, id')
            ->where('id_analise', $ambienteExterno->id_analise)
            ->where('status', 0)
            ->where_not_in('id', $idAmbientesInternosExistentes + [0])
            ->group_by('ponto_fraco_forte')
            ->order_by('ponto_fraco_forte', 'asc')
            ->findAll();

        $data = [];
        $total = max(count($pontosFortes), count($pontosFracos));

        for ($i = 0; $i < $total; $i++) {
            $data[] = [
                $pontosFracos[$i]->ponto_fraco_forte ?? null,
                isset($pontosFracos[$i]) ? '<button class="btn btn-xs btn-success" onclick="saveConsolidacao(\'' . $pontosFracos[$i]->id . '\')" title="Cadastrar ponto fraco"><i class="glyphicon glyphicon-plus"></i></button>' : null,
                $pontosFortes[$i]->ponto_fraco_forte ?? null,
                isset($pontosFortes[$i]) ? '<button class="btn btn-xs btn-success" onclick="saveConsolidacao(\'' . $pontosFortes[$i]->id . '\')" title="Cadastrar ponto forte"><i class="glyphicon glyphicon-plus"></i></button>' : null,
            ];
        }

        return $data;
    }

    //--------------------------------------------------------------------

    public function ajax_delete_ambiente_externo()
    {
        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        if ($this->AnaliseSwotAmbienteExternoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->AnaliseSwotAmbienteExternoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_estrategia()
    {
        $this->load->model('analise_swot_estrategia_model', 'AnaliseSwotEstrategiaModel');

        $data = $this->AnaliseSwotEstrategiaModel->findOne($this->input->post('id'));
        if (empty($data)) {
            exit(json_encode(['erro' => 'Registro não encontrado.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseSwotConsolidacao', $this->input->post());

        $this->load->model('analise_swot_ambiente_externo_model', 'AnaliseSwotAmbienteExternoModel');

        $ambienteExterno = $this->AnaliseSwotAmbienteExternoModel->findOne($data->id_ambiente_externo);
        if (empty($ambienteExterno)) {
            exit(json_encode(['erro' => 'Risco/oportunidade não encontrado.']));
        }

        $this->load->model('analise_swot_ambiente_interno_model', 'AnaliseSwotAmbienteInternoModel');

        $ambienteInterno = $this->AnaliseSwotAmbienteInternoModel->findOne($data->id_ambiente_interno);
        if (empty($ambienteInterno)) {
            exit(json_encode(['erro' => 'Ponto fraco/forte não encontrado.']));
        }

        $this->load->model('analise_swot_consolidacao_model', 'AnaliseSwotConsolidacaoModel');

        $data->id_analise = $ambienteExterno->id_analise;
        $data->avaliacao = $ambienteInterno->ponto_fraco_forte;
        if ($this->AnaliseSwotConsolidacaoModel->insert($data) == false) {
            exit(json_encode(['erro' => $this->AnaliseSwotConsolidacaoModel->errors()]));
        }

        $retorno = [
            'status' => $ambienteExterno->status,
            'datatable' => $this->getListAmbientesInternos($ambienteExterno),
        ];

        echo json_encode($retorno);
    }

    //--------------------------------------------------------------------

    public function ajax_add_estrategia()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseSwotEstrategia', $this->input->post());

        $this->load->model('analise_swot_estrategia_model', 'AnaliseSwotEstrategiaModel');

        $this->AnaliseSwotEstrategiaModel->setValidationLabel('estrategia', 'Estratégia Correlata');

        if ($this->AnaliseSwotEstrategiaModel->insert($data) == false) {
            exit(json_encode(['erro' => $this->AnaliseSwotEstrategiaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_estrategia()
    {
        $this->load->library('entities');

        $data = $this->entities->create('AnaliseSwotEstrategia', $this->input->post());

        $this->load->model('analise_swot_estrategia_model', 'AnaliseSwotEstrategiaModel');

        $this->AnaliseSwotEstrategiaModel->setValidationLabel('estrategia', 'Estratégia Correlata');

        if ($this->AnaliseSwotEstrategiaModel->update($this->input->post('id'), $data) == false) {
            exit(json_encode(['erro' => $this->AnaliseSwotEstrategiaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('analise_swot_consolidacao_model', 'AnaliseSwotConsolidacaoModel');

        if ($this->AnaliseSwotConsolidacaoModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->AnaliseSwotConsolidacaoModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_estrategia()
    {
        $this->load->model('analise_swot_estrategia_model', 'AnaliseSwotEstrategiaModel');

        if ($this->AnaliseSwotEstrategiaModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->AnaliseSwotEstrategiaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }
}
