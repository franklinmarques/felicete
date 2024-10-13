<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_lembretes extends MY_Controller
{
    public function ajax_list()
    {
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('data, titulo, conteudo_texto, arquivo_video, palavras_chave, id')
            ->where('id_empresa', $this->session->userdata('empresa'));
        if (!empty($titulo)) {
            $qb->where('titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_lembretes');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            $data[] = [
                dateFormat($row->data),
                $row->titulo,
                $row->conteudo_texto,
                $row->arquivo_video,
                $row->palavras_chave,
                '<button type="button" class="btn btn-info btn-sm" onclick="editLembrete(\'' . $row->id . '\')" title="Editar lembrete"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteLembrete(\'' . $row->id . '\')" title="Excluir lembrete"><i class="glyphicon glyphicon-trash"></i></button>',
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('titulo', 'asc')
            ->get('icom_sp_lembretes')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('palavras_chave')
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->where('palavras_chave IS NOT NULL')
            ->order_by('palavras_chave', 'asc')
            ->get('icom_sp_lembretes')
            ->result();

        $palavrasChave = [];
        foreach ($rows as $row) {
            $palavrasChave += explode(',', $row->palavras_chave);
        }
        sort($palavrasChave);
        $output->palavras_chave = form_dropdown('', ['' => 'Todas'] + array_combine($palavrasChave, $palavrasChave), $palavraChave);

        echo json_encode($output);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_lembrete_model', 'IcomSpLembreteModel');

        $data = $this->IcomSpLembreteModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpLembreteModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpLembrete', $this->input->post());

        $this->load->model('icom_sp_lembrete_model', 'IcomSpLembreteModel');

        $this->IcomSpLembreteModel->setValidationLabel('data', 'Data');
        $this->IcomSpLembreteModel->setValidationLabel('titulo', 'Título');
        $this->IcomSpLembreteModel->setValidationLabel('tipo', 'Tipo');
        $this->IcomSpLembreteModel->setValidationLabel('conteudo_texto', 'Conteúdo Texto');
        $this->IcomSpLembreteModel->setValidationLabel('arquivo_video', 'Arquivo Vídeo');
        $this->IcomSpLembreteModel->setValidationLabel('palavras_chave', 'Palavras-Chave');

        $this->IcomSpLembreteModel->save($data) or exit(json_encode(['erro' => $this->IcomSpLembreteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_lembrete_model', 'IcomSpLembreteModel');

        $this->IcomSpLembreteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpLembreteModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
