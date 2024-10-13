<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Assessments_modelos extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'nome' => 'Modelo de recrutamento',
        ];

        $this->load->view('assessments_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list()
    {
        $sql = "SELECT nome,
                       tipo,
                       id,
                       (CASE tipo WHEN 'C' THEN 'Perfil Comportamental'
                                  WHEN 'N' THEN 'Potencial - NineBox'
                                  ELSE '' END) AS nome_tipo 
                FROM assessments_modelos 
                WHERE id_empresa = '{$this->session->userdata('empresa')}'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->tipo == 'C') {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              <a class="btn btn-sm btn-primary" href="' . site_url('assessments_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Instruções</a>
                          <a class="btn btn-sm btn-primary" href="' . site_url('assessments_questoes/gerenciar/' . $row->id) . '" title="Editar questões" ><i class="glyphicon glyphicon-list-alt"></i> Questões</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
			              <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteTeste(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
			              <a class="btn btn-sm btn-primary" href="' . site_url('assessments_modelos/instrucoes/' . $row->id) . '" title="Editar instruções" ><i class="glyphicon glyphicon-pencil"></i> Instruções</a>
                          <button class="btn btn-sm btn-primary" disabled title="Editar questões" ><i class="glyphicon glyphicon-list-alt"></i> Questões</button>';
            }

            $data[] = [
                $row->nome,
                $row->nome_tipo,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db->get_where('assessments_modelos', ['id' => $id])->row();
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $perguntas = $this->input->post('perguntas');
        $alternativas = $this->input->post('alternativas');
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'aleatorizacao' => strlen($aleatorizacao) > 0 ? $aleatorizacao : null,
        ];
        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $status = $this->db->insert('assessments_modelos', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $perguntas = $this->input->post('perguntas');
        $alternativas = $this->input->post('alternativas');
        $aleatorizacao = $perguntas && $alternativas ? 'T' : $perguntas . $alternativas;
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'aleatorizacao' => strlen($aleatorizacao) > 0 ? $aleatorizacao : null,
        ];
        if (empty($data['nome'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não deve ficar sem nome']));
        }

        $this->db->trans_begin();

        $update = $this->db->update_string('assessments_modelos', $data, ['id' => $this->input->post('id')]);
        $this->db->query($update);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $status = $this->db->delete('assessments_modelos', ['id' => $id]);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function instrucoes(string $id = null)
    {
        $modelo = $this->db
            ->where('id', $id)
            ->get('assessments_modelos')
            ->row();

        $data = [
            'modelo' => $modelo->id,
            'nome' => $modelo->nome,
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'instrucoes' => $modelo->instrucoes,
        ];

        $this->load->view('assessments_instrucoes', $data);
    }

    //--------------------------------------------------------------------

    public function salvar_instrucoes()
    {
        if (empty($this->input->post('id'))) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo não foi encontrado']));
        }

        if (strlen($this->input->post('instrucoes')) > 0) {
            $data = ['instrucoes' => $this->input->post('instrucoes')];
        } else {
            $data = ['instrucoes' => null];
        }

        if (!$this->db->update('assessments_modelos', $data, ['id' => $this->input->post('id')])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'Erro ao editar instruções, tente novamente']));
        }

        echo json_encode(['retorno' => 1, 'aviso' => 'Instruções editadas com sucesso', 'redireciona' => 1, 'pagina' => site_url('recrutamento_modelos')]);
    }
}
