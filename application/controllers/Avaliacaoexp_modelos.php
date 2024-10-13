<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Avaliacaoexp_modelos extends MY_Controller
{
    public function index()
    {
        $this->gerenciar();
    }

    //--------------------------------------------------------------------

    public function gerenciar()
    {
        $data['id_empresa'] = $this->session->userdata('empresa');
        $data['tipo'] = $this->uri->rsegment(3);
        $data['titulo'] = 'Modelos de avaliação';
        if ($data['tipo'] === '1') {
            $data['titulo'] .= ' periódica';
        } elseif ($data['tipo'] === '2') {
            $data['titulo'] .= ' de período de experiência';
        }

        $this->load->view('avaliacaoexp_modelos', $data);
    }

    //--------------------------------------------------------------------

    public function ajax_list(string $tipo = null)
    {
        $empresa = $this->session->userdata('empresa');

        $sql = "SELECT a.nome, 
                       (CASE a.tipo 
                        WHEN 'A' THEN 'Avaliação periódica (múltiplas alternativas)' 
                        WHEN 'D' THEN 'Avaliação de desempenho' 
                        WHEN 'P' THEN 'Período de experiência'
                        WHEN 'M' THEN 'Avaliação de experiência (respostas mistas)'
                        ELSE '' END) AS nome_tipo,
                       a.id,
                       a.id_empresa AS empresa,
                       a.observacao,
                       a.tipo
                FROM avaliacao_exp_modelos a
                WHERE a.id_empresa = '$empresa'";

        $this->load->library('dataTables');
        $output = $this->datatables->query($sql);

        $paginaQuestoes = [
            'A' => 'avaliacaoexp_alternativas/gerenciar/',
            'D' => 'avaliacaoexp_alternativas/gerenciar/',
            'P' => 'avaliacaoexp_questoes/gerenciar/',
            'M' => 'avaliacaoexp_alternativas/respostas_mistas/',
        ];

        $data = [];
        foreach ($output->data as $row) {
            $uri = $paginaQuestoes[$row->tipo] ?? null;
            if ($uri) {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editAvaliacao(\'' . $row->id . '\')" title="Editar"><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteAvaliacao(\'' . $row->id . '\')" title="Excluir"><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-info" onclick="copiarAvaliacao(\'' . $row->id . '\')" title="Copiar">Copiar</button>
                          <a class="btn btn-sm btn-primary" href="' . site_url($uri . $row->id) . '" title="Editar questões"><i class="glyphicon glyphicon-list"></i> Editar questões</a>';
            } else {
                $acoes = '<button class="btn btn-sm btn-info" onclick="editAvaliacao(\'' . $row->id . '\')" title="Editar" ><i class="glyphicon glyphicon-pencil"></i></button>
                          <button class="btn btn-sm btn-danger" onclick="deleteAvaliacao(\'' . $row->id . '\')" title="Excluir" ><i class="glyphicon glyphicon-trash"></i></button>
                          <button class="btn btn-sm btn-info" onclick="copiarAvaliacao(\'' . $row->id . '\')" title="Copiar">Copiar</button>
                          <button class="btn btn-sm btn-primary" disabled title="Editar questões"><i class="glyphicon glyphicon-list"></i> Editar questões</button>';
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
        $this->load->model('avaliacaoexp_modelo_model', 'AvaliacaoExpModeloModel');
        $data = $this->AvaliacaoExpModeloModel->findOne($id);
        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_add()
    {
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacao' => $this->input->post('observacao'),
        ];

        $this->load->model('avaliacaoexp_modelo_model', 'AvaliacaoExpModeloModel');

        $this->AvaliacaoExpModeloModel->insert($data) or exit(json_encode(['erro' => $this->AvaliacaoExpModeloModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_update()
    {
        $id = $this->input->post('id');
        $data = [
            'id_empresa' => $this->input->post('id_empresa'),
            'nome' => $this->input->post('nome'),
            'tipo' => $this->input->post('tipo'),
            'observacao' => $this->input->post('observacao'),
        ];

        $this->load->model('avaliacaoexp_modelo_model', 'AvaliacaoExpModeloModel');

        $oldData = $this->AvaliacaoExpModeloModel->find($this->input->post('id'));

        $this->db->trans_start();

        $this->AvaliacaoExpModeloModel->update($this->input->post('id'), $data);

        if ($data['tipo'] != $oldData->tipo) {
            if ($oldData->tipo == 'P') {
                $this->db
                    ->set('id_pergunta', "(SELECT id FROM avaliacao_exp_perguntas WHERE id_modelo = '$id' ORDER BY id ASC LIMIT 1)", false)
                    ->where('id_modelo', $id)
                    ->update('avaliacao_exp_alternativas');

                $oldPerguntas = $this->db
                    ->select('id')
                    ->where('id_modelo', $this->input->post('id'))
                    ->get('avaliacao_exp_perguntas')
                    ->result();
                array_shift($oldPerguntas);

                $oldAlternativas = $this->db
                    ->select('NULL AS id, id_modelo, id_pergunta, alternativa, peso', false)
                    ->where('id_modelo', $this->input->post('id'))
                    ->get('avaliacao_exp_alternativas')
                    ->result();

                foreach ($oldPerguntas as $oldPergunta) {
                    foreach ($oldAlternativas as $oldAlternativa) {
                        $oldAlternativa->id_pergunta = $oldPergunta->id;
                        $this->db->insert('avaliacao_exp_alternativas', $oldAlternativa);
                    }
                }
            } elseif ($data['tipo'] == 'P') {
                $oldAlternativas = $this->db
                    ->select('id')
                    ->where('id_modelo', $this->input->post('id'))
                    ->limit(6)
                    ->get('avaliacao_exp_alternativas')
                    ->result_array();

                $this->db
                    ->set('id_pergunta', null)
                    ->where_in('id', array_column($oldAlternativas, 'id') + [0], false)
                    ->update('avaliacao_exp_alternativas');

                $this->db
                    ->where('id_modelo', $this->input->post('id'))
                    ->where('id_pergunta !=', null)
                    ->delete('avaliacao_exp_alternativas');
            }
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => $this->AvaliacaoExpModeloModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function salvar_copia()
    {
        $id = $this->input->post('id');
        $nome = $this->input->post('nome');

        $this->load->model('avaliacaoexp_modelo_model', 'AvaliacaoExpModeloModel');

        $originalData = $this->AvaliacaoExpModeloModel->findOne($id);

        if (empty($originalData)) {
            exit(json_encode(['erro' => 'Modelo original de avaliação não encontrado.']));
        } elseif ($originalData->nome === $nome) {
            exit(json_encode(['erro' => 'O nome da cópia deve ser diferente do nome original.']));
        }

        $data = $originalData;
        $data->id = null;
        $data->nome = $nome;
        $data->id_copia = $id;

        $this->db->trans_start();

        $this->AvaliacaoExpModeloModel->insert($data);
        $data->id = $this->AvaliacaoExpModeloModel->getInsertID();

        $originalPerguntas = $this->db
            ->where('id_modelo', $id)
            ->get('avaliacao_exp_perguntas')
            ->result();

        $idsPerguntas = [];
        foreach ($originalPerguntas as $originalPergunta) {
            $pergunta = clone $originalPergunta;
            $pergunta->id_modelo = $data->id;
            unset($pergunta->id);
            $this->db->insert('avaliacao_exp_perguntas', $pergunta);
            $idsPerguntas[$originalPergunta->id] = $this->db->insert_id();
        }

        $originalAlternativas = $this->db
            ->where('id_modelo', $id)
            ->get('avaliacao_exp_alternativas')
            ->result();

        foreach ($originalAlternativas as $originalAlternativa) {
            $alternativa = clone $originalAlternativa;
            $alternativa->id_modelo = $data->id;
            unset($alternativa->id);
            $alternativa->id_pergunta = $idsPerguntas[$originalAlternativa->id_pergunta] ?? null;
            $this->db->insert('avaliacao_exp_alternativas', $alternativa);
        }

        $this->db->trans_complete();

        if ($this->db->trans_status() == false) {
            exit(json_encode(['erro' => 'Não foi possível copiar o modelo.']));
        }

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete(string $id = null)
    {
        $this->load->model('avaliacaoexp_modelo_model', 'AvaliacaoExpModeloModel');
        $status = $this->AvaliacaoExpModeloModel->delete($id);
        echo json_encode(['status' => $status !== false]);
    }

    //--------------------------------------------------------------------

    public function get_tipo()
    {
        $id = $this->input->post('id');

        $row = $this->db
            ->get_where('avaliacao_exp_modelos', ['id' => $id])
            ->row();

        $result = '';
        if ($row) {
            $result = $row->tipo;
        }

        echo $result;
    }
}
