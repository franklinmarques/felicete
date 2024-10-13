<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_alternativas extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $avaliacao = $this->db
            ->get_where('avaliacao_exp_modelos', ['id' => $id])
            ->row();

        $data = [
            'id_modelo' => $avaliacao->id,
            'modelo' => $avaliacao->nome,
            'tipo' => $avaliacao->tipo == 'C' ? 'de clima' : 'de perfil',
            'id_usuario' => $this->session->userdata('id'),
            'id_empresa' => $this->session->userdata('empresa'),
        ];

        $this->load->view('avaliacaoexp_alternativas', $data);
    }

    //--------------------------------------------------------------------

    public function respostas_mistas(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $avaliacao = $this->db
            ->get_where('avaliacao_exp_modelos', ['id' => $id])
            ->row();

        $data = [
            'id_modelo' => $avaliacao->id,
            'modelo' => $avaliacao->nome,
            'tipo' => $avaliacao->tipo == 'C' ? 'de clima' : 'de perfil',
            'id_usuario' => $this->session->userdata('id'),
            'id_empresa' => $this->session->userdata('empresa'),
        ];

        $this->load->view('avaliacaoexp_alternativas_mistas', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.pergunta,
                       b.alternativa,
                       b.peso,
                       a.id,
                       a.tipo
                FROM avaliacao_exp_perguntas a
                LEFT JOIN avaliacao_exp_alternativas b ON
                          b.id_pergunta = a.id AND 
                          b.id_modelo = a.id_modelo
                WHERE a.id_modelo = '$id' 
                ORDER BY a.id, 
                         b.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->tipo == 'A') {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editPerguntaDissertativa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePerguntaDissertativa(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>';
            }

            $data[] = [
                $row->pergunta,
                $row->alternativa,
                $row->peso,
                $acoes,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('avaliacao_exp_perguntas')
            ->row();

        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM avaliacao_exp_perguntas b
                LEFT JOIN avaliacao_exp_alternativas a ON
                           b.id = a.id_pergunta AND
                           b.id_modelo = a.id_modelo
                WHERE a.id_pergunta = '$data->id'";
        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_dissertativa()
    {
        $data = $this->db
            ->where('id', $this->input->post('id'))
            ->get('avaliacao_exp_perguntas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo' => $this->input->post('tipo'),
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de pesquisa não foi encontrado']));
        }

        if (empty($data['tipo'])) {
            unset($data['tipo']);
        }

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('avaliacao_exp_perguntas', $data));

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->db->insert_id();
        $alternativas = $this->input->post('alternativa');
        if ($alternativas) {
            $alternativas = array_filter($alternativas);
        } else {
            $alternativas = [];
        }
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            $this->db->query($this->db->insert_string('avaliacao_exp_alternativas', $data));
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

    public function ajax_update()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo' => $this->input->post('tipo'),
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliacao não foi encontrado']));
        }

        if (empty($data['tipo'])) {
            unset($data['tipo']);
        }

        $this->db->trans_begin();

        $updateString = $this->db->update_string('avaliacao_exp_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $idAlternativa = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        if (empty($alternativas)) {
            $alternativas = [];
        }
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];
            if ($alternativa) {
                if ($idAlternativa[$k]) {
                    $updateString = $this->db->update_string('avaliacao_exp_alternativas', $data, ['id' => $idAlternativa[$k]]);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('avaliacao_exp_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativa[$k]) {
                $this->db->query("DELETE FROM avaliacao_exp_alternativas WHERE id = $idAlternativa[$k]");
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

    public function ajax_delete(string $id = null)
    {
        $sql = 'DELETE a FROM avaliacao_exp_alternativas a
                INNER JOIN avaliacao_exp_perguntas b ON
                           b.id = a.id_pergunta AND
                           b.id_modelo = a.id_modelo
                WHERE a.id_pergunta = ?';

        $this->db->trans_begin();

        $this->db->query($sql, $id);
        $this->db->query('DELETE FROM avaliacao_exp_perguntas WHERE id = ?', $id);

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

    public function ajax_delete_dissertativa()
    {
        $status = $this->db->delete('avaliacao_exp_perguntas', ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }
}
