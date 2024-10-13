<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recrutamento_preferencias extends MY_Controller
{
    public function ajax_list()
    {
        $sql = $this->db
            ->select('a.pergunta, b.peso, b.alternativa, a.id')
            ->join('recrutamento_alternativas b', 'b.id_pergunta = a.id')
            ->where('a.id_modelo', $this->input->post('id_modelo'))
            ->get_compiled_select('recrutamento_perguntas a');

        $this->load->library('dataTables', ['search' => ['pergunta', 'alternativa']]);

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                $row->pergunta,
                $row->peso,
                $row->alternativa,
                '<button class="btn btn-sm btn-info" onclick="editPreferencia(\'' . $row->id . '\')" title="Editar alternativa"><i class="glyphicon glyphicon-pencil"></i></button>
                 <button class="btn btn-sm btn-danger" onclick="deletePreferencia(\'' . $row->id . '\')" title="Excluir alternativa"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $data['pergunta'] = $this->db
            ->where('id', $this->input->get('id'))
            ->get('recrutamento_perguntas')
            ->row_array();

        if (empty($data)) {
            exit(json_encode(['erro' => 'Elemento não encontrado ou inexistente.']));
        }

        $alternativas = $this->db
            ->where('id_pergunta', $data['pergunta']['id'])
            ->get('recrutamento_alternativas')
            ->result_array();

        foreach ($alternativas as $alternativa) {
            $data['alternativas'][] = $alternativa;
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $post = [
            'id' => $this->input->post('id'),
            'id_modelo' => $this->input->post('id_modelo'),
            'pergunta' => $this->input->post('pergunta'),
        ];

        $this->load->library('entities');
        $data = $this->entities->create('RecrutamentoPergunta', $post);
        $data->tipo_resposta = 'U';

        $this->load->model('recrutamento_pergunta_model', 'RecrutamentoPerguntaModel');
        $this->RecrutamentoPerguntaModel->setValidationLabel('pergunta', 'Pergunta');

        $this->db->trans_begin();

        $validate = $this->RecrutamentoPerguntaModel->validate($data);
        if ($validate) {
            $this->RecrutamentoPerguntaModel->skipValidation()->save($data);
        }

        if ($this->db->trans_status() == false or $validate == false) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => $this->RecrutamentoPerguntaModel->errors()]));
        } else {
            $post['id'] = empty($data->id) ? $this->RecrutamentoPerguntaModel->getInsertID() : $data->id;
        }

        $idAlternativas = $this->input->post('id_alternativa');
        $alternativas = $this->input->post('alternativa');
        $pesos = $this->input->post('peso');

        if (count(array_filter($pesos)) !== count(array_unique(array_filter($pesos)))) {
            $this->db->trans_rollback();
            exit(json_encode(['erro' => 'Existem respostas com o mesmo valor de índice.']));
        }

        foreach ($alternativas as $k => $alternativa) {
            $post2 = [
                'id' => $idAlternativas[$k],
                'id_pergunta' => $post['id'],
                'id_modelo' => $post['id_modelo'],
                'alternativa' => $alternativa,
                'peso' => $pesos[$k],
            ];

            $data = $this->entities->create('RecrutamentoAlternativa', $post2);

            $this->load->model('recrutamento_alternativa_model', 'RecrutamentoAlternativaModel');

            $this->RecrutamentoAlternativaModel->setValidationLabel('alternativa', 'Alternativa');
            $this->RecrutamentoAlternativaModel->setValidationLabel('peso', 'Índice');
            $this->RecrutamentoAlternativaModel->setValidationRule('peso', 'required|max_length[2]');
            $validate = $this->RecrutamentoAlternativaModel->validate($data);
            if ($validate) {
                $this->RecrutamentoAlternativaModel->skipValidation()->save($data);
            }

            if ($this->db->trans_status() == false or $validate == false) {
                $this->db->trans_rollback();
                exit(json_encode(['erro' => $this->RecrutamentoAlternativaModel->errors()]));
            }
        }

        $this->db->trans_commit();

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('recrutamento_pergunta_model', 'RecrutamentoPerguntaModel');

        if ($this->RecrutamentoPerguntaModel->delete($this->input->post('id')) !== true) {
            exit(json_encode(['erro' => $this->RecrutamentoPerguntaModel->errors()]));
        }

        echo json_encode(['status' => true]);
    }
}
