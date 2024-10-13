<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Kanban extends MY_Controller
{
    public function index()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');

        $deptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $data['id_empresa'])
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $quadros = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('kanban_quadros')
            ->result();

        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');

        $data['deptos'] = ['' => 'selecione...'] + array_column($deptos, 'nome', 'id');
        $data['areas'] = ['' => 'selecione...'];
        $data['setores'] = ['' => 'selecione...'];
        $data['executores'] = ['' => 'selecione...'];
        $data['quadros'] = ['' => 'selecione...'] + array_column($quadros, 'nome', 'id');
        $data['depto_atual'] = '';
        $data['area_atual'] = '';
        $data['setor_atual'] = '';
        $data['executor_atual'] = '';
        $data['status'] = $this->KanbanAtividadeModel::STATUS;

        $this->load->view('kanban', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar()
    {
        $depto = $this->input->post('id_depto');
        $area = $this->input->post('id_area');
        $setor = $this->input->post('id_setor');
        $executores = $this->input->post('id_executor');

        $data = $this->carregarEstrutura($depto, $area, $setor, $executores);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    private function carregarEstrutura(?int $idDepto = null, ?int $idArea = null, ?int $idSetor = null, ?int $idExecutor = null): array
    {
        $rowDeptos = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('empresa_departamentos')
            ->result();

        $deptos = ['' => 'selecione...'] + array_column($rowDeptos, 'nome', 'id');

        $rowAreas = $this->db
            ->select('id, nome')
            ->where('id_departamento', $idDepto)
            ->order_by('nome', 'asc')
            ->get('empresa_areas')
            ->result();

        $areas = ['' => 'selecione...'] + array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->where('a.id_area', $idArea)
            ->where('b.id_departamento', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = ['' => 'selecione...'] + array_column($rowSetores, 'nome', 'id');

        $rowExecutores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_setores b', 'b.id = a.id_setor')
            ->join('empresa_areas c', 'c.id = a.id_area')
            ->join('empresa_departamentos d', 'd.id = a.id_depto')
            ->where('a.id_setor', $idSetor)
            ->where('a.id_area', $idArea)
            ->where('a.id_depto', $idDepto)
            ->order_by('a.nome', 'asc')
            ->get('usuarios a')
            ->result();

        $executores = ['' => 'selecione...'] + array_column($rowExecutores, 'nome', 'id');

        return [
            'id_depto' => form_dropdown('id_depto', $deptos, $idDepto, 'onchange="filtrar();" class="form-control input-sm"'),
            'id_area' => form_dropdown('id_area', $areas, $idArea, 'onchange="filtrar();" class="form-control input-sm"'),
            'id_setor' => form_dropdown('id_setor', $setores, $idSetor, 'onchange="filtrar();" class="form-control input-sm"'),
            'id_executor' => form_dropdown('id_executor', $executores, $idExecutor, 'onchange="filtrar();" class="form-control input-sm"'),
        ];
    }

    //--------------------------------------------------------------------

    public function listar_estruturas()
    {
        parse_str($this->input->post('busca'), $busca);

        $query = $this->db
            ->select('a.nome, b.nome AS nome_coluna, a.id, b.id AS id_coluna, b.cor')
            ->join('kanban_colunas b', 'b.id_quadro = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'))
            ->get('kanban_quadros a');

        $config = [
            'search' => ['nome', 'coluna'],
        ];

        $this->load->library('dataTables', $config);

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id_coluna) {
                $acoesColunas = '<button class="btn btn-sm btn-info" onclick="editColuna(\'' . $row->id_coluna . '\')" title="Editar coluna"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteColuna(\'' . $row->id_coluna . '\')" title="Excluir coluna"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $acoesColunas = '<button class="btn btn-sm btn-info" disabled title="Editar coluna"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" disabled title="Excluir coluna"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editQuadro(\'' . $row->id . '\')" title="Editar quadro"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteQuadro(\'' . $row->id . '\')" title="Excluir quadro"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" onclick="addColuna(\'' . $row->id . '\)" title="Adicionar coluna"><i class="glyphicon glyphicon-plus"></i> Coluna</button>',
                $row->nome_coluna,
                $acoesColunas,
                $row->cor,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_dados()
    {
        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');

        $quadro = $this->KanbanQuadroModel->findOne($this->input->post('id_quadro'));

        $idQuadro = $quadro->id ?? null;

        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $colunas = $this->KanbanColunaModel
            ->where('id_quadro', $idQuadro)
            ->order_by('id', 'asc')
            ->findAll();

        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');

        $atividades = $this->KanbanAtividadeModel
            ->where('id_quadro', $idQuadro)
            ->order_by('id_etapa_atual', 'asc')
            ->order_by('ordem', 'asc')
            ->findAll();

        $columns = [];
        foreach ($colunas as $coluna) {
            $bgColor = $coluna->cor ? 'background-color: ' . $coluna->cor . ';' : '';
            $nome = $coluna->cor ? '<mark>' . $coluna->nome . '</mark>' : $coluna->nome;
            $columns[$coluna->id] = "<th class='text-center table_dados_th' style='$bgColor'>" .
                $nome . '<button class="btn btn-xs" style="float:right; border-radius: 1px" onclick="addAtividade(\'' . $coluna->id . '\');"><i class="fa fa-plus"></i></button>' .
                '</th>';
        }

        $data = [];
        foreach ($atividades as $atividade) {
            $row = [];
            foreach ($columns as $k => $column) {
                if ($atividade->id_etapa_atual == $k) {
                    $row[] = '<div class="panel panel-default sortable-' . strtolower($atividade->status) . '" data-toggle="modal" data-target="#modal_atividade" data-id="' . $atividade->id . '"">' .
                        '<div class="panel-body">' .
                        $atividade->nome .
                        '</div>' .
                        '</div>';
                } else {
                    $row[] = null;
                }
            }
            $data[] = $row;
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $data,
            'columns' => $columns,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function listar_dados2()
    {
        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');

        $quadro = $this->KanbanQuadroModel->findOne($this->input->post('id_quadro'));

        $idQuadro = $quadro->id ?? null;

        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $colunas = $this->KanbanColunaModel
            ->where('id_quadro', $idQuadro)
            ->findAll();

        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');

        $atividades = $this->KanbanAtividadeModel
            ->where('id_quadro', $idQuadro)
            ->findAll();

        $columns = [];
        foreach ($colunas as $coluna) {
            $bgColor = $coluna->cor ? 'background-color: ' . $coluna->cor . ';' : '';
            $nome = $coluna->cor ? '<mark>' . $coluna->nome . '</mark>' : $coluna->nome;
            $columns[$coluna->id] = "<th class='text-center table_dados_th' style='$bgColor'>" .
                $nome . '<button class="btn btn-xs" style="float:right; border-radius: 1px" onclick="addAtividade(\'' . $coluna->id . '\');"><i class="fa fa-plus"></i></button>' .
                '</th>';
        }

        $data = [];
        foreach ($atividades as $atividade) {
            $row = [];
            foreach ($columns as $k => $column) {
                $row[] = $atividade->id_etapa_atual == $k ? $atividade->nome : '';
            }
            $data[] = $row;
        }

        $output = [
            'draw' => $this->input->post('draw'),
            'recordsTotal' => count($data),
            'recordsFiltered' => count($data),
            'data' => $data,
            'columns' => $columns,
        ];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function editar_quadro()
    {
        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');

        $data = $this->KanbanQuadroModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->KanbanQuadroModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function nova_coluna()
    {
        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');

        $data = $this->KanbanQuadroModel->findOne($this->input->post('id_quadro'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->KanbanQuadroModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function nova_atividade()
    {
        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $data = $this->KanbanColunaModel->findOne($this->input->post('id_coluna'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->KanbanColunaModel->errors()]));
        }

        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');
        $idSetor = $this->input->post('id_setor');

        $qb = $this->db
            ->select('id, nome')
            ->where('tipo', 'funcionario')
            ->where('status', 1);
        if ($idDepto) {
            $qb->where('id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('id_setor', $idSetor);
        }
        $rowUsuarios = $qb
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $usuarios = ['' => 'selecione...'] + array_column($rowUsuarios, 'nome', 'id');
        $data->id_usuario_responsavel = form_dropdown('', $usuarios, '');

        $rowColunas = $this->KanbanColunaModel
            ->where('id_quadro', $data->id_quadro)
            ->findAll();

        $colunas = array_column($rowColunas, 'nome', 'id');
        $data->id_etapa_atual = form_dropdown('', $colunas, $data->id);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_coluna()
    {
        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $data = $this->KanbanColunaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->KanbanColunaModel->errors()]));
        }

        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');

        $quadro = $this->KanbanQuadroModel->findOne($data->id_quadro ?? null);

        if (empty($quadro)) {
            exit(json_encode(['erro' => $this->quadro->errors()]));
        }

        $data->nome_quadro = $quadro->nome;

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_atividade()
    {
        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');

        $data = $this->KanbanAtividadeModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->KanbanAtividadeModel->errors()]));
        }

        $this->load->helper('time');
        $data->tempo_estimado = timeSimpleFormat($data->tempo_estimado);
        if ($data->data_limite) {
            $data->data_limite = date('d/m/Y', strtotime($data->data_limite));
        }

        $idDepto = $this->input->post('id_depto');
        $idArea = $this->input->post('id_area');
        $idSetor = $this->input->post('id_setor');

        $qb = $this->db
            ->select('id, nome')
            ->where('tipo', 'funcionario')
            ->where('status', 1);
        if ($idDepto) {
            $qb->where('id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('id_setor', $idSetor);
        }
        $rowUsuarios = $qb
            ->order_by('nome', 'asc')
            ->get('usuarios')
            ->result();

        $usuarios = ['' => 'selecione...'] + array_column($rowUsuarios, 'nome', 'id');
        $data->id_usuario_responsavel = form_dropdown('', $usuarios, $data->id_usuario_responsavel);

        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $rowColunas = $this->KanbanColunaModel
            ->where('id_quadro', $data->id_quadro)
            ->findAll();

        $colunas = array_column($rowColunas, 'nome', 'id');
        $data->id_etapa_atual = form_dropdown('', $colunas, $data->id_etapa_atual);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function editar_etapa()
    {
        $this->load->model('kanban_etapa_model', 'KanbanEtapaModel');

        $data = $this->KanbanEtapaModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->KanbanEtapaModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function salvar_quadro()
    {
        $post = $this->input->post();
        $post['id_empresa'] = $this->session->userdata('empresa');
        $this->load->library('entities');
        $data = $this->entities->create('KanbanQuadro', $post);

        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');

        $this->KanbanQuadroModel->setValidationLabel('nome', 'Nome');

        if ($this->KanbanQuadroModel->save($data) == false) {
            exit(json_encode(['erro' => $this->KanbanQuadroModel->errors()]));
        }

        $quadros = $this->db
            ->select('id, nome')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('kanban_quadros')
            ->result();

        $quadros = ['' => 'selecione...'] + array_column($quadros, 'nome', 'id');
        $id = !empty($data->id) ? $data->id : $this->KanbanQuadroModel->getInsertId();
        $quadros = form_dropdown('id_depto', $quadros, $id, 'onchange="filtrar();" class="form-control input-sm"');

        echo json_encode(['status' => true, 'quadros' => $quadros]);
    }

    //--------------------------------------------------------------------

    public function salvar_coluna()
    {
        $this->load->library('entities');
        $data = $this->entities->create('KanbanColuna', $this->input->post());

        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $this->KanbanColunaModel->setValidationLabels(['nome' => 'Nome da Coluna', 'cor' => 'Cor de Destaque']);

        if ($this->KanbanColunaModel->save($data) == false) {
            exit(json_encode(['erro' => $this->KanbanColunaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_atividade()
    {
        $post = $this->input->post();
        $post['id_empresa'] = $this->session->userdata('empresa');
        $this->load->library('entities');
        $data = $this->entities->create('KanbanAtividade', $post);

        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');
        $this->KanbanAtividadeModel->setValidationLabel('nome', 'Nome');

        if ($this->KanbanAtividadeModel->save($data) == false) {
            exit(json_encode(['erro' => $this->KanbanAtividadeModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function copiar_atividade()
    {
        $post = $this->input->post();
        $post['id_empresa'] = $this->session->userdata('empresa');
        $this->load->library('entities');
        $data = $this->entities->create('KanbanAtividade', $post);
        $data->id = null;

        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');
        $this->KanbanAtividadeModel->setValidationLabel('nome', 'Nome');

        if ($this->KanbanAtividadeModel->insert($data) == false) {
            exit(json_encode(['erro' => $this->KanbanAtividadeModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function mover_atividade()
    {
        $post = $this->input->post();

        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');

        $atividade = $this->KanbanAtividadeModel->findOne($post['id']);
        if (empty($atividade)) {
            exit(json_encode(['erro' => 'Atividade não encontrada.']));
        }

        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');

        $novaColuna = $this->KanbanColunaModel
            ->where('id_quadro', $atividade->id_quadro)
            ->order_by('id', 'asc')
            ->limit(1, $post['eixo_x'])
            ->first();

        $ordem = $post['eixo_y'] + 1;

        $this->db->trans_start();

        $this->db->query("UPDATE kanban_atividades SET ordem = 0 WHERE id = '$atividade->id'");
        $this->db->query("UPDATE kanban_atividades SET ordem = (ordem - 1) WHERE id_quadro = '$atividade->id_quadro' AND id_etapa_atual = '$atividade->id_etapa_atual' AND ordem > '$atividade->ordem' ORDER BY ordem ASC");
        $this->db->query("UPDATE kanban_atividades SET ordem = (ordem + 1) WHERE id_quadro = '$atividade->id_quadro' AND id_etapa_atual = '$novaColuna->id' AND  ordem >= '$ordem' ORDER BY ordem DESC");
        $this->KanbanAtividadeModel->update($atividade->id, ['id_etapa_atual' => $novaColuna->id, 'ordem' => $ordem]);

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível mover a atividade.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_etapa()
    {
        $this->load->library('entities');
        $data = $this->entities->create('KanbanEtapa', $this->input->post());

        $this->load->model('kanban_etapa_model', 'KanbanEtapaModel');
        $this->KanbanEtapaModel->setValidationLabel('nome', 'Nome');

        if ($this->KanbanEtapaModel->save($data) == false) {
            exit(json_encode(['erro' => $this->KanbanEtapaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_quadro()
    {
        $this->load->model('kanban_quadro_model', 'KanbanQuadroModel');
        if ($this->KanbanQuadroModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->KanbanQuadroModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_coluna()
    {
        $this->load->model('kanban_coluna_model', 'KanbanColunaModel');
        if ($this->KanbanColunaModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->KanbanColunaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_atividade()
    {
        $this->load->model('kanban_atividade_model', 'KanbanAtividadeModel');
        if ($this->KanbanAtividadeModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->KanbanAtividadeModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function excluir_etapa()
    {
        $this->load->model('kanban_etapa_model', 'KanbanEtapaModel');
        if ($this->KanbanEtapaModel->delete($this->input->post('id')) == false) {
            exit(json_encode(['erro' => $this->KanbanEtapaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }
}
