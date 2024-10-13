<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Recursos_apoio_sp_faqs extends MY_Controller
{
    public function ajax_list()
    {
        $idCliente = $this->input->post('id_cliente');
        $titulo = $this->input->post('titulo');
        $palavraChave = $this->input->post('palavra_chave');

        $qb = $this->db
            ->select('a.nome, a.id AS id_cliente, b.data, b.titulo, b.pergunta, b.resposta, b.id, b.arquivo_video')
            ->join('icom_sp_faqs b', 'b.id_cliente = a.id', 'left')
            ->where('a.id_empresa', $this->session->userdata('empresa'));
        if (!empty($idCliente)) {
            $qb->where('a.id', $idCliente);
        }
        if (!empty($titulo)) {
            $qb->where('b.titulo', $titulo);
        }
        if (!empty($palavraChave)) {
            $qb->like('b.palavras_chave', $palavraChave, 'both');
        }
        $sql = $qb->get_compiled_select('icom_sp_faqs_clientes a');

        $this->load->library('dataTables');

        $output = $this->datatables->query($sql);

        $data = [];

        foreach ($output->data as $row) {
            if ($row->id) {
                if ($row->arquivo_video) {
                    $acoes = '<button type="button" class="btn btn-info btn-sm" onclick="editFaq(\'' . $row->id . '\')" title="Editar FAQ"><i class="glyphicon glyphicon-pencil"></i></button>
				 			  <button class="btn btn-sm btn-info" onclick="visualizarFaqVideo(\'' . $row->id . '\')"><i class="fa fa-play"></i> Ver vídeo</button>
				 			  <button type="button" class="btn btn-danger btn-sm" onclick="deleteFaq(\'' . $row->id . '\')" title="Excluir FAQ"><i class="glyphicon glyphicon-trash"></i></button>
				 			  <button type="button" class="btn btn-success btn-sm" onclick="mostrarFaq(\'' . $row->id . '\')" title="Mostrar FAQ">Mostrar</button>';
                } else {
                    $acoes = '<button type="button" class="btn btn-info btn-sm" onclick="editFaq(\'' . $row->id . '\')" title="Editar FAQ"><i class="glyphicon glyphicon-pencil"></i></button>
				 			  <button class="btn btn-sm btn-info" disabled><i class="fa fa-play"></i> Ver vídeo</button>
				 			  <button type="button" class="btn btn-danger btn-sm" onclick="deleteFaq(\'' . $row->id . '\')" title="Excluir FAQ"><i class="glyphicon glyphicon-trash"></i></button>
				 			  <button type="button" class="btn btn-success btn-sm" onclick="mostrarFaq(\'' . $row->id . '\')" title="Mostrar FAQ">Mostrar</button>';
                }
            } else {
                $acoes = '<button type="button" class="btn btn-info btn-sm" disabled title="Editar FAQ"><i class="glyphicon glyphicon-pencil"></i></button>
				 		  <button class="btn btn-sm btn-info" disabled><i class="fa fa-play"></i> Ver vídeo</button>
				 		  <button type="button" class="btn btn-danger btn-sm" disabled title="Excluir FAQ"><i class="glyphicon glyphicon-trash"></i></button>
				 		  <button type="button" class="btn btn-success btn-sm" disabled title="Mostrar FAQ">Mostrar</button>';
            }

            $data[] = [
                $row->nome,
                '<button type="button" class="btn btn-info btn-sm" onclick="editFaqCliente(\'' . $row->id_cliente . '\')" title="Editar empresa"><i class="glyphicon glyphicon-pencil"></i></button>
				 <button type="button" class="btn btn-danger btn-sm" onclick="deleteFaqCliente(\'' . $row->id_cliente . '\')" title="Excluir empresa"><i class="glyphicon glyphicon-trash"></i></button>
				 <button type="button" class="btn btn-info btn-sm" onclick="addFaq(\'' . $row->id_cliente . '\')" title="Adicionar FAQ"><i class="glyphicon glyphicon-plus"></i> FAQ</button>',
                dateFormat($row->data),
                $row->titulo,
                $row->pergunta,
                $row->resposta,
                $acoes,
            ];
        }

        $output->data = $data;

        $rows = $this->db
            ->where('id_empresa', $this->session->userdata('empresa'))
            ->order_by('nome', 'asc')
            ->get('icom_sp_faqs_clientes')
            ->result_array();

        $clientes = ['' => 'Todas'] + array_column($rows, 'nome', 'id');
        $output->clientes = form_dropdown('', $clientes, $idCliente);

        $rows = $this->db
            ->where('id_cliente', $idCliente)
            ->order_by('titulo', 'asc')
            ->get('icom_sp_faqs')
            ->result_array();

        $titulos = ['' => 'Todos'] + array_column($rows, 'titulo', 'titulo');
        $output->titulos = form_dropdown('', $titulos, $titulo);

        $rows = $this->db
            ->select('a.palavras_chave')
            ->join('icom_sp_faqs_clientes b', 'b.id = a.id_cliente')
            ->where('b.id_empresa', $this->session->userdata('empresa'))
            ->where('a.palavras_chave IS NOT NULL')
            ->order_by('a.palavras_chave', 'asc')
            ->get('icom_sp_faqs a')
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

    public function ajax_edit_cliente()
    {
        $this->load->model('icom_sp_faq_cliente_model', 'IcomSpFaqClienteModel');

        $data = $this->IcomSpFaqClienteModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpFaqClienteModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_edit()
    {
        $this->load->model('icom_sp_faq_model', 'IcomSpFaqModel');

        $data = $this->IcomSpFaqModel->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpFaqModel->errors()]));
        }

        if ($data->data) {
            $data->data = date('d/m/Y', strtotime($data->data));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function ajax_save_cliente()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpFaqCliente', $this->input->post());

        $this->load->model('icom_sp_faq_cliente_model', 'IcomSpFaqClienteModel');

        $this->IcomSpFaqClienteModel->setValidationLabel('nome', 'Nome');

        $this->IcomSpFaqClienteModel->save($data) or exit(json_encode(['erro' => $this->IcomSpFaqClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_save()
    {
        $this->load->library('entities');

        $data = $this->entities->create('IcomSpFaq', $this->input->post());

        $this->load->model('icom_sp_faq_model', 'IcomSpFaqModel');

        $this->IcomSpFaqModel->setValidationLabel('data', 'Data');
        $this->IcomSpFaqModel->setValidationLabel('titulo', 'Título');
        $this->IcomSpFaqModel->setValidationLabel('pergunta', 'Pergunta');
        $this->IcomSpFaqModel->setValidationLabel('resposta', 'Resposta');
        $this->IcomSpFaqModel->setValidationLabel('arquivo_video', 'Arquivo/Vídeo)');
        $this->IcomSpFaqModel->setValidationLabel('palavras_chave', 'Palavras-Chave');

        $this->IcomSpFaqModel->save($data) or exit(json_encode(['erro' => $this->IcomSpFaqModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete_cliente()
    {
        $this->load->model('icom_sp_faq_cliente_model', 'IcomSpFaqClienteModel');

        $this->IcomSpFaqClienteModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpFaqClienteModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ajax_delete()
    {
        $this->load->model('icom_sp_faq_model', 'IcomSpFaqModel');

        $this->IcomSpFaqModel->delete($this->input->post('id')) or exit(json_encode(['erro' => $this->IcomSpFaqModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function ver_video()
    {
        $this->load->model('icom_sp_faq_model', 'IcomSpFaqModel');

        $data = $this->IcomSpFaqModel
            ->select('titulo, arquivo_video')
            ->findOne($this->input->post('id'));

        if (empty($data)) {
            exit(json_encode(['erro' => $this->IcomSpFaqModel->errors()]));
        }

        echo json_encode($data);
    }

    //--------------------------------------------------------------------

    public function habilitar()
    {
        $this->load->model('icom_sp_faq_model', 'IcomSpFaqModel');

        $this->IcomSpFaqModel->update($this->input->post('id'), ['ativo' => 1]) or exit(json_encode(['erro' => $this->IcomSpFaqModel->errors()]));

        echo json_encode(['status' => true]);
    }

    //--------------------------------------------------------------------

    public function desabilitar()
    {
        $this->load->model('icom_sp_faq_model', 'IcomSpFaqModel');

        $this->IcomSpFaqModel->update($this->input->post('id'), ['ativo' => null]) or exit(json_encode(['erro' => $this->IcomSpFaqModel->errors()]));

        echo json_encode(['status' => true]);
    }
}
