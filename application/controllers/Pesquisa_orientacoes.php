<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_orientacoes extends MY_Controller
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
        $data['id_usuario'] = $this->session->userdata('id');

        $pesquisa = $this->db
            ->get_where('pesquisa_modelos', ['id' => $id])
            ->row();

        if ($pesquisa->exclusao_bloqueada) {
            redirect(site_url('pesquisa_modelos'));
            exit;
        }

        $data['id_modelo'] = $pesquisa->id;
        $data['modelo'] = $pesquisa->nome;
        switch ($pesquisa->tipo) {
            case 'C':
                $data['tipo'] = 'de clima';
                break;
            case 'E':
                $data['tipo'] = 'de personalidade';
                break;
            case 'P':
            case 'M':
                $data['tipo'] = 'de perfil';
                break;
            case 'O':
                $data['tipo'] = 'de orientações';
                break;
            default:
                $data['tipo'] = 'de clima';
        }
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        if ($pesquisa->tipo == 'M') {
            $this->load->view('pesquisa_personalidade', $data);
        } else {
            $this->load->view('pesquisa_orientacoes', $data);
        }
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT b.pergunta,
                       c.alternativa,
                       c.peso,
                       b.id,
                       NULL AS escala
                FROM pesquisa_modelos a
                INNER JOIN pesquisa_perguntas b ON
                           b.id_modelo = a.id
                INNER JOIN pesquisa_alternativas c ON
                           c.id_pergunta = b.id
                WHERE a.id = '$id' 
                ORDER BY b.id, 
                         c.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->alternativa,
                $row->peso,
                '<button class="btn btn-sm btn-info" title="Editar" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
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
            ->get('pesquisa_perguntas')
            ->row();

        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM pesquisa_alternativas a
                INNER JOIN pesquisa_perguntas b ON
                           b.id = a.id_pergunta AND
                           b.id_modelo = a.id_modelo
                WHERE a.id_pergunta = '$data->id'";

        $data->alternativas = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'N',
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de pesquisa não foi encontrado']));
        }

        $this->db->trans_begin();

        $this->db->query($this->db->insert_string('pesquisa_perguntas', $data));

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->db->insert_id();
        $alternativas = array_filter($this->input->post('alternativa'));
        $peso = $this->input->post('peso');

        foreach ($alternativas as $k => $alternativa) {
            $data = [
                'id_modelo' => $idModelo,
                'id_pergunta' => $idPergunta,
                'alternativa' => $alternativa,
                'peso' => $peso[$k],
            ];

            $this->db->query($this->db->insert_string('pesquisa_alternativas', $data));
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
            'tipo_resposta' => 'N',
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'aviso' => 'O modelo de pesquisa não foi encontrado']));
        }

        $this->db->trans_begin();

        $updateString = $this->db->update_string('pesquisa_perguntas', $data, ['id' => $this->input->post('id')]);
        $this->db->query($updateString);

        $idModelo = $data['id_modelo'];
        $idPergunta = $this->input->post('id');
        $idAlternativa = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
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
                    $updateString = $this->db->update_string('pesquisa_alternativas', $data, ['id' => $idAlternativa[$k]]);
                    $this->db->query($updateString);
                } else {
                    $insertString = $this->db->insert_string('pesquisa_alternativas', $data);
                    $this->db->query($insertString);
                }
            } elseif ($idAlternativa[$k]) {
                $this->db->query("DELETE FROM pesquisa_alternativas WHERE id = $idAlternativa[$k]");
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
        $sql = 'DELETE a FROM pesquisa_alternativas a
                INNER JOIN pesquisa_perguntas b ON
                           b.id = a.id_pergunta AND
                           b.id_modelo = a.id_modelo
                WHERE a.id_pergunta = ?';

        $this->db->trans_begin();

        $this->db->query($sql, $id);
        $this->db->query('DELETE FROM pesquisa_perguntas WHERE id = ?', $id);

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
