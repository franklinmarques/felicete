<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Estruturas extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function processos()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function atividades()
    {
        $this->gerenciar(1);
    }

    //--------------------------------------------------------------------

    public function etapas()
    {
        $this->gerenciar(2);
    }

    //--------------------------------------------------------------------

    public function itens()
    {
        $this->gerenciar(3);
    }

    //--------------------------------------------------------------------

    private function gerenciar(?int $indice = 0): void
    {
        $data = $this->input->get();
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['indice'] = $indice;

        if ($this->session->userdata('tipo') == 'funcionario') {
            $usuario = $this->db
                ->select('b.id AS id_depto, c.id AS id_area, d.id AS id_setor')
                ->select('b.nome AS depto, c.nome AS area, d.nome AS setor')
                ->join('empresa_departamentos b', 'b.id = a.id_depto OR b.nome = a.depto')
                ->join('empresa_areas c', 'c.id = a.id_area OR c.nome = a.area')
                ->join('empresa_setores d', 'd.id = a.id_setor OR d.nome = a.setor')
                ->where('a.id', $this->session->userdata('id'))
                ->get('usuarios a')
                ->row();

            $data['depto'] = [$usuario->id_depto => $usuario->depto];
            $data['area'] = [$usuario->id_area => $usuario->area];
            $data['setor'] = [$usuario->id_setor => $usuario->setor];
        } else {
            $deptos = $this->db
                ->select('id, nome')
                ->where('id_empresa', $this->session->userdata('empresa'))
                ->order_by('nome', 'asc')
                ->get('empresa_departamentos')
                ->result();

            $data['depto'] = ['' => 'Todos'] + array_column($deptos, 'nome', 'id');
            $data['area'] = ['' => 'Todas'];
            $data['setor'] = ['' => 'Todos'];
        }

        $this->load->model('dimensionamento_etapa_model', 'DimensionamentoEtapaModel');
        $data['graus_complexidade'] = ['' => 'selecione...'] + $this->DimensionamentoEtapaModel::GRAUS_COMPLEXIDADE;
        $data['tipos_atividade'] = ['' => 'selecione...'] + $this->DimensionamentoEtapaModel::DETALHES_TIPOS_ATIVIDADE;
        $data['tamanhos_item'] = ['' => 'selecione...'] + $this->DimensionamentoEtapaModel::TAMANHOS_ITEM;

        $this->load->view('dimensionamento/estruturas', $data);
    }

    //--------------------------------------------------------------------

    public function filtrar_estrutura()
    {
        $depto = $this->input->post('depto');
        $area = $this->input->post('area');
        $setor = $this->input->post('setor');

        $rowAreas = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_departamentos b', 'b.id = a.id_departamento')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('b.id', $depto)
            ->order_by('a.nome', 'asc')
            ->get('empresa_areas a')
            ->result();

        $areas = array_column($rowAreas, 'nome', 'id');

        $rowSetores = $this->db
            ->select('a.id, a.nome')
            ->join('empresa_areas b', 'b.id = a.id_area')
            ->join('empresa_departamentos c', 'c.id = b.id_departamento')
            ->where('c.id_empresa', $this->session->userdata('empresa'))
            ->where('c.id', $depto)
            ->where('b.id', $area)
            ->order_by('a.nome', 'asc')
            ->get('empresa_setores a')
            ->result();

        $setores = array_column($rowSetores, 'nome', 'id');

        $data['area'] = form_dropdown('', ['' => 'Todas'] + $areas, $area);
        $data['setor'] = form_dropdown('', ['' => 'Todos'] + $setores, $setor);

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_list_processos()
    {
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');

        $qb = $this->db
            ->select('nome, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if ($idDepto) {
            $qb->where('id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('id_setor', $idSetor);
        }
        $query = $qb->get('dimensionamento_processos');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                '<button class="btn btn-sm btn-info" onclick="editProcesso(\'' . $row->id . '\')" title="Editar processo"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteProcesso(\'' . $row->id . '\')" title="Excluir processo"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="nextAtividade(\'' . $row->id . '\')" title="Lista de atividades"><i class="glyphicon glyphicon-list"></i> Atividades</button>
                 <button class="btn btn-sm btn-info" onclick="addAtividade(\'' . $row->id . '\')" title="Nova atividade"><i class="glyphicon glyphicon-plus"></i> Atividade</button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_atividades()
    {
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idProcesso = $this->input->post('id_processo');

        $qb = $this->db
            ->select('a.nome AS processo, b.nome, b.id')
            ->join('dimensionamento_atividades b', 'b.id_processo = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($idDepto) {
            $qb->where('a.id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('a.id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('a.id_setor', $idSetor);
        }
        if ($idProcesso) {
            $qb->where('a.id', $idProcesso);
        }
        $query = $qb->get('dimensionamento_processos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editAtividade(\'' . $row->id . '\')" title="Editar atividade"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteAtividade(\'' . $row->id . '\')" title="Excluir atividade"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="nextEtapa(\'' . $row->id . '\')" title="Lista de etapas"><i class="glyphicon glyphicon-list"></i> Etapas</button>
                 <button class="btn btn-sm btn-info" onclick="addEtapa(\'' . $row->id . '\')" title="Nova etapa"><i class="glyphicon glyphicon-plus"></i> Etapa</button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" disabled title="Editar atividade"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" disabled title="Excluir atividade"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" disabled title="Lista de etapas"><i class="glyphicon glyphicon-list"></i> Etapas</button>
                 <button class="btn btn-sm btn-info" disabled title="Nova etapa"><i class="glyphicon glyphicon-plus"></i> Etapa</button>';
            }

            $data[] = [
                $row->processo,
                $row->nome,
                $acoes,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_etapas()
    {
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idProcesso = $this->input->post('id_processo');
        $idAtividade = $this->input->post('id_atividade');

        $qb = $this->db
            ->select('a.nome AS processo, b.nome AS atividade, c.nome')
            ->select("(CASE c.grau_complexidade WHEN 1 THEN 'Extremamente baixa'
                                                WHEN 2 THEN 'Baixa'
                                                WHEN 3 THEN 'Média'
                                                WHEN 4 THEN 'Alta'
                                                WHEN 5 THEN 'Extremamente alta'
                                                END) AS grau_complexidade, c.id", false)
            ->join('dimensionamento_atividades b', 'b.id_processo = a.id')
            ->join('dimensionamento_etapas c', 'c.id_atividade = b.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($idDepto) {
            $qb->where('a.id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('a.id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('a.id_setor', $idSetor);
        }
        if ($idProcesso) {
            $qb->where('a.id', $idProcesso);
        }
        if ($idAtividade) {
            $qb->where('b.id', $idAtividade);
        }
        $query = $qb->get('dimensionamento_processos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editEtapa(\'' . $row->id . '\')" title="Editar etapa"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteEtapa(\'' . $row->id . '\')" title="Excluir etapa"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" onclick="nextItem(\'' . $row->id . '\')" title="Lista de itens"><i class="glyphicon glyphicon-list"></i> Itens</button>
                 <button class="btn btn-sm btn-info" onclick="addItem(\'' . $row->id . '\')" title="Novo item"><i class="glyphicon glyphicon-plus"></i> Item</button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" disabled title="Editar etapa"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" disabled title="Excluir etapa"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-primary" disabled title="Lista de itens"><i class="glyphicon glyphicon-list"></i> Itens</button>
                 <button class="btn btn-sm btn-info" disabled title="Novo item"><i class="glyphicon glyphicon-plus"></i> Item</button>';
            }

            $data[] = [
                $row->processo,
                $row->atividade,
                $row->nome,
                $row->grau_complexidade,
                $acoes,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_itens()
    {
        $idDepto = $this->input->post('depto');
        $idArea = $this->input->post('area');
        $idSetor = $this->input->post('setor');
        $idProcesso = $this->input->post('id_processo');
        $idAtividade = $this->input->post('id_atividade');
        $idEtapa = $this->input->post('id_etapa');

        $qb = $this->db
            ->select('a.nome AS processo, b.nome AS atividade, c.nome AS etapa, d.nome, d.descricao, d.id')
            ->join('dimensionamento_atividades b', 'b.id_processo = a.id')
            ->join('dimensionamento_etapas c', 'c.id_atividade = b.id')
            ->join('dimensionamento_itens d', 'd.id_etapa = c.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($idDepto) {
            $qb->where('a.id_depto', $idDepto);
        }
        if ($idArea) {
            $qb->where('a.id_area', $idArea);
        }
        if ($idSetor) {
            $qb->where('a.id_setor', $idSetor);
        }
        if ($idProcesso) {
            $qb->where('a.id', $idProcesso);
        }
        if ($idAtividade) {
            $qb->where('b.id', $idAtividade);
        }
        if ($idEtapa) {
            $qb->where('c.id', $idEtapa);
        }
        $query = $qb->get('dimensionamento_processos a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editItem(\'' . $row->id . '\')" title="Editar item"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteItem(\'' . $row->id . '\')" title="Excluir item"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" disabled title="Editar item"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" disabled title="Excluir item"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->processo,
                $row->atividade,
                $row->etapa,
                $row->nome,
                $row->descricao,
                $acoes,
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_nova_atividade()
    {
        $data = $this->db
            ->select('nome AS processo')
            ->where('id', $this->input->post('id_processo'))
            ->get('dimensionamento_processos')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_nova_etapa()
    {
        $data = $this->db
            ->select('a.nome AS atividade, b.nome AS processo, 3 AS grau_complexidade')
            ->join('dimensionamento_processos b', 'b.id = a.id_processo')
            ->where('a.id', $this->input->post('id_atividade'))
            ->get('dimensionamento_atividades a')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_novo_item()
    {
        $data = $this->db
            ->select('a.nome AS etapa, b.nome AS atividade, c.nome AS processo')
            ->join('dimensionamento_atividades b', 'b.id = a.id_atividade')
            ->join('dimensionamento_processos c', 'c.id = b.id_processo')
            ->where('a.id', $this->input->post('id_etapa'))
            ->get('dimensionamento_etapas a')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_processo()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('dimensionamento_processos')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Processo não encontrado ou excluído recentemente.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_atividade()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('dimensionamento_atividades')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Atividade não encontrada ou excluída recentemente.']));
        }

        $data->nomes = $this->db
            ->select('nome AS processo')
            ->where('id', $data->id_processo)
            ->get('dimensionamento_processos')
            ->row_array();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_etapa()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('dimensionamento_etapas')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Etapa não encontrada ou excluída recentemente.']));
        }

        $data->peso_item = str_replace('.', ',', $data->peso_item);

        $data->nomes = $this->db
            ->select('a.nome AS atividade, b.nome AS processo')
            ->join('dimensionamento_processos b', 'b.id = a.id_processo')
            ->where('a.id', $data->id_atividade)
            ->get('dimensionamento_atividades a')
            ->row_array();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_item()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('dimensionamento_itens')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Item não encontrado ou excluído recentemente.']));
        }

        $data->valor = str_replace('.', ',', $data->valor);

        $data->nomes = $this->db
            ->select('a.nome AS etapa, b.nome AS atividade, c.nome AS processo')
            ->join('dimensionamento_atividades b', 'b.id = a.id_atividade')
            ->join('dimensionamento_processos c', 'c.id = b.id_processo')
            ->where('a.id', $data->id_etapa)
            ->get('dimensionamento_etapas a')
            ->row_array();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add_processo()
    {
        $this->validarNome('processos', $this->input->post('nome'));

        $this->db->trans_start();
        $this->db->insert('dimensionamento_processos', $this->input->post());
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao cadastrar o processo.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_atividade()
    {
        $this->validarNome('atividades', $this->input->post('nome'));

        $this->db->trans_start();
        $this->db->insert('dimensionamento_atividades', $this->input->post());
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao cadastrar a atividade.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_etapa()
    {
        $this->validarNome('etapas', $this->input->post('nome'));

        $data = $this->input->post();
        if (strlen($data['peso_item'])) {
            $data['peso_item'] = str_replace(',', '.', $data['peso_item']);
        } else {
            $data['peso_item'] = null;
        }

        $this->db->trans_start();
        $this->db->insert('dimensionamento_etapas', $this->input->post());
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao cadastrar a etapa.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_item()
    {
        $this->validarNome('itens', $this->input->post('nome'));

        $data = $this->input->post();
        if (strlen($data['valor'])) {
            $data['valor'] = str_replace(['.', ','], ['', '.'], $data['valor']);
        } else {
            $data['valor'] = null;
        }

        $this->db->trans_start();
        $this->db->insert('dimensionamento_itens', $data);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao cadastrar o item.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_processo()
    {
        $data = $this->input->post();
        $this->validarNome('processos', $data['nome']);
        $id = $this->input->post('id');
        unset($data['id']);

        $this->db->trans_start();
        $this->db->update('dimensionamento_processos', $data, ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao alterar o processo.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_atividade()
    {
        $data = $this->input->post();
        $this->validarNome('atividades', $data['nome']);
        $id = $this->input->post('id');
        unset($data['id']);

        $this->db->trans_start();
        $this->db->update('dimensionamento_atividades', $data, ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao alterar a atividade.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_etapa()
    {
        $data = $this->input->post();

        $this->validarNome('etapas', $data['nome']);

        if (strlen($data['peso_item'])) {
            $data['peso_item'] = str_replace(',', '.', $data['peso_item']);
        } else {
            $data['peso_item'] = null;
        }

        $id = $this->input->post('id');
        unset($data['id']);

        $this->db->trans_start();
        $this->db->update('dimensionamento_etapas', $data, ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao alterar a etapa.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_item()
    {
        $data = $this->input->post();
        $this->validarNome('itens', $data['nome']);

        if (strlen($data['valor'])) {
            $data['valor'] = str_replace(['.', ','], ['', '.'], $data['valor']);
        } else {
            $data['valor'] = null;
        }

        $id = $this->input->post('id');
        unset($data['id']);

        $this->db->trans_start();
        $this->db->update('dimensionamento_itens', $data, ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao alterar o item.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    private function validarNome(string $tabela, string $nome = ''): void
    {
        if (strlen($nome) == 0) {
            exit(json_encode(['erro' => 'O campo "Nome" é obrigatório.']));
        } elseif (strlen($nome) > 255) {
            exit(json_encode(['erro' => 'O campo "Nome" ultrapassou o limite de 255 caracteres.']));
        }

        $qb = $this->db
            ->where('id !=', $this->input->post('id'))
            ->where('nome', $this->input->post('nome'));
        switch ($tabela) {
            case 'itens':
                $qb->where('id_etapa', $this->input->post('id_etapa'));
                break;
            case 'etapas':
                $qb->where('id_atividade', $this->input->post('id_atividade'));
                break;
            case 'atividades':
                $qb->where('id_processo', $this->input->post('id_processo'));
                break;
            case 'processos':
                $qb->where('id_empresa', $this->input->post('id_empresa'))
                    ->where('id_depto', $this->input->post('id_depto'))
                    ->where('id_area', $this->input->post('id_area'))
                    ->where('id_setor', $this->input->post('id_setor'));
                break;
        }
        $count = $qb
            ->get('dimensionamento_' . $tabela)
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'O campo "Nome" já existe, ele deve ser único.']));
        }
    }

    //--------------------------------------------------------------------

    public function ajax_delete_processo()
    {
        $this->db->trans_start();
        $this->db->delete('dimensionamento_processos', ['id' => $this->input->post('id')]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao excluir o processo.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_atividade()
    {
        $this->db->trans_start();
        $this->db->delete('dimensionamento_atividades', ['id' => $this->input->post('id')]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao excluir a atividade.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_etapa()
    {
        $this->db->trans_start();
        $this->db->delete('dimensionamento_etapas', ['id' => $this->input->post('id')]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao excluir a etapa.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_item()
    {
        $this->db->trans_start();
        $this->db->delete('dimensionamento_itens', ['id' => $this->input->post('id')]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao excluir o item.']));
        }

        echo json_encode(['status' => true]);
    }
}
