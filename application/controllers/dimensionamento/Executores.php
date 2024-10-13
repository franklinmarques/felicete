<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Executores extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar(string $idCronoAnalise = null)
    {
        if ($idCronoAnalise) {
            $cronoAnalise = $this->db
                ->select('id, nome')
                ->where('id', $idCronoAnalise)
                ->get('dimensionamento_crono_analises')
                ->row();

            if (empty($cronoAnalise)) {
                show_404();
            }
        }

        $qb = $this->db;
        if ($idCronoAnalise) {
            $qb->where('a.id_crono_analise', $idCronoAnalise);
        }
        $processos = $qb
            ->select('b.id, b.nome')
            ->join('dimensionamento_processos b', 'b.id = a.id_processo_apuracao')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('dimensionamento_executores a')
            ->result_array();

        $this->load->model('dimensionamento_executor_model', 'DimensionamentoExecutorModel');

        $data = [
            'processos' => ['' => 'Todos'] + array_column($processos, 'nome', 'id'),
            'tipos' => ['' => 'selecione...'] + $this->DimensionamentoExecutorModel::TIPOS,
            'status_apontamento' => ['' => 'selecione...'] + $this->DimensionamentoExecutorModel::STATUS_APONTAMENTO,
            'tipos_apuracao' => ['' => 'selecione...'] + $this->DimensionamentoExecutorModel::TIPOS_APURACAO,
            'niveis_apuracao' => ['' => 'selecione...'] + $this->DimensionamentoExecutorModel::NIVEIS_APURACAO,
            'id_crono_analise' => $cronoAnalise->id ?? null,
            'nome_crono_analise' => $cronoAnalise->nome ?? null,
        ];

        $this->load->view('dimensionamento/executores', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $idCronoAnalise = $this->input->post('id_crono_analise');

        $qb = $this->db
            ->select("(CASE a.tipo WHEN 'E' THEN c.nome WHEN 'C' THEN d.nome END) AS nome", false)
            ->select('a.status_apontamento_ativo, a.tipo_apuracao, a.nivel_apuracao')
            ->select('e.nome AS processo, f.nome AS atividade, g.nome AS etapa')
            ->select('a.data_inicio_apuracao, a.data_termino_apuracao, a.id, a.id_crono_analise')
            ->join('dimensionamento_crono_analises b', 'b.id = a.id_crono_analise')
            ->join('dimensionamento_equipes c', 'c.id = a.id_equipe', 'left')
            ->join('usuarios d', 'd.id = a.id_usuario', 'left')
            ->join('dimensionamento_processos e', 'e.id = a.id_processo_apuracao', 'left')
            ->join('dimensionamento_atividades f', 'f.id = a.id_atividade_apuracao', 'left')
            ->join('dimensionamento_etapas g', 'g.id = a.id_etapa_apuracao', 'left');
        if ($idCronoAnalise) {
            $qb->where('a.id_crono_analise', $idCronoAnalise);
        }
        $sql = $qb
            ->group_by('a.id')
            ->get_compiled_select('dimensionamento_executores a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $this->load->model('dimensionamento_executor_model', 'DimensionamentoExecutorModel');

        $tiposApuracao = $this->DimensionamentoExecutorModel::TIPOS_APURACAO;
        $niveisApuracao = $this->DimensionamentoExecutorModel::NIVEIS_APURACAO;
        $statusApontamentoAtivo = $this->DimensionamentoExecutorModel::STATUS_APONTAMENTO;

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $statusApontamentoAtivo[$row->status_apontamento_ativo] ?? null,
                $tiposApuracao[$row->tipo_apuracao] ?? null,
                $niveisApuracao[$row->nivel_apuracao] ?? null,
                $row->processo,
                $row->atividade,
                $row->etapa,
                dateFormat($row->data_inicio_apuracao),
                dateFormat($row->data_termino_apuracao),
                '<button class="btn btn-sm btn-info" onclick="editExecutor(\'' . $row->id . '\')" title="Editar executor"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteExecutor(\'' . $row->id . '\')" title="Excluir executor"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('dimensionamento/medicoes/aps/' . $row->id_crono_analise) . '" target="_blank" title="Gerenciar medições Aps">Medições Aps</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('dimensionamento/medicoes/gerenciar/' . $row->id_crono_analise) . '" target="_blank" title="Gerenciar medições Tots">Medições Tots</a>
                 <a class="btn btn-sm btn-primary" href="' . site_url('dimensionamento/performance/gerenciar/' . $row->id_crono_analise) . '" target="_blank" title="Análise performance">Análise performance</a>',
            ];
        }
        $output->data = $data;

        $qb = $this->db
            ->select('b.id, b.nome')
            ->join('dimensionamento_atividades b', 'b.id = a.id_atividade_apuracao')
            ->where('a.id_processo_apuracao', $this->input->post('id_processo_apuracao'));
        if ($idCronoAnalise) {
            $qb->where('a.id_crono_analise', $idCronoAnalise);
        }
        $atividades = $qb
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('dimensionamento_executores a')
            ->result_array();

        $atividades = ['' => 'Todas'] + array_column($atividades, 'nome', 'id');
        $output->atividades = form_dropdown('', $atividades, $this->input->post('id_atividade_apuracao'));

        $qb = $this->db
            ->select('b.id, b.nome')
            ->join('dimensionamento_etapas b', 'b.id = a.id_etapa_apuracao')
            ->where('a.id_processo_apuracao', $this->input->post('id_processo_apuracao'))
            ->where('a.id_atividade_apuracao', $this->input->post('id_atividade_apuracao'));
        if ($idCronoAnalise) {
            $qb->where('a.id_crono_analise', $idCronoAnalise);
        }
        $etapas = $qb
            ->group_by('b.id')
            ->order_by('b.nome', 'asc')
            ->get('dimensionamento_executores a')
            ->result_array();

        $etapas = ['' => 'Todas'] + array_column($etapas, 'nome', 'id');
        $output->etapas = form_dropdown('', $etapas, $this->input->post('id_etapa_apuracao'));

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_novo()
    {
        $cronoAnalise = $this->db
            ->select('a.*, b.id_depto', false)
            ->join('dimensionamento_processos b', 'b.id = a.id_processo')
            ->where('a.id', $this->input->post('id_crono_analise'))
            ->get('dimensionamento_crono_analises a')
            ->row();

        if (empty($cronoAnalise)) {
            exit(json_encode(['erro' => 'Análise não encontrada ou excluída recentemente.']));
        }

        $equipes = $this->db
            ->select("id, CONCAT(nome, ' (', total_componentes, ')') AS nome", false)
            ->where('id_depto', $cronoAnalise->id_depto)
            ->order_by('nome', 'asc')
            ->get('dimensionamento_equipes')
            ->result();

        $usuarios = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('b.id', $cronoAnalise->id_depto)
            ->where('a.tipo', 'funcionario')
            ->where('a.status', 1)
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $executores = $this->db
            ->select('id_equipe, id_usuario')
            ->where('id_crono_analise', $this->input->post('id'))
            ->get('dimensionamento_executores')
            ->result();

        $processos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('dimensionamento_processos')
            ->result_array();
        $processos = ['' => 'selecione...'] + array_column($processos, 'nome', 'id');

        $atividades = $this->db
            ->where('id_processo', $cronoAnalise->id_processo_apuracao)
            ->get('dimensionamento_atividades')
            ->result_array();
        $atividades = ['' => 'selecione...'] + array_column($atividades, 'nome', 'id');

        $etapas = $this->db
            ->where('id_atividade', $cronoAnalise->id_atividade_apuracao)
            ->get('dimensionamento_etapas')
            ->result_array();
        $etapas = ['' => 'selecione...'] + array_column($etapas, 'nome', 'id');

        $data = [
            'equipes' => form_multiselect(
                '',
                array_column($equipes, 'nome', 'id'),
                array_column($executores, 'id_equipe')
            ),
            'executores' => form_multiselect(
                '',
                array_column($usuarios, 'nome', 'id'),
                array_column($executores, 'id_usuario')
            ),
            'processos' => form_dropdown('', $processos, ''),
            'atividades' => form_dropdown('', $atividades, ''),
            'etapas' => form_dropdown('', $etapas, ''),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $executor = $this->db
            ->select('a.*, c.id_depto', false)
            ->join('dimensionamento_crono_analises b', 'b.id = a.id_crono_analise')
            ->join('dimensionamento_processos c', 'c.id = b.id_processo')
            ->where('a.id', $this->input->post('id'))
            ->get('dimensionamento_executores a')
            ->row();

        if (empty($executor)) {
            exit(json_encode(['erro' => 'Executor não encontrado ou excluído recentemente.']));
        }

        $equipes = $this->db
            ->select("id, CONCAT(nome, ' (', total_componentes, ')') AS nome", false)
            ->where('id_depto', $executor->id_depto)
            ->order_by('nome', 'asc')
            ->get('dimensionamento_equipes')
            ->result();

        $usuarios = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
            ->where('b.id', $executor->id_depto)
            ->where('a.tipo', 'funcionario')
            ->where('a.status', 1)
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $processos = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->get('dimensionamento_processos')
            ->result_array();
        $processos = ['' => 'selecione...'] + array_column($processos, 'nome', 'id');

        $atividades = $this->db
            ->where('id_processo', $executor->id_processo_apuracao)
            ->get('dimensionamento_atividades')
            ->result_array();
        $atividades = ['' => 'selecione...'] + array_column($atividades, 'nome', 'id');

        $etapas = $this->db
            ->where('id_atividade', $executor->id_atividade_apuracao)
            ->get('dimensionamento_etapas')
            ->result_array();
        $etapas = ['' => 'selecione...'] + array_column($etapas, 'nome', 'id');

        $data = [
            'equipes' => form_dropdown(
                '',
                ['' => 'selecione...'] + array_column($equipes, 'nome', 'id'),
                $executor->id_equipe
            ),
            'executores' => form_dropdown(
                '',
                ['' => 'selecione...'] + array_column($usuarios, 'nome', 'id'),
                $executor->id_usuario
            ),
            'processos' => form_dropdown('', $processos, $executor->id_processo_apuracao),
            'atividades' => form_dropdown('', $atividades, $executor->id_atividade_apuracao),
            'etapas' => form_dropdown('', $etapas, $executor->id_etapa_apuracao),
            'data' => [
                'tipo' => $executor->tipo,
                'data_inicio_apuracao' => dateFormat($executor->data_inicio_apuracao),
                'data_termino_apuracao' => dateFormat($executor->data_termino_apuracao),
                'tipo_apuracao' => $executor->tipo_apuracao,
                'nivel_apuracao' => $executor->nivel_apuracao,
                'status_apontamento' => $executor->status_apontamento_ativo,
            ],
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function filtrar_nivel_apuracao()
    {
        $idProcessoApuracao = $this->input->post('id_processo_apuracao');
        $idAtividadeApuracao = $this->input->post('id_atividade_apuracao');
        $idEtapaApuracao = $this->input->post('id_etapa_apuracao');

        $atividades = $this->db
            ->where('id_processo', $idProcessoApuracao)
            ->get('dimensionamento_atividades')
            ->result_array();
        $atividades = ['' => 'selecione...'] + array_column($atividades, 'nome', 'id');

        $etapas = $this->db
            ->where('id_atividade', $idAtividadeApuracao)
            ->get('dimensionamento_etapas')
            ->result_array();
        $etapas = ['' => 'selecione...'] + array_column($etapas, 'nome', 'id');

        $data = [
            'atividades' => form_dropdown('', $atividades, $idAtividadeApuracao),
            'etapas' => form_dropdown('', $etapas, $idEtapaApuracao),
        ];

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $idCronoAnalise = $this->input->post('id_crono_analise');
        $tipo = $this->input->post('tipo');
        $equipes = $this->input->post('id_equipes');
        $executores = $this->input->post('id_usuarios');
        if (empty($equipes)) {
            $equipes = [0];
        }
        if (empty($executores)) {
            $executores = [0];
        }

        $this->db->trans_start();

        $dataCronoAnalise = [
            'status_apontamento' => $this->input->post('status_apontamento'),
            'tipo_apuracao' => $this->input->post('tipo_apuracao'),
            'nivel_apuracao' => $this->input->post('nivel_apuracao'),
            'id_processo_apuracao' => $this->input->post('id_processo_apuracao'),
            'id_atividade_apuracao' => $this->input->post('id_atividade_apuracao'),
            'id_etapa_apuracao' => $this->input->post('id_etapa_apuracao'),
            'data_inicio_apuracao' => strToDate($this->input->post('data_inicio_apuracao')),
            'data_termino_apuracao' => strToDate($this->input->post('data_termino_apuracao')),
        ];
        foreach ($dataCronoAnalise as &$rowCronoAnalise) {
            if (strlen($rowCronoAnalise) == 0) {
                $rowCronoAnalise = null;
            }
        }

        $this->load->model('dimensionamento_executor_model', 'DimensionamentoExecutorModel');

        $this->DimensionamentoExecutorModel->setValidationLabel('id_equipe', 'Equipe');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_usuario', 'Colaborador(a)');
        $this->DimensionamentoExecutorModel->setValidationLabel('tipo_apuracao', 'Tipo de Apuração');
        $this->DimensionamentoExecutorModel->setValidationLabel('nivel_apuracao', 'Nível de Apuração');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_processo_apuracao', 'Processo');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_atividade_apuracao', 'Atividade');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_etapa_apuracao', 'Etapa');
        $this->DimensionamentoExecutorModel->setValidationLabel('status_apontamento_ativo', 'Status Apontamento');
        $this->DimensionamentoExecutorModel->setValidationLabel('data_inicio_apuracao', 'Data Início Apuração');
        $this->DimensionamentoExecutorModel->setValidationLabel('data_termino_apuracao', 'Data Término Apuração');

        if ($this->DimensionamentoExecutorModel->validate($dataCronoAnalise) == false) {
            exit(json_encode(['erro' => $this->DimensionamentoExecutorModel->errors()]));
        }

        $this->db
            ->set($dataCronoAnalise)
            ->where('id', $idCronoAnalise)
            ->update('dimensionamento_crono_analises');

        if ($tipo === 'E') {
            $data = $this->db
                ->select("'$idCronoAnalise' AS id_crono_analise", false)
                ->select("'$tipo' AS tipo", false)
                ->select("'{$dataCronoAnalise['id_processo_apuracao']}' AS id_processo_apuracao", false)
                ->select("'{$dataCronoAnalise['id_atividade_apuracao']}' AS id_atividade_apuracao", false)
                ->select("'{$dataCronoAnalise['id_etapa_apuracao']}' AS id_etapa_apuracao", false)
                ->select("'{$dataCronoAnalise['status_apontamento']}' AS status_apontamento_ativo", false)
                ->select("'{$dataCronoAnalise['tipo_apuracao']}' AS tipo_apuracao", false)
                ->select("'{$dataCronoAnalise['nivel_apuracao']}' AS nivel_apuracao", false)
                ->select("'{$dataCronoAnalise['data_inicio_apuracao']}' AS data_inicio_apuracao", false)
                ->select("'{$dataCronoAnalise['data_termino_apuracao']}' AS data_termino_apuracao", false)
                ->select('a.id AS id_equipe')
                ->join('dimensionamento_executores b', "b.id_equipe = a.id AND b.id_crono_analise = '$idCronoAnalise' AND b.tipo = 'E'", 'left')
                ->where_in('a.id', $equipes)
                ->where('b.id', null)
                ->order_by('a.nome', 'asc')
                ->get('dimensionamento_equipes a')
                ->result_array();
        } elseif ($tipo === 'C') {
            $data = $this->db
                ->select("'$idCronoAnalise' AS id_crono_analise", false)
                ->select("'$tipo' AS tipo", false)
                ->select("'{$dataCronoAnalise['id_processo_apuracao']}' AS id_processo_apuracao", false)
                ->select("'{$dataCronoAnalise['id_atividade_apuracao']}' AS id_atividade_apuracao", false)
                ->select("'{$dataCronoAnalise['id_etapa_apuracao']}' AS id_etapa_apuracao", false)
                ->select("'{$dataCronoAnalise['status_apontamento']}' AS status_apontamento_ativo", false)
                ->select("'{$dataCronoAnalise['tipo_apuracao']}' AS tipo_apuracao", false)
                ->select("'{$dataCronoAnalise['nivel_apuracao']}' AS nivel_apuracao", false)
                ->select("'{$dataCronoAnalise['data_inicio_apuracao']}' AS data_inicio_apuracao", false)
                ->select("'{$dataCronoAnalise['data_termino_apuracao']}' AS data_termino_apuracao", false)
                ->select('a.id AS id_usuario')
                ->join('dimensionamento_executores b', "b.id_usuario = a.id AND b.id_crono_analise = '$idCronoAnalise' AND b.tipo = 'C'", 'left')
                ->where_in('a.id', $executores)
                ->where('b.id', null)
                ->order_by('a.nome', 'asc')
                ->get('usuarios a')
                ->result_array();
        } else {
            $data = null;
        }

        if ($data) {
            $this->db->insert_batch('dimensionamento_executores', $data);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao salvar os executores da análise.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $id = $this->input->post('id');
        $this->load->library('entities');
        $post = $this->input->post();
        $post['id_atividade_apuracao'] = $this->input->post('id_atividade_apuracao');
        $post['id_etapa_apuracao'] = $this->input->post('id_etapa_apuracao');
        $data = $this->entities->create('DimensionamentoExecutor', $post);

        $this->load->model('dimensionamento_executor_model', 'DimensionamentoExecutorModel');

        $this->DimensionamentoExecutorModel->setValidationLabel('id_equipe', 'Equipe');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_usuario', 'Colaborador(a)');
        $this->DimensionamentoExecutorModel->setValidationLabel('tipo_apuracao', 'Tipo de Apuração');
        $this->DimensionamentoExecutorModel->setValidationLabel('nivel_apuracao', 'Nível de Apuração');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_processo_apuracao', 'Processo');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_atividade_apuracao', 'Atividade');
        $this->DimensionamentoExecutorModel->setValidationLabel('id_etapa_apuracao', 'Etapa');
        $this->DimensionamentoExecutorModel->setValidationLabel('status_apontamento_ativo', 'Status Apontamento');
        $this->DimensionamentoExecutorModel->setValidationLabel('data_inicio_apuracao', 'Data Início Apuração');
        $this->DimensionamentoExecutorModel->setValidationLabel('data_termino_apuracao', 'Data Término Apuração');

        $this->DimensionamentoExecutorModel->update($id, $data) or exit(json_encode(['erro' => $this->DimensionamentoExecutorModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('dimensionamento_executor_model', 'DimensionamentoExecutorModel');
        $this->DimensionamentoExecutorModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->DimensionamentoExecutorModel->errors()]));
        echo json_encode(['status' => true]);
    }
}
