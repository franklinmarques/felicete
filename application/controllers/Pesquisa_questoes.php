<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Pesquisa_questoes extends MY_Controller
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
                $data['tipo'] = 'de perfil';
                break;
            default:
                $data['tipo'] = 'de clima';
        }
        $data['id_usuario'] = $this->session->userdata('id');
        $data['id_empresa'] = $this->session->userdata('empresa');

        $sql = "SELECT a.id, a.categoria 
                FROM pesquisa_categorias a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo AND
                           b.tipo = 'C'
                WHERE b.id_empresa = '{$data['id_empresa']}'";

        $categorias = $this->db->query($sql)->result();

        $data['categorias'] = ['' => 'selecione...'];
        foreach ($categorias as $categoria) {
            $data['categorias'][$categoria->id] = $categoria->categoria;
        }

        if ($pesquisa->tipo == 'E') {
            $this->load->view('pesquisa_personalidade', $data);
        } else {
            $this->load->view('pesquisa_questoes', $data);
        }
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT b.categoria, 
                       c.id,
                       c.pergunta,
                       b.id AS id_categoria
                FROM pesquisa_modelos a
                LEFT JOIN pesquisa_categorias b ON
                          b.id_modelo = a.id
                LEFT JOIN pesquisa_perguntas c ON
                          c.id_modelo = a.id AND 
                          b.id = c.id_categoria
                WHERE a.id = '$id' 
                ORDER BY a.id";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $data = [];
        foreach ($output->data as $row) {
            if ($row->pergunta !== null) {
                $acoesPergunta = '<button class="btn btn-sm btn-info" title="Editar pergunta" onclick="editPergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                                  <button class="btn btn-sm btn-danger" title="Excluir pergunta" onclick="deletePergunta(\'' . $row->id . '\')"><i class="glyphicon glyphicon-trash"></i></button>';
            } else {
                $acoesPergunta = '';
            }

            $data[] = [
                $row->categoria,
                '<button class="btn btn-sm btn-info" title="Editar categoria" onclick="editCategoria(\'' . $row->id_categoria . '\')"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" title="Excluir categoria" onclick="deleteCategoria(\'' . $row->id_categoria . '\')"><i class="glyphicon glyphicon-trash"></i></button>',
                $row->pergunta,
                $acoesPergunta,
            ];
        }
        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_list_categoria()
    {
        $sql = "SELECT a.id, a.categoria 
                FROM pesquisa_categorias a 
                INNER JOIN pesquisa_modelos b ON 
                           b.id = a.id_modelo AND
                           b.tipo = 'C'
                WHERE b.id_empresa = '{$this->session->userdata('empresa')}'";

        $categorias = $this->db->query($sql)->result();

        $option = ['' => 'selecione...'];
        foreach ($categorias as $categoria) {
            $option[$categoria->id] = $categoria->categoria;
        }

        echo form_dropdown('categoria', $option, '', 'class="form-control"');
    }

    //--------------------------------------------------------------------

    public function ajax_list_resposta(string $id = null)
    {
        if (empty($id)) {
            $id = $this->uri->rsegment(3);
        }

        $sql = "SELECT a.alternativa,
                       a.peso,
                       a.id
                FROM pesquisa_alternativas a
                INNER JOIN pesquisa_modelos b ON
                           b.id = a.id_modelo
                LEFT JOIN pesquisa_perguntas c ON 
                          c.id = a.id_pergunta
                WHERE a.id_modelo = '$id'
                GROUP by a.id";

        $this->load->library('dataTables', ['limit' => [0, 6]]);
        $output = $this->datatables->query($sql);
        $output->data = [];

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('pesquisa_perguntas')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit_resposta(string $id = null)
    {
        $sql = "SELECT a.id,
                       a.alternativa,
                       a.peso
                FROM pesquisa_alternativas a
                INNER JOIN pesquisa_modelos b ON
                           b.id = a.id_modelo
                WHERE b.id = '$id'
                LIMIT 0, 6";

        $data = $this->db->query($sql)->result();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_categoria(string $id = null)
    {
        $data = $this->db
            ->where('id', $id)
            ->get('pesquisa_categorias')
            ->row();

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'id_categoria' => $this->input->post('categoria'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O modelo de pesquisa não foi encontrado']));
        }
        if (strlen($data['pergunta']) == 0) {
            exit(json_encode(['retorno' => 0, 'erro' => 'A pergunta é obrigatória']));
        }

        $status = $this->db->insert('pesquisa_perguntas', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_add_categoria()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'categoria' => $this->input->post('categoria'),
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O modelo de pesquisa não foi encontrado']));
        }
        if (strlen($data['categoria']) == 0) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O nome da categoria é obrigatório']));
        }

        $status = $this->db->insert('pesquisa_categorias', $data);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $data = [
            'id_modelo' => $this->input->post('id_modelo'),
            'id_categoria' => $this->input->post('categoria'),
            'pergunta' => $this->input->post('pergunta'),
            'tipo_resposta' => 'U',
        ];

        if (empty($data['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O modelo de pesquisa não foi encontrado']));
        }
        if (strlen($data['pergunta']) == 0) {
            exit(json_encode(['retorno' => 0, 'erro' => 'A pergunta é obrigatória']));
        }

        $status = $this->db->update('pesquisa_perguntas', $data, ['id' => $this->input->post('id')]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_categoria()
    {
        $post = $this->input->post();

        if (empty($post['id_modelo'])) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O modelo de pesquisa não foi encontrado']));
        }
        if (strlen($post['categoria']) == 0) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O nome da categoria é obrigatório']));
        }

        $data = ['categoria' => $post['categoria']];
        $where = ['id' => $post['id'], 'id_modelo' => $post['id_modelo']];
        $status = $this->db->update('pesquisa_categorias', $data, $where);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_update_resposta()
    {
        $idModelo = $this->input->post('id_modelo');

        if (empty($idModelo)) {
            exit(json_encode(['retorno' => 0, 'erro' => 'O modelo de avaliação não foi encontrado']));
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

                    $this->db->update('pesquisa_alternativas', $data, $where);
                } else {
                    $this->db->insert('pesquisa_alternativas', $data);
                }
            } elseif ($idAlternativas[$k]) {
                $this->db->delete('pesquisa_alternativas', ['id' => $idAlternativas[$k]]);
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
        $status = $this->db->delete('pesquisa_perguntas', ['id' => $id]);

        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_categoria(string $id = null)
    {
        $this->db->trans_begin();

        $this->db->delete('pesquisa_perguntas', ['id_categoria' => $id]);
        $this->db->delete('pesquisa_categorias', ['id' => $id]);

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
