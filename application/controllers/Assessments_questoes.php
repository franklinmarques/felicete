<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Assessments_questoes extends MY_Controller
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

        $assessment = $this->db
            ->get_where('assessments_modelos', ['id' => $id])
            ->row();

        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_modelo'] = $assessment->id;
        $data['tipo'] = $assessment->tipo;
        $data['modelo'] = $assessment->nome;
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $this->load->view('assessments_questoes', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.pergunta,
                       a.id,
                       a.tipo_eneagrama
                FROM assessments_perguntas a
                WHERE a.id_modelo = '$id'
                ORDER BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_resposta(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.alternativa,
                       a.peso
                FROM assessments_alternativas a
                INNER JOIN assessments_modelos b ON
                           b.id = a.id_modelo
                WHERE a.id_modelo = '$id' AND
                      a.id_pergunta IS NULL 
                GROUP by a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->alternativa,
                $row->peso,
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
            ->get('assessments_perguntas')
            ->row();

        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM assessments_alternativas a
                INNER JOIN assessments_perguntas b ON
                           b.id = a.id_pergunta
                WHERE a.id_pergunta = '$data->id'";
        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_resposta(string $id = null)
    {
        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM assessments_alternativas a
                INNER JOIN assessments_modelos b ON
                           b.id = a.id_modelo
                WHERE b.id = '$id'
                LIMIT 0, 6";

        $data = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('assessments_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $tipoEneagrama = $this->input->post('tipo_eneagrama');
        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
            'tipo_eneagrama' => ($tipoEneagrama ?: null),
        ];

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('assessments_perguntas', $data));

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
        $modelo = $this->db
            ->where('id', $this->input->post('id_modelo'))
            ->get('assessments_modelos')
            ->row();

        if (empty($modelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de testes de seleção não foi encontrado']));
        }

        $tipoEneagrama = $this->input->post('tipo_eneagrama');
        $data = [
            'id_modelo' => $modelo->id,
            'pergunta' => $this->input->post('pergunta'),
            'tipo_eneagrama' => ($tipoEneagrama ?: null),
        ];

        $this->db->trans_begin();

        $updateString = $this->db->update_string('assessments_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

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

    public function ajax_update_resposta()
    {
        $idModelo = $this->input->post('id_modelo');

        if (empty($idModelo)) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de avaliação não foi encontrado']));
        }

        $idAlternativas = $this->input->post('id_alternativa');

        $alternativas = $this->input->post('alternativa');

        $peso = $this->input->post('peso');

        $this->db->trans_begin();

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            if ($alternativa) {

                if ($idAlternativas[$k]) {
                    $where = [
                        'id' => $idAlternativas[$k],
                        'id_modelo' => $idModelo,
                    ];

                    $updateString = $this->db->update_string('assessments_alternativas', $data, $where);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('assessments_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativas[$k]) {
                $this->db->query("DELETE FROM assessments_alternativas WHERE id = $idAlternativas[$k]");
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
        $this->db->trans_begin();

        $this->db->query('DELETE FROM assessments_perguntas WHERE id = ?', $id);

        $this->db->trans_complete();

        $status = $this->db->trans_status();
        if ($status === false) {
            $this->db->trans_rollback();
        } else {
            $this->db->trans_commit();
        }

        echo json_encode(['status' => $status !== false]);
    }
}
