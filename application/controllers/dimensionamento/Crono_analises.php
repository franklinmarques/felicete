<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Crono_analises extends MY_Controller
{
    public function index()
    {
        $data = ['id_empresa' => $this->session->userdata('empresa')];

        $processos = $this->db
            ->where('id_empresa', $data['id_empresa'])
            ->get('dimensionamento_processos')
            ->result();

        $data['processos'] = ['' => 'selecione...'] + array_column($processos, 'nome', 'id');

        $this->load->view('dimensionamento/crono_analises', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $status = $this->input->post('status');

        $qb = $this->db
            ->select("a.nome, (CASE a.status WHEN 'A' THEN 'Ativa' WHEN 'I' THEN 'Inativa' END) AS status", false)
            ->select('b.nome AS padrao, a.data_inicio, a.data_termino, a.id, b.id_depto')
            ->select(["DATE_FORMAT(a.data_inicio, '%d/%m/%Y') AS data_inicio_de"], false)
            ->select(["DATE_FORMAT(a.data_termino, '%d/%m/%Y') AS data_termino_de"], false)
            ->join('dimensionamento_processos b', 'b.id = a.id_processo', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if ($this->input->post('ativos')) {
            $qb->where('(NOW() BETWEEN a.data_inicio AND a.data_termino)');
        }
        if ($status) {
            $qb->where('a.status', $status);
        }
        $query = $qb->get('dimensionamento_crono_analises a');

        $this->load->library('dataTables');

        $output = $this->datatables->generate($query);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->status,
                $row->padrao,
                $row->data_inicio_de,
                $row->data_termino_de,
                '<button class="btn btn-sm btn-info" onclick="editCronoAnalise(\'' . $row->id . '\')" title="Editar crono análise"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deleteCronoAnalise(\'' . $row->id . '\')" title="Excluir crono análise"><i class="glyphicon glyphicon-trash"></i></button>
                 <a class="btn btn-sm btn-primary" href="' . site_url('dimensionamento/executores/gerenciar/' . $row->id) . '" target="_blank" title="Gerenciar executores analisados">Analisados</a>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db
            ->select('id, id_empresa, id_processo, nome, status, base_tempo, unidade_producao')
            ->select(["DATE_FORMAT(data_inicio, '%d/%m/%Y') AS data_inicio"], false)
            ->select(["DATE_FORMAT(data_termino, '%d/%m/%Y') AS data_termino"], false)
            ->where('id', $this->input->post('id'))
            ->get('dimensionamento_crono_analises')
            ->row();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Análise não encontrada ou excluída recentemente.']));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $this->validarCronoAnalise();
        $this->db->trans_start();
        $this->db->insert('dimensionamento_crono_analises', $this->input->post());
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao cadastrar a análise.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $this->validarCronoAnalise();
        $data = $this->input->post();
        $id = $this->input->post('id');
        unset($data['id']);

        $this->db->trans_start();
        $this->db->update('dimensionamento_crono_analises', $data, ['id' => $id]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao alterar a análise.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    private function validarCronoAnalise(): void
    {
        $data = $this->input->post();
        unset($data['id'], $data['id_empresa']);
        if (empty(array_filter($data))) {
            exit(json_encode(['erro' => 'O formulário está vazio.']));
        }
        if ($data['data_inicio']) {
            $_POST['data_inicio'] = preg_replace('/(\d+)\/(\d+)\/(\d+)/', '$3-$2-$1', $data['data_inicio']);
        }
        if ($data['data_termino']) {
            $_POST['data_termino'] = preg_replace('/(\d+)\/(\d+)\/(\d+)/', '$3-$2-$1', $data['data_termino']);
        }

        $this->load->library('form_validation');

        $this->form_validation->set_rules('nome', '"Nome"', 'required|max_length[255]');
        $this->form_validation->set_rules('data_inicio', '"Data Início"', 'required|valid_date');
        $this->form_validation->set_rules('data_termino', '"Data Término"', 'required|valid_date|after_or_equal_date[data_inicio]');
        $this->form_validation->set_rules('unidade_producao', '"Unidade Produção"', 'max_length[30]');

        if ($this->form_validation->run() == false) {
            exit(json_encode(['erro' => $this->form_validation->error_string(' ', ' ')]));
        }

        $count = $this->db
            ->where('id !=', $this->input->post('id'))
            ->where('id_empresa', $this->input->post('id_empresa'))
            ->where('nome', $this->input->post('nome'))
            ->get('dimensionamento_crono_analises')
            ->num_rows();

        if ($count > 0) {
            exit(json_encode(['erro' => 'O campo "Nome" já existe, ele deve ser único.']));
        }
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->db->trans_start();
        $this->db->delete('dimensionamento_crono_analises', ['id' => $this->input->post('id')]);
        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            exit(json_encode(['erro' => 'Erro ao excluir a análise.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function editar_executores()
    {
        $cronoAnalise = $this->db
            ->select('a.*, b.id_depto', false)
            ->join('dimensionamento_processos b', 'b.id = a.id_processo')
            ->where('a.id', $this->input->post('id'))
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
            'data_inicio_apuracao' => dateFormat($cronoAnalise->data_inicio_apuracao),
            'data_termino_apuracao' => dateFormat($cronoAnalise->data_termino_apuracao),
            'tipo_apuracao' => $cronoAnalise->tipo_apuracao,
            'nivel_apuracao' => $cronoAnalise->nivel_apuracao,
            'processos' => form_dropdown('', $processos, $cronoAnalise->id_processo_apuracao),
            'atividades' => form_dropdown('', $atividades, $cronoAnalise->id_atividade_apuracao),
            'etapas' => form_dropdown('', $etapas, $cronoAnalise->id_etapa_apuracao),
            'status_apontamento' => $cronoAnalise->status_apontamento,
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

    public function salvar_executores()
    {
        $idCronoAnalise = $this->input->post('id_crono_analise');
        $tipo = $this->input->post('tipo');
        $equipes = $this->input->post('id_equipe');
        $executores = $this->input->post('id_usuario');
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
        $this->db
            ->set($dataCronoAnalise)
            ->where('id', $idCronoAnalise)
            ->update('dimensionamento_crono_analises');

        $this->db
            ->where('id_crono_analise', $idCronoAnalise)
            ->where('tipo', 'E')
            ->where_not_in('id_usuario', $equipes)
            ->delete('dimensionamento_executores');

        $this->db
            ->where('id_crono_analise', $idCronoAnalise)
            ->where('tipo', 'C')
            ->where_not_in('id_usuario', $executores)
            ->delete('dimensionamento_executores');

        if ($tipo === 'E') {
            $data = $this->db
                ->select("'$idCronoAnalise' AS id_crono_analise", false)
                ->select("'$tipo' AS tipo", false)
                ->select('a.id AS id_equipe')
                ->join('dimensionamento_executores b', "b.id_equipe = a.id AND b.id_crono_analise = '$idCronoAnalise'", 'left')
                ->where_in('a.id', $equipes)
                ->where('b.id', null)
                ->order_by('a.nome', 'asc')
                ->get('dimensionamento_equipes a')
                ->result_array();
        } elseif ($tipo === 'C') {
            $data = $this->db
                ->select("'$idCronoAnalise' AS id_crono_analise", false)
                ->select("'$tipo' AS tipo", false)
                ->select('a.id AS id_usuario')
                ->join('dimensionamento_executores b', "b.id_usuario = a.id AND b.id_crono_analise = '$idCronoAnalise'", 'left')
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
}
