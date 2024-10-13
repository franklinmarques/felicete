<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Biblioteca extends MY_Controller
{
    public function index()
    {
        $data = [
            'id_empresa' => $this->session->userdata('empresa'),
            'tipo' => '',
            'nome' => 'Modelo de recrutamento',
        ];

        $this->load->view('ead/biblioteca_questoes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->session->userdata('id');
        }

        $sql = "SELECT a.nome, 
                       (CASE tipo WHEN 1 THEN 'Múltiplas alternativas'                               
                                  WHEN 2 THEN 'Dissertativa' 
                                  WHEN 3 THEN 'Múltiplas alternativas (quick quiz)' 
                                  ELSE '' END) AS tipo,
                       a.id
                FROM biblioteca_questoes a 
                WHERE a.id_empresa = '$id'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->nome,
                $row->tipo,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editQuestao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deleteQuestao(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>
                 <button class="btn btn-sm btn-info" title="Editar questão" onclick="editConteudo(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i> Editar Questão</button>
                 <button class="btn btn-sm btn-info" title="Editar respostas" onclick="editRespostas(\'' . $row->id . '\')"><i class="glyphicon glyphicon-list"></i> Editar respostas</button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data = $this->db->get_where('biblioteca_questoes', ['id' => $this->input->post('id')])->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_conteudo()
    {
        $data = $this->db
            ->select('id, conteudo')
            ->get_where('biblioteca_questoes', ['id' => $this->input->post('id')])
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_respostas()
    {
        $id = $this->input->post('id');

        $data = $this->db
            ->select('id AS id_questao, nome, tipo, feedback_correta, feedback_incorreta')
            ->where('id', $id)
            ->get('biblioteca_questoes')
            ->row();

        $sql = "SELECT b.id,
                       b.alternativa,
                       b.peso
                FROM biblioteca_questoes a
                LEFT JOIN biblioteca_alternativas b ON
                          b.id_questao = a.id
                WHERE a.id = '$id'";
        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $perguntas = $this->input->post('perguntas');
        $alternativas = $this->input->post('alternativas');
        $aleatorizacao = '';
        if ($perguntas && $alternativas) {
            $aleatorizacao = 'T';
        } elseif ($perguntas) {
            $aleatorizacao = 'P';
        } elseif ($alternativas) {
            $aleatorizacao = 'A';
        }

        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacoes' => $this->input->post('observacoes'),
            'aleatorizacao' => $aleatorizacao,
        ];

        $this->db->trans_start();
        $this->db->insert('biblioteca_questoes', $data);
        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $id = $this->input->post('id');
        $tipo = $this->input->post('tipo');
        $perguntas = $this->input->post('perguntas');
        $alternativas = $this->input->post('alternativas');
        $aleatorizacao = '';
        if ($perguntas && $alternativas) {
            $aleatorizacao = 'T';
        } elseif ($perguntas) {
            $aleatorizacao = 'P';
        } elseif ($alternativas) {
            $aleatorizacao = 'A';
        }

        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $tipo,
            'observacoes' => $this->input->post('observacoes'),
            'aleatorizacao' => $aleatorizacao,
        ];

        $this->db->trans_start();

        $this->db->update('biblioteca_questoes', $data, ['id' => $id]);
        if ($tipo == '2') {
            $this->db->delete('biblioteca_alternativas', $data, ['id_questao' => $id]);
        }
        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_conteudo()
    {
        $id = $this->input->post('id');
        $data = ['conteudo' => $this->input->post('conteudo')];

        $this->db->trans_start();
        $this->db->update('biblioteca_questoes', $data, ['id' => $id]);
        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function salvar_respostas()
    {
        $questao = $this->db
            ->select('id, tipo')
            ->where('id', $this->input->post('id_questao'))
            ->get('biblioteca_questoes')
            ->row();

        if (empty($questao)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'A questão não foi encontrada']));
        }

        $data = [
            'feedback_correta' => $this->input->post('feedback_correta'),
            'feedback_incorreta' => $this->input->post('feedback_incorreta'),
        ];

        $this->db->trans_begin();

        $updateString = $this->db->update_string('biblioteca_questoes', $data, ['id' => $questao->id]);
        $this->db->query($updateString);

        $idAlternativa = $this->input->post('id_alternativa');
        if (in_array($questao->tipo, ['1', '3'])) {
            $alternativas = $this->input->post('alternativa');
        } else {
            $alternativas = array_pad([], 6, '');
        }

        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_questao' => $questao->id,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];
            if ($alternativa) {
                if ($idAlternativa[$k]) {
                    $updateString = $this->db->update_string('biblioteca_alternativas', $data, ['id' => $idAlternativa[$k]]);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('biblioteca_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativa[$k]) {
                $this->db->query("DELETE FROM biblioteca_alternativas WHERE id = $idAlternativa[$k]");
            }
        }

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

    public function ajax_delete()
    {
        $this->db->trans_start();
        $this->db->delete('biblioteca_questoes', ['id' => $this->input->post('id')]);
        $this->db->trans_complete();
        $status = $this->db->trans_status();

        echo json_encode(['status' => $status !== false]);
    }
}
